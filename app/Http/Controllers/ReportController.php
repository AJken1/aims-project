<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Display reports page.
     */
    public function index()
    {
        // Super Admin only - enforced by middleware, but checking here for extra security
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'This action is unauthorized.');
        }

        return view('reports.index');
    }

    /**
     * Export items as CSV.
     */
    public function exportCsv(Request $request)
    {
        // Super Admin only - enforced by middleware, but checking here for extra security
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'This action is unauthorized.');
        }

        $query = Item::with('category');

        // Apply filters
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('created_at', '<=', $request->date_to);
        }

        $items = $query->get();

        $filename = 'inventory_report_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($items) {
            $file = fopen('php://output', 'w');

            // Header row
            fputcsv($file, [
                'ID',
                'Name',
                'Description',
                'Category',
                'Status',
                'Stock Quantity',
                'Acquisition Date',
                'Expiration Date',
                'Serial Number',
                'Created At',
            ]);

            // Data rows
            foreach ($items as $item) {
                fputcsv($file, [
                    $item->id,
                    $item->name,
                    $item->description,
                    $item->category?->name,
                    $item->status,
                    $item->stock_quantity,
                    $item->acquisition_date ? $item->acquisition_date->format('Y-m-d') : '',
                    $item->expiration_date ? $item->expiration_date->format('Y-m-d') : '',
                    $item->serial_number,
                    $item->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export items as PDF.
     */
    public function exportPdf(Request $request)
    {
        // Super Admin only - enforced by middleware, but checking here for extra security
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'This action is unauthorized.');
        }

        // For now, return CSV. PDF can be implemented with DomPDF or similar
        return $this->exportCsv($request);
    }
}

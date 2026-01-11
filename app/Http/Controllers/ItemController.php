<?php

namespace App\Http\Controllers;

use App\Events\ItemCreated;
use App\Events\ItemStatusChanged;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Item::class);

        $query = Item::with(['category', 'stockLogs.user']);

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%");
            });
        }

        // Filter low stock
        if ($request->has('low_stock') && $request->low_stock) {
            $query->where('stock_quantity', '<', 10);
        }

        // Filter expiring soon
        if ($request->has('expiring_soon') && $request->expiring_soon) {
            $query->where('expiration_date', '<=', now()->addDays(30))
                ->where('expiration_date', '>', now());
        }

        $items = $query->latest()->paginate(15);
        $categories = \App\Models\Category::all();

        if ($request->expectsJson()) {
            return response()->json($items);
        }

        return view('items.index', compact('items', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Item::class);

        $categories = \App\Models\Category::all();

        return view('items.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreItemRequest $request)
    {
        $item = Item::create($request->validated());

        event(new ItemCreated($item));

        return redirect()->route('items.show', $item)
            ->with('success', 'Item created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        $this->authorize('view', $item);

        $item->load(['category', 'stockLogs.user', 'auditLogs.user']);

        return view('items.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        $this->authorize('update', $item);

        $categories = \App\Models\Category::all();

        return view('items.edit', compact('item', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateItemRequest $request, Item $item)
    {
        $oldStatus = $item->status;

        $item->update($request->validated());

        if ($oldStatus !== $item->status) {
            event(new ItemStatusChanged($item, $oldStatus));
        }

        return redirect()->route('items.show', $item)
            ->with('success', 'Item updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        $this->authorize('delete', $item);

        $item->delete();

        return redirect()->route('items.index')
            ->with('success', 'Item deleted successfully!');
    }
}

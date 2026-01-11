<?php

namespace App\Http\Controllers;

use App\Events\StockUpdated;
use App\Http\Requests\AdjustStockRequest;
use App\Models\Item;
use App\Models\StockLog;

class StockController extends Controller
{
    /**
     * Adjust stock for an item.
     */
    public function adjust(AdjustStockRequest $request, Item $item)
    {
        $this->authorize('manageStock', $item);

        $changeAmount = $request->change_amount;
        $newQuantity = max(0, $item->stock_quantity + $changeAmount);

        // Create stock log
        StockLog::create([
            'item_id' => $item->id,
            'user_id' => auth()->id(),
            'change_amount' => $changeAmount,
            'reason' => $request->reason,
        ]);

        // Update item stock
        $item->update(['stock_quantity' => $newQuantity]);

        // Broadcast event
        event(new StockUpdated($item, $changeAmount, auth()->user()));

        return response()->json([
            'success' => true,
            'message' => 'Stock adjusted successfully!',
            'item' => $item->fresh(['category']),
        ]);
    }
}

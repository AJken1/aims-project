<?php

namespace App\Observers;

use App\Models\Item;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class ItemObserver
{
    /**
     * Handle the Item "created" event.
     */
    public function created(Item $item): void
    {
        $this->logAudit($item, 'created');
        $item->updateStatusBasedOnLifecycle();
    }

    /**
     * Handle the Item "updated" event.
     */
    public function updated(Item $item): void
    {
        $this->logAudit($item, 'updated', $item->getOriginal());
        $item->updateStatusBasedOnLifecycle();
    }

    /**
     * Handle the Item "deleted" event.
     */
    public function deleted(Item $item): void
    {
        $this->logAudit($item, 'deleted');
    }

    /**
     * Handle the Item "restored" event.
     */
    public function restored(Item $item): void
    {
        $this->logAudit($item, 'restored');
    }

    /**
     * Handle the Item "force deleted" event.
     */
    public function forceDeleted(Item $item): void
    {
        $this->logAudit($item, 'force_deleted');
    }

    /**
     * Log audit entry for the item.
     */
    protected function logAudit(Item $item, string $action, array $oldValues = null): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => Item::class,
            'model_id' => $item->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'old_values' => $oldValues ? $item->only(array_keys($oldValues)) : null,
            'new_values' => $item->getAttributes(),
        ]);
    }
}

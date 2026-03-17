<?php
namespace App\Services;

use App\Enum\PurchaseOrderStatus;
use App\Jobs\SendEmailJob;
use App\Models\PurchaseOrder;
use App\Models\User;
use Carbon\Carbon;

class PurchaseOrderService
{
    public function approve(PurchaseOrder $purchaseOrder, User $user)
    {
        DB::transaction(function () use ($purchaseOrder, $user) {

            $purchaseOrder->update([
                'status' => PurchaseOrderStatus::APPROVED,
                'approved_by' => $user->id,
            ]);

            if ($purchaseOrder->user?->email) {
                SendEmailJob::dispatch(
                    $purchaseOrder->user?->email,
                    'PO Approved',
                    "Your PO #{$purchaseOrder->id} has been approved"
                )->afterCommit();
            }
        });
    }
}

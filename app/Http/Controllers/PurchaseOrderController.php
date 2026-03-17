<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Services\PurchaseOrderService;
use Exception;

class PurchaseOrderController extends Controller
{
    private $purchaseOrderModel;

    public function __construct(PurchaseOrder $purchaseOrder)
    {
        $this->purchaseOrderModel = $purchaseOrder;
    }

    public function approve(PurchaseOrder $purchaseOrder, PurchaseOrderService $purchaseOrderService)
    {
        $currentUser = auth()->user();
        try {
            $purchaseOrder->load('user');
            $this->authorize('approve', $purchaseOrder);
            $purchaseOrderService->approve($purchaseOrder, $currentUser);
            return redirect()->route('purchase_orders.list')->with('success');
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return redirect()->route('purchase_orders.list')->with('fail');
        }
    }
}

<?php

namespace App\Services;

use App\Repositories\InventoryItemRepository;
use App\Repositories\PurchaseOrderRepository;
use App\Repositories\VendorRepository;

class InventoryService extends BaseService
{
    public function __construct(
        protected InventoryItemRepository $itemRepo,
        protected PurchaseOrderRepository $poRepo,
        protected VendorRepository $vendorRepo,
    ) {}

    public function createPurchaseOrder(array $data): array
    {
        return $this->tryCatch(function () use ($data) {
            $po = $this->poRepo->create([
                'vendor_id'     => $data['vendor_id'],
                'property_id'   => $data['property_id'],
                'order_date'    => now(),
                'expected_date' => $data['expected_date'] ?? null,
                'status'        => 'pending',
                'subtotal'      => 0,
                'tax'           => $data['tax'] ?? 0,
                'total'         => 0,
                'notes'         => $data['notes'] ?? null,
                'created_by'    => auth()->id(),
            ]);

            $subtotal = 0;
            foreach ($data['items'] as $item) {
                $lineTotal = $item['quantity'] * $item['unit_price'];
                $subtotal += $lineTotal;
                $po->items()->create([
                    'inventory_item_id' => $item['inventory_item_id'],
                    'quantity'          => $item['quantity'],
                    'unit_price'        => $item['unit_price'],
                    'total_price'       => $lineTotal,
                ]);
            }

            $total = $subtotal + ($data['tax'] ?? 0);
            $po->update(['subtotal' => $subtotal, 'total' => $total]);

            return $this->success($po->load('items.item', 'vendor'), 'Purchase order created');
        });
    }

    public function receiveGoods($poId, array $data): array
    {
        return $this->tryCatch(function () use ($poId, $data) {
            $po = $this->poRepo->findOrFail($poId);

            foreach ($data['items'] as $received) {
                $poItem = $po->items()->where('inventory_item_id', $received['inventory_item_id'])->first();
                if ($poItem) {
                    $receivedQty = $received['quantity'];
                    $poItem->update(['received_quantity' => $receivedQty]);

                    $item = $this->itemRepo->findOrFail($received['inventory_item_id']);
                    $item->increment('current_stock', $receivedQty);
                }
            }

            $allReceived = $po->items()->whereColumn('received_quantity', '<', 'quantity')->count() === 0;
            $po->update(['status' => $allReceived ? 'received' : 'partially_received']);

            return $this->success($po->load('items.item'), 'Goods received successfully');
        });
    }

    public function transferStock(array $data): array
    {
        return $this->tryCatch(function () use ($data) {
            $item = $this->itemRepo->findOrFail($data['inventory_item_id']);

            if ($item->current_stock < $data['quantity']) {
                return $this->error('Insufficient stock: available ' . $item->current_stock);
            }

            $item->decrement('current_stock', $data['quantity']);

            $transfer = \App\Models\StockTransfer::create([
                'inventory_item_id' => $data['inventory_item_id'],
                'from_warehouse'    => $data['from_warehouse'],
                'to_warehouse'      => $data['to_warehouse'],
                'quantity'          => $data['quantity'],
                'transferred_by'    => auth()->id(),
                'notes'             => $data['notes'] ?? null,
            ]);

            return $this->success($transfer, 'Stock transferred successfully');
        });
    }

    public function adjustStock($itemId, $quantity, $reason): array
    {
        return $this->tryCatch(function () use ($itemId, $quantity, $reason) {
            $item = $this->itemRepo->findOrFail($itemId);
            $item->increment('current_stock', $quantity);

            \App\Models\StockAdjustment::create([
                'inventory_item_id' => $itemId,
                'adjustment'        => $quantity,
                'previous_stock'    => $item->current_stock - $quantity,
                'new_stock'         => $item->current_stock,
                'reason'            => $reason,
                'adjusted_by'       => auth()->id(),
            ]);

            return $this->success($item->fresh(), 'Stock adjusted successfully');
        });
    }

    public function calculateReorderLevel(): array
    {
        return $this->tryCatch(function () {
            $items = $this->itemRepo->getLowStockItems();
            $reorders = $items->map(fn($item) => [
                'item'            => $item,
                'recommended_qty' => $item->reorder_level - $item->current_stock,
            ]);
            return $this->success($reorders, 'Reorder levels calculated');
        });
    }

    public function getStockValuation($warehouseId): array
    {
        return $this->tryCatch(function () use ($warehouseId) {
            $items = $this->itemRepo->findByWarehouse($warehouseId);
            $valuation = $items->map(fn($item) => [
                'item_name'   => $item->name,
                'sku'         => $item->sku,
                'quantity'    => $item->current_stock,
                'unit_cost'   => $item->unit_cost,
                'total_value' => $item->current_stock * $item->unit_cost,
            ]);

            return $this->success([
                'items'       => $valuation,
                'total_value' => $valuation->sum('total_value'),
            ]);
        });
    }
}

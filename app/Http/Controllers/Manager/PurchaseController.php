<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Vendor;
use App\Models\StockLog;
use DB;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $purchases = Purchase::with(['vendor', 'purchaseItems.product'])->latest()->get();

        return view('manager.purchases.index', compact('purchases'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $purchases = Purchase::all();
        $vendors   = Vendor::all();
        $products  = Product::all();

        return view('manager.purchases.create', compact('purchases','vendors','products'));
    }

    private function generateInvoiceNo()
    {
        return 'INV-' . now()->format('YmdHis');
    }

    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {
            $purchase = Purchase::create([
                'vendor_id'     => $request->vendor_id,
                'invoice_no'    => $this->generateInvoiceNo(),
                'purchase_date' => now(),
                'total_amount'  => $request->total_amount,
            ]);

            $totalCost = 0;

            foreach ($request->products as $item) {
                $product = Product::find($item['product_id']);

                $costPrice = $product->price;
                $quantity = $item['quantity'];
                $totalCost += $costPrice * $quantity;

                PurchaseItem::create([
                    'purchase_id'  => $purchase->id,
                    'product_id'   => $item['product_id'],
                    'quantity'     => $quantity,
                    'cost_price'   => $costPrice,
                    'tax_percent'  => 0,
                    'tax_amount'   => 0,
                    'total_amount' => $costPrice * $quantity,
                ]);

                $product->increment('quantity', $quantity);

                StockLog::create([
                    'product_id'   => $item['product_id'],
                    'change_type'  => 'purchase',
                    'quantity'     => $item['quantity'],
                    'reference_id' => $purchase->id,
                ]);
            }

            $taxPercent = $request->tax_percent ?? 12;
            $taxAmount = ($totalCost * $taxPercent) / 100;

            $finalAmount = $totalCost + $taxAmount;

            $purchase->update([
                'total_amount' => $finalAmount,
                'tax_amount'   => $taxAmount,
            ]);
        });

        return redirect()->route('manager.purchases.index')->with('success', 'Purchase created successfully!');
    }


    public function show(string $id)
    {
        $purchase = Purchase::with(['vendor', 'purchaseItems.product'])->findOrFail($id);

        return view('manager.purchases.show', compact('purchase'));
    }


    public function edit($id)
    {
        $purchase = Purchase::with('purchaseItems.product')->findOrFail($id);
        $vendors = Vendor::all();
        $products = Product::all();

        return view('manager.purchases.edit', compact('purchase', 'vendors', 'products'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:1',
        ]);

        $purchase = Purchase::with('purchaseItems')->findOrFail($id);

        // Step 1: Revert old quantities
        foreach ($purchase->purchaseItems as $oldItem) {
            $product = $oldItem->product;
            $product->quantity -= $oldItem->quantity;
            $product->save();
        }

        $purchase->vendor_id = $request->vendor_id;

        // Step 2: Calculate new totals
        $productTotal = 0;
        $purchaseItemsData = [];

        foreach ($request->products as $item) {
            $product = Product::findOrFail($item['product_id']);
            $quantity = $item['quantity'];
            $price = $product->price;
            $lineTotal = $quantity * $price;
            $productTotal += $lineTotal;

            // Step 3: Update product quantity
            $product->quantity += $quantity;
            $product->save();

            $purchaseItemsData[] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
                'cost_price' => $price,
                'tax_percent' => 12,
            ];
        }

        $taxAmount = $productTotal * 0.12;
        $totalAmount = $productTotal + $taxAmount;

        $purchase->total_amount = $totalAmount;
        $purchase->save();

        // Step 4: Refresh purchase items
        $purchase->purchaseItems()->delete();
        foreach ($purchaseItemsData as $itemData) {
            $purchase->purchaseItems()->create($itemData);
        }

        return redirect()->route('manager.purchases.index')->with('success', 'Purchase updated and product stock adjusted.');
    }



    public function destroy(string $id)
    {
        $purchase = Purchase::with('purchaseItems')->findOrFail($id);

        foreach ($purchase->purchaseItems as $item) {
            $product = Product::find($item->product_id);

            if ($product) {
                $product->decrement('quantity', $item->quantity);
            }

            StockLog::where('reference_id', $purchase->id)
                ->where('product_id', $item->product_id)
                ->where('change_type', 'purchase')
                ->delete();
        }

        $purchase->delete();

        return redirect()->route('manager.purchases.index')
            ->with('success', 'Purchase record deleted successfully.');
    }

}

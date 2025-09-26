<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Customer;
use App\Models\SalesItem;
use App\Models\StockLog;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;

class InvoiceController extends Controller
{

    public function index()
    {
        $sales = Sale::with('customer')->latest()->get();
        return view('sales.invoices.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::where('quantity', '>', 0)->get();
        $customers = Customer::all();
        return view('sales.invoices.create', compact('products', 'customers'));
    }

    private function generateInvoiceNo()
    {
        return 'INV-' . now()->format('YmdHis');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array',
        ]);

        $items = collect($request->input('items'))
            ->filter(function ($item) {
                return isset($item['product_id'], $item['quantity']) && $item['quantity'] > 0;
            })
            ->values()
            ->all();

        if (empty($items)) {
            return back()->withErrors(['items' => 'Please select at least one product with quantity.']);
        }

        foreach ($items as $index => $item) {
            validator($item, [
                'product_id'  => 'required|exists:products,id',
                'quantity'    => 'required|integer|min:1',
                'sale_price'  => 'required|numeric|min:0',
                'discount'    => 'nullable|numeric|min:0',
                'tax_percent' => 'nullable|numeric|min:0',
            ])->validate();
        }
        try {
            DB::transaction(function () use ($items, $request) {
                $totalAmount = 0;

                $sale = Sale::create([
                    'user_id' => auth()->id(),
                    'customer_id'  => $request->input('customer_id'),
                    'invoice_no'   => $this->generateInvoiceNo(),
                    'sale_date'    => now(),
                    'total_amount' => 0,
                ]);

                foreach ($items as $item) {
                    $product = Product::findOrFail($item['product_id']);

                    if ($product->quantity < $item['quantity']) {
                        throw new \Exception("Not enough stock for {$product->name}. Only {$product->quantity} available.");
                    }

                    $discountPercent = $product->discount_percent ?? 0;
                    $taxPercent = $product->tax_percent ?? 0;

                    $priceAfterDiscount = $item['sale_price'] - ($item['sale_price'] * $discountPercent / 100);

                    $priceAfterTax = $priceAfterDiscount + ($priceAfterDiscount * $taxPercent / 100);

                    $itemsTotal = $priceAfterTax * $item['quantity'];
                    $totalAmount += $itemsTotal;

                    SalesItem::create([
                        'sale_id'      => $sale->id,
                        'product_id'   => $item['product_id'],
                        'quantity'     => $item['quantity'],
                        'sale_price'   => $item['sale_price'],
                        'discount'     => $discountPercent,
                        'tax_percent'  => $taxPercent,
                        'items_total'  => $itemsTotal,
                    ]);

                    $product->decrement('quantity', $item['quantity']);

                    StockLog::create([
                        'product_id'   => $item['product_id'],
                        'change_type'  => 'sale',
                        'quantity'     => $item['quantity'],
                        'reference_id' => $sale->id,
                    ]);
                }

                $sale->update([
                    'total_amount' => $totalAmount,
                ]);
            });

            return redirect()->route('sales.invoices.index')->with('success', 'Invoice created successfully!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show(string $id)
    {
        $invoice = Sale::with(['customer', 'saleItems.product'])->findOrFail($id);

        return view('sales.invoices.show', compact('invoice'));
    }

    public function download(string $id)
    {
        $invoice = Sale::with(['customer', 'saleItems.product'])->findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('sales.invoices.pdf', compact('invoice'));

        return $pdf->download('sales_invoice_' . $invoice->invoice_no . '.pdf');
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }


    public function destroy(string $id)
    {
        $Sales = Sale::findOrFail($id);
        $Sales->delete();

        return redirect()->route('sales.invoices.index')
            ->with('success', 'Invoice "' . $Sales->name . '" deleted successfully.');
    }
}

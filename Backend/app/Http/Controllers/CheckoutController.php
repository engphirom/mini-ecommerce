<?php
// app/Http/Controllers/Api/CheckoutController.php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                 => 'required|string|min:2|max:100',
            'email'                => 'required|email|max:100',
            'phone'                => 'required|string|max:20',
            'address'              => 'required|string|min:5|max:255',
            'items'                => 'required|array|min:1',
            'items.*.product_id'   => 'required|integer|exists:products,product_id',
            'items.*.quantity'     => 'required|integer|min:1|max:99',
        ]);

        $order = DB::transaction(function () use ($data) {
            $products = Product::whereIn('product_id', collect($data['items'])->pluck('product_id'))
                ->get()
                ->keyBy('product_id');

            $total = 0;
            $lines = [];

            foreach ($data['items'] as $item) {
                // Price comes from the DB, never from the browser
                $price    = $products[$item['product_id']]->price;
                $subtotal = $price * $item['quantity'];
                $total   += $subtotal;

                $lines[] = [
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'unit_price' => $price,
                    'subtotal'   => $subtotal,
                ];
            }

            $order = Order::create([
                'customer_name'    => $data['name'],
                'customer_email'   => $data['email'],
                'customer_phone'   => $data['phone'],
                'customer_address' => $data['address'],
                'total_amount'     => $total,
            ]);

            $order->items()->createMany($lines);

            return $order;
        });

        return response()->json([
            'order_id' => $order->order_id,
            'total'    => (float) $order->total_amount,
        ], 201);
    }
}
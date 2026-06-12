<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
  public function store(Request $request)
{
    try {
        foreach ($request->cart as $item) {
            //Find the product by ID
            $product = Product::find($item['id']);

            if ($product) {
                $updatedVariants = [];

                foreach ($product->variants as $variant) {
                    //Match the selected size
                    if ($variant['size'] === ($item['size'] ?? 'N/A')) {
                        if ($variant['quantity'] < $item['quantity']) {
                            return response()->json([
                                'message' => "Not enough stock for {$product->name} - size {$variant['size']}",
                            ], 400);
                        }

                        //Deduct quantity
                        $variant['quantity'] -= $item['quantity'];
                    }

                    $updatedVariants[] = $variant;
                }

                // 💾 Save updated variants back
                $product->variants = $updatedVariants;
                $product->save();
            }

            // 📝 Create the order
            Order::create([
                'vendor_id'        => $item['vendor_id'] ?? null,
                'user_id'          => Auth::id(),
                'delivery_name'    => $request->delivery_name,
                'delivery_address' => $request->delivery_address,
                'delivery_email'   => $request->delivery_email,
                'product_name'     => $item['product_name'] ?? $item['name'] ?? 'Unknown Product',
                'quantity'         => $item['quantity'] ?? 1,
                'total_price'      => ($item['price'] ?? 0) * ($item['quantity'] ?? 1),
                'status'           => 'pending',
                'product_id'       => $item['id'] ?? null,
                'size'             => $item['size'] ?? 'N/A',
            ]);
        }

        return response()->json(['message' => 'Order submitted successfully'], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Something went wrong',
            'error' => $e->getMessage()
        ], 500);
    }
}

    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('vendor')
            ->latest()
            ->get();

        return view('orders.history', compact('orders'));
    }
    public function updateProduct($id,$size,$qty)
    {
        
        $product = Product::where('id', $id)->first();
        if ($product) {
            $updatedVariants = [];

            foreach ($product->variants as $variant) {
                if ($variant['size'] === ($size ?? 'N/A')) {
                    $variant['quantity'] = max(0, $variant['quantity'] - $qty);
                }
                $updatedVariants[] = $variant;
            }
            $product->update([
                'variants' => $updatedVariants, // your logic
                ]);
        }
    }               
}

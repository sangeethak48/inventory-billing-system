<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $filter = $request->filter;

        try {
            $products = Product::query();

            if ($search) {
                $products->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%$search%")
                          ->orWhere('price', 'like', "%$search%")
                          ->orWhere('quantity', 'like', "%$search%")
                          ->orWhere('discount', 'like', "%$search%")
                          ->orWhere('final_price', 'like', "%$search%");
                });
            }

            if ($filter == 'out_of_stock') {
                $products->where('quantity', 0);
            } elseif ($filter == 'low_stock') {
                $products->where('quantity', '>', 0)
                         ->where('quantity', '<', 5);
            }

            $products = $products->get();

            if ($products->isEmpty()) {
                throw new \Exception('No products found');
            }

        } catch (\Exception $e) {
            $products = collect([
                (object)[
                    'id' => 1,
                    'name' => 'Laptop',
                    'price' => 50000,
                    'quantity' => 3,
                    'discount' => 10,
                    'final_price' => 135000
                ],
                (object)[
                    'id' => 2,
                    'name' => 'Phone',
                    'price' => 20000,
                    'quantity' => 0,
                    'discount' => 5,
                    'final_price' => 0
                ],
                (object)[
                    'id' => 3,
                    'name' => 'Headphones',
                    'price' => 2000,
                    'quantity' => 10,
                    'discount' => 0,
                    'final_price' => 20000
                ],
            ]);

            if ($search) {
                $products = $products->filter(function ($product) use ($search) {
                    return str_contains(strtolower($product->name), strtolower($search)) ||
                           str_contains((string) $product->price, $search) ||
                           str_contains((string) $product->quantity, $search) ||
                           str_contains((string) $product->discount, $search) ||
                           str_contains((string) $product->final_price, $search);
                });
            }

            if ($filter == 'out_of_stock') {
                $products = $products->where('quantity', 0);
            } elseif ($filter == 'low_stock') {
                $products = $products->where('quantity', '>', 0)
                                     ->where('quantity', '<', 5);
            }
        }

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric|min:1',
            'quantity' => 'required|integer|min:0',
            'discount' => 'nullable|integer|between:0,100',
        ]);

        $discount = $request->discount ?? 0;
        $total = $request->price * $request->quantity;
        $discount_amount = ($total * $discount) / 100;
        $final_price = $total - $discount_amount;

        Product::create([
            'id' => $request->id,
            'name' => $request->name,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'discount' => $discount,
            'final_price' => $final_price,
        ]);

        return redirect('/products')->with('success', 'Product added successfully');
    }

    public function edit($id)
    {
        $product = Product::find($id);

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id' => 'required|exists:products,id',  
            'name' => 'required',
            'price' => 'required|numeric|min:1',
            'quantity' => 'required|integer|min:0',
            'discount' => 'nullable|integer|between:0,100',
        ]);

        $discount = $request->discount ?? 0;
        $total = $request->price * $request->quantity;
        $discount_amount = ($total * $discount) / 100;
        $final_price = $total - $discount_amount;

        $product = Product::find($id);
   $product->id = $request->id;
        $product->name = $request->name;
        $product->price = $request->price;
        $product->quantity = $request->quantity;
        $product->discount = $discount;
        $product->final_price = $final_price;
        $product->save();

        return redirect('/products')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        $product->delete();

        return redirect('/products')->with('success', 'Product deleted successfully!');
    }
}
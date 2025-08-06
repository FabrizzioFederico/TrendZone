<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', ['cart' => $cart]);
    }

    public function add(Request $request, $productId)
    {
        if (!auth()->check()) {
            return redirect()
                ->route('auth.login')
                ->with('feedback.message', 'Debes iniciar sesión para agregar productos al carrito.')
                ->with('feedback.type', 'danger');
        }

        $product = Product::findOrFail($productId);
        $cart = session()->get('cart', []);

        if ($product->stock <= 0) {
            return back()->with('feedback.message', 'No hay stock disponible para ' . $product->name)
                ->with('feedback.type', 'danger');
        }

        if (isset($cart[$productId])) {
            if ($cart[$productId]['quantity'] >= $product->stock) {
                return redirect()
                    ->back()
                    ->with('feedback.message', 'No hay suficiente stock.');
            }
            $cart[$productId]['quantity'] += 1;
        } else {
            $cart[$productId] = [
                'id' => $product->product_id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image,
                'stock' => $product->stock,
            ];
        }

        session()->put('cart', $cart);
        return redirect()
            ->back()
            ->with('feedback.message', 'Producto agregado al carrito.');
    }

    public function remove($productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        return redirect()
            ->route('cart.index')
            ->with('feedback.message', 'Producto eliminado del carrito.');
    }

    public function update(Request $request, $productId)
    {
        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity');

        if (isset($cart[$productId]) && $quantity > 0) {
            if ($quantity <= $cart[$productId]['stock']) {
                $cart[$productId]['quantity'] = $quantity;
            } else {
                return redirect()
                    ->back()
                    ->with('feedback.message', 'No hay suficiente stock.');
            }
        }

        session()->put('cart', $cart);
        return redirect()
            ->route('cart.index')
            ->with('feedback.message', 'Carrito actualizado.');
    }
}

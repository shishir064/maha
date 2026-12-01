<?php

namespace App\Livewire;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CartItems extends Component
{
    // Increase quantity
    public function increaseQuantity($productId): void
    {
        $product = Product::find($productId);

        if (!$product || $product->hide_price) {
            return;
        }

        if (Auth::check()) {
            $cart = Auth::user()->cart;

            $item = $cart?->items()
                ->where('product_id', $productId)
                ->first();

            if ($item) {
                $item->increment('quantity');
            }

            $this->dispatch('cart-updated');
            return;
        }

        $cart = session()->get('cart', []);
        $id = (string) $productId;

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
            session()->put('cart', $cart);
        }

        $this->dispatch('cart-updated');
    }

    // Decrease quantity
    public function decreaseQuantity($productId): void
    {
        if (Auth::check()) {
            $cart = Auth::user()->cart;

            $item = $cart?->items()
                ->where('product_id', $productId)
                ->first();

            if ($item && $item->quantity > 1) {
                $item->decrement('quantity');
            }

            $this->dispatch('cart-updated');
            return;
        }

        $cart = session()->get('cart', []);
        $id = (string) $productId;

        if (isset($cart[$id]) && $cart[$id]['quantity'] > 1) {
            $cart[$id]['quantity']--;
            session()->put('cart', $cart);
        }

        $this->dispatch('cart-updated');
    }

    // Remove product
    public function removeItem($productId): void
    {
        if (Auth::check()) {
            $cart = Auth::user()->cart;

            $cart?->items()
                ->where('product_id', $productId)
                ->delete();
        } else {
            $cart = session()->get('cart', []);
            $id = (string) $productId;

            unset($cart[$id]);

            session()->put('cart', $cart);
        }

        $this->dispatch('cart-updated');
    }

    // Display cart products
    public function render()
    {
        $items = collect();

        if (Auth::check()) {

            // Logged-in user's database cart
            $cart = Auth::user()
                ->cart()
                ->with('items.product.images')
                ->first();

            if ($cart) {
                $items = $cart->items
                    ->filter(fn ($item) => $item->product)
                    ->map(function ($item) {
                        $product = $item->product;

                        $hidePrice = (bool) $product->hide_price;

                        return [
                            'id' => $product->id,
                            'name' => $product->name,
                            'image' => $product->images->first()?->image,
                            'hide_price' => $hidePrice,
                            'price' => $hidePrice ? 0 : (float) $item->unit_price,
                            'quantity' => (int) $item->quantity,
                            'subtotal' => $hidePrice ? 0 : (float) $item->unit_price * $item->quantity,
                        ];
                    })
                    ->values();
            }

        } else {

            // Guest user's session cart
            $cart = session()->get('cart', []);

            $products = Product::with('images')
                ->whereIn('id', array_keys($cart))
                ->get()
                ->keyBy('id');

            foreach ($cart as $id => $cartItem) {

                $product = $products->get($id);

                if (!$product) {
                    continue;
                }

                $hidePrice = (bool) $product->hide_price;

                $price = $hidePrice ? 0 : (float) ($cartItem['unit_price'] ?? 0);
                $quantity = (int) $cartItem['quantity'];

                $items->push([
                    'id' => $product->id,
                    'name' => $product->name,
                    'image' => $product->images->first()?->image,
                    'hide_price' => $hidePrice,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => $price * $quantity,
                ]);
            }
        }

        // Hidden-price products are excluded from the total
        $total = $items
            ->where('hide_price', false)
            ->sum('subtotal');

        return view('livewire.cart-items', compact('items', 'total'));
    }
}

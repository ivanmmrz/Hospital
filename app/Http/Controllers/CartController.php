<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medication;
use Barryvdh\DomPDF\Facade\Pdf;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        $subtotal = collect($cart)->sum(
            fn($item) =>
            $item['price'] * $item['quantity']
        );

        $iva = $subtotal * 0.16;
        $shipping = $subtotal > 0 ? 10 : 0;
        $total = $subtotal + $iva + $shipping;

        return view('cart.index', compact(
            'cart',
            'subtotal',
            'iva',
            'shipping',
            'total'
        ));
    }

    public function add(Request $request, Medication $medication)
    {
        $quantity = (int) $request->input('quantity', 0);

        if ($quantity <= 0) {
            return back()->with('error', 'Selecciona una cantidad válida.');
        }

        if ($quantity > $medication->stock) {
            return back()->with('error', 'Cantidad no disponible en stock.');
        }

        $cart = session()->get('cart', []);

        $cart[$medication->id] = [
            'id' => $medication->id,
            'name' => $medication->name,
            'dosage' => $medication->dosage,
            'price' => $medication->price,
            'quantity' => $quantity,
            'stock' => $medication->stock,
        ];

        session()->put('cart', $cart);

        return back()->with('success', 'Producto agregado al carrito.');
    }

    public function update(Request $request, Medication $medication)
    {
        $quantity = (int) $request->input('quantity', 1);

        $cart = session()->get('cart', []);

        if (!isset($cart[$medication->id])) {
            return back();
        }

        if ($quantity <= 0) {
            unset($cart[$medication->id]);
        } else {
            $cart[$medication->id]['quantity'] = min(
                $quantity,
                $medication->stock
            );
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Carrito actualizado.');
    }

    public function remove(Medication $medication)
    {
        $cart = session()->get('cart', []);

        unset($cart[$medication->id]);

        session()->put('cart', $cart);

        return back()->with('success', 'Producto eliminado del carrito.');
    }

    public function clear()
    {
        session()->forget('cart');

        return back()->with('success', 'Carrito vaciado.');
    }

    public function invoice()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('medications.index')
                ->with('error', 'El carrito está vacío.');
        }

        $subtotal = collect($cart)->sum(
            fn($item) =>
            $item['price'] * $item['quantity']
        );

        $iva = $subtotal * 0.16;
        $shipping = 10;
        $total = $subtotal + $iva + $shipping;

        $user = auth()->user();
        $invoiceNumber = 'FAC-' . now()->format('Ymd-His');

        $pdf = Pdf::loadView('cart.invoice', compact(
            'cart',
            'subtotal',
            'iva',
            'shipping',
            'total',
            'user',
            'invoiceNumber'
        ));

        session()->forget('cart');

        return $pdf->download("factura-$invoiceNumber.pdf");
    }
}
<link rel="stylesheet" href="{{ asset('css/cart.css') }}">

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl tracking-widest">
            CARRITO DE COMPRAS
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="cart-wrapper">

            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if(empty($cart))
                <div class="card cart-empty text-center">
                    <p class="text-muted cart-empty-text">
                        Tu carrito está vacío.
                    </p>

                    <a href="{{ route('medications.index') }}" class="cart-action">
                        Ir a farmacia
                    </a>
                </div>
            @else

                <div class="card">
                    <table>
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Precio</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($cart as $item)
                                <tr>
                                    <td>
                                        <p class="product-name">
                                            {{ $item['name'] }}
                                        </p>

                                        @if(!empty($item['dosage']))
                                            <p class="product-meta">
                                                Dosis: {{ $item['dosage'] }}
                                            </p>
                                        @endif
                                    </td>

                                    <td>
                                        ${{ number_format($item['price'], 2) }}
                                    </td>

                                    <td>
                                        <form action="{{ route('cart.update', $item['id']) }}" method="POST"
                                            class="qty-control">
                                            @csrf

                                            <input type="number" name="quantity" min="1" max="{{ $item['stock'] }}"
                                                value="{{ $item['quantity'] }}">

                                            <button type="submit" class="btn-update">
                                                Actualizar
                                            </button>
                                        </form>
                                    </td>

                                    <td>
                                        ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                    </td>

                                    <td class="text-right">
                                        <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="button-delete">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

                    <div>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            <button type="submit" class="button-secondary">
                                Vaciar carrito
                            </button>
                        </form>

                        <a href="{{ route('medications.index') }}" class="block mt-6 text-muted">
                            ← Seguir comprando
                        </a>
                    </div>

                    <div class="card summary">
                        <h3>
                            Resumen de compra
                        </h3>

                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>

                        <div class="summary-row">
                            <span>IVA (16%)</span>
                            <span>${{ number_format($iva, 2) }}</span>
                        </div>

                        <div class="summary-row">
                            <span>Envío</span>
                            <span>${{ number_format($shipping, 2) }}</span>
                        </div>

                        <div class="summary-row summary-total">
                            <span>Total</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>

                        <form action="{{ route('cart.invoice') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-checkout w-full mt-8">
                                Finalizar compra
                            </button>
                        </form>
                    </div>

                </div>

            @endif

        </div>
    </div>
</x-app-layout>
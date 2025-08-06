<x-layout>
    <x-slot:title>Carrito de Compras</x-slot:title>

    <div class="container my-5">
        <h1 class="mb-4">Tu Carrito</h1>

        @if (empty($cart))
            <div class="alert alert-info">El carrito está vacío.</div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Total</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cart as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if ($item['image'])
                                            <img src="{{ Storage::url($item['image']) }}" width="50" class="me-3">
                                        @endif
                                        {{ $item['name'] }}
                                    </div>
                                </td>
                                <td>${{ $item['price'] }}</td>
                                <td>
                                    <form action="{{ route('cart.update', $item['id']) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['stock'] }}" class="form-control" style="width: 70px;">
                                    </form>
                                </td>
                                <td>${{ $item['price'] * $item['quantity'] }}</td>
                                <td>
                                    <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="text-end">
                <h4>Total: ${{ array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart)) }}</h4>
                <a href="#" class="btn btn-primary">Finalizar Compra</a>
            </div>
        @endif
    </div>
</x-layout>
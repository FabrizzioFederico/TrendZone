<x-layout>

    <x-slot:title>Detalle del Producto {{ $product->name }}</x-slot:title>

    <div class="delete-container">
        <div class="delete-card">
            <div class="delete-header">
                <i class="bi bi-exclamation-octagon-fill"></i>
                <h2>Confirmar Eliminación</h2>
                <p>Esta acción no se puede deshacer</p>
            </div>

            <div class="delete-body">
                <div class="product-details">
                    <dl class="detail-list">
                        <dt>ID:</dt>
                        <dd>{{ $product->product_id }}</dd>

                        <dt>Nombre:</dt>
                        <dd>{{ $product->name }}</dd>

                        <dt>Precio:</dt>
                        <dd>${{ number_format($product->price, 2) }}</dd>

                        <dt>Stock:</dt>
                        <dd>{{ $product->stock }}</dd>

                        @if ($product->description)
                            <dt>Descripción:</dt>
                            <dd>{{ $product->description }}</dd>
                        @endif
                    </dl>
                    @if ($product->image)
                        <div class="product-image">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                                alt="{{ $product->name }}" class="img-fluid">
                        </div>
                    @else
                        <p>Sin Imagen.</p>
                    @endif
                </div>

                <form action="{{ route('products.destroy', ['id' => $product->product_id]) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-button">
                        <i class="bi bi-trash3-fill"></i> Confirmar Eliminación
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layout>

<x-layout>

    <x-slot:title>Detalle de {{ $product->name }}</x-slot:title>

    <div class="product-detail-wrapper">


        <div class="product-content">
            <div class="product-image-container">
                @if ($product->image)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}" alt="{{ $product->name }}"
                        class="img-fluid">
                @else
                    <p>Sin Imagen.</p>
                @endif
            </div>

            <div class="product-specs">
                <h1 class="product-title">{{ $product->name }}</h1>
                <dl class="specs-list">
                    <div class="spec-item">
                        <dt>Precio</dt>
                        <dd>${{ $product->price }}</dd>
                    </div>
                    <div class="spec-item">
                        <dt>Talle</dt>
                        <dd>{{ $product->size }}</dd>
                    </div>
                    <div class="spec-item">
                        <dt>Stock</dt>
                        <dd>{{ $product->stock }}</dd>
                    </div>
                </dl>

                @if ($product->stock > 0)
                    <form action="{{ route('cart.add', $product->product_id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-cart-plus"></i> Agregar al carrito
                        </button>
                    </form>
                @else
                    <div class="alert alert-danger mb-0">
                        <i class="bi bi-exclamation-triangle"></i> No hay stock disponible
                    </div>
                @endif
            </div>
        </div>

        <div class="product-description">
            <h2 class="description-title">Descripción</h2>
            <div class="description-text">{{ $product->description }}</div>
        </div>
    </div>


</x-layout>

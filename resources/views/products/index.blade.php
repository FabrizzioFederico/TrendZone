<x-layout>

    <x-slot:title>Featured</x-slot:title>
    <h1 class="m-3">Listado de Productos</h1>

    <section class="m-3">
        <h2>Buscador</h2>

        <form action="{{ route('products.index') }}" method="get">
            <div class="d-flex gap-3 align-items-end mb-3">
                <div class="">
                    <label for="s-name" class="form-label">Título</label>
                    <input type="search" name="s-name" id="s-name" class="form-control"
                        value="{{ $searchParams['s-name'] }}">
                </div>
                <div>
                    <label for="s-category" class="form-label">Categorías</label>
                    <select name="s-category" id="s-category" class="form-control">
                        <option value="">Todas</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->category_id }}" @selected(request('s-category') == $category->category_id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Buscar</button>
        </form>
    </section>

    @if (!empty($searchParams['s-name']))
        <p class="m-3 fst-italic">
            Mostrando los resultados de la búsqueda para el término:
            <b>{{ $searchParams['s-name'] }}</b>
        </p>
    @endif

    @if ($products->isNotEmpty())
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4 m-3">
            @foreach ($products as $product)
                <a href="{{ route('products.view', ['id' => $product->product_id]) }}" class="link-carta">
                    <div
                        class="card h-100 shadow-sm border-0 overflow-hidden position-relative transition-all carta-pointer">


                        <div class="card-img-container">
                            @if ($product->image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                                    alt="{{ $product->name }}" class="card-img-zoom">
                            @else
                                <div class="card-img-placeholder">
                                    <i class="fas fa-tshirt fa-3x text-muted"></i>
                                </div>
                            @endif
                        </div>


                        <div class="position-absolute top-0 end-0 m-2">
                            @foreach ($product->categories as $category)
                                <span class="badge bg-dark bg-opacity-75">{{ $category->name }}</span>
                            @endforeach
                        </div>


                        <div class="card-body p-3">
                            <h6 class="card-title fw-bold mb-1">{{ $product->name }}</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">${{ number_format($product->price, 2) }}</span>
                                @if ($product->stock <= 0)
                                    <span class="badge bg-danger bg-opacity-5 small">AGOTADO</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        {{ $products->links() }}
    @else
        <p class="m-3">No se encontraron resultados con los criterios de búsqueda ingresados.</p>
    @endif
</x-layout>

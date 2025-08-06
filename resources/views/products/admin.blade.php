<x-layout>

    <x-slot:title>Admin - Productos</x-slot:title>
    <h1 class="m-3">Panel Admin (Productos)</h1>

    @auth
        <p><a class="btn btn-primary m-3" href="{{ route('products.create') }}">Publicar un Producto</a></p>
    @endauth

    <section class="m-3">
        <h2>Buscador</h2>

        <form action="{{ route('products.admin') }}" method="get">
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
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4 m-3 pb-5">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Stock</th>
                        <th scope="col">Talla</th>
                        <th scope="col">Género</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <th scope="row">{{ $product->product_id }}</th>
                            <td>{{ $product->name }}</td>
                            <td>{{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>{{ $product->size }}</td>
                            <td>{{ $product->gender->name }}</td>
                            <td>
                                <a href="{{ route('products.view', ['id' => $product->product_id]) }}"
                                    class="btn btn-sm btn-primary">
                                    Ver</a>
                                <a href="{{ route('products.edit', ['id' => $product->product_id]) }}"
                                    class="btn btn-sm btn-secondary">
                                    Editar</a>
                                <a href="{{ route('products.delete', ['id' => $product->product_id]) }}"
                                    class="btn btn-sm btn-danger">
                                    Eliminar</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $products->links() }}
    @else
        <p class="m-3">No se encontraron resultados con los criterios de búsqueda ingresados.</p>
    @endif
</x-layout>

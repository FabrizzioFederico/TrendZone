<?php 
/** @var \Illuminate\Support\ViewErrorBag $errors */
/** @var \App\Models\Product $product */
/** @var \Illuminate\Support\Collection<int, \App\Models\Category> $categories */
$categoryIds = $product->categories->pluck('category_id')->all();
?>

<x-layout>

    <x-slot:title>Editar un Producto {{ $product->name }}</x-slot:title>

    <h1 class="m-3">Editar {{ $product->name }}</h1>
    @if ($errors->any())
        <div class="alert alert-danger m-3">
            La información ingresada contiene errores.
            Por favor, revisá los campos y probá de nuevo
        </div>
    @endif

    <form class="container-xl mb-3" action="{{ route('products.update', ['id' => $product->product_id ]) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nombre</label>
            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid  @enderror"
                @error('name') aria-invalid="true" aria-errormessage="error-name" @enderror
                value="{{ old('name', $product->name) }}">
            @error('name')
                <div id="error-name" class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Precio</label>
            <input type="text" id="price" name="price"
                class="form-control @error('price') is-invalid  @enderror"
                @error('price') aria-invalid="true" aria-errormessage="error-price" @enderror
                value="{{ old('price', $product->price) }}">
            @error('price')
                <div id="error-price" class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="size" class="form-label">Talle</label>
            <input type="text" id="size" name="size" 
            class="form-control @error('size') is-invalid  @enderror"
            @error('size') aria-invalid="true" aria-errormessage="error-size" @enderror
                value="{{ old('size', $product->size) }}">
            @error('size')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="stock" class="form-label">Stock</label>
            <input type="number" id="stock" name="stock" 
            class="form-control @error('stock') is-invalid  @enderror"
            @error('stock') aria-invalid="true" aria-errormessage="error-stock" @enderror
                value="{{ old('stock', $product->stock) }}">
            @error('stock')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Descripción</label>
            <textarea name="description" id="description" class="form-control">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="mb-3">
            @if($product->image)
                <img 
                    src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                    alt="{{$product->name}}"
                    class="img-fluid img-editar"
                >
            @else
                <p>Sin Imagen.</p>
            @endif
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">
                Imagen <span class="small">(Opcional)</span>
            </label>
            <input type="file" id="image" name="image" class="form-control">
        </div>

        <div class="mb-3">
            <label for="gender_fk" class="form-label">
                Género
            </label>
            <select id="gender_fk" name="gender_fk" class="form-control">
                @foreach ($genders as $gender)
                    <option 
                    value="{{ $gender->gender_id }}"
                    @selected($gender->gender_fk == old('gender_fk', $product->gender_fk))
                    >
                        {{$gender->name }} ({{ $gender->abbreviation }})
                    </option>
                @endforeach
            </select>
        </div>

        <fieldset class="mb-3">
            <legend>Categorías</legend>
            @foreach($categories as $category)
                <label class="m-3">
                    <input
                    type="checkbox"
                    name="category_id[]"
                    value="{{ $category->category_id }}"
                    @checked(in_array($category->category_id, old('category_id', $categoryIds)))
                    >
                    {{ $category->name }}
                </label>
            @endforeach
        </fieldset>

        <button type="submit" class="btn btn-primary">Aplicar Cambios</button>

    </form>


</x-layout>

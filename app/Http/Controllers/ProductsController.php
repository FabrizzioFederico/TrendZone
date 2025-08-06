<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Gender;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductsController extends Controller
{
public function index(Request $request)
{
    return $this->productListing($request, 'products.index');
}

public function adminIndex(Request $request)
{
    return $this->productListing($request, 'products.admin');
}

private function productListing(Request $request, string $view)
{
    $productsQuery = Product::with(['gender', 'categories']);

    $searchParams = [
        's-name' => $request->query('s-name'),
        's-category' => $request->query('s-category')
    ];

    if ($searchParams['s-name']) {
        $productsQuery->where('name', 'like', '%' . $searchParams['s-name'] . '%');
    }

    if ($request->filled('s-category')) {
        $productsQuery->whereHas('categories', function ($query) use ($request) {
            $query->where('category_id', $request->input('s-category'));
        });
    }

    $allProducts = $productsQuery->paginate(4)->withQueryString();

    return view($view, [
        'products' => $allProducts,
        'categories' => Category::all(),
        'searchParams' => $searchParams,
    ]);
}

    public function admin()
    {
        $allProducts = Product::with(['gender'])->get();

        return view('products.admin', [
            'products' => $allProducts
        ]);
    }

    public function view(int $id)
    {

        return view('products.view', [
            'product' => Product::findOrFail($id)
        ]);
    }

    public function create()
    {
        return view('products.create', [
            'categories' => Category::orderBy('name')->get(),
            'genders' => Gender::all()
        ]);
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|min:2|max:255',
            'description' => 'required|string|min:10',
            'price' => 'required|numeric|min:0|max:9999.99',
            'stock' => 'required|integer|min:0',
            'size' => 'required|string|max:10',
            'gender_fk' => 'required'
        ], [
            'name.required' => 'El nombre del producto es obligatorio',
            'name.min' => 'El nombre debe tener al menos :min caracteres',
            'name.max' => 'El nombre no puede exceder los 255 caracteres',
            'description.required' => 'La descripción es obligatoria',
            'description.min' => 'La descripción debe tener al menos :min caracteres',
            'price.required' => 'El precio es obligatorio',
            'price.numeric' => 'El precio debe ser un valor numérico',
            'price.min' => 'El precio no puede ser negativo',
            'price.max' => 'El precio no puede exceder $9999.99',
            'stock.required' => 'El stock es obligatorio',
            'stock.integer' => 'El stock debe ser un número entero',
            'stock.min' => 'El stock no puede ser negativo',
            'size.required' => 'La talla es obligatoria',
            'size.max' => 'La talla no puede exceder los 10 caracteres',
            'gender_fk.required' => 'El género del producto es obligatorio'
        ]);

        $input = $request->all();

        if ($request->hasFile('image')) {
            $input['image'] = $request->file('image')->store('images', 'public');
        }

        $product = Product::create($input);
        $product->categories()->attach($input['category_id'] ?? []);

        return redirect()
            ->route('products.admin')
            ->with('feedback.message', 'El producto <b>' . e($request->name) . '</b> se agregó exitosamente');
    }

    public function delete(int $id)
    {

        return view('products.delete', [
            'product' => Product::findOrFail($id)
        ]);
    }

    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);

        $product->categories()->detach();
        $product->delete($id);

        if ($product->image) {
            Storage::delete($product->image);
        }

        return redirect()
            ->route('products.admin')
            ->with('feedback.message', 'el producto <b>' . e($product->name) . '</b> se Eliminó exitosamente');
    }

    public function edit(int $id)
    {

        return view('products.edit', [
            'product' => product::findOrFail($id),
            'genders' => Gender::all(),
            'categories' => Category::orderBy('name')->get()
        ]);
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'name' => 'required|min:2|max:255',
            'description' => 'required|string|min:10',
            'price' => 'required|numeric|min:0|max:9999.99',
            'stock' => 'required|integer|min:0',
            'size' => 'required|string|max:10'
        ], [
            'name.required' => 'El nombre del producto es obligatorio',
            'name.min' => 'El nombre debe tener al menos :min caracteres',
            'name.max' => 'El nombre no puede exceder los 255 caracteres',
            'description.required' => 'La descripción es obligatoria',
            'description.min' => 'La descripción debe tener al menos :min caracteres',
            'price.required' => 'El precio es obligatorio',
            'price.numeric' => 'El precio debe ser un valor numérico',
            'price.min' => 'El precio no puede ser negativo',
            'price.max' => 'El precio no puede exceder $9999.99',
            'stock.required' => 'El stock es obligatorio',
            'stock.integer' => 'El stock debe ser un número entero',
            'stock.min' => 'El stock no puede ser negativo',
            'size.required' => 'La talla es obligatoria',
            'size.max' => 'La talla no puede exceder los 10 caracteres'
        ]);

        $product = Product::findOrFail($id);

        $input = $request->except(['_token', '_method']);
        $oldImage = $product->image;

        if ($request->hasFile('image')) {
            $input['image'] = $request->file('image')->store('images', 'public');
        }

        $product->update($input);
        $product->categories()->sync($request->input('category_id', []));

        if ($request->hasFile('image') && $oldImage) {
            Storage::delete($oldImage);
        }

        return redirect()
            ->route('products.admin')
            ->with('feedback.message', 'el producto <b>' . e($request->name) . '</b> se actualizo exitosamente');
    }
}

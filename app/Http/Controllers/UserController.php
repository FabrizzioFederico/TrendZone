<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function signup()
    {
        return view('auth.signup');
    }

    public function admin(Request $request)
    {
        $usersQuery = User::query();

        $searchParams = [
            's-name' => $request->query('s-name'),

        ];

        if (!empty($searchParams['s-name'])) {
            $usersQuery->where('name', 'like', '%' . $searchParams['s-name'] . '%');
        }


        $users = $usersQuery->paginate(4)->withQueryString();

        return view('users.admin', [
            'users' => $users,
            'searchParams' => $searchParams,
        ]);
    }

    public function view(int $id)
    {
        return view('users.view', [
            'user' => User::findOrFail($id)
        ]);
    }

    public function create()
    {
        return view('users.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8'
        ], [
            'name.required' => 'El nombre del usuario es obligatorio',
            'name.min' => 'El nombre debe tener al menos :min caracteres',
            'name.max' => 'El nombre no puede exceder los 255 caracteres',
            'email.required' => 'El mail del usuario es obligatorio',
            'email.unique' => 'Este email ya está registrado',
            'password.required' => 'La contraseña del usuario es obligatorio',
            'password.min' => 'La contraseña debe tener al menos :min caracteres'
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password'])
        ]);

        Auth::login($user);

        return redirect()
            ->route('products.index')
            ->with('feedback.message', 'Usuario creado exitosamente');
    }


    public function show(int $id)
    {
        return view('users.show', [
            'user' => User::findOrFail($id)
        ]);
    }

    public function editProfile()
    {
        return view('users.profile', [
            'user' =>  Auth::user()
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8'
        ], [
            'name.required' => 'El nombre es obligatorio',
            'email.required' => 'El correo electrónico es obligatorio',
            'email.unique' => 'Este correo ya está en uso',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres'
        ]);


        $user->name = $request->name;
        $user->email = $request->email;


        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        /** @var \App\Models\User $user */
        $user->save();

        return redirect()
            ->route('users.profile')
            ->with('feedback.message', 'Tu perfil se actualizó correctamente.');
    }


    public function edit(int $id)
    {
        return view('users.edit', [
            'user' => User::findOrFail($id)
        ]);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email'
        ], [
            'name.required' => 'El nombre del usuario es obligatorio',
            'name.min' => 'El nombre debe tener al menos :min caracteres',
            'name.max' => 'El nombre no puede exceder los 255 caracteres',
            'email.required' => 'El mail del usuario es obligatorio'
        ]);

        $user = User::findOrFail($id);
        $input = $request->all();

        $user->update($input);

        return redirect()
            ->route('users.admin')
            ->with('feedback.message', 'el usuario <b>' . e($user->name) . '</b> actualizado exitosamente');
    }

    public function delete(int $id)
    {

        return view('users.delete', [
            'user' => User::findOrFail($id)
        ]);
    }

    public function destroy(int $id)
    {

        $user = User::findOrFail($id);
        $user->delete($id);

        return redirect()
            ->route('users.admin')
            ->with('feedback.message', 'el usuario <b>' . e($user->name) . '</b> se Eliminó exitosamente');
    }
}

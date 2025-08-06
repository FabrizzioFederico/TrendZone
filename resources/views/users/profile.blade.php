<x-layout>

    <x-slot:title>Editar Perfil {{ $user->name }}</x-slot:title>

    <h1 class="m-3">Editar Perfil {{ $user->name }}</h1>
    @if ($errors->any())
        <div class="alert alert-danger m-3">
            La información ingresada contiene errores.
            Por favor, revisá los campos y probá de nuevo
        </div>
    @endif

    <form class="container-xl mb-3" action="{{ route('users.updateProfile') }}" method="post">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nombre</label>
            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid  @enderror"
                @error('name') aria-invalid="true" aria-errormessage="error-name" @enderror value="{{ old('name', $user->name) }}">
            @error('name')
                <div id="error-name" class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email"
                class="form-control @error('email') is-invalid  @enderror"
                @error('email') aria-invalid="true" aria-errormessage="error-email" @enderror
                value="{{ old('email', $user->email) }}">
            @error('email')
                <div id="error-name" class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" id="password" name="password"
                class="form-control @error('password') is-invalid  @enderror"
                @error('password') aria-invalid="true" aria-errormessage="error-password" @enderror
                value="{{ old('password') }}">
            @error('password')
                <div id="error-password" class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Aplicar Cambios</button>

    </form>


</x-layout>

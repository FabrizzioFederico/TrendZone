<x-layout>
    <x-slot:title>Iniciar Sesión</x-slot:title>

    <div class="container">
        <div class="row justify-content-center m-5">
            <div class="col-12 col-md-6 col-lg-4">


                <h1 class="text-center mb-4">Iniciar Sesión</h1>


                <form action="{{ route('auth.authenticate') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                            value="{{ old('email') }}">
                        @error('email')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" id="password" name="password" class="form-control">
                        @error('password')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="text-center">
                        <button type="submit" class="btn btn-primary w-100">Ingresar</button>
                    </div>
                </form>

                <p class="mt-3 text-center">
                    ¿No tenés cuenta aún?
                    <a href="{{route('user.signup')}}" class="text-primary text-decoration-none">Crear Cuenta</a>
                </p>

            </div>
        </div>
    </div>
</x-layout>

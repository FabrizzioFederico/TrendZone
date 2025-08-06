<x-layout>

    <x-slot:title>Admin - Usuarios</x-slot:title>
    <h1 class="m-3">Panel Admin (Usuarios)</h1>

    <section class="m-3">
        <h2>Buscador</h2>

        <form action="{{ route('users.admin') }}" method="get">
            <div class="d-flex gap-3 align-items-end mb-3">
                <div class="">
                    <label for="s-name" class="form-label">Nombre</label>
                    <input type="search" name="s-name" id="s-name" class="form-control"
                        value="{{ $searchParams['s-name'] }}">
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

    @if ($users->isNotEmpty())
    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4 m-3 pb-5">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Email</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <th scope="row">{{ $user->id }}</th>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <a href="{{ route('users.view', ['id' => $user->id]) }}" class="btn btn-sm btn-primary">
                                Ver</a>
                            <a href="{{ route('users.edit', ['id' => $user->id]) }}" class="btn btn-sm btn-secondary">
                                Editar</a>
                            <a href="{{ route('users.delete', ['id' => $user->id]) }}" class="btn btn-sm btn-danger">
                                Eliminar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
    @else
        <p class="m-3">No se encontraron resultados con los criterios de búsqueda ingresados.</p>
    @endif

</x-layout>

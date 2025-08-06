<x-layout>

    <x-slot:title>Detalle del Usuario {{ $user->name }}</x-slot:title>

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
                        <dd>{{ $user->id }}</dd>

                        <dt>Nombre:</dt>
                        <dd>{{ $user->name }}</dd>

                        <dt>Email:</dt>
                        <dd>{{ $user->email }}</dd>
                    </dl>
                </div>

                <form action="{{ route('users.destroy', ['id' => $user->id]) }}" method="POST">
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

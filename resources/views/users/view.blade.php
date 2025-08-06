<x-layout>

    <x-slot:title>Detalle de  {{ $user->name }}</x-slot:title>

    <div class="product-detail-wrapper">
        

        <div class="product-content">
            <div class="product-specs">
                <h1 class="product-title">{{ $user->name }}</h1>
                <dl class="specs-list">
                    <div class="spec-item">
                        <dt>ID</dt>
                        <dd>{{ $user->id }}</dd>
                    </div>
                    <div class="spec-item">
                        <dt>Nombre</dt>
                        <dd>{{ $user->name }}</dd>
                    </div>
                    <div class="spec-item">
                        <dt>Email</dt>
                        <dd>{{ $user->email }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>


</x-layout>

<x-layout>
    <x-slot:title> Acerca de Nosotros </x-slot:title>

    <h1 class="mb-3 text-center py-5">Acerca de Nosotros</h1>

    <div class="container-xl">
        <div class="row my-3 align-items-center">
            <div class="col-md-6"><img class="img-fluid" src="{{ asset('images/TrendZone.webp') }}" alt="Imagen TrendZone">
            </div>
            <div class="col-md-6 mt-5 mt-md-0">
                <p class="text-about fs-5">TrendZone es una tienda moderna y especializada en ropa deportiva que destaca
                    por su diseño elegante y minimalista. Su fachada presenta un letrero llamativo en letras blancas
                    sobre un fondo oscuro, transmitiendo una imagen profesional y contemporánea.</p>
                <p class="text-about fs-5">Al ingresar, los clientes encuentran un espacio ordenado con iluminación
                    brillante que resalta la calidad y variedad de los productos. La ropa está organizada por colores y
                    categorías, desde camisetas deportivas hasta conjuntos completos para entrenamiento. Maniquíes
                    estratégicamente colocados exhiben atuendos atractivos y funcionales, pensados tanto para el deporte
                    como para un estilo de vida activo y moderno.</p>
            </div>
        </div>

        <div class="mb-3">
            <h2 class="text-center py-5">¿Dónde nos Encontramos?</h2>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1951.9381063774736!2d-58.36545031477969!3d-34.63561816912086!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x95a334b6925e5473%3A0x1ca5b2748858b40d!2sEstadio%20Alberto%20J.%20Armando!5e0!3m2!1ses!2sar!4v1746335240666!5m2!1ses!2sar"
                width="1300" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        <div class="mb-5">
            <h3 class="text-center py-5">Colaboradores</h3>
            <div class="js-carousel-container">
                <div class="js-carousel">
                    <img src="{{ asset('images/logo-nike.png') }}" alt="Logo Nike">
                    <img src="{{ asset('images/logo-adidas.png') }}" alt="Logo Adidas">
                    <img src="{{ asset('images/logo-puma.png') }}" alt="Logo Puma">
                    <img src="{{ asset('images/logo-kappa.png') }}" alt="Logo Kappa">
                    <img src="{{ asset('images/logo-marathon.png') }}" alt="Logo Marathon">
                    <img src="{{ asset('images/logo-reebok.png') }}" alt="Logo Reebok">
                </div>
            </div>
        </div>
    </div>

</x-layout>

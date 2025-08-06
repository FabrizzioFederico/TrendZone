<x-layout>
    <x-slot:title> Home </x-slot:title>

    <div class="swiper mySwiper mb-3">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="{{ asset('images/imagen-5.webp') }}" alt="Imagen Deportiva">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('images/imagen-6.webp') }}" alt="Imagen Deportiva">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('images/imagen-12.webp') }}" alt="Imagen Deportiva">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('images/imagen-7.webp') }}" alt="Imagen Deportiva">
            </div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="autoplay-progress">
            <svg viewBox="0 0 48 48">
                <circle cx="24" cy="24" r="20"></circle>
            </svg>
            <span></span>
        </div>
    </div>

    <h2 class="m-3 text-start fw-bold">Fútbol</h2>
    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4 m-3">
        @php $count = 0; @endphp
        @foreach ($products as $product)
            @if ($count >= 4)
                @break
            @endif
            @foreach ($product->categories as $category)
                @if ($category->name === 'Futbol')
                    @php $count++; @endphp
                    <a href="{{ route('products.view', ['id' => $product->product_id]) }}" class="link-carta">
                        <div
                            class="card h-100 shadow-sm border-0 overflow-hidden position-relative transition-all carta-pointer">


                            <div class="card-img-container">
                                @if ($product->image)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                                        alt="{{ $product->name }}" class="card-img-zoom">
                                @else
                                    <div class="card-img-placeholder">
                                        <i class="fas fa-tshirt fa-3x text-muted"></i>
                                    </div>
                                @endif
                            </div>


                            <div class="position-absolute top-0 end-0 m-2">
                                @foreach ($product->categories as $category)
                                    <span class="badge bg-dark bg-opacity-75">{{ $category->name }}</span>
                                @endforeach
                            </div>


                            <div class="card-body p-3">
                                <h6 class="card-title fw-bold mb-1">{{ $product->name }}</h6>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-primary">${{ number_format($product->price, 2) }}</span>
                                    @if ($product->stock <= 0)
                                        <span class="badge bg-danger bg-opacity-5 small">AGOTADO</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                    @break
                @endif
            @endforeach
        @endforeach
    </div>

    <div class="my-5 d-none d-md-block">
        <a href="https://www.instagram.com/escueladavinci/?hl=es">
            <img class="img-fluid" src="{{ asset('images/instagram.png') }}" alt="Banner TrendZone">
        </a>
    </div>

    <h2 class="m-3 text-start fw-bold">Mujer</h2>
    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4 m-3">
        @php $count = 0; @endphp
        @foreach ($products as $product)
            @if ($count >= 4)
                @break
            @endif
            @if ($product->gender->name === 'Mujer')
                @php $count++; @endphp
                <a href="{{ route('products.view', ['id' => $product->product_id]) }}" class="link-carta">
                    <div
                        class="card h-100 shadow-sm border-0 overflow-hidden position-relative transition-all carta-pointer">


                        <div class="card-img-container">
                            @if ($product->image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                                    alt="{{ $product->name }}" class="card-img-zoom">
                            @else
                                <div class="card-img-placeholder">
                                    <i class="fas fa-tshirt fa-3x text-muted"></i>
                                </div>
                            @endif
                        </div>


                        <div class="position-absolute top-0 end-0 m-2">
                            @foreach ($product->categories as $category)
                                <span class="badge bg-dark bg-opacity-75">{{ $category->name }}</span>
                            @endforeach
                        </div>


                        <div class="card-body p-3">
                            <h6 class="card-title fw-bold mb-1">{{ $product->name }}</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">${{ number_format($product->price, 2) }}</span>
                                @if ($product->stock <= 0)
                                    <span class="badge bg-danger bg-opacity-5 small">AGOTADO</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </a>
            @endif
        @endforeach
    </div>
</x-layout>

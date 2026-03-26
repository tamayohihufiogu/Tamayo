@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="p-5 text-center bg-light rounded-4 shadow-sm" style="background: linear-gradient(135deg, #FFFAF0 0%, #D4AF37 100%);">
                <h1 class="display-4 fw-bold mb-3" style="color: #8B4513;">{{ __('messages.Welcome') }}</h1>
                
                @guest
                    <p class="lead mb-4" style="color: #2E4F2B;">Descubre nuestra increíble selección de productos. Calidad al mejor precio.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('login') }}" class="btn btn-outline-dark btn-lg px-4 rounded-pill border-2" style="color: #8B4513; border-color: #8B4513;">Iniciar Sesión</a>
                        <a href="#productos-section" class="btn btn-lg px-4 rounded-pill shadow-sm" style="background-color: #006400; color: white;">Ver Productos</a>
                    </div>
                @else
                    <h2 class="h3 mb-3" style="color: #2E4F2B;">¡Hola, {{ Auth::user()->name }}!</h2>
                    <p class="lead mb-4" style="color: #8B4513;">Qué bueno verte de nuevo. Sigue explorando nuestro catálogo.</p>
                @endguest
            </div>
        </div>
    </div>

    <div class="row justify-content-center mt-2" id="productos-section">
        <div class="col-md-12">
            <h2 class="text-center fw-bold mb-5 position-relative pb-2" style="color: #8B4513;">
                Nuestros Productos
                <span class="position-absolute bottom-0 start-50 translate-middle-x" style="background-color: #D4AF37; width: 60px; height: 3px; border-radius: 2px;"></span>
            </h2>

            <!-- Filtros de Búsqueda y Ordenamiento -->
            <form method="GET" action="{{ route('tienda') }}" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control" placeholder="Buscar productos..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4">
                        <select name="sort" class="form-select">
                            <option value="">Ordenar por ID...</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Precio: Menor a Mayor</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Precio: Mayor a Menor</option>
                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nombre: A - Z</option>
                            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nombre: Z - A</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn w-100" style="background-color: #D4AF37; color: #fff; border: none;"><i class="bi bi-search"></i> Filtrar</button>
                        <a href="{{ route('tienda') }}" class="btn" style="background-color: #8B4513; color: white;"><i class="bi bi-x-circle"></i></a>
                    </div>
                </div>
            </form>

            <div class="row">
                @forelse($products as $product)
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card" style="background-color: #FFFAEC;">
                            <a href="{{ route('product.details', $product->id) }}" class="text-decoration-none">
                                <div class="position-relative">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 220px; object-fit: cover;">
                                    @else
                                        <div class="card-img-top text-muted d-flex justify-content-center align-items-center" style="height: 220px; background-color: #EEDD82;">
                                            <i class="bi bi-image fs-1 opacity-50" style="color: #8B4513;"></i>
                                        </div>
                                    @endif
                                    <div class="position-absolute top-0 end-0 p-2">
                                        <span class="badge rounded-pill px-3 py-2 shadow-sm" style="background-color: rgba(139, 69, 19, 0.85); color: #fff;">${{ number_format($product->price, 2) }}</span>
                                    </div>
                                </div>
                            </a>
                            <div class="card-body d-flex flex-column p-4">
                                <a href="{{ route('product.details', $product->id) }}" class="text-decoration-none">
                                    <h5 class="card-title fw-bold mb-2" style="color: #006400;">{{ $product->name }}</h5>
                                </a>
                                <a href="{{ route('product.details', $product->id) }}" class="text-decoration-none text-dark flex-grow-1">
                                    <p class="card-text small" style="color: #5C4033; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $product->description }}</p>
                                </a>
                                
                                <div class="mt-3 d-flex flex-column gap-2">
                                    <a href="{{ route('product.details', $product->id) }}" class="btn w-100 rounded-pill fw-semibold shadow-sm" style="background-color: #006400; color: white;">
                                        <i class="bi bi-eye me-1"></i> Ver Detalles
                                    </a>
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn w-100 rounded-pill fw-semibold add-to-cart-btn" style="border-color: #006400; color: #006400; background-color: transparent;" onmouseover="this.style.backgroundColor='#006400'; this.style.color='white';" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#006400';">
                                            <i class="bi bi-cart-plus me-1"></i> Al Carrito
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>No hay productos disponibles por el momento.</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .gap-3 {
        gap: 1rem;
    }
    .d-flex {
        display: flex;
    }
    .product-card {
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        border: 1px solid rgba(0,0,0,0.05) !important;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.1) !important;
    }
    .product-card img {
        transition: transform 0.5s ease;
    }
    .product-card:hover img {
        transform: scale(1.05);
    }
    .add-to-cart-btn {
        transition: all 0.2s;
    }
    .add-to-cart-btn:hover {
        transform: scale(1.02);
    }
</style>
@endpush

@push('scripts')
<script>
@auth
    // Aquí podrías agregar cualquier lógica específica para el usuario auth en el futuro
@endauth

</script>
@endpush

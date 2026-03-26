@extends('layouts.app')

@push('styles')
<style>
    .star-rating i {
        color: #D4AF37; /* Gold */
        font-size: 1.2rem;
    }
    .star-rating i.empty {
        color: #e4e5e9;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('tienda') }}" style="color: #8B4513;">Catálogo</a></li>
            <li class="breadcrumb-item active" aria-current="page" style="color: #2E4F2B;">{{ $product->name }}</li>
        </ol>
    </nav>

    @if(session('success'))
        <div class="alert alert-success bg-opacity-75" style="background-color: #d1e7dd; color: #006400; border-color: #006400;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Product Details -->
    <div class="row mb-5">
        <!-- Image Gallery/Box -->
        <div class="col-md-6 mb-4 mb-md-0">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background-color: #FFFAEC;">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid w-100" alt="{{ $product->name }}" style="object-fit: cover; max-height: 500px;">
                @else
                    <div class="d-flex justify-content-center align-items-center" style="height: 400px; background-color: #EEDD82;">
                        <i class="bi bi-image opacity-50 display-1" style="color: #8B4513;"></i>
                    </div>
                @endif
            </div>
        </div>

        <!-- Info Box -->
        <div class="col-md-6">
            <h1 class="fw-bold mb-3" style="color: #006400;">{{ $product->name }}</h1>
            
            <!-- Average Rating Preview -->
            @php
                $avgRating = $product->reviews->avg('rating');
            @endphp
            <div class="d-flex align-items-center mb-4">
                <div class="star-rating me-2">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= round($avgRating))
                            <i class="bi bi-star-fill"></i>
                        @else
                            <i class="bi bi-star empty"></i>
                        @endif
                    @endfor
                </div>
                <span class="text-muted">({{ $product->reviews->count() }} valoraciones)</span>
            </div>

            <h2 class="display-5 fw-bold mb-4" style="color: #8B4513;">${{ number_format($product->price, 2) }}</h2>
            
            <div class="mb-4 text-secondary">
                <h5 class="fw-bold" style="color: #5C4033;">Descripción</h5>
                <p class="lead fs-6">{{ $product->description }}</p>
            </div>

            <!-- Add to Cart -->
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-grid gap-2 mt-5">
                @csrf
                <button type="submit" class="btn btn-lg rounded-pill shadow-sm" style="background-color: #006400; color: white; border: none;">
                    <i class="bi bi-cart-plus me-2"></i> Añadir al carrito
                </button>
            </form>
        </div>
    </div>

    <!-- Divider -->
    <hr class="my-5" style="border-color: #D4AF37; opacity: 0.5;">

    <!-- Reviews Section -->
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h3 class="fw-bold mb-4 text-center" style="color: #8B4513;">Comentarios y Valoraciones</h3>

            <!-- Review Form -->
            <div class="card border-0 shadow-sm rounded-4 mb-5" style="background-color: #FFFAFC;">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-3" style="color: #2E4F2B;">Deja tu opinión</h5>
                    
                    @auth
                        <form action="{{ route('product.review.store', $product->id) }}" method="POST">
                            @csrf
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #5C4033;">Tu Valoración</label>
                                <select name="rating" class="form-select @error('rating') is-invalid @enderror" required style="border-color: #D4AF37;">
                                    <option value="">Selecciona una calificación...</option>
                                    <option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>5 Estrellas - Excelente</option>
                                    <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>4 Estrellas - Muy Bueno</option>
                                    <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>3 Estrellas - Promedio</option>
                                    <option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>2 Estrellas - Malo</option>
                                    <option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>1 Estrella - Pésimo</option>
                                </select>
                                @error('rating')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #5C4033;">Comentario</label>
                                <textarea name="comment" rows="3" class="form-control @error('comment') is-invalid @enderror" required style="border-color: #D4AF37;" placeholder="¿Qué te pareció este producto?">{{ old('comment') }}</textarea>
                                @error('comment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn rounded-pill px-4 shadow-sm text-white" style="background-color: #8B4513;">Publicar Comentario</button>
                        </form>
                    @else
                        <div class="alert alert-warning border-0" style="background-color: #FFF3CD; color: #856404;">
                            Necesitas <a href="{{ route('login') }}" class="alert-link">iniciar sesión</a> para dejar un comentario.
                        </div>
                    @endauth
                </div>
            </div>

            <!-- List of Reviews -->
            <div class="reviews-list">
                @forelse($product->reviews()->latest()->get() as $review)
                    <div class="card border-0 shadow-sm rounded-3 mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold mb-0" style="color: #006400;">{{ $review->user->name }}</h6>
                                <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="star-rating mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <i class="bi bi-star-fill"></i>
                                    @else
                                        <i class="bi bi-star empty"></i>
                                    @endif
                                @endfor
                            </div>
                            <p class="card-text text-secondary mb-0">{{ $review->comment }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted fst-italic my-5">Aún no hay reseñas para este producto. ¡Sé el primero en opinar!</p>
                @endforelse
            </div>
            
        </div>
    </div>
</div>
@endsection

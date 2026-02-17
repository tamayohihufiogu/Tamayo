@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('messages.Welcome') }}</div>

                <div class="card-body">
                    @guest
                        <h4>Bienvenido invitado!!!</h4>
                        {{-- <p class="mb-4">Por favor, inicia sesión para acceder al menú principal.</p> --}}
                        <p class="mt-4">Aquí puedes acceder a la información de contenido público</p>
                    @else
                        <h4>¡Hola, {{ Auth::user()->name }} !</h4>
                        <p class="mb-4">Has iniciado sesión correctamente.</p>
                        <p class="mb-4">En breve serás redireccionado...</p>
                        <a href="{{ route('home') }}" class="btn btn-primary">{{ __('Ir al Menú Principal') }}</a>
                    @endguest
                </div>
            </div>

            
        </div>
    </div>

    <div class="row justify-content-center mt-4">
        <div class="col-md-12">
            <h2 class="text-center mb-4">Nuestros Productos</h2>
            <div class="row">
                @forelse($products as $product)
                    <div class="col-md-3 mb-4">
                        <div class="card h-100">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-secondary text-white d-flex justify-content-center align-items-center" style="height: 200px;">
                                    <span>Sin imagen</span>
                                </div>
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text text-truncate">{{ $product->description }}</p>
                                <p class="card-text fw-bold">${{ number_format($product->price, 2) }}</p>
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
    .card {
        transition: all 0.3s ease;
    }
    .card:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
</style>
@endpush

@push('scripts')
<script>
@auth
    // redireccinar a home en 5 segs
    setTimeout(function() {
        window.location.href = "{{ route('home') }}";
    }, 2000);
@endauth

</script>
@endpush

@extends('layouts.app')

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #FFFAF0 0%, #D4AF37 100%);
        padding: 100px 0;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .feature-icon {
        background-color: #006400;
        color: white;
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin: 0 auto 1.5rem;
        font-size: 2rem;
        box-shadow: 0 4px 10px rgba(0, 100, 0, 0.2);
    }
    .about-card {
        border: none;
        background-color: #FFFAEC;
        border-radius: 1rem;
        transition: transform 0.3s ease;
    }
    .about-card:hover {
        transform: translateY(-5px);
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="hero-section text-center position-relative overflow-hidden">
                <i class="bi bi-dice-5 position-absolute opacity-10" style="font-size: 15rem; color: #8B4513; top: -50px; left: -20px; transform: rotate(-15deg);"></i>
                <i class="bi bi-puzzle position-absolute opacity-10" style="font-size: 12rem; color: #8B4513; bottom: -20px; right: -20px; transform: rotate(15deg);"></i>
                
                <h1 class="display-3 fw-bold mb-4 position-relative z-index-1" style="color: #8B4513;">
                    Artesanía en<br>Juegos de Mesa
                </h1>
                
                <p class="lead mb-5 position-relative z-index-1 mx-auto" style="color: #2E4F2B; max-width: 700px; font-size: 1.25rem;">
                    Creando experiencias inolvidables a través de la madera noble y el diseño tradicional. Cada pieza es tallada, lijada y pintada meticulosamente a mano para tu disfrute en familia.
                </p>
                
                <div class="d-flex justify-content-center gap-4 position-relative z-index-1">
                    <a href="{{ route('tienda') }}" class="btn btn-lg px-5 rounded-pill shadow-sm fs-5" style="background-color: #006400; color: white;">
                        <i class="bi bi-shop me-2"></i> Ver Catálogo
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Features / Highlights -->
    <div class="row text-center mb-5 pb-4" id="conocenos">
        <div class="col-12 mb-5">
            <h2 class="fw-bold position-relative d-inline-block pb-3" style="color: #8B4513;">
                Nuestro Compromiso
                <span class="position-absolute bottom-0 start-50 translate-middle-x" style="background-color: #D4AF37; width: 80px; height: 4px; border-radius: 2px;"></span>
            </h2>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card about-card h-100 p-4 shadow-sm">
                <div class="feature-icon">
                    <i class="bi bi-tree"></i>
                </div>
                <h4 class="fw-bold mb-3" style="color: #006400;">Madera Sustentable</h4>
                <p style="color: #5C4033;">Trabajamos apoyando a aserraderos certificados y locales, asegurándonos de que cada juego provenga de fuentes ambientalmente responsables.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card about-card h-100 p-4 shadow-sm">
                <div class="feature-icon">
                    <i class="bi bi-hammer"></i>
                </div>
                <h4 class="fw-bold mb-3" style="color: #006400;">100% Hecho a Mano</h4>
                <p style="color: #5C4033;">Nuestros artesanos dedican horas a tallar y pulir los tableros y las piezas, brindándote una calidad excepcional que las máquinas no pueden replicar.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card about-card h-100 p-4 shadow-sm">
                <div class="feature-icon">
                    <i class="bi bi-people"></i>
                </div>
                <h4 class="fw-bold mb-3" style="color: #006400;">Uniendo Familias</h4>
                <p style="color: #5C4033;">Creemos firmemente en el poder de convivir desconectados de las pantallas. Nuestros juegos están diseñados para durar generaciones.</p>
            </div>
        </div>
    </div>

    <!-- Story Section -->
    <div class="row align-items-center bg-light rounded-4 shadow-sm p-4 p-md-5 mb-5" style="border-left: 8px solid #D4AF37;">
        <div class="col-md-6 mb-4 mb-md-0">
            <h3 class="fw-bold mb-4" style="color: #8B4513;">Nuestra Historia</h3>
            <p style="color: #2E4F2B; font-size: 1.1rem; line-height: 1.8;">
                Todo comenzó en un pequeño taller familiar en el año 2018. Movidos por la nostalgia de los domingos por la tarde jugando ajedrez y dominó, decidimos rescatar la magia de los juegos de mesa clásicos. 
            </p>
            <p style="color: #2E4F2B; font-size: 1.1rem; line-height: 1.8;">
                Hoy en día, **Daniel Tamayo** y su equipo de talentosos carpinteros continúan elaborando cada tablero con el mismo cariño y atención al detalle del primer día. Al comprar con nosotros, te llevas una pieza única e irrepetible de arte utilitario.
            </p>
            <a href="{{ route('tienda') }}" class="btn mt-3 px-4 py-2 rounded-pill fw-bold text-white shadow-sm" style="background-color: #8B4513;">
                Descubre nuestra Colección <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
        <div class="col-md-6 text-center">
            <div class="p-4 rounded-4" style="background-color: #FFFAEC;">
                <i class="bi bi-award display-1" style="color: #D4AF37;"></i>
                <h4 class="mt-3 fw-bold" style="color: #006400;">Calidad de Herencia</h4>
                <p class="text-muted small">Materiales premium y acabados duraderos</p>
            </div>
        </div>
    </div>
</div>
@endsection

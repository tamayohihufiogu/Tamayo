@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="text-primary mb-0"><i class="bi bi-bag-check me-2"></i>Mis Compras</h2>
            <p class="text-muted mt-2">Revisa el historial de todos tus pedidos.</p>
        </div>
    </div>

    @if($orders->isEmpty())
        <div class="alert alert-info d-flex align-items-center" role="alert">
            <i class="bi bi-info-circle flex-shrink-0 me-2 fs-4"></i>
            <div>
                Aún no has realizado ninguna compra. <a href="{{ route('tienda') }}" class="alert-link">¡Visita nuestra tienda!</a>
            </div>
        </div>
    @else
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nº Orden</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Total</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td><span class="fw-bold">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span></td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="badge rounded-pill bg-success px-3">{{ ucfirst($order->status) }}</span>
                                    </td>
                                    <td class="fw-bold">${{ number_format($order->total, 2) }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Ver Detalles
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

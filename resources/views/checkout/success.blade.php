@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center mt-4">
            <h2 class="text-success mb-3"><i class="bi bi-check-circle-fill"></i> ¡Pago Exitoso!</h2>
            <p class="lead">Gracias por tu compra. Hemos procesado tu pedido correctamente.</p>
            
            <div class="card shadow-sm mt-4 text-start">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recibo de Orden</h5>
                    <small class="text-muted">{{ $date }}</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead>
                                <tr class="border-bottom">
                                    <th>Descripción</th>
                                    <th class="text-center">Cant</th>
                                    <th class="text-end">Importe</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($receipt as $item)
                                    <tr>
                                        <td>{{ $item['name'] }}</td>
                                        <td class="text-center">{{ $item['quantity'] }}</td>
                                        <td class="text-end">${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="border-top">
                                    <th colspan="2" class="text-end">Total Pagado:</th>
                                    <th class="text-end border-top">${{ number_format($total, 2) }} USD</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-center py-3">
                    <a href="{{ route('tienda') }}" class="btn btn-outline-primary me-2">
                        <i class="bi bi-shop"></i> Seguir Comprando
                    </a>
                    
                    <a href="{{ route('checkout.print') }}" target="_blank" class="btn btn-dark">
                        <i class="bi bi-printer-fill"></i> Imprimir Ticket (80x120)
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

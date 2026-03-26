@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="mb-4">Finalizar Compra</h2>

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Resumen del Pedido</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group mb-3">
                        @foreach($cart as $item)
                            <li class="list-group-item d-flex justify-content-between lh-sm">
                                <div>
                                    <h6 class="my-0">{{ $item['name'] }}</h6>
                                    <small class="text-muted">Cantidad: {{ $item['quantity'] }}</small>
                                </div>
                                <span class="text-muted">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                            </li>
                        @endforeach
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Total (USD)</span>
                            <strong>${{ number_format($total, 2) }}</strong>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Elige un Método de Pago</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <form action="{{ route('checkout.stripe') }}" method="POST">
                                @csrf
                                <button class="btn btn-dark w-100 py-3 d-flex align-items-center justify-content-center gap-2" style="font-size: 1.1rem; border-radius: 8px;">
                                    <i class="bi bi-credit-card-fill fs-4"></i> Pagar con Tarjeta (Stripe)
                                </button>
                            </form>
                            <small class="text-muted d-block mt-2">Pago seguro con tarjeta de crédito o débito.</small>
                        </div>
                        <div class="col-md-6">
                            <!-- Contenedor del Botón de PayPal -->
                            <div id="paypal-button-container"></div>
                            <small class="text-muted d-block mt-2">Paga usando tu saldo de PayPal o tarjeta vinculada.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<!-- SDK de PayPal -->
<script src="https://www.paypal.com/sdk/js?client-id={{ config('services.paypal.client_id') }}&currency=USD"></script>

<script>
    paypal.Buttons({
        // Configurar la transacción
        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: '{{ number_format($total, 2, '.', '') }}' // Asegurar formato (e.g. 10.50)
                    }
                }]
            });
        },
        // Finalizar la transacción
        onApprove: function(data, actions) {
            return actions.order.capture().then(function(details) {
                // Muestra un mensaje de éxito al comprador o redirige a success route
                // alert('Transaction completed by ' + details.payer.name.given_name + '!');
                
                // Redirigir usando POST o GET, la manera más simple es enviar un formulario oculto 
                // o hacer un fetch/window.location al success.
                // Como tenemos un checkout.success asumiendo GET, haremos redirect:
                window.location.href = "{{ route('checkout.success') }}";
            });
        },
        onError: function (err) {
            console.error('PayPal Error:', err);
            // Redirige al cancel on error o muestra alerta
            window.location.href = "{{ route('checkout.cancel') }}";
        }
    }).render('#paypal-button-container');
</script>
@endpush

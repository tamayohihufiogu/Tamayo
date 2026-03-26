@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Tu carrito de compras</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(count($cart) > 0)
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Imagen</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $details)
                    <tr>
                        <td>{{ $details['name'] }}</td>
                        <td>
                            @if($details['image'])
                                <img src="{{ asset('storage/' . $details['image']) }}" width="50" height="50" style="object-fit: cover;">
                            @else
                                <span class="text-muted">Sin imagen</span>
                            @endif
                        </td>
                        <td>${{ number_format($details['price'], 2) }}</td>
                        <td>
                            <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" class="form-control form-control-sm" style="width: 80px;">
                                <button type="submit" class="btn btn-sm btn-primary ms-2"><i class="bi bi-arrow-clockwise"></i> Actualizar</button>
                            </form>
                        </td>
                        <td>${{ number_format($details['price'] * $details['quantity'], 2) }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total</th>
                        <th colspan="2">${{ number_format($total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="mt-4 text-end">
            <a href="{{ url('/') }}" class="btn btn-secondary">Seguir Comprando</a>
            <a href="{{ route('checkout.index') }}" class="btn btn-success">Proceder al Pago</a>
        </div>
    @else
        <div class="alert alert-info py-4">
            <p class="mb-0 fs-5"><i class="bi bi-cart-x"></i> Tu carrito está vacío.</p>
            <div class="mt-3">
                <a href="{{ url('/') }}" class="btn btn-primary">Volver a la tienda</a>
            </div>
        </div>
    @endif
</div>
@endsection

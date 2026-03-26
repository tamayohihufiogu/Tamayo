<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Venta</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Courier New', Courier, monospace;
        }
        body {
            /* El ancho de las impresoras termicas 80x120 es de 80mm */
            width: 80mm;
            height: 120mm;
            max-width: 80mm;
            margin: 0 auto;
            padding: 2mm;
            font-size: 13px;
            color: #000;
            background: #fff;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .bold { font-weight: bold; }
        
        .header {
            margin-bottom: 5px;
        }
        .header h1 {
            font-size: 15px;
            margin-bottom: 2px;
            text-transform: uppercase;
        }
        .header p {
            margin-bottom: 2px;
        }
        
        .divider {
            border-top: 1px dashed #000;
            margin: 4px 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            padding: 2px 0;
            vertical-align: top;
        }
        
        .footer {
            margin-top: 8px;
            text-align: center;
        }

        /* Ajustes específicos para la impresión en térmico */
        @media print {
            body { 
                max-width: 80mm; 
                width: 80mm;
                height: 120mm;
                padding: 0; 
                margin: 0 auto;
            }
            @page {
                size: 80mm 120mm;
                margin: 0;
            }
        }
    </style>
</head>
<body onload="window.print(); window.onafterprint = function(){ window.close(); }">

    <div class="header text-center">
        <h1>TIENDA DANIEL</h1>
        <p>TICKET DE VENTA</p>
        <p>{{ $date ?? now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="divider"></div>

    <table>
        <thead>
            <tr>
                <th class="text-left" style="width: 10%;">C.</th>
                <th class="text-left" style="width: 60%;">Articulo</th>
                <th class="text-right" style="width: 30%;">Total</th>
            </tr>
            <tr>
                <td colspan="3"><div class="divider"></div></td>
            </tr>
        </thead>
        <tbody>
            @foreach($receipt as $item)
            <tr>
                <td>{{ $item['quantity'] }}</td>
                <td>{{ Illuminate\Support\Str::limit($item['name'], 15) }}</td>
                <td class="text-right">${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="divider"></div>
    
    <table>
        <tr>
            <td class="bold">TOTAL USD:</td>
            <td class="text-right bold">${{ number_format($total, 2) }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="footer">
        <p>¡Gracias por su compra!</p>
        <p>*************************</p>
    </div>

</body>
</html>

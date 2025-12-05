<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Order PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        .header {
            margin-bottom: 30px;
        }

        .right {
            text-align: right;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            border-bottom: 1px solid #ccc;
            padding: 6px;
        }

        .bold {
            font-weight: bold;
        }

        .footer {
            margin-top: 50px;
            font-size: 11px;
        }
    </style>
</head>

<body>

    {{-- COMPANY INFO --}}
    <div class="right">
        <strong>{{ $order->contract->company_name ?? '' }}</strong><br>
        {{ $order->contract->street ?? '' }}<br>
        {{ $order->contract->city ?? '' }}
    </div>

    {{-- CUSTOMER INFO --}}
    <div class="header">
        Mr.<br>
        {{ $order->contract->name }}<br>
        {{ $order->contract->address }}<br>
        {{ $order->contract->country }}
    </div>

    {{-- TITLE --}}
    <h2>Order AU-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h2>

    <table style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td>Date:</td>
            <td class="bold">{{ date('d.m.Y', strtotime($order->date)) }}</td>
            <td>Contact person:</td>
            <td class="bold">{{ $order->contract->name }}</td>
        </tr>
        <tr>
            <td>Customer number:</td>
            <td class="bold">000{{ $order->contract->id }}</td>
            <td>VAT ID number:</td>
            <td class="bold">{{ $order->contract->vat ?? '—' }}</td>
        </tr>
    </table>

    <p>Dear {{ $order->contract->name }},<br>
        Thank you for your order. You will find your order confirmation below.</p>

    {{-- ITEMS TABLE --}}
    <table class="table">
        <thead>
            <tr>
                <th>Pos.</th>
                <th>Description</th>
                <th>Quantity</th>
                <th>Unit price</th>
                <th>Discount</th>
                <th>Total price CHF</th>
            </tr>
        </thead>

        <tbody>
            @foreach($order->items as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->description }}</td>
                    <td>{{ number_format($item->quantity, 2) }} {{ $item->unit }}</td>
                    <td>{{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ $item->discount }}%</td>
                    <td class="bold">{{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- TOTAL SECTION --}}
    <table style="width: 100%; margin-top: 20px;">
        <tr>
            <td>Total</td>
            <td class="right bold">{{ number_format($order->gross_total, 2) }}</td>
        </tr>
        <tr>
            <td>Plus VAT 0.00%</td>
            <td class="right bold">0.00</td>
        </tr>
        <tr>
            <td class="bold">Order sum including VAT</td>
            <td class="right bold">{{ number_format($order->gross_total, 2) }}</td>
        </tr>
    </table>

    {{-- PAYMENT CONDITIONS --}}
    <h4 style="margin-top: 40px;">Conditions of payment</h4>
    <p>{{ $order->conditions->additional_text ?? '' }}</p>

    <br>

    <p>
        Do you have any questions? Get in touch with us.<br><br>
        Kind regards<br>
        {{ $order->contract->name }}
    </p>

    {{-- FOOTER --}}
    <div class="footer">
        {{ $order->contract->company_name }} {{ $order->contract->city }}
        Phone: {{ $order->contract->phone }}
    </div>

</body>

</html>
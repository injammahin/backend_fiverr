<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Quote PDF</title>
</head>

<body>
    <h2>Quote #{{ $quote->id }}</h2>
    <p><strong>Title:</strong> {{ $quote->title }}</p>
    <p><strong>Client:</strong> {{ $quote->contract->business_name ?? '' }}</p>

    <hr>

    <h4>Items</h4>
    @foreach($quote->items as $item)
        <p>
            {!! $item->description !!}<br>
            Qty: {{ $item->quantity }}
            Price: {{ $item->price }} {{ $quote->currency }}
        </p>
    @endforeach

</body>

</html>
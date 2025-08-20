<h1>{{ $product->title }}</h1>
<p>{{ $product->description }}</p>
<span>{{ number_format($product->price/100, 2) }}</span>
<p>Quantity: {{ $product->quantity }}</p>

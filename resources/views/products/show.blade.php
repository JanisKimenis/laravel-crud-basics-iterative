<x-layout title="Produkta individuali">
<h1>{{ $product->name }}</h1>
<h4>Quantity: {{ $product->quantity }}</h4>
<p>{{ $product->description }}</p>

<a href="{{route('products')}}">Back to all product list</a>
</x-layout>
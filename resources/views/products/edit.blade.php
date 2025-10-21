<x-layout title="Produkta Rediģēšana">
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
<form action="{{route('products.update', [$product])}}" method="post">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ old('name', $product->name) }}"><br>
    <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}"><br>
    <textarea name="description">{{ old('description', $product->description) }}</textarea><br><br>
    <input type="submit" value="Submit">
</form>

<a href="{{route('products')}}">Back to product list</a>
</x-layout>
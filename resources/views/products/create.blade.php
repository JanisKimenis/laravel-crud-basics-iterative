<x-layout title="Produkta Forma">
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form action="{{route('products.store')}}" method="post">
    @csrf
    <input type="text" name="name" value="{{ old('name') }}"><br>
    <input type="number" name="quantity" value="{{ old('quantity') }}"><br>
    <textarea name="description">{{ old('description') }}</textarea><br><br>
    <input type="submit" value="Submit">
</form>

<a href="/products">Back to product list</a>
</x-layout>
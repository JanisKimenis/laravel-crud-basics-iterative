<x-layout title="Produktu skatīšana">
<ul>
    @foreach ($allProducts as $product)
        <li>
            <h1>{{ $product->name }}</h1>
            <p>{{ $product->description }}</p>
            <a href="{{route('products.edit', $product)}}">Edit</a>
            <a href="{{route('products.show', $product)}}">Show</a>
            <form action="{{route('products.delete', $product)}}" method="post">
                @csrf
                @method('DELETE')

                <input type="submit" value="Delete">
            </form>
        </li>
    @endforeach
</ul>

<a href="{{route('products.create')}}">Create new product</a>
</x-layout>

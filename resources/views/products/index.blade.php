@extends('layouts.app')

@section('content')


    <form method="GET" action="{{ route('products.index') }}">
        <div class="search-bar">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search">
            <select name="filter">
                <option value="">All Products</option>
                <option value="low_stock"    {{ request('filter') == 'low_stock' ?'selected' : '' }}>Low Stock</option>
                <option value="out_of_stock" {{ request('filter') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
            </select>
            <button type="submit" class="btn">Search</button>
        </div>
    </form>

    <br>
    <a href="{{ route('products.create') }}" class="btn btn-green">Add Product</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Discount</th>
                <th>Final Price</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr class="
                {{ $product->quantity == 0 ? 'out-stock' : '' }}
                {{ $product->quantity > 0 && $product->quantity < 5 ? 'low-stock' : '' }}
            ">
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>₹{{ number_format($product->price, 2) }}</td>
                <td>{{ $product->quantity }}</td>
                <td>{{ $product->discount }}%</td>
                <td>₹{{ number_format($product->final_price, 2) }}</td>
                <td>
                    @if($product->quantity == 0)
                        <span class="badge-red">Out of Stock</span>
                    @elseif($product->quantity < 5)
                        <span class="badge-orange">Low Stock</span>
                    @else
                        <span class="badge-green">In Stock</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-edit">Edit</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete" onclick="return confirm('Delete this product?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center; color:#999;"></td>
            </tr>
            @endforelse
        </tbody>
    </table>

@endsection
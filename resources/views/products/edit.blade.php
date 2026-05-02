@extends('layouts.app')

@section('content')

    @if($errors->any())
        <ul class="errors">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Product Name </label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" required>

        <label>Price</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" min="1" required>

        <label>Quantity </label>
        <input type="number" name="quantity">

        <label>Discount</label>
        <input type="number" name="discount">

        <div class="form-actions">
            <button type="submit" class="btn">Update Product</button>
        </div>
    </form>

@endsection
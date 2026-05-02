@extends('layouts.app')

@section('content')

    @if($errors->any())
        <ul class="errors">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <h1 style="margin-bottom: 20px;">Add New Product</h1>

        <label>Product Name </label>
        <input type="text" name="name"  >

        <label>Price </label>    
        <input type="number" step="0.01" name="price" >

        <label>Quantity </label>
        <input type="number" name="quantity" >

        <label>Discount</label>
        <input type="number" name="discount" >

         <div class="form-actions">
            <button type="submit" class="btn btn-green">Save Product</button>
       

@endsection
@extends('layouts.master')
@section('content')

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 730px;
        margin: 50px auto;
        padding: 30px;
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    h1 {
        text-align: center;
        color: #333;
        margin-bottom: 30px;
        font-size: 28px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #555;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"],
    textarea {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        box-sizing: border-box;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    button {
        width: 100%;
        padding: 14px;
        background-color: #28a745;
        color: #fff;
        font-size: 16px;
        font-weight: 600;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    button:hover {
        background-color: #218838;
    }

    #upload-status {
        margin-top: 20px;
        text-align: center;
        font-size: 16px;
        color: #007bff;
    }
</style>

<div class="container">
    <h1>Update Product</h1>
    <form action="{{ route('products.update', $products) }}" method="POST" id="upload-form" enctype="multipart/form-data">
        @csrf 
        @method('PUT')

        <label for="name">Food Name:</label>
        <input type="text" id="name" name="name" value="{{ $products->name }}" placeholder="Enter Food Name" required>

        <label for="category">Food Category:</label>
        <input type="text" id="category" name="category" value="{{ $products->category }}" placeholder="Enter Food Category" required>

        <label for="description">Description:</label>
        <textarea id="description" name="description" placeholder="Enter Food Description">{{ $products->description }}</textarea>

        <label for="food-image">Food Image:</label>
        <input type="file" id="food-image" name="image">

        <label for="price">Food Price:</label>
        <input type="number" id="price" name="price" value="{{ $products->price }}" placeholder="Enter Price" required>

        <button type="submit" id="upload-btn">Update Product</button>
    </form>
    <div id="upload-status"></div>
</div>

@endsection

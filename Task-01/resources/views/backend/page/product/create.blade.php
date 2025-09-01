@extends('layouts.master')
@section('content')

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f7f7f7;
    }

    .container {
        max-width: 7300px;
        margin: 40px auto;
        padding: 30px;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    h1 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
    }

    label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        color: #555;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"],
    textarea {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
    }

    textarea {
        resize: vertical;
        min-height: 80px;
    }

    button[type="submit"] {
        width: 100%;
        padding: 12px;
        background-color: #28a745;
        color: #fff;
        font-size: 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    button[type="submit"]:hover {
        background-color: #218838;
    }

    #upload-status {
        margin-top: 20px;
        text-align: center;
        font-weight: 600;
        color: #007bff;
    }
</style>

<div class="container">
    <h1>Product Upload Page</h1>
    <form action="{{ route('products.store') }}" method="POST" id="upload-form" enctype="multipart/form-data">
        @csrf
        <label for="name">Product Name:</label>
        <input type="text" id="name" name="name" placeholder="Enter Product Name" required>

        <label for="category">Product Category:</label>
        <input type="text" id="category" name="category" placeholder="Enter Product Category" required>

        <label for="description">Description:</label>
        <textarea id="description" name="description" placeholder="Enter Product Description"></textarea>

        <label for="food-image">Product Image:</label>
        <input type="file" id="food-image" name="image" accept="image/*">

        <label for="price">Product Price:</label>
        <input type="number" id="price" name="price" placeholder="Enter Product Price" required>

        <button type="submit">Upload Product</button>
    </form>
    <div id="upload-status"></div>
</div>
@endsection

@extends('layouts.master')
@section('content')

<style>
    /* Custom styling for product table */
    .table thead {
        background: #007bff;
        color: white;
        text-align: center;
    }

    .table tbody tr:hover {
        background-color: #f5f5f5;
        transition: 0.3s;
    }

    .table td, .table th {
        vertical-align: middle;
        text-align: center;
    }

    .btn {
        margin: 2px;
    }

    .product-img {
        border-radius: 8px;
        object-fit: cover;
    }

    .app-content-header h3 {
        font-weight: bold;
        color: #333;
    }
</style>

<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6 d-flex align-items-center">
                    <h3 class="mb-0 me-3">All Product</h3>
                    <a href="{{route('products.create')}}" class="btn btn-primary">+ Create</a>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Product</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">
            <div class="card shadow-lg p-3">
                <div class="card-body">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Description</th>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                            <tr>
                                <td>{{$product->name}}</td>
                                <td>{{$product->category}}</td>
                                <td>${{$product->price}}</td>
                                <td>{{$product->description}}</td>
                                <td>{{$product->id}}</td>
                                <td>
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         alt="Product Image" 
                                         class="product-img" 
                                         width="100" height="100">
                                </td>
                                <td>
                                    <a href="{{route('products.edit', $product->id)}}" class="btn btn-success btn-sm">Edit</a>
                                    <a href="{{route('products.delete', $product->id)}}" class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure you want to delete this product?')">
                                       Delete
                                    </a>
                                </td>
                            </tr>
                           @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content-->
</main>

@endsection

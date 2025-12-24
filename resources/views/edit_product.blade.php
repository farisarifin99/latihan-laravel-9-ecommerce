@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">{{ __('Update Product') }}</div>

          <div class="card-body">
            <form action="{{ route('update_product', $product) }}" method="post" enctype="multipart/form-data">
              @method('patch')
              @csrf
              <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Name"
                  value="{{ $product->name }}">
              </div>

              <div class="form-group">
                <label for="description">Description</label>
                <input type="text" name="description" id="description" class="form-control" placeholder="Description"
                  value="{{ $product->description }}">
              </div>

              <div class="form-group">
                <label for="price">Price</label>
                <input type="number" name="price" id="price" class="form-control" placeholder="Price"
                  value="{{ $product->price }}">
              </div>

              <div class="form-group">
                <label for="stock">Stock</label>
                <input type="text" name="stock" id="stock" class="form-control" placeholder="Stock"
                  value="{{ $product->stock }}">
              </div>

              <div class="form-group">
                <label for="image">Image</label>
                <input type="file" name="image" id="image" class="form-control">
              </div>

              <button type="submit" class="btn btn-primary mt-3">Update</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
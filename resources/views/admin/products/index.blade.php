@extends('layouts.app')
@section('title', 'Products')
@section('content')
<div>
  <h1>Product Management</h1>

  {{-- Add New Product Button --}}
  <div style="margin-bottom: 15px;">
      <a href="{{ route('products.create') }}">
          <button class="btn btn-primary">Add New Product</button>
      </a>
  </div>

  @if($products->isEmpty())
      <p>No products found.</p>
  @else
    <table border="1" cellpadding="5" cellspacing="0">
      <thead>
          <tr>
              <th>GTIN</th>
              <th>Name</th>
              <th>Brand</th>
              <th>Category</th>
              <th>Company</th>
              <th>Status</th>
              <th>Actions</th>
          </tr>
      </thead>
      <tbody>
          @foreach($products as $product)
              <tr>
                  <td>
                      <a href="{{ route('products.show', $product->gtin) }}">
                          {{ $product->gtin }}
                      </a>
                  </td>
                  <td>
                      <a href="{{ route('products.show', $product->gtin) }}">
                          {{ $product->name }}
                      </a>
                  </td>
                  <td>{{ $product->brand }}</td>
                  <td>{{ $product->category?->name ?? 'N/A' }}</td>
                  <td>{{ $product->company?->name ?? 'N/A' }}</td>
                  <td>
                      {{ $product->is_hidden ? 'Hidden' : 'Visible' }}
                  </td>
                  <td>
                      <a href="{{ route('products.edit', $product->gtin) }}">
                          <button type="button">Edit</button>
                      </a>
                      
                      @if($product->is_hidden)
                          <form action="{{ route('products.unhide', $product->gtin) }}" method="POST" style="display:inline;">
                              @csrf
                              @method('PATCH')
                              <button type="submit">Unhide</button>
                          </form>
                          
                          <form action="{{ route('products.destroy', $product->gtin) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                              @csrf
                              @method('DELETE')
                              <button type="submit">Delete</button>
                          </form>
                      @else
                          <form action="{{ route('products.hide', $product->gtin) }}" method="POST" style="display:inline;">
                              @csrf
                              @method('PATCH')
                              <button type="submit">Hide</button>
                          </form>
                      @endif
                  </td>
              </tr>
          @endforeach
      </tbody>
    </table>
@endif
</div>
@endsection
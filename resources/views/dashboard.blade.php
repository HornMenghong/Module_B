@extends('layouts.app')
@section('title', 'Companies')
@section('content')
<div class="container my-4">
    <h1 class="mb-4">Product Dashboard</h1>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('dashboard') }}" class="row g-3 mb-4">
      <div class="col-md-4">
        <label for="category_id" class="form-label">Category</label>
        <select name="category_id" id="category_id" class="form-select">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label for="company_id" class="form-label">Company</label>
        <select name="company_id" id="company_id" class="form-select">
            <option value="">All Companies</option>
            @foreach($companies as $company)
                <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>
                    {{ $company->name }}
                </option>
            @endforeach
        </select>
      </div>

      <div class="col-md-4 d-flex align-items-end gap-2">
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>

    {{-- Product Grid --}}
    @if($products->isEmpty())
      <div class="alert alert-info">No products found.</div>
    @else
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        @foreach($products as $product)
          <div class="col">
            <div class="card h-100">
              {{-- Image on Top --}}
              @if($product->image_path)
                <img src="{{ $product->image_url }}" class="card-img-top p-2" alt="{{ $product->name_en }}" style="height: 200px; object-fit: contain;">
              @else
                <div style="display: grid; place-content: center; width: 200px; height: 200px; background: #ccc; color: white;">
                    No Image
                </div>
              @endif
              {{-- Vertical Field List --}}
              <div class="card-body">
                <h5 class="card-title mb-3">
                    <a href="{{ route('products.show', $product->gtin) }}" class="text-decoration-none">
                        {{ $product->name_en }}
                    </a>
                </h5>

                <ul class="list-unstyled mb-0 small">
                    <li><strong>GTIN:</strong> {{ $product->gtin }}</li>
                    <li><strong>Brand:</strong> {{ $product->brand }}</li>
                    <li><strong>Category:</strong> {{ $product->category?->name ?? 'N/A' }}</li>
                    <li><strong>Company:</strong> {{ $product->company?->name ?? 'N/A' }}</li>
                    <li><strong>Country of Origin:</strong> {{ $product->country_of_origin }}</li>
                    <li><strong>Gross Weight:</strong> {{ $product->gross_weight }} {{ $product->weight_unit }}</li>
                    <li><strong>Net Weight:</strong> {{ $product->net_weight }} {{ $product->weight_unit }}</li>
                    <li class="mt-2 text-muted">{{ Str::limit($product->description_en, 80) }}</li>
                </ul>
              </div>

              <div class="card-footer bg-transparent border-top-0">
                <a href="{{ route('products.show', $product->gtin) }}" class="btn btn-sm btn-outline-primary w-100">
                    View Details
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      {{-- Pagination links if paginated --}}
      @if(method_exists($products, 'links'))
        <div class="mt-4">
          {{ $products->withQueryString()->links() }}
        </div>
      @endif
    @endif
</div>
@endsection
@extends('layouts.app')
@section('title', 'Companies')
@section('content')

  <div class="card">
    <a href="{{ route('companies.index') }}">Companies</a>
    <div>
      <h1>Company Info</h1>
      <p>Name: {{$company->name}}</p>
      <p>Address: {{$company->address}}</p>
      <p>Number: {{$company->number}}</p>
    </div>
    <div>
      <h2>Owner Info</h2>
      <p>Name: {{$company->owner_name}}</p>
      <p>Address: {{$company->owner_email}}</p>
      <p>Number: {{$company->owner_number}}</p>
    </div>
    <div>
      <h2>Contact Info</h2>
      <p>Name: {{$company->contact_name}}</p>
      <p>Address: {{$company->contact_email}}</p>
      <p>Number: {{$company->contact_number}}</p>
    </div>

    <h2>Products</h2>
    <table>
      <thead>
          <tr>
              <th>Name</th>
              <th>Gtin</th>
              <th>Category</th>
          </tr>
      </thead>

      <tbody>
          @forelse ($company->products as $product)
              <tr>
                  <td>{{ $product->name }}</td>
                  <td>{{ $product->gtin }}</td>
                  <td>{{ $product->category->name }}</td>
              </tr>
          @empty
              <tr>
                  <td colspan="3">No products found</td>
              </tr>
          @endforelse
      </tbody>
    </table>
  </div>

  

@endsection
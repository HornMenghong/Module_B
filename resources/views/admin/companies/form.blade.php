@extends('layouts.app')
@section('title', 'Companies')
@section('content')

  <h1>New Company</h1>
  <form method="POST" action="{{ $company->exists ? route('companies.update', $company) : route('companies.store') }}" class="card">
    @csrf
    @if($company->exists)
        @method('PUT')
    @endif

    <label>Name</label>
    <input type="text" name="name"
        value="{{ old('name', $company->name) }}"><br>

    <label>Address</label>
    <input type="text" name="address"
        value="{{ old('address', $company->address) }}"><br>

    <label>Number</label>
    <input type="text" name="number"
        value="{{ old('number', $company->number) }}"><br>

    <h2>Owner Information</h2>

    <label>Owner Name</label>
    <input type="text" name="owner_name"
        value="{{ old('owner_name', $company->owner_name) }}"><br>

    <label>Owner Email</label>
    <input type="email" name="owner_email"
        value="{{ old('owner_email', $company->owner_email) }}"><br>

    <label>Owner Number</label>
    <input type="text" name="owner_number"
        value="{{ old('owner_number', $company->owner_number) }}"><br>

    <h2>Contact Information</h2>

    <label>Contact Name</label>
    <input type="text" name="contact_name"
        value="{{ old('contact_name', $company->contact_name) }}"><br>

    <label>Contact Email</label>
    <input type="email" name="contact_email"
        value="{{ old('contact_email', $company->contact_email) }}"><br>

    <label>Contact Number</label>
    <input type="text" name="contact_number"
        value="{{ old('contact_number', $company->contact_number) }}"><br>

    <button type="submit" class="mb-4">
        {{ $company->exists ? 'Update' : 'Create' }}
    </button>

    <a href="{{route('companies.index')}}" class="btn btn-outline-secondary">Back</a>
  </form>

@endsection
@extends('layouts.app')
@section('title', 'Companies')
@section('content')

  <div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
      <h1>Companies</h1>
      <a href="{{ route('companies.create') }}" class="btn btn-primary">Add Company</a>
    </div>

    <a href="{{ route('companies.inactive') }}">Inactive Companies</a>

    @forelse ($companies as $company)
      <div style="display: flex; justify-content: space-between; margin-top: 10px;">
        <a href="{{ route('companies.show', $company) }}">
          {{ $company->name }}
        </a>
        <div style="display: flex;">
          <a href="{{ route('companies.edit', $company) }}">Edit</a>
          @if($company->is_active)
            <form method="POST" action="{{ route('companies.deactivate', $company) }}">
              @csrf
              @method('PATCH')
              <button type="submit">Deactivate</button>
            </form>
          @else
            <form method="POST" action="{{ route('companies.activate', $company) }}">
              @csrf
              @method('PATCH')
              <button type="submit">Activate</button>
            </form>
          @endif
        </div>
      </div>
    @empty
      <h2>No Company</h2>
    @endforelse
  </div>

@endsection
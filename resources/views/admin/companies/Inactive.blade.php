@extends('layouts.app')
@section('title', 'Companies')
@section('content')

  <div class="card">
    <h1>Inactive Companies</h1>
    <a href="{{ route('companies.index') }}">Active Companies</a>
    @forelse ($companies as $company)
      <div style="display: flex; justify-content: space-between;">
        <a href="{{ route('companies.show', $company) }}">
          {{$company->name}}
        </a>
        <div>
          <a href="{{ route('companies.edit', $company) }}">Edit</a>
          <p>{{$company->is_active}}</p>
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
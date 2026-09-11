@extends('layouts.app')
@section('title', 'Categories')
@section('content')

  <div class="card">
    <h1>Categories</h1>
    <form method="POST" action="{{ route('categories.store') }}">
      @csrf
      <input type="text" name="name">
      <button type="submit">Add Category</button>
    </form>
    @forelse ($categories as $category)
      <div style="display: flex;">
        <form method="POST" action="{{ route('categories.update', $category) }}">
          @csrf
          @method('PUT')
          <input type="text" name="name" value="{{ old('name', $category->name) }}">
          <button type="submit">Save</button>
        </form>
        <form method="POST" action="{{ route('categories.destroy', $category) }}">
          @csrf
          @method('DELETE')
          <button type="submit">Delete</button>
        </form>
      </div>
    @empty
      <h2>No Category</h2>
    @endforelse
  </div>

@endsection
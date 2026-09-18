@extends('layouts.app')
@section('title', 'Categories')
@section('content')

  <div>
    <h1>Categories</h1>
    
    <!-- 1. Store Form -->
    <form method="POST" action="{{ route('categories.store') }}">
      @csrf
      <div class="d-flex">
        <input type="text" class="form-control @if($errors->has('name') && !session('edit_id')) is-invalid @endif" name="name" required value="{{ !session('edit_id') ? old('name') : '' }}">
        <button type="submit">Add Category</button>
      </div>

      @if($errors->has('name') && !session('edit_id'))
        <div class="text-danger">{{ $errors->first('name') }}</div>
      @endif
    </form>
    
    @forelse ($categories as $category)
      <div>
        @php
          // Check if this specific row is the one that just failed validation
          $hasError = $errors->has('name') && session('edit_id') == $category->id;
        @endphp

        <span id="text-{{ $category->id }}" style="display: {{ $hasError ? 'none' : 'inline' }};">{{ $category->name }}</span>
        <button type="button" id="edit-btn-{{ $category->id }}" onclick="showEditForm({{ $category->id }})" style="display: {{ $hasError ? 'none' : 'inline' }};">Edit</button>

        <!-- Edit Mode -->
        <form id="form-{{ $category->id }}" method="POST" action="{{ route('categories.update', $category) }}" style="display: {{ $hasError ? 'inline' : 'none' }};">
          @csrf
          @method('PUT')
          
          <input type="hidden" name="current_edit_id" value="{{ $category->id }}">
          
          <input type="text" class="@if($hasError) is-invalid @endif" name="name" value="{{ $hasError ? old('name') : $category->name }}" required>
          @if($hasError)
            <div class="text-danger">{{ $errors->first('name') }}</div>
          @endif
          
          <button type="submit">Save</button>
          <button type="button" onclick="hideEditForm({{ $category->id }})">Cancel</button>
        </form>

        <!-- Delete Form -->
        <form method="POST" action="{{ route('categories.destroy', $category) }}" style="display: inline;">
          @csrf
          @method('DELETE')
          <button type="submit">Delete</button>
        </form>
      </div>
    @empty
      <h2>No Category</h2>
    @endforelse
  </div>

  <script>
    function showEditForm(id) {
      document.getElementById('text-' + id).style.display = 'none';
      document.getElementById('edit-btn-' + id).style.display = 'none';
      document.getElementById('form-' + id).style.display = 'inline';
    }

    function hideEditForm(id) {
      document.getElementById('text-' + id).style.display = 'inline';
      document.getElementById('edit-btn-' + id).style.display = 'inline';
      document.getElementById('form-' + id).style.display = 'none';
    }
  </script>

@endsection
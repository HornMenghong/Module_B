@extends('layouts.app')
@section('title', 'Admin Login')
@section('content')

  <h2 class="mb-4">Admin Login</h2>
  <form method="POST" action="{{ route('admin.login.post') }}">
    @csrf
    <div class="mb-3">
      <label for="passphrase" class="form-label">Passphrase</label>

      <input
          type="password"
          class="form-control"
          id="passphrase"
          name="passphrase"
          autofocus
          required
      >
    </div>

    <button type="submit" class="btn btn-primary">Login</button>

    <a href="{{ route('login') }}" class="btn btn-link">User Login</a>
  </form>

@endsection
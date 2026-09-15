<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <title>@yield('title', 'France Product Manager')</title>
</head>

<body>
    <header>
        <nav class="navbar">
            <div>
                @auth
                    <a href="{{ route('profile.edit') }}"
                        style="display: flex; align-items: center; gap: 8px; text-decoration: none; color: inherit;">
                        <img src="{{ auth()->user()->avatar_url }}" alt="Avatar"
                            style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;">
                        <span>{{ auth()->user()->username }}</span>
                    </a>
                @endauth
                @if (session('admin_authenticated'))
                    <p>Admin</p>
                @endif
            </div>
            <div style="display: flex; gap: 20px;">

                @if (auth()->check() || session('admin_authenticated'))
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('gtin') }}">Gtin Verify</a>
                @endif

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                    @endif

                    @if (session('admin_authenticated'))
                        <a href="{{ route('products.index') }}">Products</a>
                        <a href="{{ route('companies.index') }}">Companies</a>
                        <a href="{{ route('categories.index') }}">Categories</a>

                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit">Admin logout</button>
                        </form>
                    @elseif(!auth()->check())
                        <a href="{{ route('login') }}">Sign in</a>
                        <a href="{{ route('signup') }}">Register</a>
                        <a href="{{ route('admin.login') }}">Admin login</a>
                    @endif

                </div>
            </nav>

        </header>
        <main>
            <div class="container">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if ($errors->has('error'))
                    <div class="alert alert-danger">{{ $errors->first('error') }}</div>
                @endif

                @yield('content')
            </div>
        </main>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('.alert').forEach(alert => {
                    setTimeout(() => {
                        alert.classList.add('hide');

                        setTimeout(() => {
                            alert.remove();
                        }, 250);
                    }, 3000);
                });
            });
        </script>
    </body>

    </html>

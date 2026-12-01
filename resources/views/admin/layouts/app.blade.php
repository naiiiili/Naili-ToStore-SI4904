
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ToStore</title>

    <link rel="stylesheet" href="{{ asset('css/ekspedisi.css') }}">
</head>
<body>

    <div class="navbar">
        <h2>ToStore</h2>

        <div style="display: flex; align-items: center; gap: 25px;">
            <span>Admin Dashboard</span>
            <a href="{{ route('ekspedisi.index') }}" style="color: white; text-decoration: none;">Data Ekspedisi</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-delete">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <main class="content">
            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>

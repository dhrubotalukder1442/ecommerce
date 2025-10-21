<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Online Shop')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-2xl font-bold text-indigo-600">
                Online Shop
            </a>
            <ul class="flex space-x-6">

                @auth
                <li><a href="{{ route('products.index') }}" class="text-gray-700 hover:text-indigo-600 font-medium">Products</a></li>
                @if (auth()->user()->user_group_id == 1)
                    <li><a href="{{ route('categories.index') }}" class="text-gray-700 hover:text-indigo-600 font-medium">Categories</a></li>
                @endif
                {{-- <li><a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-indigo-600 font-medium">Dashboard</a></li> --}}

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Logout</button>
                    </form>
                @else
                    <li><a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600 font-medium">Login</a></li>
                    <li><a href="{{ route('register') }}" class="text-gray-700 hover:text-indigo-600 font-medium">Register</a></li>
                @endauth
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white shadow-inner mt-16">
        <div class="container mx-auto px-6 py-6 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} Online Shop. All rights reserved.
        </div>
    </footer>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cab Dispatch System</title>
    <!-- Tailwind + Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<!-- Leaflet JavaScript -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<!-- Leaflet Geosearch library -->
<link rel="stylesheet" href="https://unpkg.com/leaflet-geosearch@3.11.1/dist/geosearch.css" />
<script src="https://unpkg.com/leaflet-geosearch@3.11.1/dist/bundle.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f9fafb; }
        html { scroll-behavior: smooth; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50">

    <!-- Navbar -->
    <nav class="bg-white shadow-md border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-taxi text-indigo-600 text-2xl mr-2"></i>
                    <span class="font-bold text-xl text-gray-800">Cab<span class="text-indigo-600">Dispatch</span></span>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="relative group">
                        <button class="flex items-center space-x-2 focus:outline-none">
                            <i class="fas fa-bell text-gray-500 text-lg"></i>
                            @php $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count(); @endphp
                            @if($unreadCount > 0)
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">{{ $unreadCount }}</span>
                            @endif
                        </button>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-user-circle text-gray-400 text-xl"></i>
                        <span class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-red-500 hover:text-red-700 ml-2">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-lg min-h-screen hidden md:block border-r border-gray-200">
            <div class="py-6 px-4">
                <div class="space-y-1">
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition group">
                                <i class="fas fa-tachometer-alt w-5 mr-3 text-gray-400 group-hover:text-indigo-500"></i> Dashboard
                            </a>
                            <a href="{{ route('admin.rides') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition group">
                                <i class="fas fa-taxi w-5 mr-3 text-gray-400 group-hover:text-indigo-500"></i> All Rides
                            </a>
                            <a href="{{ route('admin.drivers') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition group">
                                <i class="fas fa-users w-5 mr-3 text-gray-400 group-hover:text-indigo-500"></i> Drivers
                            </a>
                            <a href="{{ route('admin.users') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition group">
                                <i class="fas fa-user-friends w-5 mr-3 text-gray-400 group-hover:text-indigo-500"></i> Customers
                            </a>
                            <a href="{{ route('admin.promo') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition group">
                                <i class="fas fa-tags w-5 mr-3 text-gray-400 group-hover:text-indigo-500"></i> Promo Codes
                            </a>
                        @elseif(Auth::user()->role === 'driver')
                            <a href="{{ route('driver.dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition group">
                                <i class="fas fa-tachometer-alt w-5 mr-3 text-gray-400 group-hover:text-indigo-500"></i> Dashboard
                            </a>
                            <a href="{{ route('driver.rides') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition group">
                                <i class="fas fa-list-ul w-5 mr-3 text-gray-400 group-hover:text-indigo-500"></i> My Rides
                            </a>
                            <a href="{{ route('driver.earnings') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition group">
                                <i class="fas fa-chart-line w-5 mr-3 text-gray-400 group-hover:text-indigo-500"></i> Earnings
                            </a>
                        @else
                            <a href="{{ route('customer.dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition group">
                                <i class="fas fa-tachometer-alt w-5 mr-3 text-gray-400 group-hover:text-indigo-500"></i> Dashboard
                            </a>
                            <a href="{{ route('book.create') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition group">
                                <i class="fas fa-plus-circle w-5 mr-3 text-gray-400 group-hover:text-indigo-500"></i> Book a Ride
                            </a>
                            <a href="{{ route('customer.rides') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition group">
                                <i class="fas fa-history w-5 mr-3 text-gray-400 group-hover:text-indigo-500"></i> My Rides
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-md flex items-center">
                    <i class="fas fa-check-circle mr-3 text-green-500"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-md flex items-center">
                    <i class="fas fa-exclamation-triangle mr-3 text-red-500"></i> {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>

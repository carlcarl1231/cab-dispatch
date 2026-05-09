<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - Cab Dispatch</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md mx-4">
        <div class="text-center mb-8">
            <i class="fas fa-taxi text-indigo-600 text-4xl mb-2"></i>
            <h2 class="text-2xl font-bold text-gray-800">Create an Account</h2>
            <p class="text-gray-500 text-sm mt-1">Sign up to start riding</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf   <!-- ✅ This is the CSRF token field -->

            <!-- Name -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <div class="relative">
                    <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                           class="pl-10 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <div class="relative">
                    <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="pl-10 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="password" name="password" required
                           class="pl-10 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="password" name="password_confirmation" required
                           class="pl-10 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Role -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">I want to sign up as</label>
                <select name="role" class="w-full rounded-xl border-gray-300">
                    <option value="customer">Customer</option>
                    <option value="driver">Driver</option>
                </select>
                <p class="text-xs text-gray-400 mt-1">Drivers will need to complete profile details later.</p>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-2 rounded-xl font-semibold hover:shadow-lg transition transform hover:scale-105">
                <i class="fas fa-user-plus mr-2"></i> Register
            </button>

            <p class="text-center text-sm text-gray-600 mt-4">
                Already have an account? <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Login</a>
            </p>
        </form>
    </div>
</body>
</html>
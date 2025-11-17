<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard - Vape Inventory</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800">Member Dashboard</h1>
                <div class="flex items-center gap-4">
                    <span class="text-gray-600">Welcome, {{ $user->username }}</span>
                    <a href="{{ route('user.change-password.form') }}" class="bg-gray-900 text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                        Change Password
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">My Points</h2>
            <div class="text-center py-12">
                <div class="text-6xl font-bold text-gray-400 mb-2">0</div>
                <p class="text-gray-600">Points System Coming Soon</p>
            </div>
        </div>

        <!-- Member Info -->
        <div class="mt-6 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Account Information</h2>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Username:</span>
                    <span class="font-medium">{{ $user->username }}</span>
                </div>
                @if($user->phone)
                <div class="flex justify-between">
                    <span class="text-gray-600">Phone:</span>
                    <span class="font-medium">{{ $user->phone }}</span>
                </div>
                @endif
                <div class="flex justify-between">
                    <span class="text-gray-600">Role:</span>
                    <span class="font-medium">Member</span>
                </div>
            </div>
        </div>
    </main>
</body>
</html>


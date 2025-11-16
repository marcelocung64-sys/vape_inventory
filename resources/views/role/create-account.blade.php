<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Vape Inventory</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="max-w-2xl mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Create Account Level</h1>
            
            <form action="{{ route('role.create-account') }}" method="POST">
                @csrf
                
                <!-- Role Level -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Level</label>
                    <select name="role_level" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="">Select Level</option>
                        <option value="2">Level 2 - Manager</option>
                        <option value="3">Level 3 - Vaporista</option>
                        <option value="4">Level 4 - Member</option>
                    </select>
                </div>

                <!-- Username -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Username</label>
                    <input type="text" name="username" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>

                <!-- Phone -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Phone</label>
                    <input type="tel" name="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>

                <!-- Assigned Stores -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Assign Stores</label>
                    <div class="border border-gray-300 rounded-lg p-3 max-h-40 overflow-y-auto">
                        @foreach($stores as $store)
                        <label class="flex items-center mb-2">
                            <input type="checkbox" name="assigned_stores[]" value="{{ $store->id }}" class="mr-2">
                            <span>{{ $store->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Can View Report -->
                <div class="mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="can_view_report" value="1" class="mr-2">
                        <span class="text-gray-700">Can View Report</span>
                    </label>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3">
                    <a href="{{ route('inventory.dashboard') }}" class="flex-1 bg-gray-500 text-white px-4 py-2 rounded-lg text-center hover:bg-gray-600">
                        Cancel
                    </a>
                    <button type="submit" class="flex-1 bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">
                        Create Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>


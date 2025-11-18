<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Dashboard - Vape Inventory</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800">Inventory Dashboard</h1>
                <div class="flex items-center gap-4">
                    <span class="text-gray-600">
                        {{ $user->username }} 
                        <span class="text-sm text-gray-500">
                            ({{ $user->role_level == 1 ? 'Company' : ($user->role_level == 2 ? 'Manager' : 'Vaporista') }})
                        </span>
                    </span>
                    @if($user->role_level == 1)
                    <a href="{{ route('user.change-password.form') }}" class="bg-gray-900 text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                        Change Password
                    </a>
                    @endif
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

        @if (session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @if($user->role_level == 1)
            <!-- Create Account Level Button (Level 1 only) -->
            <button onclick="openCreateAccountModal()" class="bg-blue-500 text-white p-6 rounded-lg shadow-md hover:bg-blue-600 transition text-left">
                <h3 class="text-xl font-semibold mb-2">Create Account Level</h3>
                <p class="text-blue-100">Create new accounts for Manager, Vaporista, or Member</p>
            </button>
            @endif

            <!-- Placeholder for other inventory features -->
            <div class="bg-white p-6 rounded-lg shadow-md border-2 border-dashed border-gray-300 text-center">
                <h3 class="text-lg font-semibold text-gray-600 mb-2">Inventory Features</h3>
                <p class="text-gray-500 text-sm">Coming Soon</p>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Welcome to Inventory System</h2>
            <p class="text-gray-600">Inventory management features will be implemented in the next phase.</p>
        </div>
    </main>

    <!-- Create Account Modal (Level 1 only) -->
    @if($user->role_level == 1)
    <div id="createAccountModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="backdrop-blur-md bg-white/90 rounded-3xl p-8 shadow-2xl w-full max-w-md max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Create Account Level</h2>
                <button onclick="closeCreateAccountModal()" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="createAccountForm" action="{{ route('role.create-account') }}" method="POST">
                @csrf
                
                <!-- Role Level Selection -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Level</label>
                    <select name="role_level" id="role_level" required 
                            class="w-full px-4 py-3 rounded-xl bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                        <option value="">Select Level</option>
                        <option value="2">Level 2 - Manager</option>
                        <option value="3">Level 3 - Vaporista</option>
                        <option value="4">Level 4 - Member</option>
                    </select>
                </div>

                <!-- Username -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Username</label>
                    <input type="text" name="username" required 
                           class="w-full px-4 py-3 rounded-xl bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent"
                           placeholder="Enter username">
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Password</label>
                    <input type="password" name="password" required 
                           class="w-full px-4 py-3 rounded-xl bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent"
                           placeholder="Enter password">
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" required 
                           class="w-full px-4 py-3 rounded-xl bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent"
                           placeholder="Confirm password">
                </div>

                <!-- Phone (required for level 4, optional for others) -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">
                        Phone <span id="phoneRequired" class="text-red-500 hidden">*</span>
                    </label>
                    <input type="tel" name="phone" id="phone" 
                           class="w-full px-4 py-3 rounded-xl bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent"
                           placeholder="Enter phone number">
                </div>

                <!-- Assigned Stores (for level 2 and 3) -->
                <div id="storesSection" class="mb-4 hidden">
                    <label class="block text-gray-700 font-medium mb-2">Assign Stores</label>
                    <div class="max-h-40 overflow-y-auto border border-gray-300 rounded-xl p-3">
                        @if(isset($stores) && $stores->count() > 0)
                            @foreach($stores as $store)
                            <label class="flex items-center mb-2">
                                <input type="checkbox" name="assigned_stores[]" value="{{ $store->id }}" 
                                       class="mr-2 rounded">
                                <span>{{ $store->name }}</span>
                            </label>
                            @endforeach
                        @else
                            <p class="text-sm text-gray-500 mt-2">No stores available. Please create stores first.</p>
                        @endif
                    </div>
                </div>

                <!-- Can View Report (for level 2) -->
                <div id="viewReportSection" class="mb-6 hidden">
                    <label class="flex items-center">
                        <input type="checkbox" name="can_view_report" value="1" 
                               class="mr-2 rounded">
                        <span class="text-gray-700">Can View Report</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-black text-white py-3 rounded-full font-semibold hover:bg-gray-800 transition duration-200">
                    Create Account
                </button>
            </form>
        </div>
    </div>

    <script>
        function openCreateAccountModal() {
            document.getElementById('createAccountModal').classList.remove('hidden');
            document.getElementById('createAccountModal').classList.add('flex');
        }

        function closeCreateAccountModal() {
            document.getElementById('createAccountModal').classList.add('hidden');
            document.getElementById('createAccountModal').classList.remove('flex');
            document.getElementById('createAccountForm').reset();
            document.getElementById('storesSection').classList.add('hidden');
            document.getElementById('viewReportSection').classList.add('hidden');
            document.getElementById('phoneRequired').classList.add('hidden');
            document.getElementById('phone').removeAttribute('required');
        }

        // Handle role level change
        document.getElementById('role_level')?.addEventListener('change', function() {
            const roleLevel = this.value;
            const storesSection = document.getElementById('storesSection');
            const viewReportSection = document.getElementById('viewReportSection');
            const phoneRequired = document.getElementById('phoneRequired');
            const phoneInput = document.getElementById('phone');

            // Reset
            storesSection.classList.add('hidden');
            viewReportSection.classList.add('hidden');
            phoneRequired.classList.add('hidden');
            phoneInput.removeAttribute('required');

            if (roleLevel == '2' || roleLevel == '3') {
                // Show stores section for Manager and Vaporista
                storesSection.classList.remove('hidden');
                if (roleLevel == '2') {
                    // Show view report option for Manager
                    viewReportSection.classList.remove('hidden');
                }
            } else if (roleLevel == '4') {
                // Phone required for Member
                phoneRequired.classList.remove('hidden');
                phoneInput.setAttribute('required', 'required');
            }
        });

        // Close modal when clicking outside
        document.getElementById('createAccountModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeCreateAccountModal();
            }
        });
    </script>
    @endif
</body>
</html>


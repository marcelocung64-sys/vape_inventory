<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Vape Inventory</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .login-bg {
            background-image: url('{{ asset("images/bglogin.png") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        /* Fallback if image doesn't exist */
        @media (max-width: 768px) {
            .login-bg {
                background-image: url('{{ asset("images/bglogin.png") }}');
            }
        }
    </style>
</head>
<body class="login-bg min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Login Card -->
        <div id="loginCard" class="backdrop-blur-md bg-white/40 rounded-3xl p-8 shadow-2xl">
            <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">login</h1>
            
            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form id="loginForm" action="{{ route('login') }}" method="POST">
                @csrf
                
                <!-- Username Field -->
                <div class="mb-4">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <input type="text" name="username" id="username" placeholder="username" 
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/60 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent text-gray-800 placeholder-gray-500" 
                               required autofocus>
                    </div>
                </div>

                <!-- Password Field -->
                <div class="mb-6">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <input type="password" name="password" id="password" placeholder="password" 
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/60 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent text-gray-800 placeholder-gray-500" 
                               required>
                        <button type="button" id="showCreateMember" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-sm text-gray-700 hover:text-gray-900 font-medium">
                            Create Member
                        </button>
                    </div>
                </div>

                <!-- Login Button -->
                <button type="submit" class="w-full bg-black text-white py-3 rounded-full font-semibold hover:bg-gray-800 transition duration-200">
                    login
                </button>
            </form>
        </div>

        <!-- Create Member Card (Hidden by default) -->
        <div id="createMemberCard" class="backdrop-blur-md bg-white/40 rounded-3xl p-8 shadow-2xl mt-4 hidden">
            <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Create Member</h1>
            
            <form id="createMemberForm" action="{{ route('create-member') }}" method="POST">
                @csrf
                
                <!-- Username Field -->
                <div class="mb-4">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <input type="text" name="username" id="member_username" placeholder="username" 
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/60 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent text-gray-800 placeholder-gray-500" 
                               required>
                    </div>
                </div>

                <!-- Password Field -->
                <div class="mb-4">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <input type="password" name="password" id="member_password" placeholder="password" 
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/60 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent text-gray-800 placeholder-gray-500" 
                               required>
                    </div>
                </div>

                <!-- Confirm Password Field -->
                <div class="mb-4">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <input type="password" name="password_confirmation" id="member_password_confirmation" placeholder="confrim password" 
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/60 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent text-gray-800 placeholder-gray-500" 
                               required>
                    </div>
                </div>

                <!-- Phone Field -->
                <div class="mb-6">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <input type="tel" name="phone" id="member_phone" placeholder="no.telp" 
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/60 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent text-gray-800 placeholder-gray-500" 
                               required>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3">
                    <button type="button" id="backToLogin" class="flex-1 bg-gray-500 text-white py-3 rounded-full font-semibold hover:bg-gray-600 transition duration-200">
                        Back
                    </button>
                    <button type="submit" class="flex-1 bg-black text-white py-3 rounded-full font-semibold hover:bg-gray-800 transition duration-200">
                        Create
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Toggle between login and create member forms
        document.getElementById('showCreateMember')?.addEventListener('click', function() {
            document.getElementById('loginCard').classList.add('hidden');
            document.getElementById('createMemberCard').classList.remove('hidden');
        });

        document.getElementById('backToLogin')?.addEventListener('click', function() {
            document.getElementById('createMemberCard').classList.add('hidden');
            document.getElementById('loginCard').classList.remove('hidden');
        });
    </script>
</body>
</html>


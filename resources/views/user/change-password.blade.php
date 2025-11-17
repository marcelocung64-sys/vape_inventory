@extends('layouts.app')

@section('title', 'Change Password')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="max-w-3xl mx-auto px-4 py-10">
        <div class="flex items-center justify-between mb-8">
            <div>
                <p class="text-sm text-gray-500 uppercase tracking-wide">Akun {{ $user->role_level === 1 ? 'Level 1 - Admin' : 'Level 4 - Member' }}</p>
                <h1 class="text-3xl font-bold text-gray-900">Change Password</h1>
            </div>
            <a href="{{ $user->role_level === 4 ? route('member.dashboard') : route('inventory.dashboard') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-gray-700 hover:text-gray-900 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Dashboard
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-xl border border-gray-100">
            <div class="px-8 py-6 border-b border-gray-100">
                <h2 class="text-xl font-semibold text-gray-900">Perbarui Password</h2>
                <p class="text-sm text-gray-500 mt-1">Pastikan password baru minimal 8 karakter dan berbeda dari password sebelumnya.</p>
            </div>

            <form id="changePasswordForm" action="{{ route('user.change-password') }}" method="POST" class="px-8 py-8 space-y-6">
                @csrf

                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                    <input type="password" id="current_password" name="current_password" required
                           class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                           placeholder="Masukkan password saat ini">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                        <input type="password" id="new_password" name="new_password" required minlength="8"
                               class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                               placeholder="Minimal 8 karakter">
                        <p class="mt-2 text-xs text-gray-500">Gunakan kombinasi huruf dan angka untuk keamanan maksimal.</p>
                    </div>
                    <div>
                        <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" required
                               class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                               placeholder="Ulangi password baru">
                    </div>
                </div>

                <div id="formError" class="hidden rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"></div>

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pt-4">
                    <div class="text-sm text-gray-500 flex items-center gap-2">
                        <span class="w-2 h-2 bg-gray-900 rounded-full"></span>
                        Password baru harus berbeda dari password lama.
                    </div>
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-2xl bg-gray-900 px-6 py-3 text-white font-semibold hover:bg-gray-800 transition focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2">
                        Simpan Password Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('changePasswordForm').addEventListener('submit', function (event) {
    const currentPassword = document.getElementById('current_password').value.trim();
    const newPassword = document.getElementById('new_password').value.trim();
    const confirmPassword = document.getElementById('new_password_confirmation').value.trim();
    const formError = document.getElementById('formError');
    const errors = [];

    if (!currentPassword) {
        errors.push('Current password salah.');
    }

    if (newPassword.length < 8) {
        errors.push('Password minimal 8 karakter.');
    }

    if (currentPassword && newPassword && currentPassword === newPassword) {
        errors.push('Password baru harus berbeda dari password lama.');
    }

    if (newPassword !== confirmPassword) {
        errors.push('Konfirmasi password tidak sesuai.');
    }

    if (errors.length) {
        event.preventDefault();
        formError.innerHTML = errors.map(message => `<p>${message}</p>`).join('');
        formError.classList.remove('hidden');
    } else {
        formError.classList.add('hidden');
        formError.innerHTML = '';
    }
});
</script>
@endsection


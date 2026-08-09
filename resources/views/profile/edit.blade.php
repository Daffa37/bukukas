<x-app-layout title="Manajemen Profil & Data">

    <h2 class="text-lg font-semibold text-slate-800 mb-6">Manajemen Profil & Data</h2>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Data Diri -->
        <div class="lg:col-span-1 bg-white rounded-2xl border border-slate-200 p-6">
            <h3 class="text-sm font-semibold text-slate-700 mb-4">Data Diri</h3>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-14 h-14 rounded-full bg-indigo-600 text-white flex items-center justify-center text-xl font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <p class="font-semibold text-slate-800">{{ $user->name }}</p>
                    <p class="text-xs text-slate-500">{{ $user->email }}</p>
                </div>
            </div>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Bergabung sejak</dt><dd class="font-medium">{{ $stats['joined_at']->translatedFormat('d F Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Mata uang</dt><dd class="font-medium">{{ $user->currency }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Login via</dt><dd class="font-medium">{{ $user->google_id ? 'Google' : 'Email' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Total transaksi</dt><dd class="font-medium">{{ $stats['total_transactions'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Total dompet</dt><dd class="font-medium">{{ $stats['total_wallets'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Kategori custom</dt><dd class="font-medium">{{ $stats['total_categories'] }}</dd></div>
            </dl>

            <a href="{{ route('export.personal-data') }}" class="mt-5 block text-center text-xs font-semibold border border-slate-300 rounded-lg py-2.5 hover:bg-slate-50">
                ⬇️ Ekspor Data Pribadi (CSV)
            </a>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <!-- Ubah Password -->
            @if(!$user->google_id)
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h3 class="text-sm font-semibold text-slate-700 mb-4">Ubah Password</h3>
                <form method="POST" action="{{ route('profile.password') }}" class="space-y-3">
                    @csrf @method('PATCH')
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Password Saat Ini</label>
                        <input type="password" name="current_password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1">Password Baru</label>
                            <input type="password" name="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                    </div>
                    <button type="submit" class="px-5 py-2.5 text-xs font-semibold bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Perbarui Password</button>
                </form>
            </div>
            @else
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <p class="text-sm text-slate-500">Akun Anda terhubung dengan Google. Pengelolaan password dilakukan melalui akun Google Anda.</p>
            </div>
            @endif

            <!-- Hapus Akun -->
            <div class="bg-white rounded-2xl border border-red-200 p-6">
                <h3 class="text-sm font-semibold text-red-600 mb-2">Zona Berbahaya</h3>
                <p class="text-xs text-slate-500 mb-4">Menghapus akun akan menghapus permanen seluruh data transaksi, dompet, dan kategori custom Anda. Tindakan ini tidak dapat dibatalkan.</p>
                <button onclick="document.getElementById('modal-delete-account').classList.remove('hidden')"
                        class="px-5 py-2.5 text-xs font-semibold bg-red-600 text-white rounded-lg hover:bg-red-700">Hapus Akun Saya</button>
            </div>
        </div>
    </div>

    <!-- Modal Delete Account -->
    <div id="modal-delete-account" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-6 w-full max-w-sm">
            <h3 class="font-semibold text-red-600 mb-2">Hapus Akun Permanen</h3>
            <p class="text-xs text-slate-500 mb-4">Masukkan password Anda untuk mengonfirmasi penghapusan akun beserta seluruh data terkait.</p>
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf @method('DELETE')
                <input type="password" name="password" placeholder="Password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm mb-3">
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modal-delete-account').classList.add('hidden')" class="px-3 py-2 text-xs text-slate-600">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold bg-red-600 text-white rounded-lg">Ya, Hapus Akun</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

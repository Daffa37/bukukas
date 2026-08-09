<x-guest-layout title="Lupa Password">
    <h2 class="text-xl font-semibold mb-2 text-slate-800">Lupa Password?</h2>
    <p class="text-sm text-slate-500 mb-6">Masukkan email Anda, kami akan mengirimkan tautan untuk reset password.</p>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>
        <button type="submit"
                class="w-full bg-indigo-600 text-white rounded-lg py-2.5 text-sm font-semibold hover:bg-indigo-700 transition">
            Kirim Tautan Reset
        </button>
    </form>

    <p class="text-center text-sm text-slate-500 mt-6">
        <a href="{{ route('login') }}" class="text-indigo-600 font-medium hover:underline">← Kembali ke halaman masuk</a>
    </p>
</x-guest-layout>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Kelola Keuangan Anda dengan Mudah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Figtree', ui-sans-serif, system-ui, sans-serif; }</style>
</head>
<body class="bg-white text-slate-800 antialiased">

    <!-- Navbar -->
    <header class="border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <span class="text-xl font-bold text-indigo-600">📒 Buku Kas Digital</span>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-indigo-600">Masuk</a>
                <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">Daftar Gratis</a>
            </div>
        </div>
    </header>

    <!-- Hero -->
    <section class="max-w-6xl mx-auto px-6 pt-16 pb-20 text-center">
        <span class="inline-block bg-indigo-50 text-indigo-600 text-xs font-semibold px-3 py-1 rounded-full mb-5">
            ✨ Gratis & mudah digunakan
        </span>
        <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 leading-tight mb-5">
            Kelola Keuangan Anda,<br class="hidden sm:block"> <span class="text-indigo-600">Di Mana Saja & Kapan Saja</span>
        </h1>
        <p class="text-slate-500 text-lg max-w-2xl mx-auto mb-8">
            Catat pemasukan & pengeluaran, pantau anggaran, dan lihat laporan keuangan Anda dalam grafik yang mudah dipahami — semua dalam satu aplikasi.
        </p>
        <div class="flex items-center justify-center gap-3">
            <a href="{{ route('register') }}" class="px-6 py-3 text-sm font-semibold bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                Mulai Sekarang — Gratis
            </a>
            <a href="{{ route('login') }}" class="px-6 py-3 text-sm font-semibold border border-slate-300 rounded-xl hover:bg-slate-50 transition">
                Sudah Punya Akun? Masuk
            </a>
        </div>
    </section>

    <!-- Feature Grid -->
    <section class="max-w-6xl mx-auto px-6 pb-20">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @php
                $features = [
                    ['icon' => '📊', 'title' => 'Dashboard Interaktif', 'desc' => 'Pantau saldo, pemasukan, dan pengeluaran lewat 4 jenis grafik interaktif dengan filter periode.'],
                    ['icon' => '💱', 'title' => 'Multi Mata Uang', 'desc' => 'Ganti tampilan mata uang kapan saja — IDR, USD, EUR, dan lainnya, semua otomatis terkonversi.'],
                    ['icon' => '👛', 'title' => 'Multi Dompet', 'desc' => 'Kelola beberapa dompet sekaligus, mulai dari dompet tunai, tabungan, hingga rekening bisnis.'],
                    ['icon' => '🎯', 'title' => 'Budgeting Cerdas', 'desc' => 'Atur batas anggaran per kategori dan dapatkan peringatan visual saat mendekati batas.'],
                    ['icon' => '🏷️', 'title' => 'Kategori Fleksibel', 'desc' => 'Gunakan kategori bawaan atau buat kategori custom sesuai kebutuhan pribadi Anda.'],
                    ['icon' => '📄', 'title' => 'Ekspor Laporan', 'desc' => 'Unduh laporan keuangan dalam format PDF atau Excel kapan saja Anda butuhkan.'],
                ];
            @endphp
            @foreach($features as $f)
                <div class="p-6 rounded-2xl border border-slate-200 hover:shadow-md transition">
                    <span class="text-3xl">{{ $f['icon'] }}</span>
                    <h3 class="font-semibold text-slate-800 mt-3 mb-1">{{ $f['title'] }}</h3>
                    <p class="text-sm text-slate-500">{{ $f['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-indigo-600">
        <div class="max-w-6xl mx-auto px-6 py-14 text-center">
            <h2 class="text-2xl sm:text-3xl font-bold text-white mb-3">Siap mengelola keuangan lebih baik?</h2>
            <p class="text-indigo-100 mb-6">Daftar gratis, tidak perlu kartu kredit.</p>
            <a href="{{ route('register') }}" class="inline-block px-6 py-3 text-sm font-semibold bg-white text-indigo-600 rounded-xl hover:bg-indigo-50 transition">
                Daftar Sekarang
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-8 text-center text-sm text-slate-400">
        &copy; {{ date('Y') }} Buku Kas Digital. Dibuat dengan Laravel & Supabase.
    </footer>

</body>
</html>

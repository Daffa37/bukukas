<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Buku Kas Digital')</title>

    <!-- === FITUR ANTI RIBET: Load Tailwind dari Internet === -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Inter agar lebih cantik -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen py-10 px-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8 border border-slate-100">
        <!-- Logo atau Judul Aplikasi -->
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-800">📒 Buku Kas Digital</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola keuangan Anda dengan mudah, di mana saja.</p>
        </div>

        <!-- Di sini nanti isi dari login.blade.php akan dimasukkan -->
        {{ $slot }} 
    </div>
</body>
</html>
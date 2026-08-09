<x-app-layout title="Dashboard">

    <!-- Kartu Saldo -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Total Pemasukan</p>
            <p class="text-2xl font-bold text-green-600 mt-1">{{ \App\Services\CurrencyService::format($totalIncome, $currency) }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Total Pengeluaran</p>
            <p class="text-2xl font-bold text-red-600 mt-1">{{ \App\Services\CurrencyService::format($totalExpense, $currency) }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Saldo Akhir</p>
            <p class="text-2xl font-bold text-indigo-600 mt-1">{{ \App\Services\CurrencyService::format($balance, $currency) }}</p>
        </div>
    </div>

    <!-- Filter Grafik -->
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-base font-semibold text-slate-800">Analisis Keuangan</h2>
        <div class="flex gap-1 bg-white border border-slate-200 rounded-lg p-1" id="range-filter">
            @foreach(['7d' => '7 Hari', '30d' => '30 Hari', '3m' => '3 Bulan', '1y' => '1 Tahun'] as $key => $label)
                <button data-range="{{ $key }}"
                        class="range-btn px-3 py-1.5 text-xs font-medium rounded-md transition {{ $key === '30d' ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Grid Grafik -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <h3 class="text-sm font-semibold text-slate-700 mb-3">Distribusi Pengeluaran per Kategori</h3>
            <canvas id="pieChart" height="220"></canvas>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <h3 class="text-sm font-semibold text-slate-700 mb-3">Pemasukan vs Pengeluaran</h3>
            <canvas id="doughnutChart" height="220"></canvas>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <h3 class="text-sm font-semibold text-slate-700 mb-3">Tren Pengeluaran</h3>
            <canvas id="barChart" height="220"></canvas>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <h3 class="text-sm font-semibold text-slate-700 mb-3">Tren Akumulasi Saldo</h3>
            <canvas id="lineChart" height="220"></canvas>
        </div>
    </div>

    <!-- Riwayat Transaksi Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-slate-700">Riwayat Transaksi Terbaru</h3>
            <a href="{{ route('transactions.index') }}" class="text-xs text-indigo-600 hover:underline">Lihat semua →</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentTransactions as $t)
                <div class="flex items-center justify-between py-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-xs font-bold"
                             style="background-color: {{ $t->category->color ?? '#64748b' }}">
                            {{ strtoupper(substr($t->category->name ?? '?', 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-800">{{ $t->category->name ?? 'Tanpa kategori' }}</p>
                            <p class="text-xs text-slate-400">{{ $t->transaction_date->format('d M Y') }} &bull; {{ $t->wallet->name ?? '-' }}{{ $t->note ? ' • '.$t->note : '' }}</p>
                        </div>
                    </div>
                    <span class="text-sm font-semibold {{ $t->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $t->type === 'income' ? '+' : '-' }} {{ \App\Services\CurrencyService::format($t->amount, $currency) }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-slate-400 py-6 text-center">Belum ada transaksi. Yuk tambahkan transaksi pertama Anda!</p>
            @endforelse
        </div>
    </div>

    @push('scripts')
    <script>
        const chartDataUrl = "{{ route('dashboard.chart-data') }}";
        let pieChart, doughnutChart, barChart, lineChart;

        const palette = ['#6366f1','#f97316','#22c55e','#ec4899','#0ea5e9','#f59e0b','#14b8a6','#8b5cf6'];

        function fmtMoney(v, symbol) {
            return symbol + ' ' + Number(v).toLocaleString('id-ID', {maximumFractionDigits: 2});
        }

        async function loadCharts(range) {
            const res = await fetch(chartDataUrl + '?range=' + range);
            const data = await res.json();
            const symbol = data.symbol;

            // PIE
            const pieLabels = data.pie.map(d => d.label);
            const pieValues = data.pie.map(d => d.value);
            const pieColors = data.pie.map((d,i) => d.color || palette[i % palette.length]);
            if (pieChart) pieChart.destroy();
            pieChart = new Chart(document.getElementById('pieChart'), {
                type: 'pie',
                data: { labels: pieLabels, datasets: [{ data: pieValues, backgroundColor: pieColors }] },
                options: {
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } },
                    tooltip: { callbacks: { label: (ctx) => `${ctx.label}: ${fmtMoney(ctx.raw, symbol)}` } } }
                }
            });

            // DOUGHNUT
            if (doughnutChart) doughnutChart.destroy();
            doughnutChart = new Chart(document.getElementById('doughnutChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Pemasukan', 'Pengeluaran'],
                    datasets: [{ data: [data.doughnut.income, data.doughnut.expense], backgroundColor: ['#22c55e', '#ef4444'] }]
                },
                options: {
                    plugins: { legend: { position: 'bottom' },
                    tooltip: { callbacks: { label: (ctx) => `${ctx.label}: ${fmtMoney(ctx.raw, symbol)}` } } }
                }
            });

            // BAR
            if (barChart) barChart.destroy();
            barChart = new Chart(document.getElementById('barChart'), {
                type: 'bar',
                data: {
                    labels: data.bar.map(d => d.period),
                    datasets: [{ label: 'Pengeluaran', data: data.bar.map(d => d.total), backgroundColor: '#6366f1', borderRadius: 6 }]
                },
                options: {
                    plugins: { legend: { display: false },
                    tooltip: { callbacks: { label: (ctx) => fmtMoney(ctx.raw, symbol) } } },
                    scales: { y: { ticks: { callback: (v) => fmtMoney(v, symbol) } } }
                }
            });

            // LINE
            if (lineChart) lineChart.destroy();
            lineChart = new Chart(document.getElementById('lineChart'), {
                type: 'line',
                data: {
                    labels: data.line.map(d => d.date),
                    datasets: [{ label: 'Saldo', data: data.line.map(d => d.balance), borderColor: '#4f46e5', backgroundColor: 'rgba(99,102,241,0.1)', fill: true, tension: 0.3 }]
                },
                options: {
                    plugins: { legend: { display: false },
                    tooltip: { callbacks: { label: (ctx) => fmtMoney(ctx.raw, symbol) } } },
                    scales: { y: { ticks: { callback: (v) => fmtMoney(v, symbol) } } }
                }
            });
        }

        document.querySelectorAll('.range-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.range-btn').forEach(b => b.classList.remove('bg-indigo-600','text-white'));
                btn.classList.add('bg-indigo-600', 'text-white');
                loadCharts(btn.dataset.range);
            });
        });

        loadCharts('30d');
    </script>
    @endpush
</x-app-layout>

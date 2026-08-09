<x-app-layout title="Kategori">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-slate-800">Kelola Kategori</h2>
        <button onclick="document.getElementById('modal-new-cat').classList.remove('hidden')"
                class="px-4 py-2 text-xs font-semibold bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">+ Kategori Baru</button>
    </div>

    @foreach(['expense' => 'Kategori Pengeluaran', 'income' => 'Kategori Pemasukan'] as $type => $label)
        <h3 class="text-sm font-semibold text-slate-600 mb-3 mt-6">{{ $label }}</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-2">
            @foreach($categories->where('type', $type) as $cat)
                <div class="bg-white rounded-xl border border-slate-200 p-4 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full" style="background-color: {{ $cat->color }}"></span>
                        <span class="text-sm font-medium text-slate-700">{{ $cat->name }}</span>
                    </div>
                    @if($cat->is_default)
                        <span class="text-[10px] text-slate-400">Bawaan</span>
                    @else
                        <div class="flex gap-1">
                            <button onclick="document.getElementById('modal-cat-edit-{{ $cat->id }}').classList.remove('hidden')" class="text-xs text-slate-400 hover:text-indigo-600">✏️</button>
                            <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-slate-400 hover:text-red-600">🗑️</button>
                            </form>
                        </div>
                    @endif
                </div>

                @unless($cat->is_default)
                <div id="modal-cat-edit-{{ $cat->id }}" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
                    <div class="bg-white rounded-2xl p-6 w-full max-w-sm">
                        <h3 class="font-semibold text-slate-800 mb-4">Edit Kategori</h3>
                        <form method="POST" action="{{ route('categories.update', $cat) }}" class="space-y-3">
                            @csrf @method('PUT')
                            <input type="text" name="name" value="{{ $cat->name }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <select name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                <option value="expense" {{ $cat->type==='expense'?'selected':'' }}>Pengeluaran</option>
                                <option value="income" {{ $cat->type==='income'?'selected':'' }}>Pemasukan</option>
                            </select>
                            <input type="color" name="color" value="{{ $cat->color }}" class="w-full h-10 rounded-lg border border-slate-300">
                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" onclick="document.getElementById('modal-cat-edit-{{ $cat->id }}').classList.add('hidden')" class="px-3 py-2 text-xs text-slate-600">Batal</button>
                                <button type="submit" class="px-4 py-2 text-xs font-semibold bg-indigo-600 text-white rounded-lg">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
                @endunless
            @endforeach
        </div>
    @endforeach

    <!-- Modal New Category -->
    <div id="modal-new-cat" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-6 w-full max-w-sm">
            <h3 class="font-semibold text-slate-800 mb-4">Kategori Baru</h3>
            <form method="POST" action="{{ route('categories.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="name" placeholder="Nama kategori" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <select name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="expense">Pengeluaran</option>
                    <option value="income">Pemasukan</option>
                </select>
                <input type="color" name="color" value="#6366f1" class="w-full h-10 rounded-lg border border-slate-300">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-new-cat').classList.add('hidden')" class="px-3 py-2 text-xs text-slate-600">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold bg-indigo-600 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

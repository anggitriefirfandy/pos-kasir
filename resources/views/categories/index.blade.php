@extends('layouts.app')

@section('title', 'Kategori')
@section('subtitle', 'Kelola kategori produk')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form tambah -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 h-fit">
        <h2 class="font-bold text-slate-900 mb-4">Tambah Kategori</h2>
        <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" required class="w-full px-3 py-2.5 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-2.5 rounded-xl transition">Tambah</button>
        </form>
    </div>

    <!-- Daftar -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase">
                    <th class="px-5 py-3">Nama</th>
                    <th class="px-5 py-3 text-center">Jumlah Produk</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($categories as $cat)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-semibold">{{ $cat->name }}</td>
                        <td class="px-5 py-3 text-center">{{ $cat->products_count }}</td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <button onclick="document.getElementById('edit-{{ $cat->id }}').showModal()" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</button>
                            <form method="POST" action="{{ route('categories.destroy', $cat) }}" class="inline" onsubmit="return confirm('Hapus kategori? Produk terkait ikut terhapus.')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-semibold text-red-500 hover:text-red-700">Hapus</button>
                            </form>
                            <dialog id="edit-{{ $cat->id }}" class="rounded-2xl p-6 shadow-xl backdrop:bg-slate-900/50">
                                <h3 class="font-bold mb-4">Edit Kategori</h3>
                                <form method="POST" action="{{ route('categories.update', $cat) }}" class="space-y-3">
                                    @csrf @method('PUT')
                                    <input type="text" name="name" value="{{ $cat->name }}" required class="w-full px-3 py-2 border border-slate-200 rounded-lg">
                                    <div class="flex gap-2">
                                        <button type="button" onclick="document.getElementById('edit-{{ $cat->id }}').close()" class="px-4 py-2 border border-slate-200 rounded-lg text-sm">Batal</button>
                                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold">Simpan</button>
                                    </div>
                                </form>
                            </dialog>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-5 py-10 text-center text-slate-400">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4 border-t border-slate-200">{{ $categories->links() }}</div>
    </div>
</div>
@endsection

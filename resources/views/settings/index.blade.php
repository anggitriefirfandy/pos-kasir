@extends('layouts.app')

@section('title', 'Pengaturan')
@section('subtitle', 'Konfigurasi toko dan struk')

@section('content')
<div class="max-w-xl">
    <form method="POST" action="{{ route('settings.update') }}"
          class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        @csrf @method('PUT')

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Toko</label>
            <input type="text" name="store_name" value="{{ old('store_name', $settings['store_name']) }}" required
                   class="w-full px-3 py-2.5 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat</label>
            <input type="text" name="store_address" value="{{ old('store_address', $settings['store_address']) }}"
                   class="w-full px-3 py-2.5 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Telepon</label>
            <input type="text" name="store_phone" value="{{ old('store_phone', $settings['store_phone']) }}"
                   class="w-full px-3 py-2.5 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Footer Struk</label>
            <textarea name="receipt_footer" rows="2"
                      class="w-full px-3 py-2.5 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('receipt_footer', $settings['receipt_footer']) }}</textarea>
        </div>

        <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-semibold hover:bg-indigo-700">Simpan Pengaturan</button>
    </form>
</div>
@endsection

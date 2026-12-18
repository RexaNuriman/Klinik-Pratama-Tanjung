@extends('layouts.mobile')

@section('title', $device ? 'Edit Perangkat' : 'Tambah Perangkat')
@section('header', $device ? 'Edit Perangkat' : 'Tambah Perangkat')

@section('content')

@php
    $editing = $device !== null;
@endphp

<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">
        {{ $editing ? 'Edit Perangkat' : 'Tambah Perangkat' }}
    </h2>

    <p class="text-sm text-gray-500 mt-1">
        Lengkapi informasi perangkat yang ingin dikelola.
    </p>
</div>

<form action="{{ $editing
    ? route('security.devices.update', $device)
    : route('security.devices.store') }}"
    method="POST">

    @csrf

    @if($editing)
        @method('PUT')
    @endif

    <div class="space-y-4">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Nama Perangkat
            </label>

            <input type="text"
                   name="device_name"
                   value="{{ old('device_name', $device?->device_name) }}"
                   placeholder="Contoh: Samsung Galaxy A15"
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm"
                   required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Jenis Perangkat
            </label>

            <select name="device_type"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm"
                    required>

                <option value="mobile"
                    {{ old('device_type', $device?->device_type) === 'mobile' ? 'selected' : '' }}>
                    Mobile
                </option>

                <option value="desktop"
                    {{ old('device_type', $device?->device_type) === 'desktop' ? 'selected' : '' }}>
                    Desktop
                </option>

                <option value="tablet"
                    {{ old('device_type', $device?->device_type) === 'tablet' ? 'selected' : '' }}>
                    Tablet
                </option>

            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Lokasi
            </label>

            <input type="text"
                   name="location"
                   value="{{ old('location', $device?->location) }}"
                   placeholder="Contoh: Purbalingga"
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                IP Address
            </label>

            <input type="text"
                   name="ip_address"
                   value="{{ old('ip_address', $device?->ip_address) }}"
                   placeholder="Contoh: 192.168.1.1"
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Aktivitas Terakhir
            </label>

            <input type="text"
                   name="last_active_label"
                   value="{{ old('last_active_label', $device?->last_active_label ?? 'Aktif sekarang') }}"
                   placeholder="Contoh: Aktif sekarang"
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
        </div>

        <label class="flex items-center gap-3 bg-white border border-gray-200 rounded-xl p-4">
            <input type="checkbox"
                   name="is_current"
                   value="1"
                   {{ old('is_current', $device?->is_current ?? false) ? 'checked' : '' }}>

            <div>
                <p class="text-sm font-semibold text-gray-800">
                    Jadikan perangkat ini sebagai perangkat saat ini
                </p>
                <p class="text-xs text-gray-500 mt-1">
                    Perangkat lain tidak lagi ditandai sebagai perangkat saat ini.
                </p>
            </div>
        </label>

        <button type="submit"
                class="w-full bg-blue-600 text-white font-semibold rounded-xl py-3">
            {{ $editing ? 'Simpan Perubahan' : 'Tambah Perangkat' }}
        </button>

        <a href="{{ route('security.devices') }}"
           class="block w-full text-center border border-gray-200 text-gray-600 font-semibold rounded-xl py-3">
            Batal
        </a>

    </div>
</form>

@endsection
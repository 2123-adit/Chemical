@extends('layouts.app')

@section('title', 'Tambah Material')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center mb-4">
            <a href="{{ route('materials.index') }}" class="text-gray-500 hover:text-gray-700 mr-4">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Tambah Material Baru</h1>
                <p class="text-gray-600 mt-2">Masukkan data bahan kimia baru ke sistem</p>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <form method="POST" action="{{ route('materials.store') }}" class="p-8">
            @csrf
            
            <!-- Basic Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle text-indigo-500 mr-2"></i>
                    Informasi Dasar
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Material Code -->
                    <div>
                        <label for="material_code" class="block text-sm font-medium text-gray-700 mb-2">
                            Material Code <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="material_code" 
                               name="material_code" 
                               value="{{ old('material_code') }}"
                               required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('material_code') border-red-500 @enderror"
                               placeholder="Contoh: CHM001">
                        @error('material_code')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Storage Bin -->
                    <div>
                        <label for="storage_bin" class="block text-sm font-medium text-gray-700 mb-2">
                            Storage Bin <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="storage_bin" 
                               name="storage_bin" 
                               value="{{ old('storage_bin') }}"
                               required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('storage_bin') border-red-500 @enderror"
                               placeholder="Contoh: A-001">
                        @error('storage_bin')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div class="mt-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description <span class="text-red-500">*</span>
                    </label>
                    <textarea id="description" 
                              name="description" 
                              rows="3"
                              required 
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('description') border-red-500 @enderror"
                              placeholder="Masukkan deskripsi lengkap bahan kimia">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Unit of Measure -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-balance-scale text-indigo-500 mr-2"></i>
                    Unit of Measure
                </h3>
                
                <div class="max-w-md">
                    <!-- UOM -->
                    <div>
                        <label for="uom" class="block text-sm font-medium text-gray-700 mb-2">
                            Unit of Measure <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="uom" 
                               name="uom" 
                               value="{{ old('uom') }}"
                               required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('uom') border-red-500 @enderror"
                               placeholder="Contoh: Liter, Kilogram, Gram, Botol, Pcs, Set">
                        @error('uom')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Dates -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-calendar text-indigo-500 mr-2"></i>
                    Tanggal
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Tanggal Masuk -->
                    <div>
                        <label for="tanggal_masuk" class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Masuk <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               id="tanggal_masuk" 
                               name="tanggal_masuk" 
                               value="{{ old('tanggal_masuk') }}"
                               required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('tanggal_masuk') border-red-500 @enderror">
                        @error('tanggal_masuk')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Expired Date -->
                    <div>
                        <label for="expired" class="block text-sm font-medium text-gray-700 mb-2">
                            Expired Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               id="expired" 
                               name="expired" 
                               value="{{ old('expired') }}"
                               required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('expired') border-red-500 @enderror">
                        @error('expired')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- User & Department -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-users text-indigo-500 mr-2"></i>
                    User & Department
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- User Name -->
                    <div>
                        <label for="user_name" class="block text-sm font-medium text-gray-700 mb-2">
                            User Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="user_name" 
                               name="user_name" 
                               value="{{ old('user_name', auth()->user()->name) }}"
                               required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('user_name') border-red-500 @enderror"
                               placeholder="Nama penanggung jawab">
                        @error('user_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Department -->
                    <div>
                        <label for="dept" class="block text-sm font-medium text-gray-700 mb-2">
                            Department <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="dept" 
                               name="dept" 
                               value="{{ old('dept') }}"
                               required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('dept') border-red-500 @enderror"
                               placeholder="Contoh: Produksi, Quality Control, R&D, Warehouse, Laboratory">
                        @error('dept')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('materials.index') }}" 
                   class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition duration-200">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition duration-200">
                    <i class="fas fa-save mr-2"></i>Simpan Material
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Set default tanggal masuk ke hari ini
    document.addEventListener('DOMContentLoaded', function() {
        if (!document.getElementById('tanggal_masuk').value) {
            document.getElementById('tanggal_masuk').value = new Date().toISOString().split('T')[0];
        }
    });
</script>
@endpush
@endsection
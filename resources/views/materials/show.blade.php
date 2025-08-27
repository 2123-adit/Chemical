@extends('layouts.app')

@section('title', 'Detail Material')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center mb-4">
            <a href="{{ route('materials.index') }}" class="text-gray-500 hover:text-gray-700 mr-4">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Detail Material</h1>
                <p class="text-gray-600 mt-2">Informasi lengkap material: <span class="font-medium">{{ $material->material_code }}</span></p>
            </div>
        </div>
    </div>

    <!-- Material Information -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
        <!-- Status Badge -->
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-vial text-indigo-500 text-2xl mr-3"></i>
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900">{{ $material->material_code }}</h2>
                        <p class="text-sm text-gray-600">{{ $material->storage_bin }}</p>
                    </div>
                </div>
                <div class="text-right">
                    @if($material->isExpired())
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                        <i class="fas fa-times-circle mr-1"></i>Expired
                    </span>
                    @elseif($material->expiresSoon())
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                        <i class="fas fa-exclamation-circle mr-1"></i>Expires Soon
                    </span>
                    @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        <i class="fas fa-check-circle mr-1"></i>Valid
                    </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Material Details -->
        <div class="p-6">
            <!-- Basic Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle text-indigo-500 mr-2"></i>
                    Informasi Dasar
                </h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Material Code</label>
                            <p class="mt-1 text-sm text-gray-900 font-mono bg-white px-3 py-2 rounded border">{{ $material->material_code }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Storage Bin</label>
                            <p class="mt-1 text-sm text-gray-900 font-mono bg-white px-3 py-2 rounded border">{{ $material->storage_bin }}</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <p class="mt-1 text-sm text-gray-900 bg-white px-3 py-2 rounded border">{{ $material->description }}</p>
                    </div>
                </div>
            </div>

            <!-- Unit of Measure -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-balance-scale text-indigo-500 mr-2"></i>
                    Unit of Measure
                </h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="max-w-md">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Unit of Measure</label>
                            <p class="mt-1 text-sm text-gray-900 bg-indigo-50 text-indigo-700 px-3 py-2 rounded border font-medium">{{ $material->uom }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dates -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-calendar text-indigo-500 mr-2"></i>
                    Tanggal
                </h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Masuk</label>
                            <p class="mt-1 text-sm text-gray-900 bg-white px-3 py-2 rounded border">
                                <i class="fas fa-calendar-plus text-green-500 mr-1"></i>
                                {{ $material->tanggal_masuk->format('d M Y') }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Keluar</label>
                            <p class="mt-1 text-sm text-gray-900 bg-white px-3 py-2 rounded border">
                                @if($material->tanggal_keluar)
                                <i class="fas fa-calendar-minus text-red-500 mr-1"></i>
                                {{ $material->tanggal_keluar->format('d M Y') }}
                                @else
                                <i class="fas fa-minus text-gray-400 mr-1"></i>
                                Belum keluar
                                @endif
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Expired Date</label>
                            <p class="mt-1 text-sm text-gray-900 px-3 py-2 rounded border
                                {{ $material->isExpired() ? 'bg-red-100 text-red-800' : ($material->expiresSoon() ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                @if($material->isExpired())
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                @elseif($material->expiresSoon())
                                <i class="fas fa-clock mr-1"></i>
                                @else
                                <i class="fas fa-calendar-check mr-1"></i>
                                @endif
                                {{ $material->expired->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User & Department -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-users text-indigo-500 mr-2"></i>
                    User & Department
                </h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">User Name</label>
                            <p class="mt-1 text-sm text-gray-900 bg-white px-3 py-2 rounded border">
                                <i class="fas fa-user text-blue-500 mr-1"></i>
                                {{ $material->user_name }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Department</label>
                            <p class="mt-1 text-sm text-gray-900 bg-blue-50 text-blue-700 px-3 py-2 rounded border font-medium">
                                <i class="fas fa-building text-blue-500 mr-1"></i>
                                {{ $material->dept }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- QR Code Section - Tampilan seperti project PHP sebelumnya -->
            <div class="mb-8">
                <div class="bg-white rounded-lg border border-gray-300 p-8 text-center">
                    <!-- QR Code -->
                    <div class="mb-6">
                        <img src="{{ route('materials.qrcode', $material) }}" 
                             alt="QR Code {{ $material->material_code }}" 
                             class="mx-auto border-2 border-gray-300"
                             style="width: 200px; height: 200px;">
                    </div>
                    
                    <!-- Material Info dibawah QR Code -->
                    <div class="space-y-2">
                        <h2 class="text-2xl font-bold text-gray-800">{{ $material->material_code }}</h2>
                        <p class="text-lg text-gray-700">{{ $material->description }}</p>
                        
                        <!-- Expired Date -->
                        <div class="mt-4">
                            <p class="text-lg font-semibold 
                                {{ $material->isExpired() ? 'text-red-600' : ($material->expiresSoon() ? 'text-yellow-600' : 'text-green-600') }}">
                                Expired: {{ $material->expired->format('d M Y') }}
                                @if($material->isExpired())
                                    <span class="text-sm">(EXPIRED)</span>
                                @elseif($material->expiresSoon())
                                    <span class="text-sm">(EXPIRES SOON)</span>
                                @endif
                            </p>
                        </div>
                        
                        <!-- User Name -->
                        <div class="mt-3">
                            <p class="text-gray-600">
                                <i class="fas fa-user mr-1"></i>
                                User: <span class="font-medium">{{ $material->user_name }}</span>
                            </p>
                            <p class="text-gray-600">
                                <i class="fas fa-building mr-1"></i>
                                Department: <span class="font-medium">{{ $material->dept }}</span>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Download Actions -->
                    <div class="mt-6 flex justify-center space-x-4">
                        <a href="{{ route('materials.qrcode', $material) }}" 
                           download="qr_{{ $material->material_code }}.svg"
                           class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition duration-200">
                            <i class="fas fa-download mr-1"></i>Download SVG
                        </a>
                        <button onclick="downloadQRCodePNG('{{ $material->material_code }}')" 
                                class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition duration-200">
                            <i class="fas fa-download mr-1"></i>Download PNG
                        </button>
                    </div>
                </div>
            </div>

            <!-- Metadata -->
            <div class="mb-8 bg-gray-50 p-6 rounded-lg">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info text-gray-500 mr-2"></i>
                    Metadata
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                    <div>
                        <span class="font-medium">Dibuat oleh:</span> {{ $material->creator->name }} ({{ $material->created_by_role }})
                    </div>
                    <div>
                        <span class="font-medium">Dibuat pada:</span> {{ $material->created_at->format('d M Y H:i') }}
                    </div>
                    <div>
                        <span class="font-medium">Terakhir diupdate:</span> {{ $material->updated_at->format('d M Y H:i') }}
                    </div>
                    <div>
                        <span class="font-medium">Terakhir dimodifikasi:</span> 
                        @if($material->last_modified)
                        {{ $material->last_modified->format('d M Y H:i') }}
                        @else
                        {{ $material->updated_at->format('d M Y H:i') }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex justify-between items-center">
        <a href="{{ route('materials.index') }}" 
           class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition duration-200">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
        
        @if(auth()->user()->isAdmin() || $material->created_by === auth()->id())
        <div class="flex space-x-3">
            <a href="{{ route('materials.edit', $material) }}" 
               class="px-6 py-3 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition duration-200">
                <i class="fas fa-edit mr-2"></i>Edit Material
            </a>
            <form method="POST" action="{{ route('materials.destroy', $material) }}" class="inline" 
                  onsubmit="return confirm('Yakin ingin menghapus material {{ $material->material_code }}? Aksi ini tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="px-6 py-3 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition duration-200">
                    <i class="fas fa-trash mr-2"></i>Hapus Material
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Download QR Code as PNG
    async function downloadQRCodePNG(materialCode) {
        try {
            const response = await fetch('/api/materials/{{ $material->id }}/qr', {
                headers: {
                    'Authorization': 'Bearer ' + localStorage.getItem('token') || '',
                    'Accept': 'application/json'
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                const link = document.createElement('a');
                link.download = `QR_${materialCode}.png`;
                link.href = data.data.qr_code_png_base64;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            } else {
                // Fallback: convert SVG to Canvas and download as PNG
                const svgImg = document.querySelector('img[src*="qrcode"]');
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                const img = new Image();
                
                img.onload = function() {
                    canvas.width = img.width;
                    canvas.height = img.height;
                    ctx.fillStyle = 'white';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    ctx.drawImage(img, 0, 0);
                    
                    const link = document.createElement('a');
                    link.download = `QR_${materialCode}.png`;
                    link.href = canvas.toDataURL('image/png');
                    link.click();
                };
                
                img.src = svgImg.src;
            }
        } catch (error) {
            console.error('Error downloading QR code:', error);
            alert('Gagal mendownload QR code. Silakan coba lagi.');
        }
    }
</script>
@endpush
@extends('layouts.app')

@section('title', 'Materials Management')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    <!-- Header -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Materials Management</h1>
            <p class="text-gray-600 mt-2">Kelola semua bahan kimia di sistem</p>
        </div>
        <a href="{{ route('materials.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700 transition duration-200">
            <i class="fas fa-plus mr-2"></i>Tambah Material
        </a>
    </div>

    <!-- Alerts -->
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 alert-auto-hide">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 alert-auto-hide">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
    </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
        <form method="GET" class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Cari material..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <input type="text" 
                           name="dept" 
                           value="{{ request('dept') }}"
                           placeholder="Filter department..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <select name="expiry_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Status</option>
                        <option value="valid" {{ request('expiry_status') == 'valid' ? 'selected' : '' }}>Valid</option>
                        <option value="expires_soon" {{ request('expiry_status') == 'expires_soon' ? 'selected' : '' }}>Expires Soon</option>
                        <option value="expired" {{ request('expiry_status') == 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
                <div class="flex space-x-2">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition duration-200">
                        <i class="fas fa-search mr-1"></i>Filter
                    </button>
                    @if(request()->hasAny(['search', 'dept', 'expiry_status']))
                    <a href="{{ route('materials.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-200">
                        <i class="fas fa-times mr-1"></i>Reset
                    </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Materials Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        @if($materials->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-16">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Material Code</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Masuk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">UOM</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Storage Bin</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dept</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-32">QR Code + Exp</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($materials as $index => $material)
                    <tr class="hover:bg-gray-50">
                        <!-- No -->
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">
                            {{ $materials->firstItem() + $index }}
                        </td>
                        
                        <!-- Material Code -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-medium text-gray-900">{{ $material->material_code }}</div>
                        </td>
                        
                        <!-- Description -->
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ Str::limit($material->description, 40) }}</div>
                        </td>
                        
                        <!-- Tanggal Masuk -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $material->tanggal_masuk->format('d M Y') }}
                        </td>
                        
                        <!-- UOM -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $material->uom }}
                        </td>
                        
                        <!-- Storage Bin -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $material->storage_bin }}
                        </td>
                        
                        <!-- User Name -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $material->user_name }}
                        </td>
                        
                        <!-- Dept -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $material->dept }}
                            </span>
                        </td>
                        
                        <!-- QR Code + Exp -->
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="flex flex-col items-center space-y-2">
                                <!-- QR Code -->
                                <img src="{{ route('materials.qrcode', $material) }}" 
                                     alt="QR {{ $material->material_code }}" 
                                     class="w-20 h-20 border-2 border-gray-300 rounded cursor-pointer hover:border-gray-400 transition-colors"
                                     onclick="window.open('{{ route('materials.qrcode', $material) }}', '_blank')">
                                <!-- Exp Date -->
                                <div class="text-xs font-semibold 
                                    {{ $material->isExpired() ? 'text-red-600' : ($material->expiresSoon() ? 'text-yellow-600' : 'text-green-600') }}">
                                    {{ $material->expired->format('d M Y') }}
                                    @if($material->isExpired())
                                        <br><span class="text-red-500 text-[10px]">(EXPIRED)</span>
                                    @elseif($material->expiresSoon())
                                        <br><span class="text-yellow-500 text-[10px]">(EXPIRES SOON)</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        
                        <!-- Aksi -->
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <div class="flex justify-center space-x-2">
                                <a href="{{ route('materials.show', $material) }}" 
                                   class="text-indigo-600 hover:text-indigo-900 p-1" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(auth()->user()->isAdmin() || $material->created_by === auth()->id())
                                <a href="{{ route('materials.edit', $material) }}" 
                                   class="text-yellow-600 hover:text-yellow-900 p-1" title="Edit Material">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('materials.destroy', $material) }}" class="inline" 
                                      onsubmit="return confirm('Yakin mau hapus {{ $material->material_code }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 p-1" title="Hapus Material">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 bg-gray-50">
            {{ $materials->appends(request()->query())->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <div class="text-gray-400">
                <i class="fas fa-inbox text-6xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-1">Tidak ada materials</h3>
                <p class="text-gray-500">Belum ada materials yang terdaftar di sistem.</p>
                <a href="{{ route('materials.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    <i class="fas fa-plus mr-2"></i>Tambah Material
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
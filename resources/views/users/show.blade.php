@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center mb-4">
            <a href="{{ route('users.index') }}" class="text-gray-500 hover:text-gray-700 mr-4">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Detail User</h1>
                <p class="text-gray-600 mt-2">Informasi lengkap user: <span class="font-medium">{{ $user->name }}</span></p>
            </div>
        </div>
    </div>

    <!-- User Information -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
        <!-- User Header -->
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="bg-indigo-100 p-4 rounded-full mr-4">
                        <i class="fas fa-user text-indigo-600 text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-semibold text-gray-900">{{ $user->name }}</h2>
                        <p class="text-sm text-gray-600">@{{ $user->username }}</p>
                        @if($user->id === auth()->id())
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-1">
                            <i class="fas fa-check-circle mr-1"></i>This is you
                        </span>
                        @endif
                    </div>
                </div>
                <div class="text-right">
                    @if($user->role === 'admin')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                        <i class="fas fa-crown mr-1"></i>Admin
                    </span>
                    @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-user mr-1"></i>User
                    </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- User Details -->
        <div class="p-6">
            <!-- Basic Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-id-card text-indigo-500 mr-2"></i>
                    Informasi Dasar
                </h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <p class="mt-1 text-sm text-gray-900 bg-white px-3 py-2 rounded border">{{ $user->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Username</label>
                            <p class="mt-1 text-sm text-gray-900 font-mono bg-white px-3 py-2 rounded border">{{ $user->username }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <p class="mt-1 text-sm text-gray-900 bg-white px-3 py-2 rounded border">{{ $user->email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Role</label>
                            <p class="mt-1">
                                @if($user->role === 'admin')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                    <i class="fas fa-crown mr-1"></i>Admin
                                </span>
                                @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-user mr-1"></i>User
                                </span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-chart-bar text-indigo-500 mr-2"></i>
                    Statistik
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-lg border border-blue-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-blue-600">Total Materials</p>
                                <p class="text-2xl font-bold text-blue-900">{{ number_format($materialsCount) }}</p>
                            </div>
                            <div class="bg-blue-200 p-2 rounded-lg">
                                <i class="fas fa-vial text-blue-600"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-green-50 to-green-100 p-4 rounded-lg border border-green-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-green-600">Account Age</p>
                                <p class="text-2xl font-bold text-green-900">{{ $user->created_at->diffInDays() }} days</p>
                            </div>
                            <div class="bg-green-200 p-2 rounded-lg">
                                <i class="fas fa-calendar text-green-600"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-4 rounded-lg border border-purple-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-purple-600">Last Activity</p>
                                <p class="text-lg font-bold text-purple-900">{{ $user->updated_at->diffForHumans() }}</p>
                            </div>
                            <div class="bg-purple-200 p-2 rounded-lg">
                                <i class="fas fa-clock text-purple-600"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Materials -->
            @if($recentMaterials->count() > 0)
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-history text-indigo-500 mr-2"></i>
                    Materials Terbaru
                </h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="space-y-3">
                        @foreach($recentMaterials as $material)
                        <div class="flex items-center justify-between p-3 bg-white rounded-lg border">
                            <div class="flex items-center">
                                <div class="bg-indigo-100 p-2 rounded-lg mr-3">
                                    <i class="fas fa-flask text-indigo-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900">{{ $material->material_code }}</h4>
                                    <p class="text-sm text-gray-600">{{ Str::limit($material->description, 40) }}</p>
                                    <p class="text-xs text-gray-500">{{ $material->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    {{ $material->isExpired() ? 'bg-red-100 text-red-800' : ($material->expiresSoon() ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                    @if($material->isExpired())
                                        <i class="fas fa-times-circle mr-1"></i>Expired
                                    @elseif($material->expiresSoon())
                                        <i class="fas fa-exclamation-circle mr-1"></i>Soon
                                    @else
                                        <i class="fas fa-check-circle mr-1"></i>Valid
                                    @endif
                                </span>
                                <a href="{{ route('materials.show', $material) }}" class="text-indigo-600 hover:text-indigo-800">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @if($materialsCount > 5)
                    <div class="text-center mt-4">
                        <a href="{{ route('materials.index', ['search' => $user->name]) }}" 
                           class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                            <i class="fas fa-arrow-right mr-1"></i>Lihat semua materials ({{ $materialsCount }})
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            @else
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-history text-indigo-500 mr-2"></i>
                    Materials
                </h3>
                <div class="bg-gray-50 rounded-lg p-8 text-center">
                    <i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">User ini belum memiliki materials</p>
                </div>
            </div>
            @endif

            <!-- Metadata -->
            <div class="bg-gray-50 p-6 rounded-lg">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info text-gray-500 mr-2"></i>
                    Metadata
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                    <div>
                        <span class="font-medium">ID User:</span> {{ $user->id }}
                    </div>
                    <div>
                        <span class="font-medium">Terdaftar:</span> {{ $user->created_at->format('d M Y H:i') }}
                    </div>
                    <div>
                        <span class="font-medium">Terakhir diupdate:</span> {{ $user->updated_at->format('d M Y H:i') }}
                    </div>
                    <div>
                        <span class="font-medium">Email Verified:</span> 
                        @if($user->email_verified_at)
                        <span class="text-green-600">✓ Yes</span>
                        @else
                        <span class="text-yellow-600">⚠ No</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex justify-between items-center">
        <a href="{{ route('users.index') }}" 
           class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition duration-200">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
        
        <div class="flex space-x-3">
            <a href="{{ route('users.edit', $user) }}" 
               class="px-6 py-3 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition duration-200">
                <i class="fas fa-edit mr-2"></i>Edit User
            </a>
            @if($user->id !== auth()->id())
            <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline" 
                  onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}? Aksi ini tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="px-6 py-3 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition duration-200">
                    <i class="fas fa-trash mr-2"></i>Hapus User
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
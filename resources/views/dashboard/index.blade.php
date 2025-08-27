@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600 mt-2">Overview sistem manajemen bahan kimia</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Materials -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-vial text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-sm font-medium text-gray-500">Total Materials</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['materials']['total']) }}</p>
                </div>
            </div>
        </div>

        <!-- Expired Materials -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="bg-red-100 p-3 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-sm font-medium text-gray-500">Expired</h3>
                    <p class="text-2xl font-bold text-red-600">{{ number_format($stats['materials']['expired']) }}</p>
                </div>
            </div>
        </div>

        <!-- Expires Soon -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="bg-yellow-100 p-3 rounded-lg">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-sm font-medium text-gray-500">Expires Soon</h3>
                    <p class="text-2xl font-bold text-yellow-600">{{ number_format($stats['materials']['expires_soon']) }}</p>
                </div>
            </div>
        </div>

        <!-- Total Users -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-users text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-sm font-medium text-gray-500">Total Users</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['users']['total']) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Materials -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">
                        <i class="fas fa-clock mr-2"></i>Materials Terbaru
                    </h2>
                    <a href="{{ route('materials.index') }}" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">
                        Lihat Semua →
                    </a>
                </div>
            </div>
            <div class="p-6">
                @if($stats['activity']['recent_materials']->count() > 0)
                <div class="space-y-4">
                    @foreach($stats['activity']['recent_materials'] as $material)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="bg-indigo-100 p-2 rounded-lg mr-3">
                                <i class="fas fa-flask text-indigo-600"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900">{{ $material->material_code }}</h4>
                                <p class="text-sm text-gray-600">{{ Str::limit($material->description, 30) }}</p>
                                <p class="text-xs text-gray-500">{{ $material->dept }} • {{ $material->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="text-right">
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
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-4"></i>
                    <p>Belum ada materials</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Department Distribution -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">
                        <i class="fas fa-chart-pie mr-2"></i>By Department
                    </h2>
                </div>
                <div class="p-6">
                    @if($stats['materials']['by_department']->count() > 0)
                    <div class="space-y-3">
                        @foreach($stats['materials']['by_department'] as $dept)
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-900">{{ $dept->dept }}</span>
                            <span class="text-sm text-gray-600">{{ $dept->total }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-indigo-600 h-2 rounded-full" 
                                 style="width: {{ ($dept->total / $stats['materials']['total']) * 100 }}%"></div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-gray-500 text-sm text-center py-4">No data</p>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">
                        <i class="fas fa-bolt mr-2"></i>Quick Actions
                    </h2>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <a href="{{ route('materials.create') }}" 
                           class="w-full flex items-center justify-between p-3 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition duration-200">
                            <span class="text-sm font-medium text-indigo-700">
                                <i class="fas fa-plus mr-2"></i>Tambah Material
                            </span>
                            <i class="fas fa-arrow-right text-indigo-400"></i>
                        </a>
                        
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('users.create') }}" 
                           class="w-full flex items-center justify-between p-3 bg-green-50 hover:bg-green-100 rounded-lg transition duration-200">
                            <span class="text-sm font-medium text-green-700">
                                <i class="fas fa-user-plus mr-2"></i>Tambah User
                            </span>
                            <i class="fas fa-arrow-right text-green-400"></i>
                        </a>
                        @endif
                        
                        <a href="{{ route('materials.index', ['expiry_status' => 'expires_soon']) }}" 
                           class="w-full flex items-center justify-between p-3 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition duration-200">
                            <span class="text-sm font-medium text-yellow-700">
                                <i class="fas fa-exclamation-triangle mr-2"></i>Cek Expired
                            </span>
                            <i class="fas fa-arrow-right text-yellow-400"></i>
                        </a>
                        
                        <form method="POST" action="{{ route('admin.send-expired-notifications') }}" class="w-full">
                            @csrf
                            <button type="submit" 
                                    onclick="return confirm('Kirim email notifications untuk materials expired/expires soon ke semua admin?')"
                                    class="w-full flex items-center justify-between p-3 bg-red-50 hover:bg-red-100 rounded-lg transition duration-200">
                                <span class="text-sm font-medium text-red-700">
                                    <i class="fas fa-envelope mr-2"></i>Send Notifications
                                </span>
                                <i class="fas fa-paper-plane text-red-400"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
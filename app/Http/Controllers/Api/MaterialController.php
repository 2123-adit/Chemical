<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Material;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    /**
     * Display a listing of materials with pagination and filtering
     */
    public function index(Request $request)
    {
        $query = Material::with('creator');

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('material_code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('storage_bin', 'like', "%{$search}%")
                  ->orWhere('user_name', 'like', "%{$search}%")
                  ->orWhere('dept', 'like', "%{$search}%");
            });
        }

        // Filter by department
        if ($request->has('dept') && !empty($request->dept)) {
            $query->where('dept', $request->dept);
        }

        // Filter by expiry status
        if ($request->has('expiry_status')) {
            switch ($request->expiry_status) {
                case 'expired':
                    $query->where('expired', '<', now());
                    break;
                case 'expires_soon':
                    $query->expiringSoon();
                    break;
                case 'valid':
                    $query->where('expired', '>', now()->addDays(7));
                    break;
            }
        }

        // Order by latest first
        $query->orderBy('last_modified', 'desc');

        $materials = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $materials
        ]);
    }

    /**
     * Store a newly created material
     */
    public function store(Request $request)
    {
        $request->validate([
            'material_code' => 'required|string|unique:materials',
            'description' => 'required|string',
            'tanggal_masuk' => 'required|date',
            'uom' => 'required|string',
            'expired' => 'required|date|after:tanggal_masuk',
            'storage_bin' => 'required|string',
            'user_name' => 'required|string',
            'dept' => 'required|string',
        ]);

        $material = Material::create([
            'material_code' => $request->material_code,
            'description' => $request->description,
            'tanggal_masuk' => $request->tanggal_masuk,
            'tanggal_keluar' => null,
            'uom' => $request->uom,
            'expired' => $request->expired,
            'storage_bin' => $request->storage_bin,
            'user_name' => $request->user_name,
            'dept' => $request->dept,
            'created_by' => Auth::id(),
            'created_by_role' => Auth::user()->role,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Material berhasil ditambahkan',
            'data' => $material->load('creator')
        ], 201);
    }

    /**
     * Display the specified material
     */
    public function show($id)
    {
        $material = Material::with('creator')->find($id);

        if (!$material) {
            return response()->json([
                'success' => false,
                'message' => 'Material tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $material
        ]);
    }

    /**
     * Update the specified material
     */
    public function update(Request $request, $id)
    {
        $material = Material::find($id);

        if (!$material) {
            return response()->json([
                'success' => false,
                'message' => 'Material tidak ditemukan'
            ], 404);
        }

        // Check permission: user can only edit their own materials, admin can edit all
        $user = Auth::user();
        if (!$user->isAdmin() && $material->created_by !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Anda hanya bisa edit material yang Anda buat.'
            ], 403);
        }

        $request->validate([
            'material_code' => 'required|string|unique:materials,material_code,' . $id,
            'description' => 'required|string',
            'tanggal_masuk' => 'required|date',
            'uom' => 'required|string',
            'expired' => 'required|date|after:tanggal_masuk',
            'storage_bin' => 'required|string',
            'user_name' => 'required|string',
            'dept' => 'required|string',
        ]);

        $material->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Material berhasil diupdate',
            'data' => $material->load('creator')
        ]);
    }

    /**
     * Remove the specified material
     */
    public function destroy($id)
    {
        $material = Material::find($id);

        if (!$material) {
            return response()->json([
                'success' => false,
                'message' => 'Material tidak ditemukan'
            ], 404);
        }

        // Check permission: user can only delete their own materials, admin can delete all
        $user = Auth::user();
        if (!$user->isAdmin() && $material->created_by !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Anda hanya bisa hapus material yang Anda buat.'
            ], 403);
        }

        // Delete QR code file if exists
        if ($material->qr_code_path && Storage::exists('public/' . $material->qr_code_path)) {
            Storage::delete('public/' . $material->qr_code_path);
        }

        $material->delete();

        return response()->json([
            'success' => true,
            'message' => 'Material berhasil dihapus'
        ]);
    }

    /**
     * Long polling endpoint for real-time updates
     */
    public function poll(Request $request)
    {
        $lastUpdate = $request->get('last_update', now()->subMinutes(5));
        $timeout = 30; // 30 seconds timeout
        $startTime = time();
        
        while (time() - $startTime < $timeout) {
            $materials = Material::with('creator')
                ->where('last_modified', '>', $lastUpdate)
                ->get();
            
            if ($materials->count() > 0) {
                return response()->json([
                    'success' => true,
                    'data' => $materials,
                    'last_update' => now()->toISOString()
                ]);
            }
            
            sleep(2); // Check every 2 seconds
        }
        
        return response()->json([
            'success' => true,
            'data' => [],
            'last_update' => $lastUpdate
        ]);
    }


    /**
     * Get materials statistics
     */
    public function statistics()
    {
        $stats = [
            'total_materials' => Material::count(),
            'expired_materials' => Material::where('expired', '<', now())->count(),
            'expires_soon' => Material::expiringSoon()->count(),
            'by_department' => Material::selectRaw('dept, count(*) as total')
                                    ->groupBy('dept')
                                    ->get(),
            'recent_additions' => Material::with('creator')
                                        ->latest()
                                        ->take(5)
                                        ->get()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Generate QR code for material
     */
    public function generateQR($id)
    {
        $material = Material::findOrFail($id);

        // Create material data for QR code
        $materialData = [
            'id' => $material->id,
            'material_code' => $material->material_code,
            'description' => $material->description,
            'storage_bin' => $material->storage_bin,
            'uom' => $material->uom,
            'dept' => $material->dept,
            'expired' => $material->expired->format('Y-m-d'),
            'web_url' => route('materials.show', $material),
            'api_url' => route('materials.show', ['material' => $material->id]),
            'generated_at' => now()->toISOString()
        ];

        // Generate QR code as SVG (no imagick required)
        $qrCodeSvg = QrCode::size(200)
            ->backgroundColor(255, 255, 255)
            ->color(79, 70, 229)
            ->margin(1)
            ->generate(json_encode($materialData));

        return response()->json([
            'success' => true,
            'data' => [
                'material' => $material,
                'qr_data' => $materialData,
                'qr_code_svg' => $qrCodeSvg,
                'download_url' => route('materials.qrcode', $material)
            ]
        ]);
    }
}
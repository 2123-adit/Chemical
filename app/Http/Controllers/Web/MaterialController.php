<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Material;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MaterialController extends Controller
{
    /**
     * Display a listing of materials
     */
    public function index(Request $request)
    {
        $query = Material::with('creator');

        // Search functionality
        if ($request->filled('search')) {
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
        if ($request->filled('dept')) {
            $query->where('dept', $request->dept);
        }

        // Filter by expiry status
        if ($request->filled('expiry_status')) {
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

        $materials = $query->latest()->paginate(15);

        return view('materials.index', compact('materials'));
    }

    /**
     * Show the form for creating a new material
     */
    public function create()
    {
        return view('materials.create');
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

        Material::create([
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

        return redirect()->route('materials.index')->with('success', 'Material berhasil ditambahkan!');
    }

    /**
     * Display the specified material
     */
    public function show($id)
    {
        $material = Material::with('creator')->findOrFail($id);
        return view('materials.show', compact('material'));
    }

    /**
     * Show the form for editing the specified material
     */
    public function edit($id)
    {
        $material = Material::findOrFail($id);

        // Check permission
        $user = Auth::user();
        if (!$user->isAdmin() && $material->created_by !== $user->id) {
            return redirect()->route('materials.index')->with('error', 'Anda hanya bisa edit material yang Anda buat.');
        }

        return view('materials.edit', compact('material'));
    }

    /**
     * Update the specified material
     */
    public function update(Request $request, $id)
    {
        $material = Material::findOrFail($id);

        // Check permission
        $user = Auth::user();
        if (!$user->isAdmin() && $material->created_by !== $user->id) {
            return redirect()->route('materials.index')->with('error', 'Anda hanya bisa edit material yang Anda buat.');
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

        return redirect()->route('materials.index')->with('success', 'Material berhasil diupdate!');
    }

    /**
     * Remove the specified material
     */
    public function destroy($id)
    {
        $material = Material::findOrFail($id);

        // Check permission
        $user = Auth::user();
        if (!$user->isAdmin() && $material->created_by !== $user->id) {
            return redirect()->route('materials.index')->with('error', 'Anda hanya bisa hapus material yang Anda buat.');
        }

        $material->delete();

        return redirect()->route('materials.index')->with('success', 'Material berhasil dihapus!');
    }

    /**
     * Generate QR code for material
     */
    public function generateQRCode($id)
    {
        $material = Material::findOrFail($id);

        // Create material data for QR code
        $materialData = [
            'material_code' => $material->material_code,
            'description' => $material->description,
            'storage_bin' => $material->storage_bin,
            'uom' => $material->uom,
            'dept' => $material->dept,
            'expired' => $material->expired->format('Y-m-d'),
            'url' => route('materials.show', $material),
            'generated_at' => now()->toISOString()
        ];

        // Generate QR code as SVG
        $qrCode = QrCode::size(200)
            ->backgroundColor(255, 255, 255)
            ->color(79, 70, 229)
            ->margin(1)
            ->generate(json_encode($materialData));

        return response($qrCode, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=3600',
            'Content-Disposition' => 'inline; filename="qr_' . $material->material_code . '.svg"'
        ]);
    }
}

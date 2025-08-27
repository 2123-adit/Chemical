<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Bahan Kimia Expired</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #e74c3c;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #e74c3c;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            color: #666;
            margin: 5px 0 0 0;
        }
        .section {
            margin-bottom: 30px;
        }
        .section h2 {
            color: #2c3e50;
            font-size: 18px;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 2px solid #ecf0f1;
        }
        .expired {
            border-left: 4px solid #e74c3c;
        }
        .expires-soon {
            border-left: 4px solid #f39c12;
        }
        .material-item {
            background-color: #f8f9fa;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            border-left: 4px solid #ddd;
        }
        .material-item.expired {
            border-left-color: #e74c3c;
            background-color: #fdf2f2;
        }
        .material-item.expires-soon {
            border-left-color: #f39c12;
            background-color: #fef8f0;
        }
        .material-code {
            font-weight: bold;
            color: #2c3e50;
            font-size: 16px;
        }
        .material-details {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }
        .status-expired {
            color: #e74c3c;
            font-weight: bold;
        }
        .status-soon {
            color: #f39c12;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #ecf0f1;
            color: #666;
            font-size: 12px;
        }
        .cta {
            text-align: center;
            margin: 30px 0;
        }
        .cta a {
            background-color: #3498db;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .summary-box {
            background-color: #e8f4f8;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 5px solid #3498db;
        }
        .summary-item {
            display: inline-block;
            margin-right: 30px;
            text-align: center;
        }
        .summary-number {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
        }
        .summary-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <h1>🚨 Notifikasi Bahan Kimia Expired</h1>
            <p>{{ now()->format('d F Y') }}</p>
        </div>

        <!-- Greeting -->
        <p>Halo <strong>{{ $user->name }}</strong>,</p>
        
        <p>Kami ingin memberitahu Anda mengenai status bahan kimia yang perlu mendapat perhatian:</p>

        <!-- Summary -->
        <div class="summary-box">
            <div class="summary-item">
                <div class="summary-number" style="color: #e74c3c;">{{ $expiredMaterials->count() }}</div>
                <div class="summary-label">Sudah Expired</div>
            </div>
            <div class="summary-item">
                <div class="summary-number" style="color: #f39c12;">{{ $expiringSoonMaterials->count() }}</div>
                <div class="summary-label">Akan Expired</div>
            </div>
            <div class="summary-item">
                <div class="summary-number" style="color: #27ae60;">{{ $expiredMaterials->count() + $expiringSoonMaterials->count() }}</div>
                <div class="summary-label">Total Perlu Tindakan</div>
            </div>
        </div>

        <!-- Expired Materials -->
        @if($expiredMaterials->count() > 0)
        <div class="section expired">
            <h2>🔴 Bahan Kimia yang Sudah Expired ({{ $expiredMaterials->count() }})</h2>
            @foreach($expiredMaterials as $material)
            <div class="material-item expired">
                <div class="material-code">{{ $material->material_code }}</div>
                <div class="material-details">
                    <strong>{{ $material->description }}</strong><br>
                    Storage: {{ $material->storage_bin }} | 
                    Qty: {{ number_format($material->qty_fisik) }} {{ $material->uom }} | 
                    Dept: {{ $material->dept }}<br>
                    <span class="status-expired">Expired: {{ $material->expired->format('d M Y') }} ({{ $material->expired->diffForHumans() }})</span>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Expiring Soon Materials -->
        @if($expiringSoonMaterials->count() > 0)
        <div class="section expires-soon">
            <h2>🟡 Bahan Kimia yang Akan Expired dalam 7 Hari ({{ $expiringSoonMaterials->count() }})</h2>
            @foreach($expiringSoonMaterials as $material)
            <div class="material-item expires-soon">
                <div class="material-code">{{ $material->material_code }}</div>
                <div class="material-details">
                    <strong>{{ $material->description }}</strong><br>
                    Storage: {{ $material->storage_bin }} | 
                    Qty: {{ number_format($material->qty_fisik) }} {{ $material->uom }} | 
                    Dept: {{ $material->dept }}<br>
                    <span class="status-soon">Expires: {{ $material->expired->format('d M Y') }} ({{ $material->expired->diffForHumans() }})</span>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Call to Action -->
        <div class="cta">
            <p><strong>Tindakan yang diperlukan:</strong></p>
            <p>Silakan segera periksa dan lakukan tindakan yang diperlukan terhadap bahan kimia di atas.</p>
            <a href="{{ route('materials.index') }}">Lihat Semua Materials</a>
        </div>

        <!-- Safety Reminder -->
        <div style="background-color: #fff3cd; padding: 15px; border-radius: 5px; border-left: 4px solid #ffc107; margin: 20px 0;">
            <strong>⚠️ Pengingat Keselamatan:</strong><br>
            Bahan kimia yang telah expired dapat berbahaya dan tidak efektif. 
            Segera lakukan disposal yang tepat sesuai prosedur keselamatan perusahaan.
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Email ini dikirim secara otomatis oleh Sistem Management Bahan Kimia.</p>
            <p>Jika Anda memiliki pertanyaan, silakan hubungi administrator sistem.</p>
            <p><em>{{ config('app.name') }} - {{ now()->format('Y') }}</em></p>
        </div>
    </div>
</body>
</html>
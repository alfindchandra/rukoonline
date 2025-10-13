<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Stok - {{ date('d/m/Y') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11px;
            color: #1f2937;
            background: #f9fafb;
            padding: 20px;
            line-height: 1.5;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        
        /* Header Section */
        .header {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            padding: 30px;
            position: relative;
            overflow: hidden;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        
        .header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }
        
        .header-content {
            position: relative;
            z-index: 1;
        }
        
        .company-name {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 5px;
            letter-spacing: -0.5px;
        }
        
        .report-title {
            font-size: 18px;
            font-weight: 600;
            opacity: 0.95;
            margin-bottom: 15px;
        }
        
        .header-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid rgba(255,255,255,0.2);
            font-size: 11px;
        }
        
        .header-meta-item {
            display: flex;
            align-items: center;
        }
        
        .header-meta-icon {
            width: 16px;
            height: 16px;
            margin-right: 6px;
            opacity: 0.9;
        }
        
        /* Stats Cards */
        .stats-section {
            padding: 25px 30px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        
        .stat-card {
            background: white;
            padding: 18px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }
        
        .stat-card.blue::before { background: #3b82f6; }
        .stat-card.green::before { background: #10b981; }
        .stat-card.orange::before { background: #f59e0b; }
        
        .stat-label {
            font-size: 10px;
            color: #6b7280;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: 800;
            color: #111827;
            line-height: 1;
        }
        
        .stat-value.blue { color: #2563eb; }
        .stat-value.green { color: #059669; }
        .stat-value.orange { color: #d97706; }
        
        .stat-subtitle {
            font-size: 9px;
            color: #9ca3af;
            margin-top: 4px;
        }
        
        /* Filter Info */
        .filter-section {
            padding: 15px 30px;
            background: #fefce8;
            border-left: 4px solid #facc15;
            margin: 0;
        }
        
        .filter-title {
            font-size: 10px;
            font-weight: 700;
            color: #854d0e;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        
        .filter-items {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .filter-badge {
            display: inline-block;
            padding: 4px 10px;
            background: white;
            border: 1px solid #fbbf24;
            border-radius: 6px;
            font-size: 10px;
            color: #92400e;
        }
        
        /* Table Section */
        .table-section {
            padding: 25px 30px;
        }
        
        .section-header {
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
            display: flex;
            align-items: center;
        }
        
        .section-icon {
            width: 20px;
            height: 20px;
            margin-right: 8px;
            color: #2563eb;
        }
        
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 10px;
        }
        
        thead {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            color: white;
        }
        
        th {
            padding: 12px 10px;
            text-align: left;
            font-weight: 700;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
        }
        
        th:first-child {
            border-top-left-radius: 8px;
        }
        
        th:last-child {
            border-top-right-radius: 8px;
        }
        
        tbody tr {
            transition: background 0.2s;
        }
        
        tbody tr:nth-child(even) {
            background: #f9fafb;
        }
        
        tbody tr:hover {
            background: #eff6ff;
        }
        
        td {
            padding: 12px 10px;
            border-bottom: 1px solid #e5e7eb;
            color: #374151;
        }
        
        tbody tr:last-child td {
            border-bottom: none;
        }
        
        tbody tr:last-child td:first-child {
            border-bottom-left-radius: 8px;
        }
        
        tbody tr:last-child td:last-child {
            border-bottom-right-radius: 8px;
        }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        
        .font-bold { font-weight: 700; }
        .font-semibold { font-weight: 600; }
        
        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .status-available {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        .status-low {
            background: #fed7aa;
            color: #92400e;
            border: 1px solid #fbbf24;
        }
        
        .status-out {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        
        /* Product Cell */
        .product-cell {
            display: flex;
            align-items: center;
        }
        
        .product-image {
            width: 35px;
            height: 35px;
            border-radius: 6px;
            object-fit: cover;
            margin-right: 10px;
            border: 2px solid #e5e7eb;
        }
        
        .product-placeholder {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, #e5e7eb 0%, #d1d5db 100%);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            border: 2px solid #e5e7eb;
        }
        
        .product-info {
            flex: 1;
        }
        
        .product-name {
            font-weight: 600;
            color: #111827;
            margin-bottom: 2px;
        }
        
        .product-meta {
            font-size: 9px;
            color: #6b7280;
        }
        
        /* Footer */
        .footer {
            margin-top: 30px;
            padding: 20px 30px;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
            border-radius: 0 0 8px 8px;
        }
        
        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .footer-text {
            font-size: 9px;
            color: #6b7280;
        }
        
        .footer-branding {
            font-size: 10px;
            color: #2563eb;
            font-weight: 700;
        }
        
        .signature-section {
            margin-top: 40px;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            text-align: center;
            min-width: 200px;
        }
        
        .signature-title {
            font-size: 10px;
            color: #6b7280;
            margin-bottom: 60px;
        }
        
        .signature-name {
            font-weight: 700;
            color: #111827;
            padding-top: 10px;
            border-top: 2px solid #111827;
            font-size: 11px;
        }
        
        .signature-role {
            font-size: 9px;
            color: #6b7280;
            margin-top: 3px;
        }
        
        /* No Data */
        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #9ca3af;
        }
        
        .no-data-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 15px;
            opacity: 0.3;
        }
        
        .no-data-text {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .no-data-subtext {
            font-size: 11px;
        }
        
        /* Print Styles */
        @media print {
            body {
                padding: 0;
                background: white;
            }
            
            .container {
                box-shadow: none;
                border-radius: 0;
            }
            
            .stat-card,
            tbody tr {
                transition: none;
            }
            
            tbody tr:hover {
                background: inherit;
            }
            
            @page {
                size: A4;
                margin: 1cm;
            }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .header-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            
            .signature-section {
                flex-direction: column;
                gap: 40px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="company-name">PT. NAMA PERUSAHAAN ANDA</div>
                <div class="report-title">📊 LAPORAN STOK BARANG</div>
                
                <div class="header-meta">
                    <div class="header-meta-item">
                        <svg class="header-meta-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>{{ date('d F Y, H:i') }} WIB</span>
                    </div>
                    <div class="header-meta-item">
                        <svg class="header-meta-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Laporan #{{ date('Ymd-His') }}</span>
                    </div>
                    <div class="header-meta-item">
                        <svg class="header-meta-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>{{ auth()->user()->name ?? 'Administrator' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-card blue">
                    <div class="stat-label">Total Stok</div>
                    <div class="stat-value blue">{{ number_format($stats['total_stock']) }}</div>
                    <div class="stat-subtitle">Unit produk tersedia</div>
                </div>
                <div class="stat-card green">
                    <div class="stat-label">Nilai Inventori</div>
                    <div class="stat-value green">Rp {{ number_format($stats['total_value'], 0, ',', '.') }}</div>
                    <div class="stat-subtitle">Total nilai stok</div>
                </div>
                <div class="stat-card orange">
                    <div class="stat-label">Stok Rendah</div>
                    <div class="stat-value orange">{{ number_format($stats['low_stock']) }}</div>
                    <div class="stat-subtitle">Produk perlu restock</div>
                </div>
            </div>
        </div>

        <!-- Filter Info (if applied) -->
        @php
            $hasFilters = request('search') || request('category_id') || request('ruko_id') || request('status');
        @endphp
        
        @if($hasFilters)
        <div class="filter-section">
            <div class="filter-title">🔍 Filter yang Diterapkan:</div>
            <div class="filter-items">
                @if(request('search'))
                    <span class="filter-badge">Pencarian: "{{ request('search') }}"</span>
                @endif
                @if(request('category_id'))
                    @php
                        $category = \App\Models\Category::find(request('category_id'));
                    @endphp
                    <span class="filter-badge">Kategori: {{ $category->name ?? 'N/A' }}</span>
                @endif
                @if(request('ruko_id'))
                    @php
                        $ruko = \App\Models\User::find(request('ruko_id'));
                    @endphp
                    <span class="filter-badge">Ruko: {{ $ruko->ruko_name ?? 'N/A' }}</span>
                @endif
                @if(request('status'))
                    <span class="filter-badge">Status: {{ ucfirst(request('status')) }}</span>
                @endif
            </div>
        </div>
        @endif

        <!-- Table Section -->
        <div class="table-section">
            <div class="section-header">
                <div class="section-title">
                    <svg class="section-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Detail Stok Produk
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th class="text-center" style="width: 4%;">No</th>
                        <th style="width: 10%;">Kode</th>
                        <th style="width: 25%;">Produk</th>
                        <th style="width: 13%;">Kategori</th>
                        <th style="width: 13%;">Ruko</th>
                        <th class="text-center" style="width: 7%;">Satuan</th>
                        <th class="text-right" style="width: 9%;">Stok</th>
                        <th class="text-right" style="width: 12%;">Harga</th>
                        <th class="text-center" style="width: 7%;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stocks as $index => $stock)
                    <tr>
                        <td class="text-center font-semibold">{{ $index + 1 }}</td>
                        <td class="font-semibold">{{ $stock->product->code }}</td>
                        <td>
                            <div class="product-cell">
                                @if($stock->product->image)
                                    <img src="{{ public_path('storage/'.$stock->product->image) }}" alt="{{ $stock->product->name }}" class="product-image">
                                @else
                                    <div class="product-placeholder">
                                        <svg style="width: 18px; height: 18px; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>
                                @endif
                                <div class="product-info">
                                    <div class="product-name">{{ $stock->product->name }}</div>
                                    <div class="product-meta">{{ $stock->product->unit }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $stock->product->category->name }}</td>
                        <td>{{ $stock->ruko->ruko_name }}</td>
                        <td class="text-center font-semibold">{{ $stock->product->unit }}</td>
                        <td class="text-right font-bold" style="color: {{ $stock->quantity <= $stock->product->min_stock ? '#d97706' : '#111827' }};">
                            {{ number_format($stock->quantity) }}
                        </td>
                        <td class="text-right font-semibold">Rp {{ number_format($stock->product->price, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($stock->quantity == 0)
                                <span class="status-badge status-out">Habis</span>
                            @elseif($stock->quantity <= $stock->product->min_stock)
                                <span class="status-badge status-low">Rendah</span>
                            @else
                                <span class="status-badge status-available">Tersedia</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9">
                            <div class="no-data">
                                <svg class="no-data-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                <div class="no-data-text">Tidak ada data stok</div>
                                <div class="no-data-subtext">Tidak ada produk yang memenuhi kriteria filter</div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Summary Section -->
        @if($stocks->count() > 0)
        <div style="padding: 20px 30px; background: #f0f9ff; border-top: 1px solid #bae6fd;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div style="font-size: 11px; color: #0c4a6e;">
                    <strong>Total {{ $stocks->count() }} produk</strong> ditampilkan dalam laporan ini
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 10px; color: #075985; margin-bottom: 3px;">Total Nilai Stok:</div>
                    <div style="font-size: 18px; font-weight: 800; color: #0369a1;">
                        Rp {{ number_format($stats['total_value'], 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-title">Dibuat Oleh,</div>
                <div class="signature-name">{{ auth()->user()->name ?? '____________________' }}</div>
                <div class="signature-role">{{ auth()->user()->role ?? 'Administrator' }}</div>
            </div>
            
            <div class="signature-box">
                <div class="signature-title">Diperiksa Oleh,</div>
                <div class="signature-name">____________________</div>
                <div class="signature-role">Supervisor</div>
            </div>
            
            <div class="signature-box">
                <div class="signature-title">Disetujui Oleh,</div>
                <div class="signature-name">____________________</div>
                <div class="signature-role">Manager</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="footer-content">
                <div>
                    <div class="footer-text">
                        📄 Dokumen ini dibuat secara otomatis oleh sistem Inventory Management
                    </div>
                    <div class="footer-text" style="margin-top: 3px;">
                        🔒 Dokumen ini bersifat rahasia dan hanya untuk keperluan internal perusahaan
                    </div>
                </div>
                <div class="footer-branding">
                    INVENTORY SYSTEM
                </div>
            </div>
        </div>
    </div>

    <!-- Print Button (Hidden on Print) -->
    <div style="text-align: center; margin: 20px 0; display: none;" class="no-print-button">
        <button onclick="window.print()" style="padding: 12px 30px; background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 6px rgba(37, 99, 235, 0.3);">
            🖨️ Print Laporan
        </button>
    </div>

    <script>
        // Auto print on load (optional)
        // window.onload = function() { window.print(); }
        
        // Show print button when not printing
        if (!window.matchMedia('print').matches) {
            document.querySelector('.no-print-button').style.display = 'block';
        }
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Reservasi - {{ date('d/m/Y') }}</title>
    <style>
        @page {
            margin: 0;
            size: A4;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 10px;
            color: #1a1a1a;
            background: #fff;
            line-height: 1.5;
        }
        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            position: relative;
        }
        .clearfix { clear: both; }
        /* Header */
        .header {
            background-color: #1B5E37;
            padding: 25px 35px;
            color: #fff;
        }
        .logo-section {
            float: left;
        }
        .logo-icon {
            width: 42px;
            height: 42px;
            background-color: #C9962C;
            border-radius: 10px;
            display: inline-block;
            text-align: center;
            line-height: 42px;
            font-size: 20px;
            color: #1B5E37;
            font-weight: bold;
            vertical-align: middle;
        }
        .logo-text {
            display: inline-block;
            vertical-align: middle;
            margin-left: 12px;
        }
        .logo-text h1 {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #fff;
        }
        .logo-text p {
            font-size: 9px;
            color: rgba(255,255,255,0.8);
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }
        .report-info {
            float: right;
            text-align: right;
            margin-top: 10px;
        }
        .report-info h2 {
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 1px;
            color: #fff;
        }
        .report-info p {
            font-size: 9px;
            color: rgba(255,255,255,0.8);
            margin-top: 3px;
        }
        /* Gold line */
        .gold-line {
            height: 3px;
            background-color: #C9962C;
        }
        /* Meta bar */
        .meta-bar {
            background-color: #f8f9fa;
            padding: 12px 35px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 9px;
            color: #6b7280;
        }
        .meta-bar span {
            display: inline-block;
            margin-right: 20px;
        }
        .meta-bar strong {
            color: #1a1a1a;
        }
        /* Content */
        .content {
            padding: 25px 35px;
        }
        /* Stats Cards */
        .stats-grid {
            width: 100%;
            margin-bottom: 25px;
        }
        .stat-card {
            width: 23%;
            display: inline-block;
            vertical-align: top;
            background-color: #fff;
            border-radius: 10px;
            padding: 15px 18px;
            border: 1px solid #e5e7eb;
            border-top: 3px solid #1B5E37;
            margin-right: 2%;
        }
        .stat-card:nth-child(2) { border-top-color: #C9962C; }
        .stat-card:nth-child(3) { border-top-color: #3b82f6; }
        .stat-card:nth-child(4) { border-top-color: #8b5cf6; margin-right: 0; }
        .stat-card label {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6b7280;
            display: block;
            margin-bottom: 5px;
        }
        .stat-card .value {
            font-size: 18px;
            font-weight: 700;
            color: #1B5E37;
        }
        .stat-card:nth-child(2) .value { color: #C9962C; }
        /* Filter info */
        .filter-info {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 10px 15px;
            margin-bottom: 20px;
            font-size: 9px;
            color: #166534;
        }
        /* Table Section */
        .table-section {
            margin-bottom: 25px;
        }
        .table-header {
            margin-bottom: 12px;
        }
        .table-header h3 {
            display: inline-block;
            font-size: 13px;
            color: #1B5E37;
            font-weight: 600;
        }
        .table-header .count {
            display: inline-block;
            font-size: 10px;
            color: #6b7280;
            background-color: #f3f4f6;
            padding: 4px 10px;
            border-radius: 12px;
            margin-left: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }
        table thead th {
            background-color: #1B5E37;
            color: #fff;
            padding: 9px 10px;
            text-align: left;
            font-weight: 600;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        table thead th:last-child {
            text-align: right;
        }
        table tbody td {
            padding: 8px 10px;
            border-bottom: 1px solid #f3f4f6;
        }
        table tbody tr:nth-child(even) {
            background-color: #fafafa;
        }
        table tbody td:last-child {
            text-align: right;
            font-weight: 600;
            color: #1B5E37;
        }
        table tbody td.center {
            text-align: center;
        }
        /* Badge */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 8px;
            font-weight: 600;
        }
        .badge-green { background-color: #d1fae5; color: #065f46; }
        .badge-blue { background-color: #dbeafe; color: #1e40af; }
        /* Total row */
        .total-row {
            background-color: #1B5E37 !important;
            color: #fff;
        }
        .total-row td {
            padding: 10px;
            font-weight: 700;
            font-size: 11px;
            border: none;
        }
        .total-row td:last-child {
            color: #C9962C;
        }
        /* Summary box */
        .summary-box {
            margin-top: 20px;
            background-color: #f8faf9;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px;
            border-top: 3px solid #1B5E37;
        }
        .summary-grid {
            width: 100%;
        }
        .summary-item {
            width: 23%;
            display: inline-block;
            vertical-align: top;
            text-align: center;
            margin-right: 2%;
        }
        .summary-item:last-child { margin-right: 0; }
        .summary-item label {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6b7280;
            display: block;
            margin-bottom: 5px;
        }
        .summary-item .val {
            font-size: 16px;
            font-weight: 700;
            color: #1B5E37;
        }
        .summary-item .val.gold {
            color: #C9962C;
        }
        /* Signature */
        .signature-section {
            margin-top: 30px;
            padding-top: 20px;
        }
        .signature-box {
            display: inline-block;
            text-align: center;
            width: 200px;
            vertical-align: top;
        }
        .signature-box.right {
            float: right;
        }
        .signature-box p {
            font-size: 9px;
            color: #6b7280;
            margin-bottom: 50px;
        }
        .signature-line {
            border-top: 1px solid #1a1a1a;
            padding-top: 5px;
            font-size: 9px;
            font-weight: 600;
            color: #1a1a1a;
        }
        /* Footer */
        .footer {
            background-color: #f8f9fa;
            padding: 15px 35px;
            border-top: 1px solid #e5e7eb;
            margin-top: 30px;
        }
        .footer-left {
            float: left;
            font-size: 8px;
            color: #6b7280;
        }
        .footer-left p {
            margin-bottom: 2px;
        }
        .footer-right {
            float: right;
            text-align: right;
            font-size: 8px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="page">
        <!-- Header -->
        <div class="header">
            <div class="logo-section">
                <div class="logo-icon">H</div>
                <div class="logo-text">
                    <h1>RESORT HOTEL</h1>
                    <p>Management System</p>
                </div>
            </div>
            <div class="report-info">
                <h2>LAPORAN RESERVASI</h2>
                <p>Periode: {{ $dateFrom ?? 'Semua' }} - {{ $dateTo ?? 'Semua' }}</p>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="gold-line"></div>

        <!-- Meta Bar -->
        <div class="meta-bar">
            <span><strong>Dicetak:</strong> {{ date('d F Y, H:i') }}</span>
            <span><strong>Oleh:</strong> {{ auth()->user()->username ?? 'Admin' }}</span>
            <span><strong>Dokumen:</strong> LAP-RES-{{ date('Ymd') }}</span>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <label>Total Reservasi</label>
                    <div class="value">{{ $reservations->count() }}</div>
                </div>
                <div class="stat-card">
                    <label>Total Pendapatan</label>
                    <div class="value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                </div>
                <div class="stat-card">
                    <label>Total Tamu</label>
                    <div class="value">{{ $reservations->pluck('user_id')->unique()->count() }}</div>
                </div>
                <div class="stat-card">
                    <label>Rata-rata/Malam</label>
                    <div class="value">Rp {{ $reservations->count() > 0 ? number_format($totalPendapatan / $reservations->sum('lama_malam'), 0, ',', '.') : 0 }}</div>
                </div>
                <div class="clearfix"></div>
            </div>

            @if($dateFrom || $dateTo)
            <div class="filter-info">
                <strong>Filter:</strong>
                @if($dateFrom && $dateTo)
                    Menampilkan data dari <strong>{{ $dateFrom }}</strong> sampai <strong>{{ $dateTo }}</strong>
                @elseif($dateFrom)
                    Menampilkan data mulai <strong>{{ $dateFrom }}</strong>
                @elseif($dateTo)
                    Menampilkan data sampai <strong>{{ $dateTo }}</strong>
                @endif
            </div>
            @endif

            <!-- Table -->
            <div class="table-section">
                <div class="table-header">
                    <h3>Daftar Reservasi Selesai</h3>
                    <span class="count">{{ $reservations->count() }} data</span>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Tamu</th>
                            <th>Kode Kamar</th>
                            <th>Tipe</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th class="center">Lama</th>
                            <th>Metode</th>
                            <th style="text-align: right;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $index => $r)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $r->user->username }}</strong><br>
                                <span style="font-size: 8px; color: #6b7280;">{{ $r->user->email ?? '-' }}</span>
                            </td>
                            <td><strong>{{ $r->kode_kamar }}</strong></td>
                            <td>{{ $r->room->tipe }}</td>
                            <td>{{ $r->check_in->format('d/m/Y') }}</td>
                            <td>{{ $r->check_out->format('d/m/Y') }}</td>
                            <td class="center">{{ $r->lama_malam }} mlm</td>
                            <td>
                                <span class="badge {{ $r->metode_pembayaran === 'cash' ? 'badge-green' : 'badge-blue' }}">
                                    {{ ucfirst($r->metode_pembayaran) }}
                                </span>
                            </td>
                            <td>Rp {{ number_format($r->total, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 30px; color: #6b7280;">
                                Tidak ada data reservasi untuk periode yang dipilih
                            </td>
                        </tr>
                        @endforelse
                        @if($reservations->count() > 0)
                        <tr class="total-row">
                            <td colspan="6" style="text-align: right;">TOTAL PENDAPATAN</td>
                            <td class="center">{{ $reservations->sum('lama_malam') }} mlm</td>
                            <td></td>
                            <td>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Summary Box -->
            <div class="summary-box">
                <div class="summary-grid">
                    <div class="summary-item">
                        <label>Total Transaksi</label>
                        <div class="val">{{ $reservations->count() }}</div>
                    </div>
                    <div class="summary-item">
                        <label>Total Pendapatan</label>
                        <div class="val gold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                    </div>
                    <div class="summary-item">
                        <label>Total Tamu Unik</label>
                        <div class="val">{{ $reservations->pluck('user_id')->unique()->count() }}</div>
                    </div>
                    <div class="summary-item">
                        <label>Total Malam</label>
                        <div class="val">{{ $reservations->sum('lama_malam') }}</div>
                    </div>
                </div>
            </div>

            <!-- Signature -->
            <div class="signature-section">
                <div class="signature-box">
                    <p>Disiapkan oleh,</p>
                    <div class="signature-line">Sistem Otomatis</div>
                </div>
                <div class="signature-box right">
                    <p>Disetujui oleh,</p>
                    <div class="signature-line">Manajer Hotel</div>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="footer-left">
                <p><strong>Resort Hotel</strong> - Jl. Hotel No. 1, Jakarta</p>
                <p>Telp: +62 812 3456 7890 | Email: info@resorthotel.com</p>
            </div>
            <div class="footer-right">
                <p>Halaman 1 dari 1</p>
                <p>Dokumen ini digenerate secara otomatis</p>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</body>
</html>

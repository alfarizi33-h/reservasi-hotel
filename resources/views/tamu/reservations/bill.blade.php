<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ strtoupper('INV-' . str_pad($reservation->id, 4, '0', STR_PAD_LEFT) . date('Ymd')) }}</title>
    <style>
        @page {
            margin: 0;
            size: A4;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 11px;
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
        /* Header */
        .header {
            background-color: #1B5E37;
            padding: 30px 40px;
            color: #fff;
        }
        .header-top {
            width: 100%;
        }
        .logo-section {
            float: left;
        }
        .logo-icon {
            width: 50px;
            height: 50px;
            background-color: #C9962C;
            border-radius: 12px;
            display: inline-block;
            text-align: center;
            line-height: 50px;
            font-size: 24px;
            color: #1B5E37;
            font-weight: bold;
            vertical-align: middle;
        }
        .logo-text {
            display: inline-block;
            vertical-align: middle;
            margin-left: 15px;
        }
        .logo-text h1 {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 2px;
            color: #fff;
        }
        .logo-text p {
            font-size: 10px;
            color: rgba(255,255,255,0.8);
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .invoice-badge {
            float: right;
            text-align: right;
            margin-top: 10px;
        }
        .invoice-badge h2 {
            font-size: 28px;
            font-weight: 300;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.9);
        }
        .invoice-number {
            font-size: 12px;
            color: rgba(255,255,255,0.8);
            margin-top: 5px;
        }
        .clearfix { clear: both; }
        /* Gold accent line */
        .gold-line {
            height: 4px;
            background-color: #C9962C;
        }
        /* Content */
        .content {
            padding: 30px 40px;
        }
        /* Info Grid */
        .info-grid {
            width: 100%;
            margin-bottom: 25px;
        }
        .info-box {
            width: 48%;
            display: inline-block;
            vertical-align: top;
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 15px 18px;
            border-left: 3px solid #1B5E37;
        }
        .info-box.gold {
            border-left-color: #C9962C;
            float: right;
        }
        .info-box h3 {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #6b7280;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .info-box p {
            font-size: 11px;
            color: #1a1a1a;
            margin-bottom: 3px;
        }
        .info-box p strong {
            color: #1B5E37;
        }
        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }
        .status-lunas {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-belum {
            background-color: #fef3c7;
            color: #92400e;
        }
        /* Room Detail Card */
        .room-card {
            background-color: #f8faf9;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
            border-top: 3px solid #1B5E37;
        }
        .room-card h3 {
            font-size: 14px;
            color: #1B5E37;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .room-details {
            width: 100%;
        }
        .room-detail-item {
            width: 31%;
            display: inline-block;
            vertical-align: top;
            margin-right: 2%;
            margin-bottom: 10px;
        }
        .room-detail-item label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6b7280;
            display: block;
            margin-bottom: 4px;
        }
        .room-detail-item span {
            font-size: 12px;
            font-weight: 600;
            color: #1a1a1a;
        }
        /* Table */
        .table-section {
            margin-bottom: 25px;
        }
        .table-section h3 {
            font-size: 13px;
            color: #1B5E37;
            margin-bottom: 12px;
            font-weight: 600;
            padding-bottom: 8px;
            border-bottom: 2px solid #e5e7eb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        table thead th {
            background-color: #1B5E37;
            color: #fff;
            padding: 10px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        table thead th:last-child {
            text-align: right;
        }
        table tbody td {
            padding: 10px 12px;
            border-bottom: 1px solid #f3f4f6;
        }
        table tbody tr:nth-child(even) {
            background-color: #fafafa;
        }
        table tbody td:last-child {
            text-align: right;
            font-weight: 600;
        }
        /* Summary */
        .summary-section {
            width: 100%;
            text-align: right;
            margin-bottom: 30px;
        }
        .summary-box {
            width: 280px;
            display: inline-block;
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 18px;
            text-align: left;
        }
        .summary-row {
            padding: 8px 0;
            font-size: 11px;
            color: #4b5563;
        }
        .summary-row:after {
            content: "";
            display: table;
            clear: both;
        }
        .summary-row span:first-child {
            float: left;
        }
        .summary-row span:last-child {
            float: right;
        }
        .summary-row.discount {
            color: #059669;
        }
        .summary-row.total {
            border-top: 2px solid #1B5E37;
            margin-top: 8px;
            padding-top: 12px;
            font-size: 16px;
            font-weight: 700;
            color: #1B5E37;
        }
        /* Footer */
        .footer {
            background-color: #f8f9fa;
            padding: 20px 40px;
            border-top: 1px solid #e5e7eb;
        }
        .footer-left {
            float: left;
            font-size: 10px;
            color: #6b7280;
        }
        .footer-left p {
            margin-bottom: 3px;
        }
        .footer-right {
            float: right;
            text-align: right;
            font-size: 10px;
            color: #6b7280;
        }
        .thank-you {
            text-align: center;
            padding: 20px 40px;
            background-color: #1B5E37;
            color: #fff;
            clear: both;
        }
        .thank-you h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .thank-you p {
            font-size: 10px;
            color: rgba(255,255,255,0.8);
        }
        /* QR Section */
        .qr-section {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #e5e7eb;
        }
        .qr-box {
            width: 70px;
            height: 70px;
            background: #fff;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            display: inline-block;
            text-align: center;
            line-height: 70px;
            font-size: 8px;
            color: #9ca3af;
            vertical-align: middle;
            margin-right: 15px;
        }
        .qr-info {
            display: inline-block;
            vertical-align: middle;
            font-size: 9px;
            color: #6b7280;
            width: 70%;
        }
        .qr-info strong {
            display: block;
            color: #1a1a1a;
            font-size: 10px;
            margin-bottom: 3px;
        }
    </style>
</head>
<body>
    <div class="page">
        <!-- Header -->
        <div class="header">
            <div class="header-top">
                <div class="logo-section">
                    <div class="logo-icon">H</div>
                    <div class="logo-text">
                        <h1>RESORT HOTEL</h1>
                        <p>Premium Accommodation</p>
                    </div>
                </div>
                <div class="invoice-badge">
                    <h2>Invoice</h2>
                    <div class="invoice-number">#{{ strtoupper('INV-' . str_pad($reservation->id, 4, '0', STR_PAD_LEFT) . date('Ymd')) }}</div>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>
        <div class="gold-line"></div>

        <!-- Content -->
        <div class="content">
            <!-- Info Grid -->
            <div class="info-grid">
                <div class="info-box">
                    <h3>Informasi Tamu</h3>
                    <p><strong>{{ $reservation->user->username }}</strong></p>
                    <p>{{ $reservation->user->email ?? '-' }}</p>
                    <p>{{ $reservation->user->nomor_hp ?? '-' }}</p>
                    @if($reservation->user->asal_kota)
                        <p>{{ $reservation->user->asal_kota }}</p>
                    @endif
                </div>
                <div class="info-box gold">
                    <h3>Detail Invoice</h3>
                    <p>Tanggal: <strong>{{ $reservation->created_at->format('d F Y') }}</strong></p>
                    <p>Jatuh Tempo: <strong>{{ $reservation->check_in->format('d F Y') }}</strong></p>
                    <p>Status: <span class="status-badge {{ $reservation->status_bayar === 'lunas' ? 'status-lunas' : 'status-belum' }}">
                        {{ $reservation->status_bayar === 'lunas' ? 'LUNAS' : 'BELUM LUNAS' }}
                    </span></p>
                </div>
                <div class="clearfix"></div>
            </div>

            <!-- Room Card -->
            <div class="room-card">
                <h3>Detail Kamar</h3>
                <div class="room-details">
                    <div class="room-detail-item">
                        <label>Kode Kamar</label>
                        <span>{{ $reservation->kode_kamar }}</span>
                    </div>
                    <div class="room-detail-item">
                        <label>Tipe Kamar</label>
                        <span>{{ $reservation->room->tipe }}</span>
                    </div>
                    <div class="room-detail-item">
                        <label>Tipe Bed</label>
                        <span>{{ $reservation->room->bed }} Bed</span>
                    </div>
                    <div class="room-detail-item">
                        <label>Check-in</label>
                        <span>{{ $reservation->check_in->format('d M Y') }}</span>
                    </div>
                    <div class="room-detail-item">
                        <label>Check-out</label>
                        <span>{{ $reservation->check_out->format('d M Y') }}</span>
                    </div>
                    <div class="room-detail-item">
                        <label>Durasi</label>
                        <span>{{ $reservation->lama_malam }} Malam</span>
                    </div>
                </div>
            </div>

            <!-- Billing Table -->
            <div class="table-section">
                <h3>Rincian Pembayaran</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Deskripsi</th>
                            <th style="text-align: center;">Qty</th>
                            <th style="text-align: right;">Harga Satuan</th>
                            <th style="text-align: right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>{{ $reservation->room->tipe }} - {{ $reservation->kode_kamar }}</strong><br>
                                <span style="font-size: 10px; color: #6b7280;">{{ $reservation->lama_malam }} malam menginap</span>
                            </td>
                            <td style="text-align: center;">{{ $reservation->lama_malam }}</td>
                            <td style="text-align: right;">Rp {{ number_format($reservation->room->harga, 0, ',', '.') }}</td>
                            <td style="text-align: right;">Rp {{ number_format($reservation->lama_malam * $reservation->room->harga, 0, ',', '.') }}</td>
                        </tr>
                        @if(isset($reservation->promo_code) && $reservation->promo_code)
                        <tr>
                            <td>
                                <strong style="color: #059669;">Diskon Promo</strong><br>
                                <span style="font-size: 10px; color: #6b7280;">Kode: {{ $reservation->promo_code }}</span>
                            </td>
                            <td style="text-align: center;">1</td>
                            <td style="text-align: right;">-</td>
                            <td style="text-align: right; color: #059669;">- Rp {{ number_format(($reservation->lama_malam * $reservation->room->harga) - $reservation->total, 0, ',', '.') }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Summary -->
            <div class="summary-section">
                <div class="summary-box">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($reservation->lama_malam * $reservation->room->harga, 0, ',', '.') }}</span>
                    </div>
                    @if(isset($reservation->promo_code) && $reservation->promo_code)
                    <div class="summary-row discount">
                        <span>Diskon Promo</span>
                        <span>- Rp {{ number_format(($reservation->lama_malam * $reservation->room->harga) - $reservation->total, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="summary-row">
                        <span>Pajak (0%)</span>
                        <span>Rp 0</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total Pembayaran</span>
                        <span>Rp {{ number_format($reservation->total, 0, ',', '.') }}</span>
                    </div>
                    <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #e5e7eb; font-size: 10px; color: #6b7280;">
                        Metode: <strong style="color: #1a1a1a;">{{ ucfirst($reservation->metode_pembayaran) }}</strong>
                    </div>
                </div>
            </div>

            <!-- QR Section -->
            <div class="qr-section">
                <div class="qr-box">QR</div>
                <div class="qr-info">
                    <strong>Scan untuk verifikasi</strong>
                    Invoice ini sah dan telah diverifikasi oleh sistem Resort Hotel.<br>
                    Simpan invoice ini sebagai bukti pembayaran Anda.
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="footer-left">
                <p><strong>Resort Hotel</strong></p>
                <p>Jl. Hotel No. 1, Jakarta</p>
                <p>Telp: +62 812 3456 7890 | Email: info@resorthotel.com</p>
            </div>
            <div class="footer-right">
                <p>Dicetak: {{ date('d/m/Y H:i') }}</p>
                <p>Halaman 1 dari 1</p>
            </div>
            <div class="clearfix"></div>
        </div>

        <!-- Thank You -->
        <div class="thank-you">
            <h3>Terima Kasih Atas Kunjungan Anda</h3>
            <p>Kami berharap Anda menikmati pengalaman menginap yang menyenangkan di Resort Hotel</p>
        </div>
    </div>
</body>
</html>

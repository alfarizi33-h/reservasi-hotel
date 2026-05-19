<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['user', 'room'])
            ->where('status_reservasi', 'selesai');

        if ($request->filled('date_from')) {
            $query->whereDate('check_in', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('check_out', '<=', $request->date_to);
        }

        $reservations = $query->latest()->get();

        return view('karyawan.reports.index', compact('reservations'));
    }

    public function exportPdf(Request $request)
    {
        $query = Reservation::with(['user', 'room'])
            ->where('status_reservasi', 'selesai');

        $dateFrom = $request->date_from ?? null;
        $dateTo = $request->date_to ?? null;

        if ($dateFrom) {
            $query->whereDate('check_in', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('check_out', '<=', $dateTo);
        }

        $reservations = $query->latest()->get();
        $totalPendapatan = $reservations->sum('total');

        $pdf = Pdf::loadView('karyawan.reports.pdf', compact('reservations', 'totalPendapatan', 'dateFrom', 'dateTo'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'Helvetica',
            ]);

        return $pdf->download('laporan-reservasi-'.date('Y-m-d').'.pdf');
    }

    public function exportCsv(Request $request)
    {
        $query = Reservation::with(['user', 'room'])
            ->where('status_reservasi', 'selesai');

        if ($request->filled('date_from')) {
            $query->whereDate('check_in', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('check_out', '<=', $request->date_to);
        }

        $reservations = $query->latest()->get();

        $csv = fopen('php://temp', 'r+');

        fputcsv($csv, ['No', 'Nama Tamu', 'Kode Kamar', 'Tipe Kamar', 'Check-in', 'Check-out', 'Lama (Malam)', 'Total', 'Metode Pembayaran']);

        foreach ($reservations as $index => $reservation) {
            fputcsv($csv, [
                $index + 1,
                $reservation->user->username,
                $reservation->kode_kamar,
                $reservation->room->tipe,
                $reservation->check_in->format('d/m/Y'),
                $reservation->check_out->format('d/m/Y'),
                $reservation->lama_malam,
                'Rp '.number_format($reservation->total, 0, ',', '.'),
                $reservation->metode_pembayaran,
            ]);
        }

        rewind($csv);
        $content = stream_get_contents($csv);
        fclose($csv);

        return response($content, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="laporan-reservasi-'.date('Y-m-d').'.csv"',
        ]);
    }
}

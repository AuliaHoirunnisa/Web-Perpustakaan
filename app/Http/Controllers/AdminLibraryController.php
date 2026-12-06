<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Donation;
use App\Models\LibraryProfile;
use App\Models\Loan;
use App\Models\Visitor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminLibraryController extends Controller
{
    public function dashboard(): View
    {
        $totalBooks = Book::count();
        $totalStock = (int) Book::sum('stok');
        $totalVisitors = Visitor::count();
        $activeLoansCount = Loan::whereIn('status', ['dipinjam', 'terlambat'])->count();
        $returnedLoansCount = Loan::where('status', 'dikembalikan')->count();
        $totalDonations = (int) Donation::sum('jumlah_buku');

        $sixMonthsAgo = Carbon::now()->startOfMonth()->subMonths(5);
        $monthlyCounts = Loan::query()
            ->where('tanggal_pinjam', '>=', $sixMonthsAgo->toDateString())
            ->get(['tanggal_pinjam'])
            ->groupBy(fn (Loan $loan) => $loan->tanggal_pinjam->format('Y-m'))
            ->map->count();

        $sixMonthLoans = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $key = $month->format('Y-m');
            $sixMonthLoans[] = [
                'bulan' => $month->translatedFormat('M'),
                'jumlah' => (int) ($monthlyCounts[$key] ?? 0),
            ];
        }

        $topCategories = Book::query()
            ->select('kategori')
            ->selectRaw('COUNT(*) as jumlah_buku')
            ->groupBy('kategori')
            ->orderByDesc('jumlah_buku')
            ->limit(5)
            ->get()
            ->map(function ($row) use ($totalBooks) {
                $count = (int) $row->jumlah_buku;

                return [
                    'kategori' => $row->kategori,
                    'jumlah_buku' => $count,
                    'persen' => $totalBooks > 0 ? (int) round(($count / $totalBooks) * 100) : 0,
                ];
            })
            ->all();

        $summary = [
            'metrics' => [
                ['label' => 'Total Judul Buku', 'nilai' => number_format($totalBooks, 0, ',', '.'), 'keterangan' => number_format($totalStock, 0, ',', '.') . ' eksemplar total'],
                ['label' => 'Total Pengunjung Terdaftar', 'nilai' => number_format($totalVisitors, 0, ',', '.'), 'keterangan' => 'Tercatat di database'],
                ['label' => 'Peminjaman Aktif', 'nilai' => number_format($activeLoansCount, 0, ',', '.'), 'keterangan' => 'Belum dikembalikan'],
                ['label' => 'Pengembalian Tercatat', 'nilai' => number_format($returnedLoansCount, 0, ',', '.'), 'keterangan' => 'Sirkulasi selesai'],
                ['label' => 'Total Donasi Buku', 'nilai' => number_format($totalDonations, 0, ',', '.') . ' eks', 'keterangan' => 'Hibah tercatat'],
            ],
            'six_month_loans' => $sixMonthLoans,
            'top_categories' => $topCategories,
        ];

        $loans = Loan::with(['visitor', 'book'])
            ->orderByDesc('tanggal_pinjam')
            ->orderByDesc('id')
            ->limit(5)
            ->get()
            ->map(fn (Loan $loan) => [
                'id_peminjaman' => $loan->id_peminjaman,
                'tanggal_pinjam' => $loan->tanggal_pinjam?->toDateString(),
                'judul_buku' => $loan->book?->judul ?? '-',
                'pengunjung' => $loan->visitor?->nama ?? '-',
            ])
            ->all();

        $returns = Loan::with(['visitor', 'book', 'fine'])
            ->where('status', 'dikembalikan')
            ->orderByDesc('tanggal_dikembalikan')
            ->orderByDesc('id')
            ->limit(5)
            ->get()
            ->map(function (Loan $loan) {
                $lateDays = $loan->fine?->hari_terlambat ?? 0;

                return [
                    'id_peminjaman' => $loan->id_peminjaman,
                    'tanggal_dikembalikan' => $loan->tanggal_dikembalikan?->toDateString(),
                    'judul_buku' => $loan->book?->judul ?? '-',
                    'status_keterlambatan' => $lateDays > 0 ? "Terlambat {$lateDays} hari" : 'Tepat waktu',
                ];
            })
            ->all();

        return view('admin.dashboard', [
            'summary' => $summary,
            'loans' => $loans,
            'returns' => $returns,
            'profile' => LibraryProfile::currentOrFallback(),
        ]);
    }

    public function reports(Request $request): View
    {
        [$startDate, $endDate, $activeTab, $loans, $donations] = $this->queryReportData($request);

        return view('admin.reports', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'activeTab' => $activeTab,
            'loans' => $loans,
            'donations' => $donations,
        ]);
    }

    public function exportReportCsv(Request $request): StreamedResponse
    {
        [$startDate, $endDate, $activeTab, $loans, $donations] = $this->queryReportData($request);

        $filename = sprintf('laporan-%s-%s-sd-%s.csv', $activeTab, $startDate, $endDate);

        return response()->streamDownload(function () use ($activeTab, $loans, $donations) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membuka karakter Indonesia dengan benar
            fwrite($out, "\xEF\xBB\xBF");

            if ($activeTab === 'donasi') {
                fputcsv($out, ['Nama Donatur', 'Judul Buku', 'Jumlah (Eks)', 'Tanggal Donasi', 'Keterangan']);
                foreach ($donations as $d) {
                    fputcsv($out, [
                        $d['nama_donatur'],
                        $d['judul_buku'],
                        $d['jumlah_buku'],
                        $d['tanggal_donasi'],
                        $d['keterangan'],
                    ]);
                }
            } else {
                fputcsv($out, ['ID Peminjaman', 'Pengunjung', 'Judul Buku', 'Tanggal Pinjam', 'Jatuh Tempo', 'Tanggal Kembali', 'Status']);
                foreach ($loans as $loan) {
                    fputcsv($out, [
                        $loan['id_peminjaman'],
                        $loan['pengunjung'],
                        $loan['judul_buku'],
                        $loan['tanggal_pinjam'],
                        $loan['tanggal_kembali'],
                        $loan['tanggal_dikembalikan'] ?? '-',
                        $loan['status'],
                    ]);
                }
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function printReport(Request $request): View
    {
        [$startDate, $endDate, $activeTab, $loans, $donations] = $this->queryReportData($request);

        return view('admin.reports-print', [
            'profile' => LibraryProfile::currentOrFallback(),
            'startDate' => $startDate,
            'endDate' => $endDate,
            'activeTab' => $activeTab,
            'loans' => $loans,
            'donations' => $donations,
        ]);
    }

    private function queryReportData(Request $request): array
    {
        $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::now()->toDateString());
        $activeTab = $request->query('tab', 'sirkulasi') === 'donasi' ? 'donasi' : 'sirkulasi';

        $loans = Loan::with(['visitor', 'book'])
            ->whereBetween('tanggal_pinjam', [$startDate, $endDate])
            ->orderByDesc('tanggal_pinjam')
            ->get()
            ->map(fn (Loan $loan) => [
                'id_peminjaman' => $loan->id_peminjaman,
                'pengunjung' => $loan->visitor?->nama ?? '-',
                'judul_buku' => $loan->book?->judul ?? '-',
                'tanggal_pinjam' => $loan->tanggal_pinjam?->toDateString(),
                'tanggal_kembali' => $loan->tanggal_kembali_rencana?->toDateString(),
                'tanggal_dikembalikan' => $loan->tanggal_dikembalikan?->toDateString(),
                'status' => ucfirst($loan->status),
            ])
            ->all();

        $donations = Donation::query()
            ->whereBetween('tanggal_donasi', [$startDate, $endDate])
            ->orderByDesc('tanggal_donasi')
            ->get()
            ->map(fn (Donation $d) => [
                'nama_donatur' => $d->nama_donatur,
                'judul_buku' => $d->judul_buku,
                'jumlah_buku' => $d->jumlah_buku,
                'tanggal_donasi' => $d->tanggal_donasi?->toDateString(),
                'keterangan' => $d->keterangan ?? '-',
            ])
            ->all();

        return [$startDate, $endDate, $activeTab, $loans, $donations];
    }
}

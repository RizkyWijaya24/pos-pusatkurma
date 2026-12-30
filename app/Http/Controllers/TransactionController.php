<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use App\Models\InstallmentPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;

class TransactionController extends Controller
{
    /**
     * Display a listing of the logged-in cashier's transactions (Kasir view).
     * Includes daily list, weekly summary, and monthly summary.
     */
    public function index(Request $request)
    {
        $cashierId = auth()->id();
        $now       = Carbon::now();
        $activeTab = $request->input('tab', 'daily');

        $todayStart = Carbon::today()->startOfDay();
        $todayEnd   = Carbon::today()->endOfDay();

        // ---- Daily (paginated list) ----
        $transactions = Transaction::where('cashier_id', $cashierId)
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->with(['cashier:id,name', 'installments:id,transaction_id,amount,payment_method,note,created_at'])
            ->latest('id')
            ->paginate(15);

        // ---- Today totals (hanya select kolom esensial untuk menghemat memori) ----
        $todayTrxList = Transaction::where('cashier_id', $cashierId)
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->with('installments:id,transaction_id,amount,payment_method')
            ->select('id', 'total_price', 'total_cost', 'payment_method', 'payment_status')
            ->get();

        $omsetSum = 0;
        $profitSum = 0;
        $cashSum = 0;
        $qrisSum = 0;
        $debitSum = 0;

        foreach ($todayTrxList as $trx) {
            $omsetSum  += (float) $trx->total_price;
            $profitSum += (float) ($trx->total_price - $trx->total_cost);
            $bd = $trx->payment_breakdown;
            $cashSum  += $bd['cash'];
            $qrisSum  += $bd['qris'];
            $debitSum += $bd['debit'];
        }

        $todayStats = (object) [
            'omset'       => $omsetSum,
            'profit'      => $profitSum,
            'count'       => $todayTrxList->count(),
            'cash_total'  => $cashSum,
            'qris_total'  => $qrisSum,
            'debit_total' => $debitSum,
        ];

        // ---- Weekly summary (Mon–Sun) via DB GROUP BY aggregation ----
        $startOfWeek = $now->copy()->startOfWeek();
        $endOfWeek   = $now->copy()->endOfWeek();
        $weeklyDays  = [];
        for ($d = $startOfWeek->copy(); $d->lte($endOfWeek); $d->addDay()) {
            $weeklyDays[$d->format('Y-m-d')] = [
                'label'     => $d->translatedFormat('l'),
                'sub_label' => $d->translatedFormat('d M Y'),
                'omset'     => 0,
                'profit'    => 0,
                'count'     => 0,
            ];
        }

        $weeklyStats = Transaction::where('cashier_id', $cashierId)
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->selectRaw('DATE(created_at) as date, SUM(total_price) as omset, SUM(total_price - total_cost) as profit, COUNT(id) as count')
            ->groupBy('date')
            ->get()
            ->keyBy('date');

        foreach ($weeklyDays as $key => &$day) {
            if ($weeklyStats->has($key)) {
                $stat = $weeklyStats->get($key);
                $day['omset']  = (int) $stat->omset;
                $day['profit'] = (int) $stat->profit;
                $day['count']  = (int) $stat->count;
            }
        }
        unset($day);

        $weeklyOmset  = array_sum(array_column($weeklyDays, 'omset'));
        $weeklyProfit = array_sum(array_column($weeklyDays, 'profit'));
        $weeklyCount  = array_sum(array_column($weeklyDays, 'count'));

        // ---- Monthly summary (per week) via DB GROUP BY aggregation ----
        $startOfMonth  = $now->copy()->startOfMonth();
        $endOfMonth    = $now->copy()->endOfMonth();
        $daysInMonth   = $now->daysInMonth;
        $monthlyWeeks  = [
            1 => ['label' => 'Minggu 1', 'sub_label' => '01 – 07 ' . $startOfMonth->translatedFormat('F'), 'omset' => 0, 'profit' => 0, 'count' => 0, 'start' => 1,  'end' => 7],
            2 => ['label' => 'Minggu 2', 'sub_label' => '08 – 14 ' . $startOfMonth->translatedFormat('F'), 'omset' => 0, 'profit' => 0, 'count' => 0, 'start' => 8,  'end' => 14],
            3 => ['label' => 'Minggu 3', 'sub_label' => '15 – 21 ' . $startOfMonth->translatedFormat('F'), 'omset' => 0, 'profit' => 0, 'count' => 0, 'start' => 15, 'end' => 21],
            4 => ['label' => 'Minggu 4', 'sub_label' => '22 – 28 ' . $startOfMonth->translatedFormat('F'), 'omset' => 0, 'profit' => 0, 'count' => 0, 'start' => 22, 'end' => 28],
        ];
        if ($daysInMonth > 28) {
            $monthlyWeeks[5] = ['label' => 'Minggu 5', 'sub_label' => '29 – ' . $daysInMonth . ' ' . $startOfMonth->translatedFormat('F'), 'omset' => 0, 'profit' => 0, 'count' => 0, 'start' => 29, 'end' => $daysInMonth];
        }

        $monthlyStats = Transaction::where('cashier_id', $cashierId)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->selectRaw('DAY(created_at) as day_num, SUM(total_price) as omset, SUM(total_price - total_cost) as profit, COUNT(id) as count')
            ->groupBy('day_num')
            ->get();

        foreach ($monthlyStats as $stat) {
            $day = (int) $stat->day_num;
            foreach ($monthlyWeeks as $wNum => &$w) {
                if ($day >= $w['start'] && $day <= $w['end']) {
                    $w['omset']  += (int) $stat->omset;
                    $w['profit'] += (int) $stat->profit;
                    $w['count']  += (int) $stat->count;
                    break;
                }
            }
        }
        unset($w);

        $monthlyOmset  = array_sum(array_column($monthlyWeeks, 'omset'));
        $monthlyProfit = array_sum(array_column($monthlyWeeks, 'profit'));
        $monthlyCount  = array_sum(array_column($monthlyWeeks, 'count'));

        // Daftar seluruh transaksi DP yang belum lunas (lintas hari) untuk kasir / cabangnya
        $authUser   = auth()->user();
        $userBranch = $authUser->branch ?? '';
        $unpaidDpTransactions = Transaction::where('payment_method', 'DP')
            ->where('payment_status', 'unpaid')
            ->when(!$authUser->isAdmin() && !$authUser->isOwner(), function ($q) use ($cashierId, $userBranch) {
                $q->where(function ($sub) use ($cashierId, $userBranch) {
                    $sub->where('cashier_id', $cashierId);
                    if ($userBranch !== '') {
                        $sub->orWhere('branch', $userBranch);
                    }
                });
            })
            ->with(['cashier:id,name', 'installments:id,transaction_id,amount,payment_method,note,created_at'])
            ->latest('id')
            ->get();

        return view('kasir.transactions', compact(
            'transactions',
            'activeTab',
            'now',
            'todayStats',
            'weeklyDays',
            'weeklyOmset',
            'weeklyProfit',
            'weeklyCount',
            'startOfWeek',
            'endOfWeek',
            'monthlyWeeks',
            'monthlyOmset',
            'monthlyProfit',
            'monthlyCount',
            'startOfMonth',
            'unpaidDpTransactions'
        ));
    }

    /**
     * Export kasir's own transaction summary (weekly or monthly) as Excel.
     */
    public function exportKasir(Request $request)
    {
        $type      = $request->input('type', 'weekly'); // 'weekly' or 'monthly'
        $cashierId = auth()->id();
        $cashier   = auth()->user();
        $now       = Carbon::now();
        $printDate = $now->translatedFormat('d F Y - H:i');
        $printedBy = $cashier->name . ' (Kasir)';
        $isPdf     = $request->query('format') === 'pdf';

        if ($type === 'weekly') {
            $startOfWeek = $now->copy()->startOfWeek();
            $endOfWeek   = $now->copy()->endOfWeek();
            $days        = [];
            for ($d = $startOfWeek->copy(); $d->lte($endOfWeek); $d->addDay()) {
                $days[$d->format('Y-m-d')] = [
                    'label'     => $d->translatedFormat('l'),
                    'sub_label' => $d->translatedFormat('d M Y'),
                    'omset'     => 0,
                    'profit'    => 0,
                    'count'     => 0,
                ];
            }
            Transaction::where('cashier_id', $cashierId)
                ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                ->get()
                ->each(function ($trx) use (&$days) {
                    $key = $trx->created_at->format('Y-m-d');
                    if (isset($days[$key])) {
                        $days[$key]['omset']  += (int)$trx->total_price;
                        $days[$key]['profit'] += (int)($trx->total_price - $trx->total_cost);
                        $days[$key]['count']++;
                    }
                });

            $filename    = 'Laporan_Mingguan_Kasir_' . $now->format('Y-m-d') . '.xls';
            $titlePeriod = $startOfWeek->translatedFormat('d M Y') . ' s/d ' . $endOfWeek->translatedFormat('d M Y');

            $isKasir = auth()->user()->isKasir();
            $renderTemplate = function () use ($days, $titlePeriod, $printDate, $printedBy, $cashier, $isKasir, $isPdf) {
                $this->streamKasirWeekly($days, $titlePeriod, $printDate, $printedBy, $cashier->name, $isKasir, $isPdf);
            };

            if ($isPdf) {
                @ini_set('memory_limit', '512M');
                @set_time_limit(180);
                try {
                    ob_start();
                    $renderTemplate();
                    $html = ob_get_clean();

                    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
                    $pdf->setPaper('a4', 'portrait');
                    return $pdf->download(str_replace('.xls', '.pdf', $filename));
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error('Kasir Weekly PDF export failed: ' . $e->getMessage());
                    return response('Gagal mengekspor PDF Mingguan: ' . $e->getMessage(), 500);
                }
            }

            return response()->streamDownload($renderTemplate, $filename, [
                'Content-Type'  => 'application/vnd.ms-excel; charset=UTF-8',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma'        => 'no-cache',
                'Expires'       => '0',
            ]);

        } else { // monthly
            $startOfMonth = $now->copy()->startOfMonth();
            $endOfMonth   = $now->copy()->endOfMonth();
            $daysInMonth  = $now->daysInMonth;
            $weeks        = [
                1 => ['label' => 'Minggu 1', 'sub_label' => '01 – 07 ' . $startOfMonth->translatedFormat('F'), 'omset' => 0, 'profit' => 0, 'count' => 0, 'start' => 1,  'end' => 7],
                2 => ['label' => 'Minggu 2', 'sub_label' => '08 – 14 ' . $startOfMonth->translatedFormat('F'), 'omset' => 0, 'profit' => 0, 'count' => 0, 'start' => 8,  'end' => 14],
                3 => ['label' => 'Minggu 3', 'sub_label' => '15 – 21 ' . $startOfMonth->translatedFormat('F'), 'omset' => 0, 'profit' => 0, 'count' => 0, 'start' => 15, 'end' => 21],
                4 => ['label' => 'Minggu 4', 'sub_label' => '22 – 28 ' . $startOfMonth->translatedFormat('F'), 'omset' => 0, 'profit' => 0, 'count' => 0, 'start' => 22, 'end' => 28],
            ];
            if ($daysInMonth > 28) {
                $weeks[5] = ['label' => 'Minggu 5', 'sub_label' => '29 – ' . $daysInMonth . ' ' . $startOfMonth->translatedFormat('F'), 'omset' => 0, 'profit' => 0, 'count' => 0, 'start' => 29, 'end' => $daysInMonth];
            }
            Transaction::where('cashier_id', $cashierId)
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->get()
                ->each(function ($trx) use (&$weeks) {
                    $day = $trx->created_at->day;
                    foreach ($weeks as $wNum => &$w) {
                        if ($day >= $w['start'] && $day <= $w['end']) {
                            $w['omset']  += (int)$trx->total_price;
                            $w['profit'] += (int)($trx->total_price - $trx->total_cost);
                            $w['count']++;
                            break;
                        }
                    }
                    unset($w);
                });

            $filename    = 'Laporan_Bulanan_Kasir_' . $now->format('Y-m-d') . '.xls';
            $titlePeriod = $startOfMonth->translatedFormat('F Y');

            $isKasir = auth()->user()->isKasir();
            $renderTemplate = function () use ($weeks, $titlePeriod, $printDate, $printedBy, $cashier, $isKasir, $isPdf) {
                $this->streamKasirMonthly($weeks, $titlePeriod, $printDate, $printedBy, $cashier->name, $isKasir, $isPdf);
            };

            if ($isPdf) {
                @ini_set('memory_limit', '512M');
                @set_time_limit(180);
                try {
                    ob_start();
                    $renderTemplate();
                    $html = ob_get_clean();

                    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
                    $pdf->setPaper('a4', 'portrait');
                    return $pdf->download(str_replace('.xls', '.pdf', $filename));
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error('Kasir Weekly PDF export failed: ' . $e->getMessage());
                    return response('Gagal mengekspor PDF Mingguan: ' . $e->getMessage(), 500);
                }
            }

            return response()->streamDownload($renderTemplate, $filename, [
                'Content-Type'  => 'application/vnd.ms-excel; charset=UTF-8',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma'        => 'no-cache',
                'Expires'       => '0',
            ]);
        }
    }

    /**
     * Stream weekly kasir summary as Excel HTML.
     */
    private function streamKasirWeekly(array $days, string $period, string $printDate, string $printedBy, string $cashierName, bool $isKasir = false, bool $isPdf = false): void
    {
        $styles = $this->kasirExcelStyles($isPdf);
        $colspan = $isKasir ? 5 : 6;

        $totalOmset  = 0;
        $totalProfit = 0;
        $totalCount  = 0;
        foreach ($days as $day) {
            $totalOmset  += $day['omset'];
            $totalProfit += $day['profit'];
            $totalCount  += $day['count'];
        }

        echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
        echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"><style>' . $styles . '</style></head><body>';
        
        if ($isPdf) {
            echo $this->pdfHeader('LAPORAN PENJUALAN MINGGUAN KASIR');
            
            $cards = [
                ['label' => 'Total Omset', 'value' => $this->rupiah($totalOmset), 'color' => '#059669'],
            ];
            if (!$isKasir) {
                $cards[] = ['label' => 'Profit Bersih', 'value' => $this->rupiah($totalProfit), 'color' => '#2563eb'];
            }
            $cards[] = ['label' => 'Total Transaksi', 'value' => $totalCount . ' Trx', 'color' => '#d97706'];
            
            echo $this->pdfCards($cards);
        }

        echo '<table style="margin-bottom:16px; width:100%;">';
        if (!$isPdf) {
            echo '<tr><td colspan="' . $colspan . '" class="title" style="height:45px;">LAPORAN PENJUALAN MINGGUAN KASIR</td></tr>';
            echo '<tr><td colspan="' . $colspan . '" class="subtitle" style="height:28px;">' . htmlspecialchars(\App\Models\Setting::shopProfile()['upper_name']) . '</td></tr>';
            echo '<tr><td colspan="' . $colspan . '" class="spacer"></td></tr>';
        }
        echo '<tr><td class="meta-label">Kasir</td><td colspan="' . ($colspan - 1) . '" class="meta-value">' . htmlspecialchars($cashierName) . '</td></tr>';
        echo '<tr><td class="meta-label">Periode</td><td colspan="' . ($colspan - 1) . '" class="meta-value">' . htmlspecialchars($period) . '</td></tr>';
        echo '<tr><td class="meta-label">Tanggal Cetak</td><td colspan="' . ($colspan - 1) . '" class="meta-value">' . htmlspecialchars($printDate) . '</td></tr>';
        echo '<tr><td class="meta-label">Dicetak Oleh</td><td colspan="' . ($colspan - 1) . '" class="meta-value">' . htmlspecialchars($printedBy) . '</td></tr>';
        echo '<tr><td colspan="' . $colspan . '" class="spacer"></td></tr></table>';

        echo '<table><thead><tr>';
        echo '<th style="width:45px;">No</th>';
        echo '<th style="width:190px;">Tanggal</th>';
        echo '<th style="width:130px;">Hari</th>';
        echo '<th style="width:210px;">Total Omset</th>';
        if (!$isKasir) {
            echo '<th style="width:210px;">Profit Bersih</th>';
        }
        echo '<th style="width:130px;">Jml Transaksi</th>';
        echo '</tr></thead><tbody>';

        $idx = 1;
        foreach ($days as $dateStr => $day) {
            $rowClass     = $idx % 2 === 0 ? ' class="stripe"' : '';
            echo '<tr' . $rowClass . '>';
            echo '<td class="center">' . $idx++ . '</td>';
            echo '<td class="center">' . htmlspecialchars($day['sub_label']) . '</td>';
            echo '<td class="center">' . htmlspecialchars($day['label']) . '</td>';
            echo '<td class="currency">' . $this->rupiah($day['omset']) . '</td>';
            if (!$isKasir) {
                echo '<td class="currency">' . $this->rupiah($day['profit']) . '</td>';
            }
            echo '<td class="center">' . $day['count'] . ' Trx</td>';
            echo '</tr>';
        }
        echo '<tr><td colspan="' . $colspan . '" class="spacer"></td></tr>';
        echo '<tr class="total-row"><td colspan="3" class="center bold" style="font-size:11pt;">GRAND TOTAL</td>';
        echo '<td class="currency" style="font-size:11pt;">' . $this->rupiah($totalOmset) . '</td>';
        if (!$isKasir) {
            echo '<td class="currency" style="font-size:11pt;">' . $this->rupiah($totalProfit) . '</td>';
        }
        echo '<td class="center bold">' . $totalCount . ' Trx</td></tr>';
        echo '</tbody></table>';

        if ($isPdf) {
            echo $this->pdfSignature($printedBy);
            echo $this->pdfFooter();
        }

        echo '</body></html>';
    }

    /**
     * Stream monthly kasir summary as Excel HTML.
     */
    private function streamKasirMonthly(array $weeks, string $period, string $printDate, string $printedBy, string $cashierName, bool $isKasir = false, bool $isPdf = false): void
    {
        $styles = $this->kasirExcelStyles($isPdf);
        $colspan = $isKasir ? 5 : 6;

        $totalOmset  = 0;
        $totalProfit = 0;
        $totalCount  = 0;
        foreach ($weeks as $w) {
            $totalOmset  += $w['omset'];
            $totalProfit += $w['profit'];
            $totalCount  += $w['count'];
        }

        echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
        echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"><style>' . $styles . '</style></head><body>';
        
        if ($isPdf) {
            echo $this->pdfHeader('LAPORAN PENJUALAN BULANAN KASIR');
            
            $cards = [
                ['label' => 'Total Omset', 'value' => $this->rupiah($totalOmset), 'color' => '#059669'],
            ];
            if (!$isKasir) {
                $cards[] = ['label' => 'Profit Bersih', 'value' => $this->rupiah($totalProfit), 'color' => '#2563eb'];
            }
            $cards[] = ['label' => 'Total Transaksi', 'value' => $totalCount . ' Trx', 'color' => '#d97706'];
            
            echo $this->pdfCards($cards);
        }

        echo '<table style="margin-bottom:16px; width:100%;">';
        if (!$isPdf) {
            echo '<tr><td colspan="' . $colspan . '" class="title" style="height:45px;">LAPORAN PENJUALAN BULANAN KASIR</td></tr>';
            echo '<tr><td colspan="' . $colspan . '" class="subtitle" style="height:28px;">' . htmlspecialchars(\App\Models\Setting::shopProfile()['upper_name']) . '</td></tr>';
            echo '<tr><td colspan="' . $colspan . '" class="spacer"></td></tr>';
        }
        echo '<tr><td class="meta-label">Kasir</td><td colspan="' . ($colspan - 1) . '" class="meta-value">' . htmlspecialchars($cashierName) . '</td></tr>';
        echo '<tr><td class="meta-label">Periode</td><td colspan="' . ($colspan - 1) . '" class="meta-value">' . htmlspecialchars($period) . '</td></tr>';
        echo '<tr><td class="meta-label">Tanggal Cetak</td><td colspan="' . ($colspan - 1) . '" class="meta-value">' . htmlspecialchars($printDate) . '</td></tr>';
        echo '<tr><td class="meta-label">Dicetak Oleh</td><td colspan="' . ($colspan - 1) . '" class="meta-value">' . htmlspecialchars($printedBy) . '</td></tr>';
        echo '<tr><td colspan="' . $colspan . '" class="spacer"></td></tr></table>';

        echo '<table><thead><tr>';
        echo '<th style="width:45px;">No</th>';
        echo '<th style="width:150px;">Periode</th>';
        echo '<th style="width:220px;">Rentang Tanggal</th>';
        echo '<th style="width:210px;">Total Omset</th>';
        if (!$isKasir) {
            echo '<th style="width:210px;">Profit Bersih</th>';
        }
        echo '<th style="width:130px;">Jml Transaksi</th>';
        echo '</tr></thead><tbody>';

        $idx = 1;
        foreach ($weeks as $wNum => $w) {
            $rowClass     = $idx % 2 === 0 ? ' class="stripe"' : '';
            echo '<tr' . $rowClass . '>';
            echo '<td class="center">' . $idx++ . '</td>';
            echo '<td class="center">' . htmlspecialchars($w['label']) . '</td>';
            echo '<td class="center">' . htmlspecialchars($w['sub_label']) . '</td>';
            echo '<td class="currency">' . $this->rupiah($w['omset']) . '</td>';
            if (!$isKasir) {
                echo '<td class="currency">' . $this->rupiah($w['profit']) . '</td>';
            }
            echo '<td class="center">' . $w['count'] . ' Trx</td>';
            echo '</tr>';
        }
        echo '<tr><td colspan="' . $colspan . '" class="spacer"></td></tr>';
        echo '<tr class="total-row"><td colspan="3" class="center bold" style="font-size:11pt;">GRAND TOTAL</td>';
        echo '<td class="currency" style="font-size:11pt;">' . $this->rupiah($totalOmset) . '</td>';
        if (!$isKasir) {
            echo '<td class="currency" style="font-size:11pt;">' . $this->rupiah($totalProfit) . '</td>';
        }
        echo '<td class="center bold">' . $totalCount . ' Trx</td></tr>';
        echo '</tbody></table>';

        if ($isPdf) {
            echo $this->pdfSignature($printedBy);
            echo $this->pdfFooter();
        }

        echo '</body></html>';
    }

    /**
     * Excel styles for kasir export.
     */
    private function kasirExcelStyles(bool $isPdf = false): string
    {
        $extraStyles = $isPdf ? '@page { margin: 1.2cm 1.0cm; } table { width: 100%; margin: 0 auto; } th { width: auto !important; font-size: 8.5pt !important; padding: 6px 4px !important; } td { font-size: 8pt !important; padding: 5px 4px !important; } ' : '';
        return implode('', [
            $extraStyles,
            'body{font-family:"Segoe UI",Arial,sans-serif;}',
            'table{border-collapse:collapse;}',
            'th{background-color:#059669;color:#fff;font-weight:bold;border:1px solid #047857;padding:10px 14px;font-size:11pt;white-space:nowrap;}',
            'td{border:1px solid #d1fae5;padding:8px 12px;font-size:10pt;vertical-align:middle;}',
            '.title{font-size:16pt;font-weight:bold;color:#064e3b;text-align:center;border:none !important;}',
            '.subtitle{font-size:12pt;font-weight:bold;color:#10b981;text-align:center;border:none !important;}',
            '.meta-label{font-weight:bold;color:#374151;background-color:#f0fdf4;width:160px;border:1px solid #d1fae5;}',
            '.meta-value{color:#1f2937;border:1px solid #d1fae5;}',
            '.center{text-align:center;}',
            '.bold{font-weight:bold;}',
            '.currency{text-align:right;font-weight:bold;color:#065f46;}',
            '.total-row{background-color:#d1fae5;font-weight:bold;color:#064e3b;}',
            '.spacer{border:none !important;height:10px;}',
            '.stripe{background-color:#f9fafb;}',
        ]);
    }

    /**
     * Terapkan filter tipe transaksi (wholesale / retail / online) ke query Transaction.
     */
    private function applyTransactionTypeFilter($query, ?string $transactionType): void
    {
        if ($transactionType === 'wholesale') {
            $query->where(function ($q) {
                $q->where('transaction_type', 'wholesale')
                  ->orWhere('transaction_code', 'like', 'PRT-%');
            });
        } elseif ($transactionType === 'online') {
            $query->where(function ($q) {
                $q->where('transaction_type', 'online')
                  ->orWhere('transaction_code', 'like', 'PK-ORD-%');
            });
        } elseif ($transactionType === 'retail') {
            $query->where(function ($q) {
                $q->where(function ($q2) {
                    $q2->whereNull('transaction_type')
                       ->orWhereNotIn('transaction_type', ['wholesale', 'online']);
                })
                ->where('transaction_code', 'not like', 'PRT-%')
                ->where('transaction_code', 'not like', 'PK-ORD-%');
            });
        }
    }

    /**
     * Display ALL transactions for admin — with edit/delete capabilities.
     */
    public function adminIndex(Request $request)
    {
        $query = Transaction::with(['cashier', 'installments:id,transaction_id,amount,payment_method'])->latest();

        // Optional date filter - default to today
        $date = $request->has('date') ? $request->input('date') : Carbon::today()->toDateString();
        $filterType = $request->input('filter_type', 'harian');
        $transactionType = $request->input('transaction_type', '');

        if (!empty($date)) {
            $carbonDate = Carbon::parse($date);
            if ($filterType === 'mingguan') {
                $start = $carbonDate->copy()->startOfWeek();
                $end = $carbonDate->copy()->endOfWeek();
                $query->whereBetween('created_at', [$start, $end]);
            } elseif ($filterType === 'bulanan') {
                $start = $carbonDate->copy()->startOfMonth();
                $end = $carbonDate->copy()->endOfMonth();
                $query->whereBetween('created_at', [$start, $end]);
            } else {
                $query->whereDate('created_at', $date);
            }
        }

        // Optional branch filter
        if ($request->filled('branch')) {
            $query->where('branch', $request->branch);
        }

        // Optional transaction type filter (wholesale / retail / online)
        $this->applyTransactionTypeFilter($query, $transactionType);

        $transactions = $query->paginate(20)->withQueryString();

        // Fetch paginated expenses with filters
        $expenseQuery = \App\Models\Expense::with('cashier')->latest();
        if (!empty($date)) {
            $carbonDate = Carbon::parse($date);
            if ($filterType === 'mingguan') {
                $start = $carbonDate->copy()->startOfWeek();
                $end = $carbonDate->copy()->endOfWeek();
                $expenseQuery->whereBetween('created_at', [$start, $end]);
            } elseif ($filterType === 'bulanan') {
                $start = $carbonDate->copy()->startOfMonth();
                $end = $carbonDate->copy()->endOfMonth();
                $expenseQuery->whereBetween('created_at', [$start, $end]);
            } else {
                $expenseQuery->whereDate('created_at', $date);
            }
        }
        if ($request->filled('branch')) {
            $expenseQuery->where('branch', $request->branch);
        }
        $expenses = $expenseQuery->paginate(20, ['*'], 'expense_page')->withQueryString();

        // Resolve target date (defaults to today)
        $targetDate = !empty($date) ? Carbon::parse($date) : Carbon::today();

        // Calculate time ranges based on the target date
        $today        = $targetDate->copy()->startOfDay();
        $startOfWeek  = $targetDate->copy()->startOfWeek();
        $endOfWeek    = $targetDate->copy()->endOfWeek();
        $startOfMonth = $targetDate->copy()->startOfMonth();
        $endOfMonth   = $targetDate->copy()->endOfMonth();

        // Apply branch & transaction type filters to stats if specified (exclude cancelled)
        $statsQuery = function () use ($request, $transactionType) {
            $q = Transaction::query()->where(function ($s) {
                $s->whereNull('payment_status')->orWhere('payment_status', '!=', 'cancelled');
            });
            if ($request->filled('branch')) {
                $q->where('branch', $request->branch);
            }
            $this->applyTransactionTypeFilter($q, $transactionType);
            return $q;
        };

        $weeklyStats = $statsQuery()
            ->selectRaw('SUM(total_price) as omset, SUM(total_price - total_cost) as profit')
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->first();

        $monthlyStats = $statsQuery()
            ->selectRaw('SUM(total_price) as omset, SUM(total_price - total_cost) as profit')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->first();

        $periodTrxs = $statsQuery();
        $carbonDate = Carbon::parse($date);
        if ($filterType === 'mingguan') {
            $periodTrxs->whereBetween('created_at', [$carbonDate->copy()->startOfWeek(), $carbonDate->copy()->endOfWeek()]);
        } elseif ($filterType === 'bulanan') {
            $periodTrxs->whereBetween('created_at', [$carbonDate->copy()->startOfMonth(), $carbonDate->copy()->endOfMonth()]);
        } else {
            $periodTrxs->whereDate('created_at', $today);
        }
        $periodTrxList = $periodTrxs
            ->select('id', 'total_price', 'total_cost', 'payment_method')
            ->get();

        $todayOmset  = 0;
        $todayProfit = 0;
        $todayCash   = 0;
        $todayQris   = 0;
        $todayDebit  = 0;

        foreach ($periodTrxList as $trx) {
            $todayOmset  += (float) $trx->total_price;
            $todayProfit += (float) ($trx->total_price - $trx->total_cost);
            $bd = $trx->payment_breakdown;
            $todayCash  += $bd['cash'];
            $todayQris  += $bd['qris'];
            $todayDebit += $bd['debit'];
        }

        $weeklyOmset   = (float) ($weeklyStats->omset ?? 0);
        $weeklyProfit  = (float) ($weeklyStats->profit ?? 0);
        $monthlyOmset  = (float) ($monthlyStats->omset ?? 0);
        $monthlyProfit = (float) ($monthlyStats->profit ?? 0);

        // All unique branches for dropdown — optimized single UNION query
        $branches = \DB::table('users')
            ->where('role', 'kasir')
            ->whereNotNull('branch')
            ->where('branch', '<>', '')
            ->select('branch')
            ->union(
                \DB::table('transactions')
                    ->whereNotNull('branch')
                    ->where('branch', '<>', '')
                    ->select('branch')
            )
            ->pluck('branch')
            ->sort()
            ->values();
        $activeBranch = $request->input('branch', '');

        return view('admin.transactions', compact(
            'transactions',
            'expenses',
            'weeklyOmset',
            'weeklyProfit',
            'monthlyOmset',
            'monthlyProfit',
            'todayOmset',
            'todayProfit',
            'todayCash',
            'todayQris',
            'todayDebit',
            'targetDate',
            'startOfWeek',
            'endOfWeek',
            'branches',
            'activeBranch'
        ));
    }

    /**
     * Display ALL transactions for owner — read-only.
     */
    public function ownerIndex(Request $request)
    {
        $query = Transaction::with(['cashier', 'installments:id,transaction_id,amount,payment_method'])->latest();

        // Optional date filter - default to today
        $date = $request->has('date') ? $request->input('date') : Carbon::today()->toDateString();
        $filterType = $request->input('filter_type', 'harian');
        $transactionType = $request->input('transaction_type', '');

        if (!empty($date)) {
            $carbonDate = Carbon::parse($date);
            if ($filterType === 'mingguan') {
                $start = $carbonDate->copy()->startOfWeek();
                $end = $carbonDate->copy()->endOfWeek();
                $query->whereBetween('created_at', [$start, $end]);
            } elseif ($filterType === 'bulanan') {
                $start = $carbonDate->copy()->startOfMonth();
                $end = $carbonDate->copy()->endOfMonth();
                $query->whereBetween('created_at', [$start, $end]);
            } else {
                $query->whereDate('created_at', $date);
            }
        }

        // Optional branch filter
        if ($request->filled('branch')) {
            $query->where('branch', $request->branch);
        }

        // Optional transaction type filter (wholesale / retail / online)
        $this->applyTransactionTypeFilter($query, $transactionType);

        $transactions = $query->paginate(20)->withQueryString();

        // Fetch paginated expenses with filters
        $expenseQuery = \App\Models\Expense::with('cashier')->latest();
        if (!empty($date)) {
            $carbonDate = Carbon::parse($date);
            if ($filterType === 'mingguan') {
                $start = $carbonDate->copy()->startOfWeek();
                $end = $carbonDate->copy()->endOfWeek();
                $expenseQuery->whereBetween('created_at', [$start, $end]);
            } elseif ($filterType === 'bulanan') {
                $start = $carbonDate->copy()->startOfMonth();
                $end = $carbonDate->copy()->endOfMonth();
                $expenseQuery->whereBetween('created_at', [$start, $end]);
            } else {
                $expenseQuery->whereDate('created_at', $date);
            }
        }
        if ($request->filled('branch')) {
            $expenseQuery->where('branch', $request->branch);
        }
        $expenses = $expenseQuery->paginate(20, ['*'], 'expense_page')->withQueryString();

        // Resolve target date (defaults to today)
        $targetDate = !empty($date) ? Carbon::parse($date) : Carbon::today();

        // Calculate time ranges based on the target date
        $today        = $targetDate->copy()->startOfDay();
        $startOfWeek  = $targetDate->copy()->startOfWeek();
        $endOfWeek    = $targetDate->copy()->endOfWeek();
        $startOfMonth = $targetDate->copy()->startOfMonth();
        $endOfMonth   = $targetDate->copy()->endOfMonth();

        // Apply branch & transaction type filters to stats if specified (exclude cancelled)
        $statsQuery = function () use ($request, $transactionType) {
            $q = Transaction::query()->where(function ($s) {
                $s->whereNull('payment_status')->orWhere('payment_status', '!=', 'cancelled');
            });
            if ($request->filled('branch')) {
                $q->where('branch', $request->branch);
            }
            $this->applyTransactionTypeFilter($q, $transactionType);
            return $q;
        };

        $weeklyStats = $statsQuery()
            ->selectRaw('SUM(total_price) as omset, SUM(total_price - total_cost) as profit')
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->first();

        $monthlyStats = $statsQuery()
            ->selectRaw('SUM(total_price) as omset, SUM(total_price - total_cost) as profit')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->first();

        $periodTrxs = $statsQuery();
        $carbonDate = Carbon::parse($date);
        if ($filterType === 'mingguan') {
            $periodTrxs->whereBetween('created_at', [$carbonDate->copy()->startOfWeek(), $carbonDate->copy()->endOfWeek()]);
        } elseif ($filterType === 'bulanan') {
            $periodTrxs->whereBetween('created_at', [$carbonDate->copy()->startOfMonth(), $carbonDate->copy()->endOfMonth()]);
        } else {
            $periodTrxs->whereDate('created_at', $today);
        }
        $periodTrxList = $periodTrxs
            ->select('id', 'total_price', 'total_cost', 'payment_method')
            ->get();

        $todayOmset  = 0;
        $todayProfit = 0;
        $todayCash   = 0;
        $todayQris   = 0;
        $todayDebit  = 0;

        foreach ($periodTrxList as $trx) {
            $todayOmset  += (float) $trx->total_price;
            $todayProfit += (float) ($trx->total_price - $trx->total_cost);
            $bd = $trx->payment_breakdown;
            $todayCash  += $bd['cash'];
            $todayQris  += $bd['qris'];
            $todayDebit += $bd['debit'];
        }

        $weeklyOmset   = (float) ($weeklyStats->omset ?? 0);
        $weeklyProfit  = (float) ($weeklyStats->profit ?? 0);
        $monthlyOmset  = (float) ($monthlyStats->omset ?? 0);
        $monthlyProfit = (float) ($monthlyStats->profit ?? 0);

        // All unique branches for dropdown — optimized single UNION query
        $branches = \DB::table('users')
            ->where('role', 'kasir')
            ->whereNotNull('branch')
            ->where('branch', '<>', '')
            ->select('branch')
            ->union(
                \DB::table('transactions')
                    ->whereNotNull('branch')
                    ->where('branch', '<>', '')
                    ->select('branch')
            )
            ->pluck('branch')
            ->sort()
            ->values();
        $activeBranch = $request->input('branch', '');

        return view('owner.transactions', compact(
            'transactions',
            'expenses',
            'weeklyOmset',
            'weeklyProfit',
            'monthlyOmset',
            'monthlyProfit',
            'todayOmset',
            'todayProfit',
            'todayCash',
            'todayQris',
            'todayDebit',
            'targetDate',
            'startOfWeek',
            'endOfWeek',
            'branches',
            'activeBranch'
        ));
    }

    /**
     * Store a newly completed transaction in storage.
     * Automatically copies the cashier's branch to the transaction.
     * Stok dikurangi dari cabang kasir (bukan global) via StockService.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'total_price' => 'required|integer|min:0',
            'discount' => 'nullable|integer|min:0',
            'promo_code' => 'nullable|string|max:60',
            'payment_method' => 'required|string',
            'customer_name' => 'required_if:payment_method,DP|nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:30',
            'dp_amount' => 'required_if:payment_method,DP|nullable|integer|min:1',
            'dp_payment_method' => 'nullable|string|in:Cash,QRIS,Debit,Transfer',
            'dp_note' => 'nullable|string|max:255',
            'affiliate_id' => 'nullable|exists:affiliates,id',
            'member_id' => 'nullable|integer',
            'points_redeemed' => 'nullable|integer|min:0',
            'pax_count' => 'nullable|integer|min:0',
            'items' => 'required|array|min:1',
            'items.*.id' => 'nullable|integer',
            'items.*.name' => 'required|string',
            'items.*.qty' => 'required|numeric|min:0',
            'items.*.price_unit' => 'required|string',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.is_free_gift' => 'nullable|boolean',
            'items.*.gift_promo_id' => 'nullable|integer',
        ], [
            'customer_name.required_if' => 'Nama pemesan wajib diisi untuk metode pembayaran DP.',
            'dp_amount.required_if'     => 'Nominal DP wajib diisi.',
            'dp_amount.min'             => 'Nominal DP minimal Rp 1.',
        ]);

        $isDp = $request->payment_method === 'DP';
        $dpAmount = $isDp ? (int) $request->input('dp_amount', 0) : 0;
        $dpPayMethod = $request->input('dp_payment_method', 'Cash') ?: 'Cash';
        $dpNote = trim((string) $request->input('dp_note', ''));
        $customerName = trim((string) $request->input('customer_name', ''));
        $customerPhone = trim((string) $request->input('customer_phone', ''));

        // Automatically inherit cashier's branch
        $cashierBranch = auth()->user()->branch ?? 'Cabang Rumah';

        // ── Pre-load semua produk dalam 1 query (fix N+1) ───────────────────
        $itemIds   = collect($request->items)->pluck('id')->filter()->values()->toArray();
        $itemNames = collect($request->items)->pluck('name')->values()->toArray();
        $productsById   = \App\Models\Product::whereIn('id', $itemIds)->get()->keyBy('id');
        $productsByName = \App\Models\Product::whereIn('name', $itemNames)
            ->when(!empty($itemIds), fn($q) => $q->whereNotIn('id', $itemIds))
            ->get()->keyBy('name');

        $resolveProduct = function ($item) use ($productsById, $productsByName) {
            if (!empty($item['id']) && $productsById->has($item['id'])) {
                return $productsById->get($item['id']);
            }
            return $productsByName->get($item['name']);
        };

        $member = null;
        if ($request->filled('member_id') && \Illuminate\Support\Facades\Schema::hasTable('members')) {
            $member = \App\Models\Member::where('id', (int) $request->input('member_id'))->first();
            if ($member) {
                if ($customerName === '') {
                    $customerName = $member->name;
                }
                if ($customerPhone === '') {
                    $customerPhone = $member->phone_normalized;
                }
            }
        }

        if ($isDp && $customerName === '') {
            return response()->json([
                'success' => false,
                'message' => 'Nama pemesan wajib diisi untuk metode pembayaran DP.'
            ], 422);
        }

        // Hitung subtotal berbayar server-side (tidak termasuk hadiah gratis) untuk validasi promo kupon & hadiah gratis
        $memberTierForCheck = ($member && $member->is_active) ? $member->tier : null;
        $paidSubtotalServer = 0;
        foreach ($request->items as $rawIt) {
            if (!empty($rawIt['is_free_gift'])) {
                continue;
            }
            $itQty = (float) ($rawIt['qty'] ?? 0);
            $prodForCheck = $resolveProduct($rawIt);
            if ($prodForCheck) {
                $unitForCheck = $prodForCheck->resolveUnitPrice($itQty, $memberTierForCheck)['unit_price'];
            } else {
                $unitForCheck = (int) round((float) ($rawIt['price'] ?? 0));
            }
            $paidSubtotalServer += (int) (round(($unitForCheck * $itQty) / 500) * 500);
        }

        $promoService = app(\App\Services\PromoService::class);
        $appliedFreeGiftPromoIds = [];
        try {
            $appliedFreeGiftPromoIds = $promoService->validateFreeGiftItems(
                $request->items,
                $paidSubtotalServer,
                'pos',
                $cashierBranch,
                $member ? $member->isReseller() : false
            );
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        $appliedPromoCode = null;
        if ($request->filled('promo_code')) {
            $couponCheck = $promoService->validateCoupon(
                (string) $request->input('promo_code'),
                $paidSubtotalServer,
                'pos',
                $cashierBranch
            );
            if ($couponCheck['valid']) {
                $appliedPromoCode = $couponCheck['code'];
            }
        }

        $loyaltyService = app(\App\Services\MemberLoyaltyService::class);
        try {
            $loyaltyEval = $loyaltyService->evaluateCheckout(
                $request->items,
                $productsById,
                $productsByName,
                $member,
                (int) $request->input('discount', 0),
                (int) $request->input('points_redeemed', 0),
                $request->filled('affiliate_id')
            );
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        $finalTotal = $loyaltyEval['final_total'];

        if ($isDp) {
            if ($dpAmount <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nominal DP harus lebih dari Rp 0.'
                ], 422);
            }
            if ($dpAmount >= $finalTotal) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nominal DP sama dengan atau melebihi total tagihan. Gunakan metode Tunai, QRIS, Debit, atau SPLIT untuk pembayaran lunas.'
                ], 422);
            }
        }

        $itemsSummary = $loyaltyEval['items_summary'];

        // Validate stock for each item (aggregated by product to avoid multi-item bypass)
        $aggregatedItems = [];
        foreach ($request->items as $item) {
            $product = $resolveProduct($item);
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk "' . $item['name'] . '" tidak ditemukan di database.'
                ], 422);
            }
            if (isset($product->is_active) && !$product->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk "' . $product->name . '" sedang nonaktif dan tidak dapat ditransaksikan.'
                ], 422);
            }
            $pId = $product->id;
            if (!isset($aggregatedItems[$pId])) {
                $aggregatedItems[$pId] = [
                    'product' => $product,
                    'qty' => 0.0,
                ];
            }
            $aggregatedItems[$pId]['qty'] += floatval($item['qty']);
        }

        $branchLocation = \App\Models\StockLocation::findByBranchName($cashierBranch);
        foreach ($aggregatedItems as $agg) {
            $product = $agg['product'];
            $qtyRequested = $agg['qty'];
            
            $availableStock = $branchLocation 
                ? $product->getStockAtLocation($branchLocation->id) 
                : $product->stock;

            if ($availableStock < $qtyRequested) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok produk "' . $product->name . '" tidak mencukupi! Tersedia: ' . $availableStock . ' ' . $product->price_unit . ', diminta: ' . $qtyRequested . ' ' . $product->price_unit
                ], 422);
            }
        }

        // Gunakan HPP server-side dari evaluasi loyalty
        $totalCost = (int) $loyaltyEval['total_cost'];

        $lockKey = 'pos_submit_lock_' . (auth()->id() ?? 'guest') . '_' . md5(json_encode([
            'total'  => $loyaltyEval['final_total'],
            'method' => $request->payment_method,
            'member' => $member?->id,
            'items'  => $request->items,
        ]));
        $lock = Cache::lock($lockKey, 4);
        if (!$lock->get()) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi sedang diproses. Mohon tunggu sebentar agar tidak terjadi pencatatan ganda.'
            ], 429);
        }

        // ── Bungkus dalam DB::transaction agar data selalu konsisten (All-or-Nothing) ──
        try {
            $transaction = DB::transaction(function () use (
                $request, $itemsSummary, $cashierBranch, $totalCost, $resolveProduct,
                $isDp, $dpAmount, $dpPayMethod, $dpNote, $customerName, $customerPhone,
                $member, $loyaltyEval, $loyaltyService
            ) {
                $trxAttrs = [
                    'cashier_id'       => auth()->id(),
                    'affiliate_id'     => $request->input('affiliate_id'),
                    'pax_count'        => $request->input('pax_count', 0),
                    'transaction_code' => 'TRX-' . Carbon::now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -6)),
                    'transaction_type' => 'retail',
                    'customer_name'    => $customerName !== '' ? $customerName : null,
                    'customer_phone'   => $customerPhone !== '' ? $customerPhone : null,
                    'items_summary'    => $itemsSummary,
                    'total_price'      => $loyaltyEval['final_total'],
                    'discount'         => $loyaltyEval['manual_discount'],
                    'total_cost'       => $totalCost,
                    'payment_method'   => $request->payment_method,
                    'payment_status'   => $isDp ? 'unpaid' : 'paid',
                    'branch'           => $cashierBranch,
                ];

                if (\Illuminate\Support\Facades\Schema::hasColumn('transactions', 'member_id')) {
                    $trxAttrs['member_id'] = $member?->id;
                    $trxAttrs['member_tier_applied'] = $loyaltyEval['member_tier_applied'];
                    $trxAttrs['points_redeemed'] = $loyaltyEval['points_redeemed'];
                    $trxAttrs['points_discount'] = $loyaltyEval['points_discount'];
                    $trxAttrs['points_earned'] = $isDp ? 0 : $loyaltyEval['points_earned'];
                    $trxAttrs['point_eligible_subtotal'] = $loyaltyEval['point_eligible_subtotal'];
                }

                $trx = Transaction::create($trxAttrs);

                if ($isDp && $dpAmount > 0) {
                    $trx->installments()->create([
                        'amount'         => $dpAmount,
                        'payment_method' => $dpPayMethod,
                        'note'           => $dpNote !== '' ? 'DP Awal (Kasir): ' . $dpNote : 'DP Awal (Kasir)',
                    ]);
                }

                $loyaltyService->applyToTransaction($trx, $member, $loyaltyEval, auth()->user());

                // Hitung & catat potongan komisi dari omset ke komisi_ledger jika berafiliasi
                if ($request->filled('affiliate_id')) {
                    app(\App\Services\AffiliateService::class)->recordCommission(
                        $trx,
                        $request->input('affiliate_id'),
                        (int) $request->input('pax_count', 0)
                    );
                }

                // Kurangi stok per cabang kasir via StockService
                $stockService   = app(\App\Services\StockService::class);
                $branchLocation = \App\Models\StockLocation::findByBranchName($cashierBranch);

                foreach ($request->items as $item) {
                    $product = $resolveProduct($item);

                    if ($product) {
                        if ($branchLocation) {
                            $stockService->deductSaleStock(
                                $product,
                                $branchLocation,
                                floatval($item['qty']),
                                $trx->id,
                                auth()->user()
                            );
                        } else {
                            // Fallback: lokasi cabang belum terdaftar di sistem
                            $product->decrement('stock', floatval($item['qty']));
                            \App\Support\PosCache::flushProducts();
                        }
                    }
                }

                return $trx;
            });
        } catch (\Throwable $e) {
            Log::error('POS Transaction store failed (rolled back): ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'trace'   => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Transaksi gagal diproses dan dibatalkan otomatis (tidak ada data yang masuk): ' . $e->getMessage(),
            ], 422);
        } finally {
            $lock->release();
        }

        if ($appliedPromoCode) {
            app(\App\Services\PromoService::class)->incrementUsageByCode($appliedPromoCode);
        }
        if (!empty($appliedFreeGiftPromoIds)) {
            app(\App\Services\PromoService::class)->incrementUsageByIds($appliedFreeGiftPromoIds);
        }

        $transaction->load('installments', 'member');
        $bd = $transaction->payment_breakdown;

        if ($transaction->member) {
            try {
                \App\Events\MemberTransactionCompleted::dispatch($transaction, $transaction->member, 'checkout');
            } catch (\Throwable $e) {
                Log::warning('MemberTransactionCompleted dispatch failed: ' . $e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil dicatat!',
            'transaction' => [
                'id'                  => $transaction->id,
                'time'                => $transaction->created_at->format('H:i'),
                'transaction_code'    => $transaction->transaction_code,
                'items_summary'       => $transaction->items_summary,
                'payment_method'      => $transaction->payment_method,
                'payment_status'      => $transaction->payment_status ?? 'paid',
                'customer_name'       => $transaction->customer_name,
                'customer_phone'      => $transaction->customer_phone,
                'total_price'         => (int) $transaction->total_price,
                'discount'            => (int) $transaction->discount,
                'points_redeemed'     => (int) ($transaction->points_redeemed ?? 0),
                'points_discount'     => (int) ($transaction->points_discount ?? 0),
                'points_earned'       => (int) ($transaction->points_earned ?? 0),
                'member'              => $transaction->member ? [
                    'id' => $transaction->member->id,
                    'member_code' => $transaction->member->member_code,
                    'name' => $transaction->member->name,
                    'phone_normalized' => $transaction->member->phone_normalized,
                    'tier' => $transaction->member->tier,
                    'points_balance' => (int) $transaction->member->points_balance,
                ] : null,
                'paid_amount'         => (int) round($transaction->paid_amount),
                'remaining_amount'    => (int) round($transaction->remaining_amount),
                'cash_in_amount'      => (float) ($bd['cash'] ?? 0),
                'dp_payment_method'   => $isDp ? $dpPayMethod : null,
                'dp_note'                      => $dpNote !== '' ? $dpNote : null,
                'digital_receipt_url'          => URL::signedRoute('receipt.digital', ['transaction' => $transaction->id]),
                'digital_receipt_download_url' => URL::signedRoute('receipt.digital', ['transaction' => $transaction->id, 'download' => 1]),
                // items_sold: dipakai Alpine.js untuk update stok produk real-time tanpa refresh
                'items_sold'       => collect($request->items)
                    ->filter(fn($item) => !empty($item['id']))
                    ->map(fn($item) => [
                        'id'  => (int) $item['id'],
                        'qty' => (float) $item['qty'],
                    ])
                    ->values(),
            ]
        ]);
    }

    /**
     * Update a transaction (Admin only).
     */
    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'items_summary'  => 'required|string|max:1000',
            'total_price'    => 'required|integer|min:0',
            'payment_method' => 'required|string',
            'payment_status' => 'nullable|string|in:paid,unpaid,cancelled',
        ]);

        $oldStatus = $transaction->payment_status ?? 'paid';
        $newStatus = $validated['payment_status'] ?? $oldStatus;

        try {
            DB::transaction(function () use ($transaction, $validated, $oldStatus, $newStatus) {
                $transaction->update($validated);

                // Jika status diubah menjadi cancelled, kembalikan stok & poin member
                if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
                    app(\App\Services\StockService::class)->restoreTransactionStock(
                        $transaction,
                        "Pengembalian stok: Status transaksi #{$transaction->transaction_code} diubah menjadi dibatalkan"
                    );
                    if ($transaction->komisiLedger) {
                        $transaction->komisiLedger->delete();
                    }
                    app(\App\Services\MemberLoyaltyService::class)->reverseTransactionLoyalty(
                        $transaction,
                        "Pembatalan transaksi #{$transaction->transaction_code}",
                        auth()->user()
                    );
                } elseif ($oldStatus === 'cancelled' && in_array($newStatus, ['paid', 'unpaid'])) {
                    // Jika diaktifkan kembali dari cancelled, potong ulang stok
                    app(\App\Services\StockService::class)->reDeductTransactionStock(
                        $transaction,
                        "Potong ulang stok: Transaksi #{$transaction->transaction_code} diaktifkan kembali"
                    );
                }
            });
        } catch (\Throwable $e) {
            Log::error('Transaction update failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui transaksi (data dikembalikan seperti semula): ' . $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil diperbarui!',
        ]);
    }

    /**
     * Cancel a transaction and return stock (Admin only).
     */
    public function cancel(Transaction $transaction)
    {
        if ($transaction->payment_status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => "Transaksi #{$transaction->transaction_code} sudah berstatus dibatalkan sebelumnya.",
            ], 422);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($transaction) {
            // 1. Kembalikan stok produk ke cabang terkait
            app(\App\Services\StockService::class)->restoreTransactionStock(
                $transaction,
                "Pengembalian stok: Transaksi #{$transaction->transaction_code} dibatalkan oleh admin"
            );

            // 2. Batalkan komisi afiliasi & balikkan mutasi poin member jika ada
            if ($transaction->komisiLedger) {
                $transaction->komisiLedger->delete();
            }
            app(\App\Services\MemberLoyaltyService::class)->reverseTransactionLoyalty(
                $transaction,
                "Pembatalan transaksi #{$transaction->transaction_code} oleh admin",
                auth()->user()
            );

            // 3. Update status pembayaran menjadi cancelled
            $transaction->update(['payment_status' => 'cancelled']);
        });

        return response()->json([
            'success'        => true,
            'message'        => "Transaksi #{$transaction->transaction_code} berhasil dibatalkan dan stok produk telah dikembalikan!",
            'payment_status' => 'cancelled',
        ]);
    }

    /**
     * Delete a transaction (Admin only).
     * Stok dikembalikan secara otomatis.
     */
    public function destroy(Transaction $transaction)
    {
        $code = $transaction->transaction_code;

        try {
            DB::transaction(function () use ($transaction, $code) {
                // Kembalikan stok produk jika belum dibatalkan/dikembalikan sebelumnya
                app(\App\Services\StockService::class)->restoreTransactionStock(
                    $transaction,
                    "Pengembalian stok: Transaksi #{$code} dihapus oleh admin"
                );

                if ($transaction->komisiLedger) {
                    $transaction->komisiLedger->delete();
                }

                app(\App\Services\MemberLoyaltyService::class)->reverseTransactionLoyalty(
                    $transaction,
                    "Penghapusan transaksi #{$code} oleh admin",
                    auth()->user()
                );

                $transaction->delete();
            });
        } catch (\Throwable $e) {
            Log::error('Transaction destroy failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus transaksi: ' . $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => "Transaksi #{$code} berhasil dihapus dan stok barang telah dikembalikan ke inventori!",
        ]);
    }

    /**
     * Format a number as Indonesian Rupiah string.
     */
    private function rupiah(int $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    /**
     * Export all/filtered transactions as Excel-compatible file.
     */
    public function export(Request $request)
    {
        $query = Transaction::with('cashier')->latest();

        $date = $request->has('date') ? $request->input('date') : Carbon::today()->toDateString();
        $filterType = $request->input('filter_type', 'harian');
        if (!empty($date)) {
            $carbonDate = Carbon::parse($date);
            if ($filterType === 'mingguan') {
                $query->whereBetween('created_at', [$carbonDate->copy()->startOfWeek(), $carbonDate->copy()->endOfWeek()]);
            } elseif ($filterType === 'bulanan') {
                $query->whereBetween('created_at', [$carbonDate->copy()->startOfMonth(), $carbonDate->copy()->endOfMonth()]);
            } else {
                $query->whereDate('created_at', $date);
            }
        }

        if ($request->filled('branch')) {
            $query->where('branch', $request->branch);
        }

        $transactionType = $request->input('transaction_type', '');
        $this->applyTransactionTypeFilter($query, $transactionType);

        $transactions = $query->get();
        $now = Carbon::now();
        $isPdf = $request->query('format') === 'pdf';

        $branchSuffix = $request->filled('branch') ? '_' . str_replace(' ', '_', $request->branch) : '';
        $typeSuffix = $transactionType !== '' ? '_' . ucfirst($transactionType) : '';
        $filename = 'Riwayat_Transaksi' . $typeSuffix . $branchSuffix . '_' . (!empty($date) ? $date : $now->format('Y-m-d')) . '.xls';

        // Pre-calculate stats
        $totalTransactions = count($transactions);
        $totalOmset = 0;
        $totalCost = 0;
        $totalProfit = 0;
        foreach ($transactions as $trx) {
            if (($trx->payment_status ?? '') === 'cancelled') {
                continue;
            }
            $totalOmset += (int)$trx->total_price;
            $totalCost += (int)$trx->total_cost;
            $totalProfit += (int)($trx->total_price - $trx->total_cost);
        }
        $avgOmset = $totalTransactions > 0 ? (int)round($totalOmset / $totalTransactions) : 0;

        $renderTemplate = function () use ($transactions, $request, $now, $isPdf, $totalTransactions, $totalOmset, $totalCost, $totalProfit, $avgOmset, $transactionType) {
            $printDate    = $now->translatedFormat('d F Y - H:i');
            $printedBy    = auth()->user()->name . ' (' . ucfirst(auth()->user()->role) . ')';
            $filterDate   = 'Hari Ini';
            if ($request->filled('date')) {
                $carbonDate = Carbon::parse($request->date);
                if ($request->input('filter_type') === 'mingguan') {
                    $filterDate = 'Mingguan (' . $carbonDate->copy()->startOfWeek()->translatedFormat('d M') . ' - ' . $carbonDate->copy()->endOfWeek()->translatedFormat('d M Y') . ')';
                } elseif ($request->input('filter_type') === 'bulanan') {
                    $filterDate = 'Bulanan (' . $carbonDate->translatedFormat('F Y') . ')';
                } else {
                    $filterDate = $carbonDate->translatedFormat('d F Y');
                }
            }
            $filterBranch = $request->filled('branch') ? $request->branch : 'Semua Cabang';
            $filterTypeLabel = match ($transactionType) {
                'wholesale' => 'Wholesale (Partai)',
                'retail'    => 'Retail POS',
                'online'    => 'Online (/shop)',
                default     => 'Semua Tipe Transaksi',
            };

            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
            echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">';
            echo '<style>';
            if ($isPdf) {
                echo '@page { margin: 1.0cm 1.2cm; } table { width: 100%; margin: 0 auto; } th { width: auto !important; } ';
            }
            echo 'body{font-family:"Segoe UI",Arial,sans-serif;color:#1e293b;}';
            echo 'table{border-collapse:collapse;width:100%;}';
            echo 'th{background-color:#059669;color:#ffffff;font-weight:bold;border:1px solid #047857;padding:10px 12px;font-size:11pt;white-space:nowrap;}';
            echo 'td{border:1px solid #d1fae5;padding:8px 10px;font-size:10pt;vertical-align:middle;}';
            echo '.title{font-size:16pt;font-weight:bold;color:#064e3b;text-align:center;border:none !important;}';
            echo '.subtitle{font-size:12pt;font-weight:bold;color:#10b981;text-align:center;border:none !important;}';
            echo '.meta-label{font-weight:bold;color:#374151;background-color:#f0fdf4;width:160px;border:1px solid #d1fae5;}';
            echo '.meta-value{color:#1f2937;border:1px solid #d1fae5;}';
            echo '.text{mso-number-format:"\@";text-align:left;}';
            echo '.center{text-align:center;}';
            echo '.right{text-align:right;}';
            echo '.bold{font-weight:bold;}';
            echo '.currency{text-align:right;font-weight:bold;color:#065f46;}';
            echo '.total-row{background-color:#d1fae5;font-weight:bold;color:#064e3b;}';
            echo '.avg-row{background-color:#ecfdf5;font-weight:bold;color:#065f46;}';
            echo '.count-row{background-color:#f9fafb;}';
            echo '.spacer{border:none !important;}';
            echo '</style></head><body>';

            if ($isPdf) {
                echo $this->pdfHeader('LAPORAN RIWAYAT TRANSAKSI PENJUALAN');
                
                $cards = [
                    ['label' => 'Total Omset', 'value' => $this->rupiah($totalOmset), 'color' => '#059669'],
                    ['label' => 'Profit Bersih', 'value' => $this->rupiah($totalProfit), 'color' => '#2563eb'],
                    ['label' => 'Total Transaksi', 'value' => $totalTransactions . ' Trx', 'color' => '#d97706'],
                    ['label' => 'Rata-rata / Trx', 'value' => $this->rupiah($avgOmset), 'color' => '#475569']
                ];
                echo $this->pdfCards($cards);
            }

            // ---- Metadata Table ----
            echo '<table style="margin-bottom:16px; width:100%;">';
            if (!$isPdf) {
                echo '<tr><td colspan="10" class="title" style="height:45px;">LAPORAN RIWAYAT TRANSAKSI PENJUALAN</td></tr>';
                echo '<tr><td colspan="10" class="subtitle" style="height:28px;">' . htmlspecialchars(\App\Models\Setting::shopProfile()['upper_name']) . '</td></tr>';
                echo '<tr><td colspan="10" class="spacer" style="height:12px;"></td></tr>';
            }
            echo '<tr><td class="meta-label">Filter Tanggal</td><td colspan="9" class="meta-value">' . htmlspecialchars($filterDate) . '</td></tr>';
            echo '<tr><td class="meta-label">Filter Cabang</td><td colspan="9" class="meta-value">' . htmlspecialchars($filterBranch) . '</td></tr>';
            echo '<tr><td class="meta-label">Tipe Transaksi</td><td colspan="9" class="meta-value">' . htmlspecialchars($filterTypeLabel) . '</td></tr>';
            echo '<tr><td class="meta-label">Tanggal Cetak</td><td colspan="9" class="meta-value">' . htmlspecialchars($printDate) . '</td></tr>';
            echo '<tr><td class="meta-label">Dicetak Oleh</td><td colspan="9" class="meta-value">' . htmlspecialchars($printedBy) . '</td></tr>';
            echo '<tr><td colspan="10" class="spacer" style="height:12px;"></td></tr>';
            echo '</table>';

            // ---- Data Table ----
            echo '<table>';
            echo '<thead><tr>';
            echo '<th style="width:45px;">No</th>';
            echo '<th style="width:170px;">Tanggal &amp; Waktu</th>';
            echo '<th style="width:150px;">Kode Transaksi</th>';
            echo '<th style="width:140px;">Kasir</th>';
            echo '<th style="width:130px;">Cabang</th>';
            echo '<th style="width:300px;">Ringkasan Item</th>';
            echo '<th style="width:120px;">Metode Bayar</th>';
            echo '<th style="width:160px;">Total Tagihan (Omset)</th>';
            echo '<th style="width:150px;">Modal (HPP)</th>';
            echo '<th style="width:160px;">Profit Bersih</th>';
            echo '</tr></thead><tbody>';

            $totalOmsetCalculated  = 0;
            $totalCostCalculated   = 0;
            $totalProfitCalculated = 0;
            $idx = 1;

            foreach ($transactions as $trx) {
                $omset  = (int)$trx->total_price;
                $cost   = (int)$trx->total_cost;
                $profit = $omset - $cost;
                if (($trx->payment_status ?? '') !== 'cancelled') {
                    $totalOmsetCalculated  += $omset;
                    $totalCostCalculated   += $cost;
                    $totalProfitCalculated += $profit;
                }
                $rowBg = $idx % 2 === 0 ? ' style="background-color:#f9fafb;"' : '';

                echo '<tr' . $rowBg . '>';
                echo '<td class="center">' . $idx++ . '</td>';
                echo '<td class="center">' . htmlspecialchars($trx->created_at->translatedFormat('d M Y - H:i')) . '</td>';
                echo '<td class="center bold text">' . htmlspecialchars($trx->transaction_code) . '</td>';
                echo '<td>' . htmlspecialchars($trx->cashier->name ?? 'N/A') . '</td>';
                echo '<td class="center">' . htmlspecialchars($trx->branch ?? 'Cabang Rumah') . '</td>';
                echo '<td class="text">' . htmlspecialchars($trx->items_summary) . '</td>';
                echo '<td class="center">' . htmlspecialchars($trx->payment_method) . '</td>';
                echo '<td class="currency">' . $this->rupiah($omset) . '</td>';
                echo '<td class="currency" style="color:#475569;">' . $this->rupiah($cost) . '</td>';
                echo '<td class="currency">' . $this->rupiah($profit) . '</td>';
                echo '</tr>';
            }

            $count     = count($transactions);
            $avgOmsetCalculated  = $count > 0 ? (int)round($totalOmsetCalculated / $count) : 0;
            $avgCostCalculated   = $count > 0 ? (int)round($totalCostCalculated / $count) : 0;
            $avgProfitCalculated = $count > 0 ? (int)round($totalProfitCalculated / $count) : 0;

            echo '<tr><td colspan="10" class="spacer" style="height:8px;"></td></tr>';

            echo '<tr class="total-row">';
            echo '<td colspan="7" class="center bold" style="font-size:11pt;">GRAND TOTAL (' . $count . ' Transaksi)</td>';
            echo '<td class="currency" style="font-size:11pt;">' . $this->rupiah($totalOmsetCalculated) . '</td>';
            echo '<td class="currency" style="font-size:11pt;color:#334155;">' . $this->rupiah($totalCostCalculated) . '</td>';
            echo '<td class="currency" style="font-size:11pt;">' . $this->rupiah($totalProfitCalculated) . '</td>';
            echo '</tr>';

            echo '<tr class="avg-row">';
            echo '<td colspan="7" class="center bold">RATA-RATA PER TRANSAKSI</td>';
            echo '<td class="currency">' . $this->rupiah($avgOmsetCalculated) . '</td>';
            echo '<td class="currency" style="color:#475569;">' . $this->rupiah($avgCostCalculated) . '</td>';
            echo '<td class="currency">' . $this->rupiah($avgProfitCalculated) . '</td>';
            echo '</tr>';

            echo '</tbody></table>';

            if ($isPdf) {
                echo $this->pdfSignature($printedBy);
                echo $this->pdfFooter();
            }

            echo '</body></html>';
        };

        if ($isPdf) {
            @ini_set('memory_limit', '512M');
            @set_time_limit(180);
            try {
                ob_start();
                $renderTemplate();
                $html = ob_get_clean();

                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
                $pdf->setPaper('a4', 'landscape');
                return $pdf->download(str_replace('.xls', '.pdf', $filename));
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Admin/Owner Transaction PDF export failed: ' . $e->getMessage());
                return response('Gagal mengekspor PDF Transaksi: ' . $e->getMessage(), 500);
            }
        }

        return response()->streamDownload($renderTemplate, $filename, [
            'Content-Type'  => 'application/vnd.ms-excel; charset=UTF-8',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma'        => 'no-cache',
            'Expires'       => '0',
        ]);
    }

    /**
     * Print transaction receipt for Kasir.
     */
    /**
     * Parse transaction items_summary into itemized receipt rows.
     */
    private function parseReceiptItems(Transaction $transaction): array
    {
        $items = [];
        if (empty($transaction->items_summary)) {
            return $items;
        }

        $parts = explode(', ', $transaction->items_summary);

        // Pre-load semua produk yang mungkin dibutuhkan dalam 1 query (item format lama tanpa harga eksplisit)
        $namesToLookup = [];
        foreach ($parts as $part) {
            $trimmed = trim($part);
            if (in_array($trimmed, ['[Stok Sudah Didata]', '[Tanpa Potong Stok]', '[Piutang Manual]'])) {
                continue;
            }
            if (!preg_match('/^.*?\s*\(\d+(?:\.\d+)?\s*\w+\s*x\s*\d+(?:\.\d+)?\)$/', $trimmed)) {
                if (preg_match('/^(.*?)\s*\(\d+(?:\.\d+)?\s*\w+\)$/', $trimmed, $m)) {
                    $namesToLookup[] = trim($m[1]);
                } else {
                    $namesToLookup[] = $trimmed;
                }
            }
        }

        $preloadedProducts = !empty($namesToLookup)
            ? \App\Models\Product::whereIn('name', $namesToLookup)->get()->keyBy('name')
            : collect();

        foreach ($parts as $part) {
            $trimmed = trim($part);
            if ($trimmed === '' || in_array($trimmed, ['[Stok Sudah Didata]', '[Tanpa Potong Stok]', '[Piutang Manual]'])) {
                continue;
            }

            if (preg_match('/^(.*?)\s*\((\d+(?:\.\d+)?)\s*(\w+)\s*x\s*(\d+(?:\.\d+)?)\)$/', $trimmed, $matches)) {
                $name      = trim($matches[1]);
                $qty       = floatval($matches[2]);
                $unit      = $matches[3];
                $unitPrice = floatval($matches[4]);

                if ($unit === 'gram' && $qty >= 1000) {
                    $qty       = $qty / 1000;
                    $unit      = 'kg';
                    $unitPrice = $unitPrice * 1000;
                }

                $items[] = [
                    'name'        => $name,
                    'qty'         => $qty,
                    'unit'        => $unit,
                    'unit_price'  => $unitPrice,
                    'total_price' => round(($unitPrice * $qty) / 500) * 500,
                ];
            } elseif (preg_match('/^(.*?)\s*\((\d+(?:\.\d+)?)\s*(\w+)\)$/', $trimmed, $matches)) {
                $name      = trim($matches[1]);
                $qty       = floatval($matches[2]);
                $unit      = $matches[3];
                $product   = $preloadedProducts->get($name);
                $unitPrice = $product ? $product->getPriceForQuantity($qty) : null;

                if ($unit === 'gram' && $qty >= 1000) {
                    $qty  = $qty / 1000;
                    $unit = 'kg';
                    if ($unitPrice !== null) {
                        $unitPrice = $unitPrice * 1000;
                    }
                }

                $items[] = [
                    'name'        => $name,
                    'qty'         => $qty,
                    'unit'        => $unit,
                    'unit_price'  => $unitPrice,
                    'total_price' => $unitPrice ? round(($unitPrice * $qty) / 500) * 500 : null,
                ];
            } else {
                $name      = $trimmed;
                $product   = $preloadedProducts->get($name);
                $unitPrice = $product ? $product->getPriceForQuantity(1) : null;

                $items[] = [
                    'name'        => $name,
                    'qty'         => 1,
                    'unit'        => 'pcs',
                    'unit_price'  => $unitPrice,
                    'total_price' => $unitPrice ? round($unitPrice / 500) * 500 : null,
                ];
            }
        }

        return $items;
    }

    public function print(Transaction $transaction)
    {
        // Security check: Cashier who made the transaction, admin, or owner can print
        if (!auth()->user()->isAdmin() && !auth()->user()->isOwner() && $transaction->cashier_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk mencetak nota ini.');
        }

        $transaction->loadMissing('cashier', 'installments', 'member');
        $items    = $this->parseReceiptItems($transaction);
        $settings = \App\Models\Setting::pluck('value', 'key')->all();

        return view('kasir.receipt', compact('transaction', 'items', 'settings'));
    }

    /**
     * Serve public signed digital receipt PDF for customers.
     */
    public function digitalReceipt(Request $request, Transaction $transaction)
    {
        $transaction->loadMissing('cashier', 'installments', 'member');
        $items    = $this->parseReceiptItems($transaction);
        $settings = \App\Models\Setting::pluck('value', 'key')->all();
        $filename = 'Struk-' . $transaction->transaction_code . '.pdf';

        try {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('receipts.digital_pdf', compact('transaction', 'items', 'settings'));
            $pdf->setPaper('a5', 'portrait');

            if ($request->boolean('download')) {
                return $pdf->download($filename);
            }

            return $pdf->stream($filename);
        } catch (\Throwable $e) {
            Log::warning('Digital receipt PDF generation failed, falling back to HTML: ' . $e->getMessage());
            return view('receipts.digital', compact('transaction', 'items', 'settings'));
        }
    }

    /**
     * Store a newly created wholesale transaction (Admin only).
     */
    public function storeWholesale(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'payment_method' => 'required|string',
            'discount' => 'nullable|integer|min:0',
            'shipping_cost' => 'nullable|integer|min:0',
            'payment_received' => 'nullable|integer|min:0',
            'transaction_date' => 'nullable|date',
            'skip_stock_deduction' => 'nullable|boolean',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|integer',
            'items.*.name' => 'required|string',
            'items.*.qty' => 'required|numeric|min:0',
            'items.*.price_unit' => 'required|string',
            'items.*.selling_price' => 'required|integer|min:0',
            'items.*.cost_price' => 'nullable|integer|min:0',
        ]);

        $skipStock = $request->boolean('skip_stock_deduction');

        $lockKey = 'wholesale_submit_lock_' . (auth()->id() ?? 'guest') . '_' . md5(json_encode([
            'customer' => strtolower(trim($request->customer_name)),
            'method'   => $request->payment_method,
            'items'    => $request->items,
        ]));
        $lock = Cache::lock($lockKey, 4);
        if (!$lock->get()) {
            return response()->json([
                'success' => false,
                'message' => 'Nota partai sedang diproses. Mohon tunggu sebentar agar tidak terjadi pencatatan ganda.'
            ], 429);
        }

        try {
            $transaction = DB::transaction(function () use ($request, $skipStock) {
                // 1. Validate products & stock INSIDE DB::transaction (dengan lock stok)
                $aggregatedItems = [];
                $resolvedProductsByIdx = [];
                foreach ($request->items as $idx => $item) {
                    $product = $this->resolveWholesaleProduct($item, true);
                    if (!$product && !$skipStock) {
                        throw new \RuntimeException('Produk "' . $item['name'] . '" tidak ditemukan di database.');
                    }
                    $resolvedProductsByIdx[$idx] = $product;
                    if ($product) {
                        $pKey = (string) $product->id;
                        if (!isset($aggregatedItems[$pKey])) {
                            $aggregatedItems[$pKey] = [
                                'product' => $product,
                                'qty'     => 0.0,
                            ];
                        }

                        // Konversi satuan jika produk berbasis gram tetapi diorder dalam kg
                        $itemUnit     = strtolower(trim($item['price_unit'] ?? ''));
                        $productUnit  = strtolower(trim($product->price_unit ?? ''));
                        $convertedQty = floatval($item['qty']);

                        if ($productUnit === 'gram' && in_array($itemUnit, ['kg', 'kilogram'])) {
                            $convertedQty *= 1000;
                        } elseif (in_array($productUnit, ['kg', 'kilogram']) && $itemUnit === 'gram') {
                            $convertedQty /= 1000;
                        }

                        $aggregatedItems[$pKey]['qty'] += $convertedQty;
                    }
                }

                $wholesaleLocation = \App\Models\StockLocation::where('name', 'Cabang Rumah')->first()
                    ?? \App\Models\StockLocation::gudang()->first()
                    ?? \App\Models\StockLocation::first();

                if (!$skipStock) {
                    foreach ($aggregatedItems as $agg) {
                        $product      = $agg['product'];
                        $qtyRequested = $agg['qty'];

                        $availableStock = $wholesaleLocation
                            ? $product->getStockAtLocation($wholesaleLocation->id)
                            : $product->stock;

                        if ($availableStock < $qtyRequested) {
                            $availFormatted = ($product->price_unit === 'gram' && $availableStock >= 1000)
                                ? ($availableStock / 1000) . ' kg (' . $availableStock . ' gram)'
                                : $availableStock . ' ' . $product->price_unit;
                            $reqFormatted = ($product->price_unit === 'gram' && $qtyRequested >= 1000)
                                ? ($qtyRequested / 1000) . ' kg (' . $qtyRequested . ' gram)'
                                : $qtyRequested . ' ' . $product->price_unit;

                            throw new \RuntimeException('Stok produk "' . $product->name . '" tidak mencukupi! Tersedia: ' . $availFormatted . ', diminta: ' . $reqFormatted);
                        }
                    }
                }

                // 2. Hitung total & summary
                $totalPrice = 0;
                $totalCost  = 0;

                $itemsSummary = collect($request->items)->map(function ($item) use (&$totalPrice, &$totalCost) {
                    $qty       = floatval($item['qty']);
                    $sellPrice = intval($item['selling_price']);
                    $costPrice = isset($item['cost_price']) && $item['cost_price'] !== '' ? intval($item['cost_price']) : 0;

                    $totalPrice += round($sellPrice * $qty);
                    $totalCost  += round($costPrice * $qty);

                    return $item['name'] . ' (' . $qty . ' ' . $item['price_unit'] . ' x ' . $sellPrice . ')';
                })->join(', ');

                if ($skipStock) {
                    $itemsSummary .= ', [Stok Sudah Didata]';
                }

                $discount     = intval($request->input('discount', 0));
                $shippingCost = intval($request->input('shipping_cost', 0));
                $grandTotal   = max(0, $totalPrice - $discount + $shippingCost);

                $received = $request->payment_method === 'Piutang / Tempo'
                    ? intval($request->input('payment_received', 0))
                    : $grandTotal;

                $paymentStatus = $request->payment_method === 'Piutang / Tempo' ? 'unpaid' : 'paid';
                if ($request->payment_method === 'Piutang / Tempo' && $received >= $grandTotal) {
                    $paymentStatus = 'paid';
                }

                $txDate = $request->filled('transaction_date')
                    ? Carbon::parse($request->transaction_date)
                    : Carbon::now();

                $trxCodePrefix = $skipStock ? 'PRT-NS-' : 'PRT-';
                $trx = Transaction::create([
                    'cashier_id'       => auth()->id(),
                    'affiliate_id'     => $request->input('affiliate_id'),
                    'pax_count'        => $request->input('pax_count', 0),
                    'transaction_code' => $trxCodePrefix . $txDate->format('Ymd') . '-' . strtoupper(substr(uniqid(), -6)),
                    'transaction_type' => 'wholesale',
                    'customer_name'    => $request->customer_name,
                    'customer_phone'   => $request->customer_phone,
                    'items_summary'    => $itemsSummary,
                    'total_price'      => $grandTotal,
                    'discount'         => $discount,
                    'shipping_cost'    => $shippingCost,
                    'total_cost'       => $totalCost,
                    'payment_method'   => $request->payment_method,
                    'branch'           => 'Cabang Rumah',
                    'payment_status'   => $paymentStatus,
                    'created_at'       => $txDate,
                    'updated_at'       => $txDate,
                ]);

                // 3. Potong stok cabang & simpan snapshot item historis
                $this->syncWholesaleTransactionItems($trx, $request->items, $resolvedProductsByIdx);

                if (!$skipStock) {
                    $stockService = app(\App\Services\StockService::class);

                    foreach ($request->items as $idx => $item) {
                        $product = $resolvedProductsByIdx[$idx] ?? null;
                        if ($product) {
                            $itemUnit    = strtolower(trim($item['price_unit'] ?? ''));
                            $productUnit = strtolower(trim($product->price_unit ?? ''));
                            $deductQty   = floatval($item['qty']);

                            if ($productUnit === 'gram' && in_array($itemUnit, ['kg', 'kilogram'])) {
                                $deductQty *= 1000;
                            } elseif (in_array($productUnit, ['kg', 'kilogram']) && $itemUnit === 'gram') {
                                $deductQty /= 1000;
                            }

                            if ($wholesaleLocation) {
                                $stockService->deductSaleStock(
                                    $product,
                                    $wholesaleLocation,
                                    $deductQty,
                                    $trx->id,
                                    auth()->user() ?? \App\Models\User::first(),
                                    "Penjualan Nota Partai #{$trx->transaction_code}"
                                );
                            } else {
                                $product->decrement('stock', $deductQty);
                                \App\Support\PosCache::flushProducts();
                            }
                        }
                    }

                    \App\Models\StockAdjustmentLog::where('reference_type', Transaction::class)
                        ->where('reference_id', $trx->id)
                        ->update(['created_at' => $txDate]);
                }

                // 4. Catat komisi afiliasi jika ada
                if ($request->filled('affiliate_id')) {
                    app(\App\Services\AffiliateService::class)->recordCommission(
                        $trx,
                        $request->input('affiliate_id'),
                        (int) $request->input('pax_count', 0)
                    );
                }

                // 5. Catat pembayaran awal / DP
                if ($received > 0) {
                    $trx->installments()->create([
                        'amount'         => $received,
                        'payment_method' => $request->payment_method === 'Piutang / Tempo' ? 'Tunai' : $request->payment_method,
                        'note'           => $request->payment_method === 'Piutang / Tempo' ? 'Uang Muka / DP' : 'Pembayaran Lunas Awal',
                        'created_at'     => $txDate,
                        'updated_at'     => $txDate,
                    ]);
                }

                // 6. Sinkronkan memori harga jual per pelanggan
                $this->syncWholesalePriceMemory($request->customer_name, $request->items, $txDate);

                return $trx;
            });
        } catch (\Throwable $e) {
            Log::error('Wholesale store failed (rolled back): ' . $e->getMessage(), [
                'user_id'  => auth()->id(),
                'customer' => $request->customer_name,
            ]);
            return response()->json([
                'success' => false,
                'message' => $e instanceof \RuntimeException
                    ? $e->getMessage()
                    : 'Nota partai gagal disimpan dan dibatalkan otomatis (tidak ada data yang masuk): ' . $e->getMessage(),
            ], 422);
        } finally {
            $lock->release();
        }

        return response()->json([
            'success'     => true,
            'message'     => 'Nota partai berhasil dicatat!',
            'transaction' => $transaction
        ]);
    }

    /**
     * Get wholesale transaction details for editing.
     */
    public function showWholesale(Transaction $transaction)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isOwner()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $items = [];
        $txDate = $transaction->created_at ?? now();

        if (\Illuminate\Support\Facades\Schema::hasTable('transaction_items')) {
            $snapshotItems = $transaction->items()->with('product')->get();
            if ($snapshotItems->isNotEmpty()) {
                foreach ($snapshotItems as $snap) {
                    $product = $snap->product;
                    $unit = (string) $snap->unit;
                    $qty = (float) $snap->qty;
                    $price = (int) $snap->unit_price;
                    $costPrice = (int) $snap->cost_price;

                    $unitLower = strtolower(trim($unit));
                    if (in_array($unitLower, ['gram', 'g', 'gr'], true)) {
                        $qty = $qty / 1000;
                        $unit = 'kg';
                        $price = $price * 1000;
                        $costPrice = $costPrice * 1000;
                    }

                    $items[] = [
                        'product_id' => $snap->product_id,
                        'name' => $snap->product_name,
                        'current_product_name' => $product ? $product->name : null,
                        'qty' => $qty,
                        'price_unit' => $unit,
                        'base_unit' => $product ? $product->price_unit : $unit,
                        'selling_price' => $price,
                        'cost_price' => $costPrice,
                        'cost_source' => 'snapshot',
                    ];
                }
            }
        }

        if (empty($items) && !empty($transaction->items_summary)) {
            $saleLogs = \App\Models\StockAdjustmentLog::with('product')
                ->where('reference_type', Transaction::class)
                ->where('reference_id', $transaction->id)
                ->where('type', 'sale')
                ->orderBy('id')
                ->get()
                ->values();
            $usedLogIds = [];

            $parts = explode(', ', $transaction->items_summary);
            $validPartsCount = 0;
            foreach ($parts as $p) {
                $t = trim($p);
                if ($t !== '' && !in_array($t, ['[Stok Sudah Didata]', '[Tanpa Potong Stok]', '[Piutang Manual]'], true)) {
                    $validPartsCount++;
                }
            }

            foreach ($parts as $part) {
                $trimmed = trim($part);
                if ($trimmed === '' || in_array($trimmed, ['[Stok Sudah Didata]', '[Tanpa Potong Stok]', '[Piutang Manual]'], true)) {
                    continue;
                }

                if (preg_match('/^(.*?)\s*\((\d+(?:\.\d+)?)\s*([a-zA-Z\s]+)\s*x\s*(\d+)\)$/', $part, $matches)) {
                    $name = trim($matches[1]);
                    $rawQty = floatval($matches[2]);
                    $unit = trim($matches[3]);
                    $price = intval($matches[4]);

                    $product = \App\Models\Product::where('name', $name)->first();
                    if (!$product) {
                        $matchedLog = $saleLogs->first(function ($log) use (&$usedLogIds, $rawQty, $unit) {
                            if (in_array($log->id, $usedLogIds, true) || !$log->product) {
                                return false;
                            }
                            $prodUnit = strtolower(trim($log->product->price_unit ?? ''));
                            $uLower = strtolower(trim($unit));
                            $expectedDeduct = $rawQty;
                            if ($prodUnit === 'gram' && in_array($uLower, ['kg', 'kilogram'], true)) {
                                $expectedDeduct *= 1000;
                            } elseif (in_array($prodUnit, ['kg', 'kilogram'], true) && in_array($uLower, ['gram', 'g', 'gr'], true)) {
                                $expectedDeduct /= 1000;
                            }
                            return abs(abs((float) $log->quantity_change) - $expectedDeduct) < 0.01;
                        });
                        if ($matchedLog) {
                            $usedLogIds[] = $matchedLog->id;
                            $product = $matchedLog->product;
                        }
                    }

                    $baseUnit = $product ? $product->price_unit : $unit;
                    $qty = $rawQty;

                    // Jika unit di summary tersimpan sebagai gram, konversikan ke kg untuk edit form
                    $unitLower = strtolower($unit);
                    if (in_array($unitLower, ['gram', 'g', 'gr'], true)) {
                        $qty = $qty / 1000;
                        $unit = 'kg';
                        $price = $price * 1000;
                    }

                    // Tentukan cost_price historis pada tanggal transaksi
                    $costPrice = 0;
                    $costSource = 'not_found';
                    if ($product) {
                        $hist = $this->resolveHistoricalProductCost($product, $txDate, $unit);
                        $costPrice = $hist['cost'];
                        $costSource = $hist['source'];
                    }

                    if (
                        $validPartsCount === 1
                        && $qty > 0
                        && (int) $transaction->total_cost > 0
                        && (int) $transaction->total_cost <= max((int) $transaction->total_price * 2, 10000000)
                        && in_array($costSource, ['not_found', 'master_fallback'], true)
                    ) {
                        $costPrice = (int) round(((int) $transaction->total_cost) / $qty);
                        $costSource = 'trx_total_cost';
                    }

                    $items[] = [
                        'product_id' => $product?->id,
                        'name' => $name,
                        'current_product_name' => $product ? $product->name : null,
                        'qty' => $qty,
                        'price_unit' => $unit,
                        'base_unit' => $baseUnit,
                        'selling_price' => $price,
                        'cost_price' => $costPrice,
                        'cost_source' => $costSource,
                    ];
                } elseif (preg_match('/^(.*?)\s*\((\d+(?:\.\d+)?)\s*([a-zA-Z\s]+)\)$/', $part, $matches)) {
                    $name = trim($matches[1]);
                    $qty = floatval($matches[2]);
                    $unit = trim($matches[3]);
                    $product = \App\Models\Product::where('name', $name)->first();
                    $hist = $product ? $this->resolveHistoricalProductCost($product, $txDate, $unit) : ['cost' => 0, 'source' => 'not_found'];

                    $items[] = [
                        'product_id' => $product?->id,
                        'name' => $name,
                        'current_product_name' => $product ? $product->name : null,
                        'qty' => $qty,
                        'price_unit' => $unit,
                        'base_unit' => $product ? $product->price_unit : $unit,
                        'selling_price' => 0,
                        'cost_price' => $hist['cost'],
                        'cost_source' => $hist['source'],
                    ];
                }
            }
        }

        // Self-healing jika transaksi berstatus Piutang / Tempo tapi masih menyimpan installment "Lunas Awal" dari masa lalu
        if ($transaction->payment_method === 'Piutang / Tempo') {
            $lunasInstallment = $transaction->installments()
                ->where('note', 'like', '%Lunas%')
                ->first();
            if ($lunasInstallment && $transaction->installments()->count() === 1) {
                $lunasInstallment->delete();
                $transaction->update(['payment_status' => 'unpaid']);
                $transaction->refresh();
            }
        }

        $totalPaid = (float) $transaction->installments()->sum('amount');
        $firstInstallment = $transaction->installments()->oldest()->first();
        $isTempo = $transaction->payment_method === 'Piutang / Tempo';
        $isLunasNote = $firstInstallment && (
            str_contains(strtolower($firstInstallment->note ?? ''), 'lunas') ||
            str_contains(strtolower($firstInstallment->note ?? ''), 'penyesuaian')
        );
        $dpAmount = ($isTempo && !$isLunasNote && $firstInstallment) ? (int) $firstInstallment->amount : 0;

        return response()->json([
            'success' => true,
            'transaction' => [
                'id' => $transaction->id,
                'transaction_code' => $transaction->transaction_code,
                'transaction_date' => $transaction->created_at ? $transaction->created_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i'),
                'customer_name' => $transaction->customer_name,
                'customer_phone' => $transaction->customer_phone,
                'payment_method' => $transaction->payment_method,
                'payment_status' => $transaction->payment_status,
                'discount' => (int) $transaction->discount,
                'shipping_cost' => (int) $transaction->shipping_cost,
                'total_price' => (int) $transaction->total_price,
                'total_cost' => (int) $transaction->total_cost,
                'skip_stock_deduction' => $transaction->isStockDeductionSkipped(),
            ],
            'items' => $items,
            'total_paid' => $totalPaid,
            'dp_amount' => $dpAmount,
        ]);
    }

    /**
     * Update an existing wholesale transaction.
     */
    public function updateWholesale(Request $request, Transaction $transaction)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isOwner()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:50',
            'payment_method' => 'required|string',
            'discount' => 'nullable|integer|min:0',
            'shipping_cost' => 'nullable|integer|min:0',
            'payment_received' => 'nullable|integer|min:0',
            'transaction_date' => 'nullable|date',
            'skip_stock_deduction' => 'nullable|boolean',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|integer',
            'items.*.name' => 'required|string',
            'items.*.qty' => 'required|numeric|min:0',
            'items.*.price_unit' => 'required|string',
            'items.*.selling_price' => 'required|integer|min:0',
            'items.*.cost_price' => 'nullable|integer|min:0',
        ]);

        try {
            $updatedTransaction = DB::transaction(function () use ($request, $transaction) {
                $stockService = app(\App\Services\StockService::class);
                $wholesaleLocation = \App\Models\StockLocation::where('name', 'Cabang Rumah')->first()
                    ?? \App\Models\StockLocation::gudang()->first()
                    ?? \App\Models\StockLocation::first();

                $newSkipStock = $request->boolean('skip_stock_deduction');
                $wasSkipped = $transaction->isStockDeductionSkipped();

                // 1. KEMBALIKAN STOK LAMA SEBELUM MENERAPKAN PERUBAHAN BARU
                if (!$wasSkipped) {
                    $oldSaleLogs = \App\Models\StockAdjustmentLog::where('reference_type', Transaction::class)
                        ->where('reference_id', $transaction->id)
                        ->where('type', 'sale')
                        ->get();

                    if ($oldSaleLogs->isNotEmpty()) {
                        foreach ($oldSaleLogs as $log) {
                            $qtyToReturn = abs((float) $log->quantity_change);
                            if ($qtyToReturn > 0) {
                                $prod = \App\Models\Product::find($log->product_id);
                                if ($prod) {
                                    $ps = \App\Models\ProductStock::getOrCreate($prod->id, $log->location_id);
                                    $ps->increment('stock', $qtyToReturn);
                                    $stockService->syncGlobalStock($prod);
                                }
                            }
                        }
                        // Hapus log penjualan lama karena akan diganti log mutasi item baru
                        \App\Models\StockAdjustmentLog::where('reference_type', Transaction::class)
                            ->where('reference_id', $transaction->id)
                            ->where('type', 'sale')
                            ->delete();
                    } else {
                        // Fallback jika tidak ada StockAdjustmentLog (transaksi legacy)
                        $oldItems = $transaction->parsed_items;
                        foreach ($oldItems as $oItem) {
                            $prod = \App\Models\Product::where('name', $oItem['name'])->first();
                            if ($prod && $wholesaleLocation) {
                                $oUnit = strtolower(trim($oItem['unit'] ?? ''));
                                $pUnit = strtolower(trim($prod->price_unit ?? ''));
                                $retQty = floatval($oItem['qty']);
                                if ($pUnit === 'gram' && in_array($oUnit, ['kg', 'kilogram'])) {
                                    $retQty *= 1000;
                                }
                                $ps = \App\Models\ProductStock::getOrCreate($prod->id, $wholesaleLocation->id);
                                $ps->increment('stock', $retQty);
                                $stockService->syncGlobalStock($prod);
                            }
                        }
                    }
                }

                // 2. VALIDASI STOK ITEM BARU (SETELAH STOK LAMA DIKEMBALIKAN)
                $aggregatedItems = [];
                $resolvedProductsByIdx = [];
                foreach ($request->items as $idx => $item) {
                    $product = $this->resolveWholesaleProduct($item, true);
                    if (!$product && !$newSkipStock) {
                        throw new \RuntimeException('Produk "' . $item['name'] . '" tidak ditemukan di database.');
                    }
                    $resolvedProductsByIdx[$idx] = $product;
                    if ($product) {
                        $pKey = (string) $product->id;
                        if (!isset($aggregatedItems[$pKey])) {
                            $aggregatedItems[$pKey] = [
                                'product' => $product,
                                'qty' => 0.0,
                            ];
                        }

                        $itemUnit = strtolower(trim($item['price_unit'] ?? ''));
                        $productUnit = strtolower(trim($product->price_unit ?? ''));
                        $convertedQty = floatval($item['qty']);

                        if ($productUnit === 'gram' && in_array($itemUnit, ['kg', 'kilogram'])) {
                            $convertedQty *= 1000;
                        } elseif (in_array($productUnit, ['kg', 'kilogram']) && $itemUnit === 'gram') {
                            $convertedQty /= 1000;
                        }

                        $aggregatedItems[$pKey]['qty'] += $convertedQty;
                    }
                }

                if (!$newSkipStock && $wholesaleLocation) {
                    foreach ($aggregatedItems as $agg) {
                        $product = $agg['product'];
                        $qtyRequested = $agg['qty'];
                        $availableStock = $product->getStockAtLocation($wholesaleLocation->id);

                        if ($availableStock < $qtyRequested) {
                            $availFormatted = ($product->price_unit === 'gram' && $availableStock >= 1000)
                                ? ($availableStock / 1000) . ' kg (' . $availableStock . ' gram)'
                                : $availableStock . ' ' . $product->price_unit;
                            $reqFormatted = ($product->price_unit === 'gram' && $qtyRequested >= 1000)
                                ? ($qtyRequested / 1000) . ' kg (' . $qtyRequested . ' gram)'
                                : $qtyRequested . ' ' . $product->price_unit;

                            throw new \RuntimeException('Stok produk "' . $product->name . '" tidak mencukupi! Tersedia: ' . $availFormatted . ', diminta: ' . $reqFormatted);
                        }
                    }
                }

                // 3. HITUNG ULANG TOTAL & REKAP ITEMS SUMMARY
                $totalPrice = 0;
                $totalCost = 0;

                $itemsSummary = collect($request->items)->map(function ($item) use (&$totalPrice, &$totalCost) {
                    $qty = floatval($item['qty']);
                    $sellPrice = intval($item['selling_price']);
                    $costPrice = isset($item['cost_price']) && $item['cost_price'] !== '' ? intval($item['cost_price']) : 0;

                    $totalPrice += round($sellPrice * $qty);
                    $totalCost += round($costPrice * $qty);

                    return $item['name'] . ' (' . $qty . ' ' . $item['price_unit'] . ' x ' . $sellPrice . ')';
                })->join(', ');

                if ($newSkipStock) {
                    $itemsSummary .= ', [Stok Sudah Didata]';
                }

                $discount = intval($request->input('discount', 0));
                $shippingCost = intval($request->input('shipping_cost', 0));
                $grandTotal = max(0, $totalPrice - $discount + $shippingCost);

                // 4. SIMPAN SNAPSHOT ITEM HISTORIS & POTONG STOK SESUAI ITEM BARU
                $this->syncWholesaleTransactionItems($transaction, $request->items, $resolvedProductsByIdx);

                if (!$newSkipStock && $wholesaleLocation) {
                    foreach ($request->items as $idx => $item) {
                        $product = $resolvedProductsByIdx[$idx] ?? null;
                        if ($product) {
                            $itemUnit = strtolower(trim($item['price_unit'] ?? ''));
                            $productUnit = strtolower(trim($product->price_unit ?? ''));
                            $deductQty = floatval($item['qty']);

                            if ($productUnit === 'gram' && in_array($itemUnit, ['kg', 'kilogram'])) {
                                $deductQty *= 1000;
                            } elseif (in_array($productUnit, ['kg', 'kilogram']) && $itemUnit === 'gram') {
                                $deductQty /= 1000;
                            }

                            $stockService->deductSaleStock(
                                $product,
                                $wholesaleLocation,
                                $deductQty,
                                $transaction->id,
                                auth()->user() ?? \App\Models\User::first(),
                                "Penjualan Nota Partai #{$transaction->transaction_code} (Diperbarui)"
                            );
                        }
                    }
                }

                // 5. UPDATE CICILAN & STATUS PEMBAYARAN
                $oldPaymentMethod = $transaction->payment_method;
                $newPaymentMethod = $request->input('payment_method');
                $receivedInput = intval($request->input('payment_received', 0));

                if ($newPaymentMethod === 'Piutang / Tempo') {
                    if ($oldPaymentMethod !== 'Piutang / Tempo') {
                        $transaction->installments()->delete();

                        if ($receivedInput > 0) {
                            $dpAmount = min($receivedInput, $grandTotal);
                            $transaction->installments()->create([
                                'amount' => $dpAmount,
                                'payment_method' => 'Tunai',
                                'note' => 'Uang Muka / DP'
                            ]);
                        }
                    } else {
                        $transaction->installments()
                            ->where('note', 'like', '%Lunas%')
                            ->delete();

                        $firstInstallment = $transaction->installments()->oldest()->first();
                        $otherInstallmentsSum = (float) $transaction->installments()
                            ->when($firstInstallment, function ($q) use ($firstInstallment) {
                                $q->where('id', '!=', $firstInstallment->id);
                            })->sum('amount');

                        if ($firstInstallment) {
                            if ($receivedInput > 0) {
                                $firstInstallment->update([
                                    'amount' => min($receivedInput, max(0, $grandTotal - $otherInstallmentsSum)),
                                    'note' => $firstInstallment->note ?: 'Uang Muka / DP'
                                ]);
                            } else {
                                $firstInstallment->delete();
                            }
                        } elseif ($receivedInput > 0) {
                            $dpAmount = min($receivedInput, max(0, $grandTotal - $otherInstallmentsSum));
                            $transaction->installments()->create([
                                'amount' => $dpAmount,
                                'payment_method' => 'Tunai',
                                'note' => 'Uang Muka / DP'
                            ]);
                        }
                    }

                    $totalPaid = (float) $transaction->installments()->sum('amount');
                    $paymentStatus = ($totalPaid >= $grandTotal && $grandTotal > 0) ? 'paid' : 'unpaid';
                } else {
                    $paymentStatus = 'paid';

                    $transaction->installments()->delete();
                    $transaction->installments()->create([
                        'amount' => $grandTotal,
                        'payment_method' => $newPaymentMethod,
                        'note' => 'Pembayaran Lunas saat Edit Nota'
                    ]);
                }

                // 6. UPDATE DATA TRANSAKSI
                $updateData = [
                    'customer_name' => $request->customer_name,
                    'customer_phone' => $request->customer_phone,
                    'payment_method' => $request->payment_method,
                    'payment_status' => $paymentStatus,
                    'discount' => $discount,
                    'shipping_cost' => $shippingCost,
                    'total_price' => $grandTotal,
                    'total_cost' => $totalCost,
                    'items_summary' => $itemsSummary,
                ];

                if ($request->filled('transaction_date')) {
                    $customDate = Carbon::parse($request->transaction_date);
                    $updateData['created_at'] = $customDate;
                    $transaction->installments()->update(['created_at' => $customDate]);
                    \App\Models\StockAdjustmentLog::where('reference_type', Transaction::class)
                        ->where('reference_id', $transaction->id)
                        ->update(['created_at' => $customDate]);
                }

                $transaction->update($updateData);

                $memoryDate = $request->filled('transaction_date')
                    ? Carbon::parse($request->transaction_date)
                    : $transaction->created_at;
                $this->syncWholesalePriceMemory($request->customer_name, $request->items, $memoryDate);

                return $transaction;
            });
        } catch (\Throwable $e) {
            Log::error('updateWholesale failed (rolled back): ' . $e->getMessage(), [
                'transaction_id' => $transaction->id,
            ]);
            return response()->json([
                'success' => false,
                'message' => $e instanceof \RuntimeException
                    ? $e->getMessage()
                    : 'Gagal memperbarui nota partai (perubahan dibatalkan otomatis): ' . $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Nota partai #' . $updatedTransaction->transaction_code . ' berhasil diperbarui!',
            'transaction' => $updatedTransaction
        ]);
    }

    /**
     * Resolve product record by immutable ID first, falling back to exact name.
     */
    private function resolveWholesaleProduct(array $item, bool $lock = false): ?\App\Models\Product
    {
        if (!empty($item['product_id'])) {
            $query = \App\Models\Product::where('id', (int) $item['product_id']);
            if ($lock) {
                $query->lockForUpdate();
            }
            $byId = $query->first();
            if ($byId) {
                return $byId;
            }
        }

        $query = \App\Models\Product::where('name', trim((string) ($item['name'] ?? '')));
        if ($lock) {
            $query->lockForUpdate();
        }
        return $query->first();
    }

    /**
     * Persist per-item wholesale snapshot (product_id + historical cost_price) in transaction_items.
     */
    private function syncWholesaleTransactionItems(Transaction $trx, array $requestItems, array $resolvedProductsByIdx): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('transaction_items')) {
            return;
        }

        \App\Models\TransactionItem::where('transaction_id', $trx->id)->delete();

        foreach ($requestItems as $idx => $item) {
            $product = $resolvedProductsByIdx[$idx] ?? null;
            $qty = floatval($item['qty'] ?? 0);
            $unit = trim((string) ($item['price_unit'] ?? ($product?->price_unit ?? 'pcs')));
            $unitPrice = intval($item['selling_price'] ?? 0);
            $costPrice = isset($item['cost_price']) && $item['cost_price'] !== '' ? intval($item['cost_price']) : 0;

            \App\Models\TransactionItem::create([
                'transaction_id' => $trx->id,
                'product_id' => $product?->id,
                'product_name' => trim((string) ($item['name'] ?? ($product?->name ?? 'Item'))),
                'qty' => $qty,
                'unit' => $unit,
                'unit_price' => $unitPrice,
                'cost_price' => $costPrice,
                'pricing_mode' => 'wholesale',
                'is_point_eligible' => false,
                'line_subtotal' => (int) round($unitPrice * $qty),
            ]);
        }
    }

    /**
     * Resolve historical cost price of a product on or before a specific transaction date.
     *
     * @return array{cost:int, source:string}
     */
    private function resolveHistoricalProductCost(\App\Models\Product $product, Carbon $txDate, string $displayUnit): array
    {
        $prodUnit = strtolower(trim((string) $product->price_unit));
        $dispUnitLower = strtolower(trim($displayUnit));

        $scaleToDisplay = function (float $costPerMasterUnit) use ($prodUnit, $dispUnitLower): int {
            if ($prodUnit === 'gram' && in_array($dispUnitLower, ['kg', 'kilogram'], true)) {
                return (int) round($costPerMasterUnit * 1000);
            }
            if (in_array($prodUnit, ['kg', 'kilogram'], true) && in_array($dispUnitLower, ['gram', 'g', 'gr'], true)) {
                return (int) round($costPerMasterUnit / 1000);
            }
            return (int) round($costPerMasterUnit);
        };

        $latestPurchase = \App\Models\PurchaseItem::query()
            ->join('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->where('purchase_items.product_id', $product->id)
            ->where('purchase_items.update_product_cost', true)
            ->where('purchases.created_at', '<=', $txDate)
            ->orderByDesc('purchases.created_at')
            ->orderByDesc('purchase_items.id')
            ->select('purchase_items.unit_cost', 'purchase_items.unit', 'purchases.created_at as recorded_at')
            ->first();

        $latestRepack = \App\Models\RepackLogItem::query()
            ->join('repack_logs', 'repack_logs.id', '=', 'repack_log_items.repack_log_id')
            ->where('repack_log_items.target_product_id', $product->id)
            ->where('repack_logs.created_at', '<=', $txDate)
            ->orderByDesc('repack_logs.created_at')
            ->orderByDesc('repack_log_items.id')
            ->select('repack_log_items.calculated_cost_price', 'repack_logs.created_at as recorded_at')
            ->first();

        $purchaseTime = $latestPurchase?->recorded_at ? Carbon::parse($latestPurchase->recorded_at) : null;
        $repackTime = $latestRepack?->recorded_at ? Carbon::parse($latestRepack->recorded_at) : null;

        if ($purchaseTime && (!$repackTime || $purchaseTime->gte($repackTime))) {
            $pUnit = strtolower(trim((string) ($latestPurchase->unit ?? $prodUnit)));
            $rawCost = (float) $latestPurchase->unit_cost;
            $masterCost = $rawCost;
            if ($prodUnit === 'gram' && in_array($pUnit, ['kg', 'kilogram'], true)) {
                $masterCost = $rawCost / 1000;
            } elseif (in_array($prodUnit, ['kg', 'kilogram'], true) && in_array($pUnit, ['gram', 'g', 'gr'], true)) {
                $masterCost = $rawCost * 1000;
            }
            return [
                'cost' => $scaleToDisplay($masterCost),
                'source' => 'historical_purchase',
            ];
        }

        if ($repackTime && $latestRepack) {
            return [
                'cost' => $scaleToDisplay((float) $latestRepack->calculated_cost_price),
                'source' => 'historical_repack',
            ];
        }

        return [
            'cost' => $scaleToDisplay((float) $product->cost_price),
            'source' => 'master_fallback',
        ];
    }

    /**
     * Ambil memori harga jual terakhir milik pelanggan tertentu (Nota Partai).
     */
    public function getWholesalePriceMemory(Request $request)
    {
        $customerKey = \App\Models\WholesalePriceMemory::normalizeKey($request->query('customer_name'));
        if ($customerKey === '') {
            return response()->json(['success' => true, 'memories' => new \stdClass()]);
        }

        $memories = \App\Models\WholesalePriceMemory::where('customer_key', $customerKey)
            ->get(['product_key', 'price_unit', 'last_selling_price', 'last_cost_price', 'last_transaction_at'])
            ->keyBy('product_key');

        return response()->json([
            'success'  => true,
            'memories' => $memories,
        ]);
    }

    /**
     * Simpan/perbarui memori harga jual terakhir per pelanggan + produk saat nota partai disimpan.
     */
    private function syncWholesalePriceMemory(?string $customerName, array $items, $txDate): void
    {
        $customerKey = \App\Models\WholesalePriceMemory::normalizeKey($customerName);
        if ($customerKey === '') {
            return;
        }

        $now     = now();
        $rows    = [];
        $dateVal = $txDate ?: $now;

        foreach ($items as $item) {
            $prodKey = \App\Models\WholesalePriceMemory::normalizeKey($item['name'] ?? '');
            $sell    = intval($item['selling_price'] ?? 0);
            if ($prodKey === '' || $sell <= 0) {
                continue;
            }

            $cost = isset($item['cost_price']) && $item['cost_price'] !== '' ? intval($item['cost_price']) : null;
            $unit = trim((string) ($item['price_unit'] ?? 'pcs')) ?: 'pcs';

            $rows[$prodKey] = [
                'customer_key'        => $customerKey,
                'product_key'         => $prodKey,
                'price_unit'          => $unit,
                'last_selling_price'  => $sell,
                'last_cost_price'     => $cost,
                'last_transaction_at' => $dateVal,
                'created_at'          => $now,
                'updated_at'          => $now,
            ];
        }

        if (!empty($rows)) {
            \App\Models\WholesalePriceMemory::upsert(
                array_values($rows),
                ['customer_key', 'product_key'],
                ['price_unit', 'last_selling_price', 'last_cost_price', 'last_transaction_at', 'updated_at']
            );
        }
    }

    /**
     * Print wholesale transaction receipt.
     */
    public function printWholesale(Transaction $transaction)
    {
        // Security check: Only admin or owner can view wholesale invoices
        if (!auth()->user()->isAdmin() && !auth()->user()->isOwner()) {
            abort(403, 'Anda tidak memiliki akses untuk mencetak nota ini.');
        }

        // Parse items from items_summary
        $items = [];
        if (!empty($transaction->items_summary)) {
            $parts = explode(', ', $transaction->items_summary);
            foreach ($parts as $part) {
                $trimmed = trim($part);
                if (in_array($trimmed, ['[Stok Sudah Didata]', '[Tanpa Potong Stok]', '[Piutang Manual]'])) {
                    continue;
                }

                // Format: Name (Qty Unit x Price)
                if (preg_match('/^(.*?)\s*\((\d+(?:\.\d+)?)\s*([a-zA-Z\s]+)\s*x\s*(\d+)\)$/', $part, $matches)) {
                    $name = trim($matches[1]);
                    $qty = floatval($matches[2]);
                    $unit = trim($matches[3]);
                    $price = intval($matches[4]);
                    
                    // Smart conversion untuk nota partai ke pelanggan:
                    // Jika satuan barang gram, konversikan ke kg agar faktur partai tampil profesional
                    $unitLower = strtolower($unit);
                    if (in_array($unitLower, ['gram', 'g', 'gr'])) {
                        $qty = $qty / 1000;
                        $unit = 'kg';
                        $price = $price * 1000;
                    }

                    $items[] = [
                        'name' => $name,
                        'qty' => $qty,
                        'unit' => $unit,
                        'unit_price' => $price,
                        'total_price' => round($price * $qty),
                    ];
                } else if (preg_match('/^(.*?)\s*\((\d+(?:\.\d+)?)\s*([a-zA-Z\s]+)\)$/', $part, $matches)) {
                    $name = trim($matches[1]);
                    $qty = floatval($matches[2]);
                    $unit = trim($matches[3]);
                    
                    $unitLower = strtolower($unit);
                    if (in_array($unitLower, ['gram', 'g', 'gr'])) {
                        $qty = $qty / 1000;
                        $unit = 'kg';
                    }

                    $items[] = [
                        'name' => $name,
                        'qty' => $qty,
                        'unit' => $unit,
                        'unit_price' => 0,
                        'total_price' => 0,
                    ];
                } else {
                    $items[] = [
                        'name' => trim($part),
                        'qty' => 1,
                        'unit' => 'pcs',
                        'unit_price' => 0,
                        'total_price' => 0,
                    ];
                }
            }
        }

        // Calculate actual subtotal before discount/shipping if items have prices
        $subtotal = collect($items)->sum('total_price');

        // Calculate installment totals
        $totalPaid = $transaction->installments()->sum('amount');
        $remaining = max(0, $transaction->total_price - $totalPaid);
        $settings = \App\Models\Setting::pluck('value', 'key')->all();

        if (request()->query('format') === 'pdf') {
            if (!extension_loaded('gd')) {
                return redirect()->to(url()->current())
                    ->with('error', 'Ekstensi PHP GD belum aktif di server. Menampilkan format cetak web (HTML).');
            }
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.wholesale_receipt_pdf', compact('transaction', 'items', 'subtotal', 'totalPaid', 'remaining', 'settings'));
            $pdf->setPaper('a4', 'portrait');
            return $pdf->stream('Faktur_' . $transaction->transaction_code . '.pdf');
        }

        return view('admin.wholesale_receipt', compact('transaction', 'items', 'subtotal', 'totalPaid', 'remaining', 'settings'));
    }

    /**
     * Private helper methods for formal PDF layout.
     */
    private function pdfHeader(string $title): string
    {
        return \App\Models\Setting::renderPdfReportHeader($title, 'Laporan Keuangan Resmi', false);
    }

    private function pdfFooter(): string
    {
        return '
        <script type="text/php">
            if ( isset($pdf) ) {
                $font = $fontMetrics->get_font("Arial, Helvetica, sans-serif", "normal");
                $size = 8;
                $pageText = "Halaman {PAGE_NUM} dari {PAGE_COUNT}";
                $y = $pdf->get_height() - 25;
                $x = ($pdf->get_width() - $fontMetrics->get_text_width($pageText, $font, $size)) / 2;
                $pdf->text($x, $y, $pageText, $font, $size, array(107/255, 114/255, 128/255));
            }
        </script>
        ';
    }

    private function pdfSignature(string $printedBy): string
    {
        return '
        <table style="width: 100%; margin-top: 20px; border: none !important; background: transparent; page-break-inside: avoid;">
            <tr style="border: none !important; background: transparent;">
                <td style="width: 50%; text-align: center; border: none !important; background: transparent; padding: 0;">
                    <p style="font-size: 8.5pt; margin-bottom: 30px; color: #374151;">Dibuat Oleh,</p>
                    <p style="font-size: 8.5pt; font-weight: bold; text-decoration: underline; color: #111827; margin: 0;">' . htmlspecialchars($printedBy) . '</p>
                    <p style="font-size: 7.5pt; color: #6b7280; margin: 0;">Staff Operasional</p>
                </td>
                <td style="width: 50%; text-align: center; border: none !important; background: transparent; padding: 0;">
                    <p style="font-size: 8.5pt; margin-bottom: 30px; color: #374151;">Disetujui Oleh,</p>
                    <p style="font-size: 8.5pt; font-weight: bold; text-decoration: underline; color: #111827; margin: 0;">....................................</p>
                    <p style="font-size: 7.5pt; color: #6b7280; margin: 0;">Manager / Owner</p>
                </td>
            </tr>
        </table>
        ';
    }

    private function pdfCards(array $cards): string
    {
        $html = '<table style="width: 100%; margin-bottom: 12px; border-collapse: separate; border-spacing: 12px 0; border: none !important; background: transparent; margin-left: -12px; margin-right: -12px;">';
        $html .= '<tr style="border: none !important; background: transparent;">';
        
        $width = round(100 / count($cards)) . '%';
        foreach ($cards as $card) {
            $html .= '<td style="width: ' . $width . '; padding: 8px 10px; border: 1px solid #e2e8f0; border-radius: 8px; background-color: #f8fafc; text-align: center;">';
            $html .= '<div style="font-size: 7.5pt; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">' . htmlspecialchars($card['label']) . '</div>';
            $html .= '<div style="font-size: 11pt; color: ' . ($card['color'] ?? '#0f172a') . '; font-weight: 800;">' . htmlspecialchars($card['value']) . '</div>';
            $html .= '</td>';
        }
        
        $html .= '</tr>';
        $html .= '</table>';
        return $html;
    }

    /**
     * Mark a transaction as paid (Admin only).
     */
    public function markAsPaid(Transaction $transaction)
    {
        // Security check
        if (!auth()->user()->isAdmin() && !auth()->user()->isOwner()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk melakukan tindakan ini.'
            ], 403);
        }

        try {
            DB::transaction(function () use ($transaction) {
                $locked = Transaction::where('id', $transaction->id)->lockForUpdate()->firstOrFail();
                $locked->update(['payment_status' => 'paid']);

                // Jika ada sisa piutang belum tercatat di installment, catat pelunasan otomatis agar sinkron
                $paidSoFar = $locked->installments()->sum('amount');
                $remaining = $locked->total_price - $paidSoFar;
                if ($remaining > 0) {
                    $locked->installments()->create([
                        'amount'         => $remaining,
                        'payment_method' => 'Tunai',
                        'note'           => 'Pelunasan langsung via Nota Partai',
                    ]);
                }
            });
        } catch (\Throwable $e) {
            Log::error('markAsPaid failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menandai lunas: ' . $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Nota partai berhasil ditandai LUNAS!'
        ]);
    }

    /**
     * Get all active wholesale receivables grouped by customer name (Admin/Owner only).
     */
    public function getReceivables()
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isOwner()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk melakukan tindakan ini.'
            ], 403);
        }

        $transactions = Transaction::where('transaction_type', 'wholesale')
            ->where('payment_method', 'Piutang / Tempo')
            ->where('payment_status', 'unpaid')
            ->with('installments')
            ->get();

        // Group by customer_name (case-insensitive and trimmed)
        $grouped = $transactions->groupBy(function ($item) {
            return strtolower(trim($item->customer_name));
        })->map(function ($group) {
            $first = $group->first();
            $totalOriginal = $group->sum('total_price');
            $totalPaid = $group->reduce(function ($carry, $trx) {
                return $carry + $trx->installments->sum('amount');
            }, 0);

            return [
                'customer_name' => $first->customer_name,
                'customer_phone' => $first->customer_phone,
                'total_original' => $totalOriginal,
                'total_paid' => $totalPaid,
                'total_outstanding' => $totalOriginal - $totalPaid,
                'transactions' => $group->map(function ($trx) {
                    $paid = $trx->installments->sum('amount');
                    return [
                        'id' => $trx->id,
                        'transaction_code' => $trx->transaction_code,
                        'date' => $trx->created_at->format('d/m/Y H:i'),
                        'total_price' => $trx->total_price,
                        'paid_amount' => $paid,
                        'outstanding_amount' => $trx->total_price - $paid,
                        'items_summary' => $trx->items_summary,
                        'parsed_items' => $this->parseItemsSummary($trx->items_summary),
                        'installments' => $trx->installments->map(function ($inst) {
                            return [
                                'id' => $inst->id,
                                'amount' => $inst->amount,
                                'payment_method' => $inst->payment_method,
                                'note' => $inst->note,
                                'date' => $inst->created_at->format('d/m/Y H:i')
                            ];
                        })->values()
                    ];
                })->values()
            ];
        })->values();

        return response()->json($grouped);
    }

    /**
     * Get history of settled receivables and installment payments (Admin/Owner only).
     */
    public function getReceivablesHistory()
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isOwner()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk melakukan tindakan ini.'
            ], 403);
        }

        // 1. Transaksi wholesale berstatus Piutang / Tempo yang sudah lunas (atau memiliki cicilan)
        $historyTransactions = Transaction::where('transaction_type', 'wholesale')
            ->where(function ($q) {
                $q->where('payment_method', 'Piutang / Tempo')
                  ->orWhereHas('installments');
            })
            ->where('payment_status', 'paid')
            ->with(['installments' => function ($q) {
                $q->latest();
            }])
            ->latest()
            ->take(50)
            ->get();

        $history = $historyTransactions->map(function ($trx) {
            $totalPaid = $trx->installments->sum('amount');
            $lastPayment = $trx->installments->first();

            return [
                'id' => $trx->id,
                'transaction_code' => $trx->transaction_code,
                'customer_name' => $trx->customer_name,
                'customer_phone' => $trx->customer_phone,
                'date' => $trx->created_at->format('d/m/Y H:i'),
                'total_price' => (float) $trx->total_price,
                'total_paid' => (float) ($totalPaid > 0 ? $totalPaid : $trx->total_price),
                'is_paid' => true,
                'items_summary' => $trx->items_summary,
                'parsed_items' => $this->parseItemsSummary($trx->items_summary),
                'last_payment_date' => $lastPayment ? $lastPayment->created_at->format('d/m/Y H:i') : $trx->updated_at->format('d/m/Y H:i'),
                'installments_count' => $trx->installments->count(),
                'installments' => $trx->installments->map(function ($inst) {
                    return [
                        'id' => $inst->id,
                        'amount' => (float) $inst->amount,
                        'payment_method' => $inst->payment_method,
                        'note' => $inst->note,
                        'date' => $inst->created_at->format('d/m/Y H:i')
                    ];
                })->values()
            ];
        })->values();

        // 2. Seluruh log riwayat pembayaran cicilan masuk
        $logs = InstallmentPayment::with('transaction')
            ->latest()
            ->take(100)
            ->get()
            ->map(function ($inst) {
                return [
                    'id' => $inst->id,
                    'transaction_id' => $inst->transaction_id,
                    'transaction_code' => $inst->transaction ? $inst->transaction->transaction_code : '-',
                    'customer_name' => $inst->transaction ? $inst->transaction->customer_name : '-',
                    'amount' => (float) $inst->amount,
                    'payment_method' => $inst->payment_method,
                    'note' => $inst->note,
                    'date' => $inst->created_at->format('d/m/Y H:i'),
                    'is_settled' => $inst->transaction ? $inst->transaction->is_paid : true,
                ];
            });

        return response()->json([
            'success' => true,
            'history' => $history,
            'logs' => $logs
        ]);
    }

    /**
     * Store a new installment payment (Admin/Owner only).
     */
    public function storeInstallment(Request $request, Transaction $transaction)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isOwner()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk melakukan tindakan ini.'
            ], 403);
        }

        return $this->processInstallmentPayment($request, $transaction);
    }

    /**
     * Bayar cicilan akumulatif untuk total piutang 1 pelanggan (otomatis potong nota tertua / FIFO).
     */
    public function storeAccumulativeInstallment(Request $request)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isOwner()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk melakukan tindakan ini.'
            ], 403);
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'amount' => 'required|integer|min:1',
            'payment_method' => 'required|string',
            'note' => 'nullable|string|max:255',
        ]);

        $normalizedName = strtolower(trim($validated['customer_name']));
        $lockKey = 'acc_installment_lock_' . md5($normalizedName);
        $lock = Cache::lock($lockKey, 5);
        if (!$lock->get()) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran cicilan sedang diproses. Mohon tunggu sebentar.'
            ], 429);
        }

        $settledTransactions = [];

        try {
            $result = DB::transaction(function () use ($validated, $normalizedName, &$settledTransactions) {
                $invoices = Transaction::where('transaction_type', 'wholesale')
                    ->where('payment_method', 'Piutang / Tempo')
                    ->where('payment_status', 'unpaid')
                    ->whereRaw('LOWER(TRIM(customer_name)) = ?', [$normalizedName])
                    ->orderBy('created_at', 'asc')
                    ->orderBy('id', 'asc')
                    ->lockForUpdate()
                    ->get();

                if ($invoices->isEmpty()) {
                    throw new \RuntimeException('Tidak ada nota piutang yang belum lunas untuk pelanggan ini.');
                }

                $invoiceRemainingMap = [];
                $totalRemaining = 0;
                foreach ($invoices as $inv) {
                    $paid = (int) $inv->installments()->sum('amount');
                    $rem = max(0, (int) $inv->total_price - $paid);
                    if ($rem > 0) {
                        $invoiceRemainingMap[$inv->id] = $rem;
                        $totalRemaining += $rem;
                    }
                }

                $payAmount = (int) $validated['amount'];
                if ($payAmount > $totalRemaining) {
                    throw new \RuntimeException(
                        'Nominal melebihi total sisa piutang! Total sisa hutang saat ini: Rp ' . number_format($totalRemaining, 0, ',', '.')
                    );
                }

                $remainingToAllocate = $payAmount;
                $settledCount = 0;
                $touchedCount = 0;
                $loyaltyService = app(\App\Services\MemberLoyaltyService::class);
                $userNote = trim((string) ($validated['note'] ?? ''));
                $finalNote = $userNote !== '' ? ($userNote . ' [Cicilan Akumulatif]') : 'Cicilan Akumulatif';

                foreach ($invoices as $inv) {
                    if ($remainingToAllocate <= 0) {
                        break;
                    }
                    $invRem = $invoiceRemainingMap[$inv->id] ?? 0;
                    if ($invRem <= 0) {
                        continue;
                    }

                    $payForThis = min($remainingToAllocate, $invRem);
                    $inv->installments()->create([
                        'amount' => $payForThis,
                        'payment_method' => $validated['payment_method'],
                        'note' => $finalNote,
                    ]);
                    $touchedCount++;
                    $remainingToAllocate -= $payForThis;

                    if ($payForThis >= $invRem) {
                        $inv->update(['payment_status' => 'paid']);
                        $loyaltyService->creditDeferredDpEarn($inv, auth()->user());
                        $settledTransactions[] = $inv->id;
                        $settledCount++;
                    }
                }

                return [
                    'paid_amount' => $payAmount,
                    'remaining_total' => max(0, $totalRemaining - $payAmount),
                    'touched_count' => $touchedCount,
                    'settled_count' => $settledCount,
                ];
            });
        } catch (\Throwable $e) {
            Log::error('storeAccumulativeInstallment failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } finally {
            $lock->release();
        }

        if (!empty($settledTransactions)) {
            $freshList = Transaction::with('member')->whereIn('id', $settledTransactions)->get();
            foreach ($freshList as $freshTrx) {
                if ($freshTrx->member) {
                    try {
                        \App\Events\MemberTransactionCompleted::dispatch($freshTrx, $freshTrx->member, 'dp_settled');
                    } catch (\Throwable $e) {
                        Log::warning('MemberTransactionCompleted (dp_settled) dispatch failed: ' . $e->getMessage());
                    }
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran Rp ' . number_format($result['paid_amount'], 0, ',', '.') . ' berhasil dialokasikan ke ' . $result['touched_count'] . ' nota (' . $result['settled_count'] . ' nota lunas).',
            'remaining_total' => $result['remaining_total'],
        ]);
    }

    /**
     * Store a DP installment / settlement payment from Kasir.
     */
    public function kasirStoreInstallment(Request $request, Transaction $transaction)
    {
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isOwner() && $transaction->cashier_id !== $user->id && ($transaction->branch ?? '') !== ($user->branch ?? '')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk melunasi transaksi cabang lain.'
            ], 403);
        }

        return $this->processInstallmentPayment($request, $transaction);
    }

    /**
     * Shared atomic installment / DP settlement recorder.
     */
    private function processInstallmentPayment(Request $request, Transaction $transaction)
    {
        $request->validate([
            'amount' => 'required|integer|min:1',
            'payment_method' => 'required|string',
            'note' => 'nullable|string|max:255',
        ]);

        $lockKey = 'installment_lock_' . $transaction->id . '_' . intval($request->amount);
        $lock = Cache::lock($lockKey, 3);
        if (!$lock->get()) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran cicilan sedang diproses. Mohon tunggu sebentar.'
            ], 429);
        }

        try {
            $result = DB::transaction(function () use ($request, $transaction) {
                $locked    = Transaction::where('id', $transaction->id)->lockForUpdate()->firstOrFail();
                $paidSoFar = $locked->installments()->sum('amount');
                $remaining = $locked->total_price - $paidSoFar;

                if ($request->amount > $remaining) {
                    throw new \RuntimeException('Jumlah pembayaran melebihi sisa tagihan! Sisa tagihan saat ini: Rp ' . number_format($remaining, 0, ',', '.'));
                }

                $inst = $locked->installments()->create([
                    'amount'         => $request->amount,
                    'payment_method' => $request->payment_method,
                    'note'           => $request->note,
                ]);

                $totalPaid = $locked->installments()->sum('amount');
                $isPaid = $totalPaid >= $locked->total_price;
                $creditedPoints = 0;
                if ($isPaid) {
                    $locked->update(['payment_status' => 'paid']);
                    $creditedPoints = app(\App\Services\MemberLoyaltyService::class)->creditDeferredDpEarn($locked, auth()->user());
                }

                return [
                    'is_paid'          => $isPaid,
                    'points_credited'  => $creditedPoints,
                    'paid_amount'      => (int) round($totalPaid),
                    'remaining_amount' => (int) max(0, $locked->total_price - $totalPaid),
                    'payment_status'   => $isPaid ? 'paid' : ($locked->payment_status ?? 'unpaid'),
                    'installment'      => [
                        'id'             => $inst->id,
                        'amount'         => (int) $inst->amount,
                        'payment_method' => $inst->payment_method,
                        'note'           => $inst->note,
                        'date'           => $inst->created_at->translatedFormat('d M Y H:i'),
                    ],
                ];
            });
        } catch (\Throwable $e) {
            Log::error('processInstallmentPayment failed (rolled back): ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } finally {
            $lock->release();
        }

        if (!empty($result['is_paid'])) {
            $freshTrx = $transaction->fresh(['member']);
            if ($freshTrx && $freshTrx->member) {
                try {
                    \App\Events\MemberTransactionCompleted::dispatch($freshTrx, $freshTrx->member, 'dp_settled');
                } catch (\Throwable $e) {
                    Log::warning('MemberTransactionCompleted (dp_settled) dispatch failed: ' . $e->getMessage());
                }
            }
        }

        return response()->json([
            'success'             => true,
            'is_paid'             => $result['is_paid'],
            'points_credited'     => $result['points_credited'] ?? 0,
            'paid_amount'         => $result['paid_amount'],
            'remaining_amount'    => $result['remaining_amount'],
            'payment_status'               => $result['payment_status'],
            'installment'                  => $result['installment'],
            'digital_receipt_url'          => URL::signedRoute('receipt.digital', ['transaction' => $transaction->id]),
            'digital_receipt_download_url' => URL::signedRoute('receipt.digital', ['transaction' => $transaction->id, 'download' => 1]),
            'transaction_id'               => $transaction->id,
            'message'             => $result['is_paid'] ? 'Pembayaran lunas berhasil dicatat!' : 'Pembayaran DP/cicilan berhasil disimpan!',
        ]);
    }

    /**
     * Parse items_summary string into structured array of items with formatted quantities and prices.
     */
    protected function parseItemsSummary(?string $summary): array
    {
        $items = [];
        if (empty($summary)) {
            return $items;
        }

        $parts = explode(', ', $summary);
        foreach ($parts as $part) {
            $trimmed = trim($part);
            if (in_array($trimmed, ['[Stok Sudah Didata]', '[Tanpa Potong Stok]', '[Piutang Manual]'])) {
                continue;
            }

            if (preg_match('/^(.*?)\s*\((\d+(?:\.\d+)?)\s*([a-zA-Z\s]+)\s*x\s*(\d+)\)$/', $part, $matches)) {
                $name = trim($matches[1]);
                $qty = floatval($matches[2]);
                $unit = trim($matches[3]);
                $price = intval($matches[4]);

                $displayQty = (round($qty, 2) == round($qty) ? (int)$qty : number_format($qty, 2, ',', '.')) . ' ' . $unit;
                if (strtolower($unit) === 'gram' && $qty >= 1000) {
                    $kg = $qty / 1000;
                    $displayQty = (round($kg, 2) == round($kg) ? (int)$kg : number_format($kg, 2, ',', '.')) . ' kg (' . number_format($qty, 0, ',', '.') . ' g)';
                }

                $items[] = [
                    'name' => $name,
                    'qty' => $qty,
                    'unit' => $unit,
                    'display_qty' => $displayQty,
                    'unit_price' => $price,
                    'total_price' => (float) ($qty * $price),
                ];
            } else {
                $items[] = [
                    'name' => trim($part),
                    'qty' => 1,
                    'unit' => 'item',
                    'display_qty' => '1 item',
                    'unit_price' => 0,
                    'total_price' => 0,
                ];
            }
        }

        return $items;
    }

    /**
     * Catat piutang manual (saldo awal / barang sudah keluar sebelumnya tanpa potong stok).
     */
    public function storeManualReceivable(Request $request)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isOwner()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk melakukan tindakan ini.'
            ], 403);
        }

        $validated = $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'nullable|string|max:20',
            'description'      => 'required|string|max:500',
            'amount'           => 'required|numeric|min:1',
            'down_payment'     => 'nullable|numeric|min:0',
            'transaction_date' => 'nullable|date',
        ]);

        $grandTotal = intval($request->amount);
        $received = intval($request->input('down_payment', 0));
        $paymentStatus = $received >= $grandTotal ? 'paid' : 'unpaid';

        $txDate = $request->filled('transaction_date') 
            ? Carbon::parse($request->transaction_date) 
            : Carbon::now();

        $itemsSummary = trim($request->description) . ' (1 paket x ' . $grandTotal . '), [Stok Sudah Didata]';

        $lockKey = 'manual_receivable_lock_' . (auth()->id() ?? 'guest') . '_' . md5(strtolower(trim($request->customer_name)) . '|' . $grandTotal . '|' . $itemsSummary);
        $lock = Cache::lock($lockKey, 4);
        if (!$lock->get()) {
            return response()->json([
                'success' => false,
                'message' => 'Data piutang sedang diproses. Mohon tunggu sebentar.'
            ], 429);
        }

        try {
            $transaction = DB::transaction(function () use ($request, $grandTotal, $received, $paymentStatus, $txDate, $itemsSummary) {
                $trx = Transaction::create([
                    'cashier_id'       => auth()->id(),
                    'transaction_code' => 'PTM-' . $txDate->format('Ymd') . '-' . strtoupper(substr(uniqid(), -6)),
                    'transaction_type' => 'wholesale',
                    'customer_name'    => trim($request->customer_name),
                    'customer_phone'   => $request->customer_phone,
                    'items_summary'    => $itemsSummary,
                    'total_price'      => $grandTotal,
                    'discount'         => 0,
                    'shipping_cost'    => 0,
                    'total_cost'       => 0,
                    'payment_method'   => 'Piutang / Tempo',
                    'branch'           => 'Cabang Rumah',
                    'payment_status'   => $paymentStatus,
                    'created_at'       => $txDate,
                    'updated_at'       => $txDate,
                ]);

                if ($received > 0) {
                    $trx->installments()->create([
                        'amount'         => $received,
                        'payment_method' => 'Tunai',
                        'note'           => 'Uang Muka / DP Awal',
                        'created_at'     => $txDate,
                    ]);
                }

                return $trx;
            });
        } catch (\Throwable $e) {
            Log::error('storeManualReceivable failed (rolled back): ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mencatat piutang manual (tidak ada data yang masuk): ' . $e->getMessage(),
            ], 422);
        } finally {
            $lock->release();
        }

        return response()->json([
            'success'     => true,
            'message'     => 'Data piutang berhasil dicatat tanpa memotong stok!',
            'transaction' => $transaction
        ]);
    }

    /**
     * POST /kasir/promo/validate — Validasi kode promo/kupon untuk keranjang POS Kasir.
     */
    public function validateKasirPromo(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:60',
            'subtotal' => 'required|integer|min:0',
        ]);

        $result = app(\App\Services\PromoService::class)->validateCoupon(
            (string) $request->input('code'),
            (int) $request->input('subtotal'),
            'pos',
            auth()->user()->branch ?? null
        );

        return response()->json($result, $result['valid'] ? 200 : 422);
    }
}

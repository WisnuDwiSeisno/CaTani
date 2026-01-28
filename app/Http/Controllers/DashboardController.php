<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $bulanIni = now()->month;
        $tahunIni = now()->year;

        // ===============================
        // RINGKASAN
        // ===============================
        $totalProduk = Product::where('user_id', $userId)->count();
        $totalStok = Product::where('user_id', $userId)->sum('stock');

        $stokMasukBulanIni = StockMovement::where('user_id', $userId)
            ->where('type', 'in')
            ->whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->sum('quantity');

        $stokKeluarBulanIni = StockMovement::where('user_id', $userId)
            ->where('type', 'out')
            ->whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->sum('quantity');

        // ===============================
        // GRAFIK STOK MASUK
        // ===============================
        $stokMasukPerBulan = StockMovement::where('user_id', $userId)
            ->where('type', 'in')
            ->select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('SUM(quantity) as total')
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->map(function ($item) {
                return [
                    'bulan' => Carbon::create()->month($item->bulan)->translatedFormat('F'),
                    'total' => $item->total
                ];
            });

        // ===============================
        // GRAFIK STOK KELUAR
        // ===============================
        $stokKeluarPerBulan = StockMovement::where('user_id', $userId)
            ->where('type', 'out')
            ->select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('SUM(quantity) as total')
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->map(function ($item) {
                return [
                    'bulan' => Carbon::create()->month($item->bulan)->translatedFormat('F'),
                    'total' => $item->total
                ];
            });

        return view('dashboard', compact(
            'totalProduk',
            'totalStok',
            'stokMasukBulanIni',
            'stokKeluarBulanIni',
            'stokMasukPerBulan',
            'stokKeluarPerBulan'
        ));
    }
}

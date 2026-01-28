<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use DB;

class StockMovementController extends Controller
{
    /**
     * Menampilkan form untuk menambah/mengurangi stok.
     */
    public function create(Product $product)
    {
        // Pastikan hanya pemilik produk yang bisa mengakses halaman ini
        abort_if($product->user_id !== auth()->id(), 403);

        return view('stock.create', compact('product'));
    }

    /**
     * Menyimpan data pergerakan stok dan memperbarui jumlah stok produk.
     */
    public function store(Request $request, Product $product)
    {
        // 1. Validasi input dari user
        $request->validate([
            'type' => 'required|in:in,out', // Hanya boleh 'in' (masuk) atau 'out' (keluar)
            'quantity' => 'required|numeric|min:0.01',
            'note' => 'nullable|string|max:255',
        ]);

        // 2. Cek apakah stok cukup jika tipe pergerakannya adalah 'out' (keluar)
        if ($request->type === 'out' && $request->quantity > $product->stock) {
            return back()->withErrors([
                'quantity' => 'Stok tidak mencukupi. Stok tersedia: ' . $product->stock
            ])->withInput();
        }

        // 3. Gunakan Database Transaction untuk memastikan integritas data.
        // Jika salah satu proses gagal, maka semua perubahan akan dibatalkan (rollback).
        DB::transaction(function () use ($request, $product) {

            // Simpan riwayat pergerakan stok ke tabel stock_movements
            StockMovement::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'type' => $request->type,
                'quantity' => $request->quantity,
                'note' => $request->note,
            ]);

            // Update kolom 'stock' pada tabel products secara otomatis
            if ($request->type === 'in') {
                // Menambah stok: stock = stock + quantity
                $product->increment('stock', $request->quantity);
            } else {
                // Mengurangi stok: stock = stock - quantity
                $product->decrement('stock', $request->quantity);
            }
        });

        // 4. Redirect kembali ke detail produk dengan pesan sukses
        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Pergerakan stok berhasil disimpan');
    }
}
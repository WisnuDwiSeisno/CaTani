<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Class ProductController
 *
 * Controller untuk mengelola data produk milik user.
 * Fitur utama:
 * - Menampilkan daftar produk
 * - Menambah produk baru
 * - Mengedit dan menghapus produk
 * - Melihat detail produk dan pergerakan stok
 * - Validasi kepemilikan data (authorization)
 */
class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk milik user yang sedang login
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil produk berdasarkan user yang sedang login
        $products = Product::where('user_id', auth()->id())
            ->latest() // order by created_at DESC
            ->get();

        return view('products.index', compact('products'));
    }

    /**
     * Menyimpan data produk baru ke database
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:sayur,buah'
        ]);

        // Menyimpan produk baru dengan stok awal 0
        Product::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'type' => $request->type,
            'stock' => 0
        ]);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Menampilkan halaman edit produk
     *
     * @param Product $product
     * @return \Illuminate\View\View
     */
    public function edit(Product $product)
    {
        // Pastikan produk milik user yang login
        $this->authorizeProduct($product);

        return view('products.edit', compact('product'));
    }

    /**
     * Memperbarui data produk
     *
     * @param Request $request
     * @param Product $product
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Product $product)
    {
        // Cek kepemilikan produk
        $this->authorizeProduct($product);

        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:sayur,buah'
        ]);

        // Update hanya field yang diizinkan
        $product->update($request->only('name', 'type'));

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui');
    }

    /**
     * Menghapus produk dari database
     *
     * @param Product $product
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Product $product)
    {
        // Validasi kepemilikan produk
        $this->authorizeProduct($product);

        // Hapus data produk
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus');
    }

    /**
     * Menampilkan detail produk dan riwayat pergerakan stok
     *
     * @param Product $product
     * @return \Illuminate\View\View
     */
    public function show(Product $product)
    {
        // Validasi kepemilikan produk
        $this->authorizeProduct($product);

        // Ambil data pergerakan stok terbaru
        $movements = $product->stockMovements()
            ->latest()
            ->get();

        return view('products.show', compact('product', 'movements'));
    }

    /**
     * Mengecek apakah nama produk sudah digunakan (AJAX)
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkName(Request $request)
    {
        // Cek apakah nama produk sudah ada di database
        $exists = Product::where('name', $request->name)->exists();

        return response()->json([
            'exists' => $exists
        ]);
    }

    /**
     * Proteksi data agar user hanya bisa mengakses produknya sendiri
     *
     * @param Product $product
     * @return void
     */

    /**
     * Export daftar produk user ke PDF
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */

    public function exportPdf()
    {
        // Mengambil semua data produk milik user yang sedang login
        // Data diurutkan dari yang terbaru
        $products = Product::where('user_id', auth()->id())
            ->latest()
            ->get();

        // Membuat file PDF dari view 'products.pdf'
        // Data produk dikirim ke view menggunakan compact
        $pdf = Pdf::loadView('products.pdf', compact('products'));

        // Mengunduh file PDF ke browser dengan nama 'data-produk.pdf'
        return $pdf->download('data-produk.pdf');
    }

    private function authorizeProduct(Product $product)
    {
        // Jika produk bukan milik user yang login, tampilkan error 403
        if ($product->user_id !== auth()->id()) {
            abort(403, 'Akses tidak diizinkan');
        }
    }
}

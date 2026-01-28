<x-app-layout>
    <style>
        :root {
            --farm-green: #4a7c59;
            --farm-light-green: #7fb069;
            --farm-cream: #fffbf0;
            --farm-brown: #8b6f47;
            --farm-light-brown: #d4a574;
            --farm-sky: #a8d5e2;
            --farm-earth: #b5651d;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .stock-page {
            background: linear-gradient(135deg, var(--farm-cream) 0%, #f0f4e8 100%);
            min-height: 100vh;
            padding: 2.5rem 0;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, var(--farm-green), var(--farm-light-green));
            color: white;
            padding: 2.5rem 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 8px 24px rgba(74, 124, 89, 0.2);
            text-align: center;
        }

        .page-header h3 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .page-header h3::before {
            content: '📦';
            font-size: 2.5rem;
        }

        .page-header .product-name {
            display: block;
            font-size: 1.125rem;
            margin-top: 0.75rem;
            opacity: 0.95;
            font-weight: 500;
        }

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(74, 124, 89, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .form-card:hover {
            box-shadow: 0 12px 32px rgba(74, 124, 89, 0.15);
        }

        .card-header {
            background: linear-gradient(135deg, #f9fafb, #f0f4e8);
            padding: 2rem;
            border-bottom: 2px solid #e5e7eb;
        }

        .card-header h4 {
            color: var(--farm-green);
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-header h4::before {
            content: '✍️';
            font-size: 1.75rem;
        }

        .card-header p {
            color: #6b7280;
            margin: 0.5rem 0 0 0;
            font-size: 0.95rem;
        }

        .card-body {
            padding: 2.5rem 2rem;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 2rem;
        }

        .form-group label {
            display: block;
            color: var(--farm-green);
            font-weight: 700;
            margin-bottom: 0.75rem;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group label::before {
            content: '•';
            color: var(--farm-light-green);
            font-size: 1.5rem;
        }

        .form-control {
            width: 100%;
            padding: 1rem 1.5rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fafafa;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--farm-light-green);
            background: white;
            box-shadow: 0 0 0 4px rgba(127, 176, 105, 0.1);
        }

        .form-control:hover {
            border-color: var(--farm-light-green);
        }

        /* Custom Select */
        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%234a7c59' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1.25rem center;
            padding-right: 3.5rem;
            font-weight: 600;
        }

        select.form-control option {
            padding: 1rem;
            font-weight: 600;
        }

        /* Input Number */
        input[type="number"].form-control {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--farm-green);
            text-align: left;
        }

        input[type="number"].form-control::placeholder {
            font-weight: 400;
            color: #9ca3af;
        }

        /* Input Text */
        input[type="text"].form-control {
            font-size: 1rem;
        }

        input[type="text"].form-control::placeholder {
            color: #9ca3af;
        }

        /* Helper Text */
        .helper-text {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
            color: #6b7280;
            font-size: 0.875rem;
        }

        .helper-text::before {
            content: 'ℹ️';
        }

        /* Button Styles */
        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 2.5rem;
        }

        .btn {
            flex: 1;
            padding: 1rem 2rem;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.125rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .btn-success {
            background: linear-gradient(135deg, var(--farm-green), var(--farm-light-green));
            color: white;
            box-shadow: 0 4px 12px rgba(74, 124, 89, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(74, 124, 89, 0.4);
        }

        .btn-success:active {
            transform: translateY(0);
        }

        .btn-success::before {
            content: '✅';
            font-size: 1.25rem;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary:hover {
            background: #d1d5db;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .btn-secondary::before {
            content: '↩️';
            font-size: 1.25rem;
        }

        /* Type Indicator */
        .type-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        .type-indicator.in {
            background: linear-gradient(135deg, #d1f2dd, #7fb069);
            color: #2d5a3d;
        }

        .type-indicator.out {
            background: linear-gradient(135deg, #ffe4b5, #ff9a56);
            color: #8b4513;
        }

        /* Form Preview */
        .form-preview {
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            padding: 1.5rem;
            border-radius: 12px;
            margin-top: 2rem;
            border-left: 5px solid var(--farm-sky);
        }

        .form-preview h5 {
            color: var(--farm-green);
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-preview h5::before {
            content: '👁️';
        }

        .preview-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(74, 124, 89, 0.1);
        }

        .preview-item:last-child {
            border-bottom: none;
        }

        .preview-label {
            color: #6b7280;
            font-size: 0.875rem;
        }

        .preview-value {
            color: var(--farm-green);
            font-weight: 700;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }

            .stock-page {
                padding: 1.5rem 0;
            }

            .page-header {
                padding: 2rem 1.5rem;
            }

            .page-header h3 {
                font-size: 1.5rem;
            }

            .card-body {
                padding: 2rem 1.5rem;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>

    <div class="stock-page">
        <div class="container">

            <!-- Page Header -->
            <div class="page-header">
                <h3>Kelola Stok</h3>
                <span class="product-name">Produk: {{ $product->name }}</span>
            </div>

            <!-- Form Card -->
            <div class="form-card">
                <div class="card-header">
                    <div>
                        <h4>Input Pergerakan Stok</h4>
                        <p>Catat setiap transaksi stok masuk atau keluar dengan lengkap</p>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('stock.store', $product) }}" id="stockForm">
                        @csrf

                        <!-- Tipe Transaksi -->
                        <div class="form-group">
                            <label for="type">Jenis Transaksi</label>
                            <select name="type" id="type" class="form-control" required>
                                <option value="in">⬆️ Stok Masuk (Pembelian/Panen)</option>
                                <option value="out">⬇️ Stok Keluar (Penjualan/Penggunaan)</option>
                            </select>
                            <div class="helper-text">
                                Pilih jenis transaksi sesuai dengan aktivitas yang dilakukan
                            </div>
                        </div>

                        <!-- Jumlah -->
                        <div class="form-group">
                            <label for="quantity">Jumlah (kg)</label>
                            <input type="number" name="quantity" id="quantity" class="form-control" min="0.1" step="0.01"
                                placeholder="Masukkan jumlah dalam kilogram" required>
                            <div class="helper-text">
                                Masukkan jumlah stok dalam satuan kilogram (kg)
                            </div>
                        </div>

                        <!-- Catatan -->
                        <div class="form-group">
                            <label for="note">Catatan (Opsional)</label>
                            <input type="text" name="note" id="note" class="form-control"
                                placeholder="Contoh: Pembelian dari supplier A, Penjualan ke toko B">
                            <div class="helper-text">
                                Tambahkan catatan untuk informasi tambahan (supplier, pembeli, dll)
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="btn-group">
                            <button type="submit" class="btn btn-success">
                                Simpan Transaksi
                            </button>
                            <a href="{{ route('products.show', $product) }}" class="btn btn-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Real-time form preview (optional enhancement)
        document.getElementById('type')?.addEventListener('change', function () {
            const indicator = document.createElement('span');
            indicator.className = 'type-indicator ' + this.value;
            indicator.textContent = this.value === 'in' ? '⬆️ Stok Masuk' : '⬇️ Stok Keluar';
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeSelect = document.getElementById('type');
            const quantityInput = document.getElementById('quantity');

            // stok produk dari backend
            const currentStock = {{ $product->stock }};

            function updateQuantityLimit() {
                if (typeSelect.value === 'out') {
                    quantityInput.max = currentStock;
                } else {
                    quantityInput.removeAttribute('max');
                }
            }

            typeSelect.addEventListener('change', updateQuantityLimit);

            quantityInput.addEventListener('input', function () {
                if (typeSelect.value === 'out' && parseFloat(quantityInput.value) > currentStock) {
                    quantityInput.value = currentStock;
                    alert('Jumlah penjualan tidak boleh melebihi stok tersedia!');
                }
            });

            updateQuantityLimit();
        });
    </script>


</x-app-layout>
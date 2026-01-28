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

        .products-page {
            background: linear-gradient(135deg, var(--farm-cream) 0%, #f0f4e8 100%);
            min-height: 100vh;
            padding: 2.5rem 0;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, var(--farm-green), var(--farm-light-green));
            color: white;
            padding: 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 8px 24px rgba(74, 124, 89, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-header h4 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        /* Button Styles */
        .btn-primary {
            background: white;
            color: var(--farm-green);
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 255, 255, 0.5);
            background: #f8f9fa;
        }

        .btn-primary::before {
            content: '⚙️';
            font-size: 1.25rem;
        }

        /* Card Styles */
        .farm-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(74, 124, 89, 0.1);
            margin-bottom: 2rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .farm-card:hover {
            box-shadow: 0 12px 32px rgba(74, 124, 89, 0.15);
        }

        .card-header {
            background: linear-gradient(135deg, var(--farm-green), var(--farm-light-green));
            color: white;
            padding: 1.5rem 2rem;
            font-size: 1.25rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-body {
            padding: 2rem;
        }

        /* Product Info Card */
        .product-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .info-item {
            background: linear-gradient(135deg, #f9fafb, #f0f4e8);
            padding: 1.5rem;
            border-radius: 16px;
            border-left: 5px solid var(--farm-green);
            transition: all 0.3s ease;
        }

        .info-item:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(74, 124, 89, 0.1);
        }

        .info-label {
            color: #6b7280;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-label::before {
            content: '•';
            color: var(--farm-green);
            font-size: 1.5rem;
        }

        .info-value {
            color: var(--farm-green);
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .product-type-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            border-radius: 20px;
            font-size: 1.125rem;
            font-weight: 700;
        }

        .product-type-badge.sayur {
            background: linear-gradient(135deg, #d1f2dd, #7fb069);
            color: #2d5a3d;
        }

        .product-type-badge.buah {
            background: linear-gradient(135deg, #ffe4b5, #ff9a56);
            color: #8b4513;
        }

        .stock-value {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 1.5rem;
            background: linear-gradient(135deg, #e0f2fe, #a8d5e2);
            border-radius: 20px;
            color: #0c4a6e;
            font-weight: 700;
            font-size: 1.5rem;
            box-shadow: 0 4px 12px rgba(168, 213, 226, 0.3);
        }

        .stock-value::before {
            content: '📦';
            font-size: 2rem;
        }

        /* Table Styles */
        .table-container {
            overflow-x: auto;
            border-radius: 12px;
        }

        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: white;
        }

        .table thead {
            background: linear-gradient(135deg, var(--farm-green), var(--farm-light-green));
        }

        .table thead th {
            color: white;
            font-weight: 700;
            padding: 1.25rem 1.5rem;
            text-align: left;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table thead th:first-child {
            border-top-left-radius: 12px;
        }

        .table thead th:last-child {
            border-top-right-radius: 12px;
        }

        .table tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid #f0f4e8;
        }

        .table tbody tr:hover {
            background: linear-gradient(135deg, rgba(127, 176, 105, 0.05), rgba(168, 213, 226, 0.05));
            transform: scale(1.01);
        }

        .table tbody tr:last-child {
            border-bottom: none;
        }

        .table tbody td {
            padding: 1.25rem 1.5rem;
            color: #374151;
            font-size: 0.95rem;
        }

        .date-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--farm-green);
            font-weight: 600;
        }

        .date-badge::before {
            content: '📅';
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .badge-sayur {
            background: linear-gradient(135deg, #d1f2dd, #7fb069);
            color: #2d5a3d;
        }

        .badge-buah {
            background: linear-gradient(135deg, #ffe4b5, #ff9a56);
            color: #8b4513;
        }

        .quantity-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
            border-radius: 20px;
            color: #374151;
            font-weight: 700;
        }

        .quantity-badge::before {
            content: '⚖️';
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: #9ca3af;
        }

        .empty-state::before {
            content: '📦';
            display: block;
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state p {
            font-size: 1.125rem;
            font-weight: 600;
            margin: 0;
        }

        .empty-state small {
            display: block;
            margin-top: 0.5rem;
            font-size: 0.875rem;
        }

        /* History Card Enhancement */
        .card-header.history::before {
            content: '📦';
            font-size: 1.5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .page-header h4 {
                font-size: 1.5rem;
            }

            .product-info-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .card-body {
                padding: 1.5rem;
            }

            .info-item {
                padding: 1.25rem;
            }

            .table thead th,
            .table tbody td {
                padding: 1rem;
                font-size: 0.875rem;
            }

            .stock-value {
                font-size: 1.25rem;
                padding: 0.75rem 1.25rem;
            }
        }
    </style>

    <div class="products-page">
        <div class="container">

            {{-- HEADER --}}
            <div class="page-header">
                <h4>🌱 Detail Produk</h4>
                <a href="{{ route('stock.create', $product) }}" class="btn-primary">
                    Kelola Stok
                </a>
            </div>

            {{-- INFO PRODUK --}}
            <div class="farm-card">
                <div class="card-header">📋 Informasi Produk</div>
                <div class="card-body">
                    <div class="product-info-grid">
                        <div class="info-item">
                            <div class="info-label">Nama Produk</div>
                            <div class="info-value">
                                {{ $product->name }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Jenis Produk</div>
                            <div class="info-value">
                                @if($product->type === 'sayur')
                                    <span class="product-type-badge sayur">🥬 Sayur</span>
                                @else
                                    <span class="product-type-badge buah">🍎 Buah</span>
                                @endif
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Stok Saat Ini</div>
                            <div class="info-value">
                                <span class="stock-value">{{ $product->stock }} kg</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- HISTORI STOK --}}
            <div class="farm-card">
                <div class="card-header history">Riwayat Pergerakan Stok</div>
                <div class="card-body">
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis Transaksi</th>
                                    <th>Jumlah</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($movements as $row)
                                    <tr>
                                        <td>
                                            <span class="date-badge">
                                                {{ $row->created_at->format('d M Y') }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($row->type === 'in')
                                                <span class="badge badge-sayur">⬆️ Stok Masuk</span>
                                            @else
                                                <span class="badge badge-buah">⬇️ Stok Keluar</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="quantity-badge">{{ $row->quantity }} kg</span>
                                        </td>
                                        <td>{{ $row->note ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">
                                            <div class="empty-state">
                                                <p>Belum ada riwayat pergerakan stok</p>
                                                <small>Mulai kelola stok produk Anda menggunakan tombol "Kelola Stok" di
                                                    atas</small>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
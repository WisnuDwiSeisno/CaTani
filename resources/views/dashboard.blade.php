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

        .farm-dashboard {
            background: linear-gradient(135deg, var(--farm-cream) 0%, #f0f4e8 100%);
            min-height: 100vh;
            padding: 2.5rem 0;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .dashboard-header {
            background: linear-gradient(135deg, var(--farm-green), var(--farm-light-green));
            color: white;
            padding: 2.5rem 2rem;
            border-radius: 20px;
            margin-bottom: 2.5rem;
            box-shadow: 0 8px 24px rgba(74, 124, 89, 0.2);
        }

        .dashboard-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0 0 0.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .dashboard-header p {
            margin: 0;
            opacity: 0.95;
            font-size: 1rem;
        }

        /* Stats Cards Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 16px rgba(74, 124, 89, 0.08);
            transition: all 0.3s ease;
            border-left: 5px solid var(--farm-green);
            position: relative;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(127, 176, 105, 0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(74, 124, 89, 0.15);
        }

        .stat-card.products {
            border-left-color: #4a7c59;
        }

        .stat-card.stock {
            border-left-color: #7fb069;
        }

        .stat-card.purchases {
            border-left-color: #8b6f47;
        }

        .stat-card.sales {
            border-left-color: #b5651d;
        }

        .stat-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 1.25rem;
            position: relative;
            z-index: 1;
        }

        .stat-icon.products {
            background: linear-gradient(135deg, #4a7c59, #7fb069);
            box-shadow: 0 4px 12px rgba(74, 124, 89, 0.25);
        }

        .stat-icon.stock {
            background: linear-gradient(135deg, #7fb069, #a8d5e2);
            box-shadow: 0 4px 12px rgba(127, 176, 105, 0.25);
        }

        .stat-icon.purchases {
            background: linear-gradient(135deg, #8b6f47, #d4a574);
            box-shadow: 0 4px 12px rgba(139, 111, 71, 0.25);
        }

        .stat-icon.sales {
            background: linear-gradient(135deg, #b5651d, #ff9a56);
            box-shadow: 0 4px 12px rgba(181, 101, 29, 0.25);
        }

        .stat-content {
            flex: 1;
        }

        .stat-label {
            color: #6b7280;
            font-size: 0.813rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.75rem;
            line-height: 1.2;
        }

        .stat-value {
            color: var(--farm-green);
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
            line-height: 1;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Charts Grid */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 2rem;
        }

        .chart-container {
            position: relative;
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 8px 24px rgba(74, 124, 89, 0.1);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .chart-title {
            color: var(--farm-green);
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f4e8;
        }

        .chart-title::before {
            content: '';
            width: 4px;
            height: 28px;
            background: linear-gradient(180deg, var(--farm-green), var(--farm-light-green));
            border-radius: 4px;
        }

        .chart-wrapper {
            flex: 1;
            position: relative;
            min-height: 300px;
        }

        canvas {
            max-height: 350px !important;
            width: 100% !important;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .stat-card {
                padding: 1.5rem;
            }

            .stat-icon {
                width: 56px;
                height: 56px;
                font-size: 28px;
            }

            .stat-value {
                font-size: 2rem;
            }

            .dashboard-header h1 {
                font-size: 1.5rem;
            }

            .chart-container {
                padding: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 0 1rem;
            }

            .farm-dashboard {
                padding: 1.5rem 0;
            }
        }
    </style>

    <div class="farm-dashboard">
        <div class="container">
            <!-- Header -->
            <div class="dashboard-header">
                <h1>🌾 Dashboard Pertanian</h1>
                <p>Kelola inventori dan transaksi pertanian Anda</p>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card products">
                    <div class="stat-icon products">🌱</div>
                    <div class="stat-content">
                        <div class="stat-label">Total Produk</div>
                        <h3 class="stat-value">{{ $totalProduk }}</h3>
                    </div>
                </div>

                <div class="stat-card stock">
                    <div class="stat-icon stock">📦</div>
                    <div class="stat-content">
                        <div class="stat-label">Total Stok</div>
                        <h3 class="stat-value">{{ $totalStok }} kg</h3>
                    </div>
                </div>

                <div class="stat-card purchases">
                    <div class="stat-icon purchases">🚜</div>
                    <div class="stat-content">
                        <div class="stat-label">Pemasukan Bulan Ini</div>
                        <h3 class="stat-value">{{ $stokMasukBulanIni }} kg</h3>
                    </div>
                </div>

                <div class="stat-card sales">
                    <div class="stat-icon sales">💰</div>
                    <div class="stat-content">
                        <div class="stat-label">Pengeluaran Stok Bulan Ini</div>
                        <h3 class="stat-value">{{ $stokKeluarBulanIni }} kg</h3>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="charts-grid">
                <div class="chart-container">
                    <h6 class="chart-title">📊 Grafik Pembelian Per Bulan</h6>
                    <div class="chart-wrapper">
                        <canvas id="pembelianChart"></canvas>
                    </div>
                </div>

                <div class="chart-container">
                    <h6 class="chart-title">📈 Grafik Penjualan Per Bulan</h6>
                    <div class="chart-wrapper">
                        <canvas id="penjualanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>@push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const stokMasukLabels = @json($stokMasukPerBulan->pluck('bulan')->values());
                const stokMasukData = @json($stokMasukPerBulan->pluck('total')->values());

                new Chart(document.getElementById('pembelianChart'), {
                    type: 'bar',
                    data: {
                        labels: stokMasukLabels,
                        datasets: [{
                            label: '📦 Stok Masuk',
                            data: stokMasukData,
                            backgroundColor: 'rgba(74,124,89,0.8)',
                            borderRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });

                const stokKeluarLabels = @json($stokKeluarPerBulan->pluck('bulan')->values());
                const stokKeluarData = @json($stokKeluarPerBulan->pluck('total')->values());

                new Chart(document.getElementById('penjualanChart'), {
                    type: 'line',
                    data: {
                        labels: stokKeluarLabels,
                        datasets: [{
                            label: '🚚 Stok Keluar',
                            data: stokKeluarData,
                            borderColor: '#b5651d',
                            backgroundColor: 'rgba(181,101,29,0.3)',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });

            });
        </script>
    @endpush


</x-app-layout>
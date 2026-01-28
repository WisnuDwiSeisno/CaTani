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

        .btn-pdf {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
            transition: all 0.3s ease;
        }

        .btn-pdf:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.35);
        }

        .btn-pdf::before {
            content: '📄';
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
        }

        .page-header h4 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        /* Alert Success */
        .alert-success {
            background: linear-gradient(135deg, #d1f2dd, #e8f8ed);
            border: 2px solid var(--farm-light-green);
            border-left: 5px solid var(--farm-green);
            color: #2d5a3d;
            padding: 1.25rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(74, 124, 89, 0.1);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success::before {
            content: '✅';
            font-size: 1.5rem;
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

        .card-header::before {
            content: '🌱';
            font-size: 1.5rem;
        }

        .card-body {
            padding: 2rem;
        }

        /* Form Styles */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            color: var(--farm-green);
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1.25rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fafafa;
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

        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%234a7c59' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            padding-right: 3rem;
        }

        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, var(--farm-green), var(--farm-light-green));
            color: white;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(74, 124, 89, 0.2);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(74, 124, 89, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-primary::before {
            content: '💾';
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

        .table tbody td:first-child {
            font-weight: 700;
            color: var(--farm-green);
        }

        .badge {
            display: inline-block;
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

        .stock-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, #e0f2fe, #a8d5e2);
            border-radius: 20px;
            color: #0c4a6e;
            font-weight: 700;
        }

        .stock-badge::before {
            content: '📦';
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: #9ca3af;
        }

        .empty-state::before {
            content: '🌾';
            display: block;
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state p {
            font-size: 1.125rem;
            font-weight: 600;
        }

        .btn-edit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-edit:hover {
            opacity: 0.9;
        }


        /* Responsive */
        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .page-header h4 {
                font-size: 1.5rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .card-body {
                padding: 1.5rem;
            }

            .table thead th,
            .table tbody td {
                padding: 1rem;
                font-size: 0.875rem;
            }

            .d-none {
                display: none !important;
            }
        }
    </style>

    <div class="products-page">
        <div class="container">

            <div class="page-header">
                <h4>🌱 Data Produk</h4>
                <a href="{{ route('products.export.pdf') }}" class="btn-pdf">
                    Export PDF
                </a>
            </div>

            {{-- Menampilkan Pesan Sukses dari Session (Flash Message) --}}
            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- SEKSI 1: FORM TAMBAH PRODUK --}}
            <div class="farm-card">
                <div class="card-header">Tambah Produk Baru</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('products.store') }}" id="productForm">
                        @csrf

                        <div class="form-grid">
                            {{-- Input Nama Produk --}}
                            <div class="form-group">
                                <label for="name">Nama Produk</label>
                                <input type="text" name="name" id="name" class="form-control" required>
                                {{-- Placeholder untuk pesan error validasi real-time (AJAX) --}}
                                <small id="nameError" style="display:none; color:red;">
                                    Nama produk sudah digunakan
                                </small>
                            </div>

                            {{-- Input Jenis Produk --}}
                            <div class="form-group">
                                <label>Jenis Produk</label>
                                <select name="type" class="form-control" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="sayur">🥬 Sayur</option>
                                    <option value="buah">🍎 Buah</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary">Simpan Produk</button>
                    </form>
                </div>
            </div>

            {{-- SEKSI 2: TABEL DAFTAR PRODUK --}}
            <div class="farm-card">
                <div class="card-header">Daftar Semua Produk</div>
                <div class="card-body">
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Produk</th>
                                    <th>Jenis</th>
                                    <th>Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Looping data produk, menggunakan @forelse untuk menangani kondisi data kosong --}}
                                @forelse($products as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <a href="{{ route('products.show', $item) }}"
                                                style="color:#4a7c59; font-weight:700; text-decoration:none;">
                                                {{ $item->name }}
                                            </a>
                                        </td>
                                        <td>
                                            {{-- Badge Kondisional berdasarkan tipe produk --}}
                                            @if($item->type == 'sayur')
                                                <span class="badge badge-sayur">🥬 Sayur</span>
                                            @else
                                                <span class="badge badge-buah">🍎 Buah</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="stock-badge">{{ $item->stock }} kg</span>
                                        </td>
                                        <td style="display:flex; gap:8px;">
                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('products.edit', $item) }}" class="btn-edit">
                                                ✏️ Edit
                                            </a>

                                            {{-- Tombol Hapus dengan proteksi CSRF dan Konfirmasi --}}
                                            <form action="{{ route('products.destroy', $item) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    style="background:#dc2626; color:white; border:none; padding:6px 12px; border-radius:8px; cursor:pointer; font-weight:600;">
                                                    🗑 Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    {{-- Tampilan jika tabel produk kosong --}}
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-state">
                                                <p>Belum ada produk tersedia</p>
                                                <small>Silakan tambahkan produk baru menggunakan form di atas</small>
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const nameInput = document.getElementById('name');
            const errorText = document.getElementById('nameError');
            const submitBtn = document.querySelector('button[type="submit"]');
            const form = document.getElementById('productForm');

            let timeout = null; // Untuk teknik debouncing
            let isNameValid = true; // State validasi nama

            // Event listener saat user mengetik nama produk
            nameInput.addEventListener('input', function () {
                // Debouncing: Hapus timeout sebelumnya agar tidak terlalu banyak hit API
                clearTimeout(timeout);

                timeout = setTimeout(() => {
                    const name = nameInput.value.trim();

                    // Jika input kosong, reset status error
                    if (!name) {
                        errorText.style.display = 'none';
                        submitBtn.disabled = false;
                        isNameValid = true;
                        return;
                    }

                    // Cek nama produk ke server menggunakan AJAX (Fetch API)
                    fetch("{{ route('products.check-name') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}" // Token keamanan Laravel
                        },
                        body: JSON.stringify({ name })
                    })
                        .then(res => res.json())
                        .then(data => {
                            // Jika data.exists bernilai true (nama sudah ada di DB)
                            if (data.exists) {
                                errorText.style.display = 'block'; // Tampilkan error
                                submitBtn.disabled = true;        // Matikan tombol simpan
                                isNameValid = false;
                            } else {
                                errorText.style.display = 'none';  // Sembunyikan error
                                submitBtn.disabled = false;       // Aktifkan tombol simpan
                                isNameValid = true;
                            }
                        });
                }, 400); // Menunggu 400ms setelah user berhenti mengetik
            });

            // Proteksi akhir: Jangan izinkan submit jika validasi nama masih error
            form.addEventListener('submit', function (e) {
                if (!isNameValid) {
                    e.preventDefault();
                }
            });
        });
    </script>
</x-app-layout>
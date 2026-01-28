<x-app-layout>
    <style>
        .products-page {
            background: linear-gradient(135deg, #fffbf0 0%, #f0f4e8 100%);
            min-height: 100vh;
            padding: 2.5rem 0;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            padding: 0 1.5rem;
        }

        .page-header {
            background: linear-gradient(135deg, #4a7c59, #7fb069);
            color: white;
            padding: 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 8px 24px rgba(74, 124, 89, 0.2);
        }

        .page-header h4 {
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .farm-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(74, 124, 89, 0.1);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #4a7c59, #7fb069);
            color: white;
            padding: 1.5rem 2rem;
            font-size: 1.25rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .card-header::before {
            content: "✏️";
        }

        .card-body {
            padding: 2rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-group label {
            font-weight: 600;
            color: #4a7c59;
            margin-bottom: .5rem;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: .9rem 1.25rem;
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            background: #fafafa;
            transition: all .3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #7fb069;
            background: white;
            box-shadow: 0 0 0 4px rgba(127, 176, 105, .15);
        }

        .error-text {
            color: #dc2626;
            font-size: .85rem;
            margin-top: .35rem;
            display: block;
        }

        .btn-group {
            display: flex;
            gap: 1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4a7c59, #7fb069);
            color: white;
            border: none;
            padding: .9rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(74, 124, 89, .2);
            transition: all .3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(74, 124, 89, .3);
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #374151;
            padding: .9rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            border: 2px solid #e5e7eb;
            transition: all .3s ease;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
        }

        @media (max-width: 768px) {
            .page-header h4 {
                font-size: 1.4rem;
            }

            .card-body {
                padding: 1.5rem;
            }

            .btn-group {
                flex-direction: column;
            }
        }
    </style>

    <div class="products-page">
        <div class="container">

            <div class="page-header">
                <h4>✏️ Edit Produk</h4>
            </div>

            <div class="farm-card">
                <div class="card-header">Edit Produk</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('products.update', $product) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-grid">
                            <div class="form-group">
                                <label>Nama Produk</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $product->name) }}" required>
                                @error('name')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Jenis Produk</label>
                                <select name="type" class="form-control" required>
                                    <option value="sayur" {{ $product->type == 'sayur' ? 'selected' : '' }}>
                                        🥬 Sayur
                                    </option>
                                    <option value="buah" {{ $product->type == 'buah' ? 'selected' : '' }}>
                                        🍎 Buah
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="btn-group">
                            <button type="submit" class="btn-primary">💾 Simpan Perubahan</button>
                            <a href="{{ route('products.index') }}" class="btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
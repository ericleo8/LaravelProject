<!DOCTYPE html>
<html>

<head>
    <title>Daftar Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        form {
            margin-bottom: 20px;
        }

        select,
        input[type="text"],
        button {
            padding: 5px;
        }
    </style>
</head>

<body>
    <h1>Daftar Produk</h1>

    <form method="GET" action="{{ route('products.index') }}">
        <input type="text" name="keyword" placeholder="Cari produk..." value="{{ $keyword ?? '' }}">

        <select name="category_id">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}"
                    {{ isset($categoryId) && $categoryId == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        <select name="sort">
            <option value="name" {{ $sort == 'name' ? 'selected' : '' }}>Nama</option>
            <option value="price" {{ $sort == 'price' ? 'selected' : '' }}>Harga</option>
            <option value="stock" {{ $sort == 'stock' ? 'selected' : '' }}>Stok</option>
        </select>

        <select name="order">
            <option value="asc" {{ $order == 'asc' ? 'selected' : '' }}>Naik (ASC)</option>
            <option value="desc" {{ $order == 'desc' ? 'selected' : '' }}>Turun (DESC)</option>
        </select>

        <button type="submit">Terapkan</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Brand</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td>{{ $product->brand->name ?? '-' }}</td>
                    <td>Rp. {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">Tidak ada produk ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $products->appends(request()->query())->links() }}
    </div>
</body>

</html>

<!DOCTYPE html>
<html>
<head><style>
    body { font-family: sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #333; padding: 5px; }
    footer { position: fixed; bottom: 0; font-size: 10px; }
</style></head>
<body>
    <h3>Kategori: {{ $data->nama }}</h3>
    <p>Kode: {{ $data->kode }}</p>

    <table>
        <thead><tr><th>No</th><th>Kode Item</th><th>Nama Item</th><th>Harga</th></tr></thead>
        <tbody>
            @foreach($data->masterItems as $i => $item)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ number_format($item->harga_beli,0,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <footer>Dicetak pada: {{ now()->format('d-m-Y H:i:s') }}</footer>
</body>
</html>
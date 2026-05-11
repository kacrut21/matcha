<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Nama Pembeli</th>
            <th>Menu Variant</th>
            <th>Metode</th>
            <th>Harga Satuan</th>
            <th>Potongan/Fee</th>
            <th>Keterangan</th>
            <th>Total Net</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transactions as $trx)
        <tr>
            <td>{{ date('d/m/Y', strtotime($trx->tanggal)) }}</td>
            <td>{{ date('H:i', strtotime($trx->tanggal)) }}</td>
            <td>{{ $trx->nama }}</td>
            <td>{{ $trx->variant }}</td>
            <td>{{ $trx->source == 'shopee' ? 'SHOPEE' : $trx->payment }}</td>
            <td style="text-align:right;">{{ $trx->harga_satuan }}</td>
            <td style="text-align:right; color: red;">{{ $trx->diskon_nominal }}</td>
            <td>{{ $trx->keterangan }}</td>
            <td style="text-align:right; font-weight: bold;">{{ $trx->total }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="8" style="text-align:right; font-weight:bold;">TOTAL CASH</td>
            <td style="font-weight:bold; text-align:right;">{{ $totalCash }}</td>
        </tr>
        <tr>
            <td colspan="8" style="text-align:right; font-weight:bold;">TOTAL QRIS</td>
            <td style="font-weight:bold; text-align:right;">{{ $totalQris }}</td>
        </tr>
        <tr>
            <td colspan="8" style="text-align:right; font-weight:bold;">TOTAL SHOPEE (NET)</td>
            <td style="font-weight:bold; text-align:right;">{{ $totalShopee }}</td>
        </tr>
        <tr style="background-color: #d9ead3;">
            <td colspan="8" style="text-align:right; font-weight:bold;">GRAND TOTAL</td>
            <td style="font-weight:bold; text-align:right;">{{ $totalCash + $totalQris + $totalShopee }}</td>
        </tr>
    </tfoot>
</table>

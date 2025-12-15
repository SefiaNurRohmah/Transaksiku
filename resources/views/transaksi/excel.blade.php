<table>
    <thead>
        <tr>
            <th>Judul</th>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $item)
            <tr>
                <td>{{ $item->judul }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                <td>
                    @if ($item->jenis === 'pemasukan')
                        {{ $item->jumlah }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if ($item->jenis === 'pengeluaran')
                        {{ $item->jumlah }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ $item->keterangan ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

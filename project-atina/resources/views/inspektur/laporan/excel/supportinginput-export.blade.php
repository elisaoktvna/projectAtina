<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Reg</th>
            <th>Kode</th>
            <th>Nama Tambak</th>
            <th>Tanggal</th>
            <th>Jenis / Nama Produk</th>
            <th>Kedokan No</th>
            <th>Kuantitas (kg)</th>
            <th>Beli Dari</th>
        </tr>
    </thead>
    <tbody>
        @foreach($spreads as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->pond->registration->reg ?? '-' }}</td>
                <td>{{ $item->pond->code ?? '-' }}</td>
                <td>{{ $item->pond->name_of_farm ?? '-' }}</td>
                {{-- Menampilkan range tanggal jika ada, atau 1 tanggal jika sama --}}
                <td>
                    @if($item->start_date && $item->end_date && $item->start_date != $item->end_date)
                        {{ $item->start_date ? \Carbon\Carbon::parse($item->start_date)->format('d-m-Y') : '' }}
                        -
                        {{ $item->end_date ? \Carbon\Carbon::parse($item->end_date)->format('d-m-Y') : '' }}
                    @else
                        {{ $item->start_date ? \Carbon\Carbon::parse($item->start_date)->format('d-m-Y') : ($item->date ?? '-') }}
                    @endif
                </td>
                <td>{{ $item->name_of_input }}</td>
                <td>{{ $item->number_of_pond }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->name_of_supplier }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

{{--
  File: resources/views/inspektur/laporan/excel/milkfish-export.blade.php
  INI ADALAH SOLUSINYA.
--}}
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Reg</th>
            <th>Kode</th>
            <th>Nama Tambak</th>
            <th>Tanggal</th>
            <th>Tipe & Umur (hari)</th>
            <th>Jumlah Tebar</th>
            <th>Kedokan No.</th>
            <th>Estimasi Panen (kg)</th>
            {{-- Jika Anda punya kolom lain seperti Inspektur, tambahkan di sini --}}
        </tr>
    </thead>
    <tbody>
        @foreach($spreads as $index => $spread)
            <tr>
                <td>{{ $index + 1 }}</td>

                {{-- AMANKAN RELASI POND --}}
                <td>{{ $spread->pond?->registration?->reg ?? '-' }}</td>
                <td>{{ $spread->pond?->code ?? '-' }}</td>
                <td>{{ $spread->pond?->name_of_farm ?? '-' }}</td>

                {{-- AMANKAN TANGGAL --}}
                <td>{{ !empty($spread->date) ? \Carbon\Carbon::parse($spread->date)->format('d-m-Y') : '-' }}</td>

                {{-- AMANKAN PROPERTI YANG BISA NULL (DARI SCREENSHOT) --}}
                <td>{{ $spread->type_of_stock ?? '-' }} ({{ $spread->stock_age ?? 0 }} hari)</td>
                <td>{{ $spread->total_release ?? '-' }}</td>
                <td>{{ $spread->number_of_pond ?? '-' }}</td>
                <td>{{ $spread->estimated_harvest_kg ?? '-' }}</td>

                {{-- JIKA Anda menampilkan inspektur, AMANKAN SEPERTI INI --}}
                {{-- <td>{{ $spread->inspection?->inspector?->name ?? 'N/A' }}</td> --}}
            </tr>
        @endforeach
    </tbody>
</table>

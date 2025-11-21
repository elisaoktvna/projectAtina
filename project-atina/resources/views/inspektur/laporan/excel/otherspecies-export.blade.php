<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Reg</th>
            <th>Code</th>
            <th>Name of Farm</th>
            <th>Date</th>
            <th>Number of Pond</th>
            <th>Area</th>
            <th>Spesies</th>
            <th>Type of Stock (PL/GL)</th>
            <th>Total</th>
            <th>Name</th>
            <th>Name of Suplier</th>
        </tr>
    </thead>
    <tbody>
        @foreach($spreads as $index => $spread)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $spread->pond->registration->reg ?? '-' }}</td>
                <td>{{ $spread->pond->code ?? '-' }}</td>
                <td>{{ $spread->pond->name_of_farm ?? '-' }}</td>
                <td>{{ $spread->date ? \Carbon\Carbon::parse($spread->date)->format('d-m-Y') : '-' }}</td>
                <td>{{ $spread->number_of_pond ?? '-' }}</td>
                <td>{{ $spread->area ?? '-' }}</td> {{-- Asumsi kolom 'area' ada di tabel --}}
                <td>{{ $spread->species ?? '-' }}</td>
                <td>{{ $spread->type_of_stock ?? '-' }}</td>
                <td>{{ $spread->total_release ?? '-' }}</td>
                <td>{{ $spread->name ?? $spread->pond->farmer->name_of_farmer ?? '-' }}</td> {{-- Asumsi 'name' atau fallback ke farmer --}}
                <td>{{ $spread->name_of_supplier ?? $spread->source_of_stock ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

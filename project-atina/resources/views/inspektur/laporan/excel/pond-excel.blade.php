<table>
    <thead>
        <tr>
            <th>Reg</th>
            <th>Code</th>
            <th>Subdistrict</th>
            <th>Ponds Name</th>
            <th>Farmer</th>
            <th>Farmer Assistant</th>
            <th>Pond Manager</th>
            <th>Pond Area (Ha)</th>
            <th>Coordinat Location</th>
            <th>Ponds Address</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ponds as $pond)
            @php
                // Buat string alamat
                $locationParts = [
                    $pond->village?->village_name,
                    $pond->subdistrict?->subdistrict_name,
                    $pond->regency?->regency_name,
                ];
                $address = implode(', ', array_filter($locationParts));
            @endphp
            <tr>
                <td>{{ $pond->registration->reg ?? '-' }}</td>
                <td>{{ $pond->code }}</td>
                <td>{{ $pond->subdistrict->subdistrict_name ?? '-' }}</td>
                <td>{{ $pond->name_of_farm }}</td>
                <td>{{ $pond->farmer->name_of_farmer ?? '-' }}</td>
                <td>{{ $pond->farmer->assistant_of_farmer ?? '-' }}</td>
                <td>{{ $pond->farmer->name_of_caretaker ?? '-' }}</td>
                <td>{{ $pond->total_area }}</td>
                <td>{{ $pond->coordinates ?? '-' }}</td> {{-- Asumsi Anda punya kolom 'coordinates' di tabel ponds --}}
                <td>{{ $address ?: '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Code Of Farmer</th>
            <th>Name of Farmer</th>
            <th>Adress</th>
            <th>Telpon Number</th>
        </tr>
    </thead>
    <tbody>
        @foreach($farmers as $index => $farmer)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $farmer->farmer_code ?? $farmer->id }}</td> {{-- Ganti farmer_code jika nama kolomnya beda --}}
                <td>{{ $farmer->name_of_farmer }}</td>
                <td>{{ $farmer->farm_location }}</td>
                <td>{{ $farmer->telephone_number }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<!DOCTYPE html>
<html>
<head>
    <meta http; equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Master List</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 8px; /* Perkecil font agar muat */
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 4px;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
        .text-center { text-align: center; }
        .text-muted { color: #6c757d; }
    </style>
</head>
<body>
    <h2>Master List - All Farmers & Ponds Data</h2>

    <table class="table"> <thead class="text-center align-middle">
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Reg</th>
                <th rowspan="2">Code</th>
                </tr>
            <tr>
                </tr>
        </thead>
        <tbody>
            @forelse ($ponds as $pond) <tr>
                    <td class="text-center">{{ $loop->iteration }}</td> <td>{{ $pond->registration->reg ?? '-' }}</td>
                    <td>{{ $pond->code }}</td>
                    <td>
                        @php
                            $locationParts = [
                                $pond->village,
                                $pond->subdistrict?->subdistrict_name,
                                $pond->regency,
                            ];
                            $locationParts = array_filter($locationParts);
                            echo implode(', ', $locationParts);
                        @endphp
                    </td>

                    </tr>
            @empty
                <tr>
                    <td colspan="54" class="text-center text-muted">
                        <h4>Data Tidak Ditemukan</h4>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

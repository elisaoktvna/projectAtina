<table style="border-collapse: collapse; font-size: 11px;">

    <thead style="font-weight: bold; vertical-align: middle;">

        {{-- Baris 1: Judul Utama (Rata Kiri) --}}
        <tr>
            <td colspan="52" style="font-size: 16px; font-weight: bold;">
                MASTER LIST ECOSHRIMP MEMBER OF PT. ALTER TRADE INDONESIA
            </td>
        </tr>

        {{-- Baris 2: Sub-Judul (Rata Kiri) --}}
        <tr>
            <td colspan="52" style="font-weight: bold; color: #FF0000;">
                Update: {{ now()->format('F Y') }}
            </td>
        </tr>

        {{-- Baris 3: Spacer --}}
        <tr>
            <td colspan="52" style="height: 15px;">
                {{-- Spacer --}}
            </td>
        </tr>

        {{-- Baris 4 & 5: Header Tabel (PENTING: 'text-align: center' ada di sini) --}}
        <tr style="background-color:#f8f9fa; text-align: center;">
            <th rowspan="2">No</th>
            <th rowspan="2">Reg</th>
            <th rowspan="2">Code</th>
            <th rowspan="2">Location</th>
            <th rowspan="2">Name of Farms</th>
            <th rowspan="2">Name of Farmer</th>
            <th rowspan="2">Assistant of Farmer</th>
            <th rowspan="2">Name of Caretaker</th>
            <th rowspan="2">Total Area (Ha)</th>
            <th rowspan="2">Effective Area (Ha)</th>
            <th rowspan="2">Date</th>
            <th rowspan="2">Hour</th>
            <th rowspan="2">INISIAL / INTERNAL</th>
            <th rowspan="2">Name of Inspector</th>
            <th rowspan="2">Legality of Farms</th>
            <th rowspan="2">Total Pond</th>
            <th rowspan="2">Date Agreement</th>
            <th rowspan="2">Status of Farms</th>
            <th rowspan="2">Register Members</th>
            <th rowspan="2">Farm Location</th>

            <th colspan="6" style="background-color:#e2f5e2;">Shrimp</th>
            <th colspan="6" style="background-color:#e6f9f0;">Milkfish</th>
            <th colspan="5" style="background-color:#fff9e6;">Other Species</th>
            <th colspan="8" style="background-color:#e9f7fb;">Supporting Inputs</th>
            <th colspan="7" style="background-color:#fdeaea;">Audit / Training</th>
        </tr>
        <tr style="background-color:#f8f9fa; text-align: center;">
            {{-- Shrimp --}}
            <th>Date</th>
            <th>Pond</th>
            <th>Type</th>
            <th>Total</th>
            <th>Source</th>
            <th>Harvest Plan</th>
            {{-- Milkfish --}}
            <th>Date</th>
            <th>Pond</th>
            <th>Type</th>
            <th>Total</th>
            <th>Source</th>
            <th>Est. Harvest (Kg)</th>
            {{-- Other Species --}}
            <th>Date</th>
            <th>Species</th>
            <th>Type</th>
            <th>Total</th>
            <th>Source</th>
            {{-- Supporting Inputs --}}
            <th>Input Name</th>
            <th>Date</th>
            <th>Pond</th>
            <th>Qty</th>
            <th>Unit</th>
            <th>Allowed/Forbidden</th>
            <th>Phase</th>
            <th>Supplier</th>
            {{-- Audit/Training --}}
            <th>Findings</th>
            <th>Training Date</th>
            <th>Training Hour</th>
            <th>Legality</th>
            <th>Certificate</th>
            <th>Location</th>
            <th>File Inspection</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($ponds as $index => $pond)
            @php
                // Hitung jumlah baris yang dibutuhkan untuk tambak ini
                $shrimpCount = $pond->shrimpSeedSpreads->count();
                $milkfishCount = $pond->milkfishSeedSpreads->count();
                $otherCount = $pond->otherSpeciesSeedSpreads->count();
                $inputCount = $pond->supportingInputs->count();

                // Setidaknya 1 baris, walau datanya kosong
                $maxRows = max(1, $shrimpCount, $milkfishCount, $otherCount, $inputCount);
            @endphp

            {{-- Loop sebanyak baris yang dibutuhkan --}}
            @for ($i = 0; $i < $maxRows; $i++)
                <tr>
                    {{-- KOLOM UTAMA (Hanya tampil di baris pertama, lalu di-merge) --}}
                    @if ($i == 0)
                        <td rowspan="{{ $maxRows }}" style="text-align: center;">{{ $loop->iteration }}</td>
                        <td rowspan="{{ $maxRows }}">{{ $pond->registration->reg ?? '-' }}</td>
                        <td rowspan="{{ $maxRows }}">{{ $pond->code }}</td>
                        <td rowspan="{{ $maxRows }}">{{ $pond->regency?->regency_name ?? '-' }}</td>
                        <td rowspan="{{ $maxRows }}">{{ $pond->name_of_farm }}</td>
                        <td rowspan="{{ $maxRows }}">{{ $pond->farmer->name_of_farmer ?? '-' }}</td>
                        <td rowspan="{{ $maxRows }}">{{ $pond->farmer->assistant_of_farmer ?? '-' }}</td>
                        <td rowspan="{{ $maxRows }}">{{ $pond->farmer->name_of_caretaker ?? '-' }}</td>
                        <td rowspan="{{ $maxRows }}" style="text-align: center;">{{ $pond->total_area }}</td>
                        <td rowspan="{{ $maxRows }}" style="text-align: center;">{{ $pond->effective_area }}</td>
                        <td rowspan="{{ $maxRows }}">{{ $pond->registration_date?->format('d-m-Y') ?? '-' }}</td>
                        <td rowspan="{{ $maxRows }}">
                            @if ($pond->activity_start_hour || $pond->activity_end_hour)
                                {{ $pond->activity_start_hour?->format('H:i') ?? '...' }} - {{ $pond->activity_end_hour?->format('H:i') ?? '...' }}
                            @else
                                -
                            @endif
                        </td>
                        <td rowspan="{{ $maxRows }}">{{ $pond->registered_by_initials ?? '-' }}</td>
                        <td rowspan="{{ $maxRows }}">{{ $pond->inspector->nama ?? '-' }}</td>
                        <td rowspan="{{ $maxRows }}">{{ $pond->legality_of_farm ?? '-' }}</td>
                        <td rowspan="{{ $maxRows }}" style="text-align: center;">-</td> {{-- Total Pond (TETAP ADA) --}}
                        <td rowspan="{{ $maxRows }}">{{ $pond->registration->approved_at?->format('d-m-Y') ?? '-' }}</td>
                        <td rowspan="{{ $maxRows }}">{{ $pond->farm_status }}</td>
                        <td rowspan="{{ $maxRows }}">{{ $pond->registration->approved_at?->format('d-m-Y') ?? '-' }}</td>
                        @php
                           $locationParts = [
                                $pond->village?->village_name,
                                $pond->subdistrict?->subdistrict_name,
                                $pond->regency?->regency_name,
                            ];
                            $farmLocation = implode(', ', array_filter($locationParts));
                        @endphp
                        <td rowspan="{{ $maxRows }}">{{ $farmLocation ?: '-' }}</td>
                    @endif

                    {{-- KOLOM SUB-RELASI (Shrimp, Milkfish, dll.) --}}

                    @php
                        // Ambil data untuk baris ke-$i (jika ada)
                        $shrimp = $pond->shrimpSeedSpreads->get($i);
                        $milkfish = $pond->milkfishSeedSpreads->get($i);
                        $other = $pond->otherSpeciesSeedSpreads->get($i);
                        $input = $pond->supportingInputs->get($i);
                    @endphp

                    {{-- Shrimp (6 kolom) --}}
                    <td>{{ $shrimp?->date ?? '-' }}</td>
                    <td style="text-align: center;">{{ $shrimp?->number_of_pond ?? '-' }}</td>
                    <td>{{ $shrimp?->type_of_stock ?? '-' }}</td>
                    <td style="text-align: center;">{{ $shrimp?->total_release ?? '-' }}</td>
                    <td>{{ $shrimp?->name_of_supplier ?? '-' }}</td>
                    <td>{{ $shrimp?->harvest_plan ?? '-' }}</td>

                    {{-- Milkfish (6 kolom) --}}
                    <td>{{ $milkfish?->date ?? '-' }}</td>
                    <td style="text-align: center;">{{ $milkfish?->number_of_pond ?? '-' }}</td>
                    <td>{{ $milkfish?->type_of_stock ?? '-' }}</td>
                    <td style="text-align: center;">{{ $milkfish?->total_release ?? '-' }}</td>
                    <td>{{ $milkfish?->name_of_supplier ?? '-' }}</td>
                    <td style="text-align: center;">{{ $milkfish?->estimated_harvest_kg ?? '-' }}</td>

                    {{-- Other Species (5 kolom) --}}
                    <td>{{ $other?->date ?? '-' }}</td>
                    <td>{{ $other?->species ?? '-' }}</td>
                    <td>{{ $other?->type_of_stock ?? '-' }}</td>
                    <td style="text-align: center;">{{ $other?->total_release ?? '-' }}</td>
                    <td>{{ $other?->name_of_supplier ?? '-' }}</td>

                    {{-- Supporting Inputs (8 kolom) --}}
                    <td>{{ $input?->name_of_input ?? '-' }}</td>
                    <td>{{ $input?->date ?? '-' }}</td>
                    <td style="text-align: center;">{{ $input?->number_of_pond ?? '-' }}</td>
                    <td style="text-align: center;">{{ $input?->quantity ?? '-' }}</td>
                    <td>{{ $input?->unit ?? '-' }}</td>
                    <td style="text-align: center;">-</td>
                    <td style="text-align: center;">-</td>
                    <td>{{ $input?->name_of_supplier ?? '-' }}</td>

                    {{-- Audit/Training (7 kolom) --}}
                    <td style="text-align: center;">-</td>
                    <td style="text-align: center;">-</td>
                    <td style="text-align: center;">-</td>
                    <td style="text-align: center;">-</td>
                    <td style="text-align: center;">-</td>
                    <td style="text-align: center;">-</td>
                    <td style="text-align: center;">-</td>
                </tr>
            @endfor
        @empty
            <tr>
                <td colspan="52" style="text-align: center; padding: 20px;">
                    Data Tidak Ditemukan
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

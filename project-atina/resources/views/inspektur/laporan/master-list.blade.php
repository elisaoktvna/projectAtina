@extends('layout.inspektur.app')

@section('content')
    <div class="container-fluid">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>All Farmers & Ponds Data</h3>
            <a href="{{ route('laporan.masterlist.index') }}" class="btn text-white" style="background:#3f51b5;">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </a>
        </div>

        {{-- Card --}}
        <div class="card shadow-sm border-0">
            <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
                <i class="bi bi-database"></i> Master List
            </div>
            <div class="card-body">

                <!-- MODIFIKASI: Wrapper baru untuk menampung form dan tombol ekspor -->
                <div class="row align-items-start mb-3 g-3">

                    {{-- Kolom Form (Search & Per Page) --}}
                    <div class="col-md-7 col-lg-8">
                        <form action="{{ route('laporan.masterlist.index') }}" method="GET" class="row g-3">
                            {{-- Kolom Pencarian --}}
                            <!-- MODIFIKASI: Ukuran kolom diubah agar pas di dalam wrapper baru -->
                            <div class="col-lg-7">
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                                    <input type="text" id="searchTable" name="code" value="{{ request('code') }}"
                                        class="form-control" placeholder="Cari berdasarkan Code...">
                                    <button type="submit" class="btn btn-primary">Cari</button>
                                    @if (request('code'))
                                        <a href="{{ route('laporan.masterlist.index') }}"
                                            class="btn btn-secondary">Reset</a>
                                    @endif
                                </div>
                            </div>

                            {{-- Dropdown Jumlah Data --}}
                            <!-- MODIFIKASI: Ukuran kolom diubah agar pas di dalam wrapper baru -->
                            <div class="col-lg-5">
                                <div class="input-group">
                                    <label class="input-group-text bg-light fw-semibold">Tampilkan</label>
                                    <select name="per_page" class="form-select" onchange="this.form.submit()">
                                        @foreach ([10, 25, 50, 100] as $size)
                                            <option value="{{ $size }}"
                                                {{ request('per_page', 10) == $size ? 'selected' : '' }}>
                                                {{ $size }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label class="input-group-text bg-light">Data</label>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- BARU: Kolom untuk Tombol Ekspor -->
                    <div class="col-md-5 col-lg-4 d-flex justify-content-md-end">
                        <div class="btn-group">
                            <a href="{{ route('laporan.exportExcel', request()->query()) }}" class="btn btn-success">
                                <i class="bi bi-file-earmark-excel"></i> Export Excel
                            </a>
                            {{-- <a href="{{ route('laporan.exportPdf', request()->query()) }}" class="btn btn-danger">
                                <i class="bi bi-file-earmark-pdf"></i> Export PDF
                            </a> --}}
                        </div>
                    </div>
                </div>

                <!-- MODIFIKASI: Info Pagination dipindahkan ke barisnya sendiri agar rapi -->
                <div class="text-md-end text-center mb-3">
                    <small class="text-muted">
                        Menampilkan <strong>{{ $ponds->firstItem() }}</strong> - <strong>{{ $ponds->lastItem() }}</strong>
                        dari <strong>{{ $ponds->total() }}</strong> data
                    </small>
                </div>


                {{-- Table --}}
                <div class="table-responsive" style="max-height: 75vh; overflow:auto; border:1px solid #ddd;">
                    <table class="table table-bordered table-hover table-striped align-middle mb-0" id="tabelData"
                        style="font-size: 12px;">
                        <thead class="text-center align-middle"
                            style="position: sticky; top:0; z-index:5; background:#f8f9fa; font-size:11px;">
                            {{-- ... (Isi <thead> Anda tetap sama) ... --}}
                            <tr>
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

                                {{-- Group Headers --}}
                                <th colspan="7" class="text-center" style="background-color:#e2f5e2;">Shrimp</th>
                                <th colspan="7" class="text-center" style="background-color:#e6f9f0;">Milkfish</th>
                                <th colspan="6" class="text-center" style="background-color:#fff9e6;">Other Species</th>
                                <th colspan="9" class="text-center" style="background-color:#e9f7fb;">Supporting Inputs
                                </th>
                                <th colspan="7" class="text-center" style="background-color:#fdeaea;">Audit / Training
                                </th>
                            </tr>
                            <tr>
                                {{-- Shrimp --}}
                                <th>Date</th>
                                <th>Pond</th>
                                <th>Type</th>
                                <th>Total</th>
                                <th>Source</th>
                                <th>Harvest Plan</th>
                                <th>Action</th>
                                {{-- Milkfish --}}
                                <th>Date</th>
                                <th>Pond</th>
                                <th>Type</th>
                                <th>Total</th>
                                <th>Source</th>
                                <th>Est. Harvest (Kg)</th>
                                <th>Action</th>
                                {{-- Other Species --}}
                                <th>Date</th>
                                <th>Species</th>
                                <th>Type</th>
                                <th>Total</th>
                                <th>Source</th>
                                <th>Action</th>
                                {{-- Supporting Inputs --}}
                                <th>Input Name</th>
                                <th>Date</th>
                                <th>Pond</th>
                                <th>Qty</th>
                                <th>Unit</th>
                                <th>Allowed/Forbidden</th>
                                <th>Phase</th>
                                <th>Supplier</th>
                                <th>Action</th>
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
                            @forelse ($ponds as $pond)
                                <tr>
                                    <td class="text-center">{{ $ponds->firstItem() + $loop->index }}</td>
                                    <td>{{ $pond->registration->reg ?? '-' }}</td>
                                    <td>{{ $pond->code }}</td>
                                    <td>{{ $pond->regency?->regency_name ?? '-' }}</td>
                                    <td>{{ $pond->name_of_farm }}</td>
                                    <td>{{ $pond->farmer->name_of_farmer ?? '-' }}</td>
                                    <td>{{ $pond->farmer->assistant_of_farmer ?? '-' }}</td>
                                    <td>{{ $pond->farmer->name_of_caretaker ?? '-' }}</td>
                                    <td class="text-center">{{ $pond->total_area }}</td>
                                    <td class="text-center">{{ $pond->effective_area }}</td>
                                    <td>{{ $pond->registration_date?->format('d-m-Y') ?? '-' }}</td>
                                    <td>
                                        @if ($pond->activity_start_hour || $pond->activity_end_hour)
                                            {{ $pond->activity_start_hour?->format('H:i') ?? '...' }} -
                                            {{ $pond->activity_end_hour?->format('H:i') ?? '...' }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $pond->registered_by_initials ?? '-' }}</td>
                                    <td>{{ $pond->inspector->nama ?? '-' }}</td>
                                    <td>{{ $pond->legality_of_farm ?? '-' }}</td>
                                    <td class="text-center">-</td>
                                    <td>{{ $pond->registration->approved_at?->format('d-m-Y') ?? '-' }}</td>
                                    <td class="text-center">
                                        @if ($pond->farm_status == 'active')
                                            <span class="badge bg-success">Active</span>
                                        @elseif($pond->farm_status == 'inactive')
                                            <span class="badge bg-danger">Inactive</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($pond->farm_status) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $pond->registration->approved_at?->format('d-m-Y') ?? '-' }}</td>
                                    <td>
                                        @php
                                            // [REVISI] Ambil nama dari relasi, bukan properti lama
                                            $locationParts = [
                                                $pond->village?->village_name,
                                                $pond->subdistrict?->subdistrict_name,
                                                $pond->regency?->regency_name,
                                            ];

                                            // Hapus bagian yang kosong atau null
                                            $locationParts = array_filter($locationParts);

                                            // Gabungkan dengan koma, atau tampilkan '-' jika kosong
                                            echo !empty($locationParts) ? implode(', ', $locationParts) : '-';
                                        @endphp
                                    </td>

                                    {{-- Shrimp --}}
                                    <td>{{ $pond->latestShrimpSeedSpread->date ?? '-' }}</td>
                                    <td class="text-center">{{ $pond->latestShrimpSeedSpread->number_of_pond ?? '-' }}</td>
                                    <td>{{ $pond->latestShrimpSeedSpread->type_of_stock ?? '-' }}</td>
                                    <td class="text-center">{{ $pond->latestShrimpSeedSpread->total_release ?? '-' }}</td>
                                    <td>{{ $pond->latestShrimpSeedSpread->name_of_supplier ?? '-' }}</td>
                                    <td>{{ $pond->latestShrimpSeedSpread->harvest_plan ?? '-' }}</td>
                                    <td class="text-center"><a href="#"
                                            class="btn btn-sm btn-primary {{ !$pond->latestShrimpSeedSpread ? 'disabled' : '' }}">View</a>
                                    </td>

                                    {{-- Milkfish --}}
                                    <td>{{ $pond->latestMilkfishSeedSpread->date ?? '-' }}</td>
                                    <td class="text-center">{{ $pond->latestMilkfishSeedSpread->number_of_pond ?? '-' }}
                                    </td>
                                    <td>{{ $pond->latestMilkfishSeedSpread->type_of_stock ?? '-' }}</td>
                                    <td class="text-center">{{ $pond->latestMilkfishSeedSpread->total_release ?? '-' }}
                                    </td>
                                    <td>{{ $pond->latestMilkfishSeedSpread->name_of_supplier ?? '-' }}</td>
                                    <td class="text-center">
                                        {{ $pond->latestMilkfishSeedSpread->estimated_harvest_kg ?? '-' }}</td>
                                    <td class="text-center"><a href="#"
                                            class="btn btn-sm btn-primary {{ !$pond->latestMilkfishSeedSpread ? 'disabled' : '' }}">View</a>
                                    </td>

                                    {{-- Other Species --}}
                                    <td>{{ $pond->latestOtherSpeciesSeedSpread->date ?? '-' }}</td>
                                    <td>{{ $pond->latestOtherSpeciesSeedSpread->species ?? '-' }}</td>
                                    <td>{{ $pond->latestOtherSpeciesSeedSpread->type_of_stock ?? '-' }}</td>
                                    <td class="text-center">
                                        {{ $pond->latestOtherSpeciesSeedSpread->total_release ?? '-' }}
                                    </td>
                                    <td>{{ $pond->latestOtherSpeciesSeedSpread->name_of_supplier ?? '-' }}</td>
                                    <td class="text-center"><a href="#"
                                            class="btn btn-sm btn-primary {{ !$pond->latestOtherSpeciesSeedSpread ? 'disabled' : '' }}">View</a>
                                    </td>

                                    {{-- Supporting Inputs --}}
                                    <td>{{ $pond->latestSupportingInput->name_of_input ?? '-' }}</td>
                                    <td>{{ $pond->latestSupportingInput->date ?? '-' }}</td>
                                    <td class="text-center">{{ $pond->latestSupportingInput->number_of_pond ?? '-' }}</td>
                                    <td class="text-center">{{ $pond->latestSupportingInput->quantity ?? '-' }}</td>
                                    <td>{{ $pond->latestSupportingInput->unit ?? '-' }}</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>{{ $pond->latestSupportingInput->name_of_supplier ?? '-' }}</td>
                                    <td class="text-center"><a href="#"
                                            class="btn btn-sm btn-primary {{ !$pond->latestSupportingInput ? 'disabled' : '' }}">View</a>
                                    </td>

                                    {{-- Audit/Training --}}
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="54" class="text-center text-muted p-5">
                                        <h4>Data Tidak Ditemukan</h4>
                                        <p>Belum ada data tambak yang telah disetujui.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Links --}}
                <div class="mt-3">
                    {{ $ponds->links() }}
                </div>
            </div>
        </div>
    </div>

    <script>
        // Simple table search
        // CATATAN: Script search ini hanya mencari di halaman yang tampil (client-side).
        // Search 'code' Anda sudah ditangani oleh form (server-side), jadi
        // Anda mungkin tidak memerlukan script ini, atau Anda ingin mengubahnya
        // agar tidak konflik dengan 'name="code"'.
        document.getElementById("searchTable").addEventListener("keyup", function() {
            let input = this.value.toLowerCase();
            let rows = document.querySelectorAll("#tabelData tbody tr");
            rows.forEach(function(row) {
                // Cek jika baris bukan baris 'Data tidak ditemukan'
                if (row.querySelectorAll('td').length > 1) {
                    let text = row.textContent.toLowerCase();
                    row.style.display = text.includes(input) ? "" : "none";
                }
            });
        });
    </script>
@endsection

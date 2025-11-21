@extends('layout.inspektur.app')

@section('content')
    <div class="container-fluid">

        {{-- [PERBAIKAN HEADER] Menggunakan flex-column (mobile) & flex-md-row (desktop) --}}
        <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-center mb-4">
            <h3 class="mb-2 mb-md-0">{{ $title ?? 'Riwayat Tebar Benih' }}</h3>

            {{-- [PERBAIKAN] Class 'w-100' dihapus dari tombol ini --}}
            <a href="{{ route('laporan.masterlist.index') }}" class="btn btn-secondary w-md-auto">
                <i class="bi bi-arrow-left"></i> Kembali ke Master List
            </a>
        </div>
        {{-- [AKHIR PERBAIKAN HEADER] --}}

        {{-- Card --}}
        <div class="card shadow-sm border-0">

            {{-- Info Tambak --}}
            <div class="card-header text-white fw-bold" style="background:#3f51b5;">
                <div class="row align-items-center">
                    <div class="col-12 col-lg-4 mb-2 mb-lg-0">
                        <strong>Kode Tambak:</strong> {{ $pond->code }}
                    </div>
                    <div class="col-12 col-lg-4 mb-2 mb-lg-0">
                        <strong>Nama Tambak:</strong> {{ $pond->name_of_farm }}
                    </div>
                    <div class="col-12 col-lg-4">
                        <strong>Nama Petani:</strong> {{ $pond->farmer->name_of_farmer ?? '-' }}
                    </div>
                </div>
            </div>
            {{-- [AKHIR PERBAIKAN INFO TAMBAK] --}}

            <div class="card-body">

                {{-- Pagination Wrapper --}}
                <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-start align-items-lg-center mb-3">

                    {{-- Bagian Kiri: Dropdown & Info Teks --}}
                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center gap-2 mb-2 mb-lg-0">
                        {{-- Form untuk 'per_page' --}}
                        <form action="" method="GET" class="d-flex align-items-center gap-2">
                            <div class="input-group input-group-sm">
                                <label class="input-group-text bg-light fw-semibold">Tampilkan</label>
                                <select name="per_page" class="form-select" onchange="this.form.submit()">
                                    @foreach ([10, 15, 25, 50, 100] as $size)
                                        <option value="{{ $size }}"
                                            {{ request('per_page', 15) == $size ? 'selected' : '' }}>
                                            {{ $size }}
                                        </option>
                                    @endforeach
                                </select>
                                <label class="input-group-text bg-light">Data</label>
                            </div>
                        </form>
                        {{-- Info jumlah data --}}
                        <div class="text-muted ms-md-2">
                            <small>
                                Menampilkan <strong>{{ $history->firstItem() }}</strong> - <strong>{{ $history->lastItem() }}</strong>
                                dari <strong>{{ $history->total() }}</strong> total riwayat
                            </small>
                        </div>
                    </div>

                    {{-- Bagian Kanan: Link Pagination --}}
                    <div class="d-flex justify-content-start justify-content-lg-end w-100 w-lg-auto">
                        {{ $history->links() }}
                    </div>
                </div>
                {{-- [AKHIR PAGINATION WRAPPER] --}}


                {{-- Tabel Riwayat --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th>No.</th>
                                <th>Tanggal</th>
                                @if($type == 'other')
                                    <th>Spesies</th>
                                @endif
                                <th>Petak</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                                <th>Sumber</th>
                                @if($type == 'shrimp')
                                    <th>Rencana Panen</th>
                                @elseif($type == 'milkfish')
                                    <th>Est. Panen (Kg)</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($history as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $history->firstItem() + $index }}</td>
                                    <td class="text-center">{{ $item->date ? \Carbon\Carbon::parse($item->date)->format('d-m-Y') : '-' }}</td>

                                    @if($type == 'other')
                                        <td>{{ $item->species ?? '-' }}</td>
                                    @endif

                                    <td class="text-center">{{ $item->number_of_pond ?? '-' }}</td>
                                    <td>{{ $item->type_of_stock ?? '-' }}</td>
                                    <td class="text-center">{{ $item->total_release ?? '-' }}</td>

                                    {{-- Sumber/Supplier Punya nama kolom beda-beda --}}
                                    @if($type == 'shrimp')
                                        <td>{{ $item->name_of_supplier ?? '-' }}</td>
                                        <td>{{ $item->harvest_plan ? \Carbon\Carbon::parse($item->harvest_plan)->format('d-m-Y') : '-' }}</td>
                                    @elseif($type == 'milkfish')
                                        <td>{{ $item->name_of_supplier ?? $item->source_of_stock ?? '-' }}</td>
                                        <td class="text-center">{{ $item->estimated_harvest_kg ?? '-' }}</td>
                                    @else
                                        <td>{{ $item->name_of_supplier ?? $item->source_of_stock ?? '-' }}</td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted p-4">
                                        Tidak ada data riwayat tebar benih untuk tambak ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                 {{-- Pagination Bawah --}}
                <div class="d-flex justify-content-end mt-3">
                    {{ $history->links() }}
                </div>

            </div>
        </div>
    </div>
@endsection

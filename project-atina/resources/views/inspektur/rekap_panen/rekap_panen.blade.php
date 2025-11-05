@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="" class="btn text-white" style="background:#3f51b5;">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </a>

        <a href="/addpond" class="btn text-white" style="background:#198754">
            <i class="bi bi-plus-circle"></i> Add Pond
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Card Wrapper --}}
    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
            <i class="bi bi-database"></i> Pond Data List
        </div>
        <div class="card-body">

            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle table-striped">
                    <thead class="text-center align-middle" style="background:#f4f6f9; font-size:14px;">
                        <tr>
                            <th rowspan="2">Reg</th>
                            <th rowspan="2">Code</th>
                            <th rowspan="2">Subdistrict</th>
                            <th rowspan="2">Ponds Name</th>
                            <th rowspan="2">Farmer Code</th>
                            <th rowspan="2">Farmer</th>
                            <th rowspan="2">Farmer Assistant</th>
                            <th rowspan="2">Pond Manager</th>
                            <th rowspan="2">Pond Area (Ha)</th>
                            <th rowspan="2">Plot</th>
                            <th rowspan="2">Coordinat Location</th>
                            <th rowspan="2">Ponds Address</th>
                            <th rowspan="2" class="text-danger">Date Of Verification</th>
                            <th rowspan="2" class="text-danger">Name of Inspector</th>
                            <th rowspan="2" class="text-danger">Findings of non-conformity</th>
                            <th rowspan="2">Species</th>
                            <th rowspan="2">Total</th>
                            <th colspan="7">Size Of harvest</th>
                            <th rowspan="2" class="text-danger">SELL TO OTHER</th>
                        </tr>
                        <tr style="background:#e9ecef;">
                            <th>LL</th>
                            <th>L</th>
                            <th>M</th>
                            <th>S</th>
                            <th>SS</th>
                            <th>C</th>
                            <th>RIJECT</th>
                        </tr>
                    </thead>
                    <tbody style="font-size:13px;">
                        {{-- Dummy Data --}}
                        <tr>
                            <td>REG-001</td>
                            <td>C-001</td>
                            <td>Sub A</td>
                            <td>Pond Alpha</td>
                            <td>F001</td>
                            <td>John Doe</td>
                            <td>Jane Doe</td>
                            <td>Mr. Smith</td>
                            <td class="text-center">1.5</td>
                            <td>Plot-1</td>
                            <td>-8.172, 113.699</td>
                            <td>Jl. Tambak Raya</td>
                            <td class="text-center">2025-09-20</td>
                            <td>Inspector A</td>
                            <td>-</td>
                            <td>Shrimp</td>
                            <td class="text-center">1000</td>
                            <td class="text-center">50</td>
                            <td class="text-center">100</td>
                            <td class="text-center">200</td>
                            <td class="text-center">300</td>
                            <td class="text-center">150</td>
                            <td class="text-center">100</td>
                            <td class="text-center">100</td>
                            <td class="text-center">50</td>
                        </tr>
                        <tr>
                            <td>REG-002</td>
                            <td>C-002</td>
                            <td>Sub B</td>
                            <td>Pond Beta</td>
                            <td>F002</td>
                            <td>Michael</td>
                            <td>Susan</td>
                            <td>Mr. Lee</td>
                            <td class="text-center">2.0</td>
                            <td>Plot-2</td>
                            <td>-8.180, 113.702</td>
                            <td>Jl. Laut Timur</td>
                            <td class="text-center">2025-09-21</td>
                            <td>Inspector B</td>
                            <td>Broken net</td>
                            <td>Fish</td>
                            <td class="text-center">800</td>
                            <td class="text-center">30</td>
                            <td class="text-center">70</td>
                            <td class="text-center">150</td>
                            <td class="text-center">250</td>
                            <td class="text-center">150</td>
                            <td class="text-center">100</td>
                            <td class="text-center">50</td>
                            <td class="text-center">0</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection

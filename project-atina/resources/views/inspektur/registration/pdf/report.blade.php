<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Pendaftaran Tambak - {{ $registration->reg }}</title>
</head>
<body>

    {{--
        File ini sekarang hanya bertugas menggabungkan semua halaman.
        Setiap file 'step-pdf' akan membawa CSS-nya sendiri.
    --}}

    @include('inspektur.registration.pdf.step1-pdf')

    {{-- Page break untuk memisahkan halaman --}}
    <div style="page-break-after: always;"></div>

    @include('inspektur.registration.pdf.step2-pdf')

    {{-- Lanjutkan pola ini untuk step-step berikutnya --}}

    <div style="page-break-after: always;"></div>

    @include('inspektur.registration.pdf.step3-pdf')

     <div style="page-break-after: always;"></div>

    @include('inspektur.registration.pdf.step4-pdf')

     <div style="page-break-after: always;"></div>

    @include('inspektur.registration.pdf.step5-pdf')

     <div style="page-break-after: always;"></div>

    @include('inspektur.registration.pdf.step6-pdf')

     <div style="page-break-after: always;"></div>

    @include('inspektur.registration.pdf.step7-pdf')

     <div style="page-break-after: always;"></div>

    @include('inspektur.registration.pdf.step8-pdf')

     <div style="page-break-after: always;"></div>

    @include('inspektur.registration.pdf.step9-pdf')


</body>
</html>

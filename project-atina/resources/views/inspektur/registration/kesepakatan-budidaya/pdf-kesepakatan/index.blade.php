<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kesepakatan Budidaya - Lengkap</title>

    {{--
      SATU-SATUNYA CSS DI FILE UTAMA INI.
      Tujuannya: Mencegah ada halaman kosong di akhir PDF.
    --}}
    <style>
        .page-sheet:last-child {
            page-break-after: always;
        }
    </style>
</head>
<body>

    {{--
      Panggil semua 7 lembar PDF Anda.
      Blade akan menggabungkan semuanya di sini.
    --}}

    @include('inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.kesepakatan1-pdf')
    @include('inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.kesepakatan2-pdf')
    @include('inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.kesepakatan3-pdf')
    @include('inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.kesepakatan4-pdf')
    @include('inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.kesepakatan5-pdf')
    @include('inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.kesepakatan6-pdf')
    @include('inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.kesepakatan7-pdf')

</body>
</html>

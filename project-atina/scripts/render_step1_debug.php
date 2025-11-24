<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Arr;

// Buat dummy data yang mencakup keys yang dipakai view
$form = [
    'identifier' => 'PN-TEST',
    'model_inspeksi' => 'Rutin',
    'tanggal_kunjungan' => date('Y-m-d'),
    'jam_mulai' => '08:00',
    'jam_selesai' => '10:00',
    'nama_hadir' => 'Budi',
    'jabatan_hadir' => 'Ketua',
    'windu_data' => [
        ['tanggal' => date('Y-m-d'), 'tipe_benur' => 'yes', 'umur_benur' => '10', 'jumlah_tebar' => '100', 'kedokan' => '1', 'beli_dari' => 'Supplier', 'keterangan' => ['sudah']]
    ],
];

$inspection = new stdClass();
$inspection->inspector = new stdClass();
$inspection->inspector->nama = 'Inspector X';

$originalPond = new stdClass();
$originalPond->name_of_farm = 'Tambak 1';
$originalPond->subdistrict = (object)['subdistrict_name' => 'Subd'];
$originalPond->village = (object)['village_name' => 'Village'];

try {
    $html = view('inspektur.inspeksi.pdf._step1', compact('form','inspection','originalPond'))->render();
    $out = storage_path('app/public/debug_step1_render.html');
    file_put_contents($out, $html);
    echo "Rendered to: {$out}\n";
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}

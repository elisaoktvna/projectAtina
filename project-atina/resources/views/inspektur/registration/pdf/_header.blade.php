{{-- Komponen Header yang Bisa Digunakan Ulang --}}
<table>
    <tr>
        <td style="width: 20%; text-align: center; vertical-align: middle; border:none !important;">
            <img src="{{ public_path('asset/img/logo-atina.png') }}" style="width: 80px; height: auto;">
        </td>
        <td style="width: 80%; text-align: center; vertical-align: middle; border:none !important;">
            <div style="font-size: 16px; font-weight: bold;">
                {{-- Gunakan variabel $title, dengan nilai default jika tidak disediakan --}}
                {{ $title ?? 'FORMULIR PENDAFTARAN TAMBAK' }}
            </div>
        </td>
    </tr>
</table>

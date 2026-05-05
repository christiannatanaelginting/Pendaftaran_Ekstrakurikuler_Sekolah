<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pendaftar Ekstrakurikuler</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 6px 8px; text-align: center; }
        th { background: #009966; color: #fff; }
    </style>
</head>
<body>
    <h3 style="text-align:center;">Daftar Seluruh Pendaftar Ekstrakurikuler</h3>
    <p>Tanggal cetak: {{ $tanggal }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Kelas</th>
                <th>Ekskul</th>
                <th>Status</th>
                <th>Tgl Daftar</th>
                <th>Tgl Nonaktif</th>
                <th>Semester</th>
                <th>Tahun Ajaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendaftar as $i => $row)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $row->user->name ?? $row->name ?? '-' }}</td>
                <td>{{ $row->user->email ?? '-' }}</td>
                <td>{{ $row->user->kelas ?? $row->kelas ?? '-' }}</td>
                <td>{{ $row->ekskul ?? '-' }}</td>
                <td>
                    @php
                        $isExpired = false;
                        if ($row->tahun_ajaran && $row->semester) {
                            $now = \Carbon\Carbon::now();
                            $tahun = explode('/', $row->tahun_ajaran);
                            if ($row->semester == 'Ganjil') {
                                $end = \Carbon\Carbon::createFromDate($tahun[1], 1, 1)->startOfDay();
                            } else {
                                $end = \Carbon\Carbon::createFromDate($tahun[1], 7, 1)->startOfDay();
                            }
                            $isExpired = $now->greaterThanOrEqualTo($end);
                        }
                    @endphp
                    @if($row->status == 'nonaktif' || $isExpired)
                        Nonaktif
                    @else
                        Aktif
                    @endif
                </td>
                <td>{{ $row->tanggal_daftar ?? '-' }}</td>
                <td>
                    @if($row->status == 'nonaktif' && $row->tanggal_nonaktif)
                        {{ $row->tanggal_nonaktif }}
                    @elseif($isExpired)
                        {{ now() }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ $row->semester ?? '-' }}</td>
                <td>{{ $row->tahun_ajaran ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
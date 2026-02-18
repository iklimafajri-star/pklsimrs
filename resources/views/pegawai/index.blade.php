<!DOCTYPE html>
<html>
<head>
    <title>Data Pegawai</title>
    <meta charset="UTF-8">

    <link rel="stylesheet" href="{{ asset('css/pegawai-index.css') }}">
</head>
<body>

<div class="container">
    <h2>Data Pegawai</h2>

    @if(session('success'))
        <p style="color:green;text-align:center">{{ session('success') }}</p>
    @endif

    <div class="top">
        <form method="GET" action="{{ route('pegawai.index') }}">
            <input type="text" name="search" placeholder="Cari Nama / NIK" value="{{ request('search') }}">
            <button class="btn btn-blue">Cari</button>
        </form>
    </div>

    <div class="table-box pegawai-table-box">
        <table class="pegawai-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>NIK</th>
                <th>No KTP</th>
                <th>Nama</th>
                <th>JK</th>
                <th>Jabatan</th>
                <th>Jenjang</th>
                <th>Kelompok</th>
                <th>Departemen</th>
                <th>Bidang</th>
                <th>Status Kerja</th>
                <th>Status Aktif</th>
                <th>Status WP</th>
                <th>Pendidikan</th>
                <th>Gapok</th>
                <th>MS Kerja</th>
                <th>Index</th>
                <th>Wajib Masuk</th>
                <th>Pengurang</th>
                <th>Indek</th>
                <th>Cuti Diambil</th>
                <th>Dankes</th>
                <th>Tmp Lahir</th>
                <th>Tgl Lahir</th>
                <th>Alamat</th>
                <th>Kota</th>
                <th>Mulai Kerja</th>
                <th>Mulai Kontrak</th>
                <th>Bank</th>
                <th>Rekening</th>
                <th>Resiko</th>
                <th>Emergency</th>
                <th>Foto</th>
            </tr>
            </thead>

            <tbody>
            @forelse($pegawai as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->nik }}</td>
                    <td>{{ $p->no_ktp }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->jk }}</td>
                    <td>{{ $p->jbtn }}</td>
                    <td>{{ $p->jnj_jabatan }}</td>
                    <td>{{ $p->kode_kelompok }}</td>
                    <td>{{ $p->departemen }}</td>
                    <td>{{ $p->bidang }}</td>
                    <td>{{ $p->stts_kerja }}</td>
                    <td>{{ $p->stts_aktif }}</td>
                    <td>{{ $p->stts_wp }}</td>
                    <td>{{ $p->pendidikan }}</td>
                    <td>{{ $p->gapok }}</td>
                    <td>{{ $p->ms_kerja }}</td>
                    <td>{{ $p->indexins }}</td>
                    <td>{{ $p->wajibmasuk }}</td>
                    <td>{{ $p->pengurang }}</td>
                    <td>{{ $p->indek }}</td>
                    <td>{{ $p->cuti_diambil }}</td>
                    <td>{{ $p->dankes }}</td>
                    <td>{{ $p->tmp_lahir }}</td>
                    <td>{{ $p->tgl_lahir }}</td>
                    <td>{{ $p->alamat }}</td>
                    <td>{{ $p->kota }}</td>
                    <td>{{ $p->mulai_kerja }}</td>
                    <td>{{ $p->mulai_kontrak }}</td>
                    <td>{{ $p->bpd }}</td>
                    <td>{{ $p->rekening }}</td>
                    <td>{{ $p->kode_resiko }}</td>
                    <td>{{ $p->kode_emergency }}</td>
                    <td>
                        @if($p->photo)
                            <img src="{{ asset('foto_pegawai/'.$p->photo) }}" width="50">
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="33" align="center">Data tidak ditemukan</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <br>
    <a href="{{ route('welcome') }}" class="btn btn-blue">Kembali</a>
</div>

</body>
</html>

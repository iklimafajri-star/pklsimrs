<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pasien</title>
       <link rel="stylesheet" href="{{ asset('css/pasien-index.css') }}">
        <script src="{{ asset('js/pasien-index.js') }}"></script>

</head>
<body>

<div class="container">

<h2>Daftar Pasien</h2>

@if(session('success'))
<p class="success">{{ session('success') }}</p>
@endif

<div class="top-bar">

    <!-- Tombol Tambah -->
    <a href="{{ route('pasien.create') }}" class="btn btn-primary"> Tambah Pasien
    </a>

    <!-- Search -->
    <form method="GET" action="{{ route('pasien.index') }}" class="search-box">
        <input type="text" name="search"
               placeholder=" Cari Nama / No RM"
               value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>

</div>

<div class="table-wrapper">
<table>
    <thead>
        <tr>
            <th>No RM</th>
            <th>Nama Pasien</th>
            <th>Jenis Kelamin</th>
            <th>Tempat / Tanggal Lahir</th>
            <th>Nama Ibu</th>
            <th>Alamat</th>
            <th>Golongan Darah</th>
            <th>Pekerjaan</th>
            <th>Status Nikah</th>
            <th>Agama</th>
            <th>No Telp</th>
            <th>Pendidikan</th>
            <th>Email</th>
            <th>Nama Keluarga</th>
            <th>Hubungan Keluarga</th>
            <th>Kelurahan PJ</th>
            <th>Kecamatan PJ</th>
            <th>Kabupaten PJ</th>
            <th>Propinsi PJ</th>
            <th>Penjamin</th>
            <th>No Peserta</th>
            <th>Pekerjaan PJ</th>
            <th>Alamat PJ</th>
            <th>Perusahaan</th>
            <th>Suku Bangsa</th>
            <th>Bahasa</th>
            <th>Cacat Fisik</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pasien as $p)
        <tr>
            <td>{{ $p->no_rkm_medis }}</td>
            <td>{{ $p->nm_pasien }}</td>
            <td>{{ $p->jk }}</td>
            <td>{{ $p->tmp_lahir }} / {{ $p->tgl_lahir }}</td>
            <td>{{ $p->nm_ibu }}</td>
            <td>{{ $p->alamat }}</td>
            <td>{{ $p->gol_darah }}</td>
            <td>{{ $p->pekerjaan }}</td>
            <td>{{ $p->stts_nikah }}</td>
            <td>{{ $p->agama }}</td>
            <td>{{ $p->no_tlp }}</td>
            <td>{{ $p->pnd }}</td>
            <td>{{ $p->email }}</td>
            <td>{{ $p->namakeluarga }}</td>
            <td>{{ $p->keluarga }}</td>
            <td>{{ $p->nama_kelurahan }}</td>
            <td>{{ $p->nama_kecamatan }}</td>
            <td>{{ $p->nama_kabupaten }}</td>
            <td>{{ $p->nama_propinsi }}</td>
            <td>{{ $p->kd_pj }}</td>
            <td>{{ $p->no_peserta }}</td>
            <td>{{ $p->pekerjaanpj }}</td>
            <td>{{ $p->alamatpj }}</td>
            <td>{{ $p->perusahaan_pasien }}</td>
            <td>{{ $p->suku_bangsa }}</td>
            <td>{{ $p->bahasa_pasien }}</td>
            <td>{{ $p->cacat_fisik }}</td>

            <td>
                <div class="aksi">

                    <a href="{{ route('pasien.edit', $p->no_rkm_medis) }}" 
                       class="btn btn-edit">
                        Edit
                    </a>

                    <form action="{{ route('pasien.destroy', $p->no_rkm_medis) }}" 
                          method="POST"
                          class="form-hapus">


                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            Hapus
                        </button>
                    </form>

                </div>
            </td>

        </tr>
        @empty
        <tr>
            <td colspan="28" style="text-align:center;">
                Data pasien tidak ditemukan.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
<!-- Modal Hapus -->
<div id="modalHapus" class="modal">
    <div class="modal-content">
        <h3>Yakin mau hapus data ini?</h3>
        <div class="modal-buttons">
            <button id="batalHapus" class="btn btn-edit">Batal</button>
            <button id="konfirmasiHapus" class="btn btn-danger">Hapus</button>
        </div>
    </div>
</div>

<script>
let formToSubmit = null;

document.querySelectorAll('.form-hapus').forEach(form => {
    form.addEventListener('submit', function(e){
        e.preventDefault();
        formToSubmit = this;
        document.getElementById('modalHapus').style.display = 'flex';
    });
});

document.getElementById('batalHapus').onclick = function(){
    document.getElementById('modalHapus').style.display = 'none';
};

document.getElementById('konfirmasiHapus').onclick = function(){
    formToSubmit.submit();
};
</script>


</div>

</body>
</html>
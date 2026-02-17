<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pasien</title>
    <style>
        body{
            font-family:Arial;
            background:#f6f1eb;
            padding:20px;
        }

        .container{
            max-width:1300px;
            margin:auto;
        }

        h2{
            text-align:center;
            color:#800000;
            margin-bottom:20px;
        }

        .success{
            color:green;
            text-align:center;
            margin-bottom:10px;
            font-weight:bold;
        }

        .top-bar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:15px;
            flex-wrap:wrap;
            gap:10px;
        }

        .btn{
            padding:6px 12px;
            border-radius:5px;
            text-decoration:none;
            font-size:13px;
            font-weight:bold;
            border:none;
            cursor:pointer;
            display:inline-block;
            text-align:center;
        }

        .btn-primary{
            background:#007bff;
            color:white;
        }

        .btn-edit{
            background:#007bff;
            color:white;
            min-width:60px;
        }

        .btn-danger{
            background:#800000;
            color:white;
            min-width:60px;
        }

        .btn:hover{
            opacity:0.85;
        }

        .search-box{
            display:flex;
            align-items:center;
            gap:5px;
        }

        .search-box input{
            padding:6px 10px;
            border-radius:5px;
            border:1px solid #ccc;
            font-size:13px;
            width:220px;
        }

        .table-wrapper{
            overflow-x:auto;
            background:white;
            padding:10px;
            border-radius:8px;
            box-shadow:0 2px 8px rgba(0,0,0,0.05);
        }

        table{
            width:100%;
            border-collapse:collapse;
            font-size:12px;
            min-width:1800px; 
        }

        th, td{
            border:1px solid #ddd;
            padding:6px;
            text-align:left;
            vertical-align:top;
            white-space:nowrap;
        }

        th{
            background-color:#800000;
            color:white;
            text-align:center;
        }

        tr:nth-child(even){
            background:#fafafa;
        }

        .aksi{
            display:flex;
            flex-direction:column;
            gap:5px;
            align-items:center;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            width: 300px;
        }

        .modal-content h3 {
            margin-bottom: 15px;
        }

        .modal-buttons {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }


    </style>
</head>
<body>

<div class="container">

<h2>Daftar Pasien</h2>

@if(session('success'))
<p class="success">{{ session('success') }}</p>
@endif

<div class="top-bar">

    <!-- Tombol Tambah -->
    <a href="{{ route('pasien.create') }}" class="btn btn-primary">
        + Tambah Pasien
    </a>

    <!-- Search -->
    <form method="GET" action="{{ route('pasien.index') }}" class="search-box">
        <input type="text" name="search"
               placeholder="🔍 Cari Nama / No RM"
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
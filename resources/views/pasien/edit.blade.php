<!-- resources/views/pasien/edit.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pasien</title>
    <style>
        body{font-family:Arial;background:#f6f1eb;padding:20px}
        form{background:#fffaf3;width:900px;margin:auto;padding:20px;border-radius:8px}
        h2{text-align:center;color:#800000}
        h3{color:#800000;margin-top:0}
        label{font-weight:bold}
        input,select,textarea{
            width:100%;padding:6px;margin:5px 0 12px;
            border:1px solid #ccc;border-radius:4px
        }
        button{background:#800000;color:white;padding:8px 18px;border:none;border-radius:5px}
        .back{background:#007bff;padding:8px 18px;color:white;text-decoration:none;border-radius:5px}
        .section{
            background:#fdf4ef;padding:15px;margin-bottom:15px;
            border-radius:6px;border-left:5px solid #800000
        }
        .success{
            color:green;
            text-align:center;
            margin-bottom:15px;
            font-weight:bold;
            padding:8px;
            border:1px solid green;
            border-radius:5px;
            background:#e6ffe6;
        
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

    </style>
</head>
<body>

<h2>Edit Data Pasien</h2>

@if(session('success'))
<p class="success">{{ session('success') }}</p>
@endif

@if ($errors->any())
<div style="color:red">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form id="formUpdate" action="{{ route('pasien.update', $pasien->no_rkm_medis) }}" method="POST">
    @csrf
    @method('PUT')

<!-- ================= DATA PASIEN ================= -->
<div class="section">
<h3>Data Pasien</h3>

<label>No RM</label>
<input type="text" name="no_rkm_medis" value="{{ $pasien->no_rkm_medis }}" readonly>

<label>Nama Pasien</label>
<input type="text" name="nm_pasien" value="{{ $pasien->nm_pasien }}" required>

<label>No KTP</label>
<input type="text" name="no_ktp" value="{{ $pasien->no_ktp }}">

<label>Jenis Kelamin</label>
<select name="jk">
<option value="">- Pilih -</option>
<option value="L" {{ $pasien->jk=='L'?'selected':'' }}>Laki-laki</option>
<option value="P" {{ $pasien->jk=='P'?'selected':'' }}>Perempuan</option>
</select>

<label>Tempat Lahir</label>
<input type="text" name="tmp_lahir" value="{{ $pasien->tmp_lahir }}">

<label>Tanggal Lahir</label>
<input type="date" name="tgl_lahir" value="{{ $pasien->tgl_lahir }}">

<label>Nama Ibu</label>
<input type="text" name="nm_ibu" value="{{ $pasien->nm_ibu }}">

<label>Alamat</label>
<textarea name="alamat">{{ $pasien->alamat }}</textarea>

<label>Golongan Darah</label>
<input type="text" name="gol_darah" value="{{ $pasien->gol_darah }}">

<label>Pekerjaan</label>
<input type="text" name="pekerjaan" value="{{ $pasien->pekerjaan }}">

<label>Status Nikah</label>
<input type="text" name="stts_nikah" value="{{ $pasien->stts_nikah }}">

<label>Agama</label>
<input type="text" name="agama" value="{{ $pasien->agama }}">

<label>No Telp</label>
<input type="text" name="no_tlp" value="{{ $pasien->no_tlp }}">

<label>Pendidikan</label>
<input type="text" name="pnd" value="{{ $pasien->pnd }}">

<label>Email</label>
<input type="email" name="email" value="{{ $pasien->email }}">
</div>

<!-- ================= DATA KELUARGA / PJ ================= -->
<div class="section">
<h3>Data Keluarga / Alamat PJ</h3>

<label>Nama Keluarga</label>
<input type="text" name="namakeluarga" value="{{ $pasien->namakeluarga }}">

<label>Hubungan Keluarga</label>
<select name="keluarga" required>
    <option value="">-- Pilih --</option>
    <option value="SUAMI" {{ $pasien->keluarga=='SUAMI'?'selected':'' }}>SUAMI</option>
    <option value="ISTRI" {{ $pasien->keluarga=='ISTRI'?'selected':'' }}>ISTRI</option>
    <option value="ANAK" {{ $pasien->keluarga=='ANAK'?'selected':'' }}>ANAK</option>
</select>

<label>Kelurahan PJ</label>
<select name="kelurahanpj">
<option value="">-- Pilih Kelurahan --</option>
@foreach($kel as $k)
<option value="{{ $k->kd_kel }}" {{ $pasien->kelurahanpj==$k->kd_kel?'selected':'' }}>
{{ $k->nm_kel }}
</option>
@endforeach
</select>

<label>Kecamatan PJ</label>
<select name="kecamatanpj">
<option value="">-- Pilih Kecamatan --</option>
@foreach($kec as $c)
<option value="{{ $c->kd_kec }}" {{ $pasien->kecamatanpj==$c->kd_kec?'selected':'' }}>
{{ $c->nm_kec }}
</option>
@endforeach
</select>

<label>Kabupaten PJ</label>
<select name="kabupatenpj">
<option value="">-- Pilih Kabupaten --</option>
@foreach($kab as $kb)
<option value="{{ $kb->kd_kab }}" {{ $pasien->kabupatenpj==$kb->kd_kab?'selected':'' }}>
{{ $kb->nm_kab }}
</option>
@endforeach
</select>

<label>Propinsi PJ</label>
<select name="propinsipj">
<option value="">-- Pilih Propinsi --</option>
@foreach($prop as $pr)
<option value="{{ $pr->kd_prop }}" {{ $pasien->propinsipj==$pr->kd_prop?'selected':'' }}>
{{ $pr->nm_prop }}
</option>
@endforeach
</select>

<label>Penjamin Pasien</label>
<select name="kd_pj">
<option value="">-- Pilih Penjamin --</option>
@foreach($pj as $p)
<option value="{{ $p->kd_pj }}" {{ $pasien->kd_pj==$p->kd_pj?'selected':'' }}>
{{ $p->png_jawab }}
</option>
@endforeach
</select>

<label>No Peserta</label>
<input type="text" name="no_peserta" value="{{ $pasien->no_peserta }}">

<label>Pekerjaan PJ</label>
<input type="text" name="pekerjaanpj" value="{{ $pasien->pekerjaanpj }}">

<label>Alamat PJ</label>
<input type="text" name="alamatpj" value="{{ $pasien->alamatpj }}">

<label>Perusahaan</label>
<select name="perusahaan_pasien">
<option value="">-- Pilih Perusahaan --</option>
@foreach($per as $pp)
<option value="{{ $pp->kode_perusahaan }}" {{ $pasien->perusahaan_pasien==$pp->kode_perusahaan?'selected':'' }}>
{{ $pp->nama_perusahaan }}
</option>
@endforeach
</select>
</div>

<!-- ================= SUKU & BAHASA ================= -->
<div class="section">
<h3>Suku & Bahasa</h3>

<label>Suku Bangsa</label>
<select name="suku_bangsa" required>
<option value="">-- Pilih --</option>
@foreach($suku as $s)
<option value="{{ $s->id }}" {{ $pasien->suku_bangsa==$s->id?'selected':'' }}>
{{ $s->nama_suku_bangsa }}
</option>
@endforeach
</select>

<label>Bahasa</label>
<select name="bahasa_pasien" required>
<option value="">-- Pilih --</option>
@foreach($bahasa as $b)
<option value="{{ $b->id }}" {{ $pasien->bahasa_pasien==$b->id?'selected':'' }}>
{{ $b->nama_bahasa }}
</option>
@endforeach
</select>
</div>

<!-- ================= WILAYAH PASIEN ================= -->
<div class="section">
<h3>Wilayah Pasien</h3>

<label>Kelurahan</label>
<select name="kd_kel">
<option value="">-- Pilih --</option>
@foreach($kel as $k)
<option value="{{ $k->kd_kel }}" {{ $pasien->kd_kel==$k->kd_kel?'selected':'' }}>
{{ $k->nm_kel }}
</option>
@endforeach
</select>

<label>Kecamatan</label>
<select name="kd_kec">
<option value="">-- Pilih --</option>
@foreach($kec as $c)
<option value="{{ $c->kd_kec }}" {{ $pasien->kd_kec==$c->kd_kec?'selected':'' }}>
{{ $c->nm_kec }}
</option>
@endforeach
</select>

<label>Kabupaten</label>
<select name="kd_kab">
<option value="">-- Pilih --</option>
@foreach($kab as $kb)
<option value="{{ $kb->kd_kab }}" {{ $pasien->kd_kab==$kb->kd_kab?'selected':'' }}>
{{ $kb->nm_kab }}
</option>
@endforeach
</select>

<label>Provinsi</label>
<select name="kd_prop">
<option value="">-- Pilih --</option>
@foreach($prop as $pr)
<option value="{{ $pr->kd_prop }}" {{ $pasien->kd_prop==$pr->kd_prop?'selected':'' }}>
{{ $pr->nm_prop }}
</option>
@endforeach
</select>
</div>

<!-- ================= CACAT FISIK ================= -->
<div class="section">
<h3>Lainnya</h3>

<label>Cacat Fisik</label>
<select name="cacat_fisik">
<option value="">-- Pilih --</option>
@foreach($cacat as $cf)
<option value="{{ $cf->id }}" {{ $pasien->cacat_fisik==$cf->id?'selected':'' }}>
{{ $cf->nama_cacat }}
</option>
@endforeach
</select>
</div>

<center>
<button type="button" onclick="showUpdateModal()">Update</button>
<a href="{{ url('/pasien') }}" class="back">Kembali</a>
</center>

</form>
<div id="modalUpdate" class="modal">
    <div class="modal-content">
        <h3>Yakin mau update data ini?</h3>
        <div style="margin-top:15px; display:flex; gap:10px; justify-content:center;">
            <button onclick="closeUpdateModal()">Batal</button>
            <button onclick="submitForm()">Update</button>
        </div>
    </div>
</div>

<script>
function showUpdateModal(){
    document.getElementById('modalUpdate').style.display = 'flex';
}

function closeUpdateModal(){
    document.getElementById('modalUpdate').style.display = 'none';
}

function submitForm(){
    document.getElementById('formUpdate').submit();
}
</script>


</body>
</html>
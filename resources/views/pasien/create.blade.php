<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pasien</title>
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
    </style>
</head>

<body>

<h2>Tambah Data Pasien</h2>

<form action="{{ url('/pasien') }}" method="POST">
@csrf

<!-- ================= DATA PASIEN ================= -->
<div class="section">
<h3>Data Pasien</h3>

<label>No RM</label>
<input type="text" name="no_rkm_medis" value="{{ $no_rm }}" readonly>

<label>Nama Pasien</label>
<input type="text" name="nm_pasien" required>

<label>No KTP</label>
<input type="text" name="no_ktp">

<label>Jenis Kelamin</label>
<select name="jk">
    <option value="">- Pilih -</option>
    <option value="L">Laki-laki</option>
    <option value="P">Perempuan</option>
</select>

<label>Tempat Lahir</label>
<input type="text" name="tmp_lahir">

<label>Tanggal Lahir</label>
<input type="date" name="tgl_lahir">

<label>Nama Ibu</label>
<input type="text" name="nm_ibu">

<label>Alamat</label>
<textarea name="alamat"></textarea>

<label>Golongan Darah</label>
<input type="text" name="gol_darah">

<label>Pekerjaan</label>
<input type="text" name="pekerjaan">

<label>Status Nikah</label>
<input type="text" name="stts_nikah">

<label>Agama</label>
<input type="text" name="agama">

<label>No Telp</label>
<input type="text" name="no_tlp">

<label>Pendidikan</label>
<input type="text" name="pnd">

<label>Email</label>
<input type="email" name="email">
</div>

<!-- ================= DATA KELUARGA / ALAMAT PJ ================= -->
<div class="section">
<h3>Data Keluarga / Alamat PJ</h3>

<label>Nama Keluarga</label>
<input type="text" name="namakeluarga">

<label>Hubungan Keluarga</label>
<select name="keluarga" required>
    <option value="">-- Pilih --</option>
    <option value="SUAMI">SUAMI</option>
    <option value="ISTRI">ISTRI</option>
    <option value="ANAK">ANAK</option>
</select>

<label>Kelurahan PJ</label>
<select name="kelurahanpj">
    <option value="">-- Pilih Kelurahan --</option>
    @foreach($kel as $k)
        <option value="{{ $k->kd_kel }}">{{ $k->nm_kel }}</option>
    @endforeach
</select>

<label>Kecamatan PJ</label>
<select name="kecamatanpj">
    <option value="">-- Pilih Kecamatan --</option>
    @foreach($kec as $c)
        <option value="{{ $c->kd_kec }}">{{ $c->nm_kec }}</option>
    @endforeach
</select>

<label>Kabupaten PJ</label>
<select name="kabupatenpj">
    <option value="">-- Pilih Kabupaten --</option>
    @foreach($kab as $kb)
        <option value="{{ $kb->kd_kab }}">{{ $kb->nm_kab }}</option>
    @endforeach
</select>

<label>Propinsi PJ</label>
<select name="propinsipj">
    <option value="">-- Pilih Propinsi --</option>
    @foreach($prop as $pr)
        <option value="{{ $pr->kd_prop }}">{{ $pr->nm_prop }}</option>
    @endforeach
</select>

<label>Penjamin Pasien</label>
<select name="kd_pj">
    <option value="">-- Pilih Penjamin --</option>
    @foreach($pj as $p)
        <option value="{{ $p->kd_pj }}">{{ $p->png_jawab }}</option>
    @endforeach
</select>

<label>No Peserta</label>
<input type="text" name="no_peserta">

<label>Pekerjaan PJ</label>
<input type="text" name="pekerjaanpj">

<label>Alamat PJ</label>
<input type="text" name="alamatpj">

<label>Perusahaan</label>
<select name="perusahaan_pasien">
    <option value="">-- Pilih Perusahaan --</option>
    @foreach($per as $pp)
        <option value="{{ $pp->kode_perusahaan }}">{{ $pp->nama_perusahaan }}</option>
    @endforeach
</select>
</div>

<!-- ================= SUKU & BAHASA ================= -->
<div class="section">
<h3>Suku & Bahasa</h3>

<label>Suku Bangsa</label>
<select name="suku_bangsa" required>
<option value="">-- Pilih Suku --</option>
@foreach($suku as $s)
<option value="{{ $s->id }}">{{ $s->nama_suku_bangsa }}</option>
@endforeach
</select>

<label>Bahasa</label>
<select name="bahasa_pasien" required>
<option value="">-- Pilih Bahasa --</option>
@foreach($bahasa as $b)
<option value="{{ $b->id }}">{{ $b->nama_bahasa }}</option>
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
<option value="{{ $k->kd_kel }}">{{ $k->nm_kel }}</option>
@endforeach
</select>

<label>Kecamatan</label>
<select name="kd_kec">
<option value="">-- Pilih --</option>
@foreach($kec as $c)
<option value="{{ $c->kd_kec }}">{{ $c->nm_kec }}</option>
@endforeach
</select>

<label>Kabupaten</label>
<select name="kd_kab">
<option value="">-- Pilih --</option>
@foreach($kab as $kb)
<option value="{{ $kb->kd_kab }}">{{ $kb->nm_kab }}</option>
@endforeach
</select>

<label>Provinsi</label>
<select name="kd_prop">
<option value="">-- Pilih --</option>
@foreach($prop as $pr)
<option value="{{ $pr->kd_prop }}">{{ $pr->nm_prop }}</option>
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
<option value="{{ $cf->id }}">{{ $cf->nama_cacat }}</option>
@endforeach
</select>
</div>

<center>
<button type="submit">Simpan</button>
<a href="#" class="back">Kembali</a>
</center>

</form>

</body>
</html>
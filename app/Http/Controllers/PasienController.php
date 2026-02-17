<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $query = Pasien::query()
            ->leftJoin('kelurahan', 'pasien.kd_kel', '=', 'kelurahan.kd_kel')
            ->leftJoin('kecamatan', 'pasien.kd_kec', '=', 'kecamatan.kd_kec')
            ->leftJoin('kabupaten', 'pasien.kd_kab', '=', 'kabupaten.kd_kab')
            ->leftJoin('propinsi', 'pasien.kd_prop', '=', 'propinsi.kd_prop')
            ->select(
                'pasien.*',
                'kelurahan.nm_kel as nama_kelurahan',
                'kecamatan.nm_kec as nama_kecamatan',
                'kabupaten.nm_kab as nama_kabupaten',
                'propinsi.nm_prop as nama_propinsi'
            );

        if($request->filled('search')){
        $query->where(function($q) use ($request){
            $q->where('pasien.nm_pasien','like','%'.$request->search.'%')
              ->orWhere('pasien.no_rkm_medis','like','%'.$request->search.'%');
        });
    }

        $pasien = $query->get();

        return view('pasien.index', compact('pasien'));
    }


    public function create()
    {
        $maxRM = Pasien::max('no_rkm_medis');
        $no_rm = $maxRM ? str_pad($maxRM + 1, 6, "0", STR_PAD_LEFT) : "000001";

        
        $pj     = DB::table('penjab')->get();
        $kel    = DB::table('kelurahan')->get();
        $kec    = DB::table('kecamatan')->get();
        $kab    = DB::table('kabupaten')->get();
        $prop   = DB::table('propinsi')->get();
        $per    = DB::table('perusahaan_pasien')->get();
        $suku   = DB::table('suku_bangsa')->get();
        $bahasa = DB::table('bahasa_pasien')->get();
        $cacat  = DB::table('cacat_fisik')->get();

        return view('pasien.create', compact(
            'no_rm','pj','kel','kec','kab','prop','per','suku','bahasa','cacat'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_rkm_medis' => 'required',
            'nm_pasien' => 'required',
            'kd_pj' => 'required',
            'kd_kel' => 'required',
            'kd_kec' => 'required',
            'kd_kab' => 'required',
            'kd_prop' => 'required',
            'perusahaan_pasien' => 'required',
            'cacat_fisik' => 'required'
        ]);


        $request->validate([
            'no_rkm_medis' => 'required',
            'nm_pasien' => 'required',
            'kd_pj' => 'required',
            'kd_kel' => 'required',
            'kd_kec' => 'required',
            'kd_kab' => 'required',
            'kd_prop' => 'required',
            'perusahaan_pasien' => 'required',
            'cacat_fisik' => 'required'
        ]);

        $umur = $request->tgl_lahir ? Carbon::parse($request->tgl_lahir)->age . ' Th' : null;

        $suku   = $request->suku_bangsa ?? DB::table('suku_bangsa')->value('id');
        $bahasa = $request->bahasa_pasien ?? DB::table('bahasa_pasien')->value('id');


        $keluarga = strtoupper($request->keluarga);
        if(!in_array($keluarga, ['SUAMI','ISTRI','ANAK'])){
            $keluarga = 'ANAK';
        }
        Pasien::create([
            'no_rkm_medis'    => $request->no_rkm_medis,
            'nm_pasien'       => $request->nm_pasien,
            'no_ktp'          => $request->no_ktp,
            'jk'              => $request->jk,
            'tmp_lahir'       => $request->tmp_lahir,
            'tgl_lahir'       => $request->tgl_lahir,
            'nm_ibu'          => $request->nm_ibu,
            'alamat'          => $request->alamat,
            'gol_darah'       => $request->gol_darah,
            'pekerjaan'       => $request->pekerjaan,
            'stts_nikah'      => $request->stts_nikah,
            'agama'           => $request->agama,
            'no_tlp'          => $request->no_tlp,
            'pnd'             => $request->pnd,
            'email'           => $request->email,
            'keluarga'        => $request->keluarga,
            'namakeluarga'    => $request->namakeluarga,
            'kd_pj'           => $request->kd_pj,
            'no_peserta'      => $request->no_peserta,
            'pekerjaanpj'     => $request->pekerjaanpj,
            'alamatpj'        => $request->alamatpj,
            'kelurahanpj'     => $request->kelurahanpj,
            'kecamatanpj'     => $request->kecamatanpj,
            'kabupatenpj'     => $request->kabupatenpj,
            'kd_kel'          => $request->kd_kel,
            'kd_kec'          => $request->kd_kec,
            'kd_kab'          => $request->kd_kab,
            'kd_prop'         => $request->kd_prop,
            'perusahaan_pasien'=> $request->perusahaan_pasien,
            'suku_bangsa'     => $suku,
            'bahasa_pasien'   => $bahasa,
            'cacat_fisik'     => $request->cacat_fisik,
            'tgl_daftar'      => now(),
            'umur'            => $umur,
            'nip'             => $request->nip ? $request->nip : '-',
            'propinsipj'      => $request->propinsipj
        ]);

        return redirect()->route('pasien.index')->with('success','Data pasien berhasil disimpan!');
    }

    // ================= EDIT (Form Edit Pasien) =================
    public function edit($id)
    {
        $pasien = Pasien::findOrFail($id);

        $pj     = DB::table('penjab')->get();
        $kel    = DB::table('kelurahan')->get();
        $kec    = DB::table('kecamatan')->get();
        $kab    = DB::table('kabupaten')->get();
        $prop   = DB::table('propinsi')->get();
        $per    = DB::table('perusahaan_pasien')->get();
        $suku   = DB::table('suku_bangsa')->get();
        $bahasa = DB::table('bahasa_pasien')->get();
        $cacat  = DB::table('cacat_fisik')->get();

        return view('pasien.edit', compact(
            'pasien','pj','kel','kec','kab','prop','per','suku','bahasa','cacat'
        ));
    }

    // ================= UPDATE (Update Data Pasien) =================
    public function update(Request $request, $id)
    {

        $request->validate([
            'nm_pasien'=>'required',
            'kd_pj'=>'required',
            'kd_kel'=>'required',
            'kd_kec'=>'required',
            'kd_kab'=>'required',
            'kd_prop'=>'required',
            'perusahaan_pasien'=>'required',
            'cacat_fisik'=>'required'
        ]);

        $pasien = Pasien::findOrFail($id);


        $keluarga = strtoupper($request->keluarga);
        if(!in_array($keluarga, ['SUAMI','ISTRI','ANAK'])){
            $keluarga = 'ANAK';
        }

        $pasien->update([
            'nm_pasien'=>$request->nm_pasien,
            'no_ktp'=>$request->no_ktp,
            'jk'=>$request->jk,
            'tmp_lahir'=>$request->tmp_lahir,
            'tgl_lahir'=>$request->tgl_lahir,
            'nm_ibu'=>$request->nm_ibu,
            'alamat'=>$request->alamat,
            'gol_darah'=>$request->gol_darah,
            'pekerjaan'=>$request->pekerjaan,
            'stts_nikah'=>$request->stts_nikah,
            'agama'=>$request->agama,
            'no_tlp'=>$request->no_tlp,
            'pnd'=>$request->pnd,
            'email'=>$request->email,
            'keluarga'=>$request->keluarga,
            'namakeluarga'=>$request->namakeluarga,
            'kd_pj'=>$request->kd_pj,
            'no_peserta'=>$request->no_peserta,
            'pekerjaanpj'=>$request->pekerjaanpj,
            'alamatpj'=>$request->alamatpj,
            'kelurahanpj'=>$request->kelurahanpj,
            'kecamatanpj'=>$request->kecamatanpj,
            'kabupatenpj'=>$request->kabupatenpj,
            'kd_kel'=>$request->kd_kel,
            'kd_kec'=>$request->kd_kec,
            'kd_kab'=>$request->kd_kab,
            'kd_prop'=>$request->kd_prop,
            'perusahaan_pasien'=>$request->perusahaan_pasien,
            'suku_bangsa'=>$request->suku_bangsa,
            'bahasa_pasien'=>$request->bahasa_pasien,
            'cacat_fisik'=>$request->cacat_fisik,
            'nip'=> $request->nip ? $request->nip : '-',
            'propinsipj'=>$request->propinsipj,
            'umur'=>$request->tgl_lahir ? Carbon::parse($request->tgl_lahir)->age . ' Th' : null
        ]);

        return redirect()->route('pasien.index')->with('success','Data pasien berhasil diupdate!');
    }

    // ================= (Hapus Pasien) =================
    public function destroy($id)
    {
        \DB::table('reg_periksa')->where('no_rkm_medis', $id)->delete();

        $pasien = Pasien::findOrFail($id);
        $pasien->delete();

        return redirect()->route('pasien.index')->with('success','Data pasien berhasil dihapus!');
    }
}
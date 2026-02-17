<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    
    public function showLogin()
    {
        return view('login'); 
    }

    // Proses login
    public function login(Request $request)
    {
        $nik = trim($request->nik);
        $password = trim($request->password);

        $pegawai = \App\Models\Pegawai::where('nik', $nik)->first();

        if (!$pegawai) {
            return back()->with('error', 'NIK tidak ditemukan!');
        }

        if ($pegawai->no_ktp != $password) {
            return back()->with('error', 'Password salah!');
        }
        $jabatan = $pegawai->jbtn ?? 'PEGAWAI';

    
        $jabatan = trim(preg_replace('/\s+/', ' ', $jabatan));

        session([
            'login' => true,
            'pegawai_id' => $pegawai->id,
            'pegawai_nama' => $pegawai->nama,
            'pegawai_jabatan' => $jabatan
        ]);

        return redirect()->route('welcome');
    }

    // Logout
    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}
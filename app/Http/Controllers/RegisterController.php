<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RegisterController extends Controller
{
    public function index()
    {   $params = [];
        $link = 'puskesmas/getall';
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env("base_url") . $link, $params);
        
        $data['pkm'] = [];
        
        if (!empty($response->json())) {
            $data['pkm'] = $response->json();
        }
        
        return view('register.index', $data);
        
    }

    public function submitPasien(Request $request)
{
    // Ambil data dari form input
    $email = $request->input('email');
    $pkm = $request->input('pkm');
    $noktp = $request->input('noktp', '-');
    $nokk = $request->input('nokk', '-');
    $nama_lengkap = $request->input('nama_lengkap', '-');
    $nohp = $request->input('nohp', '-');
    $jenis_kelamin = $request->input('jenis_kelamin', '-');
    $tempat_lahir = $request->input('tempat_lahir', '-');
    $tgl_lahir = $request->input('tgl_lahir', '2000-01-01');
    $password = $request->input('password', $nohp);
    $ulang_password = $request->input('ulang_password', $nohp);

    // Cek apakah email sudah terpakai
    $link = 'patientaccount/checkduplicateemail?email=' . $email;
    $response = Http::withHeaders([
        'Authorization' => session('token')
    ])->get(env('base_url') . $link);

    if ($response->body() == 'true') {
        return response()->json(['message' => 'Email sudah terpakai']);
    }

    // Validasi input
    if (empty($pkm)) {
        return response()->json(['message' => 'Pilih puskesmas tujuan']);
    }
    if ($password !== $ulang_password) {
        return response()->json(['message' => 'Password dan ulang password tidak sama']);
    }
    if (substr($nohp, 0, 2) !== '08') {
        return response()->json(['message' => 'No handphone tidak dimulai dari 08']);
    }

    // Data untuk dikirim ke API
    $params = [
        "puskesmasId" => $pkm,
        "role" => "PASIEN",
        "password" => $password,
        "ktp" => $noktp,
        "kk" => $nokk,
        "email" => $email,
        "fullName" => $nama_lengkap,
        "phone" => $nohp,
        "birthPlace" => $tempat_lahir,
        "birthDate" => $tgl_lahir
    ];

    // Kirim data ke API
    $link = 'patientaccount/create';
    $response = Http::withHeaders([
        'Authorization' => session('token')
    ])->post(env('base_url') . $link, $params);

    // Cek status response API
    if ($response->status() == 400) {
        // Simpan log jika gagal
        $this->createLog('gagal', $pkm, $nama_lengkap, $email, 'PASIEN');
        return response()->json(['message' => 'Registrasi gagal, email sudah terpakai']);
    } elseif ($response->status() == 200) {
        // Simpan log jika sukses
        $this->createLog('sukses', $pkm, $nama_lengkap, $email, 'PASIEN');
        return response()->json(['message' => '1']);
    } else {
        return response()->json(['message' => 'Server error']);
    }
}

private function createLog($status, $pkm, $nama_lengkap, $email, $role)
{
    $freetext = json_encode([
        'act' => 'registrasi user baru modul pasien',
        'status' => $status,
        'puskesmasid' => $pkm,
        'fullName' => $nama_lengkap,
        'email' => $email,
        'role' => $role
    ]);

    $params = [
        'puskesmasId' => $pkm,
        'description' => 'REGISTRASI USER BARU MODUL PASIEN',
        'freeText' => $freetext,
        'loggerDatetime' => now()->toDateTimeString()
    ];

    // Kirim log ke API
    $link = 'logger/create';
    Http::withHeaders([
        'Authorization' => session('token')
    ])->post(env('base_url') . $link, $params);
}

}

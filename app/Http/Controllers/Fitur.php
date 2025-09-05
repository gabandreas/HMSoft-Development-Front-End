<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Fitur extends Controller
{
    public function faskes(Request $request)
    {
        $data = [
            'fullname' => $request->input('fullname'),
            'paket' => $request->input('jenispaket'),
            'puskesmasid' => $request->input('puskesmasId'),
            'puskesmasname' => $request->input('puskesmasname'),
            'username' => $request->input('username'),
            'emailuser' => $request->input('emailuser'),
            'potition' => $request->input('potition'),
            'page' => 'mod_faskes',
            'title' => 'HMSoft - Modul Faskes'
        ];
    
        return view('adm-faskes.index', $data);
    }

    public function pendaftaran(Request $request)
    {
        $data = [
            'fullname' => $request->input('fullname'),
            'paket' => $request->input('jenispaket'),
            'puskesmasid' => $request->input('puskesmasId'),
            'puskesmasname' => $request->input('puskesmasname'),
            'username' => $request->input('username'),
            'emailuser' => $request->input('emailuser'),
            'potition' => $request->input('potition'),
            'page' => 'mod_pendaftaran',
            'title' => 'HMSoft - Modul Pendaftaran'
        ];
    
        return view('register.index', $data);
    }
    
    public function lab(Request $request)
    {
        $data = [
            'fullname' => $request->input('fullname'),
            'paket' => $request->input('jenispaket'),
            'puskesmasid' => $request->input('puskesmasId'),
            'puskesmasname' => $request->input('puskesmasname'),
            'username' => $request->input('username'),
            'emailuser' => $request->input('emailuser'),
            'potition' => $request->input('potition'),
            'page' => 'mod_lab',
            'title' => 'HMSoft - Modul Laboratorium'
        ];
    
        return view('register.index', $data);
    }

    public function dokter(Request $request)
    {
        $data = [
            'fullname' => $request->input('fullname'),
            'paket' => $request->input('jenispaket'),
            'puskesmasid' => $request->input('puskesmasId'),
            'puskesmasname' => $request->input('puskesmasname'),
            'username' => $request->input('username'),
            'emailuser' => $request->input('emailuser'),
            'potition' => $request->input('potition'),
            'page' => 'mod_dokter',
            'title' => 'HMSoft - Modul Dokter'
        ];
    
        return view('register.index', $data);
    }

    public function farmasi(Request $request)
    {
        $data = [
            'fullname' => $request->input('fullname'),
            'paket' => $request->input('jenispaket'),
            'puskesmasid' => $request->input('puskesmasId'),
            'puskesmasname' => $request->input('puskesmasname'),
            'username' => $request->input('username'),
            'emailuser' => $request->input('emailuser'),
            'potition' => $request->input('potition'),
            'page' => 'mod_farmasi',
            'title' => 'HMSoft - Modul Farmasi'
        ];
    
        return view('register.index', $data);
    }


    public function kasir(Request $request)
    {
        $data = [
            'fullname' => $request->input('fullname'),
            'paket' => $request->input('jenispaket'),
            'puskesmasid' => $request->input('puskesmasId'),
            'puskesmasname' => $request->input('puskesmasname'),
            'username' => $request->input('username'),
            'emailuser' => $request->input('emailuser'),
            'potition' => $request->input('potition'),
            'page' => 'mod_kasir',
            'title' => 'HMSoft - Modul Kasir'
        ];
    
        return view('register.index', $data);
    }


}

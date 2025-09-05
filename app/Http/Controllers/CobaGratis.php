<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CobaGratis extends Controller
{
    public function index()
    {
        $data = [
            'page'          => 'registrasi',
            'title'         => 'HMSoft - User Management'
        ];

        return view('coba_gratis', compact('data'));
    }

    public function submit_regist(Request $request)
    {
        $data = [
            'namadepan'      =>$request->input('namadepan'),
            'namablkng'      =>$request->input('namablkng'),
            'email'          =>$request->input('email'),
            'nohp'           =>$request->input('nohp'),
            'prov'           =>$request->input('prov'),
            'kotkab'         =>$request->input('kotkab'),
            'namafaskes'     =>$request->input('namafaskes'),
            'fasilitas'      =>$request->input('fasilitas'),
            'password'       =>$request->input('password'),
            'fullname'       =>$request->input('namadepan') . ' ' . $request->input('namablkng')
            
        ];
        
         $url = 'usersubs/create';
         $response = Http::post($url,$data);
            

         if ($response->successful()) {
            return response()->json(['message' => 'success']);
        } else {
            $message = $response->json('messages.0') ?? 'Gagal menambahkan data';
            return response()->json(['message' => $message]);
        }
    }
}

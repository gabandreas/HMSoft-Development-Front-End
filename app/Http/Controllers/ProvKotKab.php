<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProvKotKab extends Controller
{
    public function province()
    {
        $data = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env("base_url") . 'province' );
        $province = $data->json();
            // dd($province);

        return view('general-setting.index', compact( 'province'));
    }

    public function get_kotkab(Request $request)
    {
        $idprov = $request->input('idprov');

        if (!empty($idprov)) {
            $link = env("base_url")."city/provinceid=". $idprov;
            $response = Http::withHeaders(['Authorization' => session('token')])->post($link);
            $result = $response->json();  
            return $result;
        
        } else {
            return "ID Provinsi tidak ditemukan";
        }
    }

    public function getkecamatan(Request $request)
    {
        $idkotkab = $request->input('idkotkab');

        if (!empty($idkotkab)) {
            $link = env("base_url")."subdistrict/cityid=". $idkotkab;
            $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
            // $result = $response->json();  
            return $response;
            // dd($response);
        
        } else {
            return "ID kecamatan tidak ditemukan";
        }
    }

    public function getkel(Request $request)
    {
        $idkec = $request->input('idkec');

        if (!empty($idkec)) {
            $link = env("base_url")."village/subdistrictid=". $idkec;
            $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
            // $result = $response->json();  
            return $response;
            // dd($response);
        
        } else {
            return "ID kelurahan tidak ditemukan";
        }
    }
}

<?php

namespace App\Http\Controllers\farmasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SatuanObat extends Controller
{
    public function index(){
        $url = env("base_url") . "dimension/getall?puskesmasId=".session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $result['all'] = $result;

        return view('farmasi/satuan_obat',compact('result'));
    }
    
    
    public function bentuk_obat(){
        $url = env("base_url") . "dimensionbentuk/getall?puskesmasId=".session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $result['all'] = $result;
        // dd($result);

        return view('farmasi/bentuk_obat',compact('result'));
    }

}

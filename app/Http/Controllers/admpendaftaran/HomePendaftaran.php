<?php

namespace App\Http\Controllers\admpendaftaran;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HomePendaftaran extends Controller
{
    public function index(Request $request)
    {
        $data= [
            'username' => $request->input('username'),
            'puskesmasname' => $request->input('puskesmasname'),
            'total_notif' => $request->input('total_notif'),
            'show_notif' => $request->input('show_notif'),
            'runtxt' => $request->input('runtxt')
        ];

        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'registrationqueue/currentnumber/puskesmasid=' . session('puskesmasId'));
        $antrian_skrng = $response->json();
        // dd($antrian_skrng);
        
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'registrationqueue/totalqueue/puskesmasid=' . session('puskesmasId'));
        $total_antrian = $response->json();
        // dd($total_antrian);
       
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'examination/countthismonthpatient/puskesmasid=' . session('puskesmasId'));
        $poli = $response->json();

        $namapoli=[];
        $total=[];

        

        if(!empty($poli)){
			foreach ($poli as $val) {
				$namapoli[]=$val['poliName'];
				$total[]=$val['total'];
				
				
			}
		}


        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'registration/weeklyregistration/puskesmasid=' . session('puskesmasId'));
        $regist = $response->json();
        $month_regist = [];
		$week_regist = [];
		$status_regist = [];
		$total_dilayani = 0;
		$total_batal_berobat = 0;
        if(!empty($regist)){
			$a='';
			foreach ($regist as $key => $value) {
				$month_regist[] = $value['month'];
				if ($value['week']!=$a) {
					$week_regist[] = $value['week'];
				}

				if ($value['status']=="Dilayani") {
					$total_dilayani += $value['total'];
				}else{
					$total_batal_berobat += $value['total'];
				}
				$a=$value['week'];
				
			}
		}

        $responses = [
            'antrian_skrng' => $antrian_skrng,
            'total_antrian' => $total_antrian,
            'poli' => $poli,
            'namapoli' => $namapoli,
            'total' => $total,
            'regist' => $regist,
            'month_regist' => $month_regist,
            'week_regist' => $week_regist,
            'status_regist' => $status_regist,
            'total_dilayani' => $total_dilayani,
            'total_batal_berobat' => $total_batal_berobat
            
            ];
            
            return view('adm-pendaftaran.index', compact('data','responses'));
    }

    public function lanjut_antrian()
    {
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . '/registrationqueue/nextnumber' . session('puskesmasId'));
        $result = $response->json();
        // dd($result);
    }
}

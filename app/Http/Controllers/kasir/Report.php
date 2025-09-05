<?php

namespace App\Http\Controllers\kasir;

use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Container\Attributes\Log;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
use App\Services\CollectiveService;


class Report extends Controller
{
    public function index($shiftCashierId , Request $request)
    {
        $url = env("base_url") . "poli/getall?puskesmasId=" . session('puskesmasId');        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $poli = $response->json();
        
        $url = env("base_url") . "doctor/puskesmas=" . session('puskesmasId');        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $dokter = $response->json();
        // dd($dokter);
        
        $url = env("base_url") . "insurance/getbytype?puskesmasid=" . session('puskesmasId').'&insurancetype=';        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $penjamin = $response->json();
        // dd($url);

        $doctor = '';
		$poliname = '';
        $insurance = '';
        $paymentMethodType = '';
        $shiftCashierId = ($request->input("shiftid"));

        if (!empty($request->input("paymentMethodType"))) {
			$paymentMethodType =($request->input("paymentMethodType"));
		}
		if (!empty($request->input("nama_dokter"))) {
			$doctor = ($request->input("nama_dokter"));
		}
		if (!empty($request->input("asuransi"))) {
			$insurance = ($request->input("asuransi"));
		}
		if (!empty($request->input("nama_poli"))) {
			$poliname = ($request->input("nama_poli"));
		}
        // dd($request->all());
        
        
        $puskesmasId = session('puskesmasId');
        $params = [
            "doctorName" => $doctor,
            "poliName" => $poliname,
            "puskesmasId" => $puskesmasId,
            "insuranceName" => $insurance,
            "paymentMethodType" => $paymentMethodType,
            "shiftCashierId" => $shiftCashierId
        ];
        // dd($params);

        $url = env("base_url") . "shift/billreport?page=1&limit=100";        
        $response = Http::withHeaders(['Authorization' => session('token')])->post($url,$params);
        $result = $response->json();
        // dd($result);

        $dataCollection = collect($result); 
        // dd($dataCollection);
        $object = $this->paginate($dataCollection);
        $object->withPath('/report/summary');

        return view('kasir/report',compact('dokter','poli','shiftCashierId','object'));
        
    }

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
    
}

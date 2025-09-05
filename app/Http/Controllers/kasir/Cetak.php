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

class Cetak extends Controller
{
    public function cetak_tebus_luar(Request $request)
    {
        if (!empty($request->input("search"))) {
			$addurl ="search=".str_replace(' ', '_',($request->input("search")));
		}
		// if ($request->input("start")=="0") {
		// 	$start  = 1;
		// }else{
        //     $start = ($request->input("start")) / ($request->input("length")) + 1;
        // }
        $sort  = '0';
		if (!empty($request->input("sort"))) {
			$sort = ($request->input("sort"));
		}

        $url = env("base_url") . "billobatluar/history/puskesmasid=".session('puskesmasId'). '/type=Rawat_Jalan/page=1/limit=100' ;        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $result = $response['content'];
        // dd($result);

        $dataCollection = collect($result); 
        // dd($dataCollection);
        $object = $this->paginate($dataCollection);
        $object->withPath('/kasir/cetak_tebus_luar');

        return view('kasir/cetak_tebus_luar',compact('object'));
		
    }

    public function cetak_tebus_dalam(Request $request)
    {
        if (!empty($request->input("search"))) {
			$addurl ="search=".str_replace(' ', '_',($request->input("search")));
		}
		// if ($request->input("start")=="0") {
		// 	$start  = 1;
		// }else{
        //     $start = ($request->input("start")) / ($request->input("length")) + 1;
        // }
        $sort  = '0';
		if (!empty($request->input("sort"))) {
			$sort = ($request->input("sort"));
		}

        $url = env("base_url") . "billobat/history/puskesmasid=".session('puskesmasId'). '/type=Rawat_Jalan/page=1/limit=100' ;        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $result = $response['content'];
        // dd($result);

        $dataCollection = collect($result); 
        // dd($dataCollection);
        $object = $this->paginate($dataCollection);
        $object->withPath('/kasir/cetak_tebus_dalam');

        return view('kasir/cetak_tebus_dalam',compact('object'));
    }

    public function print_cetak_dalam($poliQueueId, $bill_id, $puskesmasId = null)
    {
        $url = env("base_url") . "bill/poliqueueobat=".$bill_id;        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result1 = $response->json();
        // dd($result1);

        $rajal_obat = $result1;
		if (!empty($result1)) {
			$detail = $result1['detail'];
			if($detail != null){
				foreach ($detail as $key => $detail2) {
					$detail2 = $detail2['detail'];
					foreach($detail2 as $key => $value){
						if($value['tebus_luar'] == 'false'){
							$array['mixture'] = $value['mixture'];
							$array['billName'] = $value['billName'];
							$array['qty'] = $value['qty'];
							$array['dimension_name'] = $value['dimension_name'];
							$array['signa'] = $value['signa'];
							$array['howtouse'] = $value['howtouse'];
							$array['keterangan'] = $value['keterangan'];
							$data['rajal_obat'][] = $array;
						}
					}
				}				
			}			
		}


        $url = env("base_url") . "puskesmas/".session('puskesmasId');        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $profile = $response->json();
        // dd($profile);

        $url = env("base_url") . "poliqueue/getdetail/id=".$poliQueueId;        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result2 = $response->json();
        $nama_pasien = $result2['patientName'];
        $no_rm = $result2['medicalRecord'];
        $nama_dokter = $result2['doctorName'];
        if (!empty($result2['birthDate'])) {
            $birthDate = Carbon::parse($result2['birthDate']);
            $currentDate = Carbon::today();
        
            $age = $birthDate->diff($currentDate);
        
            $umur = "{$age->d} Hari, {$age->m} Bulan, {$age->y} Tahun";
            // dd($umur); 
        } else {
            $umur = '-';
        }
        
        // dd($result2);
        return view('kasir/printresep',compact('result1','profile','nama_pasien','no_rm','nama_dokter','umur','rajal_obat','array','detail2'));
    }

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
}

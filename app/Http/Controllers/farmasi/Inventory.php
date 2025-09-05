<?php

namespace App\Http\Controllers\farmasi;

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

class Inventory extends Controller
{
    public function inventory(Request $request){
        $url = env("base_url") . "dimension/getall/unit?puskesmasId=".session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        // dd($result);
        $data['smallunit'] =[];
        
        $url = env("base_url") . "dimensionbentuk/getall?puskesmasId=".session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $data['bentuk_obat'] = [];
        // dd($result);
        
        $addurl = '';
        $start = 1;
        if (!empty($request->input('search'))) {
            $addurl .= "search=" . str_replace(' ', '_', $request->input('search')) . '/';
        }
        if ($request->input('start') == "0") {
            $start = 1;
        } else {
            $length = $request->input('length');
            if ($length > 0) {
                $start = ($request->input('start') / $length) + 1;
            } else {
                $start = 1;
            }
        }

        $sort = '0';
        if (!empty($request->input('sort'))) {
            $sort = $request->input('sort');
        }
        
        $url = env("base_url") . "medicine/puskesmasid=".session('puskesmasId').'/sort='.$sort.'/page=1/limit=100';
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $result = $response['content'];
        // dd($result);
        

        $dataCollection = collect($result); 
        // dd($dataCollection);
	    $object = $this->paginate($dataCollection);
        $object->withPath('/farmasi/inventory');

        return view('farmasi/inventory',compact('result','data','object'));
    
    }

    public function edit_inventory_obat(Request $request)
    {
        $id_obat = $request->input('id_obat');
        $url = env("base_url") . "medicine/id=".$id_obat;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $obat = $response->json();
        // dd($obat);

        if(isset($response[1])){
			$obat = $response[1];
			$satuan_obat = $obat['amount'];
		}else{
			$satuan_obat = "";
		}

        $url = env("base_url") . "dimension/getall/unit?puskesmasId=".session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        // dd($result);

        return view('farmasi/edit_inventory_obat');
    }

    public function inventory_non_obat(Request $request){
        $url = env("base_url") . "dimension/getsmallestunit?puskesmasId=".session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();

        $addurl = '';
        $start = 1;
        if (!empty($request->input('search'))) {
            $addurl .= "search=" . str_replace(' ', '_', $request->input('search')) . '/';
        }
        if ($request->input('start') == "0") {
            $start = 1;
        } else {
            $length = $request->input('length');
            if ($length > 0) {
                $start = ($request->input('start') / $length) + 1;
            } else {
                $start = 1;
            }
        }

        $sort = '0';
        if (!empty($request->input('sort'))) {
            $sort = $request->input('sort');
        }
        
        $url = env("base_url") . "equipment/puskesmasid=".session('puskesmasId').'/sort='.$sort.'/page=1/limit=100';
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $result = $response['content'];
        // dd($result);

        $dataCollection = collect($result); 
        // dd($dataCollection);
	    $object = $this->paginate($dataCollection);
        $object->withPath('/farmasi/inventory_non_obat');

        return view('farmasi/inventory_non_obat',compact('object'));
    }

    public function konversi_obat(Request $request)
    {
        $addurl = '';
        $start = 1;
        if (!empty($request->input('search'))) {
            $addurl .= "search=" . str_replace(' ', '_', $request->input('search')) . '/';
        }
        if ($request->input('start') == "0") {
            $start = 1;
        } else {
            $length = $request->input('length');
            if ($length > 0) {
                $start = ($request->input('start') / $length) + 1;
            } else {
                $start = 1;
            }
        }

        $sort = '0';
        if (!empty($request->input('sort'))) {
            $sort = $request->input('sort');
        }
        
        $url = env("base_url") . "medicine/puskesmasid=".session('puskesmasId').'/sort='.$sort.'/page=1/limit=100';
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $result = $response['content'];   
        // dd($result);

        $dataCollection = collect($result); 
        // dd($dataCollection);
	    $object = $this->paginate($dataCollection);
        $object->withPath('/farmasi/konversi_obat');

        return view('farmasi/konversi_obat',compact('object'));
    }

    public function menu_konversi($medicine_id)
    {
        $url = env("base_url") . "medicine/id=".$medicine_id;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $medicine_id = $response['id'];
        $medicine_name = !empty($result) ? $result['medicineName'] : "";
        $id_base_uom = !empty($result) ? $result['dimensionId'] : "";
        $base_uom = !empty($result) ? $result['medicineForm'] : "";
        // dd($id_base_uom);
    
        $url = env("base_url") . "dimension/getall?puskesmasId=".session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $dimension = $response->json();
        // dd($result);
        
        $url = env("base_url") . "converstion?medId=".$medicine_id;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $konversi = $response->json();
        $data['konversi'] = !empty($konversi) ? $konversi : "";
        $option_satuan = "";
		if(!empty($konversi)){
			$check_double = [];
			foreach($konversi as $key => $value){
				if(!in_array($value['fromConvName'], $check_double)){
					array_push($check_double, $value['fromConvName']);
					$option_satuan 		.= "<option value='" . $value['fromConv'] . "_" . $value['fromConvName'] . "'>" . $value['fromConvName'] . "</option>";
				}
			}
			$data['ke_satuan']	= $option_satuan;
		}else{
			$data['ke_satuan'] 	= "";
		}
        // dd($result);
   

        return view('farmasi/menu_konversi',compact('result','dimension','data','id_base_uom','base_uom'));
    }

    public function riwayat_obat(Request $request)
    {   
        $addurl = '';
        $url = env("base_url") . "mutation/puskesmasid=".session('puskesmasId').''.$addurl.'/page=1/limit=10';
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();  
        $result = $response['content'];  
        // dd($result);

        $addurl = '';
        $start = 1;
        if (!empty($request->input('search'))) {
            $addurl .= "search=" . str_replace(' ', '_', $request->input('search')) . '/';
        }
        if ($request->input('start') == "0") {
            $start = 1;
        } else {
            $length = $request->input('length');
            if ($length > 0) {
                $start = ($request->input('start') / $length) + 1;
            } else {
                $start = 1;
            }
        }

        $sort = '0';
        if (!empty($request->input('sort'))) {
            $sort = $request->input('sort');
        }
        
        $url = env("base_url") . "mutation/puskesmasid=".session('puskesmasId').'/page=1/limit=100';
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $data = $result['content'];   
        // dd($result);

        $dataCollection = collect($data); 
        // dd($dataCollection);
	    $object = $this->paginate($dataCollection);
        $object->withPath('/farmasi/riwayat_obat');

        
        return view('farmasi/riwayat_obat',compact('result','object'));
    }

    public function history(Request $request)
    {
        //DataTables History
        $addurl = '';
        $start = 1;
        if (!empty($request->input('search'))) {
            $addurl .= "search=" . str_replace(' ', '_', $request->input('search')) . '/';
        }
        if ($request->input('start') == "0") {
            $start = 1;
        } else {
            $length = $request->input('length');
            if ($length > 0) {
                $start = ($request->input('start') / $length) + 1;
            } else {
                $start = 1;
            }
        }

        $sort = '0';
        if (!empty($request->input('sort'))) {
            $sort = $request->input('sort');
        }
        
        $url = env("base_url") . "HistoryCancel/puskesmasId=".session('puskesmasId').'/page=1/limit=100';
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $result = $response['content'];
        // dd($result); 
        
        // $url = env("base_url") . "HistoryCancel/Id=".session('puskesmasId').'/page=1/limit=100';
        // $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        // $result = $response->json();
        // $result = $response['content'];
        // // dd($result); 

        $dataCollection = collect($result); 
        // dd($dataCollection);
	    $object = $this->paginate($dataCollection);
        $object->withPath('/farmasi/riwayat_obat');

        return view('farmasi/history',compact('object'));
    }

    public function show_detail_history($cancelId)
    {
        $url = env("base_url") . "HistoryCancel/Id=".$cancelId.'/page=1/limit=100';
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        if (!isset($result['content'])) {
            $result['content'] = [];
        }
        // dd($result);

        return view('farmasi/popup_detail_history',compact('result'));
    }

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
    
}

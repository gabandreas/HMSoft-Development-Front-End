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

class Resep extends Controller
{
    public function resep_selesai(Request $request)
    {
        $addurl = '';
        $start = 1;

        // Cek apakah ada input 'search' dan 'status'
        $search = $request->input('search');
        $status = $request->input('status');
        $tanggal = $request->input('tanggal');

        // Membuat query string berdasarkan input
        if ($search && $status) {
            $search = str_replace(["'", '"'], '_', $search);
            $search = str_replace(' ', '_', $search);
            $addurl .= "search={$search}/status={$status}/";
        } elseif ($search) {
            $search = str_replace(["'", '"'], '_', $search);
            $search = str_replace(' ', '_', $search);
            $addurl .= "search={$search}/";
        } elseif ($status) {
            $addurl .= "status={$status}/";
        }

        // Cek apakah ada input tanggal
        if ($tanggal) {
            $addurl .= "startdate={$tanggal}/";
        }

        $url = env("base_url") . "pharmacyqueue/history/puskesmasid=".session('puskesmasId').'/type=Rawat_Jalan'.'/page=1/limit=100';
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $rajal = $response->json();
        $rajal = $response['content'];
        // dd($rajal);

        $url = env("base_url") . "billtype/getactivepoli/puskesmasid=".session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        // dd($result);

        $dataCollection = collect($rajal);
        // dd($dataCollection);
	    $object = $this->paginate($rajal);
        $object->withPath('/farmasi/riwayat_rajal');


        return view('farmasi/resep_farmasi_rajal',compact('object','result'));
    }

    public function mutasi_obat(Request $request)
    {   
        $bulan = '01';
        $tahun = date("Y");
        $tipe  = 'All';
        $semua_obat = "";
        $data = [];
        
        $month = $request->input('bulan');
        $year = $request->input('tahun');
        $type = $request->input('tipe');
        $all_med = $request->input('SemuaObat');

        if (!empty($month)) {
            $bulan = $month;
        }
        if (!empty($year)) {
            $tahun = $year;
        }
        if ($type === "All" || $type === null || $type === "") {
            $tipe = ""; 
        } else {
            $tipe = $type;
        }
        if (!empty($all_med)) {
            $semua_obat = $all_med;
        }
        
        // dd($semua_obat);
        if($type === "All"){
            if(empty($semua_obat)){
                // dd("masuk if");
                $url = env("base_url") . "repot/pemakaianobat/puskesmasid=".session('puskesmasId').'/bulan='.$bulan."/tahun=".$tahun.'/page=1/limit=100';
                $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
                $result = $response->json();
                // dd($result);
                $result = $response['content'];
                
                $no     = $request->input('start');
                if(!empty($result)){
                    foreach($result as $key => $value){
                        $array = [];
                        for ($i = 1; $i <= 31; $i++) {
                            $array['tanggal_' . $i . '_Penerimaan'] = "<div style='font-size: 20px;'><b>-</b></div>";
                            $array['tanggal_' . $i . '_Penjualan'] = "<div style='font-size: 20px;'><b>-</b></div>";
                        }
                        $array['no'] = ++$no;
                        $array['nama'] = $value['nama'];
                        foreach ($value['medicineDetail'] as $value2) {
                            $tanggal = (int) $value2['tanggal'];
                            $qty = str_replace("-", "", $value2['qty']);
                            $array['tanggal_' . $tanggal . '_' . $value2['status']] = $qty;
                        }

                        $array['total_Penerimaan'] = str_replace("-", "", $value['totalPenerimaan']);
                        $array['total_Penjualan'] = str_replace("-", "", $value['totalPenjualan']);
                        $data[] = $array;
                        
                        // dd($data);
                    }
                }
            }else{
                $url = env("base_url") . "repot/listobat/puskesmasid=".session('puskesmasId').'/page=1/limit=100';
                $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
                $result2 = $response->json();
                $result2 = $response['content'];
                // dd($result2);
                $url = env("base_url") . "repot/pemakaianobat/puskesmasid=".session('puskesmasId')."/bulan=".$bulan."/tahun=".$tahun;
                $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
                $result3 = $response->json();
                $result3 = $response['content'];

                // dd($result3);
                $no     = $request->input('start');
                if(!empty($result2)&& !empty($result3)){
                    foreach($result2 as $value){
                        $array = [];
                        $array['no'] = $no;
                        $array['nama'] = $value;
                        for ($i = 1; $i <= 31; $i++) {
                            $array['tanggal_' . $i . '_Penerimaan'] = "<div style='font-size: 20px;'><b>-</b></div>";
                            $array['tanggal_' . $i . '_Penjualan']  = "<div style='font-size: 20px;'><b>-</b></div>";
                        }
                        $array['total_Penerimaan'] = "<div style='font-size: 20px;'><b>-</b></div>";
                        $array['total_Penjualan'] = "<div style='font-size: 20px;'><b>-</b></div>";
                        foreach ($result3 as $value2) {
                            if($value == $value2['nama']){
                                foreach($value2['medicineDetail'] as $value3){
                                    $tanggal = (int) $value3['tanggal'];
                                    $qty = str_replace("-", "", $value3['qty']);
                                    $array['tanggal_' . $tanggal . '_' . $value3['status']] = $qty;
                                }
                                $array['total_Penerimaan'] = str_replace("-", "", $value2['totalPenerimaan']);
                                $array['total_Penjualan'] = str_replace("-", "", $value2['totalPenjualan']);
                                // dd($array);
                            }
                        }
                        $data[] = $array;
                        // dd($data);
                    }
                    
                }        
            }
        }else{
            $tipe  = 'Penjualan';
            if(empty($semua_obat)){
                $url = env("base_url") . "repot/pemakaianobat/puskesmasid=".session('puskesmasId').'/status='. $tipe . '/bulan='.$bulan."/tahun=".$tahun.'/page=1/limit=100';
                $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
                $result = $response->json();
                $result = $response['content'];
                // dd($result);
                
                $no     = $request->input('start');
                if(!empty($result)){
                    foreach($result as $key => $value){
                        $array = [];
                        for ($i = 1; $i <= 31; $i++) {
                            $array['tanggal_' . $i . '_Penerimaan'] = "<div style='font-size: 20px;'><b>-</b></div>";
                            $array['tanggal_' . $i . '_Penjualan'] = "<div style='font-size: 20px;'><b>-</b></div>";
                        }
                        $array['no'] = ++$no;
                        $array['nama'] = $value['nama'];
                        foreach ($value['medicineDetail'] as $value2) {
                            $tanggal = (int) $value2['tanggal'];
                            $qty = str_replace("-", "", $value2['qty']);
                            $array['tanggal_' . $tanggal . '_' . $value2['status']] = $qty;
                        }

                        $array['total_Penerimaan'] = str_replace("-", "", $value['totalPenerimaan']);
                        $array['total_Penjualan'] = str_replace("-", "", $value['totalPenjualan']);
                        $data[] = $array;
                        
                        // dd($data);
                    }
                }
            }else{
                $url = env("base_url") . "repot/listobat/puskesmasid=".session('puskesmasId').'/page=1/limit=100';
                $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
                $result2 = $response->json()['content'];
                // dd($result2);
                $url = env("base_url") . "repot/pemakaianobat/puskesmasid=".session('puskesmasId')."/bulan=".$bulan."/tahun=".$tahun;
                $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
                $result3 = $response->json()['content'];
                // dd($result3);
                $no     = $request->input('start');
                if(!empty($result2)&& !empty($result3)){
                    foreach($result2 as $value){
                        $array = [];
                        $array['no'] = $no;
                        $array['nama'] = $value;
                        for ($i = 1; $i <= 31; $i++) {
                            $array['tanggal_' . $i . '_Penerimaan'] = "<div style='font-size: 20px;'><b>-</b></div>";
                            $array['tanggal_' . $i . '_Penjualan']  = "<div style='font-size: 20px;'><b>-</b></div>";
                        }
                        $array['total_Penerimaan'] = "<div style='font-size: 20px;'><b>-</b></div>";
                        $array['total_Penjualan'] = "<div style='font-size: 20px;'><b>-</b></div>";
                        foreach ($result3 as $value2) {
                            if($value == $value2['nama']){
                                foreach($value2['medicineDetail'] as $value3){
                                    $tanggal = (int) $value3['tanggal'];
                                    $qty = str_replace("-", "", $value3['qty']);
                                    $array['tanggal_' . $tanggal . '_' . $value3['status']] = $qty;
                                }
                                $array['total_Penerimaan'] = str_replace("-", "", $value2['totalPenerimaan']);
                                $array['total_Penjualan'] = str_replace("-", "", $value2['totalPenjualan']);
                                // dd($array);
                            }
                        }
                        $data[] = $array;
                        // dd($data);
                    }
                    
                }        
            }
        }    
        $dataCollection = collect($data); 
        // dd($dataCollection);
	    $object = $this->paginate($dataCollection);
        $object->withPath('/farmasi/mutasi_obat');
        
        return view('farmasi/mutasi_obat',compact('object','semua_obat','type'));
    }

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
}

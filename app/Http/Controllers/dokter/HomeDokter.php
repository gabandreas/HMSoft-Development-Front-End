<?php

namespace App\Http\Controllers\dokter;

use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Container\Attributes\Log;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;

class HomeDokter extends Controller
{    
    public function index(Request $request)
    {
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'poliqueuemonthcount/puskesmasid=' . session('puskesmasId'));
        $resultque = $response->json();
        $resultQueEncoded = json_encode($resultque); // Encode kembali menjadi JSON string
        $res = str_replace(['\'', '"', ',', ';', '<', '>', '[', ']'], ' ', $resultQueEncoded);
        $data['queue_bulanini'] = $res;
        // dd($res);
        
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'examination/counttodaypatient/doctorid=' . session('puskesmasId'));
        $resultPasien = $response->json();
        $resultPasienEncoded = json_encode($resultPasien); // Encode kembali menjadi JSON string
        $res = str_replace(['\'', '"', ',', ';', '<', '>', '[', ']'], ' ', $resultPasienEncoded);
        $data['pasien_today'] = $res;
        // dd($res);
        
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'examination/counthistory/doctorid=' . session('puskesmasId'));
        $resultHis = $response->json();
        $resultHisEncoded = json_encode($resultHis); // Encode kembali menjadi JSON string
        $res = str_replace(['\'', '"', ',', ';', '<', '>', '[', ']'], ' ', $resultHisEncoded);
        $data['history_pelayanan'] = $res;
        // dd($res);
        
        //GETPOLIID
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'settingdokter/getbydokterid/dokterid=' . session('id_user'));
        $settingdokter = $response->json();
        // dd($settingdokter);

        if (!empty($settingdokter)) {
            if (!empty($settingdokter[0]['poliId'])) {
                $poliID = $settingdokter[0]['poliId'];
            } else {
                $data['poliID'] = '-';
            }
        
            $data['poliID'] = !empty($poliID) ? $poliID : '-';
        
            $response = Http::withHeaders([
                'Authorization' => session('token')
            ])->get(env('base_url') . 'poli/' . $poliID);


            $data['datapoli'] = $response->json();
        } else {
            $data['settingdokter'] = 'Tolong setting Poli Dokter di Admin Faskes! Get Poli ID gagal!!';
        }

        //GETRAWATINAP
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'inpatient/getall/puskesmasid=' . session('puskesmasId'));
        $result = $response->json();
        // dd($result);

        //GRAFIKBELUMDILAYANI
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'registration/unfinishedpatient/puskesmasid=' . session('puskesmasId'));
        $tidakdilayani = $response->json();
        // dd($tidakdilayani);

        $date = [];
        $status = [];
        $totaltdk = [];
        $namapoli_tdk = [];

        if (!empty($tidakdilayani)) {
            foreach ($tidakdilayani as $value) {
                $date[] = $value['date'];
                $status[] = $value['status'];
                $totaltdk[] = $value['total'];
                $namapoli_tdk[] = $value['nama'];
            }

            $data['tidakdilayanichart'] = $tidakdilayani;
            $data['dg_date'] = json_encode($date);
            $data['dg_status'] = json_encode($status);
            $data['dg_totaltdk'] = json_encode($totaltdk);
            $data['dg_namapoli_tdk'] = json_encode($namapoli_tdk);
            $data['countdata'] = count($tidakdilayani);
        }

        //GRAFIKDILAYANI
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'registration/finishedpatient/puskesmasid=' . session('puskesmasId'));
        $dilayani = $response->json();
        // dd($dilayani);

        $date = [];
        $status = [];
        $totaldilayani = [];
        $namapoli_dilayani = [];

        if (!empty($dilayani)) {
            foreach ($dilayani as $value) {
                $date[] = $value['date'];
                $status[] = $value['status'];
                $totaldilayani[] = $value['total'];
                $namapoli_dilayani[] = $value['nama'];
            }

            // Menyiapkan data untuk dikirim ke view
            $data['dg_date'] = json_encode($date);
            $data['dg_status'] = json_encode($status);
            $data['dg_totaldilayani'] = json_encode($totaldilayani);
            $data['dg_namapoli_dilayani'] = json_encode($namapoli_dilayani);
            $data['countdata'] = count($dilayani);
        }

        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'registration/weeklyregistration/puskesmasid=' . session('puskesmasId'));
        $result = $response->json();
        // dd($result);

        $month = [];
        $week = [];
        $status = [];
        $subtotal = [];

        if (!empty($result)) {
            foreach ($result as $value) {
                $data['poliName'] = $value['poliName'];
                $month[] = $value['month'];
                $week[] = $value['week'];
                $status[] = $value['status'];
                $subtotal[] = $value['total'];
                $jmltotal[] = $value['total'];
            }

            $data['bulan'] = json_encode($month);
            $data['dg_month'] = json_encode($month);
            $data['dg_week'] = json_encode($week);
            $data['dg_status'] = json_encode($status);
            $data['dg_subtotal'] = count($subtotal);
            $data['jmlpasien'] = $jmltotal;
            $data['countdata'] = count($result);
        }

        //DATATABLES
 
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'settingdokter/getbydokterid/dokterid=' . session('puskesmasId'));
        $poli = $response->json();
        // dd($poli);

        if (!empty($poli)) {
            foreach ($poli as $row) {
                $poli = !empty($row['id']) ? $row['id'] : '-'; // Mengatur nilai poliID
            }
        } else {
            $poli = '-'; // Menetapkan nilai default jika tidak ada data
        }
    

        $search = $request->input('search');
        $poliID = $request->input('poliID');
        $start = $request->input('start', 1);
        $length = $request->input('length', 10);
        
        $addurl = '';
        if (!empty($search)) {
            $addurl .= "search=" . urlencode($search);
        }
        if ($start == 0) {
            $start = 1;
        } else {
            $start = ($start / $length) + 1;
        }

        if (!empty($poli) && $poli != '-') {
            $link = env('base_url') . 'poliqueue/puskesmasid=' . session('puskesmasId') . '/poli=' . $poli . '/doctorid=' . session('id_user') . '/status=Menunggu/page=1/limit=100';
        } else {
            $link = env('base_url') . 'poliqueue/puskesmasid=' . session('puskesmasId') . '/poli=4/doctorid=' . session('id_user') . '/status=Menunggu/page=1/limit=100';
        }
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $antrian_rajal = $response->json();
        $antrian_rajal = $response['content'];
        // dd($antrian_rajal);

        $dataCollection = collect($response['content']);
        // dd($dataCollection);
	    $object = $this->paginate($dataCollection);
        $object->withPath('/dokter/home');
        
        return view('dokter/index', compact(
            'resultque', 
            'resultPasien', 
            'resultHis', 
            'res', 
            'result', 
            'tidakdilayani',
            'dilayani', 
            'data',
            'object'
        ));
    }

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }


    
}

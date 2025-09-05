<?php

namespace App\Http\Controllers\admpendaftaran;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Container\Attributes\Log;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;
class Pendaftaran extends Controller
{   
    public function pendaftaran_pasien(Request $request)
    {

        $addurl = '';
        if (request()->has('search') && !empty(request('search'))) {
            $addurl .= 'search=' . str_replace(' ', '_', request('search')) . '/';
        }

        $start = (request('start') == 0) ? 1 : ((int) request('start') / (int) request('length')) + 1;

        $url = env("base_url") . 'patient/detail/puskesmasid=' . session('puskesmasId') . '/' . $addurl . 'page=1/limit=100' . $start .   request('length');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $result = $result['content'];
        // dd($result);

        $url = env("base_url") . 'settingpoli/getactivepoli/puskesmasid=' . session('puskesmasId') . '/' . $addurl ;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $poli = $response->json();
        $poli['poliData'] = json_decode($poli['poliData'], true);
        // dd($poli);


        $dataCollection = collect($result);
        // dd($data);
	    $object = $this->paginate($dataCollection);
        $object->withPath('/adm-pendaftaran/pendaftaran_pasien');

        return view('adm-pendaftaran/pendaftaran/pendaftaran_pasien', ['poliData' => $poli['poliData']],compact('object'));
    }

    public function list_pendaftaran()
    {
        $search = request('search') ? str_replace(" ", "_", request('search')) : '';

        // Menambahkan 'search' ke URL jika ada
        $addurl = $search ? "search=" . $search : '';

        // Link untuk detail pasien
        $link = '/patient/detail/puskesmasid=' .session('puskesmasId') . '/' . $addurl;

        // Mengambil data pasien dari endpoint dengan menggunakan Http client Laravel
        $listPatientResponse = Http::withHeaders(['Authorization' => session('token')])->get(env('base_url') . $link);
        $data['list_patient'] = $listPatientResponse->json();
    }


    public function tambah_pasien()
    {
        $url = env("base_url") . 'province'; 
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $provinsi = $response->json();
        // dd($provinsi);

        return view('adm-pendaftaran/pendaftaran/tambah_pasien', compact('provinsi'));
    }

    public function getkotkab(Request $request)
    {
        $idprov = $request->input('idprov');

        if (!empty($idprov)) {
            $link = env("base_url")."city/provinceid=". $idprov;
            $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
            // $result = $response->json();  
            return $response;
            // dd($response);
        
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

    

    public function pendaftaran_antrian(Request $request)
    {   
        $search = request('search', '');
        $jenis_poli = request('jenis_poli', '');
        $status = request('status', '');
        $start = $request->input('start', 0) == 0 ? 1 : ($request->input('start') / $request->input('length')) + 1;
        $sort = $request->input('sort', '0');
        $length = request('length', 10);

        $addurl = '';
        if (empty($request->input('sort')) && empty($request->input('search')) && empty($request->input('jenis_poli')) && empty($request->input('status'))) {
            $addurl .= "sort=0/";
        } elseif (!empty($request->input('sort')) && empty($request->input('search')) && empty($request->input('jenis_poli')) && empty($request->input('status'))) {
            $addurl .= 'sort=' . $request->input('sort') . "/";
        } elseif (!empty($request->input('search')) && !empty($request->input('jenis_poli')) && !empty($request->input('status'))) {
            $search = str_replace(" ", "_", $request->input('search'));
            $addurl .= "poli=" . $request->input('jenis_poli') . "/search=" . $search . "/status=" . $request->input('status') . "/";
        } elseif (!empty($request->input('jenis_poli')) && !empty($request->input('search'))) {
            $search = str_replace(" ", "_", $request->input('search'));
            $addurl .= "poli=" . $request->input('jenis_poli') . "/search=" . $search . "/";
        } elseif (!empty($request->input('jenis_poli')) && !empty($request->input('status'))) {
            $addurl .= "poli=" . $request->input('jenis_poli') . "/status=" . $request->input('status') . "/";
        } elseif (!empty($request->input('search'))) {
            $search = str_replace(" ", "_", $request->input('search'));
            $addurl .= "search=" . $search . "/";
        } elseif (!empty($request->input('jenis_poli'))) {
            $addurl .= "poli=" . $request->input('jenis_poli') . "/";
        } elseif (!empty($request->input('status'))) {
            $addurl .= "status=" . $request->input('status') . "/";
        }
        
        $start = $request->input('start', 0) == 0 ? 1 : ($request->input('start') / $request->input('length')) + 1;
        $sort = $request->input('sort', '0');
        
        
        $link = env("base_url")."poliqueue/puskesmasid=". session('puskesmasId').'/'.$addurl.'page=1/limit=100' ;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $result = $response->json();  
        $result = $response['content'];  
        // dd($result);

        $dataCollection = collect($result);
        // dd($data);
	    $object = $this->paginate($dataCollection);
        $object->withPath('/adm-pendaftaran/pendaftaran-antrian');
        
        return view('adm-pendaftaran/pendaftaran/pendaftaran_antrian',compact('object'));
    }


    public function detail_pasien($nomor)
    {
        $link = env("base_url")."patient/id=". $nomor;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $result = $response->json()[0];  
        // dd($result);
        
        if($result['medicalRecord'] == '' || $result['oldMedicalRecord'] == '-'){
            $status = 'Baru';
            $noermOld = '';
        }else{
            $status = 'Lama';
            $noermOld = $result['oldMedicalRecord']; 
        }

        if (!empty($result['gender'])) {
            $gender = ($result['gender'] == "L") ? 'Laki-Laki' : 'Perempuan';
        } else {
            $gender = 'Tidak Diketahui'; // Atur default jika gender tidak ada
        }
        $birthPlace = $result['birthPlace'];
        $birthDateFormatted = Carbon::parse($result['birthDate'])->translatedFormat('d F, Y');

        // $noerm = $result['medicalRecord'];
        return view('adm-pendaftaran/pendaftaran/detail_pasien', compact('result', 'status', 'noermOld', 'gender', 'birthPlace', 'birthDateFormatted'));
    }

    public function cetakkartupasien($nomor)
    {
        $link = env("base_url")."patient/id=". $nomor;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $result = $response->json()[0];  
        //  dd($result);


        $puskesmasname = session('puskesmasName');
        $address =  session('address');
        

        return view('adm-pendaftaran/pendaftaran/cetak_kartu_pasien', compact('result', 'puskesmasname', 'address'));
    }

    public function edit_pasien($nomor)
    {
        $link = env("base_url")."medicalrecord/". $nomor;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $result = $response->json();  
        //  dd($result);

        if (!empty($result)) {
            $data['user'] = $result;
        
            // Memeriksa apakah data yang diterima sama dengan data yang ada
            if (
                $result['provinceDiff'] == $result['province'] &&
                $result['cityDiff'] == $result['city'] &&
                $result['subDistricDiff'] == $result['subDistrict'] &&
                $result['villageDiff'] == $result['village'] &&
                $result['postalCodeDiff'] == $result['postalCode'] &&
                $result['addressDiff'] == $result['address'] &&
                $result['rtDiff'] == $result['rt'] &&
                $result['rwDiff'] == $result['rw'] ||
                empty($result['provinceDiff'])
            ) {
                $data['checked'] = []; // Jika sama, set checked menjadi array kosong
            } else {
                $data['checked'] = ['checked']; // Jika tidak sama, set checked menjadi array dengan 'checked'
            }

            
        
            $asuransi = $result['insurances']; // Menyimpan data asuransi
            // dd($asuransi);
           
        }

        if (!empty($result['gender'])) {
            $gender = ($result['gender'] == "L") ? 'Laki-Laki' : 'Perempuan';
        } else {
            $gender = 'Tidak Diketahui'; // Atur default jika gender tidak ada
        }

        $birthPlace = $result['birthPlace'];
        $birthDateFormatted = Carbon::parse($result['birthDate'])->translatedFormat('d F, Y');


        $url = env("base_url") . 'province'; 
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $provinsi = $response->json();
        // dd($provinsi);



        return view('adm-pendaftaran/pendaftaran/edit_pendaftaran_pasien', compact('result','data','gender','birthPlace', 'birthDateFormatted', 'asuransi','provinsi'));
    }


    

    public function show_dokter_detail(Request $request)
    {
        $id = $request->input('id');
        $name = $request->input('name');
        $idpasien = $request->input('idpasien');
        $url = env("base_url") . 'doctor/getperpoli?puskesmasId=' . session('puskesmasId') . '&poliId=' . $id ;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url); 
        $result = $response->json();
        // dd($result);
        return response()->json($result);
    }

   

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }

    
    
}

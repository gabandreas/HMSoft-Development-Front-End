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
class RawatJalan extends Controller
{
    public function index(Request $request)
    {
        $url = env("base_url") . "settingdokter/getbydokterid/dokterid=" . session('id_user') ;
        // Lakukan request ke API
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        // dd($result);
        if (!empty($result)) {
            if (!empty($result[0]['poliId'])) {
                $poliID = $result[0]['poliId'];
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

        // Count Total Pasien
        if (!empty($poli) && $poli != '-') {
            $link = env('base_url') . 'poliqueue/counttotalpatient/puskesmasid=' . session('puskesmasId') . '/poli=' . $poli ;
        } else {
            $link = env('base_url') . 'poliqueue/counttotalpatient/puskesmasid=' . session('puskesmasId') . '/poli=0' ;
        }
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $totalpasien = $response->json();
        $totalPasienEncoded = json_encode($totalpasien);
        $res = str_replace(['\'', '"', ',', ';', '<', '>', '[', ']'], ' ', $totalPasienEncoded);
        $data['totalpasien'] = $res;
        // dd($res);

        // Count Pasien Selesai
        if (!empty($poli) && $poli != '-') {
            $link = env('base_url') . 'poliqueue/countfinishedpatient/puskesmasid=' . session('puskesmasId') . '/poli=' . $poli ;
        } else {
            $link = env('base_url') . 'poliqueue/countfinishedpatient/puskesmasid=' . session('puskesmasId') . '/poli=0' ;
        }
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $jmlpasiendilayani = $response->json();
        $jmlPasienEncoded = json_encode($jmlpasiendilayani);
        $res = str_replace(['\'', '"', ',', ';', '<', '>', '[', ']'], ' ', $jmlPasienEncoded);
        $data['jmlpasiendilayani'] = $res;
        // dd($res);

        // Count Pasien Menunggu
        if (!empty($poli) && $poli != '-') {
            $link = env('base_url') . 'poliqueue/countwaitingpatient/puskesmasid=' . session('puskesmasId') . '/poli=' . $poli ;
        } else {
            $link = env('base_url') . 'poliqueue/countwaitingpatient/puskesmasid=' . session('puskesmasId') . '/poli=0' ;
        }
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $jmlpasienbelum = $response->json();
        $jmlPasienblmEncoded = json_encode($jmlpasienbelum);
        $res = str_replace(['\'', '"', ',', ';', '<', '>', '[', ']'], ' ', $jmlPasienblmEncoded);
        $data['jmlpasienbelum'] = $res;
        // dd($res);

        // List Antrian Pemeriksaan
        if (!empty($poli) && $poli != '-') {
            $link = env('base_url') . 'poliqueue/puskesmasid=' . session('puskesmasId') . '/poli=' . $poli ;
        } else {
            $link = env('base_url') . 'poliqueue/puskesmasid=' . session('puskesmasId') . '/poli=0' ;
        }
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $antrian = $response->json();
        $antrianEncoded = json_encode($antrian);
        $res = str_replace(['\'', '"', ',', ';', '<', '>', '[', ']'], ' ', $antrianEncoded);
        $data['antrian'] = $res;
        // dd($res);

        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'settingdokter/getbydokterid/dokterid=' . session('id_user'));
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

        return view('dokter/rawat_jalan', compact( 'data', 'poliID', 'totalpasien', 'jmlpasiendilayani', 'jmlpasienbelum', 'antrian','object'));
    }

    public function rekam_medis(Request $request)
    {   
        $addurl = '';
        $addfilter = '';
        $search = $request->input('search');
        $searchDate = $request->input('searchdate');

        // Cek apakah "search" dan "searchdate" tidak kosong
        if (!empty($search) && !empty($searchDate)) {
            $addfilter .= "/bydateandkey";
            $newsearch = trim($search);
            $addurl .= "&date=" . $searchDate . "&search=" . str_replace(' ', '_', $newsearch);
        }
        
        // Cek apakah hanya "search" yang diisi
        if (!empty($search) && empty($searchDate)) {
            $newsearch = trim($search);
            $addurl .= "&search=" . str_replace(' ', '_', $newsearch);
        }

        // Cek apakah hanya "searchdate" yang diisi
        if (!empty($searchDate) && empty($search)) {
            $addfilter .= "/bydate";
            $addurl .= "&date=" . $searchDate;
        }
        $link = env("base_url") . 'medicalrecord-patient' . $addfilter . '?puskesmasId=' . session('puskesmasId') . $addurl . '&limit=100&page=1';
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $result = $response->json();
        $result = $response['content'];
        // dd($result);
        

        $dataCollection = collect($result);
        // dd($data);
        $object = $this->paginate($dataCollection);
        // dd($object);
        $object->withPath('/dokter/setting_rm');

        return view('dokter/setting_rm',compact('object'));
    }

    public function periksa_pasien($idrm=null)
    {   
        $idpasien = !empty($idrm) ? $idrm : '0';
        $url = env("base_url") . "medicalrecord/" . $idpasien ;
        // Lakukan request ke API
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $data['datapasien'] = $response->json();
        // dd($data);
        
        if (!empty($data['datapasien'])) {
            $gender = isset($data['datapasien']['gender']) 
                ? ($data['datapasien']['gender'] == "L" ? 'Laki-Laki' : 'Perempuan')
                : 'Tidak Diketahui';
    
            $birthPlace = $data['datapasien']['birthPlace'] ?? 'Tidak Diketahui';
            $birthDate = isset($data['datapasien']['birthDate']) 
                ? Carbon::parse($data['datapasien']['birthDate']) 
                : null;
            $birthDateFormatted = isset($data['datapasien']['birthDate']) 
                ? Carbon::parse($data['datapasien']['birthDate'])->translatedFormat('d F, Y') 
                : 'Tidak Diketahui';    
            $address = $data['datapasien']['address'] ?? '-';
            $addressDiff = $data['datapasien']['addressDiff'] ?? '-';    
        } else {
            // Default jika data pasien tidak ditemukan
            $gender = 'Tidak Diketahui';
            $birthPlace = 'Tidak Diketahui';
            $address = '-';
            $addressDiff = '-';
        }


        $url = env("base_url") . "puskesmas/getallexcept/puskesmasid=" . session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result2 = $response->json();
        $data['pkm_lain'] = [];

        if (!empty($result2)) {
            foreach ($result2 as $value) {
                $data['pkm_lain'][] = [
                    'id' => $value['id'],
                    'puskesmasName' => $value['puskesmasName'],
                ];
            }
        }

        $url = env("base_url") . "medicalrecorddetail?patientId=" . $idrm . "&poliId=" . session('poliId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $datatables = $response->json();
        // dd($datatables);
        $countdata = count($datatables);

        $dataCollection = collect($datatables);
        // dd($dataCollection);
	    $object = $this->paginate($dataCollection);
        $object->withPath('/dokter/home');

        return view('dokter/detail_rm', compact('idpasien', 'data', 'birthPlace','birthDate','gender','birthDateFormatted','address', 'addressDiff','idrm','datatables','object'));
    }

    public function submit_pinjam_rm(Request $request)
    {
        $patientId = $request->input('no_rm');
        $borrowDate = $request->input('borrowDate') ?? date('Y-m-d');
        $borrowNote = $request->input('borrowNote') ?? '';
        $borrowType = $request->input('borrowType');

        // Menyiapkan array data untuk API
        $params = [
            "patientId" => $patientId,
            "borrowDate" => $borrowDate,
            "borrowNote" => $borrowNote,
            "borrowType" => $borrowType,
        ];

        $url = env("base_url") . "borrow-medical-record";
        $response = Http::withHeaders(['Authorization' => session('token')])->post($url,$params);
        $result = $response->json();

        if ($result->code == '400') {
            $freetext = json_encode([
                'act' => 'Pinjam RM admin faskes',
                'status' => 'gagal',
                'username' => $request->input('username'),
                'idpasien' => $patientId
            ]);

            $params = json_encode([
                'puskesmasId' => session('puskesmasId'),
                'description' => 'REKAM MEDIS ADMIN FASKES',
                'freeText' => $freetext,
                'loggerDatetime' => now()->toDateTimeString()
            ]);

            $url = env("base_url") . "logger/create";
            $response = Http::withHeaders(['Authorization' => session('token')])->post($url,$params);
            
            $html['code'] = '400';
            $html['messages'] = '<div class="alert alert-danger">' . implode("", $result['messages']) . '</div>';
        } elseif ($result->code == '200') {
            // Menyiapkan data log jika sukses
            $freetext = json_encode([
                'act' => 'Pinjam RM admin faskes',
                'status' => 'Sukses',
                'username' => $request->input('username'),
                'idpasien' => $patientId
            ]);

            $params = json_encode([
                'puskesmasId' => session('puskesmasId'),
                'description' => 'REKAM MEDIS ADMIN FASKES',
                'freeText' => $freetext,
                'loggerDatetime' => now()->toDateTimeString()
            ]);

            // Mengirim log ke API
            $url = env("base_url") . "logger/create";
            $response = Http::withHeaders(['Authorization' => session('token')])->post($url,$params);
            

            $html['code'] = '200';
            $html['messages'] = '<div class="alert alert-success">' . implode("", $result['messages']) . '</div>';
        } else {
            $html['code'] = '0';
            $html['messages'] = '<div class="alert alert-danger">' . implode("", $result['messages']) . '</div>';
        }

        return response()->json($html);
    }

    public function riwayat_pemeriksaan(Request $request)
    {
        $addurl = '';
        $search = $request->input('search');
        $startDate = $request->input('startdate');
        $endDate = $request->input('enddate');

        if (!empty($search) && !empty($startDate) && !empty($endDate)) {
            $search = str_replace(' ', '_', $search);
            $addurl .= "search=" . $search . "/startdate=" . $startDate . "/enddate=" . $endDate . "/";
        }
        elseif (!empty($search)) {
            $search = str_replace(' ', '_', $search);
            $addurl .= "search=" . $search . "/";
        }
        elseif (!empty($startDate) && !empty($endDate)) {
            $addurl .= "startdate=" . $startDate . "/enddate=" . $endDate . "/";
        }
        
        $start = $request->input('start', 0);
        $length = $request->input('length', 10); 
        $startPage = ($start == 0) ? 1 : ($start / $length) + 1;

        $url = env("base_url") . "examination/gethistory/doctorid=".session('id_user').'/page=1/limit=100';
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $result = $response['content'];
        // dd($result);

        $dataCollection = collect($response['content']);
        // dd($dataCollection);
	    $object = $this->paginate($dataCollection);
        $object->withPath('/dokter/riwayat_rawatjalan');

        return view('dokter/riwayat_rawatjalan',compact('object'));
    }

    public function pasien_periksa($id)
    {
        $idpasien = $id;
        //MENGAMBIL DATA PASIEN
        $url = env("base_url") . "patient/id=".$idpasien;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        // dd($result);
        if (!empty($result)) {
			$data['pasien'] = $result[0];
			if ($data['pasien']['puskesmasId'] != session('puskesmasId')){
				return response()->json(['message' => 'Data pasien tidak ditemukan'], 404);
			}
		}
        if (!empty($data['pasien'])) {
            $gender = isset($data['pasien']['gender']) 
                ? ($data['pasien']['gender'] == "L" ? 'Laki-Laki' : 'Perempuan')
                : 'Tidak Diketahui';
            
            //MENGAMBIL DATA TANGGAL LAHIR PASIEN    
            $birthDate = $data['pasien']['birthDate'];
            $birthDate = Carbon::parse($birthDate);
            $now = Carbon::now();
            $age = $birthDate->diff($now);

            // Format umur dalam "Tahun Bulan Hari"
            $ageYears = $age->y;
            $ageMonths = $age->m;
            $ageDays = $age->d;
        
        } else {
            $gender = 'Tidak Diketahui';
            $birthPlace = 'Tidak Diketahui';
            $age = 'Tidak Diketahui';
            $address = '-';
            $addressDiff = '-';
        }

        $data['record'] = $idpasien;

        $url = env("base_url") . "diseasehistory/patientid=".$idpasien;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $data['riwayat_penyakit'] = $result;
        // dd($result);

        $url = env("base_url") . "patientallergy/patientid=".$idpasien;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $data['riwayat_alergi'] = $result;
        // dd($result);
        
        $url = env("base_url") . "examination/patientid=".$idpasien;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $data['periksa'] = $result;

        $url = env("base_url") . "settinglab/detail/puskesmasid=".session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $data_lab=[];
        

        $dataCollection = collect($data['periksa']);
        // dd($dataCollection);
	    $object = $this->paginate($dataCollection);
        $object->withPath('/dokter/pasien_periksa/{idpasien}');
        return view('dokter/pasien_periksa', compact('data','gender','ageYears','ageMonths', 'ageDays','object'));
    }

    public function detail_all_rm($id=null,$idrm=null)
    {
        $link = env("base_url") . 'poliqueue/getdetail/id=' . $id;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $pasien_antri = $response->json();
        // dd($pasien_antri);

        $link = env("base_url") . 'poliqueue/id=' . $id;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $data_poli = $response->json();
        // dd($data_poli);


        $idpasien = !empty($pasien_antri['medicalRecord']) ? $pasien_antri['medicalRecord'] : '0';
        $link = env("base_url") . 'diseasehistory/patientid=' . $idpasien;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $result = $response->json();
        $riwayat_penyakit = $result; 
        
        $link = env("base_url") . 'patientallergy/patientid=' . $idpasien;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $result2 = $response->json();
        $riwayat_alergi = $result2; 

        $link = env("base_url") . 'medicalrecorddetail?poliQueueId=' . $id;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $riwayat_pemeriksaan = $response->json();
        // dd($link);

        $link = env("base_url") . 'puskesmas/getallexcept/puskesmasid=' . session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $pkm_lain = $response->json();

        
        $link = env("base_url") . 'screening/getbypoliqueueid/id=' . $id;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        
        // Cek apakah response kosong
        if (!empty($response) && isset($response[0])) {
            $id_screening = $response[0]['id'] ?? null;
            $alergi_obat = $response[0]['patientAllergy'] ?? null;
        
            if (!empty($id_screening)) {
                // Get Anamnesa
                $link = env("base_url") . 'amnanesis/getbyscreeningid/screeningid=' . $id_screening;
                $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
                $id_anamnesa = $response[0]['id'] ?? null;
                $anamnesa = $response[0] ?? null;
                $anamnesa_anatomy = $response[0]['anatomy'] ?? null;
        
                if (!empty($id_anamnesa)) {
                    // Get Diagnosis
                    $link = env("base_url") . 'diagnosis/amnanesisid=' . $id_anamnesa;
                    $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
                    $diagnosis = $response->json() ?? [];
        
                    // Get Resep
                    $link = env("base_url") . 'recipe/getbyamnanesisid/amnanesisid=' . $id_anamnesa;
                    $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
                    $resep = $response->json() ?? [];
        
                    // Get Lab Exam
                    $link = env("base_url") . 'labexam/amnanesisid=' . $id_anamnesa;
                    $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
                    $lab_exam = $response->json() ?? [];
        
                    // Get Tindakan
                    $link = env("base_url") . 'action/getbyamnanesisid/amnanesisid=' . $id_anamnesa;
                    $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
                    $tindakan = $response->json() ?? [];
                } else {
                    $diagnosis = [];
                    $resep = [];
                    $lab_exam = [];
                    $tindakan = [];
                }
            } else {
                $diagnosis = [];
                $resep = [];
                $lab_exam = [];
                $tindakan = [];
            }
        } else {
            $diagnosis = [];
            $resep = [];
            $lab_exam = [];
            $tindakan = [];
        }
        
        return view('dokter/detail_all_rm', compact(
            'pasien_antri', 
            'data_poli', 
            'riwayat_penyakit', 
            'riwayat_alergi', 
            'riwayat_pemeriksaan', 
            'pkm_lain', 
            'id_screening', 
            'alergi_obat', 
            'id_anamnesa', 
            'anamnesa', 
            'anamnesa_anatomy', 
            'diagnosis', 
            'resep', 
            'tindakan'
        ));

    }

    

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
}

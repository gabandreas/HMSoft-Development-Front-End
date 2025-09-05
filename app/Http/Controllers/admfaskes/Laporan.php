<?php

namespace App\Http\Controllers\admfaskes;

use App\Http\Controllers\Controller;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Laporan extends Controller
{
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

        // Menentukan nilai start
        // $start = ($request->input('start') == "0") ? 1 : ($request->input('start') / $request->input('length')) + 1;
        
        $link = env("base_url") . 'medicalrecord-patient' . $addfilter . '?puskesmasId=' . session('puskesmasId') . $addurl . '&limit=100&page=1';
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $result = $response->json();
        $result = $response['content'];
        // dd($result);
        
        
        $dataCollection = collect($result);
        // dd($data);
        $object = $this->paginate($dataCollection);
        $object->withPath('/setting_rm');
        
        return view('adm-faskes.laporan.setting_rm', compact('object'),);
	}

    public function periksa_pasien($idrm=null)
    {
        $idpasien = !empty($idrm) ? $idrm : '0';

        $link = env("base_url") . 'medicalrecord/' . $idpasien ;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $datapasien = $response->json();
        // dd($datapasien);

        $link = env("base_url") . 'puskesmas/getallexcept/puskesmasid=' . session('puskesmasId') ;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $pkm_lain = $response->json();
        // dd($pkm_lain);

        $link = env("base_url") . 'medicalrecorddetail?patientId=' . $idrm . '' ;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $countdata = $response->json();
        // dd($countdata);

        $dataCollection = collect($countdata);
        // dd($data);
        $object = $this->paginate($dataCollection);
        $object->withPath('/detail_rm/{medicalRecord}');

        return view('adm-faskes.laporan.detail_rm',compact('datapasien','pkm_lain','countdata','object'));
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
        
        return view('adm-faskes/laporan/detail_all_rm', compact(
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

    public function grafik()
    {
        
        $link = env("base_url").'examination/countthismonthpatient/puskesmasid='.session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $diagram_user = $response->json();
        // dd($link);
        
        $dg_total = 0;
        $user_role = [];
        $user_total = [];

            if (!empty($diagram_user)) {
                foreach ($diagram_user as $value) {
                    $user_role[] = $value['poliName']; // Menggunakan array untuk data
                    $user_total[] = $value['total'];
                }
                $dg_total = count($diagram_user);
            }

        $data = [
            'dg_total' => $dg_total,
            'dg_user_role' => json_encode($user_role),
            'dg_user_total' => json_encode($user_total),
        ];

        $link = 'patient/gettypeofvisitcount/puskesmasId=' . session('puskesmasId');
        $diagram_visit_response = Http::withHeaders(['Authorization' => session('token')])->get(env('base_url') . $link);
        $diagram_visit = $diagram_visit_response->json();
        $pie_type = [];
        $pie_total = [];
        
            if (!empty($diagram_visit)) {
                foreach ($diagram_visit as $value) {
                    $pie_type[] = $value['typeOfVisit'];
                    $pie_total[] = $value['total'];
                }
            }

        // Menambahkan data pie chart ke array data
        $data['pie_type'] = json_encode($pie_type);
        $data['pie_total'] = json_encode($pie_total);

        return view('adm-faskes.laporan.grafik');
    }

    public function harian_poli(Request $request)
    {
        // Mendapatkan ID puskesmas dari session
        $puskesmasId = session('puskesmasId');
        $token = session('token');
       

        // Mendapatkan data poli
        $link = env("BASE_URL") . 'poli/getall?puskesmasId=' . $puskesmasId;
        $response = Http::withHeaders(['Authorization' => $token])->get($link);
        $poli = $response->json();
        // dd($poli);
        $data['poli'] = !empty($poli) ? $poli : [];

        // Mendapatkan data dokter
        $link = env("BASE_URL") . 'doctor/puskesmas=' . $puskesmasId;
        $response = Http::withHeaders(['Authorization' => $token])->get($link);
        $dokter = $response->json();
        // dd($dokter);
        $data['dokter'] = !empty($dokter) ? $dokter : [];

        // // BAD REQUEST
        // $link = env("BASE_URL") . 'insurance/getbytype?puskesmasid=' . $puskesmasId . '&insurancetype=';
        // $response = Http::withHeaders(['Authorization' => $token])->get($link);
        // $penjamin = $response->json();
        // // dd($link);
        // $data['penjamin'] = !empty($penjamin) ? $penjamin : [];

            $start = '1900-01-01';
            $end = '3000-01-01';
            $doctorId = '';
            $poliId = '';
            $insuranceId = '';

            // Mengambil nilai dari request
            if (!empty($request->input('dari'))) {
                $start = $request->input('dari');
            }
            if (!empty($request->input('sampai'))) {
                $end = $request->input('sampai');
            }
            if (!empty($request->input('poliId'))) {
                $poliId = $request->input('poliId');
            }
            if (!empty($request->input('doctorId'))) {
                $doctorId = $request->input('doctorId');
            }
            if (!empty($request->input('insuranceId'))) {
                $insuranceId = $request->input('insuranceId');
            }

             $params = [
                "startDate" => $start,
                "endDate" => $end,
                "doctorId" => $doctorId,
                "poliId" => $poliId,
                "insuranceId" => $insuranceId,
            ];

            $link = env("base_url")."poliqueue/report/dailypoliklinik/page=1/limit=100";
            $response = Http::withHeaders(['Authorization' => session('token')])->post($link,$params);
            $result = $response->json();
            $result = $response['content'];
            // dd($result);
            $data=[];

            $dataCollection = collect($result);
            // dd($data);
            $object = $this->paginate($dataCollection);
            $object->withPath('/adm-faskes/laporan/harian_poli');

        return view('adm-faskes.laporan.harian_poli', compact( 'object','poli','dokter'),);
    }

    public function xlsreport(Request $request)
    {
            $start = '1900-01-01';
            $end = '3000-01-01';
            $doctorId = '';
            $poliId = '';
            $insuranceId = '';

            // Mengambil nilai dari request
            if (!empty($request->input('dari'))) {
                $start = $request->input('dari');
            }
            if (!empty($request->input('sampai'))) {
                $end = $request->input('sampai');
            }
            if (!empty($request->input('poliId'))) {
                $poliId = $request->input('poliId');
            }
            if (!empty($request->input('doctorId'))) {
                $doctorId = $request->input('doctorId');
            }
            if (!empty($request->input('insuranceId'))) {
                $insuranceId = $request->input('insuranceId');
            }

             $params = [
                "startDate" => $start,
                "endDate" => $end,
                "doctorId" => $doctorId,
                "poliId" => $poliId,
                "insuranceId" => $insuranceId,
            ];

            $link = env("base_url")."report/dailypoliklinik";
            $response = Http::withHeaders(['Authorization' => session('token')])->post($link,$params);
            $result = $response->json();
            // dd($result);
    }

    public function edit_penjamin(Request $request)
    {
        $start = '1900-01-01';
        $end = '3000-01-01';
        $patientId = '';
       
        // Mengambil nilai dari request
        if (!empty($request->input('dari'))) {
            $start = $request->input('dari');
        }
        if (!empty($request->input('sampai'))) {
            $end = $request->input('sampai');
        }
        if (!empty($request->input('poli'))) {
            $poli = $request->input('poli');
        }
        
            $params = [
            "startDate" => $start,
            "endDate" => $end,
            "patientId" => $patientId,
        ];

        $link = env("base_url")."history-insurance/paging/page=1/limit=100";
        $response = Http::withHeaders(['Authorization' => session('token')])->post($link,$params);
        $result = $response->json();
        $result = $response['payload']['content'];
        // dd($result);

        $dataCollection = collect($result);
        // dd($data);
        $object = $this->paginate($dataCollection);
        $object->withPath('/adm-faskes/laporan/edit_penjamin');
        
        return view('adm-faskes.laporan.edit_penjamin', compact('object'),);
    }

    public function report_penyakit_rajal(Request $request)
    {
        $link = env("base_url").'poli/getall?puskesmasId='.session('puskesmasId');
		$response = Http::withHeaders(['Authorization' => session('token')])->get($link);
		$data = $response->json();
        // dd($data);

        //GETDATATABLES
        $poli   = '';
        $tahun  = '2022';
        $bulan  = '01';
        // dd($bulan,$tahun,$poli);

        // Mengambil nilai dari request
        if (!empty($request->input('bulan'))) {
            $bulan = $request->input('bulan');
            // dd($bulan);
        }
        
        if (!empty($request->input('tahun'))) {
            $tahun = $request->input('tahun');
        }
        if (!empty($request->input('poli'))) {
            $poli = $request->input('poli');
            // dd($bulan,$tahun,$poli);   
        }


        $params = [
            "idPoli"=> $poli,
            "years" => $tahun,
            "month" => $bulan,
        ];
        // dd($params); 

        $link = env("base_url")."registration/report/penyakit-rajal/paging/page=1/limit=100";
        $response = Http::withHeaders(['Authorization' => session('token')])->post($link,$params);
        $result = $response->json();
        // dd($params);
        // $result = $response['payload']['content'];
        // dd($result);

        if ($response->status() === 400) {
            // Jika kode statusnya 400, set object kosong
            $object = null; 
        } else {
            // Jika kode status bukan 400, isi object dengan data
            $result = $response['payload']['content'];
            $dataCollection = collect($result);
            $object = $this->paginate($dataCollection);
            $object->withPath('/setting_poli');
        }


        return view('adm-faskes.laporan.report_penyakit_rajal', compact('object','data'));

    }

    public function report_dasar_faskes(Request $request)
    {
        $link = env("base_url")."puskesmas";
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $result = $response->json();
        $puskesmas = $result['payload']['puskesmas'] ?? [];
        $users = $result['payload']['users'] ?? [];
        $settingDokter = $result['payload']['settingDokter'] ?? [];
        // dd($users);

        $bulan = '01';
        $tahun = '2022';

        if (!empty($request->input('bulan'))) {
            $bulan = $request->input('bulan');
        }
        
        if (!empty($request->input('tahun'))) {
            $tahun = $request->input('tahun');
        }
        
        $params = [
            "month" => $bulan,
            "years" => $tahun,
        ];
        // dd($params);

        $link = env("base_url")."registration/report/pengunjung/paging/page=1/limit=100";
        $response = Http::withHeaders(['Authorization' => session('token')])->post($link,$params);
        $result2 = $response->json();
        // dd($result);

        $dataCollection = collect($result);
        // dd($result);
		$object = $this->paginate($dataCollection);
        $object->withPath('/setting_poli');

        return view('adm-faskes.laporan.report_dasar_faskes' , compact('puskesmas','users', 'settingDokter', 'result'));
    }
            
   
    

    
        

    

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }

    
}

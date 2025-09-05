<?php

namespace App\Http\Controllers\admfaskes;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;
class Settings extends Controller
{
    public function index(Request $request)
    {
        if ( session('status_pkm') !='login' && session('role_pkm') != "ADMINPUSKESMAS" ) {

            $link = env("base_url").'poli/getallactivepoli?puskesmasId='.session('puskesmasId');
            $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
            $poli = $response->json();

			$link = env("base_url").'poli/getall?puskesmasId='.session('puskesmasId');
			$response = Http::withHeaders(['Authorization' => session('token')])->get($link);
			$data = $response->json();

			if ($response->failed()) {
				return redirect('/logout')->with('alertWarning','Silahkan Login kembali');
			}

			$dataCollection = collect($data);
            // dd($data);
			$object = $this->paginate($dataCollection);
        	$object->withPath('/setting_poli');

            
		} 
        
        else{
            return redirect()->back()->with('alertFailed', 'Sistem sedang mengalami gangguan');
        }
        
        return view('adm-faskes/settings/setting_poli', compact('data','response','object'));
    }


   
    public function setting_jadwal()
    {
        $url = env("base_url") . "settingdokter/puskesmasid=" . session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $dokter = $response->json();
        // dd($dokter);
        $data['dokter']=[];
        if(!empty($dokter)){
			$data['dokter']=$dokter;
		}
        
        // dd($data);

        

        return view('adm-faskes/settings/setting_jadwal', compact('data','response',));
    }

    public function submit_setting_jadwal(Request $request)
    {
        // Validasi input form, pastikan iddokter ada
        $validatedData = $request->validate([
            'iddokter' => 'required|array',
            'iddokter.*' => 'required|string',
            'id.*' => 'nullable|string',
            'senin1.*' => 'nullable|string',
            'senin2.*' => 'nullable|string',
            'selasa1.*' => 'nullable|string',
            'selasa2.*' => 'nullable|string',
            'rabu1.*' => 'nullable|string',
            'rabu2.*' => 'nullable|string',
            'kamis1.*' => 'nullable|string',
            'kamis2.*' => 'nullable|string',
            'jumat1.*' => 'nullable|string',
            'jumat2.*' => 'nullable|string',
            'sabtu1.*' => 'nullable|string',
            'sabtu2.*' => 'nullable|string',
            'minggu1.*' => 'nullable|string',
            'minggu2.*' => 'nullable|string',
        ]);

        $iddokter = $request->input('iddokter');
        $array_data = [];

        foreach ($iddokter as $key => $value) {
            $id = $request->input("id.$key", "0"); // default 0 jika id tidak ada

            // Cek apakah semua hari kosong atau tidak
            if (
                !empty($request->input("senin1.$key")) || !empty($request->input("senin2.$key")) ||
                !empty($request->input("selasa1.$key")) || !empty($request->input("selasa2.$key")) ||
                !empty($request->input("rabu1.$key")) || !empty($request->input("rabu2.$key")) ||
                !empty($request->input("kamis1.$key")) || !empty($request->input("kamis2.$key")) ||
                !empty($request->input("jumat1.$key")) || !empty($request->input("jumat2.$key")) ||
                !empty($request->input("sabtu1.$key")) || !empty($request->input("sabtu2.$key")) ||
                !empty($request->input("minggu1.$key")) || !empty($request->input("minggu2.$key"))
            ) {
                $sun = !empty($request->input("minggu1.$key")) && !empty($request->input("minggu2.$key")) ? $request->input("minggu1.$key") . '-' . $request->input("minggu2.$key") : '';
                $mon = !empty($request->input("senin1.$key")) && !empty($request->input("senin2.$key")) ? $request->input("senin1.$key") . '-' . $request->input("senin2.$key") : '';
                $tue = !empty($request->input("selasa1.$key")) && !empty($request->input("selasa2.$key")) ? $request->input("selasa1.$key") . '-' . $request->input("selasa2.$key") : '';
                $wed = !empty($request->input("rabu1.$key")) && !empty($request->input("rabu2.$key")) ? $request->input("rabu1.$key") . '-' . $request->input("rabu2.$key") : '';
                $thurs = !empty($request->input("kamis1.$key")) && !empty($request->input("kamis2.$key")) ? $request->input("kamis1.$key") . '-' . $request->input("kamis2.$key") : '';
                $fri = !empty($request->input("jumat1.$key")) && !empty($request->input("jumat2.$key")) ? $request->input("jumat1.$key") . '-' . $request->input("jumat2.$key") : '';
                $sat = !empty($request->input("sabtu1.$key")) && !empty($request->input("sabtu2.$key")) ? $request->input("sabtu1.$key") . '-' . $request->input("sabtu2.$key") : '';

                $array_data[] = [
                    'id' => $id,
                    'doctorId' => $value,
                    'puskesmasId' => session('puskesmasId'), // asumsikan ini disimpan di session
                    'sunday' => $sun,
                    'monday' => $mon,
                    'tuesday' => $tue,
                    'wednesday' => $wed,
                    'thursday' => $thurs,
                    'friday' => $fri,
                    'saturday' => $sat,
                ];
            }
        }

        // Convert array ke JSON
        $params = json_encode($array_data);

        // Kirim POST request ke API
        $response = Http::withHeaders([
            'Authorization' => session('token') // asumsikan token diambil dari session
        ])->post(env('base_url') . 'doctorschedule/createupdate', $array_data);

        // Handle response dari API
        if ($response->failed()) {
            // Jika response gagal
            $this->logError('gagal', $iddokter);
            return response()->json(['message' => 'HTTP/1.1 400 BAD REQUEST'], 400);
        } else {
            // Jika sukses
            $this->logSuccess('sukses', $iddokter);
            return response()->json(['message' => '1'], 200);
        }
    }

    public function setting_dokter()
    {
        $url = env("base_url") . "settingdokter/puskesmasid=" . session('puskesmasId');        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $dokter = $response->json();
        // dd($dokter);

        $url = env("base_url") . "settingpoli/getactivepoli/puskesmasid=" . session('puskesmasId');        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $poli = $response->json();
        $poli = json_decode($poli['poliData'], true);
        // dd($poli);
        return view('adm-faskes.settings.setting_dokter',compact('dokter','poli'));
    }
    
    public function setting_tarif(Request $request)
    {
        $start = ($request->input('start', 0) == "0") ? 1 : (($request->input('start', 0) / max($request->input('length', 1), 1)) + 1);
    
        $search = str_replace(' ', '_', $request->input('search', ''));
        
        $url = env("base_url") . "ratecomponent/get?puskesmasId=" . session('puskesmasId') . '&key=' . $search . '&page=1&limit=100';        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $result = $response['content'];
        // dd($result);

        $dataCollection = collect($result);
        // dd($data);
		$object = $this->paginate($dataCollection);
    	$object->withPath('/setting_tarif');

        return view('adm-faskes.settings.setting_komp_tarif',compact('object'));
    }

    public function tambah_setting_tarif()
    {
        return view('adm-faskes.settings.tambah_setting_tarif');
    }

    public function edit_komp_tarif($id = null, $rateComponent = null, $price = 0, $notes = '-', $rateType = 'Dokter', Request $request)
    {
        // Mendapatkan data dari session
        $username = session('username');
        $puskesmasId = session('puskesmasId');
        $totalNotif = session('total_notif');
        $showNotif = session('show_notif');
        $runtxt = session('runtxt');
        $puskesmasName = session('puskesmasName');

        $data = [
            'username' => $username,
            'puskesmasId' => $puskesmasId,
            'total_notif' => $totalNotif,
            'show_notif' => $showNotif,
            'runtxt' => $runtxt,
            'puskesmasname' => $puskesmasName,
            'tambah' => 'edit',
            'rateComponent' => urldecode($rateComponent),
            'notes' => urldecode($notes),
            'price' => urldecode($price),
            'rateType' => urldecode($rateType),
            'id' => $id,
            'halaman' => url('puskesmas/settings/edit_tarif')
        ];

        // Menyajikan view dengan data yang sudah disiapkan
       return view('adm-faskes.settings.edit_setting_tarif',compact('data'));
    }

    public function jadwal_dokter()
    {
        //JADWAL DOKTER
        $url = env("base_url") . "doctorschedule/puskesmasid=" . session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $jadwal = $response->json();
        // dd($jadwal);
        $data['jadwal']=[];
        if(!empty($jadwal)){
			$data['jadwal']=$jadwal;
		}

        return $data['jadwal'];
    }

    public function icdx(Request $request)
    {
        $url = env("base_url") . "config/" . session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $icdx = $response->json();
        if (isset($icdx['status']) && $icdx['status'] === true) {
            $data['icdxsetting'] = $icdx['payload'];
        } else {
            $data['icdxsetting'] = [];
        }
        
        //GETDATATABLE
        // Buat query tambahan untuk pencarian (jika ada)
        $addurl = $request->filled('search') ? '&search=' . str_replace(' ', '_', $request->input('search')) : '';
        $start = $request->input('start', 0) == 0 ? 1 : ($request->input('start') / $request->input('length')) + 1;

        // Buat URL API
        $url = env("base_url") . "icdx/faskes?puskesmasId=" . session('puskesmasId') . '&limit=50000&page=1';

        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        // dd($result);
        $data = [
            'result'          => $result
        ];
        // dd($result['content']);

        $dataCollection = collect($result['content']);
        $perPage = 10; // Tentukan jumlah item per halaman (contoh: 100).
        $page = request()->get('page', 1); 
        $object = $this->paginate($dataCollection, $perPage, $page);
        $object->withPath('/setting_icdx'); // Tambahkan path untuk pagination.
        
        return view('adm-faskes/settings/icdx', compact('data','response','object'));
    }

    public function seticdxprice(Request $request)
    {
        $icdxCode = $request->input('icdxCode');
        $icdxprice = $request->input('icdxprice');

        $icdxCode = !empty($icdxCode) ? $icdxCode : '';
        $icdxprice = !empty($icdxprice) ? $icdxprice : '';

        // Get session data using session() helper
        $username = session('username');
        $puskesmasId = session('puskesmasId');
        $token = session('token');

        // Prepare parameters for API request
        $params = json_encode([
            "activeDate" => '',
            "activeFlag" => '',
            "providerCode" => '',
            "username" => '',
            "password" => '',
            "consId" => '',
            "secretKey" => '',
            "url" => '',
            "icdxCode" => $icdxCode,
            "price" => $icdxprice
        ]);
        // dd($params);

        $url = env('BASE_URL') . 'assignicdx';
        $response = Http::withHeaders(['Authorization' => $token])->post($url, $params);

        $result = $response->json();
        if($result['code']==400){
            
            
            $freetext = json_encode([
                'act' => 'update harga icdx',
                'status' => 'gagal',
                'ICDCODE' => $icdxCode,
                'username' => $username
            ]);
                $date = date("Y-m-d H:i:s");
                $logParams =  json_encode([
                    'puskesmasId' => $puskesmasId,
                    'description' => 'HARGA DATA ICD ADMIN FASKES',
                    'freeText' => $freetext,
                    'loggerDatetime' => $date
                ]);

                $logLink = 'logger/create';
                $logResponse = Http::post(env('BASE_URL') . $logLink, $logParams);
                $html['message'] = 'Gagal';
        }elseif($result['code']==200){
            $freetext = json_encode([
                'act' => 'update harga icdx',
                'status' => 'sukses',
                'ICDCODE' => $icdxCode,
                'username' => $username
            ]);
                $date = date("Y-m-d H:i:s");
                $logParams =  json_encode([
                    'puskesmasId' => $puskesmasId,
                    'description' => 'HARGA DATA ICD ADMIN FASKES',
                    'freeText' => $freetext,
                    'loggerDatetime' => $date
                ]);

                $logLink = 'logger/create';
                $logResponse = Http::post(env('BASE_URL') . $logLink, $logParams);
                $html['message'] = '1';
        }else{
            $html['message'] = 'Server error';
        }    

        return response()->json($html);
    }

        
    public function tambah_icdx(Request $request)
    {
        // Mengambil data yang diperlukan dari request
        $username = $request->input('username');
        $total_notif = $request->input('total_notif');
        $show_notif = $request->input('show_notif');
        $tambah     = 'tambah';
        
        
        return view('adm-faskes/settings/tambah_icdx',compact('username','total_notif','show_notif') );
    }
        
        

    public function edit_icdx($id,Request $request)
    {
        $username = $request->input('username'); 
        $total_notif = $request->input('total_notif'); 
        $show_notif = $request->input('show_notif'); 

        
        // Lakukan request ke API
        $response = Http::get(env('BASE_URL') . 'icdx/getIcdx/' . $id);
        $result = json_decode($response->body(), true);
        // dd($result);

        if (!empty($result)) {
            $data['icd'] = $result;
        }
        
        
        return view('template', $data , $username , $total_notif ,$show_notif);
    }

    public function submit_icdx(Request $request)
    {
        // Mengambil data dari request
        $icdxCode = $request->input('icdxCode', '-');
        $description = $request->input('description', '-');
        $icdxCatalogueCode = $request->input('icdxCatalogueCode', '-');
        $activeFlag = $request->input('activeFlag', '-');
        $lastEditDate = $request->input('lastEditDate', '-');
        $userCode = $request->input('userCode', '-');
        $terminalCode = $request->input('terminalCode', '-');
        $descriptionInBahasa = $request->input('descriptionInBahasa', '-');
        $categoryId = $request->input('categoryId', '-');
        $exclusion = $request->input('exclusion', '-');
        $tambah = $request->input('tambah', '-');

        // Memformat lastEditDate jika tidak kosong
        if (!empty($lastEditDate)) {
            $date = strtotime($lastEditDate);
            $lastEditDate = date("d/m/Y h:i:s", $date);
        } else {
            $lastEditDate = '-';
        }

        // Menyusun parameter untuk API
        $params = json_encode([
            "icdxCode" => $icdxCode,
            "description" => $description,
            "descriptionInBahasa" => $descriptionInBahasa,
            "icdxCatalogueCode" => $icdxCatalogueCode,
            "terminalCode" => $terminalCode,
            "categoryId" => $categoryId,
            "activeFlag" => $activeFlag,
            "lengthOfStay" => '-',
            "estimateAmount" => '-',
            "puskesmasId" => session('puskesmasId'), // Mengambil ID Puskesmas dari session
            "exclusion" => $exclusion,
            "waitingPeriod" => '-',
            "status" => $activeFlag,
            "userCode" => $userCode,
            "lastEditDate" => $lastEditDate
        ]);

        // Memilih endpoint berdasarkan tindakan (edit atau create)
        if ($tambah == 'edit') {
            $link = 'icdx/update/' . urlencode($icdxCode);
            $response = Http::post(env('BASE_URL') . $link, $params);
        } else {
            $link = 'icdx/create';
            $response = Http::post(env('BASE_URL') . $link, $params);
        }

        // Memproses respons dari API
        if ($response->status() == 400) {
            $freetext = json_encode([
                'act' => $tambah . ' data icd admin faskes',
                'status' => 'gagal',
                'ICDCODE' => $icdxCode,
                'username' => session('username') // Mengambil username dari session
            ]);

            $date = date("Y-m-d H:i:s");
            $params = json_encode([
                'puskesmasId' => session('puskesmasId'),
                'description' => $tambah . ' DATA ICD ADMIN FASKES',
                'freeText' => $freetext,
                'loggerDatetime' => $date
            ]);

            Http::post(env('BASE_URL') . 'logger/create', $params);
            $html['message'] = 'Kode ICD sudah ADA';
        } elseif ($response->status() == 200) {
            $freetext = json_encode([
                'act' => $tambah . ' data icd admin pusat',
                'status' => 'sukses',
                'ICDCODE' => $icdxCode,
                'username' => session('username') // Mengambil username dari session
            ]);

            $date = date("Y-m-d H:i:s");
            $params = json_encode([
                'puskesmasId' => session('puskesmasId'),
                'description' => $tambah . ' DATA ICD ADMIN FASKES',
                'freeText' => $freetext,
                'loggerDatetime' => $date
            ]);

            Http::post(env('BASE_URL') . 'logger/create', $params);
            $html['message'] = '1';
        } else {
            $html['message'] = 'Server error';
        }

        return response()->json($html);
    }

    public function delete_icd()
    {
        $id = $_POST['id'] ?? ''; // Menggunakan superglobal $_POST

        if (empty($id)) {
        $html['message'] = 'ID tidak ditemukan';
        echo json_encode($html);
        exit;
        }

        $params = json_encode(array());
        $link = 'icdx/delete/' . urlencode($id);
    
        // Simulasi fungsi post_api, Anda harus mengganti dengan implementasi sesuai kebutuhan
        $response = post_api($params, $link);

        $username = 'nama_pengguna'; // Ganti dengan username yang sesuai
        $puskesmasId = 'id_puskesmas'; // Ganti dengan ID puskesmas yang sesuai

        if ($response == 'HTTP/1.1 400 BAD REQUEST') {
            $freetext = json_encode(
                array(
                    'act' => 'delete icd admin FASKES',
                    'status' => 'gagal',
                    'username' => $username,
                    'icdcode' => $id
                )
        );

        $date = date("Y-m-d H:i:s");
        $params = json_encode(
            array(
                'puskesmasId' => $puskesmasId,
                'description' => 'DELETE ICD ADMIN FASKES',
                'freeText' => $freetext,
                'loggerDatetime' => $date
            )
        );

        $link = 'logger/create';
        post_api($params, $link); // Panggil fungsi post_api tanpa $this

        $html['message'] = 'Gagal: ' . $response;
        } elseif ($response == 'HTTP/1.1 200 OK') {
            $freetext = json_encode(
                array(
                    'act' => 'delete icd admin faskes',
                    'status' => 'sukses',
                    'username' => session('username'),
                    'icdcode' => session('id')
                )
            );

        $date = date("Y-m-d H:i:s");
        $params = json_encode(
            array(
                'puskesmasId' => session('puskesmasId'),
                'description' => 'DELETE ICD ADMIN FASKES',
                'freeText' => $freetext,
                'loggerDatetime' => $date
            )
        );

            $link = 'logger/create';
            post_api($params, $link); // Panggil fungsi post_api tanpa $this

        $html['message'] = '1';
    } else {
        $html['message'] = 'Server error';
    }

    echo json_encode($html);


    }
    

    
    

    public function asuransi(Request $request)
    {
        
        $link = env("base_url").'insurance/get/puskesmasid='.session('puskesmasId'). '/search='. '/page=1 /limit=100'.'/insurancetype=all';
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $asuransi = $response->json();
        // dd($asuransi);
        $data = [
            'result'          => $asuransi
        ];
        // dd($asuransi['content']);

        if (!empty($asuransi)) {
            $content = $asuransi['content'] ?? []; 
            $no = $request->input('start'); 
        }

        $dataCollection = collect($asuransi['content']);
        $object = $this->paginate($dataCollection);
        // dd($object);
        $object->withPath('/asuransi');

        return view('adm-faskes/settings/asuransi', compact('response','object'));

        
    }

    public function edit_asuransi($id)
    {
        $link = env("base_url").'insurance/get/id='.$id;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
        $insurance = $response->json();
        // dd($insurance);

        return view('adm-faskes/settings/edit_asuransi', compact('insurance'));
    }

    public function metode_pembayaran(Request $request)
    {   
        $data=[];
        $group = array("Tunai", "Transfer_Bank", "Debit");
        // dd($group);
        
        foreach ($group as $key => $value) {
            // dd($value);
            $paymentMethodName = [];
            $paymentMethodId = []; 
            $link = env("base_url") . 'paymentmethod/' . session('puskesmasId') . '/payment-method-type?paymentMethodType=' . $value;
            $response = Http::withHeaders(['Authorization' => session('token')])->get($link);
            $metopem = $response->json();
            // dd($metopem);
            
            if (!empty($metopem)) {
                foreach ($metopem['result'] as $key2 => $value2){
                    if ($value2['isDeleted'] === 'Aktif'){
                        $paymentMethodName[$key2] = $value2['paymentMethodName'];
                        $paymentMethodId[] = $value2['id'];    
                    }
                }
            }

            $data[$key]=[
                "paymentMethodType" => $value,
                "paymentMethodName" => $paymentMethodName,
                "paymentMethodId"   => $paymentMethodId
            ];
            
            
        }
        
        $dataCollection = collect($data);
        $object = $this->paginate($dataCollection);
        // dd($object);
        $object->withPath('/payment_method');
        // dd($object);
        return view('adm-faskes/settings/metode_pembayaran', compact('response','object'));
    }

    public function getlistbankmet($mettype)
    {
        $link = env("base_url") . "paymentmethod/" . session('puskesmasId') . '/payment-method-type?paymentMethodType=' . $mettype;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($link);

        // Periksa apakah respons berhasil
        if ($response->successful()) {
            $result = $response->json(); // Ambil seluruh data
            return response()->json($result); // Kirim data dalam format JSON
        } else {
            // Tangani kesalahan jika permintaan gagal
            return response()->json([
                'error' => 'Terjadi kesalahan saat mengambil data.',
                'status' => $response->status()
            ], $response->status());
        }
    }
    public function paginate($items, $perPage = 100, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
    



    


   
};

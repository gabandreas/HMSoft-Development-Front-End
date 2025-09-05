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



class HomeFarmasi extends Controller
{
    public function construct()
    {
        $this->middleware('auth');
    }

    protected $collectiveService;

	public function __construct(CollectiveService $collectiveService)
    {
        $this->collectiveService = $collectiveService;
    }

    public function index()
    {
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'pharmacyqueue/countqueue/puskesmasid=' . session('puskesmasId'));
        $result1 = $response->json();
        $data['jml_antrian'] = $result1;

        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'pharmacyqueue/countfinishedqueue/puskesmasid=' . session('puskesmasId'));
        $result2 = $response->json();
        $data['jml_antrian_dilayani'] = $result2;

        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'recipe/inpatientcount/puskesmasid=' . session('puskesmasId'));
        $result3 = $response->json();
        $data['jml_obat_ranap'] = $result3;
        // dd($data);

        return view('farmasi/index',compact('data'));
    }

    public function ganti_password()
    {
        $html = [];
    
        // Menyiapkan URL action
        $html['action'] = url('/farmasi/updatepassword');
        
        // Menyiapkan body untuk form
        $html['body'] = view('farmasi.password_form')->render();
        
        // Menyiapkan footer untuk form
        $html['footer'] = '
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
            <button type="submit" class="btn btn-primary">Ganti Password</button>
        ';
        
        // Mengirimkan data dalam bentuk JSON
        return response()->json($html);
    }

    public function update_password(Request $request)
    {
        $validated = $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|confirmed', // 'password_baru' harus sama dengan 'konfirmasi_password'
        ]);

        $passwordLama = $request->input('password_lama');
        $passwordBaru = $request->input('password_baru');

        if ($passwordBaru !== $request->input('konfirmasi_password')) {
            return response()->json([
                'message' => 'Password baru dan konfirmasi password tidak sama',
            ]);
        }

        
        $params = [
            'id' => auth()->user()->id, // Mengambil ID user yang login
            'password' => $passwordLama,
            'newPassword' => $passwordBaru,
        ];

        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->put(env('base_url') . 'user/updatepassword',$params );
        $data = $response->json();
       

        if ($response->status() == 400) {
            return response()->json([
                'message' => 'Password lama tidak sesuai',
            ]);
        } elseif ($response->status() == 200) {
            // Menyusun data untuk log
            $logData = [
                'act' => 'ganti password admin farmasi',
                'status' => 'sukses',
                'username' => auth()->user()->username,
                'puskesmas' => auth()->user()->puskesmas_name,
            ];
            $logParams = [
                'puskesmasId' => auth()->user()->puskesmas_id,
                'description' => 'GANTI PASSWORD ADMIN FARMASI',
                'freeText' => json_encode($logData),
                'loggerDatetime' => now()->toDateTimeString(),
            ];

            $link = 'logger/create';
            $responseLog = Http::post($link, $logParams);

            return response()->json([
                'message' => 'Password berhasil diganti',
            ]);
        } else {
            return response()->json([
                'message' => 'Terjadi kesalahan di server',
            ]);
        }

    }

    public function logout(Request $request)
    {
        $freetext = json_encode([
            'act' => 'logout',
            'status' => 'sukses',
            'username' => session('username'), // Sesuaikan dengan nama session yang digunakan
            'puskesmas' => session('puskesmasName') // Sesuaikan dengan nama session yang digunakan
        ]);

        $date = now()->toDateTimeString(); // Mendapatkan waktu saat ini
        $params = json_encode([
            'puskesmasId' => session('puskesmasId'), // Pastikan session ini ada
            'description' => 'LOGOUT ADMIN FARMASI',
            'freeText' => $freetext,
            'loggerDatetime' => $date
        ]);

        $url = env("base_url") . "logger/create";
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url,$params);

        session()->flush();
        return redirect('/');
    }

   

    public function resep(Request $request)
    {   
        $params = array();
        $url = env("base_url") . "settingpoli/getactivepoli/puskesmasid=".session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url,$params);
        $result = json_decode($response['poliData'], true);
        // dd($result); 
        $data['poli'] = [];
        if(!empty($result)) {
            $data['poli'] = $result;
        }

        $addurl = '';
        $start = 1;

        //cek search dan status input
        if (!empty($request->input('search')) && !empty($request->input('status'))) {
            $search = str_replace(["'", '"'], '_', $request->input('search'));
            $search = str_replace(' ', '_', $search);
            $addurl .= "search={$search}/status=" . $request->input('status') . "/";
        } elseif (!empty($request->input('search'))) {
            $search = str_replace(["'", '"'], '_', $request->input('search'));
            $search = str_replace(' ', '_', $search);
            $addurl .= "search={$search}/";
        } elseif (!empty($request->input('status'))) {
            $addurl .= "status=" . $request->input('status') . "/";
        }

        //cektanggalinput
        if (!empty($request->input('tanggal'))) {
            $addurl .= "startdate=" . $request->input('tanggal') . "/";
        }

        //calculate starting page
        $length = $request->input('length', 1); // Default to 1 if 'length' is empty or 0
        if ($request->input('start') == "0") {
            $start = 1;
        } else {
            $start = ($request->input('start') / $length) + 1;
        }

        $params = array();
        $url = env("base_url") . "pharmacyqueue/puskesmasid=".session('puskesmasId').'/type=Rawat_Jalan'.'/page=1/limit=100';
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url,$params);
        $result = $response->json();
        $result = $response['content'];
        // dd($result);

        $dataCollection = collect($result);
        // dd($dataCollection);
	    $object = $this->paginate($dataCollection);
        $object->withPath('/farmasi/resep_rawat_jalan');

        return view('farmasi/resep_rawat_jalan',compact('data','object'));
    }

    public function paginate($items, $perPage = 100, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
}

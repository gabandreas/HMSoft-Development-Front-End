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

class HomeKasir extends Controller
{
    public function index()
    {
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'poliqueuemonthcount/puskesmasid=' . session('puskesmasId'));
        $result1 = $response->json();
        $jumlah_rajal = $result1;
        // dd($jumlah_rajal);
        
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'inpatient/countfinishedpatientthismonth/puskesmasid=' . session('puskesmasId'));
        $result2 = $response->json();
        $jumlah_keluar_rajal = $result2;
        
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'bill/countsettledbillthismonth/puskesmasid=' . session('puskesmasId'));
        $result3 = $response->json();
        $jumlah_pasbar = $result3;
        
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'bill/countweeklyincome/puskesmasid=' . session('puskesmasId'));
        $diagram_user = $response->json();
        $dg_total = 0;
        $dg_user_minggu = [];
        $dg_user_total = [];
        if (!empty($diagram_user)) {
            foreach ($diagram_user as $value) {
                $dg_user_minggu[] = 'Bln:' . $value['month'] . ',Minggu-' . $value['week'];
                $dg_user_total[] = $value['total'];
            }
            $dg_total = count($diagram_user);
        }
        
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'poliqueue/countweeklypatient/puskesmasid=' . session('puskesmasId'));
        $diagram_user = $response->json();
        $dg_total_rajal = 0;
        $dg_rajal_minggu = [];
        $dg_rajal_total = [];
        if (!empty($diagram_user)) {
            foreach ($diagram_user as $value) {
                $dg_rajal_minggu[] = 'Bln:' . $value['month'] . ',Minggu-' . $value['week'];
                $dg_rajal_total[] = $value['total'];
            }
            $dg_total_rajal = count($diagram_user);
        }
        
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'inpatient/countweeklypatient/puskesmasid=' . session('puskesmasId'));
        $diagram_user = $response->json();
        $dg_total_ranap = 0;
        $dg_ranap_minggu = [];
        $dg_ranap_total = [];
        if (!empty($diagram_user)) {
            foreach ($diagram_user as $value) {
                $dg_ranap_minggu[] = 'Bln:' . $value['month'] . ',Minggu-' . $value['week'];
                $dg_ranap_total[] = $value['total'];
            }
            $dg_total_ranap = count($diagram_user);
        }
        
        return view('kasir/home', compact(
            'jumlah_rajal',
            'jumlah_keluar_rajal',
            'jumlah_pasbar',
            'dg_total',
            'dg_user_minggu',
            'dg_user_total',
            'dg_total_rajal',
            'dg_rajal_minggu',
            'dg_rajal_total',
            'dg_total_ranap',
            'dg_ranap_minggu',
            'dg_ranap_total'
        ));
        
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
            'username' => session('username'),
            'puskesmas' => session('puskesmasName') 
        ]);

        $date = now()->toDateTimeString(); 
        $params = json_encode([
            'puskesmasId' => session('puskesmasId'),
            'description' => 'LOGOUT ADMIN KASIR',
            'freeText' => $freetext,
            'loggerDatetime' => $date
        ]);

        $url = env("base_url") . "logger/create";
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url,$params);

        session()->flush();
        return redirect('/');
    }

    public function paginate($items, $perPage = 100, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }

}

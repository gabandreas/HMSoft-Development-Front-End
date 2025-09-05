<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{  
    



    public function index()
    {
        
        // dd(session('puskesmasId'));
        // Jumlah Pasien
        {
            // Jumlah Pasien
            $response = Http::withHeaders([
                'Authorization' => session('token')
            ])->get(env("base_url").'patient/countbypuskesmasid?id='.session('puskesmasId'));
            $jmlh_pasien = $response->json();
    
            // Kunjungan Loket
            $response = Http::withHeaders([
                'Authorization' => session('token')
            ])->get(env("base_url").'usersubs/countervisit?id='.session('puskesmasId'));
            $kunj_loket = $response->json();
    
            // Kunjungan BPJS
            $response = Http::withHeaders([
                'Authorization' => session('token')
            ])->get(env("base_url").'usersubs/bpjsvisit?id='.session('puskesmasId'));
            $kunj_bpjs = $response->json();
    
            // Pasien Baru
            $response = Http::withHeaders([
                'Authorization' => session('token')
            ])->get(env("base_url").'patient/newpatient?id='.session('puskesmasId'));
            $pasienbaru = $response->json();
    
            // Kunjungan Bulan Ini
            $response = Http::withHeaders([
                'Authorization' => session('token')
            ])->get(env("base_url").'usersubs/thismonthvisit?id='.session('puskesmasId'));
            $kunj_thismonth = $response->json();
    
             // Ambil data dari API atau database
             $month_rajal_umum = json_encode(['Nov', 'Jan', 'Mar', 'May', 'Jul', 'Sep']);
             $year_rajal_umum = json_encode([2021, 2022, 2023, 2024, 2025, 2026]);
             $total_rajal_umum = json_encode([0, 0, 0, 0.8, 0, 0]);
 
             $month_rajal_gigi = json_encode(['Nov', 'Jan', 'Mar', 'May', 'Jul', 'Sep']);
             $year_rajal_gigi = json_encode([2021, 2022, 2023, 2024, 2025, 2026]);
             $total_rajal_gigi = json_encode([0, 0, 12, 0, 0, 0]);
             
             
             $responses = [
                'jmlh_pasien' => $jmlh_pasien,
                'kunj_loket' => $kunj_loket,
                'kunj_bpjs' => $kunj_bpjs,
                'pasienbaru' => $pasienbaru,
                'kunj_thismonth' => $kunj_thismonth,
                'month_rajal_umum' => $month_rajal_umum,
                'year_rajal_umum' => $year_rajal_umum,
                'total_rajal_umum' => $total_rajal_umum,
                'month_rajal_gigi' => $month_rajal_gigi,
                'year_rajal_gigi' => $year_rajal_gigi,
                'total_rajal_gigi' =>  $total_rajal_gigi
                ];


                
                

                
                


                $response = Http::withHeaders([
                    'Authorization' => session('token')
                ])->get(env("base_url").'diagnosis/gettopfivedisease?id='.session('puskesmasId'));
                $result = json_decode($response->body());


                
                // dd(session('puskesmasName')); 
                $data = [
                    'top5'          => $result->content,
                    'name'          => session('name'),
                    'role'          => session('role'),
                    'puskesmasid'   => session('puskesmasId'),
                    'puskesmasname' => session('puskesmasName'),
                    'status'        => session('status'),
                    'privilege'     => session('privilege'),
                    'page'          => 'dashboard',
                    'title'         => 'HMSoft - Dashboard'
                ];

                $privileges = session('privilege', []);
                if(session('role') == 'superuser'){
                    $display = [
                        'displayFaskes'       => '',
                        'displayPendaftaran'  => '',
                        'displayDokter'       => '',
                        'displayFarmasi'      => '',
                        'displayLaboratorium' => '',
                        'displayKasir'        => '',
                    ];
                    $class = [
                        'classFaskes'         => 'col-lg-2',  
                        'classPendaftaran'    => 'col-lg-3',  
                        'classDokter'         => 'col',  
                        'classFarmasi'        => 'col-lg-2',  
                        'classKasir'          => 'col-lg-2',  
                    ];
                }else{
                    $display = [
                        'displayFaskes'       => in_array('faskes',$privileges) ? 'visible' : 'hidden',
                        'displayPendaftaran'  => in_array('pendaftaran',$privileges) ? 'visible' : 'hidden',
                        'displayDokter'       => in_array('dokter',$privileges) ? 'visible' : 'hidden',
                        'displayFarmasi'      => in_array('farmasi',$privileges) ? 'visible' : 'hidden',
                        'displayLaboratorium' => in_array('laboratorium',$privileges) ? 'visible' : 'hidden',
                        'displayKasir'        => in_array('kasir',$privileges) ? 'visible' : 'hidden',
                    ];
                    $class = [
                        'classFaskes'       => in_array('faskes',$privileges) ? 'col-lg-2' : 'col',
                        'classPendaftaran'  => in_array('pendaftaran',$privileges) ? 'col-lg-3' : 'col',
                        'classDokter'       => in_array('dokter',$privileges) ? 'col-lg-2' : 'col',
                        'classFarmasi'      => in_array('farmasi',$privileges) ? 'col-lg-2' : 'col',
                        'classKasir'        => in_array('kasir',$privileges) ? 'col-lg-2' : 'col',
                    ];
                }
    
                return view('dashboard.index', compact('data','responses','class','display'));
        }

    }


    public function pusat_bantuandash()
    {
        $title = 'HMSoft - Pusat Bantuan';
        return view('pusat_bantuan')->with('title', $title); // Menggunakan compact untuk mengirim data
    }

    public function partnerdash()
    {
        $title = 'HMSoft - Partner';
        dd($title);
        return view('partner_page', compact('title')); // Menggunakan compact
    }

    public function faqdash()
    {
        $title = 'HMSoft - FAQ';
        return view('faq', compact('title')); // Menggunakan compact
    }

    public function kontak_kamidash()
    {
        $title = 'HMSoft - Kontak Kami';
        return view('kontak_kami', compact('title')); // Menggunakan compact
    }


    public function cekgeneralset()
    {

        if (!session()->has('token') || !session()->has('puskesmasId')) {
                return response()->json(['error' => 'Token atau puskesmasId tidak tersedia'], 401);
        }

            // Lakukan request ke API
            $response = Http::withHeaders([
                'Authorization' => session('token')
            ])->get(env("base_url") . 'puskesmas/checkdata', [
                'id' => session('puskesmasId')
            ]);

            // Cek apakah response berhasil
            if ($response->successful()) {
                $result = json_decode($response->body());
                return $result; 
            } else {
                return response()->json(['error' => 'Gagal mengambil data dari API'], $response->status());
        }
    }

    public function general_setting()
    {
        // Asumsikan data faskes diambil dari API atau database
        
        $data = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env("base_url") . 'puskesmas/' . session('puskesmasId'));
        $puskesmas = $data->json();
        
        
        $data = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env("base_url") . 'province' );
        $province = $data->json();
            // dd($province);
        

        return view('general-setting.index', compact('puskesmas', 'province'));

     }


    public function submit_generalset(Request $request)
    {
        $validatedData = $request->validate([
            'nama_puskesmas'     => 'required|string|max:255',
            'kode_puskesmas'     => 'nullable|string|max:50',
            'kodelama_puskesmas' => 'nullable|string|max:50',
            'prov'               => 'required|string|max:255',
            'kotkab'             => 'required|string|max:255',
            'kecamatan'          => 'required|string|max:255',
            'kelurahan'          => 'required|string|max:255',
            'rt'                 => 'nullable|string|max:5',
            'rw'                 => 'nullable|string|max:5',
            'alamat'             => 'required|string|max:255',
            'email'              => 'nullable|email|max:255',
            'facility'           => 'nullable|string|max:255',
            'phone'              => 'nullable|string|max:20',
            'pic'                => 'nullable|string|max:255',
            'pic_phone'          => 'nullable|string|max:20',
            'status'             => 'nullable|string|max:20',
            'latitude'           => 'nullable|string|max:50',
            'longitude'          => 'nullable|string|max:50',
        ]);

        // Ambil token dan puskesmasId dari session
        $token = session('token');
        $puskesmasId = session('puskesmasId');

        // Cek apakah token dan puskesmasId ada di session
        if (!$token || !$puskesmasId) {
            return redirect()->back()->with('error', 'Session tidak lengkap, silakan login kembali.');
        }

        // Kirim data ke API menggunakan POST atau PUT (disesuaikan dengan API)
        $response = Http::withHeaders([
            'Authorization' => $token
        ])->post(env("base_url") . 'puskesmas/update', [
            'id'                => $puskesmasId,
            'nama_puskesmas'     => $request->input('nama_puskesmas'),
            'kode_puskesmas'     => $request->input('kode_puskesmas'),
            'kodelama_puskesmas' => $request->input('kodelama_puskesmas'),
            'provinsi'           => $request->input('prov'),
            'kota_kab'           => $request->input('kotkab'),
            'kecamatan'          => $request->input('kecamatan'),
            'kelurahan'          => $request->input('kelurahan'),
            'rt'                 => $request->input('rt'),
            'rw'                 => $request->input('rw'),
            'alamat'             => $request->input('alamat'),
            'email'              => $request->input('email'),
            'facility'           => $request->input('facility'),
            'phone'              => $request->input('phone'),
            'pic'                => $request->input('pic'),
            'pic_phone'          => $request->input('pic_phone'),
            'status'             => $request->input('status', 'Non_Aktif'),
            'latitude'           => $request->input('latitude'),
            'longitude'          => $request->input('longitude')
        ]);

        // Cek apakah request berhasil
        if ($response->successful()) {
            // Jika sukses, arahkan user kembali dengan pesan sukses
            return redirect()->back()->with('success', 'Data pengaturan puskesmas berhasil diperbarui.');
        } else {
            // Jika gagal, kirim pesan error
            return redirect()->back()->with('error', 'Gagal memperbarui data. Silakan coba lagi.');
        }
    }

    public function cekadminpus()
    {
        $url = env("base_url") . "user/checkrole?id=" . session('puskesmasId') . '&role=ADMINPUSKESMAS' ;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        // dd($result);
    }

    public function cek_username($username)
    {
        $url = env("base_url") . "username/validation/username=" . $username ;
        $response = Http::withHeaders(['Authorization' => session('token')])->post($url);
        $result = $response->json();
        // dd($result);
    }

   
    



    
    
    
    
    
    
    
    
    
    
}

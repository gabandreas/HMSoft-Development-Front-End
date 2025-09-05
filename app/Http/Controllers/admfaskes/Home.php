<?php

namespace App\Http\Controllers\admfaskes;

use App\Http\Controllers\Controller;
use App\Services\CollectiveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class Home extends Controller
{

    protected $collectiveService;

	public function __construct(CollectiveService $collectiveService)
    {
        $this->collectiveService = $collectiveService;
    }

    public function index(Request $request)
    {
        
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'registration/countthismonthregistration/puskesmasid=' . session('puskesmasId'));
        $jumlah_registrasi = $response->json();
        // dd($jumlah_registrasi);

        // Mengambil data pelayanan bulan ini
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'examination/countpatientthismonth/puskesmasid=' . session('puskesmasId'));
        $jumlah_pelayanan = $response->json();

        // Mengambil data resep bulan ini
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'recipe/countrecipethismonth/puskesmasid=' . session('puskesmasId'));
        $jumlah_resep = $response->json();

        // Mengambil data pasien BPJS bulan ini
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'examination/countbpjspatientthismonth/puskesmasid=' . session('puskesmasId'));
        $jumlah_pasienBPJS = $response->json();

        $responses = [
            'jumlah_registrasi' => $jumlah_registrasi,
            'jumlah_pelayanan' => $jumlah_pelayanan,
            'jumlah_resep' => $jumlah_resep,
            'jumlah_pasienBPJS' => $jumlah_pasienBPJS,
            
            ];


        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'examination/countthismonthpatient/puskesmasid=' . session('puskesmasId'));
        $diagram_user = $response->json();
        // dd($diagram_user);
    
        // Inisialisasi data
        $dg_total = 0;
        // dd( $data['dg_total']);
        $user_role = [];
        $user_total = [];
    
        // dd($diagram_user);
        if (!empty($diagram_user)) {
            foreach ($diagram_user as $value) {
                $user_role[] = $value['poliName']; // Ganti -> menjadi [ ] karena menggunakan array
                $user_total[] = $value['total'];
            }
            $dg_total = count($diagram_user);
        }
        $dg_user_role = $user_role;
        $dg_user_total = $user_total;
        

        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get(env('base_url') . 'patient/gettypeofvisitcount/puskesmasId=' . session('puskesmasId'));
        $diagram_visit = $response->json();
        $pie_type= [];
		$pie_total = [];
        // dd($diagram_visit);
        if(!empty($diagram_visit)){
			foreach ($diagram_visit as $key => $value) {
				$pie_type[] = $value['typeOfVisit'];
				$pie_total[] = $value['total'];
			}
			
		}
		$pie_type = $pie_type;
		$pie_total = $pie_total;
        // dd( $responses['jumlah_registrasi']);
    
        // Pastikan untuk mempass data ke view
        return view('adm-faskes.index', compact('responses','dg_total','pie_type','pie_total','dg_user_role','dg_user_total'));
    }

    public function ganti_password()
    {
        $html['action'] = route('home/update.password');
		$html['body']=view('adm-faskes.ganti_password')->render();
		$html['footer'] ='<a href="#" class="btn btn-default" data-dismiss="modal">KEMBALI</a>
                <input type="submit" name="SUBMIT" value="GANTI PASSWORD" class="btn-submit btn-kirim-popup">'; 
        
        return response()->json($html);
    }

    public function update_password(Request $request)
    {
        $password_lama = $request->input('password_lama');
        $password_baru = $request->input('password_baru');
        $konfirmasi_password = $request->input('konfirmasi_password');
        if($password_baru !== $konfirmasi_password){
            session()->flash('message', 'Password baru dan konfirmasi password tidak sama');
        }else{
            $params = json_encode([
                'id' => $request->input('id'),
                'password' => $password_lama,
                'newPassword' => $password_baru
            ]);

            $link='user/updatepassword';
            $response = Http::put($link, $params);
            $result = $response->json();
            if ($response->status() == 400) {
        session()->flash('message', 'Password lama tidak sesuai');
        return back();
        } elseif ($response->status() == 200) {
            // Siapkan freeText untuk log
            $freetext = json_encode([
                'act' => 'ganti password admin faskes',
                'status' => 'sukses',
                'username' => $request->input('username'),
                'puskesmas' => $request->input('puskesmasName')
            ]);
            $date = now()->format('Y-m-d H:i:s'); // Menggunakan Carbon untuk format tanggal
            $logParams = json_encode([
                'puskesmasId' => $request->input('puskesmasId'),
                'description' => 'GANTI PASSWORD ADMIN FASKES',
                'freeText' => $freetext,
                'loggerDatetime' => $date
            ]);

            $logLink = 'logger/create';
            $responselog = Http::post($logLink, $logParams);

            // Periksa apakah permintaan log berhasil
            if ($responselog->successful()) {
                session()->flash('message', '1'); // Pesan sukses
            } else {
                session()->flash('message', 'Server error'); // Pesan error
            }
    }
        
        }
    
    }

    public function logout(Request $request)
    {
        $freetext = json_encode([
            'act' => 'logout',
            'status' => 'sukses',
            'username' => $request->input('username'),
            'puskesmas' => $request->input('puskesmasName')
        ]);

        $date = now()->format('Y-m-d H:i:s'); // Menggunakan Carbon untuk format tanggal
        $logParams = json_encode([
                'puskesmasId' => $request->input('puskesmasId'),
                'description' => 'LOGOUT ADMIN FASKES',
                'freeText' => $freetext,
                'loggerDatetime' => $date
            ]);

        $logLink = 'logger/create';
        $responselog = Http::post($logLink, $logParams);
    }
    

    public function profile(Request $request)
    {
        
        $limit    = 100;
		$page     = 1;
		$search   = '';
		$url      = env("base_url") . "usersubs/getchildbykeyword?parentid=" . session('puskesmasId') . '&search='.$search .'&page='.$page .'&limit='.$limit;
		$response = Http::withHeaders(['Authorization' => session('token')])->get($url);
		$res	  = json_decode($response);
		foreach ($res->content as $row) {
			if ($row->id == $request->userId) {
				$result		= $row;
			}
		}
        

        // Poli
        $url = env("base_url") . "poli/getall?puskesmasId=" . session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $poli = $response->json();
        // dd($poli);
        $data = [
            'name'          => $request->input('name'),
            'role'          => $request->input('role'),
            'puskesmasid'   => $request->input('puskesmasid'),
            // 'puskesmasname' => $request->input('puskesmasname'),
            'status'        => $request->input('status'),
            'privilege'     => $request->input('privilege'),
            'educations'    => $this->collectiveService->getAllEducation(),
            'position'      => $this->collectiveService->getAllPosition(),
            'structural'    => $this->collectiveService->getAllStructuralPosition(),
            'employment'    => $this->collectiveService->getAllEmploymentStatus(),
            'rank'          => $this->collectiveService->getAllRank(),
            'poli'          => $poli
        ];
       
        
		
        return view('adm-faskes/profile', compact('data'));
    }

    
}

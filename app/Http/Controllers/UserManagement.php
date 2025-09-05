<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\CollectiveService;

class UserManagement extends Controller
{
    protected $collectiveService;

	public function __construct(CollectiveService $collectiveService)
    {
        $this->collectiveService = $collectiveService;
    }
   
   public function index()
    {
        $data = [
            'name'          => session('name'),
            'role'          => session('role'),
            'puskesmasid'   => session('puskesmasId'),
            'puskesmasname' => session('puskesmasName'),
            'status'        => session('status'),
            'privilege'     => session('privilege'),
            'page'          => 'user_management',
            'title'         => 'HMSoft - User Management'
        ];
        
       

        //  Ambil parameter dan set default jika tidak ada input
         $limit = $request->limit ?? 10;
         $page = $request->page ?? 1;
         $search = urlencode($request->search ?? '');
 
         // Buat URL API
         $url = env("base_url") . "usersubs/getchildbykeyword?parentid=" . session('puskesmasId') . '&search='.$search .'&page='.$page .'&limit='.$limit;
        //  dd($url);
 
         // Kirim request API dan decode hasilnya
         $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        //  dd($response);
         $data = [
             'content' => $response->json()['content'] ?? [],
             'totalElements' => $response->json()['totalElements'] ?? 0,
             'totalPages' => $response->json()['totalPages'] ?? 0,
         ];
        //  dd($data);

        
 
         // Return ke view dengan data
         return view('user-management.index', compact('data'));
    }


    public function tambahuser()
    {
       
     

        $url = env("base_url") . "poli/getall?puskesmasId=" . session('puskesmasId');
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $poli = $response->json();
        // dd($response->json());
        $data = [
            'educations'    => $this->collectiveService->getAllEducation(),
            'position'      => $this->collectiveService->getAllPosition(),
            'structural'    => $this->collectiveService->getAllStructuralPosition(),
            'employment'    => $this->collectiveService->getAllEmploymentStatus(),
            'rank'          => $this->collectiveService->getAllRank(),
            'poli'          => $poli
        ];
        // dd($data['position']);
        
        
        return view('tambahuser.index', compact('data','response'));
    }




    public function submit_data_general(Request $request)
    {
        $ktp	= '';
		$surat	= '';

		// Role
		$roles	= [];
		$role	= $request->input('role');
		if (!empty($role)) {
			for ($i = 0; $i < count($role); $i++) {
				array_push($roles, $role[$i]);
			}
		}
            $surat = $request->input('tempsurat');
            $ktp = $request->input ('tempktp');
        $data = [
            'typeForm'      =>$request->input('form'),
            'id'            =>$request->input('id'),
            'username'      =>$request->input('username'),
            'password'      =>$request->input('password'),
            'noktp'         =>$request->input('noktp'),
            'ktp'           => $ktp,
            'surat'         => $surat,
            'nip'           =>$request->input('nip'),
            'nama'          =>$request->input('nama'),
            'email'         =>$request->input('email'),
            'nohp'          =>$request->input('nohp'),
            'tempatlahir'   =>$request->input('tempatlahir'),
            'tanggallahir'  =>$request->input('tanggallahir'),
            'kelamin'       =>$request->input('kelamin'),
            'poli'          =>$request->input('poli'),
            'role'          => $roles,
        ];

        
        // dd($data);
        session(['createuserumum' => $data]); // Menyimpan data ke session
        return $data;
    }

    public function submit_data_pendidikan()
    {
        $data = [
            'pendidikan' => request('pendidikan'),
            'universitas' => request('universitas'),
            'fakultas'   => request('fakultas'),
            'prodi'      => request('prodi'),
            'tahunlulus' => request('tahunlulus')
        ];

        session(['createuserpendidikan' => $data]); // Menyimpan data ke session
       return $data; // Mengembalikan data dalam format JSON
    }

    public function submit_data_user(Request $request)
    {
        

        // Mengatur $id berdasarkan session 'typeForm'
        $id = ($request->session()->get('createuserumum.typeForm') == 'create') ? 0 : $request->session()->get('createuserumum.id');

        // Mendapatkan semua data dari session 'createuserumum' dan 'createuserpendidikan'
        $data = [
            'id'                    => $id,
            'parentId'              => session('userId'), // Sesuaikan variabel ini
            'fullname'              => $request->session()->get('createuserumum.nama'),
            'email'                 => $request->session()->get('createuserumum.email'),
            'password'              => $request->session()->get('createuserumum.password'),
            'phone'                 => $request->session()->get('createuserumum.nohp'),
            'status'                => 0, // Default value
            'gender'                => $request->session()->get('createuserumum.kelamin'),
            'ktp'                   => $request->session()->get('createuserumum.ktp'),
            'nip'                   => $request->session()->get('createuserumum.nip'),
            'approvalLetter'        => $request->session()->get('createuserumum.surat'),
            'nik'                   => $request->session()->get('createuserumum.noktp'),
            'username'              => $request->session()->get('createuserumum.username'),
            'birthPlace'            => $request->session()->get('createuserumum.tempatlahir'),
            'birthDate'             => !empty($request->session()->get('createuserumum.tanggallahir')) 
                                    ? date('Y-m-d', strtotime($request->session()->get('createuserumum.tanggallahir'))) 
                                    : "",
            'privilege'             => $request->session()->get('createuserumum.role'),
            'poliId'                => !empty($request->session()->get('createuserumum.poli')) 
                                    ? $request->session()->get('createuserumum.poli') 
                                    : 0,
            'education'             => !empty($request->session()->get('createuserpendidikan.pendidikan')) 
                                    ? $request->session()->get('createuserpendidikan.pendidikan') 
                                    : '',
            'university'            => $request->session()->get('createuserpendidikan.universitas'),
            'faculty'               => $request->session()->get('createuserpendidikan.fakultas'),
            'studyProgram'          => $request->session()->get('createuserpendidikan.prodi'),
            'graduationYear'        => $request->session()->get('createuserpendidikan.tahunlulus'),
            'position'              => $request->input('jabatan') ?? '',
            'tmtPosition'           => !empty($request->input('tmtjabatan')) 
                                    ? date('Y-m-d', strtotime($request->input('tmtjabatan'))) 
                                    : "",
            'structuralPosition'    => $request->input('jabatanstruktural') ?? '',
            'tmtStructuralPosition' => !empty($request->input('tmtjabatanstruktural')) 
                                    ? date('Y-m-d', strtotime($request->input('tmtjabatanstruktural'))) 
                                    : "",
            'employmentStatus'      => $request->input('statuskepegawaian') ?? '',
            'tmtEmploymentStatus'   => !empty($request->input('tmtstatuskepegawaian')) 
                                    ? date('Y-m-d', strtotime($request->input('tmtstatuskepegawaian'))) 
                                    : "",
            'rank'                  => $request->input('pangkat') ?? '',
            'tmtRank'               => !empty($request->input('tmtpangkat')) 
                                    ? date('Y-m-d', strtotime($request->input('tmtpangkat'))) 
                                    : "",
            'yearOfService'         => $request->input('tahunmasakerja'),
            'monthOfService'        => $request->input('bulanmasakerja'),
            'workplace'             => $request->input('tempatkerja') ?? '',
            'workplaceDescription'  => $request->input('deskripsi'),
            'startWorking'          => !empty($request->input('mulaikerja')) 
                                    ? date('Y-m-d', strtotime($request->input('mulaikerja'))) 
                                    : ""
        ];

        // Mengirim data ke API
        $url = 'usersubs/childcreateupdate'; // Sesuaikan endpoint
        $response = Http::post($url, $data);

        // Mengecek respon API
        if ($response->successful()) {
            return response()->json(['message' => 'success']);
        } else {
            $message = $response->json('messages.0') ?? 'Gagal menambahkan data';
            return response()->json(['message' => $message]);
        }


    }
}

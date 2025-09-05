<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    // Method untuk menampilkan halaman login
    public function index()
    {
        return view('login.index', [
            'title' => 'Login'
        ]);
    }


    public function authenticate(Request $request)
    {

        $credentials = $request->validate([
            'email'    => 'required|email:dns',
            'password' => 'required'
        ]);

        $username = $request->input('email');
        $password = $request->input('password');

        $url = env("base_url") . "usersubs/validation";
        $response = Http::post($url, [
            'username' => $username,
            'password' => $password
        ]);

        if ($response->successful()) {
            $data = $response->json();

            if (empty($data) || !is_array($data)) {
                return back()->with('loginError', 'Data login tidak valid atau tidak ada');
            }

            
            
        if (!empty($data['token'])) {
            session([
				'name' => $data['name'] ?? 'Guest',
                'role' => $data['role'],
                'token' => $data['token'],
                'puskesmasId' => $data['puskesmas']['id'],
                'poliId'      => $data['puskesmas']['poli']['id'] ??null,  
                'privilege' => $data['privilege'],
                'user' => $data['user'],
                'id_user'=> $data['user']['id'],
                'puskesmasName' => $data['puskesmas']['puskesmasName'], 
                'username' => $data['user']['username'],
                'puskesmas' => $data['puskesmas'],
                'puskesmasCode' => $data['puskesmas']['puskesmasCode'],
                'detail' => empty($data['detail']) ? '' : $data['detail']
            ]);

            $freetext = json_encode([
                'act' => 'login',
                'status' => 'sukses',
                'username' => $username,
                'fullname' => $data['name'],
                'puskesmas' => $data['puskesmas']['puskesmasName'],
            ]);

            $date = now()->format("Y-m-d H:i:s");
            $params = [
                'puskesmasId' => $data['puskesmas']['id'],
                'description' => "LOGIN Dash Landing Page",
                'freeText' => $freetext,
                'loggerDatetime' => $date
            ];
            return redirect('dashboard');
        }        
        
        }

        // Jika login gagal, kembalikan pesan error
        return back()->with('alertFailed', 'Login failed!');
    }

    
    public function verifEmail($email = null, $key = null)
    {
            
            $link = 'usersubs/isused?email=' . $email . '&key=' . $key;
            $response = Http::get($link);
        
            if ($response->body() == 'false') {
                $link = 'usersubs/emailvalidation?email=' . $email . '&key=' . $key;
                $response2 = Http::put($link);

                if ($response2->status() == 200) {
                    $status = 'sukses';
                    $message = $this->alertSuccess('Email Anda berhasil diverifikasi, silakan login');
                } else {
                    $status = 'gagal';
                    $message = $this->alertDanger('Sistem sedang mengalami gangguan');
                }

                return view('logintempt', [
                    'message' => $message,
                    'page' => 'login',
                    'title' => 'HMSoft - Login'
                ]);

            } else {
                $freetext = json_encode([
                    'act' => 'User baru sudah pernah verifikasi email landing page',
                    'status' => 'Used',
                    'key' => $key,
                    'response_cek_verif' => $response->body()
                ]);

                $date = now();
                $params = json_encode([
                    'puskesmasId' => '0',
                    'description' => 'USER BARU SUDAH PERNAH VERIFIKASI EMAIL LANDING PAGE',
                    'freeText' => $freetext,
                    'loggerDatetime' => $date
                ]);

                $link = 'logger/create';
                $responselog = Http::post($link, $params);
                return view('logintempt', [
                    'message' => $this->alertDanger('Email sudah pernah diverifikasi, silakan login'),
                    'page' => 'login',
                    'title' => 'HMSoft - Login'
                ]);
            }
    }



    private function alertSuccess($message)
    {
        return "<div class='alert alert-success'>{$message}</div>";
    }

    private function alertDanger($message)
    {
        return "<div class='alert alert-danger'>{$message}</div>";
    }

    public function forget_pass()
    {
        return view('resetpasstempt', [
            'page' => 'reqresetpassword',
            'title' => 'HMSoft - Reset Password'
        ]);
    }


    
    public function submitReqResetPass(Request $request)
    {
        $email = $request->input('email');
        $response = Http::post('usersubs/forgotpassword', ['email' => $email]);

        if ($response->status() == 400) {
            Http::post('logger/create', [
                'puskesmasId' => 0,
                'description' => 'Request Reset password login Landing Page',
                'freeText' => json_encode(['email' => $email, 'status' => '400 BAD REQUEST']),
                'loggerDatetime' => now()
            ]);

            return view('logintempt', [
                'message' => '400 BAD REQUEST',
                'page' => 'reqresetpassfail',
                'title' => 'HMSoft - Reset Password'
            ]);

        } elseif ($response->status() == 200) {
            Http::post('logger/create', [
                'puskesmasId' => 0,
                'description' => 'Request Reset password login Landing Page',
                'freeText' => json_encode(['email' => $email, 'status' => '200 OK']),
                'loggerDatetime' => now()
            ]);

            return view('login.index', [
                'message' => 'Silakan buka email Anda untuk konfirmasi reset password.',
                'page' => 'reqresetpasssuccess',
                'title' => 'HMSoft - Reset Password'
            ]);

        } else {
            Http::post('logger/create', [
                'puskesmasId' => 0,
                'description' => 'Request Reset password login Landing Page',
                'freeText' => json_encode(['email' => $email, 'status' => $response->status()]),
                'loggerDatetime' => now()
            ]);

            return view('login.index', [
                'message' => 'Server Error',
                'page' => 'reqresetpassfail',
                'title' => 'HMSoft - Reset Password'
            ]);
        }
    }

    
    public function logout(Request $request)
    {
        Auth::logout(); 
        $request->session()->invalidate(); 
        $request->session()->regenerateToken(); 

        return response()->json(['message' => 'Logged out successfully'], 200);
    }


    public function changePassword(Request $request)
    {
        $request->validate([
            'currentPassword' => 'required',
            'newPassword' => 'required|min:6|confirmed', // Pastikan password baru dikonfirmasi
        ]);

        $user = Auth::user();

        // Cek apakah password saat ini benar
        if (!Hash::check($request->currentPassword, $user->password)) {
            return back()->withErrors(['currentPassword' => 'Password saat ini salah.']);
        }

        // Ubah password
        $user->password = Hash::make($request->newPassword);
        $user->save();

        return redirect()->back()->with('message', 'Password berhasil diubah.');
    }

    

}


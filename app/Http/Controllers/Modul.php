<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;

class Modul extends Controller
{
    public function index(Request $request)
    {
        $body = [
            "header" => [
                "activityid" => "Get Menu",
                "ssid" => "508c924d9db04db2bda20a2cb5946698",
                "userid" => "83a8abc165e8a47ac34362fbd57f5f05",
                "orgid" => "508c924d9b04db2bda20a2cb5946698"
            ],
            "payload" => new \stdClass() // Mengirimkan payload kosong
        ];

        $link = env("base_url_test")."/menu";
        $response = Http::withHeaders([])->post($link,$body);
        // dd($link);
        $result = $response->json();
        $menu = $result['payload']['Menu'];
        // dd($menu);
        
        return view('modul.index',compact('result','menu'));
    }

    public function create_modul(Request $request)
    {
        $selectedMenus = $request->input('menu', []);
        $selectedSubMenus = $request->input('subMenu', []);
        $selectedSubSubMenus = $request->input('subSubMenu', []);
        $selectedSubSubSubMenus = $request->input('subSubSubMenu', []);
        // dd($request->all());
        
        $params = [
            'menu' =>  $selectedMenus,
            'subMenu'         =>  $selectedSubMenus,
            'subSubMenu'        =>  $selectedSubSubMenus,
            'subSubSubMenu'      =>  $selectedSubSubSubMenus,
        ];

        $menuids = [
            
        ];

        $url = env("base_url_api")."/modul/create";
			$response = Http::post($url, [
				'header' => [
					'activityid' => "Create/Update Modul",
					'ssid' => "",
					'userid' => "",
					'orgid' => "",
				],
				'payload' => [
					'code' => $username,
					'name' => $password,
					'info' => $password,
					'status' => $password,
					'menuids' => $menuids,
				]
			]);
		$data2= = $response->json();
        
    }
}

<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CollectiveService
{
    public function getallstructuralposition()
    {
        $link = env("base_url") . 'structuralposition/getall/';        
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get($link);
        $result = $response->json();
        $data=[];
		if(!empty($result)){
			foreach ($result as $key => $value) {
                $isi = [
                    [
                        "id" => $value['id'],
                        "name" => $value['structuralPositionName'],
                        "status" => $value['status'],
                    ]
                ]; 
                $data = array_merge($data, $isi);				 
			}  
		}

        return $data;
    }

    public function getAllEducation()
    {
        $link = env("base_url") . 'education/getall/';        
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get($link);
        $result = $response->json();
        $data=[];
		if(!empty($result)){
			foreach ($result as $key => $value) {
                $isi = [
                    [
                        "id" => $value['id'],
                        "name" => $value['educationLevel'],
                        "status" => $value['status'],
                    ]
                ]; 
                $data = array_merge($data, $isi);				 
			}  
		}

        return $data;
    }

    public function getallemploymentstatus()
    {
        $link = env("base_url") . 'employmentstatus/getall/';        
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get($link);
        $result = $response->json();
        $data=[];
		if(!empty($result)){
			foreach ($result as $key => $value) {
                $isi = [
                    [
                        "id" => $value['id'],
                        "name" => $value['employmentStatusName'],
                        "status" => $value['status'],
                    ]
                ]; 
                $data = array_merge($data, $isi);				 
			}  
		}

        return $data;
    }

    public function getallrank()
    {
        $link = env("base_url") . 'rank/getall/';        
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get($link);
        $result = $response->json();
        $data=[];
		if(!empty($result)){
			foreach ($result as $key => $value) {
                $isi = [
                    [
                        "id" => $value['id'],
                        "name" => $value['rankName'],
                        "status" => $value['status'],
                    ]
                ]; 
                $data = array_merge($data, $isi);				 
			}  
		}

        return $data;
    }

    public function getallposition()
    {
        $link = env("base_url") . 'position/getall/';        
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->get($link);
        $result = $response->json();
        $data=[];
		if(!empty($result)){
			foreach ($result as $key => $value) {
                $isi = [
                    [
                        "id" => $value['id'],
                        "name" => $value['positionName'],
                        "status" => $value['status'],
                    ]
                ]; 
                $data = array_merge($data, $isi);				 
			}  
		}

        return $data;
    }
}
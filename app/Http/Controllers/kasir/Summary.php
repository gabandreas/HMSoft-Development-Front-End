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

class Summary extends Controller
{
    public function summary(Request $request)
    {
        $url = env("base_url") . "poli/getall?puskesmasId=" . session('puskesmasId');        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $poli = $response->json();
        
        $url = env("base_url") . "doctor/puskesmasId=" . session('puskesmasId');        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $dokter = $response->json();
        
        $url = env("base_url") . "insurance/getbytype?puskesmasid=" . session('puskesmasId').'&insurancetype=';        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $penjamin = $response->json();
        
        $url = env("base_url") . "shift/shift-bill?page=1&limit=100" ;        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $shift = $response->json();
        $shift = $response['payload'];
        // dd($shift);

        $start = '1900-01-01';
		$end = '3000-01-01';

        if (!empty($request->input("dari"))) {
			$start =($request->input("dari"));
		}
		if (!empty($request->input("sampai"))) {
			$end = ($request->input("sampai"));
		}

        if (!empty($request->input("dari")) && !empty($request->input("sampai"))) {
			$link = 'shift/shift-bill?page=1&limit=100' .'&startDate=' . $start . '&endDate=' . $end;
		} else {
			$link = 'shift/shift-bill?page=1&limit=100';
		}
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $data_tables = $response['payload']['historySummary'];
        // dd($data_tables);

        $dataCollection = collect($data_tables); 
        // dd($dataCollection);
        $object = $this->paginate($dataCollection);
        $object->withPath('/report/summary');

        return view('kasir/summary',compact('object','shift'));
    }

    public function updateStatus()
    {
        $url = env("base_url") . "shift/start-stop-shift";
        $token = session('token');
        $response = Http::withHeaders(['Authorization' => $token])->get($url);
        $shift = $response->json();

        if ($shift && strtolower($shift['status']) != 'open') {
            $url = env("base_url") . "shift/start-stop-shift"; 
            $response = Http::withHeaders(['Authorization' => $token])
                            ->post($url, ['status' => 'open']);  
            
            $shift = $response->json();
            
            if ($shift['status'] == 'open') {
                return response()->json(['success' => true, 'message' => 'Shift telah dimulai', 'status' => 'open']);
            }
        }

        return response()->json();
    }

    public function closeShift(Request $request)
    {
        // Periksa apakah parameter action ada
        \Log::info('Data request:', $request->all());

        // Validasi jika diperlukan
        $request->validate([
            'action' => 'required|in:close',
        ]);

        // Proses untuk menutup shift
        if ($request->action === 'close') {
            $token = session('token');
            $url = env('base_url') . 'shift/start-stop-shift';

            $response = Http::withHeaders(['Authorization' => $token])->post($url, [
                'action' => 'close',
            ]);

            // Periksa response dari API
            if ($response->successful()) {
                return response()->json(['status' => 'closed']);
            } else {
                return response()->json(['status' => 'failed', 'message' => $response->json()], 400);
            }
        }
    }

    public function toggleShiftStatus(Request $request)
    {
        // Pastikan data shift diambil berdasarkan sesi atau parameter lain
        $shift = Shift::find($request->shiftId);
    
        if ($shift) {
            // Toggle status
            $shift['status'] = strtolower($shift['status']) == 'closed' ? 'Open' : 'Closed';
            $shift->save();
    
            return response()->json([
                'success' => true,
                'status' => $shift['status']
            ]);
        }
    
        return response()->json(['success' => false, 'message' => 'Shift not found'], 404);
    }
    

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
}

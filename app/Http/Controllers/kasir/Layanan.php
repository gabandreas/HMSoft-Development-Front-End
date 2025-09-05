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

class Layanan extends Controller
{
    public function index(Request $request)
    {
        $typeUrl = env("base_url") . "billtype/getactivepoli/puskesmasid=" . session('puskesmasId');
        $typeResponse = Http::withHeaders(['Authorization' => session('token')])->get($typeUrl);
        $typeResult = $typeResponse->json();
        $typeList = $typeResult['content'] ?? [];

        $searchTerm = $request->input('search', '');
        $searchTerm = str_replace(["'", '"', ' '], ['_', '_', '_'], $searchTerm);
        $search = !empty($searchTerm) ? "/search={$searchTerm}" : '';

        $start = $request->input('start', 0);
        $limit = $request->input('length', $request->input('entries', 10)); // Default 10 jika tidak ada input
        $page = ($start == 0) ? 1 : (($start / $limit) + 1);

        $sort = $request->input('sort', '0'); 

        $type = $request->input('type', 'All');
        $type = str_replace(' ', '_', $type);
        
        $url = env("base_url") . "bill/outpatient/puskesmasid=".session('puskesmasId').'/sort='.$sort. $search . '/page='.$page.'/limit='.$limit.'/?type='.$type;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result = $response->json();
        $data = $result['content'];
        
        $dataCollection = collect($data);
        $object = $this->paginate($dataCollection);
        $object->withPath('/kasir/daftar_pembayaran');

        $sortOptions = [
            '0' => 'Tanggal Tagihan ASC',
            '1' => 'Tanggal Tagihan DESC',
            '2' => 'Jumlah Tagihan ASC',
            '3' => 'Jumlah Tagihan DESC',
            '4' => 'Asuransi ASC',
            '5' => 'Asuransi DESC',
            '6' => 'Nama Poli ASC',
            '7' => 'Nama Poli DESC',
        ];
        $selectedSort = $sort;

        $entriesOptions = [10, 20, 50, 100]; // Tambahkan opsi jumlah data
        $selectedEntries = $limit;

        return view('kasir/daftar_pembayaran', compact('data', 'object', 'type', 'typeList', 'sortOptions', 'selectedSort', 'searchTerm', 'entriesOptions', 'selectedEntries'));
    }


    public function detail_daftar_pembayaran($bill_id)
    {   
        $url = env("base_url") . "bill/poliqueueobat=".$bill_id;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result1 = $response->json();
        $data['rajal_obat'] = [];
        $data['rajal_obat'] = $result1;
        // dd($result1);
            if (!empty($data['rajal_obat'])) {
                $detail = $data['rajal_obat']['detail'];
                if($detail != null){
                    foreach ($detail as $key => $detail2) {
                        $detail2 = $detail2['detail'];
                        // dd($detail2);
                        foreach($detail2 as $key => $value){
                            $array['tebus_luar'] = $value['tebus_luar'];
                            $array['billDetailId'] = $value['billDetailId'];
                            $array['mixture'] = $value['mixture'];
                            $array['billName'] = $value['billName'];
                            $array['qty'] = $value['qty'];
                            $array['dimension_name'] = $value['dimension_name'];
                            $array['signa'] = $value['signa'];
                            $array['howtouse'] = $value['howtouse'];
                            $data['rajal_obat'][] = $array;
                        }
                    }
                    
                }
                
            }
        
        $url = env("base_url") . "bill/poliqueue=". $bill_id;
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $result2 = $response->json();
        $data['rajal'] = $result2;
        // dd($result2);
            if (!empty($data['rajal'])) {
                $url = env("base_url") . "patient/id=". $data['rajal']['patientId'];
                $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
                $result3 = $response->json();
                $data['patient'] = $result3;
                // dd($result3);
            }

        return view('kasir/detail_rawat_jalan',compact('data','bill_id','detail'));
    }

    public function show_cetak($id)
    {
       
        $baseUrl = env("base_url");
        $token = session('token');
        // Get bill details
        $billUrl = "{$baseUrl}bill/poliqueue={$id}";
        $billResponse = Http::withHeaders(['Authorization' => $token])->get($billUrl);
        $billData = $billResponse->json();

        if (!empty($billData)) {
            // Get patient details
            $patientUrl = "{$baseUrl}patient/id={$billData['patientId']}";
            $patientResponse = Http::withHeaders(['Authorization' => $token])->get($patientUrl);
            $patientData = $patientResponse->json()[0];

            $details = $billData['detail'];
            $htmlHarga = '';

            foreach ($details as $detail) {
                $innerDetails = $detail['detail'];
                $input = [];

                foreach ($innerDetails as $innerDetail) {
                    $htmlPotongan = $innerDetail['potongan'] != 0
                        ? '<div class="form-group row">
                                <label for="inputKTP" class="col-sm-4 col-form-label label-form">' . $innerDetail['keterangan'] . '</label>
                                <div class="col-sm-8 form-field">-' . number_format($innerDetail['potongan'], 2, '.', ',') . '</div>
                        </div>'
                        : '';

                    $htmlDetail = '<div class="form-group row">
                                    <label for="inputKTP" class="col-sm-4 col-form-label label-form" style="margin: 0px;">' . $innerDetail['billName'] . '</label>
                                    <div class="col-sm-8 form-field" style="margin: 0px;">' . 
                                    number_format($innerDetail['total'], 2, '.', ',') . 
                                    '</div>
                                </div>' . $htmlPotongan;

                    $input[] = $htmlDetail;
                }

                $htmlHarga .= '<hr><div class="form-group row">
                                    <label for="inputKTP" class="col-sm-4 col-form-label label-form ">' . str_replace('_', ' ', $detail['type']) . '</label>
                            </div>';

                foreach ($input as $htmlInput) {
                    $htmlHarga .= $htmlInput;
                }
            }

            $village = $patientData['village'] !== '-' ? $patientData['village'] : $patientData['villageDiff'];

            $html['action'] = '';
            $html['body'] = '
                <div class="form-group" id="messages" style="display: none"></div>
                <div class="form-group row">
                    <label for="inputKTP" class="col-sm-4 col-form-label label-form">TANGGAL TRANSAKSI</label>
                    <div class="col-sm-8 form-field">: ' . date("d-m-Y") . '</div>
                </div>
                <div class="form-group row">
                    <label for="inputKTP" class="col-sm-4 col-form-label label-form">ID TAGIHAN</label>
                    <div class="col-sm-8 form-field">: ' . $billData['billId'] . '</div>
                </div>
                <div class="form-group row">
                    <label for="inputKTP" class="col-sm-4 col-form-label label-form">TANGGAL TAGIHAN</label>
                    <div class="col-sm-8 form-field">: ' . date("d-m-Y", strtotime($billData['billDate'])) . '</div>
                </div>
                <div class="form-group row">
                    <label for="inputKTP" class="col-sm-4 col-form-label label-form">STATUS TAGIHAN</label>
                    <div class="col-sm-8 form-field">: ' . str_replace('_', ' ', $billData['status']) . '</div>
                </div>
                <div class="form-group row">
                    <label for="inputKTP" class="col-sm-4 col-form-label label-form ">NAMA PASIEN</label>
                    <div class="col-sm-8 form-field">: ' . $patientData['patientName'] . '</div>
                </div>
                <div class="form-group row">
                    <label for="inputKTP" class="col-sm-4 col-form-label label-form">KELURAHAN/DESA</label>
                    <div class="col-sm-8 form-field">: ' . $village . '</div>
                </div>
                <hr/>
                <div class="form-group row">
                    <div class="col-sm-4 text-pink label-form">Pembayaran</div>
                    <div class="col-sm-8 text-pink label-form">Harga Layanan</div>
                </div>
                <div class="clearfix-20"></div>' 
                . $htmlHarga . '
                <hr/>
                <div class="form-group row">
                    <div class="col-sm-4 text-pink label-form">TOTAL</div>
                    <div class="col-sm-8 text-pink label-form">' . number_format($billData['grandtotal'], 2, '.', ',') . '</div>
                </div>';

            $html['footer'] = '
                <div class="col-lg-12 text-center form-footer text-center">
                    <a href="#" class="btn btn-cetak" data-dismiss="modal">Kembali</a>
                    <button type="button" name="SUBMIT" class="btn btn-ijo ml-2" onclick="show_print(\'' . $billData['billId'] . '\')"><i class="fa fa-print"></i> Cetak</button>
                </div>';
        } else {
            $html['body'] = 'Data tidak ditemukan';
        }

        return response()->json($html);
    }

   
    

    public function riwayat_pembayaran(Request $request)
    {
        $typeUrl = env("base_url") . "billtype/getactivepoli/puskesmasid=" . session('puskesmasId');
        $typeResponse = Http::withHeaders(['Authorization' => session('token')])->get($typeUrl);
        $typeResult = $typeResponse->json();
        $typeList = $typeResult['0'] ?? [];
        // dd($typeList);

        $searchTerm = $request->input('search', '');
        $searchTerm = str_replace(["'", '"', ' '], ['_', '_', '_'], $searchTerm);
        $search = !empty($searchTerm) ? "/search={$searchTerm}" : '';

        $entries = $request->input('entries', 10);
        $start = $request->input('start', 0);
        $limit = $entries;
        $page = ($start == 0) ? 1 : (($start / $limit) + 1);

        $sort = $request->input('sort', '0'); 
        $type = $request->input('type', 'All');
        $type = str_replace(' ', '_', $type);

        $sortOptions = [
            '0' => 'Tanggal Tagihan ASC',
            '1' => 'Tanggal Tagihan DESC',
            '2' => 'Jumlah Tagihan ASC',
            '3' => 'Jumlah Tagihan DESC',
            '4' => 'Asuransi ASC',
            '5' => 'Asuransi DESC',
            '6' => 'Nama Poli ASC',
            '7' => 'Nama Poli DESC',
        ];
        $selectedSort = $sort;
        
        $entriesOptions = [10, 20, 50, 100]; // Tambahkan opsi jumlah data

        //DATATABLES
        $url = env("base_url") . "bill/history/outpatient/puskesmasid=" . session('puskesmasId') ."/sort={$sort}{$search}/page=1/limit=100/?type={$type}";        
        $response = Http::withHeaders(['Authorization' => session('token')])->get($url);
        $data = $response->json();
        $data = $response['content'];  
        // dd($data);

        $dataCollection = collect($data); 
        // dd($dataCollection);
        $object = $this->paginate($dataCollection);
        $object->withPath('/kasir/riwayat_pembayaran');

        return view('kasir/riwayat_pembayaran',(compact('object', 'type', 'typeList', 'sortOptions','sort','entries','searchTerm','entriesOptions',)));
    }

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
}

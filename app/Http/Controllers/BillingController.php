<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BillingController extends Controller
{
    public function index()
    {
        $url = 'history-billing';
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->post(env("base_url"). $url, [
            'puskesmasId'	=> session('puskesmasId'),
			'pageNumber'	=> 1,
			'limit'			=> 10
        
        ]);
        
        $history_billing = $response->json();
        // dd($response->json());
        
        
       
        $url = 'list-billing';
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->post(env("base_url"). $url, [
            'puskesmasId'	=> session('puskesmasId'),
			
        
        ]);
        
        $list_billing = $response->json();
        // dd($response->json());
        // dd($history_billing, $list_billing);
        return view('billing.index', [
            'history_billing' => $history_billing,
            'list_billing' => $list_billing
        ]);        
        
        
    }

    public function activate()
    {
        // Activate Now
            $response = Http::withHeaders([
                'Authorization' => session('token')
            ])->post(env('API_URL') . '/activate-now', [
                'puskesmasId'     => session('puskesmasId'),
                'numberOfMonths'  => 1,
                'subcriptionType' => 'Monthly',
                'total'           => 10000,
            ]);
        
            $activate_now = $response->json();
        
            // List Billing
            $response = Http::withHeaders([
                'Authorization' => session('token')
            ])->post(env('API_URL') . '/list-billing', [
                'puskesmasId' => session('puskesmasId')
            ]);
        
            $list_billing = $response->json();
        
            // Process data for view
            $data = $list_billing['status']['statusCode'] == '000' ? $list_billing['payload'][0] : null;
        
            return view('billing.index', [
                'status'      => $activate_now['status']['statusCode'] == '000' ? 'success' : 'failed',
                'subTotal'    => $data ? number_format($data['amount']) : 0,
                'total'       => $data ? number_format($data['amount'] * 1.1) : 0,
                'invoice'     => $data ? $data['invoiceNumber'] : '-',
                'description' => $data ? $data['serviceName'] . ' (' . $data['periode'] . ')' : '-',
            ]);
   
  }

    public function invoice(Request $request)
    {
        // Kirim request ke API untuk melakukan pembayaran
        $response = Http::withHeaders([
            'Authorization' => session('token')
        ])->post(env('API_URL') . '/pay-now', [
            'puskesmasId'   => session('puskesmasId'),
            'invoiceNumber' => $request->input('invoice')
        ]);

        $result = $response->json();

        // Periksa status API dan proses hasil
        if ($result['status']['statusCode'] == '000') {
            $subTotal    = $result['payload']['subTotal'];
            $total       = $result['payload']['grandTotal'];
            $invoice     = $result['payload']['invoiceNumber'];
            $description = $result['payload']['billingDetail'][0]['description'];
        } else {
            $subTotal    = 0;
            $total       = 0;
            $invoice     = '-';
            $description = '-';
        }

        // Return data dalam bentuk JSON
        return response()->json([
            'subTotal'    => number_format($subTotal),
            'total'       => number_format($total),
            'invoice'     => $invoice,
            'description' => $description,
            'paySubTotal' => $subTotal,
            'payTotal'    => $total,
        ]);
    }

    public function redirectPayment(Request $request)
        {
            $data = $request->all(); // Ambil seluruh input dari request
            $orderId = $data['orderId'];
            $payment = $data['paymentType'];
            $status = $data['transactionStatus'];

            // Proses pembayaran
            $response = Http::withHeaders([
                'Authorization' => session('token')
            ])->post(env('API_URL') . '/payment-proccess', [
                'puskesmasId'   => session('puskesmasId'),
                'invoiceNumber' => session('invoice'),
                'paymentId'     => $orderId,
                'paymentType'   => $payment,
                'paymentReff'   => ""
            ]);

            $result = $response->json();

            if (!empty($result['status']['statusCode'])) {
                if ($result['status']['statusCode'] == '000') {
                    return response()->json('success');
                } else {
                    return response()->json($result['status']['statusDesc']);
                }
            } else {
                return response()->json($result['msg']);
            }
        }


}

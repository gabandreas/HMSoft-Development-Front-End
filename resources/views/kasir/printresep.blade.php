<!DOCTYPE html>
<html lang="en">
<div class="card shadow-sm sticky-top">
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <a style="width: 20vh" onclick="printJS({ printable: 'formPrint1', type: 'html', header: '' })" class="btn btn-primary text-white float-right" style="cursor: pointer;">Print</a>
            </div>
        </div>
    </div>
</div>
<div id="formPrint1">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Resep</title>
    
        <!-- CSS -->
        <link rel="stylesheet" type="text/css" href="{{ asset('/bootstrap/css/bootstrap.min.css')}}">
        <link rel="stylesheet" type="text/css" href="{{ asset('/cashier/custom.css')}}">
        <link rel="stylesheet" href="https://printjs-4de6.kxcdn.com/print.min.css">
    
        <!-- Javascript -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <script src="https://printjs-4de6.kxcdn.com/print.min.js"></script>
    </head>
    <body>
      <div class="container-fluid">
        <div class="dashboard">
          <div class="dashboard-background-dashboard">  
            <div class="row">
              <div class="col-12">
                <table width="100%">
                  <td width="20%">
                    <img src="{{ !empty($profile['logo']) ? $profile['logo'] : asset('assets/hmsoft-logo.png') }}" alt="HMSoft" style="width: 16vw; margin-top: 1vh">
                  </td>
                  <td width="60%" class="text-center">
                        <h5 class="my-0 py-0"><b>HEALTHCARE MANAGEMENT SOFTWARE</b></h5>
                        <h5 class="my-0 py-0"><b>{{ strtoupper($profile['puskesmasName']) }}</b></h5>
                        <h5 class="my-0 py-0"><b>Alamat : {{ $profile['address'] . ', ' . $profile['city'] . ', ' . $profile['province'] }}</b></h5>
                        <h5><b>Email : {{ $profile['email'] }} Telp: {{ $profile['phone'] }}</b></h5>
                  </td>
                  <td width="20%">
                    <img src="{{ asset('/hmsoft-logo.png') }}" alt="HMSoft" style="width: 16vw; margin-top: 1vh">
                  </td>
                </table>
              </div>
              <div class="col-12">
                  <hr>
              </div>
            </div>
             <div class="row">  
              <div class="col-12">  
                <div class="group-49">
                  <div class="form-group row">
                    <div class="col-12 form-field ">
                        <div class="text-informasi text-center">Resep Obat</div>
                    </div>
                  </div>                
                  <hr>              
                  <div class="form-group row ">
                    
                  </div>
                  
                  <table class="table">
                    <thead>
                      <tr>
                        <th scope="col">No</th>
                        <th scope="col">Racikan</th>
                        <th scope="col">Nama Obat</th>
                        <th scope="col">Qty</th>
                        <th scope="col">Satuan</th>
                        <th scope="col">Signa</th>
                        <th scope="col">Aturan Pakai</th>
                        <th scope="col">Keterangan</th>
                      </tr>
                    </thead>
                    <tbody>
                        @if (!empty($detail2))
                            @foreach ($detail2 as $key => $value)
                                <tr>
                                    <th>{{ $loop->iteration }}</th>
                                    <td>{{ $value['mixture'] }}</td>
                                    <td>{{ $value['billName'] }}</td>
                                    <td>{{ $value['qty'] }}</td>
                                    <td>{{ $value['dimension_name'] }}</td>
                                    <td>{{ $value['signa'] }}</td>
                                    <td>{{ $value['howtouse'] }}</td>
                                    <td>{{ $value['keterangan'] }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr class="text-center">
                                <td colspan="8">Tidak ada data</td>
                            </tr>
                        @endif
                    </tbody>

                  </table>
                <hr/>
                <div class="form-group row">
                  <div class="col-12 form-field print-resep-label">Nama Pasien&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; : &nbsp;&nbsp;<?=$nama_pasien?></div>
                </div>
                
                <div class="form-group row">
                  <div class="col-12 form-field print-resep-label">No. RM&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; : &nbsp;&nbsp;<?=$no_rm?></div>
                </div>

                <div class="form-group row">
                  <div class="col-12 form-field print-resep-label">Dokter&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; : &nbsp;&nbsp;<?=$nama_dokter?></div>
                </div>

                <div class="form-group row">
                  <div class="col-12 form-field print-resep-label">
                    Umur&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; : &nbsp;&nbsp;{{ $umur }}
                  </div>
                </div>


                <div class="form-group row">
                  <div class="col-12 form-field print-resep-label text-right">Paraf Dokter</div>
                </div>
              </div>               
            </div> 
          </div> 
        </div> 
      </div>
    </div> 
  </body>
</div>
</html>
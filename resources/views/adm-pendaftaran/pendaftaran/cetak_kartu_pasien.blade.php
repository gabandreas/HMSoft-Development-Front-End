<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>HMSoft Cetak Kartu Pasien</title>
    
    <link rel="stylesheet" type="text/css" href="/bootstrap/css/bootstrap.min.css">
      <link rel="icon" href="/HMS-icon.png" type="image/png" sizes="16x16">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet" media="screen" />
</head> 
<body>

 <!-- Page Content -->
<div class="container-fluid">
  <section>
   
    <div class="row">
      <div class="col-md-9 offset-md-3 mt-5">
        <div class="row">
          <div class="col-md-9">
            <div class="card bg-light" > 
              <div class="card-body ">
                <div class="row pb-1">
                  <div class="col-md-2">
                    
                        
                        <div class="col-sm-12 col-form-label label-form pt-0 pb-0">
                          <img src="/qrcode.png?>" type="image/png" width="25" height="25">
                        </div>
                      
                  </div>
                  <div class="col-md-10">
                     <div class="row">
                        <label for="inputKTP" class="col-sm-9 col-form-label label-form pt-0 pb-0"><h4>{{$puskesmasname}}</h4></label>
                      </div>
                      <div class="row">
                        <label for="inputKTP" class="col-sm-9 col-form-label label-form pt-0 pb-0">{{$address}}</label>
                      </div>
                      <div class=" row">
                        <label for="inputKTP" class="col-sm-6 col-form-label label-form pt-0 pb-0">Telp {{$result['phone']}}</label>
                        <label for="inputKTP" class="col-sm-5 col-form-label label-form pt-0 pb-0 text-center"><h5 >Kartu Berobat</h5></label>
                      </div>
                  </div>
                  
                </div>
                <hr>
                <div class="row">
                  <div class="col-md-7 pr-0">
                    <div class=" row">
                        <label for="inputKTP" class="col-sm-4 col-form-label label-form  pt-0 pb-0 pr-0">No. RKM</label>
                        <div class="col-sm-7 col-form-label label-form pt-0 pb-0 pl-0">
                        : {{$result['medicalRecord']}}
                        </div>
                      </div>
                      <div class="row">
                        <label for="inputKTP" class="col-sm-4 col-form-label label-form  pt-0 pb-0 pr-0">Nama</label>
                        <div class="col-sm-7 col-form-label label-form  pt-0 pb-0 pl-0">
                        : {{$result['patientName']}}
                        </div>
                      </div>
                      <div class="row">
                        <label for="inputKTP" class="col-sm-4 col-form-label label-form  pt-0 pb-0 pr-0">Tanggal Lahir</label>
                        <div class="col-sm-7 col-form-label label-form  pt-0 pb-0 pl-0">
                        : {{$result['birthDate']}}
                        </div>
                      </div>
                      <div class="row">
                        <label for="inputKTP" class="col-sm-4 col-form-label label-form  pt-0 pb-0 pr-0">Alamat</label>
                        <div class="col-sm-7 col-form-label label-form  pt-0 pb-0 pl-0">
                         : {{$address}}
                        </div>
                      </div>
                      <hr>
                      <div class="row">
                        <label for="inputKTP" class="col-sm-12 col-form-label label-form  pt-0 pb-0 pr-0"><i>Harap membawa kartu ini pada saat berobat</i></label>
                        
                      </div>
                    </div>
                   
                    <div class="col-md-2">
                      <img src="/qrcode.png" type="image/png" width="180" height="180">
                    </div>
                  </div> 
                </div>
                 
              </div>
            </div>            
          </div>
          


        </div>
      </div>
      
     <div class="row">
      <div class="col-md-9 offset-md-3">
        <div class="row">
          <div class="col-md-9">
            <div class="card bg-light" > 
              <div class="card-body ">
                <div class="row pb-1">
                  <div class="col-md-2">
                    
                        
                        <div class="col-sm-6 col-form-label label-form pt-0 pb-0">
                          <img src="/qrcode.png" type="image/png" width="50" height="50">
                        </div>
                      
                  </div>
                  <div class="col-md-4">
                     <div class="row">
                        <label for="inputKTP" class="col-sm-12 col-form-label label-form pt-0 pb-0"><h4>{{$puskesmasname}}</h4></label>
                      </div>
                      
                  </div>
                  <div class="col-md-6">
                     
                      <div class="row">
                        <label for="inputKTP" class="col-sm-12 col-form-label label-form pt-0 pb-0">{{$address}}</label>
                      </div>
                      <div class=" row">
                        <label for="inputKTP" class="col-sm-12 col-form-label label-form pt-0 pb-0">Telp {{$result['phone']}}</label>
                       
                      </div>
                  </div>
                  
                </div>
                <hr>
                <div class="row">
                  <div class="col-md-12 pr-0">
                    <div class=" row">
                       <div class="col-sm-12 col-form-label label-form pt-0 pb-0 ">
                        * Kartu ini adalah identitas Anda sebagai pasien {{$puskesmasname}}
                        </div>
                      </div>
                      <div class=" row">
                       <div class="col-sm-12 col-form-label label-form pt-0 pb-0 ">
                        * Pemilik kartu berhak memperoleh riwayat data pemeriksaannya
                        </div>
                      </div>
                      <div class=" row">
                       <div class="col-sm-12 col-form-label label-form pt-0 pb-0 ">
                        * Kartu tidak dapat dipindah tangankan
                        </div>
                      </div>
                      <div class=" row">
                       <div class="col-sm-12 col-form-label label-form pt-0 pb-0 ">
                        * Harap segera melapor apabila kartu hilang atau pindah alamat
                        </div>
                      </div>
                      <div class=" row">
                       <div class="col-sm-12 col-form-label label-form pt-0 pb-0 ">
                        * Bila Anda menemukan kartu ini, mohon dikirimkan ke klinik
                        </div>
                      </div>





                      
                    </div>
                     
                    
                  </div> 
                   <hr>
                </div>
                 
              </div>
            </div>            
          </div>
          


        </div>
      </div>
    
    
  </section>
    
</div> 







    

 


<script src="/bootstrap/js/jquery-3.3.1.min.js"></script>
<script src="/bootstrap/js/popper.min.js"></script>
<script src="/bootstrap/js/bootstrap.min.js"></script>
<div class="container-fluid">
    <div class="dashboard">
      <div class="dashboard-background-dashboard">

    </div>
  </div>
</div>


<script type="text/javascript">
    window.print();   
</script>
</body>
</html>

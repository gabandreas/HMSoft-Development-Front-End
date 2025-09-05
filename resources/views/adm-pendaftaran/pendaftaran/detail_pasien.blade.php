<x-adm-pendaftaran.template/>
<div class="container"> 
  <form>
    <div class="row">
      <div class="col-lg-12 text-center">
        <h2 id="heading-dash">Detail Pasien</h2>
      </div>
    </div>
    <div class="clearfix-45"></div>
    <div class="row">
      @if(!empty($result))
      <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">  
        <div class="group-49">

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Pasien Lama/Baru</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" class="form-control" value="{{ $status }}" disabled>
            </div>
          </div>
          
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">No RKM Baru</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" class="form-control" value="{{$result['medicalRecord']}}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">No RKM Lama</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" class="form-control" value="{{$result['oldMedicalRecord']}}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Penjamin</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{ $result['insurance'] }}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">No Penjamin</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{ $result['insuranceNumber'] }}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">No Kartu Keluarga</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{ $result['kkNumber'] }}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">NIK</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{$result['ktpNumber']}}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Nama Lengkap</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{$result['patientName']}}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Jenis Kelamin</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{ $gender }}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Tempat, Tgl Lahir</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{ $birthPlace }}, {{ $birthDateFormatted }}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Golongan Darah</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{$result['bloodType']}}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Email</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{$result['email']}}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">No Handphone</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{$result['phone']}}" disabled>
            </div>
          </div>

        </div><!--end group-49-->
      </div>

      <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">  
        <div class="group-49">

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Provinsi</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{$result['province']}}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Kota/Kabupaten</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{$result['city']}}" disabled>
            </div>
          </div>
          
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Kecamatan</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" class="form-control" value="{{$result['subDistrict']}}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Kelurahan/Desa</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{$result['village']}}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Alamat</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{$result['address']}}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">RT/RW</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{$result['rt']}} / {{$result['rw']}}" disabled>
            </div>
          </div>
          <hr style="margin-top:30px;">
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Provinsi (Beda KTP)</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{$result['provinceDiff']}}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Kota/Kabupaten (Beda KTP)</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{$result['cityDiff']}}" disabled>
            </div>
          </div>
          
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Kecamatan (Beda KTP)</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" class="form-control" value="{{$result['subDistricDiff']}}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Kelurahan/Desa (Beda KTP)</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{$result['villageDiff']}}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Alamat (Beda KTP)</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{$result['addressDiff']}}" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">RT/RW (Beda KTP)</label>
            <div class="col-sm-8 form-field no-padding"> 
              <input type="text" class="form-control" value="{{$result['rtDiff']}} / {{$result['rwDiff']}}" disabled>
            </div>
          </div>

        </div><!--end group-49-->
      </div>
      
    @else
      <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-3">            
        <label for="inputKTP" class="col-sm-12 text-center col-form-label label-form">Data Tidak Tersedia</label>
      </div>
    @endif

    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-right mt-4">
      <div style="margin-bottom:20px;">
        <a href="/adm-pendaftaran/pendaftaran_pasien" class="btn btn-kembali">Kembali</a>
         @if (!empty($result))
          <a href="#" onclick="cetakkartu('{{ $result['medicalRecord'] }}')" class="btn btn-ijo ml-2">
            <img class="ukuran-icon-faskes-setting" src="/icons/unduh-excel-icon.svg">
            Cetak Kartu Pasien
          </a> 
        @endif
      </div>
    </div>
  
  </form>
</div><!--end rectangle-11-->

<script src="assets/bootstrap/js/jquery-3.3.1.slim.min.js"></script>
<script src="assets/bootstrap/js/popper.min.js"></script>
<script src="assets/bootstrap/js/bootstrap.min.js"></script>
<script type="text/javascript">

  
//   $(document).ready(function() {
  
//     $split_name = str_split($nama);
//     $patientName = $nama;
//     foreach($split_name as $key2 => $value2){
//       if($value2 == "'"){
//         $patientName = str_replace("'","|",$patientName);
//       }elseif($value2 == '"'){
//         $patientName = str_replace('"','?',$patientName);
//       }
//     }
    
//     namapasien = "$patientName";
//     namapasien = namapasien.replaceAll("|","'");
//     namapasien = namapasien.replaceAll('?','"');

//     $("#nama").val(namapasien);
//   });

  function cetakkartu(id) {
           // Membentuk URL dengan benar
    var url = "/adm-pendaftaran/cetak_kartu_pasien/" + id; // Tambahkan slash sebelum id
    var newwindow = window.open(url, 'printing', 'height=auto,width=auto');
    
    if (window.focus) {
        newwindow.focus();
    }
    
    return false; // Mencegah tindakan default
  }
</script>
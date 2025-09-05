<x-adm-pendaftaran.template/>
<div class="container">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <form id="create-pasien" action="adm-pendaftaran/pendaftaran/create_pasien" method="post" onsubmit="return checkPost(this.action)">
        @csrf
    <div class="row">
      <div class="col-lg-12 text-center">
        <h2 id="heading-dash">Pendaftaran Pasien</h2>
        <div class="message" style="display: none"> </div>
      </div>
    </div>
    <div class="clearfix-45"></div>
    <div class="row">  
      <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">  
        <div class="group-49">
          <div class="data-pribadi">
            Data Pribadi
          </div>
          
          <div class="form-group row">
              <label for="inputCheckData" class="col-sm-4 col-form-label label-form">Pasien Lama / Baru</label>
              <div class="col-sm-8 form-field no-padding">
                <!-- <input type="text" name="asuransi" class="form-control"> -->
                <select class="form-control select" onchange="cekpasien(this.value)" name="pasien_select" id="pasien_select" required="required">
                  <option value="Baru" selected>Baru</option>
                  <option value="Lama">Lama</option>
                </select>

              </div>
          </div>

          <div class="form-group row" id="id_rkm_baru">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">No Rekam Medis Baru</label>
              <div class="col-sm-8 form-field no-padding">
                <input type="text" name="newrm" id="no_rkm_baru" class="form-control"  value="{{ $result['medicalRecord'] }}" disabled>
              </div>
          </div>
          
          <div class="form-group row" id="id_rkm">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">No Rekam Medis Lama</label>
              <div class="col-sm-8 form-field no-padding">
                <input type="text" name="oldrm" id="no_rkm" class="form-control"  value="{{$result['oldMedicalRecord'] }}" disabled>
              </div>
          </div>
          <div class="form-group row">
                  <label for="inputHp" class="col-sm-4 col-form-label label-form">Penjamin</label>
                  <div class="col-sm-8 form-field no-padding">
                    <!-- <input type="text" name="asuransi" class="form-control"> -->
                    
                    <select class="form-control select" onchange="cekasuransi(this.value)" name="asuransi_select" id="asuransi_select" required="required">
                        <option value="" {{ $asuransi['insuranceType']  == '' ? 'selected' : '' }}>Pilih Asuransi</option>
                        <option value="BPJS" {{ $asuransi['insuranceType']  == 'BPJS' ? 'selected' : '' }}>BPJS</option>
                        <option value="Umum" {{ $asuransi['insuranceType']  == 'Umum' ? 'selected' : '' }}>Umum</option>
                        <option value="LainLain" {{ $asuransi['insuranceType']  == 'LainLain' ? 'selected' : '' }}>Asuransi selain BPJS</option>
                    </select>
                  </div>
                </div>

          <?php $show='';
                if(!empty($other)){
                    $show='';
                }else{
                    $show='style="display: none ;"';
                }
                ?>
          <div class="form-group row" id="nama_asuransi">
                  <label for="inputHp" class="col-sm-4 col-form-label label-form">Nama Penjamin</label>
                  <div class="col-sm-8 form-field no-padding" id="input_nama_asuransi">
                    <input type="hidden" name="asuransi" id="asuransi" class="form-control" value="">
                    <select class="form-control select" onchange="namaasuransi()" name="id_asuransi" id="id_asuransi">
                      <option value="" selected>Pilih Jenis Penjamin terlebih dahulu</option>
                    </select>
                  </div>
                </div>
                <div class="form-group row" id="nomor_asuransi">
                  <label for="inputHp" class="col-sm-4 col-form-label label-form">No Penjamin<span id="bintang_asuransi" style="color: red;"> *</span></label>
                  <div class="col-sm-8 form-field no-padding">
                    <input type="text" name="noasuransi" id="noasuransi"  class="form-control" value="$result['insuranceNumber']">
                  </div>
                </div>
          <div class="form-group row">
          	<label for="inputKTP" class="col-sm-4 col-form-label label-form">No Kartu Keluarga</label>
          	<div class="col-sm-8 form-field no-padding">
          		<input type="text" name="nokk" class="form-control" value="{{$result['kkNumber']}}" >
          	</div>
          </div>
          <div class="form-group row">
          	<label for="inputKTP" class="col-sm-4 col-form-label label-form">No NIK
              <!-- <span style="color: red;"> *</span> -->
            </label>
          	<div class="col-sm-8 form-field no-padding">
          		<input type="text" name="noktp" class="form-control" value="{{$result['ktpNumber']}}">
          	</div>
          </div>
          <div class="form-group row">
          	<label for="inputNama" class="col-sm-4 col-form-label label-form">Nama Lengkap<span style="color: red;"> *</span></label>
          	<div class="col-sm-8 form-field no-padding">
          		<input type="text" name="nama_lengkap" class="form-control" id="nama_lengkap" value="{{$result['patientName']}}" required="required" >
          	</div>
          </div>
            <div class="form-group row">
                  <label for="inputNama" class="col-sm-4 col-form-label label-form">
                      Jenis Kelamin<span style="color: red;"> *</span>
                  </label>
                  <div class="col-sm-8 form-field no-padding">
                      <div class="row">
                          <div class="col-lg-6">
                              <input type="radio" name="jenis_kelamin" value="L" {{ $result['gender'] == 'L' ? 'checked' : '' }}> Laki-Laki
                          </div>
                          <div class="col-lg-6">
                              <input type="radio" name="jenis_kelamin" value="P" {{ $result['gender'] == 'P' ? 'checked' : '' }}> Perempuan
                          </div>
                      </div>
                  </div>
            </div>

          <div class="form-group row">
          	<label for="inputHp" class="col-sm-4 col-form-label label-form">Tempat Lahir<span style="color: red;"> *</span></label>
          	<div class="col-sm-8 form-field no-padding">
          		<input type="text" name="tempat_lahir" class="form-control" value="{{ $birthPlace }}" required="required">
          	</div>
          </div>
          <div class="form-group row">
          	<label for="inputTglLahir" class="col-sm-4 col-form-label label-form">TGL Lahir<span style="color: red;"> *</span></label>
          	<div class="col-sm-8 form-field no-padding">
          		<input  type="date" name="tgl_lahir" class="form-date col-sm-12" class="form-control" value="{{ $birthDateFormatted }}" required="required"> 
              <!-- <span class="fa fa-calendar text-warning"></span> -->
          	</div>
          </div>
          <div class="form-group row">
          	<label for="inputHp" class="col-sm-4 col-form-label label-form">Golongan Darah</label>
          	<div class="col-sm-8 form-field no-padding">
          		<select class="form-control select" name="gol_darah" required="required">
                <!-- <option value="">Select</option> -->
                <option value="-"  {{ $result['bloodType']  == '-' ? 'selected="selected"' : '' }}>-</option>
                <option value="O"  {{$result['bloodType']  == 'O' ? 'selected="selected"' : '' }}>O</option>
                <option value="A"   {{$result['bloodType']  == 'A' ? 'selected="selected"' : '' }}>A</option>
                <option value="B"   {{$result['bloodType']  == 'B' ? 'selected="selected"' : ''}}>B</option>
                <option value="AB"   {{$result['bloodType']  == 'AB' ? 'selected="selected"' : '' }}>AB</option>
          		</select>
          	</div>
          </div>
          
          <div class="form-group row">
          	<label for="inputEmail" class="col-sm-4 col-form-label label-form">Email</label>
          	<div class="col-sm-8 form-field no-padding">
          		<input type="text" name="email" id="email" value="{{$result['email']}}" class="form-control" >
          	</div>
          </div>

          <div class="form-group row">
          	<label for="inputHp" class="col-sm-4 col-form-label label-form">No Handphone</label>
          	<div class="col-sm-8 form-field no-padding">
          		<input type="text" name="nohp" value="{{$result['phone']}}" class="form-control">
          	</div>
          </div> 
        </div><!--end group-49-->
      </div> <!--col-lg-5 offset-lg-1-->

      <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
        <div class="group-49"> 
          <div class="data-pribadi">
                Alamat Tempat Tinggal (KTP Sama)
            </div>   
              <div class="form-group row">
                <label for="inputKartu" class="col-sm-4 col-form-label label-form">Provinsi
                  <!-- <span style="color: red;"> *</span> -->
                </label>
                <div class="col-sm-8 form-field no-padding">
                 <!--  <input type="text" name="provinsi" class="form-control" required="required" > -->
                 <input type="text" class="form-control same-ktp" name="provinsi" id="provinsi" hidden="hidden"
                  value="$result['province']">
                    <select onchange="namaprov(this.value,this.id)" class="form-control provinsi same-ktp" name="provinsiselect" id="provinsiselect">
                      <option id="defaultprov" value="">Pilih Provinsi</option>
                         @if (!empty($provinsi))
                             @foreach ($provinsi as $value)
                                <option value="{{ $value['id'] }}">{{ $value['provinceName'] }}</option>
                             @endforeach
                        @endif
                              

                      </select>
                  
                </div>
              </div>
              <div class="form-group row">
                <label for="inputKTP" class="col-sm-4 col-form-label label-form">Kota/Kabupaten
                  <!-- <span style="color: red;"> *</span> -->
                </label>
                <div class="col-sm-8 form-field no-padding">
                  <select onchange="namakotkab(this.value,this.id)" class="form-control same-ktp" name="kotkabselect"  id="kotkabselect" >
                    <option value="" id="defaultprovdiff">Pilih Provinsi terlebih dahulu</option>
                  </select> 
            <input type="text" name="kota_kab" id="kota_kab" hidden="hidden"
class="form-control same-ktp" value="$result['city']">
             
                   
                  
                </div>
              </div>
              <div class="form-group row">
                <label for="inputEmail" class="col-sm-4 col-form-label label-form">Kecamatan
                  <!-- <span style="color: red;"> *</span> -->
                </label>
                <div class="col-sm-8 form-field no-padding">
                <select onchange="namakec(this.value,this.id)" class="form-control same-ktp" name="kecselect"  id="kecselect" >
                      <option value="">Pilih Kota/Kabupaten terlebihn dahulu</option>
                    </select> 
                  <input type="text" name="kecamatan" id="kecamatan" class="form-control same-ktp" hidden="hidden"
                      value="$result['subDistrict']">
                  
                 
                </div>
              </div>
              <div class="form-group row">
                <label for="inputEmail" class="col-sm-4 col-form-label label-form">Kelurahan/Desa
                  <!-- <span style="color: red;"> *</span> -->
                </label>
                <div class="col-sm-8 form-field no-padding">
                  <select onchange="namakel(this.id)" class="form-control same-ktp" name="kelselect"  id="kelselect" >
                    <option value="">Pilih Kecamatan terlebih dahulu</option>
                  </select> 
                  <input type="text" name="kelurahan" id="kelurahan" class="form-control same-ktp" hidden="hidden"
                    value="$result['village']">
                  
                </div>
              </div>
              <div class="form-group row">
		  			<label for="inputEmail" class="col-sm-4 col-form-label label-form">Kode Pos</label>
		  			<div class="col-sm-8 form-field no-padding">
		  				<input type="text" name="kodepos" id="kodepos" class="form-control same-ktp"  value="{{$result['postalCode']}}">
		  			</div>
		  		</div>
              <div class="form-group row">
                <label for="inputHp" class="col-sm-4 col-form-label label-form">Alamat
                  <!-- <span style="color: red;"> *</span> -->
                </label>
                <div class="col-sm-8 form-field no-padding">
                  <input type="text" name="alamat" id="alamat" class="form-control same-ktp" value="{{$result['address']}}" >
                </div>
              </div> 
             <div class="form-group row">
                <label for="inputNama" class="col-sm-4 col-form-label label-form">RT/RW
                  <!-- <span style="color: red;"> *</span> -->
                </label>
                 <div class="col-sm-8 form-field no-padding">
                  <div class="row">
                    <div class="col-sm-5"><input type="text" name="rt"  id="rt" class="form-control same-ktp" value="{{$result['rt']}}"></div>
                    <div class="col-sm-1">/</div>
                    <div class="col-sm-5"><input type="text" name="rw" id="rw" class="form-control same-ktp" value="{{$result['rw']}}"></div>
                  </div>
                   
                </div> 
              </div>
            


              <div class="data-pribadi mt-2 mb-0">
                    <input type="checkbox" name="alamat_beda_ktp" class="alamat_beda_ktp" $checked?>
                    <span class="data-pribadi">Alamat Tempat Tinggal (Beda KTP)</span>

              </div>
              <div class="form-group row mb-2 pl-4">
                  <span class="pl-3">isi jika alamat tempat tinggal pasien berbeda tempat tinggal dengan KTP</span>
                  
                </div>
            <div id="beda_ktp_check">
              <div class="form-group row">
                <label for="inputKartu" class="col-sm-4 col-form-label label-form">Provinsi
                  <!-- <span style="color: red;"> *</span> -->
                </label>
                <div class="col-sm-8 form-field">
                  <select onchange="namaprov(this.value,this.id)" class="form-control provinsi diff-ktp" name="provinsiselect_diff"  id="provinsiselect_diff">
                 <option value="" id="defaultprovdiff">Pilih Provinsi</option>
                 @if (!empty($provinsi))
                          @foreach ($provinsi as $value)
                              <option value="{{ $value['id'] }}">{{ $value['provinceName'] }}</option>
                          @endforeach
                  @endif
                </select>
            
            <input type="text" name="provinsi_diff" id="provinsi_diff" class="form-control diff-ktp" hidden="hidden"
 value="$result['provinceDiff']" >
                  
                </div>
              </div>
              <div class="form-group row">
                <label for="inputKTP" class="col-sm-4 col-form-label label-form">Kota/Kabupaten
                  <!-- <span style="color: red;"> *</span> -->
                </label>
                <div class="col-sm-8 form-field">
                 
                    <select onchange="namakotkab(this.value,this.id)" class="form-control diff-ktp" name="kotkabselect_diff"  id="kotkabselect_diff" >
                      <option value="">Pilih Provinsi terlebih dahulu</option>
                    </select> 
                  <input type="text" name="kota_kab_diff" id="kota_kab_diff" hidden="hidden"
  class="form-control diff-ktp" value="$result['city']">
                  

              </div>
              </div>
              <div class="form-group row">
                <label for="inputEmail" class="col-sm-4 col-form-label label-form">Kecamatan
                  <!-- <span style="color: red;"> *</span> -->
                </label>
                <div class="col-sm-8 form-field">
                  <select onchange="namakec(this.value,this.id)" class="form-control diff-ktp" name="kecamatanselect_diff"  id="kecamatanselect_diff" >
                     <option value="">Pilih Kota/Kabupaten terlebih dahulu</option>
                  </select>
                  <input type="text" name="kecamatan_diff" id="kecamatan_diff" hidden="hidden"
 class="form-control diff-ktp" value="{{$result['subDistrict']}}" >
                  


                </div>
              </div>
              <div class="form-group row">
                <label for="inputEmail" class="col-sm-4 col-form-label label-form">Kelurahan/Desa
                  <!-- <span style="color: red;"> *</span> -->
                </label>
                <div class="col-sm-8 form-field">
                  <select onchange="namakel(this.id)" class="form-control diff-ktp" name="kelurahanselect_diff"  id="kelurahanselect_diff" >
                    <option value="">Pilih Kecamatan terlebih dahulu</option>
                  </select>
                  <input type="text" name="kelurahan_diff" id="kelurahan_diff" hidden="hidden"
 class="form-control diff-ktp" value="{{$result['village']}}" >
                   

                </div>
              </div>
              <div class="form-group row">
		  			<label for="inputEmail" class="col-sm-4 col-form-label label-form">Kode Pos</label>
		  			<div class="col-sm-8 form-field  ">
		  				<input type="text" name="kodepos_diff" id="kodepos_diff" class="form-control diff-ktp" value="{{$result['postalCode']}}"  >
		  			</div>
		  		</div>
              <!-- <div class="form-group row">
                <label for="inputNama" class="col-sm-4 col-form-label label-form">DUSUN</label>
                <div class="col-sm-8 form-field">

                </div>
              </div> -->
              <div class="form-group row">
                <label for="inputHp" class="col-sm-4 col-form-label label-form">Alamat
                  <!-- <span style="color: red;"> *</span> -->
                </label>
                <div class="col-sm-8 form-field">
                  <input type="text" name="alamat_diff" id="alamat_diff" class="form-control diff-ktp" value="$result['address']" >
                </div>
              </div> 
             <div class="form-group row">
                <label for="inputNama" class="col-sm-4 col-form-label label-form">RT/RW</label>
                 <div class="col-sm-8 form-field">
                  <div class="row">
                    <div class="col-sm-5"><input type="text" name="rt_diff" id="rt_diff" class="form-control diff-ktp" value="$result['rt']"></div>
                    <div class="col-sm-1">/</div>
                    <div class="col-sm-5"><input type="text" name="rw_diff" id="rw_diff" class="form-control diff-ktp" value="$result['rw']"></div>
                  </div>
                   
                </div> 
              </div>
            </div>
        </div><!--end group-49-->
      </div> <!--col-lg-5 offset-lg-1-->
      

    </div>  <!--end row-->
    <div class="row mt-3">
      <div class="col-lg-12 text-center">
        <input type="hidden" name="tambah" value="edit">
        <input type="hidden" name="id" value="$id?>">
      
    </div>    
    </form>
	  </div><!--end rectangle-11-->
</div><!--end dashboard-background-dashboard-->
			

	<!--end rectangle-20-->
</div> 
</div> 

<div class="row mt-4">
		<div class="col-lg-12 text-center">
				<a href="/adm-pendaftaran/home" class="btn btn-kembali">Kembali</a>
	  			<input type="hidden" name="tambah" value="tambah">
	  			<button type="submit" name="SIMPAN" class="btn btn-simpan-ijo-lg ml-2 mr-2">Simpan</button>
		</div>
</div>

<script src="/bootstrap/js/jquery-3.3.1.min.js"></script>
<script src="/bootstrap/js/popper.min.js"></script>
<script src="/bootstrap/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>  
<script>
  $('#provinsiselect,#provinsiselect_diff').select2({ width: '100%' });
   var asuransi = "$asuransi!=null ? $asuransi->insuranceType:''?>";
      var idasuransi ="$asuransi!=null ? $asuransi->id:''?>";


     
    
    cekasuransi(asuransi);
    $("#asuransi").val("$asuransi!=null ? $asuransi->insuranceName:''?>");

    // $('#noasuransi').attr("disabled", true);
  	$(".diff-ktp").attr("disabled", true);

    

    if ($(".alamat_beda_ktp").is(":checked")) {
      $("#beda_ktp_check").show();
      $(".diff-ktp").attr("disabled", false);
      // $(".diff-ktp").attr("required", true);
      // $(".same-ktp").attr("required", true);
      $("#kodepos").removeAttr("required");
      $("#kodepos_diff").removeAttr("required");
    } else{
      $("#beda_ktp_check").hide();
    }
    // $(".alamat_beda_ktp").click(function() { 
    //      if ($(this).is(":checked")) { 
    //         $(".diff-ktp").attr("disabled", false);
    //         $(".diff-ktp").attr("required", true);
    //         $(".same-ktp").attr("disabled", true);
    //         $(".same-ktp").attr("required", false);

    //     } else { 
    //         $(".diff-ktp").attr("disabled", true);
    //         $(".diff-ktp").attr("required", false);
    //         $(".same-ktp").attr("disabled", false);
    //         $(".same-ktp").attr("required", true);
    //     } 
    //  });

    // if ( $(".alamat_beda_ktp").is(":checked")) { 
    //         $(".diff-ktp").attr("disabled", false);
    //         $(".diff-ktp").attr("required", true);
    //         $(".same-ktp").attr("disabled", true);
    //         $(".same-ktp").attr("required", false);

    //     } else { 
    //         $(".diff-ktp").attr("disabled", true);
    //         $(".diff-ktp").attr("required", false);
    //         $(".same-ktp").attr("disabled", false);
    //         $(".same-ktp").attr("required", true);
    //     } 
      
      $(".alamat_beda_ktp").click(function() {
            // $(`#provinsiselect option[value=""]`);
            // $("#provinsiselect").append(`<option value="" selected>Pilih Provinsi</option>`);
            // namaprov(null, null);
            // namakec(null, null);
            // namakel(null, null);
            // namakotkab(null, null);
            // console.log($("#provinsiselect_diff").val(0));
            // console.log($("#provinsiselect").val(0));
            if ($(this).is(":checked")) {
              // $("#kodepos_diff").val("");
              // $("#alamat_diff").val("");
              // $("#rt_diff").val("");
              // $("#rw_diff").val("");
              $("#beda_ktp_check").show();
              // $("#provinsiselect #defaultprov").remove();
              // $("<option>", {
              //   value: '',
              //   selected: true,
              //   id: 'defaultprov'
              // }).prependTo("#provinsiselect");
              // // $("#provinsiselect").append(`<option value="" id="defaultprovdiff" selected>Pilih Provinsi</option>`);

              // // $("#provinsiselect_diff #defaultprovdiff").attr('selected','selected');
              // // $(`#provinsiselect_diff option[value][value!=""]:first`).attr('selected','selected'); //.val('');
              // // $("#provinsiselect").val(`<option value="" selected>Pilih Provinsi</option>`);
              $(".diff-ktp").attr("disabled", false);
              // $(".diff-ktp").attr("required", true);
              // $(".same-ktp").attr("disabled", true);
              // $(".same-ktp").attr("required", true);
              // $(".same-ktp").prop('selectedIndex', 0);
              $("#kodepos").removeAttr("required");
              // $("#kodepos").val("");
              // $("#alamat").val("");
              // $("#rt").val("");
              // $("#rw").val("");
             
              $("#kodepos_diff").removeAttr("required");
              // namaprov(null, "provinsiselect");
              // namakec(null, "kecselect");
              // namakel(null, "kelselect");
              // namakotkab(null, "kotkabselect");

            } else {
              $("#beda_ktp_check").hide();
              // $("#provinsiselect_diff #defaultprovdiff").remove();
              // $("<option>", {
              //   value: '',
              //   selected: true,
              //   id: 'defaultprovdiff'
              // }).prependTo("#provinsiselect_diff");
              // $(`#provinsiselect option[value][value!=""]:first`).attr('selected','selected'); 
              // $("#provinsiselect").val(`<option value="" id="defaultprovdiff">Pilih Provinsi terlebih dahulu</option>`);
              $(".diff-ktp").prop('selectedIndex', 0);
              // $(".diff-ktp").attr("disabled", true);
              // $(".diff-ktp").attr("required", false);
              $(".same-ktp").attr("disabled", false);
              // $(".same-ktp").attr("required", true);
              // $(".kodepos_diff").attr("required", false);
              $("#kodepos_diff").removeAttr("required");
              //  $("#kodepos_diff").val("");
              // $("#alamat_diff").val("");
              // $("#rt_diff").val("");
              // $("#rw_diff").val("");
              $("#kodepos").removeAttr("required");
              // namaprov(null, "provinsiselect_diff");
              // namakec(null, "kecamatanselect_diff");
              // namakel(null, "kelurahanselect_diff");
              // namakotkab(null, "kotkabselect_diff");
            }
          });
  

  var idprov=$("#provinsiselect option:selected").val();
  var idprov_diff=$("#provinsiselect_diff option:selected").val();
  
  var namekotkab=$("#kota_kab").val();
  var namekotkab_diff=$("#kota_kab_diff").val();
  
  // var namekec=$("#kecamatan").val();
  // var namekec_diff=$("#kecamatan_diff").val();

  // var namekel=$("#kelurahan").val();
  // var namekel_diff=$("#kelurahan_diff").val();
  // var idkec=$("#kelselect option:selected").val();
  // var idkec_diff=$("#kecamatanselect_diff option:selected").val();
  // $("#provinsi_diff").val("");
  // $("#kabupaten_diff").val("");
  // $("#kecamatan_diff").val("");
  // $("#kelurahan_diff").val("");
  if (idprov!='') {
    var idform="provinsiselect";
    //  console.log(idprov,idform,namekotkab);
    namaprov(idprov,idform,namekotkab);
    

    var idform="provinsiselect_diff";
  
    namaprov(idprov_diff,idform,namekotkab_diff);
    
    
  }else if(idprov_diff!=''){
   var idform="provinsiselect_diff";
    // console.log(idprov_diff,idform,namekotkab);
    namaprov(idprov_diff,idform,namekotkab_diff);
  }
  // var idkotkab=$("#kotkabselect option:selected").text();
  // var idkotkab_diff=$("#kotkabselect_diff option:selected").val();


  //  if (idkotkab!='') {
  //   var idform="kecselect";
  //   namakotkab(idkotkab,idform,namekec);
  // }else{
  //  var idform="kecamatanselect_diff";
  //   namakotkab(idkotkab_diff,idform,namekec_diff,);
  // }

  //  if (namekec!='') {
  //   var idform="kecselect";
  //   namaprov(idprov,idform,namekotkab);
  // }else{
  //  var idform="kecamatanselect_diff";
  //   namaprov(idprov_diff,namekotkab_diff,);
  // }

  //  if (namekel!='') {
  //   var idform="kelselect";
  //   namaprov(idprov,idform,namekotkab);
  // }else{
  //  var idform="kelurahanselect_diff";
  //   namaprov(idprov_diff,namekotkab_diff,);
  // }
// console.log();

   

function cekpasien(pasien){
  if(pasien == "Lama"){
    // $("#id_rkm").show();
    $('#no_rkm').attr("disabled", false);
    // $("#no_rkm").val();
    $('#no_rkm').attr("required", true); 
  } else{
    // $("#id_rkm").hide();
    $('#no_rkm').attr("disabled", true);
    
    $('#no_rkm').attr("required", false);
    $("#no_rkm").val("");
  } 
  
}

function cekasuransi(jenis){
    // var name_asuransi=$('#asuransi_select').val();
  
    // if(jenis=='LainLain'){
    //   $("#nama_asuransi").show();
    //   $('#asuransi').val('');
    //   $('#noasuransi').attr("disabled", false);
    // }else if(jenis=='pribadi'){
    //   $("#nama_asuransi").hide();
    //   $('#asuransi').val(jenis);
    //   $('#noasuransi').attr("disabled", true);
    // }else if(jenis=='BPJS'){
    //   $("#nama_asuransi").hide();
    //   $('#asuransi').val(jenis);
    //   $('#noasuransi').attr("disabled", false);

    // }else{
    //   $("#nama_asuransi").hide();
    //   $('#asuransi').val(jenis);
    //   $('#noasuransi').attr("disabled", true);

    // }

    if(jenis=='LainLain'){
      $("#nama_asuransi").show();
      $("#id_asuransi").empty();
      $('#id_asuransi').attr("required", true);
      // $('#nomor_asuransi').show();
      // $('#noasuransi').attr("disabled", false);

      $('#asuransi').val('');
      getasuransi(jenis)
      // getasuransi(jenis).then(result=>{

      //  if(result !=='null'){
      //      $("#id_asuransi").append('<option data-showNumber="" data-inputNumber="" value="" >Pilih Nama Asuransi</option>');
      //    var hasil=JSON.parse(result);
      //    console.log(hasil);
    //         $.each(hasil,function(i,p){
                       
     //                   $("#id_asuransi").append('<option data-inputNumber="'+p.inputNumber+'" data-showNumber="'+p.showNumber+'" value="'+p.id+'" >'+p.insuranceName+'</option>');
                     
     //               });
    //    }
      // });

      
      
    }else if(jenis=='Umum'){
      // $("#nama_asuransi").hide();
      //         // $('#asuransi').val(jenis);
      // $('#noasuransi').attr("disabled", true);
      // $('#nomor_asuransi').hide();
      // $('#nomor_asuransi').val('');
      // $('#asuransi').val('Umum');

        $("#nama_asuransi").hide();
            // $('#asuransi').val(jenis);
            $('#id_asuransi').attr("required", false);
            $("#id_asuransi").empty();
            $('#noasuransi').attr("disabled", true);
            $('#nomor_asuransi').hide();
            $('#nomor_asuransi').val('');
            $("#id_asuransi").empty();
            $('#asuransi').val('Umum');
            getasuransi(jenis);
            

    }else if(jenis=='BPJS'){
      $("#nama_asuransi").show();
      $("#id_asuransi").empty();
      $('#id_asuransi').attr("required", true);
      // $('#nomor_asuransi').show();
      // $('#noasuransi').attr("disabled", false);

      $('#asuransi').val('');
      getasuransi(jenis);
      // getasuransi(jenis).then(result=>{

      //  if(result !=='null'){
      //      $("#id_asuransi").append('<option data-showNumber="" data-inputNumber="" value="" >Pilih Nama Asuransi</option>');
      //    var hasil=JSON.parse(result);
      //    console.log(hasil);
    //         $.each(hasil,function(i,p){
                       
     //                   $("#id_asuransi").append('<option data-inputNumber="'+p.inputNumber+'" data-showNumber="'+p.showNumber+'" value="'+p.id+'" >'+p.insuranceName+'</option>');
                     
     //               });
    //    }
      // });
      

    }else{
      $("#nama_asuransi").hide();
      $("#id_asuransi").empty();
      $('#nomor_asuransi').hide();
      $('#noasuransi').attr("disabled", false);
      $('#noasuransi').val('');
      $('#asuransi').val('');


    }

  }

  function namaasuransi(){
  // $('#asuransi').val($( "#id_asuransi option:selected" ).text());
  
  $(this).find(':selected').data('id')
   var inputNumber=$( "#id_asuransi").find(':selected').attr('data-inputNumber');
   var showNumber=$( "#id_asuransi").find(':selected').attr('data-showNumber');
  //  console.log(inputNumber+showNumber);
   if (showNumber=='Ya') {
    $('#nomor_asuransi').show();
    $('#noasuransi').val('');
    $('#noasuransi').attr("disabled", false);
   }else{
    $('#nomor_asuransi').hide();
    $('#noasuransi').val('');
    $('#noasuransi').attr("disabled", true);
   }

   if (inputNumber=='Ya') {
    $('#bintang_asuransi').show();
    $('#noasuransi').attr("required", true);
   }else{
    $('#bintang_asuransi').hide();
    $('#noasuransi').attr("required", false);
   }

  }

  function getasuransi(type){
    // var result = JSON.parse(data);
    new Promise((resolve, reject) => {
      url = "adm-pendaftaran/pendaftaran/getasuransi/" + type;
      $.get(url, function(data, status) {
        // console.log(data);
        if (data !=='') {
          var result=JSON.parse(data);  
          // resolve(data);
          if(type=='Umum'){
            var hasil = JSON.parse(result);
            // console.log(hasil);
            $.each(hasil, function(i, p) {
            // console.log(p.status);
              if (p.status != 'Deleted') {
              // console.log("tes");
                $("#id_asuransi").append('<option data-inputNumber="' + p.inputNumber + '" data-showNumber="' + p.showNumber + '" value="'+p.id+'" selected="selected">' + p.insuranceName + '</option>');
              }
            });
          }else{
            $("#id_asuransi").append('<option data-showNumber="" data-inputNumber="" value="" >Pilih Nama Asuransi</option>');
            var hasil=JSON.parse(result);
            // console.log(hasil);
            $.each(hasil,function(i,p){
              if(p.status !='Deleted'){
                if(p.id==idasuransi){
                  $("#id_asuransi").append('<option data-inputNumber="'+p.inputNumber+'" data-showNumber="'+p.showNumber+'" value="'+p.id+'" selected="selected" >'+p.insuranceName+'</option>');
                }else{
                  $("#id_asuransi").append('<option data-inputNumber="'+p.inputNumber+'" data-showNumber="'+p.showNumber+'" value="'+p.id+'">'+p.insuranceName+'</option>');
                }
              }     
            });
          }
        }else{
          reject('null');
            $("#id_asuransi").append('<option data-inputNumber="Tidak" data-showNumber="Tidak" value="" >Data Asuransi Belum Tersedia</option>');
        }
      })
    });
  }

function checkPost(action){
  var allData = $('#create-pasien').serializeArray();
  $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
  $('.btn-submit').attr("disabled", true);

  $.post(action,allData, function(data, status){
    var result = JSON.parse(data); 
    if(result.message=='1'){   
      // namapoli = $('#namapoli').val();
      $('.bd-ambilantrian').modal('show');
      
      // $('.modal-title').html('No antrian anda di antrian '+namapoli);
      // $('.no-urut').html(''+result.no_urut);
       
      $('.message').html('').hide(); 
    }else{
      $('.message').html(result.message).show(); 
    }
    $('.btn-submit').attr("disabled", false);  
    
  });
  return false;
}

function namaprov(idprov, idform) {
                // console.log(idprov);
                var namaprov = $("#" + idform + " option:selected").text();
		  		if (idform == 'provinsiselect') {
		  			$("#provinsi").val(namaprov);
		  			$("#provinsi_diff").val(namaprov);
					var idformkotkab = 'kotkabselect';
		  		} else {
		  			$("#provinsi_diff").val(namaprov);
		  			var idformkotkab = 'kotkabselect_diff';
		  		}

                // Melakukan AJAX request untuk mendapatkan data kota/kabupaten
                $.ajax({
                    url: "/adm-pendaftaran/getkotkab",  // Ubah dengan URL yang benar
                    type: "POST", // Metode HTTP yang digunakan
                    data: {
                        'idprov': idprov,
                    },
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
						console.log(data);
                        let listkotkab = JSON.parse(data);
						
                        $('#' + idformkotkab).empty(); // Kosongkan opsi yang ada
                        if (listkotkab != '') {
                            $('#' + idformkotkab).append('<option value="">Pilih Kota/Kabupaten</option>');
                            $.each(listkotkab, function(i, p) {
                                $('#' + idformkotkab).append('<option value="' + p.id + '">' + p.cityName + '</option>');
                            });
                            $('#' + idformkotkab).select2({ width: '100%' }); // Inisialisasi select2
                        } else {
                            $('#' + idformkotkab).append('<option value="">Data Tidak Tersedia</option>');
                        }
				
                    },
                    error: function(xhr) {
                        console.error("Error: " + xhr.statusText);
						// console.log("Hasil dd() dari controller:", xhr.responseText); 
							
                    }
                });
            }

            // Fungsi untuk mendapatkan nama kota/kabupaten
            function namakotkab(idkotkab, idform) {
				// console.log(idkotkab);
                const namakotkab = $("#" + idform + " option:selected").text();
                if (idform === 'kotkabselect') {
                    $("#kota_kab").val(namakotkab);
                    $("#kota_kab_diff").val(namakotkab);
                    var idformkec = 'kecselect';
                } else {
                    $("#kota_kab_diff").val(namakotkab);
                    var idformkec = 'kecamatanselect_diff';
                }

                    
                $.ajax({
                    url: "/adm-pendaftaran/getkecamatan",  // Ubah dengan URL yang benar
                    type: "POST", // Metode HTTP yang digunakan
                    data: {
                        'idkotkab': idkotkab,
                    },
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
						// console.log(data);
						let listkecamatan = JSON.parse(data);
						$('#' + idformkec).empty();
						if (listkecamatan != '') {
							$('#' + idformkec).append('<option value="">Pilih Kecamatan</option>');
							$.each(listkecamatan, function(i, p) {
								$('#' + idformkec).append('<option value="' + p.id + '">' + p.subdistrictName + '</option>');
							});
							$('#' + idformkec).select2({ width: '100%' });
						} else {
							$('#' + idformkec).append('<option value="">Data Tidak Tersedia</option>');
						}
					},
					error: function(xhr, status, error) {
						console.error("Terjadi kesalahan: " + error);
						// console.log("Hasil dd() dari controller:", xhr.responseText);
					}
                });
            }

            // Fungsi untuk mendapatkan nama kecamatan
            function namakec(idkec, idform) {
                const namakec = $("#" + idform + " option:selected").text();
                if (idform === 'kecselect') {
                    $("#kecamatan").val(namakec);
                    $("#kecamatan_diff").val(namakec);
                    var idformkel = 'kelselect';
                } else {
                    $("#kecamatan_diff").val(namakec);
                    var idformkel = 'kelurahanselect_diff';
                }

                $.ajax({
                    url: "/adm-pendaftaran/getkelurahan",  // Ubah dengan URL yang benar
                    type: "POST", // Metode HTTP yang digunakan
                    data: {
                        'idkec': idkec,
                    },
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
					success: function(data) {
						// console.log(data);
						let listkel = JSON.parse(data);
						$('#' + idformkel).empty();
						if (listkel != '') {
							$('#' + idformkel).append('<option value="">Pilih Kecamatan</option>');
							$.each(listkel, function(i, p) {
								$('#' + idformkel).append('<option value="' + p.id + '">' + p.villageName + '</option>');
							});
							$('#' + idformkel).select2({ width: '100%' });
						} else {
							$('#' + idformkel).append('<option value="">Data Tidak Tersedia</option>');
						}
					},
					error: function(xhr, status, error) {
						console.error("Terjadi kesalahan: " + error);
						console.log("Hasil dd() dari controller:", xhr.responseText);
					}
                });
            }

            // Fungsi untuk mendapatkan nama kelurahan
            function namakel(idform) {
                const namakel = $("#" + idform + " option:selected").text();
                if (idform === 'kelselect') {
                    $("#kelurahan").val(namakel);
                    $("#kelurahan_diff").val(namakel);
                } else {
                    $("#kelurahan_diff").val(namakel);
                }
            }
        
        
</script>

<style type="text/css">

@font-face {
  font-family: 'source-sans-pro_regular';
  src: url('assets/SourceSansPro-Regular.otf');
}
  #select2-provinsiselect-container,#select2-kotkabselect-container,.select2-results__option,#select2-kecselect-container,#select2-kelselect-container,#select2-provinsiselect_diff-container,#select2-kotkabselect_diff-container,#select2-kecamatanselect_diff-container,#select2-kelurahanselect_diff-container{
    font-size: 13px;
    font-family: 'source-sans-pro_regular';
  }
</style>


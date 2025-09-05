<x-template-adm-faskes></x-template-adm-faskes>
<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center">
      <h2 id="heading-dash">Edit Penjamin</h2>
    </div>
  </div>
  <div class="clearfix-45"></div> 

  <div class="row justify-content-center"> 
    <div class="col-lg-12">
      <div class="message" style="display: none"> </div>
    </div> 
    <div class="col-lg-9">
      <form method="post" id="formpost" onsubmit="return checkPost(this.action)" action="adm-faskes/asuransi/submit_asuransi">
        <div class="form-group row">
          <label for="inputKTP" class="col-sm-4 col-form-label label-form">ID Penjamin</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="text" name="id_asuransi" class="form-control" required="required" disabled value="{{$insurance['id']}}">
          </div>
        </div>
        <div class="form-group row">
          <label for="inputKTP" class="col-sm-4 col-form-label label-form">Jenis Penjamin</label>
          <div class="col-sm-8 form-field no-padding">
            <select name="jenis_asuransi" class="form-control" required="required">
              <option value="BPJS" <?= $insurance['insuranceType']=='BPJS' ? 'selected': '';?> >BPJS</option>
              <option value="Umum" <?= $insurance['insuranceType']=='Umum' ? 'selected': '';?>>Umum</option>
              <option value="LainLain" <?= $insurance['insuranceType']=='LainLain' ? 'selected': '';?>>Penjamin selain BPJS</option>
            </select>
          </div>
        </div>
        <div class="form-group row">
          <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">Nama Penjamin</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="text" name="nama_asuransi" class="form-control" required="required" value="{{$insurance['insuranceName']}}">
          </div>
        </div>
        <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Bridging BPJS</label>
            <div class="form-group col-md-2 text-radio mt-3 mb-1">
                <input type="radio" name="bridging_bpjs" value="Ya" id="bridging-ya" required="required" 
                    {{ $insurance['bpjsBridging'] == 'Ya' ? 'checked' : '' }}>
                <label for="bridging-ya">Ya</label>
            </div>
            <div class="form-group col-md-2 text-radio mt-3 mb-1">
                <input type="radio" name="bridging_bpjs" value="Tidak" id="bridging-tidak" 
                    {{ $insurance['bpjsBridging'] == 'Tidak' ? 'checked' : '' }}>
                <label for="bridging-tidak">Tidak</label>
            </div>
        </div>
        <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Tampilkan Nomor Penjamin</label>
            <div class="form-group col-md-2 text-radio mt-3 mb-1">
                <input type="radio" name="view_number_insurance" value="Ya" id="view_number_insurance-ya" required="required" 
                    {{ $insurance['showNumber'] == 'Ya' ? 'checked' : '' }}>
                <label for="view_number_insurance-ya">Ya</label>
            </div>
            <div class="form-group col-md-2 text-radio mt-3 mb-1">
                <input type="radio" name="view_number_insurance" value="Tidak" id="view_number_insurance-tidak" 
                    {{ $insurance['showNumber'] == 'Tidak' ? 'checked' : '' }}>
                <label for="view_number_insurance-tidak">Tidak</label>
            </div>
        </div>
        <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Input Nomor Penjamin</label>
            <div class="form-group col-md-2 text-radio mt-3 mb-1">
                <input type="radio" name="input_insurance_number" value="Ya" id="input_insurance_number-ya" required="required" 
                    {{ $insurance['inputNumber'] == 'Ya' ? 'checked' : '' }}>
                <label for="input_insurance_number-ya">Ya</label>
            </div>
            <div class="form-group col-md-2 text-radio mt-3 mb-1">
                <input type="radio" name="input_insurance_number" value="Tidak" id="input_insurance_number-tidak" 
                    {{ $insurance['inputNumber'] == 'Tidak' ? 'checked' : '' }}>
                <label for="input_insurance_number-tidak">Tidak</label>
            </div>
        </div>
        <div class="col-lg-12 text-center">
            <a class="btn btn-kembali" href="{{ url('/adm-faskes') }}">Kembali</a>
            <input type="hidden" name="tambah" value="">
            <button type="submit" name="SIMPAN" class="btn btn-kirim ml-3">Simpan</button>
        </div>
        </form>

        <div class="col-lg-12" style="padding-top: 20px;">
            <div class="message" style="display: none"> </div>
        </div>


<script type="text/javascript">


function checkPost(action){
  var allData = $('#formpost').serializeArray();
  $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
  $('.btn-kirim').attr("disabled", true);

  $.post(action,allData, function(data, status){
    var result = JSON.parse(data); 
    if(result.message=='1'){  
     /* $('.message').html('<div class="alert alert-success">Data berhasil disimpan</div>').show(); setTimeout(function(){ location.reload(); }, 3000);*/
     $('.bd-ambilantrian').modal('show');
     $('#modal_note').html('Data berhasil disimpan');
     $('#link_btn').html('<a href="adm-faskes/asuransi/index" class="btn btn-default">KEMBALI</a>');
     $('.message').html('').hide(); 

    }else{
      $('.message').html(result.message).show(); 
    }
    $('.btn-kirim').attr("disabled", false);  
    
  });
  return false;
}

</script>
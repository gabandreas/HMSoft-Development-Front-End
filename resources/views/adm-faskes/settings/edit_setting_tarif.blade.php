<x-template-adm-faskes></x-template-adm-faskes>
<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center">
      <h2 id="heading-dash">Edit Komponen Tarif</h2>
    </div>
  </div>
  <div class="clearfix-45"></div>

  <div class="row justify-content-center"> 
    <div class="col-lg-8">
      <div class="form-title">
        Data Komponen Tarif
      </div> 
      <form method="post" id="formpost" onsubmit="return checkPost(this.action)" action="('adm-faskes/settings/submit_tarif')"> 
        <div class="form-group row">

          <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">Komponen Tarif</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="text" name="rateComponent" id="rateComponent" class="form-control" value="{{ !empty($data['rateComponent']) ? $data['rateComponent'] : '-' }}">
            <input type="hidden" name="id" id="id" class="form-control" value="{{ !empty($data['id']) ? $data['id'] : '-' }}">
        </div>


          <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">Harga</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="number" name="price" id="rateComponent" class="form-control" value="{{!empty($data['price']) ? $data['price']:'0'}}">
            <!-- <input type="hidden" name="id" id="id" class="form-control" value=" !empty($id)? $id:'-'?>"> -->
          </div>

          <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">Catatan</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="text" name="notes" id="notes" class="form-control" value="{{ !empty($data['notes']) ? $data['notes'] : '-' }}">
            <!-- <input type="hidden" name="id" id="id" class="form-control" value=" !empty($id)? $id:'-'?>"> -->
          </div>

          <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">Tipe </label>
          <div class="col-sm-8 form-field no-padding">
            <select class="form-control" name="rateType">
                <option value="Dokter" {{ $data['rateType'] === 'Dokter' ? 'selected' : '' }}>Dokter</option>
                <option value="Tindakan" {{ $data['rateType'] === 'Tindakan' ? 'selected' : '' }}>Tindakan</option>
            </select>
          </div>
        </div>

        <div class="col-lg-12 text-center mt-5">
          <input type="hidden" name="tambah" value="$tambah?>">
          <a href="/setting_tarif" class="btn btn-kembali">Kembali</a>
          <input type="submit" name="SIMPAN" value="Simpan" class="btn-submit btn-large btn-kirim ml-2">
        </div>

      </form> 
      
      <div class="col-lg-12" style="padding-top: 20px;">
        <div class="message" style="display: none"> </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">

function checkPost(action){
  var allData = $('#formpost').serializeArray();
  $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
  $('.btn-kirim').attr("disabled", true);

  $.post(action,allData, function(data, status){
    var result = JSON.parse(data); 
    if(result.message=='1'){  
      /*$('.message').html('<div class="alert alert-success">Data berhasil disimpan</div>').show(); setTimeout(function(){ location.reload(); }, 3000);*/
      $('.bd-ambilantrian').modal('show');
       $('#modal_note').html('Data berhasil disimpan');
       $('#link_btn').html('<a href="();?>adm-faskes/settings/setting_tarif" class="btn btn-default">KEMBALI</a>');
       $('.message').html('').hide(); 
    }else{
      $('.message').html(result.message).show(); 
    }
    $('.btn-kirim').attr("disabled", false);  
    
  });
  return false;
}

</script>
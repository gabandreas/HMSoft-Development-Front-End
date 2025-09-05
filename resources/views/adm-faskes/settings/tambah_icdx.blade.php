<x-template-adm-faskes></x-template-adm-faskes>
<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center">
      <h2 id="heading-dash" style="margin-top: -20px;">Tambah ICD</h2>
    </div>
  </div>
  <div class="clearfix-45"></div> 

  <div class="row justify-content-center"> 
    <div class="col-lg-12">
      <div class="message" style="display: none"> </div>
    </div> 
    <div class="col-lg-9">
      <form method="post" id="formpost" onsubmit="return checkPost(this.action)" action="adm-faskes/icdx/submit_icdx"> 
        
        <div class="form-group row">
          <label for="inputKTP" class="col-sm-4 col-form-label label-form">ICD Code</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="text" name="icdxCode" class="form-control" required="required">
          </div>
        </div>
        <div class="form-group row">
          <label for="inputKTP" class="col-sm-4 col-form-label label-form">Description</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="text" name="description" class="form-control" required="required">
          </div>
        </div>
        <div class="form-group row">
          <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">ICD Catg Code</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="text" name="icdxCatalogueCode" class="form-control" required="required">
          </div>
        </div>
        <div class="form-group row">
          <label for="inputKTP" class="col-sm-4 col-form-label label-form">Active Flag</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="text" name="activeFlag" class="form-control" required="required">
          </div>
        </div>
        <div class="form-group row">
          <label for="inputKTP" class="col-sm-4 col-form-label label-form">Last Edit Date</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="datetime-local" step="1" name="lastEditDate" class="form-control" required="required">
          </div>
        </div>
        <div class="form-group row">
          <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">User Code</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="text" name="userCode" class="form-control" required="required">
          </div>
        </div>
        <div class="form-group row">
          <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">Terminal_Code</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="text" name="terminalCode" class="form-control" required="required">
          </div>
        </div>
        <div class="form-group row">
          <label for="inputKTP" class="col-sm-4 col-form-label label-form">IN Bahasa</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="text" name="descriptionInBahasa" class="form-control" required="required">
          </div>
        </div>
        <div class="form-group row">
          <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">Category ID</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="text" name="categoryId" class="form-control" required="required">
          </div>
        </div>
        <div class="form-group row">
          <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">Exclusion</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="text" name="exclusion" class="form-control" required="required">
          </div>
        </div>
        <div class="form-group row">
          <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">Harga</label>
          <div class="col-sm-8 form-field no-padding">
            <input type="text" name="Harga" class="form-control" required="required">
          </div>
        </div>
        <div class="row mt-5">
          <div class="col-lg-12 text-right no-padding">
            <input type="hidden" name="tambah" value="{{'tambah'}}">
            <input type="submit" name="SIMPAN" value="Simpan" class="btn btn-simpan-icd">
          </div>
        </div>
      </form> 
      <div class="col-lg-12" style="padding-top: 20px;">
        <div class="message" style="display: none"> </div>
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
       $('#link_btn').html('<a href="adm-faskes/icdx/index" class="btn btn-default">KEMBALI</a>');
       $('.message').html('').hide(); 
    }else{
      $('.message').html(result.message).show(); 
    }
    $('.btn-kirim').attr("disabled", false);  
    
  });
  return false;
}
$(document).ready(function() {

});  
</script>
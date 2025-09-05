function checkPost(action){
  var allData = $('#formpost').serializeArray();
  $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
  $('.btn-kirim').attr("disabled", true);

  $.post(action,allData, function(data, status){
    var result = JSON.parse(data); 
    if(result.message=='1'){  
      $('.message').html('<div class="alert alert-success">Data berhasil disimpan</div>').show(); 
    }else{
      $('.message').html(result.message).show(); 
    }
    $('.btn-kirim').attr("disabled", false);  
    
  });
  return false;
} 
function jabatan(value){

}

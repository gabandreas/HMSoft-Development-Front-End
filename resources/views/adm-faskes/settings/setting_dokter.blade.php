<x-template-adm-faskes></x-template-adm-faskes>
			<div class="container">
				
				<div class="row">
					<div class="col-lg-12 text-center">
						<h2 id="heading-dash">Setting Layanan</h2>
					</div>
				</div>
				<div class="clearfix-45"></div>
				
              	<div class="row justify-content-center mb-5">
					<a href="/setting_poli" class="col-sm-4 col-md-3 btn btn-ijo-faskes2 mb-3">
						<img class="ukuran-icon-inventory" src="icons/poli-faskes-icon.svg">
						Poli
					</a>
					<a href="/setting_dokter" class="col-sm-4 col-md-3 btn btn-ungu-faskes1 ml-4 mr-4 mb-3">
						<img class="ukuran-icon-inventory" src="icons/dokter-faskes-icon.svg">
						Dokter
					</a>
					<a href="/setting_tarif" class="col-sm-4 col-md-3 btn btn-biru-faskes2 mb-3">
						<img class="ukuran-icon-inventory" src="icons/tarif-faskes-icon.svg">
						Tarif
					</a>
				</div>
              		
				<div class="col-lg-12">
					<form method="post" id="formpost" onsubmit="return checkPost(this.action)" action="('adm-faskes/settings/submit_setting_dokter')">
						<div class="row justify-content-center mb-4 mt-4">
							<div class="col-sm-12 col-md-9 col-xl-8">
								<div class="row">
									<div class="col-sm-12 col-md-5 no-padding" style="display: flex; align-items: center;">
										<label for="inputKTP" style="color: #737373; font-family: Nunito Sans; font-weight: 500; font-size: 18px;">Bulk Update Batasan Pasien</label>
									</div>
									<div class="col-sm-8 col-md-5 no-padding">
										<input type="text" name="jml_pasien_bulk" id="jml_pasien_bulk" class="form-control" style="margin-bottom: 8px;">
									</div>
									<div class="col-sm-4 col-md-2">
										<button class="btn btn-purple ml-2" type="submit" >Simpan</button>
									</div>
								</div>
							</div>
						</div>
						<div class=" table-responsive clearfix-20 ">
							<table class="table tabel-jadwal-kontrol">
								<thead class="borderless text-center">
									<tr>
									<th class="align-middle" scope="col">#</th>  
									<th class="align-middle" scope="col">Nama Dokter</th>
									<th class="align-middle" scope="col">Batasan</th>    
									<th class="align-middle" scope="col">Tarif</th>   
									<th class="align-middle" scope="col">Poli</th>    
									</tr>
								</thead>
								<tbody class="borderless text-center">
                                    @if(!empty($dokter))
                                        @foreach ($dokter as $value)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" name="setting_dokter[]" value="{{ $value['doctorId'] }}" id="setting_dokter{{ $value['doctorId'] }}">
                                                </td>
                                                <td>{{ $value['doctorName'] }}</td>
                                                <td class="text-center">
                                                    <input class="jml_pasien form-control" id="jml_pasien{{ $value['doctorId'] }}" type="text" name="jml_pasien[]" value="{{ $value['maxPatient'] }}">
                                                    <input type="hidden" name="dokterpasien[]" value="{{ $value['doctorId'] }}">
                                                </td>
                                                <td class="text-center">
                                                    <input class="tarif_dokter form-control" id="tarif_dokter{{ $value['doctorId'] }}" type="text" name="tarif_dokter[]" value="{{ $value['cost'] }}">
                                                </td>
                                                <td style="width: 120px;">
                                                    <select name="poliid[]" class="form-control" required="required">
                                                        <option value="">Select</option>
                                                        @if (!empty($poli))
                                                            @foreach ($poli as $value2)
                                                                <option value="{{ $value2['id'] }}" 
                                                                    @if($value['poliId'] == $value2['id']) selected="selected" @endif>
                                                                    {{ $value2['poliName'] }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="12" align="center">Data tidak ditemukan</td>
                                        </tr>
                                    @endif

								</tbody>
							</table>
							<div class="row">
								<div class="col-lg-12 text-center">
									<input type="submit" name="submit" class="btn btn-purple" value="Simpan">
								</div>
							</div>
						</div> 
					</form>
				</div> 
				<div class="col-lg-12">
					<div class="message" style="display: none"> </div>
				</div>
	    	</div><!--end rectangle-11-->
		

<!-- Modal -->
<!-- <div class="modal fade bd-ambilantrian" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content"> 
        <div class="modal-body"> 
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa fa-times"></i></span>
            </button>  
            <div class="pendaftaran-pasien text-center"> 
            	<i class="fa fa-check-circle text-purple extra-big-icon"></i>
              <div class="content-pendaftaran-pasien">
                <h4>Berhasil</h4>
                <div class="modal-note">Pengaturan layanan dokter berhasil disimpan</div>
                <a href="adm-faskes/settings/setting_dokter" class="btn btn-default">KEMBALI</a>
              </div>
              
            </div>
      </div> 
    </div>
  </div>
</div> -->
<script type="text/javascript">
$(document).ready(function() {
	$('#jml_pasien_bulk').keyup(function(){
		
		val = $(this).val();
		if(val!='' && val!='0'){
			$(":checkbox").attr("checked", true);

			//alert(val);
			$('.jml_pasien').attr('required',true);
		}else{
			$(":checkbox").attr("checked", false);
			$('.jml_pasien').attr('required',false);
			//alert('tidak bulk');
			//$('.jml_pasien').attr('readonly',false);
		}
	});
}); 
function checkPost(action){
  var allData = $('#formpost').serializeArray();
  bulk = $('#jml_pasien_bulk').val();
  conf=true;
  if(bulk!='' && bulk!='0'){
  	conf = confirm('Ubah data menggunakan bulk akan merubah semua batas pasien pada dokter yang diberi tanda centang.');
  }
  if(conf){
  	$('.message').html('<div class="alert alert-info">Please wait...</div>').show();
	  $('.btn-kirim').attr("disabled", true);

	  $.post(action,allData, function(data, status){
	    var result = JSON.parse(data); 
	    if(result.message=='1'){  
	      /*$('.message').html('<div class="alert alert-success">Data berhasil disimpan</div>').show(); setTimeout(function(){ location.reload(); }, 3000);*/
	      $('.bd-ambilantrian').modal('show');
	       $('#modal_note').html('Pengaturan layanan dokter berhasil disimpan');
	       $('#link_btn').html('<a href="adm-faskes/settings/setting_dokter" class="btn btn-default">KEMBALI</a>');
	       $('.message').html('').hide(); 
	    }else{
	      $('.message').html(result.message).show(); 
	    }
	    $('.btn-kirim').attr("disabled", false);  
	    
	  });
  }
  
  return false;
}
</script>

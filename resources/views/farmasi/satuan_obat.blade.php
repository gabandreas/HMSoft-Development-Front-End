<x-farmasi.template />
<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center">
      <h2 id="heading-dash">Setting Bentuk & Satuan Obat</h2>
    </div>
  </div>
  <div class="clearfix-45"></div>
  <div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-4">
      <div class="text-center content-antrian-poli">
        <a href="/farmasi/bentuk_obat" class="btn btn-ijo-bentuk1">
          <img class="bentuk-icon" src="/icons/grinder-icon.svg">
          Bentuk Obat
        </a>
        <a href="/farmasi/satuan_obat" class="btn btn-ungu-satuan2 ml-4">
          <img class="bentuk-icon" src="/icons/measure-cylinder-icon.svg">
          Satuan Obat
        </a>
      </div>
    </div>
    <div class="group-49 col-lg-12">
      <div class="form-group row">
        <div class="mb-4">
          <button class="btn btn-ijo" onclick="tambah_satuan()">Tambah Satuan</button>
        </div>  
      </div>
      <div class="form-group row">
        <div class="table-responsive">
          <table class="table HMS-table-style table-striped" id="datatable">
            <thead class="thead-tosca text-center">
              <tr>
                <th class="align-middle" scope="col">No</th>
                <th class="align-middle" scope="col">Nama Satuan</th>
                <th class="align-middle" scope="col" class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody class="text-center">
                @if(!empty($result['all']))
                    @foreach($result['all'] as $key => $value)
                        @if($value['unitId'] == "0")
                            <input type="hidden" name="nama_satuan" id="nama_satuan_{{ $key + 1 }}" value="{{ $value['dimensionName'] }}">
                            <input type="hidden" name="id_satuan" id="id_satuan_{{ $key + 1 }}" value="{{ $value['id'] }}">
                            <input type="hidden" name="amount" id="amount_{{ $key + 1 }}" value="{{ $value['amount'] }}">
                            <input type="hidden" name="unit" id="unit_{{ $key + 1 }}" value="{{ $value['unit'] }}">
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $value['dimensionName'] }}</td>
                                <td class="text-center">
                                    <a onclick="tambah_konversi({{ $key + 1 }})" style="cursor:pointer">
                                        <img src="{{ asset('/icons/edit-icon.png') }}">
                                    </a>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                @else
                    <tr>
                        <td colspan="3" align="center" class="color-black" style="background: #E6FCF5">Data tidak tersedia!</td>
                    </tr>
                @endif
            </tbody>
          </table>
        </div>
      </div>        
    </div>
  </div>
  </div> 
</div>

<div class="modal fade TS-obat-modal" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-md" role="document">
		<form method="post" id="formpost1" onsubmit="return checkPost(this.action,this.id)" action="('farmasi/satuan_obat/submit_satuan')">
			<div class="modal-content">
        <div class="modal-header" style="padding-bottom: 0px;">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body text-center" style="padding-top: 0px;">
          <h4 class="modal-title" style="margin-top:10px;">Tambah Satuan</h4>
          <label class="form-label label-form mr-2">Nama Satuan </label>
          <input type="text" name="tambah_satuan" id="tambah_satuan" placeholder="Nama Satuan" required>
				</div>
        <div class="col-lg-12 text-center">
          <div class="form-group row">
            <div class="col-sm-12 form-field no-padding" style="padding-top: 20px">
              <div class="message" style="display: none"> </div>
            </div>
          </div>
        </div>
				<div class="modal-footer" id="footer_obat">
          <div class="col-lg-12 text-center">
            <button type="submit" id="btn-submit" class="btn btn-ijo" >Simpan</button>
          </div>
				</div>
			</div>
		</form>
	</div>
</div>

<div class="modal fade ESK-obat-modal" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-md" role="document">
		<form method="post" id="formpost2" onsubmit="return checkPost(this.action,this.id)" action="('farmasi/satuan_obat/submit_satuan')">
			<div class="modal-content">
        <div class="modal-header" style="padding-bottom: 0px;">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body text-center" style="padding-top: 0px;">
          <h4 class="modal-title" style="margin-top:10px;">Edit Satuan</h4>
          <label class="form-label label-form mr-2">Nama Satuan </label>
          <input type="text" name="edit_nama_satuan" id="edit_nama_satuan" placeholder="Edit Satuan" required>
          <input type="hidden" name="edit_amount" id="edit_amount">
          <input type="hidden" name="edit_unitId" id="edit_unitId">
          <input type="hidden" name="edit_unit" id="edit_unit">
          <input type="hidden" name="edit_id_satuan" id="edit_id_satuan">
        </div>
        <div class="col-lg-12 text-center">
          <div class="form-group row">
            <div class="col-sm-12 form-field no-padding" style="padding-top: 20px">
              <div class="message" style="display: none"> </div>
            </div>
          </div>
        </div>
				<div class="modal-footer" id="footer_obat">
          <div class="col-lg-12 text-center">
            <button type="submit" id="btn-submit" class="btn btn-ijo" >Simpan</button>
          </div>
				</div>
			</div>
		</form>
	</div>
</div>

<div class="modal fade bd-ambilantrian" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-body">
        
        <div class="pendaftaran-pasien text-center">
          <i class="fa fa-check-circle text-success extra-big-icon"></i>
          <div class="content-pendaftaran-pasien">
            <h4>Berhasil</h4>
            <div class="modal-note">Pengaturan satuan obat berhasil disimpan</div>
            <a href="farmasi/satuan_obat" class="btn btn-default">Kembali</a>
          </div>

        </div>
        <div class="col-lg-12 text-center">
          <div class="form-group row">
            <div class="col-sm-12 form-field no-padding" style="padding-top: 20px">
              <div class="message" style="display: none"> </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
 
<script type="text/javascript">
  function checkPost(action,idform){
   
  var allData = $('#'+idform+'').serializeArray();
  $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
  $('.btn-kirim').attr("disabled", false);

  $.post(action,allData, function(data, status){
    var result = JSON.parse(data); 
    if(result.message=='1'){
     $('.bd-ambilantrian').modal('show');
     // $('.modal_note').html('Pengaturan satuan obat berhasil disimpan');
     // $('#link_btn').html('<a href="farmasi/satuan_obat" class="btn btn-default">KEMBALI</a>');
     $('.message').html('').hide(); 
    }else{
      $('.message').html(result.message).show(); 
    }
    $('.btn-kirim').attr("disabled", false);  
    
  });
  return false;
} 

function tambah_satuan(){
  $(".TS-obat-modal").modal("show");
}

no = 0;

function tambah_konversi(nomor){
  nama_satuan     = $("#nama_satuan_" + nomor).val();
  id_satuan       = $("#id_satuan_" + nomor).val();
  amount          = $("#amount_" + nomor).val();
  unit            = $("#unit_" + nomor).val();

  $("#edit_nama_satuan").val(nama_satuan);
  $("#edit_amount").val(amount);
  $("#edit_unit").val(unit);
  $("#edit_id_satuan").val(id_satuan);


  $(".ESK-obat-modal").modal("show");
}

</script>
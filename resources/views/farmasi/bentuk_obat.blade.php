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
          <a href="/farmasi/bentuk_obat" class="btn btn-ijo-bentuk2">
            <img class="bentuk-icon" src="/icons/grinder-icon.svg">
            Bentuk Obat
          </a>
          <a href="/farmasi/satuan_obat" class="btn btn-ungu-satuan1 ml-4">
            <img class="bentuk-icon" src="/icons/measure-cylinder-icon.svg">
            Satuan Obat
          </a>
        </div>
      </div>
      <div class="group-49 col-lg-12">
        <!-- <div class="form-group row">
          <div class="mb-4">
            <button class="btn btn-ijo" onclick="tambah_bentuk()">Tambah Bentuk</button>
          </div>  
        </div> -->
        <div class="form-group row">
          <div class="table-responsive">
            <table class="table HMS-table-style table-striped" id="datatable">
              <thead class="thead-tosca text-center">
                <tr>
                  <th class="align-middle" scope="col">No</th>
                  <th class="align-middle" scope="col">Nama Bentuk</th>
                  <!-- <th class="align-middle" scope="col" class="text-center">Aksi</th> -->
                </tr>
              </thead>
              <tbody class="text-center">
                @if(!empty($result['all']))
                    @foreach($result['all'] as $key => $value)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $value['namaBentukObat'] }}</td>
                        </tr>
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

<div class="modal fade TB-obat-modal" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-md" role="document">
		<form method="post" id="formpost1" onsubmit="return checkPost(this.action,this.id)" action="('farmasi/satuan_obat/submit_bentuk'); ?>">
			<div class="modal-content">
        <div class="modal-header" style="padding-bottom: 0px;">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body text-center" style="padding-top: 0px;">
          <h4 class="modal-title" style="margin-top:10px;">Tambah Bentuk</h4>
          <label class="col-form-label label-form mr-2">Nama Bentuk </label>
          <input type="text" name="tambah_bentuk" id="tambah_bentuk" placeholder="Nama Bentuk" required>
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
            <a href="farmasi/satuan_obat/bentuk_obat" class="btn btn-default">Kembali</a>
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
delete_id_satuan_konversi = [];

function delete_bentuk(id_bentuk){
    conf = confirm('Apakah anda yakin ingin menghapus bentuk obat?');
    if(conf){
        $.post("('farmasi/satuan_obat/delete_bentuk/')?>",{'id_bentuk':id_bentuk}, function(data, status){
          alert(data);
        var result = JSON.parse(data); 
        if(result.message=='1'){
            alert('Data berhasil dihapus'); location.reload();  
        }else{
            alert('Tidak berhasil menghapus data');
        }
        });
    }
}

function tambah_bentuk(){
  $(".TB-obat-modal").modal("show");
}

function checkPost(action,idform){
   
   var allData = $('#'+idform+'').serializeArray();
   $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
   $('.btn-kirim').attr("disabled", false);
 
   $.post(action,allData, function(data, status){
     var result = JSON.parse(data); 
     if(result.message=='1'){
      $('.bd-ambilantrian').modal('show');
      $('.message').html('').hide(); 
     }else{
       $('.message').html(result.message).show(); 
     }
     $('.btn-kirim').attr("disabled", false);  
     
   });
   return false;
 } 
</script>
<x-template-adm-faskes></x-template-adm-faskes>
    <div class="container">
      <div class="row">
        <div class="col-12 text-center">
          <h2 id="heading-dash">Setting Layanan</h2>
        </div>
      </div>
    <div class="clearfix-45"></div>
    <div class="row justify-content-center mb-5">
      <a href="/setting_poli" class="col-sm-4 col-md-3 btn btn-ijo-faskes1 mb-3">
        <img class="ukuran-icon-inventory" src="icons/poli-faskes-icon.svg">
        Poli
      </a>
      <a href="/setting_dokter" class="col-sm-4 col-md-3 btn btn-ungu-faskes2 ml-4 mr-4 mb-3">
        <img class="ukuran-icon-inventory" src="icons/dokter-faskes-icon.svg">
        Dokter
      </a>
      <a href="/setting_tarif" class="col-sm-4 col-md-3 btn btn-biru-faskes2 mb-3">
        <img class="ukuran-icon-inventory" src="icons/tarif-faskes-icon.svg">
        Tarif
      </a>
    </div>

    <!-- alternatif lain -->
    <!-- <a href="adm-faskes/settings/index" class="col-xs-2 col-sm-2 col-md-2 col-lg-2 mb-5 btn btn-ijo-faskes1" style="text-decoration: none;">
      <img class="ukuran-icon-inventory" src="assets/icons/poli-faskes-icon.svg">
      Poli
    </a>

    <a href="adm-faskes/settings/setting_dokter" class="col-xs-2 col-sm-2 col-md-2 col-lg-2 mx-5 mb-5 btn btn-ungu-faskes2" style="text-decoration: none;">
      <img class="ukuran-icon-inventory" src="assets/icons/dokter-faskes-icon.svg">
      Dokter
    </a>

    <a href="adm-faskes/settings/setting_tarif" class="col-xs-2 col-sm-2 col-md-2 col-lg-2 mb-5 btn btn-biru-faskes2" style="text-decoration: none;">
      <img class="ukuran-icon-inventory" src="assets/icons/tarif-faskes-icon.svg">
      Tarif
    </a> -->

<div class="col-lg-12">
  <h4 class="text-purple text-center mb-5 mt-3">Kelola Klinik</h4>
    <form id="formpost" onsubmit="return checkPost(this.action)" action="adm-faskes/settings/submit_poli/">
      <div class="form-group row justify-content-center">
        <div class="col-6">
          <div class="row" style="display: flex; align-items: center;">
            <label for="inputNama" class="col-sm-3 col-form-label label-form">Nama Poli</label>
              <div class="col-sm-6 form-field no-padding">
                <input type="text" name="name" class="form-control" required>
              </div>
                <div class="col-lg-2 form-field ">
                  <input type="hidden" name="tambah" value="tambah">
                  <input type="submit" class="btn btn-purple" value="Tambah">
                </div>
              </div>
          </div>
        </div>          
      </div>
      <div class="form-group row">
        <div class="col-12" style="padding-top: 20px;">
          <div class="message" style="display: block;"> </div>
        </div>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table HMS-table-style table-striped" id="datatable" style="width: 100%;">
        <thead class="thead-tosca text-center">
          <tr>
            <th scope="col">No</th>
            <th scope="col">Nama Poli</th>
            <th scope="col">Status</th>
            <th scope="col">Aksi</th>
          </tr>
        </thead>
        <tbody class="text-center">
            @if (!empty($object))
                 @foreach ($object as $row)
                  <tr>
                      <th scope="row">{{ $loop->iteration }}</th> {{-- Untuk nomor urut --}}
                      <td>{{ $row['poliName'] }}</td>
                      <td>{{ $row['status'] }}</td>
                      <td>
                          @if ($row['status'] == 'Aktif')
                            <a class="text-success medium-icon" href="javascript:change_status('{{ $row['id'] }}', 'Non_Aktif')" data-toggle="tooltip" title="Change to Disable">
                              <img src="{{ asset('icons/circle-check-icon.svg') }}" class="ukuran-icon-faskes-setting">
                            </a>
                          @else
                            <a class="text-danger medium-icon" href="javascript:change_status('{{ $row['id'] }}', 'Aktif')" data-toggle="tooltip" title="Change to Enable">
                              <img src="{{ asset('icons/cross-icon.svg') }}" class="ukuran-icon-faskes-setting">
                            </a>
                          @endif
                            &nbsp;&nbsp;&nbsp;&nbsp;
                          <a class="text-info medium-icon" href="javascript:ShowForm('Ubah Poli', 'settings/ubah_poli/{{ $row['id'] }}')" data-toggle="tooltip" title="Edit">
                            <img src="{{ asset('icons/edit-icon.svg') }}" class="ukuran-icon-faskes-setting">
                          </a>
                      </td>
                  </tr>
                @endforeach
            @endif
        </tbody>
      </table>
    </div>
    <div class="container">
				<div class="row">
					  <div class="col-5">
							Showing
							{{ $object->firstItem() }}
							-
							{{ $object->lastItem() }}
							from
							{{ $object->total() }}
							data
						</div>
					  <div class="col">
				  <div class="d-flex justify-content-end">
						{{ $object->links() }}
				  </div>
				</div>                                
			</div>
		</div>
  </div>
<div class="col-12">
  <div class="message" style="display: none"> </div>
</div>
  </div>
    </div>
<!--end rectangle-11-->

<script type="text/javascript">
  function checkPost(action) {

    var allData = $('#formpost').serializeArray();
    $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
    $('.btn-kirim').attr("disabled", false);

    $.post(action, allData, function(data, status) {
      var result = JSON.parse(data);
      if (result.message == '1') {
        $('.bd-ambilantrian').modal('show');
        $('#modal_note').html('Pengaturan poli berhasil disimpan');
        $('#link_btn').html('<a href="adm-faskes/settings/index" class="btn btn-default">Kembali</a>');
        $('.message').html('').hide();
      } else {
        $('.message').html(result.message).show();
      }
      $('.btn-kirim').attr("disabled", false);

    });
    return false;
  }

  function change_status(id, status) {
    conf = confirm('Are you sure?');
    if (conf) {
      $.post("adm-faskes/settings/submit_poli/", {
        'id': id,
        'status': status,
        'tambah': 'edit'
      }, function(data, status) {
        var result = JSON.parse(data);
        if (result.message == '1') {
          alert('Data berhasil disimpan');
          location.reload();
        } else {
          alert('Tidak berhasil menyimpan data');
        }
      });
    }
  }
</script>

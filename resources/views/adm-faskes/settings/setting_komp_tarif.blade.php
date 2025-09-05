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
    <a href="/setting_dokter" class="col-sm-4 col-md-3 btn btn-ungu-faskes2 ml-4 mr-4 mb-3">
      <img class="ukuran-icon-inventory" src="icons/dokter-faskes-icon.svg">
      Dokter
    </a>
    <a href="/setting_tarif" class="col-sm-4 col-md-3 btn btn-biru-faskes1 mb-3">
      <img class="ukuran-icon-inventory" src="icons/tarif-faskes-icon.svg">
      Tarif
    </a>
  </div>
    <div class="col-12 no-padding">
      <form method="post" onkeydown="return event.key != 'Enter';">
        <div class="form-group row">
          <div class="col-sm-5 col-md-3 form-field">
            <input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari" />
          </div>
          <div class="col-sm-3 col-md-3 form-field">
            <input type="button" value="Cari" class="btn btn-ungu" id="btn-filter" />
          </div>

          <div class="col-sm-4 form-field">
            <a class="btn btn-ijo float-right" href="/tambah_setting_tarif">
              <img class="export-icon mr-1" src="icons/export-plus-icon.svg">
              Buat Baru
          </a>
          </div>

        </div>
      </form>
    </div>


    <div class="col-lg-12">
      <h4 class="text-purple">Kelola Data Komponen Tarif</h4>
      <div class="clearfix-20"></div>
      <div class="table-responsive">
        <table class="table table-striped HMS-table-style" id="datatable" style="width: 100%;">
          <thead class="thead-tosca text-center">
            <tr>
              <th class="align-middle" scope="col">No</th>
              <th class="align-middle" scope="col">Komponen Tarif</th>
              <th class="align-middle" scope="col">Harga</th>
              <th class="align-middle" scope="col">Notes</th>
              <th class="align-middle" scope="col">Tipe Tarif</th>
              <th class="align-middle" scope="col">Aksi</th>
            </tr>
          </thead>
          <tbody class="text-center">
                        @if (!empty($object) && count($object) > 0)
                            @foreach ($object as $row)
                                <tr class="tr-pemeriksaan">
                                    <td style="white-space: nowrap;" width="10">{{ ($object->currentPage() - 1) * $object->perPage() + $loop->iteration }}</td>
                                    <td style="white-space: nowrap;" width="100">{{ $row['rateComponent'] }}</td>
                                    <td style="white-space: nowrap;" width="100">{{ $row['price'] }}</td>
                                    <td style="white-space: nowrap;" width="100">{{ $row['notes'] }}</td>
                                    <td style="white-space: nowrap;" width="100">{{ $row['rateType'] }}</td>
                                    <td style="white-space: nowrap;" width="100">
                                        &nbsp;
                                        <a class="text-info medium-icon" href="{{ url('/edit_tarif/' . $row['id'] . '/' . $row['rateComponent'] . '/' . $row['price'] . '/' . $row['notes'] . '/' . $row['rateType']) }}" data-toggle="tooltip" title="Edit">
                                            <img src="{{ asset('icons/edit-icon.svg') }}" class="ukuran-icon-faskes-setting m-2">
                                        </a>
                                        <a class="text-danger medium-icon" href="javascript:delete_tarif({{ $row['id'] }})" data-toggle="tooltip" title="Delete">
                                            <img src="{{ asset('icons/trash-icon.svg') }}" class="ukuran-icon-faskes-setting">
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                            <td colspan="10" style="text-align: center;">No data available in table</td>
                            </tr>
                        @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
<!--end rectangle-11-->

<script type="text/javascript">
  function delete_tarif(id) {
    conf = confirm('Apakah ada akan menghapus data komponen tarif ini?');
    if (conf) {
      $.post("('adm-faskes/settings/delete_tarif/')", {
        'id': id
      }, function(data, status) {
        var result = JSON.parse(data);
        if (result.message == '1') {
          alert('Data berhasil dihapus');
          location.reload();
        } else {
          alert('Tidak berhasil menghapus data');
        }
      });

    }
  }
</script>
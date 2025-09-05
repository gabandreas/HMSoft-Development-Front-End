<x-kasir.template/>
<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center">
      <h2 id="heading-dash">Cetak Tebus Dalam</h2>
    </div>
  </div>
  <div class="clearfix-45"></div>
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <form method="post">
        <div class="form-group row justify-content-center">
          <div class="col-sm-7 form-field">
            <input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari" />
          </div>
          <div class="col-sm-2 form-field">
            <input type="button" value="Cari" class="btn btn-ijo" id="btn-filter" />
          </div>
        </div>
      </form>
    </div>

    <div class="col-lg-12">
      <div class="table-responsive">
        <table class="table table-striped HMS-table-style" id="datatable" style="width: 100%;">
          <thead class="thead-tosca text-center">
            <tr>
              <th class="align-middle" scope="col" width="10">No</th>
              <th class="align-middle" scope="col" width="100">No Resep</th>
              <th class="align-middle" scope="col" width="100">Nama Pasien</th>
              <th class="align-middle" scope="col" width="100">Resep</th>
              <th class="align-middle" scope="col" width="100">Poli</th>
              <th class="align-middle" scope="col" width="100">Aksi</th>
            </tr>
          </thead>
          <tbody class="text-center">
                        @if (!empty($object) && count($object) > 0)
                            @foreach ($object as $row)
                                <tr class="tr-pemeriksaan">
                                    <td style="white-space: nowrap;" width="10">{{ ($object->currentPage() - 1) * $object->perPage() + $loop->iteration }}</td>
                                    <td style="white-space: nowrap;" width="100">{{ $row['recipeNumber'] }}</td>
                                    <td style="white-space: nowrap;" width="100">{{ $row['patientName'] }}</td>
                                    <td style="white-space: nowrap;" width="100">{{ $row['medicineDescription'] }}</td>
                                    <td style="white-space: nowrap;" width="100">{{ $row['poliName'] }}</td>
                                    <td style="white-space: nowrap;" width="100">
                                        &nbsp;
                                        <a href="{{ url('/kasir/print_resep/' . $row['poliQueueId'] . '/' . $row['billId'] . '/' . session('puskesmasId')) }}" class="text-warning">
                                            <img class="infodown-icon" src="{{ asset('icons/print-black-icon.svg') }}" title="Cetak">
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
  <!--end row-->

</div>
<!--end rectangle-11-->

<script type="text/javascript">
  function show_print(id) {
    url = "cashier/cetak_tebus_dalam/print_struk/" + id;
    newwindow = window.open(url, 'printing', 'height=auto,width=auto');
    if (window.focus) {
      newwindow.focus()
    }
    return false;
  }

  function print_resep_type(){

    var type = "In"
    url = "cashier/cetak_tebus_dalam/print_resep/" + type;
    newwindow = window.open(url, 'printing', 'height=auto,width=auto');
    if (window.focus) {
      newwindow.focus()
    }
    return false;
  }
</script>
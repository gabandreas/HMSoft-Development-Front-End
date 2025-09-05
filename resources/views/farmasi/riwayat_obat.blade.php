<x-farmasi.template />
<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center">
      <h2 id="heading-dash">Riwayat Keluar-Masuk Obat</h2>
    </div>
  </div>
  <div class="clearfix-45"></div>
  <div class="row">
    <div class="col-lg-12">

      <form method="post" id="form-filter" onkeydown="return event.key != 'Enter';">
        <div class="form-group row">
          <div class="col-sm-6 col-md-6 col-lg-3 pl-0">
            <label style="color: transparent;">.</label>
            <input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari" />              
          </div>
          <div class="col-sm-6 col-md-6 col-lg-2">
            <label>Start Date</label>
            <input type="date" name="startdate" id="startdate" class="form-control col-sm-12 col-md-12 col-lg-12" />
          </div>

          <div class="col-sm-6 col-md-6 col-lg-2">
            <label>End Date</label>
            <input type="date" name="enddate" id="enddate" class="form-control col-sm-12 col-md-12 col-lg-12" />
          </div>
          <div class="col-sm-6 col-md-6 col-lg-5 pr-0" style="padding-top: 30px;">
            <input type="button" id="btn-filter" value="Cari" class="btn btn-ungu" />
            <a class="btn btn-ijo float-right" onclick="printxls();">
              <img class="export-icon" src="/icons/unduh-excel-icon.svg">
              Unduh Excel
            </a>
          </div>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table HMS-table-style table-striped" id="datatable">
          <thead class="thead-tosca text-center">
            <tr>
              <th class="align-middle" scope="col">No</th>
              <th class="align-middle" scope="col">Nama Obat</th>
              <th class="align-middle" scope="col">Qty</th>
              <th class="align-middle" scope="col">Expire Date</th>
              <th class="align-middle" scope="col">Batch</th>
              <th class="align-middle" scope="col">Satuan</th>
              <th class="align-middle" scope="col">Nama Pemberi Obat</th>
              <th class="align-middle" scope="col">Nama Pasien</th>
              <th class="align-middle" scope="col">Tanggal</th>
              <th class="align-middle" scope="col">Tipe</th>
              <th class="align-middle" scope="col">Catatan</th>
            </tr>
          </thead>
          <tbody class="text-center">
                @if (!empty($object) && count($object) > 0)
                    @foreach ($object as $row)
                        <tr class="tr-pemeriksaan">
                            <td scope="row">{{ ($object->currentPage() - 1) * $object->perPage() + $loop->iteration }}</td>
                            <td style="white-space: nowrap;">{{ $row['medicineName'] }}</td>
                            <td style="white-space: nowrap;">{{ $row['qty'] }}</td>
                            <td style="white-space: nowrap;">{{ $row['expiryDate'] }}</td>
                            <td style="white-space: nowrap;">{{ $row['batchNumber'] }}</td>
                            <td style="white-space: nowrap;">{{ $row['unitName'] }}</td>                     
                            <td style="white-space: nowrap;">{{ $row['giverName'] }}</td>
                            <td style="white-space: nowrap;">{{ $row['patientName'] }}</td>
                            <td style="white-space: nowrap;">
                            {{ \Carbon\Carbon::parse($row['createdDate'])->format('d-m-Y') }}
                            </td>
                            <td style="white-space: nowrap;">{{ $row['status'] }}</td>
                            <td style="white-space: nowrap;">{{ $row['note'] }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="11" style="text-align: center;">No data available in table</td>
                    </tr>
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
  <!--end row-->

</div>
<!--end rectangle-11-->
</div>
<!--end dashboard-background-dashboard-->

</div>
</div>
<script type="text/javascript">
 

  function printxlsx() {

    var search = $('#search').val();
    var startdate = $('#startdate').val();
    var enddate = $('#enddate').val();

    var $form = $(document.createElement('form')).css({
      display: 'none'
    }).attr("method", "POST").attr("action", "farmasi/inventory/xlsriwayatresepobat");
    var $input = $(document.createElement('input')).attr('name', 'search').val(search);
    var $inputStartDate = $(document.createElement('input')).attr('name', 'startdate').val(startdate);
    var $inputEndDate = $(document.createElement('input')).attr('name', 'enddate').val(enddate);

    $form.append($input, $inputStartDate, $inputEndDate);
    $("body").append($form);
  $form.submit();


  }
</script>
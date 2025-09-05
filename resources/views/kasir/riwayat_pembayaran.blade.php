<x-kasir.template/>
<style type="text/css">
  .toolbar {
    float: left;
  }
</style>
<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center">
      <h2 id="heading-dash">Riwayat Pembayaran</h2>
    </div>
  </div>
  <div class="clearfix-45"></div>
  <div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
      <div class="text-center content-antrian-poli"></div>
    </div>
    <div class="col-lg-12 no-padding">
      <form method="post" id="form-filter" onkeydown="return event.key != 'Enter';">
        <div class="form-group row">
          <div class="col-sm-6 col-md-6 col-lg-3">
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
          <div class="col-sm-6 col-md-6 col-lg-5" style="padding-top: 30px;">
            <input type="button" id="btn-filter" value="Cari" class="btn btn-ungu" />
            <a class="btn btn-ijo float-right" onclick="printxlsx();">
              <img class="export-icon" src="/icons/unduh-excel-icon.svg">
              Unduh Excel
            </a>
          </div>
        </div>
      </form>
    </div>
    <form method="GET" action="{{ url()->current() }}" id="filterForm">
        @csrf
        <div class="d-flex align-items-center mb-3">
        <label class="mr-2" style="white-space: nowrap; margin:20px; ">Show</label>
        <select id="entries" class="custom-select custom-select-sm form-control form-control-sm mr-3">
            <option value="10">10</option>
            <option value="20">20</option>
            <option value="50">50</option>
            <option value="100">100</option>
        </select>
        <label class="mr-2" style="white-space: nowrap;">entries</label>

            <!-- Sorting Data -->
            <label class="mr-2" style="white-space: nowrap;">Sorting Data</label>
            <select name="sort" id="sort" class="custom-select custom-select-sm form-control form-control-sm mr-3" onchange="document.getElementById('filterForm').submit();">
                @foreach ($sortOptions as $key => $value)
                    <option value="{{ $key }}" {{ request('sort') == $key ? 'selected' : '' }}>
                        {{ $value }}
                    </option>
                @endforeach
            </select>

            <!-- Type Selection -->
            <label class="mr-2">Tipe</label>
            <select name="type" id="type" class="custom-select custom-select-sm form-control form-control-sm mr-3" onchange="document.getElementById('filterForm').submit();">
                <option value="All" {{ request('type') == 'All' ? 'selected' : '' }}>All</option>
                @foreach ($typeList as $value)
                    <option value="{{ $value }}" {{ request('type') == $value ? 'selected' : '' }}>
                        {{ $value }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>
    <div class="col-lg-12">
      <div class="table-responsive" style="margin-top: -60px;">
        <table class="table table-striped HMS-table-style" id="datatable">
          <thead class="thead-tosca">
            <tr>
              <th class="text-center" scope="col">No</th>
              <th class="text-center" scope="col">Nama Pasien</th>
              <th class="text-center" scope="col">Kelurahan/Desa</th>
              <th class="text-center" scope="col">Poli</th>
              <th class="text-center" scope="col">Penjamin</th>
              <th class="text-center" scope="col">Tgl Tagihan</th>
              <th class="text-center" scope="col">Jumlah Tagihan</th>
              <th class="text-center" scope="col">Type</th>
              <th class="text-center" scope="col">Status Bayar</th>
              <th class="text-center" scope="col">Aksi</th>
            </tr>
          </thead>
          <tbody class="text-center">
                @if (!empty($object) && count($object) > 0)
                    @foreach ($object as $row)
                        <tr class="tr-pemeriksaan">
                            <td scope="row">{{ ($object->currentPage() - 1) * $object->perPage() + $loop->iteration }}</td>
                            <td style="white-space: nowrap;" width="10">{{ $row['patientName'] }}</td>
                            <td style="white-space: nowrap;" width="100">{{ $row['village'] }}</td>
                            <td style="white-space: nowrap;" width="200">{{ $row['poliName'] }}</td>
                            <td style="white-space: nowrap;" width="100">{{ $row['insurance'] }}</td>
                            <td style="white-space: nowrap;" width="100">
                            {{ \Carbon\Carbon::parse($row['billDate'])->format('d-m-Y') }}
                            </td>                                              
                            <td style="white-space: nowrap; color: #00DF98;" width="150">{{ number_format($row['grandtotal']?? 0, 2, '.', ',') }}</td>
                            <td style="white-space: nowrap;" width="100">{{ str_replace('_', ' ', $row['type']) }}</td>
                            <td style="white-space: nowrap;" width="100" class="text-center">{{ str_replace('_', ' ',$row['status']) }}</td>
                            <td style="white-space: nowrap;" width="100" class="text-center">
                            @if($row['type'] == "Rawat_Jalan")
                                  @if($row['statusphar'] == 'Diterima' || $row['statusphar'] == 'Telah_Dibayar')
                                      <a href="{{ url('/kasir/daftar_pembayaran/detail_rawat_jalan/' . $row['billId']) }}" class="text-info">
                                          <img class="infodown-icon" src="{{ asset('/icons/info-icon.svg') }}" title="Detail">
                                      </a>
                                      <a href="javascript:ShowForm('BATALKAN PEMBAYARAN', '{{ url('riwayat_pembayaran/show_cetak/' . $id . '/' . $row['billId'] . '/' . $row['patientId'] . '/' . $row['type']) }}')" class="text-danger">
                                          <i data-toggle="tooltip" title="Batalkan Pembayaran" class="fa fa-times-circle medium-icon"></i>
                                      </a>
                                  @else
                                      <a href="{{ url('/kasir/daftar_pembayaran/detail_rawat_jalan/' . $row['billId']) }}" class="text-info">
                                          <img class="infodown-icon" src="{{ asset('/icons/info-icon.svg') }}" title="Detail">
                                      </a>
                                  @endif
                              @elseif($row['type'] == "Cashier")
                                  @if($row['noResep'] == "Resep")
                                      @if($row['statusphar'] == 'Diterima' || $row['statusphar'] == 'Telah_Dibayar')
                                          <a href="{{ url('cashier/penjualan_obat/tambah_obat_resep/' . $row['billId']) }}" class="text-info">
                                              <i data-toggle="tooltip" title="Detail" class="fa fa-info-circle medium-icon"></i>
                                          </a>
                                          <a href="javascript:ShowForm('BATALKAN PEMBAYARAN', '{{ url('riwayat_pembayaran/show_cetak/' . $id . '/' . $row['billId'] . '/' . $row['patientId'] . '/' . $row['type']) }}')" class="text-danger">
                                              <i data-toggle="tooltip" title="Batalkan Pembayaran" class="fa fa-times-circle medium-icon"></i>
                                          </a>
                                      @else
                                          <a href="{{ url('cashier/penjualan_obat/tambah_obat_resep/' . $row['billId']) }}" class="text-info">
                                              <i data-toggle="tooltip" title="Detail" class="fa fa-info-circle medium-icon"></i>
                                          </a>
                                      @endif
                                  @else
                                      @if($row['statusphar'] == 'Diterima' || $row['statusphar'] == 'Telah_Dibayar')
                                          <a href="{{ url('cashier/penjualan_obat/tambah_obat_tanpa_resep/' . $row['billId']) }}" class="text-info">
                                              <i data-toggle="tooltip" title="Detail" class="fa fa-info-circle medium-icon"></i>
                                          </a>
                                          <a href="javascript:ShowForm('BATALKAN PEMBAYARAN', '{{ url('riwayat_pembayaran/show_cetak/' . $id . '/' . $row['billId'] . '/' . $row['patientId'] . '/' . $row['type']) }}')" class="text-danger">
                                              <i data-toggle="tooltip" title="Batalkan Pembayaran" class="fa fa-times-circle medium-icon"></i>
                                          </a>
                                      @else
                                          <a href="{{ url('cashier/penjualan_obat/tambah_obat_tanpa_resep/' . $row['billId']) }}" class="text-info">
                                              <i data-toggle="tooltip" title="Detail" class="fa fa-info-circle medium-icon"></i>
                                          </a>
                                      @endif
                                  @endif
                              @else
                                  @if($row['statusphar'] == 'Diterima' || $row['statusphar'] == 'Telah_Dibayar')
                                      <a href="{{ url('/kasir/daftar_pembayaran/detail_rawat_jalan/' . $row['billId']) }}" class="text-info">
                                          <i data-toggle="tooltip" title="Detail" class="fa fa-info-circle medium-icon"></i>
                                      </a>
                                      <a href="javascript:ShowForm('BATALKAN PEMBAYARAN', '{{ url('riwayat_pembayaran/show_cetak/' . $id . '/' . $row['billId'] . '/' . $row['patientId'] . '/' . $row['type']) }}')" class="text-danger">
                                          <i data-toggle="tooltip" title="Batalkan Pembayaran" class="fa fa-times-circle medium-icon"></i>
                                      </a>
                                  @else
                                      <a href="{{ url('/kasir/daftar_pembayaran/detail_rawat_jalan/' . $row['billId']) }}" class="text-info">
                                          <i data-toggle="tooltip" title="Detail" class="fa fa-info-circle medium-icon"></i>
                                      </a>
                                  @endif
                              @endif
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
</div>
</div>
<script type="text/javascript">
  function show_print(bill_id) {
    url = "cashier/rawat_jalan/print_struk/" + bill_id;
    newwindow = window.open(url, 'printing', 'height=auto,width=auto');
    if (window.focus) {
      newwindow.focus()
    }
    return false;
  }

  function printxlsx() {

    var search = $('#search').val();
    var startdate = $('#startdate').val();
    var enddate = $('#enddate').val();
    var type = $('#type').val();
    // var sort = $('#sort').val();
    // var length = $('[name="datatable_length"]').val();
    // alert(search +'  '+startdate+' '+enddate); 

    var $form = $(document.createElement('form')).css({
      display: 'none'
    }).attr("method", "POST").attr("action", "cashier/riwayat_pembayaran/xlsrajal");
    var $input = $(document.createElement('input')).attr('name', 'search').val(search);
    var $startdate = $(document.createElement('input')).attr('name', 'startdate').val(startdate);
    var $enddate = $(document.createElement('input')).attr('name', 'enddate').val(enddate);
    var $type = $(document.createElement('input')).attr('name', 'type').val(type);
    // var $sort = $(document.createElement('input')).attr('name', 'sort').val(sort);
    // var $length = $(document.createElement('input')).attr('name', 'length').val(length);

    $form.append($input, $startdate, $enddate, $type);
    $("body").append($form);
    $form.submit();


  }

  function cancel_payments(billId, patientId) {
    var keterangan = $('#keterangan').val();
    if (keterangan == "" || keterangan == null) {
      alert("Keterangan tidak boleh kosong");
      return false;
    }
    $.post("('cashier/rawat_jalan/cancel_payment/')", {
      'billId': billId,
      'patientId': patientId,
      'keterangan': keterangan
    
    }, function(data, status) {
      var result = JSON.parse(data);
      // console.log(result);
      if (result.message == '1') {
        alert('Tagihan berhasil dibatalkan');
        location.reload();
      } else {
        alert('Pembatalan Tagihan gagal');
      }
    });
  }

  
</script>
<script>
   document.addEventListener('DOMContentLoaded', function() {
    const entriesDropdown = document.getElementById('entries');
    const dataTableRows = document.querySelectorAll('#dataTable tbody tr');

    // Fungsi untuk mengatur jumlah entri yang ditampilkan di tabel
    function updateTableEntries(entries) {
        // Menyembunyikan semua baris
        dataTableRows.forEach(row => row.style.display = 'none');
        
        // Menampilkan baris sesuai jumlah yang dipilih
        for (let i = 0; i < entries && i < dataTableRows.length; i++) {
            dataTableRows[i].style.display = '';
        }
    }

    // Event listener untuk menangani perubahan dropdown
    entriesDropdown.addEventListener('change', function() {
        const selectedEntries = parseInt(entriesDropdown.value);
        updateTableEntries(selectedEntries);
    });

    // Memuat data default ketika halaman pertama kali dimuat (tampilkan 10 entri pertama)
    updateTableEntries(10);
});


</script>
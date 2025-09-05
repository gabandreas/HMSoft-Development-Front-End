<x-kasir.template/>
<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center">
      <h2 id="heading-dash">Daftar Pembayaran</h2>
    </div>
  </div>
  <div class="clearfix-45"></div>
  <div class="row">
    <div class="col-lg-12">
      <form method="post" id="form-filter">
        @csrf
        <div class="form-group row justify-content-center">
          <div class="col-sm-3 col-md-3 col-lg-3 form-field">
            <input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari" />
          </div>
          <div class="col-sm-1 form-field">
            <input type="button" id="btn-filter" value="Cari" class="btn btn-ijo" />
          </div>
        </div>
      </form>
    </div>
    <!-- <div class="col-lg-5">
      <div class="form-group row">
        <div class="col form-field text-right">
          <a href="cashier/penjualan_obat/tambah_obat_tanpa_resep" class="btn btn-pink">PENJUALAN OBAT</a>
        </div>
      </div>
    </div> -->
    <form method="GET" action="{{ url()->current() }}" id="filterForm">
        @csrf
        <div class="d-flex align-items-center mb-3">
            <label class="mr-2" style="white-space: nowrap;">Show</label>
            <select name="entries" id="entries" class="custom-select custom-select-sm form-control form-control-sm mr-3" onchange="document.getElementById('filterForm').submit();">
                @foreach ($entriesOptions as $option)
                    <option value="{{ $option }}" {{ request('entries', 10) == $option ? 'selected' : '' }}>
                        {{ $option }}
                    </option>
                @endforeach
            </select>
            <label class="mr-2" style="white-space: nowrap;">entries</label>
            
            <label class="mr-2" style="white-space: nowrap;">Sorting Data</label>
            <select name="sort" id="sort" class="custom-select custom-select-sm form-control form-control-sm mr-3" onchange="document.getElementById('filterForm').submit();">
                @foreach ($sortOptions as $key => $value)
                    <option value="{{ $key }}" {{ request('sort') == $key ? 'selected' : '' }}>
                        {{ $value }}
                    </option>
                @endforeach
            </select>

            <label class="mr-2">Tipe</label>
            <select name="type" id="type" class="custom-select custom-select-sm form-control form-control-sm mr-3" onchange="document.getElementById('filterForm').submit();">
                <option value="All" {{ request('type') == 'All' ? 'selected' : '' }}>All</option>
                @foreach ($typeList as $typeItem)
                    <option value="{{ $typeItem['type'] }}" {{ request('type') == $typeItem['type'] ? 'selected' : '' }}>
                        {{ $typeItem['type'] }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>
    <div class="col-lg-12">
      <div class="table-responsive">
        <table class="table HMS-table-style table-striped" id="datatable">
          <thead class="thead-tosca text-center">
            <tr>
              <th class="align-middle" scope="col" >No</th>
              <th class="align-middle" scope="col" >Tanggal</th>
              <th class="align-middle" scope="col" >Nama Pasien</th>
              <th class="align-middle" scope="col" >Kelurahan/Desa</th>
              <th class="align-middle" scope="col" >Poli</th>
              <th class="align-middle" scope="col" >Penjamin</th>
              <th class="align-middle" scope="col" >Jumlah Tagihan</th>
              <th class="align-middle" scope="col" >Tipe</th>
              <th class="align-middle" scope="col" class="text-center" >Status Bayar</th>
              <th class="align-middle" scope="col" class="text-center" >Aksi</th>
            </tr>
          </thead>
          <tbody class="text-center">
                @if (!empty($object) && count($object) > 0)
                    @foreach ($object as $row)
                        <tr class="tr-pemeriksaan">
                            <td scope="row">{{ $loop->iteration }}</td>
                            <td style="white-space: nowrap;" width="10">
                            {{ \Carbon\Carbon::parse($row['billDate'])->format('d-m-Y') }}
                            </td>
                            <td style="white-space: nowrap;" width="100">{{ $row['patientName'] }}</td>
                            <td style="white-space: nowrap;" width="200">{{ $row['village'] }}</td>
                            <td style="white-space: nowrap;" width="100">{{ $row['poliName'] }}</td>
                            <td style="white-space: nowrap;" width="100">{{ $row['insurance'] }}</td>                                              
                            <td style="white-space: nowrap;" width="150">{{ number_format($row['grandtotal']?? 0, 2, '.', ',') }}</td>
                            <td style="white-space: nowrap;" width="100">{{ str_replace('_', ' ', $row['type']) }}</td>
                            <td style="white-space: nowrap;" width="100" class="text-center">{{ str_replace('_', ' ',$row['status']) }}</td>
                            <td style="white-space: nowrap;" width="100" class="text-center">
                              @if ($row['type'] == "Rawat_Jalan" && session('detail')['status'] == 'open')
                                  <a href="{{ url('/kasir/daftar_pembayaran/detail_rawat_jalan/' . $row['billId']) }}" class="text-success">
                                      <img src="{{ asset('icons/money-icon.svg') }}" title="Bayar">
                                  </a>
                              @elseif ($row['type'] == "Cashier")
                                  @if ($row['noResep'] == "Resep" && session('detail')['status'] == 'open')
                                      <a href="{{ url('cashier/penjualan_obat/tambah_obat_resep/' . $row['billId']) }}" class="text-success">
                                          <img src="{{ asset('icons/money-icon.svg') }}" title="Bayar">
                                      </a>
                                  @elseif (session('detail')['status'] == 'open')
                                      <a href="{{ url('cashier/penjualan_obat/tambah_obat_tanpa_resep/' . $row['billId']) }}" class="text-success">
                                          <img src="{{ asset('icons/money-icon.svg') }}" title="Bayar">
                                      </a>
                                  @endif
                              @elseif (session('detail')['status'] == 'open')
                                  <a href="{{ url('/kasir/daftar_pembayaran/detail_rawat_jalan/' . $row['billId']) }}" class="text-success">
                                      <img src="{{ asset('icons/money-icon.svg') }}" title="Bayar">
                                  </a>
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
 
</script>
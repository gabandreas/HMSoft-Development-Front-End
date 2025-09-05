<x-farmasi.template />
<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center">
      <h2 id="heading-dash">Inventory Obat</h2>
    </div>
  </div>
  <div class="clearfix-45"></div>
  <div class="row">
    <div class="col-lg-12">
      <div class="form-group row">
        <!-- <div class="col-sm-6 col-md-6 col-lg-6 form-field">
          <a href="farmasi/inventory/index" class="btn btn-blue round-50">OBAT</a>
          <a href="farmasi/inventory/inventory_non_obat" class="btn btn-default round-50">NON OBAT</a>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-6 form-field text-right">
          <a class="btn btn-blue" href="farmasi/inventory/riwayat_obat">RIWAYAT KELUAR-MASUK OBAT</a>
        </div> -->

        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-4">
          <div class="text-center content-antrian-poli">
            <a href="/farmasi/inventory" class="btn btn-ijo-inventory1">
              <img class="ukuran-icon-inventory" src="/icons/inven-obat-icon.svg">
              Obat
            </a>
            <a href="/farmasi/inventory_non_obat" class="btn btn-ungu-inventory2 ml-4">
              <img class="ukuran-icon-inventory" src="/icons/inven-non-obat-icon.svg">
              Non Obat
            </a>
          </div>
        </div>
      </div>


      <form method="post" id="form-filter" onkeydown="return event.key != 'Enter';">
        <div class="form-group row">
          <div class="col-sm-6 col-md-3 form-field pl-0">

            <input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari" />
          </div>

          <div class="col-sm-6 col-md-4 form-field pl-0 pr-0">
            <input type="button" id="btn-filter" value="Cari" class="btn btn-ungu" />
            <a href="#" onclick="printxlsx();" class="btn btn-biru ml-2">
              <img class="bentuk-icon" src="/icons/unduh-excel-icon.svg">
              Unduh Excel
            </a>
          </div>
          <div class="col-sm-12 col-md-5 col-lg-5 form-field text-right pl-0 pr-0">
            <a href="#" data-toggle="modal" data-target=".modal-obat" class="btn btn-ijo">
              <img class="bentuk-icon" src="/icons/plus-icon.svg">
              Tambah Obat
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
              <th class="align-middle" scope="col">Harga Satuan Terkecil</th>
              <th class="align-middle" scope="col">Expire Date</th>
              <th class="align-middle" scope="col">Batch Number</th>
              <th class="align-middle" scope="col">Bahan Aktif</th>
              <th class="align-middle" scope="col">Golongan</th>
              <th class="align-middle" scope="col">Kategori</th>
              <th class="align-middle" scope="col">Digunakan Oleh</th>
              <th class="align-middle" scope="col">Bentuk Obat</th>
              <th class="align-middle" scope="col">Satuan</th>
              <th class="align-middle" scope="col">Stok</th>
              <th class="align-middle" scope="col">Status</th>
              <th class="align-middle" scope="col" class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="text-center">
            @if (!empty($object) && count($object) > 0)
                @foreach ($object as $row)
                    <tr class="tr-pemeriksaan">
                        <td scope="row">{{ $loop->iteration }}</td>
                        <td style="white-space: nowrap;">{{ $row['medicineName'] }}</td>
                        <td style="white-space: nowrap;">{{ $row['cost'] }}</td>
                        <td style="white-space: nowrap;">
                        {{ \Carbon\Carbon::parse($row['expiryDate'])->format('d-m-Y') }}
                        </td>
                        <td style="white-space: nowrap;">{{ $row['batchNumber'] }}</td>
                        <td style="white-space: normal; word-wrap: break-word; max-width: 200px;">
                            {{ $row['activeIngredients'] }}
                        </td>                        
                        <td style="white-space: nowrap;">{{ $row['medicineGroup'] }}</td>
                        <td style="white-space: nowrap;">{{ $row['medicineCategory'] }}</td>
                        <td style="white-space: nowrap;">{{ $row['usedBy'] }}</td>
                        <td style="white-space: nowrap;">{{ $row['medicineForm'] }}</td>
                        <td style="white-space: nowrap;">{{ $row['dimensionName'] }}</td>
                        <td style="white-space: nowrap;">{{ $row['stock'] }}</td>
                        <td style="white-space: nowrap;">
                            @if ($row['statStock'] == "1")
                                {{ "Stockable" }}
                            @else
                                {{ "Unstockable" }}
                            @endif
                        </td>
                          <td style="white-space: nowrap;">
                              @if ($row['statStock'] == "1")
                                  <a href="#" onclick="tambahstok({{ $row['id'] }})" title="Penyesuaian Stok" style="padding-right: 15px;">
                                      <img src="{{ asset('icons/penyesuaian-icon.svg') }}" />
                                  </a>
                              @endif

                              <a href="/farmasi/edit_inventory" onclick="ubah_obat({{ $row['id'] }})" title="Edit Obat" style="padding-right: 15px;">
                                  <img src="{{ asset('icons/edit-icon.svg') }}" />
                              </a>

                              <a href="#" onclick="delete_obat({{ $row['id'] }})" title="Delete Obat">
                                  <img src="{{ asset('icons/trash-icon.svg') }}" />
                              </a>
                          </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="14" style="text-align: center;">No data available in table</td>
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
</div>
</div>

<!-- Modal Detail STOK OBAT -->
<div class="modal fade modal-obat-detail" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <div class="modal-title">
          <h4 class="modal-title text-center">DETAIL STOK OBAT</h4>
        </div>
        <div class="col-lg-12">
          <div class="table-responsive">
            <table class="table HMS-table-style table-striped" id="show_resep">
              <thead class="thead-tosca">
                <tr>
                  <th scope="col">NO</th>
                  <th scope="col">BATCH NUMBER</th>
                  <th scope="col">EXPIRE DATE</th>
                  <th scope="col">NAMA OBAT</th>
                  <th scope="col">SATUAN</th>
                  <th scope="col">STOK</th>
                </tr>
              </thead>
                
              <tbody>
              <tr>
                  <td>1</td>
                  <td>123</td>
                  <td>12-01-2030</td>
                  <td>Test Obat</td>
                  <td>Tablet</td>
                  <td>100</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="row">
          <div class="col text-center">
            <a href="#" data-dismiss="modal" aria-label="Close" class="btn btn-default">KEMBALI</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</div><!-- end modal-->


<!-- Modal TAMBAH STOK OBAT -->
<div class="modal fade modal-obat-tambah" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-body">

        <h4 class="modal-title mt-3">Penyesuaian Stok Obat</h4>
        <form method="post" id="form-tambah-stok" action="('farmasi/inventory/tambah_stok_inventoryobat') ?>" onsubmit="return checkPost(this.action,'form-tambah-stok')">
          @csrf
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Nama Obat</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="hidden" name="id_obat_upt" id="id_obat_upt" class="form-control">
              <input type="text" name="nama_obat_upt" id="nama_obat_upt" class="form-control" disabled>
            </div>
          </div>
          <div id="satuan_obat_upt"></div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Stok</label>
            <div class="col-sm-3 form-field no-padding">
              <input type="number" required="required" name="stok_upt" id="stok_upt" class="form-control col-sm-10">
            </div>
            <div class="col-sm-5 form-field no-padding">
              <select required="required" class="form-control col-sm-6" name="satuan_stok_obat_upt" id="satuan_stok_obat_upt">

              </select>
            </div>
          </div>
          <div class="form-group row">
            <div class="col no-padding" id="show_satuan_stok_obat_upt" style="font-size: 13px;">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Expire Date </label>
            <div class="col-sm-8 form-field no-padding">
              <input type="date" name="expire_upt" id="expire_upt" class="form-control">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Batch Number</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="batch_upt" id="batch_upt" class="form-control">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Tipe</label>
            <div class="col-sm-8 form-field no-padding">
              <select required="required" on class="form-control" name="tipe" id="tipe" onchange="changeTipe()">
                <option value="">Pilih Tipe</option>
                <option value="Penerimaan">Penerimaan</option>
                <option value="Pengembalian">Pengembalian</option>
                <option value="Koreksi">Koreksi</option>
                <option value="Pengeluaran_Farmasi">Pengeluaran Farmasi</option>
              </select>
              <p id="tipeCheck" style="font-size: 14px; color: red; margin:0px; font-weight: 500;"></p>
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Catatan</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="note" id="note" class="form-control">
            </div>
          </div>
          <div class="form-group row">
            <div class="col-sm-12 form-field no-padding" style="padding-top: 20px">
              <div class="message" style="display: none"> </div>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-lg-12 form-field text-right">
              <a href="#" data-dismiss="modal" aria-label="Close" class="btn btn-batal">Batal</a>
              <!-- <button type="submit" onclick="submit()s" name="SIMPAN" class="btn btn-blue" data-toggle="modal" data-target=".bd-ambilantrian">SIMPAN</button>  -->
              <button type="submit" id="btn-kirim" name="SIMPAN" class="btn btn-simpan ml-2">Simpan</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div><!-- end modal-->



<!-- Modal -->
<div class="modal fade modal-obat" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"><i class="fa fa-times"></i></span>
        </button>
        <h4 class="modal-title mt-3">Tambah Obat</h4>
        <form method="post" id="form-tambah-obat" action="('farmasi/inventory/tambah_inventoryobat') ?>" onsubmit="return checkPost(this.action,'form-tambah-obat')">
          <!--  <form> -->
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Nama Obat</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="nama_obat" id="nama_obat" class="form-control" required="required">
              <input type="hidden" name="tambah" value="tambah" class="form-control">
            </div>
          </div>
           <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Pabrikan</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="pabrikan" id="pabrikan" class="form-control"  required="required">
            </div>
          </div>
           <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Merk</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="merk" id="merk" class="form-control"  required="required">
            </div>
          </div>
           <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Paten</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="paten" id="paten" class="form-control"  required="required">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Bahan Aktif</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="bahan_aktif" id="bahan_aktif" class="form-control"  required="required">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Golongan</label>
            <div class="col-sm-7 form-field no-padding">
              <input type="text" name="gol_obat[]" id="gol_obat" class="form-control" required="required">
            </div>
            <div class="col-sm-1 form-field align-self-center">
              <a href="javascript:tambah_gol()"><i class="fa fa-plus"></i></a>
            </div>
          </div>
          <div id="golongan"></div>

          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Kategori</label>
            <div class="col-sm-8 form-field no-padding">
              <select class="form-control" name="kategori" id="kategori" required="required">
                <option value="Obat Tanpa Resep Dokter" selected="selected">Obat Tanpa Resep Dokter</option>
                <option value="Obat Dengan Resep Dokter">Obat Dengan Resep Dokter</option>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Digunakan Oleh</label>
            <div class="col-sm-8 form-field no-padding">
              <select class="form-control" name="digunakan_oleh" id="digunakan_oleh" required="required">
                <option value="Dewasa" selected="selected">Dewasa</option>
                <option value="Anak Kecil">Anak Kecil</option>
                <option value="Dewasa dan Anak Kecil">Dewasa dan Anak Kecil</option>
                <option value="Ibu Hamil">Ibu Hamil</option>
                <option value="Semua Golongan">Semua Golongan</option>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Bentuk Obat</label>
            <div class="col-sm-8 form-field no-padding">
              <select class="form-control" name="bentuk_obat" id="bentuk_obat" required="required">
              <option value="">Select</option>
             
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Satuan Dasar</label>
            <div class="col-7 form-field no-padding" style="padding-bottom:5px">
            <select onchange="kodesatuan(this.value, 1);" name="satuan_obat[]" id="satuan_obat" class="form-control" required="required">
                <option value="">Select</option>
                
            </select>
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Status</label>
            <div class="col-sm-8 form-field no-padding">
              <select onchange="status_stock(this.value)" class="form-control" name="status" id="status" required="required">
                <option value="1" selected="selected">Stockable</option>
                <option value="0">Unstockable</option>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Expire Date </label>
            <div class="col-sm-8 form-field no-padding">
              <input type="date" name="expire" id="expire" class="form-control" required="required">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Batch Number</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="batch" id="batch" class="form-control" required="required">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Harga Satuan Terkecil</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="number" min="0" name="harga" id="harga" class="form-control" required="required">
            </div>
          </div>
          <div class="form-group row">
            <div class="col-sm-12 form-field no-padding" style="padding-top: 20px">
              <div class="message" style="display: none"> </div>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-lg-12 form-field text-right">
              <a href="#" class="btn btn-batal" data-dismiss="modal">Batal</a>
              <button type="submit" id="btn-kirim" name="SIMPAN" class="btn btn-simpan ml-2">Simpan</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>



<!-- Modal -->
<div class="modal fade bd-ambilantrian" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <div class="pendaftaran-pasien text-center">
          <i class="fa fa-check-circle text-success extra-big-icon"></i>
          <div class="content-pendaftaran-pasien">
            <h4>Berhasil</h4>
            <div class="modal-note">Data di inventori farmasi berhasil disimpan</div>
            <a href="farmasi/inventory/index" class="btn btn-default">Kembali</a>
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
<div class="modal fade hapus_obat" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <div class="pendaftaran-pasien text-center">
          <i class="fa fa-check-circle text-success extra-big-icon"></i>
          <div class="content-pendaftaran-pasien">
            <h4>Berhasil</h4>
            <div class="modal-note">Hapus Data Inventory obat berhasil</div>
            <a href="farmasi/inventory/index" class="btn btn-default">Kembali</a>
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
<!-- <script src="assets/bootstrap/js/jquery-3.3.1.min.js"></script>
<script src="assets/bootstrap/js/popper.min.js"></script>
<script src="assets/bootstrap/js/bootstrap.min.js"></script> -->
<script type="text/javascript">
  function checkPost(action, formname) {
    // alert(action+''+formname);
    var allData = $('#' + formname).serializeArray();
    // alert(allData);
    $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
    $('.btn-kirim').attr("disabled", true);
    // $(this).find('form')[0].reset();
    $.post(action, allData, function(data, status) {
      var result = JSON.parse(data);
      if (result.message == '1') {
        // $('.bd-antrianpoli').modal('hide'); 
        $('.bd-ambilantrian').modal('show');

        // $('.modal-title').html('No antrian anda:');
        // $('.no-urut').html(''+result.no_urut);

        $('.message').html('').hide();
      } else {
        $('.message').html(result.message).show();
      }
      $('.btn-kirim').attr("disabled", false);

    });
    return false;
  }

  // function checkPost2(action){
  //   // alert(action);
  //   var allData = $('#form-inv-obat2').serializeArray();
  //   // alert(allData);
  //   // $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
  //   $('.btn-kirim').attr("disabled", true);
  //   // $(this).find('form')[0].reset();
  //   $.post(action,allData, function(data, status){
  //     var result = JSON.parse(data); 
  //     if(result.message=='1'){   
  //       // $('.bd-antrianpoli').modal('hide'); 
  //       $('.bd-ambilantrian').modal('show');

  //       // $('.modal-title').html('No antrian anda:');
  //       // $('.no-urut').html(''+result.no_urut);

  //       $('.message').html('').hide(); 
  //     }else{
  //       $('.message').html(result.message).show(); 
  //     }
  //     $('.btn-kirim').attr("disabled", false);  

  //   });
  //   return false;
  // }





  num_urut_gol = 1;

  function tambah_gol() {
    num_urut_gol += 1;
    $('#golongan').append('<div class="form-group row" id="row_gol' + num_urut_gol + '"><div class="offset-lg-4 offset-md-4 col-lg-7 col-md-7 col-sm-7 form-field no-padding"><input type="text" name="gol_obat[]" id="gol_obat' + num_urut_gol + '" class="form-control"></div><div class="col-sm-1 form-field align-self-center"><i class="fa fa-minus text-danger small-icon" onclick="remove(' + num_urut_gol + ')" style="cursor:pointer"></i> </div></div>');

  }

  function remove(num) {
    $('#row_gol' + num).remove();
  }


  num_urut_sat = 1;

  function tambah_sat() {
    var id = $('#kode_satuan').val();
    // if (id=='') {
    //   alert('Silahkan Memilih satuan terlebih dahulu');
    // }else{



    num_urut_sat += 1;
    // alert(id);
    var $sat_obat = $('#sat_obat');
    $.post("('farmasi/inventory/getunit/') ?>", {
      'id': id
    }, function(data) {


      var satuan = JSON.parse(data);
      $sat_obat.append('<div class="form-group row" id="row_gol' + num_urut_sat + '"><div class="col-lg-7 form-field no-padding"><select onchange="kodesatuan(this.value);" name="satuan_obat[]" id="satuan_obat' + num_urut_sat + '" class="form-control"><option value="">Select</option></select></div><div class="col-sm-1 form-field"><i class="fa fa-minus text-danger medium-icon" onclick="remove(' + num_urut_sat + ')" style="cursor:pointer"></i></div></div>');
      $.each(satuan, function(i, p) {
        // alert(satuan);
        // console.log(satuan);
        $('#satuan_obat' + num_urut_sat).append('<option value="' + p.id + '">' + p.dimensionName + '</option>');
      });

      // $sat_obat.append('');

    });

    // }

    
  }

  // function remove(num){
  //   $('#row_gol'+num).remove();
  // }

  function kodesatuan(id) {
    // alert(id+'asdasd');
    $('#kode_satuan').val(id);

  }

  function satuan() {
    var sel = document.getElementById('satuan_stok_obat');
    var length = sel.options.length;
    for (i = length - 1; i >= 0; i--) {
      sel.options[i] = null;
    }

    var satval = $("select[name='satuan_obat[]']")
      .map(function() {
        return $(this).val();
      }).get();

    var sattxt = $("select[name='satuan_obat[]'] option:selected")
      .map(function() {
        return $(this).text();
      }).get();

    for (var i = 0; i < satval.length; i++) {
      var opt = document.createElement('option');
      opt.innerHTML = sattxt[i];
      opt.value = satval[i];
      sel.appendChild(opt);
    }
  }

  num_urut = 1;

  function tes(id) {
    num_urut_sat += 1;
    // alert(id);
    $.post("('farmasi/inventory/getunit/') ?>", {
      'id': id
    }, function(data) {
      var $lantai = $('.lantai');
      $lantai.empty();
      lantai = JSON.parse(data);
      $lantai.append('<option value="">Select</option>');
      for (var i = 1; i <= lantai.numberOfFloor; i++) {
        $lantai.append('<option value="' + i + '">' + i + '</option>');
      }
    });
  }

  // function submit(){
  //   $('.bd-ambilantrian').modal('show');

  // }

  // function kembali(){
  //   $('.modal-obat').modal('hide');
  //   $(this).find('form')[0].reset();
  // }

  function viewstok(id_obat){
    $('.modal-obat-detail').modal('show');
  }

  function tambahstok(id_obat) {
    $('.modal-obat-tambah').modal('show');
    $.post("('farmasi/inventory/get_obat') ?>", {
      'id': id_obat
    }, function(data) {
      var obat = JSON.parse(data);
      $('#id_obat_upt').val(obat["medicine_obat"].id);
      $('#nama_obat_upt').val(obat["medicine_obat"].medicineName);
      $('#expire_upt').val(obat["medicine_obat"].expiryDate);
      $('#batch_upt').val(obat["medicine_obat"].batchNumber);

      $("#satuan_stok_obat_upt").attr("onchange", "stok_obat_upt(" + id_obat + ")");

      $("#show_satuan_stok_obat_upt").append("<input type='hidden' name='amount' value='" + obat["amount"][0] + "'>");

      for(i = 0; i < obat["id_satuan_obat"].length; i++){
        $("#satuan_stok_obat_upt").append(
          "<option id='option_satuan_" + i + "' value='" + obat["id_satuan_obat"][i] + "_" + obat["satuan_obat"][i] + "'>" + obat["satuan_obat"][i] + "</option>"
        );
      }
    });
  }

  function stok_obat_upt(id_obat){
    $.post("('farmasi/inventory/get_obat') ?>", {
      'id': id_obat
    }, function(data) {
      var satuan = JSON.parse(data);
      satuan_obat = $("#satuan_stok_obat_upt").find('option:selected').attr('id');
      satuan_konversi = $("#satuan_stok_obat_upt").find('option:selected').html();

      satuan_dasar  = satuan["base_uom"];
      get_number    = satuan_obat.split("_");
      get_number    = get_number[get_number.length - 1];
      amount        = satuan["amount"][get_number];
      
      if(satuan_obat == "option_satuan_0"){
        $("#show_satuan_stok_obat_upt").html("");
      }else{
        $("#show_satuan_stok_obat_upt").html("");
        $("#show_satuan_stok_obat_upt").append(
          "<p class='offset-4' id='txt_satuan_dasar' style='margin-bottom: 0px; margin-top: 5px;'> 1 " + satuan_konversi + " / " + amount + " " + satuan_dasar + "</p>" +
          "<input type='hidden' name='amount' value='" + amount + "'>"
          );
      }

    });

  }

  $(".modal").on("hidden.bs.modal", function() {
    // $(".modal-non-obat").html("");
    $(this).find('form')[0].reset();
    $("#sat_obat").html("");
    $("#golongan").html("");
  });

  
  function printxlsx() {

    var search = $('#search').val();

    // alert(search +'  '+startdate+' '+enddate); 

    var $form = $(document.createElement('form')).css({
      display: 'none'
    }).attr("method", "POST").attr("action", "farmasi/inventory/xlsinventory");
    var $input = $(document.createElement('input')).attr('name', 'search').val(search);

    $form.append($input);
    $("body").append($form);
    $form.submit();


  }

  function ubah_obat(id_obat) {
   // alert(id_obat);

   var $form = $(document.createElement('form')).css({
      display: 'none'
    }).attr("method", "POST").attr("action", "/farmasi/edit_inventory");

    var $input = $(document.createElement('input')).attr('name', 'id_obat').val(id_obat);
    var $csrf = $(document.createElement('input')).attr('name', '_token').val('{{ csrf_token() }}');

    $form.append($input).append($csrf);
    $("body").append($form);
    $form.submit();


  }

  function edit_obat(id_obat) {
    // var idobat=id_obat;
    // alert(id_obat);
    $('.modal-obat-edit').modal('show');
    $.post("('farmasi/inventory/get_obat') ?>", {
      'id': id_obat
    }, function(data) {


      var obat = JSON.parse(data);
      // console.log(obat);
      // for (var i = 1; i <= obat.length; i++) { 
      $('#id_obat_edit').val(obat.id);
      $('#nama_obat_edit').val(obat.medicineName);
      $('#bahan_aktif_edit').val(obat.activeIngredients);
      $('#kategori_edit').val(obat.medicineCategory);
      $('#digunakan_oleh_edit').val(obat.usedBy);
      $('#bentuk_obat_edit').val(obat.medicineForm);
      // $('#icdx_edit').val(obat.icdxCode);
      // $('#expire_edit').val(obat.expiryDate);
      // $('#batch_edit').val(obat.batchNumber);
      $('#stok_edit').val(obat.stock);
      $('#harga_edit').val(obat.cost);
      // $('#gol_obat_edit').val(obat.medicineGroup);
      var gol_obat = obat.medicineGroup.split(',');
      // console.log(gol_obat);
      tambah_gol_edit(gol_obat);


      var satuan = JSON.parse(obat.medicineDimension);
      // console.log(satuan);

      $.each(satuan, function(i, p) {
        $.post("('farmasi/inventory/smallunit') ?>", {
          'id': id_obat
        }, function(data) {

          var satsmall = JSON.parse(data);
          $.each(satsmall, function(i, p) {
            $('#satuan_obat_edit').append('<input type="text" name="idsatuanobat_edit[]" id="idsatuanobat_edit' + i + '" class="form-control" value="' + p.dimensionId + '"><input type="text" name="satuanobat_edit[]" id="satuanobat_edit' + i + '" class="form-control" value="' + p.dimensionName + '">');
          });
        });
      });
      satuan_edit();
    });


  }

  function delete_obat(id_obat) {
    // var idobat=id_obat;
    // alert(id_obat);
    // $('.modal-obat-edit').modal('show');
     conf = confirm('Apa anda yakin?');
                if (conf) {
      $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
    $.post("('farmasi/inventory/delete_inv_obat') ?>", {'id_obat':id_obat}, function(data) {


      var result = JSON.parse(data);
      // console.log(result);
      if(result.message=='1'){
        $('.hapus_obat').modal('show');
         $('.message').html('').hide();
      }else{
         $('.message').html(result.message).show();
      }
     

    });
  }
  return false;


  }

  function satuan_edit() {
    var sel = document.getElementById('satuan_stok_obat_edit');
    var length = sel.options.length;
    for (i = length - 1; i >= 0; i--) {
      sel.options[i] = null;
    }

    var satval = $("input[name='idsatuanobat_edit[]']")
      .map(function() {
        return $(this).val();
      }).get();

    var sattxt = $("input[name='satuanobat_edit[]']")
      .map(function() {
        return $(this).val();
      }).get();

    for (var i = 0; i < satval.length; i++) {
      var opt = document.createElement('option');
      opt.innerHTML = sattxt[i];
      opt.value = satval[i];
      sel.appendChild(opt);
    }
  }

  num_urut_gol = 1;

  function tambah_gol_edit(golval) {
    num_urut_gol += 1;
    if (golval != '') {
      $.each(golval, function() {
        $('#golongan_edit').append('<div class="form-group row" id="row_gol' + num_urut_gol + '"><div class="col-lg-7 form-field no-padding"><input type="text" name="gol_obat[]" id="gol_obat_edit' + num_urut_gol + '" class="form-control" value="' + golval + '"></div><div class="col-sm-1 form-field"><i class="fa fa-minus text-danger medium-icon" onclick="remove(' + num_urut_gol + ')" style="cursor:pointer"></i> </div></div>');
      });

    } else {
      $('#golongan_edit').append('<div class="form-group row" id="row_gol' + num_urut_gol + '_edit"><div class="col-lg-7 form-field no-padding"><input type="text" name="gol_obat[]" id="gol_obat' + num_urut_gol + '_edit" class="form-control"></div><div class="col-sm-1 form-field"><i class="fa fa-minus text-danger medium-icon" onclick="removedit(' + num_urut_gol + ')" style="cursor:pointer"></i> </div></div>');
    }
  }

  num_urut_sat = 1;

  function tambah_sat_edit() {
    var id = $('#kode_satuan').val();
    // if (id=='') {
    //   alert('Silahkan Memilih satuan terlebih dahulu');
    // }else{



    num_urut_sat += 1;
    // alert(id);
    var $sat_obat = $('#sat_obat_edit');
    $.post("('farmasi/inventory/getunit/') ?>", {
      'id': id
    }, function(data) {


      var satuan = JSON.parse(data);
      $sat_obat.append('<div class="form-group row" id="row_gol' + num_urut_sat + '_edit"><div class="col-lg-7 form-field no-padding"><select onchange="kodesatuan(this.value);" name="satuan_obat[]" id="satuan_obat' + num_urut_sat + '_edit" class="form-control"><option value="">Select</option></select></div><div class="col-sm-1 form-field"><i class="fa fa-minus text-danger medium-icon" onclick="removedit(' + num_urut_sat + ')" style="cursor:pointer"></i></div></div>');
      $.each(satuan, function(i, p) {
        $('#satuan_obat' + num_urut_sat).append('<option value="' + p.id + '">' + p.dimensionName + '</option>');
      });

      // $sat_obat.append('');

    });


  }

  function removedit(num) {
    $('#row_gol' + num + '_edit').remove();
  }

  $("#stok_upt").keyup(function(key) {
    let stok = $('#stok_upt').val();
    let tipe = $('#tipe').val();

    if(stok < 0 && tipe == "Penerimaan") {
      $("#tipeCheck").html("Penerimaan stok tidak boleh kurang dari 0");
      $('#btn-kirim').prop('disabled', true);
    }else if(stok > 0 && tipe == "Pengembalian") {
      $("#tipeCheck").html("Pengembalian stok tidak boleh lebih dari 0");
      $('#btn-kirim').prop('disabled', true);
    }else if(tipe == "Pengeluaran_Farmasi" && stok > 0) {
      $("#tipeCheck").html("Pengeluaran tidak boleh lebih dari 0");
      $('#btn-kirim').prop('disabled', true);
    }else{
      $("#tipeCheck").html("");
      $('#btn-kirim').prop('disabled', false);
    }
  })

  function changeTipe() {
    let stok = $('#stok_upt').val();
    let tipe = $('#tipe').val();

    if(tipe == "Penerimaan" && stok < 0) {
      $("#tipeCheck").html("Penerimaan stok boleh kurang dari 0");
      $('#btn-kirim').prop('disabled', true);
    }else if(tipe == "Pengembalian" && stok > 0) {
      $("#tipeCheck").html("Pengembalian stok tidak boleh lebih dari 0");
      $('#btn-kirim').prop('disabled', true);
    }else if(tipe == "Pengeluaran_Farmasi" && stok > 0) {
      $("#tipeCheck").html("Pengeluaran tidak boleh lebih dari 0");
      $('#btn-kirim').prop('disabled', true);
    }else{
      $("#tipeCheck").html("");
      $('#btn-kirim').prop('disabled', false);
    }
  }

  function status_stock(status_stock){
    if(status_stock == "0"){
      $("#pabrikan").attr("required", false);
      $("#merk").attr("required", false);
      $("#paten").attr("required", false);
      $("#bahan_aktif").attr("required", false);
      $("#stok").attr("disabled", true);
      $("#expire").attr("disabled", true);
      $("#batch").attr("disabled", true);
      $("#harga").attr("disabled", true);
    }else{
      $("#pabrikan").attr("required", true);
      $("#merk").attr("required", true);
      $("#paten").attr("required", true);
      $("#bahan_aktif").attr("required", true);
      $("#stok").attr("disabled", false);
      $("#expire").attr("disabled", false);
      $("#batch").attr("disabled", false);
      $("#harga").attr("disabled", false);
    }
  }
</script>
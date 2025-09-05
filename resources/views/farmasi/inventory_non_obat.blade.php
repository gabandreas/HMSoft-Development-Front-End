<x-farmasi.template />
         <div class="container">
			<div class="row">
				<div class="col-lg-12 text-center">
				<h2 id="heading-dash">Inventory Non Obat</h2>
				</div>
			</div>
			<div class="clearfix-45"></div>
			<div class="row">
		     <div class="col-lg-12">
				<div class="form-group row">
					<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-4">
						<div class="text-center content-antrian-poli">
							<a href="/farmasi/inventory" class="btn btn-ijo-inventory2">
								<img class="ukuran-icon-inventory" src="/icons/inven-obat-icon.svg">
								Obat
							</a>
							<a href="/farmasi/inventory_non_obat" class="btn btn-ungu-inventory1 ml-4">
								<img class="ukuran-icon-inventory" src="/icons/inven-non-obat-icon.svg">
								Non Obat
							</a>
						</div>
					</div>
				</div>

				<!-- <form method="get" action="('farmasi/inventory/inventory_non_obat/'); -->
				<form method="get" id="form-filter" onkeydown="return event.key != 'Enter';">
					<div class="form-group row">
						<div class="col-sm-6 col-md-3 form-field pl-0">
						<!-- <input type="text" name="search" class="form-control col-sm-12" placeholder="Cari" value="<?php if (!empty($_REQUEST['search'])) {
																													echo $_REQUEST['search'];
																													} ?>" /> -->
							<input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari" />
						</div>
						<!--  <div class="col-sm-6 col-md-6 col-lg-3 form-field">
							<select class="form-control select" name="status">
							<option value="1">Selesai</option> 
							<option value="0">Belum Selesai</option>
							</select>
							</div>  -->
						<div class="col-sm-6 col-md-4 form-field pl-0">
							<input type="button" id="btn-filter" value="Cari" class="btn btn-ungu" />
							<a href="#" onclick="printxlsx();" class="btn btn-biru ml-2">
								<img class="bentuk-icon" src="/icons/unduh-excel-icon.svg">
								Unduh Excel
							</a>
						</div>
						<div class="col-sm-12 col-md-5 col-lg-5 form-field text-right pr-0">
							<a href="#" data-toggle="modal" data-target=".modal-non-obat" class="btn btn-ijo">
								<img class="bentuk-icon" src="/icons/plus-icon.svg">
								Tambah Barang
							</a>
						</div>
					</div>
				</form>

				<div class="table-responsive">
				<table class="table HMS-table-style table-striped" id="datatable" style="width: 100%;">
					<thead class="thead-tosca text-center">
					<tr>
						<th scope="col">No</th>
						<th scope="col">Nama Barang</th>
						<th scope="col">Harga</th>
						<th scope="col">Jenis Barang</th>
						<th scope="col">Kategori</th>
						<th scope="col">Satuan</th>
						<!--     <th scope="col">RESEP</th>  -->
						<th scope="col">Stok</th>
						<th scope="col">Aksi</th>
					</tr>
					</thead>
					<tbody class="text-center">
                         @if (!empty($object) && count($object) > 0)
                            @foreach ($object as $row)
                                <tr class="tr-pemeriksaan">
                                    <td scope="row">{{ $loop->iteration }}</td>
                                    <td style="white-space: nowrap;">{{ $row['equipmentName'] }}</td>
                                    <td style="white-space: nowrap;">{{ $row['cost'] }}</td>
                                    <td style="white-space: nowrap;">{{ $row['equipmentType'] }}</td>
                                    <td style="white-space: nowrap;">{{ $row['category'] }}</td>
                                    <td style="white-space: nowrap;">{{ $row['dimensionName'] }}</td>                
                                    <td style="white-space: nowrap;">{{ $row['medicineGroup'] }}</td>
                                    <td style="white-space: nowrap;">{{ $row['medicineCategory'] }}</td>
                                    <td style="white-space: nowrap;">{{ $row['stock'] }}</td>
                                    <td style="white-space: nowrap;">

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
				<!--  -->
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
		   <!--end row-->

		 </div>
		 <!--end rectangle-11-->
		 </div>
		 <!--end dashboard-background-dashboard-->

		 </div>

		 </div>


		 <!-- Modal tambah stok barang -->
		 <div class="modal fade modal-brg-update" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		   <div class="modal-dialog" role="document">
		     <div class="modal-content">
		       <div class="modal-body">
		         <!--   <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"><i class="fa fa-times"></i></span>
        </button> -->
		         <h4 class="modal-title mt-3">Penyesuaian Stok Barang</h4>
		         <form method="post" id="form-inv-brg" action="('farmasi/inventory/tambah_stok_inventorynonobat') ?>" onsubmit="return checkPost(this.action)">
		           <div class="form-group row">
		             <label for="inputKTP" class="col-sm-4 col-form-label label-form">Nama Barang</label>
		             <div class="col-sm-8 form-field no-padding">
		               <input type="hidden" name="id_barang_upt" id="id_barang_upt" class="form-control">
		               <input type="text" readonly="readonly" name="nama_barang_upt" id="nama_barang_upt" class="form-control">
		             </div>
		           </div>
		           <!-- <div class="form-group row">
                <label for="inputKTP" class="col-sm-4 col-form-label label-form">JENIS BARANG</label>
                <div class="col-sm-8 form-field no-padding"> -->
		           <input type="hidden" name="jenis_barang_upt" id="jenis_barang_upt" class="form-control">
		           <!--  </div>
              </div>  
              <div class="form-group row">
                <label for="inputKTP" class="col-sm-4 col-form-label label-form">KATEGORI</label>
                <div class="col-sm-8 form-field no-padding"> -->
		           <!-- <select class="form-control" name="kategori">
                    <option></option> 
                  </select> -->
		           <input type="hidden" name="kategori_upt" id="kategori_upt" class="form-control">
		           <!--   </div>
              </div> 
              <div class="form-group row">
                <label for="inputKTP" class="col-sm-4 col-form-label label-form">SATUAN</label>
                <div class="col-sm-7 form-field no-padding"> -->
		           <!--     <select onchange="kodesatuan(this.value)" name="satuan_brg[]" id="satuan_brg" class="form-control">
                    <option value="">Select</option> 
                   
                  </select> -->
		           <div id="satuan_brg_upt"></div>


		           <!--   <input type="text" name="satuan[]" id="satuan" class="form-control"> -->

		           <!--       </div> -->
		           <!-- <div class="col-sm-1 form-field">
                   <a href="javascript:tambah_satuan()"><i class="fa fa-plus"><input type="hidden" name="kode_satuan" id="kode_satuan" ></i></a>
                 </div>
              </div>
              <div id="plussatuan"></div>  -->

		           <div class="form-group row">
		             <label for="inputKTP" class="col-sm-4 col-form-label label-form">Qty</label>
		             <div class="col-sm-3 form-field no-padding">
		               <input type="number" min="0" required="required" name="qty_upt" id="qty_upt" class="form-control col-sm-10">
		             </div>
		             <div class="col-sm-5 form-field no-padding">
		               <select on class="form-control col-sm-6" required="required" name="satuan_qty_upt" id="satuan_qty_upt">

		               </select>
		             </div>
		           </div>
		           <!-- <div class="form-group row">
                <label for="inputKTP" class="col-sm-4 col-form-label label-form">HARGA</label>
                <div class="col-sm-8 form-field no-padding"> -->
		           <input type="hidden" min="0" name="harga_upt" id="harga_upt" class="form-control col-sm-10">
		           <!--  </div> 
              </div>  -->
		           <div class="form-group row mt-4">
		             <div class="col-lg-12 form-field text-right">
		               <a data-dismiss="modal" class="btn btn-batal">Batal</a>
		               <!--  <button type="button" name="SIMPAN" class="btn btn-blue" data-toggle="modal" data-target=".bd-ambilantrian">SIMPAN</button>  -->
		               <button type="submit" id="btn-kirim" name="SIMPAN" class="btn btn-simpan ml-2">Simpan</button>
		             </div>
		           </div>
		         </form>
		       </div>
		     </div>
		   </div>
		 </div><!-- end modal-->


		 <!-- Modal tambah barang -->
		 <div class="modal fade modal-non-obat" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		   <div class="modal-dialog" role="document">
		     <div class="modal-content">
		       <div class="modal-body">
		         <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
		           <span aria-hidden="true"><i class="fa fa-times"></i></span>
		         </button> -->
		         <h4 class="modal-title mt-3">Tambah Barang</h4>
		         <form name="formtambah" method="post" id="form-inv-brg2" action="('farmasi/inventory/tambah_inventorynonobat') ?>" onsubmit="return checkPost2(this.action)">
		           <div class="form-group row">
		             <label for="inputKTP" class="col-sm-4 col-form-label label-form">Nama Barang</label>
		             <div class="col-sm-8 form-field no-padding">
		               <input type="text" name="nama_barang" id="nama_barang" class="form-control">
		             </div>
		           </div>
		           <div class="form-group row">
		             <label for="inputKTP" class="col-sm-4 col-form-label label-form">Jenis Barang</label>
		             <div class="col-sm-8 form-field no-padding">
		               <input type="text" name="jenis_barang" id="jenis_barang" class="form-control">
		             </div>
		           </div>
		           <div class="form-group row">
		             <label for="inputKTP" class="col-sm-4 col-form-label label-form">Kategori</label>
		             <div class="col-sm-8 form-field no-padding">
		               <!-- <select class="form-control" name="kategori">
                    <option></option> 
                  </select> -->
		               <input type="text" name="kategori" id="kategori" class="form-control">
		             </div>
		           </div>
		           <div class="form-group row">
		             <label for="inputKTP" class="col-sm-4 col-form-label label-form">Satuan</label>
		             <div class="col-sm-7 form-field no-padding">
		               <select onchange="kodesatuan(this.value)" name="satuan_brg[]" id="satuan_brg" class="form-control" required="required">
		                 <option value="">Select</option>
		               </select>


		               <!--   <input type="text" name="satuan[]" id="satuan" class="form-control"> -->

		             </div>
		             <div class="col-sm-1 form-field">
		               <a href="javascript:tambah_satuan()"><i class="fa fa-plus"><input type="hidden" name="kode_satuan" id="kode_satuan"></i></a>
		             </div>
		           </div>
		           <div id="plussatuan"></div>

		           <div class="form-group row">
		             <label for="inputKTP" class="col-sm-4 col-form-label label-form">Qty</label>
		             <div class="col-sm-3 form-field no-padding">
		               <input type="number" min="0" name="qty" id="qty" class="form-control col-sm-10">
		             </div>
		             <div class="col-sm-5 form-field no-padding">
		               <select onfocus="satuan();" on class="form-control col-sm-6" name="satuan_qty" id="satuan_qty">

		               </select>
		             </div>
		           </div>
		           <div class="form-group row">
		             <label for="inputKTP" class="col-sm-4 col-form-label label-form">Harga</label>
		             <div class="col-sm-8 form-field no-padding">
		               <input type="number" min="0" name="harga" class="form-control col-sm-10">
		             </div>
		           </div>
		           <div class="form-group row">
		             
					<div class="col-lg-12 text-center">
		           		<div class="form-group row">
		             		<div class="col-sm-12 form-field no-padding" style="padding-top: 20px">
		               		<div class="message-tambah" style="display: none"> </div>
		             	</div>
					</div>
					<div class="col-lg-12 form-field text-right">
		               <a href="#" class="btn btn-batal" data-dismiss="modal">Batal</a>
		               <!--  <button type="button" name="SIMPAN" class="btn btn-blue" data-toggle="modal" data-target=".bd-ambilantrian">SIMPAN</button>  -->
		               <button type="submit" id="btn-kirim" name="SIMPAN" class="btn btn-simpan ml-2">Simpan</button>
					</div>
		         </div>
		           </div>
		         </form>
		       </div>
		     </div>
		   </div>
		 </div><!-- end modal-->

		 <!-- Modal -->
		 <div class="modal fade bd-ambilantrian" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		   <div class="modal-dialog modal-sm" role="document">
		     <div class="modal-content">
		       <div class="modal-body">
		         <!--  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa fa-times"></i></span>
            </button>   -->
		         <div class="pendaftaran-pasien text-center">
		           <i class="fa fa-check-circle text-success extra-big-icon"></i>
		           <div class="content-pendaftaran-pasien">
		             <h4>Berhasil</h4>
		             <div class="modal-note">Penambahan barang non obat di inventori farmasi berhasil disimpan</div>
		             <a href="farmasi/inventory/inventory_non_obat" class="btn btn-default">Kembali</a>
		           </div>

		         </div>
		       
		       </div>
		     </div>
		   </div>
		 </div>

		 <script type="text/javascript">
		   num_urut = 1;

		   function tambah_satuan() {
		     num_urut += 1;

		     var id = $('#kode_satuan').val();
		     // alert(id);

		     $.post("('farmasi/inventory/getunit/') ?>", {
		       'id': id
		     }, function(data) {
		       var satuan = JSON.parse(data);
		       $('#plussatuan').append('<div class="form-group row" id="row' + num_urut + '"><label for="inputKTP" class="col-sm-4 col-form-label label-form"></label><div class="col-lg-7 form-field no-padding"><select onchange="kodesatuan(this.value);" name="satuan_brg[]" id="satuan_brg' + num_urut + '" class="form-control"><option value="">Select</option></select></div><div class="col-sm-1 form-field"><i class="fa fa-minus text-danger medium-icon" onclick="remove(' + num_urut + ')" style="cursor:pointer"></i></div></div>');

		       $.each(satuan, function(i, p) {
		         $('#satuan_brg' + num_urut).append('<option value="' + p.id + '">' + p.dimensionName + '</option>');
		       });

		     });

		     // $('#plussatuan').append('<div class="form-group row" id="row'+num_urut+'"><label for="inputKTP" class="col-sm-4 col-form-label label-form"></label><div class="col-lg-7 form-field no-padding"><input type="text" name="satuan[]" id="satuan'+num_urut+'" class="form-control"></div><div class="col-sm-1 form-field"><i class="fa fa-minus text-danger medium-icon" onclick="remove('+num_urut+')" style="cursor:pointer"></i> </div></div>');
		   }

		   function remove(num) {
		     $('#row' + num).remove();
		   }

		   function kodesatuan(id) {
		     // alert(id+'asdasd');
		     $('#kode_satuan').val(id);

		   }


		   function satuan() {
		     var sel = document.getElementById('satuan_qty');
		     var length = sel.options.length;
		     for (i = length - 1; i >= 0; i--) {
		       sel.options[i] = null;
		     }

		     var satval = $("select[name='satuan_brg[]']")
		       .map(function() {
		         return $(this).val();
		       }).get();

		     var sattxt = $("select[name='satuan_brg[]'] option:selected")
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

		   function checkPost(action) {
		     var allData = $('#form-inv-brg').serializeArray();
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

		   function checkPost2(action) {
		     var allData = $('#form-inv-brg2').serializeArray();
		     $('.message-tambah').html('<div class="alert alert-info">Please wait...</div>').show();
		     $('.btn-kirim').attr("disabled", true);
		     // $(this).find('form')[0].reset();
		     $.post(action, allData, function(data, status) {
		       var result = JSON.parse(data);
		       if (result.message == '1') {
		         // $('.bd-antrianpoli').modal('hide'); 
		         $('.bd-ambilantrian').modal('show');

		         // $('.modal-title').html('No antrian anda:');
		         // $('.no-urut').html(''+result.no_urut);

		         $('.message-tambah').html('').hide();
		       } else {
		         $('.message-tambah').html(result.message).show();
		       }
		       $('.btn-kirim').attr("disabled", false);

		     });
		     return false;
		   }

		   function tambahstok(id_brg) {
		     // var idobat=id_obat;
		     // alert(id_brg);
		     $('.modal-brg-update').modal('show');
		     $.post("('farmasi/inventory/get_barang')", {
		       'id': id_brg
		     }, function(data) {


		       var brg = JSON.parse(data);
		    //    console.log(brg);
		       // for (var i = 1; i <= obat.length; i++) { 
		       $('#id_barang_upt').val(id_brg);
		       $('#nama_barang_upt').val(brg.equipmentName);
		       $('#jenis_barang_upt').val(brg.equipmentType);
		       $('#kategori_upt').val(brg.category);
		       $('#harga_upt').val(brg.cost);


		       var satuan = JSON.parse(brg.equipmentDimension);
		    //    console.log(satuan);

		       $.each(satuan, function(i, p) {
		         $('#satuan_brg_upt').append('<input type="hidden" name="idsatuanbrg_upt[]" id="idsatuanobat_upt' + i + '" class="form-control" value="' + p.dimensionId + '"><input type="hidden" name="satuanbrg_upt[]" id="satuanobat_upt' + i + '" class="form-control" value="' + p.dimensionName + '">');
		       });
		       satuan_upt();
		     });

		   }

		   function satuan_upt() {
		     var sel = document.getElementById('satuan_qty_upt');
		     var length = sel.options.length;
		     for (i = length - 1; i >= 0; i--) {
		       sel.options[i] = null;
		     }

		     var satval = $("input[name='idsatuanbrg_upt[]']")
		       .map(function() {
		         return $(this).val();
		       }).get();

		     var sattxt = $("input[name='satuanbrg_upt[]']")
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

		   $(".modal").on("hidden.bs.modal", function() {
		     // $(".modal-non-obat").html("");
		     $(this).find('form')[0].reset();
		     $("#plussatuan").html("");
		   });

		   

		   function printxlsx() {

		     var search = $('#search').val();

		     // alert(search +'  '+startdate+' '+enddate); 

		     var $form = $(document.createElement('form')).css({
		       display: 'none'
		     }).attr("method", "POST").attr("action", "farmasi/inventory/xlsinventorynonobat");
		     var $input = $(document.createElement('input')).attr('name', 'search').val(search);

		     $form.append($input);
		     $("body").append($form);
		     $form.submit();


		   }
		 </script>
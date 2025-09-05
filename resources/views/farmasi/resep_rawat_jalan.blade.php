<x-farmasi.template />
<div class="container">
	<div class="row">
		<div class="col-lg-12 text-center">
			<h2 id="heading-dash">Resep Obat</h2>
			<input type="hidden" name="username" id="username" value="{{ session('username') }}">
		</div>
	</div>
	<div class="clearfix-45"></div>

	<div class="row">
		<div class="col-lg-7 no-padding">
			<form method="post" id="form-filter" onkeydown="return event.key != 'Enter';">
				<div class="form-group row">
					<div class="col-sm-3 form-field">
						<label style="color: transparent;">.</label>
						<input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari" />
					</div>
					<div class="col-sm-4 form-field">
						<label>Status Resep</label>
						<select name="status" id="status" class="form-control">
							<option value="">Pilih Status Resep</option>
							<option value="Diterima">Diterima</option>
							<option value="Telah_Dibayar">Telah Dibayar</option>
							<option value="Sedang_Disiapkan">Sedang Disiapkan</option>
							<option value="Dapat_Diambil">Dapat Diambil</option>
							<option value="Selesai">Selesai</option>
						</select>
					</div>
					<div class="col-sm-3 form-field">
						<label>Start Date</label>
						<input type="date" name="tanggal" id="tanggal" class="form-control col-sm-12 mb-2" placeholder="yyyy-mm-dd" title="Input Start-Date" data-toggle="tooltip" data-placement="bottom" autocomplete="off" />
					</div>
					<div class="col-sm-2 form-field">
						<label style="color: transparent;">.</label>
						<input type="button" id="btn-filter" value="Cari" class="btn btn-cari" />
					</div>
				</div>
			</form>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-12">
			<div class="table-responsive">
				<table class="table table-striped HMS-table-style" id="datatable" style="width: 100%;">
					<thead class="thead-tosca text-center">
						<tr>
							<th class="align-middle" scope="col">No</th>
							<th class="align-middle" scope="col">No. Antrian</th>
							<th class="align-middle" scope="col">No. Resep</th>
							<th class="align-middle" scope="col">Nama Perujuk</th>
							<th class="align-middle" scope="col">Nama Pasien</th>
							<th class="align-middle" scope="col">Kelurahan</th>
							<th class="align-middle" scope="col">Rujukan Dari</th>
							<th class="align-middle" scope="col">Resep</th>
							<th class="align-middle" scope="col">Poli</th>
							<th class="align-middle" scope="col">Status Resep</th>
							<th class="align-middle" scope="col">Aksi</th>
						</tr>
					</thead>
					<tbody class="text-center">
						@if (!empty($object) && count($object) > 0)
							@foreach ($object as $row)
								<tr class="tr-pemeriksaan">
									<td scope="row">{{ $loop->iteration }}</td>
									<td style="white-space: nowrap;">{{ $row['queueNumber'] }}</td>
									<td style="white-space: nowrap;">{{ $row['recipeNumber'] }}</td>
									<td style="white-space: nowrap;">{{ $row['referenceName'] }}</td>
									<td style="white-space: nowrap;">{{ $row['patientName'] }}</td>
									<td style="white-space: nowrap;">{{ $row['village'] }}</td>
									<td style="white-space: nowrap;">{{ $row['referenceFrom'] }}</td>
									<td style="white-space: nowrap;">{{ $row['medicineDescription'] }}</td>
									<td style="white-space: nowrap;">{{ $row['poliName'] }}</td>
									<td style="white-space: nowrap;">{{ $row['status'] }}</td>
									<td style="white-space: nowrap;">
										<!-- Aksi buttons here -->
									</td>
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
		</div>
	</div>
</div>

	        <!-- Modal -->
	        <div class="modal fade modal-ubah" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
	        	<div class="modal-dialog" role="document">
	        		<div class="modal-content">
	        			<div class="modal-body">
	        				<!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                  <span aria-hidden="true"><i class="fa fa-times"></i></span>
	                </button> -->
	        				<h4 class="modal-title">PERUBAHAN RESEP</h4>
	        				<form>

	        					<div class="form-group row">
	        						<label for="inputKTP" class="col-sm-3 col-form-label label-form no-padding">NO ANTRIAN</label>
	        						<input type="text" name="queue_id" id="queue_id">
									<input type="hidden" name="poliqueue_id" id="poliqueue_id">
									<!-- <input type="hidden" name="username" id="username" value="(session('username'))"> -->
	        						<div id="no_antrian" class="col-sm-9 form-field no-padding">

	        						</div>

	        					</div>
	        					<div class="form-group row">
	        						<label for="inputKTP" class="col-sm-3 col-form-label label-form no-padding">NO RESEP</label>
	        						<div id="no_resep" class="col-sm-9 form-field no-padding">

	        						</div>
	        					</div>
	        					<div class="form-group row">
	        						<label for="inputKTP" class="col-sm-3 col-form-label label-form no-padding">NAMA PASIEN</label>
	        						<div id="nama_pasien" class="col-sm-9 form-field no-padding">

	        						</div>
	        					</div>
	        					<div class="form-group row">
	        						<label for="inputKTP" class="col-sm-3 col-form-label label-form no-padding">KELURAHAN</label>
	        						<div id="kelurahan" class="col-sm-9 form-field no-padding">

	        						</div>
	        					</div>
	        					<div class="form-group row">
	        						<label for="inputKTP" class="col-lg-3 col-form-label label-form no-padding">RESEP</label>
	        						<div id="nama_resep" class="col-lg-3 form-field no-padding">


	        						</div>




	        						<!--   <div class="col-lg-3 form-field no-padding text-blue">
                  Tambah obat
                </div>
                <div class="col-lg-3 form-field no-padding text-danger">
                  Hapus semua bahan
                </div> -->
	        						<!--   <div class="col-lg-9 offset-lg-3 form-field no-padding">
                                     <div class="table-responsive">
                    <table class="table ">
                      <thead class="borderless">
                        <tr>
                          <td>NAMA OBAT</td>
                          <td>QTY</td>
                          <td>SATUAN</td>
                        </tr>
                      </thead>
                      <tbody class="borderless">
                        <tr>
                          <td><input type="text" name="nama_satuan" class="col-lg-8 form-control"  ></td>
                          <td><input type="text" name="jumlah_satuan" class="form-control"></td>
                          <td><input type="text" name="nama_satuan_convert" class="form-control" ></td>
                        </tr>
                        

                        <tr>
                          <td colspan="3" class="text-right">
                            <i class="fa fa-plus medium-icon text-success"></i>
                              <a onclick="tambah_obat()"><i class="fa fa-plus medium-icon text-success"></i> </a>
                          </td>
                        </tr>
                       
                      </tbody>
                    </table>
                  </div> 
                </div>

                <div class="col-lg-3 offset-lg-3  form-field no-padding">
                  Aspirin
                </div>
                <div class="col-lg-3 form-field no-padding text-blue">
                  Tambah obat
                </div>
                <div class="col-lg-3 form-field no-padding text-danger">
                  Hapus semua bahan
                </div> -->

	        					</div>
	        					<div class="form-group row">
	        						<label for="inputKTP" class="col-sm-3 col-form-label label-form no-padding">RESEP BARU</label>
	        						<div class="col-sm-9 form-field no-padding">
	        							<textarea class="form-control" name="alasan"></textarea>
	        						</div>
	        					</div>
	        					<div class="col-lg-12 text-center form-footer">
	        						<a href="#" class="btn btn-default" data-dismiss="modal">KEMBALI</a>
	        						<button type="button" name="SUBMIT" class="btn btn-blue" onclick="show_notif('ubah')">SIMPAN</button>
	        					</div>
	        				</form>
	        			</div>
	        		</div>
	        	</div>
	        </div><!-- end modal-->

	        <!-- Modal SELESAI -->
	        <div class="modal fade modal-selesai" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
	        	<div class="modal-dialog" role="document">
	        		<div class="modal-content">
	        			<div class="modal-body">
	        				<!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                  <span aria-hidden="true"><i class="fa fa-times"></i></span>
	                </button> -->
	        				<h4 class="modal-title">KONFIRMASI SELESAI</h4>
	        				<form method="post" id="form-resep-rawat" action="('farmasi/resep/resep_selesai')" onsubmit="return checkPost(this.action,'selesai')">

	        					<div class="form-group row">
	        						<label for="inputKTP" class="col-sm-3 col-form-label label-form no-padding">NO ANTRIAN</label>
	        						<input type="hidden" name="queue_id_sli" id="queue_id_sli">
	        						<div id="no_antrian_sli" class="col-sm-9 form-field no-padding">

	        						</div>
	        						<div id="queueid_sli" class="col-sm-9 form-field no-padding">

	        						</div>
	        					</div>
	        					<div class="form-group row">
	        						<label for="inputKTP" class="col-sm-3 col-form-label label-form no-padding">NO RESEP</label>
	        						<div id="no_resep_sli" class="col-sm-9 form-field no-padding">

	        						</div>
	        					</div>
	        					<div class="form-group row">
	        						<label for="inputKTP" class="col-sm-3 col-form-label label-form no-padding">NAMA PASIEN</label>
	        						<div id="nama_pasien_sli" class="col-sm-9 form-field no-padding">

	        						</div>
	        					</div>
	        					<div class="form-group row">
	        						<label for="inputKTP" class="col-sm-3 col-form-label label-form no-padding">KELURAHAN</label>
	        						<div id="kelurahan_sli" class="col-sm-9 form-field no-padding">

	        						</div>
	        					</div>
	        					<div class="form-group row">
	        						<label for="inputKTP" class="col-lg-3 col-form-label label-form no-padding">RESEP</label>
	        						<div id="resep-sli" class="col-lg-9 form-field no-padding">
	        							<!--  - Paracetamol <br/>
                  - Amoxilin -->
	        						</div>
	        					</div>
	        					<div class="col-lg-12 text-center form-footer">
	        						<a href="#" class="btn btn-default" data-dismiss="modal">KEMBALI</a>
	        						<button type="submit" name="SUBMIT" class="btn btn-blue">SELESAI</button>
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
	        				<!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                  <span aria-hidden="true"><i class="fa fa-times"></i></span>
	                </button> -->
	        				<div class="pendaftaran-pasien text-center">
	        					<i class="fa fa-check-circle text-success extra-big-icon"></i>
	        					<div class="content-pendaftaran-pasien">
	        						<h4>Berhasil</h4>
	        						<div class="modal-note">Perubahan resep berhasil disimpan</div>
	        						<a href="farmasi/resep/rawat_jalan" class="btn btn-default">KEMBALI</a>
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
	        	

				function view_obat(queue_id, bill_id) {
	        		var $form = $(document.createElement('form')).css({
	        			display: 'none'
	        		}).attr("method", "POST").attr("action", "farmasi/resep/view_resep_rawat_jalan");
	        		var $input = $(document.createElement('input')).attr('name', 'queue_id').val(queue_id);
					var $input_bill_id = $(document.createElement('input')).attr('name', 'bill_id').val(bill_id);

	        		$form.append($input);
					$form.append($input_bill_id);
	        		$("body").append($form);
	        		$form.submit();
	        	}

	        	function ubah_obat(queue_id, bill_id) {
	        		// alert(queue_id);

	        		var $form = $(document.createElement('form')).css({
	        			display: 'none'
	        		}).attr("method", "POST").attr("action", "farmasi/resep/edit_resep_rawat_jalan");
	        		var $input = $(document.createElement('input')).attr('name', 'queue_id').val(queue_id);
					var $input_bill_id = $(document.createElement('input')).attr('name', 'bill_id').val(bill_id);

	        		$form.append($input);
					$form.append($input_bill_id);
	        		$("body").append($form);
	        		$form.submit();


	        	}

				function cancel_obat(queue_id, bill_id, status){
					var keterangan_text = $('#keterangan').val();
					var $form = $(document.createElement('form')).css({
	        			display: 'none'
	        		}).attr("method", "POST").attr("action", "farmasi/resep/cancel_resep_rawat_jalan");
	        		var $input = $(document.createElement('input')).attr('name', 'queue_id').val(queue_id);
					var $input_bill_id = $(document.createElement('input')).attr('name', 'bill_id').val(bill_id);
					var $status_farmasi = $(document.createElement('input')).attr('name', 'status_farmasi').val(status);
					var $input_username = $(document.createElement('input')).attr('name', 'username').val($('#username').val());
					var $keterangan = $(document.createElement('input')).attr('name', 'keterangan').val(keterangan_text);

	        		$form.append($input);
					$form.append($input_bill_id);
					$form.append($status_farmasi);
					$form.append($input_username);
					$form.append($keterangan);
	        		$("body").append($form);
	        		$form.submit();

					return false;
				}

				function close_modal() {
					$('.cancel-obat-modal').modal('hide');
				}

	        	function show_ubah(no_antrian, no_resep, nama_pasien, kelurahan, queue_id) {
	        		$('.modal-ubah').modal('show');
	        		var no_antri = no_antrian;
	        		var noresep = no_resep;
	        		var namapasien = nama_pasien;
	        		var kel = kelurahan;

	        		// alert(no_antrian+no_resep+nama_pasien+kelurahan);

	        		// document.getElementById("no_antrian").innerHTML =no_antrian;
	        		$('#queue_id').val(queue_id);
	        		$('#no_antrian').text(no_antri);
	        		$('#no_resep').text(noresep);
	        		$('#nama_pasien').text(namapasien);
	        		$('#kelurahan').text(kel);

	        		$('#nama_resep').html('');
	        		$.post("('farmasi/resep/get_edit_resep_rawat_jalan')", {
	        			'queue_id': queue_id
	        		}, function(data) {


	        			var obat = JSON.parse(data);
	        			// console.log(obat.obat_obat);
	        			for (var i in obat.obat_obat) {
	        				$('#nama_resep').append('-' + obat.obat_obat[i].id + obat.obat_obat[i].medicineName + '</br><div id="detail_obat"</div>');
	        				check_detail(obat.obat_obat[i].id);

	        				//   var satuan=JSON.parse(obat.medicineDimension);
	        				//   console.log(satuan);

	        				//   $.each(satuan, function (i, p) {
	        				// $('#satuan_obat_upt').append('<input type="hidden" name="idsatuanobat_upt[]" id="idsatuanobat_upt'+i+'" class="form-control" value="'+p.dimensionId+'"><input type="hidden" name="satuanobat_upt[]" id="satuanobat_upt'+i+'" class="form-control" value="'+p.dimensionName+'">');
	        				//       });

	        			}



	        		});
	        	}

	        	//  function tambah_detail(num_urut,id_obat){
	        	//   //num_urut +=1;  
	        	//   $('#detail_obat').append('<div class="form-group row" id="row_detail'+num_urut+'"> <div  class="col-lg-4 offset-lg-2 clearfix-10 no-padding" > <input type="hidden" name="id[]" value="'+num_urut+'"><input type="hidden" name="id_resep[]" value="'+id_obat+'"><input type="hidden" name="id_detail[]" id="obat_nama_obat'+num_urut+'_'+id_obat+'" required="required"> <input class="form-control nama_obat" type="text" name="nama_obat[]" id="nama_obat'+num_urut+'_'+id_obat+'" required="required">  </div> <div  class="col-lg-2 clearfix-10">    <input class="form-control"  type="number" name="qty[]" id="qty'+num_urut+'_'+id_obat+'" required="required">  </div> <div  class="col-lg-3 clearfix-10">   <select class="form-control" name="satuan[]" id="satuan'+num_urut+'_'+id_obat+'" required="required"> <option value="">Select</option> </select> </div> <div class="col-lg-1 pull-right"> <i style="cursor: pointer;" class="fa fa-minus text-danger medium-icon" onclick="remove_obat(\''+num_urut+'\',\''+id_obat+'\')"></i>  </div> </div>');
	        	//   // max_urut=parseInt(num_urut)+1;
	        	//   // $('#tambah').val('edit');
	        	// }

	        	let get_detail_obats =
	        		function(id_obat) {
	        			return new Promise((res, reject) => {
	        				// async function get_obat_detail(id_obat) {
	        				// 	console.log('masuk');
	        				url = 'farmasi/resep/get_detail_mutasi_obat/' + id_obat;
	        				$.get(url, function(data, status) {
	        					if (data != '') {
	        						var result = JSON.parse(data);
	        						// console.log(result);
	        						// console.log(url);
	        						// console.log('tunggu beres');
	        						res(result);
	        					} else {
	        						//   new_tambah_detail(id_obat);
	        						// alert('gkada');
	        						reject(null);
	        					}
	        				});
	        			});
	        		}

	        	// }

	        	// })
	        	// .catch(e => console.log('error : ' + e));
	        	// }

	        	// });
	        	// function getDetail(id_obat) {
	        	// 	//   //get_detail_obat
	        	// 	url = 'farmasi/resep/get_detail_obat/' + id_obat;
	        	// 	$.get(url, function(data, status) {
	        	// 			    if(data!=''){
	        	// 			      var result = JSON.parse(data);  
	        	// 			      console.log(result); 
	        	// 			//       //max_number = 1;
	        	// 			    //  if(result.length>0){
	        	// 			//       for (var i in result) { 
	        	// 			//         tambah_detail(result[i].id,id_obat);
	        	// 			//         $('.id_resep'+id_obat).val(result[i].referenceId);
	        	// 			//         $('#obat_nama_obat'+result[i].id+'_'+id_obat).val(result[i].id);
	        	// 			//         $('#nama_obat'+result[i].id+'_'+id_obat).val(result[i].medicineName);
	        	// 			//         $('#qty'+result[i].id+'_'+id_obat).val(result[i].qty);
	        	// 			//         $('#satuan'+result[i].id+'_'+id_obat).val(result[i].unitId);
	        	// 			//         iddetail = parseInt(result[i].id); 
	        	// 			//       }  
	        	// 			     }else{   
	        	// 			    //   new_tambah_detail(id_obat);
	        	// 			      alert('gkada');    
	        	// 				 }
	        	// 	});
	        	// }

	        	//   });
	        	// }

	        	// var new_num = 0;
	        	// function new_tambah_detail(id_obat){
	        	//   new_num +=1;  
	        	//   $('#detail_obat').append('<div class="form-group row" id="row_detail'+new_num+'"> <div  class="col-lg-4 offset-lg-2 clearfix-10 no-padding" > <input type="hidden" name="id[]" value="0"><input type="hidden" name="id_resep[]" value="'+id_obat+'"><input type="hidden" name="id_detail[]" id="obat_nama_obat'+new_num+'" required="required"> <input class="form-control nama_obat" type="text" name="nama_obat[]" id="nama_obat'+new_num+'" required="required">  </div> <div  class="col-lg-2 clearfix-10">    <input class="form-control"  type="number" name="qty[]" id="qty'+new_num+'" required="required">  </div> <div  class="col-lg-3 clearfix-10">   <select class="form-control" name="satuan[]" id="satuan'+new_num+'" required="required"> <option value="">Select</option></select> </div> <div class="col-lg-1 pull-right"> <i style="cursor: pointer;" class="fa fa-minus text-danger medium-icon" onclick="remove(\''+new_num+'\',\''+id_obat+'\')"></i>  </div> </div>');
	        	// }

	        	async function show_selesai(resep, no_antrian, no_resep, nama_pasien, kelurahan, queue_id) {
	        		$('.modal-selesai').modal('show');

	        		var no_antri = no_antrian;
	        		var noresep = no_resep;
	        		var namapasien = nama_pasien;
					namapasien = namapasien.replaceAll("|","'");
            		namapasien = namapasien.replaceAll('?','"');

	        		var kel = kelurahan;

	        		// alert(no_antrian+no_resep+nama_pasien+kelurahan);

	        		$('#queue_id_sli').val(queue_id);
	        		$('#no_antrian_sli').text(no_antri);
	        		$('#no_resep_sli').text(noresep);
	        		$('#nama_pasien_sli').text(namapasien);
	        		$('#kelurahan_sli').text(kel);
	        		var explode = resep.split(",");
	        		// $('#resep-sli').text(resep);
	        		$('#resep-sli').html('');

	        		// console.log('noresep : ', noresep);
	        		// let reseps = await get_obat_detail(noresep);
	        		// console.log('resep : ', reseps);
	        		// console.log(get_detail_obats);
	        		get_detail_obats(noresep).then((reseps) => {
						// console.log(reseps);
	        			for (let index = 0; index < reseps.length; index++) {
	        				// console.log('reseps[index] :', reseps[index]);
							// $('#resep-sli').html('');
	        				$('#resep-sli').append('-' + reseps[index].medicineName + ', ' + reseps[index].qty + ' ' + reseps[index].unitName + '<br/>');
	        			}
	        		});

	        	}

	        	function show_notif(param) {
	        		$('.modal-' + param).hide();
	        		// $('.bd-ambilantrian').modal('show');
	        		noteval = '';
	        		if (param == 'ubah') {
	        			noteval = 'Perubahan';
	        		} else if (param == 'selesai') {
	        			noteval = 'Penyelesaian';
	        		}
	        		$('.modal-note').html(noteval + ' resep berhasil disimpan');
	        	}

	        	num_urut = 1;

	        	function tambah_obat() {
	        		num_urut += 1;
	        		$('#list_obat').append('<tr><td><input type="text" name="nama_satuan[]" id="nama_satuan' + num_urut + '" class="col-lg-8 form-control"  ></td><td><input type="text" name="jumlah_satuan[]" id="jumlah_satuan' + num_urut + '" class="form-control"></td><td><input type="text" name="nama_satuan_convert[]" id="nama_satuan_convert' + num_urut + '" class="form-control" ></td></tr>');
	        	}

	        	function remove(num) {
	        		$('#row' + num).remove();
	        	}

	        	function checkPost(action, param) {
	        		// alert(param);
	        		var allData = $('#form-resep-rawat').serializeArray();
	        		// $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
	        		$('.btn-kirim').attr("disabled", true);
	        		// $(this).find('form')[0].reset();
	        		$.post(action, allData, function(data, status) {
	        			var result = JSON.parse(data);
	        			if (result.message == '1') {
	        				// $('.bd-antrianpoli').modal('hide'); 
	        				$('.bd-ambilantrian').modal('show');
	        				noteval = '';
	        				if (param == 'ubah') {
	        					noteval = 'Perubahan';
	        				} else if (param == 'selesai') {
	        					noteval = 'Penyelesaian';
	        				}
	        				$('.modal-note').html(noteval + ' resep berhasil disimpan');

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
	        </script>
<x-dokter.template_header/>
<x-dokter.template/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css">

<style>
	.page-item.active .page-link {
		z-index: 1;
		color: #fff;
		background-color: #4F8EFF;
		border-color: #4F8EFF;
	}

	a,
	a:hover,
	a:focus {
		color: inherit;
		text-decoration: none;
		transition: all 0.3s;
	}

	.table-responsive {
		display: inline-block;
	}

	.table-responsive a,
	.table-responsive strong {
		float: left;
		padding: 5px 10px;
		text-decoration: none;
		border: 1px solid rgba(105, 105, 105, 0.5);
		border-top-left-radius: 5.00px;
		border-top-right-radius: 5.00px;
		border-bottom-left-radius: 5.00px;
		border-bottom-right-radius: 5.00px;
		margin: 5px;
	}

	.table-responsive a.active {
		background-color: #4CAF50;
		color: white;
	}

	/* @media only screen and (max-width: 600px) {
	#datatable {
		zoom: 90%;
	}
} */
</style>

<!-- Page Content -->
<div class="clearfix-75">
<div class="bg">
	<div class="container">
		<div class="dashboard">
			<div class="dashboard-background-dashboard">
				<div class="row">
					<div class="col text-center">
						<h2 id="heading-dash">Dokter</h2>
					</div>
				</div>
				<div class="clearfix-45"></div>
				<div class="rectangle-11">
					<div class="row">
						<div class="col-lg-4">
							<div class="group-48"> 
								<div class="row">
									<div class="col-xs-6 col-md-6 col-sm-6 col-lg-7 align-self-center">
										<div class="slim-text">Ambil Antrian Bulan Ini</div>
									</div>
									<div class="col-xs-6 col-md-6 col-sm-6 col-lg-5 text-right">
										<span class="antrian-nomor">
											@if (empty($data['queue_bulanini']))
												<small class="text-danger">Data tidak tersedia!</small>
											@else
												{{ $data['queue_bulanini'] }}
											@endif
										</span>
									</div>
									
								</div>
							</div>
						</div>
						<div class="col-lg-4">
							<div class="group-47"> 
								<div class="row">
									<div class="col-xs-6 col-md-6 col-sm-6 col-lg-7 align-self-center">
										<div class="slim-text">Pasien Yang di Layani Hari ini</div>
									</div>
									<div class="col-xs-6 col-md-6 col-sm-6 col-lg-5 text-right">
										<span class="antrian-nomor">
											@if (empty($data['pasien_today']))
												<small class="text-danger">Data tidak tersedia!</small>
											@else
												{{ $data['pasien_today'] }}
											@endif
										</span>
									</div>
									
								</div>								 
							</div>
						</div>
						<div class="col-lg-4" style="margin-bottom:45px;">
							<div class="group-46"> 
								
								<div class="row">
									<div class="col-xs-6 col-md-6 col-sm-6 col-lg-7 align-self-center">
										<div class="slim-text">Histori Pelayanan</div>
									</div>
									<div class="col-xs-6 col-md-6 col-sm-6 col-lg-5 text-right">
										<span class="antrian-nomor">
											@if (empty($data['history_pelayanan']))
												<small class="text-danger">Data tidak tersedia!</small>
											@else
												{{ $data['history_pelayanan'] }}
											@endif
										</span>
									</div>
									
								</div>
							</div>
						</div>

						<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
							<div class="group-49"> 
								<div class="row">
									<h6 class="col-6 color-gray HMS-font">Grafik Pelayanan Periode</h6>
									<h6 class="col-6 color-gray HMS-font text-right" id="date_graph"></h6>
								</div>
								<div class="row">
									<h4 class="col-6 color-black HMS-B-font">Jumlah Pasien</h4>
									<h4 class="col-6 color-black HMS-B-font text-right" id="text_graph"></h4>
								</div>
								<hr>
								<div style="height: 400px;">
									<canvas id="myChart"></canvas>
								</div>
							</div>
						</div>

						<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">

							
							@if (!empty($settingdokter))
								<div class='alert alert-danger'><b> {{$settingdokter}} </b></div>";
							@endif
						

							<div class="col-12" style="padding-top: 45px;">
								<div class="form-inline">
									<div class="col-12 text-center">
										<h2 class="HMS-B-font">Daftar Antrian Pasien Rawat Jalan</h2>
										<div class="color-gray HMS-font">{{ !empty($datapoli['poliName']) ? 'Poli ' . $datapoli['poliName'] : '-' }}</div>
									</div>
								</div>

								<div class="table-responsive">
									<table id="antrianrajal" class="table HMS-table-style table-striped" style="width:100%;">
										<thead class="thead-tosca">
											<tr>
												<th scope="col">#</th>
												<th scope="col">No Medical Record</th>
												<th scope="col">Nama Pasien</th>
												<th scope="col">Domisili</th>
												<th scope="col">Status</th>
											</tr>
										</thead>
										<tbody>
											@if (is_array($object) && count($object) > 0)
												@foreach ($object as  $row)
												<tr>
													<td scope="row">{{ $loop->iteration }}</th> {{-- Untuk nomor urut --}}
													<td style="white-space: nowrap;">{{ $row['medicalRecord'] }}</td>
													<td style="white-space: nowrap;">{{ $row['patientName'] }}</td>
													<td style="white-space: nowrap;">{{ $row['village'] }}</td>
													<td style="white-space: nowrap;">{{ $row['status'] }}</td>
												</tr>
												@endforeach
											@else
												<tr>
													<td colspan="5" style="text-align: center;">No data available in table</td> {{-- Ganti '10' dengan jumlah kolom yang ada --}}
												</tr>
											@endif
										</tbody>
									</table>
								</div>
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
								<div class="col-12 text-center" style="padding-top: 20px;">
									<a href="/dokter/rawat_jalan"> <b class="text-tosca">Show All</b></a>
								</div>
							</div>

					<!-- 		<div class="group-49">
								<div class="form-inline">
									<div class="col-md-6" style="padding-left: 0;">
										<legend class="text-tosca"><b> Daftar Pasien Rawat Inap </b></legend>
									</div>
									<div class="col-md-6 text-right">
										<a href="dokter/rawatinap"> <b class="text-tosca"> Show All <i class="fa fa-angle-double-right"></i> </b> </a>
									</div>
								</div>

								<div class="table-responsive">
									<table id="antrianranap" class="table table-striped table-hover tabel-jadwal-kontrol" style="width:100%">
										<thead class="thead-tosca">
											<tr>
												<th scope="col">#</th>
												<th scope="col">NAMA PASIEN</th>
												<th scope="col">GEDUNG</th>
												<th scope="col">LANTAI</th>
												<th scope="col">RUANGAN</th>
												<th scope="col">NO. KAMAR</th>
												<th scope="col">DOKTER</th>
											</tr>
										</thead>
										<tbody>
											
										</tbody>
									</table>
								</div>
							</div> -->
						</div>
					</div>
				</div>
				<!--end rectangle-11-->
			</div>
		</div>
	</div>
</div>


<!-- Modal -->
<div class="modal fade modal-pemeriksaan" id="dataModal" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header" style="border: none; padding-bottom: 0px; margin-bottom:0;">
				<h4 class="modal-title ml-3"> Detail Pasien Rawat Jalan </h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form>
				<div class="modal-body" id="patient_detail" style="padding-top:0; padding-bottom:0; margin-top:0;">

				</div>
			</form>
		</div>
	</div>
</div>

<!-- Modal -->
<div class="modal fade batalkan_antrian" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="modal-alert text-center">
                    <div> <i class="fa fa-exclamation-circle text-warning" style="font-size: 10em; margin:0;"></i> </div>
                    <div class="content-modal-alert">
                        <!-- <h4 class="modal_pesan mr-1 mb-2">Berhasil!</h4> -->
                        <div class="modal-note mb-3">Apakah anda yakin ingin membatalkan antrian?</div>
                        <!-- <button type="button" class="btn btn-default" style="padding: 5px 30px 5px 30px; border-radius: 10px" onclick="return location.reload();">KEMBALI</button> -->
                        <a class="btn btn-default" href="#" data-dismiss="modal">TIDAK</a>
                        <a class="btn btn-default" onclick="batalkan_antrian()">IYA</a>
                        <!-- <button type="button" class="btn btn-default" style="padding: 5px 30px 5px 30px; border-radius: 10px" data-dismiss="modal">YA</button>
                        <button type="button" class="btn btn-default" style="padding: 5px 30px 5px 30px; border-radius: 10px" data-dismiss="modal">TIDAK</button> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade batalkan_antrian_selesai" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="modal-alert text-center">
                    <div> <i class="fa fa-check-circle text-success" style="font-size: 10em; margin:0;"></i> </div>
                    <div class="content-modal-alert">
                        <h4 class="modal_pesan mr-1 mb-2">Berhasil!</h4>
                        <div class="modal-note mb-3">Antrian Berhasil Dibatalkan!</div>
                        <!-- <button type="button" class="btn btn-default" style="padding: 5px 30px 5px 30px; border-radius: 10px" onclick="return location.reload();">KEMBALI</button> -->
                        <button type="button" class="btn btn-default" style="padding: 5px 30px 5px 30px; border-radius: 10px" data-dismiss="modal" onclick="return location.reload();">KEMBALI</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade modal_alert" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-sm" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true"><i class="fa fa-times"></i></span>
				</button>
				<div class="modal-alert text-center">
					<div> <i class="fa fa-check-circle text-success" style="font-size: 10em; margin:0;"></i> </div>
					<div class="content-modal-alert">
						<h4 class="modal_pesan mr-1 mb-2">Berhasil!</h4>
						<div class="modal-note mb-3">Data Berhasil Disimpan!</div>
						<button type="button" class="btn btn-default" style="padding: 5px 30px 5px 30px; border-radius: 10px" onclick="return location.reload();">KEMBALI</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script> -->

<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/chart.js@3.0.0/dist/chart.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

<!-- <script src="https://code.jquery.com/jquery-1.12.4.js"></script> -->
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>




<script>
	var date = @json($data['dg_date']);
	date = $.unique(date);
	// var status = @json($data['dg_status']);
	var totaltdk = @json($data['dg_totaltdk']);
	var namapoli_tdk = @json($data['dg_namapoli_tdk']);
	var totaldilayani = @json($data['dg_totaldilayani']);
	var namapoli_dilayani = @json($data['dg_namapoli_dilayani']);

	
	var data_totaltdk = [];
	var data_totaldilayani = [];
	var jmlpasien = 0;

	// console.log(totaltdk);
	// console.log(namapoli_tdk);

	for(i=0; i < namapoli_tdk.length; i++){
		if(namapoli_tdk[i] == "$datapoli['poliName']"){
			// data_date.push(date[i]);
			data_totaltdk.push(totaltdk[i]);
			jmlpasien += parseInt(totaltdk[i]);
		}
	}

	for(i=0; i < namapoli_dilayani.length; i++){
		if(namapoli_dilayani[i] == "$datapoli['poliName']"){
			data_totaldilayani.push(totaldilayani[i]);
			jmlpasien += parseInt(totaldilayani[i]);
		}
	}

	
	var firstdate 	= date[0].split("-").reverse().join("/");
	var lastdate 	= date[date.length-1].split("-").reverse().join("/");

	$("#date_graph").append(firstdate + " - " + lastdate);
	

	if(jmlpasien == 0){
		$("#text_graph").append("<b class='text-danger'> Data pasien tidak tersedia </b>");
	}else{
		$("#text_graph").append("<b>" + jmlpasien + " Orang</b>");
	}
	
	// console.log(data_totaltdk);
	// console.log(jmlpasien);

	background_color_green        = [];
	label_background_color_green  = [];
	background_color_purple        = [];
	label_background_color_purple  = [];
	for(i = 0; i < data_totaldilayani.length; i++){
		if(i == data_totaldilayani.length - 1){
			background_color_green.push("#00DF98");
			label_background_color_green.push("#00DF98");
		}else{
			background_color_green.push("#E6FCF5");
			label_background_color_green.push("#00DF98");
		}
	}

	for(i = 0; i < data_totaltdk.length; i++){
		if(i == data_totaltdk.length - 1){
			background_color_purple.push("#A175FF");
			label_background_color_purple.push("#A175FF");
		}else{
			background_color_purple.push("#E6FCF5");
			label_background_color_purple.push("#A175FF");
		}
	}

	var ctx = document.getElementById('myChart').getContext('2d');

	var myChart = new Chart(ctx, {
		type: 'bar',
		data: {
			labels: date,
			datasets: [
			{
				label: "Sudah Dilayani",
				backgroundColor: background_color_green,
				borderColor: background_color_green,
				hoverBackgroundColor: "#00DF98",
				hoverBorderColor: "#00DF98",
				borderWidth: 2,
				borderRadius: 5,
				data: data_totaldilayani,
				datalabels: {
					color: "white",
					backgroundColor: label_background_color_green,
					borderColor: label_background_color_green,
					borderWidth: 15,
					borderRadius: 2,
					anchor: "end",
					align: "top",
					offset: 10
				}
			},
			{
				label: "Belum Dilayani",
				backgroundColor: background_color_purple,
				borderColor: background_color_purple,
				hoverBackgroundColor: "#A175FF",
				hoverBorderColor: "#A175FF",
				borderWidth: 2,
				borderRadius: 5,
				data: data_totaltdk,
				datalabels: {
					color: "white",
					backgroundColor: label_background_color_purple,
					borderColor: label_background_color_purple,
					borderWidth: 15,
					borderRadius: 2,
					anchor: "end",
					align: "top",
					offset: 10
				}
			}
			]
		},
		plugins: [ChartDataLabels],
		options: {
			maintainAspectRatio: false,
			plugins: {
				tooltip: {
					enabled: false
				},
				legend: {
					labels: {
						generateLabels: function(chart) {
							if(Chart.defaults.plugins != null){
								labels = Chart.defaults.plugins.legend.labels.generateLabels(chart);
								for (var key in labels) {
									labels[key].text = chart.data.datasets[key].label;
								}
								labels[0].fillStyle  = "#00DF98";
								labels[0].strokeStyle = "#00DF98"; 
	
								labels[1].fillStyle  = "#A175FF";
								labels[1].strokeStyle = "#A175FF"; 
	
								return labels;
							}else{
								labels = Chart.defaults.global.legend.labels.generateLabels(chart);
								for (var key in labels) {
									labels[key].text = chart.data.datasets[key].label;
								}
								labels[0].fillStyle  = "#00DF98";
								labels[0].strokeStyle = "#00DF98"; 
	
								labels[1].fillStyle  = "#A175FF";
								labels[1].strokeStyle = "#A175FF"; 
	
								return labels;
							}
						}
					}
				},
				datalabels: {
					display: function(context){
						if(context.dataset.backgroundColor[context.dataIndex] == "#00DF98" || context.dataset.backgroundColor[context.dataIndex] == "#A175FF"){
							return true;
						}else{
							context.dataset.backgroundColor[context.dataIndex] = "#E6FCF5";
							return context.active ? true : false;
						}
					},
					formatter: (value, context) => {
						if(context.active == true){
							return value;
						}else if(context.active == false){
							if(context.dataset.backgroundColor[context.dataIndex] == "#00DF98" || context.dataset.backgroundColor[context.dataIndex] == "#A175FF"){
								return value;
							}else{
								context.dataset.backgroundColor[context.dataIndex] = "#E6FCF5";
								return "";
							}
						}
					}
				}
			},
			scales:{
				x:{
					beginAtZero: true,
					grid:{
						display: false
					}
				},
				y:{
					grid:{
						borderDash: [8, 8]
					},
					grace: "10%"
				}
			},
			onClick: (event, elements, chart) => {
				if (elements[0]) {  
					const i = elements[0].index;

					background_color_green        = [];
					background_color_purple        = [];

					for(j = 0; j < data_totaldilayani.length; j++){
						if(i == j){
							background_color_green.push("#00DF98");
						}else{
							background_color_green.push("#E6FCF5");
						}
					}
					for(j = 0; j < data_totaltdk.length; j++){
						if(i == j){
							background_color_purple.push("#A175FF");
						}else{
							background_color_purple.push("#E6FCF5");
						}
					}        
					chart.data.datasets[0].backgroundColor = background_color_green;
					chart.data.datasets[0].borderColor = background_color_green;
					chart.data.datasets[1].backgroundColor = background_color_purple;
					chart.data.datasets[1].borderColor = background_color_purple;
				}
				chart.update();
			}
		}
	});

	$(document).ready(function() {
		$('#antrian').DataTable({
			'paging': false,
			'info': true,
			drawCallback: function(settings) {
				$('[data-toggle="tooltip"]').tooltip();
			},
		});
	});

	$(document).ready(function() {
		$('#antrian2').DataTable({
			'paging': false,
			'info': true,
			drawCallback: function(settings) {
				$('[data-toggle="tooltip"]').tooltip();
			},
		});
	});

	$(function() {
		$('[data-toggle="tooltip"]').tooltip()
	});
</script>

<script>
	// $(document).ready(function() {
	// 	$('.view_data').click(function() {
	// 		var poliQueueId = $(this).attr("id");
	// 		var wait = "<h3 class='text-muted ml-3'> Please Wait.. </h3>";
	// 		$('#patient_detail').html(wait);
	// 		$.ajax({
	// 			url: "dokter/rawatjalan/get_pasien_modal",
	// 			method: "post",
	// 			data: {
	// 				poliQueueId: poliQueueId
	// 			},
	// 			success: function(data) {
	// 				$('#patient_detail').html(data);
	// 				$('#dataModal').modal("show");
	// 			}
	// 		});
	// 		$('#dataModal').modal("show");
	// 	})
	// });
</script>

<script type="text/javascript">
	function showPanggil(id) {
		poliQueueId = id;
		var wait = "<h3 class='text-muted ml-3'> Please Wait.. </h3>";
		$('#patient_detail').html(wait);
		$.ajax({
			url: "dokter/rawatjalan/get_pasien_modal",
			method: "post",
			data: {
				poliQueueId: poliQueueId
			},
			success: function(data) {
				$('#patient_detail').html(data);
				$('#dataModal').modal("show");
			}
		});
		$('#dataModal').modal("show");
	}

	// function panggil_pasien(id) {
	// 	$('.message').html('<div class="alert alert-info">Please wait...</div>').show();
	// 	action = "dokter/rawatjalan/panggil_pasien/";
	// 	$.post(action, {
	// 		'id': id
	// 	}, function(data) {
	// 		var result = JSON.parse(data);
	// 		if (result.message == '1') 
	// 		{				
	// 			$('.modal_alert').modal('show');
	// 			$('.modal-note').html('Pasien berhasil dipanggil!');

	// 			// $('.message').html('<div class="alert alert-success">Berhasil panggil pasien!</div>');
	// 			// swal({
	// 			// 	title: "SUCCESS",
	// 			// 	html: "<b> Berhasil Panggil Pasien! </b>",
	// 			// 	type: "success"
	// 			// }).then(function() {
	// 			// 	location.reload();
	// 			// });
	// 		} else {
	// 			$('.message').html('ERROR: ' + result.message).show();
	// 		}
	// 	});
	// 	return false;
	// }

	var conn = new Connection2(Broadcast.BROADCAST_URL + ":" + Broadcast.BROADCAST_PORT);

	function panggil_pasien(id, nourut, nama_poli, pkmid, poli_id, nama_dokter) {
		$('.message').html('<div class="alert alert-info">Please wait...</div>').show();
		action = "dokter/rawatjalan/panggil_pasien/";
		$.post(action, {
			'id': id,
			nourut: nourut,
			nama_poli: nama_poli,
			nama_dokter: nama_dokter,
			poli_id: poli_id
		}, function(data, status) {
			var result = JSON.parse(data);
			if (result.message == '1') {
				$('.message').html('<div class="alert alert-success">Berhasil panggil pasien</div>');
				$('#status_antrian' + id).html('DalamProses');
				$('#button-periksa').html('');
                $('#button-periksa').html('<div class="mt-4 text-right"><small class="mr-4">Pasien sudah dipanggil</small><a href="javascript:void(0)" onclick="getdetail(' + id + ')" class="btn btn-tosca mr-2" > <i class="fa fa-stethoscope mr-1"></i> PEMERIKSAAN</a><button type="button" class="btn btn-secondary" data-dismiss="modal"> <i class="fa fa-close mr-1"></i> Close</button> </div></div>');
				// console.log(result.pasien_antri);
				var dataurut = [];
				dataurut.push({
					nourut: nourut,
					nama_poli: nama_poli,
					pkmid: pkmid,
					poli_id: poli_id,
					nama_dokter: nama_dokter,
					base: ""
				});

				var typeData = {
					broadType: 'panggilAntrian',
					data: dataurut
				};
				conn.sendMsg(typeData);

			} else {
				$('.message').html('' + result.message).show();
			}
			// $('.btn-kirim').attr("disabled", false);  

		});
		return false;
	}

	function batalkan_antrian(){
        action = "dokter/rawatjalan/batalkan_antrian/";
        $.post(action, {
            'id': poliQueueId,
        }, function(data, status) {
            var result = JSON.parse(data);
            if (result.message == '1') {
                $(".batalkan_antrian_selesai").modal("show");
            } else {
                $('.message').html('' + result.message).show();
            }
        });
        return false;
    }

	function getdetail(id) {
		// alert('no ' + id);
		location.href = "dokter/rawatjalan/detail_pasien/" + id;
		// var url = "dokter/rawatinap/detail_pasien/";
		// var $form = $(document.createElement('form')).css({
		// 	display: 'none'
		// }).attr("method", "POST").attr("action", url);
		// var $inpatientId = $(document.createElement('input')).attr('name', 'inpatientId').val(id);
		// $form.append($inpatientId);
		// $("body").append($form);
		// $form.submit();
	}
</script>
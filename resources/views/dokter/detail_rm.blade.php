<x-dokter.template_header/>
<x-dokter.template/>
<style type="text/css">
	.modal {
		overflow: auto !important;
	}
</style>
<style type="text/css">
	a.info {
		position: relative;
		/*this is the key*/
		color: #000;
		left: 5px;
		text-decoration: none;
		text-align: center;
		margin: 10px;
	}

	a.info span.span-msg {
		display: none;
		height: auto;
	}

	a.info:hover span.span-msg {
		/*the span will display just on :hover state*/
		display: block;
		position: absolute;
		left: 160px;
		top: -100px;
		width: 15em;
		border: 1px solid #c9c9c9;
		background-color: rgba(72, 61, 139, 1);
		color: #fff;
		text-align: left;
		padding: 10px;
	}

	/* tambahan */
	h5.notification:after {
		/* width: 100%; */
		/* float: ; */
		/* top: 10px; */

	}
	
</style>

<style>
	#resultlist {
		position: absolute;
		/* width: 81%; */
		/* max-width:89%; */
		cursor: pointer;
		overflow-y: auto;
		max-height: 400px;
		box-sizing: border-box;
		z-index: 1001;
	}

	.link-class:hover {
		background-color: #f1f1f1;
		cursor: pointer;
	}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" />
<link rel="stylesheet" href="css-admpuskesmas/style-carousel-line.css">
<link rel="stylesheet" href="css-admpuskesmas/mbr-additional.css" type="text/css">
<div class="bg1">
	<div class="container">
		<div class="dashboard">
			<div class="dashboard-background-dashboard">
				<div class="clearfix-75"></div>
				<div class="rectangle-11">
				<div class="row">
					<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center">
						<h2 id="heading-dash">Rekam Medis</h2>
					</div>
				</div>
				<div class="clearfix-45"></div>
					<div class="row">
						<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
							<div class="row mb-4">
								<div class="col-lg-12 no-padding">
									<div class="group-49">
										<div class="row">
											<div class="col-lg-6">
												<div class="form-group row mt-2">
													<div class="col-sm-4 label-form no-padding">No. RM Lama</div>
													<div class="col-sm-8 value-antrian no-padding justify-content-end">
														{{ $data['datapasien']['oldMedicalRecord']  }}
													</div>
												</div>
												<div class="form-group row mt-2">
													<div class="col-sm-4 label-form no-padding">No. RM</div>
													<div class="col-sm-8 value-antrian no-padding justify-content-end">
														{{ $data['datapasien']['medicalRecord']  }}
													</div>
												</div>
												<div class="form-group row mt-2">
													<div class="col-sm-4 label-form no-padding">No. Asuransi</div>
													<div class="col-sm-8 value-antrian no-padding justify-content-end">
														{{ $data['datapasien']['insuranceNumber']  }}
													</div>
												</div>
												<div class="form-group row mt-2">
													<div class="col-sm-4 label-form no-padding">Nma Pasien</div>
													<div class="col-sm-8 value-antrian no-padding justify-content-end">
														{{ $data['datapasien']['patientName']  }}
													</div>
												</div>
												<div class="form-group row mt-2">
													<div class="col-sm-4 label-form no-padding">Tempat Lahir</div>
													<div class="col-sm-8 value-antrian no-padding justify-content-end">
														{{ $data['datapasien']['birthPlace']  }}
													</div>
												</div>

											</div>
											<div class="col-lg-6">
												<div class="form-group row mt-2">
													<div class="col-sm-4 label-form no-padding">Umur</div>
													<div class="col-sm-8 value-antrian no-padding justify-content-end">
													{{ $birthDate ? $birthDate->diff(now())->y . ' Tahun' : '-' }}													</div>
												</div>
												<div class="form-group row mt-2">
												<div class="col-sm-4 label-form no-padding">Jenis Kelamin</div>
												<div class="col-sm-8 value-antrian no-padding justify-content-end">
													{{$gender}}
												</div>
											</div>
											<div class="form-group row mt-2">
												<div class="col-sm-4 label-form no-padding">Golongan Darah</div>
												<div class="col-sm-8 value-antrian no-padding justify-content-end">
													{{ $data['datapasien']['bloodType']  }}
												</div>
											</div>
											<div class="form-group row mt-2">
												<div class="col-sm-4 label-form no-padding">Tanggal Lahir</div>
												<div class="col-sm-8 value-antrian no-padding justify-content-end">
													{{ $birthDateFormatted}}
												</div>
											</div>
											<div class="form-group row mt-2">
												<div class="col-sm-4 label-form no-padding">Alamat Pasien</div>
												<div class="col-sm-8 value-antrian no-padding justify-content-end">
													{{ $address != '-' ? $address : $addressDiff }}
												</div>
											</div>

											</div>
											<!--end col-lg-6-->
										</div>
									</div>
								</div>
							</div>
							
							<!--div row-->
							<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 no-padding">
								<div class="row">
									<div class="col-lg-12 no-padding">
										<div class="table-responsive">
											<table class="table HMS-table-style table-striped" id="datatable">
												<thead class="thead-tosca text-center">
													<tr>
														<th class="align-middle" width="5%" scope="col">Tanggal</th>
														<th class="align-middle" width="20%" scope="col">Anamnesa</th>
														<th class="align-middle" width="20%" scope="col">Pemeriksaan Fisik</th>
														<!-- <th width="15%" scope="col">LABORATORIUM</th> -->
														<th class="align-middle" width="5%" scope="col">Diagnosa</th>
														<th class="align-middle" width="5%" scope="col">Tindakan</th>
														<th class="align-middle" width="10%" scope="col">Resep Obat</th>
														<th class="align-middle" width="5%" scope="col">Poli</th>
														<th class="align-middle" width="5%" scope="col">Ruangan</th>
														<th class="align-middle" width="5%" scope="col">Rujuk Faskes</th>
														<th class="align-middle" width="5%" scope="col">Dokter Penanggung jawab</th>
														<th class="align-middle" width="5%" scope="col">Attachment</th>
														<th class="align-middle" width="5%" scope="col">Aksi</th>
													</tr>
												</thead>
												<tbody class="text-center">
												@if (!empty($object))
													@foreach ($object as $row)
														<tr>
															<td style="white-space: nowrap;">
																{{ isset($row['createdDate']) ? date('d-m-Y', strtotime($row['createdDate'])) : '' }}
															</td>
															<td style="white-space: nowrap;">
																<ul>
																	<li>Keluhan Utama: {{ is_array($row['mainComplaint']) ? implode(', ', $row['mainComplaint']) : $row['mainComplaint'] }}</li>
																	<li>Lama Sakit: {{ is_array($row['durationOfIllness']) ? implode(', ', $row['durationOfIllness']) : $row['durationOfIllness'] }}</li>
																	<li>Kesadaran: {{ is_array($row['physicalExamination']) ? implode(', ', $row['physicalExamination']) : $row['physicalExamination'] }}</li>
																	<li>Sistole: {{ is_array($row['sistole']) ? implode(', ', $row['sistole']) : $row['sistole'] }} mm</li>
																	<li>Diastole: {{ is_array($row['diastole']) ? implode(', ', $row['diastole']) : $row['diastole'] }} Hg</li>
																	<li>Tinggi Badan: {{ is_array($row['height']) ? implode(', ', $row['height']) : $row['height'] }} cm</li>
																	<li>Berat Badan: {{ is_array($row['weight']) ? implode(', ', $row['weight']) : $row['weight'] }} kg</li>
																	<li>Lingkar Perut: {{ is_array($row['abdominal']) ? implode(', ', $row['abdominal']) : $row['abdominal'] }} cm</li>
																	<li>Detak Nadi: {{ is_array($row['pulse']) ? implode(', ', $row['pulse']) : $row['pulse'] }} /Menit</li>
																	<li>Nafas: {{ is_array($row['breath']) ? implode(', ', $row['breath']) : $row['breath'] }} /Menit</li>
																	<li>Saturasi (SpO2): {{ is_array($row['spo2']) ? implode(', ', $row['spo2']) : $row['spo2'] }} %</li>
																	<li>Suhu: {{ is_array($row['temperature']) ? implode(', ', $row['temperature']) : $row['temperature'] }} °C</li>
																	<li>Keterangan: {{ is_array($row['otherNote']) ? implode(', ', $row['otherNote']) : $row['otherNote'] }}</li>
																	<br/>
																	<h6 class="text-center">Alergi Pasien</h6>
																	<li>Umum: {{ is_array($row['allergyList']) ? implode(', ', $row['allergyList']) : $row['allergyList'] }}</li>
																</ul>
															</td>
															<td style="white-space: nowrap;">
																{{ is_array($row['physicalExamination']) ? implode(', ', $row['physicalExamination']) : $row['physicalExamination'] }}
															</td>
															<td style="white-space: nowrap;">
																{{ is_array($row['diagnosislist']) ? implode(', ', $row['diagnosislist']) : $row['diagnosislist'] }}
															</td>
															<td style="white-space: nowrap;">
																{{ is_array($row['actionlist']) ? implode(', ', $row['actionlist']) : $row['actionlist'] }}
															</td>
															<td style="white-space: nowrap;">
																{{ is_array($row['recipelist']) ? implode(', ', $row['recipelist']) : $row['recipelist'] }}
															</td>
															<td style="white-space: nowrap;">
																{{ is_array($row['poliname']) ? implode(', ', $row['poliname']) : $row['poliname'] }}
															</td>
															<td style="white-space: nowrap;">
																{{ is_array($row['room']) ? implode(', ', $row['room']) : $row['room'] }}
															</td>
															<td style="white-space: nowrap;">
																{{ is_array($row['referralHospital']) ? implode(', ', $row['referralHospital']) : $row['referralHospital'] }}
															</td>
															<td style="white-space: nowrap;">
																{{ is_array($row['doctorName']) ? implode(', ', $row['doctorName']) : $row['doctorName'] }}
															</td>
															<td style="white-space: nowrap;">
																{{ is_array($row['poliQueueImage']) ? implode(', ', $row['poliQueueImage']) : $row['poliQueueImage'] }}
															</td>
															<td style="white-space: nowrap; text-align: center;">
																<a href="{{ url('/detail_all_rm_dokter/' . $row['poliQueueId'] . '/' . $row['medicalRecord']) }}" title="Detail">
																	<img src="{{ asset('icons/view2-icon.svg') }}" style="margin-right: 10px;">
																</a>
																<a onclick="show_print_rm_all('{{ $row['poliQueueId'] }}', '{{ $row['medicalRecord'] }}')" title="Export to excel">
																	<img src="{{ asset('icons/export-excel2-icon.svg') }}">
																</a>
															</td>

														</tr>
													@endforeach
												@else
													<tr>
														<td colspan="9" style="text-align: center;">No data available in table</td>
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


						</div>
						<div class="col-lg-12 text-center">
							<a href="/setting_rm" class="btn btn-ijo">Kembali</a>
							<input type="hidden" id="idrm" value="$idrm">
						</div>

					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script src="css-admpuskesmas/mbr-clients-slider.js"></script>

<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

<script type="text/javascript">

		function printxls(idpoliqueue) {


		if (idpoliqueue == '' || idpoliqueue == 'undefined') {
			alert("Data tidak tersedia");
		} else {
			// alert(examdate+' '+idrm);
			var $form = $(document.createElement('form')).css({
				display: 'none'
			}).attr("method", "POST").attr("action", "dokter/setting_rm/xlsrmdetail");
			var $idpoliqueue = $(document.createElement('input')).attr('name', 'idpoliqueue').val(idpoliqueue);


			$form.append($idpoliqueue);
			$("body").append($form);
			$form.submit();
		}

	}

	function show_print_rm(id, examdate, idrm) {
		alert(id + examdate + idrm);
		url = "dokter/setting_rm/print_rm/" + id;

		newwindow = window.open(url, 'printing', 'height=auto,width=auto');
		if (window.focus) {
			newwindow.focus()
		}
		return false;
		/*$.get(url, function(data, status){

		});*/
	}

	function show_print_rm_all(id_poliqueue,id_rm){ 
  	// alert(id+examdate+idrm);
	url="dokter/setting_rm/print_rm_all/"+id_poliqueue+"/"+id_rm; 

	newwindow=window.open(url,'printing','height=auto,width=auto');
	if (window.focus) {newwindow.focus()}
	return false;
	/*$.get(url, function(data, status){

	});*/
}
</script>
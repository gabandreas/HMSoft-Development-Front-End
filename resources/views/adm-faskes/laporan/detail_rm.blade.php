<x-template-adm-faskes></x-template-adm-faskes>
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

	/*css for image slider*/
	.img-size{
/* 	padding: 0;
	margin: 0; */
	height: 100%;
	width: 100%;
	background-size: cover;
	overflow: hidden;
}
.modal-content {
   width: 700px;
  border:none;
}
.modal-body {
   padding: 0;
}

.carousel-control-prev-icon {
	background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23009be1' viewBox='0 0 8 8'%3E%3Cpath d='M5.25 0l-4 4 4 4 1.5-1.5-2.5-2.5 2.5-2.5-1.5-1.5z'/%3E%3C/svg%3E");
	width: 30px;
	height: 48px;
}
.carousel-control-next-icon {
	background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23009be1' viewBox='0 0 8 8'%3E%3Cpath d='M2.75 0l-1.5 1.5 2.5 2.5-2.5 2.5 1.5 1.5 4-4-4-4z'/%3E%3C/svg%3E");
	width: 30px;
	height: 48px;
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
	            <div class="row">
                    <div class="col-lg-12 text-center">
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
								                <div class="form-group row">
									                <div class="col-sm-4 label-form-rm no-padding">No. RM Lama</div>
									                <div class="col-sm-8 value-antrian no-padding justify-content-end">
                                                        {{ !empty($datapasien['oldMedicalRecord']) ? $datapasien['oldMedicalRecord'] : '-' }}
									                </div>
								                </div>
								            <div class="form-group row mt-2">
									<div class="col-sm-4 label-form-rm no-padding">No. RM</div>
									<div class="col-sm-8 value-antrian no-padding justify-content-end">
										{{!empty($datapasien['medicalRecord']) ? $datapasien['medicalRecord'] : '-'}}
									</div>
								</div>
								<div class="form-group row mt-2">
									<div class="col-sm-4 label-form-rm no-padding">No. Asuransi</div>
									<div class="col-sm-8 value-antrian no-padding justify-content-end">
										{{!empty($datapasien['insuranceNumber']) ? $datapasien['insuranceNumber'] : '-' }}
									</div>
								</div>
								<div class="form-group row mt-2">
									<div class="col-sm-4 label-form-rm no-padding">Nma Pasien</div>
									<div class="col-sm-8 value-antrian no-padding justify-content-end">
										{{!empty($datapasien['patientName']) ? $datapasien['patientName'] : '-' }}
									</div>
								</div>
								<div class="form-group row mt-2">
									<div class="col-sm-4 label-form-rm no-padding">Tempat Lahir</div>
									<div class="col-sm-8 value-antrian no-padding justify-content-end">
										{{!empty($datapasien['birthPlace']) ? $datapasien['birthPlace'] : '-' }}
									</div>
								</div>
                            </div>
							<div class="col-lg-6">
								<div class="form-group row">
									<div class="col-sm-4 label-form-rm no-padding">Umur</div>
									<div class="col-sm-8 value-antrian no-padding justify-content-end">
                                        {{ isset($datapasien['birthDate']) && $datapasien['birthDate'] ? \Carbon\Carbon::parse($datapasien['birthDate'])->age : '-' }} Tahun
                                    </div>
								</div>
								<div class="form-group row mt-2">
									<div class="col-sm-4 label-form-rm no-padding">Jenis Kelamin</div>
									<div class="col-sm-8 value-antrian no-padding justify-content-end">
                                        @if(!empty($datapasien['gender']))
                                            @if($datapasien['gender'] == 'L')
                                                Laki-Laki
                                            @else
                                                Perempuan
                                            @endif
                                        @else
                                            -
                                        @endif										
									</div>
								</div>
								<div class="form-group row mt-2">
									<div class="col-sm-4 label-form-rm no-padding">Golongan Darah</div>
									<div class="col-sm-8 value-antrian no-padding justify-content-end">
										{{!empty($datapasien['bloodType']) ? $datapasien['bloodType'] : '-'}} 
									</div>
								</div>
								<div class="form-group row mt-2">
									<div class="col-sm-4 label-form-rm no-padding">Tanggal Lahir</div>
									<div class="col-sm-8 value-antrian no-padding justify-content-end">
										{{!empty($datapasien['birthDate']) ? date('d-m-Y',strtotime($datapasien['birthDate'])) : '-' }}
									</div>
								</div>
								<div class="form-group row mt-2">
									<div class="col-sm-4 label-form-rm no-padding">Alamat Pasien</div>
									<div class="col-sm-8 value-antrian no-padding justify-content-end">
										{{$datapasien['address'] !='-' ? $datapasien['address'] : $datapasien['addressDiff']}}
									</div>
								</div>
							</div>
							<!--end col-lg-6-->
						</div>
					</div>
				</div>
			</div>
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 no-padding">
			<div class="row">
				<div class="col-lg-12 text-center">
					<h2 id="heading-dash-rm">Riwayat Pemeriksaan</h2>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-12 no-padding">
					<div class="table-responsive">
						<table class="table table-striped HMS-table-style text-center" id="datatable">
							<thead class="thead-tosca">
								<tr class="text-center">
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
									<th class="align-middle" width="5%" scope="col">Dokter Penanggung Jawab</th>
									<th class="align-middle" width="5%" scope="col">Attachment</th>
									<th class="align-middle" width="5%" scope="col">Aksi</th>
								</tr>
							</thead>
							<tbody>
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
                                        <td style="white-space: nowrap;">
                                            <!-- Action buttons -->
                                            <a href="{{ url('/detail_all_rm/'.$row['poliQueueId'].'/'.$row['medicalRecord']) }}" title="Detail">
                                                <img class="ukuran-icon-faskes-setting" src="{{ asset('icons/view-icon.svg') }}">
                                            </a>&nbsp;&nbsp;
                                            <a href="#" onclick="show_print_rm_all('{{ $row['poliQueueId'] }}', '{{ $row['medicalRecord'] }}')" title="Export to pdf">
                                                <img class="ukuran-icon-faskes-setting" src="{{ asset('icons/unduh-excel-icon-item.svg') }}">
                                            </a>&nbsp;&nbsp;
                                            <a href="#" title="Upload Attachment Pasien" onclick="attachment_modal( $no , {{ $row['poliQueueId'] }})">
                                                <img class="ukuran-icon-faskes-setting" src="{{ asset('icons/upload-att.svg') }}">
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
</div>
</div>
</div>
	<!--div col-lg-12-->
	<div class="col-lg-12 text-center">
		<a href="/setting_rm" class="btn btn-default text-center">Kembali</a>
		<input type="hidden" id="idrm" value="$idrm ?>">
	</div>

</div>
<!--end row-->
</div>
<!--end rectangle-11-->

<div class="modal fade attachment-modal" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-md" role="document">
		<form class="formInput" id="formInput" method="post" action="" enctype="multipart/form-data">
			<div class="modal-content">
				<div class="modal-header" style="padding-bottom: 0px;">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
				</div>
				<div class="modal-body text-center" style="padding-top: 0px;">
					<h4 class="modal-title" style="margin-top:10px;">Upload Attachment Pasien</h4>
					<input type="file" class="fileInput" id="fileInput" value="set" multiple />
					<input type="hidden" class="poliQueueId" id="poliQueueId" name="poliQueueId[]" value="">
				</div>
				<div class="modal-footer" id="footer_obat">
					<div class="col-lg-12 text-center">
						<a href="#" class="uploadFile btn btn-submit" onclick="uploadFile()">Upload</a>
					</div>
				</div>
			</div>
		</form>
	</div>
</div>


<script src="assets/css-admpuskesmas/mbr-clients-slider.js"></script>

<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">




<script type="text/javascript">
	function attachment_modal(nomor, idpoliqueue){
		$(".formInput").attr("id", "formInput");
		$(".fileInput").attr("id", "fileInput");
		$(".poliQueueId").attr("id", "poliQueueId");
		$(".poliQueueId").val("");
		$(".uploadFile").attr("onClick", "uploadFile()");
		
		$(".formInput").attr("id", "formInput" + nomor);
		$(".fileInput").attr("id", "fileInput" + nomor);
		$(".poliQueueId").attr("id", "poliQueueId" + nomor);
		$(".poliQueueId").val(idpoliqueue);
		$(".uploadFile").attr("onClick", "uploadFile(" + nomor + ")");

		$(".attachment-modal").modal("show");
	}

	function uploadFile(no) {
		// console.log(no);
		const fileInput = document.getElementById("formInput" + no);
		console.log(fileInput);
		// var data = new FormData(document.getElementById("my-awesome-dropzone"));
		// console.log(fileInput);
		// console.log($("#fileInput" + no).val());
		// console.log($("#fileInput" + no)[0].files);
		let myImage=$("#fileInput" + no)[0].files;
		let poliQueueId=$("#poliQueueId"+no).val();
		// var val = $('option:selected',this).val()
		if(myImage.length!=0){
				// const uploadFile = file => {
				// console.log("Uploading file...");
				const API_ENDPOINT = "https://api.sehatindonesia.id/poliqueue/images";
				// const API_ENDPOINT = "http://192.168.30.114:8330/poliqueue/images";
				const request = new XMLHttpRequest();
				let formData = new FormData();
				
				for (let i = 0; i < myImage.length; i++) {
					formData.append("files", myImage[i]);
					// console.log(myImage[i]);
					// console.log(myImage[i].size);	
					if(myImage[i].size>31457280){
						alert('maximum total upload file 30MB');
						return false;
					}
					// console.log(myImage[i].type);
					var imgname= myImage[i].name.toLowerCase();
					// console.log(imgname);
					var fileExt = imgname.split('.').pop();
					if(!/jpg|pdf|png|jpeg/.test(imgname)){
						alert('Type File yang boleh diupload hanya pdf, jpeg, atau png');
						return false;
					}		
				}
				formData.append("poliQueueId", poliQueueId);
				var settings = {
				"url": API_ENDPOINT,
				"method": "POST",
				"timeout": 0,
				"headers": {
					"Authorization": "$tk",
					// "Content-Type": "multipart/form-data",
				},
				"processData": false,
				"mimeType": "multipart/form-data",
				"contentType": false,
				"data": formData,
				success: function(response) {
						// console.log(response);
						result=JSON.parse(response);
						// console.log(response);
						if (result.status ==true) {
							alert(result.messages.toString());
							location.reload();
						} else {
							alert(result.messages.toString());
							location.reload();
						}
					},
					error: function(XMLHttpRequest, textStatus, errorThrown) {
						// console.log(XMLHttpRequest);
						// console.log(textStatus);
						// console.log(errorThrown);
					     alert("Upload attachment gagal");
					  }
				};

				$.ajax(settings).done(function (response) {
				// console.log(response);

				});
			}else{
				alert('Silahkan pilih file untuk di upload');
			}

		// request.open("POST", API_ENDPOINT, true);
		// // request.setRequestHeader("Content-type", "multipart/form-data");
		// request.setRequestHeader("Authorization", "75188ee2a76c4bd1aef8d395af0f47d8");
		// request.onreadystatechange = () => {
		// 	if (request.readyState === 4 && request.status === 200) {
		// 		console.log(request.responseText);
		// 	}
		// };
		// formData.append("files", $("#fileInput" + no).val());
		// formData.append("poliQueueId", 569);
		// request.send(formData);
		// };

		// fileInput.addEventListener("change", event => {
		// 	const files = event.target.files;
		// 	uploadFile(files[0]);
		// });
	}


	function printxls(idpoliqueue) {


		if (idpoliqueue == '' || idpoliqueue == 'undefined') {
			alert("Data tidak tersedia");
		} else {
			// alert(examdate+' '+idrm);
			var $form = $(document.createElement('form')).css({
				display: 'none'
			}).attr("method", "POST").attr("action", "adm-faskes/setting_rm/xlsrmdetail");
			var $idpoliqueue = $(document.createElement('input')).attr('name', 'idpoliqueue').val(idpoliqueue);


			$form.append($idpoliqueue);
			$("body").append($form);
			$form.submit();
		}

	}

	function show_print_rm(id, examdate, idrm) {
		alert(id + examdate + idrm);
		url = "adm-faskes/setting_rm/print_rm/" + id;

		newwindow = window.open(url, 'printing', 'height=auto,width=auto');
		if (window.focus) {
			newwindow.focus()
		}
		return false;
		/*$.get(url, function(data, status){

		});*/
	}

	function show_print_rm_all(id_poliqueue, id_rm) {
		// alert(id+examdate+idrm);
		url = "adm-faskes/setting_rm/print_rm_all/" + id_poliqueue + "/" + id_rm;

		newwindow = window.open(url, 'printing', 'height=auto,width=auto');
		if (window.focus) {
			newwindow.focus()
		}
		return false;
		/*$.get(url, function(data, status){

		});*/
	}

	/// new fitur HMSOFT GKI upload attachment 150223
	function upload_attachment(poliQueueId, no) {
		// $('#fileInput'+no).click(function() {
		// 		if( $('#fileInput'+no).get(0).files.length == 0 ){
		//     		alert("Pilih file terlebih dulu");
		// }else{
		var data = new FormData($('#form-up-' + no)[0]);

		//           var fd = new FormData();
		//           // var files = $('#fileInput'+no).val();
		//           var poliQueueId = poliQueueId;
		//            var totalfiles = $('#fileInput'+no).get(0).files; 
		//            console.log(totalfiles);
		//            console.log(totalfiles.length);
		// for (var i = 0; i < totalfiles.length; i++) {
		//    fd.append("data_attach[]", totalfiles[i].tmp_name);
		//    console.log(totalfiles[i].name);
		//        console.log(totalfiles[i].name + "(TYPE: " + totalfiles[i].type + ", SIZE: " + totalfiles[i].size + ")");    
		//    console.log('append file nihh')
		// }

		//  var ele = $('#fileInput'+no);
		// var result = ele.files;
		// for(var x = 0;x< result.length;x++){
		//  var fle = result[x];

		// }
		// fd.append('data_attach', totalfiles);
		// fd.append('poliQueueId', poliQueueId);

		$.ajax({
			url: 'adm-faskes/setting_rm/upload_attachment',
			type: 'post',
			data: data,
			contentType: "multipart/form-data",
			processData: false,

			success: function(response) {
				// console.log(response);
				result=jsonParse(response);
				// console.log(response);
				if (result.status ==true) {
					alert(result.status.toString());
				} else {
					alert(result.messages.toString());
				}
			},
		});
		// });
		// }
	}

	function checkPost(idpoliqueue, no) {

		var $form = $('#form-up-' + no).serializeArray();
		$form.submit();


	}
</script>
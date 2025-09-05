<x-template-adm-faskes></x-template-adm-faskes>
<style type="text/css">
	.modal { overflow: auto !important; }
</style>
<style type="text/css">
 
a.info{
    position:relative; /*this is the key*/
    color:#000;
    left:5px;
    text-decoration:none;
    text-align:center;
    margin: 10px;
} 

a.info span.span-msg{display: none;height: auto; }

a.info:hover span.span-msg{ /*the span will display just on :hover state*/
    display:block;
    position:absolute;
    left:160px;
    top:-100px;
    width:15em;
    border:1px solid #c9c9c9;
    background-color:rgba( 72,  61, 139,1) ; color:#fff;
    text-align: left;
    padding:10px;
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
    .link-class:hover{
      background-color:#f1f1f1;
      cursor: pointer;
    }
    .rm{
    	padding: 0px 2px 0px 2px;
        }
     .rm-link{
     	/*background-color: #5C46CC;*/
     	background-color: #00DF98;
     }

     .notification-rm {
     	overflow: hidden;
     	font-size: 1.25rem;
	    text-align: left;
	    font-family: source-sans-pro_regular, Arial;
	    color: rgb(228,76,83);
	    padding: 20px 0 20px 0;

	}
	.notification-rm::after{

     	background-color: rgb(228,76,83);
	    content: "";
	    display: inline-block;
	    height: 1px;
	    position: relative;
	    vertical-align: middle;
    	width: 42%;
	}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" />
<link rel="stylesheet" href="css-admpuskesmas/style-carousel-line.css">
<link rel="stylesheet" href="css-admpuskesmas/mbr-additional.css" type="text/css"> 

	<div class="container">
		<div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center">
				<h2 id="heading-dash" style="margin-top: 20px;">Rekam Medis</h2>
			</div>
		</div>
		<div class="clearfix-45"></div>
        <div class="row">
	    	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
				<div class="row justify-content-center mb-5"> 
					<ul class="nav nav-pills" role="tablist">
						<li class="nav-item rm pb-3">
							<a class="nav-link rm-link active" data-toggle="tab" href="#pasien" role="tab">Pasien</a>
						</li>
						<li class="nav-item rm">
							<a class="nav-link rm-link" data-toggle="tab" href="#anamnesa" role="tab">Anamnesa</a>
						</li>
						<li class="nav-item rm">
							<a class="nav-link rm-link" data-toggle="tab" href="#diagnosa" role="tab">Diagnosa</a>
						</li>
						<li class="nav-item rm">
							<a class="nav-link rm-link" data-toggle="tab" href="#resep" role="tab">Resep</a>
						</li>
						<!-- <li class="nav-item rm">
						<a class="nav-link rm-link" data-toggle="tab" href="#laboratorium" role="tab">Laboratorium</a>
						</li> -->
						<li class="nav-item rm">
							<a class="nav-link rm-link" data-toggle="tab" href="#tindakan" role="tab">Tindakan</a>
						</li>
						<li class="nav-item rm">
							<a class="nav-link rm-link" data-toggle="tab" href="#odontogram" role="tab">Odontogram</a>
						</li>
					</ul>
				</div>
				<div class="row">
					<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
					<!-- Tab panes -->
						<div class="tab-content">
							<div class="tab-pane active" id="pasien" role="tabpanel">
								<div class="row">
									<div class="col-lg-12">
										<div class="group-49">
											<div class="col-lg-12">
												<h5 class="notification">Data Pasien</h5>
											</div>											
											<div class="row"> 
												<div class="col-lg-6 pl-0">  
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">No Antrian</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
                                                            {{ !empty($pasien_antri['queueNumber']) ? $pasien_antri['queueNumber'] : '-' }}
														</div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">No KK</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($pasien_antri['kkNumber']) ? $pasien_antri['kkNumber'] : '-'}}
														</div> 
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">No RM Lama</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($pasien_antri['oldMedicalRecord']) ? $pasien_antri['oldMedicalRecord'] : '-'}}
														</div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">No RM</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($pasien_antri['medicalRecord']) ? $pasien_antri['medicalRecord'] : '-'}}
														</div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">No Asuransi</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">		                      
															{{!empty($pasien_antri['insuranceNumber']) ? $pasien_antri['insuranceNumber'] : '-'}}
														</div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Nama Pasien</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($pasien_antri['patientName']) ? $pasien_antri['patientName'] : '-'}}
														</div>
													</div>
													<div class="form-group row">
														<div class="col-sm-4 label-form-rm no-padding">Tempat Lahir</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($pasien_antri['birthPlace']) ? $pasien_antri['birthPlace'] : '-'}}
														</div>
													</div> 
												</div>

												<div class="col-lg-6">
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Umur</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
                                                            {{ isset($pasien_antri['birthDate']) && $pasien_antri['birthDate'] ? \Carbon\Carbon::parse($pasien_antri['birthDate'])->age : '-' }} Tahun
														</div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Jenis Kelamin</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
                                                            @if(!empty($pasien_antri['gender']))
                                                                @if($pasien_antri['gender'] == 'L')
                                                                    Laki-Laki
                                                                @else
                                                                    Perempuan
                                                                @endif
                                                            @else
                                                                -
                                                            @endif															
                                                        </div>
													</div> 
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Golongan Darah</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($pasien_antri['bloodType']) ? $pasien_antri['bloodType'] : '-'}}
														</div>
													</div> 
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Tanggal Lahir</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
                                                            {{!empty($pasien_antri['birthDate']) ? date('d-m-Y',strtotime($pasien_antri['birthDate'])) : '-' }}
														</div>
													</div>  
													<div class="form-group row">
														<div class="col-sm-4 label-form-rm no-padding">Alamat Pasien</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($pasien_antri['address']) ? $pasien_antri['address'] : '-'}}
														</div>
													</div> 
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="row"> 
									<div class="col-lg-12">
										<div class="group-49">											
											<div class="row">
												<div class="col-sm-6 pl-0">
													<h5 class="notification">Informasi Pendaftaran</h5>
													<!-- <div class="text-informasi">Informasi Pendaftaran</div> -->
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Poli</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end "> 
															{{$poliname=!empty($data_poli['poliName']) ? $data_poli['poliName'] : '-'}}
														</div>
													</div>  
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Kunjungan</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end "> 
															{{!empty($pasien_antri['typeOfVisit']) ? $pasien_antri['typeOfVisit'] : '-'}}
														</div>
													</div>  
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Keadaan/Kelainan Pasien</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($pasien_antri['patientState']) ? $pasien_antri['patientState'] : '-'}}
														</div>
													</div> 
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Status</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($pasien_antri['status']) ? $pasien_antri['status'] : '-'}}
														</div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Rujukan Dari</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end "> 
															{{!empty($pasien_antri['refference']) ? $pasien_antri['refference'] : '-'}}
														</div>
													</div> 
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Nama Perujuk</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($pasien_antri['refferalName']) ? $pasien_antri['refferalName'] : '-'}}
														</div>
													</div>
													<div class="form-group row">
														<div class="col-sm-4 label-form-rm no-padding">Catatan</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($pasien_antri['note']) ? $pasien_antri['note'] : '-'}}
														</div>
													</div> 
												</div>

												<div class="col-sm-6">
													<h5 class="notification">Informasi Penanggung Jawab</h5>
													<!-- <div class="text-informasi">Informasi Penanggung Jawab</div> -->
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">NAMA</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end "> 
															{{!empty($pasien_antri['picName']) ? $pasien_antri['picName'] : '-'}}
														</div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Hubungan</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($pasien_antri['picRelation']) ? $pasien_antri['picRelation'] : '-'}}
														</div>
													</div>
													<div class="form-group row">
														<div class="col-sm-4 label-form-rm no-padding">No Handphone</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($pasien_antri['picPhone']) ? $pasien_antri['picPhone'] : '-'}}
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div><!--div row-->
							            
								<div class="row"> 
									<div class="col-lg-6">
										<div class="group-49">
											<h5 class="notification">Riwayat Pasien</h5>
											<div class="table-resposive">
												<table class="table table-hover tabel-jadwal-kontrol text-center">
													<thead class="thead-tosca">
														<tr>
															<!--  <th scope="col">JENIS RIWAYAT</th>  -->
															<th class="align-middle" scope="col">Nama Riwayat</th> 
															<th class="align-middle" scope="col">Tanggal</th>
														</tr>
													</thead>
													<tbody>
                                                        @if (!empty($riwayat_penyakit))
                                                            @foreach ($riwayat_penyakit as $value1)
                                                                <tr>
                                                                    <td>{{ $value1['disease'] }}</td>
                                                                    <td>{{ \Carbon\Carbon::parse($value1['createdDate'])->format('d-m-Y') }}</td>
                                                                </tr>
                                                            @endforeach
                                                        @else
                                                            <tr>
                                                                <td colspan="10" align="center">Data tidak ditemukan</td>
                                                            </tr>
                                                        @endif
                                                    </tbody>
												</table>
											</div>
										</div>
									</div>
									<div class="col-lg-6">
										<div class="group-49">
											<h5 class="notification">Alergi Pasien</h5>
											<div class="table-resposive">
							            			
												<table class="table table-hover tabel-jadwal-kontrol text-center">
													<thead class="thead-tosca">
														<tr>
															<!--  <th scope="col">JENIS ALERGI</th>  -->
															<th class="align-middle" scope="col">Nama Alergi</th> 
															<th class="align-middle" scope="col">Tanggal</th>
															
														</tr>
													</thead>
													<tbody>
                                                        @if (!empty($riwayat_alergi))
                                                            @foreach ($riwayat_alergi as $value2)
                                                                <tr>
                                                                    <td>{{ $value2['allergy'] }}</td>
                                                                    <td>{{ \Carbon\Carbon::parse($value2['createdDate'])->format('d-m-Y') }}</td>
                                                                </tr>
                                                            @endforeach
                                                        @else
                                                            <tr>
                                                                <td colspan="10" align="center">Data tidak ditemukan</td>
                                                            </tr>
                                                        @endif
                                                    </tbody>												
												</table>
								                    
											</div>
										</div>
									</div>
									<div class="col-lg-12 text-center mt-4"><!-- data-toggle="modal" data-target=".modal-lg-amnanesa" -->
										<a href="/setting_rm" class="btn btn-kembali2 text-center">Kembali</a>
									</div>
								</div>
							</div>
                            
							
                            <div class="tab-pane" id="anamnesa" role="tabpanel">
								<div class="row">
									<div class="col-lg-12">
										<div class="group-49">
											<div class="col-lg-12">
												<h5 class="notification">Data Anamnesa dan Pemeriksaan Pasien</h5>
											</div>
											<div class="row"> 
												<div class="col-lg-6 pl-0">  
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Nama Dokter</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($anamnesa['doctorName']) ? $anamnesa['doctorName'] : '-'}}
														</div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Keluhan Utama</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($anamnesa['mainComplaint']) ? $anamnesa['mainComplaint'] : '-'}}
														</div> 
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Lama Sakit</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															@if(empty($anamnesa['screening']['year']) && empty($anamnesa['screening']['month']) && empty($anamnesa['screening']['day']) && empty($anamnesa['screening']['hour']) && empty($anamnesa['screening']['minute']))
                                                             -
                                                            @elseif(!empty($anamnesa['screening']['year']) && !empty($anamnesa['screening']['month']) && !empty($anamnesa['screening']['day']) && !empty($anamnesa['screening']['hour']) && !empty($anamnesa['screening']['minute']))
                                                                {{ $anamnesa['screening']['minute'] }} Menit
                                                            @elseif(!empty($anamnesa['screening']['year']) && !empty($anamnesa['screening']['month']) && !empty($anamnesa['screening']['day']) && !empty($anamnesa['screening']['hour']))
                                                                {{ $anamnesa['screening']['hour'] }} Jam {{ $anamnesa['screening']['minute'] }} Menit
                                                            @elseif(!empty($anamnesa['screening']['year']) && !empty($anamnesa['screening']['month']) && !empty($anamnesa['screening']['day']))
                                                                {{ $anamnesa['screening']['day'] }} Hari {{ $anamnesa['screening']['hour'] }} Jam {{ $anamnesa['screening']['minute'] }} Menit
                                                            @elseif(!empty($anamnesa['screening']['year']) && !empty($anamnesa['screening']['month']))
                                                                {{ $anamnesa['screening']['month'] }} Bulan {{ $anamnesa['screening']['day'] }} Hari {{ $anamnesa['screening']['hour'] }} Jam {{ $anamnesa['screening']['minute'] }} Menit
                                                            @elseif(!empty($anamnesa['screening']['year']))
                                                                {{ $anamnesa['screening']['year'] }} Tahun {{ $anamnesa['screening']['month'] }} Bulan {{ $anamnesa['screening']['day'] }} Hari {{ $anamnesa['screening']['hour'] }} Jam {{ $anamnesa['screening']['minute'] }} Menit
                                                            @endif
                                                        </div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Tinggi Badan</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
                                                            @if(isset($anamnesa['screening']['height']) && !empty($anamnesa['screening']['height']))
                                                                {{ $anamnesa['screening']['height'] }} cm
                                                            @else
                                                                -
                                                            @endif
														</div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Berat Badan</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
                                                            @if(isset($anamnesa['screening']['weight']) && !empty($anamnesa['screening']['weight']))
                                                                {{ $anamnesa['screening']['weight'] }} kg
                                                            @else
                                                                -
                                                            @endif
														</div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Sistole</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
                                                            @if(isset($anamnesa['screening']['sistole']) && !empty($anamnesa['screening']['sistole']))
                                                                {{ $anamnesa['screening']['sistole'] }} mm
                                                            @else
                                                                -
                                                            @endif  
														</div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Diastole</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
                                                            @if(isset($anamnesa['screening']['diastole']) && !empty($anamnesa['screening']['diastole']))
                                                                {{ $anamnesa['screening']['diastole'] }} Hg
                                                            @else
                                                                -
                                                            @endif
														</div>
													</div> 
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">IMT</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($anamnesa['imt']) ? $anamnesa['imt'] : '-'}}
														</div>
													</div>
													<div class="form-group row">
														<div class="col-sm-4 label-form-rm no-padding">Hasil IMT</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($anamnesa['imtResult']) ? $anamnesa['imtResult'] : '-'}}
														</div>
													</div>  

												</div>
											
												<div class="col-lg-6">
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Tanggal</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($anamnesa['createdDate']) ? date('d-m-Y',strtotime($anamnesa['createdDate'])) : '-'}}
														</div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Nama Perawat/Bidan</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{!empty($anamnesa['nurseName']) ? $anamnesa['nurseName'] : '-'}}
														</div>
													</div> 
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Detak Nadi</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
                                                            @if(isset($anamnesa['screening']['nadi']) && !empty($anamnesa['screening']['nadi']))
                                                                {{ $anamnesa['screening']['nadi'] }} /menit
                                                            @else
                                                                -
                                                            @endif
														</div>
													</div> 

													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Suhu</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
                                                            @if(isset($anamnesa['screening']['temperature']) && !empty($anamnesa['screening']['temperature']))
                                                                {{ $anamnesa['screening']['temperature'] }} °C
                                                            @else
                                                                -
                                                            @endif
														</div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Gula</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
                                                            @if(isset($anamnesa['screening']['bloodSugar']) && !empty($anamnesa['screening']['bloodSugar']))
                                                                {{ $anamnesa['screening']['bloodSugar'] }}
                                                            @else
                                                                -
                                                            @endif
														</div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Kolesterol</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
                                                            @if(isset($anamnesa['screening']['cholesterol']) && !empty($anamnesa['screening']['cholesterol']))
                                                                {{ $anamnesa['screening']['cholesterol'] }}
                                                            @else
                                                                -
                                                            @endif
														</div>
													</div>    
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Asam Urat</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
                                                            @if(isset($anamnesa['screening']['asamurat']) && !empty($anamnesa['screening']['asamurat']))
                                                                {{ $anamnesa['screening']['asamurat'] }}
                                                            @else
                                                                -
                                                            @endif
														</div>
													</div> 
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Trigiliserida</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
                                                            @if(isset($anamnesa['screening']['trigiliserida']) && !empty($anamnesa['screening']['trigiliserida']))
                                                                {{ $anamnesa['screening']['trigiliserida'] }}
                                                            @else
                                                                -
                                                            @endif
														</div>
													</div> 
													<div class="form-group row">
														<div class="col-sm-4 label-form-rm no-padding">Catatan Anamnesa</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
                                                            @if(isset($anamnesa['screening']['note']) && !empty($anamnesa['screening']['note']))
                                                                {{ $anamnesa['screening']['note'] }}
                                                            @else
                                                                -
                                                            @endif
														</div>
													</div> 
												</div>
											</div>
										</div>
									</div>
								</div>
							            
								<div class="row"> 
									<div class="col-lg-6">
										<div class="group-49">
											<h5 class="notification">Pemeriksaan Fisik</h5>
											<div class="table-resposive">
												<table class="table table-hover tabel-jadwal-kontrol text-center">
													<thead class="thead-tosca">
														<tr>
															<th class="align-middle" scope="col">Bagian Tubuh</th> 
															<th class="align-middle" scope="col">Keterangan</th> 
														</tr>
													</thead>
													<tbody>
                                                        @if(!empty($anamnesa_anatomy))
                                                            @foreach($anamnesa_anatomy as $value)
                                                                <tr>
                                                                    <th scope="row">{{ $value['bodyPart'] }}</th>
                                                                    <td>{{ $value['note'] }}</td>
                                                                </tr>
                                                            @endforeach
                                                        @else
                                                            <tr><td colspan="2" align="center">Data tidak ditemukan</td></tr>
                                                        @endif
                                                    </tbody>
												</table>
											</div>
										</div>
									</div>

									<div class="col-lg-6">
										<div class="group-49">
											<h5 class="notification">Keadaan Fisik</h5>
											<div class="table-resposive">
												
												<table class="table table-hover tabel-jadwal-kontrol text-center">
													<thead class="thead-tosca">
														<tr>
															<th class="align-middle" scope="col">Jenis Pemeriksaan</th> 
														</tr>
													</thead>
													<tbody>
														@if(!empty($anamnesa['physicalState']) && $anamnesa['physicalState'] != '-' && $anamnesa['physicalState'] != '[]')
															@foreach(json_decode($anamnesa['physicalState']) as $value)
																<tr>
																	<td>{{ $value }}</td>
																</tr>
															@endforeach
														@else
															<tr><td colspan="1" align="center">Data tidak ditemukan</td></tr>
														@endif
													</tbody>
												</table>
											</div>
										</div>
									</div>
									<div class="col-lg-12 text-center mt-4">
										<a href="/setting_rm" class="btn btn-kembali2 text-center">Kembali</a>
									</div>
								</div>
							</div>

							<div class="tab-pane" id="diagnosa" role="tabpanel">
								<div class="row"> 
									<div class="col-sm-12 ">
										<div class="group-49">
											<h5 class="notification">Diagnosa</h5>
											<div class="table-responsive">
												<table class="table table-hover tabel-jadwal-kontrol" id="tabel_tindakan">
													<thead class="thead-tosca">
														<tr>
															<th class="align-middle" scope="col">Tanggal</th>
															<th class="align-middle" scope="col">Dokter / Tenaga Medis </th>
															<th class="align-middle" scope="col">Perawat</th>
															<th class="align-middle" scope="col">(ICD-X) Diagnosa</th>
															<th class="align-middle" scope="col">Kasus Diagnosa</th>
															<th class="align-middle" scope="col">Jenis Diagnosa</th>
															<th class="align-middle" scope="col">Warna</th>
															
														</tr>
													</thead>
													<tbody>
                                                        @if(!empty($diagnosis))
                                                            @foreach ($diagnosis as $value)
                                                                <tr>
                                                                    <td>{{ \Carbon\Carbon::parse($value['createdDate'])->format('d-m-Y') }}</td>
                                                                    <td>{{ $value['doctorName'] }}</td>
                                                                    <td>{{ $value['nurseName'] }}</td>
                                                                    <td>({{ $value['icdX'] }}) {{ $value['diagnosis'] }}</td>
                                                                    <td>{{ $value['cases'] }}</td>
                                                                    <td>{{ $value['type'] }}</td>
                                                                    <td><span class="badge badge-primary" style="background-color:red">{{ $value['type'] }}</span></td>
                                                                </tr>
                                                            @endforeach
                                                        @else
                                                            <tr><td colspan="12" align="center">Data tidak ditemukan</td></tr>
                                                        @endif
													</tbody>
												</table>
											</div>
										</div>
									</div>							
								</div><!--div row-->							            
					            		
								<div class="row mt-5"> 
									
									<div class="col-lg-12 text-center mt-4"><!-- data-toggle="modal" data-target=".modal-lg-amnanesa" -->
										<a href="/setting_rm" class="btn btn-kembali2 text-center">Kembali</a>
									</div>
								</div><!--end row-->
							</div>

							<div class="tab-pane" id="resep" role="tabpanel">
								<div class="group-49">
									<div class="row mb-3">
										<div class="col-lg-12">
											<div class="col-lg-12">
												<h5 class="notification">Resep</h5>
											</div>
											<div class="row"> 
												<div class="col-lg-6">
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Tanggal</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{ !empty($resep['createdDate']) ? \Carbon\Carbon::parse($resep['createdDate'])->format('d-m-Y') : '-' }}
														</div>
													</div>  
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">No Resep</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{ !empty($resep['recipeNumber']) ? $resep['recipeNumber'] : '-' }}
														</div>
													</div>
													<div class="form-group row">
														<div class="col-sm-4 label-form-rm no-padding">No RM</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{ !empty($resep['patientId']) ? $resep['patientId'] : '-' }}
														</div> 
													</div>													
												</div><!--end col-lg-6-->

												<div class="col-lg-6">
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Dokter</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{ !empty($resep['medicalOfficer1']) ? $resep['medicalOfficer1'] : '-' }}
														</div>
													</div>
													<div class="form-group row mb-2">
														<div class="col-sm-4 label-form-rm no-padding">Ruang Tujuan</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{ !empty($resep['destinationRoom']) ? $resep['destinationRoom'] : '-' }}
														</div>
													</div>
													<div class="form-group row">
														<div class="col-sm-4 label-form-rm no-padding">Alergi</div>
														<div class="col-sm-8 value-antrian no-padding justify-content-end ">
															{{ !empty($alergi_obat) ? $alergi_obat : '-' }}
														</div>
													</div>
													
												</div><!--end col-lg-6-->
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-sm-12 ">										       
											<div class="table-responsive">
												<table class="table table-hover tabel-jadwal-kontrol text-center" id="tabel_resep">
													<thead class="thead-tosca">
														<tr>
															<th class="align-middle" scope="col">Racikan</th>
															<th class="align-middle" scope="col">QTY</th>
															<th class="align-middle" scope="col">Nama Obat</th>
															<th class="align-middle" scope="col">Jumlah Obat</th>
															<th class="align-middle" scope="col">Signa</th>
															<th class="align-middle" scope="col">Aturan Pakar</th>
															<th class="align-middle" scope="col">Keterangan</th>
															
														</tr>
													</thead>
													<tbody>
														@if(!empty($resep['detail']))
															@foreach($resep['detail'] as $value)
																<tr>
																	<td>{{ $value['mixture'] }}</td>
																	<td>{{ $value['qty'] }}</td>
																	<td>{{ $value['medicineName'] }}</td>
																	<td>{{ $value['requestQty'] }}</td>
																	<td>{{ $value['signa'] }}</td>
																	<td>{{ $value['howToUse'] }}</td>
																	<td>{{ $value['note'] }}</td>
																</tr>
															@endforeach
														@else
															<tr><td colspan="8" align="center">Data tidak ditemukan</td></tr>
														@endif
													</tbody>
												</table>
											</div>
										</div>
									</div><!--div row-->
								</div>
								<div class="row"> 
										
									<div class="col-lg-12 text-center mt-4"><!-- data-toggle="modal" data-target=".modal-lg-amnanesa" -->
										<a href="/setting_rm" class="btn btn-kembali2 text-center">Kembali</a>
									</div>
								</div><!--end row-->
							</div>
								  
							<div class="tab-pane" id="tindakan" role="tabpanel">
								<div class="row">
									<div class="col-sm-12 ">
										<div class="group-49">
											<h5 class="notification">Tindakan</h5>
										       
											<div class="table-responsive">
												<table class="table table-hover tabel-jadwal-kontrol text-center" id="tabel_tindakan">
													<thead class="thead-tosca">
														<tr>
															<th scope="col">Tanggal</th>
															<th scope="col">Dokter</th>
															<th scope="col">Perawat/Bidan</th>
															<th scope="col">Tindakan</th>
															<th scope="col">Lama Tindakan</th>
															<th scope="col">Tgl Rencana</th>
															<th scope="col">Hasil</th>
															<th scope="col">Qty</th>
															<th scope="col">Keterangan</th>
														</tr>
													</thead>
													<tbody>
														@if(!empty($tindakan))
															@foreach($tindakan as $value)
																<tr>
																	<td>{{ $value['createdDate'] }}</td>
																	<td>{{ $value['doctorName'] }}</td>
																	<td>{{ $value['nurseName'] }}</td>
																	<td>{{ $value['actionName'] }}</td>
																	<td>{{ $value['actionDuration'] }}</td>
																	<td>{{ $value['actionDate'] }}</td>
																	<td>{{ $value['result'] }}</td>
																	<td>{{ $value['qty'] }}</td>
																	<td>{{ $value['note'] }}</td>
																</tr>
															@endforeach
														@else
															<tr><td colspan="9" align="center">Data tidak ditemukan</td></tr>
														@endif
													</tbody>
												</table>
											</div>
										</div>
									</div>
							
								</div><!--div row-->
							            
								<div class="row"> 
									
									<div class="col-lg-12 text-center mt-4"><!-- data-toggle="modal" data-target=".modal-lg-amnanesa" -->
										<a href="/setting_rm" class="btn btn-kembali2 text-center">Kembali</a>
										<button class="btn btn-ctk-rm ml-3" id="btn-export" onclick="show_print_rm_all()">Cetak Rekam Medis</button>
										@if(!empty($tindakan))
											<button onclick="show_print_rm_tindakan()"  id="printrm" class="btn btn-purple text-white text-center" type="button"><i title="PRINT" class="fa fa-print"></i> Cetak Data Tindakan</button>
										@endif
									</div>
								</div><!--end row-->
							</div>

							<div class="tab-pane" id="odontogram" role="tabpanel">
								<div class="group-49">
									<div class="col-lg-12">
										<h5 class="notification">Odontogram</h5>
									</div>
									<div class="col-12 mb-4 no-padding">
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center" style="border-top: 1px solid;">
														11 [51]
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" style="border-top: 1px solid;">
														<span id="info-odontogram11">SOU</span> <span>[</span><span id="info-odontogram51">SOU</span><span>]</span>
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" style="border-top: 1px solid;">
														<span>[</span><span id="info-odontogram61">SOU</span><span>]</span> <span id="info-odontogram21">SOU</span>
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center" style="border-top: 1px solid;">
														[61] 21
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														12 [52]
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span id="info-odontogram12">SOU</span> <span>[</span><span id="info-odontogram52">SOU</span><span>]</span>
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span>[</span><span id="info-odontogram62">SOU</span><span>]</span> <span id="info-odontogram22">SOU</span>
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														[62] 22
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														13 [53]
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span id="info-odontogram13">SOU</span> <span>[</span><span id="info-odontogram53">SOU</span><span>]</span>
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span>[</span><span id="info-odontogram63">SOU</span><span>]</span> <span id="info-odontogram23">SOU</span>
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														[63] 23
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														14 [54]
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span id="info-odontogram14">SOU</span> <span>[</span><span id="info-odontogram54">SOU</span><span>]</span>
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span>[</span><span id="info-odontogram64">SOU</span><span>]</span> <span id="info-odontogram24">SOU</span>
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														[64] 24
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														15 [55]
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span id="info-odontogram15">SOU</span> <span>[</span><span id="info-odontogram55">SOU</span><span>]</span>
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span>[</span><span id="info-odontogram65">SOU</span><span>]</span> <span id="info-odontogram25">SOU</span>
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														[65] 25
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														16
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" id="info-odontogram16">
														SOU
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" id="info-odontogram26">
														SOU
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														26
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														17
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" id="info-odontogram17">
														SOU
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" id="info-odontogram27">
														SOU
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														27
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center" style="border-bottom: 1px solid;">
														18
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" id="info-odontogram18" style="border-bottom: 1px solid;">
														SOU
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" id="info-odontogram28" style="border-bottom: 1px solid;">
														SOU
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center" style="border-bottom: 1px solid;">
														28
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="group-49">
									<div class="row">
												  
										<div class=" col-6 vl" style="border-right: 2px solid black; height: 100%;">
											<div class="row">
												<div class="col-12 no-padding text-right">
													@for ($i = 18; $i >= 14; $i--)
														<div class="odontogram">
															<div class="kotak-odontogram2" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>
															<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>

															<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
															<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
															<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
															<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
															<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
															<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
															<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
															<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
															<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
														</div>
													@endfor


													@for ($i = 13; $i >= 11; $i--)
														<div class="odontogram">
															<!-- <div style="overflow-y: auto; height: 50px;" class="info-odontogram" id="info-odontogram{{ $i }}">&nbsp;</div> -->
															<div class="kotak-odontogram" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>

															<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>

															<!-- <div class="info-odontogram" id="info-odontogram{{ $i }}">&nbsp;</div> -->
															<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
															<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
															<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
															<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
															<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
															<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
															<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
															<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
															<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
														</div>
													@endfor
												</div>																
											</div>
											<div class="row">
												<div class="col-lg-12 text-right no-padding">
												@for ($i = 55; $i >= 54; $i--)
													<div class="odontogram">
														<div class="kotak-odontogram2" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>
														<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>

														<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
														<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
														<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
														<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
														<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
														<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
														<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
														<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
														<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
													</div>
												@endfor

												@for ($i = 53; $i >= 51; $i--)
													<div class="odontogram">
														<div class="kotak-odontogram" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>

														<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>
														
														{{-- <div style="overflow-y: auto; height: 50px;" class="info-odontogram" id="info-odontogram{{ $i }}">&nbsp;</div> --}}
														{{-- <div class="info-odontogram" id="info-odontogram{{ $i }}">&nbsp;</div> --}}
														<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
														<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
														<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
														<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
														<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
														<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
														<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
														<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
														<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
													</div>
												@endfor

												</div>
											</div>
											<div class="row">
												<div class="col-12 no-padding">
													<hr class="odo-hr">
												</div>
											</div>
											<div class="row">
												<div class="col-12 text-right no-padding">
												@for ($i = 85; $i >= 84; $i--)
													<div class="odontogram">
														<div class="kotak-odontogram2" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>

														<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>
														<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
														<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
														<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
														<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
														<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
														<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
														<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
														<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
														<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
													</div>
												@endfor

												@for ($i = 83; $i >= 81; $i--)
													<div class="odontogram">
														{{-- <div style="overflow-y: auto; height: 50px;" class="info-odontogram" id="info-odontogram{{ $i }}">&nbsp;</div> --}}
														<div class="kotak-odontogram" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>

														<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>

														{{-- <div class="info-odontogram" id="info-odontogram{{ $i }}">&nbsp;</div> --}}
														<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
														<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
														<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
														<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
														<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
														<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
														<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
														<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
														<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
													</div>
												@endfor

												</div>
											</div>
											<div class="row">
												<div class="col-lg-12 text-right no-padding">
												@for ($i = 48; $i >= 44; $i--)
													<div class="odontogram">
														<div class="kotak-odontogram2" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>

														<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>
														{{-- <div style="overflow-y: auto; height: 50px;" class="info-odontogram" id="info-odontogram{{ $i }}">&nbsp;</div> --}}
														{{-- <div class="info-odontogram" id="info-odontogram{{ $i }}">&nbsp;</div> --}}
														<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
														<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
														<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
														<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
														<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
														<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
														<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
														<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
														<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
													</div>
												@endfor

												@for ($i = 43; $i >= 41; $i--)
													<div class="odontogram">
														<div class="kotak-odontogram" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>

														<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>
														<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
														<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
														<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
														<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
														<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
														<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
														<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
														<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
														<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
													</div>
												@endfor

													
													

												</div>
											</div>
											<!--row-odontogram-->
										</div>
										<div class="col-6">
											<div class="row">
												<div class="col-12 no-padding">
													@for ($i = 21; $i <= 23; $i++)
														<div class="odontogram">
															<div class="kotak-odontogram" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>

															<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>

															<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
															<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
															<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
															<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
															<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
															<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
															<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
															<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
															<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
														</div>
													@endfor

													@for ($i = 24; $i <= 28; $i++)
														<div class="odontogram">
															{{-- <div style="overflow-y: auto; height: 50px;" class="info-odontogram" id="info-odontogram{{ $i }}">&nbsp;</div> --}}
															<div class="kotak-odontogram2" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>

															<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>

															{{-- <div class="info-odontogram" id="info-odontogram{{ $i }}">&nbsp;</div> --}}
															<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
															<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
															<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
															<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
															<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
															<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
															<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
															<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
															<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
														</div>
													@endfor

												</div>
											</div>
											<div class="row">
												<div class="col-12  no-padding">

													@for ($i = 61; $i <= 63; $i++)
														<div class="odontogram">
															<div class="kotak-odontogram" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>

															<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>
															<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
															<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
															<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
															<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
															<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
															<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
															<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
															<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
															<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
														</div>
													@endfor

													@for ($i = 64; $i <= 65; $i++)
														<div class="odontogram">
															<div class="kotak-odontogram2" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>

															<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>
															<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
															<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
															<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
															<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
															<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
															<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
															<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
															<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
															<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
														</div>
													@endfor

												</div>
											</div>
											<div class="row">
												<div class="col-12 no-padding">
													<hr class="odo-hr">
												</div>
											</div>
													
											<div class="row">
												<div class="col-12 no-padding">
													@for ($i = 71; $i <= 73; $i++)
														<div class="odontogram">
															<div class="kotak-odontogram" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>

															<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>
															<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
															<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
															<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
															<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
															<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
															<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
															<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
															<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
															<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
														</div>
													@endfor

													@for ($i = 74; $i <= 75; $i++)
														<div class="odontogram">
															{{-- <div style="overflow-y: auto; height: 50px;" class="info-odontogram" id="info-odontogram{{ $i }}">&nbsp;</div> --}}
															<div class="kotak-odontogram2" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>

															<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>

															{{-- <div class="info-odontogram" id="info-odontogram{{ $i }}">&nbsp;</div> --}}
															<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
															<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
															<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
															<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
															<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
															<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
															<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
															<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
															<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
														</div>
													@endfor

												</div>
											</div>
											<div class="row">
												<div class="col-12 no-padding">
													@for ($i = 31; $i <= 33; $i++)
														<div class="odontogram">
															<div class="kotak-odontogram" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>

															<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>
															{{-- <div style="overflow-y: auto; height: 50px;" class="info-odontogram" id="info-odontogram{{ $i }}">&nbsp;</div> --}}
															{{-- <div class="info-odontogram" id="info-odontogram{{ $i }}">&nbsp;</div> --}}
															<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
															<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
															<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
															<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
															<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
															<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
															<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
															<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
															<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
														</div>
													@endfor

													@for ($i = 34; $i <= 38; $i++)
														<div class="odontogram">
															<div class="kotak-odontogram2" id="kotak-odontogram{{ $i }}" style="position:relative;"></div>

															<div class="desc-odontogram" id="desc-odontogram{{ $i }}">{{ $i }}</div>
															<input type="hidden" name="iddetail[]" id="info_value_iddetail_{{ $i }}" value="0">
															<input type="hidden" name="kumpulan[]" id="info_value_kumpulan_{{ $i }}">
															<input type="hidden" name="id[]" id="info_value_id_{{ $i }}" value="{{ $i }}">
															<input type="hidden" name="teethCondition[]" id="info_value_teethCondition_{{ $i }}">
															<input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_{{ $i }}">
															<input type="hidden" name="protesa[]" id="info_value_protesa_{{ $i }}">
															<input type="hidden" name="restorasi[]" id="info_value_restoration_{{ $i }}">
															<input type="hidden" name="otherCondition[]" id="info_value_otherCondition_{{ $i }}">
															<input type="hidden" name="caries[]" id="info_value_caries_{{ $i }}">
														</div>
													@endfor

												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="col-12 mt-4 no-padding">
									<div class="group-49">
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center" style="border-top: 1px solid;">
														48
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" id="info-odontogram48" style="border-top: 1px solid;">
														SOU
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" id="info-odontogram38" style="border-top: 1px solid;">
														SOU
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center" style="border-top: 1px solid;">
														38
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														47
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" id="info-odontogram47">
														SOU
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" id="info-odontogram37">
														SOU
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														37
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														46
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" id="info-odontogram46">
														SOU
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" id="info-odontogram36">
														SOU
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														36
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														45 [85]
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span id="info-odontogram45">SOU</span> <span>[</span><span id="info-odontogram85">SOU</span><span>]</span>
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span>[</span><span id="info-odontogram75">SOU</span><span>]</span> <span id="info-odontogram35">SOU</span>
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														[75] 35
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														44 [84]
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span id="info-odontogram44">SOU</span> <span>[</span><span id="info-odontogram84">SOU</span><span>]</span>
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span>[</span><span id="info-odontogram74">SOU</span><span>]</span> <span id="info-odontogram34">SOU</span>
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														[74] 34
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														43 [83]
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span id="info-odontogram43">SOU</span> <span>[</span><span id="info-odontogram83">SOU</span><span>]</span>
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span>[</span><span id="info-odontogram73">SOU</span><span>]</span> <span id="info-odontogram33">SOU</span>
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														[73] 33
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														42 [82]
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span id="info-odontogram42">SOU</span> <span>[</span><span id="info-odontogram82">SOU</span><span>]</span>
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram">
														<span>[</span><span id="info-odontogram72">SOU</span><span>]</span> <span id="info-odontogram32">SOU</span>
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center">
														[72] 32
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-6">
												<div class="row">
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center" style="border-bottom: 1px solid;">
														41 [81]
													</div>
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" style="border-bottom: 1px solid;">
														<span id="info-odontogram41">SOU</span> <span>[</span><span id="info-odontogram81">SOU</span><span>]</span>
													</div>
												</div>
											</div>
											<div class="col-6">
												<div class="row">
													<div class="col-lg-9 col-md-8 col-sm-8 table-odontogram" style="border-bottom: 1px solid;">
														<span>[</span><span id="info-odontogram71">SOU</span><span>]</span> <span id="info-odontogram31">SOU</span>
													</div>
													<div class="col-lg-3 col-md-4 col-sm-4 table-odontogram text-center" style="border-bottom: 1px solid;">
														[71] 31
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-lg-12 text-center mt-4" style="margin-top : 30px;"><!-- data-toggle="modal" data-target=".modal-lg-amnanesa" -->
									<a href="/setting_rm" class="btn btn-kembali2 text-center">Kembali</a>
								</div>
							</div>
						</div>
					</div>
				</div><!--end row-->
			</div><!--end col-->
	    </div><!--end row-->

	</div><!--end rectangle-11-->
	 

<script src="assets/css-admpuskesmas/mbr-clients-slider.js"></script>

<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>  
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script type="text/javascript">
 var id_screening="$id_screening";
 var id_anamnesa="$id_anamnesa";
 var id_poliqueue="$idpoliqueue";
 var id_rm="$idrm";
 // alert(id_screening+' '+id_anamnesa);

 $(document).ready(function(){
		url = "dokter/hasil_pemeriksaan/odontogram_amnanesa/" + id_anamnesa; //by amnanesa
		
		$.get(url, function(data, status) {
			// console.log("ini datanya === "+data);
			// console.log("TEST ");
			var result = JSON.parse(data);
			// console.log("result" + data);
			if (result.length != 0) {
				detail = result.detail;
				$('.info-odontogram').html('&nbsp;');
				$(".odontogram").find("strong").contents().unwrap();
				if (detail.length > 0) {
					// console.log("ini detailnya === "+detail.length);
					$("[name=kumpulan]").val('');
					$("[name=teethCondition]").val('');
					$("[name=restorationMaterial]").val('');
					$("[name=protesa]").val('');
					$("[name=restorasi]").val('');
					$("[name=otherCondition]").val('');
					$("[name=caries]").val('');

					for (l = 0; l < detail.length; l++) {
						$('#info_value_iddetail_' + detail[l].teethNumber).val(detail[l].id);
						info_odon = [];
						if (detail[l].teethCondition) {
							info_odon.push(detail[l].teethCondition);
							$('#info_value_teethCondition_' + detail[l].teethNumber).val(detail[l].teethCondition);
						}
						if (detail[l].restorationMaterial) {
							info_odon.push(detail[l].restorationMaterial);
							$('#info_value_restorationMaterial_' + detail[l].teethNumber).val(detail[l].restorationMaterial);
						}
						if (detail[l].profase) {
							info_odon.push(detail[l].profase);
							$('#info_value_profase_' + detail[l].teethNumber).val(detail[l].profase);
						}
						if (detail[l].restoration) {
							info_odon.push(detail[l].restoration);
							$('#info_value_restoration_' + detail[l].teethNumber).val(detail[l].restoration);
						}
						if (detail[l].otherCondition) {
							info_odon.push(detail[l].otherCondition);
							$('#info_value_otherCondition_' + detail[l].teethNumber).val(detail[l].otherCondition);
						}
						// console.log(detail[l].caries);
						if (detail[l].caries) {
							info_odon.push(detail[l].caries);
							$('#info_value_caries_' + detail[l].teethNumber).val(detail[l].caries);
						}

						info_odon = info_odon.join(",");
						//alert(detail[l].teethNumber);
						// console.log("test =="+info_odon);
						// console.log(detail[l].teethNumber);
						$('#info_value_kumpulan_' + detail[l].teethNumber).val(info_odon);
						$("#desc-odontogram" + detail[l].teethNumber).html('<strong>' + detail[l].teethNumber + '</strong>');
						// $("#info-odontogram" + detail[l].teethNumber).html(info_odon);

						//Show Odontogram Icons
						no_gigi = detail[l].teethNumber;
						info_value = $('#info_value_kumpulan_' + no_gigi).val();
						
						// text_kode_arr = ["Palatal", "Lingual", "Mesial", "Buccal", "Labiel", "Distal", "Oclusal", "AMF", "COF", "FIS", "GIF", "NVT", "RCT", "CAR", "CFR", "FMC", "POC", "RRX", "MIS", "RCT-FMC","IPX-POC", "POC-RCT", "MEB", "POB", "PON"];
						text_kode_arr = [];

						arr_data = info_value.split(",");
						// if (info_value != '') { //info_value_teethCondition_
						arr_info_text = info_value.split(",");
						arr_info = info_value.split(",");

						arr_info_value = [];
						arr_info_num = [];
						arr_info_text_value = [];
						for(i = 0; i <= arr_info.length-1; i++){
							// console.log(arr_info);
							arr_info_split = arr_info[i].split("_");
							arr_info_value.push(arr_info_split[0]);
							arr_info_num.push(arr_info_split[1]);
						}
						for(i = 0; i <= arr_info_text.length-1; i++){
							// console.log(arr_info);
							arr_info_split = arr_info_text[i].split("_");
							arr_info_text_value.push(arr_info_split[0]); 
						}

							// console.log(arr_info);
							// var label_info = arr_info.includes(kode);
						arr_info2 = [];
						
						
						if(arr_info_value.includes("AMF") && arr_info_value.includes("Buccal") || arr_info_value.includes("AMF") && arr_info_value.includes("Labiel")){ //AMF
							if(arr_info_num[arr_info_value.indexOf("AMF")] == arr_info_num[arr_info_value.indexOf("Buccal")] || arr_info_num[arr_info_value.indexOf("AMF")] == arr_info_num[arr_info_value.indexOf("Labiel")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF-atas")[0]){
										document.getElementById("AMF-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF-atas' id='AMF-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF2-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF2-atas")[0]){
										document.getElementById("AMF2-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF2-atas' id='AMF2-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF-bawah")[0]){
										document.getElementById("AMF-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF-bawah' id='AMF-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF2-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF2-bawah")[0]){
										document.getElementById("AMF2-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF2-bawah' id='AMF2-bawah" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("AMF") && arr_info_value.includes("Mesial")){
							if(arr_info_num[arr_info_value.indexOf("AMF")] == arr_info_num[arr_info_value.indexOf("Mesial")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 81 && no_gigi <= 83){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF-kanan")[0]){
										document.getElementById("AMF-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF-kanan' id='AMF-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF2-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF2-kanan")[0]){
										document.getElementById("AMF2-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF2-kanan' id='AMF2-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF-kiri")[0]){
										document.getElementById("AMF-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF-kiri' id='AMF-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF2-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF2-kiri")[0]){
										document.getElementById("AMF2-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF2-kiri' id='AMF2-kiri" + no_gigi + "'></div>";
								}
							}
						} 
						if(arr_info_value.includes("AMF") && arr_info_value.includes("Palatal") || arr_info_value.includes("AMF") && arr_info_value.includes("Lingual")){
							if(arr_info_num[arr_info_value.indexOf("AMF")] == arr_info_num[arr_info_value.indexOf("Palatal")] || arr_info_num[arr_info_value.indexOf("AMF")] == arr_info_num[arr_info_value.indexOf("Lingual")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF-bawah")[0]){
										document.getElementById("AMF-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF-bawah' id='AMF-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF2-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF2-bawah")[0]){
										document.getElementById("AMF2-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF2-bawah' id='AMF2-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF-atas")[0]){
										document.getElementById("AMF-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF-atas' id='AMF-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF2-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF2-atas")[0]){
										document.getElementById("AMF2-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF2-atas' id='AMF2-atas" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("AMF") && arr_info_value.includes("Distal")){
							if(arr_info_num[arr_info_value.indexOf("AMF")] == arr_info_num[arr_info_value.indexOf("Distal")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 81 && no_gigi <= 83){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF-kiri")[0]){
										document.getElementById("AMF-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF-kiri' id='AMF-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF2-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF2-kiri")[0]){
										document.getElementById("AMF2-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF2-kiri' id='AMF2-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF-kanan")[0]){
										document.getElementById("AMF-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF-kanan' id='AMF-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF2-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF2-kanan")[0]){
										document.getElementById("AMF2-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF2-kanan' id='AMF2-kanan" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("AMF") && arr_info_value.includes("Oclusal")){
							if(arr_info_num[arr_info_value.indexOf("AMF")] == arr_info_num[arr_info_value.indexOf("Oclusal")]){
								if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="AMF2-tengah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("AMF2-tengah")[0]){
										document.getElementById("AMF2-tengah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='AMF2-tengah' id='AMF2-tengah" + no_gigi + "'></div>";
								}
							}
						}

						if(arr_info_value.includes("COF") && arr_info_value.includes("Buccal") || arr_info_value.includes("COF") && arr_info_value.includes("Labiel")){ //COF
							if(arr_info_num[arr_info_value.indexOf("COF")] == arr_info_num[arr_info_value.indexOf("Buccal")] || arr_info_num[arr_info_value.indexOf("COF")] == arr_info_num[arr_info_value.indexOf("Labiel")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF-atas")[0]){
										document.getElementById("COF-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF-atas' id='COF-atas" + no_gigi + "'></div>";             
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF2-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF2-atas")[0]){
										document.getElementById("COF2-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF2-atas' id='COF2-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF-bawah")[0]){
										document.getElementById("COF-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF-bawah' id='COF-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF2-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF2-bawah")[0]){
										document.getElementById("COF2-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF2-bawah' id='COF2-bawah" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("COF") && arr_info_value.includes("Mesial")){
							if(arr_info_num[arr_info_value.indexOf("COF")] == arr_info_num[arr_info_value.indexOf("Mesial")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 81 && no_gigi <= 83){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF-kanan")[0]){
										document.getElementById("COF-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF-kanan' id='COF-kanan" + no_gigi + "'></div>";
									
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF2-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF2-kanan")[0]){
										document.getElementById("COF2-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF2-kanan' id='COF2-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF-kiri")[0]){
										document.getElementById("COF-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF-kiri' id='COF-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF2-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF2-kiri")[0]){
										document.getElementById("COF2-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF2-kiri' id='COF2-kiri" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("COF") && arr_info_value.includes("Palatal") || arr_info_value.includes("COF") && arr_info_value.includes("Lingual")){
							if(arr_info_num[arr_info_value.indexOf("COF")] == arr_info_num[arr_info_value.indexOf("Palatal")] || arr_info_num[arr_info_value.indexOf("COF")] == arr_info_num[arr_info_value.indexOf("Lingual")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF-bawah")[0]){
										document.getElementById("COF-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF-bawah' id='COF-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF2-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF2-bawah")[0]){
										document.getElementById("COF2-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF2-bawah' id='COF2-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF-atas")[0]){
										document.getElementById("COF-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF-atas' id='COF-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF2-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF2-atas")[0]){
										document.getElementById("COF2-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF2-atas' id='COF2-atas" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("COF") && arr_info_value.includes("Distal")){
							if(arr_info_num[arr_info_value.indexOf("COF")] == arr_info_num[arr_info_value.indexOf("Distal")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 81 && no_gigi <= 83){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF-kiri")[0]){
										document.getElementById("COF-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF-kiri' id='COF-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF2-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF2-kiri")[0]){
										document.getElementById("COF2-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF2-kiri' id='COF2-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF-kanan")[0]){
										document.getElementById("COF-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF-kanan' id='COF-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF2-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF2-kanan")[0]){
										document.getElementById("COF2-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF2-kanan' id='COF2-kanan" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("COF") && arr_info_value.includes("Oclusal")){
							if(arr_info_num[arr_info_value.indexOf("COF")] == arr_info_num[arr_info_value.indexOf("Oclusal")]){
								if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="COF2-tengah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("COF2-tengah")[0]){
										document.getElementById("COF2-tengah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='COF2-tengah' id='COF2-tengah" + no_gigi + "'></div>";
								}
							}
						}

						if(arr_info_value.includes("FIS") && arr_info_value.includes("Buccal") || arr_info_value.includes("FIS") && arr_info_value.includes("Labiel")){ //FIS
							if(arr_info_num[arr_info_value.indexOf("FIS")] == arr_info_num[arr_info_value.indexOf("Buccal")] || arr_info_num[arr_info_value.indexOf("FIS")] == arr_info_num[arr_info_value.indexOf("Labiel")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS-atas")[0]){
										document.getElementById("FIS-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS-atas' id='FIS-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS2-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS2-atas")[0]){
										document.getElementById("FIS2-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS2-atas' id='FIS2-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS-bawah")[0]){
										document.getElementById("FIS-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS-bawah' id='FIS-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS2-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS2-bawah")[0]){
										document.getElementById("FIS2-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS2-bawah' id='FIS2-bawah" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("FIS") && arr_info_value.includes("Mesial")){
							if(arr_info_num[arr_info_value.indexOf("FIS")] == arr_info_num[arr_info_value.indexOf("Mesial")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 81 && no_gigi <= 83){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS-kanan")[0]){
										document.getElementById("FIS-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS-kanan' id='FIS-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS2-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS2-kanan")[0]){
										document.getElementById("FIS2-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS2-kanan' id='FIS2-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS-kiri")[0]){
										document.getElementById("FIS-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS-kiri' id='FIS-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS2-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS2-kiri")[0]){
										document.getElementById("FIS2-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS2-kiri' id='FIS2-kiri" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("FIS") && arr_info_value.includes("Palatal") || arr_info_value.includes("FIS") && arr_info_value.includes("Lingual")){
							if(arr_info_num[arr_info_value.indexOf("FIS")] == arr_info_num[arr_info_value.indexOf("Palatal")] || arr_info_num[arr_info_value.indexOf("FIS")] == arr_info_num[arr_info_value.indexOf("Lingual")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS-bawah")[0]){
										document.getElementById("FIS-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS-bawah' id='FIS-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS2-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS2-bawah")[0]){
										document.getElementById("FIS2-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS2-bawah' id='FIS2-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS-atas")[0]){
										document.getElementById("FIS-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS-atas' id='FIS-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS2-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS2-atas")[0]){
										document.getElementById("FIS2-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS2-atas' id='FIS2-atas" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("FIS") && arr_info_value.includes("Distal")){
							if(arr_info_num[arr_info_value.indexOf("FIS")] == arr_info_num[arr_info_value.indexOf("Distal")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 81 && no_gigi <= 83){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS-kiri")[0]){
										document.getElementById("FIS-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS-kiri' id='FIS-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS2-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS2-kiri")[0]){
										document.getElementById("FIS2-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS2-kiri' id='FIS2-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS-kanan")[0]){
										document.getElementById("FIS-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS-kanan' id='FIS-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS2-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS2-kanan")[0]){
										document.getElementById("FIS2-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS2-kanan' id='FIS2-kanan" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("FIS") && arr_info_value.includes("Oclusal")){
							if(arr_info_num[arr_info_value.indexOf("FIS")] == arr_info_num[arr_info_value.indexOf("Oclusal")]){
								if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="FIS2-tengah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("FIS2-tengah")[0]){
										document.getElementById("FIS2-tengah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='FIS2-tengah' id='FIS2-tengah" + no_gigi + "'></div>";
								}
							}
						}

						if(arr_info_value.includes("GIF") && arr_info_value.includes("Buccal") || arr_info_value.includes("GIF") && arr_info_value.includes("Labiel")){ //GIF
							if(arr_info_num[arr_info_value.indexOf("GIF")] == arr_info_num[arr_info_value.indexOf("Buccal")] || arr_info_num[arr_info_value.indexOf("GIF")] == arr_info_num[arr_info_value.indexOf("Labiel")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF-atas")[0]){
										document.getElementById("GIF-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF-atas' id='GIF-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF2-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF2-atas")[0]){
										document.getElementById("GIF2-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF2-atas' id='GIF2-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF-bawah")[0]){
										document.getElementById("GIF-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF-bawah' id='GIF-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF2-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF2-bawah")[0]){
										document.getElementById("GIF2-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF2-bawah' id='GIF2-bawah" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("GIF") && arr_info_value.includes("Mesial")){
							if(arr_info_num[arr_info_value.indexOf("GIF")] == arr_info_num[arr_info_value.indexOf("Mesial")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 81 && no_gigi <= 83){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF-kanan")[0]){
										document.getElementById("GIF-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF-kanan' id='GIF-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF2-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF2-kanan")[0]){
										document.getElementById("GIF2-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF2-kanan' id='GIF2-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF-kiri")[0]){
										document.getElementById("GIF-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF-kiri' id='GIF-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF2-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF2-kiri")[0]){
										document.getElementById("GIF2-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF2-kiri' id='GIF2-kiri" + no_gigi + "'></div>";
								}
							}
						} 
						if(arr_info_value.includes("GIF") && arr_info_value.includes("Palatal") || arr_info_value.includes("GIF") && arr_info_value.includes("Lingual")){
							if(arr_info_num[arr_info_value.indexOf("GIF")] == arr_info_num[arr_info_value.indexOf("Palatal")] || arr_info_num[arr_info_value.indexOf("GIF")] == arr_info_num[arr_info_value.indexOf("Lingual")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF-bawah")[0]){
										document.getElementById("GIF-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF-bawah' id='GIF-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF2-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF2-bawah")[0]){
										document.getElementById("GIF2-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF2-bawah' id='GIF2-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF-atas")[0]){
										document.getElementById("GIF-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF-atas' id='GIF-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF2-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF2-atas")[0]){
										document.getElementById("GIF2-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF2-atas' id='GIF2-atas" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("GIF") && arr_info_value.includes("Distal")){
							if(arr_info_num[arr_info_value.indexOf("GIF")] == arr_info_num[arr_info_value.indexOf("Distal")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 81 && no_gigi <= 83){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF-kiri")[0]){
										document.getElementById("GIF-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF-kiri' id='GIF-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF2-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF2-kiri")[0]){
										document.getElementById("GIF2-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF2-kiri' id='GIF2-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF-kanan")[0]){
										document.getElementById("GIF-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF-kanan' id='GIF-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF2-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF2-kanan")[0]){
										document.getElementById("GIF2-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF2-kanan' id='GIF2-kanan" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("GIF") && arr_info_value.includes("Oclusal")){
							if(arr_info_num[arr_info_value.indexOf("GIF")] == arr_info_num[arr_info_value.indexOf("Oclusal")]){
								if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="GIF2-tengah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("GIF2-tengah")[0]){
										document.getElementById("GIF2-tengah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='GIF2-tengah' id='GIF2-tengah" + no_gigi + "'></div>";
								}
							}
						}

						if(arr_info_value.includes("TF") && arr_info_value.includes("Buccal") || arr_info_value.includes("TF") && arr_info_value.includes("Labiel")){ //TF
							if(arr_info_num[arr_info_value.indexOf("TF")] == arr_info_num[arr_info_value.indexOf("Buccal")] || arr_info_num[arr_info_value.indexOf("TF")] == arr_info_num[arr_info_value.indexOf("Labiel")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF-atas")[0]){
										document.getElementById("TF-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF-atas' id='TF-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF2-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF2-atas")[0]){
										document.getElementById("TF2-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF2-atas' id='TF2-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF-bawah")[0]){
										document.getElementById("TF-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF-bawah' id='TF-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF2-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF2-bawah")[0]){
										document.getElementById("TF2-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF2-bawah' id='TF2-bawah" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("TF") && arr_info_value.includes("Mesial")){
							if(arr_info_num[arr_info_value.indexOf("TF")] == arr_info_num[arr_info_value.indexOf("Mesial")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 81 && no_gigi <= 83){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF-kanan")[0]){
										document.getElementById("TF-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF-kanan' id='TF-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF2-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF2-kanan")[0]){
										document.getElementById("TF2-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF2-kanan' id='TF2-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF-kiri")[0]){
										document.getElementById("TF-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF-kiri' id='TF-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF2-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF2-kiri")[0]){
										document.getElementById("TF2-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF2-kiri' id='TF2-kiri" + no_gigi + "'></div>";
								}
							}
						} 
						if(arr_info_value.includes("TF") && arr_info_value.includes("Palatal") || arr_info_value.includes("TF") && arr_info_value.includes("Lingual")){
							if(arr_info_num[arr_info_value.indexOf("TF")] == arr_info_num[arr_info_value.indexOf("Palatal")] || arr_info_num[arr_info_value.indexOf("TF")] == arr_info_num[arr_info_value.indexOf("Lingual")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF-bawah")[0]){
										document.getElementById("TF-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF-bawah' id='TF-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF2-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF2-bawah")[0]){
										document.getElementById("TF2-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF2-bawah' id='TF2-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF-atas")[0]){
										document.getElementById("TF-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF-atas' id='TF-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF2-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF2-atas")[0]){
										document.getElementById("TF2-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF2-atas' id='TF2-atas" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("TF") && arr_info_value.includes("Distal")){
							if(arr_info_num[arr_info_value.indexOf("TF")] == arr_info_num[arr_info_value.indexOf("Distal")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 81 && no_gigi <= 83){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF-kiri")[0]){
										document.getElementById("TF-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF-kiri' id='TF-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF2-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF2-kiri")[0]){
										document.getElementById("TF2-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF2-kiri' id='TF2-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF-kanan")[0]){
										document.getElementById("TF-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF-kanan' id='TF-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF2-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF2-kanan")[0]){
										document.getElementById("TF2-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF2-kanan' id='TF2-kanan" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("TF") && arr_info_value.includes("Oclusal")){
							if(arr_info_num[arr_info_value.indexOf("TF")] == arr_info_num[arr_info_value.indexOf("Oclusal")]){
								if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="TF2-tengah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("TF2-tengah")[0]){
										document.getElementById("TF2-tengah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='TF2-tengah' id='TF2-tengah" + no_gigi + "'></div>";
								}
							}
						}

						if(arr_info_value.includes("NVT")){ //NVT
							if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
								// document.getElementById("kotak-odontogram"+ no_gigi).classList="NVT-bawah";
								if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("NVT-bawah")[0]){
									document.getElementById("NVT-bawah" + no_gigi).remove();
								}
								document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='NVT-bawah' id='NVT-bawah" + no_gigi + "'></div>";
							} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65){
								// document.getElementById("kotak-odontogram"+ no_gigi).classList="NVT2-bawah";
								if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("NVT2-bawah")[0]){
									document.getElementById("NVT2-bawah" + no_gigi).remove();
								}
								document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='NVT2-bawah' id='NVT2-bawah" + no_gigi + "'></div>";
							} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83) {
								// document.getElementById("kotak-odontogram"+ no_gigi).classList="NVT-atas";
								if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("NVT-atas")[0]){
									document.getElementById("NVT-atas" + no_gigi).remove();
								}
								document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='NVT-atas' id='NVT-atas" + no_gigi + "'></div>"; 
							} else if(no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85){
								// document.getElementById("kotak-odontogram"+ no_gigi).classList="NVT2-atas";
								if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("NVT2-atas")[0]){
									document.getElementById("NVT2-atas" + no_gigi).remove();
								}
								document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='NVT2-atas' id='NVT2-atas" + no_gigi + "'></div>";
							}          
						}

						if(arr_info_value.includes("RCT")){ //RCT
							if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
								// document.getElementById("kotak-odontogram"+ no_gigi).classList="RCT-bawah";
								if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("RCT-bawah")[0]){
									document.getElementById("RCT-bawah" + no_gigi).remove();
								}
								document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='RCT-bawah' id='RCT-bawah" + no_gigi + "'></div>";
							} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65){
								// document.getElementById("kotak-odontogram"+ no_gigi).classList="RCT2-bawah";
								if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("RCT2-bawah")[0]){
									document.getElementById("RCT2-bawah" + no_gigi).remove();
								}
								document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='RCT2-bawah' id='RCT2-bawah" + no_gigi + "'></div>";
							} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83) {
								// document.getElementById("kotak-odontogram"+ no_gigi).classList="RCT-atas";
								if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("RCT-atas")[0]){
									document.getElementById("RCT-atas" + no_gigi).remove();
								}
								document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='RCT-atas' id='RCT-atas" + no_gigi + "'></div>"; 
							} else if(no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85){
								// document.getElementById("kotak-odontogram"+ no_gigi).classList="RCT2-atas";
								if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("RCT2-atas")[0]){
									document.getElementById("RCT2-atas" + no_gigi).remove();
								}
								document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='RCT2-atas' id='RCT2-atas" + no_gigi + "'></div>";
							}       
						}

						if(arr_info_value.includes("CAR") && arr_info_value.includes("Buccal") || arr_info_value.includes("CAR") && arr_info_value.includes("Labiel")){ //CAR
							if(arr_info_num[arr_info_value.indexOf("CAR")] == arr_info_num[arr_info_value.indexOf("Buccal")] || arr_info_num[arr_info_value.indexOf("CAR")] == arr_info_num[arr_info_value.indexOf("Labiel")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR-atas")[0]){
										document.getElementById("CAR-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR-atas' id='CAR-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR2-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR2-atas")[0]){
										document.getElementById("CAR2-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR2-atas' id='CAR2-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR-bawah")[0]){
										document.getElementById("CAR-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR-bawah' id='CAR-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR2-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR2-bawah")[0]){
										document.getElementById("CAR2-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR2-bawah' id='CAR2-bawah" + no_gigi + "'></div>";
								}
							}
						}  
						if(arr_info_value.includes("CAR") && arr_info_value.includes("Mesial")){
							if(arr_info_num[arr_info_value.indexOf("CAR")] == arr_info_num[arr_info_value.indexOf("Mesial")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 81 && no_gigi <= 83){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR-kanan")[0]){
										document.getElementById("CAR-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR-kanan' id='CAR-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR2-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR2-kanan")[0]){
										document.getElementById("CAR2-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR2-kanan' id='CAR2-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR-kiri")[0]){
										document.getElementById("CAR-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR-kiri' id='CAR-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR2-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR2-kiri")[0]){
										document.getElementById("CAR2-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR2-kiri' id='CAR2-kiri" + no_gigi + "'></div>";
								}
							}
						} 
						if(arr_info_value.includes("CAR") && arr_info_value.includes("Palatal") || arr_info_value.includes("CAR") && arr_info_value.includes("Lingual")){
							if(arr_info_num[arr_info_value.indexOf("CAR")] == arr_info_num[arr_info_value.indexOf("Palatal")] || arr_info_num[arr_info_value.indexOf("CAR")] == arr_info_num[arr_info_value.indexOf("Lingual")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR-bawah")[0]){
										document.getElementById("CAR-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR-bawah' id='CAR-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR2-bawah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR2-bawah")[0]){
										document.getElementById("CAR2-bawah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR2-bawah' id='CAR2-bawah" + no_gigi + "'></div>";
								} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR-atas")[0]){
										document.getElementById("CAR-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR-atas' id='CAR-atas" + no_gigi + "'></div>";
								} else if(no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR2-atas";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR2-atas")[0]){
										document.getElementById("CAR2-atas" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR2-atas' id='CAR2-atas" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("CAR") && arr_info_value.includes("Distal")){
							if(arr_info_num[arr_info_value.indexOf("CAR")] == arr_info_num[arr_info_value.indexOf("Distal")]){
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 81 && no_gigi <= 83){
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR-kiri")[0]){
										document.getElementById("CAR-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR-kiri' id='CAR-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR2-kiri";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR2-kiri")[0]){
										document.getElementById("CAR2-kiri" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR2-kiri' id='CAR2-kiri" + no_gigi + "'></div>";
								} else if(no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR-kanan")[0]){
										document.getElementById("CAR-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR-kanan' id='CAR-kanan" + no_gigi + "'></div>";
								} else if(no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR2-kanan";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR2-kanan")[0]){
										document.getElementById("CAR2-kanan" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR2-kanan' id='CAR2-kanan" + no_gigi + "'></div>";
								}
							}
						}
						if(arr_info_value.includes("CAR") && arr_info_value.includes("Oclusal")){
							if(arr_info_num[arr_info_value.indexOf("CAR")] == arr_info_num[arr_info_value.indexOf("Oclusal")]){
								if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85) {
									// document.getElementById("kotak-odontogram"+ no_gigi).classList="CAR2-tengah";
									if(document.getElementById("kotak-odontogram"+ no_gigi).getElementsByClassName("CAR2-tengah")[0]){
										document.getElementById("CAR2-tengah" + no_gigi).remove();
									}
									document.getElementById("kotak-odontogram"+ no_gigi).innerHTML += "<div class='CAR2-tengah' id='CAR2-tengah" + no_gigi + "'></div>";
								}
							}
						}

						if(arr_info_value.includes("CFR")){ //CFR
							if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83){
								document.getElementById("kotak-odontogram"+ no_gigi).classList="CFR";
							} else if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85){
								document.getElementById("kotak-odontogram"+ no_gigi).classList="CFR2";
							}
						}

						if(arr_info_value.includes("FMC")){ //FMC
							if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85){
								document.getElementById("kotak-odontogram"+ no_gigi).classList="FMC2";
							}
						}

						if(arr_info_value.includes("POC")){ //POC
							if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85){
								document.getElementById("kotak-odontogram"+ no_gigi).classList="POC2";
							} else if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83){
								document.getElementById("kotak-odontogram"+ no_gigi).classList="POC";
							}
						}

						if(arr_info_value.includes("RRX")){ //RRX
							if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85){
								document.getElementById("kotak-odontogram"+ no_gigi).classList="RRX2";
							} else if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83){
								document.getElementById("kotak-odontogram"+ no_gigi).classList="RRX";
							}
						}

						if(arr_info_value.includes("MIS")){ //MIS
							if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi >= 34 && no_gigi <= 38 || no_gigi >= 44 && no_gigi <= 48 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65 || no_gigi == 74 || no_gigi == 75 || no_gigi == 84 || no_gigi == 85){
								document.getElementById("kotak-odontogram"+ no_gigi).classList="MIS2";
							} else if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83){
								document.getElementById("kotak-odontogram"+ no_gigi).classList="MIS";
							}
						}

						// if(arr_info.includes("PRD_FLD")){ //PRD_FLD
						//     if(no_gigi >= 14 && no_gigi <= 18 || no_gigi >= 24 && no_gigi <= 28 || no_gigi == 54 || no_gigi == 55 || no_gigi == 64 || no_gigi == 65){
						//         document.getElementById("kotak-odontogram"+ no_gigi).classList="PRD-FLD2";
						//     }
						// }

						if(arr_info_value.includes("MEB")){
							if(no_gigi == 18 || no_gigi == 28 || no_gigi == 38 || no_gigi == 48 || no_gigi == 55 || no_gigi == 65 || no_gigi == 75 || no_gigi == 85){
								no_gigi2 = no_gigi - 1;
								// console.log(no_gigi);
								// console.log(no_gigi2);
								info_value_side = $('#info_value_kumpulan_' + no_gigi2).val();
								// console.log("test : "+info_value_side);
								// arr_info_side = info_value_side.split(",");
								arr_info_side_num = info_value_side.split(","); 
								arr_info_side = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_side.push(arr_info_side_num2[0]);    
								}
								// console.log(arr_info_side);
								if(arr_info_side.includes("PON") && arr_info_side.includes("MIS") && arr_info_side.includes("MEB")){
									if(no_gigi2 == 17 || no_gigi2 == 54){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-kanan-atas";
									} else if(no_gigi2 == 27 || no_gigi2 == 64){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-kiri-atas";
									} else if(no_gigi2 == 37 || no_gigi2 == 74){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-kiri-bawah";
									} else if(no_gigi2 == 47 || no_gigi2 == 84){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-kanan-bawah";
									}
								}
							} else if(no_gigi == 21 || no_gigi == 31 || no_gigi == 41 || no_gigi == 51 || no_gigi == 61 || no_gigi == 71){
								// var a = no_gigi;
								no_gigi2 = parseInt(no_gigi) + 1;
								no_gigi_jump_plus = parseInt(no_gigi) + 10;
								no_gigi_jump_min = no_gigi - 10;
								// console.log(no_gigi);
								// console.log(no_gigi2);
								info_value_side = $('#info_value_kumpulan_' + no_gigi2).val();
								info_value_jump_plus = $('#info_value_kumpulan_' + no_gigi_jump_plus).val();
								info_value_jump_min = $('#info_value_kumpulan_' + no_gigi_jump_min).val();
								// console.log("test 2 : "+info_value_side);
								// arr_info_side = info_value_side.split(",");
								arr_info_side_num = info_value_side.split(","); 
								arr_info_side = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_side.push(arr_info_side_num2[0]);    
								}
								// arr_info_jump_plus = info_value_jump_plus.split(",");
								arr_info_side_num = info_value_jump_plus.split(","); 
								arr_info_jump_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_plus.push(arr_info_side_num2[0]);    
								}
								// arr_info_jump_min = info_value_jump_min.split(",");
								arr_info_side_num = info_value_jump_min.split(","); 
								arr_info_jump_min = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_min.push(arr_info_side_num2[0]);    
								}
								if(arr_info_side.includes("PON") && arr_info_side.includes("MIS") && arr_info_side.includes("MEB")){
									if(no_gigi2 == 12 || no_gigi2 == 52){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kiri-atas"; 
									} else if(no_gigi2 == 22 || no_gigi2 == 62){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kanan-atas"; 
									} else if(no_gigi2 == 32 || no_gigi2 == 72){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kanan-bawah"; 
									} else if(no_gigi2 == 42 || no_gigi2 == 82){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kiri-bawah"; 
									}
								}
								if(no_gigi == 51){
									if(arr_info_jump_plus.includes("PON") && arr_info_jump_plus.includes("MIS") && arr_info_jump_plus.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kanan-atas"; 
									}
								} else if(no_gigi == 31 || no_gigi == 71){
									if(arr_info_jump_plus.includes("PON") && arr_info_jump_plus.includes("MIS") && arr_info_jump_plus.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kiri-bawah"; 
									}
								} else if(no_gigi == 21 || no_gigi == 61){
									if(arr_info_jump_min.includes("PON") && arr_info_jump_min.includes("MIS") && arr_info_jump_min.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kiri-atas"; 
									}
								} else if(no_gigi == 41){
									if(arr_info_jump_min.includes("PON") && arr_info_jump_min.includes("MIS") && arr_info_jump_min.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kanan-bawah"; 
									}
								}
							} else if(no_gigi == 11){
								no_gigi2 = parseInt(no_gigi) + 1;
								no_gigi_jump_plus = parseInt(no_gigi) + 10;
								info_value2 = $('#info_value_kumpulan_' + no_gigi2).val();
								info_value_jump_plus = $('#info_value_kumpulan_' + no_gigi_jump_plus).val();
								// arr_info2 = info_value2.split(",");
								arr_info_side_num = info_value2.split(","); 
								arr_info2 = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info2.push(arr_info_side_num2[0]);    
								}
								// arr_info_jump_plus = info_value_jump_plus.split(",");
								arr_info_side_num = info_value_jump_plus.split(","); 
								arr_info_jump_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_plus.push(arr_info_side_num2[0]);    
								}
								if(arr_info_jump_plus.includes("PON") && arr_info_jump_plus.includes("MIS") && arr_info_jump_plus.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kanan-atas"; 
								} else if(arr_info2.includes("PON") && arr_info2.includes("MIS") && arr_info2.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kiri-atas"; 
								}
							} else if(no_gigi == 81){
								no_gigi2 = parseInt(no_gigi) + 1;
								no_gigi_jump_min = no_gigi - 10;
								info_value2 = $('#info_value_kumpulan_' + no_gigi2).val();
								info_value_jump_min = $('#info_value_kumpulan_' + no_gigi_jump_min).val();
								// arr_info2 = info_value2.split(",");
								arr_info_side_num = info_value2.split(","); 
								arr_info2 = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info2.push(arr_info_side_num2[0]);    
								}
								// arr_info_jump_min = info_value_jump_min.split(",");
								arr_info_side_num = info_value_jump_min.split(","); 
								arr_info_jump_min = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_min.push(arr_info_side_num2[0]);    
								}
								if(arr_info_jump_min.includes("PON") && arr_info_jump_min.includes("MIS") && arr_info_jump_min.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kanan-bawah"; 
								} else if(arr_info2.includes("PON") && arr_info2.includes("MIS") && arr_info2.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kiri-bawah"; 
								}
							} else{
								// console.log(no_gigi);
								// var a = no_gigi
								no_gigi_plus = parseInt(no_gigi) + 1;
								no_gigi_min = no_gigi - 1;
								info_value_plus = $('#info_value_kumpulan_' + no_gigi_plus).val();
								info_value_min = $('#info_value_kumpulan_' + no_gigi_min).val();
								// console.log("test 3 : "+info_value_plus);
								// console.log("test 4 : "+info_value_min);
								// arr_info_plus = info_value_plus.split(",");
								arr_info_side_num = info_value_plus.split(","); 
								arr_info_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_plus.push(arr_info_side_num2[0]);    
								}
								// arr_info_min = info_value_min.split(",");
								arr_info_side_num = info_value_min.split(","); 
								arr_info_min = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_min.push(arr_info_side_num2[0]);    
								}

								if(arr_info_plus.includes("PON") && arr_info_plus.includes("MIS") && arr_info_plus.includes("MEB")){
									// console.log("plus");
									if(no_gigi >= 14 && no_gigi <= 17 || no_gigi == 54){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-kiri-atas";
									} else if(no_gigi >= 24 && no_gigi <= 27 || no_gigi == 64){
										// console.log("2")
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-kanan-atas";
									} else if(no_gigi >= 34 && no_gigi <= 37 || no_gigi == 74){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-kanan-bawah";
									} else if(no_gigi >= 44 && no_gigi <= 47 || no_gigi == 84){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-kiri-bawah";
									} else if(no_gigi == 12 || no_gigi == 13 || no_gigi == 52 || no_gigi == 53){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kiri-atas"; 
									} else if(no_gigi == 22 || no_gigi == 23 || no_gigi == 62 || no_gigi == 63){
										// console.log("22, 23, 62, 63");
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kanan-atas"; 
									} else if(no_gigi == 32 || no_gigi == 33 || no_gigi == 72 || no_gigi == 73){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kanan-bawah"; 
									} else if(no_gigi == 42 || no_gigi == 43 || no_gigi == 82 || no_gigi == 83){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kiri-bawah"; 
									}
								}
								if(arr_info_min.includes("PON") && arr_info_min.includes("MIS") && arr_info_min.includes("MEB")){
									// console.log("min");
									if(no_gigi >= 14 && no_gigi <= 17 || no_gigi == 54){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-kanan-atas";
									} else if(no_gigi >= 24 && no_gigi <= 27 || no_gigi == 64){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-kiri-atas";
									} else if(no_gigi >= 34 && no_gigi <= 37 || no_gigi == 74){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-kiri-bawah";
									} else if(no_gigi >= 44 && no_gigi <= 47 || no_gigi == 84){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-kanan-bawah";
									} else if(no_gigi == 12 || no_gigi == 13 || no_gigi == 52 || no_gigi == 53){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kanan-atas"; 
									} else if(no_gigi == 22 || no_gigi == 23 || no_gigi == 62 || no_gigi == 63){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kiri-atas"; 
									} else if(no_gigi == 32 || no_gigi == 33 || no_gigi == 72 || no_gigi == 73){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kiri-bawah"; 
									} else if(no_gigi == 42 || no_gigi == 43 || no_gigi == 82 || no_gigi == 83){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-kanan-bawah"; 
									}
								}
							}
						}

						if(arr_info_value.includes("PON") && arr_info_value.includes("MIS") && arr_info_value.includes("MEB")){
							if(no_gigi == 17 || no_gigi == 54){
								no_gigi_plus = parseInt(no_gigi) + 1;
								info_value_plus = $('#info_value_kumpulan_' + no_gigi_plus).val();
								// arr_info_plus = info_value_plus.split(",");
								arr_info_side_num = info_value_plus.split(","); 
								arr_info_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_plus.push(arr_info_side_num2[0]);    
								}
								if(arr_info_plus.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB2-kanan-atas";
								}
								if(no_gigi == 54){
									no_gigi_min = no_gigi - 1;
									info_value_min = $('#info_value_kumpulan_' + no_gigi_min).val();
									arr_info_side_num = info_value_min.split(","); 
									arr_info_min = [];
									for(i=0; i <= arr_info_side_num.length - 1; i++){
										arr_info_side_num2 = arr_info_side_num[i].split("_");
										arr_info_min.push(arr_info_side_num2[0]);    
									}
									if(arr_info_min.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB-kiri-atas";
									}
								}
								document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-PON-atas";
							} else if(no_gigi == 27 || no_gigi == 64){
								no_gigi_plus = parseInt(no_gigi) + 1;
								info_value_plus = $('#info_value_kumpulan_' + no_gigi_plus).val();
								// arr_info_plus = info_value_plus.split(",");
								arr_info_side_num = info_value_plus.split(","); 
								arr_info_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_plus.push(arr_info_side_num2[0]);    
								}
								if(arr_info_plus.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB2-kiri-atas";
								}
								if(no_gigi == 64){
									no_gigi_min = no_gigi - 1;
									info_value_min = $('#info_value_kumpulan_' + no_gigi_min).val();
									arr_info_side_num = info_value_min.split(","); 
									arr_info_min = [];
									for(i=0; i <= arr_info_side_num.length - 1; i++){
										arr_info_side_num2 = arr_info_side_num[i].split("_");
										arr_info_min.push(arr_info_side_num2[0]);    
									}
									if(arr_info_min.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB-kanan-atas";
									}
								}
								document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-PON-atas";
							} else if(no_gigi == 37 || no_gigi == 74){
								no_gigi_plus = parseInt(no_gigi) + 1;
								info_value_plus = $('#info_value_kumpulan_' + no_gigi_plus).val();
								// arr_info_plus = info_value_plus.split(",");
								arr_info_side_num = info_value_plus.split(","); 
								arr_info_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_plus.push(arr_info_side_num2[0]);    
								}
								if(arr_info_plus.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB2-kiri-bawah";
								}
								if(no_gigi == 74){
									no_gigi_min = no_gigi - 1;
									info_value_min = $('#info_value_kumpulan_' + no_gigi_min).val();
									arr_info_side_num = info_value_min.split(","); 
									arr_info_min = [];
									for(i=0; i <= arr_info_side_num.length - 1; i++){
										arr_info_side_num2 = arr_info_side_num[i].split("_");
										arr_info_min.push(arr_info_side_num2[0]);    
									}
									if(arr_info_min.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB-kanan-bawah";
									}
								}
								document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-PON-bawah";
							} else if(no_gigi == 47 || no_gigi == 84){
								no_gigi_plus = parseInt(no_gigi) + 1;
								info_value_plus = $('#info_value_kumpulan_' + no_gigi_plus).val();
								// arr_info_plus = info_value_plus.split(",");
								arr_info_side_num = info_value_plus.split(","); 
								arr_info_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_plus.push(arr_info_side_num2[0]);    
								}
								if(arr_info_plus.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB2-kanan-bawah";
								}
								if(no_gigi == 84){
									no_gigi_min = no_gigi - 1;
									info_value_min = $('#info_value_kumpulan_' + no_gigi_min).val();
									arr_info_side_num = info_value_min.split(","); 
									arr_info_min = [];
									for(i=0; i <= arr_info_side_num.length - 1; i++){
										arr_info_side_num2 = arr_info_side_num[i].split("_");
										arr_info_min.push(arr_info_side_num2[0]);    
									}
									if(arr_info_min.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB-kiri-bawah";
									}
								}
								document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-PON-bawah";
							} else if(no_gigi == 21 || no_gigi == 31 || no_gigi == 41 || no_gigi == 51 || no_gigi == 61 || no_gigi == 71){
								no_gigi_plus = parseInt(no_gigi) + 1;
								no_gigi_jump_plus = parseInt(no_gigi) + 10;
								no_gigi_jump_min = no_gigi - 10;
								info_value_plus = $('#info_value_kumpulan_' + no_gigi_plus).val();
								info_value_jump_plus = $('#info_value_kumpulan_' + no_gigi_jump_plus).val();
								info_value_jump_min = $('#info_value_kumpulan_' + no_gigi_jump_min).val();
								// arr_info_jump_plus = info_value_jump_plus.split(",");
								arr_info_side_num = info_value_plus.split(","); 
								arr_info_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_plus.push(arr_info_side_num2[0]);    
								}
								arr_info_side_num = info_value_jump_plus.split(","); 
								arr_info_jump_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_plus.push(arr_info_side_num2[0]);    
								}
								// arr_info_jump_min = info_value_jump_min.split(",");
								arr_info_side_num = info_value_jump_min.split(","); 
								arr_info_jump_min = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_min.push(arr_info_side_num2[0]);    
								}
								if(no_gigi == 51){
									if(arr_info_jump_plus.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_plus).classList="MEB-kiri-atas"; 
									}
									if(arr_info_plus.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB-kanan-atas";
									}
									if(arr_info_jump_plus.includes("PON") && arr_info_jump_plus.includes("MIS") && arr_info_jump_plus.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_plus).classList="MEB-PON-atas";
									}
									if(arr_info_plus.includes("PON") && arr_info_plus.includes("MIS") && arr_info_plus.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB-PON-atas";
									}
									document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-PON-atas"; 
								} else if(no_gigi == 31 || no_gigi == 71){
									if(arr_info_jump_plus.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_plus).classList="MEB-kanan-bawah"; 
									}
									if(arr_info_plus.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB-kiri-bawah";
									}
									if(arr_info_jump_plus.includes("PON") && arr_info_jump_plus.includes("MIS") && arr_info_jump_plus.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_plus).classList="MEB-PON-bawah";
									}
									if(arr_info_plus.includes("PON") && arr_info_plus.includes("MIS") && arr_info_plus.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB-PON-bawah";
									}
									document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-PON-bawah"; 
								} else if(no_gigi == 21 || no_gigi == 61){
									if(arr_info_jump_min.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_min).classList="MEB-kanan-atas"; 
									}
									if(arr_info_plus.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB-kiri-atas";
									}
									if(arr_info_jump_min.includes("PON") && arr_info_jump_min.includes("MIS") && arr_info_jump_min.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_min).classList="MEB-PON-atas";
									}
									if(arr_info_plus.includes("PON") && arr_info_plus.includes("MIS") && arr_info_plus.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB-PON-atas";
									}
									document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-PON-atas"; 
								} else if(no_gigi == 41){
									if(arr_info_jump_min.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_min).classList="MEB-kiri-bawah"; 
									}
									if(arr_info_plus.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB-kanan-bawah";
									}
									if(arr_info_jump_min.includes("PON") && arr_info_jump_min.includes("MIS") && arr_info_jump_min.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_min).classList="MEB-PON-bawah";
									}
									if(arr_info_plus.includes("PON") && arr_info_plus.includes("MIS") && arr_info_plus.includes("MEB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB-PON-bawah";
									}
									document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-PON-bawah"; 
								}
							} else if(no_gigi == 11){
								no_gigi2 = parseInt(no_gigi) + 1;
								no_gigi_jump_plus = parseInt(no_gigi) + 10;
								info_value2 = $('#info_value_kumpulan_' + no_gigi2).val();
								info_value_jump_plus = $('#info_value_kumpulan_' + no_gigi_jump_plus).val();
								// arr_info2 = info_value2.split(",");
								arr_info_side_num = info_value2.split(","); 
								arr_info2 = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info2.push(arr_info_side_num2[0]);    
								}
								// arr_info_jump_plus = info_value_jump_plus.split(",");
								arr_info_side_num = info_value_jump_plus.split(","); 
								arr_info_jump_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_plus.push(arr_info_side_num2[0]);    
								}
								if(arr_info_jump_plus.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi_jump_plus).classList="MEB-kiri-atas"; 
								}
								if(arr_info2.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi2).classList="MEB-kanan-atas"; 
								}
								if(arr_info2.includes("PON") && arr_info2.includes("MIS") && arr_info2.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi2).classList="MEB-PON-atas";    
								}
								if(arr_info_jump_plus.includes("PON") && arr_info_jump_plus.includes("MIS") && arr_info_jump_plus.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi_jump_plus).classList="MEB-PON-atas";    
								}
								document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-PON-atas"; 
							} else if(no_gigi == 81){
								no_gigi2 = parseInt(no_gigi) + 1;
								no_gigi_jump_min = no_gigi - 10;
								info_value2 = $('#info_value_kumpulan_' + no_gigi2).val();
								info_value_jump_min = $('#info_value_kumpulan_' + no_gigi_jump_min).val();
								// arr_info2 = info_value2.split(",");
								arr_info_side_num = info_value2.split(","); 
								arr_info_2 = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_2.push(arr_info_side_num2[0]);    
								}
								// arr_info_jump_min = info_value_jump_min.split(",");
								arr_info_side_num = info_value_jump_min.split(","); 
								arr_info_jump_min = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_min.push(arr_info_side_num2[0]);    
								}
								if(arr_info_jump_min.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi_jump_min).classList="MEB-kiri-bawah"; 
								}
								if(arr_info2.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi2).classList="MEB-kanan-bawah"; 
								}
								if(arr_info2.includes("PON") && arr_info2.includes("MIS") && arr_info2.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi2).classList="MEB-PON-bawah";    
								}
								if(arr_info_jump_min.includes("PON") && arr_info_jump_min.includes("MIS") && arr_info_jump_min.includes("MEB")){
									document.getElementById("kotak-odontogram"+ no_gigi_jump_min).classList="MEB-PON-bawah";    
								}
								document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-PON-bawah"; 
							} else{
								no_gigi_plus = parseInt(no_gigi) + 1;
								no_gigi_min = no_gigi - 1;
								info_value_plus = $('#info_value_kumpulan_' + no_gigi_plus).val();
								info_value_min = $('#info_value_kumpulan_' + no_gigi_min).val();
								// arr_info_plus = info_value_plus.split(",");
								arr_info_side_num = info_value_plus.split(","); 
								arr_info_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_plus.push(arr_info_side_num2[0]);    
								}
								// arr_info_min = info_value_min.split(",");
								arr_info_side_num = info_value_min.split(","); 
								arr_info_min = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_min.push(arr_info_side_num2[0]);    
								}
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-PON-atas"; 
								} else if(no_gigi >= 14 && no_gigi <= 16 || no_gigi >= 24 && no_gigi <= 26){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-PON-atas";
								} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB-PON-bawah"; 
								} else if(no_gigi >= 34 && no_gigi <= 36 || no_gigi >= 44 && no_gigi <= 46){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="MEB2-PON-bawah";
								}
								if(arr_info_plus.includes("MEB")){
									// console.log(no_gigi);
									if(no_gigi >= 14 && no_gigi <= 16){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB2-kanan-atas";
									} else if(no_gigi >= 24 && no_gigi <= 26){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB2-kiri-atas";
									} else if(no_gigi >= 34 && no_gigi <= 36){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB2-kiri-bawah";
									} else if(no_gigi >= 44 && no_gigi <= 46){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB2-kanan-bawah";
									} else if(no_gigi == 11 || no_gigi == 12 || no_gigi == 51 || no_gigi == 52){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB-kanan-atas"; 
									} else if(no_gigi == 13 || no_gigi == 53){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB2-kanan-atas";
									} else if(no_gigi == 21 || no_gigi == 22 || no_gigi == 61 || no_gigi == 62){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB-kiri-atas"; 
									} else if(no_gigi == 23 || no_gigi == 63){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB2-kiri-atas";
									} else if(no_gigi == 31 || no_gigi == 32 || no_gigi == 71 || no_gigi == 72){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB-kiri-bawah"; 
									} else if(no_gigi == 33 || no_gigi == 73){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB2-kiri-bawah";
									} else if(no_gigi >= 41 || no_gigi == 42 || no_gigi == 81 || no_gigi == 82){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB-kanan-bawah"; 
									} else if(no_gigi == 43 || no_gigi == 83){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB2-kanan-bawah";
									}
								}
								if(arr_info_min.includes("MEB")){
									if(no_gigi == 14 || no_gigi == 54){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB-kiri-atas";
									} else if(no_gigi == 15 || no_gigi == 16){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB2-kiri-atas";
									} else if(no_gigi == 24 || no_gigi == 64){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB-kanan-atas";
									} else if(no_gigi == 25 || no_gigi == 26){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB2-kanan-atas";
									} else if(no_gigi == 34 || no_gigi == 74){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB-kanan-bawah";
									} else if(no_gigi == 35 || no_gigi == 36){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB2-kanan-bawah";
									} else if(no_gigi == 44 || no_gigi == 84){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB-kiri-bawah";
									} else if(no_gigi == 45 || no_gigi == 46){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB2-kiri-bawah";
									} else if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 51 && no_gigi <= 53){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB-kiri-atas"; 
									} else if(no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 61 && no_gigi <= 63){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB-kanan-atas"; 
									} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 71 && no_gigi <= 73){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB-kanan-bawah"; 
									} else if(no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 81 && no_gigi <= 83){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB-kiri-bawah"; 
									}
								}
								if(arr_info_plus.includes("PON") && arr_info_plus.includes("MIS") && arr_info_plus.includes("MEB")){
									if(no_gigi >= 13 && no_gigi <= 16 || no_gigi >= 23 && no_gigi <= 26 || no_gigi == 53 || no_gigi == 63){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB2-PON-atas";
									} else if(no_gigi >= 33 && no_gigi <= 36 || no_gigi >= 43 && no_gigi <= 46 || no_gigi == 73 || no_gigi == 83){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB2-PON-bawah";
									} else if(no_gigi == 11 || no_gigi == 12 || no_gigi == 21 || no_gigi == 22 || no_gigi == 51 || no_gigi == 52 || no_gigi == 61 || no_gigi == 62){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB-PON-atas"; 
									} else if(no_gigi == 31 || no_gigi == 32 || no_gigi == 41 || no_gigi == 42 || no_gigi == 71 || no_gigi == 72 || no_gigi == 81 || no_gigi == 82){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="MEB-PON-bawah"; 
									} 
								}
								if(arr_info_min.includes("PON") && arr_info_min.includes("MIS") && arr_info_min.includes("MEB")){
									if(no_gigi >= 15 && no_gigi <= 17 || no_gigi >= 25 && no_gigi <= 27){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB2-PON-atas";
									} else if(no_gigi >= 35 && no_gigi <= 37 || no_gigi >= 45 && no_gigi <= 47){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB2-PON-bawah";
									} else if(no_gigi >= 12 && no_gigi <= 14 || no_gigi >= 22 && no_gigi <= 24 || no_gigi >= 52 && no_gigi <= 54 || no_gigi >= 62 && no_gigi <= 64){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB-PON-atas"; 
									} else if(no_gigi >= 32 && no_gigi <= 34 || no_gigi >= 42 && no_gigi <= 44 || no_gigi >= 72 && no_gigi <= 74 || no_gigi >= 82 && no_gigi <= 84){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="MEB-PON-bawah"; 
									} 
								}
							}
						}

						// POB 

						if(arr_info_value.includes("POB")){
							if(no_gigi == 18 || no_gigi == 28 || no_gigi == 38 || no_gigi == 48 || no_gigi == 55 || no_gigi == 65 || no_gigi == 75 || no_gigi == 85){
								no_gigi2 = no_gigi - 1;
								// console.log(no_gigi);
								// console.log(no_gigi2);
								info_value_side = $('#info_value_kumpulan_' + no_gigi2).val();
								// console.log("test : "+info_value_side);
								// arr_info_side = info_value_side.split(",");
								arr_info_side_num = info_value_side.split(","); 
								arr_info_side = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_side.push(arr_info_side_num2[0]);    
								}
								if(arr_info_side.includes("PON") && arr_info_side.includes("MIS") && arr_info_side.includes("POB")){
									if(no_gigi2 == 17 || no_gigi2 == 54){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-kanan-atas";
									} else if(no_gigi2 == 27 || no_gigi2 == 64){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-kiri-atas";
									} else if(no_gigi2 == 37 || no_gigi2 == 74){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-kiri-bawah";
									} else if(no_gigi2 == 47 || no_gigi2 == 84){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-kanan-bawah";
									}
								}
							} else if(no_gigi == 21 || no_gigi == 31 || no_gigi == 41 || no_gigi == 51 || no_gigi == 61 || no_gigi == 71){
								// var a = no_gigi;
								no_gigi2 = parseInt(no_gigi) + 1;
								no_gigi_jump_plus = parseInt(no_gigi) + 10;
								no_gigi_jump_min = no_gigi - 10;
								// console.log(no_gigi);
								// console.log(no_gigi2);
								info_value_side = $('#info_value_kumpulan_' + no_gigi2).val();
								info_value_jump_plus = $('#info_value_kumpulan_' + no_gigi_jump_plus).val();
								info_value_jump_min = $('#info_value_kumpulan_' + no_gigi_jump_min).val();
								// console.log("test 2 : "+info_value_side);
								// arr_info_side = info_value_side.split(",");
								arr_info_side_num = info_value_side.split(","); 
								arr_info_side = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_side.push(arr_info_side_num2[0]);    
								}
								// arr_info_jump_plus = info_value_jump_plus.split(",");
								arr_info_side_num = info_value_jump_plus.split(","); 
								arr_info_jump_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_plus.push(arr_info_side_num2[0]);    
								}
								// arr_info_jump_min = info_value_jump_min.split(",");
								arr_info_side_num = info_value_jump_min.split(","); 
								arr_info_jump_min = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_min.push(arr_info_side_num2[0]);    
								}
								if(arr_info_side.includes("PON") && arr_info_side.includes("MIS") && arr_info_side.includes("POB")){
									if(no_gigi2 == 12 || no_gigi2 == 52){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kiri-atas"; //POB
									} else if(no_gigi2 == 22 || no_gigi2 == 62){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kanan-atas"; //POB
									} else if(no_gigi2 == 32 || no_gigi2 == 72){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kanan-bawah"; //POB
									} else if(no_gigi2 == 42 || no_gigi2 == 82){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kiri-bawah"; //POB
									}
								}
								if(no_gigi == 51){
									if(arr_info_jump_plus.includes("PON") && arr_info_jump_plus.includes("MIS") && arr_info_jump_plus.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kanan-atas"; //POB
									}
								} else if(no_gigi == 31 || no_gigi == 71){
									if(arr_info_jump_plus.includes("PON") && arr_info_jump_plus.includes("MIS") && arr_info_jump_plus.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kiri-bawah"; //POB
									}
								} else if(no_gigi == 21 || no_gigi == 61){
									if(arr_info_jump_min.includes("PON") && arr_info_jump_min.includes("MIS") && arr_info_jump_min.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kiri-atas"; //POB
									}
								} else if(no_gigi == 41){
									if(arr_info_jump_min.includes("PON") && arr_info_jump_min.includes("MIS") && arr_info_jump_min.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kanan-bawah"; //POB
									}
								}
							} else if(no_gigi == 11){
								no_gigi2 = parseInt(no_gigi) + 1;
								no_gigi_jump_plus = parseInt(no_gigi) + 10;
								info_value2 = $('#info_value_kumpulan_' + no_gigi2).val();
								info_value_jump_plus = $('#info_value_kumpulan_' + no_gigi_jump_plus).val();
								// arr_info2 = info_value2.split(",");
								arr_info_side_num = info_value2.split(","); 
								arr_info2 = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info2.push(arr_info_side_num2[0]);    
								}
								// arr_info_jump_plus = info_value_jump_plus.split(",");
								arr_info_side_num = info_value_jump_plus.split(","); 
								arr_info_jump_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_plus.push(arr_info_side_num2[0]);    
								}
								if(arr_info_jump_plus.includes("PON") && arr_info_jump_plus.includes("MIS") && arr_info_jump_plus.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kanan-atas"; //POB
								} else if(arr_info2.includes("PON") && arr_info2.includes("MIS") && arr_info2.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kiri-atas"; //POB
								}
							} else if(no_gigi == 81){
								no_gigi2 = parseInt(no_gigi) + 1;
								no_gigi_jump_min = no_gigi - 10;
								info_value2 = $('#info_value_kumpulan_' + no_gigi2).val();
								info_value_jump_min = $('#info_value_kumpulan_' + no_gigi_jump_min).val();
								// arr_info2 = info_value2.split(",");
								arr_info_side_num = info_value2.split(","); 
								arr_info2 = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info2.push(arr_info_side_num2[0]);    
								}
								// arr_info_jump_min = info_value_jump_min.split(",");
								arr_info_side_num = info_value_jump_min.split(","); 
								arr_info_jump_min = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_min.push(arr_info_side_num2[0]);    
								}
								if(arr_info_jump_min.includes("PON") && arr_info_jump_min.includes("MIS") && arr_info_jump_min.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kanan-bawah"; //POB
								} else if(arr_info2.includes("PON") && arr_info2.includes("MIS") && arr_info2.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kiri-bawah"; //POB
								}
							} else{
								// console.log(no_gigi);
								// var a = no_gigi
								no_gigi_plus = parseInt(no_gigi) + 1;
								no_gigi_min = no_gigi - 1;
								info_value_plus = $('#info_value_kumpulan_' + no_gigi_plus).val();
								info_value_min = $('#info_value_kumpulan_' + no_gigi_min).val();
								// console.log("test 3 : "+info_value_plus);
								// console.log("test 4 : "+info_value_min);
								// arr_info_plus = info_value_plus.split(",");
								arr_info_side_num = info_value_plus.split(","); 
								arr_info_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_plus.push(arr_info_side_num2[0]);    
								}
								// arr_info_min = info_value_min.split(",");
								arr_info_side_num = info_value_min.split(","); 
								arr_info_min = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_min.push(arr_info_side_num2[0]);    
								}
								if(arr_info_plus.includes("PON") && arr_info_plus.includes("MIS") && arr_info_plus.includes("POB")){
									// console.log("plus");
									if(no_gigi >= 14 && no_gigi <= 17 || no_gigi == 54){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-kiri-atas";
									} else if(no_gigi >= 24 && no_gigi <= 27 || no_gigi == 64){
										// console.log("2")
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-kanan-atas";
									} else if(no_gigi >= 34 && no_gigi <= 37 || no_gigi == 74){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-kanan-bawah";
									} else if(no_gigi >= 44 && no_gigi <= 47 || no_gigi == 84){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-kiri-bawah";
									} else if(no_gigi == 12 || no_gigi == 13 || no_gigi == 52 || no_gigi == 53){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kiri-atas"; //POB
									} else if(no_gigi == 22 || no_gigi == 23 || no_gigi == 62 || no_gigi == 63){
										// console.log("22, 23, 62, 63");
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kanan-atas"; //POB
									} else if(no_gigi == 32 || no_gigi == 33 || no_gigi == 72 || no_gigi == 73){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kanan-bawah"; //POB
									} else if(no_gigi == 42 || no_gigi == 43 || no_gigi == 82 || no_gigi == 83){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kiri-bawah"; //POB
									}
								}
								if(arr_info_min.includes("PON") && arr_info_min.includes("MIS") && arr_info_min.includes("POB")){
									// console.log("min");
									if(no_gigi >= 14 && no_gigi <= 17 || no_gigi == 54){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-kanan-atas";
									} else if(no_gigi >= 24 && no_gigi <= 27 || no_gigi == 64){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-kiri-atas";
									} else if(no_gigi >= 34 && no_gigi <= 37 || no_gigi == 74){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-kiri-bawah";
									} else if(no_gigi >= 44 && no_gigi <= 47 || no_gigi == 84){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-kanan-bawah";
									} else if(no_gigi == 12 || no_gigi == 13 || no_gigi == 52 || no_gigi == 53){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kanan-atas"; //POB
									} else if(no_gigi == 22 || no_gigi == 23 || no_gigi == 62 || no_gigi == 63){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kiri-atas"; //POB
									} else if(no_gigi == 32 || no_gigi == 33 || no_gigi == 72 || no_gigi == 73){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kiri-bawah"; //POB
									} else if(no_gigi == 42 || no_gigi == 43 || no_gigi == 82 || no_gigi == 83){
										document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-kanan-bawah"; //POB
									}
								}
							}
						}

						if(arr_info_value.includes("PON") && arr_info_value.includes("MIS") && arr_info_value.includes("POB")){
							if(no_gigi == 17 || no_gigi == 54){
								no_gigi_plus = parseInt(no_gigi) + 1;
								info_value_plus = $('#info_value_kumpulan_' + no_gigi_plus).val();
								// arr_info_plus = info_value_plus.split(",");
								arr_info_side_num = info_value_plus.split(","); 
								arr_info_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_plus.push(arr_info_side_num2[0]);    
								}
								if(arr_info_plus.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB2-kanan-atas";
								}
								if(no_gigi == 54){
									no_gigi_min = no_gigi - 1;
									info_value_min = $('#info_value_kumpulan_' + no_gigi_min).val();
									arr_info_side_num = info_value_min.split(","); 
									arr_info_min = [];
									for(i=0; i <= arr_info_side_num.length - 1; i++){
										arr_info_side_num2 = arr_info_side_num[i].split("_");
										arr_info_min.push(arr_info_side_num2[0]);    
									}
									if(arr_info_min.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB-kiri-atas";
									}
								}
								document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-PON-atas";
							} else if(no_gigi == 27 || no_gigi == 64){
								no_gigi_plus = parseInt(no_gigi) + 1;
								info_value_plus = $('#info_value_kumpulan_' + no_gigi_plus).val();
								// arr_info_plus = info_value_plus.split(",");
								arr_info_side_num = info_value_plus.split(","); 
								arr_info_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_plus.push(arr_info_side_num2[0]);    
								}
								if(arr_info_plus.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB2-kiri-atas";
								}
								if(no_gigi == 64){
									no_gigi_min = no_gigi - 1;
									info_value_min = $('#info_value_kumpulan_' + no_gigi_min).val();
									arr_info_side_num = info_value_min.split(","); 
									arr_info_min = [];
									for(i=0; i <= arr_info_side_num.length - 1; i++){
										arr_info_side_num2 = arr_info_side_num[i].split("_");
										arr_info_min.push(arr_info_side_num2[0]);    
									}
									if(arr_info_min.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB-kanan-atas";
									}
								}
								document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-PON-atas";
							} else if(no_gigi == 37 || no_gigi == 74){
								no_gigi_plus = parseInt(no_gigi) + 1;
								info_value_plus = $('#info_value_kumpulan_' + no_gigi_plus).val();
								// arr_info_plus = info_value_plus.split(",");
								arr_info_side_num = info_value_plus.split(","); 
								arr_info_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_plus.push(arr_info_side_num2[0]);    
								}
								if(arr_info_plus.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB2-kiri-bawah";
								}
								if(no_gigi == 74){
									no_gigi_min = no_gigi - 1;
									info_value_min = $('#info_value_kumpulan_' + no_gigi_min).val();
									arr_info_side_num = info_value_min.split(","); 
									arr_info_min = [];
									for(i=0; i <= arr_info_side_num.length - 1; i++){
										arr_info_side_num2 = arr_info_side_num[i].split("_");
										arr_info_min.push(arr_info_side_num2[0]);    
									}
									if(arr_info_min.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB-kanan-bawah";
									}
								}
								document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-PON-bawah";
							} else if(no_gigi == 47 || no_gigi == 84){
								no_gigi_plus = parseInt(no_gigi) + 1;
								info_value_plus = $('#info_value_kumpulan_' + no_gigi_plus).val();
								// arr_info_plus = info_value_plus.split(",");
								arr_info_side_num = info_value_plus.split(","); 
								arr_info_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_plus.push(arr_info_side_num2[0]);    
								}
								if(arr_info_plus.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB2-kanan-bawah";
								}
								if(no_gigi == 84){
									no_gigi_min = no_gigi - 1;
									info_value_min = $('#info_value_kumpulan_' + no_gigi_min).val();
									arr_info_side_num = info_value_min.split(","); 
									arr_info_min = [];
									for(i=0; i <= arr_info_side_num.length - 1; i++){
										arr_info_side_num2 = arr_info_side_num[i].split("_");
										arr_info_min.push(arr_info_side_num2[0]);    
									}
									if(arr_info_min.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB-kiri-bawah";
									}
								}
								document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-PON-bawah";
							} else if(no_gigi == 21 || no_gigi == 31 || no_gigi == 41 || no_gigi == 51 || no_gigi == 61 || no_gigi == 71){
								no_gigi_plus = parseInt(no_gigi) + 1;
								no_gigi_jump_plus = parseInt(no_gigi) + 10;
								no_gigi_jump_min = no_gigi - 10;
								info_value_plus = $('#info_value_kumpulan_' + no_gigi_plus).val();
								info_value_jump_plus = $('#info_value_kumpulan_' + no_gigi_jump_plus).val();
								info_value_jump_min = $('#info_value_kumpulan_' + no_gigi_jump_min).val();
								// arr_info_jump_plus = info_value_jump_plus.split(",");
								arr_info_side_num = info_value_plus.split(","); 
								arr_info_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_plus.push(arr_info_side_num2[0]);    
								}
								arr_info_side_num = info_value_jump_plus.split(","); 
								arr_info_jump_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_plus.push(arr_info_side_num2[0]);    
								}
								// arr_info_jump_min = info_value_jump_min.split(",");
								arr_info_side_num = info_value_jump_min.split(","); 
								arr_info_jump_min = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_min.push(arr_info_side_num2[0]);    
								}
								if(no_gigi == 51){
									if(arr_info_jump_plus.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_plus).classList="POB-kiri-atas"; 
									}
									if(arr_info_plus.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB-kanan-atas";
									}
									if(arr_info_jump_plus.includes("PON") && arr_info_jump_plus.includes("MIS") && arr_info_jump_plus.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_plus).classList="POB-PON-atas";
									}
									if(arr_info_plus.includes("PON") && arr_info_plus.includes("MIS") && arr_info_plus.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB-PON-atas";
									}
									document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-PON-atas"; 
								} else if(no_gigi == 31 || no_gigi == 71){
									if(arr_info_jump_plus.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_plus).classList="POB-kanan-bawah"; 
									}
									if(arr_info_plus.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB-kiri-bawah";
									}
									if(arr_info_jump_plus.includes("PON") && arr_info_jump_plus.includes("MIS") && arr_info_jump_plus.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_plus).classList="POB-PON-bawah";
									}
									if(arr_info_plus.includes("PON") && arr_info_plus.includes("MIS") && arr_info_plus.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB-PON-bawah";
									}
									document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-PON-bawah"; 
								} else if(no_gigi == 21 || no_gigi == 61){
									if(arr_info_jump_min.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_min).classList="POB-kanan-atas"; 
									}
									if(arr_info_plus.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB-kiri-atas";
									}
									if(arr_info_jump_min.includes("PON") && arr_info_jump_min.includes("MIS") && arr_info_jump_min.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_min).classList="POB-PON-atas";
									}
									if(arr_info_plus.includes("PON") && arr_info_plus.includes("MIS") && arr_info_plus.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB-PON-atas";
									}
									document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-PON-atas"; 
								} else if(no_gigi == 41){
									if(arr_info_jump_min.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_min).classList="POB-kiri-bawah"; 
									}
									if(arr_info_plus.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB-kanan-bawah";
									}
									if(arr_info_jump_min.includes("PON") && arr_info_jump_min.includes("MIS") && arr_info_jump_min.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_jump_min).classList="POB-PON-bawah";
									}
									if(arr_info_plus.includes("PON") && arr_info_plus.includes("MIS") && arr_info_plus.includes("POB")){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB-PON-bawah";
									}
									document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-PON-bawah"; 
								}
							} else if(no_gigi == 11){
								no_gigi2 = parseInt(no_gigi) + 1;
								no_gigi_jump_plus = parseInt(no_gigi) + 10;
								info_value2 = $('#info_value_kumpulan_' + no_gigi2).val();
								info_value_jump_plus = $('#info_value_kumpulan_' + no_gigi_jump_plus).val();
								// arr_info2 = info_value2.split(",");
								arr_info_side_num = info_value2.split(","); 
								arr_info2 = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info2.push(arr_info_side_num2[0]);    
								}
								// arr_info_jump_plus = info_value_jump_plus.split(",");
								arr_info_side_num = info_value_jump_plus.split(","); 
								arr_info_jump_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_plus.push(arr_info_side_num2[0]);    
								}
								if(arr_info_jump_plus.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi_jump_plus).classList="POB-kiri-atas"; 
								}
								if(arr_info2.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi2).classList="POB-kanan-atas"; 
								}
								if(arr_info2.includes("PON") && arr_info2.includes("MIS") && arr_info2.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi2).classList="POB-PON-atas";    
								}
								if(arr_info_jump_plus.includes("PON") && arr_info_jump_plus.includes("MIS") && arr_info_jump_plus.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi_jump_plus).classList="POB-PON-atas";    
								}
								document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-PON-atas"; 
							} else if(no_gigi == 81){
								no_gigi2 = parseInt(no_gigi) + 1;
								no_gigi_jump_min = no_gigi - 10;
								info_value2 = $('#info_value_kumpulan_' + no_gigi2).val();
								info_value_jump_min = $('#info_value_kumpulan_' + no_gigi_jump_min).val();
								// arr_info2 = info_value2.split(",");
								arr_info_side_num = info_value2.split(","); 
								arr_info_2 = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_2.push(arr_info_side_num2[0]);    
								}
								// arr_info_jump_min = info_value_jump_min.split(",");
								arr_info_side_num = info_value_jump_min.split(","); 
								arr_info_jump_min = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_jump_min.push(arr_info_side_num2[0]);    
								}
								if(arr_info_jump_min.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi_jump_min).classList="POB-kiri-bawah"; 
								}
								if(arr_info2.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi2).classList="POB-kanan-bawah"; 
								}
								if(arr_info2.includes("PON") && arr_info2.includes("MIS") && arr_info2.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi2).classList="POB-PON-bawah";    
								}
								if(arr_info_jump_min.includes("PON") && arr_info_jump_min.includes("MIS") && arr_info_jump_min.includes("POB")){
									document.getElementById("kotak-odontogram"+ no_gigi_jump_min).classList="POB-PON-bawah";    
								}
								document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-PON-bawah"; 
							} else{
								no_gigi_plus = parseInt(no_gigi) + 1;
								no_gigi_min = no_gigi - 1;
								info_value_plus = $('#info_value_kumpulan_' + no_gigi_plus).val();
								info_value_min = $('#info_value_kumpulan_' + no_gigi_min).val();
								// arr_info_plus = info_value_plus.split(",");
								arr_info_side_num = info_value_plus.split(","); 
								arr_info_plus = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_plus.push(arr_info_side_num2[0]);    
								}
								// arr_info_min = info_value_min.split(",");
								arr_info_side_num = info_value_min.split(","); 
								arr_info_min = [];
								for(i=0; i <= arr_info_side_num.length - 1; i++){
									arr_info_side_num2 = arr_info_side_num[i].split("_");
									arr_info_min.push(arr_info_side_num2[0]);    
								}
								if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 51 && no_gigi <= 53 || no_gigi >= 61 && no_gigi <= 63){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-PON-atas"; 
								} else if(no_gigi >= 14 && no_gigi <= 16 || no_gigi >= 24 && no_gigi <= 26){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-PON-atas";
								} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 71 && no_gigi <= 73 || no_gigi >= 81 && no_gigi <= 83){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="POB-PON-bawah"; 
								} else if(no_gigi >= 34 && no_gigi <= 36 || no_gigi >= 44 && no_gigi <= 46){
									document.getElementById("kotak-odontogram"+ no_gigi).classList="POB2-PON-bawah";
								}
								if(arr_info_plus.includes("POB")){
									// console.log(no_gigi);
									if(no_gigi >= 14 && no_gigi <= 16){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB2-kanan-atas";
									} else if(no_gigi >= 24 && no_gigi <= 26){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB2-kiri-atas";
									} else if(no_gigi >= 34 && no_gigi <= 36){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB2-kiri-bawah";
									} else if(no_gigi >= 44 && no_gigi <= 46){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB2-kanan-bawah";
									} else if(no_gigi == 11 || no_gigi == 12 || no_gigi == 51 || no_gigi == 52){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB-kanan-atas"; 
									} else if(no_gigi == 13 || no_gigi == 53){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB2-kanan-atas";
									} else if(no_gigi == 21 || no_gigi == 22 || no_gigi == 61 || no_gigi == 62){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB-kiri-atas"; 
									} else if(no_gigi == 23 || no_gigi == 63){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB2-kiri-atas";
									} else if(no_gigi == 31 || no_gigi == 32 || no_gigi == 71 || no_gigi == 72){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB-kiri-bawah"; 
									} else if(no_gigi == 33 || no_gigi == 73){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB2-kiri-bawah";
									} else if(no_gigi >= 41 || no_gigi == 42 || no_gigi == 81 || no_gigi == 82){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB-kanan-bawah"; 
									} else if(no_gigi == 43 || no_gigi == 83){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB2-kanan-bawah";
									}
								}
								if(arr_info_min.includes("POB")){
									if(no_gigi == 14 || no_gigi == 54){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB-kiri-atas";
									} else if(no_gigi == 15 || no_gigi == 16){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB2-kiri-atas";
									} else if(no_gigi == 24 || no_gigi == 64){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB-kanan-atas";
									} else if(no_gigi == 25 || no_gigi == 26){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB2-kanan-atas";
									} else if(no_gigi == 34 || no_gigi == 74){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB-kanan-bawah";
									} else if(no_gigi == 35 || no_gigi == 36){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB2-kanan-bawah";
									} else if(no_gigi == 44 || no_gigi == 84){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB-kiri-bawah";
									} else if(no_gigi == 45 || no_gigi == 46){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB2-kiri-bawah";
									} else if(no_gigi >= 11 && no_gigi <= 13 || no_gigi >= 51 && no_gigi <= 53){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB-kiri-atas"; 
									} else if(no_gigi >= 21 && no_gigi <= 23 || no_gigi >= 61 && no_gigi <= 63){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB-kanan-atas"; 
									} else if(no_gigi >= 31 && no_gigi <= 33 || no_gigi >= 71 && no_gigi <= 73){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB-kanan-bawah"; 
									} else if(no_gigi >= 41 && no_gigi <= 43 || no_gigi >= 81 && no_gigi <= 83){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB-kiri-bawah"; 
									}
								}
								if(arr_info_plus.includes("PON") && arr_info_plus.includes("MIS") && arr_info_plus.includes("POB")){
									if(no_gigi >= 13 && no_gigi <= 16 || no_gigi >= 23 && no_gigi <= 26 || no_gigi == 53 || no_gigi == 63){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB2-PON-atas";
									} else if(no_gigi >= 33 && no_gigi <= 36 || no_gigi >= 43 && no_gigi <= 46 || no_gigi == 73 || no_gigi == 83){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB2-PON-bawah";
									} else if(no_gigi == 11 || no_gigi == 12 || no_gigi == 21 || no_gigi == 22 || no_gigi == 51 || no_gigi == 52 || no_gigi == 61 || no_gigi == 62){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB-PON-atas"; 
									} else if(no_gigi == 31 || no_gigi == 32 || no_gigi == 41 || no_gigi == 42 || no_gigi == 71 || no_gigi == 72 || no_gigi == 81 || no_gigi == 82){
										document.getElementById("kotak-odontogram"+ no_gigi_plus).classList="POB-PON-bawah"; 
									} 
								}
								if(arr_info_min.includes("PON") && arr_info_min.includes("MIS") && arr_info_min.includes("POB")){
									if(no_gigi >= 15 && no_gigi <= 17 || no_gigi >= 25 && no_gigi <= 27){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB2-PON-atas";
									} else if(no_gigi >= 35 && no_gigi <= 37 || no_gigi >= 45 && no_gigi <= 47){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB2-PON-bawah";
									} else if(no_gigi >= 12 && no_gigi <= 14 || no_gigi >= 22 && no_gigi <= 24 || no_gigi >= 52 && no_gigi <= 54 || no_gigi >= 62 && no_gigi <= 64){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB-PON-atas"; 
									} else if(no_gigi >= 32 && no_gigi <= 34 || no_gigi >= 42 && no_gigi <= 44 || no_gigi >= 72 && no_gigi <= 74 || no_gigi >= 82 && no_gigi <= 84){
										document.getElementById("kotak-odontogram"+ no_gigi_min).classList="POB-PON-bawah"; 
									} 
								}
							}
						}
								

								

						for(i=0;i<=text_kode_arr.length; i++){
							while (arr_info_text_value.indexOf(text_kode_arr[i]) !== -1) {
								arr_info_text_value.splice(arr_info_text_value.indexOf(text_kode_arr[i]), 1)
							}
						}

						for(i = 0; i <= arr_info_num.length - 1; i++){
							// console.log(arr_info_value);
							arr_info_value[i] = arr_info_value[i] + "_" + arr_info_num[i];
						}

						// console.log(test);  
						arr_info_endl = arr_info_text_value.join(",\n");
						arr_info = arr_info_value.join(",");

						if (arr_info == '') {
							$('#info-odontogram' + no_gigi).html('&nbsp;');
						}
						$('#info-odontogram' + no_gigi).html(arr_info_endl);
						$('#info_value_kumpulan_' + no_gigi).val(arr_info);

						for(i = 0; i <= arr_data.length; i++){
							$('#btn_' + arr_data[i]).css("background-color", "rgba(0, 173, 132, 0.7) ");
						}
					}
				}

			}


		});
	});

  function show_print_rm(idpoliqueue){ 
  	// alert(id+examdate+idrm);
	url="adm-faskes/setting_rm/print_rm_datapasien/"+idpoliqueue; 

	newwindow=window.open(url,'printing','height=auto,width=auto');
	if (window.focus) {newwindow.focus()}
	return false;
	/*$.get(url, function(data, status){

	});*/
}

function show_print_rm_anamnesa(){ 
  	// alert(id+examdate+idrm);
	url="adm-faskes/setting_rm/print_rm_anamnesa/"+id_screening; 

	newwindow=window.open(url,'printing','height=auto,width=auto');
	if (window.focus) {newwindow.focus()}
	return false;
	/*$.get(url, function(data, status){

	});*/
}

function show_print_rm_diagnosa(){ 
  	// alert(id+examdate+idrm);
	url="adm-faskes/setting_rm/print_rm_diagnosa/"+id_anamnesa; 

	newwindow=window.open(url,'printing','height=auto,width=auto');
	if (window.focus) {newwindow.focus()}
	return false;
	/*$.get(url, function(data, status){

	});*/
}

function show_print_rm_resep(){ 
  	// alert(id+examdate+idrm);
	url="adm-faskes/setting_rm/print_rm_resep/"+id_anamnesa; 

	newwindow=window.open(url,'printing','height=auto,width=auto');
	if (window.focus) {newwindow.focus()}
	return false;
	/*$.get(url, function(data, status){

	});*/
}

function show_print_rm_laboratorium(){ 
  	// alert(id+examdate+idrm);
	url="adm-faskes/setting_rm/print_rm_laboratorium/"+id_anamnesa; 

	newwindow=window.open(url,'printing','height=auto,width=auto');
	if (window.focus) {newwindow.focus()}
	return false;
	/*$.get(url, function(data, status){

	});*/
}

function show_print_rm_tindakan(){ 
  	// alert(id+examdate+idrm);
	url="adm-faskes/setting_rm/print_rm_tindakan/"+id_anamnesa; 

	newwindow=window.open(url,'printing','height=auto,width=auto');
	if (window.focus) {newwindow.focus()}
	return false;
	/*$.get(url, function(data, status){

	});*/
}

function show_print_rm_all(){ 
  	// alert(id+examdate+idrm);
	url="adm-faskes/setting_rm/print_rm_all/"+id_poliqueue+"/"+id_rm; 

	newwindow=window.open(url,'printing','height=auto,width=auto');
	if (window.focus) {newwindow.focus()}
	return false;
	/*$.get(url, function(data, status){

	});*/
}

</script>
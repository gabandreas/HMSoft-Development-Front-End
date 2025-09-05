<x-dokter.template />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.css">

<style>
    .page-item.active a.page-link {
        z-index: 1;
        color: #fff;
        background-color: rgba(0, 173, 132, 0.8);
        border-color: rgba(0, 173, 132, 0.8);
    }

    a,
    a:hover,
    a:focus {
        color: inherit;
        text-decoration: none;
        transition: all 0.3s;
    }

    select.select-option:enabled {
        background: #fff;
    }

    select.select-option:disabled {
        background: #E1E8E8;
    }
</style>

<style type="text/css">
    .modal {
        overflow: auto !important;
    }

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
        background-color: rgba(0, 173, 132, 1);
        color: #fff;
        text-align: left;
        padding: 10px;
    }

    .btn-gigi {
        border: 2px solid rgba(0, 173, 132, 1) !important;
        border-bottom-color: coral border-radius: 2px;
        width: 95px;
        margin: 2px;
    }

    .info-odontogram {
        text-align: center;
        color: rgb(139, 0, 0, 1);
        font-size: 10px;
        display: block;
    }

    .btn-submit:hover {
        background-color: rgba(123, 104, 238, 1);
    }

    .row-odontogram {
        display: block;
        padding-left: 5px;
        padding-right: 5px;
    }

    .odontogram {
        display: inline-block;
        width: 55px;
    }

    .kotak-odontogram {
        border: 1px solid rgba(0, 173, 132, 1);
        color: rgba(0, 173, 132, 1);
        display: inline-block;
        width: 45px;
        height: 45px;
        background-image: url("/assets/css-dokter/assets/icons/img-odontogram.jpg") !important;
        /* background-image: url("https://cdn.onlinewebfonts.com/svg/img_332037.png") !important; */
        background-repeat: no-repeat;
        background-size: 100% 100%;
        background-position: 50% 45%;
        margin-top: 10px;
        margin-left: 5px;
        margin-right: 5px;
    }

    .desc-odontogram {
        text-align: center;
        color: #696969;
    }

    .well-modal .row-odontogram a {
        text-decoration: none;
    }

    .well-modal .row-odontogram a:hover {
        -webkit-filter: drop-shadow(0px 5px 15px rgba(0, 0, 0, 0.7607843137254902));
        filter: drop-shadow(0px 5px 15px rgba(0, 0, 0, 0.7607843137254902));
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" />
<!-- <link rel="stylesheet" type="text/css" href="assets/css-dokter/dashboard.css"> -->
<link rel="stylesheet" type="text/css" href="assets/bootstrap/css/bootstrap.min.css">
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet" media="screen" />
<link rel="stylesheet" href="assets/css-dokter/style-carousel-line.css">
<link rel="stylesheet" href="assets/css-dokter/mbr-additional.css" type="text/css">


<!-- Page Content -->
<div class="container-fluid">
    <div class="dashboard">
        <div class="dashboard-background-dashboard">
            <div class="clearfix-75"></div>

            <div class="rectangle-11">
                <div class="judul-utama"><span class="judul-utama-weight">RIWAYAT PEMERIKSAAN RAWAT JALAN</span></div>
                <div class="row text-center">
                    <div class="col-md-12">
                        <!-- <a href="('dokter/riwayat_pemeriksaan/rawatjalan'); ?>" class="btn btn-default btn-lg active"> <span class="text-white"> RAWAT JALAN </span></a>
                        <a href="('dokter/riwayat_pemeriksaan/rawatinap'); ?>" class="btn btn-default btn-lg"> RAWAT INAP</a> -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="clearfix-75"></div>
                        <div class="row">
                        <div class="col-lg-5 offset-lg-1">
                                <div class="form-group row">
                                    <div class="col-sm-4 label-form no-padding">NO.KK</div>
                                    <div class="col-sm-8 value-antrian no-padding">
                                        {{ !empty($pasien['kkNumber']) ? $pasien['kkNumber'] : '-' }}
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-4 label-form no-padding">NO.RM LAMA</div>
                                    <div class="col-sm-8 value-antrian no-padding">
                                        {{ !empty($data['pasien']['oldMedicalRecord']) ? $data['pasien']['oldMedicalRecord'] : '-' }}
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-4 label-form no-padding">NO.RM</div>
                                    <div class="col-sm-8 value-antrian no-padding">
                                        {{ !empty($data['pasien']['medicalRecord']) ? $data['pasien']['medicalRecord'] : '-' }}
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-4 label-form no-padding">NO.PENJAMIN</div>
                                    <div class="col-sm-8 value-antrian no-padding">
                                        {{ !empty($data['pasien']['insuranceNumber']) ? $data['pasien']['insuranceNumber'] : '-' }}
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-4 label-form no-padding">NAMA PASIEN</div>
                                    <div class="col-sm-8 value-antrian no-padding">
                                        {{ !empty($data['pasien']['patientName']) ? $data['pasien']['patientName'] : '-' }}
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-4 label-form no-padding">TEMPAT LAHIR</div>
                                    <div class="col-sm-8 value-antrian no-padding">
                                        {{ !empty($data['pasien']['birthPlace']) ? $data['pasien']['birthPlace'] : '-' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-5">
                                <div class="form-group row">
                                    <div class="col-sm-4 label-form no-padding">UMUR</div>
                                    <div class="col-sm-8 value-antrian no-padding">
                                            {{ !empty($ageYears) ? $ageYears : '-' }} Tahun  
                                            {{ !empty($ageMonths) ? $ageMonths : '-' }} Bulan
                                            {{ !empty($ageDays) ? $ageDays : '-' }} Hari
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-4 label-form no-padding">JENIS KELAMIN</div>
                                    <div class="col-sm-8 value-antrian no-padding">
                                         {{!empty($data['pasien']['gender']) ? $data['pasien']['gender'] : '-'}}                                     </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-4 label-form no-padding">GOLONGAN DARAH</div>
                                    <div class="col-sm-8 value-antrian no-padding">
                                         {{!empty($data['pasien']['bloodType']) ? $data['pasien']['bloodType'] : '-'}}
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-4 label-form no-padding">TANGGAL LAHIR</div>
                                    <div class="col-sm-8 value-antrian no-padding">
                                        {{!empty($data['pasien']['birthDate']) ? $data['pasien']['birthDate'] : '-'}}
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-4 label-form no-padding">ALAMAT PASIEN</div>
                                    <div class="col-sm-8 value-antrian no-padding">
                                        {{!empty($data['pasien']['address']) ? $data['pasien']['address'] : '-'}}
                                    </div>
                                </div>
                            </div>
                            <!--end col-lg-5-->
                        </div>
                        <div class="row">
                            <div class="col-lg-5 offset-lg-1">
                                <h5 class="notification">RIWAYAT PASIEN</h5>
                                <div class="table-resposive">
                                    <table class="table table-hover tabel-jadwal-kontrol">
                                        <thead class="thead-tosca">
                                            <tr>
                                                <!-- <th scope="col">JENIS RIWAYAT</th> -->
                                                <th scope="col">NAMA RIWAYAT</th>
                                                <th scope="col">TANGGAL</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                                    @if (!empty($data['riwayat_penyakit']))
                                                        @foreach ($data['riwayat_penyakit'] as  $row)
                                                        <tr>
                                                            <td style="white-space: nowrap;">{{ $row['disease']?? '-' }}</td>
                                                            <td style="white-space: nowrap;">{{ $row['createdDate'] }}</td>
                                                        </tr>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td colspan="9" style="text-align: center;">No data available in table</td> {{-- Ganti '10' dengan jumlah kolom yang ada --}}
                                                        </tr>
                                                    @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-lg-5">
                                <h5 class="notification">ALERGI PASIEN</h5>
                                <div class="table-resposive">


                                    <table class="table table-hover tabel-jadwal-kontrol">
                                        <thead class="thead-tosca">
                                            <tr>
                                               <!--  <th scope="col">JENIS ALERGI</th> -->
                                                <th scope="col">NAMA ALERGI</th>
                                                <th scope="col">TANGGAL</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                                    @if (!empty($data['riwayat_alergi']))
                                                        @foreach ($data['riwayat_alergi'] as  $row)
                                                        <tr>
                                                            <td style="white-space: nowrap;">{{ $row['allergy'] ?? '-' }}</td>
                                                            <td style="white-space: nowrap;">{{ $row['createdDate'] }}</td>
                                                        </tr>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td colspan="9" style="text-align: center;">No data available in table</td> {{-- Ganti '10' dengan jumlah kolom yang ada --}}
                                                        </tr>
                                                    @endif
                                        </tbody>
                                    </table>

                                </div>
                            </div>

                        </div>
                        <!--end row-->


                    </div>
                    <!--div col-lg-12-->
                </div>
                <!--end row-->
                <!-- <div class="box" style="padding: 0px 50px 0px 50px;"> -->
                <div class="container">

                    <div class="row">
                        <div class="col-lg-12">

                            <div class="group-49">
                                <div class="row mb-3">
                                    <div class="col-lg-12" style="padding: 0px 8px 0 8px;">
                                        <div class="row mb-3">
                                            <div class="col-lg-4" style="padding-left: 0;">
                                                <input class="form-control" name="cari" id="cari" placeholder="Cari" type="text">
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="listpasien" class="table table-hover tabel-jadwal-kontrol">
                                                <thead class="thead-tosca">
                                                    <tr>
                                                        <th scope="col">#</th>
                                                        <th scope="col">TGL PEMERIKSAAN</th>
                                                        <th scope="col">POLI</th>
                                                        <th scope="col">NAMA DOKTER</th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if (!empty($object))
                                                        @foreach ($object as  $row)
                                                        <tr>
                                                            <td scope="row">{{ $loop->iteration }}</th> {{-- Untuk nomor urut --}}
                                                            <td style="white-space: nowrap;">{{ $row['examDate'] }}</td>
                                                            <td style="white-space: nowrap;">{{ $row['poliName'] }}</td>
                                                            <td style="white-space: nowrap;">{{ $row['doctorName'] }}</td>
                                                        </tr>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td colspan="9" style="text-align: center;">No data available in table</td> {{-- Ganti '10' dengan jumlah kolom yang ada --}}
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
    </div>
</div>

<div class="rectangle-20">
    <div class="row">
        <div class="col-lg-12">
            <marquee>
                <?php
                if (!empty($runtxt)) {
                    $i = 1;
                    foreach ($runtxt as $row) {
                        // print_r($row);
                        $poliId = $row->poliId;
                        $poliName = $row->poliName;
                        $totalantrian = $row->total;
                        $doctorSchedule = $row->doctorSchedule;

                        if (!empty($poliName) || !empty($totalantrian)) {
                ?>
                            <ul class="marqueez">
                                <!-- <li>- Antrian Poli  !empty($poliName) ? $poliName : '-' ?> :  !($totalantrian) ? $totalantrian : '-'; ?></li> -->
                                <li>- Antrian Poli  $poliName; ?> :  $totalantrian; ?></li>
                            </ul>
                <?php
                        }
                    }
                } else {
                    echo '<ul class="marqueez"> <li class="text-danger"> Tidak terdapat data count antrian poli! </li> </ul>';
                }
                ?>
                <!-- <ul class="marqueez">
                    <li>- Antrian Poli Umum 20</li>
                    <li>- Antrian Poli Gigi 18</li>
                    <li>- Antrian Poli KIA 15</li>
                    <li>- Antrian Poli MTBS 6</li>
                </ul> -->
            </marquee>
        </div>
    </div>
</div>


<!-- Modal -->
<div class="modal fade modal-pemeriksaan modal-lg-amnanesa" data-backdrop="false">
    <div class="modal-dialog modal-full">

        <div class="modal-content content-full">
            <div class="modal-body">
                <button type="button" class="close" data-dismiss="modal"><i class="fa fa-times-circle"></i> </button>
                <h4 class="modal-title">DAFTAR PEMERIKSAAN</h4>

                <div class="row group-37">
                    <div class="col-lg-10 offset-lg-1">
                        <section class="clients cid-rlf2J1Xqlt" id="clients01-6u">

                            <div class="carousel slide" data-ride="carousel" role="listbox" data-interval="false">
                                <div class="carousel-inner" data-visible="5">
                                    <div class="carousel-item ">
                                        <div class="media-container-row">
                                            <div class="col-md-12">
                                                <div class="wrap-img ">
                                                    <input type="hidden" id="poliQueueId">
                                                    <button class="btn-success-periksa" onclick="show_page('skrining')">SKRINING</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="carousel-item ">
                                        <div class="media-container-row">
                                            <div class="col-md-12">
                                                <div class="wrap-img ">
                                                    <button class="btn-success-periksa" onclick="show_page('amnanesa')">ANAMNESA</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="carousel-item ">
                                        <div class="media-container-row">
                                            <div class="col-md-12">
                                                <div class="wrap-img ">
                                                    <button class="btn-success-periksa" onclick="show_page('diagnosa')">DIAGNOSA</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                      <div class="carousel-item ">
                                        <div class="media-container-row">
                                            <div class="col-md-12">
                                                <div class="wrap-img ">
                                                    <button class="btn-success-periksa" onclick="show_page('tindakan')">TINDAKAN</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="carousel-item ">
                                        <div class="media-container-row">
                                            <div class="col-md-12">
                                                <div class="wrap-img ">
                                                    <button class="btn-success-periksa" onclick="show_page('resep')">RESEP</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="carousel-item ">
                                        <div class="media-container-row">
                                            <div class="col-md-12">
                                                <div class="wrap-img ">

                                                    <button class="btn-success-periksa" onclick="show_page('odontogram')">ODONTOGRAM</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="carousel-item ">
                                        <div class="media-container-row">
                                            <div class="col-md-12">
                                                <div class="wrap-img ">
                                                    <button class="btn-success-periksa" onclick="show_page('laboratorium')">LABORATORIUM</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div> -->
                                  
                                </div>
                                <div class="carousel-controls">
                                    <a data-app-prevent-settings="" class="carousel-control carousel-control-prev" role="button" data-slide="prev">
                                        <i class="fa fa-chevron-left"></i>
                                        <!-- <span aria-hidden="true" class="mbri-left mbr-iconfont"></span> -->
                                        <span class="sr-only">Previous</span>
                                    </a>
                                    <a data-app-prevent-settings="" class="carousel-control carousel-control-next" role="button" data-slide="next"><i class="fa fa-chevron-right"></i>
                                        <!--  <span aria-hidden="true" class="mbri-right mbr-iconfont"></span> -->
                                        <span class="sr-only">Next</span>
                                    </a>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

                <div class="other-page show-skrining">

                    <div class="row group-37">


                        <div class="col-lg-10 offset-lg-1">
                            <div class="well-modal">

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="col-lg-6 no-padding">
                                                <div class="form-group row">
                                                    <div class="text-informasi">INFORMASI PENDAFTARAN</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-4 label-form no-padding">POLI</div>
                                            <div class="col-sm-8 value-antrian no-padding">
                                                <span id="informasi_poli"></span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-4 label-form no-padding">KUNJUNGAN</div>
                                            <div class="col-sm-8 value-antrian no-padding">
                                                <span id="informasi_kunjungan"></span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-4 label-form no-padding">KEADAAN/KELAINAN PASIEN</div>
                                            <div class="col-sm-8 value-antrian no-padding">
                                                <span id="informasi_keadaan"></span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-4 label-form no-padding">STATUS</div>
                                            <div class="col-sm-8 value-antrian no-padding">
                                                <span id="informasi_status"></span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-4 label-form no-padding">RUJUKAN DARI</div>
                                            <div class="col-sm-8 value-antrian no-padding">
                                                <span id="informasi_rujukan"></span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-4 label-form no-padding">NAMA PERUJUK</div>
                                            <div class="col-sm-8 value-antrian no-padding">
                                                <span id="informasi_namarujukan"></span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-4 label-form no-padding">CATATAN</div>
                                            <div class="col-sm-8 value-antrian no-padding">
                                                <span id="informasi_catatan"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="col-lg-6 no-padding">
                                                <div class="form-group row">
                                                    <div class="text-informasi">INFORMASI PENANGGUNG JAWAB</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-4 label-form no-padding">NAMA</div>
                                            <div class="col-sm-8 value-antrian no-padding">
                                                <span id="informasi_pj"></span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-4 label-form no-padding">HUBUNGAN</div>
                                            <div class="col-sm-8 value-antrian no-padding">
                                                <span id="informasi_pj_hubungan"></span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-4 label-form no-padding">NO. HANDPHONE</div>
                                            <div class="col-sm-8 value-antrian no-padding">
                                                <span id="informasi_pj_phone"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>



                            </div>
                            <!--end well modal-->
                        </div>
                        <!--end col-lg-5-->

                        <div class="col-lg-5 offset-lg-1">
                            <div class="well-modal">
                                <div class="text-informasi">TENAGA MEDIS</div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label class="label-form  no-padding">NAMA DOKTER</label>
                                                <input type="text" readonly="readonly" class="nama_dokter form-control">

                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label class="label-form  no-padding">NAMA PERAWAT/BIDAN</label>
                                                <input type="text" readonly="readonly" class="nama_perawat form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-informasi">TEKANAN DARAH & IMT</div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label class="label-form  no-padding">TINGGI BADAN</label>
                                                <input type="text" name="tinggi_badan" class="form-control" required="required" id="tinggi_badan" readonly="readonly">

                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label class="label-form  no-padding">BERAT BADAN</label>
                                                <input type="text" name="berat_badan" class="form-control" required="required" id="berat_badan" readonly="readonly">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label class="label-form  no-padding">LINGKAR PERUT</label>
                                                <input type="text" name="lingkar_perut" class="form-control" required="required" id="lingkar_perut" readonly="readonly">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label class="label-form  no-padding">SISTOLE</label>
                                                <input type="text" name="sistole" class="form-control" required="required" id="sistole" readonly="readonly">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label class="label-form  no-padding">DIASTOLE</label>
                                                <input type="text" name="diastole" class="form-control" required="required" id="diastole" readonly="readonly">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="well-modal">
                                <div class="text-informasi">WAWANCARA</div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label class="label-form  no-padding">MEROKOK</label>
                                            </div>
                                            <div class="form-group col-md-4 text-radio">
                                                <input type="radio" name="wawancara_merokok" value="Ya (Aktif)" id="rokok_aktif" class="wawancara_merokok"> YA (AKTIF)
                                            </div>
                                            <div class="form-group col-md-4 text-radio">
                                                <input type="radio" name="wawancara_merokok" value="Ya (Pasif)" id="rokok_pasif" class="wawancara_merokok"> YA (PASIF)
                                            </div>
                                            <div class="form-group col-md-4 text-radio">
                                                <input type="radio" name="wawancara_merokok" value="Tidak" checked="checked" id="rokok_tidak" class="wawancara_merokok"> TIDAK
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label class="label-form  no-padding">KURANG AKTIVITAS FISIK</label>
                                            </div>
                                            <div class="form-group col-md-6 text-radio">
                                                <input type="radio" name="wawancara_aktivitas_fisik" value="Ya" id="aktivitas_ya" class="wawancara_aktivitas_fisik"> YA (<3 KALI PERMINGGU) </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="wawancara_aktivitas_fisik" value="Tidak" checked="checked" id="aktivitas_tidak" class="wawancara_aktivitas_fisik"> TIDAK (>3 KALI PERMINGGU)
                                                    </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-12">
                                                    <label class="label-form  no-padding">KONSUMSI BUAH DAN SAYUR</label>
                                                </div>
                                                <div class="form-group col-md-6 text-radio">
                                                    <input type="radio" name="wawancara_konsumsi_buahsayur" value="Ya" id="konsumsi_ya" class="wawancara_konsumsi_buahsayur"> YA (<5 PORSI PERHARI) </div>
                                                        <div class="form-group col-md-6 text-radio">
                                                            <input type="radio" name="wawancara_konsumsi_buahsayur" value="Tidak" checked="checked" id="konsumsi_tidak" class="wawancara_konsumsi_buahsayur"> TIDAK (>5 PORSI PERHARI)
                                                        </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">KONSUMSI ALKOHOL</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="wawancara_konsumsi_alkohol" value="Ya" value="alkohol_ya" class="wawancara_konsumsi_alkohol"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="wawancara_konsumsi_alkohol" value="Tidak" checked="checked" id="alkohol_tidak" class="wawancara_konsumsi_alkohol"> TIDAK
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">PEMERIKSAAN</div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">GULA</label>
                                                    </div>

                                                    <div class="form-group col-md-12 text-radio">
                                                        <input type="text" name="pemeriksaan_guladarah" class="form-control" id="pemeriksaan_guladarah" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">KOLESTEROL</label>
                                                    </div>
                                                    <div class="form-group col-md-12 text-radio">
                                                        <input type="text" name="pemeriksaan_kolesterol" class="form-control" id="pemeriksaan_kolesterol" readonly="readonly">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">BENJOLAN PAYUDARA</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="benjolan_payudara" value="Ya" id="benjolan_payudara_ya" class="benjolan_payudara"> DITEMUKAN
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="benjolan_payudara" value="Tidak" checked="checked" id="benjolan_payudara_tidak" class="benjolan_payudara"> TIDAK TITEMUKAN
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">RUJUK FKTP</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="rujuk_fktp" value="Ya" id="rujuk_fktp_ya" class="rujuk_fktp"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="rujuk_fktp" value="Tidak" checked="checked" id="rujuk_fktp_tidak" class="rujuk_fktp"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">GANGGUAN PENGLIHATAN</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="gangguan_penglihatan" value="Ya" id="gangguan_penglihatan_ya" class="gangguan_penglihatan"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="gangguan_penglihatan" value="Tidak" checked="checked" id="gangguan_penglihatan_tidak" class="gangguan_penglihatan"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">GANGGUAN PENDENGARAN</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="gangguan_pendengaran" value="Ya" id="gangguan_pendengaran_ya" class="gangguan_pendengaran"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="gangguan_pendengaran" value="Tidak" checked="checked" id="gangguan_pendengaran_tidak" class="gangguan_pendengaran"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">EDUKASI</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="edukasi" value="Ya" id="edukasi_ya" class="edukasi"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="edukasi" value="Tidak" checked="checked" id="edukasi_tidak" class="edukasi"> TIDAK
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row group-37">
                                <div class="col-lg-5 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">RIWAYAT PTM PADA DIRI SENDIRI</div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">PENYAKIT DIABETES</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_diabetes_diri" value="Ya" id="penyakit_diabetes_diri_ya" class="penyakit_diabetes_diri"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_diabetes_diri" value="Tidak" checked="checked" id="penyakit_diabetes_diri_tidak" class="penyakit_diabetes_diri"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">PENYAKIT JANTUNG</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_jantung_diri" value="Ya" id="penyakit_jantung_diri_ya" class="penyakit_jantung_diri"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_jantung_diri" value="Tidak" checked="checked" id="penyakit_jantung_diri_tidak" class="penyakit_jantung_diri"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">PENYAKIT ASMA</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_asma_diri" value="Ya" id="penyakit_asma_diri_ya" class="penyakit_asma_diri"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_asma_diri" value="Tidak" checked="checked" id="penyakit_asma_diri_ya" class="penyakit_asma_diri"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">KOLESTEROL TINGGI</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="kolestrol_tinggi_diri" value="Ya" id="kolestrol_tinggi_diri_ya" class="kolestrol_tinggi_diri"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="kolestrol_tinggi_diri" value="Tidak" checked="checked" id="kolestrol_tinggi_diri_tidak" class="kolestrol_tinggi_diri"> TIDAK
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">PENYAKIT HIPERTENSI</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_hipertensi_diri" value="Ya" id="penyakit_hipertensi_diri_ya" class="penyakit_hipertensi_diri"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_hipertensi_diri" value="Tidak" checked="checked" id="penyakit_hipertensi_diri_tidak" class="penyakit_hipertensi_diri"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">PENYAKIT STROKE</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_strok_diri" value="Ya" id="penyakit_strok_diri_ya" class="penyakit_strok_diri"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_strok_diri" value="Tidak" checked="checked" id="penyakit_strok_diri_tidak" class="penyakit_strok_diri"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">PENYAKIT KANKER</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_kanker_diri" value="Ya" id="penyakit_kanker_diri_ya" class="penyakit_kanker_diri"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_kanker_diri" value="Tidak" checked="checked" id="penyakit_kanker_diri_tidak" class="penyakit_kanker_diri"> TIDAK
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="well-modal">
                                        <div class="text-informasi">RIWAYAT PTM PADA KELUARGA</div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">PENYAKIT DIABETES</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_diabetes_keluarga" value="Ya" id="penyakit_diabetes_keluarga_ya" class="penyakit_diabetes_keluarga"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_diabetes_keluarga" value="Tidak" checked="checked" id="penyakit_diabetes_keluarga_tidak" class="penyakit_diabetes_keluarga"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">PENYAKIT JANTUNG</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_jantung_keluarga" value="Ya" id="penyakit_jantung_keluarga_ya" class="penyakit_jantung_keluarga"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_jantung_keluarga" value="Tidak" checked="checked" id="penyakit_jantung_keluarga_tidak" class="penyakit_jantung_keluarga"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">PENYAKIT ASMA</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_asma_keluarga" value="Ya" id="penyakit_asma_keluarga_ya" class="penyakit_asma_keluarga"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_asma_keluarga" value="Tidak" checked="checked" id="penyakit_asma_keluarga_ya" class="penyakit_asma_keluarga"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">KOLESTROL TINGGI</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="kolestrol_tinggi_keluarga" value="Ya" id="kolestrol_tinggi_keluarga_ya" class="kolestrol_tinggi_keluarga"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="kolestrol_tinggi_keluarga" value="Tidak" checked="checked" id="kolestrol_tinggi_keluarga_tidak" class="kolestrol_tinggi_keluarga"> TIDAK
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">PENYAKIT HIPERTENSI</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_hipertensi_keluarga" value="Ya" id="penyakit_hipertensi_keluarga_ya" class="kolestrol_tinggi_keluarga"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_hipertensi_keluarga" value="Tidak" checked="checked" id="penyakit_hipertensi_keluarga_tidak" class="kolestrol_tinggi_keluarga"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">PENYAKIT STROKE</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_strok_keluarga" value="Ya" id="penyakit_strok_keluarga_ya" class="penyakit_strok_keluarga"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_strok_keluarga" value="Tidak" checked="checked" id="penyakit_strok_keluarga_tidak" class="penyakit_strok_keluarga"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">PENYAKIT KANKER</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_kanker_keluarga" value="Ya" id="penyakit_kanker_keluarga_ya" class="penyakit_kanker_keluarga"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="penyakit_kanker_keluarga" value="Tidak" checked="checked" id="penyakit_kanker_keluarga_tidak" class="penyakit_kanker_keluarga"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">BENJOLAN PAYUDARA</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="benjolan_payudara_keluarga" value="Ya" id="benjolan_payudara_keluarga_ya" class="benjolan_payudara_keluarga"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="benjolan_payudara_keluarga" value="Tidak" checked="checked" id="benjolan_payudara_keluarga_tidak" class="benjolan_payudara_keluarga"> TIDAK
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row group-37">
                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">TINDAKAN DARAH & IMT</div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group row">
                                                    <div class="col-sm-4 label-form no-padding">DIAGNOSA 1</div>
                                                    <div class="col-sm-8 value-antrian no-padding">
                                                        <input type="text" name="diagnosa1" class="form-control" id="diagnosa1" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <div class="col-sm-4 label-form no-padding">DIAGNOSA 2</div>
                                                    <div class="col-sm-8 value-antrian no-padding">
                                                        <input type="text" name="diagnosa2" class="form-control" id="diagnosa2" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <div class="col-sm-4 label-form no-padding">DIAGNOSA 3</div>
                                                    <div class="col-sm-8 value-antrian no-padding">
                                                        <input type="text" name="diagnosa3" class="form-control" id="diagnosa3" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <div class="col-sm-4 label-form no-padding">DIAGNOSA 4</div>
                                                    <div class="col-sm-8 value-antrian no-padding">
                                                        <input type="text" name="diagnosa4" class="form-control" id="diagnosa4" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <div class="col-sm-4 label-form no-padding">DIAGNOSA 5</div>
                                                    <div class="col-sm-8 value-antrian no-padding">
                                                        <input type="text" name="diagnosa5" class="form-control" id="diagnosa5" readonly="readonly">
                                                    </div>
                                                </div>


                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">RIWAYAT PEMERIKSAAN IVA</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="riwayat_periksa_iva" value="Ya" id="riwayat_periksa_iva_ya" class="riwayat_periksa_iva"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="riwayat_periksa_iva" value="Tidak" checked="checked" id="riwayat_periksa_iva_tidak" class="riwayat_periksa_iva"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">HASIL PERIKSA IVA</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="hasil_periksa_iva" value="Ya" id="hasil_periksa_iva_ya" class="hasil_periksa_iva"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="hasil_periksa_iva" value="Tidak" checked="checked" id="hasil_periksa_iva_tidak" class="hasil_periksa_iva"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">PAP SMEAR</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="pap_smear" value="Ya" id="pap_smear_ya" class="pap_smear"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="pap_smear" value="Tidak" checked="checked" id="pap_smear_tidak" class="pap_smear"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">KRIOTERAPI</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="krioterapi" value="Ya" id="krioterapi_ya" class="krioterapi"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="krioterapi" value="Tidak" checked="checked" id="krioterapi_tidak" class="krioterapi"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">RUJUKAN RS</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="rujukan_rs" value="Ya" id="rujukan_rs_ya" class="rujukan_rs"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="rujukan_rs" value="Tidak" checked="checked" id="rujukan_rs_tidak" class="rujukan_rs"> TIDAK
                                                    </div>
                                                </div>


                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end show-skrining-->




                        <div class="other-page show-amnanesa" style="display: none">

                            <div class="row group-37">
                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="row">
                                            <div class="col-lg-12 notif-amnanesa">
                                            </div>
                                        </div>
                                        <div class="text-informasi">ANAMNESA</div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group row">
                                                    <div class="col-sm-4 label-form no-padding">NAMA DOKTER</div>
                                                    <div class="col-sm-8 value-antrian no-padding">
                                                        <input type="text" readonly="readonly" class="nama_dokter form-control" readonly="readonly">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <div class="col-sm-4 label-form no-padding">KELUHAN UTAMA</div>
                                                    <div class="col-sm-8 value-antrian no-padding">
                                                        <textarea class="form-group col-sm-11" name="keluhan_utama" id="amnanesa_keluhan_utama" required="required" readonly="readonly"></textarea>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group row">
                                                    <div class="col-sm-4 label-form no-padding">NAMA PERAWAT/BIDAN</div>
                                                    <div class="col-sm-8 value-antrian no-padding">
                                                        <input type="text" readonly="readonly" class="nama_perawat form-control" readonly="readonly">

                                                    </div>
                                                </div>

                                                <div class="form-group row">

                                                    <div class="col-sm-4 label-form no-padding">KELUHAN TAMBAHAN</div>
                                                    <div class="col-sm-8 value-antrian no-padding">
                                                        <textarea class="form-group col-sm-11" name="keluhan_tambahan" id="amnanesa_keluhan_tambahan" readonly="readonly"></textarea>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group row">
                                                    <div class="col-sm-2 label-form no-padding">LAMA SAKIT</div>


                                                    <div class="col-sm-1 value-antrian no-padding">
                                                        <input value="0" type="number" name="tahun" class="form-control" id="amnanesa_tahun" required="required" readonly="readonly">
                                                    </div>
                                                    <div class="col-sm-1 label-form no-padding"> TAHUN</div>

                                                    <div class="col-sm-1 value-antrian no-padding">
                                                        <input value="0" type="number" name="bulan" class="form-control" id="amnanesa_bulan" required="required" readonly="readonly">
                                                    </div>
                                                    <div class="col-sm-1 label-form no-padding"> BULAN</div>

                                                    <div class="col-sm-1 value-antrian no-padding">
                                                        <input value="0" type="number" name="hari" class="form-control" id="amnanesa_hari" required="required" readonly="readonly">

                                                    </div>
                                                    <div class="col-sm-1 label-form no-padding"> HARI</div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row group-37">

                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">PEMERIKSAAN FISIK</div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">PERIKSA FISIK</label>
                                                        <select name="periksa_fisik" class="form-control" id="amnanesa_periksa_fisik">
                                                            <option value="">Select</option>
                                                            <option value="Compos Mentis">Compos Mentis</option>
                                                            <option value="Somnolen">Somnolen</option>
                                                            <option value="Sopor">Sopor</option>
                                                            <option value="Coma">Coma</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <label class="label-form  no-padding">TINGGI BADAN</label>
                                                        <input type="number" class="form-control tinggi_badan" name="tinggi_badan" id="amnanesa_tinggi_badan" required="required" readonly="readonly">
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label class="label-form  no-padding">BERAT BADAN</label>
                                                        <input type="number" class="form-control berat_badan" name="berat_badan" id="amnanesa_berat_badan" required="required" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <label class="label-form  no-padding">SISTOLE</label>
                                                        <input type="number" class="form-control sistole" name="sistole" id="amnanesa_sistole" required="required" readonly="readonly">
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label class="label-form  no-padding">DIASTOLE</label>
                                                        <input type="number" class="form-control diastole" name="diastole" id="amnanesa_diastole" required="required" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <label class="label-form  no-padding">IMT</label>
                                                        <input type="text" class="form-control" name="imt" id="amnanesa_imt" readonly="readonly">
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label class="label-form  no-padding">HASIL IMT</label>
                                                        <input type="text" class="form-control" name="hasil_imt" id="amnanesa_hasil_imt" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <label class="label-form  no-padding">DETAK NADI</label>
                                                        <input type="number" class="form-control" name="detak_nadi" id="amnanesa_detaknadi" readonly="readonly">
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label class="label-form  no-padding">NAFAS</label>
                                                        <input type="text" class="form-control" name="nafas" id="amnanesa_nafas" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <label class="label-form  no-padding">SUHU</label>
                                                        <input type="number" class="form-control" name="suhu" id="amnanesa_suhu" value="37" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">AKTIFITAS FISIK</label>
                                                        <textarea name="amnanesa_aktivitas_fisik" class="form-control" id="amnanesa_aktivitas_fisik" readonly="readonly"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">STATUS HAMIL</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="amnanesa_status_hamil" value="Ya"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="amnanesa_status_hamil" value="Tidak" checked=""> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">DETAK JANTUNG</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="amnanesa_detak_jantung" value="Reguller" checked=""> REGULER
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="amnanesa_detak_jantung" value="Irreguler"> IRREGULER
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">TRIAGE</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="amnanesa_triage" value="Gawat"> GAWAT
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="amnanesa_triage" value="Gawat Darurat"> GAWAT DARURAT
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="amnanesa_triage" value="Tidak Gawat Darurat" checked="checked"> TIDAK GAWAT DARURAT
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="amnanesa_triage" value="Meninggal"> MENINGGAL
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">SKALA NYERI</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="skala_nyeri" value="Tidak Nyeri" checked="checked"> TIDAK NYERI
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="skala_nyeri" value="Ringan"> RINGAN
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="skala_nyeri" value="Sedang"> SEDANG
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="skala_nyeri" value="Berat"> BERAT
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col-lg-6-->
                                        </div>
                                    </div>
                                </div><!-- end col-lg-12-->
                            </div>
                            <div class="row group-37">
                                <div class="col-lg-5 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">RIWAYAT PENYAKIT</div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">RIWAYAT PENYAKIT SEKARANG (RPS)</label>
                                                        <input type="text" name="rps" class="form-control" id="amnanesa_rps" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">RIWAYAT PENYAKIT DAHULU (RPD)</label>
                                                        <input type="text" name="rpd" class="form-control" id="amnanesa_rpd" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">RIWAYAT PENYAKIT KELUARGA (RPK)</label>
                                                        <input type="text" name="rpk" class="form-control" id="amnanesa_rpk" readonly="readonly">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="well-modal">
                                        <div class="text-informasi">ALERGI PASIEN</div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">OBAT</label>
                                                        <input type="text" name="alergi_obat" class="form-control" id="amnanesa_alergi_obat" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">MAKANAN</label>
                                                        <input type="text" name="alergi_makanan" class="form-control" id="amnanesa_alergi_makanan" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">LAINNYA</label>
                                                        <input type="text" name="alargi_lain" class="form-control" id="amnanesa_alargi_lain" readonly="readonly">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row group-37">
                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">LAINNYA</div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">EDUKASI</label>
                                                        <input type="text" name="edukasi" class="form-control" id="amnanesa_edukasi" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">TERAPI</label>
                                                        <input type="text" name="terapi" class="form-control" id="amnanesa_terapi" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">RENCANA TINDAKAN</label>
                                                        <input type="text" name="rencana_tindakan" class="form-control" id="amnanesa_rencana_tindakan" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">DESKRIPSI ASKEP</label>
                                                        <input type="text" name="deskripsi_askep" class="form-control" id="amnanesa_deskripsi_askep" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">OBSERVASI</label>
                                                        <input type="text" name="observasi" class="form-control" id="amnanesa_observasi" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">BIOPSIKONSIAL</label>
                                                        <input type="text" name="biopsikonsial" class="form-control" id="amnanesa_biopsikonsial" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">KETERANGAN LAINNYA</label>
                                                        <input type="text" name="keterangan_lainnya" class="form-control" id="amnanesa_keterangan_lainnya" readonly="readonly">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">MEROKOK</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="amnanesa_merokok" value="Ya"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="amnanesa_merokok" value="Tidak" checked="checked"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">KONSUMSI ALKOHOL</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="amnanesa_konsumsi_alkohol" value="Ya"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="amnanesa_konsumsi_alkohol" value="Tidak" checked="checked"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">KONSUMSI BUAH DAN SAYUR</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="amnanesa_konsumsi_buahsayur" value="Ya"> YA
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="amnanesa_konsumsi_buahsayur" value="Tidak" checked="checked"> TIDAK
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">TIPE ASKEP</label>
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="tipe_askep" value="Teks"> Teks
                                                    </div>
                                                    <div class="form-group col-md-6 text-radio">
                                                        <input type="radio" name="tipe_askep" value="SOAP" checked="checked"> SOAP
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row group-37">
                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">ANATOMI TUBUH</div>
                                        <div class="row ">
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6 div-anatomi">
                                                <img class="imgtarget" id='theImg' src='assets/css-dokter/assets/anatomi.png'>
                                                <canvas id='myCanvas' class="myCanvas" width='500px' height='500px'></canvas>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                                                <div style="display: none" class="form-anatomi">
                                                    <div class="text-informasi">TAMBAH</div>

                                                    <div class="form-group">
                                                        <label class="label-form">Bagian Tubuh</label>
                                                        <input type="text" class="form-control" id="anatomi_bagian_tubuh" id="bagian_tubuh">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="label-form">Keterangan</label>
                                                        <textarea class="form-control" name="keterangan" placeholder="Keterangan" id="anatomi_keterangan"></textarea>
                                                        <input type="hidden" id="anatomi_x" />
                                                        <input type="hidden" id="anatomi_y" />
                                                    </div>
                                                    <div class="form-group">
                                                        <button type="button" class="btn btn-default" onclick="close_form()">Close</button>
                                                        <button type="button" class="btn btn-purple" onclick="return submit_data()">Simpan</button>
                                                    </div>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-hover tabel-jadwal-kontrol" id="tabel_anatomi">
                                                        <thead class="thead-tosca">
                                                            <tr>
                                                                <th scope="col">BAGIAN TUBUH</th>
                                                                <th scope="col">KETERANGAN</th>
                                                                <th scope="col">AKSI</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <!-- <tr class="tr-pemeriksaan" > 
                                          <td>PERUT</td>
                                          <td>SAKIT PERUT</td>
                                          <td class="text-center"><i class="fa fa-trash text-danger medium-icon" title="hapus"></i></td> 
                                        </tr> -->
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row group-37">
                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">KEADAAN FISIK</div>
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="Pemeriksaan Kulit" id="keadaan_fisik_kulit"> PEMERIKSAAN KULIT
                                                </div>

                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="Pemeriksaan Kuku" id="keadaan_fisik_kuku"> PEMERIKSAAN KUKU
                                                </div>

                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="Pemeriksaan Kepala" id="keadaan_fisik_kepala"> PEMERIKSAAN KEPALA
                                                </div>

                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="Pemeriksaan Wajah"> PEMERIKSAAN WAJAH
                                                </div>

                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="Pemeriksaan Mata"> PEMERIKSAAN MATA
                                                </div>

                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="Pemeriksaan Telinga"> PEMERIKSAAN TELINGA
                                                </div>

                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="Pemeriksaan Hidung sinus"> PEMERIKSAAN HIDUNG & SINUS
                                                </div>

                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="pemeriksaan Mulut Bibir"> PEMERIKSAAN MULUT & BIBIR
                                                </div>
                                            </div>
                                            <div class="col-lg-8">

                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="pemeriksaan Leher"> PEMERIKSAAN LEHER
                                                </div>
                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="Pemeriksaan Dada Punggung"> PEMERIKSAAN DADA DAN PUNGGUNG
                                                </div>

                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="pemeriksaan Kardiovaskuler"> PEMERIKSAAN KARDIOVASKULER
                                                </div>

                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="Pemeriksaan Dada Aksila"> PEMERIKSAAN DADA & AKSILA
                                                </div>

                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="Pemeriksaan Abdomen Perut"> PEMERIKSAAN ABODEMEN PERUT
                                                </div>

                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="Pemeriksaan Eksetermitas Atas"> PEMERIKSAAN EKSETERMITAS ATAS
                                                </div>

                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="Pemeriksaan Eksetermitas Bawah"> PEMERIKSAAN EKSETERMITAS BAWAH
                                                </div>

                                                <div class="form-group col-md-12 text-radio">
                                                    <input type="checkbox" name="keadaan_fisik[]" value="Pemeriksaan Genitalia Wanita"> PEMERIKSAAN GENITALIA WANITA
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!--end group-37-->
                            </form>
                        </div>
                        <!--end amnanesa-->
                        <div class="other-page show-diagnosa" style="display: none;">
                            <div class="row group-37">
                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">RIWAYAT PENYAKIT</div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="table-responsive">
                                                    <table style="width:100%" class="table table-hover tabel-jadwal-kontrol tabel_riwayat_penyakit">
                                                        <thead class="thead-tosca">
                                                            <tr>
                                                                <th scope="col">TANGGAL</th>
                                                                <th scope="col">(ICD-X) DIAGNOSA</th>
                                                                <th scope="col">KASUS DIAGNOSA</th>
                                                                <th scope="col">JENIS DIAGNOSA</th>
                                                                <th scope="col">WARNA</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end group-37-->

                            <div class="row group-37">
                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="row">
                                            <div class="col-lg-12 notif-diagnosa">
                                            </div>
                                        </div>
                                        <div class="text-informasi">DIAGNOSA</div>

                                        <div class="row">
                                            <div class="col-lg-12">

                                                <div class="table-responsive">

                                                    <table class="table table-hover tabel-jadwal-kontrol" id="table_diagnosa">
                                                        <thead class="thead-tosca">
                                                            <tr>
                                                                <th scope="col">NAMA DOKTER</th>
                                                                <th scope="col">NAMA PERAWAT</th>
                                                                <th scope="col">(ICD-X) </th>
                                                                <th scope="col">DIAGNOSA</th>
                                                                <th scope="col">KASUS</th>
                                                                <th scope="col">JENIS</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                        </tbody>
                                                    </table>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end show-diagnosa-->

                        <div class="other-page show-resep" style="display: none;">
                            <div class="row group-37">
                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">RIWAYAT PENYAKIT</div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="table-responsive">
                                                    <table style="width:100%" class="table table-hover tabel-jadwal-kontrol tabel_riwayat_penyakit">
                                                        <thead class="thead-tosca">
                                                            <tr>
                                                                <th scope="col">TANGGAL</th>
                                                                <th scope="col">(ICD-X) DIAGNOSA</th>
                                                                <th scope="col">KASUS DIAGNOSA</th>
                                                                <th scope="col">JENIS DIAGNOSA</th>
                                                                <th scope="col">WARNA</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row group-37">
                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">RESEP</div>
                                        <div class="col-lg-12">
                                            <div class="table-responsive">
                                                <table class="table table-hover tabel-jadwal-kontrol" id="tabel_tambah_resep">
                                                    <thead class="thead-tosca">
                                                        <tr>
                                                            <th scope="col">RACIKAN</th>
                                                            <th scope="col">QTY</th>
                                                            <th scope="col">NAMA OBAT</th>
                                                            <th scope="col">JUMLAH OBAT</th>
                                                            <th scope="col">SIGNA</th>
                                                            <th scope="col">ATURAN PAKAI</th>
                                                            <th scope="col">KETERANGAN</th>
                                                            <th scope="col">AKSI</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end group-37-->
                            <div class="row group-37">
                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">ALERGI OBAT</div>
                                        <div class="row">
                                            <div class="col-lg-12" id="resep_alergi_obat">
                                                <button class="btn-default btn-alergi">PARACETAMOL <i class="fa fa-times-circle text-danger"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            </form>

                        </div>
                        <!--end show-resep-->
                        <div class="other-page show-odontogram" style="display: none;">
                            <div class="row group-37">
                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">

                                        <div class="row">
                                            <div class="col-lg-12 notif-odontogram">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="row-odontogram">
                                                    <div class="col-lg-12 no-padding">
                                                        <?php
                                                        for ($i = 18; $i >= 11; $i -= 1) { ?>

                                                            <!-- <a href="javascript:periksa_gigi(' $i ?>')" class="gigi" id="gigi $i ?>"> -->
                                                            <a href="#" class="gigi" id="gigi $i ?>">
                                                                <div class="odontogram">
                                                                    <div class="kotak-odontogram" id="kotak-odontogram $i ?>"></div>

                                                                    <div class="desc-odontogram" id="desc-odontogram $i ?>"> $i ?></div>

                                                                    <div class="info-odontogram" id="info-odontogram $i ?>">&nbsp;</div>
                                                                    <input type="hidden" name="iddetail[]" id="info_value_iddetail_ $i ?>" value="0">
                                                                    <input type="hidden" name="kumpulan[]" id="info_value_kumpulan_ $i ?>">
                                                                    <input type="hidden" name="id[]" id="info_value_id_ $i ?>" value=" $i ?>">
                                                                    <input type="hidden" name="teethCondition[]" id="info_value_teethCondition_ $i ?>">
                                                                    <input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_ $i ?>">
                                                                    <input type="hidden" name="protesa[]" id="info_value_protesa_ $i ?>">
                                                                    <input type="hidden" name="restorasi[]" id="info_value_restoration_ $i ?>">
                                                                    <input type="hidden" name="otherCondition[]" id="info_value_otherCondition_ $i ?>">
                                                                </div>
                                                            </a>
                                                        <?php  }
                                                        ?>
                                                        <?php
                                                        for ($i = 21; $i <= 28; $i++) { ?>
                                                            <!-- <a href="javascript:periksa_gigi(' $i ?>')" class="gigi" id="gigi $i ?>"> -->
                                                            <a href="#" class="gigi" id="gigi $i ?>">
                                                                <div class="odontogram">
                                                                    <div class="kotak-odontogram" id="kotak-odontogram $i ?>"></div>

                                                                    <div class="desc-odontogram" id="desc-odontogram $i ?>"> $i ?></div>

                                                                    <div class="info-odontogram" id="info-odontogram $i ?>">&nbsp;</div>
                                                                    <input type="hidden" name="iddetail[]" id="info_value_iddetail_ $i ?>" value="0">
                                                                    <input type="hidden" name="kumpulan[]" id="info_value_kumpulan_ $i ?>">
                                                                    <input type="hidden" name="id[]" id="info_value_id_ $i ?>" value=" $i ?>">
                                                                    <input type="hidden" name="teethCondition[]" id="info_value_teethCondition_ $i ?>">
                                                                    <input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_ $i ?>">
                                                                    <input type="hidden" name="protesa[]" id="info_value_protesa_ $i ?>">
                                                                    <input type="hidden" name="restorasi[]" id="info_value_restoration_ $i ?>">
                                                                    <input type="hidden" name="otherCondition[]" id="info_value_otherCondition_ $i ?>">
                                                                </div>
                                                            </a>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                                <div class="row-odontogram">
                                                    <div class="col-lg-8 offset-lg-2 no-padding">
                                                        <?php
                                                        for ($i = 55; $i >= 51; $i -= 1) { ?>
                                                            <!-- <a href="javascript:periksa_gigi(' $i ?>')" class="gigi" id="gigi $i ?>"> -->
                                                            <a href="#" class="gigi" id="gigi $i ?>">
                                                                <div class="odontogram">
                                                                    <div class="kotak-odontogram" id="kotak-odontogram $i ?>"></div>

                                                                    <div class="desc-odontogram" id="desc-odontogram $i ?>"> $i ?></div>

                                                                    <div class="info-odontogram" id="info-odontogram $i ?>">&nbsp;</div>
                                                                    <input type="hidden" name="iddetail[]" id="info_value_iddetail_ $i ?>" value="0">
                                                                    <input type="hidden" name="kumpulan[]" id="info_value_kumpulan_ $i ?>">
                                                                    <input type="hidden" name="id[]" id="info_value_id_ $i ?>" value=" $i ?>">
                                                                    <input type="hidden" name="teethCondition[]" id="info_value_teethCondition_ $i ?>">
                                                                    <input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_ $i ?>">
                                                                    <input type="hidden" name="protesa[]" id="info_value_protesa_ $i ?>">
                                                                    <input type="hidden" name="restorasi[]" id="info_value_restoration_ $i ?>">
                                                                    <input type="hidden" name="otherCondition[]" id="info_value_otherCondition_ $i ?>">
                                                                </div>
                                                            </a>
                                                        <?php } ?>
                                                        <?php
                                                        for ($i = 61; $i <= 65; $i++) { ?>
                                                            <!-- <a href="javascript:periksa_gigi(' $i ?>')" class="gigi" id="gigi $i ?>"> -->
                                                            <a href="#" class="gigi" id="gigi $i ?>">
                                                                <div class="odontogram">
                                                                    <div class="kotak-odontogram" id="kotak-odontogram $i ?>"></div>

                                                                    <div class="desc-odontogram" id="desc-odontogram $i ?>"> $i ?></div>

                                                                    <div class="info-odontogram" id="info-odontogram $i ?>">&nbsp;</div>
                                                                    <input type="hidden" name="iddetail[]" id="info_value_iddetail_ $i ?>" value="0">
                                                                    <input type="hidden" name="kumpulan[]" id="info_value_kumpulan_ $i ?>">
                                                                    <input type="hidden" name="id[]" id="info_value_id_ $i ?>" value=" $i ?>">
                                                                    <input type="hidden" name="teethCondition[]" id="info_value_teethCondition_ $i ?>">
                                                                    <input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_ $i ?>">
                                                                    <input type="hidden" name="protesa[]" id="info_value_protesa_ $i ?>">
                                                                    <input type="hidden" name="restorasi[]" id="info_value_restoration_ $i ?>">
                                                                    <input type="hidden" name="otherCondition[]" id="info_value_otherCondition_ $i ?>">
                                                                </div>
                                                            </a>
                                                        <?php } ?>

                                                    </div>

                                                </div>
                                                <div class="row-odontogram">
                                                    <div class="col-lg-8 offset-lg-2 no-padding">
                                                        <?php
                                                        for ($i = 85; $i >= 81; $i -= 1) { ?>
                                                            <!-- <a href="javascript:periksa_gigi(' $i ?>')" class="gigi" id="gigi $i ?>"> -->
                                                            <a href="#" class="gigi" id="gigi $i ?>">
                                                                <div class="odontogram">
                                                                    <div class="kotak-odontogram" id="kotak-odontogram $i ?>"></div>

                                                                    <div class="desc-odontogram" id="desc-odontogram $i ?>"> $i ?></div>

                                                                    <div class="info-odontogram" id="info-odontogram $i ?>">&nbsp;</div>
                                                                    <input type="hidden" name="iddetail[]" id="info_value_iddetail_ $i ?>" value="0">
                                                                    <input type="hidden" name="kumpulan[]" id="info_value_kumpulan_ $i ?>">
                                                                    <input type="hidden" name="id[]" id="info_value_id_ $i ?>" value=" $i ?>">
                                                                    <input type="hidden" name="teethCondition[]" id="info_value_teethCondition_ $i ?>">
                                                                    <input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_ $i ?>">
                                                                    <input type="hidden" name="protesa[]" id="info_value_protesa_ $i ?>">
                                                                    <input type="hidden" name="restorasi[]" id="info_value_restoration_ $i ?>">
                                                                    <input type="hidden" name="otherCondition[]" id="info_value_otherCondition_ $i ?>">
                                                                </div>
                                                            </a>
                                                        <?php } ?>
                                                        <?php
                                                        for ($i = 71; $i <= 75; $i++) { ?>
                                                            <!-- <a href="javascript:periksa_gigi(' $i ?>')" class="gigi" id="gigi $i ?>"> -->
                                                            <a href="#" class="gigi" id="gigi $i ?>">
                                                                <div class="odontogram">
                                                                    <div class="kotak-odontogram" id="kotak-odontogram $i ?>"></div>

                                                                    <div class="desc-odontogram" id="desc-odontogram $i ?>"> $i ?></div>

                                                                    <div class="info-odontogram" id="info-odontogram $i ?>">&nbsp;</div>
                                                                    <input type="hidden" name="iddetail[]" id="info_value_iddetail_ $i ?>" value="0">
                                                                    <input type="hidden" name="kumpulan[]" id="info_value_kumpulan_ $i ?>">
                                                                    <input type="hidden" name="id[]" id="info_value_id_ $i ?>" value=" $i ?>">
                                                                    <input type="hidden" name="teethCondition[]" id="info_value_teethCondition_ $i ?>">
                                                                    <input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_ $i ?>">
                                                                    <input type="hidden" name="protesa[]" id="info_value_protesa_ $i ?>">
                                                                    <input type="hidden" name="restorasi[]" id="info_value_restoration_ $i ?>">
                                                                    <input type="hidden" name="otherCondition[]" id="info_value_otherCondition_ $i ?>">
                                                                </div>
                                                            </a>
                                                        <?php } ?>

                                                    </div>
                                                </div>
                                                <div class="row-odontogram">
                                                    <div class="col-lg-12 no-padding">
                                                        <?php
                                                        for ($i = 48; $i >= 41; $i -= 1) { ?>
                                                            <!-- <a href="javascript:periksa_gigi(' $i ?>')" class="gigi" id="gigi $i ?>"> -->
                                                            <a href="#" class="gigi" id="gigi $i ?>">
                                                                <div class="odontogram">
                                                                    <div class="kotak-odontogram" id="kotak-odontogram $i ?>"></div>

                                                                    <div class="desc-odontogram" id="desc-odontogram $i ?>"> $i ?></div>

                                                                    <div class="info-odontogram" id="info-odontogram $i ?>">&nbsp;</div>
                                                                    <input type="hidden" name="iddetail[]" id="info_value_iddetail_ $i ?>" value="0">
                                                                    <input type="hidden" name="kumpulan[]" id="info_value_kumpulan_ $i ?>">
                                                                    <input type="hidden" name="id[]" id="info_value_id_ $i ?>" value=" $i ?>">
                                                                    <input type="hidden" name="teethCondition[]" id="info_value_teethCondition_ $i ?>">
                                                                    <input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_ $i ?>">
                                                                    <input type="hidden" name="protesa[]" id="info_value_protesa_ $i ?>">
                                                                    <input type="hidden" name="restorasi[]" id="info_value_restoration_ $i ?>">
                                                                    <input type="hidden" name="otherCondition[]" id="info_value_otherCondition_ $i ?>">
                                                                </div>
                                                            </a>
                                                        <?php } ?>
                                                        <?php
                                                        for ($i = 31; $i <= 38; $i++) { ?>
                                                            <!-- <a href="javascript:periksa_gigi(' $i ?>')" class="gigi" id="gigi $i ?>"> -->
                                                            <a href="#" class="gigi" id="gigi $i ?>">
                                                                <div class="odontogram">
                                                                    <div class="kotak-odontogram" id="kotak-odontogram $i ?>"></div>

                                                                    <div class="desc-odontogram" id="desc-odontogram $i ?>"> $i ?></div>

                                                                    <div class="info-odontogram" id="info-odontogram $i ?>">&nbsp;</div>
                                                                    <input type="hidden" name="iddetail[]" id="info_value_iddetail_ $i ?>" value="0">
                                                                    <input type="hidden" name="kumpulan[]" id="info_value_kumpulan_ $i ?>">
                                                                    <input type="hidden" name="id[]" id="info_value_id_ $i ?>" value=" $i ?>">
                                                                    <input type="hidden" name="teethCondition[]" id="info_value_teethCondition_ $i ?>">
                                                                    <input type="hidden" name="restorationMaterial[]" id="info_value_restorationMaterial_ $i ?>">
                                                                    <input type="hidden" name="protesa[]" id="info_value_protesa_ $i ?>">
                                                                    <input type="hidden" name="restorasi[]" id="info_value_restoration_ $i ?>">
                                                                    <input type="hidden" name="otherCondition[]" id="info_value_otherCondition_ $i ?>">
                                                                </div>
                                                            </a>
                                                        <?php } ?>

                                                    </div>
                                                </div>
                                                <!--row-odontogram-->
                                            </div>
                                            <!--end col-lg-12-->

                                            <div class="col-lg-12">
                                                <hr />
                                                <div class="form-row">
                                                    <div class="form-group col-lg-12">
                                                        <label class="label-form  no-padding">DOKTER</label>

                                                    </div>
                                                    <div class="form-group col-lg-8 text-radio">
                                                        <input type="text" readonly="readonly" class="nama_dokter form-control" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-lg-12">
                                                        <label class="label-form  no-padding">NAMA PERAWAT/BIDAN</label>
                                                    </div>
                                                    <div class="form-group col-lg-8 text-radio">
                                                        <input type="text" readonly="readonly" class="nama_perawat form-control" readonly="readonly">
                                                    </div>
                                                </div>

                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">OCCLUSI</label>
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="occlusi" value="Normal Bite" checked="checked"> Normal Bite
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="occlusi" value="Cross Bite"> Cross Bite
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="occlusi" value="Steep Bite"> Steep Bite
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">TORUS PALATINUS</label>
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="torus_platinus" value="Tidak Ada" checked="checked"> Tidak Ada
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="torus_platinus" value="Kecil"> Kecil
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="torus_platinus" value="sedang"> sedang
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="torus_platinus" value="Besar"> Besar
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="torus_platinus" value="Multiple"> Multiple
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">TORUS MANDIBULARIS</label>
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="torus_mandibularis" value="Tidak Ada" checked="checked"> Tidak Ada
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="torus_mandibularis" value="Sisi Kanan"> Sisi Kanan
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="torus_mandibularis" value="Sisi Kiri"> Sisi Kiri
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="torus_mandibularis" value="Kedua Sisi"> Kedua Sisi
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">PALATANUM</label>
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="platinum" value="Dalam"> Dalam
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="platinum" value="Sedang"> Sedang
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="platinum" value="Rendah"> Rendah
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">DIASTEMA</label>
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="diastema" value="Ada"> Ada
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="diastema" value="Tidak Ada" checked="checked"> Tidak Ada
                                                    </div>
                                                    <div class="form-group col-md-4 text-radio">
                                                        <input type="text" name="keterangan_diastema" class="form-control" readonly="readonly"> <small>(Dijelaskan dimana dan berapa lebarnya)</small>
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">GIGI ANOMALI</label>
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="gigi_anomali" value="Ada"> Ada
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="gigi_anomali" value="Tidak Ada" checked="checked"> Tidak Ada
                                                    </div>
                                                    <div class="form-group col-md-4 text-radio">
                                                        <input type="text" name="ket_gigi_anomali" class="form-control" readonly="readonly"> <small>(Dijelaskan dimana dan berapa lebarnya)</small>
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">LAIN-LAIN</label>
                                                    </div>
                                                    <div class="form-group col-md-4 text-radio">
                                                        <small>(Hal-hal yang tidak tercakup diatas)</small>
                                                    </div>
                                                    <div class="form-group col-md-4 text-radio">
                                                        <input type="text" name="lain_lain" class="form-control" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">

                                                    <div class="form-group col-md-8 col-lg-8 offset-lg-4 offset-md-4 text-radio">
                                                        <div class="row">
                                                            <div class="col-sm-1">D:</div>
                                                            <div class="col-sm-2"><input type="number" name="odon_d" class="form-control" placeholder="D" id="odon_d" readonly="readonly"></div>
                                                            <div class="col-sm-1">M:</div>
                                                            <div class="col-sm-2"><input type="number" name="odon_m" class="form-control" placeholder="M" id="odon_m" readonly="readonly"></div>
                                                            <div class="col-sm-1">F:</div>
                                                            <div class="col-sm-2"><input type="number" name="odon_f" class="form-control" placeholder="F" id="odon_f" readonly="readonly"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-lg-12">
                                                        <label class="label-form  no-padding">JUMLAH PHOTO YANG DIAMBIL</label>
                                                    </div>
                                                    <div class="form-group col-lg-4 text-radio">
                                                        <input type="number" name="jumlah_photo" id="odon_jumlah_photo" class="form-control" readonly="readonly">
                                                    </div>
                                                    <div class="form-group col-lg-2 text-radio">
                                                        <input type="radio" name="tipe_photo" value="Digital" checked="checked"> Digital
                                                    </div>
                                                    <div class="form-group col-lg-2 text-radio">
                                                        <input type="radio" name="tipe_photo" value="Intraoral"> Intraoral
                                                    </div>
                                                </div>
                                                <div class="form-row row">
                                                    <div class="form-group col-lg-12">
                                                        <label class="label-form  no-padding">JUMLAH RONTGEN PHOTO YANG DIAMBIL</label>
                                                    </div>
                                                    <div class="form-group col-lg-4 text-radio">
                                                        <input type="number" name="jumlah_rontgen" class="form-control" readonly="readonly">
                                                    </div>
                                                    <div class="form-group col-lg-2 text-radio">
                                                        <input type="radio" name="tipe_rontgen" value="Dental" checked="checked"> Dental
                                                    </div>
                                                    <div class="form-group col-lg-2 text-radio">
                                                        <input type="radio" name="tipe_rontgen" value="PA"> PA
                                                    </div>
                                                    <div class="form-group col-lg-2 text-radio">
                                                        <input type="radio" name="tipe_rontgen" value="OPG"> OPG
                                                    </div>
                                                    <div class="form-group col-md-2 text-radio">
                                                        <input type="radio" name="tipe_rontgen" value="Ceph"> Ceph
                                                    </div>
                                                </div>
                                                <div class="form-row row">
                                                    <div class="form-group col-lg-12">
                                                        <label class="label-form  no-padding">KETERANGAN</label>
                                                    </div>
                                                    <div class="form-group col-lg-4 text-radio">
                                                        <textarea class="form-control" name="keterangan" id="odon_keterangan" readonly="readonly"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end col-lg-12-->

                                        </div>
                                        <!--row-->
                                    </div>
                                    <!--end well-modal-->
                                </div>
                            </div>
                            <!--end group-37-->
                        </div>
                        <!--end show-odontogram-->
                        <div class="other-page show-laboratorium" style="display: none;">

                            <div class="row group-37">
                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">PEMERIKSAAN</div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="table-responsive">
                                                    <table class="table table-hover tabel-jadwal-kontrol" id="table-pemeriksaan-lab">
                                                        <thead class="thead-tosca">
                                                            <tr>
                                                                <th scope="col">TGL RUJUKAN LAB</th>
                                                                <th scope="col">NOMOR REFERENSI</th>
                                                                <th scope="col">TGL PERIKSA</th>
                                                                <th scope="col">NAMA PENANGGUNG JAWAB</th>
                                                                <th scope="col">PEMERIKSAAN</th>
                                                                <th scope="col">HASIL</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end group-37-->
                            <div class="row group-37">

                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">layanan</div>
                                        <div class="row">

                                            <div class="col-lg-12 notif-laboratorium">
                                            </div>
                                            <?php
                                            if (!empty($paket)) {
                                                echo '<div class="col-lg-12" id="div-print" style="display:none">
                                            <button type="button" class="btn btn-info pull-right btn-print" id="btn_print"><i class="fa fa-print"></i>Print Rujukan Laboratorium</button>  
                                            </div>';
                                                echo '<div class="col-lg-12 text-purple">PAKET</div>';
                                                foreach ($paket as $key => $value) {
                                                    $id = $value['id'];
                                                    $name = $value['name']; ?>

                                                    <a id="btn-paket- $id ?>" class="btn-paket btn btn-default info col-lg-3" href="javascript:pilih_paket(' $id ?>')"><i class="fa fa-plus"></i> Paket  $name ?>
                                                        <span class="span-msg">

                                                            <ul>
                                                                <?php
                                                                $detail = $value['detail'];
                                                                $klinikName = '';
                                                                foreach ($detail as $key2 => $value2) {
                                                                    if ($klinikName != $value2['klinik']) {
                                                                        $klinikName = $value2['klinik'];
                                                                        echo '<div class="color:#fff;font-size:30px">' . strtoupper($klinikName) . '<div>';
                                                                    }

                                                                    echo '<li>' . $value2['namedetail'] . '</li>';
                                                                }
                                                                ?>

                                                            </ul>
                                                        </span>
                                                    </a>



                                            <?php }
                                                # code...
                                            } else {
                                                echo ' <div class=" clearfix-10">Belum ada data paket</div>';
                                            }
                                            ?>
                                            <span class="list_pilih_paket"></span>


                                            <?php
                                            if (!empty($satuan)) {
                                                echo '<div class="col-lg-12 text-purple">SATUAN</div>';
                                                echo '<div class="col-lg-12 clearfix-10"><input type="checkbox" name="pilih_semua" class="checkall" value="1"> <strong>PILIH SEMUA</strong></div>';

                                                foreach ($satuan as $key => $value) {
                                                    $id = $value['id'];
                                                    $nama = $value['name'];
                                                    $cost = $value['cost'];
                                                    $customCost = $value['customCost'];
                                                    $details = ($value['detail']);  ?>
                                                    <div class="col-lg-4 clearfix-10">
                                                        <input type="checkbox" id="layanan $id ?>" name="pilih_layanan[]" value=" $id ?>" class="pilih_layanan">  strtoupper($nama) ?>
                                                    </div>
                                                    <!-- <div class="col-lg-6 clearfix-10">
                                                Rp.  number_format($customCost, 2, '.', ',') ?>
                                            </div>  -->
                                            <?php    }
                                            } else {
                                                echo ' <div class="clearfix-10">Belum ada data satuan</div>';
                                            }
                                            ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row group-37">
                                <div class="col-lg-5 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">KESIMPULAN DAN SARAN</div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">STATUS PEMERIKSAAN</label>
                                                        <input type="text" name="status_pemeriksaan" class="form-control" placeholder="" readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">KRITIK / SARAN</label>
                                                        <textarea class="form-control" name="kritik_saran" readonly="readonly"></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="text-informasi">RUJUKAN KE FASKES LAIN</div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">FASKES TUJUAN</label>
                                                        <select name="puskesmas_tujuan" class="form-control">
                                                            <option value="">Select</option>
                                                            <?php
                                                            if (!empty($pkm_lain)) {
                                                                foreach ($pkm_lain as $key => $value) {
                                                                    # code...
                                                                    echo '<option value="' . $value['puskesmasName'] . '">' . $value['puskesmasName'] . '</option>';
                                                                }
                                                            }
                                                            ?>

                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="well-modal">

                                        <div class="text-informasi">TENAGA MEDIS</div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">NAMA DOKTER</label>
                                                        <input type="text" readonly="readonly" class="nama_dokter form-control" readonly="readonly">
                                                    </div>
                                                </div>

                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label class="label-form  no-padding">NAMA PERAWAT/BIDAN</label>
                                                        <input type="text" readonly="readonly" class="nama_perawat form-control" readonly="readonly">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-12">
                                                <div id="show-refference"></div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!--end group-37-->


                        </div>
                        <!--show-laboratorium-->

                        <div class="other-page show-tindakan" style="display: none;">
                            <div class="row group-37">
                                <div class="col-lg-10 offset-lg-1">
                                    <div class="well-modal">
                                        <div class="text-informasi">TINDAKAN</div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="table-responsive">
                                                    <table class="table table-hover tabel-jadwal-kontrol" id="table_tindakan">
                                                        <thead class="thead-tosca">
                                                            <tr>
                                                                <th scope="col">DOKTER</th>
                                                                <th scope="col">PERAWAT/BIDAN</th>
                                                                <th scope="col">TINDAKAN</th>
                                                                <th scope="col">LAMA TINDAKAN</th>
                                                                <th scope="col">TARIF</th>
                                                                <th scope="col">TGL RENCANA</th>
                                                                <th scope="col">HASIL</th>
                                                                <th scope="col">JUMLAH</th>
                                                                <th scope="col">KETERANGAN</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end group-37-->

                        </div>
                    </div>
                </div>
            </div>
            <!--end modal-->


            <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
            <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
            <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
            <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

            <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
            <script src="assets/css-dokter/mbr-clients-slider.js"></script>
            <!-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>  -->


            <script>
                function show_page(page) {
                    $('.other-page').hide();
                    $('.show-' + page).show();

                    if (page == 'skrining') {
                        poliQueueId = $('#poliQueueId').val();
                        showPeriksa(poliQueueId);

                    }
                    if (page == 'amnanesa') {
                        showAmnanesa();
                    }
                    if (page == 'diagnosa' || page == 'resep') {
                        showRiwayatDiagnosa();
                    }
                    if (page == 'diagnosa') {

                        showDiagnosa();
                    }
                    if (page == 'resep') {
                        showResep();
                    }
                    if (page == 'tindakan') {
                        showTindakan();
                    }
                    if (page == 'odontogram') {
                        showOdontogram();
                    }
                    if (page == 'laboratorium') {
                        showLaboratorium();
                    }
                }
                var skriningid = '';
                var amnanesaid = '';
                var diagnosaid = '';

                function showPeriksa(id) {
                    //alert(id);
                    $('.other-page').hide();
                    $('.show-skrining').show();
                    $('#poliQueueId').val('' + id);
                    $('.modal-lg-amnanesa').modal('show');
                    url = "dokter/hasil_pemeriksaan/ambil_periksa/" + id;
                    $.get(url, function(data, status) {
                        var result = JSON.parse(data);
                        //console.log(result.length === 0 );
                        $('.btn-diagnosa,.btn-resep,.tindakan_button,.btn-odon,.btn-lab').attr("disabled", true);
                        $('.notif-diagnosa').html('<div class="alert alert-danger">Diagnosa dilakukan setelah input data Anamnesa</div>');
                        $('.notif-resep').html('<div class="alert alert-danger">Resep dilakukan setelah input data Anamnesa</div>');
                        $('.notif-tindakan').html('<div class="alert alert-danger">Tindakan dilakukan setelah input data Anamnesa</div>');
                        $('.notif-odontogram').html('<div class="alert alert-danger">Tindakan dilakukan setelah input data Anamnesa</div>');
                        $('.notif-laboratorium').html('<div class="alert alert-danger">Laboratorium dilakukan setelah input data Anamnesa</div>');
                        if (result.length !== 0) {
                            $('.notif-amnanesa').html('');
                            $('.notif-akhir-periksa').html('');
                            $('.btn-amnanesa,.btn-akhir-periksa').attr("disabled", false);
                            //$('#id').val(result.id); //skrining id

                            skriningid = result.id;
                            $('.skriningid').val(result.id);
                            $('.nama_dokter').val(result.doctorName);
                            $('.nama_perawat').val(result.nurseName);
                            $('#informasi_poli').html(result.data_poli.poliName);
                            $('#informasi_kunjungan').html(result.data_poli.typeOfVisit);
                            $('#informasi_rujukan').html(result.data_poli.refference);
                            $('#informasi_namarujukan').html(result.data_poli.refferalName);
                            $('#informasi_status').html(result.pasien_antri.status);

                            $('#informasi_keadaan').html(result.pasien_antri.patientState);
                            $('#informasi_catatan').html(result.pasien_antri.note);
                            $('#informasi_pj').html(result.pasien_antri.picName);
                            $('#informasi_pj_hubungan').html(result.pasien_antri.picRelation);
                            $('#informasi_pj_phone').html(result.pasien_antri.picPhone);


                            if (result.amnanesaId != '') {
                                amnanesaid = result.amnanesaId;
                                //alert(id+'-'+amnanesaid);
                                $('.id_amnanesa').val(result.amnanesaId);

                                $('.btn-diagnosa,.btn-resep,.tindakan_button,.btn-odon,.btn-lab').attr("disabled", false);
                                $('.notif-diagnosa,.notif-diagnosa,.notif-resep,.notif-tindakan,.notif-odontogram,.notif-laboratorium').html('');
                            }
                            if (result.diagnosaId != '') {
                                diagnosaid = result.diagnosaId;
                                $('.id_diagnosa').val(result.diagnosaId);

                            }
                            $('#tambah').val('edit');
                            $('#tinggi_badan,.tinggi_badan').val(result.height);
                            $('#berat_badan,#amnanesa_berat_badan').val(result.weight);
                            $('#lingkar_perut').val(result.abdominal);
                            $('#sistole,.sistole').val(result.sistole);
                            $('#diastole,.diastole').val(result.diastole);
                            $('#pemeriksaan_guladarah').val(result.bloodSugar);
                            $('#pemeriksaan_kolesterol').val(result.cholesterol);

                            $('#diagnosa1').val(result.diagnosa1);
                            $('#diagnosa2').val(result.diagnosa2);
                            $('#diagnosa3').val(result.diagnosa3);
                            $('#diagnosa4').val(result.diagnosa4);
                            $('#diagnosa5').val(result.diagnosa5);
                            $("[name=wawancara_merokok]").val([result.smoking]);
                            $("[name=wawancara_aktivitas_fisik]").val([result.physicalExcercise]);
                            $("[name=wawancara_konsumsi_buahsayur]").val([result.fruitVege]);
                            $("[name=amnanesa_konsumsi_buahsayur]").val([result.fruitVege]);
                            $("[name=wawancara_konsumsi_alkohol]").val([result.alcohol]);
                            $("[name=amnanesa_konsumsi_alkohol]").val([result.alcohol]);

                            $("[name=benjolan_payudara]").val([result.breastLump]);
                            $("[name=rujuk_fktp]").val([result.fktp]);

                            $("[name=gangguan_penglihatan]").val([result.visualDisorder]);
                            $("[name=gangguan_pendengaran]").val([result.hearingDisorder]);
                            $("[name=edukasi]").val([result.education]);
                            $("[name=penyakit_diabetes_diri]").val([result.diabetes]);
                            $("[name=penyakit_jantung_diri]").val([result.heartDiasease]);
                            $("[name=penyakit_hipertensi_diri]").val([result.hypertension]);
                            $("[name=penyakit_strok_diri]").val([result.stroke]);

                            $("[name=penyakit_asma_diri]").val([result.asthma]);
                            $("[name=penyakit_kanker_diri]").val([result.cancer]);
                            $("[name=kolestrol_tinggi_diri]").val([result.highCholesterol]);
                            $("[name=riwayat_periksa_iva]").val([result.ivaExamination]);

                            $("[name=hasil_periksa_iva]").val([result.ivaResult]);
                            $("[name=pap_smear]").val([result.papSmear]);
                            $("[name=krioterapi]").val([result.cryotherapy]);
                            $("[name=rujukan_rs]").val([result.hospitalReferences]);

                            $("[name=penyakit_diabetes_keluarga]").val([result.familyDiabetes]);
                            $("[name=penyakit_hipertensi_keluarga]").val([result.familyHypertension]);
                            $("[name=penyakit_jantung_keluarga]").val([result.familyHeartDiasease]);

                            $("[name=penyakit_strok_keluarga]").val([result.familyStroke]);
                            $("[name=penyakit_asma_keluarga]").val([result.familyAsthma]);
                            $("[name=penyakit_kanker_keluarga]").val([result.familyCancer]);
                            $("[name=kolestrol_tinggi_keluarga]").val([result.familyHighCholesterol]);
                            $("[name=benjolan_payudara_keluarga]").val([result.familyBreastLump]);


                        } else {
                            $('.btn-amnanesa,.btn-akhir-periksa').attr("disabled", true);
                            $('.notif-amnanesa').html('<div class="alert alert-danger">Anamnesa dilakukan setelah input data skrining</div>');
                            $('.notif-akhir-periksa').html('<div class="alert alert-danger">Akhir pemeriksaan dilakukan setelah input data skrining</div>');
                        }
                        // /alert(result.height);

                    });
                }

                function showAmnanesa() {
                    if (skriningid !== '') {
                        url = "dokter/hasil_pemeriksaan/ambil_amnanesa/" + skriningid; //by skrining
                        $.get(url, function(data, status) {
                            var result = JSON.parse(data);

                            if (result.length !== 0) {
                                amnanesaid = result.amnanesaId;
                                $('.btn-diagnosa,.btn-resep,.tindakan_button,.btn-odon,.btn-lab').attr("disabled", false);
                                $('.notif-diagnosa,.notif-diagnosa,.notif-resep,.notif-tindakan,.notif-odontogram,.notif-laboratorium').html('');

                                $('.id_amnanesa').val(result.amnanesaId);
                                $('.nama_dokter').val(result.doctorName);
                                $('.nama_perawat').val(result.nurseName);

                                $('#tambah_amnanesa').val('edit');
                                $('#id_amnanesa').val(result.amnanesaId);
                                $('#amnanesa_dokter').val(result.doctorName);
                                $('#amnanesa_perawatbidan').val(result.nurseName);
                                $('#amnanesa_keluhan_utama').val(result.mainComplaint);
                                $('#amnanesa_keluhan_tambahan').val(result.additionalComplaint);
                                $('#amnanesa_hari').val(result.day);
                                $('#amnanesa_bulan').val(result.month);
                                $('#amnanesa_tahun').val(result.year);

                                $('#amnanesa_periksa_fisik').val(result.physicalExamination);
                                $('#amnanesa_tinggi_badan').val(result.height);
                                $('#amnanesa_berat_badan').val(result.weight);

                                $('#amnanesa_sistole').val(result.sistole);
                                $('#amnanesa_diastole').val(result.diastole);
                                $('#amnanesa_imt').val(result.imt);
                                $('#amnanesa_hasil_imt').val(result.imtResult);

                                $('#amnanesa_detaknadi').val(result.pulse);
                                $('#amnanesa_nafas').val(result.breath);
                                $('#amnanesa_suhu').val(result.temperature);
                                $('#amnanesa_aktivitas_fisik').val(result.physicalActivity);

                                $("[name=amnanesa_status_hamil]").val([result.pregnant]);
                                $("[name=amnanesa_detak_jantung]").val([result.heartRate]);
                                $("[name=amnanesa_triage]").val([result.triage]);
                                $("[name=skala_nyeri]").val([result.painScale]);

                                $('#amnanesa_rps').val(result.rps);
                                $('#amnanesa_rpd').val(result.rpd);
                                $('#amnanesa_rpk').val(result.rpk);

                                $('#amnanesa_alergi_obat').val(result.medicineAllergy);
                                $('#amnanesa_alergi_makanan').val(result.foodAllergy);
                                $('#amnanesa_alargi_lain').val(result.otherAllergy);

                                $('#amnanesa_terapi').val(result.therapy);
                                $('#amnanesa_rencana_tindakan').val(result.actionPlan);
                                $('#amnanesa_deskripsi_askep').val(result.askepDescription);
                                $('#amnanesa_observasi').val(result.observation);
                                $('#amnanesa_biopsikonsial').val(result.biopsikonsial);
                                $('#amnanesa_keterangan_lainnya').val(result.otherNote);

                                $("[name=amnanesa_merokok]").val([result.smoking]);
                                $("[name=amnanesa_konsumsi_alkohol]").val([result.alcohol]);
                                $("[name=amnanesa_konsumsi_buahsayur]").val([result.fruitVege]);
                                $("[name=tipe_askep]").val([result.askepType]);

                                list_anatomi = result.list_anatomi;
                                if (list_anatomi.length > 0) {
                                    //alert(list_anatomi.length);
                                    $("#tabel_anatomi > tbody").empty();
                                    num_anatomi = 1;
                                    for (l = 0; l < list_anatomi.length; l++) {

                                        $("#tabel_anatomi > tbody").append('<tr id="tr_anatomi_' + num_anatomi + '"><td>' + list_anatomi[l].bodyPart + '<input type="hidden" name="bagian_tubuh[]" value="' + list_anatomi[l].bodyPart + '"></td><td>' + list_anatomi[l].note + '<input type="hidden" name="keterangan[]" value="' + list_anatomi[l].note + '"><input type="hidden" name="anatomi_x[]" value="' + list_anatomi[l].x + '"><input type="hidden" name="anatomi_y[]" value="' + list_anatomi[l].y + '"><input type="hidden" name="id_anatomi[]" value="' + list_anatomi[l].id + '"></td><td><a href="javascript:void(0)" onclick="hapus_anatomi(\'' + num_anatomi + '\',\'' + list_anatomi[l].id + '\')"><i class="fa fa-trash text-danger medium-icon"></i></a></td></tr>');

                                        num_anatomi++;

                                        var img = document.getElementById("theImg");
                                        var cnvs = document.getElementById("myCanvas");
                                        var offset = $("#theImg,#myCanvas").offset();
                                        var relativeX = list_anatomi[l].x;
                                        var relativeY = list_anatomi[l].y;

                                        cnvs.style.position = "absolute";
                                        cnvs.style.left = img.offsetLeft + "px";
                                        cnvs.style.top = img.offsetTop + "px";


                                        var ctx = cnvs.getContext("2d");
                                        ctx.beginPath();
                                        ctx.clearRect(0, 0, cnvs.width, cnvs.height);
                                        ctx.arc(relativeX, relativeY, 8, 0, 2 * Math.PI, false);
                                        ctx.lineWidth = 3;
                                        ctx.fillStyle = "rgba(92, 70, 204, 1)";
                                        ctx.fill();

                                        ctx.closePath();
                                        cnvs.style.display = 'block';

                                    }
                                }

                                list_keadaanfisik = result.list_keadaanfisik;
                                if (list_keadaanfisik.length > 0) {
                                    $.each(list_keadaanfisik, function(i, val) {
                                        $("input[value='" + val + "']").prop('checked', true);

                                    });
                                }


                            }
                        });

                    }

                }

                

                function showRiwayatDiagnosa() {
                    // url="dokter/hasil_pemeriksaan/riwayat_penyakit/ $pasien->medicalRecord ?>"; //by amnanesa
                    // $.get(url, function(data, status){
                    //     var result = JSON.parse(data);  

                    //    $(".tabel_riwayat_penyakit > tbody").empty();
                    //     if(result.diagnosa1.length > 0 )
                    //     {      
                    //         for(l=0;l<result.diagnosa1.length;l++)
                    //         { 
                    //             //alert(result[l].id); 
                    //             $(".tabel_riwayat_penyakit > tbody").append('<tr class="tr_diagnosa_'+result.diagnosa1[l].diagnosisId+'"><td>'+result.diagnosa1[l].date+'</td><td>'+result.diagnosa1[l].icdX+'</td><td>'+result.diagnosa1[l].diagnosis+'</td><td>'+result.diagnosa1[l].cases+'</td><td><span class="badge badge-primary" style="background-color:'+result.diagnosa1[l].color+'">'+result.diagnosa1[l].type+'</span></td> </tr>');
                    //         } 

                    //     }
                    // });
                }

                function showDiagnosa() {
                    //amnanesaid =$('.id_amnanesa').val();
                    url = "dokter/hasil_pemeriksaan/diagnosa_amnanesa/" + amnanesaid; //by amnanesa
                    $.get(url, function(data, status) {
                        var result = JSON.parse(data);
                        $("#table_diagnosa > tbody").empty();
                        if (result.diagnosa2.length > 0) {

                            for (l = 0; l < result.diagnosa2.length; l++) {
                                //alert(result[l].id);
                                $("#table_diagnosa > tbody").append('<tr class="tr_diagnosa_' + result.diagnosa2[l].diagnosisId + '"><td>' + result.diagnosa2[l].doctorName + '</td><td>' + result.diagnosa2[l].nurseName + '</td><td>' + result.diagnosa2[l].icdX + '</td><td>' + result.diagnosa2[l].diagnosis + '</td><td>' + result.diagnosa2[l].cases + '</td><td>' + result.diagnosa2[l].type + '</td> </tr>');
                            }


                        }
                    });

                }
                num_resep = 1;

                function showResep() {

                    url = "dokter/hasil_pemeriksaan/resep_amnanesa/" + amnanesaid; //by amnanesa
                    $.get(url, function(data, status) {
                        var result = JSON.parse(data);
                        $("#tabel_tambah_resep > tbody").empty();
                        if (result !== null) {
                            //console.log(result);
                            $('#resep_noresep').val(result.recipeNumber).attr('readonly', true);
                            $('#resep_tenaga_medis1').val(result.medicalOfficer1);
                            $('#resep_tenaga_medis2').val(result.medicalOfficer2);
                            $('#resep_ruang_tujuan').val(result.destinationRoom);
                            $('#tambah_resep').val('edit');
                            $('#id_resep').val(result.recipeNumber);

                            if (result.detail.length !== 0) {
                                for (l = 0; l < result.detail.length; l++) {
                                    //console.log(result.detail[l].howToUse);
                                    //alert(result[l].id);
                                    $("#tabel_tambah_resep > tbody").append('<tr id="tr_resep_' + num_resep + '"><td>' + result.detail[l].mixture + '<input type="hidden" name="racikan[]" value="' + result.detail[l].mixture + '"></td><td>' + result.detail[l].requestQty + '<input type="hidden" name="jumlah_permintaan[]" value="' + result.detail[l].requestQty + '"></td><td>' + result.detail[l].medicineName + '<input type="hidden" name="nama_obat[]" value="' + result.detail[l].medicineName + '"></td><td>' + result.detail[l].qty + '<input type="hidden" name="jumlah[]" value="' + result.detail[l].qty + '"></td><td>' + result.detail[l].signa + '<input type="hidden" name="signa[]" value="' + result.detail[l].signa + '"></td><td>' + result.detail[l].howToUse + '<input type="hidden" name="aturan_pakai[]" value="' + result.detail[l].howToUse + '"></td><td>' + result.detail[l].note + '<input type="hidden" name="keterangan[]" value="' + result.detail[l].note + '"><input type="hidden" name="id_detail[]" value="' + result.detail[l].id + '"></td><td><button class="btn" disabled><i class="fa fa-trash text-danger medium-icon"></i></button> </td></tr>');
                                    num_resep++;
                                }

                            }
                        } else {
                            nomor_resep();

                        }

                    });

                    alergi_obat();
                }

                function alergi_obat() {
                    url = "dokter/hasil_pemeriksaan/alergi_obat/ $pasien->medicalRecord ?>"; //by amnanesa
                    $.get(url, function(data, status) {
                        var result = JSON.parse(data);
                        //
                        $("#resep_alergi_obat").html('');
                        if (result.length > 0) {

                            for (l = 0; l < result.length; l++) {
                                $("#resep_alergi_obat").append('<button type="button" id="btn_resep_' + result[l].id + '" class="btn-default btn-alergi" onclick="return delete_alergi_resep(\'' + result[l].id + '\')">' + result[l].allergy + '<i class="fa fa-times-circle text-danger"></i></button>');
                            }

                        }
                    });
                }

                function showTindakan() {

                    url = "dokter/hasil_pemeriksaan/tindakan_amnanesa/" + amnanesaid; //by amnanesa
                    $.get(url, function(data, status) {
                        var result = JSON.parse(data);
                        $("#table_tindakan > tbody").empty();
                        if (result.tindakan.length > 0) {

                            for (l = 0; l < result.tindakan.length; l++) {
                                //alert(result[l].id);
                                $("#table_tindakan > tbody").append('<tr id="tr_tindakan_' + result.tindakan[l].tindakanId + '"><td>' + result.tindakan[l].doctorName + '</td><td>' + result.tindakan[l].nurseName + '</td><td>' + result.tindakan[l].actionName + '</td><td>' + result.tindakan[l].actionDuration + '</td><td>' + result.tindakan[l].cost + '</td><td>' + result.tindakan[l].actionDate + '</td><td>' + result.tindakan[l].result + '</td><td>' + result.tindakan[l].qty + '</td><td>' + result.tindakan[l].note + '</td></tr>');
                            }

                        }
                    });
                }

                function showLaboratorium() {

                    url = "dokter/hasil_pemeriksaan/laboratorium_amnanesa/" + amnanesaid; //by amnanesa
                    $.get(url, function(data, status) {
                        //console.log(data);
                        var result = JSON.parse(data);

                        if (result.length != 0) {
                            $('#div-print').show();
                            $('#btn_print').attr('onclick', 'show_print(\'' + result.labId + '\')');
                            $('#tambah_lab').val('edit');
                            $('#id_lab').val(result.labId);
                            $("[name=dokter]").val([result.doctorName]);
                            $("[name=perawatbidan]").val([result.nurseName]);
                            $("[name=status_pemeriksaan]").val([result.examinationState]);
                            $("[name=kritik_saran]").val([result.suggestion]);
                            $("[name=puskesmas_tujuan]").val([result.refferalPuskesmas]);
                            $("#refferenceNumber").val([result.refferenceNumber]);
                            $("#show-refference").html('<div class="alert alert-success">Nomor refensi pemeriksaan laboratorium anda: ' + result.refferenceNumber + '</div>');


                            var pelayananId = JSON.parse(result.pelayananId);
                            //console.log(result.pelayananId);
                            //console.log(pelayananId);
                            $(".pilih_layanan").attr('checked', false);
                            $('.btn-paket').attr('class', 'btn-paket btn btn-default info col-lg-3');
                            for (var i in pelayananId) {

                                var obj = $("#layanan" + pelayananId[i]).length;

                                if (obj) {

                                    $("#layanan" + pelayananId[i]).attr("checked", true);
                                } else {
                                    pilih_paket(pelayananId[i]);
                                    /*var obj2=$("#pilih_layanan"+pelayananId[i]).length;
                                    if(obj2==0){ 
                                      pilih_paket(pelayananId[i]);
                                    }*/
                                }

                            }

                        }
                    });
                    // get_laboratorium();
                    tabel_laboratorium.ajax.reload();
                }

                
                function get_laboratorium() {
                    // url="dokter/hasil_pemeriksaan/medis_laboratorium/ $pasien->medicalRecord ?>";  
                    // $.get(url, function(data, status){
                    //     var result = JSON.parse(data);  
                    //    $("#table-pemeriksaan-lab > tbody").empty();
                    //     if(result.length > 0 ){  

                    //         for(l=0;l<result.length;l++){ 
                    //             //alert(result[l].id);
                    //             //console.log(result.lab[l]);
                    //             paket = result[l].paket;
                    //             data_paket = '';
                    //             if(paket.length>0){
                    //                 data_paket = '<b>Paket</b><br/>';
                    //                 for(var i in paket){
                    //                     nama_paket='';
                    //                     if(nama_paket!=paket[i].labname){
                    //                         nama_paket=paket[i].labname;
                    //                         data_paket += '<b>-'+paket[i].labname+'</b><br/>';  
                    //                     }
                    //                     labdetail=paket[i].labdetail;
                    //                     for (var j in labdetail) {
                    //                         nama_klinik='';
                    //                         if(nama_klinik!=labdetail[j].klinikname){
                    //                             nama_klinik=labdetail[j].klinikname; 
                    //                             data_paket += '&nbsp;&nbsp;*'+labdetail[j].klinikname+'<br/>';  
                    //                         }
                    //                         klinikdetail=labdetail[j].klinikdetail;
                    //                         for (var k in klinikdetail) {
                    //                             data_paket += '&nbsp;&nbsp;&nbsp;&nbsp'+klinikdetail[k].detailname+', <b>hasil='+klinikdetail[k].result+'</b><br/>';
                    //                         }

                    //                     }
                    //                     //data_paket += '-'+paket[i].labname+', hasil=<br/>';
                    //                     console.log(data_paket);
                    //                 }
                    //                 data_paket += '<br/>';
                    //             }

                    //             satuan = result[l].satuan;
                    //             data_satuan = '';
                    //             if(satuan.length>0){
                    //                 data_satuan = '<b>Satuan</b><br/>';
                    //                 for(var i in satuan){
                    //                     data_satuan += '-'+satuan[i].labname+', <b>hasil='+satuan[i].result+'</b><br/>';

                    //                 }
                    //             }


                    //             //klinik = result[l].klinik;
                    //             $("#table-pemeriksaan-lab > tbody").append('<tr id="tr_lab_'+result[l].id+'"><td>'+result[l].referenceDate+'</td><td>'+result[l].referenceNumber+'</td><td>'+result[l].examinationDate+'</td><td>'+result[l].pic+'</td><td>'+data_paket+' '+data_satuan+'</td> <td class="align-center"><button type="button" class="btn btn-danger btn-print" onclick="show_print(\''+result[l].id+'\')"><i class="fa fa-print"></i>Print</button></td></tr>');
                    //         } 

                    //     }
                    // });
                }

                function pilih_paket(id) {
                    $('#btn-paket-' + id).removeAttr('class');
                    $('#btn-paket-' + id).attr('class', 'btn-paket btn btn-success info col-lg-3');
                    $('#btn-paket-' + id).removeAttr('href');
                    $('#btn-paket-' + id).attr('href', 'javascript:remove_paket(\'' + id + '\')');
                    $('.list_pilih_paket').append('<input type="hidden" value="' + id + '" name="pilih_layanan[]" id="pilih_layanan' + id + '" class="pilih_layanan">');
                }

                function remove_paket(id) {
                    $('#btn-paket-' + id).removeAttr('class');
                    $('#btn-paket-' + id).attr('class', 'btn-paket btn btn-default info col-lg-3');
                    $('#btn-paket-' + id).removeAttr('href');
                    $('#btn-paket-' + id).attr('href', 'javascript:pilih_paket(\'' + id + '\')');
                    $('#pilih_layanan' + id).remove();
                }

                function showOdontogram() {
                    url = "dokter/hasil_pemeriksaan/odontogram_amnanesa/" + amnanesaid; //by amnanesa
                    $.get(url, function(data, status) {
                        //console.log(data);
                        var result = JSON.parse(data);

                        if (result.length != 0) {
                            $('#tambah_odon').val('edit');
                            $('#id_odon').val(result.odontogramId);
                            $('#tindakan_tindakan').val(result.actionName);
                            $("[name=dokter]").val([result.doctorName]);
                            $("[name=perawatbidan]").val([result.nurseName]);

                            $("[name=occlusi]").val([result.occlusi]);
                            $("[name=torus_platinus]").val([result.torusPalatinus]);
                            $("[name=torus_mandibularis]").val([result.torusMandibularis]);
                            $("[name=platinum]").val([result.platinum]);
                            $("[name=diastema]").val([result.diastema]);
                            $("[name=keterangan_diastema]").val([result.diastemaNote]);
                            $("[name=gigi_anomali]").val([result.anomalyTeeth]);
                            $("[name=ket_gigi_anomali]").val([result.anomalyTeethNote]);

                            $("[name=lain_lain]").val([result.other]);
                            $("[name=odon_d]").val([result.d]);
                            $("[name=odon_m]").val([result.m]);
                            $("[name=odon_f]").val([result.f]);

                            $("[name=jumlah_photo]").val([result.photoQty]);
                            $("[name=tipe_photo]").val([result.photoType]);
                            $("[name=jumlah_rontgen]").val([result.rontgenQty]);
                            $("[name=tipe_rontgen]").val([result.rontgenType]);
                            $("[name=keterangan]").val([result.note]);
                            detail = result.detail;
                            $('.info-odontogram').html('&nbsp;');
                            $(".odontogram").find("strong").contents().unwrap();
                            if (detail.length > 0) {
                                //console.log(detail.length);
                                $("[name=kumpulan]").val('');
                                $("[name=teethCondition]").val('');
                                $("[name=restorationMaterial]").val('');
                                $("[name=protesa]").val('');
                                $("[name=restorasi]").val('');
                                $("[name=otherCondition]").val('');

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
                                    info_odon = info_odon.join(",");
                                    //alert(detail[l].teethNumber);

                                    $('#info_value_kumpulan_' + detail[l].teethNumber).val(info_odon);
                                    $("#desc-odontogram" + detail[l].teethNumber).html('<strong>' + detail[l].teethNumber + '</strong>');
                                    $("#info-odontogram" + detail[l].teethNumber).html(info_odon);
                                }
                            }

                        }


                    });
                }

                function show_print(id) {
                    url = "dokter/hasil_pemeriksaan/print_rujukan/" + id;
                    newwindow = window.open(url, 'printing', 'height=auto,width=auto');
                    if (window.focus) {
                        newwindow.focus()
                    }
                    return false;
                }

                function close_pemeriksaan() {
                    $('.modal-pemeriksaan').modal('close');
                }



            </script>

            <script type="text/javascript" language="javascript">
                

                    $('#search').click(function() {
                        var start_date = $('#start_date').val();
                        var end_date = $('#end_date').val();
                        if (start_date != '' && end_date != '') {
                            $('#listpasien').DataTable().destroy();
                            fetch_data('yes', start_date, end_date);
                        } else {
                            alert("Both Date is Required");
                        }
                    });
            

                function show_print_hasil_lab(no_ref, idpasien) {
                    // alert(no_ref+' '+idpasien);
                    url = "dokter/hasil_pemeriksaan/print_hasillab/" + no_ref + '/' + idpasien;
                    newwindow = window.open(url, 'printing', 'height=auto,width=auto');
                    if (window.focus) {
                        newwindow.focus()
                    }
                    return false;
                }
            </script>
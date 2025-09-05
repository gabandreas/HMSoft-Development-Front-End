<x-dokter.template_header/>
<x-dokter.template/>

<!-- RAWAT JALAN -->

<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css"> -->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.css">

<style>
    .page-item.active .page-link {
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
<div class="bg">
    <div class="container">
        <div class="dashboard">
            <div class="dashboard-background-dashboard">
                <div class="clearfix-75"></div>
                <div class="container">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 no-padding">
                            <div class="judul-utama"><span class="judul-utama-weight">Pemeriksaan Rawat Jalan</span></div>
                            <div class="clearfix-45"></div>
                            <div class="container text-right my-3"></div>
                            <div class="group-49">
                                @if (!empty($data['settingdokter'])) 
                                   <div class='alert alert-danger'><b>{{$data['settingdokter']}}</b></div>
                                @endif
                                <div class="sub-text-tosca ml-3">
                                    <p style="margin: 0px;">Daftar Pasien Rawat Jalan</p>
                                </div>
                                <div class="ml-3 mb-3">
                                    <p style="margin: 0px;">{{date('d F, Y')}}</p>
                                </div>
                                
                                <div class="row mb-4">
                                    <div class="col-lg-12 pelayanan-pasien">
                                        <div class="row">
                                            <div class="col-lg-6">Jumlah Pasien</div>
                                            <div class="col-lg-6 text-right">
                                                <b>
                                                    @if (empty($data['totalpasien'])) 
                                                        <small class="text-danger"> Data tidak tersedia! </small>
                                                    @else 
                                                        {{ $data['totalpasien'] }}
                                                    @endif    
                                                </b>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6">Jumlah Pasien Dilayani</div>
                                            <div class="col-lg-6 text-right">
                                                <b>
                                                    @if (empty($data['jmlpasiendilayani'])) 
                                                        <small class="text-danger"> Data tidak tersedia! </small>';
                                                    @else 
                                                        {{ $data['jmlpasiendilayani'] }}
                                                    @endif    
                                                    
                                                </b>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6">Jumlah Pasien Belum Dilayani</div>
                                            <div class="col-lg-6 text-right">
                                                <b>
                                                    @if (empty($data['jmlpasienbelum'])) 
                                                        <small class="text-danger"> Data tidak tersedia! </small>';
                                                    @else 
                                                        {{ $data['jmlpasienbelum'] }}
                                                    @endif    
                                                </b>
                                            </div>
                                        </div>
                                    </div>                                
                                </div>
                                <div class="row mb-4">
                                    <div class="col-lg-12">
                                        <form method="post" id="form-filter">
                                            <div class="form-group row">
                                                <label>Data Pemeriksaan</label>
                                                <input type='text' name='search' id="search" class="form-control col-sm-12 mb-2" placeholder="Cari Data Pemeriksaan">
                                            </div>
                                            <div class="form-group">
                                                <label>Pilih Status Pemeriksaan</label>
                                                <select name="status" id="status" class="form-control select-option">
                                                    <option value="">Pilih Status Pemeriksaan</option>
                                                    <option value="Menunggu">Menunggu</option>
                                                    <option value="DalamProses">Dalam Proses</option>
                                                    <option value="Selesai">Selesai</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Waktu Pemeriksaan</label>
                                                <input type="date" name="tanggal" id="tanggal" class="form-control col-sm-12 mb-2" placeholder="yyyy-mm-dd" title="Input Start-Date" data-placement="bottom" autocomplete="off" />
                                            </div>
                                            <div class="pull-right">
                                                <input type="reset" id="btn-reset" value="Reset" class="btn btn-reset"/>
                                                <button type="button" id="btn-filter" class="btn btn-search" style="margin-right:0;">Search</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <div class="container">
                                    <div class="bold-text mb-4 text-center text-black">Daftar Pasien</div>

                                    <div class="table-responsive">
                                        <table id="datatable" class="table table-striped HMS-table-style" style="width: 100%;">
                                            <thead class="thead-tosca text-center">
                                                <tr>
                                                    <th class="align-middle" scope="col" rowspan="1" class="no">No</th>
                                                    <th class="align-middle" scope="col" rowspan="1" class="noantrian">No. Antrian</th>
                                                    <th class="align-middle" scope="col" rowspan="1" class="antrianpoli">Antrian Poli</th>
                                                    <th class="align-middle" scope="col" rowspan="1">Nama Pasien</th>
                                                    <th class="align-middle" scope="col" rowspan="1">No. RKM</th>
                                                    <th class="align-middle" scope="col" rowspan="1">Domisili</th>
                                                    <th class="align-middle" scope="col" rowspan="1">Type of Visit</th>
                                                    <th class="align-middle" scope="col" rowspan="1">Status Pemeriksaan</th>



                                                </tr>
                                            </thead>
                                            <tbody class="text-center">
                                                @if (count($object) > 0)
                                                    @foreach ($object as  $row)
                                                    <tr>
                                                        <td scope="row">{{ $loop->iteration }}</th> {{-- Untuk nomor urut --}}
                                                        <td style="white-space: nowrap;">{{ $row['queueNumber'] }}</td>
                                                        <td style="white-space: nowrap;">{{ $row['poliQueueId'] }}</td>
                                                        <td style="white-space: nowrap;">{{ $row['poliName'] }}</td>
                                                        <td style="white-space: nowrap;">{{ $row['patientName'] }}</td>
                                                        <td style="white-space: nowrap;">{{ $row['medicalRecord'] }}</td>
                                                        <td style="white-space: nowrap;">{{ $row['village'] }}</td>
                                                        <td style="white-space: nowrap;">{{ $row['typeOfVisit'] }}</td>
                                                        <td style="white-space: nowrap;">{{ $row['status'] }}</td>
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
                        </div>
                    </div>
                </div>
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
                        <!-- <button type="button" class="btn btn-default" style="padding: 5px 30px 5px 30px; border-radius: 10px" onclick="return location.reload();">KEMBALI</button> -->
                        <button type="button" class="btn btn-default" style="padding: 5px 30px 5px 30px; border-radius: 10px" data-dismiss="modal" onclick="return location.reload();">KEMBALI</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- <script src="https://code.jquery.com/jquery-3.5.1.js"></script> -->
<!-- <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script> -->
<!-- <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script> -->

<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<!-- <script src="https://code.jquery.com/jquery-1.12.4.js"></script> -->
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script type="text/javascript">
    


<script type="text/javascript">

    function showModal(id) {
        poliqueue_id = id;
        var wait = "<h3 class='text-muted ml-3'> Please Wait.. </h3>";
        $('#patient_detail').html(wait);
        $.ajax({
            url: "('dokter/rawatjalan/get_pasien_modal')",
            method: "post",
            data: { poliQueueId: id },
            success: function(data) {
                $('#patient_detail').html(data);
                $('#dataModal').modal("show");
            }
        });
        $('#dataModal').modal("show");
    }

    var conn = new Connection2(Broadcast.BROADCAST_URL + ":" + Broadcast.BROADCAST_PORT);

    function panggil_pasien(id, nourut, nama_poli, pkmid, poli_id, nama_dokter) {
        $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
        var action = "dokter/rawatjalan/panggil_pasien/";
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
                $('#button-periksa').html('<div class="mt-4 text-right"><small class="mr-4">Pasien sudah dipanggil</small><a href="javascript:void(0)" onclick="getdetail(' + id + ')" class="btn btn-tosca mr-2"><i class="fa fa-stethoscope mr-1"></i> PEMERIKSAAN</a><button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close mr-1"></i> Close</button></div></div>');
                var dataurut = [{ nourut: nourut, nama_poli: nama_poli, pkmid: pkmid, poli_id: poli_id, nama_dokter: nama_dokter, base: "" }];
                var typeData = { broadType: 'panggilAntrian', data: dataurut };
                conn.sendMsg(typeData);
            } else {
                $('.message').html(result.message).show();
            }
        });
        return false;
    }

    function batalkan_antrian() {
        var action = "dokter/rawatjalan/batalkan_antrian/";
        $.post(action, { 'id': poliqueue_id }, function(data, status) {
            var result = JSON.parse(data);
            if (result.message == '1') {
                $(".batalkan_antrian_selesai").modal("show");
            } else {
                $('.message').html(result.message).show();
            }
        });
        return false;
    }

    function getdetail(id) {
        location.href = "dokter/rawatjalan/detail_pasien/" + id;
    }
</script>

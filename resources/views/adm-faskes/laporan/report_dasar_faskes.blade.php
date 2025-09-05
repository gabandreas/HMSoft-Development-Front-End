<x-template-adm-faskes></x-template-adm-faskes>
<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center">
            <h2 id="heading-dash" style="margin-top: -20px;">Data Dasar Fasilitas Faskes</h2>
        </div>
    </div>
    <div class="clearfix-20"></div>
    <div class="row mt-5 dasar-faskes">
        <div class="col-md-12">
            <div class="group-49">
                <form method="post" onkeydown="return event.key != 'Enter';">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="subtitle-setting-report">Data Pasien Tahun <?php echo date('Y'); ?></label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 no-padding">
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-5">
                                    <h6>Nama Faskes</h6>
                                </div>
                                <div class="col-sm-6 col-md-7 text-right">
                                    <label>{{$puskesmas['puskesmasName']}}</label>
                                </div>
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-5">
                                    <label>Kode Faskes</label>
                                </div>
                                <div class="col-sm-6 col-md-7 text-right">
                                    <label>{{$puskesmas['puskesmasCode']}}</label>
                                </div>                                
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-5">
                                    <label>Kode Lama Faskes</label>
                                </div>
                                <div class="col-sm-6 col-md-7 text-right">
                                    <label>{{$puskesmas['puskesmasOldCode']}}</label>
                                </div> 
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-5">
                                    <label>Jenis Faskes</label>
                                </div>
                                <div class="col-sm-6 col-md-7 text-right">
                                    <label>{{$puskesmas['facility']}}</label>
                                </div> 
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-5">
                                    <label>Provinsi</label>
                                </div>
                                <div class="col-sm-6 col-md-7 text-right">
                                    <label>{{$puskesmas['province']}}</label>
                                </div> 
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-5">
                                    <label>Kota / Kabupaten</label>
                                </div>
                                <div class="col-sm-6 col-md-7 text-right">
                                    <label>{{$puskesmas['city']}}</label>
                                </div> 
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-5">
                                    <label>Kecamatan</label>
                                </div>
                                <div class="col-sm-6 col-md-7 text-right">
                                    <label>{{$puskesmas['subDistrict']}}</label>
                                </div> 
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-5">
                                    <label>Kelurahan</label>
                                </div>
                                <div class="col-sm-6 col-md-7 text-right">
                                    <label>{{$puskesmas['village']}}</label>
                                </div> 
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-5">
                                    <label>Alamat</label>
                                </div>
                                <div class="col-sm-6 col-md-7 text-right">
                                    <label>{{$puskesmas['address']}}</label>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6 no-padding">
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-5">
                                    <label>Email Faskes</label>
                                </div>
                                <div class="col-sm-6 col-md-7 text-right">
                                    <label>{{$puskesmas['email']}}</label>
                                </div> 
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-5">
                                    <label>No Handphone Faskes</label>
                                </div>
                                <div class="col-sm-6 col-md-7 text-right">
                                    <label>{{$puskesmas['phone']}}</label>
                                </div> 
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-5">
                                    <label>PIC Name</label>
                                </div>
                                <div class="col-sm-6 col-md-7 text-right">
                                    <label>{{$puskesmas['pic']}}</label>
                                </div> 
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-5">
                                    <label>PIC Phone Number</label>
                                </div>
                                <div class="col-sm-6 col-md-7 text-right">
                                    <label>{{$puskesmas['picPhone']}}</label>
                                </div> 
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-5">
                                    <label>Latitude</label>
                                </div>
                                <div class="col-sm-6 col-md-7 text-right">
                                    <label>{{$puskesmas['latitude']}}</label>
                                </div> 
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-5">
                                    <label>Longitude</label>
                                </div>
                                <div class="col-sm-6 col-md-7 text-right">
                                    <label>{{$puskesmas['longitude']}}</label>
                                </div> 
                            </div>
                        </div>
                    </div>                    

                </form>
            </div>

            <div class="group-49">
                <div class="row">
                    <div class="col-md-12 no-padding">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="subtitle-setting-report">Data Jumlah Dokter</label>
                            </div>
                        </div>
                        @for ($i = 0; $i < count($users); $i++)
                            <div class="form-group row mt-2">
                                <div class="col-sm-6 col-md-6">
                                     <h6>Dokter {{ $users[$i]['poliName'] }}</h6>
                                </div>
                                <div class="col-sm-6 col-md-6 text-right">
                                    <label>{{ $users[$i]['total'] }} Dokter</label>
                                </div> 
                            </div>
                        @endfor
                        </div>
                    </div>
                </div>
                        
                        
                        

            <div class="form-group row mt-5">
                <div class="col-12 text-right">
                    <input type="button" value="Excel" class="btn-noprint btn btn-ijo" id="btn-filter" onclick="return printxls();" />
                    <!-- <input type="button" value="Cetak" class="btn-noprint btn btn-ungu" id="btn-filter" onclick="return printPdf();" /> -->
                    <a onclick="return printPdf();" class="btn btn-ungu ml-2">
                        <img class="ukuran-icon-setting-faskes" src="/icons/print-white-icon.svg">
                        Cetak
                    </a>
                </div>

            </div>
        </div>
    </div>
    <!--end row-->

</div>
<!--end rectangle-11-->
<script type="text/javascript">
    var table;

    function printPdf() {
        window.print();
    }

    $(document).ready(function() {

        //datatables
        table = $('#datatable').DataTable({


            "processing": true, //Feature control the processing indicator.
            "serverSide": true, //Feature control DataTables' server-side processing mode. 
            "searching": false,
            "ordering": false,
            "lengthMenu": [10, 25, 50, 100],
            
            // Load data for the table's content from an Ajax source
            "ajax": {
                "url": "adm-faskes/report_pengunjung/datatables",
                "type": "POST",
                "data": function(data) {
                    data.bulan = $('#bulan').val();
                    data.tahun = $('#tahun').val();

                }

            },

            drawCallback: function(settings) {
                $('[data-toggle="tooltip"]').tooltip();
            },


            createdRow: function(row, data, dataIndex) {
                //    $(row).attr('class', 'tr-pemeriksaan'); 
                // $('#jmlh_pasien').append(data.jmlh_pasien);
                // $( row ).find('td:eq(5)').attr('class', 'text-danger'); 
            },
            "columns": [{
                    "data": "gender",
                    width: 10,
                    "class": "text-center",
                },
                {
                    "data": "total",
                    width: 100,
                    "class": "text-center",
                },

                s

            ],
            //Set column definition initialisation properties.
            "columnDefs": [{
                "targets": [0], //first column / numbering column
                "orderable": false, //set not orderable
            }, ],


        });
        // Array to track the ids of the details displayed rows

        $('#btn-filter').click(function() { //button filter event click
            table.ajax.reload(); //just reload table
        });
        /* $('#btn-reset').click(function(){ //button reset event click
             $('#form-filter')[0].reset();
             table.ajax.reload();  //just reload table
         });*/


    });


    function printxls() {


        var bulan = $('#bulan').val();
        var tahun = $('#tahun').val();

        var $form = $(document.createElement('form')).css({
            display: 'none'
        }).attr("method", "POST").attr("action", "adm-faskes/adm-faskes/laporan/report_dasar_faskes/xlsreport_mostly");
        var $bulan = $(document.createElement('input')).attr('name', 'bulan').val(bulan);
        var $tahun = $(document.createElement('input')).attr('name', 'tahun').val(tahun);


        $form.append($bulan, $tahun);
        $("body").append($form);
        $form.submit();
        // }

    }
</script>
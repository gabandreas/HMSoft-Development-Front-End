<x-template-adm-faskes></x-template-adm-faskes>
<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center">
            <h2 id="heading-dash" style="margin-top: -20px;">Laporan - Pemindahan Penjamin Pasien</h2>
        </div>
    </div>
    <div class="clearfix-20"></div>
    <div class="row mt-5">
        <div class="col-md-12">
            <form method="post" onkeydown="return event.key != 'Enter';">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="form-group row mt-2">
                            <div class="col-sm-3 label-form no-padding">Nomor RM</div>
                            <input type="text" class="form-control  col-sm-9" name="patientId" id="patientId" placeholder="Masukkan No, Rekam Medis">
                        </div>
                        <div class="form-group row mt-2">
                            <div class="col-sm-3 label-form no-padding">Periode Dari</div>
                            <input type="date" name="dari" id="dari" class="form-control col-sm-9" placeholder="Dari" />
                        </div>
                        <div class="form-group row mt-2 ">
                            <div class="col-sm-3 label-form no-padding">Sampai Ke</div>
                            <input type="date" name="sampai" id="sampai" class="form-control col-sm-9" placeholder="Sampai" />
                        </div>
                    </div>
                </div>

                <div class="form-group row justify-content-center mt-5">
                    <div class="col-sm-12 col-md-8 text-right">
                        <input type="button" value="Tampilkan" class="btn btn-ijo" id="btn-filter" />
                        <a onclick="printxls();" class="btn btn-ijo ml-2">
                            <img class="ukuran-icon-faskes-setting" src="/icons/unduh-excel-icon.svg">
                            Unduh Excel
                        </a>
                    </div>
                </div>
               
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table class="table HMS-table-style table-striped text-center" id="datatable" style="width:100%">
                    <thead class="thead-tosca ">
                        <tr>
                            <th class="align-middle" rowspan="2">No</th>
                            <th class="align-middle" rowspan="2">No RKM</th>
                            <th class="align-middle" rowspan="2">Nama</th>
                            <th class="align-middle" rowspan="2">Tanggal Registrasi</th>
                            <th class="align-middle" rowspan="2">Tanggal Edit Penjamin</th>
                            <th class="align-middle" rowspan="2">User</th>
                            <th class="align-middle" colspan="2">Penjamin</th>
                        </tr>
                        <tr>
                            <th>Asal</th>
                            <th>Ke</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($object))
                            @foreach ($object as  $row)
							<tr>
                                <td scope="row">{{ $loop->iteration }}</th> {{-- Untuk nomor urut --}}
                                <td style="white-space: nowrap;">{{ $row['patientId'] }}</td>
                                <td style="white-space: nowrap;">{{ $row['patientName'] }}</td>
                                <td style="white-space: nowrap;">{{ date('Y-m-d', strtotime($row['regisDate'])) }}</td>
                                <td style="white-space: nowrap;">{{ date('Y-m-d', strtotime($row['editDate'])) }}</td>
                                <td style="white-space: nowrap;">{{ $row['userOfficer'] }}</td>
                                <td style="white-space: nowrap;">{{ $row['insuranceNameBefore'] }}</td>
                                <td style="white-space: nowrap;">{{ $row['insuranceNameAfter'] }}</td>
                            </tr>
                            @endforeach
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
        </div>
    </div>
</div>
<script type="text/javascript">
    


    function printxls() {


        var start = $('#dari').val();
        var end = $('#sampai').val();
        var patientId = $('#patientId').val();

        var $form = $(document.createElement('form')).css({
            display: 'none'
        }).attr("method", "POST").attr("action", "adm-faskes/edit_penjamin/xlsreport");
        var $start = $(document.createElement('input')).attr('name', 'dari').val(start);
        var $end = $(document.createElement('input')).attr('name', 'sampai').val(end);
        var $patientId = $(document.createElement('input')).attr('name', 'patientId').val(patientId);
        

        $form.append($start, $end, $patientId);
        $("body").append($form);
        $form.submit();
        // }

    }




   
</script>
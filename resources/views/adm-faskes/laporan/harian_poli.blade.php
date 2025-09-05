<x-template-adm-faskes></x-template-adm-faskes>
<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center">
            <h2 id="heading-dash">Laporan - Harian Poli Klinik</h2>
        </div>
    </div>
    <div class="clearfix-20"></div>
    <div class="row mt-5">
        <div class="col-md-12">
            <form method="post" onkeydown="return event.key != 'Enter';">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="form-group row mt-2">
                            <div class="col-sm-3 label-form no-padding">Poli/Ruangan</div>
                            <select name="poliId" id="poliId" class="form-control col-sm-9">
                                <option value="">Pilih Poli</option>
                                     @foreach ($poli as  $value)  
                                    <option value="{{$value['id']}}">{{$value['poliName']}}</option>
                                     @endforeach
                            </select>
                        </div>
                        <div class="form-group row mt-2">
                            <div class="col-sm-3 label-form no-padding">Nama Dokter</div>
                            <select name="doctorId" id="doctorId" class="form-control col-sm-9">
                                <option value="">Pilih Dokter</option>
                                 @foreach ($dokter as  $value)  
                                   <option value="{{$value['id']}}">{{$value['fullname']}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group row mt-2">
                            <div class="col-sm-3 label-form no-padding">Penjamin</div>
                            <select name="insuranceId" id="insuranceId" class="form-control col-sm-9">
                                <option value="">Pilih Penjamin</option>
                               
                            </select>
                        </div>
                        <div class="form-group row mt-2">
                            <div class="col-sm-3 label-form no-padding">Periode Dari</div>
                            <input type="date" name="dari" id="dari" class="form-control col-sm-9" placeholder="Dari" />
                        </div>
                        <div class="form-group row mt-2">
                            <div class="col-sm-3 label-form no-padding">Sampai Ke</div>
                            <input type="date" name="sampai" id="sampai" class="form-control col-sm-9" placeholder="Sampai" />
                        </div>
                    </div>
                </div>
                <div class="form-group row justify-content-center mt-5">
                    <div class="col-8 text-right">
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
                <table class="table HMS-table-style table-striped" id="datatable">
                    <thead class="thead-tosca">
                        <tr>
                            <th class="align-middle" scope="col">No</th>
                            <th class="align-middle" scope="col">Tanggal</th>
                            <th class="align-middle" scope="col">Nama Pasien</th>
                            <th class="align-middle" scope="col">No RKM</th>
                            <th class="align-middle" scope="col">No KTP</th>
                            <th class="align-middle" scope="col">Penjamin</th>
                            <th class="align-middle" scope="col">Jenis Kelamin</th>
                            <th class="align-middle" scope="col">Diagnosa</th>
                            <th class="align-middle" scope="col">Alamat</th>
                            <th class="align-middle" scope="col">Kelurahan</th>
                            <th class="align-middle" scope="col">Tempat,Tanggal Lahir</th>
                            <th class="align-middle" scope="col">Jenis Kunjungan</th>
                            <th class="align-middle" scope="col">Poli/Ruangan</th>
                            <th class="align-middle" scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody >
                        @if (!empty($object))
                            @foreach ($object as  $row)
							<tr>
                                <td scope="row">{{ ($object->currentPage() - 1) * $object->perPage() + $loop->iteration }}</td></th> {{-- Untuk nomor urut --}}
                                <td style="white-space: nowrap;">{{ date('Y-m-d', strtotime($row['createdDate'])) }}</td>
                                <td style="white-space: nowrap;">{{ $row['patientName'] }}</td>
                                <td>{{ $row['patientId'] }}</td>
                                <td>{{ $row['ktpNumber'] }}</td>
                                <td>{{ $row['insuranceName'] }}</td>
                                <td>{{ $row['gender'] }}</td>
                                <td>{{ $row['diagnosis'] }}</td>
                                <td>{{ $row['village'] }}</td>
                                <td>{{ $row['subDistrict'] }}</td>
                                <td>{{ $row['birthPlace'] }}, {{date('d-m-Y',strtotime($row['birthDate'])) }}</td>
                                <td>{{ $row['typeOfVisit'] }}</td>
                                <td>{{ $row['poliName'] }}</td>
                                <td><strong>{{ $row['status'] }}</strong></td>
                                <td>
                                    
                                </td>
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
    </div>



<script type="text/javascript">
    function printxls() {


        var start = $('#dari').val();
        var end = $('#sampai').val();
        var poliId = $('#poliId').val();
        var doctorId = $('#doctorId').val();
        var insuranceId = $('#insuranceId').val();
        

        var $form = $(document.createElement('form')).css({
            display: 'none'
        }).attr("method", "POST").attr("action", "adm-faskes/adm-faskes/laporan/harian_poli/xlsreport");
        var $start = $(document.createElement('input')).attr('name', 'dari').val(start);
        var $end = $(document.createElement('input')).attr('name', 'sampai').val(end);
        var $poliId = $(document.createElement('input')).attr('name', 'poliId').val(poliId);
        var $doctorId = $(document.createElement('input')).attr('name', 'doctorId').val(doctorId);
        var $insuranceId = $(document.createElement('input')).attr('name', 'insuranceId').val(insuranceId);
        

        $form.append($start, $end, $poliId, $doctorId, $insuranceId);
        $("body").append($form);
        $form.submit();
        // }

    }
</script>




   
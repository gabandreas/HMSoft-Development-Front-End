<x-dokter.template />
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
        border-radius: 5px;
        margin: 5px;
    }

    .table-responsive a.active {
        background-color: #4CAF50;
        color: white;
    }
</style>

<!-- Page Content -->
<div class="bg">
    <div class="container">
        <div class="dashboard">
            <div class="dashboard-background-dashboard">
                <div class="clearfix-75"></div>

                <div class="rectangle-11">
                    <div class="container">
                        <h2 class="text-center" id="heading-dash">Riwayat Pemeriksaan Pasien Rawat Jalan</h2>
                        <div class="clearfix-45"></div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="group-49">
                                    <div class="row mb-3">
                                        <div class="col-lg-12" style="padding: 0px 8px 0 8px;">
                                            <form action="{{ url('/dokter/riwayat_rawatjalan') }}" method="POST" id="form-filter">
												@csrf
                                                <div class="row mb-3">
                                                    <div class="col-lg-3" style="padding-left: 0;">
                                                        <label>Input Kata Kunci</label>
                                                        <input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari kata kunci disini">
                                                    </div>
                                                    <div class="col-lg-7" style="padding-right: 0; padding-left: 0;">
                                                        <div class="form-group row daterange">
                                                            <div class="col-lg-4" style="padding-left: 0;">
                                                                <label>Start Date</label>
                                                                <input type="date" name="startdate" id="startdate" class="form-control col-sm-12 mb-2" placeholder="yyyy-mm-dd" title="Input Start-Date" data-toggle="tooltip" data-placement="bottom" autocomplete="off" style="padding-right: 0px;" value="{{ request('startdate') ?? '' }}">
                                                            </div>
                                                            <div class="col-lg-4" style="padding-left: 0;">
                                                                <label>End Date</label>
                                                                <input type="date" name="enddate" id="enddate" class="form-control col-sm-12 mb-2" placeholder="yyyy-mm-dd" title="Input End-Date" data-toggle="tooltip" data-placement="bottom" autocomplete="off" style="padding-right: 0px;" value="{{ request('enddate') ?? '' }}">
                                                            </div>
                                                            <div class="col-md-3 col-xl-2 text-right" style="padding-left: 0;">
                                                                <label class="trans-text">.</label>
                                                                <button type="submit" id="btn-filter" class="btn btn-cari col-sm-12">
                                                                    <i class="fa fa-search fa-fw"></i> Cari
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 text-right" style="padding-left: 0;">
                                                        <label class="trans-text">.</label>
                                                        <input type="reset" id="btn-reset" value="Reset" class="btn btn-biru col-sm-12" />
                                                    </div>
                                                </div>
                                            </form>

                                            <div class="table-responsive">
                                                <table id="datatable" class="table table-striped HMS-table-style" style="width: 100%;">
                                                    <thead class="thead-tosca text-center">
                                                        <tr>
                                                            <th class="align-middle" scope="col">No</th>
                                                            <th class="align-middle" scope="col">Nama Pasien</th>
                                                            <th class="align-middle" scope="col">No RKM</th>
                                                            <th class="align-middle" scope="col">Jumlah Periksa</th>
                                                            <th class="align-middle" scope="col">TGL BERAKHIR PERIKSA</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="text-center">
														@if (count($object) > 0)
															@foreach ($object as  $row)
															<tr
																id="{{ $row['medicalRecord'] }}" 
																style="cursor: pointer;" 
																title="Click to View Detail"
																onclick="window.location.href='{{ url('/dokter/pasien_periksa/' . $row['medicalRecord']) }}'"
															>

																<td scope="row">{{ $loop->iteration }}</th> {{-- Untuk nomor urut --}}
																<td style="white-space: nowrap;">{{ $row['patientName'] }}</td>
																<td style="white-space: nowrap;">{{ $row['medicalRecord'] }}</td>
																<td style="white-space: nowrap;">{{ $row['totalExamination'] }}</td>
																<td style="white-space: nowrap;">{{ $row['lastVisit'] }}</td>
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
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

<script>
    function showDetail(id) {
        location.href = 'dokter/riwayat_pemeriksaan/pasien_periksa/' + id;
    }

    $(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>

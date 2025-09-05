<x-kasir.template/>
        <!-- Tombol Start Shift -->
@if(strtolower($shift['status'] == 'Closed'))
    <div class="row">
        <div class="col-12">
            <div class="card card-body text-center mb-0">
                <div class="d-flex justify-content-center align-items-center">
                    <h4 class="text-bold-purple mb-0"><b>Anda Harus menekan "Start Shift" Button untuk memulai Transaksi</b></h4>
                    <a onclick="startCloseShift()" class="btn btn-primary text-white ml-4">Start Shift</a>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center">
        <h2 id="heading-dash">Report Pendapatan Kasir</h2>
        </div>
    </div>
    <div class="clearfix-45"></div>
    <div class="row justify-content-center">
        <div class="col-lg-6 no-padding">
            <div class="form-group row">
                <label for="inputNama" class="col-sm-4 col-form-label label-form">Tanggal</label>
                <div class="col-sm-8 form-field no-padding justify-content-end">
                    {{ date("l , d M Y") }}
                </div>
            </div>
            <div class="form-group row">
                <label for="inputNama" class="col-sm-4 col-form-label label-form">Cashier</label>
                <div class="col-sm-8 form-field no-padding justify-content-end">
                    {{ session('username') }}
                </div>
            </div>
            <div class="form-group row">
                <label for="inputKTP" class="col-sm-4 col-form-label label-form">Status</label>
                <div class="col-sm-8 form-field no-padding justify-content-end" id="status">
                    @if(strtolower($shift['status'] == 'Open'))
                        <a class="btn btn-status-open">Open</a>
                    @else
                        <a class="btn btn-status-closed">Closed</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5 mb-5 justify-content-center">
            @if(strtolower($shift['status']=='Open'))
                <div class="col-lg-6 text-center">
                    <a onclick="startCloseShift()" class="btn btn-closing ml-3">Closing</a>
                </div>
            @endif
    </div>

    <div class="row">
        <div class="col-md-12 no-padding">
            <form method="post" id="form-filter" onkeydown="return event.key != 'Enter';">
                <div class="form-group row">
                    <div class="col-sm-6 col-md-6 col-lg-2">
                        <label>Dari Tanggal</label>
                        <input type="date"  name="dari" id="dari" class="form-control col-sm-12 col-md-12 col-lg-12" />
                    </div>

                    <div class="col-sm-6 col-md-6 col-lg-2">
                        <label>Sampai Tanggal</label>
                        <input type="date" name="sampai" id="sampai" class="form-control col-sm-12 col-md-12 col-lg-12" />
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-5" style="padding-top: 30px;">
                        <input type="button" id="btn-filter" value="Cari" class="btn btn-ijo" />
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table class="table table-striped HMS-table-style" id="datatable" style="width:100%">
                    <thead class="thead-tosca text-center">
                        <tr>
                            <th class="align-middle" scope="col" >No</th>
                            <th class="align-middle" scope="col" >Kasir</th>
                            <th class="align-middle" scope="col" >Tanggal Report</th>
                            <th class="align-middle" scope="col" >Total Amount (Rp)</th>
                            <th class="align-middle" scope="col" >Cash Amount (Rp)</th>
                            <th class="align-middle" scope="col" >Transfer Bank (Rp)</th>
                            <th class="align-middle" scope="col" >Debit (Rp)</th>
                            <th class="align-middle" scope="col" >Tipe Asuransi</th>
                            <th class="align-middle" scope="col" >Start Shift</th>
                            <th class="align-middle" scope="col" >End Shift</th>
                            <th class="align-middle" scope="col" >Aksi</th>
                        </tr>
                       
                    </thead>
                    <tbody class="text-center">
                        @if (!empty($object) && count($object) > 0)
                            @foreach ($object as $row)
                                <tr class="tr-pemeriksaan">
                                    <td scope="row">{{ ($object->currentPage() - 1) * $object->perPage() + $loop->iteration }}</td>
                                    <td style="white-space: nowrap;" width="10">{{ $row['cashierOfficer'] }}</td>
                                    <td style="white-space: nowrap;" width="100">
                                        {{ !empty($row['startShift']) ? \Carbon\Carbon::parse($row['startShift'])->format('d-m-Y') : '-' }}
                                    </td>
                                    <td style="white-space: nowrap;" width="200">Rp{{ number_format($row['totalAmount'],2,'.',',') }}</td>
                                    <td style="white-space: nowrap;" width="100">Rp{{ number_format($row['tunai'],2,'.',',') }}</td>
                                    <td style="white-space: nowrap;" width="100">{{ number_format($row['transfer_bank']?? 0, 2, '.', ',') }}</td>                                              
                                    <td style="white-space: nowrap;" width="150">{{ number_format($row['debit']?? 0, 2, '.', ',') }}</td>
                                    <td style="white-space: nowrap;" width="100">{{ !empty($row['insuranceName']) ? $row['insuranceName'] : '-' }}</td>
                                    <td style="white-space: nowrap;" width="100" class="text-center">
                                        @if(!empty($row['startShift']))
                                            {{ \Carbon\Carbon::parse($row['startShift'])->format('d-m-Y') }}<br>
                                            {{ \Carbon\Carbon::parse($row['startShift'])->format('H:i:s') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td style="white-space: nowrap;" width="100" class="text-center">
                                        @if(!empty($row['endShift']))
                                            {{ \Carbon\Carbon::parse($row['endShift'])->format('d-m-Y') }}<br>
                                            {{ \Carbon\Carbon::parse($row['endShift'])->format('H:i:s') }}
                                        @else
                                            <a class="btn btn-endshift">Open</a>
                                        @endif
                                    </td>
                                    <td style="white-space: nowrap;" width="100" class="text-center">
                                        @if(!empty($row['endShift']))
                                            <a href="{{ url('/kasir/report/' . $row['shiftCashierId']) }}" class="text-info mr-2">
                                                <img class="infodown-icon" src="{{ asset('/icons/info-icon.svg') }}" title="Detail">
                                            </a>
                                            <a target="_blank" href="{{ url('cashier/report/print_report_summary_pdf/' . $row['shiftCashierId']) }}" class="text-warning">
                                                <img class="infodown-icon" src="{{ asset('/icons/unduh-excel-icon-item.svg') }}" title="Download PDF">
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                            <td colspan="10" style="text-align: center;">No data available in table</td>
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
    <!--end row-->

</div>
<!--end rectangle-11-->
<script type="text/javascript">
   


    function printxls() {
        
        var start = $('#dari').val();
        var end = $('#sampai').val();


        var $form = $(document.createElement('form')).css({
            display: 'none'
        }).attr("method", "POST").attr("action", "cashier/summary/xlsreport");
        var $start = $(document.createElement('input')).attr('name', 'dari').val(start);
        var $end = $(document.createElement('input')).attr('name', 'sampai').val(end);
     


        $form.append($start, $end);
        $("body").append($form);
        $form.submit();
        // }

    }




    function show_print(id) {
        url = "cashier/summary/print_report/" + id;
        newwindow = window.open(url, 'printing', 'height=auto,width=auto');
        if (window.focus) {
            newwindow.focus()
        }
        return false;
        /*$.get(url, function(data, status){

        });*/
    }

    function startCloseShift(shiftId) {
        fetch('/toggle-shift-status', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ shiftId: shiftId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Perbarui UI berdasarkan status baru
                const statusElement = document.getElementById('status');
                const closingButton = document.querySelector('.btn-closing');
                if (data.status.toLowerCase() === 'open') {
                    statusElement.innerHTML = '<a class="btn btn-status-open">Open</a>';
                    closingButton.style.display = 'block'; // Tampilkan tombol Closing
                } else {
                    statusElement.innerHTML = '<a class="btn btn-status-closed">Closed</a>';
                    closingButton.style.display = 'none'; // Sembunyikan tombol Closing
                }
            } else {
                alert('Failed to toggle shift status: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }




   
</script>
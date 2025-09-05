<x-kasir.template/>
<style>
    .table-custom {
        border-collapse: collapse;
        width: 100%;
    }

    .table-custom th, .table-custom td {
        padding: 6px 8px;
        text-align: center;
        vertical-align: middle;
        border: 1px solid #ddd;
    }

    .table-custom thead th {
        background-color: #00DF98;
        color: white;
        font-weight: bold;
        border-bottom: 1px solid #ddd;
    }

    .table-custom thead tr:first-child th {
        border-bottom: none; /* Hapus border bawah pada baris pertama */
        padding-bottom: 0; /* Hilangkan padding bawah */
    }

    .table-custom thead tr:last-child th {
        padding-top: 0; /* Hilangkan padding atas */
    }
</style>

<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center">
        <h2 id="heading-dash">Laporan Pendapatan Kasir</h2>
        </div>
    </div>
    <div class="clearfix-45"></div>
    <div class="row">
        <div class="col-md-12 no-padding">
            <form action="/kasir/report/{shiftCashierId}" method="post" id="form-filter" onkeydown="return event.key != 'Enter';">
                @csrf
                <div class="form-group row justify-content-center">
                    <div class="col-sm-6 col-md-6 col-lg-3">
                        <label>Nama Dokter</label>
                        <select name="nama_dokter" id="nama_dokter" class="form-control col-sm-12">
                            <option value="">Pilih Dokter</option>
                                @foreach($dokter as $value)
                                    <option value="{{ $value['fullname'] }}">{{ $value['fullname'] }}</option>
                                @endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 col-md-6 col-lg-2">
                        <label>Poli</label>
                        <select name="nama_poli" id="nama_poli" class="form-control col-sm-12">
                            <option value="">Pilih Poli</option>
                                @foreach($poli as $value)
                                    <option value="{{ $value['poliName'] }}">{{ $value['poliName'] }}</option>
                                @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-1" style="padding-top: 30px;">
                        <input type="submit" id="btn-filter" value="Cari" class="btn btn-ijo" />
                    </div>
                </div>
                <div class="form-group row mt-4 text-center">                    
                    <div class="col-sm-12">
                        <a href="{{ url('cashier/report/print_report_summary_pdf/' . $shiftCashierId) }}" target="_blank" class="btn btn-ungu">Download PDF</a>
                        <button type="button" onclick="printxls();" class="btn btn-biru ml-3">Unduh Excel</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table class="table table-striped HMS-table-style" id="datatable">
                    <thead class="thead-tosca text-center">
                        <tr>
                            <th class="align-middle" scope="col" rowspan="2">No</th>
                            <th class="align-middle" scope="col" rowspan="2">No. RKM</th>
                            <th class="align-middle" scope="col" rowspan="2">Nama Pasien</th>
                            <th class="align-middle" scope="col" rowspan="2">Nama Penjamin</th>
                            <th class="align-middle" scope="col" rowspan="2">Ruangan/Poli</th>
                            <th class="align-middle" scope="col" rowspan="2">Transfer/ Tunai/ Debit</th>
                            <th class="align-middle" scope="col" rowspan="2">Nama Bank</th>
                            <th class="align-middle" scope="col" rowspan="2">Dokter</th>
                            <th class="align-middle" scope="col" colspan="4" class="text-center">Jml Tagihan</th> 
                            <th class="align-middle" scope="col" rowspan="2">Status</th>
                            <th class="align-middle" scope="col" rowspan="2">Aksi</th>
                        </tr>
                        <tr>
                            <th class="align-middle" scope="col">Pendaftaran</th>
                            <th class="align-middle" scope="col">Tindakan</th>
                            <th class="align-middle" scope="col">Obat</th>
                            <th class="align-middle" scope="col">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($object) && $object->count() > 0)
                            @foreach ($object as $row)
                                <tr class="tr-pemeriksaan">
                                    <td scope="row">{{ ($object->currentPage() - 1) * $object->perPage() + $loop->iteration }}</td>
                                    <td style="white-space: nowrap;">{{ $row['patientId'] ?? '-' }}</td>
                                    <td style="white-space: nowrap;">{{ $row['patientName'] ?? '-' }}</td>
                                    <td style="white-space: nowrap;">{{!empty($value['insuranceName']) ? $value[insuranceName] : '-'}}</td>
                                    <td style="white-space: nowrap;">{{ $row['poliName'] ?? '-' }}</td>
                                    <td style="white-space: nowrap;">
                                        @if(isset($row['paymentMethodName']))
                                            @if($row['paymentMethodName'] === 'NULL')
                                                -
                                            @elseif($row['paymentMethodName'] === 'Transfer_Bank')
                                                Transfer Bank
                                            @else
                                                {{ $row['paymentMethodName'] }}
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td style="white-space: nowrap;">{{ $row['bankName'] ?? '-' }}</td>
                                    <td style="white-space: nowrap;">{{ $row['doctorName'] ?? '-' }}</td>
                                    <td style="white-space: nowrap;">Rp{{ isset($row['pemeriksaan']) && is_numeric($row['pemeriksaan']) ? number_format($row['pemeriksaan'], 2, '.', ',') : '0.00' }}</td>
                                    <td style="white-space: nowrap;">Rp{{ isset($row['tindakan']) && is_numeric($row['tindakan']) ? number_format($row['tindakan'], 2, '.', ',') : '0.00' }}</td>
                                    <td style="white-space: nowrap;">Rp{{ isset($row['obat']) && is_numeric($row['obat']) ? number_format($row['obat'], 2, '.', ',') : '0.00' }}</td>
                                    <td style="white-space: nowrap;">Rp{{ isset($row['total']) && is_numeric($row['total']) ? number_format($row['total'], 0, '.', ',') : '0' }}</td>
                                    <td style="white-space: nowrap;">
                                        @if(isset($row['status']))
                                            {{ str_replace('_', ' ', $row['status']) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td style="white-space: nowrap;"></td>
                                </tr>
                            @endforeach
                    @else
                        <tr>
                            <td colspan="14" style="text-align: center;">No data available in table</td>
                        </tr>
                    @endif

                    </tbody>
                </table>
                <table class="table table-striped HMS-table-style" style="width:100%;">
                    <tr>
                        <th colspan="1" class="text-right">Jumlah Pasien</th>
                        <th colspan="1" class="text-left" id="jmlh_pasien"></th>
                        <th colspan="5" class="text-right">Total Pendapatan</th>
                        <th colspan="1" class="text-left" id="grandtotal"></th>
                        <th colspan="1" class="text-center"></th>
                    </tr>
                </table>
            </div>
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
    <div class="row mt-5">
        <div class="col-lg-4">
            <div class="table-responsive">
                <table class="table table-striped HMS-table-style" id="table_description" style="width:100%">
                    <thead class="thead-tosca text-center">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Description</th>
                            <th scope="col">Total (Rp)</th>
                            <!-- <th scope="col" rowspan="2" class="text-center">AKSI</th> -->
                        </tr>
                    </thead>
                    <tbody class="text-center" id="table_body_description">

                    </tbody>
                    <tfoot>
                        <tr style="background-color: #E6FCF5;">
                            <th colspan="2" class="text-left">Total</th>
                            <th colspan="1" class="text-left" id="total_description"></th>
                        </tr>
                        <tr style="background-color: #E6FCF5;">
                            <th colspan="2" class="text-left" >Closing Summary</th>
                            <th colspan=" 1" class="text-left" id="total_closing_summary"></th>
                        </tr>
                    </tfoot>

                </table>
            </div>
        </div>

    </div>

</div>
<!--end rectangle-11-->
<script type="text/javascript">
    function printxls() {


        var doctor = $('#nama_dokter').val();
        var poliname = $('#nama_poli').val();
        var insurance = $('#asuransi').val();
        var paymentMethodType = $('#paymentMethodType').val();
        var bankName = $('#bankName').val();
        var shiftCashierId = $('#shiftCashierId').val();


        var $form = $(document.createElement('form')).css({
            display: 'none'
        }).attr("method", "POST").attr("action", "cashier/report/xlsreport");

        var $doctor = $(document.createElement('input')).attr('name', 'nama_dokter').val(doctor);
        var $poliname = $(document.createElement('input')).attr('name', 'nama_poli').val(poliname);
        var $insurance = $(document.createElement('input')).attr('name', 'asuransi').val(insurance);
        var $paymentMethodType = $(document.createElement('input')).attr('name', 'paymentMethodType').val(paymentMethodType);
        var $shiftCashierId = $(document.createElement('input')).attr('name', 'shiftCashierId').val(shiftCashierId);




        $form.append($doctor, $poliname, $insurance, $paymentMethodType, $shiftCashierId);
        $("body").append($form);
        $form.submit();
        // }

    }




    function show_print(id) {
        url = "cashier/report/print_report/" + id;
        newwindow = window.open(url, 'printing', 'height=auto,width=auto');
        if (window.focus) {
            newwindow.focus()
        }
        return false;
        /*$.get(url, function(data, status){

        });*/
    }

    function selectPaymentMethodType(val) {
        let formData = new FormData();
        let listBank = document.getElementById('bankName');
        listBank.options.length = 0;
        formData.append('paymentMethodType', val);
        // var formData = {
        //  paymentMethodType: val
        // };
        $.ajax({
            type: "POST",
            data: formData,
            url: "</cashier/method_bayar/getmethodbayar",
            contentType: false,
            processData: false,
            success: function(res) {
                let result = JSON.parse(res).result;
                // console.log('result : ', result);
                if (result != '') {
                    result.forEach(element => {
                        if (element.isDeleted === 'Aktif') {
                            let option = document.createElement('option');
                            option.value = element.paymentMethodName;
                            option.text = element.paymentMethodName;
                            listBank.add(option, null);
                        }
                    });
                } else {
                    let option = document.createElement('option');
                    option.value = '';
                    option.text = 'Semua Bank';
                    listBank.add(option, null);

                }
                // result.map((key, value) => console.log("key", key, "value:", value));
                // let listBank = document.getElementById('list_bank');
                // result.map
                // console.log('listbank :', listBank);

            },
            error: function(err) {
                // console.log('err : ', err);
            }
        })
    }
</script>
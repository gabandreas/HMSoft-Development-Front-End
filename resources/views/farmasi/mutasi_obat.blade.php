<x-farmasi.template />
<style>
     .table {
        border-collapse: collapse;
        width: 100%;
    }

    .table th, .table td {
        padding: 6px 8px; 
        text-align: center;
        vertical-align: middle;
        border: 1px solid #ddd; 
    }

    .table thead th {
        background-color: #00DF98; 
        color: white;
        font-weight: bold;
    }

    .table tbody tr:nth-child(even) {
        background-color: #f9f9f9; 
    }
</style>
<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center">
            <h2 id="heading-dash">Mutasi Obat</h2>
        </div>
    </div>

    <div class="clearfix-45"></div>

    <div class="row mt-2">
        <div class="col-md-12">
            <form method="post" onkeydown="return event.key != 'Enter';" action="/farmasi/mutasi_obat">
                @csrf
                <div class="row">
                    <div class="col-md-2">
                        <label class="label-form" for="tipe">Status</label>
                        <select name="tipe" id="tipe" class="form-control tipe" required>
                            <option value="All">All</option>
                            <option value="Penjualan">Pengeluaran</option>
                            <option value="Penerimaan">Pemasukan</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="label-form" for="bulan">Bulan</label>
                        <select name="bulan" id="bulan" class="form-control bulan" required>
                            <option value="01" selected>Januari</option>
                            <option value="02">Februari</option>
                            <option value="03">Maret</option>
                            <option value="04">April</option>
                            <option value="05">Mei</option>
                            <option value="06">Juni</option>
                            <option value="07">Juli</option>
                            <option value="08">Agustus</option>
                            <option value="09">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="label-form" for="tahun">Tahun</label>
                        <select name="tahun" id="tahun" class="form-control tahun" required>
                            @for ($i = 0; $i <= 30; $i++)
                                <option value="{{ now()->year - $i }}" {{ $i == 0 ? 'selected' : '' }}>
                                    {{ now()->year - $i }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col pr-0">
                        <label class="label-form" style="color: transparent;">.</label>
                        <div>
                            <input type="submit" value="Tampilkan" class="btn btn-ungu" id="btn-filter" />
                            <a class="btn btn-ijo float-right" onclick="printxls();">
                                <img class="export-icon" src="/icons/unduh-excel-icon.svg" alt="Unduh Excel">
                                Unduh Excel
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row mt-1">
                    <div class="col">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="{{ old('SemuaObat',$semua_obat) }}" id="SemuaObat" name="SemuaObat"{{!empty($semua_obat) ? 'checked':''}}>
                            <label class="form-check-label">
                                Tampilkan Semua Obat
                            </label>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="row">
    <div class="col-lg-12">
        <div class="table-responsive">
            <table class="table HMS-table-style table-striped" id="datatable2" style="width:100%">
        @if($type == 'All' || $type == null)
            <thead class="text-center thead-tosca">
                <tr>
                    <th colspan="66">Daftar Pemakaian Obat</th>
                </tr>
                <tr class="text-center">
                    <th rowspan="3" style="vertical-align: middle;">No</th>
                    <th rowspan="3" style="vertical-align: middle; border-left: 3px solid white; border-right: 3px solid white;">Nama Obat</th>
                    @for ($i = 1; $i <= 31; $i++)
                        <th colspan="2">{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</th>
                    @endfor
                    <th colspan="2" style="vertical-align: middle; border-left: 3px solid white;">Total</th>
                </tr>
                <tr>
                    @for ($i = 1; $i <= 31; $i++)
                        <th style="width: 40px;">MASUK</th>
                        <th style="width: 40px;">
                            <div class="background-keluar">KELUAR</div>
                        </th>
                    @endfor
                    <th style="width: 40px;">MASUK</th>
                    <th style="width: 40px;">
                        <div class="background-keluar">KELUAR</div>
                    </th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($object) && $object->count() > 0)
                    @foreach ($object as $row)
                        <tr class="tr-pemeriksaan">
                            <td scope="row">{{ ($object->currentPage() - 1) * $object->perPage() + $loop->iteration }}</td>
                            <td style="white-space: nowrap;">{{ $row['nama'] }}</td>
                            
                            @for ($i = 1; $i <= 31; $i++)
                                <td style="white-space: nowrap;">
                                    {!! $row['tanggal_' . $i . '_Penerimaan'] ?? "<div style='font-size: 20px;'><b>-</b></div>" !!}
                                </td>
                                <td style="white-space: nowrap;">
                                    {!! $row['tanggal_' . $i . '_Penjualan'] ?? "<div style='font-size: 20px;'><b>-</b></div>" !!}
                                </td>
                            @endfor

                            <td style="white-space: nowrap;">{!! $row['total_Penerimaan'] ?? "<div style='font-size: 20px;'><b>-</b></div>" !!}</td>
                            <td style="white-space: nowrap;">{!! $row['total_Penjualan'] ?? "<div style='font-size: 20px;'><b>-</b></div>" !!}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="66" style="text-align: center;">No data available in table</td>
                    </tr>
                @endif
            </tbody>
            </table>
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
        @else
            <thead class="text-center thead-tosca">
                <tr>
                    <th colspan="34">Daftar Pemakaian Obat</th>
                </tr>
                <tr class="text-center">
                    <th rowspan="3" style="vertical-align: middle;">No</th>
                    <th rowspan="3" style="vertical-align: middle; border-left: 3px solid white; border-right: 3px solid white;">Nama Obat</th>
                    @for ($i = 1; $i <= 31; $i++)
                        <th>{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</th>
                    @endfor
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($object) && $object->count() > 0)
                    @foreach ($object as $row)
                        <tr class="tr-pemeriksaan">
                            <td scope="row">{{ ($object->currentPage() - 1) * $object->perPage() + $loop->iteration }}</td>
                            <td style="white-space: nowrap;">{{ $row['nama'] }}</td>
                            
                            @for ($i = 1; $i <= 31; $i++)
                                <td style="white-space: nowrap;">
                                    {!! $row['tanggal_' . $i . '_Penerimaan'] ?? "<div style='font-size: 20px;'><b>-</b></div>" !!}
                                </td>
                            @endfor

                            <td style="white-space: nowrap;">{!! $row['total_Penerimaan'] ?? "<div style='font-size: 20px;'><b>-</b></div>" !!}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="34" style="text-align: center;">No data available in table</td>
                    </tr>
                @endif
            </tbody>
            </table>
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
        @endif

<script>
    // Menyimpan nilai pilihan ke localStorage saat perubahan
    document.getElementById('tipe').addEventListener('change', function() {
        localStorage.setItem('tipe', this.value);
    });

    document.getElementById('bulan').addEventListener('change', function() {
        localStorage.setItem('bulan', this.value);
    });

    document.getElementById('tahun').addEventListener('change', function() {
        localStorage.setItem('tahun', this.value);
    });

    // Mengambil nilai dari localStorage dan menetapkan pilihan saat halaman dimuat
    window.onload = function() {
        var selectedTipe = localStorage.getItem('tipe');
        if (selectedTipe) {
            document.getElementById('tipe').value = selectedTipe;
        }

        var selectedBulan = localStorage.getItem('bulan');
        if (selectedBulan) {
            document.getElementById('bulan').value = selectedBulan;
        }

        var selectedTahun = localStorage.getItem('tahun');
        if (selectedTahun) {
            document.getElementById('tahun').value = selectedTahun;
        }
    }
</script>
<script type="text/javascript">
    
    $("#SemuaObat").click(function() {
            if ($(this).is(":checked")) {
                $("#SemuaObat").val("Semua Obat");
            }else{
                $("#SemuaObat").val("");
            }
    }); 
    

    function printxls() {

        var tipe = $('#tipe').val();
        var bulan = $('#bulan').val();
        var tahun = $('#tahun').val();
        var semua_obat = $('#SemuaObat').val();
        

        var $form = $(document.createElement('form')).css({
            display: 'none'
        }).attr("method", "POST").attr("action", "farmasi/laporan/excel_mutasi_obat");
        var $tipe = $(document.createElement('input')).attr('name', 'tipe').val(tipe);
        var $bulan = $(document.createElement('input')).attr('name', 'bulan').val(bulan);
        var $tahun = $(document.createElement('input')).attr('name', 'tahun').val(tahun);
        var $semua_obat = $(document.createElement('input')).attr('name', 'semua_obat').val(semua_obat);


        $form.append($tipe, $bulan, $tahun, $semua_obat);
        $("body").append($form);
        $form.submit();
        // }

    }

</script>
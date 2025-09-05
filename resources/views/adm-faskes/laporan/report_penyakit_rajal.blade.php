<x-template-adm-faskes></x-template-adm-faskes>
<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center">
            <h2 id="heading-dash" style="margin-top: -20px;">Laporan - Penyakit Rawat Jalan</h2>
        </div>
    </div>
    <div class="clearfix-20"></div>
    <div class="row mt-5">
        <div class="col-md-12">
            <form method="post" onkeydown="return event.key != 'Enter';" action="/adm-faskes/laporan/penyakit_rajal">
            @csrf
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="form-group row mt-2">
                            <label class="col-sm-3 label-form no-padding">Poli</label>
                            <select name="poli" id="poli" class="form-control col-9 poli" required>
                                @foreach($data as  $value)   
                                    <option value="{{$value['id']}}" aria-readonly='true'>"{{$value['poliName']}}"</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group row mt-2">
                            <label class="col-sm-3 label-form no-padding">Bulan</label>
                            <select name="bulan" id="bulan" class="form-control col-9 bulan" required>
                                <!-- <option value=""  aria-readonly="true" disabled selected>Bulan</option> -->
                                <option value="01" aria-readonly="true" selected>Januari</option>
                                <option value="02" aria-readonly="true">Februari</option>
                                <option value="03" aria-readonly="true">Maret</option>
                                <option value="04" aria-readonly="true">April</option>
                                <option value="05" aria-readonly="true">Mei</option>
                                <option value="06" aria-readonly="true">Juni</option>
                                <option value="07" aria-readonly="true">Juli</option>
                                <option value="08" aria-readonly="true">Agustus</option>
                                <option value="09" aria-readonly="true">September</option>
                                <option value="10" aria-readonly="true">Oktober</option>
                                <option value="11" aria-readonly="true">November</option>
                                <option value="12" aria-readonly="true">Desember</option>
                            </select>
                        </div>
                        <div class="form-group row mt-2 ">
                            <label class="col-sm-3 label-form no-padding">Tahun</label>
                            <select name="tahun" id="tahun" class="form-control col-9 tahun" required>
                            @for ($i = 0; $i <= 30; $i++)
                                <option value="{{ date('Y') - $i }}" {{ $i == 0 ? 'selected' : '' }}>
                                    {{ date('Y') - $i }}
                                </option>
                             @endfor
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group row justify-content-center mt-5">
                    <div class="col-sm-12 col-md-8 text-right">
                        <input type="submit" value="Tampilkan" class="btn btn-ijo" id="btn-filter" />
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
        <div class="col-lg-12 text-center mb-3">
            <h2 id="heading-dash">Kasus Baru Menurut Golongan Umur</h2>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table class="table HMS-table-style table-striped text-center" id="datatable" style="width:100%">
                    <thead class="thead-tosca">
                        <tr class="text-center">
                            <th class="align-middle" rowspan="2">No</th>
                            <th class="align-middle" rowspan="2">Kode ICDX</th>
                            <th class="align-middle" rowspan="2">Nama Penyakit</th>
                            <th class="align-middle" colspan="2">< 1 thn</th>
                            <th class="align-middle" colspan="2">1-4 thn</th>
                            <th class="align-middle" colspan="2">5-14 thn</th>
                            <th class="align-middle" colspan="2">15-44 thn</th>
                            <th class="align-middle" colspan="2">45-65 thn</th>
                            <th class="align-middle" colspan="2">> 65 thn</th>
                            <th class="align-middle" rowspan="2">Jumlah Kasus Baru</th>
                            <th class="align-middle" rowspan="2">Jumlah Kunjungan</th>
                        </tr>
                        <tr>
                            <th class="align-middle">Laki-Laki</th>
                            <th class="align-middle">Perempuan</th>
                            <th class="align-middle">Laki-Laki</th>
                            <th class="align-middle">Perempuan</th>
                            <th class="align-middle">Laki-Laki</th>
                            <th class="align-middle">Perempuan</th>
                            <th class="align-middle">Laki-Laki</th>
                            <th class="align-middle">Perempuan</th>
                            <th class="align-middle">Laki-Laki</th>
                            <th class="align-middle">Perempuan</th>
                            <th class="align-middle">Laki-Laki</th>
                            <th class="align-middle">Perempuan</th>

                        </tr>
                    </thead>
                    <tbody >
                        @if (!empty($object) && $object->count() > 0)
                            @foreach ($object as  $row)
							<tr>
                                <td scope="row">{{ $loop->iteration }}</th> {{-- Untuk nomor urut --}}
                                <td>{{ $row['icdxCode'] }}</td>
                                <td>{{ $row['icdxCode'] }}</td>
                                <td>{{ $row['icdxDescription'] }}</td>
                                <td>{{ $row['les1yearman'] }}</td>
                                <td>{{ $row['les1yearwoman'] }}</td>
                                <td>{{ $row['year1to4man'] }}</td>
                                <td>{{ $row['year1to4woman'] }}</td>
                                <td>{{ $row['year5to14man'] }}</td>
                                <td>{{ $row['year5to14woman'] }}</td>
                                <td>{{ $row['year15to44man'] }}</td>
                                <td>{{ $row['year15to44woman'] }}</td>
                                <td>{{ $row['year45to64man'] }}</td>
                                <td>{{ $row['year45to64woman'] }}</td>
                                <td>{{ $row['yearmore65man'] }}</td>
                                <td>{{ $row['yearmore65woman'] }}</td>
                                <td>{{ $row['typeOfVisit'] }}</td>
                                <td>{{ $row['jumlahKunjungan'] }}</td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="18" class="text-center">No data available in table
                            </tr>
                        @endif   
                    </tbody>
                </table>
            </div>
        </div>
    </div>
  </div>




<script type="text/javascript">
    

    function printxls() {

        var poli = $('#poli').val();
        var bulan = $('#bulan').val();
        var tahun = $('#tahun').val();
        

        var $form = $(document.createElement('form')).css({
            display: 'none'
        }).attr("method", "POST").attr("action", "/adm-faskes/laporan/penyakit_rajal");
        var $poli = $(document.createElement('input')).attr('name', 'poli').val(poli);
        var $bulan = $(document.createElement('input')).attr('name', 'bulan').val(bulan);
        var $tahun = $(document.createElement('input')).attr('name', 'tahun').val(tahun);

        var $csrfToken = $(document.createElement('input')).attr('name', '_token').val('{{ csrf_token() }}');
        
        $form.append($poli, $bulan, $tahun);
        $("body").append($form);
        $form.submit();
        // }

    }
</script>
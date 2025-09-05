<x-template-adm-faskes></x-template-adm-faskes>
<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center">
            <h2 id="heading-dash" style="margin-top: -20px;">Rekam Medis Pasien</h2>
        </div>
    </div>
    <div class="clearfix-45"></div> 
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
            <div class="row">
                <div class="col-lg-12 no-padding mb-3">
                    <div class="form-group row">
                        <div class="col-sm-12 form-field ">
                            <label>Daftar Riwayat Rekam Medis</label>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6 col-md-4 form-field">
                            <input type="text" name="search" id="search" class="form-control col-sm-12 " placeholder="Nomor RM / Nama Pasien" />
                        </div>
                        <div class="col-2 form-field">
                            <input type="button" value="Cari" class="btn btn-purple" id="btn-filter" />
                        </div>
                    </div>
                </div>
            </div>
<div class="row">
    <div class="col-12">
        <div class="table-responsive">
            <table class="table HMS-table-style table-striped text-center" id="datatable">
                <thead class="thead-tosca">
                    <tr>
                        <th class="align-middle" scope="col">No</th>
                        <th class="align-middle" scope="col">Nomor RM</th>
                        <th class="align-middle" scope="col">Nama Pasien</th>
                        <th class="align-middle" scope="col">NIK</th>
                        <th class="align-middle" scope="col">No Asuransi</th>
                        <th class="align-middle" scope="col">Jenis Kelamin</th>
                        <th class="align-middle" scope="col">Tempat dan Tgl Lahir</th>
                        <th class="align-middle" scope="col">Kelurahan</th>
                        <th class="align-middle" scope="col" style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
              <tbody class="text-center">
                        @if (!empty($object))
                            @foreach ($object as  $row)
                                <tr>
                                    <td scope="row">{{ $loop->iteration }}</th> {{-- Untuk nomor urut --}}
                                    <td>{{ $row['medicalRecord'] }}</td>
                                    <td>{{ $row['patientName'] }}</td>
                                    <td>{{ $row['ktpNumber'] }}</td>
                                    <td>{{ $row['insuranceNumber'] }}</td>
                                    <td>{{ $row['gender'] }}</td>
                                    <td>{{ $row['birthPlace'] }}, {{date('d-m-Y',strtotime($row['birthDate'])) }}</td>
                                    <td>{{ $row['village'] }}</td>
                                    <td>
                                        <div style="display: flex; align-items: center;">
                                            <a href="{{ url('/detail_rm/' . $row['medicalRecord']) }}" title="Detail">
                                                <img class="ukuran-icon-faskes-setting" src="{{ asset('icons/view-icon.svg') }}">
                                            </a>
                                            &nbsp;&nbsp;
                                            <a href="#" onclick="pinjam_rm('{{ $row['medicalRecord'] }}', '{{ $row['patientName'] }}')" title="Pinjam RM">
                                                <img class="ukuran-icon-faskes-setting" src="{{ asset('icons/pinjam-rm-icon.svg') }}">
                                            </a>
                                            &nbsp;&nbsp;
                                            <a href="#" onclick="printxlsxsingle('{{ $row['medicalRecord'] }}')" title="Export to excel">
                                                <img class="ukuran-icon-faskes-setting" src="{{ asset('icons/unduh-excel-icon-item.svg') }}">
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="9" class="text-center">Data tidak tersedia.</td>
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
<div class="modal fade mod-kembali-rm " data-backdrop="false" tabindex="-1" role="dialog"  aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="width:90%; overflow-y: auto !important;">
        <div class="modal-content">
            <form method="post" id="form-edit" onsubmit="return checkPost(this.action,this.id)" action="adm-faskes/setting_rm/submit_pinjam_rm">
                @csrf
                <div class="modal-body" style="padding: 16px 10%;">
                    <div class="text-center modal-judul">Form Peminjaman Rekam Medis</div>
                    <div class="row">
                        <div class="col-md-12 no-padding">
                            <div class="form-group row mt-2">
                                <div class="col-sm-3 label-form no-padding">Nomor RM</div>
                                <input type="text" class="form-control col-sm-9" id="no_rm" name="no_rm" readonly="readonly" required="required">
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-3 label-form no-padding">Nama Pasien</div>
                                <input type="text" class="form-control col-sm-9" id="patientName" name="patientName" readonly="readonly" required="required">
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-3 label-form no-padding">Tanggal Pinjam</div>
                                <input type="date" name="borrowDate" id="borrowDate" class="form-control col-sm-9" value="date('Y-m-d')" />
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-3 label-form no-padding">Nama Petugas</div>
                                <input type="text" class="form-control col-sm-9" id="officerName" name="officerName" readonly="readonly" required="required" value="{{ session('name') }}">
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-3 label-form no-padding">Jenis Peminjam</div>
                                <select class="form-control col-sm-9" id="borrowType" name="borrowType">
                                    <option value="Unit" selected>Unit</option>
                                    <option value="Dokter">Dokter</option>
                                    <option value="Perawat">Perawat</option>
                                </select>
                            </div>
                            <div class="form-group row mt-2">
                                <div class="col-sm-3 label-form no-padding">Keterangan</div>
                                    <textarea class="form-control col-md-9" style="resize: none;" id="note" name="borrowNote"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12" style="padding-top: 20px;">
                            <div class="message" style="display: none"> </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="col-md-12 text-right" style="padding-right: 80px;">
                        <a class="btn btn-kembali" data-dismiss="modal">Kembali</a>
                        <input type="submit" class="btn btn-kirim ml-2" value="Simpan">
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</div>



<script type="text/javascript">
  function printxlsx() {

    var search = $('#search').val();
    var searchdate = $('#searchdate').val();

    if (search == "" || searchdate == "") {
      alert("Silahkan melakukan pencarian data dahulu");
       $('#btn-export').attr("disabled", true)
    } else {
      var $form = $(document.createElement('form')).css({
        display: 'none'
      }).attr("method", "POST").attr("action", "adm-faskes/setting_rm/xlsrm");
      var $search = $(document.createElement('input')).attr('name', 'search').val(search);
      var $searchdate = $(document.createElement('input')).attr('name', 'searchdate').val(searchdate);


      $form.append($search, $searchdate);
      $("body").append($form);
      $form.submit();
    }


  }

  function printxlsxsingle(search, searchdate) {

    if (search == "" && searchdate == "") {
      alert("Data tidak tersedia");
    } else {

      var $form = $(document.createElement('form')).css({
        display: 'none'
      }).attr("method", "POST").attr("action", "adm-faskes/setting_rm/xlsrm");
      var $search = $(document.createElement('input')).attr('name', 'search').val(search);
      var $searchdate = $(document.createElement('input')).attr('name', 'searchdate').val(searchdate);


      $form.append($search, $searchdate);
      $("body").append($form);
      $form.submit();

    }
  }

  function pinjam_rm(norm,patientName) {
        


        $('.mod-kembali-rm').modal('show');
        $('#patientId').val('');
        $('#patientName').val('');
        $('#no_rm').val(norm);
        $('#patientName').val(patientName);
        // console.log(norm);
     
        
    }

    function checkPost(action,id) {
        var allData = $('#'+id).serializeArray();
        $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
        $('.btn-kirim').attr("disabled", true);
        // console.log(action,id);
        // console.log(allData);
        $.post(action, allData, function(data, status) {
            var result = JSON.parse(data);
            if (result.code == '200') {
                /*$('.message').html('<div class="alert alert-success">Data berhasil disimpan</div>').show(); setTimeout(function(){ location.reload(); }, 3000);*/

                $('.message').html(result.messages).show();

            } else if(result.code == '400') {
                $('.message').html(result.messages).show();
            }else{
               $('.message').html(result.messages).show();
            }
            // $('.btn-kirim').attr("disabled", false);  

        });
        return false;
    }

</script>
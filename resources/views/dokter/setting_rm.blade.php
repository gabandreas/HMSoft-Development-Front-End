<x-dokter.template/>

<div class="bg">
  <div class="container">
    <div class="dashboard">
      <div class="dashboard-background-dashboard">
        <div class="clearfix-75"></div>
        <div class="rectangle-11">

          <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
              <h2 class="text-center" id="heading-dash">Rekam Medis Pasien</h2>
              <div class="clearfix-45"></div>
              <div class="row">
                <!-- <div class="col-lg-6">
                  <form method="post" id="form-filter">
                    <div class="form-group row">
                      <div class="col-sm-12 form-field">
                        <label>Tanggal Riwayat Rekam Medis</label>
                      </div>

                    </div>
                    <div class="form-group row">
                      <div class="col-sm-10 form-field">
                        <input type="date" name="searchdate" id="searchdate" class="form-control col-sm-12" />
                      </div>

                    </div>


                </div> -->
                <div class="col-lg-12 mb-3 no-padding">
                  <div class="form-group row">
                    <div class="col-sm-6 col-md-4 col-xl-3 form-field ">
                      <label>Daftar Riwayat Rekam Medis</label>
                      <input type="text" name="search" id="search" class="form-control col-sm-12 " placeholder="Nomor RM / Nama Pasien" />
                    </div>
                    <div class="col-2 form-field" style="padding-top: 30px;">
                      <input type="button" value="Cari" class="btn btn-cari" id="btn-filter" />
                    </div>
                    <div class="col tambah-pasien-rawat-inap" style="padding-top: 30px;">
                      <!-- <button class="btn btn-export-excel float-right" id="btn-export" onclick="printxlsx()" style="margin-top: 10px;">Export all to Excel</button> -->
                    </div>
                  </div>
                </div>
                </form>
              </div>

              <div class="row">
                <div class="col-12">
                  <div class="table-responsive">
                    <table class="table HMS-table-style table-striped" id="datatable">
                      <thead class="thead-tosca text-center">

                        <tr>
                          <th class="align-middle" scope="col">No</th>
                          <th class="align-middle" scope="col">Nomor RM</th>
                          <th class="align-middle" scope="col">Nama Pasien</th>
                          <th class="align-middle" scope="col">NIK</th>
                          <th class="align-middle" scope="col">No Asuransi</th>
                          <th class="align-middle" scope="col">Jenis Kelamin</th>
                          <th class="align-middle" scope="col">Tempat dan Tanggal Lahir</th>
                          <th class="align-middle" scope="col">Kelurahan</th>                           
                          <th class="align-middle text-center" scope="col">Aksi</th>
                        </tr>
                      </thead>
                      <tbody class="text-center">
                            @if (!empty($object))
                                @foreach ($object as  $row)
                                    <tr>
                                        <td scope="row">{{ $loop->iteration }}</th> {{-- Untuk nomor urut --}}
                                        <td style="white-space: nowrap;">{{ $row['medicalRecord'] }}</td>
                                        <td style="white-space: nowrap;">{{ $row['patientName'] }}</td>
                                        <td style="white-space: nowrap;">{{ $row['ktpNumber'] }}</td>
                                        <td style="white-space: nowrap;">{{ $row['insuranceNumber'] }}</td>
                                        <td style="white-space: nowrap;">{{ $row['gender'] }}</td>
                                        <td style="white-space: nowrap;">{{ $row['birthPlace'] }}, {{date('d-m-Y',strtotime($row['birthDate'])) }}</td>
                                        <td style="white-space: nowrap;">{{ $row['village'] }}</td>
                                        <td style="white-space: nowrap;"> <a href="/dokter/detail_rm/{{ $row['medicalRecord'] }}"  title="Detail" class="m-2">
                                                                                <img src="{{ asset('icons/view2-icon.svg') }}">
                                                                            </a>
                                                                            <a onclick="pinjam_rm('{{ $row['medicalRecord'] }}', '{{ $row['patientName'] }}')" href="#" title="Pinjam RM" class="m-2" data-toggle="modal" >
                                                                                <img src="{{ asset('icons/pinjam-rm-icon.svg') }}">
                                                                            </a>
                                                                            <a onclick="printxlsxsingle{{ $row['medicalRecord'] }}" href="#" title="Export to excel" class="m-2">
                                                                                <img src="{{ asset('icons/export-excel2-icon.svg') }}">
                                                                            </a>
                                        </td>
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


          <div class="modal fade mod-kembali-rm " data-backdrop="false" tabindex="-1" role="dialog"  aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="width:90%; overflow-y: auto !important;">
                <div class="modal-content">
                    <form method="post" id="form-edit" onsubmit="return checkPost(this.action,this.id)" action="('/dokter/submit_pinjam_rm')">
                      @csrf
                      <div class="modal-body">
                            <div class="text-center modal-judul">Form Peminjaman Rekam Medis</div>
                                    <div class="row justify-content-center">
                                        <div class="col-md-10 no-padding">
                                            <div class="form-group row mt-2">
                                                <div class="col-sm-3 label-form no-padding">Nomor RM</div>
                                                <input type="text" class="form-control col-sm-9" id="no_rm" name="no_rm" readonly="readonly" required="required" >
                                            </div>
                                            <div class="form-group row mt-2">
                                                <div class="col-sm-3 label-form no-padding">Nama Pasien</div>
                                                <input type="text" class="form-control col-sm-9" id="patientName" name="patientName" readonly="readonly" required="required" >
                                            </div>
                                            <div class="form-group row mt-2">
                                                <div class="col-sm-3 label-form no-padding">Tanggal Pinjam</div>
                                                <input type="date" name="borrowDate" id="borrowDate" class="form-control col-sm-9" style="padding-right: 0px;" value="{{date('Y-m-d')}}" />
                                            </div>
                                            <div class="form-group row mt-2">
                                                <div class="col-sm-3 label-form no-padding">Nama Petugas</div>
                                                <input type="text" class="form-control col-sm-9" id="officerName" name="officerName" readonly="readonly" required="required" value="{{session('name')}}">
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
                                            <div class="row">
                                                <div class="col-md-12" style="padding-top: 20px;">
                                                    <div class="message" style="display: none"> </div>
                                                </div>
                                            </div>
                                            <div class="form-group row justify-content-end mt-2">
                                                <a class="btn btn-kembali" data-dismiss="modal">Kembali</a>
                                                <input type="submit" class="btn btn-kirim ml-2" value="Simpan">
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </form>
                              </div>
                            </div>
                          </div><!--end rectangle-11-->
                        </div>
                      </div>
                    </div>
                  </div>

<script src="{{ asset('bootstrap/js/popper.min.js')}}"></script>
<script src="{{ asset('bootstrap/js/bootstrap.min.js')}}"></script>
<script type="text/javascript">
  function printxlsx() {

    var search = $('#search').val();
    var searchdate = $('#searchdate').val();

    if (search == "" && searchdate == "") {
      alert("Silahkan melakukan pencarian data dahulu");
    } else {
      var $form = $(document.createElement('form')).css({
        display: 'none'
      }).attr("method", "POST").attr("action", "dokter/setting_rm/xlsrm");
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
      }).attr("method", "POST").attr("action", "dokter/setting_rm/xlsrm");
      var $search = $(document.createElement('input')).attr('name', 'search').val(search);
      var $searchdate = $(document.createElement('input')).attr('name', 'searchdate').val(searchdate);


      $form.append($search, $searchdate);
      $("body").append($form);
      $form.submit();

    }
  }

  function pinjam_rm(medicalRecord, patientName) {
      // console.log(medicalRecord, patientName)
       
        $('.mod-kembali-rm').modal('show');
        $('#patientId').val('');
        $('#patientName').val('');
        $('#no_rm').val(medicalRecord);
        // console.log(medicalRecord)
        $('#patientName').val(patientName);
        // console.log(patientName);
     
        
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

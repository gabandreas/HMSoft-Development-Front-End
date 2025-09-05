<x-adm-pendaftaran.template/>
<style type="text/css">
  .modal {
    overflow: auto !important;
  }

  .skrining-poli:hover {
    color: #EDC339;
  }
</style>
<!--end rectangle-11-->
<div class="container">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-10 offset-lg-1">
    <h3 class="title-pemeriksaan text-center">Pendaftaran Antrian Poli</h3>
  </div>
  <div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 no-padding">
        <div class="row">
            <div class="col-lg-8 no-padding">
          <!--   <form  method="get" action="adm-pendaftaran/pendaftaran/antrian_poli/">   -->
            <form method="post" id="form-filter" onkeydown="return event.key != 'Enter';">
            @csrf
            <div class="form-group row">              
              <div class="col-sm-3 form-field pl-0">
              <label>Poli</label>
                <select class="form-control select" name="jenis_poli" id="jenis_poli">
                  <option value="">Pilih Poli</option>
                  @if (!empty($poli))
                    @foreach ($poli as $value)
                        <option value="{{ $value['id'] }}">{{ $value['poliName'] }}</option>
                    @endforeach
                @else
                    <option value="">Data Poli Tidak Tersedia</option>
                @endif
                    

                </select>
              </div>
              <div class="col-sm-3 form-field">
                <label>Status</label>
                <select name="status" id="status" class="form-control">
                  <option value="">Select</option>
                    <option value="Menunggu" @selected(request('status') == 'Menunggu')>Menunggu</option>
                    <option value="DalamProses" @selected(request('status') == 'DalamProses')>Dalam Proses</option>
                    <option value="Selesai" @selected(request('status') == 'Selesai')>Selesai</option>
                </select>
              </div>
              <div class="col-sm-4 form-field">
                <label style="color: transparent;">.</label>
                <input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari" />
              </div>
              <div class="col-sm-2 form-field" style="padding-top: 30px;">
                <!--   <input type="submit" value="Cari" class="btn btn-warning"  /> -->
                
                <input type="button" value="Cari" id="btn-filter" class="btn btn-ungu" />
              </div>
            </div>  
          </form>
        </div>
        <div class="col-lg-4 tambah-pasien-rawat-inap">
          <!-- <a class="btn btn-warning float-right" href="#" data-toggle="modal" data-target=".bd-ambilantrian">TAMBAH ANTRIAN POLI</a> -->
          <!-- <a class="btn btn-warning float-right" href="javascript:showPoli('tambah')">TAMBAH ANTRIAN POLI</a> -->
        </div>
      </div>

      <div class="table-responsive">
        <table class="table HMS-table-style table-striped text-center" id="datatable" style="width: 100%;">
          <thead class="thead-tosca">
            <tr>
              <th scope="col">No</th>
              <th scope="col">No Antrian</th>
              <th scope="col">Nama</th>
              <th scope="col">NIK</th>
              <th scope="col">Kunjungan</th>
              <th scope="col">Kelurahan</th>
              <th scope="col">Poli</th>
              <th scope="col">Dokter Tujuan</th>
              <th scope="col">Status</th>
              <th scope="col">Aksi</th>
            </tr>
          </thead>
          <tbody>
          
          @if (!empty($object) && count($object) > 0)
              @foreach ($object as  $row)
			      <tr>
                <td scope="row">{{ $loop->iteration }}</th> {{-- Untuk nomor urut --}}
                <td style="white-space: nowrap;">{{ $row['queueNumber'] }}</td>
                <td style="white-space: nowrap;">{{ $row['patientName'] }}</td>
                <td style="white-space: nowrap;">{{ $row['ktpNumber'] }}</td>
                <td style="white-space: nowrap;">{{ $row['typeOfVisit'] }}</td>
                <td style="white-space: nowrap;">{{ $row['village'] }}</td>
                <td style="white-space: nowrap;">{{ $row['poliName'] }}</td>
                <td style="white-space: nowrap;">{{ $row['doctorName'] }}</td>
                <td style="white-space: nowrap;">{{ $row['status'] }}</td>
                <td style="white-space: nowrap;"> 
                  @if ($row['status'] == 'Menunggu' || $row['status'] == 'DalamProses')
                      <a style="cursor:pointer" 
                        onclick="showPeriksa('{{ $row['poliQueueId'] }}', '{{ $row['doctorName'] }}', '{{ $row['doctorId'] }}', '{{ $row['medicalRecord'] }}');" 
                        title="Lakukan Skrining">
                        <img src="{{ asset('icons/skrining-icon.svg') }}">
                      </a>
                      &nbsp;&nbsp;&nbsp;&nbsp;
                      <a onclick="showPoli('{{ $row['poliQueueId'] }}', 'ganti')" href="#" data-toggle="modal" data-target=".bd-ambilantrian" title="Ganti Dokter" class="m-2">
                            <img src="{{ asset('icons/change-icon.svg') }}">
                      </a>
                  @endif
                </td>
            </tr>
              @endforeach
              @else
                <tr>
                    <td colspan="10" style="text-align: center;">No data available in table</td> {{-- Ganti '10' dengan jumlah kolom yang ada --}}
                </tr>
            @endif 
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</div>
</div>
</div>

        <div class="modal fade bd-ambilantrian" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-body">
                <div class="row">
                  <div class="col-lg-12 text-center">
                    <h3 class="title-pemeriksaan clearfix-20">Ganti Poli</h3>
                  </div>
                    @if (!empty($poli))
                      @foreach ($poli as $value)
                            @php
                            $img = 'hospital-medical-signal-of-a-cross-in-a-circle-icon.svg'; 

                            switch (strtolower($value['poliName'])) {
                                case 'umum':
                                    $img = 'medical-doctor-specialist-icon.svg';
                                    break;
                                case 'gigi':
                                    $img = 'teeth-silhouette-icon.svg';
                                    break;
                                case 'kia':
                                case 'kia (kesehatan ibu dan anak)':
                                    $img = 'mother-with-baby-in-arms.png';
                                    break;
                                case 'kulit':
                                    $img = 'medical-chain-symbol-of-dna.png';
                                    break;
                                case 'jantung':
                                    $img = 'medical-heart-scan.png';
                                    break;
                                case 'lansia':
                                    $img = 'handicap.png';
                                    break;
                                case 'lab':
                                    $img = 'microscope-tool.png';
                                    break;
                                case 'mbts':
                                case 'mtbs (manajemen terpadu balita sakit)':
                                    $img = 'baby-face.png';
                                    break;
                                case 'gizi':
                                    $img = 'chemistry-flask-with-liquid.png';
                                    break;
                                case 'kesehatan lingkungan':
                                    $img = 'blood-pressure-control-tool.png';
                                    break;
                                case 'penyakit dalam':
                                    $img = 'eye-scanner-medical-symbol.png';
                                    break;
                                case 'psikologi':
                                case 'psikolog':
                                    $img = 'brain-in-bald-male-head.png';
                                    break;
                                default:
                                    // Gambar default sudah ditentukan sebelumnya
                                    break;
                              }
                          @endphp
                            @if ($value['status'] == 'Aktif')
                                <div class="col-lg-6 text-center">
                                    <p>
                                        <a href="#" onclick="pilih_dokter('{{ $value['id'] }}', '{{ $value['poliName'] }}')" class="btn btn-default content-antrian col-lg-12">
                                            <span class="span-antrian btn-img">
                                                <img class="sepia" style="width: 40px; height: auto;" src="{{ asset('icons/' . $img) }}" alt="{{ $value['poliName'] }}">
                                            </span>
                                            <span class="span-antrian btn-text">Antrian Poli {{ $value['poliName'] }}</span>
                                        </a>
                                    </p>
                                </div>
                            @endif
                      @endforeach
                    @endif
                </div>

                <div class="row text-center mt-3">
                  <div class="col lg-12">
                    <button type="button" class="btn btn-ungu" data-dismiss="modal">Tutup</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

<script type="text/javascript">
  function showPoli(poliQueueId) {
      // console.log(medicalRecord, patientName);
      // Lakukan penggantian karakter khusus dalam patientName
      patientName = patientName.replaceAll("|", "'");
      patientName = patientName.replaceAll('?', '"');
      
      // Set nilai ke elemen input yang sesuai
      $("#idpasien").val(medicalRecord); // Medical record sebagai ID pasien
      // console.log(medicalRecord)
      $("#namapasien").val(patientName); // Nama pasien yang sudah diubah
      $("#nama_perujuk").val(patientName);
  }

  function pilih_dokter(id, name) {
  $('.show_dokter').modal('show');
  $('#modal-body-dokter').empty();  // Bersihkan konten modal terlebih dahulu
  $('#modal-body-dokter').html('<h3 class="title-pemeriksaan clearfix-20" style="text-align:center">PILIH DOKTER</h3>');  // Tampilkan judul "Pilih Dokter"
  
  const url = "/adm-pendaftaran/show_dokter_detail";

  $.ajax({
      url: url,  
      type: "POST",
      data: {
          'id': id,
          'name': name
      },
      headers: {
          'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content') 
      },
      success: function(data) {
          $('#modal-body-dokter').html(data);

          let dokterHtml = '';

          if (data && data.length > 0) {
              data.forEach(value => {
                  const doctorId = value.doctorId;
                  const doctorName = value.doctorName;
                  const timestamp = Date.now();
                  const day = new Date(timestamp).toLocaleString('en-US', { weekday: 'long' }).toLowerCase();
                  let url = '';
                  let btn = '';

                  if (value.maxPatient <= value.curPatient) {
                      url = 'javascript:alert(\'Dokter sudah mencapai maximum pasien\')';
                      btn = 'disabled';
                  } else if (value.today.toLowerCase() === day) {
                      if (!value[value.today] || value[value.today] === '' || value[value.today] === '-') {
                          url = 'javascript:alert(\'Dokter tidak ada jadwal pada hari ini\')';
                          btn = 'disabled';
                      } else {
                          url = 'javascript:info_kunjungan_pasien(\'' + doctorId + '\', \'' + id + '\', \'' + name + '\')';
                          btn = '';
                      }
                  } else {
                      url = 'javascript:info_kunjungan_pasien(\'' + doctorId + '\', \'' + id + '\', \'' + name + '\')';
                      btn = '';
                  }

                  dokterHtml += '<div class="col-lg-6" style="text-align:center"><p><a href="' + url + '" class="btn btn-default ' + btn + ' content-antrian col-lg-12">' + doctorName + '</a></p></div>';
              });
          } else {
              dokterHtml += '<div class="col-lg-12 text-warning text-center">Belum ada dokter di poli ini</div>';
          }
          $('#modal-body-dokter').html('<h3 class="title-pemeriksaan clearfix-20" style="text-align:center">PILIH DOKTER</h3>'); 
          $('#modal-body-dokter').append(dokterHtml);
      },
      error: function(xhr, status, error) {
          console.error("AJAX error:", status, error);
          $('#modal-body-dokter').html('Error loading data.');
      }
  });
}

  function ganti_dokter(idpoli,doctorId,poliQueueId) {
   
    $('.bd-antrianpoli').modal('hide');
    $('.show_dokter').modal('hide');
     $('.ganti_dokter').modal('show');
    // console.log('ganti_dokter   '+idpoli+' '+doctorId+' '+poliQueueId);
    url = "adm-pendaftaran/pendaftaran/ganti_dokter/"+idpoli+"/"+doctorId+"/"+poliQueueId+"";
    $.post(url, {}, function(data, status) {
      result=JSON.parse(data);
      // console.log(result);
      // $('#modal-body-dokter').html('' + data);
      if(result.status==true){
        $('.icon_gantidokter').html('');
        $('.icon_gantidokter').html('<i class="fa fa-check-circle text-success extra-big-icon"></i>');
        $('.mod-title').html('');
      $('.mod-title').html('Berhasil');
       $('.modal-note-ganti').html('');
      $('modal-note-ganti').html(result.message);
      }else{
         $('.icon_gantidokter').html('');
          $('.icon_gantidokter').html('<i class="fa fa-times-circle text-danger extra-big-icon"></i>');
           $('.mod-title').html('');
      $('.mod-title').html('Gagal');
      $('.modal-note-ganti').html('');
      $('.modal-note-ganti').html(result.message);
      }
     
    });
  }
</script>
    <!-- Modal berhasil -->
        <div class="modal fade ganti_dokter" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
              <div class="modal-body ">

           <!--      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true"><i class="fa fa-times"></i></span>
                </button> -->
          <div class="pendaftaran-pasien text-center"> 
            <div class="icon_gantidokter"></div>
            
              <div class="content-pendaftaran-pasien mt-3">
                <h4 class="mod-title">Berhasil</h4>
                <!-- <div class="modal-note">Data Pendaftaran pasien berhasil diperbaharui</div> -->
                <div class="modal-note-ganti my-4"></div>
                <a href="adm-pendaftaran/pendaftaran/antrian_poli" class="btn btn-ijo text-center">Kembali</a>
              </div>
              
            </div>

                


              </div>
            </div>
          </div>
        </div>

<div class="modal fade bd-antrianpoli" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"><i class="fa fa-times"></i></span>
        </button>
        <form method="post" id="form-popup-poli" action="adm-pendaftaran/pendaftaran/create_antrian_poli" onsubmit="return checkPost(this.action)">

          <div id="modal-body-isi"></div>

        </form>

      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>
<div class="modal fade show_dokter" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"><i class="fa fa-times"></i></span>
        </button>
        <div id="modal-body-dokter">

        </div>


      </div>
    </div>
  </div>
</div>

<div class="modal fade modal-pemeriksaan modal-lg-amnanesa" data-backdrop="false">
  <div class="modal-dialog modal-full">

    <div class="modal-content content-full">
      <div class="modal-body">
        <button type="button" class="close" data-dismiss="modal"><i class="fa fa-times-circle"></i> </button>
        <!-- <h4 class="modal-title">SKRINING</h4> -->
        <div class="row">
          <div class="col-lg-12 text-center">
            <h2 id="heading-dash">Skrining</h2>
          </div>
        </div>
        <div class="clearfix-20"></div>


        <div class="other-page show-skrining">
          <form method="post" id="form-skrining" onsubmit="return checkPostskrin(this.action,'skrining')" action="adm-pendaftaran/pendaftaran/submit_skrining">
            @csrf
            <div class="row group-37">
              <div class="col-lg-5 offset-lg-1">
                <div class="well-modal">
                  <div class="text-informasi">Tenaga Medis</div>
                  <div class="row border-bottom border-top">
                    <div class="col-lg-12 border-left border-right">
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Nama Dokter</label>
                          <input type="hidden" name="iddokter" id="iddokter" class="form-control" required="required">
                          <input type="text" readonly name="namadokter" id="namadokter" class="form-control" required="required">

                        </div>
                      </div>

                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Nama Perawat/Bidan <span style="color: red">*</span></label>
                          <input type="text" name="perawatbidan" id="skrining_perawatbidan" class="nama_perawat form-control" required="required">
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="text-informasi">Pemeriksaan Fisik</div>
                  <div class="row border-bottom border-top">
                    <div class="col-lg-12 border-left border-right">
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Tinggi Badan </label>
                          <input type="number" name="tinggi_badan" class="form-control"  id="tinggi_badan">
                          <input type="hidden" id="idpasien" name="idpasien" required="required">
                          <input type="hidden" id="poliQueueId" name="poliQueueId" required="required" id="poliQueueId">
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Berat Badan <span style="color: red">*</span></label>
                          <input type="text" name="berat_badan" class="form-control" required="required" id="berat_badan">
                        </div>
                      </div>
                      <!-- <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">LINGKAR PERUT *</label>
                          <input type="text" name="lingkar_perut" class="form-control" required="required" id="lingkar_perut">
                        </div>
                      </div> -->
                      <div class="form-row">
                        <div class="form-group col-md-5">
                          <label class="label-form  no-padding">Sistole</label>
                          <input type="text" name="sistole" class="form-control"  id="sistole">
                        </div>
                        <div class="form-group col-md-2 text-center">
                          <!-- <label class="label-form  no-padding"></label>
                          <div class="text-center">/</div> -->
                        </div>
                        <!-- </div>
                      <div class="form-row"> -->
                        <div class="form-group col-md-5">
                          <label class="label-form  no-padding">Diastole</label>
                          <input type="text" name="diastole" class="form-control"  id="diastole">
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Saturasi Oksigen (Sp O<sub>2</sub>) </label>
                          <input type="text" name="spo2" class="form-control spo2"  id="spo2">
                        </div>
                      </div>
                      <!-- <div class="form-row">
                        <div class="form-group col-md-6">
                          <label class="label-form  no-padding">SUHU</label>
                          <input type="number" step="0.01" class="form-control" name="skrining_suhu" id="skrining_suhu" value="37">
                        </div>
                      </div> -->

                      <div class="form-row">
                        <div class="form-group col-md-5">
                          <label class="label-form  no-padding">Suhu</label>
                          <input type="number" step="0.01" name="skrining_suhu" class="form-control"  id="skrining_suhu">
                        </div>
                        <div class="form-group col-md-2 text-center">
                        </div>
                        <div class="form-group col-md-5">
                          <label class="label-form  no-padding">Nadi</label>
                          <input type="text" name="skrining_nadi" class="form-control"  id="skrining_nadi">
                        </div>

                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding " >Catatan</label>
                          <textarea class="form-control" name="noteBody" name="noteBody"></textarea>
                         
                        </div>
                      </div>
                    </div>

                  </div>
                </div>
              </div>
          </div>
              <div class="col-lg-5">
                <div class="well-modal">
                  <div class="text-informasi">Wawancara *</div>
                  <div class="row border-bottom border-top">
                    <div class="col-lg-12 border-left border-right">
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Keluhan Utama <span style="color: red">*</span> </label>
                          <input type="text" name="skrining_keluhan_utama" id="skrining_keluhan_utama" class="form-control skrining_keluhan_utama" required />
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form no-padding">Lama Sakit <span style="color: red">*</span> </label>
                          <div class="form-group row">
                            <div class="col-sm-2 value-antrian no-padding">
                              <input value="0" type="number" name="skrining_tahun" class="form-control" id="skrining_tahun" required="required" min="0">
                            </div>
                            <div class="col-sm-2 label-form no-padding"> &nbsp;&nbsp;&nbsp;Tahun</div>

                            <div class="col-sm-2 value-antrian no-padding">
                              <input value="0" type="number" name="skrining_bulan" class="form-control" id="skrining_bulan" required="required" min="0">
                            </div>
                            <div class="col-sm-2 label-form no-padding"> &nbsp;&nbsp;&nbsp;Bulan </div>

                            <div class="col-sm-2 value-antrian no-padding">
                              <input value="0" type="number" name="skrining_hari" class="form-control" id="skrining_hari" required="required" min="0">
                            </div>
                            <div class="col-sm-2 label-form no-padding"> &nbsp;&nbsp;&nbsp;Hari </div>
                          </div>
                          <div class="form-group row">
                              <div class="col-sm-2 value-antrian no-padding">
                                  <input value="0" type="number" name="skrining_jam" class="form-control" id="skrining_jam" required="required" min="0" >
                              </div>
                              <div class="col-sm-2 label-form no-padding"> &nbsp;&nbsp;&nbsp;Jam</div>
                              <div class="col-sm-2 value-antrian no-padding">
                                  <input value="0" type="number" name="skrining_menit" class="form-control" id="skrining_menit" required="required" min="0">
                              </div>
                              <div class="col-sm-2 label-form no-padding"> &nbsp;&nbsp;&nbsp;Menit </div>
                          </div>
                        </div>
                      </div>
                      <!-- <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">MEROKOK *</label>
                        </div>
                        <div class="form-group col-md-4 text-radio">
                          <input type="radio" name="wawancara_merokok" value="Ya (Aktif)" id="rokok_aktif" class="wawancara_merokok" required="required"> YA (AKTIF)
                        </div>
                        <div class="form-group col-md-4 text-radio">
                          <input type="radio" name="wawancara_merokok" value="Ya (Pasif)" id="rokok_pasif" class="wawancara_merokok"> YA (PASIF)
                        </div>
                        <div class="form-group col-md-4 text-radio">
                          <input type="radio" name="wawancara_merokok" value="Tidak" checked="checked" id="rokok_tidak" class="wawancara_merokok"> TIDAK
                        </div>
                      </div> -->
                     <!--  <div class="form-row"> -->
                        <!-- <div class="form-group col-md-12">
                          <label class="label-form  no-padding">KURANG AKTIVITAS FISIK *</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="wawancara_aktivitas_fisik" value="Ya" id="aktivitas_ya" class="wawancara_aktivitas_fisik" required="required"> YA (<3 KALI PERMINGGU) </div>
                            <div class="form-group col-md-6 text-radio">
                              <input type="radio" name="wawancara_aktivitas_fisik" value="Tidak" checked="checked" id="aktivitas_tidak" class="wawancara_aktivitas_fisik"> TIDAK (>3 KALI PERMINGGU)
                            </div>
                        </div> -->
                        <!-- <div class="form-row">
                          <div class="form-group col-md-12">
                            <label class="label-form  no-padding">KONSUMSI BUAH DAN SAYUR *</label>
                          </div>
                          <div class="form-group col-md-6 text-radio">
                            <input type="radio" name="wawancara_konsumsi_buahsayur" value="Ya" id="konsumsi_ya" class="wawancara_konsumsi_buahsayur" required="required" /> YA (<5 PORSI PERHARI) </div>
                              <div class="form-group col-md-6 text-radio">
                                <input type="radio" name="wawancara_konsumsi_buahsayur" value="Tidak" checked="checked" id="konsumsi_tidak" class="wawancara_konsumsi_buahsayur"> TIDAK (>5 PORSI PERHARI)
                              </div>
                          </div> -->
                        <!-- <div class="form-row">
                            <div class="form-group col-md-12">
                              <label class="label-form  no-padding">KONSUMSI ALKOHOL *</label>
                            </div>
                            <div class="form-group col-md-6 text-radio">
                              <input type="radio" name="wawancara_konsumsi_alkohol" value="Ya" value="alkohol_ya" class="wawancara_konsumsi_alkohol" required="required"> YA
                            </div>
                            <div class="form-group col-md-6 text-radio">
                              <input type="radio" name="wawancara_konsumsi_alkohol" value="Tidak" checked="checked" id="alkohol_tidak" class="wawancara_konsumsi_alkohol"> TIDAK
                            </div>
                          </div> -->
                        <!-- <div class="text-informasi" >ALERGI PASIEN *</div> -->
                        <!-- <div class="col-lg-12"> -->
                        <div class="form-row">
                          <div class="form-group col-md-11">
                            <label class="label-form  no-padding">Alergi Pasien  <span  style="color: red">*</span></label> <button type="button" class="btn" name="tambahalergi" onclick="tambahalergy()" id="tambahalergi" title="" data-toggle="tooltip" data-placement="bottom" data-original-title="Tambah Alergi"> <i class="fa fa-plus fa-2 text-success"></i> </button>

                        
                            <!-- <input type="text" name="alergi_obat" class="form-control" id="skrining_alergi_obat" value="-"> -->
                        <!--         <input type="text" name="alergi_pasien[]" class="form-control col-12 " autocomplete="off" onkeyup="autoalergy(1)" style=" color: red !important" id="skrining_alergi_pasien_1" value="-" required="required">
                             <ul class="list-group" id="resultalergy_1"></ul> -->
                          </div>
                       <!--  <div class="form-group col-md-1 mt-4">
                          <button type="button" class="btn mt-3" name="tambahalergi" onclick="tambahalergy()" id="tambahalergi" title="" data-toggle="tooltip" data-placement="bottom" data-original-title="Tambah Alergi"> <i class="fa fa-plus fa-2 text-success"></i> </button>
                        </div> -->
                        </div>
                        <div id="plusalergi"></div>

                         <div class="form-row">
                          <div class="form-group col-md-12">
                            <label class="label-form  no-padding">Catatan Lainnya </label>
                            <input type="text" name="catatan_wawancara" class="form-control  col-12" id="skrining_catatan_lain" value="-">
                          </div>
                        </div>
                        <!-- <div class="form-row">
                              <div class="form-group col-md-12">
                                <label class="label-form  no-padding">MAKANAN </label>
                                <input type="text" name="alergi_makanan" class="form-control" id="skrining_alergi_makanan" value="-">
                              </div>
                            </div>
                            <div class="form-row">
                              <div class="form-group col-md-12">
                                <label class="label-form  no-padding">LAINNYA </label>
                                <input type="text" name="alargi_lain" class="form-control" id="skrining_alargi_lain" value="-">
                              </div>
                            </div> -->
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-10 offset-lg-1">
                <div class="well-modal">
                <div class="text-informasi">Pemeriksaan </div>
                    <!-- <a class="badge badge-pill badge-warning" data-toggle="collapse" href="#collapsePemeriksaan" role="button" aria-expanded="false" aria-controls="collapsePemeriksaan"><i class="fa fa-chevron-down"></i></a></div> -->
                  <!-- <div class="row collapse" id="collapsePemeriksaan">
                    <div class="col-lg-6"> -->
                    <div class="row  border-bottom border-top" >
                    <div class="col-lg-6 border-left border-right">
                    
                      <div class="form-row">
                        <div class="form-group col-md-5">
                          <label class="label-form  no-padding">Gula Sewaktu</label>
                          <input type="number" step="0.01" name="pemeriksaan_guladarah" class="form-control"  id="pemeriksaan_guladarah">
                        </div>
                        <div class="form-group col-md-2 text-center">
                        </div>
                        <div class="form-group col-md-5">
                          <label class="label-form  no-padding">Gula Puasa</label>
                          <input type="number" step="0.01" name="pemeriksaan_gulapuasa" class="form-control"  id="pemeriksaan_gulapuasa">
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-5">
                          <label class="label-form  no-padding">Gula 2JPP</label>
                          <input type="number" step="0.01" name="pemeriksaan_gula2JPP" class="form-control"  id="pemeriksaan_gula2JPP">
                        </div>
                        <div class="form-group col-md-2 text-center">
                        </div>
                        <div class="form-group col-md-5">
                          <label class="label-form  no-padding">Kolesterol</label>
                          <input type="text" name="pemeriksaan_kolesterol" class="form-control"  id="pemeriksaan_kolesterol">
                        </div>
                      </div>
                      <div class="form-row">
                      <div class="form-group col-md-5">
                          <label class="label-form  no-padding">Asam Urat</label>
                          <input type="number" step="0.01" name="pemeriksaan_asamurat" class="form-control"  id="pemeriksaan_asamurat">
                        </div>
                        <div class="form-group col-md-2 text-center">
                        </div>
                        <div class="form-group col-md-5">
                          <label class="label-form  no-padding">Trigiliserida</label>
                          <input type="text" name="pemeriksaan_trigiliserida" class="form-control"  id="pemeriksaan_trigiliserida">
                        </div>
                      </div>
                       <!-- <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">GULA</label>
                        </div>

                        <div class="form-group col-md-12 text-radio">
                          <input type="text" name="pemeriksaan_guladarah" class="form-control" id="pemeriksaan_guladarah">  -->
                          <!-- 2<select name="pemeriksaan_guladarah" class="form-control" id="pemeriksaan_guladarah">
                            <option value="SangatBaik">Sangat Baik</option>
                            <option value="Baik">Baik</option>
                            <option value="Buruk">Buruk</option>
                            <option value="SangatBuruk">Sangat Buruk</option>
                          </select> -->
                        <!-- </div>
                      </div> -->
                      <!-- <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">KOLESTEROL</label>
                        </div>
                        <div class="form-group col-md-12 text-radio">
                          <input type="text" name="pemeriksaan_kolesterol" class="form-control" id="pemeriksaan_kolesterol">
                        </div>
                       </div> -->
                    </div>
                    <div class="col-lg-6 border -left border -right">
                      <!-- <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">BENJOLAN PAYUDARA</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="benjolan_payudara" value="Ya" id="benjolan_payudara_ya" class="benjolan_payudara"> DITEMUKAN
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="benjolan_payudara" value="Tidak" checked="checked" id="benjolan_payudara_tidak" class="benjolan_payudara"> TIDAK TITEMUKAN
                        </div>
                      </div> -->
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Rujuk FKTP</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="rujuk_fktp" value="Ya" id="rujuk_fktp_ya" class="rujuk_fktp"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="rujuk_fktp" value="Tidak" checked="checked" id="rujuk_fktp_tidak" class="rujuk_fktp"> Tidak
                        </div>
                      </div>
                      <div class="form-row">
                          <div class="form-group col-md-12">
                              <label class="label-form  no-padding">Rujukan RS</label>
                          </div>
                          <div class="form-group col-md-6 text-radio">
                              <input type="radio" name="rujukan_rs" value="Ya" id="rujukan_rs_ya" class="rujukan_rs"> Ya
                          </div>
                          <div class="form-group col-md-6 text-radio">
                              <input type="radio" name="rujukan_rs" value="Tidak" checked="checked" id="rujukan_rs_tidak" class="rujukan_rs"> Tidak
                          </div>
                      </div>
                      <!-- <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">GANGGUAN PENGLIHATAN</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="gangguan_penglihatan" value="Ya" id="gangguan_penglihatan_ya" class="gangguan_penglihatan"> YA
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="gangguan_penglihatan" value="Tidak" checked="checked" id="gangguan_penglihatan_tidak" class="gangguan_penglihatan"> TIDAK
                        </div>
                      </div> -->
                      <!-- <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">GANGGUAN PENDENGARAN</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="gangguan_pendengaran" value="Ya" id="gangguan_pendengaran_ya" class="gangguan_pendengaran"> YA
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="gangguan_pendengaran" value="Tidak" checked="checked" id="gangguan_pendengaran_tidak" class="gangguan_pendengaran"> TIDAK
                        </div>
                      </div> -->
                      <!-- <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">EDUKASI</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="edukasi" value="Ya" id="edukasi_ya" class="edukasi"> YA
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="edukasi" value="Tidak" checked="checked" id="edukasi_tidak" class="edukasi"> TIDAK
                        </div>
                      </div> -->
                      <div class="form-row pt-3">
                        <div class="form-group col-md-12">
                          <label for="note" class="label-form no-padding">Catatan Lainnya</label>
                        </div>
                        <div class="form-group col-md-12 text-radio">
                          <input type="text" class="form-control col-md-12" name="catatan_pemeriksaan" id="catatan_pemeriksaan" value="">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row group-37">
              <div class="col-lg-5 offset-lg-1">
                <div class="well-modal">
                  <div class="text-informasi">Riwayat PTM Pada Diri Sendiri <span style="color: red">*</span></div>
                  <div class="row border-bottom border-top">
                    <div class="col-lg-6 border-left border-right">
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Penyakit Diabetes <span style="color: red">*</span></label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_diabetes_diri" value="Ya" id="penyakit_diabetes_diri_ya" class="penyakit_diabetes_diri"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_diabetes_diri" value="Tidak" checked="checked" id="penyakit_diabetes_diri_tidak" class="penyakit_diabetes_diri"> Tidak
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Penyakit Jantung <span style="color: red">*</span></label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_jantung_diri" value="Ya" id="penyakit_jantung_diri_ya" class="penyakit_jantung_diri"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_jantung_diri" value="Tidak" checked="checked" id="penyakit_jantung_diri_tidak" class="penyakit_jantung_diri"> Tidak
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Penyakit Asma <span style="color: red">*</span></label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_asma_diri" value="Ya" id="penyakit_asma_diri_ya" class="penyakit_asma_diri"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_asma_diri" value="Tidak" checked="checked" id="penyakit_asma_diri_ya" class="penyakit_asma_diri"> Tidak
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Kolesterol Tinggi <span style="color: red">*</span></label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="kolestrol_tinggi_diri" value="Ya" id="kolestrol_tinggi_diri_ya" class="kolestrol_tinggi_diri"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="kolestrol_tinggi_diri" value="Tidak" checked="checked" id="kolestrol_tinggi_diri_tidak" class="kolestrol_tinggi_diri"> Tidak
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 border-right border-left">
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Penyakit Hipertensi <span style="color: red">*</span></label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_hipertensi_diri" value="Ya" id="penyakit_hipertensi_diri_ya" class="penyakit_hipertensi_diri"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_hipertensi_diri" value="Tidak" checked="checked" id="penyakit_hipertensi_diri_tidak" class="penyakit_hipertensi_diri"> Tidak
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Penyakit Stroke <span style="color: red">*</span></label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_strok_diri" value="Ya" id="penyakit_strok_diri_ya" class="penyakit_strok_diri"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_strok_diri" value="Tidak" checked="checked" id="penyakit_strok_diri_tidak" class="penyakit_strok_diri"> Tidak
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Penyakit Kanker <span style="color: red">*</span></label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_kanker_diri" value="Ya" id="penyakit_kanker_diri_ya" class="penyakit_kanker_diri"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_kanker_diri" value="Tidak" checked="checked" id="penyakit_kanker_diri_tidak" class="penyakit_kanker_diri"> Tidak
                        </div>
                      </div>
                    </div>

                  </div>
                </div>
              </div>
              <div class="col-lg-5">
                <div class="well-modal">
                <div class="text-informasi">Riwayat PTM Pada Keluarga  </div>
                    <!-- <a class="badge badge-pill badge-warning" data-toggle="collapse" href="#collapsePadaKeluarga" role="button" aria-expanded="false" aria-controls="collapsePadaKeluarga"><i class="fa fa-chevron-down"></i></a></div> -->
                  <!-- <div class="row collapse" id="collapsePadaKeluarga"> -->
                  <div class="row border-bottom border-top">
                    <div class="col-lg-6 border-left border-right">
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Penyakit Diabetes</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_diabetes_keluarga" value="Ya" id="penyakit_diabetes_keluarga_ya" class="penyakit_diabetes_keluarga"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_diabetes_keluarga" value="Tidak" checked="checked" id="penyakit_diabetes_keluarga_tidak" class="penyakit_diabetes_keluarga"> Tidak
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Penyakit Jantung</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_jantung_keluarga" value="Ya" id="penyakit_jantung_keluarga_ya" class="penyakit_jantung_keluarga"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_jantung_keluarga" value="Tidak" checked="checked" id="penyakit_jantung_keluarga_tidak" class="penyakit_jantung_keluarga"> Tidak
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Penyakit Asma</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_asma_keluarga" value="Ya" id="penyakit_asma_keluarga_ya" class="penyakit_asma_keluarga"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_asma_keluarga" value="Tidak" checked="checked" id="penyakit_asma_keluarga_ya" class="penyakit_asma_keluarga"> Tidak
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Kolesterol Tinggi</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="kolestrol_tinggi_keluarga" value="Ya" id="kolestrol_tinggi_keluarga_ya" class="kolestrol_tinggi_keluarga"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="kolestrol_tinggi_keluarga" value="Tidak" checked="checked" id="kolestrol_tinggi_keluarga_tidak" class="kolestrol_tinggi_keluarga"> Tidak
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 border-left border-right">
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Penyakit Hipertensi</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_hipertensi_keluarga" value="Ya" id="penyakit_hipertensi_keluarga_ya" class="kolestrol_tinggi_keluarga"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_hipertensi_keluarga" value="Tidak" checked="checked" id="penyakit_hipertensi_keluarga_tidak" class="kolestrol_tinggi_keluarga"> Tidak
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Penyakit Stroke</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_strok_keluarga" value="Ya" id="penyakit_strok_keluarga_ya" class="penyakit_strok_keluarga"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_strok_keluarga" value="Tidak" checked="checked" id="penyakit_strok_keluarga_tidak" class="penyakit_strok_keluarga"> Tidak
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Penyakit Kanker</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_kanker_keluarga" value="Ya" id="penyakit_kanker_keluarga_ya" class="penyakit_kanker_keluarga"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="penyakit_kanker_keluarga" value="Tidak" checked="checked" id="penyakit_kanker_keluarga_tidak" class="penyakit_kanker_keluarga"> Tidak
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">Benjolan Payudara</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="benjolan_payudara_keluarga" value="Ya" id="benjolan_payudara_keluarga_ya" class="benjolan_payudara_keluarga"> Ya
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="benjolan_payudara_keluarga" value="Tidak" checked="checked" id="benjolan_payudara_keluarga_tidak" class="benjolan_payudara_keluarga"> Tidak
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- <div class="row group-37">
              <div class="col-lg-10 offset-lg-1">
                <div class="well-modal">
                  <div class="text-informasi">DIAGNOSA <a class="badge badge-pill badge-warning" data-toggle="collapse" href="#collapseDarah" role="button" aria-expanded="false" aria-controls="collapseDarah"><i class="fa fa-chevron-down"></i></a></div>
                  <div class="row collapse border-bottom border-top" id="collapseDarah">
                    <div class="col-lg-6 border-left border-right">
                      <div class="form-group row">
                        <div class="col-sm-4 label-form no-padding">DIAGNOSA 1</div>
                        <div class="col-sm-8 value-antrian no-padding">
                          <input type="text" name="diagnosa1" class="form-control" id="diagnosa1">
                        </div>
                      </div>
                      <div class="form-group row">
                        <div class="col-sm-4 label-form no-padding">DIAGNOSA 2</div>
                        <div class="col-sm-8 value-antrian no-padding">
                          <input type="text" name="diagnosa2" class="form-control" id="diagnosa2">
                        </div>
                      </div>
                      <div class="form-group row">
                        <div class="col-sm-4 label-form no-padding">DIAGNOSA 3</div>
                        <div class="col-sm-8 value-antrian no-padding">
                          <input type="text" name="diagnosa3" class="form-control" id="diagnosa3">
                        </div>
                      </div>
                      <div class="form-group row">
                        <div class="col-sm-4 label-form no-padding">DIAGNOSA 4</div>
                        <div class="col-sm-8 value-antrian no-padding">
                          <input type="text" name="diagnosa4" class="form-control" id="diagnosa4">
                        </div>
                      </div>
                      <div class="form-group row">
                        <div class="col-sm-4 label-form no-padding">DIAGNOSA 5</div>
                        <div class="col-sm-8 value-antrian no-padding">
                          <input type="text" name="diagnosa5" class="form-control" id="diagnosa5">
                        </div>
                      </div>


                    </div>
                    <div class="col-lg-6 border-left border-right">
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">RIWAYAT PEMERIKSAAN IVA</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="riwayat_periksa_iva" value="Ya" id="riwayat_periksa_iva_ya" class="riwayat_periksa_iva"> YA
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="riwayat_periksa_iva" value="Tidak" checked="checked" id="riwayat_periksa_iva_tidak" class="riwayat_periksa_iva"> TIDAK
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">HASIL PERIKSA IVA</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="hasil_periksa_iva" value="Ya" id="hasil_periksa_iva_ya" class="hasil_periksa_iva"> YA
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="hasil_periksa_iva" value="Tidak" checked="checked" id="hasil_periksa_iva_tidak" class="hasil_periksa_iva"> TIDAK
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">PAP SMEAR</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="pap_smear" value="Ya" id="pap_smear_ya" class="pap_smear"> YA
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="pap_smear" value="Tidak" checked="checked" id="pap_smear_tidak" class="pap_smear"> TIDAK
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">KRIOTERAPI</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="krioterapi" value="Ya" id="krioterapi_ya" class="krioterapi"> YA
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="krioterapi" value="Tidak" checked="checked" id="krioterapi_tidak" class="krioterapi"> TIDAK
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label class="label-form  no-padding">RUJUKAN RS</label>
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="rujukan_rs" value="Ya" id="rujukan_rs_ya" class="rujukan_rs"> YA
                        </div>
                        <div class="form-group col-md-6 text-radio">
                          <input type="radio" name="rujukan_rs" value="Tidak" checked="checked" id="rujukan_rs_tidak" class="rujukan_rs"> TIDAK
                        </div>
                      </div>


                    </div>

                  </div>
                  <div class="row mt-5">
                    <div class="col-lg-12 text-center">
                      <input type="hidden" name="tambah" value="tambah" id="tambah">
                      <input type="hidden" name="id" value="0" class="skriningid">
                     
                      <button class="btn btn-warning btn-kirim text-center" type="submit">Simpan Data Skrining</button>
                      
                      <button onclick="cetakform('formskrining')" class="btn btn-warning  text-center" type="button">Cetak Form</button>
                    </div>

                    <div class="col-lg-12" style="padding-top: 20px;">
                      <div class="message_skrining" style="display: none"></div>
                    </div>
                  </div>
                </div>
              </div> -->
            <!-- </div> --> 
            <div class="row mt-5">
              <div class="col-lg-12 text-center">
                <input type="hidden" name="tambah" value="tambah" id="tambah">
                <input type="hidden" name="id" value="0" class="skriningid">
                <button type="button" class="btn btn-ungu" data-dismiss="modal">Tutup</button>
                <button class="btn btn-ijo text-center ml-3" type="submit">Simpan Data Skrining</button>
              </div>
              <div class="col-lg-12" style="padding-top: 20px;">
                <div class="message_skrining" style="display: none"></div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>



<!-- Modal -->
<!-- <div class="modal fade bd-ambilantrian" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content"> 
        <div class="modal-body"> 
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa fa-times"></i></span>
            </button>  
            <div class="row">
              <div class="col-lg-1"></div>
              <div class="col-lg-2">
                <a href="adm-pendaftaran/pendaftaran/daftar_poli" class="link-poli">
                  <img src="assets/css-admdaftar/assets/icons/poli_gigi.png" class="img-poli-gigi"> 
                  <div class="title-poli text-center">POLI GIGI</div>
                </a>
              </div>
              <div class="col-lg-2">
                <img src="assets/css-admdaftar/assets/icons/poli_umum.png" class="img-poli-gigi"> 
                <h6 class="title-poli text-center">POLI UMUM</h6>
              </div>
              <div class="col-lg-2">
                <img src="assets/css-admdaftar/assets/icons/poli_konsultasi.png" class="img-poli-gigi"> 
                <h6 class="title-poli text-center">POLI KONSULTASI</h6>
              </div>
              <div class="col-lg-2">
                <img src="assets/css-admdaftar/assets/icons/poli_gigi.png" class="img-poli-gigi"> 
                <h6 class="title-poli text-center">POLI KIA</h6>
              </div>
              <div class="col-lg-2">
                <img src="assets/css-admdaftar/assets/icons/poli_gigi.png" class="img-poli-gigi"> 
                <h6 class="title-poli text-center">POLI MBTS</h6>
              </div>
            </div>
      </div> 
    </div>
  </div>
</div> -->

<!-- <script src="assets/bootstrap/js/jquery-3.3.1.min.js"></script>
<script src="assets/bootstrap/js/popper.min.js"></script>
<script src="assets/bootstrap/js/bootstrap.min.js"></script>  -->
<script type="text/javascript">
  function cetakform(typeform) {
    // alert(typeform);
    url = "adm-pendaftaran/download/index/" + typeform;
    $.get(url, function(data, status) {
      var result = JSON.parse(data);
      newwindow = window.open(result, 'printing', 'height=auto,width=auto');
      if (window.focus) {
        newwindow.focus()
      }
      return false;
    });

  }

  

  var skriningid = '';
  var amnanesaid = '';
  var diagnosaid = '';
  alergirow=2;

  function showPeriksa(id, doktername, dokterid, medrecord) {
    // console.log(id, dokterid, doktername, medrecord)
    $('#iddokter').val(dokterid);
    $('#namadokter').val(doktername);
    $('#poliQueueId').val(id);
    $('#idpasien').val(medrecord);

    $('.modal-lg-amnanesa').modal('show');
    url = "adm-pendaftaran/pendaftaran/ambil_periksa/" + id+"/"+medrecord;
    $.get(url, function(data, status) {
      var result = JSON.parse(data);
      // console.log(result);
      
      if (result.length !== 0) {
        $('#tambah').val('edit');

        //$('#id').val(result.id); //skrining id

        skriningid = result.id;
        $('.skriningid').val(result.id);
        // $('.nama_dokter').val(result.doctorName);
        // $('.nama_dokterskrining').val(result.doctorId);
        $('.nama_perawat').val(result.nurseName);
        // if(result.amnanesaId!=''){
        //   amnanesaid=result.amnanesaId;
        //   $('.id_amnanesa').val(result.amnanesaId);

        //   $('.btn-diagnosa,.btn-resep,.tindakan_button,.btn-odon,.btn-lab').attr("disabled", false);
        // $('.notif-diagnosa,.notif-diagnosa,.notif-resep,.notif-tindakan,.notif-odontogram,.notif-laboratorium').html(''); 
        // } 
        // if(result.diagnosaId!=''){
        //   diagnosaid=result.diagnosaId;
        //   $('.id_diagnosa').val(result.diagnosaId);

        // }
        $('#tambah').val('edit');
        $('#tinggi_badan,.tinggi_badan').val(result.height);
        $('#berat_badan,#amnanesa_berat_badan').val(result.weight);
        $('#lingkar_perut').val(result.abdominal);
        $('#sistole,.sistole').val(result.sistole);
        $('#diastole,.diastole').val(result.diastole);
        $('#pemeriksaan_guladarah').val(result.bloodSugar);
        $('#pemeriksaan_gulapuasa').val(result.gulapuasa);
        $('#pemeriksaan_gula2JPP').val(result.gulajpp);
        $('#skrining_nadi').val(result.nadi);
        $('#pemeriksaan_kolesterol').val(result.cholesterol);
        $('#skrining_nadi').val(result.nadi);
        $('#pemeriksaan_asamurat').val(result.asamurat);
        $('#pemeriksaan_trigiliserida').val(result.trigiliserida);
        $('#noteBody').val(result.noteBody);
        $('#skrining_suhu').val(result.temperature);

        $('input#spo2,.spo2').val(result.spo2);
        // $('#skrining_alergi_obat').val(result.medicineAllergy);
        // $('#skrining_alergi_makanan').val(result.foodAllergy);
        // $('#skrining_alargi_lain').val(result.otherAllergy);
     
        $('#skrining_catatan_lain').val(result.noteInterview);

        $('#diagnosa1').val(result.diagnosa1);
        $('#diagnosa2').val(result.diagnosa2);
        $('#diagnosa3').val(result.diagnosa3);
        $('#diagnosa4').val(result.diagnosa4);
        $('#diagnosa5').val(result.diagnosa5);

        $('#skrining_keluhan_utama').val(result.mainComplaint);
        $('#skrining_tahun').val(result.year);
        $('#skrining_bulan').val(result.month);
        $('#skrining_hari').val(result.day);
        $('#skrining_jam').val(result.hour);
        $('#skrining_menit').val(result.minute);

        $("[name=wawancara_merokok]").val([result.smoking]);
        $("[name=wawancara_aktivitas_fisik]").val([result.physicalExcercise]);
        $("[name=wawancara_konsumsi_buahsayur]").val([result.fruitVege]);
        $("[name=amnanesa_konsumsi_buahsayur]").val([result.fruitVege]);
        $("[name=wawancara_konsumsi_alkohol]").val([result.alcohol]);
        $("[name=amnanesa_konsumsi_alkohol]").val([result.alcohol]);

        $("[name=benjolan_payudara]").val([result.breastLump]);
        $("[name=rujuk_fktp]").val([result.fktp]);
        $("[name=catatan_pemeriksaan]").val([result.note]);
        

        $("[name=gangguan_penglihatan]").val([result.visualDisorder]);
        $("[name=gangguan_pendengaran]").val([result.hearingDisorder]);
        $("[name=edukasi]").val([result.education]);
        $("[name=penyakit_diabetes_diri]").val([result.diabetes]);
        $("[name=penyakit_jantung_diri]").val([result.heartDiasease]);
        $("[name=penyakit_hipertensi_diri]").val([result.hypertension]);
        $("[name=penyakit_strok_diri]").val([result.stroke]);

        $("[name=penyakit_asma_diri]").val([result.asthma]);
        $("[name=penyakit_kanker_diri]").val([result.cancer]);
        $("[name=kolestrol_tinggi_diri]").val([result.highCholesterol]);
        $("[name=riwayat_periksa_iva]").val([result.ivaExamination]);

        $("[name=hasil_periksa_iva]").val([result.ivaResult]);
        $("[name=pap_smear]").val([result.papSmear]);
        $("[name=krioterapi]").val([result.cryotherapy]);
        $("[name=rujukan_rs]").val([result.hospitalReferences]);

        $("[name=penyakit_diabetes_keluarga]").val([result.familyDiabetes]);
        $("[name=penyakit_hipertensi_keluarga]").val([result.familyHypertension]);
        $("[name=penyakit_jantung_keluarga]").val([result.familyHeartDiasease]);

        $("[name=penyakit_strok_keluarga]").val([result.familyStroke]);
        $("[name=penyakit_asma_keluarga]").val([result.familyAsthma]);
        $("[name=penyakit_kanker_keluarga]").val([result.familyCancer]);
        $("[name=kolestrol_tinggi_keluarga]").val([result.familyHighCholesterol]);
        $("[name=benjolan_payudara_keluarga]").val([result.familyBreastLump]);
        // $("[name=catatan_pemeriksaan]").val([result.note]);

        $("[name=noteInterview]").val([result.noteInterview]);
        $("[name=noteBody]").val([result.noteBody]);

         url2 = "adm-pendaftaran/pendaftaran/get_allergy/"+medrecord;
        $.get(url2, function(data, status) {
        var result2 = JSON.parse(data);
        // console.log(result2);

      if (result2.length!==0) {
            $.each(result2.patientAllergy, function(i, val) {
                          // alert(val);
              $('#plusalergi').append(`<div class="form-row" id="rowalergi_`+alergirow+`">
                                    <div class="form-group col-md-11">

                                    <input type="text" name="alergi_pasien[]"  autocomplete="off" onkeyup="autoalergy(`+alergirow+`)"class="form-control" id="skrining_alergi_pasien_`+alergirow+`" required value="`+val+`">
                                     <ul class="list-group" id="resultalergy_`+alergirow+`"></ul>
                                    </div>
                                    <div class="form-group col-md-1">
                                    <button type="button" class="btn mt-1" name="tambahalergi" onclick="removealergi(`+alergirow+`)" id="tambahalergi" title="" data-toggle="tooltip" data-placement="bottom" data-original-title="Tambah Alergi"> <i class="fa fa-minus fa-2 text-danger"></i> </button>
                                    </div>


                                    </div>`);
        alergirow++

                        });
            }

       
         });



      } else {
            url2 = "adm-pendaftaran/pendaftaran/get_allergy/"+medrecord;
        $.get(url2, function(data, status) {
        var result2 = JSON.parse(data);
        // console.log(result2);

    if (result2.length!==0) {

            $.each(result2.patientAllergy, function(i, val) {
              // alert(val);
              $('#plusalergi').append(`<div class="form-row" id="rowalergi_`+alergirow+`">
                                    <div class="form-group col-md-11">

                                    <input type="text" name="alergi_pasien[]"  autocomplete="off" onkeyup="autoalergy(`+alergirow+`)"class="form-control" id="skrining_alergi_pasien_`+alergirow+`" required value="`+val+`">
                                     <ul class="list-group" id="resultalergy_`+alergirow+`"></ul>
                                    </div>
                                    <div class="form-group col-md-1">
                                    <button type="button" class="btn mt-1" name="tambahalergi" onclick="removealergi(`+alergirow+`)" id="tambahalergi" title="" data-toggle="tooltip" data-placement="bottom" data-original-title="Tambah Alergi"> <i class="fa fa-minus fa-2 text-danger"></i> </button>
                                    </div>


                                    </div>`);
        alergirow++

                        });
            }

       
         });
      //    url2 = "adm-pendaftaran/pendaftaran/get_allergy/"+medrecord;
      //   $.get(url2, function(data, status) {
      //   var result2 = JSON.parse(data);
      //   console.log(result2);

      // if (result2.length !== 0) {
      //      $('#skrining_alergi_pasien').val(result2.patientAllergy);
      //       }

       
      //    });


        $('.btn-amnanesa,.btn-akhir-periksa').attr("disabled", true);
        $('.notif-amnanesa').html('<div class="alert alert-danger">Anamnesa dilakukan setelah input data skrining</div>');
        $('.notif-akhir-periksa').html('<div class="alert alert-danger">Akhir pemeriksaan dilakukan setelah input data skrining</div>');
      }
      // /alert(result.height);

    });
  }

  function close_pemeriksaan() {
    $('.modal-lg-amnanesa').modal('hide');
    location.reload();
  }

  function checkPostskrin(action, page) {
    var allData = $('#form-' + page).serializeArray();
    $('.message_' + page).html('<div class="alert alert-info">Please wait...</div>').show();
    $('.btn-kirim').attr("disabled", false);

    $.post(action, allData, function(data, status) {
      var result = JSON.parse(data);
      if (result.message == '1') {
        $('.message_' + page).html('');
        if (!alert('Data berhasil disimpan')) {
          window.location.reload();
        }

        //$('.message_'+page).html('<div class="alert alert-success">Data berhasil disimpan</div>').show();

      } else {
        $('.message_' + page).html('' + result.message).show();

      }
      $('.btn-kirim').attr("disabled", false);

    });
    return false;
  }

    
      function tambahalergy(){
        $('#plusalergi').append(`<div class="form-row" id="rowalergi_`+alergirow+`">
                                    <div class="form-group col-md-11">

                                    <input type="text" name="alergi_pasien[]"  autocomplete="off" onkeyup="autoalergy(`+alergirow+`)"class="form-control" id="skrining_alergi_pasien_`+alergirow+`" required>
                                     <ul class="list-group" id="resultalergy_`+alergirow+`"></ul>
                                    </div>
                                    <div class="form-group col-md-1">
                                    <button type="button" class="btn mt-1" name="tambahalergi" onclick="removealergi(`+alergirow+`)" id="tambahalergi" title="" data-toggle="tooltip" data-placement="bottom" data-original-title="Tambah Alergi"> <i class="fa fa-minus fa-2 text-danger"></i> </button>
                                    </div>


                                    </div>`);
        alergirow++
      }

      function removealergi(num){
         $('#rowalergi_' + num).remove();
      }
 
    function autoalergy(id) {
        $('#resultalergy_' + id).html('');
        var keyword = $('#skrining_alergi_pasien_' + id).val();
        // console.log(keyword);

        if (keyword!='') {
              $.ajax({
                  type: "POST",
                  url: "adm-pendaftaran/pendaftaran/get_icdalergy",
                  data: {
                      keyword: keyword
                  },
                  beforeSend: function() {
                      $("#skrining_alergi_pasien_" + id).css("background", "#F5F5F5");
                  },
                  success: function(data) {
                      $("#resultalergy_" + id).show();
                      $("#resultalergy_" + id).html(data);
                      $("#skrining_alergi_pasien_" + id).css("background", "#FFF");
                  }
              });
        }else{
          // $("#skrining_alergi_pasien_" + id).hide();
          $("#resultalergy_" + id).html('');
          $("#skrining_alergi_pasien_" + id).val('');
        }
        //To select Obat name
        $('#resultalergy_' + id).on('click', 'li', function() {
            let kodeicdx = $(this).children('.kodeicdx').text();
            let nama = $(this).children('.nama').text();
            
            $('#skrining_alergi_pasien_' + id).val(kodeicdx+' '+nama);
           
            $("#resultalergy_" +id).html('');
        });
    }
</script>
<x-adm-pendaftaran.template/>
<div class="container">
  <div class="row">
    <div class="col-12 no-padding">
        <h3 class="title-pemeriksaan text-center">Pendaftaran Pasien</h3>
        <div class="row">
          <div class="col-sm-12 col-md-6">
            <form method="post" id="form-filter" onkeydown="return event.key != 'Enter';">
              <label class="form-field">Kategori</label>
              <div class="form-group row">
                <div class="col-sm-4 col-md-4 form-field no-padding">
                  <select class="form-control select" name="filterBy" id="filterBy">
                    <option value="nama">Nama</option>
                    <option value="norkm">No.RKM</option>
                    <option value="tanggal lahir">Tanggal Lahir</option>
                  </select>
                </div>
                <div class="col-sm-6 col-md-5 form-field" id="searchBox">
                  <input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari nama" />
                </div>
                <div class="col-2 form-field">
                  <input type="button" value="Cari" id="btn-filter" class="btn btn-ungu" />
                </div>
              </div>
            </form>
        </div>
        <div class="col-sm-12 col-md-6 tambah-pasien-rawat-inap">                  
          <a class="btn btn-export-excel float-right" href="/adm-pendaftaran/tambah_pasien" style="margin-top: 30px;">
            <img class="export-icon" src="/icons/export-plus-icon.svg">
            Tambah Pasien
          </a>
        </div>
      </div>
      <table class="table HMS-table-style table-striped" id="datatable" style="width: 100%;">
        <thead class="thead-tosca text-center">
          <tr>
            <th scope="col">No</th>
            <th scope="col">Nama</th>
            <th scope="col">No. RKM</th>
            <th scope="col">Jenis Kelamin</th>
            <th scope="col">Kelurahan</th>
            <th scope="col">Tanggal Lahir</th>
            <th scope="col">Alamat</th>
            <th scope="col">Kunjungan Terakhir</th>
            <th class="text-center" scope="col">Aksi</th>
          </tr>
        </thead>
        <tbody class="text-center">
          @if (!empty($object))
              @foreach ($object as  $row)
							<tr>
                <td scope="row">{{ $loop->iteration }}</th> {{-- Untuk nomor urut --}}
                <td style="white-space: nowrap;">{{ $row['patientName'] }}</td>
                <td style="white-space: nowrap;">{{ $row['medicalRecord'] }}</td>
                <td style="white-space: nowrap;">{{ $row['gender'] }}</td>
                <td style="white-space: nowrap;">{{ $row['village'] }}</td>
                <td style="white-space: nowrap;">{{ date('d-m-Y', strtotime($row['birthDate'])) }}</td>
                <td style="white-space: nowrap;">{{ $row['address'] }}</td>
                <td style="white-space: nowrap;">{{ date('d-m-Y', strtotime($row['lastVisit'])) }}</td>
                <td style="white-space: nowrap;">
                      <a href="/adm-pendaftaran/detail_pasien/{{ $row['medicalRecord'] }}"  title="details" class="m-2">
                          <img src="{{ asset('icons/view2-icon.svg') }}">
                      </a>
                      <a href="/adm-pendaftaran/edit_pendaftaran_pasien/{{ $row['medicalRecord'] }}" title="edit" class="m-2">
                          <img src="{{ asset('icons/edit-icon.svg') }}">
                      </a>
                      <a onclick="getidpasien('{{ $row['medicalRecord'] }}', '{{ $row['patientName'] }}')" href="#" data-toggle="modal" data-target=".bd-ambilantrian" title="Antrian Poli" class="m-2">
                            <img src="{{ asset('icons/burger-icon.svg') }}">
                      </a>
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

      <div class="modal fade bd-ambilantrian" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-body">
                <div class="row">
                  <div class="col-lg-12 text-center">
                    <h3 class="title-pemeriksaan clearfix-20">Pendaftaran Pasien </h3>
                  </div>
                  @if (!empty($poliData))
                    @foreach ($poliData as $value)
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
        <!-- modal info kunjungan pasien -->
        <div class="modal fade bd-info-kunjungan" style=" overflow-y: auto;" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-body" id="modal-forms">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true"><i class="fa fa-times"></i></span>
                </button>
                <h3 class="title-pemeriksaan clearfix-20 text-center">Info Kunjungan Pasien</h3>
                <form id="form-info" action="adm-pendaftaran/pendaftaran/create_info_kunjungan" method="post" onsubmit="return checkPost(this.action)">
                  @csrf
                  <div class="form-group row">
                    <label for="inputNama" class="col-sm-4 col-form-label label-form">Kunjungan</label>
                    <div class="col-sm-8 form-field no-padding">
                      <div class="row">
                        <div class="col-lg-3"><input type="radio" checked="checked" name="judul_kunjungan" value="Baru"> Baru</div>
                        <div class="col-lg-3"><input type="radio" name="judul_kunjungan" value="Lama"> Lama</div>
                      </div>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label for="inputNama" class="col-sm-4 col-form-label label-form">keadaan/Kelainan Pasien</label>
                    <div class="col-sm-8 form-field no-padding">
                      <div class="row">
                        <div class="col-lg-3"><input type="checkbox"  name="keadaan_pasien[]" value="Handaya"> Hendaya</div>
                        <div class="col-lg-3"><input type="checkbox" name="keadaan_pasien[]" value="Difabel"> Difabel</div>
                        <div class="col-lg-3"><input type="checkbox" name="keadaan_pasien[]" value="Lansia"> Lansia</div>
                      </div>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label for="inputNama" class="col-sm-4 col-form-label label-form">Status</label>
                    <div class="col-sm-8 form-field no-padding">
                      <div class="row">
                        <div class="col-lg-4"><input type="radio" checked="checked" name="status" value="Kunjungan Sakit"> Kunjungan Sakit</div>
                        <div class="col-lg-4"><input type="radio" name="status" value="Kunjungan Sehat"> Kunjungan Sehat</div>
                        <div class="col-lg-4"><input type="radio" name="status" value="Promotif Preventif"> Promotif Preventif</div>
                      </div>
                    </div>
                  </div>
                  

                  <div class="form-group row">
                    <label for="inputNama" class="col-sm-4 col-form-label label-form">Rujukan Dari</label>
                    <div class="col-sm-8 form-field no-padding">
                     <select name="rujukan_dari" id="rujukan_dari" class="form-control" required="required" onchange="change_rujukan(this.value)">
                      <option value="">Select</option>
                      <option value="Sendiri" selected="selected">Sendiri</option>
                      <option value="Dokter">Dokter</option>
                      <option value="Bidan">Bidan</option>
                      <option value="Mantri">Mantri</option>
                      <option value="Perawat">Perawat</option>
                      <option value="Klinik">Klinik</option>
                    </select>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label for="inputNama" class="col-sm-4 col-form-label label-form">Nama Perujuk</label>
                    <div class="col-sm-8 form-field no-padding">
                      <div class="row">
                        <input type="text" name="nama_perujuk" id="nama_perujuk" class="form-control" placeholder="" >
                      </div>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label for="inputHp" class="col-sm-4 col-form-label label-form">Catatan</label>
                    <div class="col-sm-8 form-field no-padding">
                      <input type="text" name="catatan" class="form-control" placeholder="" >
                    </div>
                  </div>
                  <h4 class="title-pemeriksaan text-center">Penanggung Jawab Pasien</h4>
                  <div class="form-group row">
                    <label for="inputHp" class="col-sm-4 col-form-label label-form">Nama <span style="color: red;">*</span></label>
                    <div class="col-sm-8 form-field no-padding">
                      <input type="text" name="nama_pj" id="nama_pj"  class="form-control" placeholder="" required>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label for="inputHp" class="col-sm-4 col-form-label label-form">Hubungan <span style="color: red;">*</span></label>
                    <div class="col-sm-8 form-field no-padding">
                      <input type="text" name="hubungan_pj" id="hubungan_pj" class="form-control" placeholder="" required>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label for="inputHp" class="col-sm-4 col-form-label label-form">No HP <span style="color: red;">*</span></label>
                    <div class="col-sm-8 form-field no-padding">
                      <input type="tel" name="no_hp" id="no_hp" class="form-control" placeholder="" required>
                    </div>
                  </div>
                  <div class="col-lg-12 text-center">
                    <div class="form-group row">
                      <div class="col-sm-12 form-field no-padding" style="padding-top: 20px">
                        <div class="message" style="display: none"> </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-group row justify-content-end">
                    <div class="col-sm-4 form-field no-padding text-right">
                      <!--  <a href="#" class="btn btn-default">LEWATI</a> -->
                      <a href="#" class="btn btn-ungu" data-dismiss="modal">Batal</a>
                      <button type="submit" name="SIMPAN" class="btn btn-ijo btn-kirim ml-2">Simpan</button>
                      <!--  <button type="submit" name="SIMPAN" class="btn btn-warning">SIMPAN</button> -->
                    </div>
                  </div>
                  <input type="hidden" name="idpasien" id="idpasien" class="form-control" value="">
                  <input type="hidden" name="namapasien" id="namapasien" class="form-control">
                  <input type="hidden" name="idpoli" id="idpoli" class="form-control" value="">
                  <input type="hidden" name="namapoli" id="namapoli" class="form-control" value="">
                  <input type="hidden" name="dokterid" id="dokterid" class="form-control" value="">
                </form>
              </div>
              <!--end modal-body-->
            </div>
          </div>
        </div>
        <!-- Modal -->
        <div class="modal fade no-antrian" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
              <div class="modal-body ">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true"><i class="fa fa-times"></i></span>
                </button>


                <center>
                  <h4 class="modal-title">No antrian anda di poli umum</h4>
                  <div class="no-urut">18</div>
                  <div class="modal-note">Mohon tertib dan bersabar menunggu antrian.</div>
                  <a href="/adm-pendaftaran/home" class="btn btn-kembali text-center">Kembali</a>
                </center>


              </div>
            </div>
          </div>
        </div>

        

        <script type="text/javascript">
          function updateInput() {
                const kategori = document.getElementById("kategori").value;
                const searchInput = document.getElementById("search");

                if (kategori === "nama") {
                    searchInput.type = "text";
                    searchInput.placeholder = "Cari Nama";
                    flatpickr(searchInput, { enable: false }); // Nonaktifkan date picker
                } else if (kategori === "no_rkm") {
                    searchInput.type = "text";
                    searchInput.placeholder = "Cari No RKM";
                    flatpickr(searchInput, { enable: false }); // Nonaktifkan date picker
                } else if (kategori === "tgl_lahir") {
                    searchInput.type = "text";
                    searchInput.placeholder = "DD-MM-YYYY"; // Placeholder untuk tanggal lahir
                    flatpickr(searchInput, {
                        dateFormat: "d-m-Y" // Format tanggal
                    }); // Aktifkan date picker
                } else {
                    searchInput.type = "text";
                    searchInput.placeholder = "Cari"; // Default placeholder
                    flatpickr(searchInput, { enable: false }); // Nonaktifkan date picker
                }
          }

         

          window.updateInput = function() {
              var kategori = $('#kategori').val();
              var placeholder = 'Cari';

              if (kategori === 'no_rkm') {
                  placeholder = 'Cari No RKM';
              } else if (kategori === 'tgl_lahir') {
                  placeholder = 'Cari Tanggal Lahir';
              } else if (kategori === 'nama') {
                  placeholder = 'Cari Nama';
              }

              $('#search').attr('placeholder', placeholder).val(''); // Update placeholder dan reset nilai
              table.columns().search(''); // Reset pencarian di DataTables
          };

          $('#btn-filter').on('click', function() {
                var searchValue = $('#search').val();
                var kategori = $('#kategori').val();

                // Menentukan kolom yang dicari berdasarkan kategori
                if (kategori === 'nama') {
                    table.column(0).search(searchValue).draw(); // Kolom Nama
                } else if (kategori === 'no_rkm') {
                    table.column(1).search(searchValue).draw(); // Kolom No RKM
                } else if (kategori === 'tgl_lahir') {
                    table.column(2).search(searchValue).draw(); // Kolom Tanggal Lahir
                } else {
                    table.columns().search('').draw(); // Jika tidak ada kategori, reset pencarian
                }
          });
        
          change_rujukan('Sendiri');
        function change_rujukan(val){
        if(val=='Sendiri'){
          $('#nama_perujuk').attr('readonly',true);
          nama_pasien = $( "#namapasien" ).val();
          $('#nama_perujuk').val(decodeURIComponent(nama_pasien));
        }else{
          $('#nama_perujuk').val('');
          $('#nama_perujuk').attr('readonly',false);
        }
      }

          function get_last_pic(patientId){
            url = "adm-pendaftaran/pendaftaran/get_last_pic/";
            $.post(url, {
              'patientId': patientId
            }, function(data, status) {
              var result = JSON.parse(data);
              // console.log(result.picRelation);
              if(result!=''){
              $('#hubungan_pj').val(result.picRelation);
              $('#nama_pj').val(result.picName);
              $('#no_hp').val(result.picPhone);
            }
            });
          }

          function info_kunjungan_pasien(dokterid, idpoli, namapoli, idpasien) {
            var idpol = idpoli;
            $("#idpoli").val(idpol);
            $("#namapoli").val(namapoli);
            $("#dokterid").val(dokterid);
            var idpasien = $("#idpasien").val();
            $('.bd-ambilantrian').hide();
            // console.log(idpasien);
           get_last_pic(idpasien);
            $('.bd-info-kunjungan').modal('show');
            $('.show_dokter').modal('hide');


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




          // function submit_data(){ 
          //   $('.bd-info-kunjungan').hide();
          //   $('.no-antrian').modal('show');
          // }
          function checkPost(action) {
            var allData = $('#form-info').serializeArray();
            $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
            $('.btn-kirim').attr("disabled", true);

            $.post(action, allData, function(data, status) {
              var result = JSON.parse(data);
              if (result.message == '1') {
                $('.bd-info-kunjungan').modal('hide');
                namapoli = $('#namapoli').val();
                $('.no-antrian').modal('show');

                $('.modal-title').html('No antrian anda di antrian ' + namapoli);
                $('.no-urut').html('' + result.no_urut);

                $('.message').html('').hide();
              } else {
                $('.message').html(result.message).show();
              }
              $('.btn-kirim').attr("disabled", false);

            });
            return false;
          }
          //   function dlginsert() {
          //     document.getElementById('form-insert-sp').reset();
          //     $('#form-insert-sp').formValidation('resetForm', true);
          //     getproduct();
          //     $.magnificPopup.open({
          //         removalDelay: 500,
          //         items: {
          //             src: "#modal-forms"
          //         },
          //         callbacks: {
          //             beforeOpen: function() {
          //                 var Animation = 'mfp-sign';
          //                 this.st.mainClass = "mfp-sign"
          //             }
          //         },
          //         modal: true,
          //         midClick: true
          //     })
          // }

          function getidpasien(medicalRecord, patientName) {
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

          function getdetail(id) {

            // alert(id+"test");

            // var url ="adm-pendaftaran/pendaftaran/detail_pasien";


            //   $.post(url, {id: id} ,function(data) {
            //     alert(id+"test");
            //     window.location.href = 'adm-pendaftaran/pendaftaran/detail_pasien';

            // });

            var $form = $(document.createElement('form')).css({
              display: 'none'
            }).attr("method", "POST").attr("action", "adm-pendaftaran/pendaftaran/detail_pasien");
            var $input = $(document.createElement('input')).attr('name', 'idpasien').val(id);

            $form.append($input);
            $("body").append($form);
            $form.submit();

            // $.ajax({
            //      url : "adm-pendaftaran/pendaftaran/detail_pasien",
            //      type : "POST",
            //      dataType : "json",
            //      data : {"idpasien" : id},
            //      success : function(data) {
            //          alert(id+"test");
            //          window.location.href = 'adm-pendaftaran/pendaftaran/detail_pasien';
            //      },
            //      error : function(data) {
            //         alert(id+"test");
            //         window.location.href = 'adm-pendaftaran/pendaftaran/detail_pasien';
            //      }
            //  });

          }
          $(document).ready(function(){
            $("#filterBy").change(function() {
              if($(this).val()!='')
              {
                var value = $(this).val();
                var op = " ";
                if(value == "nama") {
                  op = '<input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari nama" />';
                }
                if(value == "norkm") {
                  op = '<input type="number" name="search" id="search" class="form-control col-sm-12" placeholder="Cari No.RKM" />';
                }
                if(value == "tanggal lahir") {
                  op = '<input type="date" name="search" id="search" class="form-date col-sm-12">';
                }
                $("#searchBox").html("");
                $("#searchBox").append(op);
              } 
            });
          });
        
        </script>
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
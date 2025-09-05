<x-navdash></x-navdash>
<div class="container" style="padding-top: 75px;margin-bottom: 5vh;">
  <div class="row mt-4">
    <div class="col-12 text-center">
      <h2><b>Tambah User</b></h2>
    </div>
  </div>
  <div class="row mt-4 mb-4 justify-content-center">
    <div class="col-12 col-md-8">
      <div class="row text-center">
        <div class="col-4">
          <div class="col-12 HMS-btn-green active" id="dataGeneral" style="width:200px;font-size:18px;padding:10px;">Data Umum</div>
        </div>
        <div class="col-4">
          <div class="col-12 HMS-btn-non color-gray active" id="dataPendidikan" style="width:200px;font-size:18px;padding:10px;">Data Pendidikan</div>
        </div>
        <div class="col-4">
          <div class="col-12 HMS-btn-non color-gray active" id="dataPekerjaan" style="width:200px;font-size:18px;padding:10px;">Data Kepegawaian</div>
        </div>
      </div>
    </div>
  </div>
<form id="formGeneral" class="form">
  @csrf
    <input type="hidden" name="form" value="create">
    <div class="row justify-content-center mt-4">
      <div class="col-12 col-md-8">
        <div class="form-group row px-2">
          <div class="col-12 col-md-12">
            <label class="col-form-label">Role <span class="text-danger">*</span></label>
            <input type="hidden" id="roles" name="roles" value="">
          </div>
          <div class="col-12 col-md-12">
            <div class="row">
              <div class="col-12 col-md-4">
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" class="custom-control-input role" id="faskes" name="role[]" value="faskes" onchange="validateRole()">
                  <label class="custom-control-label" for="faskes">Modul Faskes</label>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" class="custom-control-input role" id="pendaftaran" name="role[]" value="pendaftaran" onchange="validateRole()">
                  <label class="custom-control-label" for="pendaftaran">Modul Pendaftaran</label>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" class="custom-control-input role" id="dokter" name="role[]" value="dokter" onchange="validateRole(); validatePoli(this)">
                  <label class="custom-control-label" for="dokter">Modul Dokter</label>
                </div>
              </div>
             <div class="col-12 col-md-4">
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" class="custom-control-input role" id="farmasi" name="role[]" value="farmasi" onchange="validateRole()">
                  <label class="custom-control-label" for="farmasi">Modul Farmasi</label>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" class="custom-control-input role" id="kasir" name="role[]" value="kasir" onchange="validateRole()">
                  <label class="custom-control-label" for="kasir">Modul Kasir</label>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="form-group" style="display: none;" id="form-group-poli">
          <label class="ml-2 color-gray HMS-font">Poli <span class="text-danger">*</span></label>
          <select class="custom-select HMS-select-style" id="poli" name="">
            <option disabled selected>Pilih Poli</option>
            @if (!empty($data['poli']))
                 @foreach ($data['poli'] as $item)
                    <option value="{{ $item['id'] }}">{{ $item['poliName'] }}</option>
                @endforeach
            @endif
          </select>
        </div>
        <div class="form-group">
        <label class="ml-2 color-gray HMS-font">Username <span class="text-danger">*</span></label>
          <input class="form-control HMS-form-style" type="text" id="username" placeholder="Masukan Username" name="username">
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Password <span class="text-danger">*</span></label>
          <input class="form-control HMS-form-style" type="password" id="password" placeholder="******" name="password">
        </div>
        <div class="form-group">
        <label class="ml-2 color-gray HMS-font">KTP</label>
          <div class="input-group mb-3 hms-input-group">
            <input type="text" class="form-control HMS-form-style" id="tempktp" name="tempktp" placeholder="Pilih file image KTP (.jpg/.png)" readonly>
            <div class="input-group-append">
              <a class="input-group-text red" onclick="getFile(this)" target="ktp">Browse</a>
            </div>
          </div>
          <input type="file" class="hidden-file" name="ktp" id="ktp" target="tempktp">
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Surat Persetujuan Atasan </label>
          <div class="input-group mb-3 hms-input-group">
            <input type="text" class="form-control HMS-form-style" id="tempsurat" name="tempsurat" placeholder="Pilih file image surat persetujuan atasan (.docx/.pdf)" readonly>
            <div class="input-group-append">
              <a class="input-group-text red" onclick="getFile(this)" target="surat">Browse</a>
            </div>
          </div>
          <input type="file" class="hidden-file" name="surat" id="surat" target="tempsurat">
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Nomor KTP</label>
          <input class="form-control HMS-form-style" type="text" id="noktp" placeholder="123456..." name="noktp" onkeyup="numberOnly(this)">
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">NIP</label>
          <input class="form-control HMS-form-style" type="text" id="nip" placeholder="123456..." name="nip">
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Email <span class="text-danger">*</span></label>
          <input class="form-control HMS-form-style" type="email" id="email" placeholder="mail@gmail.com" name="email">
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Nama Lengkap <span class="text-danger">*</span></label>
          <input class="form-control HMS-form-style" type="text" id="nama" placeholder="Masukan Nama Lengkap" name="nama">
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Nomor Handphone</label>
          <input class="form-control HMS-form-style" type="text" id="nohp" placeholder="08123456..." name="nohp">
        </div>
        <div class="form-group row px-2">
          <div class="col-12 col-md-12">
            <label class="col-form-label" style="font-size: 16px;color:525252;">Jenis Kelamin</label>
          </div>
        </div>
        <div class="form-group row px-2">
          <div class="col-6 col-md-4 pt-1">
            <label class="HMS-radio HMS-font">Laki-Laki
              <input type="radio" checked="checked" name="kelamin" id="sex1" value="L">
              <span class="checkmark"></span>
            </label>
          </div>
          <div class="col-6 col-md-4 pt-1">
            <label class="HMS-radio HMS-font">Perempuan
              <input type="radio" name="kelamin" id="sex2" value="P">
              <span class="checkmark"></span>
            </label>
          </div>
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Tempat Lahir</label>
          <input class="form-control HMS-form-style" type="text" id="tempatlahir" placeholder="Masukan Tempat Lahir" name="tempatlahir">
        </div>
        <div class="form-group">
            <label class="ml-2 color-gray HMS-font">Tanggal Lahir</label>
            <div class="input-group mb-3 hms-input-group">
            <input type="date" class="form-control HMS-form-style" id="tanggallahir" name="tanggallahir" placeholder="dd-mm-yyy">
            <!-- <div class="input-group-append"> -->
              <!-- <a class="input-group-text"><i class="fa fa-calendar"></i></a> -->
            <!-- </div> -->
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4 justify-content-center">
      <div class="col-12 col-md-8">
        <button class="btn HMS-btn-green float-right" style="font-size:16px;width:110px;" type="submit">Selanjutnya</button>
      </div>
    </div>
  </form>
  
  <form id="formPendidikan" class="form" style="display: none;">
    <div class="row justify-content-center mt-4">
      <div class="col-12 col-md-8">
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Pendidikan</label>
          <select class="custom-select HMS-select-style" id="pendidikan" name="pendidikan">
            <option disabled selected>Pilih Pendidikan</option>
            
                @foreach ($data['educations'] as $item)
                    <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
                @endforeach
              
            
          </select>
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Universitas</label>
          <input class="form-control HMS-form-style" type="text" id="universitas" placeholder="Masukan Universitas" name="universitas">
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Fakultas</label>
          <input class="form-control HMS-form-style" type="text" id="fakultas" placeholder="Masukan Fakultas" name="fakultas">
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Prodi</label>
          <input class="form-control HMS-form-style" type="text" id="prodi" placeholder="Masukan Prodi" name="prodi">
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Tahun Lulus</label>
          <input class="form-control HMS-form-style" type="number" id="tahunlulus" placeholder="2020s" name="tahunlulus">
        </div>
      </div>
    </div>
    <div class="row mt-4 justify-content-center">
      <div class="col-12 col-md-8">
        <a class="btn HMS-btn-kembali-green float-left mx-1" onclick="backForm('General', 'Pendidikan')">Kembali</a>
        <button class="btn HMS-btn-green float-right" style="font-size:16px;width:110px;" type="submit">Selanjutnya</button>
      </div>
    </div>
  </form>

  <form id="formPekerjaan" class="form" style="display: none;">
    <div class="row mt-4 justify-content-center">
      <div class="col-12 col-md-8">
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Jabatan</label>
          <select class="custom-select HMS-select-style" id="jabatan" name="jabatan">
            <option disabled selected>Pilih Jabatan</option>
            @foreach ($data['position'] as $item)
                    <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">TMT Jabatan</label>
          <div class="input-group mb-3 hms-input-group">
            <input type="date" class="form-control HMS-form-style" id="tmtjabatan" name="tmtjabatan" placeholder="dd-mm-yyyy">
            <!-- <div class="input-group-append">
              <a class="input-group-text"><i class="fa fa-calendar"></i></a>
            </div> -->
          </div>
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Jabatan Struktural</label>
          <select class="custom-select HMS-select-style" id="jabatanstruktural" name="jabatanstruktural">
            <option disabled selected>Pilih Jabatan Struktural</option>
            @foreach ($data['structural'] as $item)
                    <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">TMT Jabatan Struktural</label>
          <div class="input-group mb-3 hms-input-group">
            <input type="date" class="form-control HMS-form-style" id="tmtjabatanstruktural" name="tmtjabatanstruktural" placeholder="dd-mm-yyyy">
            <!-- <div class="input-group-append">
              <a class="input-group-text"><i class="fa fa-calendar"></i></a>
            </div> -->
          </div>
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Status Kepegawaian</label>
          <select class="custom-select HMS-select-style" id="statuskepegawaian" name="statuskepegawaian">
            <option disabled selected>Pilih Status Kepegawaian</option>
            @foreach ($data['employment'] as $item)
                    <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">TMT Status Kepegawaian</label>
          <div class="input-group mb-3 hms-input-group">
            <input type="date" class="form-control HMS-form-style" id="tmtstatuskepegawaian" name="tmtstatuskepegawaian" placeholder="dd-mm-yyyy">
            <!-- <div class="input-group-append">
              <a class="input-group-text"><i class="fa fa-calendar"></i></a>
            </div> -->
          </div>
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Pangkat</label>
          <select class="custom-select HMS-select-style" id="pangkat" name="pangkat">
            <option disabled selected>Pilih Pangkat</option>
            @foreach ($data['rank'] as $item)
                    <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">TMT Pangkat</label>
          <div class="input-group mb-3 hms-input-group">
            <input type="date" class="form-control HMS-form-style" id="tmtpangkat" name="tmtpangkat" placeholder="dd-mm-yyyy">
            <!-- <div class="input-group-append">
              <a class="input-group-text"><i class="fa fa-calendar"></i></a>
            </div> -->
          </div>
        </div>
        <div class="form-group row">
          <div class="col-12 col-md-2 pl-4">
            <label class="col-form-label" style="font-size: 16px;color: #525252;">Masa Kerja</label>
          </div>
          <div class="col-6 col-md-5 pt-1">
            <div class="row">
              <input class="col-9 form-control HMS-form-style" type="number" min=0 id="tahunmasakerja" placeholder="0" name="tahunmasakerja">
              <label class="col-3 col-form-label">Tahun</label>
            </div>
          </div>
          <div class="col-6 col-md-5 pt-1">
            <div class="row">
              <input class="col-9 form-control HMS-form-style" type="number" min=0 max=12 id="bulanmasakerja" placeholder="0" name="bulanmasakerja">
              <label class="col-3 col-form-label">Bulan</label>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Tempat Kerja</label>
          <select class="custom-select HMS-select-style" id="tempatkerja" name="tempatkerja">
              <option disabled selected="">Pilih Tempat Kerja</option>
              <option value="Puskesmas">Puskesmas</option>
              <option value="Klinik">Klinik</option>
              <option value="Desa/Kelurahan">Desa/Kelurahan</option>
          </select>
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Deskripsi</label>
          <textarea class="form-control HMS-form-style" id="deskripsi" rows="4" placeholder="Deskripsi Tempat Kerja" name="deskripsi" style="resize: none;"></textarea>
        </div>
        <div class="form-group">
          <label class="ml-2 color-gray HMS-font">Mulai Kerja</label>
          <div class="input-group mb-3 hms-input-group">
            <input type="date" class="form-control HMS-form-style" id="mulaikerja" name="mulaikerja" placeholder="dd-mm-yyyy">
            <!-- <div class="input-group-append">
              <a class="input-group-text"><i class="fa fa-calendar"></i></a>
            </div> -->
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4 justify-content-center">
      <div class="col-12 col-md-8">
        <a class="btn HMS-btn-kembali-green float-left mx-1" onclick="backForm('Pendidikan', 'Pekerjaan')">Kembali</a>
        <button class="btn HMS-btn-green float-right" style="font-size:16px;width:110px;" type="submit">Simpan</button>
      </div>
    </div>
  </form>
</div>

<script>
  function getFile(e) {
      const target  = $(e).attr('target');
      $('#'+ target).trigger('click');
    }
  
    $('.datepicker').datepicker({
      autoclose: true,
      todayHighlight: true,
      format: "dd-mm-yyyy"
    });
  
    $('input[type="file"]').change(function(e) {
      let fileName  = e.target.files[0].name;
      let target    = $(this).attr('target');
      $('#'+target).val(fileName);
    });
  
    function backForm(target, loss) {
      $('.form').hide();
      $('#form'+target).show();
      $('#sparator'+loss).removeClass('active');
      if(loss == "Pendidikan"){
        $('#data'+loss).removeClass('HMS-btn-purple');
      }else if(loss == "Pekerjaan"){
        $('#data'+loss).removeClass('HMS-btn-blue');
      }
      $('#data'+loss).addClass('HMS-btn-non');
      $('#data'+loss).addClass('color-gray');
    }
  
    function validateRole() {
      let i   = 0;
      $(".role").each(function() {
        if ($(this).is(":checked")) {
          i++;
        }
      });
      $('#roles').val(i);
    }
  
    function validatePoli(e) {
      if (e.checked == true) {
        $('#form-group-poli').show();
        $('#poli').attr('name', 'poli');
      } else {
        $('#form-group-poli').hide();
        $('#poli').attr('name', '');
      }
    }
  
    $("#formGeneral").validate({
      rules       : {
        username: {
          required: true
        },
        password: {
          required: true
        },
        email: {
          required:true,
          email:true
        },
        nama: {
          required:true
        },
        poli: {
          required:true
        },
        roles: {
          require:true,
          number:true,
          min:1
        }
      },
      submitHandler : function (e) {
        const url       = "/usermanagement/submit_data_general";
        const form      = document.getElementById("formGeneral");
        const target    = 'Pendidikan';
        postForm(url, form, target);
      }
    });
  
    $("#formPendidikan").validate({
      submitHandler : function (e) {
        const url       = "/usermanagement/submit_data_pendidikan";
        const form      = document.getElementById("formPendidikan");
        const target    = 'Pekerjaan';
        postForm(url, form, target);
      }
    });
  
    $("#formPekerjaan").validate({
      rules       : {
        // jabatan: {
        //   required: true
        // },
        // tmtjabatan: {
        //   required: true
        // },
        // jabatanstruktural: {
        //   required: true
        // },
        // tmtjabatanstruktural: {
        //   required: true
        // },
        // statuskepegawaian: {
        //   required: true
        // },
        // tmtstatuskepegawaian: {
        //   required: true
        // },
        // pangkat: {
        //   required: true
        // },
        // tmtpangkat: {
        //   required: true
        // },
        // tempatkerja: {
        //   required: true
        // },
        // mulaikerja: {
        //   required: true
        // },
      },
      submitHandler : function (e) {
        const url       = "/usermanagement/submit_data_user";
        const form      = document.getElementById("formPekerjaan");
        const target    = 'all';
        postForm(url, form, target);
      }
    });
  
    function postForm(url, form, target) {
      const redirect  = "/usermanagement";
      $.ajax({
        type          : 'POST',
        url           : url,
        enctype       : 'multipart/form-data',
        processData   : false, 
        contentType   : false,
        cache         : false,
        dataType      : 'json',
        data          : new FormData(form),        
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function () {
          loading();
        },
        success: function (res) {
          Swal.close();
          if (target != 'all') {
            $('.form').hide();
            $('#form'+target).show();
            $('#sparator'+target).addClass('active');
            if($('#data'+target).hasClass("HMS-btn-non") || $('#data'+target).hasClass("color-gray")){
              $('#data'+ target).removeClass('HMS-btn-non');
              $('#data'+ target).removeClass('color-gray');
            }
  
            if(target == "Pendidikan"){
              $('#data'+target).addClass('HMS-btn-purple');
            }else if(target == "Pekerjaan"){
              $('#data'+target).addClass('HMS-btn-blue');
            }
          } else {
            // location.reload();
            if (res == 'success') {
              success(res);
              setTimeout(function(){
                window.location = redirect;
              }, 2000);
            } else {
              failed(res);
            }
          }
        },
        error: function (xhr) {
          failed("Sistem sedang gangguan");
        },
      });
    }
</script>


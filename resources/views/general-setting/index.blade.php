<x-nav-dash></x-nav-dash>
<style>
    py-3 label,
    py-3>span {
        top: -1.2em;
    }

    .form-control:placeholder-shown:not(:focus)+* {
        font-size: 100%;
        opacity: .5;
        top: 1.6em !important;
        font-weight: 400;
    }
</style>
<div class="container" style="padding-top:75px;">
    <div class="row">
        <div class="form-floating col-xl-8 offset-xl-2" style="margin-bottom: 25px;">
            <h2 class="HMS-B-font text-center" style="margin: bottom 50px;">Pengaturan Umum</h2>
            <form method="post" action="/general-setting" enctype="multipart/form-data" id="generalset" onsubmit="return checkPost(this.action)">
            @csrf
                <div class="form-group py-3">
                    <label class="HMS-formlabel-style" for="nama_puskesmas">Nama Faskes <span style="color:red;">*</span></label>
                    <input class="form-control HMS-form-style" type="text" id="nama_puskesmas" placeholder="Nama Faskes" name="nama_puskesmas" required="" value="{{ session('puskesmasName') }}">
                </div>
                <div class="form-group py-3">
                    <label class="HMS-formlabel-style" for="nama_puskesmas">Kode Faskes <span style="color:red;">*</span></label>
                    <input class="form-control HMS-form-style" type="text" id="nama_puskesmas" placeholder="Kode Faskes" name="kode_puskesmas" required="" value="{{ session('puskesmasCode') }}">
                </div>
                <div class="form-group py-3">
                    <label class="HMS-formlabel-style" for="nama_puskesmas">Kode Lama Faskes <span style="color:red;">*</span></label>
                    <input class="form-control HMS-form-style" type="text" id="nama_puskesmas" placeholder="Kode Lama Faskes" name="kodelama_puskesmas" required="" value="{{ session('puskesmasOldCode') }}">
                </div>
                <div class="form-group py-3" style="display:none">
                    <label class="HMS-formlabel-style" for="kodelama_puskesmas">Jenis Faskes <span style="color: red;">*</span></label>
                    <select class="custom-select HMS-select-style" name="facility" id="facility">
                        <option value="Klinik" {{ $puskesmas['facility'] == 'Klinik' ? 'selected' : '' }}>Klinik</option>
                        <option value="Praktek Sendiri" {{ $puskesmas['facility'] == 'Praktek Sendiri' ? 'selected' : '' }}>Praktek Sendiri</option>
                        <option value="Puskesmas" {{ $puskesmas['facility'] == 'Puskesmas' ? 'selected' : '' }}>Puskesmas</option>
                    </select>
                </div>
                <div class="form-group row" style="margin-bottom: -3px">
                    <div class="col">
                        <div class="form-group py-3">
                            <label class="HMS-formlabel-style" for="provselect">Provinsi <span style="color: red;">*</span></label>
                            <select class="custom-select HMS-select-style" onchange="namaprov(this.value, this.id)" name="provinsiselect" id="provinsiselect" required="">
                                <option value="">Pilih Provinsi</option>
                                @if (!empty($province))
                                    @foreach ($province as $value)
                                        <option value="{{ $value['id'] }}">{{ $value['provinceName'] }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="col">
                        <div class="form-group py-3">
                            <label class="HMS-formlabel-style" for="kotkab-select">Kota / Kabupaten <span style="color:red;">*</span></label>
                            <select class="custom-select HMS-select-style" name="kotkabselect" id="kotkabselect" onchange="namakotkab(this.value, this.id)">
                                <option value="" selected="">Pilih Provinsi dahulu</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group row" style="margin-bottom: -3px">
                    <div class="col">
                         <div class="form-group py-3">
                            <label class="HMS-formlabel-style" for="kecselect">Kecamatan<span style="color:red;">*</span></label>
                            <select class="custom-select HMS-select-style" id="kecselect" name="kecselect" onchange="namakec(this.value, this.id)">
                                <option value="" selected="">Pilih Kota/Kabupaten Dahulu</option>
                            </select>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group py-3">
                            <label class="HMS-formlabel-style" for="kelselect">Kelurahan<span style="color:red;">*</span></label>
                            <select class="custom-select HMS-select-style" id="kelselect" onchange="namakel(this.id)">
                                <option value="" selected="">Pilih Kecamatan Dahulu</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group row" style="margin-bottom: -3px">
                    <div class="col">
                        <div class="form-group py-3">
                            <label class="HMS-formlabel-style" for="rt">RT <span style="color: red;">*</span></label>
                            <input class="form-control HMS-form-style" type="number" id="rt" min="0" placeholder="RT" name="rt" required value="{{ $puskesmas['rt'] }}">
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group py-3">
                            <label class="HMS-formlabel-style" for="rw">RW <span style="color: red;">*</span></label>
                            <input class="form-control HMS-form-style" type="number" id="rw" min="0" placeholder="RW" name="rw" required value="{{ $puskesmas['rw'] }}">
                        </div>
                    </div>
                </div>
                <div class="form-group py-3">
                    <label class="HMS-formlabel-style" for="alamat">Alamat <span style="color: red;">*</span></label>
                    <input class="form-control HMS-form-style" type="text" id="alamat" placeholder="Alamat" name="alamat" required="" value="{{ $puskesmas['address'] }}">
                </div>
                <div class="form-group py-3">
                    <label class="HMS-formlabel-style" for="alamat">Email Faskes <span style="color: red;">*</span></label>
                    <input class="form-control HMS-form-style" type="email" id="email" placeholder="Email PIC" name="email" required="" value="{{ $puskesmas['email'] }}">
                </div>
                <div class="form-group py-3">
                    <label class="HMS-formlabel-style" for="alamat">No. Handphone Faskes <span style="color: red;">*</span></label>
                    <input class="form-control HMS-form-style" type="tel" id="phone" placeholder="021xxxxxx" name="phone" required="" value="{{ $puskesmas['phone'] }}">
                </div>
                <div class="form-group py-3">
                    <label class="HMS-formlabel-style" for="alamat">PIC Name <span style="color: red;">*</span></label>
                    <input class="form-control HMS-form-style" type="text" id="pic" placeholder="PIC" name="pic" required="" value="{{ $puskesmas['pic'] }}">
                </div>
                <div class="form-group py-3">
                    <label class="HMS-formlabel-style" for="alamat">PIC Phone Number <span style="color: red;">*</span></label>
                    <input class="form-control HMS-form-style" type="text" id="pic-phone" placeholder="0811xxxxxx" name="pic-phone" required="" value="{{ $puskesmas['picPhone'] }}">
                </div>
                <div class="form-group py-3">
                    <label class="HMS-formlabel-style" for="alamat">Latitude <span style="color: red;">*</span></label>
                    <input class="form-control HMS-form-style" type="text" id="latitude" placeholder="-20.49xxx" name="latitude" required="" value="{{ $puskesmas['latitude'] }}">
                </div>
                <div class="form-group py-3">
                    <label class="HMS-formlabel-style" for="alamat">Longitude <span style="color: red;">*</span></label>
                    <input class="form-control HMS-form-style" type="text" id="longitude" placeholder="-27.33xxx" name="longitude" required="" value="{{ $puskesmas['longitude'] }}">
                </div>
                <div class="form-group py-3">
                        <input type="hidden" name="logoTemp" value="{{ $puskesmas['logo'] }}">
                        <label class="HMS-formlabel-style" for="pic-phon">Logo Faskes<span style="color:red;">*</span></label>
                        <div class="d-block">
                           
                            if (!empty($puskesmas['logo'])) {
                            
                                <img id="preview_logo" src="{{ $puskesmas['logo'] }}" alt="Logo" style="width:20%;padding-bottom:20px;"> <br>
                           
                            }
                            
                    </div>
                    <label class="text-center HMS-btn-purple color-white" style="width:20%;font-size:26px;">
                        <input type="file" id="logo" name="logo" style="display: none" value="">
                        Browse
                    </label>
                </div>
                <input type="hidden" id="status" name="status" value="{{ $puskesmas['status'] }}">
                <input type="hidden" id="kotkab" name="kotkab" value="{{ $puskesmas['city'] }}">
                <input type="hidden" id="kecamatan" name="kecamatan" value="{{ $puskesmas['subDistrict'] }}">
                <input type="hidden" id="kelurahan" name="kelurahan" value="{{ $puskesmas['village'] }}">
        </div>
    </div>  
    <div class="row">
        <div class="col-xl-8 offset-xl-2 text-right mb-4">
            <a class="btn HMS-btn-kembali-green" href="/dashboard">Kembali</a>
            <button type="submit" class="btn HMS-btn-green" id="btn-simpan-sett" style="font: size 16px;">Simpan</button>
        </div>
    </div>
    <div class="row message-div text-center" style="display: none; margin-top: 25px">
        <div class="col-12 message" style="display: none"></div>
    </div>
    </form>
</div>
<div class="modal fade" role="dialog" tabindex="-1" id="hms-modal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <h4 class="modal-title HMS-B-font text-center" id="modal-head">Berhasil !</h4>
            <p class="text-center HMS-font">Pengaturan general Anda berhasil disimpan</p>
            <div class="modal-body text-center" id="img-modal"><img src="/img/checked@2x.png?h=1961f7cef4f9680091ae0e141333a6b0"></div>
            <footer class="text-center"><a href="/dashboard"><button class="btn text-center hms-btn-style" id="btn-hms-modal" data-dismiss="hms-modal" type="button">Kembali</button></a></footer>
        </div>
    </div>
</div>

<script type="text/javascript" src="js/getprovkotkab.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.js"></script>
<script type="text/javascript">
    var base_url = '{{ env('base_url') }}';
    $(document).ready(function() {
        var idprov = $("#prov-select option:selected").val();
        get_kotkab(idprov);
    });

    $(document).ready(function() {
        bsCustomFileInput.init()
    })

    $(document).ready(function() {
        $('#logo').change(function(){
            const file = this.files[0];
            if (file){
                let reader = new FileReader();
                reader.onload = function(event){
                    $('#preview_logo').attr('src', event.target.result);
                }
                reader.readAsDataURL(file);
            }
        });
    })

    $(document).ready(function() {
    // Saat provinsi dipilih, panggil get_kotkab
    $('#prov-select').on('change', function() {
        var idprov = $(this).val();  // Ambil ID provinsi yang dipilih
        get_kotkab(idprov);          // Panggil fungsi get_kotkab
        });
    });

    function changeImage() {
        $('#logo').show();
        // $('#ubah').hide();
    }

    function checkPost(action) {
        var allData = $('#generalset').serializeArray();
        $('.message-div').show();
        $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
        $('#btn-simpan-sett').attr("disabled", true);

        var form = $('#generalset');
        var formdata = false;
        if (window.FormData) {
            formdata = new FormData(form[0]);
        }

        $.ajax({
            
            url: action,
            data: formdata ? formdata : form.serialize(),
            cache: false,
            contentType: false,
            processData: false,
            type: 'POST',
            success: function(data, status) {
                // Callback code
                var result = JSON.parse(data);
                if (result.message == '1') {
                    $('#hms-modal').modal('show');
                    $('.message-div').hide();
                    $('.message').html('').hide();
                } else {
                    $('.message-div').show();
                    $('.message').html(result.message).show();
                }
                $('.btn-kirim').attr("disabled", false);
            }
        });
        $('#btn-simpan-sett').attr("disabled", false);
        // $.post(action, allData, function(data, status) {
        //     var result = JSON.parse(data);
        //     console.log(result);

        //     if (result.message == '1') {
        //         $('#hms-modal').modal('show');

        //         $('.message-div').hide();
        //         $('.message').html('').hide();
        //     } else {
        //         $('.message-div').show();
        //         $('.message').html(result.message).show();
        //     }

        //     $('#btn-simpan-sett').attr("disabled", false);

        // });
        return false;
    }

            function namaprov(idprov, idform) {
                // console.log(idprov);
                var namaprov = $("#" + idform + " option:selected").text();
		  		if (idform == 'provinsiselect') {
		  			$("#provinsi").val(namaprov);
		  			$("#provinsi_diff").val(namaprov);
					var idformkotkab = 'kotkabselect';
		  		} else {
		  			$("#provinsi_diff").val(namaprov);
		  			var idformkotkab = 'kotkabselect_diff';
		  		}

                // Melakukan AJAX request untuk mendapatkan data kota/kabupaten
                $.ajax({
                    url: "/adm-pendaftaran/getkotkab",  // Ubah dengan URL yang benar
                    type: "POST", // Metode HTTP yang digunakan
                    data: {
                        'idprov': idprov,
                    },
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
						console.log(data);
                        let listkotkab = JSON.parse(data);
						
                        $('#' + idformkotkab).empty(); // Kosongkan opsi yang ada
                        if (listkotkab != '') {
                            $('#' + idformkotkab).append('<option value="">Pilih Kota/Kabupaten</option>');
                            $.each(listkotkab, function(i, p) {
                                $('#' + idformkotkab).append('<option value="' + p.id + '">' + p.cityName + '</option>');
                            });
                            $('#' + idformkotkab).select2({ width: '100%' }); // Inisialisasi select2
                        } else {
                            $('#' + idformkotkab).append('<option value="">Data Tidak Tersedia</option>');
                        }
				
                    },
                    error: function(xhr) {
                        console.error("Error: " + xhr.statusText);
						// console.log("Hasil dd() dari controller:", xhr.responseText); 
							
                    }
                });
            }

            function namakotkab(idkotkab, idform) {
				// console.log(idkotkab);
                const namakotkab = $("#" + idform + " option:selected").text();
                if (idform === 'kotkabselect') {
                    $("#kota_kab").val(namakotkab);
                    $("#kota_kab_diff").val(namakotkab);
                    var idformkec = 'kecselect';
                } else {
                    $("#kota_kab_diff").val(namakotkab);
                    var idformkec = 'kecamatanselect_diff';
                }

                    
                $.ajax({
                    url: "/adm-pendaftaran/getkecamatan",  // Ubah dengan URL yang benar
                    type: "POST", // Metode HTTP yang digunakan
                    data: {
                        'idkotkab': idkotkab,
                    },
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
						// console.log(data);
						let listkecamatan = JSON.parse(data);
						$('#' + idformkec).empty();
						if (listkecamatan != '') {
							$('#' + idformkec).append('<option value="">Pilih Kecamatan</option>');
							$.each(listkecamatan, function(i, p) {
								$('#' + idformkec).append('<option value="' + p.id + '">' + p.subdistrictName + '</option>');
							});
							$('#' + idformkec).select2({ width: '100%' });
						} else {
							$('#' + idformkec).append('<option value="">Data Tidak Tersedia</option>');
						}
					},
					error: function(xhr, status, error) {
						console.error("Terjadi kesalahan: " + error);
						// console.log("Hasil dd() dari controller:", xhr.responseText);
					}
                });
            }

            function namakec(idkec, idform) {
                const namakec = $("#" + idform + " option:selected").text();
                if (idform === 'kecselect') {
                    $("#kecamatan").val(namakec);
                    $("#kecamatan_diff").val(namakec);
                    var idformkel = 'kelselect';
                } else {
                    $("#kecamatan_diff").val(namakec);
                    var idformkel = 'kelurahanselect_diff';
                }

                $.ajax({
                    url: "/adm-pendaftaran/getkelurahan",  // Ubah dengan URL yang benar
                    type: "POST", // Metode HTTP yang digunakan
                    data: {
                        'idkec': idkec,
                    },
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
					success: function(data) {
						// console.log(data);
						let listkel = JSON.parse(data);
						$('#' + idformkel).empty();
						if (listkel != '') {
							$('#' + idformkel).append('<option value="">Pilih Kecamatan</option>');
							$.each(listkel, function(i, p) {
								$('#' + idformkel).append('<option value="' + p.id + '">' + p.villageName + '</option>');
							});
							$('#' + idformkel).select2({ width: '100%' });
						} else {
							$('#' + idformkel).append('<option value="">Data Tidak Tersedia</option>');
						}
					},
					error: function(xhr, status, error) {
						console.error("Terjadi kesalahan: " + error);
						console.log("Hasil dd() dari controller:", xhr.responseText);
					}
                });
            }

            function namakel(idform) {
                const namakel = $("#" + idform + " option:selected").text();
                if (idform === 'kelselect') {
                    $("#kelurahan").val(namakel);
                    $("#kelurahan_diff").val(namakel);
                } else {
                    $("#kelurahan_diff").val(namakel);
                }
            }


</script>

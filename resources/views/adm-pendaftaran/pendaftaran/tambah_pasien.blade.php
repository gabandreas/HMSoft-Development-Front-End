<x-adm-pendaftaran.template></x-adm-pendaftaran.template>
<div class="container">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <form id="create-pasien" action="adm-pendaftaran/pendaftaran/create_pasien" method="post" onsubmit="return checkPost(this.action)">
        @csrf
            <div class="row">
				<div class="col-lg-12 text-center">
					<h2 id="heading-dash">Pendaftaran Pasien</h2>
					<div class="message" style="display: none"> </div>
				</div>
			</div>
			<div class="clearfix-45"></div>
            <div class="row">
		  	    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
		  			<div class="group-49">
		  			    <div class="data-pribadi">
		  					Data Pribadi
		  				</div>
						<div class="form-group row">
							<label for="inputCheckData" class="col-sm-4 col-form-label label-form">Pasien Lama / Baru</label>
		  					<div class="col-sm-8 form-field no-padding">
		  					<!-- <input type="text" name="asuransi" class="form-control"> -->
		  					    <select class="form-control select" onchange="cekpasien(this.value)" name="pasien_select" id="pasien_select" required="required">
		  							<option value="" selected>Pilih Pasien Lama/Baru</option>
		  							<option value="Baru">Baru</option>
		  							<option value="Lama">Lama</option>
		  						</select>
                            </div>
		  				</div>
		  				<div class="form-group row" id="id_rkm">
		  					<label for="inputKTP" class="col-sm-4 col-form-label label-form">No Rekam Medis Lama<span style="color:red;"> *</span></label>
		  					<div class="col-sm-8 form-field no-padding">
		  						<input type="text" name="oldrm" id="no_rkm" class="form-control">
		  					</div>
		  				</div>
		  				<div class="form-group row">
		  					<label for="inputHp" class="col-sm-4 col-form-label label-form">Jenis Penjamin<span style="color:red;"> *</span></label>
		  					<div class="col-sm-8 form-field no-padding">
		  					<!-- <input type="text" name="asuransi" class="form-control"> -->
		  						<select class="form-control select" onchange="cekasuransi(this.value)" name="asuransi_select" id="asuransi_select" required="required">
		  							<option value="" selected>Pilih Penjamin</option>
		  							<option value="BPJS">BPJS</option>
		  							<option value="Umum">UMUM</option>
		  							<option value="LainLain">Penjamin selain BPJS</option>
                                </select>
                            </div>
		  				</div>
		  				<div class="form-group row" id="nama_asuransi">
		  					<label for="inputHp" class="col-sm-4 col-form-label label-form">Nama Penjamin<span style="color:red;"> *</span></label>
		  					<div class="col-sm-8 form-field no-padding" id="input_nama_asuransi">
		  						<input type="hidden" name="asuransi" id="asuransi" class="form-control">
		  						<select class="form-control select" onchange="namaasuransi()" name="id_asuransi" id="id_asuransi">
		  							<option value="" selected disabled>Pilih Jenis Penjamin terlebih dahulu</option>
		  						</select>
		  					</div>
						</div>
		  				<div class="form-group row" id="nomor_asuransi">
		  					<label for="inputHp" class="col-sm-4 col-form-label label-form">No Penjamin<span id="bintang_asuransi" style="color: red;"> *</span></label>
		  					<div class="col-sm-8 form-field no-padding">
		  						<input type="text" name="noasuransi" id="noasuransi" class="form-control">
		  					</div>
		  				</div>
		  				<div class="form-group row">
		  					<label for="inputKTP" class="col-sm-4 col-form-label label-form">No Kartu Keluarga</label>
		  					<div class="col-sm-8 form-field no-padding">
		  						<input type="text" name="nokk" minlength="16" maxlength="16" class="form-control">
		  					</div>
		  				</div>
		  				<div class="form-group row">
		  					<!-- <label for="inputKTP" class="col-sm-4 col-form-label label-form">NO. NIK<span style="color:red;"> *</span></label> -->
		  					<label for="inputKTP" class="col-sm-4 col-form-label label-form">No NIK</label>
		  					<div class="col-sm-8 form-field no-padding">
		  						<!-- <input type="text" name="noktp" class="form-control" required="required"> -->
		  						<input type="text" name="noktp" minlength="16" maxlength="16" class="form-control" >
		  					</div>
		  				</div>
		  				<div class="form-group row">
		  					<label for="inputNama" class="col-sm-4 col-form-label label-form">Nama Lengkap<span style="color:red;"> *</span></label>
		  					<div class="col-sm-8 form-field no-padding">
		  						<input type="text" name="nama_lengkap" class="form-control" required="required">
		  					</div>
		  				</div>
		  				<div class="form-group row">
		  					<label for="inputNama" class="col-sm-4 col-form-label label-form">Jenis Kelamin<span style="color:red;"> *</span></label>
		  					<div class="col-sm-8 form-field no-padding">
		  						<div class="row">
		  							<div class="col-lg-6"><input type="radio" name="jenis_kelamin" value="L" checked> Laki Laki</div>
		  							<div class="col-lg-6"><input type="radio" name="jenis_kelamin" value="P"> Perempuan</div>
		  						</div>
		  					</div>
		  				</div>
                        <div class="form-group row">
		  					<label for="inputHp" class="col-sm-4 col-form-label label-form">Tempat Lahir<span style="color:red;"> *</span></label>
		  					<div class="col-sm-8 form-field no-padding">
		  						<input type="text" name="tempat_lahir" class="form-control" required="required">
		  					</div>
		  				</div>
		  				<div class="form-group row">
		  					<label for="inputTglLahir" class="col-sm-4 col-form-label label-form">Tgl Lahir<span style="color:red;"> *</span></label>
		  					<div class="col-sm-8 form-field no-padding">
		  						<input type="date" name="tgl_lahir" class="form-date col-sm-12" class="form-control" required="required">
		  					</div>
		  				</div>
		  				<div class="form-group row">
		  					<label for="inputHp" class="col-sm-4 col-form-label label-form">Golongan Darah</label>
		  					<div class="col-sm-8 form-field no-padding">
		  						<select class="form-control select" name="gol_darah">
		  						<!-- <option value="">Select</option> -->
		  						    <option value="-" selected="">Pilih Golongan Darah</option>
		  							<option value="O">O</option>
		  							<option value="A">A</option>
		  							<option value="B">B</option>
		  							<option value="AB">AB</option>
		  						</select>
		  					</div>
		  				</div>
		  				<div class="form-group row">
		  					<label for="inputEmail" class="col-sm-4 col-form-label label-form">Email</label>
		  					<div class="col-sm-8 form-field no-padding">
		  						<input type="text" name="email" id="email" class="form-control">
		  					</div>
		  				</div>
                        <div class="form-group row">
		  					<label for="inputHp" class="col-sm-4 col-form-label label-form">No Handphone</label>
		  					<div class="col-sm-8 form-field no-padding">
		  						<input type="text" name="nohp" class="form-control">
		  					</div>
		  				</div>
		  			</div>
		  		</div>
		  		<div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
		  			<div class="group-49">
		  				<div class="data-pribadi">
		  					Alamat Tempat Tinggal (KTP Sama)
		  				</div>
		  				<div class="form-group row">
		  					<!-- <label for="inputKartu" class="col-sm-4 col-form-label label-form">PROVINSI<span style="color:red;"> *</span></label> -->
		  					<label for="inputKartu" class="col-sm-4 col-form-label label-form">Provinsi</label>
		  					<div class="col-sm-8 form-field no-padding">
		  						<!--  <input type="text" name="provinsi" class="form-control" required="required" > -->
		  						<input type="text" name="provinsi" id="provinsi" hidden="hidden">
		  						<!-- <select onchange="namaprov(this.value,this.id)" class="form-control provinsi same-ktp" name="provinsiselect" id="provinsiselect" required="required"> -->
                                  <select onchange="namaprov(this.value, this.id)" class="form-control provinsi same-ktp" name="provinsiselect" id="provinsiselect">
                                        <option id="defaultprov" value="">Pilih Provinsi</option>
                                        @if (!empty($provinsi))
                                            @foreach ($provinsi as $value)
                                                <option value="{{ $value['id'] }}">{{ $value['provinceName'] }}</option>
                                            @endforeach
                                        @endif
                                  </select>
		  				</div>
		  			</div>
		  			<div class="form-group row">
		  				<!-- <label for="inputKTP" class="col-sm-4 col-form-label label-form">KOTA/KABUPATEN<span style="color:red;"> *</span></label> -->
		  				<label for="inputKTP" class="col-sm-4 col-form-label label-form">Kota/Kabupaten</label>
		  				<div class="col-sm-8 form-field no-padding">
		  				<select onchange="namakotkab(this.value,this.id)" class="form-control same-ktp" name="kotkabselect" id="kotkabselect" required="required">
		  					<!-- <select onchange="namakotkab(this.value,this.id)" class="form-control same-ktp" name="kotkabselect" id="kotkabselect"> -->
		  						<option value="" id="defaultprovdiff">Pilih Provinsi terlebih dahulu</option>
		  				</select>
		  						<input type="text" name="kota_kab" id="kota_kab" hidden="hidden" class="form-control same-ktp" >
		  				</div>
		  			</div>
		  			<div class="form-group row">
		  				<!-- <label for="inputEmail" class="col-sm-4 col-form-label label-form">KECAMATAN<span style="color:red;"> *</span></label> -->
		  				<label for="inputEmail" class="col-sm-4 col-form-label label-form">Kecamatan</label>
		  				<div class="col-sm-8 form-field no-padding">
		  				<!-- <select onchange="namakec(this.value,this.id)" class="form-control same-ktp" name="kecselect" id="kecselect" required="required"> -->
		  				    <select onchange="namakec(this.value,this.id)" class="form-control same-ktp" name="kecselect" id="kecselect" >
		  						<option value="">Pilih Kota/Kabupaten terlebih dahulu</option>
		  					</select>
		  					<!-- <input type="text" name="kecamatan" id="kecamatan" hidden="hidden" class="form-control same-ktp" required="required"> -->
		  					<input type="text" name="kecamatan" id="kecamatan" hidden="hidden" class="form-control same-ktp">
		  				</div>
		  			</div>
		  			<div class="form-group row">
		  				<!-- <label for="inputEmail" class="col-sm-4 col-form-label label-form">KELURAHAN/DESA<span style="color:red;"> *</span></label> -->
		  				<label for="inputEmail" class="col-sm-4 col-form-label label-form">Kelurahan/Desa</label>
		  					<div class="col-sm-8 form-field no-padding">
		  					<!-- <select onchange="namakel(this.id)" class="form-control same-ktp" name="kelselect" id="kelselect" required="required"> -->
		  						<select onchange="namakel(this.id)" class="form-control same-ktp" name="kelselect" id="kelselect">
		  							<option value="">Pilih Kecamatan terlebih dahulu</option>
		  						</select>
		  						<!-- <input type="text" name="kelurahan" id="kelurahan" hidden="hidden" class="form-control same-ktp" required="required"> -->
		  				            <input type="text" name="kelurahan" id="kelurahan" hidden="hidden" class="form-control same-ktp" >
		  					</div>
		  				</div>
		  				<div class="form-group row">
		  					<label for="inputEmail" class="col-sm-4 col-form-label label-form">Kode Pos</label>
		  					<div class="col-sm-8 form-field no-padding">
		  						<input type="text" name="kodepos" id="kodepos" class="form-control kodepos same-ktp">
		  					</div>
		  				</div>
		  					<!-- <div class="form-group row">
		  						<label for="inputNama" class="col-sm-4 col-form-label label-form">DUSUN<span style="color:red;"> *</span></label>
		  						<div class="col-sm-8 form-field no-padding">
		  							<input type="text" name="dusun" class="form-control"required="required" >
		  						</div>
		  					</div> -->
		  				<div class="form-group row">
		  					<!-- <label for="inputHp" class="col-sm-4 col-form-label label-form">ALAMAT<span style="color:red;"> *</span></label> -->
		  					<label for="inputHp" class="col-sm-4 col-form-label label-form">Alamat</label>
		  					<div class="col-sm-8 form-field no-padding">
		  						<!-- <input type="text" name="alamat" id="alamat" class="form-control same-ktp" required="required"> -->
		  						<input type="text" name="alamat" id="alamat" class="form-control same-ktp" >
		  					</div>
		  				</div>
		  				<div class="form-group row">
		  					<!-- <label for="inputNama" class="col-sm-4 col-form-label label-form">RT/RW<span style="color:red;"> *</span></label> -->
		  					<label for="inputNama" class="col-sm-4 col-form-label label-form">RT/RW</label>
		  					<div class="col-sm-8 form-field no-padding">
		  						<div class="row">
		  							<!-- 	<div class="col-sm-5"><input type="text" name="rt" id="rt" class="form-control same-ktp" required="required"></div> -->
		  							<div class="col-sm-5"><input type="text" name="rt" id="rt" class="form-control same-ktp" ></div>
		  							<div class="col-sm-1">/</div>
		  								<!-- <div class="col-sm-5"><input type="text" name="rw" id="rw" class="form-control same-ktp" required="required"></div> -->
		  							<div class="col-sm-5"><input type="text" name="rw" id="rw" class="form-control same-ktp" ></div>
                                </div>
                            </div>
		  				</div>
                        <div class="data-pribadi mt-2 mb-0">
		  					<input type="checkbox" name="alamat_beda_ktp" class="alamat_beda_ktp">
		  					<span class="data-pribadi">Alamat Tempat Tinggal (Beda KTP) </span>
                        </div>
						<div id="beda_ktp_check">
							<div class="form-group row">
							<!-- <label for="inputKartu" class="col-sm-4 col-form-label label-form">PROVINSI<span style="color:red;"> *</span></label> -->
							    <label for="inputKartu" class="col-sm-4 col-form-label label-form">Provinsi</label>
								<div class="col-sm-8 form-field ">
                                <input type="text" name="provinsi" id="provinsi" hidden="hidden">
									<select onchange="namaprov(this.value, this.id)" class="form-control provinsi diff-ktp" name="provinsiselect_diff" id="provinsiselect_diff">
                                        <option id="defaultprov" value="">Pilih Provinsi</option>
                                        @if (!empty($provinsi))
                                            @foreach ($provinsi as $value)
                                                <option value="{{ $value['id'] }}">{{ $value['provinceName'] }}</option>
                                            @endforeach
                                        @endif
                                  	</select>
									<input type="text" name="provinsi_diff" id="provinsi_diff" hidden="hidden" class="form-control diff-ktp">
								</div>
							</div>
							<div class="form-group row">
								<!-- <label for="inputKTP" class="col-sm-4 col-form-label label-form">KOTA/KABUPATEN<span style="color:red;"> *</span></label> -->
								<label for="inputKTP" class="col-sm-4 col-form-label label-form">Kota/Kabupaten</label>
								<div class="col-sm-8 form-field ">
									<select onchange="namakotkab(this.value,this.id)" class="form-control diff-ktp" name="kotkabselect_diff" id="kotkabselect_diff">
										<option value="">Pilih Provinsi terlebih dahulu</option>
									</select>
									<input type="text" name="kota_kab_diff" id="kota_kab_diff" hidden="hidden" class="form-control diff-ktp">
								</div>
							</div>
							<div class="form-group row">
								<!-- <label for="inputEmail" class="col-sm-4 col-form-label label-form">KECAMATAN<span style="color:red;"> *</span></label> -->
								<label for="inputEmail" class="col-sm-4 col-form-label label-form">Kecamatan</label>
								<div class="col-sm-8 form-field  ">
									<select onchange="namakec(this.value,this.id)" class="form-control diff-ktp" name="kecamatanselect_diff" id="kecamatanselect_diff">
										<option value="">Pilih Kota/Kabupaten terlebih dahulu</option>
									</select>
									<input type="text" name="kecamatan_diff" id="kecamatan_diff" hidden="hidden" class="form-control diff-ktp">
								</div>
							</div>
							<div class="form-group row">
								<!-- <label for="inputEmail" class="col-sm-4 col-form-label label-form">KELURAHAN/DESA<span style="color:red;"> *</span></label> -->
								<label for="inputEmail" class="col-sm-4 col-form-label label-form">Kelurahan/Desa</label>
								<div class="col-sm-8 form-field  ">
									<select onchange="namakel(this.id)" class="form-control diff-ktp" name="kelurahanselect_diff" id="kelurahanselect_diff">
										<option value="">Pilih Kecamatan terlebih dahulu</option>
									</select>
									<input type="text" name="kelurahan_diff" id="kelurahan_diff" hidden="hidden" class="form-control diff-ktp">
								</div>
							</div>
							<div class="form-group row">
								<label for="inputEmail" class="col-sm-4 col-form-label label-form">Kode Pos</label>
								<div class="col-sm-8 form-field  ">
									<input type="text" name="kodepos_diff" id="kodepos_diff" class="form-control kodepos_diff diff-ktp">
								</div>
							</div>
								<!-- <div class="form-group row">
									<label for="inputNama" class="col-sm-4 col-form-label label-form">DUSUN</label>
									<div class="col-sm-8 form-field  diff-ktp">
										<input type="text" name="dusun_diff" class="form-control" >
									</div>
								</div> -->
							<div class="form-group row">
									<!-- <label for="inputHp" class="col-sm-4 col-form-label label-form">ALAMAT<span style="color:red;"> *</span></label> -->
								<label for="inputHp" class="col-sm-4 col-form-label label-form">Alamat</label>
								<div class="col-sm-8 form-field  ">
									<input type="text" name="alamat_diff" id="alamat_diff" class="form-control diff-ktp">
								</div>
							</div>
							<div class="form-group row">
								<!-- <label for="inputNama" class="col-sm-4 col-form-label label-form">RT/RW<span style="color:red;"> *</span></label> -->
								<label for="inputNama" class="col-sm-4 col-form-label label-form">RT/RW</label>
								<div class="col-sm-8 form-field  ">
									<div class="row">
										<div class="col-sm-5"><input type="text" name="rt_diff" id="rt_diff" class="form-control diff-ktp"></div>
										<div class="col-sm-1">/</div>
										<div class="col-sm-5"><input type="text" name="rw_diff" id="rw_diff" class="form-control diff-ktp"></div>
									</div>
                                </div>
							</div>
                        </div>
		  			</div>
		  		</div>
		  	</div>
		  	<div class="row mt-4">
		  		<div class="col-lg-12 text-center">
					<a href="adm-pendaftaran/pendaftaran/list_pendaftaran_pd" class="btn btn-kembali">Kembali</a>
		  			<input type="hidden" name="tambah" value="tambah">
		  			<button type="submit" name="SIMPAN" class="btn btn-simpan-ijo-lg ml-2 mr-2">Simpan</button>
					<a href="#" onclick="cetakform('formpendaftaranpasien')" class="btn btn-cetak-ungu-lg text-center">
						<img class="ukuran-icon-faskes-setting" src="/icons/unduh-excel-icon.svg">
						Cetak Form
					</a> 
		  		</div>
		  	</div>
		</form>
	</div>
</div>
</div>
</div>

		  <!-- Modal -->
		  <div class="modal fade bd-ambilantrian" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		  	<div class="modal-dialog modal-sm" role="document">
		  		<div class="modal-content">
		  			<div class="modal-body">
		  				<!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true"><i class="fa fa-times"></i></span>
				</button>  -->
		  				<div class="pendaftaran-pasien text-center">
		  					<i class="fa fa-check-circle text-success extra-big-icon"></i>
		  					<div class="content-pendaftaran-pasien">
		  						<h4>Berhasil</h4>
		  						<div class="modal-note">Pendaftaran pasien berhasil ditambahkan</div>
		  						<a href="adm-pendaftaran/pendaftaran/list_pendaftaran_pd" class="btn btn-ijo">KEMBALI</a>
		  					</div>

		  				</div>
		  			</div>
		  		</div>
		  	</div>
		  </div>

		  <script src="{{ asset('bootstrap/js/jquery-3.3.1.min.js')}}"></script>
		  <script src="{{ asset('bootstrap/js/popper.min.js')}}"></script>
		  <script src="{{ asset('bootstrap/js/bootstrap.min.js')}}"></script>
		  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
		  <script>
		  	$('#provinsiselect,#provinsiselect_diff').select2({ width: '100%' });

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

		  	$(document).ready(function() {
				$("#id_rkm").hide();
				$("#no_rkm").empty();
				$('#no_rkm').attr("required", false);
		  		$("#nama_asuransi").hide();
		  		$('#noasuransi').attr("disabled", true);
		  		$('#nomor_asuransi').hide();
		  		$(".diff-ktp").attr("disabled", true);
		  		$('#nomor_asuransi').hide();
		  		$('#nomor_asuransi').val('');
				$("#beda_ktp_check").hide();
				$(".alamat_beda_ktp").click(function() {
					if ($(this).is(":checked")) {
						$("#kodepos_diff").val("");
			              $("#alamat_diff").val("");
			              $("#rt_diff").val("");
			              $("#rw_diff").val("");
						$("#beda_ktp_check").show();
						$(".diff-ktp").attr("disabled", false);
		  				
		  			} else {
						$("#beda_ktp_check").hide();
		  				$("#provinsiselect_diff #defaultprovdiff").remove();
		  				$("<option>", {
		  					value: '',
		  					selected: true,
		  					id: 'defaultprovdiff'
		  				}).prependTo("#provinsiselect_diff");
		  				$(".diff-ktp").prop('selectedIndex', 0);
		  				$(".same-ktp").attr("disabled", false);
		  				$("#kodepos_diff").val("");
			              $("#alamat_diff").val("");
			              $("#rt_diff").val("");
			              $("#rw_diff").val("");
					  	
		  			}
		  		});

		  		$("#email").keyup(function() {
		  			var email = $("#email").val();
		  			var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
		  			if (email.match(re)) {
		  				
		  			} else {
		  				$("#email").attr('class', 'form-control');
		  				
		  			}
		  		});

			
		  	});

			function cekpasien(pasien){
				if(pasien == "Baru"){
					$("#id_rkm").hide();
					$("#no_rkm").empty();
					$('#no_rkm').attr("required", false);
				} else if(pasien == "Lama"){
					$("#id_rkm").show();
					$("#no_rkm").empty();
					$('#no_rkm').attr("required", true);
				} else{
					$("#id_rkm").hide();
					$("#no_rkm").empty();
					$('#no_rkm').attr("required", false);
				} 
				
			}

		  	function cekasuransi(jenis) {
		  		// var name_asuransi=$('#asuransi_select').val();

		  		if (jenis == 'LainLain') {
		  			$("#nama_asuransi").show();
		  			$("#id_asuransi").empty();
					$('#id_asuransi').attr("required", true);
		  			
		  			$('#asuransi').val('LainLain');
		  			getasuransi(jenis)
		  			
		  		} else if (jenis == 'Umum') {
					$('#id_asuransi').attr("required", false);
		  			$("#nama_asuransi").hide();
		  			// $('#asuransi').val(jenis);
		  			$("#id_asuransi").empty();
		  			$('#noasuransi').attr("disabled", true);
		  			$('#nomor_asuransi').hide();
		  			$('#nomor_asuransi').val('');
		  			$("#id_asuransi").empty();
		  			$('#asuransi').val('Umum');
		  			getasuransi(jenis);
		  		} else if (jenis == 'BPJS') {
		  			$("#nama_asuransi").show();
		  			$("#id_asuransi").empty();
		  			// $('#nomor_asuransi').show();
		  			// $('#noasuransi').attr("disabled", false);

		  			$('#asuransi').val('BPJS');
		  			getasuransi(jenis);
		  			
		  		} else {
		  			$("#nama_asuransi").hide();
		  			$("#id_asuransi").empty();
					$('#id_asuransi').attr("required", true);
		  			$('#nomor_asuransi').hide();
		  			$('#noasuransi').attr("disabled", false);
		  			$('#noasuransi').val('');
		  			$('#asuransi').val('');


		  		}

		  	}

		  	function getasuransi(type) {
		  		// var result = JSON.parse(data);
		  		new Promise((resolve, reject) => {
		  			url = "adm-pendaftaran/pendaftaran/getasuransi/" + type;
		  			$.get(url, function(data, status) {
		  				// console.log(data);
		  				if (data !== '') {
		  					var result = JSON.parse(data);
							// console.log(result);
		  					// resolve(data);
		  					if(type=='Umum'){
		  						var hasil = JSON.parse(result);
			  					// console.log(hasil);
			  					$.each(hasil, function(i, p) {
									// console.log(p.status);
			  						if (p.status != 'Deleted') {
										// console.log("tes");
			  							$("#id_asuransi").append('<option data-inputNumber="' + p.inputNumber + '" data-showNumber="' + p.showNumber + '" value="'+p.id+'" selected="selected">' + p.insuranceName + '</option>');
			  						}
			  					});
		  					}else{
			  					$("#id_asuransi").append('<option data-showNumber="" data-inputNumber="" value="" >Pilih Nama Penjamin</option>');
			  					var hasil = JSON.parse(result);
			  					// console.log(hasil);
			  					$.each(hasil, function(i, p) {
									// console.log(p.status);
			  						if (p.status != 'Deleted') {
			  							$("#id_asuransi").append('<option data-inputNumber="' + p.inputNumber + '" data-showNumber="' + p.showNumber + '" value="'+p.id+'">' + p.insuranceName + '</option>');
			  						}
			  					});
		  					}



		  				} else {
		  					reject('null');

		  					$("#id_asuransi").append('<option data-inputNumber="Tidak" data-showNumber="Tidak" value="" >Data Asuransi Belum Tersedia</option>');

		  				}

		  			})

		  		});
		  	}

		  	function namaasuransi() {
		  		$('#asuransi').val($("#id_asuransi option:selected").text());

		  		$(this).find(':selected').data('id')
		  		var inputNumber = $("#id_asuransi").find(':selected').attr('data-inputNumber');
		  		var showNumber = $("#id_asuransi").find(':selected').attr('data-showNumber');
		  		// console.log(inputNumber + showNumber);
		  		if (showNumber == 'Ya') {
		  			$('#nomor_asuransi').show();
		  			$('#noasuransi').val('');
		  			$('#noasuransi').attr("disabled", false);
		  		} else {
		  			$('#nomor_asuransi').hide();
		  			$('#noasuransi').val('');
		  			$('#noasuransi').attr("disabled", true);
		  		}

		  		if (inputNumber == 'Ya') {
		  			$('#bintang_asuransi').show();
		  			$('#noasuransi').attr("required", true);
		  		} else {
		  			$('#bintang_asuransi').hide();
		  			$('#noasuransi').attr("required", false);
		  		}

		  	}

        
            

            // Fungsi untuk mengambil kota/kabupaten berdasarkan ID provinsi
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

            // Fungsi untuk mendapatkan nama kota/kabupaten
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

            // Fungsi untuk mendapatkan nama kecamatan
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

            // Fungsi untuk mendapatkan nama kelurahan
            function namakel(idform) {
                const namakel = $("#" + idform + " option:selected").text();
                if (idform === 'kelselect') {
                    $("#kelurahan").val(namakel);
                    $("#kelurahan_diff").val(namakel);
                } else {
                    $("#kelurahan_diff").val(namakel);
                }
            }
        
        


		  	function checkPost(action) {
		  		// console.log(action)
		  		var allData = $('#create-pasien').serializeArray();
		  		$('.message').html('<div class="alert alert-info">Please wait...</div>').show();
		  		$('.btn-submit').attr("disabled", true);
				// console.log("test");
		  		$.post(action, allData, function(data, status) {
		  			var result = JSON.parse(data);
					// console.log(result);
		  			if (result.message == '1') {
		  				// namapoli = $('#namapoli').val();
		  				$('.bd-ambilantrian').modal('show');

		  				// $('.modal-title').html('No antrian anda di antrian '+namapoli);
		  				// $('.no-urut').html(''+result.no_urut);

		  				$('.message').html('').hide();
		  			} else {
		  				$('.message').html(result.message).show();
		  			}
		  			$('.btn-submit').attr("disabled", false);

		  		});
               
		  		return false;
		  	}
		  </script>

		<style type="text/css">
		  	@font-face {
		  		font-family: 'source-sans-pro_regular';
		  		src: url('assets/SourceSansPro-Regular.otf');
		  	}

		  	#select2-provinsiselect-container,
		  	#select2-kotkabselect-container,
		  	.select2-results__option,
		  	#select2-kecselect-container,
		  	#select2-kelselect-container,
		  	#select2-provinsiselect_diff-container,
		  	#select2-kotkabselect_diff-container,
		  	#select2-kecamatanselect_diff-container,
		  	#select2-kelurahanselect_diff-container {
		  		font-size: 13px;
		  		font-family: 'source-sans-pro_regular';
		  	}
		  </style>

		  
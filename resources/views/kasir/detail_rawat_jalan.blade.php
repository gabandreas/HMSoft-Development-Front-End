<x-kasir.template/>
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            @if (!empty($data['patient']))
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <h2 id="heading-dash">Detail Rawat Jalan</h2>
                    </div>
                </div>
                <div class="clearfix-45"></div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <label for="inputNama" class="col-sm-4 col-form-label label-form">Tanggal</label>
                            <div class="col-sm-8 form-field no-padding justify-content-end">
                                {{ \Carbon\Carbon::parse($data['rajal']['billDate'])->format('d-m-Y') }}
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputNama" class="col-sm-4 col-form-label label-form">Nama Pasien</label>
                            <div class="col-sm-8 form-field no-padding justify-content-end">
                                {{ $data['patient'][0]['patientName'] }}
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Penjamin</label>
                            <div class="col-sm-8 form-field no-padding justify-content-end">
                                {{ $data['patient'][0]['insurance'] }}
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputKTP" class="col-sm-4 col-form-label label-form">Alamat Pasien</label>
                            <div class="col-sm-8 form-field no-padding justify-content-end">
                                {{ $data['patient'][0]['address'] != '-' ? $data['patient'][0]['address'] : $data['patient'][0]['addressDiff'] }}
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <label for="inputEmail" class="col-sm-4 col-form-label label-form">No Handphone</label>
                            <div class="col-sm-8 form-field no-padding justify-content-end">
                                {{ $data['patient'][0]['phone'] }}
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputNama" class="col-sm-4 col-form-label label-form">Email</label>
                            <div class="col-sm-8 form-field no-padding justify-content-end">
                                {{ $data['patient'][0]['email'] }}
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">Kelurahan / Desa</label>
                            <div class="col-sm-8 form-field no-padding justify-content-end">
                                {{ $data['patient'][0]['village'] != '-' ? $data['patient'][0]['village'] : $data['patient'][0]['villageDiff'] }}
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
            @endif
        </div>

        <div class="col-lg-12 mt-3">
            <div class="group-49" style="padding: 20px 50px;">
                <p class="text-title-detpemabayaran text-center">Details Pemeriksaan Pasien</p>
                <form method="post" id="formpost" onsubmit="return checkPost(this.action)" action="{{ url('cashier/rawat_jalan/submit_bayar') }}">
                    @csrf
                    @if (!empty($data['rajal']))
                        @if ($data['rajal']['status'] != 'Lunas')
							<p class="text-totbayar-belum-lunas text-center" style="margin-bottom: 25px;">
								{{ str_replace('_', ' ', $data['rajal']['status']) }} Rp{{ number_format($data['rajal']['grandtotal'], 2, '.', ',') }}
							</p>
						@else
                            <p class="text-totbayar-lunas text-center" style="margin-bottom: 25px;">
								{{ str_replace('_', ' ', $data['rajal']['status']) }} Rp{{ number_format($data['rajal']['grandtotal'], 2, '.', ',') }}
							</p>	
                        @endif
							@if ($data['rajal']['status'] != 'Lunas')
								<div class="kotak-belum-lunas">
							@else
								<div class="kotak-lunas">
							@endif

							@php
							$detail = $data['rajal']['detail'];
						@endphp

						@foreach ($detail as $key => $value)
							@php
								$detail2 = $value['detail'];
							@endphp
							<div class="form-group row mb-4">
								<label for="inputKTP" class="col-lg-6 title-item-biaya" style="margin: 0px;">
									{{ str_replace('_', ' ', $value['type']) }}
								</label>
								<div class="col-lg-6 form-field justify-content-end" style="margin: 0px;">
									@if ($data['rajal']['status'] != 'Lunas' && str_replace('_', ' ', $value['type']) == 'Obat')
										<div class='col-lg-6 form-field justify-content-end' style='margin: 0px;'>
											<button type='button'  id='btn-edit' class='btn btn-warning text-dark' data-toggle='modal' data-target='.TL-obat-modal'>Edit</button>
										</div>
									@else
										<div class='col-lg-6 form-field justify-content-end' style='margin: 0px;'></div>
									@endif
								</div>
							</div>

							@foreach ($detail2 as $key2 => $value2)
								<div class="form-group row">
									<label for="inputKTP" class="col-lg-4 mt-1 item-biaya">
										{{ $value2['billName'] }}
									</label>
									<label for="inputKTP" class="col-lg-4 mt-1">
										{{ $value2['qty'] }} x {{ number_format($value2['price'], 2, '.', ',') }}
									</label>
									<div class="col-lg-4 text-right">
										{{ number_format($value2['total'], 2, '.', ',') }}
									</div>
								</div>
							@endforeach

							@if ($value['detail'][0]['potongan'] != 0)
								<div class="form-group row">
									<label for="inputKTP" class="col-lg-6 mt-1">{{ $value['detail']['0']['keterangan'] }}</label>
									@if ($data['rajal']['status'] != 'Lunas')
										<div class="col text-right mt-1">
											- {{ number_format($value['potongan'], 2, '.', ',') }}
										</div>
									@else
										<div class="col-lg-6 text-right mt-1">
											- {{ number_format($value['potongan'], 2, '.', ',') }}
										</div>
									@endif
								</div>
							@endif
							<hr style="border-top: 1px solid #ddd; margin: 20px 0;">
						@endforeach
					</div>
					<hr>
						@if ($data['rajal']['status'] != 'Lunas')
							<div class="form-group row">
								<div class="col-lg-5 form-field ">
									Catatan
								</div>
								<div class="col-lg-7 form-field ">
									<textarea style="resize: none;" name="note" id="note" class="form-control"></textarea>
								</div>
							</div>
						@endif
						@if ($data['rajal']['status'] != 'Lunas')
							<div class="form-group row">
								<div class="col-lg-5 form-field ">
									Metode Pembayaran
								</div>
								<div class="col-lg-7 form-field ">
									<select class="form-control" onchange="selectPaymentMethodType(this.value)" required>
										<option value="" disabled selected>Pilih Metode Pembayaran</option>
										<option value="Debit">Kartu Debit/Kredit</option>
										<option value="Tunai">Tunai</option>
										<option value="Transfer_Bank">Transfer Bank</option>
									</select>
								</div>
							</div>
							<div class="form-group row">
								<div class="col-lg-5 form-field ">
									Nama Bank
								</div>
								<div class="col-lg-7 form-field ">
									<select class="form-control" id="list_bank" name="paymentMethodId" required>
										<option value="">Pilih Bank</option>
									</select>
								</div>
							</div>

							<div class="form-group row">
								<div class="col-lg-5 form-field ">
									Masukan pembayaran
								</div>
								<div class="col-lg-7 form-field ">
									<input required="required" type="text" name="bayar" class="form-control" id="bayar">
								</div>
							</div>

							<div class="form-group row">
								<div class="col-lg-5 form-field ">
								</div>
								<div class="col-lg-7 form-field ">
									<div id="notif_kembalian"></div>
									<input type="hidden" name="kembalian" id="kembalian">
									<input type="hidden" name="grandtotal" id="grandtotal" value={{$data['rajal']['grandtotal']}}>
									<input type="hidden" name="id" id="billId" value={{$data['rajal']['billId']}}>
								</div>
							</div>

							<div class="row mt-4">
								<div class="col-lg-12 form-field justify-content-end">
									@if ($data['rajal']['status'] != 'Lunas')
										<a class="btn btn-batal" style="text-decoration: none;" href="/kasir/daftar_pembayaran">Kembali</a>
										<button type="submit" id="btn-bayar" class="btn btn-ijo ml-3">Bayar</button>
									@endif
								</div>
							</div>
						@endif	
							<div class="form-group row">
								<div class="col-lg-10 offset-lg-1 text-center">
									<div class="message" style="display: none"> </div>
								</div>
							</div>
					@else
						<div class="text-center">Tidak ada data tersedia</div>
					@endif
			</form>
				@if ($data['rajal']['status'] == 'Lunas')
					<div class="form-group row">
						<div class="col-lg-12 form-field justify-content-center">
							<h3 class="text-lunas">Pembayaran Anda {{$data['rajal']['status']}}</h3>
						</div>				
					</div>
					<div class="row mt-3 mb-3">
						<div class="col-lg-12 text-center">
							<button type="button" class="btn btn-cetak" href="javascript:void(0);" onclick="ShowForm('Cetak','/rawat_jalan/show_cetak/{{$bill_id}}')">
								<img class="export-icon" src="/icons/print-icon.svg"> 
								Cetak
							</button>	
						</div>						
					</div>			
				@endif
			</div>
			 @if ($data['rajal']['status'] == 'Lunas')
				<div class="row mt-3 mb-3">
					<div class="col-lg-12 text-center">
						<a class="btn btn-batal-lunas" style="text-decoration: none;" href="('cashier/riwayat_pembayaran')">Kembali</a>	
					</div>						
				</div>
			@endif
		</div>
	</div>
</div>
					
			
<div class="modal fade TL-obat-modal" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<form method="post" action="('cashier/rawat_jalan/simpan_edit_obat')">
			<div class="modal-content">
				<div class="modal-header justify-content-center">
						<h4 class="modal-title mt-4 pb-0">Tebus Luar</h4>
						<input type="hidden" name="bill_id" value={{$bill_id}}>
				</div>
				<div class="modal-body">
					<div class="col-lg-12 my-3">
						<div class="table-responsive">
							<table class="table table-hover tabel-jadwal-kontrol" id="show_resep">
								<thead class="thead-tosca text-center">
									<tr>
										<th class="align-middle" scope="col">Tebus Luar</th>
										<th class="align-middle" scope="col">Racikan</th>
										<th class="align-middle" scope="col">Nama Obat</th>
										<th class="align-middle" scope="col">Qty</th>
										<th class="align-middle" scope="col">Satuan</th>
										<th class="align-middle" scope="col">Signa</th>
										<th class="align-middle" scope="col">Aturan Pakai</th>
									</tr>
								</thead>
								<tbody class="text-center">
									@if(!empty($detail2))
										@foreach ($detail2 as $key => $value)  
											@if($value['tebus_luar'] == "true")
												$checked = "checked";
												<script>$('#tebusLuar_num_resep').val('1')</script>
											@else
												$checked = "";
												<script>$('#tebusLuar_num_resep').val('0')</script>
											@endif
													<tr>
														<td class="text-center">
															<input type="checkbox" id="tebusLuarCheck_$num_resep" $checked;?>>
															<script>
																$("#tebusLuarCheck_$num_resep").change( function() {
																	if($("#tebusLuarCheck_$num_resep;?>").is(':checked')) {
																		$('#tebusLuar_$num_resep;?>').val("1");
																	}else{
																		$('#tebusLuar_$num_resep;?>').val("0");
																	}
																});
															</script>
															<input type="hidden" name="tebusLuar[]" id="tebusLuar_$num_resep;?>" value="0">
															<script>
																if($("#tebusLuarCheck_$num_resep;?>").is(':checked')) {
																	$('#tebusLuar_$num_resep;?>').val("1");
																}else{
																	$('#tebusLuar_$num_resep;?>').val("0");
																}

															</script>
															<input type="hidden" name="billDetailId[]" id="billDetailId_$num_resep;?>" value="$value['billDetailId'];?>">
															<script>console.log($("#tebusLuar_$num_resep;?>").val());</script>
															<script>console.log($("#billDetailId_$num_resep;?>").val());</script>
														</td>
														<td>$value['mixture']</td>
														<td>$value['billName']</td>
														<td>$value['qty']</td>
														<td>$value['dimension_name']</td>
														<td>$value['signa']</td>
														<td>$value['howtouse']</td>
													</tr>
										@endforeach			
									@else 
								
										<tr class="text-center"><td>Tidak ada obat yang ditebus.</td></tr>
								
									@endif 
								</tbody>
							</table>
						</div>
					</div>
				</div>
				<div class="modal-footer" id="footer_obat">
					<div class="row">
						<div class="col-lg-12 text-center">
							<button type="button" id="btn-cancel" onclick="close_modal()" class="btn btn-batal mr-3" data-dismiss="modal" aria-label="myLargeModalLabel">Kembali</button>
							<button type="submit" id="btn-submit" class="btn btn-ijo" >Simpan</button>
						</div>
					</div>
				</div>
			</div>
		</form>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function() {
		 
		// if(!empty($rajal)){
		// 	if($rajal->statusAntrian !== "Selesai"){
		// 		echo "$('#btn-bayar').attr('disabled', true)";
		// 	}else{	
		// 		echo "$('#btn-bayar').attr('disabled', false)";
		// 	}	
		// }
		

		$("#bayar").keyup(function() {
			if (this.value == '') {
				$("#notif_kembalian").html('<b>Masukan pembayaran</b>');
			} else {
				grandtotal = $("#grandtotal").val();
				jumlah = parseFloat(this.value) - parseFloat(grandtotal);

				$("#kembalian").val(jumlah);
				if (jumlah >= 0) {
					if("$rajal->statusAntrian?>" !== "Selesai"){
						$("#notif_kembalian").html('<b>Dokter belum selesai pemeriksaan</b>');
						$('#btn-bayar').attr('disabled', true);
					}else{
						$("#notif_kembalian").html('<b>Kembalian anda: ' + jumlah + '</b>');
						$("#btn-bayar").attr('disabled', false);
					}
				} else {
					$("#notif_kembalian").html('<b>Uang anda kurang</b>');
					$("#btn-bayar").attr('disabled', true);
				}

			}
		});
	});

	
</script>


<script type="text/javascript">
	function show_print(bill_id) {
		url = " echo base_url() ?>cashier/rawat_jalan/print_struk/" + bill_id;
		newwindow = window.open(url, 'printing', 'height=auto,width=auto');
		if (window.focus) {
			newwindow.focus()
		}
		return false;
	}

	function close_modal() {
		$('.TL-obat-modal').modal('hide');
	}

	function selectPaymentMethodType(val) {
		let formData = new FormData();
		let listBank = document.getElementById('list_bank');
		listBank.options.length = 0;
		formData.append('paymentMethodType', val);
		// var formData = {
		// 	paymentMethodType: val
		// };
		$.ajax({
			type: "POST",
			data: formData,
			url: " echo base_url() ?>/cashier/method_bayar/getmethodbayar",
			contentType: false,
			processData: false,
			success: function(res) {
				let result = JSON.parse(res).result;
				// console.log('result : ', result);
				result.forEach(element => {
					if (element.isDeleted === 'Aktif') {
						let option = document.createElement('option');
						option.value = element.id;
						option.text = element.paymentMethodName;
						listBank.add(option, null);
					}
				});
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

	function checkPost(action) {
	
		var allData = $('#formpost').serializeArray();
		$('.message').html('<div class="alert alert-info">Please wait...</div>').show();
		$('.btn-kirim').attr("disabled", true);

		$.post(action, allData, function(data, status) {
			var result = JSON.parse(data);
			if (result.message == '1') {
				$('.bd-ambilantrian').modal('show');
				$('#modal_note').html('Pembayaran berhasil');
				$('#link_btn').html('<a href=" echo base_url(); ?>cashier/rawat_jalan/detail_rawat_jalan/ $bill_id ?>" class="btn btn-default">KEMBALI</a>');
				$('.message').html('').hide();
			} else {
				$('.message').html(result.message).show();
			}
			$('.btn-kirim').attr("disabled", false);

		});
		return false;
	}



	function del_cek(id){
		if ($("#billDetailId_del"+id).is(":checked")) {
        $("#billId_del"+id).attr('checked',true);
      }else{
      	 $("#billId_del"+id).attr('checked',false);
      }
	}

	 function delete_detail_bill() {
        // $("#pesan_simpan_resep").show();
        var billId_del = $("input[name='billId_del[]']:checked").map(function(){return $(this).val();}).get();
        var billDetailId_del = $("input[name='billDetailId_del[]']:checked").map(function(){return $(this).val();}).get();
        //  var billId_del = document.querySelector('.billId_del:checked').value;
        // var billDetailId_del = document.querySelector('.billDetailId_del:checked').value;
        var note = $('#note').val();
 		// console.log(billDetailId_del);
                conf = confirm('Apa anda yakin?');
                if (conf) {
                    url = " echo base_url() ?>cashier/hapus_komponen/delete_komponen_tarif/";
                    $.post(url, {
                        'billId': billId_del,
                        'billDetailId': billDetailId_del,
                        'note': note
                    }, function(data, status) {
                        var result = JSON.parse(data);
                        if (result.message == '1') {
                            // alert('Data berhasil dihapus');
                            // swal({
                            //     title: "SUCCESS",
                            //     html: "<b> Data berhasil dihapus! </b>",
                            //     type: "success"
                            // }).then(function() {
                            //     location.reload();
                            // });

                            // $('.modal_alert').modal('show');
                            // $('.modal-note').html('Data berhasil dihapus!');
                              alert('Data berhasil dihapus');
                            location.reload()
                        } else {
                            alert('' + result.message);
                        }

                    });
                }
                return false;
            
    		}

			

			
</script>
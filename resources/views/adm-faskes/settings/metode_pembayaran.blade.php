<x-template-adm-faskes></x-template-adm-faskes>
<div class="container">
	<div class="row">
		<div class="col-lg-12 text-center">
			<h2 id="heading-dash" style="margin-top: -20px;">Pembayaran</h2>
		</div>
	</div>
	<div class="clearfix-45"></div> 
	<div class="row justify-content-center mb-4">
		<a href="adm-faskes/metode_pembayaran/index" class="col-sm-8 col-md-4 btn btn-ijo-payment1 mb-2">
			<img class="ukuran-icon-inventory" src="icons/wallet-icon.svg">
			Metode Pembayaran
		</a>
		<a href="adm-faskes/metode_pembayaran/bank" class="col-sm-8 col-md-4 btn btn-ungu-payment2 ml-4 mr-4 mb-2">
			<img class="ukuran-icon-inventory" src="icons/coin-icon.svg">
			Bank
		</a>
	</div>

		<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" style="padding: 0px">
			<div class="table-responsive">
				<table class="table HMS-table-style table-striped text-center" id="datatable" style="width: 100%;">
					<thead class="thead-tosca">
						<tr>
							<!-- <th scope="col">NO</th> -->
							<th scope="col">Metode Pembayaran</th>
							<th scope="col">Nama Bank/E-Wallet</th>
							<!-- <th scope="col">STATUS</th> -->
							<th scope="col">Aksi</th>
						</tr>
					</thead>
                    <tbody class="text-center">
					@if (!empty($object))
						@foreach ($object as $row)
							<tr>
								<td style="white-space: nowrap;">{{ $row['paymentMethodType'] }}</td>
								<td style="white-space: nowrap;">{{ !empty($row['paymentMethodName']) ? implode(', ', $row['paymentMethodName']) : '-' }}</td>
								<td style="white-space: nowrap;">
									@if ($row['paymentMethodType'] === 'Tunai')
										<a href="#" onclick="editmetode('{{ $row['paymentMethodType'] }}')" title="Edit">
											<img src="{{ asset('icons/edit-icon.svg') }}" class="ukuran-icon-faskes-setting" alt="Edit Icon">
										</a>&nbsp;&nbsp;&nbsp;&nbsp;
										<a href="javascript:delete_metode('{{ $row['paymentMethodType'] }}', '{{ $row['isDeleted'] ?? 'Aktif' }}')" title="Delete">
											<img src="{{ asset('icons/trash-icon.svg') }}" class="ukuran-icon-faskes-setting" alt="Trash Icon">
										</a>
									@elseif ($row['paymentMethodType'] === 'Transfer_Bank')
										<a href="#" onclick="editmetode('{{ $row['paymentMethodType'] }}')" title="Edit">
											<img src="{{ asset('icons/edit-icon.svg') }}" class="ukuran-icon-faskes-setting" alt="Edit Icon">
										</a>&nbsp;&nbsp;&nbsp;&nbsp;
										<a href="javascript:delete_metode('{{ $row['paymentMethodType'] }}', '{{ $row['isDeleted'] ?? 'Aktif' }}')" title="Delete">
											<img src="{{ asset('icons/trash-icon.svg') }}" class="ukuran-icon-faskes-setting" alt="Trash Icon">
										</a>
									@elseif ($row['paymentMethodType'] === 'Debit')
										<a href="#" onclick="editmetode('{{ $row['paymentMethodType'] }}')" title="Edit">
											<img src="{{ asset('icons/edit-icon.svg') }}" class="ukuran-icon-faskes-setting" alt="Edit Icon">
										</a>&nbsp;&nbsp;&nbsp;&nbsp;
										<a href="javascript:delete_metode('{{ $row['paymentMethodType'] }}', '{{ $row['isDeleted'] ?? 'Aktif' }}')" title="Delete">
											<img src="{{ asset('icons/trash-icon.svg') }}" class="ukuran-icon-faskes-setting" alt="Trash Icon">
										</a>
									@else
										<span>-</span> <!-- Placeholder jika tidak ada metode pembayaran yang cocok -->
									@endif
								</td>
							</tr>
						@endforeach
					@endif   
				</tbody>
				</table>
			</div>
		</div>

	

<!-- modal  -->
<div class="modal fade mod-editmetbayar " data-backdrop="false" tabindex="-1" role="dialog"  aria-labelledby="myLargeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="width:90%; overflow-y: auto !important;">
		<div class="modal-content">
			<form method="post" id="form-edit" onsubmit="return checkPost(this.action,this.id)" action="('adm-faskes/metode_pembayaran/submit_edit_metode')">
				<div class="modal-body">
					<div class="row">
						<div class="col-4">
							<label>Nama Metode Pembayaran</label>
						</div>
						<div class="col-8">
							<input type="text" name="paymentMethodType" id="paymentMethodType" class="form-control" readonly="readonly">
						</div>
					</div>
					<h5 class="notification ml-2 mt-2">Nama Bank</h5>
					<div class="row listbank">

					</div>
				</div>
				<div class="row">
					<div class="col-md-12" style="padding-top: 20px;">
						<div class="message" style="display: none"> </div>
					</div>
				</div>
				<div class="modal-footer">
					<div class=" col-md-12 text-center">
						<a href="/payment_method" class="btn btn-default">Kembali</a>
						<input type="submit" class="btn btn-ungu btn-kirim" value="Simpan">
					</div>
				</div>
			</div>
		</form>
	</div>
</div>



<script type="text/javascript">
			

			function delete_metode(type,stat) {
				conf = confirm('Apakah ada akan memperbaharui data metode pembayaran ini?');
				if (conf) {
					$.post("adm-faskes/metode_pembayaran/delete_metode/", {
						'stat': stat, 'type':type
					}, function(data, status) {
						var result = JSON.parse(data);
						if (result.message == '1') {
							alert('Data berhasil diperbaharui');
							location.reload();
						} else {
							alert('Tidak berhasil memperbaharui data');
						}
					});

				}
			}

	function editmetode(type) {
		// console-log(type)
		$('.mod-editmetbayar').modal('show');
		$("#paymentMethodType").val(type);

		$(".listbank").html(''); // Kosongkan kontainer listbank

		// Pastikan `route` Laravel sudah benar sesuai dengan struktur URL pada aplikasi Anda
		const url ="/getlistbankmet{mettype}";

		
		$.ajax({
			url: url,
			type: 'GET',
			dataType: 'json', // Mengharapkan data dalam format JSON
			headers: {
				'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content') 
			},
			success: function(result) {
				// console.log(result);
				if(result.length != 0) { 
					$.each(result, function(i, val) {
						// Tentukan status checked/unchecked berdasarkan isDeleted
						let stat = (val.isDeleted === 'Non_Aktif') ? 'unchecked' : 'checked';

						// Tambahkan konten HTML dengan template literal
						$(".listbank").append(`
							<div class='col-sm-3 form-field'>
								<input type='checkbox' name='paymentMethodNamecek[]' 
									id='paymentMethodNamecek${val.id}' 
									value='${val.paymentMethodName}' 
									onclick='isUnchecked(${val.id})' ${val.stat || ''}>
								${val.paymentMethodName}
							</div>
							<div>
								<input type='hidden' name='id[]' id='id${val.id}' value='${val.id}' />
								<input type='hidden' name='paymentMethodName[]' id='paymentMethodName${val.id}' value='${val.paymentMethodName}' />
								<input type='hidden' name='note[]' id='note${val.id}' value='${val.note}' />
								<input type='hidden' name='paymentMethodType[]' id='paymentMethodType${val.id}' value='${val.paymentMethodType}' />
								<input type='hidden' name='isDeleted[]' id='isDeleted${val.id}' value='${val.isDeleted}' />
								<input type='hidden' name='bankMasterId[]' id='bankMasterId${val.bankMasterId}' value='${val.bankMasterId}' />
							</div>
						`);
					});
				} else {
					$(".listbank").append(`
						<div class="row">
							<div class="col-md-12 text-center form-field">Data Tidak Tersedia</div>
						</div>
					`);
				}
			},
			error: function(xhr, status, error) {
				// Tangani kesalahan di sini
				console.error('Error:', error);
				$(".listbank").append(`
					<div class="row">
						<div class="col-md-12 text-center form-field">Terjadi Kesalahan: ${error}</div>
					</div>
				`);
			}
		});
	}
		

	function isUnchecked(id) {
		// console.log(id);
		if ($("#paymentMethodNamecek" + id).prop('checked')) {
		
			$("#isDeleted" + id).val('Aktif');
	
		} else {
			// console.log('uncek');
			$("#isDeleted" + id).val('Non_Aktif');
			
		}
	}

	function checkPost(action,id) {
		var allData = $('#'+id).serializeArray();
		$('.message').html('<div class="alert alert-info">Please wait...</div>').show();
		$('.btn-kirim').attr("disabled", true);
		// console.log(action,id);
		// console.log(allData);
		$.post(action, allData, function(data, status) {
			var result = JSON.parse(data);
			if (result.message == '1') {
				/*$('.message').html('<div class="alert alert-success">Data berhasil disimpan</div>').show(); setTimeout(function(){ location.reload(); }, 3000);*/

				$('.message').html('<div class="alert alert-success">Data berhasil disimpan</div>');

			} else {
				$('.message').html(result.message).show();
			}
			// $('.btn-kirim').attr("disabled", false);  

		});
		return false;
	}
		</script>
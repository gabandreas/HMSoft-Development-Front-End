<x-farmasi.template />
<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center">
      <h2 id="heading-dash">History Cancel Obat</h2>
    </div>
  </div>
  <div class="clearfix-45"></div>
  <div class="row">
    <div class="col-lg-12">

      <!-- <form method="get" action="('farmasi/resep/rwyt_resep_farmasi_rawatjalan/');"> -->
      <form method="post" id="form-filter" onkeydown="return event.key != 'Enter';">
        <div class="form-group row justify-content-center">
          <div class="col-sm-3 col-md-3 col-lg-3 form-field">
            <input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari" />
          </div>
          <div class="col-sm-1 form-field">
            <input type="button" id="btn-filter" value="Cari" class="btn btn-ijo" />
          </div>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table HMS-table-style table-striped" id="datatable" style="width: 100%;">
          <thead class="thead-tosca text-center">
            <tr>
              <th class="align-middle" scope="col">No</th>
              <th class="align-middle" scope="col">Nomor Resep</th>
              <th class="align-middle" scope="col">Tanggal Cancel</th>
              <th class="align-middle" scope="col">Penanggung Jawab</th>
              <th class="align-middle" scope="col">Dari</th>
              <th class="align-middle" scope="col">Alasan</th>
              <th class="align-middle" scope="col">Aksi</th>
            </tr>
          </thead>
          <tbody class="text-center">
                        @if (!empty($object) && count($object) > 0)
                            @foreach ($object as $row)
                                <tr class="tr-pemeriksaan">
                                    <td scope="row">{{ $loop->iteration }}</td>
                                    <td style="white-space: nowrap;">{{ $row['recipeId'] }}</td>
                                    <td style="white-space: nowrap;">
                                        {{ \Carbon\Carbon::parse($row['cdate'])->format('d-m-Y') }}
                                    </td>
                                    <td style="white-space: nowrap;">{{ $row['cby'] }}</td>
                                    <td style="white-space: nowrap;">{{ $row['systemType'] }}</td>
                                    <td style="white-space: nowrap;">{{ $row['reason'] }}</td>
                                    <td style="white-space: nowrap;">
                                        <a href="#" onclick="detail_history('{{ $row['cancelId'] }}')" style="cursor: pointer;">
                                            <img src="{{ asset('icons/view-icon.svg') }}" title="Detail">
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="14" style="text-align: center;">No data available in table</td>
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
  <!--end row-->

</div>
<!--end rectangle-11-->
</div>
<!--end dashboard-background-dashboard-->

</div>
</div>

<div class="modal fade detail-history-cancel-modal" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<div style="padding-left: 15px;">
						<h4 class="modal-title" style="padding-bottom: 0px;">Detail</h4>
					</div>
				</div>
				<div class="modal-body">
					<div class="col-lg-12">
						<div class="table-responsive">
							<table class="table table-striped table-hover tabel-jadwal-kontrol" id="show_resep">
								<thead class="thead-tosca text-center">
									<tr>
										<th class="align-middle" scope="col">No</th>
										<th class="align-middle" scope="col">Nama Obat</th>
										<!-- <th scope="col">BATCH NUMBER</th> -->
										<th class="align-middle" scope="col">Expire Date</th>
										<th class="align-middle" scope="col">Satuan</th>
										<th class="align-middle" scope="col">Qty</th>
									</tr>
								</thead>
								<tbody class="text-center" id="modal-body-isi">
                                    
								</tbody>
							</table>
						</div>
					</div>
				</div>
				<div class="modal-footer" id="footer_obat">
					<div class="row">
						<div class="col-lg-12 text-center">
							<button type="button" id="btn-ijo" onclick="close_modal()" class="btn btn-batal" data-dismiss="modal" aria-label="myLargeModalLabel">Kembali</button>
						</div>
					</div>
				</div>
			</div>
	</div>
</div>


<script>
function close_modal() {
  $('.detail-history-cancel-modal').modal('hide');
}

function detail_history(cancelId) {
  $('.detail-history-cancel-modal').modal('show');
  url = "/farmasi/popup_detail_history/"+cancelId;
  $.get(url, function(data, status) {
    $('#modal-body-isi').html('' + data);
  });
}

</script>
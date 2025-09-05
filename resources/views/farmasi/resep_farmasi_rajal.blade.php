<x-farmasi.template />
<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center">
      <h2 id="heading-dash">Resep Selesai</h2>
    </div>
  </div>
  <div class="clearfix-45"></div>
  <div class="row">
    <div class="col-lg-12">
      <!-- <div class="text-center content-antrian-poli">
        <a href="farmasi/resep/rawat_jalan" class="btn btn-blue btn-nav">RESEP OBAT</a>
        <a href="farmasi/resep/rwyt_resep_farmasi_rawatinap" class="btn btn-default btn-nav btn-nav">RESEP OBAT RAWAT INAP</a>
      </div> -->


      <!-- <form method="get" action="('farmasi/resep/rwyt_resep_farmasi_rawatjalan/'); ?>"> -->
      <form method="post" id="form-filter" onkeydown="return event.key != 'Enter';">
        <div class="form-group row">
          <div class="col-sm-6 col-md-6 col-lg-3 form-field">
            <!-- <input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari" value="<?php if (!empty($_REQUEST['search'])) {
                                                                                                                          echo $_REQUEST['search'];
                                                                                                                        } ?>"/> -->
            <label style="color: transparent;">.</label>
            <input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari" />
          </div>

          <!--    <div class="col-lg-2"></div> -->
          <div class="col-sm-6 col-md-6 col-lg-2 form-field">
            <!--  <input type="date" name="start" id="start" class="form-control col-sm-12 col-md-12 col-lg-12" value="<?php if (!empty($_REQUEST['start'])) {
                                                                                                                          echo $_REQUEST['start'];
                                                                                                                        } ?>" /> -->
            <label>Start Date</label>
            <input type="date" name="startdate" id="startdate" class="form-control col-sm-12 col-md-12 col-lg-12" />
          </div>

          <div class="col-sm-6 col-md-6 col-lg-2 form-field">
            <!-- <input type="date" name="end" id="end" class="form-control col-sm-12 col-md-12 col-lg-12" value="<?php if (!empty($_REQUEST['end'])) {
                                                                                                                    echo $_REQUEST['end'];
                                                                                                                  } ?>" />  -->
            <label>End Date</label>
            <input type="date" name="enddate" id="enddate" class="form-control col-sm-12 col-md-12 col-lg-12" />
          </div>
          <div class="col-sm-6 col-md-6 col-lg-3 form-field" style="padding-top: 30px;">
            <!-- <select class="form-control select" name="status">
                          <option value="1">Aktif</option> 
                          <option value="0">Non-Aktif</option>
                          </select> -->
            <input type="button" id="btn-filter" value="Cari" class="btn btn-cari" />
          </div>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table HMS-table-style table-striped" id="datatable" style="width: 100%;">
          <thead class="thead-tosca text-center">
            <tr>
              <th class="align-middle" scope="col">No</th>
              <th class="align-middle" scope="col">No. Antrian</th>
              <th class="align-middle" scope="col">No. Resep</th>
              <th class="align-middle" scope="col">Nama Pasien</th>
              <th class="align-middle" scope="col">Kelurahan</th>
              <th class="align-middle" scope="col">Poli</th>
              <th class="align-middle" scope="col">Tgl Resep</th>
              <th class="align-middle" scope="col">Resep</th>
              <!--   <th scope="col"  width="10%" class="text-center">AKSI</th -->
            </tr>
          </thead>
          <tbody class="text-center">
            @if (!empty($object) && count($object) > 0)
				@foreach ($object as $row)
					<tr class="tr-pemeriksaan">
            <td scope="row">{{ ($object->currentPage() - 1) * $object->perPage() + $loop->iteration }}</td>
						<td style="white-space: nowrap;">{{ $row['queueNumber'] }}</td>
						<td style="white-space: nowrap;">{{ $row['recipeNumber'] }}</td>
						<td style="white-space: nowrap;">{{ $row['patientName'] }}</td>
						<td style="white-space: nowrap;">{{ $row['village'] }}</td>
						<td style="white-space: nowrap;">{{ $row['poliName'] }}</td>
						<td style="white-space: nowrap;">
                        {{ \Carbon\Carbon::parse($row['createdDate'])->format('d-m-Y') }}
                        </td>
						<td style="white-space: nowrap;">{{ $row['medicineDescription'] }}</td>
						<td style="white-space: nowrap;">
							<!-- Aksi buttons here -->
						</td>
					</tr>
				@endforeach
			@else
				<tr>
					<td colspan="11" style="text-align: center;">No data available in table</td>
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

<script type="text/javascript">
  

   
  function detail(idpasien, no_resep, dokter) {
    // alert(idpasien+"   "+no_resep);

    var $form = $(document.createElement('form')).css({
      display: 'none'
    }).attr("method", "POST").attr("action", "farmasi/resep/detail_farmasi_obatrj");
    var $input = $(document.createElement('input')).attr('name', 'idpasien').val(idpasien);
    var $input2 = $(document.createElement('input')).attr('name', 'no_resep').val(no_resep);
    var $input3 = $(document.createElement('input')).attr('name', 'dokter').val(dokter);

    $form.append($input, $input2, $input3);
    $("body").append($form);
    $form.submit();


  }
</script>
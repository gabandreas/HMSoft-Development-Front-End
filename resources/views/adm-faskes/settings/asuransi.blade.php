<x-template-adm-faskes></x-template-adm-faskes>
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="col-lg-12 text-center">
                <h2 id="heading-dash" style="margin-top: -20px;">Setting Penjamin</h2>
            </div>
            <div class="clearfix-45"></div>
            <div class="row">
                <div class="col-lg-12" style="padding: 0px;">
                <form method="POST" onkeydown="return event.key != 'Enter';" action="">
                @csrf
                    <div class="form-group row">
                    <div class="col-sm-4 form-field">
                        <input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari">
                    </div>
                    <div class="col-sm-2 form-field">
                        <input type="button" value="Cari" class="btn btn-ungu" id="btn-filter">
                    </div>
                    <div class="col-sm-6 form-field text-right no-padding">
                        <a class="btn btn-ijo" href="adm-faskes/asuransi/tambah_asuransi">
                            <img class="export-icon mr-1" src="icons/export-plus-icon.svg" alt="">
                            Tambah Penjamin
                        </a>
                    </div>
                    </div>
                </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-12">
            <div class="table-responsive">
                <table class="table table-striped HMS-table-style" id="datatable" style="width: 100%;">
                    <thead class="thead-tosca text-center">
                        <tr>
                            <th class="align-middle" scope="col">No</th>
                            <th class="align-middle" scope="col">ID</th>
                            <th class="align-middle" scope="col">Jenis Penjamin</th>
                            <th class="align-middle" scope="col">Nama Penjamin</th>
                            <th class="align-middle" scope="col">Bridging BPJS</th>
                            <th class="align-middle" scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @if (!empty($object))
                            @foreach ($object as $row)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th> {{-- Untuk nomor urut --}}
                                <td>{{ $row['id'] }}</td>
                                <td>{{ $row['insuranceType'] }}</td>
                                <td>{{ $row['insuranceName'] }}</td>
                                <td>{{ $row['bpjsBridging'] }}</td>
                                <td>
                                    <a href="{{ url('/edit_asuransi/' . $row['id']) }}" title="Edit">
                                        <img src="{{ asset('/icons/edit-icon.svg') }}" class="ukuran-icon-faskes-setting m-2">
                                    </a>
                                    <a href="javascript:delete_asuransi('{{ $row['id'] }}')" title="Delete">
                                        <img src="{{ asset('/icons/trash-icon.svg') }}" class="ukuran-icon-faskes-setting">
                                    </a>
                                </td>
                            </tr>
                            @endforeach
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

<script type="text/javascript">
	  

	  function delete_asuransi(id) {
	    conf = confirm('Apakah ada akan menghapus Penjamin ini?');
	    if (conf) {
	      $.post("adm-faskes/asuransi/delete_insurance)", {
	        'id': id
	      }, function(data, status) {
	        var result = JSON.parse(data);
	        if (result.message == '1') {
	          alert('Data berhasil dihapus');
	          location.reload();
	        } else {
	          alert('Tidak berhasil menghapus data');
	        }
	      });

	    }
	  }
	</script>
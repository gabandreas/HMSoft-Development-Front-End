<x-template-adm-faskes></x-template-adm-faskes>
<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center">
            <h2 id="heading-dash" style="margin-top: -20px;">Setting ICD</h2>
        </div>
    </div>
    <div class="clearfix-45"></div>
    <div class="row">
        <div class="col-lg-12" style="padding: 0px;">
            <form method="post" onkeydown="return event.key != 'Enter';" id="form-filter">
            @csrf
                <div class="form-group row">
                    <div class="col-sm-3 form-field">
                        <input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari">
                    </div>
                    <div class="col-sm-5 form-field">
                        <input type="button" value="Cari" class="btn btn-cari" id="btn-filter">
                        <a class="btn btn-ijo ml-2" href="/tambah_icdx">Tambah ICD</a>
                    </div>
            </form>
            <div class="col-sm-4 form-field">
                <form method="post" action="adm-faskes/icdx/submitsettingan" id="icdxprice" onsubmit="return checkPost(this.action)">
                    @csrf
                    @if(!empty($icdxsetting))
                        @foreach ($icdxsetting as $value)
                            @php
                                $checked = ($value->status == 'TRUE') ? 'checked' : '';
                                $checked2 = ($value->status == 'FALSE') ? 'checked' : '';
                                $disabled = ($value->status == 'TRUE') ? 'disabled' : '';
                            @endphp

                            <div class="custom-control custom-switch">
                                <input type="hidden" name="configId" id="configId{{ $value->configId }}" value="{{ $value->configId }}">
                                <input type="checkbox" class="custom-control-input" onchange="changecb('{{ $value->codeName }}', '{{ $value->configId }}')" name="config" id="{{ $value->codeName }}" value="TRUE" {{ $checked }}>
                                <input type="checkbox" name="config" id="{{ $value->codeName . $value->configId }}" value="FALSE" style="display: none;" {{ $disabled }} {{ $checked2 }}>
                                <label class="custom-control-label" for="{{ $value->codeName }}">{{ $value->name }}</label>
                            </div>
                        @endforeach
                    @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

<div class="col-lg-12">
    <div class="table-responsive">
        <table class="table table-striped HMS-table-style" id="datatable">
            <thead class="thead-tosca text-center">
                <tr>
                    <th class="align-middle" scope="col">No</th>  
                    <th class="align-middle" scope="col">ICD Code</th>
                    <th class="align-middle" scope="col">Desc</th>
                    <th class="align-middle" scope="col">ICD Category Code</th>
                    <th class="align-middle" scope="col">Active Flag</th>
                    <th class="align-middle" scope="col">Last Edit Date</th>
                    <th class="align-middle" scope="col">User Code</th> 
                    <th class="align-middle" scope="col">Terminal Code</th> 
                    <th class="align-middle" scope="col">In Bahasa</th> 
                    <th class="align-middle" scope="col">Category ID</th>
                    <th class="align-middle" scope="col">Exclusion</th>
                    <th class="align-middle" scope="col">Harga</th>
                    <th class="align-middle" scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @if (!empty($object))
                    @foreach ($object as $row)
                    <tr>
                        <th scope="row" style="width: 10px;">{{ ($object->currentPage() - 1) * $object->perPage() + $loop->iteration }}</th> {{-- Untuk nomor urut --}}
                        <td style="width: 10px;">{{ $row['icdxCode'] }}</td>
                        <td style="width: 150px;">{{ $row['description'] }}</td>
                        <td style="width: 50px;">{{ $row['icdxCatalogueCode'] }}</td>
                        <td style="width: 20px;">{{ $row['activeFlag'] }}</td>
                        <td style="width: 50px;">{{ $row['lastEditDate'] }}</td>
                        <td style="width: 50px;">{{ $row['userCode'] }}</td>
                        <td style="width: 50px;">{{ $row['terminalCode'] }}</td>
                        <td style="width: 150px;">{{ $row['descriptionInBahasa'] }}</td>
                        <td style="width: 50px; text-align: center;">{{ $row['categoryId'] }}</td>
                        <td style="width: 50px; text-align: center;">{{ $row['exclusion'] }}</td>
                        <td style="width: 50px; text-align: center;">
                            <input id="icdxprice{{ ($object->currentPage() - 1) * $object->perPage() + $loop->iteration }}" name="icdxprice" type="number" min="0" value="{{ $row['price'] }}">
                        </td>
                        <td style="width: 100px; text-align: center;">
                            <a href="javascript:icdxprice('{{ $row['icdxCode'] }}', '{{ ($object->currentPage() - 1) * $object->perPage() + $loop->iteration }}')" data-toggle="tooltip" title="Update Harga">
                                <img src="{{ asset('icons/money-icon.svg') }}">
                            </a>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <td colspan="11" style="text-align: center;">No data available in table</td>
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




<script type="text/javascript">
function delete_icd(id){
  conf = confirm('Apakah ada akan menghapus icd ini?');
  if(conf){
    $.post("adm-faskes/icdx/delete_icd/",{'id':id}, function(data, status){
      var result = JSON.parse(data); 
      if(result.message=='1'){
        alert('Data berhasil dihapus'); location.reload();  
      }else{
        alert('Tidak berhasil menghapus data');
      }
    });

  }
}



function icdxprice(icdx, no) {
    var price = $('#icdxprice' + no).val();
    var csrfToken = $('meta[name="csrf-token"]').attr('content'); // Ambil CSRF token

    $.ajax({
        url: "{{ url('/seticdxprice') }}",
        type: "POST",
        data: {
            '_token': csrfToken, // Tambahkan token CSRF
            'icdxCode': icdx,
            'icdxprice': price
        },
        success: function(data) {
            // console.log(data);
            if (data.message == '1') {
                alert('Berhasil memperbaharui harga');
                location.reload();
            } else {
                alert('Tidak berhasil memperbaharui harga');
            }
        },
        error: function(xhr, status, error) {
            // console.log('Error:', error);
            alert('Terjadi kesalahan. Coba lagi.');
        }
    });
}


  function changecb(name,id){
        // console.log('ngecek checbox nih' +name);
        if($('#'+name).is(':checked')) {
            $('#'+name+''+id).prop('disabled', true);
            $('#'+name+''+id).removeAttr('checked');
            $('#icdxprice').submit();
        }else{
             $('#'+name+''+id).prop('disabled', false);
              $('#'+name+''+id).attr('checked',true);
                $('#'+name).removeAttr('checked');
                $('#icdxprice').submit();
        }
    }

    function checkPost(action) {
      
        // var allData = $('#icdxprice').serialize();
          var allData = $('#icdxprice').serializeArray();
     




        // $('.message-div').show();
        // $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
        // $('#btn-simpan-sett').attr("disabled", true);

        // var form =  $('#icdxprice');
        // var formdata = false;
        // if (window.FormData) {
        //     formdata = new FormData(form[0]);
        // }
        //   console.log(formdata);

              $.post(action, allData, function(data, status) {
            var result = JSON.parse(data);
        // console.log(allData);
        //     console.log(result);

            if (result.message == true) {
                // $('#hms-modal').modal('show');

                // $('.message-div').hide();
                // $('.message').html('').hide();
                alert('Berhasil memperbaharui settingan ICDX');
            } else {
                // $('.message-div').show();
                // $('.message').html(result.messages).show();
                 alert('Gagal memperbaharui settingan ICDX');
            }

         

        });
        return false;
    }


</script>


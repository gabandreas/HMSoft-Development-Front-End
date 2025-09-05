<x-farmasi.template />
<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center">
            <h2 id="heading-dash">Konversi Obat</h2>
        </div>
    </div>
    <div class="clearfix-45"></div>
    <div class="row">
        <div class="col-lg-12">
            <form method="post" id="form-filter" onkeydown="return event.key != 'Enter';">
                <div class="form-group row justify-content-center">
                    <div class="col-sm-3 col-md-3 col-lg-3 form-field">
                        <input type="text" name="search" id="search" class="form-control col-sm-12" placeholder="Cari" />
                    </div>
                    <div class="col-sm-1 form-field">
                        <input type="button" id="btn-filter" value="Cari" class="btn btn-ungu" />
                    </div>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table HMS-table-style table-striped" id="datatable" style="width: 100%;">
                    <thead class="thead-tosca text-center">
                        <tr>
                            <th class="align-middle" scope="col">No</th>
                            <th class="align-middle" scope="col">Nama Obat</th>
                            <th class="align-middle" scope="col">Status</th>
                            <th class="align-middle" scope="col" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @if (!empty($object) && count($object) > 0)
                            @foreach ($object as $row)
                                <tr class="tr-pemeriksaan">
                                    <td scope="row">{{ $loop->iteration }}</td>
                                    <td style="white-space: nowrap;">{{ $row['medicineName'] }}</td>
                                    <td style="white-space: nowrap;">
                                        @if ($row['statStock'] == "1")
                                            {{ "Stockable" }}
                                        @else
                                            {{ "Unstockable" }}
                                        @endif
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <a href="{{ url('/farmasi/menu_konversi/' . $row['id']) }}" style="cursor: pointer;">
                                            <img src="{{ asset('icons/edit-icon.svg') }}" title="Edit Obat">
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
        <div class="col-lg-12 text-center">
            <div class="form-group row">
                <div class="col-sm-12 form-field no-padding" style="padding-top: 20px">
                    <div class="message" style="display: none"> </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">
  function checkPost(action, formname) {
    var allData = $('#' + formname).serializeArray();
    $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
    $('.btn-kirim').attr("disabled", true);
    $.post(action, allData, function(data, status) {
      var result = JSON.parse(data);
      if (result.message == '1') {
        $('.bd-ambilantrian').modal('show');
        $('.message').html('').hide();
      } else {
        $('.message').html(result.message).show();
      }
      $('.btn-kirim').attr("disabled", false);

    });
    return false;
  }
  </script>



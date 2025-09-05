<x-farmasi.template />
<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center">
            <h2 id="heading-dash">Menu Konversi</h2>
        </div>
    </div>
    <div class="clearfix-45"></div>
    <div class="row">
        <div id="form_submit"></div>
        <div id="form_delete"></div>
        <!-- <div class="col-lg-12">
            <a class="col-lg-12 form-label label-form" style="text-decoration: none;" href="<('farmasi/inventory/konversi_obat')">
                <i class="fa fa-arrow-left fa-lg"></i> Kembali
            </a>
        </div> -->
        <div class="col-lg-12 no-padding">
            <div class="row no-padding">
                <div class="col-lg-2">
                    <div>Nama Obat</div>
                </div>   
                <div class="col-lg-10">
                    <b>{{$result['medicineName']}}</b>
                </div>
            </div>
            <div class="row no-padding mt-2">
                <div class="col-lg-2">
                    <div>Satuan Dasar</div>
                </div>
                <div class="col-lg-10">
                    <b>{{$result['medicineForm']}}</b>
                </div>
            </div>
            <div class="row no-padding mt-2">
                <div class="col-lg-12">
                    <div>Konversi</div>
                </div>                
            </div> 
        </div>
        <div class="col-lg-12 mt-4">
            <div class="table-responsive">
                <table class="table table-strip table-hover tabel-jadwal-kontrol" id="datatable">
                    <thead class="thead-tosca text-center">
                        <tr>
                            <th class="align-middle" scope="col">No</th>
                            <th class="align-middle" scope="col">Dari</th>
                            <th class="align-middle" scope="col">Ke</th>
                            <th class="align-middle" scope="col">Value</th>
                            <th class="align-middle" scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-center" id="data_konversi">
                        @if (!empty($data['konversi']))
                            @foreach ($data['konversi'] as $key => $value)
                                <tr id="konversi_{{ $key + 1 }}">
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $value['fromConvName'] }}</td>
                                    <td>{{ $value['toConvName'] }}</td>
                                    <td>{{ $value['amount'] }}</td>

                                    @if (collect($data['konversi'])->every(fn($check) => $value['fromConvName'] !== $check['toConvName']))
                                        <td class="text-center">
                                            <a onclick="delete_konversi({{ $value['id'] }})" style="cursor:pointer">
                                                <img src="{{ asset('/icons/trash-icon.svg') }}" class="bentuk-icon" title="Delete Konversi">
                                            </a>
                                        </td>
                                    @else
                                        <td></td>
                                    @endif
                                </tr>

                                @if (collect($data['konversi'])->every(fn($auto) => !($value['fromConvName'] == $auto['fromConvName'] && $value['baseUomConvName'] == $auto['toConvName'])))
                                    <tr>
                                        <td class="text-center" style="color:white;background:gray;"><b>Auto</b></td>
                                        <td class="text-center" style="color:white;background:gray;"><b>{{ $value['fromConvName'] }}</b></td>
                                        <td class="text-center" style="color:white;background:gray;"><b>{{ $value['baseUomConvName'] }}</b></td>
                                        <td class="text-center" style="color:white;background:gray;"><b>{{ $value['amountToBaseUom'] }}</b></td>
                                        <td style="color:white;background:gray;"></td>
                                    </tr>
                                @endif
                            @endforeach
                        @endif

                    </tbody>
                </table>
            </div>
            <div class="col-lg-6 offset-lg-3 text-center">
                <a href="/farmasi/konversi_obat" class="btn btn-batal" style="width: 150px;">Kembali</a>
                <button class="btn btn-ijo ml-2" onclick="tambah_konversi()" id="tambah_konversi">Tambah Konversi</button>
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
  function checkPost(action) {
    var allData = $('#form_new').serializeArray();
    $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
    $.post(action, allData, function(data, status) {
      var result = JSON.parse(data);
      if (result.message == '1') {
        $('.message').html('').hide();
        location.reload();
      } else {
        $('.message').html(result.message).show();
      }
    });
    return false;
  }

  function checkPost_delete(action) {
    var allData = $('#form_del').serializeArray();
    $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
    $.post(action, allData, function(data, status) {
      var result = JSON.parse(data);
      if (result.message == '1') {
        $('.message').html('').hide();
        location.reload();
      } else {
        $('.message').html(result.message).show();
      }
    });
    return false;
  }
  
<?php 
    if(isset($key)){
?>
        no = <?=$key?> + 2;
<?php
    }else{
?>
    no = 1;
<?php
    }
?>
function tambah_konversi(){
    $("#tambah_konversi").attr("disabled", true);
    $("#data_konversi").append(
        "<tr id='konversi_" + no + "'>" +
            "<td class='text-center'>" + no + "</td>" +
            "<td class='text-center'>" +
                "<select class='form-control' id='dari_satuan_obat_" + no + "' required>" +
                    "$dari_satuan?>" +
                "</select>" +
                "<div id='message_konversi_dari_" + no + "'></div>" +
            "</td>" +
            "<td class='text-center'>" +
                "<select class='form-control' id='ke_satuan_obat_" + no + "' required>" +
                    "<option value='$id_base_uom_$base_uom'>$base_uom</option>" +
                    "$ke_satuan" +
                "</select>" +
                "<div id='message_konversi_ke_" + no + "'></div>" +
            "</td>" +
            "<td class='text-center' style='width:20%;'>" +
                "<input class='form-control' type='number' min=1 id='amount_" + no + "' required>" +
                "<div id='message_konversi_amount_" + no + "'></div>" +
            "</td>" +
            "<td class='text-center'>" +
                "<a onclick='submit_konversi(" + no + ")' id='submit_konversi_" + no + "' style='cursor:pointer;'><img src='/icons/save-icon.svg' class='bentuk-icon' title='Simpan Konversi'></a>" +
            "</td>" +
        "</tr>"
    );
    no++;
  }

  function submit_konversi(nomor){
    $("#form_submit").html("");
    $("#submit_konversi" + nomor).attr("disabled", true);
    dari_satuan_obat    = $("#dari_satuan_obat_" + nomor).val();
    ke_satuan_obat      = $("#ke_satuan_obat_" + nomor).val();
    amount              = $("#amount_" + nomor).val();
    
    if(dari_satuan_obat != "" && ke_satuan_obat != "" && amount != ""){
        var $form = $(document.createElement('form')).css({
          display: 'none'
        }).attr("method", "POST").attr("action", "farmasi/inventory/submit_konversi").attr("onsubmit", "return checkPost(this.action)").attr("id", "form_new");
        var $input = $(document.createElement('input')).attr('name', 'dari_satuan_obat').val(dari_satuan_obat);
        var $input2 = $(document.createElement('input')).attr('name', 'ke_satuan_obat').val(ke_satuan_obat);
        var $input3 = $(document.createElement('input')).attr('name', 'amount').val(amount);
        var $input4 = $(document.createElement('input')).attr('name', 'medicine_id').val('$medicine_id');
    
        $form.append($input, $input2, $input3, $input4);
        $("#form_submit").append($form);
        $form.submit();
        
    }else{
        if(dari_satuan_obat == ""){
            $("#message_konversi_dari_" + nomor).html("Masukan satuan");
        }else{
            $("#message_konversi_dari_" + nomor).html("");
        }
        if(ke_satuan_obat == ""){
            $("#message_konversi_ke_" + nomor).html("Masukan satuan");
        }else{
            $("#message_konversi_ke_" + nomor).html("");
        }
        if(amount == ""){
            $("#message_konversi_amount_" + nomor).html("Masukan value");
        }else{
            $("#message_konversi_amount_" + nomor).html("");
        }
    }

  }

function delete_konversi(konversi_id){
    $("#form_delete").html("");
    var $form = $(document.createElement('form')).css({
        display: 'none'
    }).attr("method", "POST").attr("action", "farmasi/inventory/delete_konversi").attr("onsubmit", "return checkPost_delete(this.action)").attr("id", "form_del");
    var $input = $(document.createElement('input')).attr('name', 'konversi_id').val(konversi_id);
    
    $form.append($input);
    $("#form_delete").append($form);
    $form.submit();
}

</script>

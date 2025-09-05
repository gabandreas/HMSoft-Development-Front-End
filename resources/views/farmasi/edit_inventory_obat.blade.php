
<x-farmasi.template />
          <div class="container">
        <div class="row">
          <div class="col-lg-12 text-center">
            <h2 id="heading-dash">Edit Data Obat</h2>
          </div>
        </div>
        <div class="clearfix-45"></div>
        <div class="row justify-content-center">  
          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-8">  
            <div class="">
              <form method="post" id="form-farmasi" action="('farmasi/inventory/tambah_inventoryobat')" onsubmit="return checkPost(this.action)" >
              <div class="form-group row">
                <label for="inputNama" class="col-sm-4 col-form-label label-form">Nama Obat</label>
                <div class="col-sm-8 form-field no-padding"> 
                  <input type="text" name="nama_obat" id="nama_obat_edit" class="form-control" value="(!empty($obat->medicineName))?$obat->medicineName:'-'?>" required="required">
                </div>
              </div>
              <div class="form-group row">
                <label for="inputKTP" class="col-sm-4 col-form-label label-form">Pabrikan</label>
                <div class="col-sm-8 form-field no-padding">
                  <input type="text" name="pabrikan" id="pabrikan" class="form-control"  value="(!empty($obat->pabrikan))?$obat->pabrikan:''?>"required="required">
                </div>
              </div>
               <div class="form-group row">
                <label for="inputKTP" class="col-sm-4 col-form-label label-form">Merk</label>
                <div class="col-sm-8 form-field no-padding">
                  <input type="text" name="merk" id="merk" class="form-control"  value="(!empty($obat->merk))?$obat->merk:''?>"required="required">
                </div>
              </div>
               <div class="form-group row">
                <label for="inputKTP" class="col-sm-4 col-form-label label-form">Paten</label>
                <div class="col-sm-8 form-field no-padding">
                  <input type="text" name="paten" id="paten" class="form-control"  value="(!empty($obat->paten))?$obat->paten:''?>"required="required">
                </div>
              </div>
              <div class="form-group row">
                <label for="inputNama" class="col-sm-4 col-form-label label-form">Bahan Aktif</label>
                <div class="col-sm-8 form-field no-padding"> 
                  <input type="text" name="bahan_aktif" id="bahan_aktif_edit"class="form-control" value="(!empty($obat->activeIngredients))?$obat->activeIngredients:'-'?>" required="required">
                </div>
              </div>
              <div class="form-group row">
                <?php 
               //echo $smallunit.'<br/>';
                $gol_obat = [];
                if(!empty($obat->medicineGroup)){
                  $gol_obat = explode(',',$obat->medicineGroup);
                }
                $total_gol_obat = count($gol_obat);
                ?>

                <label for="inputNama" class="col-sm-4 col-form-label label-form">Golongan</label>
                <?php 
                $num_gol = 0;
                foreach ($gol_obat as $key => $value) {
                  $num_gol++;
                  # code...
                  if($key==0){?> 
                    <div class="col-sm-7 form-field no-padding"> 
                      <input type="text" name="gol_obat[]"class="form-control" value="$value?>" id="row_gol$num_gol?>_edit"required="required">
                    </div> 
                  <?php }else{ ?>
                    <div class="offset-lg-4 offset-md-4 col-lg-6 col-md-6 col-sm-6 form-field no-padding edit_golongan_$num_gol?>"> 
                      <input type="text" name="gol_obat[]" class="form-control" value="$value?>" id="row_gol$num_gol?>_edit"required="required">
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 form-field align-self-center edit_golongan_$num_gol?>"><i class="fa fa-minus text-danger small-icon" onclick="removedit_ready('$num_gol?>')" style="cursor:pointer"></i> </div>
                  <?php }
                }
                ?>
                
                <div class="col-sm-1 form-field align-self-center">
                   <a href="javascript:tambah_gol_edit()"><i class="fa fa-plus"></i></a>
                 </div>
              </div>
              <div id="golongan_edit"></div>
              <div class="form-group row">
                <label for="inputHp" class="col-sm-4 col-form-label label-form">Kategori</label>
                <div class="col-sm-8 form-field no-padding">
                  <select class="form-control" name="kategori" id="kategori_edit"required="required">
                    <option value="Obat Tanpa Resep Dokter" (!empty($obat->medicineCategory) && $obat->medicineCategory=='Obat Tanpa Resep Dokter')?'selected="selected"':''?> >Obat Tanpa Resep Dokter</option>
                    <option value="Obat Dengan Resep Dokter" (!empty($obat->medicineCategory) && $obat->medicineCategory=='Obat Dengan Resep Dokter')?'selected="selected"':''?>>Obat Dengan Resep Dokter</option>  
                  </select>
                </div>
              </div> 
              <div class="form-group row">
                <label for="inputNama" class="col-sm-4 col-form-label label-form">DIGUNAKAN OLEH</label>
                <div class="col-sm-8 form-field no-padding">
                  <select class="form-control" name="digunakan_oleh"  id="digunakan_oleh_edit"required="required">
                    <option value="Dewasa" (!empty($obat->usedBy) && $obat->usedBy=='Dewasa')?'selected="selected"':''?>>Dewasa</option>
                    <option value="Anak Kecil" (!empty($obat->usedBy) && $obat->usedBy=='Anak Kecil')?'selected="selected"':''?>>Anak Kecil</option>
                    <option value="Dewasa dan Anak Kecil" (!empty($obat->usedBy) && $obat->usedBy=='Dewasa dan Anak Kecil')?'selected="selected"':''?>>Dewasa dan Anak Kecil</option>
                    <option value="Ibu Hamil" (!empty($obat->usedBy) && $obat->usedBy=='Ibu Hamil')?'selected="selected"':''?>>Ibu Hamil</option>
                    <option value="Semua Golongan" (!empty($obat->usedBy) && $obat->usedBy=='Semua Golongan')?'selected="selected"':''?>>Semua Golongan</option> 
                  </select>
                </div>
              </div>
              <!-- <div class="form-group row">
                <label for="inputNama" class="col-sm-4 col-form-label label-form">BENTUK OBAT</label>
                <div class="col-sm-8 form-field no-padding">
                  <select class="form-control" name="bentuk_obat" id="bentuk_obat_edit"required="required">
                    <option value="Tablet" (!empty($obat->dimensionName) && $obat->dimensionName=='Tablet')?'selected="selected"':''?>>Tablet</option>
                    <option value="Puyer" (!empty($obat->dimensionName) && $obat->dimensionName=='Puyer')?'selected="selected"':''?>>Puyer</option>
                    <option value="Sirup" (!empty($obat->dimensionName) && $obat->dimensionName=='Sirup')?'selected="selected"':''?>>Sirup</option>
                    <option value="Kapsul" (!empty($obat->dimensionName) && $obat->dimensionName=='Kapsul')?'selected="selected"':''?>>Kapsul</option>  
                    <option value="Kaplet" (!empty($obat->dimensionName) && $obat->dimensionName=='Kaplet')?'selected="selected"':''?>>Kaplet</option>  
                    <option value="Tube" (!empty($obat->dimensionName) && $obat->dimensionName=='Tube')?'selected="selected"':''?>>Tube</option>  
                  </select>
                </div>
              </div> -->
              <!-- <div class="form-group row">
                <label for="inputNama" class="col-sm-4 col-form-label label-form">SATUAN TERKECIL</label>
                <div class="col-7 form-field no-padding" style="padding-bottom: 5px"> 
                <?php
                  $num = 1;
                ?>
                    <select onchange="kodesatuan(this.value,1);" name="satuan_obat[]" id="satuan_obat$num?>" class="form-control"required="required">
                      $smallunit                      
                    </select>
                                 
                </div>
                <label for="inputNama" class="col-sm-4 col-form-label label-form" id="labelSatuanBesar">SATUAN TERBESAR</label>
                  <div class="col-7 form-field no-padding" id="show_child_satuan1" style="padding-bottom:5px">
                  </div>
              </div>
              <div class="form-group row">
                <div class="col no-padding" id="show_satuanbesar" style="font-size: 13px;">
                </div>
              </div>  -->

              <!-- <div class="form-group row">
                <label for="inputHp" class="col-sm-4 col-form-label label-form">EXPIRED DATA</label>
                <div class="col-sm-8 form-field no-padding">
                 <input type="date" name="expire" id="expire_edit" class="form-control" value="(!empty($obat->expiryDate))?$obat->expiryDate:'-'?>">
                </div>
              </div>
              <div class="form-group row">
                <label for="inputNama" class="col-sm-4 col-form-label label-form">BATCH NUMBER</label>
                <div class="col-sm-8 form-field no-padding">
                  <input type="text" name="batch" id="batch_edit" class="form-control" value="(!empty($obat->batchNumber))?$obat->batchNumber:'-'?>" >
                </div>
              </div> -->
              <div class="form-group row">
                <label for="inputNama" class="col-sm-4 col-form-label label-form">HARGA </label>
                <div class="col-sm-8 form-field no-padding">
                <input type="number" min="0" name="harga" id="harga_edit" class="form-control" value="(!empty($obat->cost))?$obat->cost:'0'?>"required="required">
                </div>
              </div> 
              <div class="form-group row">
                <label for="inputKTP" class="col-sm-4 col-form-label label-form">STATUS</label>
                <div class="col-sm-8 form-field no-padding">
                  <select class="form-control" name="status" id="status" required="required">
                    <option value="1" ($obat->statStock !== null && $obat->statStock=='1')?'selected="selected"':''?>>Stockable</option>
                    <option value="0" ($obat->statStock !== null && $obat->statStock=='0')?'selected="selected"':''?>>Unstockable</option>
                  </select>
                </div>
              </div>
                           
              <div class="form-group row"> 
                <div class="col-lg-12" style="padding-top: 20px;">
                  <div class="message" style="display: none"> </div>
                </div>
              </div>

              <div class="form-group row edit-inven-obat mt-4"> 
                <div class="col-lg-12 form-field text-center "> 
                   <a href="farmasi/inventory/index" class="btn btn-batal">Kembali</a>
                  <input type="submit" class="btn btn-simpan ml-2" value="Simpan">
                  <input type="hidden" value="edit" name="tambah" id="tambah" class="form-control" >
                  <input type="hidden" value="(!empty($obat->dimensionId))?$obat->dimensionId:'-'?>" name="satuan_stok_obat" id="satuan_stok_obat" class="form-control" >
                  <input type="hidden" value="$id_obat?>" name="id_obat" id="id_obat" class="form-control" >
                </div>
              </div>
              
              </form>
            </div><!--end group-49-->
          </div> <!--col-lg-5 offset-lg-1-->
 
  
        </div>
      </div><!--end rectangle-11-->
    
<!-- Modal -->

<script type="text/javascript">
  $(document).ready(function(){
    datadimensi = $obat->medicineDimension?>;
     var myJSON = JSON.parse(JSON.stringify(datadimensi))
     //console.log((myJSON))
     numdimensi=1;
     $.each(myJSON, function (i, p) {
        
           
           $('#satuan_obat'+numdimensi).val(''+myJSON[i].dimensionId);
           
           //if(numdimensi>1){
            // console.log('i='+myJSON[i].dimensionId)
           
          //  console.log('load kodesatuan ='+myJSON[i].dimensionId);
            kodesatuan(myJSON[i].dimensionId,numdimensi);
            // console.log('LOAD KE'+numdimensi);
            numdimensi++;
          // }
           
        });

  });
function checkPost(action){
  // cekobatnew= $('input[name^="id_namaobatnew[]"]').map(function(){return $(this).val();}).get();
  // if (cekobatnew=='') {
  //   $('input[name^="id_namaobatnew[]"]').val('');
  // }

  var allData = $('#form-farmasi').serializeArray();
  $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
  $('.btn-kirim').attr("disabled", true);
  $.post(action,allData, function(data, status){

    var result = JSON.parse(data); 
    // console.log(data);
    if(result.message=='1'){   
      $('.bd-ambilantrian').modal('show');
      //$('.modal-note').html('Data ubah Resep Rawat Jalan berhasil disimpan');
      $('#link_btn').html('<a href="farmasi/inventory/index" class="btn btn-default">KEMBALI</a>');
      $('.message').html('').hide(); 
    }else{
      $('.message').html(result.message).show(); 
    }
    $('.btn-kirim').attr("disabled", false);  
    
  });
  return false;
}

function kodesatuan(id,num){
  var $sat_obat=$('#show_child_satuan'+num);
  
  $sat_obat.text('');
  $.ajax({
    type: 'POST',
    url: "('farmasi/inventory/getunit/')",
    data: {'id':id},
    success: function(data){      
      
        var satuan = JSON.parse(data); 
        //console.log(satuan);
        total_satuan = satuan.length;
        if(total_satuan>0){
          show_option = '';
          $.each(satuan, function (i, p) {
              show_option += '<option value="' + p.id+ '">' + p.dimensionName + '</option>';
            
          });
          new_num = num+1;
          //$('#show_child_satuan'+new_num).text('');
          option_satuan_terbesar = $("#satuan_obat1 option:selected").text();

          $sat_obat.append('<select onchange="kodesatuan(this.value,'+new_num+');" name="satuan_obat[]" id="satuan_obat'+new_num+'" class="form-control"><option value="' + id + '">' + option_satuan_terbesar + '</option>'+show_option+'</select>');
          //console.log('ada id = satuan_obat'+num+ ',CHILD='+'#show_child_satuan'+num)
          $('#satuan_obat'+num).val(''+id);
          // kodesatuan(id,num)
        }
    }, 
    async:false
  });
  option_satuan_terkecil = $("#satuan_obat1 option:selected").text();
  option_satuan_terbesar = $("#satuan_obat2 option:selected").text();
  option_id_satuan_terbesar = $("#satuan_obat2").val();
  amount_satuan = "$satuan_obat?>";
  if(id == option_id_satuan_terbesar){
    $('#show_satuanbesar').html("");
    $('#show_satuanbesar').append('<div id="amount_data_id"></div><p class="offset-4" id="txt_satuan_terkecil" style="margin-bottom: 0px; margin-top: 5px;"> 1 ' + option_satuan_terbesar + ' / <input type="number" min="1" class="form-control" style="width: 90px; display: inline;" name="amountConver" id="amountConver" value="' + amount_satuan + '" required> ' + option_satuan_terkecil + '</p>');
    
    amount_id = json_encode($amount_id)?>;
    for(i = 0; i < amount_id.length; i++){
      $("#amount_data_id").append("<input type='hidden' name='amount_id[]'' id='amount_id_" + i + "' value='" + amount_id[i] + "'>");
      // console.log("test = " + $("#amount_id").val());
    }
  }else{
    $('#show_satuanbesar').html("");
  }


  // $.post("('farmasi/inventory/getunit/')",{'id':id}, function(data){
      
     
  //     var satuan = JSON.parse(data); 
  //     console.log(satuan);
  //     total_satuan = satuan.length;
  //     if(total_satuan>0){
  //       show_option = '';
  //       $.each(satuan, function (i, p) {
  //           show_option += '<option value="' + p.id+ '">' + p.dimensionName + '</option>';
           
  //       });
  //       new_num = num+1;
  //       //$('#show_child_satuan'+new_num).text('');

  //        $sat_obat.append('<select onchange="kodesatuan(this.value,'+new_num+');" name="satuan_obat[]" id="satuan_obat'+new_num+'" class="form-control"><option value="">Select</option>'+show_option+'</select><div class="" id="show_child_satuan'+new_num+'" style="padding-top:10px;padding-bottom:10px"></div> ');
  //        console.log('ada id = satuan_obat'+num+ ',CHILD='+'#show_child_satuan'+num)
  //        $('#satuan_obat'+num).val(''+id);
  //       // kodesatuan(id,num)
  //     }
     
      

  //     // $sat_obat.append('');

  //   });

  
}
num_urut_gol =parseInt("$total_gol_obat?>");
function tambah_gol_edit(){
  num_urut_gol++;
  $('#golongan_edit').append('<div class="form-group row" id="row_gol'+num_urut_gol+'_edit"><div class="offset-lg-4 offset-md-4 col-lg-6 col-md-6 col-sm-6 form-field no-padding edit_golongan_'+num_urut_gol+'"><input type="text" name="gol_obat[]" id="gol_obat'+num_urut_gol+'_edit" class="form-control"></div><div class="col-sm-1 form-field align-self-center"><i class="fa fa-minus text-danger small-icon" onclick="removedit('+num_urut_gol+')" style="cursor:pointer"></i> </div></div>'); 
     
}
function removedit(num){
  $('#row_gol'+num+'_edit').remove();
}
function removedit_ready(num){
  $('.edit_golongan_'+num).remove();
}

</script>


<!-- Modal -->
<div class="modal fade bd-ambilantrian" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content"> 
        <div class="modal-body"> 
           <!--  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa fa-times"></i></span>
            </button>   -->
            <div class="pendaftaran-pasien text-center"> 
              <i class="fa fa-check-circle text-success extra-big-icon"></i>
              <div class="content-pendaftaran-pasien">
                <h4>Berhasil</h4>
                <div class="modal-note">Perubahan data obat di inventori farmasi berhasil disimpan</div>
                <a href="farmasi/inventory/index" class="btn btn-default">KEMBALI</a>
               <!--  <a href="#" onclick="kembali();" class="btn btn-default">KEMBALI</a> -->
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
  </div>
</div>
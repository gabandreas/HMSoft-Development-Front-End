<div class="container">
  <div class="judul-utama"><span class="judul-utama-weight">USER PROFILE</span></div>
  <div class="row"> 
    <div class="col-lg-10 offset-lg-1">
      <div class="message" style="display: none"> </div>
    </div>
    <div class="col-lg-4">
        <div class="group-49">  
          <div class="form-title">
            Data Pribadi
          </div> 
        <form method="post" id="formpost" onsubmit="return checkPost(this.action)" action="adm-faskes/home/update_profile"> 
          
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">NO. KTP*</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="noktp" class="form-control" value="$user->nik">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKartu" class="col-sm-4 col-form-label label-form">NIP*</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="nip" class="form-control" value="$user->nip">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputEmail" class="col-sm-4 col-form-label label-form">EMAIL*</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="email" name="email" class="form-control" value="$user->email">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputNama" class="col-sm-4 col-form-label label-form">NAMA LENGKAP*</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="nama_lengkap" class="form-control" value="$user->fullName">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputHp" class="col-sm-4 col-form-label label-form">NO. HANDPHONE*</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="nohp" class="form-control" value="$user->phone">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputNama" class="col-sm-4 col-form-label label-form">JENIS KELAMIN*</label>
            <div class="col-sm-8 form-field no-padding">
                <div class="row">
                  
                  $lk ='';
                  $pr ='';
                  @if($user->gender=='L'){
                    $lk="checked='checked'";
                  }
                  @if($user->gender=='P'){
                    $pr="checked='checked'";
                  }
                  @endif
                    <div class="col-lg-6"><input type="radio" name="jenis_kelamin" value="L" $lk?> >Laki Laki</div>
                    <div class="col-lg-6"><input type="radio" name="jenis_kelamin" value="P" $pr?>>Perempuan</div>
                </div> 
            </div>
          </div>
          <div class="form-group row">
            <label for="inputHp" class="col-sm-4 col-form-label label-form">TEMPAT LAHIR*</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="tempat_lahir" class="form-control" value="$user->birthPlace">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">TGL LAHIR*</label>
            <div class="col-sm-8 form-field no-padding">
              <input  type="date" name="tgl_lahir" class="form-date col-sm-12" class="form-control" value="$user->birthDate"> 
              <input type="hidden" name="oldktp" class="form-control" value="$user->ktp" >
              <input type="hidden" name="oldsp" class="form-control" value="$user->approvalLetter" >
            </div>
          </div>
      </div>
      </div>
      <div class="col-lg-4"> 
        <div class="group-49">
          <div class="form-title">
            Data Pendidikan
          </div> 
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">PENDIDIKAN*</label>
            <div class="col-sm-8 form-field no-padding">
              <select class="form-control select education" name="pendidikan" required="required">
                <option value="">Select</option>
                <?php 
                foreach ($getalleducation as $key => $value) {
                  $seledu='';
                  if($user->education==$value['name']){$seledu='selected="selected"';}
                  echo ' <option value="'.$value['name'].'" '.$seledu.'>'.$value['name'].'</option>';
                }
                ?>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKartu" class="col-sm-4 col-form-label label-form">UNIVERSITAS*</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="universitas" class="form-control" value="$user->university?>">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKartu" class="col-sm-4 col-form-label label-form">FAKULTAS*</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="fakultas" class="form-control" value="$user->faculty?>">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKartu" class="col-sm-4 col-form-label label-form">PRODI*</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="prodi" class="form-control" value="$user->studyProgram?>">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKartu" class="col-sm-4 col-form-label label-form">TAHUN LULUS*</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="number" name="tahun_lulus" class="form-control" value="$user->graduationYear?>">
            </div>
          </div>
           
           
        </div><!--end group-49-->
      </div>
      <div class="col-lg-4"> 
        <div class="group-49">
          <div class="form-title">
            Data Kepegawaian
          </div> 
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">JABATAN</label>
            <div class="col-sm-8 form-field no-padding">
              <select class="form-control select jabatan" name="jabatan" required="required">
                <option value="">Select</option>
                <?php 
                foreach ($getallposition as $key => $value) {
                  $seljb='';
                  if($user->position==$value['name']){$seljb='selected="selected"';}
                  echo ' <option value="'.$value['name'].'" '.$seljb.'>'.$value['name'].'</option>';
                }
                ?>
              </select>
            </div>
          </div>
          
          <div class="form-group row">
            <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">TMT JABATAN</label>
            <div class="col-sm-8 form-field no-padding">
              <input  type="date" name="tmt_jabatan" class="form-date col-sm-12" class="form-control" value="$user->tmtPosition?>"> 
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">JABATAN STRUKTURAL</label>
            <div class="col-sm-8 form-field no-padding">
              <select class="form-control structuralposition" name="jabatan_struktural" required="required">
               <option value="">Select</option>
                <?php 
                foreach ($getallstructuralposition as $key => $value) {
                  $selst='';
                  if($user->structuralPosition==$value['name']){$selst='selected="selected"';}
                  echo ' <option value="'.$value['name'].'" '.$selst.'>'.$value['name'].'</option>';
                }
                ?>

              </select>
            </div>
          </div>
          <div class="form-group row">
            <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">TMT JABATAN STRUKTURAL</label>
            <div class="col-sm-8 form-field no-padding">
              <input  type="date" name="tmt_jabatan_struktural" class="form-date col-sm-12" class="form-control" value="$user->tmtStructuralPosition?>"> 
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">STATUS KEPEGAWAIAN</label>
            <div class="col-sm-8 form-field no-padding">
              <select class="form-control status_kepegawaian" name="status_kepegawaian" required="required">
                <option value="">Select</option>
                <?php 
                foreach ($getallemploymentstatus as $key => $value) {
                  $seles='';
                  if($user->employmentStatus==$value['name']){$seles='selected="selected"';}
                  echo ' <option value="'.$value['name'].'" '.$seles.'>'.$value['name'].'</option>';
                }
                ?>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">TMT STATUS KEPEGAWAIAN</label>
            <div class="col-sm-8 form-field no-padding">
              <input  type="date" name="tmt_status_kepegawaian" class="form-date col-sm-12" class="form-control" value="$user->tmtEmploymentStatus?>"> 
            </div>
          </div>
          <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">PANGKAT</label>
            <div class="col-sm-8 form-field no-padding">
              <select class="form-control rank" name="pangkat" required="required">
                <option value="">Select</option>
                <?php 
                foreach ($getallrank as $key => $value) {
                  $seles='';
                  if($user->rank==$value['name']){$seles='selected="selected"';}
                  echo ' <option value="'.$value['name'].'" '.$seles.'>'.$value['name'].'</option>';
                }
                ?>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">TMT PANGKAT</label>
            <div class="col-sm-8 form-field no-padding">
              <input  type="date" name="tmt_pangkat" class="form-date col-sm-12" class="form-control" value="$user->tmtRank?>"> 
            </div>
          </div> 
          <div class="form-group row">
                <label for="inputNama" class="col-sm-4 col-form-label label-form">MASA KERJA</label>
                 <div class="col-sm-8 form-field">
                  <div class="row">
                    <div class="col-sm-5"><input type="text" name="thn_masa_kerja" class="form-control" value="$user->yearOfService?>"></div>
                    <div class="col-sm-1">/</div>
                    <div class="col-sm-5"><input type="text" name="bulan_masa_kerja" class="form-control" value="$user->monthOfService?>"></div>
                  </div>
                   
                </div> 
              </div>

           <div class="form-group row">
            <label for="inputKTP" class="col-sm-4 col-form-label label-form">TEMPAT KERJA</label>
            <div class="col-sm-8 form-field no-padding">
              <select class="form-control" name="tempat_kerja">
                <option value="">Select</option> 
                <option value="Puskesmas" <?php if($user->workplace=='Puskesmas'){ echo 'selected="selected"';} ?>>Faskes</option>
                <option value="Desa/Kelurahan" <?php if($user->workplace=='Desa/Kelurahan'){ echo 'selected="selected"';} ?>>Desa/Kelurahan</option>
              </select>
            </div>
          </div>
           <div class="form-group row"> 
            <label for="inputKartu" class="col-sm-4 col-form-label label-form">DESKRIPSI TEMPAT KERJA</label>
            <div class="col-sm-8 form-field no-padding">
              <input type="text" name="deskripsi_tk" class="form-control" value="$user->workplaceDescription?>">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputTglLahir" class="col-sm-4 col-form-label label-form">MULAI KERJA*</label>
            <div class="col-sm-8 form-field no-padding">
              <input  type="date" name="mulai_kerja" class="form-date col-sm-12" class="form-control" value="$user->startWorking?>" data-date="" data-date-format="DD MMMM YYYY"> 
            </div>
          </div>

        </div><!--end group-49-->
      </div>
      <div class="col-lg-12 text-center">
        <input type="submit" name="SIMPAN" value="SIMPAN" class="btn-submit btn-large btn-kirim">
      </div>
      </form> 
      <div class="col-lg-10 offset-lg-1" style="padding-top: 20px;">
        <div class="message" style="display: none"> </div>
      </div>
    </div>
</div>  
<script type="text/javascript">
  function checkPost(action){
  var allData = $('#formpost').serializeArray();
  $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
  $('.btn-kirim').attr("disabled", true);

  $.post(action,allData, function(data, status){
    var result = JSON.parse(data); 
    if(result.message=='1'){  
      $('.message').html('<div class="alert alert-success">Data berhasil disimpan</div>').show(); 
    }else{
      $('.message').html(result.message).show(); 
    }
    $('.btn-kirim').attr("disabled", false);  
    
  });
  return false;
} 
</script>



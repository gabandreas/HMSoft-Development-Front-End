<x-template-adm-faskes></x-template-adm-faskes>
<div class="container">
    <form method="post" id="formpost" onsubmit="return checkPost(this.action)" action="adm-faskes/setting_jadwal/submit_setting_jadwal">
    @csrf
    <div class="row">
        <div class="col-lg-12 text-center">
            <h2 id="heading-dash" style="margin-top: -20px;">Setting Jadwal</h2>
        </div>
    </div>
    <div class="clearfix-45"></div>
    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table class="table table-striped HMS-table-style">
                    <thead class="thead-tosca text-center">
                    <tr>
                        <th scope="col">Nama Dokter</th>
                        <th scope="col">Poli</th>  
						<th scope="col">Senin</th>
					    <th scope="col">Selasa</th>
						<th scope="col">Rabu</th>
						<th scope="col">Kamis</th>
						<th scope="col">Jumat</th>
						<th scope="col">Sabtu</th> 
						<th scope="col">Minggu</th> 
                    </tr>
                    </thead>
                    <tbody class="text-center">
                        @if(!empty($data['dokter']))
                            @foreach($data['dokter'] as $row)

                            <tr>
                                <td class="align-middle">{{ $row['doctorName'] }}
                                    <input type="hidden" class="form-control" name="iddokter[]" value="{{$row['doctorId']}}">
                                    <input type="hidden" class="form-control" name="id[]" id="dokter_{{$row['doctorId']}}" value="0">
                                </td>
                                <td class="align-middle">{{ $row['poliName'] }}</td>
                                <td>
                                    <input type="time" class="form-control hari col-12" name="senin1[]" id="dokter_{{$row['doctorId']}}_monday1">
                                    <div class="col-12"><div class="no-padding mb-0">s/d</div></div>
                                    <input type="time" class="form-control hari col-12" name="senin2[]" id="dokter_{{$row['doctorId']}}_monday2">
                                </td>
                                <td>
                                    <input type="time" class="form-control hari col-12" name="selasa1[]" id="dokter_{{$row['doctorId']}}_tuesday1">
                                    <div class="col-12"><div class="no-padding mb-0">s/d</div></div>
                                    <input type="time" class="form-control hari col-12" name="selasa2[]" id="dokter_{{$row['doctorId']}}_tuesday2">
                                </td>
                                <td>
                                    <input type="time" class="form-control hari col-12" name="rabu1[]" id="dokter_{{$row['doctorId']}}_wednesday1">
                                    <div class="col-12"><div class="no-padding mb-0">s/d</div></div>
                                    <input type="time" class="form-control hari col-12" name="rabu2[]" id="dokter_{{$row['doctorId']}}_wednesday2">
                                </td>
                                <td>
                                    <input type="time" class="form-control hari col-12" name="kamis1[]" id="dokter_{{$row['doctorId']}}_thursday1">
                                    <div class="col-12"><div class="no-padding mb-0">s/d</div></div>
                                    <input type="time" class="form-control hari col-12" name="kamis2[]" id="dokter_{{$row['doctorId']}}_thursday2">
                                </td>
                                <td>
                                    <input type="time" class="form-control hari col-12" name="jumat1[]" id="dokter_{{$row['doctorId']}}_friday1">
                                    <div class="col-12"><div class="no-padding mb-0">s/d</div></div>
                                    <input type="time" class="form-control hari col-12" name="jumat2[]" id="dokter_{{$row['doctorId']}}_friday2">
                                </td>
                                <td>
                                    <input type="time" class="form-control hari col-12" name="sabtu1[]" id="dokter_{{$row['doctorId']}}_saturday1">
                                    <div class="col-12"><div class="no-padding mb-0">s/d</div></div>
                                    <input type="time" class="form-control hari col-12" name="sabtu2[]" id="dokter_{{$row['doctorId']}}_saturday2">
                                </td>
                                <td>
                                    <input type="time" class="form-control hari col-12" name="minggu1[]" id="dokter_{{$row['doctorId']}}_sunday1">
                                    <div class="col-12"><div class="no-padding mb-0">s/d</div></div>
                                    <input type="time" class="form-control hari col-12" name="minggu2[]" id="dokter_{{$row['doctorId']}}_sunday2">
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr><td colspan="10" align="center">Data tidak ditemukan</td></tr>
                    @endif

                    </tbody>
                </table>
            </div>
                        @if(!empty($dokter))
                            <div class="text-center">
                                <input type="submit" name="submit" class="btn btn-ijo" value="Simpan">
                            </div>
                        @endif
        <div class="col-lg-12">
		    <div class="message" style="display: none"> </div>
        </div>
    </div>
    </form>
</div>


<script type="text/javascript">
$(document).ready(function() { 
    url='/setting_jadwal_dokter';
	$.get(url, function(result, status){
		// console.log(result);
		if(result.length>0){
			for(i=0; i<result.length;i++){

				var suntxt=result[i].sunday;
	            var montxt=result[i].monday;
	            var tuetxt=result[i].tuesday;
	            var wedtxt=result[i].wednesday;
	            var thurstxt=result[i].thursday;
	            var fritxt=result[i].friday;
	            var sattxt=result[i].saturday;

 				var sun=suntxt.split('-');
	 			var mon=montxt.split('-');
	            var tue=tuetxt.split('-');
	            var wed=wedtxt.split('-');
	            var thurs=thurstxt.split('-');
	            var fri=fritxt.split('-');
	            var sat=sattxt.split('-');
	            // console.log(sat[0]);

				$("#dokter_"+result[i].doctorId).val(result[i].doctorScheduleId);
				$("#dokter_"+result[i].doctorId+"_sunday1").val(sun[0]);
				$("#dokter_"+result[i].doctorId+"_monday1").val(mon[0]);
				$("#dokter_"+result[i].doctorId+"_tuesday1").val(tue[0]);
				$("#dokter_"+result[i].doctorId+"_wednesday1").val(wed[0]);
				$("#dokter_"+result[i].doctorId+"_thursday1").val(thurs[0]);
				$("#dokter_"+result[i].doctorId+"_friday1").val(fri[0]);
				$("#dokter_"+result[i].doctorId+"_saturday1").val(sat[0]);
				$("#dokter_"+result[i].doctorId+"_sunday2").val(sun[1]);
				$("#dokter_"+result[i].doctorId+"_monday2").val(mon[1]);
				$("#dokter_"+result[i].doctorId+"_tuesday2").val(tue[1]);
				$("#dokter_"+result[i].doctorId+"_wednesday2").val(wed[1]);
				$("#dokter_"+result[i].doctorId+"_thursday2").val(thurs[1]);
				$("#dokter_"+result[i].doctorId+"_friday2").val(fri[1]);
				$("#dokter_"+result[i].doctorId+"_saturday2").val(sat[1]); 
			}
		}

	});
});
function checkPost(action){
	var allData = $('#formpost').serializeArray();

  	$('.message').html('<div class="alert alert-info">Please wait...</div>').show();
	$('.btn-kirim').attr("disabled", true);

	var cols = 0;  
	$(".hari").each(function(){
	       var val = $(this).val(); 
	       if (val!="") {
	            cols += 1
	       }          
	}) ;  
	// console.log(cols);
	if(cols == 0){
		$('.message').html('<div class="alert alert-danger">Data tidak diisi.</div>').show();
		$('.btn-kirim').attr("disabled", false);
	}else{
		$('.message').html('<div class="alert alert-info">Please wait...</div>').show();
		$('.btn-kirim').attr("disabled", true);
		$.post(action,allData, function(data, status){
		var result = JSON.parse(data); 
		if(result.message=='1'){   
		  $('.bd-ambilantrian').modal('show');
		   $('#modal_note').html('Pengaturan jadwal dokter berhasil disimpan');
		   $('#link_btn').html('<a href="#" class="btn btn-default" class="close" data-dismiss="modal" aria-label="Close">KEMBALI</a>');
		   $('.message').html('').hide(); 
		}else{
		  $('.message').html(result.message).show(); 
		}
		$('.btn-kirim').attr("disabled", false);  

		});
	}
  	return false;

		
}
</script>



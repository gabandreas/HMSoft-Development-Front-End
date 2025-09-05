    function getprov(){
       	var url = base_url+"/provkotkab/get_province";
 		$.get(url, function(data, status){
      	var result = JSON.parse(data); 
     	
     	// console.log(result); 

     	 
	      if(result!=''){
	        $.each(result,function(i ,val){
		      	 $('#prov-select').append('<option value="'+val.id+'">'+val.provinceName+'</option>');
		    });
	      }else{
	      	$('#prov-select').append('<option value="">Data Tidak Tersedia</option>');
	      }
	 
     	});
    }

	function get_kotkab(idprov){
		var kotkabname = $("#kotkab").val();
		var namaprov = $("#prov-select option:selected").text();
		$("#prov").val(namaprov);
		var csrfToken = $('meta[name="csrf-token"]').attr('content');
		var url = "/provkotkab/get_kotkab";
		$.post(url, {
			'_token': csrfToken,  // Kirim CSRF token
			'idprov': idprov
		}, function(data) {
			listkotkab = JSON.parse(data);
			$('#kotkab-select').empty();
			if (listkotkab != '') {
				$('#kotkab-select').append('<option value="">Pilih Kota/kabupaten</option>');
				$.each(listkotkab, function(i, p) {
					if (kotkabname == p.cityName) {
						$('#kotkab-select').append('<option value="'+p.id+'" selected="selected">'+p.cityName+'</option>');
						var idkotkab = $("#kotkab-select option:selected").val();
						get_kec(idkotkab);
					} else {
						$('#kotkab-select').append('<option value="'+p.id+'">'+p.cityName+'</option>');
					}
				});
			} else {
				$('#kotkab-select').append('<option value="">Data Tidak Tersedia</option>');
			}
		});
	}
	

	function get_kec(idkotkab){
	var kecname =$("#kecamatan").val();
	// console.log(idkotkab); 
 //         console.log(kecname); 
		var namakotkab=$("#kotkab-select option:selected").text();
		$("#kotkab").val(namakotkab);
        
    	var url = base_url+"provkotkab/get_kecamatan";
		$.post(url,{'idkotkab':idkotkab}, function(data){
	      
	      listkec = JSON.parse(data);
	      // console.log(data);
	      $('#kecselect').empty();
	      if(listkec!=''){
	      	 $('#kecselect').append('<option value="">Pilih Kecamatan</option>');
		      $.each(listkec,function(i ,p){
		      	if (kecname==p.subdistrictName) {
		      		// console.log(kecname+p.id+' '+p.subdistrictName);
		      	 $('#kecselect').append('<option value="'+p.id+'"selected="selected">'+p.subdistrictName+'</option>');
		      	var idkec=$("#kecselect option:selected").val();
		      	// console.log(idkec);
		      	get_kel(idkec);
		      	}else{
		      	  $('#kecselect').append('<option value="'+p.id+'">'+p.subdistrictName+'</option>');
		      	}
		      });
	      }else{
	      	 $('#kecselect').append('<option value="">Data Tidak Tersedia</option>');
	      }
	    });
	} 

	function get_kel(idkec){
	var kelname =$("#kelurahan").val();
         // console.log(kelname); 
		var namakec=$("#kecselect option:selected").text();
		$("#kecamatan").val(namakec);
        
    	var url = base_url+"provkotkab/get_kelurahan";
		$.post(url,{'idkec':idkec}, function(data){
	      
	      listkel = JSON.parse(data);
	      // console.log(data);
	      $('#kelselect').empty();
	      if(listkel!=''){
	      	 $('#kelselect').append('<option value="">Pilih Kelurahan</option>');
		      $.each(listkel,function(i ,p){
		      	if (kelname==p.villageName) {
		      		// console.log(kelname+p.id+' '+p.villageName);
		      	 $('#kelselect').append('<option value="'+p.id+'"selected="selected">'+p.villageName+'</option>');
		      	}else{
		      	  $('#kelselect').append('<option value="'+p.id+'">'+p.villageName+'</option>');
		      	}
		      });
	      }else{
	      	 $('#kelselect').append('<option value="">Data Tidak Tersedia</option>');
	      }
	    });
	} 

	function namakel(){
    var namakel=$("#kelselect  option:selected").text();
    
      $("#kelurahan").val(namakel);
   
  }  
  
function getkotkabname(){
		var namakotkab=$("#kotkab-select option:selected").text();
		$("#kotkab").val(namakotkab);
	}

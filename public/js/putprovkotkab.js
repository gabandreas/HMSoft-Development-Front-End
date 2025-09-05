
    function get_kotkab(idprov){
		var kotkabname =$("#kotkab").val();
         // console.log(kotkabname); 
		var namaprov=$("#prov-select option:selected").text();
        $("#prov").val(namaprov);
        
    	var url = base_url+"provkotkab/get_kotkab";
		$.post(url,{'idprov':idprov}, function(data){
	      
	      listkotkab = JSON.parse(data);
	      // console.log(data);
	      $('#kotkab-select').empty();
	      if(listkotkab!=''){
	      	 $('#kotkab-select').append('<option value="">Pilih Kota/kabupaten</option>');
		      $.each(listkotkab,function(i ,p){
		      	if (kotkabname==p.cityName) {
		      		console.log(kotkabname+p.id+' '+p.cityName);
		      	 $('#kotkab-select').append('<option value="' + p.id+ '"selected="selected">' + p.cityName + '</option>');
		      	}else{
		      	  $('#kotkab-select').append('<option value="' + p.id+ '">' + p.cityName + '</option>');
		      	}
		      });
	      }else{
	      	 $('#kotkab-select').append('<option value="">Data Tidak Tersedia</option>');
	      }
	    });
	}  

	function getkotkabname(){
		var namakotkab=$("#kotkab-select option:selected").text();
		$("#kotkab").val(namakotkab);
	}


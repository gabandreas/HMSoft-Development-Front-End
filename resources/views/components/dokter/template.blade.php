<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>HMSoft - Dokter</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css-dokter/dashboard.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('bootstrap/css/bootstrap.min.css')}}">
    <link rel="icon" href="/HMS-icon.png" type="image/png" sizes="16x16">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet" media="screen" />
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.13.0/css/all.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.min.css'>
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet" media="screen" />
     <link rel="stylesheet" type="text/css" href="{{ asset('css-dokter/custom.css')}}">
</head> 


<style>
a,
a:hover,
a:focus {
    color: inherit;
    text-decoration: none;
    transition: all 0.3s;
}

select.select-option:enabled {
  background: #fff;
}
select.select-option:disabled {
  background: #E1E8E8;
}

.text-tosca {
  /* color:  rgba(0, 173, 132, 0.8); */
  color: rgba(0, 173, 132, 1);
}

.btn-tosca{
  background-color: #4F8EFF !important;
  color: #FFF;
  -webkit-text-stroke: 1.00px rgba(0, 0, 0, 0);
  font-size: 16.00px; 
  font-style: normal;
  font-family: source-sans-pro_regular, Arial;
  margin-right: 10px;
  border: 2px solid #4F8EFF !important; 
}
.btn-tosca:hover {
  text-decoration: none;
  color: #333333;
}

.btn-default.active{
  color: white;
  background-color: rgba(0, 173, 132, 1) !important;
  border: 2px solid rgba(0, 173, 132, 1) !important; 
}

dd {
  margin: 0;
  display: inline;
}

dt {
  display: inline-block;
  margin: 0 5px 5px 0;
}

dd:after {
  content: '\a';
  white-space: pre;
}


select.form-control.select-option, option.option{
  box-sizing: border-box;
  -ms-transform: rotate(0.00deg);
  -webkit-transform: rotate(0.00deg);
  transform: rotate(0.00deg);
  -ms-transform-origin: center;
  -webkit-transform-origin: center;
  transform-origin: center;
  opacity: 1;
  cursor: default;
  margin-top: 0.00px;
  margin-right: 0.00px;
  margin-bottom: 0.00px;
  margin-left: 0.00px;
  padding-top: 0.00px;
  padding-right: 0.00px;
  padding-bottom: 0.00px;
  padding-left: 0.00px;
  background-color: rgba(255, 255, 255, 1);
  border-bottom-color: rgba(228, 228, 228, 1);
  border-bottom-style: solid;
  border-bottom-width: 1.50px;
  border-left-color: rgba(228, 228, 228, 1);
  border-left-style: solid;
  border-left-width: 1.50px;
  border-right-color: rgba(228, 228, 228, 1);
  border-right-style: solid;
  border-right-width: 1.50px;
  border-top-color: rgba(228, 228, 228, 1);
  border-top-style: solid;
  border-top-width: 1.50px;
  border-radius: 5px;
  box-shadow: none;
  font-size: 14.00px; 
  font-style: normal;
  font-family: source-sans-pro_regular, Arial;
  line-height: 42.00px;
  height: 40px;
  padding-left: 10px;
}

.slider {
  width: 100%;
  text-align: center;
  overflow: hidden;
}

.slides {
  display: flex;
  
  overflow-x: auto;
  scroll-snap-type: x mandatory;
  
  scroll-behavior: smooth;
  -webkit-overflow-scrolling: touch;
 
  /*
  scroll-snap-points-x: repeat(300px);
  scroll-snap-type: mandatory;
  */
}
.slides::-webkit-scrollbar {
  width: 10px;
  height: 10px;
}
.slides::-webkit-scrollbar-thumb {
  background: rgba(0, 173, 132, 1);
  border-radius: 10px;
}
.slides::-webkit-scrollbar-thumb:hover {
  background: rgba(0, 173, 132, 0.8);
  border-radius: 10px;
  width: 10px;
}
.slides::-webkit-scrollbar-track {
  background: transparent;
}
.slides > div {
  scroll-snap-align: start;
  flex-shrink: 0;
  width: 100%;
  height: 100%;
  margin-right: 50px;
  border-radius: 10px;
  background: none;
  transform-origin: left center;
  transform: scale(1);
  transition: transform 0.5s;
  position: relative;
  /* display: flex; */
  justify-content: center;
  /* align-items: center; */
  /* font-size: 100px; */
}
/* .slides > div:target {
  transform: scale(0.8);
} */


.slider > a {
  display: inline-flex;
  /* width: 1.5rem;
  height: 1.5rem; */
  /* background: white; */
  text-decoration: none;
  align-items: center;
  justify-content: center;
  border: none;
  border-radius: 30px;
  margin: 0 0 0.5rem 0;
  position: relative;
}
.slider > a:active {
  top: 1px;
}
.slider > a:focus {
  background: #000;
}

/* Don't need button navigation */
/* @supports (scroll-snap-type) {
  .slider > a {
    display: none;
  }
} */

/* custom-scroll
*  https://gist.github.com/flekschas/a817fd1a67aaca511964
*  not worked on firefox
*/
::-webkit-scrollbar {
    width: 14px;
    /* height: 0; */
}
::-webkit-scrollbar-thumb {
    height: 6px;
    border: 4px solid rgba(0, 0, 0, 0);  
    background-clip: padding-box;
    -webkit-border-radius: 10px;
    background-color: #9f9f9f;
    -webkit-box-shadow: inset 0 0 0 1px rgba(0, 0, 0, 0.025);
}
::-webkit-scrollbar-button {
    width: 0;
    height: 0;
    display: none;
}
::-webkit-scrollbar-corner {
    background-color: transparent;
}

::-webkit-scrollbar-track {
  background: #fff; 
}

::-webkit-scrollbar-thumb:hover {
    height: 6px;
    border: 4px solid rgba(0, 0, 0, 0); 
    background-clip: padding-box;
    -webkit-border-radius: 10px;
    background-color: rgba(0, 173, 132, 1);
    -webkit-box-shadow: inset 0 0 0 1px rgba(0, 0, 0, 0.025);
}

/* end custom-scroll */
</style>

<body>  
  
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> -->
  <!-- <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script> -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4-4.1.1/dt-1.10.18/datatables.min.css" />

  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

  <!-- <script src="bootstrap/js/jquery-3.3.1.min.js"></script> -->
  <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
  <script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  
  <script type="text/javascript">
    var BASE_URL = "";
    var Broadcast = {
            POST : "",
            BROADCAST_URL : "",
            BROADCAST_PORT : "",
            };
  </script> 
  <script type="text/javascript">
      $(function() {
      $('[data-toggle="tooltip"]').tooltip();
      // console.log('test');
    })
  </script>
  <script type="text/javascript" src="{{ asset('/app/Connection2.js')}}"></script>




<nav class="navbar navbar-light navbar-expand-md navigation-clean-button" id="navbar" style="padding-top: 16px; background-color: #ffffffe0; z-index: 1; position: fixed; backdrop-filter: blur(2px); width: 100%;">
  <div class="container"><a class="navbar-brand" href="dokter/home" style="background-image: url('/img/Color.png?h=e8ae59085cc5483843a8c634fca5ba27');width: 146px;height: 44px;background-repeat: no-repeat;margin-bottom: 0px;background-size: contain;"></a><button data-toggle="collapse" class="navbar-toggler" data-target="#navcol-1"><span class="sr-only">Toggle navigation</span><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navcol-1">
      <ul class="nav navbar-nav mx-auto">
        <li class="nav-item" role="presentation">
          <a class="nav-link nav-hms-style" href="/dashboard">Dashboard</a>
        </li>
        <li class="nav-item" role="presentation">
          <a class="nav-link nav-hms-style" href="/dokter/home">Home</a>
        </li>
        <li class="nav-item" role="presentation">
          <a class="nav-link nav-hms-style" href="/dokter/setting_rm">Rekam Medis</a>
        </li>
        <li class="nav-item dropdown">
          <a class="dropdown-toggle nav-link nav-hms-style" data-toggle="dropdown" aria-expanded="false" id="link-setting" href="#">Pemeriksaan</a>
          <div class="dropdown-menu" role="menu">
              <a class="dropdown-item" href="/dokter/rawat_jalan">Rawat Jalan</a>
              <ul class="nav-item dropdown">
                  <a href="#" class="nav-link dropdown-toggle ml-1 sub-dropdown" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true">Riwayat Pemeriksaan</span><span class="caret"></span></a>
                  <div class="dropdown-menu user-account">
                    <a class="dropdown-item" href="/dokter/riwayat_rawatjalan">Rawat Jalan</a>
                  </div>
              </ul>
          </div>
        </li>
      </ul>

      <div class="dropdown">
        <a href="#" class="nav-link dropdown-toggle profile-dropdown" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true">
          <span class="username">
          @if (strlen(session('username')) < 10)
            <span style="padding-left:10px; padding-right:30px;">{{ session('username') }}</span>
        @else
            {{ session('username') }}
        @endif
          </span>
          <span class="caret"></span>
        </a>
        <div class="dropdown-menu user-account">
          <a class="dropdown-item" href="dokter/home/profile">Profile</a>
          <a class="dropdown-item" href="dokter/user/gantipass">Ganti Password</a>
          <a class="dropdown-item" href="dokter/home/logout">Logout</a>
        </div>
      </div>
      <img src="/css/assets/icons/username-icon.png" class="icon-username">

    </div>
  </div>
</nav>

<!-- Modal -->
<div class="modal fade modal-ganti-pass" id="gantipassModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><i class="fa fa-times"></i></span>
                </button>
                <h4 class="modal-title">Ganti Password</h4>
                <form action="($this->globals->parent_url_dokter() . 'user/update_password'); " method="POST" onsubmit="return checkForm(this.action)">
                    <div class="form-group" id="messages" style="display: none">
                    </div>
                    <div class="form-group row">
                        <label for="password_lama" class="col-sm-4 col-form-label label-form no-padding">Password Lama</label>
                        <div class="col-sm-8 form-field no-padding">
                            <input type="password" name="password_lama" id="password_lama" class="form-control" placeholder="Input Password Lama" required />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="password_baru" class="col-sm-4 col-form-label label-form no-padding">Password Baru</label>
                        <div class="col-sm-8 form-field no-padding">
                            <input type="password" name="password_baru" id="password_baru" class="form-control" placeholder="Input Password Baru" required />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="konfirmasi_password" class="col-sm-4 col-form-label label-form no-padding">Konfirmasi Password</label>
                        <div class="col-sm-8 form-field no-padding">
                            <input type="password" name="konfirmasi_password" id="konfirmasi_password" class="form-control" placeholder="Input Kembali Password Baru" required />
                        </div>
                    </div>
                    <div class="col-lg-12 text-center form-footer">
                        <a href="#" class="btn btn-secondary mb-1" data-dismiss="modal">BATALKAN</a>
                        <input type="submit" name="SUBMIT" value="GANTI PASSWORD" class="btn-submit">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<style>
#btnTop {
  display: none;
  position: fixed;
  font-size: 18pt;
  bottom: 50px;
  right: 30px;
  border: none;
  outline: none;
  background-color: rgba(0, 173, 132, 1);
  color: white;
  cursor: pointer;
  padding: 10px 15px 10px 15px;
  border-radius: 50%;
  z-index: 99;
}

#btnTop:hover {
  background-color: #555;
}

#btnTopModal {
  /* display: none; */
  position: fixed;
  font-size: 18pt;
  bottom: 50px;
  right: 30px;
  border: none;
  outline: none;
  background-color: #00DF98;
  color: white;
  cursor: pointer;
  padding: 10px 17px 10px 17px;
  border-radius: 50%;
  z-index: 2000;
}

#btnTopModal:hover {
  background-color: #00CB8A;
}

#btnvcall {
  /* display: none; */
  position: fixed;
  font-size: 18pt;
  bottom: 115px;
  right: 30px;
  border: none;
  outline: none;
  background-color: rgba(0, 173, 132, 1);
  color: white;
  cursor: pointer;
  padding: 10px 15px 10px 15px;
  border-radius: 50%;
  z-index: 2000;
}


#btnvcall:hover {
  background-color: #555;
}

#btnchat {
  /* display: none; */
  position: fixed;
  font-size: 18pt;
  bottom: 185px;
  right: 30px;
  border: none;
  outline: none;
  background-color: rgba(0, 173, 132, 1);
  color: white;
  cursor: pointer;
  padding: 10px 15px 10px 15px;
  border-radius: 50%;
  z-index: 2000;
}


#btnchat:hover {
  background-color: #555;
}



* {
  box-sizing: border-box;
}

.fab-wrapper {
  position: fixed;
  bottom: 3rem;
  right: 3rem;
}
.fab-checkbox {
  display: none;
}
.fab {
  position: absolute;
  bottom: -1rem;
  right: -1rem;
  width: 4rem;
  height: 4rem;
  background: blue;
  border-radius: 50%;
  background: #126ee2;
  box-shadow: 0px 5px 20px #81a4f1;
  transition: all 0.3s ease;
  z-index: 1;
  border-bottom-right-radius: 6px;
  border: 1px solid #0c50a7;
}

.fab:before {
  content: "";
  position: absolute;
  width: 100%;
  height: 100%;
  left: 0;
  top: 0;
  border-radius: 50%;
  background-color: rgba(255, 255, 255, 0.1);
}
.fab-checkbox:checked ~ .fab:before {
  width: 90%;
  height: 90%;
  left: 5%;
  top: 5%;
  background-color: rgba(255, 255, 255, 0.2);
}
.fab:hover {
  background: #2c87e8;
  box-shadow: 0px 5px 20px 5px #81a4f1;
}

.fab-dots {
  position: absolute;
  height: 8px;
  width: 8px;
  background-color: white;
  border-radius: 50%;
  top: 50%;
  transform: translateX(0%) translateY(-50%) rotate(0deg);
  opacity: 1;
  animation: blink 3s ease infinite;
  transition: all 0.3s ease;
}

.fab-dots-1 {
  left: 15px;
  animation-delay: 0s;
}
.fab-dots-2 {
  left: 50%;
  transform: translateX(-50%) translateY(-50%);
  animation-delay: 0.4s;
}
.fab-dots-3 {
  right: 15px;
  animation-delay: 0.8s;
}

.fab-checkbox:checked ~ .fab .fab-dots {
  height: 6px;
}

.fab .fab-dots-2 {
  transform: translateX(-50%) translateY(-50%) rotate(0deg);
}

.fab-checkbox:checked ~ .fab .fab-dots-1 {
  width: 32px;
  border-radius: 10px;
  left: 50%;
  transform: translateX(-50%) translateY(-50%) rotate(45deg);
}
.fab-checkbox:checked ~ .fab .fab-dots-3 {
  width: 32px;
  border-radius: 10px;
  right: 50%;
  transform: translateX(50%) translateY(-50%) rotate(-45deg);
}

@keyframes blink {
  50% {
    opacity: 0.25;
  }
}

.fab-checkbox:checked ~ .fab .fab-dots {
  animation: none;
}

.fab-wheel {
  position: absolute;
  bottom: 0;
  right: 0;
  border: 1px solid #;
  width: 10rem;
  height: 10rem;
  transition: all 0.3s ease;
  transform-origin: bottom right;
  transform: scale(0);
}

.fab-checkbox:checked ~ .fab-wheel {
  transform: scale(1);
}
.fab-action {
  position: absolute;
  background: #0f1941;
  width: 3rem;
  height: 3rem;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: White;
  box-shadow: 0 0.1rem 1rem rgba(24, 66, 154, 0.82);
  transition: all 1s ease;

  opacity: 0;
}

.fab-checkbox:checked ~ .fab-wheel .fab-action {
  opacity: 1;
}

.fab-action:hover {
  background-color: #f16100;
}

.fab-wheel .fab-action-1 {
  right: -1rem;
  top: 0;
}

.fab-wheel .fab-action-2 {
  right: 3.4rem;
  top: 0.5rem;
}
.fab-wheel .fab-action-3 {
  left: 0.5rem;
  bottom: 3.4rem;
}
.fab-wheel .fab-action-4 {
  left: 0;
  bottom: -1rem;
}


</style>

<button onclick="topFunction()" id="btnTop" title="Go to top"> <i class="fa fa-arrow-up"></i> </button>

<!-- <button id="btnTopModal" class="scroll-modal-top text-dark" title="Go to top"> <i class="fa fa-arrow-up"></i> </button> -->

<div class="rectangle-20" style="z-index:10;">
	<div class="row">
		<div class="col-lg-12">
			<!-- <marquee>
				<?php
				if (!empty($runtxt)) {
					$i = 1;
					foreach ($runtxt as $row) {
						// print_r($row);
						$poliId = $row->poliId;
						$poliName = $row->poliName;
						$totalantrian = $row->total;
						$doctorSchedule = $row->doctorSchedule;
				
						if(!empty($poliName) || !empty($totalantrian))
						{
							?>
								<ul class="marqueez"> -->
									<!-- <li>- Antrian Poli <?= !empty($poliName) ? $poliName : '-' ?> : <?= !($totalantrian) ? $totalantrian : '-'; ?></li> -->
									<!-- <li>- Antrian Poli <?= $poliName; ?> : <?= $totalantrian; ?></li>
								</ul>
							<?php
						}
					}
				} else {
					echo '<ul class="marqueez"> <li class="text-danger"> Tidak terdapat data count antrian poli! </li> </ul>';
				}
				?>
			
			</marquee> -->
		</div>
	</div>
</div>

<!-- <script src="assets/bootstrap/js/jquery-3.3.1.slim.min.js"></script> -->
<script src="{{ asset('bootstrap/js/popper.min.js')}}"></script>
<script src="{{ asset('bootstrap/js/bootstrap.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.8.0"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script> -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.all.min.js"></script>


<script>
var mybutton = document.getElementById("btnTop");
window.onscroll = function() {scrollFunction()};

function scrollFunction() {
  if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
    mybutton.style.display = "block";
  } else {
    mybutton.style.display = "none";
  }
}
function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}

$(".scroll-modal-top").click(function() {
    $(".modal-pemeriksaan").scrollTop(0);
});
</script>

<!-- idle timer -->
<script>
var idleTime = 0;
setInterval(function(){timerIncrement()}, 60000);
$(this).mousemove(function(a) {idleTime = 0});
$(this).keypress(function(a) {idleTime = 0});
	function timerIncrement() {
		idleTime = idleTime + 1;
		// console.log(idleTime);
		if (idleTime >180) {
			forcetimeout()
		}
	}
	function forcetimeout() {
		var x = "";
		x = "dokter/home/logout";
		$(location).attr('href', x);
	}
</script>

<!-- showform & checkform update_password -->
<script>
function ShowForm(title, param) {  
	$("#form-popup").trigger("reset");
	$('#modal-popup').modal('show');
	$('#popup-title').html(title);
	$('#modal-body').html('Loading...'); 
	url="dokter/"+param;
	$.get(url, function(data, status)
    {
		var result = JSON.parse(data); 		 
		$('#form-popup').attr('action', result.action);
		$('#modal-body').html(result.body);
		$('#modal-footer').html(result.footer); 
		//$('#form-popup').append('{{csrf_field()}}');
		$('#messages').hide(); 
	});
}

function checkForm(action){
	var allData = $('#form-popup').serializeArray();
	$('#messages').html('<div class="alert alert-info">Please wait...</div>').show();
	$('.btn-kirim-popup').attr("disabled", true);

	// $.post(action,allData, function(data, status) {
	// 	var result = JSON.parse(data); 
	// 	if(result.message=='1'){  
	// 		$('#messages').html('<div class="alert alert-success">Data berhasil disimpan</div>').show(); 
    //         setTimeout(function(){ location.reload(); }, 2000);
	// 	}else{
	// 		$('#messages').html(result.message).show(); 
	// 	}
	// 	$('.btn-kirim-popup').attr("disabled", false);	
	// });
	// return false;
} 

let idleTime = 0;
    const maxIdleTime = 10 * 60 * 1000; 

    const resetIdleTimer = () => {
        // console.log('Activity detected, resetting idle timer...');
        idleTime = 0;
    };

    const logoutUser = () => {
        // console.log('Logging out due to inactivity...');
        fetch('/logout', { 
            method: 'POST',
            headers: { 
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            } 
        }).then(() => {
            window.location.href = '/login'; // Redirect ke halaman login
        });
    };

    ['mousemove', 'keydown', 'click', 'scroll'].forEach(event => {
        window.addEventListener(event, resetIdleTimer);
    });

    setInterval(() => {
        idleTime += 1000; 
        console.log("Idle Time: ", idleTime);
        if (idleTime >= maxIdleTime) {
            logoutUser();
        }
    }, 1000);
</script>


</body>


<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>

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
</script>
</body>
</html>

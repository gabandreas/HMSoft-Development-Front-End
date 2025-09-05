<x-farmasi.template/>
<div class="container">
    <div class="row">
				<div class="col text-center">
					<h2 id="heading-dash">Farmasi</h2>
				</div>
			</div>
            <div class="clearfix-45"></div>
			<div class="rectangle-11"> 
				<div class="row">  
					<div class="col-lg-12">
						<div class="row">  
							<div class="col-md-6 col-lg-6 mx-auto">
								<a class="farmasi-a" href="/farmasi/resep_rawat_jalan">
									<div class="box-info-farmasi box-info-level-1">
										<div class="row">
											<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
												<img src="/farmasi/assets/icons/antrian.svg" style="width: 45px; height: 40px;">
												<div class="bold-text mt-3">Jumlah Antrian</div>
											</div>
											<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
												<div class="antrian-nomor">{{$data['jml_antrian']}}</div>
											</div>
										</div>
									</div>
								</a>
							</div>
						</div>
						<div class="row"> 
							<div class="col-md-6 col-lg-6 mx-auto">
								<div class="box-info-farmasi box-info-level-2">
									<div class="row">
										<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
											<img src="/farmasi/assets/icons/layani.svg" style="width: 45px; height: 40px;">
											<div class="bold-text mt-3">Jumlah Antrian Yang Dilayani </div>
										</div>
										<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
											<div class="antrian-nomor">{{$data['jml_antrian_dilayani']}}</div>
										</div>
									</div> 
								</div>
							</div>
						</div>
							<!-- <div class="col-md-6 col-lg-4">
								<div class="box-info-farmasi box-info-level-3">
									<div class="row">
										<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
											<div class="slim-text">JUMLAH OBAT</div>
											<div class="bold-text">RAWAT INAP </div>
										</div>
										<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6"> 
										
											<div class="antrian-nomor">$jml_obat_ranap</div>
										</div>
									</div> 
									<div class="row">
										<div class="col-lg-12 img-farmasi-home"> 
											<img src="assets/farmasi/assets/icons/rawatinap.png" style="width: 100px;height: 100px">
										</div>
									</div>
								</div>
							</div> -->
					</div>
				</div>  <!--end row-->
  	
	    	</div><!--end rectangle-11-->
		</div><!--end dashboard-background-dashboard-->
		 
	</div> 
</div> 
</div>
<!-- <script src="assets/bootstrap/js/jquery-3.3.1.min.js"></script> -->
<script src="assets/bootstrap/js/popper.min.js"></script>
<script src="assets/bootstrap/js/bootstrap.min.js"></script>

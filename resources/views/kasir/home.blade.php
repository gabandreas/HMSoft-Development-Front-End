<x-kasir.template/>
<div class="container">
    <div class="row">
        <div class="col text-center">
            <h2 id="heading-dash" class="HMS-B-font">Kasir</h2>
         </div>
    </div>
    <div class="clearfix-45"></div>
        <div class="rectangle-11"> 
	        <div class="row">  
                <div class="col-lg-4">
                    <div class="group-48 box-info-level-2"> 
                        <div class="row">
                            <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6">
                                <div class="slim-text">Jumlah Pasien</div>
                                <div class="bold-text">Rawat Jalan</div>
                            </div>
                            <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6 text-right">
                                <span class="antrian-nomor">{{$jumlah_rajal[0]?? 'N/A'}} </span>
                            </div>
                        </div>								 
                    </div>
		        </div>
		        <div class="col-lg-4">
			        <div class="group-48 box-info-level-3"> 
				        <div class="row">
                            <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6">
                    	        <div class="slim-text">Jumlah Pasien Keluar</div>
                                    <div class="bold-text">Rawat Jalan</div>
                            </div>
                            <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6 text-right">
                                <span class="antrian-nomor">{{$jumlah_keluar_rajal?? 'N/A'}}</span>
                            </div>
                        </div>
			        </div>
		        </div>  
		        <div class="col-lg-4">
			        <div class="group-48 box-info-level-4"> 
				        <div class="row">
                            <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6">
                    	        <div class="slim-text">Jumlah</div>
                                    <div class="bold-text">Pasien Bayar</div>
                            </div>
                            <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6 text-right">
                                <span class="antrian-nomor">{{$jumlah_pasbar?? 'N/A'}}</span>
                            </div>
                        </div>
                    </div>
                </div>
		        <div class="col-12 row" style="padding-top: 45px !important;">
			        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6"> 
				        <div class="group-49"> 
					        <div class="row">
						        <h6 class="col-6 color-gray HMS-font">Jumlah Penerimaan</h6>
					        </div>
					    <div class="row">
						    <h4 class="col-6 color-black HMS-B-font">Bulan Ini</h4>
					    </div>
					    <hr>
					    <div style="height: 400px;">
						    <canvas id="myChart"></canvas>
					    </div>
				    </div>
			    </div>
			    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
				    <div class="group-49"> 
					    <div class="row">
						    <h6 class="col-6 color-gray HMS-font">Jumlah Pasien</h6>
					    </div>
					    <div class="row">
						    <h4 class="col-6 color-black HMS-B-font">Rawat Jalan</h4>
					    </div>
					    <hr>
					    <div style="height: 400px;">
						    <canvas id="myChart_rj"></canvas>
					    </div>
				    </div>
			    </div>
		    </div>
	    </div> 
    </div>
</div>
		 
 
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/chart.js@3.0.0/dist/chart.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
<script>
var user_minggu = @json($dg_user_minggu);
var dg_user_total = @json($dg_user_total);

user_total = [];
for(i = 0; i < dg_user_total.length; i++){
  user_total.push(parseInt(dg_user_total[i]));
}

var ctx = document.getElementById('myChart').getContext('2d');
var myChart = new Chart(ctx, {
	type: 'bar',
	data: {
		labels: user_minggu,
		datasets: [
		{
			backgroundColor: "#00DF98",
			borderColor: "#00DF98",
			borderWidth: 2,
			borderRadius: 5,
			data: user_total,
			datalabels: {
			color: "white",
			backgroundColor: "#00DF98",
			borderColor: "#00DF98",
			borderWidth: 15,
			borderRadius: 2,
			anchor: "end",
			align: "top",
			offset: 10
			}
		}]
  	},
	plugins: [ChartDataLabels],
	options: {
		maintainAspectRatio: false,
		plugins: {
			tooltip: {
				enabled: false
			},
			legend: { 
				display: false 
			},
			datalabels: {
				formatter: (value, context) => {
					return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(value)
				}
			}
		},
		scales:{
			x:{
				beginAtZero: true,
				grid:{
					display: false
				}
			},
			y:{
				ticks: {
					callback: (value, index, values) => {
						return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(value)
					}
				},
				grid:{
					borderDash: [8, 8]
				},
				grace: "10%"
			}
		}
	}
});

var user_rajal = @json($dg_rajal_minggu);
var user_total_rajal = @json($dg_rajal_total);

background_color        = [];
label_background_color  = [];
for(i = 0; i < user_total_rajal.length; i++){
	if(i == user_total_rajal.length - 1){
		background_color.push("#A175FF");
		label_background_color.push("#A175FF");
	}else{
		background_color.push("#E6FCF5");
		label_background_color.push("#A175FF");
	}
}

var ctx = document.getElementById('myChart_rj').getContext('2d');
var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: user_rajal,
       	datasets: [
        {
			// label:'Pasien Poli',
			backgroundColor: background_color,
			borderColor: background_color,
			hoverBackgroundColor: "#A175FF",
			hoverBorderColor: "#A175FF",
			borderWidth: 2,
			borderRadius: 5,
			data: user_total_rajal,
			datalabels: {
				color: "white",
				backgroundColor: label_background_color,
				borderColor: label_background_color,
				borderWidth: 15,
				borderRadius: 2,
				anchor: "end",
				align: "top",
				offset: 10
			}
        }
      ]
    },
	plugins: [ChartDataLabels],
    options: {
		maintainAspectRatio: false,
		plugins: {
			tooltip: {
				enabled: false
			},
			legend: { 
				display: false 
			},
			datalabels: {
				display: function(context){
					if(context.dataset.backgroundColor[context.dataIndex] == "#A175FF"){
						return true;
					}else{
						context.dataset.backgroundColor[context.dataIndex] = "#E6FCF5";
						return context.active ? true : false;
					}
				},
				formatter: (value, context) => {
					if(context.active == true){
						return value;
					}else if(context.active == false){
						if(context.dataset.backgroundColor[context.dataIndex] == "#A175FF"){
							return value;
						}else{
							context.dataset.backgroundColor[context.dataIndex] = "#E6FCF5";
							return "";
						}
					}
				}
			}
		},
		scales:{
			x:{
				beginAtZero: true,
				grid:{
					display: false
				}
			},
			y:{
				grid:{
					borderDash: [8, 8]
				},
				grace: "10%"
			}
		},
		onClick: (event, elements, chart) => {
			if (elements[0]) {  
				const i = elements[0].index;
				background_color = [];
				for(j = 0; j < user_total_rajal.length; j++){
					if(i == j){
						background_color.push("#A175FF");
					}else{
						background_color.push("#E6FCF5");
					}
				}                
				chart.data.datasets[0].backgroundColor = background_color;
				chart.data.datasets[0].borderColor = background_color;
			}
			chart.update();
		}
    }
});


</script> 
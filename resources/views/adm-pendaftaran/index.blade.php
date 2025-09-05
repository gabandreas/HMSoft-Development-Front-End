<x-adm-pendaftaran.template/>
<div class="container">
    <div class="row">
        <div class="col text-center">
            <h2 id="heading-dash" class="HMS-B-font">Pendaftaran</h2>
        </div>
    </div>
    <div class="clearfix-45"></div>
        <div class="rectangle-11">
            <div class="row"> 
        

               

        <div class="col-12 row" style="padding-top: 45px !important;">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6"> 
                <div class="group-49"> 
                    <div class="row">
                        <h6 class="col-6 color-gray HMS-font">Pendaftaran</h6>
                        <h6 class="col-6 color-gray HMS-font text-right">{{date("Y")}}</h6>
                    </div>
                    <div class="row">
                        <h4 class="col-6 color-black HMS-B-font">Bulan Ini</h4>
                        <h4 class="col-6 color-black HMS-B-font text-right" id="total_pendaftaran"></h4>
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
                        <h6 class="col-6 color-gray HMS-font">Pasien Poli</h6>
                        <h6 class="col-6 color-gray HMS-font text-right">{{date("Y")}}</h6>
                    </div>
                    <div class="row">
                        <h4 class="col-6 color-black HMS-B-font">Bulan Ini</h4>
                        <h4 class="col-6 color-black HMS-B-font text-right" id="total_pasien"></h4>
                    </div>
                    <hr>
                    <div style="height: 400px;">
                        <canvas id="cartPoli"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade bd-ambilantrian" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
    <div class="modal-content"> 
        <div class="modal-body"> 
            <h4 class="text-center">Antrian Online</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa fa-times"></i></span>
            </button>  
            	<!-- <a class="btn btn-default btn-lg btn-pendaftaran" href="adm-pendaftaran/pendaftaran/pasien">PENDAFTARAN PASIEN</a> -->
            	<a class="btn btn-default btn-lg btn-pendaftaran" href="adm-pendaftaran/pendaftaran/antrian_poli">PENDAFTARAN ANTRIAN</a>
            	<a class="btn btn-default btn-lg btn-pendaftaran" href="adm-pendaftaran/rawatinap/index">PENDAFTARAN RAWAT INAP</a> 
      </div> 
    </div>
  </div>
</div>
</div>

<!-- <script src="bootstrap/js/jquery-3.3.1.min.js"></script> -->
<script src="bootstrap/js/popper.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/chart.js@3.0.0/dist/chart.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
<script>

var month_regist = @json($responses['month_regist']);
var week_regist = @json($responses['week_regist']);
var total_dilayani = @json($responses['total_dilayani']);
var total_batal_berobat = @json($responses['total_batal_berobat']);

total_pendaftaran = parseInt(total_dilayani) + parseInt(total_batal_berobat);

$("#total_pendaftaran").html(total_pendaftaran);

console.log(total_dilayani);
console.log(total_batal_berobat);

// background_color_green        = [];
// label_background_color_green  = [];
// background_color_purple        = [];
// label_background_color_purple  = [];
// for(i = 0; i < total_dilayani.length; i++){
//     background_color_green.push("#00DF98");
//     label_background_color_green.push("#00DF98");
// }

// for(i = 0; i < total_batal_berobat.length; i++){
//     background_color_purple.push("#A175FF");
//     label_background_color_purple.push("#A175FF");
// }

var ctx = document.getElementById('myChart').getContext('2d');
var myChart = new Chart(ctx, {
    type: 'bar',
    data: 
    {
        labels:["Pendaftaran"],
        datasets: [
        {
            label: "Dilayani",
            backgroundColor: "#00DF98",
            borderColor: "#00DF98",
            borderWidth: 2,
            borderRadius: 5,
            data:[total_dilayani],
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
        },
        {
            label: "Batal Berobat",
        	backgroundColor: "#A175FF",
            borderColor: "#A175FF",
            borderWidth: 2,
            borderRadius: 5,
            data:[total_batal_berobat],
            datalabels: {
                color: "white",
                backgroundColor: "#A175FF",
                borderColor: "#A175FF",
                borderWidth: 15,
                borderRadius: 2,
                anchor: "end",
                align: "top",
                offset: 10
            }
        },
        ]
    },
    plugins: [ChartDataLabels],
    options:{
        maintainAspectRatio: false,
        plugins: {
            tooltip: {
                enabled: false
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
        }
    },
});

var poli = @json($responses['poli']);
var total = @json($responses['total']);

total_pasien = 0;
for(i = 0; i<total.length; i++){
    total_pasien += total[i];
}

$("#total_pasien").html(total_pasien);

max = Math.max(...total);
index = total.indexOf(max);

background_color        = [];
label_background_color  = [];
for(i = 0; i < total.length; i++){
	if(i == index){
		background_color.push("#00DF98");
		label_background_color.push("#00DF98");
	}else{
		background_color.push("#E6FCF5");
		label_background_color.push("#00DF98");
	}
}

var ctx = document.getElementById('cartPoli').getContext('2d');
var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: poli,
       	datasets: [
        {
			backgroundColor: background_color,
			borderColor: background_color,
			hoverBackgroundColor: "#00DF98",
			hoverBorderColor: "#00DF98",
			borderWidth: 2,
			borderRadius: 5,
			data: total,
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
					if(context.dataset.backgroundColor[context.dataIndex] == "#00DF98"){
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
						if(context.dataset.backgroundColor[context.dataIndex] == "#00DF98"){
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
				for(j = 0; j < total.length; j++){
					if(i == j){
						background_color.push("#00DF98");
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

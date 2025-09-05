            
			<x-template-adm-faskes></x-template-adm-faskes>
			<div class="container">
			<div class="row">
				<div class="col text-center">
					<h2 id="heading-dash" class="HMS-B-font">Faskes</h2>
				</div>
			</div>
			<div class="clearfix-45"></div>
			<div class="rectangle-11">
				<div class="row">  
					<div class="col-lg-3">
						<div class="group-48"> 
							 <div class="row">
		                        <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6">
		                        	<div class="slim-text">PENDAFTAR</div>
		                            <div class="bold-text">BULAN INI </div>
		                        </div>
		                        <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6 text-right">
		                            <span class="antrian-nomor">{{ $responses['jumlah_registrasi'] }}</span>
		                        </div>
		                    </div>
						</div>
					</div>
		                        
					<div class="col-lg-3">
						<div class="group-47"> 
							<div class="row">
		                        <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6">
		                        	<div class="slim-text">PASIEN YANG DILAYANI</div>
		                            <div class="bold-text">BULAN INI</div>
		                        </div>
		                        <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6 text-right">
		                            <span class="antrian-nomor">{{ $responses['jumlah_pelayanan'] }}</span>
		                        </div>
		                    </div>								 
						</div>
					</div>
		                        
					<div class="col-lg-3">
						<div class="group-46"> 
							
							<div class="row">
		                        <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6">
		                        	<div class="slim-text">RESEP OBAT</div>
		                            <div class="bold-text">YANG DIBERIKAN</div>
		                        </div>
		                        <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6 text-right">
		                            <span class="antrian-nomor">{{ $responses['jumlah_resep'] }}</span>
		                        </div>
		                    </div>
						</div>
					</div> 
		                        
					<div class="col-lg-3">
						<div class="group-48"> 
							
							<div class="row">
		                        <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6">
		                        	<div class="slim-text">PASIEN BPJS</div>
		                            <div class="bold-text">YANG DILAYANI</div>
		                        </div>
		                        <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6 text-right">
		                            <span class="antrian-nomor">{{ $responses['jumlah_pasienBPJS'] }}</span>
		                        </div>
		                    </div>
						</div>
					</div>  
		                        
					<div class="col-12 row" style="padding-top: 45px !important;">
						<div class="col-xs-6 col-sm-12 col-md-12 col-lg-6"> 
							<div class="group-49"> 
								<div class="row">
									<h6 class="col-6 color-gray HMS-font">Pasien Poli</h6>
									<h6 class="col-6 color-gray HMS-font text-right"><?=date("Y")?></h6>
								</div>
								<div class="row">
									<h4 class="col-6 color-black HMS-B-font">Bulan Ini</h4>
									<h4 class="col-6 color-black HMS-B-font text-right">{{ $dg_total }}</h4>
								</div>
								<hr>
								<div style="height: 400px;">
									<canvas id="myChart"></canvas>
								</div>
							</div>
						</div>
						<div class="col-xs-6 col-sm-12 col-md-12 col-lg-6"> 
							<div class="group-49"> 
								<div class="message_pie"></div>
								<hr>
								<div style="height: 405px;">
									<canvas id="pieChart"></canvas>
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

var user_role = @json($dg_user_role);
var user_total = @json($dg_user_total);

max = Math.max(...user_total);
index = user_total.indexOf(max);

background_color        = [];
label_background_color  = [];
for(i = 0; i < user_total.length; i++){
	if(i == index){
		background_color.push("#00DF98");
		label_background_color.push("#00DF98");
	}else{
		background_color.push("#E6FCF5");
		label_background_color.push("#00DF98");
	}
}

var ctx = document.getElementById('myChart').getContext('2d');
var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: user_role,
       	datasets: [
        {
			// label:'Pasien Poli',
			backgroundColor: background_color,
			borderColor: background_color,
			hoverBackgroundColor: "#00DF98",
			hoverBorderColor: "#00DF98",
			borderWidth: 2,
			borderRadius: 5,
			data:user_total,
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
				for(j = 0; j < user_total.length; j++){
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
var pie_type = @json($pie_type);
var pie_total = @json($pie_total);

if(pie_type.length==0){
	$('.message_pie').html('<center>Tidak ada data pasien lama / pasien baru</center>');
}else{
	$('.message_pie').html(
		'<div class="row">' +
		'<center class="col-12 color-gray HMS-font">Data pasien</center>' +
		'<h4 class="col-12"><center class="color-black HMS-B-font">Pasien Baru dan Pasien lama</center>' +
		'</h4>'
	);
}

var ctx = document.getElementById('pieChart').getContext('2d');
const pieLabelsLine = {
    id: "pieLabelsLine",
    afterDraw(chart) {
        const { ctx, chartArea: { width, height }} = chart;

        const cx = chart._metasets[0].data[0].x;
        const cy = chart._metasets[0].data[0].y;

        const sum = chart.data.datasets[0].data.reduce((a, b) => a + b, 0);

        chart.data.datasets.forEach((dataset, i) => {
            chart.getDatasetMeta(i).data.forEach((datapoint, index) => {
				if(chart.data.datasets[0].data[index] != 0){
					const { x: a, y: b } = datapoint.tooltipPosition();
					
					const x = 2 * a - cx;
					const y = 2 * b - cy;

					const halfwidth = width / 2;


					const halfheight = height / 2;
					const xLine = x >= halfwidth ? x + 10 : x - 10;
					const yLine = y >= halfheight ? y + 5 : y - 5;

					const extraLine = x >= halfwidth ? 10 : -10;

					ctx.beginPath();
					ctx.moveTo(a, b);
					ctx.fillStyle = index % 2 == 0 ? "#4F8EFF" : "#A175FF";
					ctx.arc(a, b, 5, 0, 2 * Math.PI, true);
					ctx.fill();
					ctx.moveTo(a, b);
					ctx.lineTo(xLine, yLine);
					ctx.lineTo(xLine + extraLine, yLine);
					ctx.strokeStyle = index % 2 == 0 ? "#4F8EFF" : "#A175FF";
					ctx.stroke();

					const textXPosition = x >= halfwidth ? "left" : "right";
					const label = x >= halfwidth ? 30 : -28;
                                
                                
					if(chart.data.datasets[0].data[index] < 10){
						data = x >= halfwidth ? 42 : -42;
						data_index = chart.data.datasets[0].data[index];
					}else if(chart.data.datasets[0].data[index] < 100){
						data = x >= halfwidth ? 34 : -34;
						data_index = chart.data.datasets[0].data[index];
					}else if(chart.data.datasets[0].data[index] < 1000){
						data = x >= halfwidth ? 28 : -28;
						data_index = chart.data.datasets[0].data[index];
					}else if(chart.data.datasets[0].data[index] < 10000){
						data = x >= halfwidth ? 20 : -20;
						data_index = chart.data.datasets[0].data[index];
					}else if(chart.data.datasets[0].data[index] < 100000){
						data = x >= halfwidth ? 12 : -12;
						data_index = chart.data.datasets[0].data[index];
					}else{
						data = x >= halfwidth ? 4 : -4;
						data_index = "99999+";
					}
					
					
					ctx.fillStyle = index % 2 == 0 ? "#4F8EFF" : "#00DF98";
					ctx.beginPath();
					ctx.roundRect(xLine + extraLine, y >= halfheight ? yLine - 10 : yLine + 10, x >= halfwidth ? 95 : -95, y >= halfheight ? 55 : -55, 5);
					ctx.fill();
					
					ctx.font = "900 24px Nunito Sans";
					ctx.textAlign = textXPosition;
					ctx.textBaseline = "middle";
					ctx.fillStyle = "white";
					ctx.fillText(data_index, xLine + extraLine + data, y >= halfheight ? yLine + 30 : yLine - 5);

					ctx.font = "16px Nunito Sans";
					ctx.textAlign = textXPosition;
					ctx.textBaseline = "middle";
					ctx.fillStyle = "white";
					ctx.fillText(chart.data.labels[index], xLine + extraLine + label, y >= halfheight ? yLine + 6 : yLine - 28);
				}
            });
        });
    },
};
var myChart = new Chart(ctx, {
    type: 'pie',
    data: {
        labels: pie_type,
        datasets: [
        {
            backgroundColor: [
                "#54EABA",
                "#E6FCF5"
            ],
            data: pie_total
        }
        ]
    },
    plugins: [pieLabelsLine],
    options: {
		radius: '70%',
		maintainAspectRatio: false,
        plugins: {
			tooltip: {
				enabled: false
			},
            legend: false,
        }
    }
});
</script>
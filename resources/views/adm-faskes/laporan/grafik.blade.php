<x-template-adm-faskes></x-template-adm-faskes>
<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center">
            <h2 id="heading-dash" style="margin-bottom: 100px;">Grafik Laporan</h2>
        </div>
    </div>
    <div class="clearfix-45"></div>

    <div class="row justify-content-center" id="isian">
        <div class="col-sm-12 col-md-10 col-xl-7">
            <form method="post" id="form-grafik" onsubmit="return checkPost(this.action,'grafik')" action="adm-faskes/laporan/set_grafik">
                <div class="form-group row">
                    <label for="inputNama" class="col-sm-4 col-md-3 col-form-label label-form">Grafik</label>
                    <div class="col-sm-8 col-md-9 form-field no-padding">
                        <select name="grafik" required class="form-control" id="grafik" onchange="addJenisGrafik(this.value)">
                            <option value="" disabled selected>Pilih Grafik</option>
                            <option value="kunjungan_pasien">Kunjungan Pasien</option>
                            <option value="pasien">Pasien</option>
                            <option value="pelayanan_pasien">Pelayanan Pasien</option>
                            <!-- <option value="laboratorium">Laboratorium</option>
                            <option value="asuransi">Asuransi</option>
                            <option value="obat">Obat</option>
                            <option value="penyakit">Penyakit</option> -->
                        </select>
                        <!-- <input type="text" name="nutritionCode" class="form-control" required="required"> -->
                    </div>
                </div>
                <div class="form-group row">
                    <label for="inputNama" class="col-sm-4 col-md-3 col-form-label label-form">Jenis Grafik</label>
                    <div class="col-sm-8 col-md-9 form-field no-padding">
                        <select name="jenis_grafik" id="jenis_grafik" required class="form-control">
                            <option value="" disabled selected class="title_jenis_grafik">Pilih Jenis Grafik</option>
                            <!-- <option value="batang" class="batang">Batang</option> -->
                            <!-- <option value="lingkaran">Lingkaran</option> -->
                        </select>
                        <!-- <input type="text" name="nutritionCode" class="form-control" required="required"> -->
                    </div>
                </div>
                <div class="form-group row">
                    <label for="inputNama" class="col-sm-4 col-md-3 col-form-label label-form">Dari Tanggal</label>
                    <div class="col-sm-8 col-md-9 form-field no-padding">
                        <!-- <input type="text" name="nutritionCode" class="form-control" required="required"> -->
                        <input type="date" name="dari_tanggal" class="form-date col-sm-12 from_date" class="form-control" required="required">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="inputNama" class="col-sm-4 col-md-3 col-form-label label-form">Sampai Tanggal</label>
                    <div class="col-sm-8 col-md-9 form-field no-padding">
                        <input type="date" name="sampai_tanggal" class="form-date col-sm-12 to_date" required="required">
                    </div>
                </div>
                <div class="form-group row py-5">
                    <div class="col-12 text-right no-padding">
                        <button type="submit" class="btn btn-ijo">Tampilkan</button>
                        <button type="button" class="btn btn-ungu ml-2" onclick="window.print();">
                            <img class="ukuran-icon-faskes-setting" src="/icons/print-white-icon.svg">
                            Cetak
                        </button>
                    </div>
                </div>
            </form>
            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 mb-3">
            <h3 class="text-center title-grafik" style="text-transform: capitalize;"></h3>
            <p class="text-center">
                <span class="form-date dari_tanggal tgl-grafik"></span>
                <span class="form-date sampai_tanggal tgl-grafik"></span>
            </p>

        </div>
    </div>

    <div class="row py-5" id="view-graph">
        <div class="col-12" id="parent-graph">
            <div class="group-49" id="graph-container">
                <canvas id="myChart" width="400" height="400" style="margin: 0px !important;"></canvas>
            </div>
        </div>
        <div class="col-12" id="parent-pie">
            <div class="group-49" id="pie-container">
                <canvas id="pieChart" width="400" height="400"></canvas>
            </div>
        </div>
    </div>

    <div class="row py-5">
        <div class="col-12">
            <table class="table table-striped HMS-table-style" id="table1"></table>
        </div>
    </div>
</div>





<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js@2.8.0"></script> -->

<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/chart.js@3.0.0/dist/chart.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
<script>
    // A $( document ).ready() block.
    $(document).ready(function() {
        // console.log("ready!");
        $("#view-graph").hide();

        
    });
    
    

    function addJenisGrafik(value) {
        $(".batang").remove();
        $(".lingkaran").remove();
        // console.log('maasuk');
        // console.log(value);
        if (value == "kunjungan_pasien") {
            $("#jenis_grafik").append(`<option value="lingkaran" class="lingkaran">Lingkaran</option>`);
            $("#jenis_grafik").append(`<option value="batang" class="batang">Batang</option>`);

        } else {
            $("#jenis_grafik").append(`<option value="batang" class="batang">Batang</option>`);

        }
    }

    function checkPost(action, page) {
        var allData = $('#form-' + page).serializeArray();

        $('.message_' + page).html('<div class="alert alert-info">Please wait...</div>').show();
        $('.btn-kirim').attr("disabled", false);
        // myLineChart.destroy();
        // document.getElementById('myChart').getContext('2d');
        $.post(action, allData, function(data, status) {
            var jenis_grafik;
            var title_grafik;
            var title;
            var result = JSON.parse(data);

            var dari_tgl = $('.from_date').val();
            dari_tgl = new Date(dari_tgl);
            var tgl_dari = [dari_tgl.getMonth() + 1, dari_tgl.getDate(), dari_tgl.getFullYear()].join('-');

            var ke_tgl = $('.to_date').val();
            ke_tgl = new Date(ke_tgl);
            var tgl_ke = [ke_tgl.getMonth() + 1, ke_tgl.getDate(), ke_tgl.getFullYear()].join('-');

            allData.forEach(el => {
                if (el.name === 'jenis_grafik') {
                    jenis_grafik = el.value;
                }
                if (el.name === 'grafik') {
                    title_grafik = el.value;
                    title = title_grafik.replace(/[^a-zA-Z0-9 ]/, ' ');
                }
            });
            $("#view-graph").show();
            $('.title-grafik').text(title);
            $('.dari_tanggal').text("Dari "+tgl_dari);
            $('.sampai_tanggal').text(" Sampai "+tgl_ke);
            $("#parent-pie").removeClass("col-sm-12 col-md-6").addClass("col-12");
            $("#parent-graph").removeClass("col-sm-12 col-md-6").addClass("col-12");
            $("#parent-pie").hide();
            $("#myChart").remove();
            $("#pieChart").remove();
            $("#graph-container").append(`<canvas id="myChart" width="400" height="400"></canvas>`);
            $("#pie-container").append(`<canvas id="pieChart" width="400" height="400"></canvas>`);
            if (jenis_grafik === 'batang') {
                jenis_grafik = 'bar';
            } else {
                jenis_grafik = 'pie';
            }
            // console.log(title_grafik);
            createTable(result, allData, title_grafik);
            if (title_grafik === 'kunjungan_pasien') {
                grafikBatangJenisPasien(result, allData, jenis_grafik);
            } else if (title_grafik === 'pelayanan_pasien') {
                grafikBatangPelayananPasien(result, allData, jenis_grafik);
            } else if (title_grafik === 'pasien') {
                grafikBatangPasien(result, allData, jenis_grafik);
            } else if (title_grafik === 'laboratorium') {
                grafikBatangLaboratorium(result, allData, jenis_grafik);
            } else if (title_grafik === 'asuransi') {
                grafikBatangAsuransi(result, allData, jenis_grafik);
            } else if (title_grafik === 'penyakit') {
                grafikBatangPenyakit(result, allData, jenis_grafik);
            } else if (title_grafik === 'obat') {
                grafikBatangObat(result, allData, jenis_grafik);
            }

        });
        return false;
    }
</script>
<script>
    function grafikBatangJenisPasien(data, params, jenis_grafik) {
        var formData = JSON.stringify(params);
        if (jenis_grafik === 'bar') {
            var ctx = document.getElementById('myChart').getContext('2d');
            var myChart = new Chart(ctx, {
                type: jenis_grafik,
                data: 
                {
                    labels: data.title,
                    datasets: [
                        {
                            label: "Lama",
                            backgroundColor: "#00DF98",
                            borderColor: "#00DF98",
                            borderWidth: 2,
                            borderRadius: 5,
                            data: data.lama,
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
                            label: "Baru",
                            backgroundColor: "#A175FF",
                            borderColor: "#A175FF",
                            borderWidth: 2,
                            borderRadius: 5,
                            data: data.baru,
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
                        }
                    ]
                },
                plugins: [ChartDataLabels],
                options:{
                    layout: {
                        padding: {
                            right: 10
                        }
                    },
                    plugins: {
                        tooltip: {
                            enabled: false
                        },
                        legend:{
                            // display:false,
                        },
                        datalabels: {
                            display: true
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
        } else {
            $("#parent-pie").show();
            $("#parent-pie").removeClass("col-12").addClass("col-sm-12 col-md-6");
            $("#parent-graph").removeClass("col-12").addClass("col-sm-12 col-md-6");
            // $("#parent-graph").addClass("col-6").removeClass("col-12");

            var ctx = document.getElementById('myChart').getContext('2d');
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
                                ctx.fillStyle = index % 2 == 0 ? "#4F8EFF" : "#00DF98";
                                ctx.arc(a, b, 5, 0, 2 * Math.PI, true);
                                ctx.fill();
                                ctx.moveTo(a, b);
                                ctx.lineTo(xLine, yLine);
                                ctx.lineTo(xLine + extraLine, yLine);
                                ctx.strokeStyle = index % 2 == 0 ? "#4F8EFF" : "#00DF98";
                                ctx.stroke();

                                const textXPosition = x >= halfwidth ? "left" : "right";
                                const label = x >= halfwidth ? 22 : -34;
                                
                                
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
                type: jenis_grafik,
                data: {
                    labels: data.title,
                    datasets: [
                    {
                        backgroundColor: [
                            "#E6FCF5",
                            "#A175FF"
                        ],
                        data: data.lama
                    }
                    ]
                },
                plugins: [pieLabelsLine],
                options: {
                    radius: '65%',
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            enabled: false
                        },
                        legend: false,
                        title: {
                            display: true,
                            text: "Pasien Lama"
                        }
                    }
                }
            });

            var ctx = document.getElementById('pieChart').getContext('2d');
            const pieLabelsLine1 = {
                id: "pieLabelsLine1",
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
                                ctx.fillStyle = index % 2 == 0 ? "#A175FF" : "#4F8EFF";
                                ctx.arc(a, b, 5, 0, 2 * Math.PI, true);
                                ctx.fill();
                                ctx.moveTo(a, b);
                                ctx.lineTo(xLine, yLine);
                                ctx.lineTo(xLine + extraLine, yLine);
                                ctx.strokeStyle = index % 2 == 0 ? "#A175FF" : "#4F8EFF";
                                ctx.stroke();
    
                                const textXPosition = x >= halfwidth ? "left" : "right";
                                const label = x >= halfwidth ? 22 : -34;
                                
                                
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
                                
                                ctx.fillStyle = index % 2 == 0 ? "#A175FF" : "#4F8EFF";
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
            var myChart2 = new Chart(ctx, {
                type: jenis_grafik,
                data: {
                    labels: data.title,
                    datasets: [
                    {
                        backgroundColor: [
                            "#E6FCF5",
                            "#00DF98"
                        ],
                        data: data.baru
                    }
                    ]
                },
                plugins: [pieLabelsLine1],
                options: {
                    radius: '65%',
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            enabled: false
                        },
                        legend: false,
                        title: {
                            display: true,
                            text: "Pasien Baru"
                        }
                    }
                }
            });
        }
    }

    function grafikBatangPelayananPasien(data, params, jenis_grafik) {
        var formData = JSON.stringify(params);

        var ctx = document.getElementById('myChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: jenis_grafik,
            data: 
            {
                labels: data.poliName,
                datasets: [
                    {
                        label: "Laki-Laki",
                        backgroundColor: "#00DF98",
                        borderColor: "#00DF98",
                        borderWidth: 2,
                        borderRadius: 5,
                        data: data.laki,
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
                        label: "Perempuan",
                        backgroundColor: "#A175FF",
                        borderColor: "#A175FF",
                        borderWidth: 2,
                        borderRadius: 5,
                        data: data.perempuan,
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
                    }
                ]
            },
            plugins: [ChartDataLabels],
            options:{
                layout: {
                    padding: {
                        right: 10
                    }
                },
                plugins: {
                    tooltip: {
                        enabled: false
                    },
                    datalabels: {
                        display: true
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

        // var ctx = document.getElementById('myChart').getContext('2d');
        // var myChart = new Chart(ctx, {
        //     type: jenis_grafik,
        //     data: {
        //         labels: data.poliName,
        //         datasets: [{
        //                 label: "Laki-Laki",
        //                 backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
        //                 data: data.laki
        //             },
        //             {
        //                 label: "Perempuan",
        //                 backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
        //                 data: data.perempuan
        //             }
        //         ]
        //     },
        //     options: {
        //         maintainAspectRatio: true,
        //         legend: {
        //             display: false
        //         },
        //         title: {
        //             display: true,
        //             text: "Pelayanan Pasien"
        //         }
        //     }
        // });
        // myChart.update();
    }

    function grafikLingkaranPelayananPasien(data, params, jenis_grafik) {
        var formData = JSON.stringify(params);
        var ctx = document.getElementById('myChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: jenis_grafik,
            data: {
                labels: data.poliName,
                datasets: [{
                        label: "Laki-Laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.laki
                    },
                    {
                        label: "Perempuan",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.perempuan
                    },
                    {
                        label: "-",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.other
                    },
                ]
            },
            options: {
                maintainAspectRatio: true,
                legend: {
                    display: false
                },
                title: {
                    display: true,
                }
            }
        });
        myChart.update();
    }

    function grafikBatangPasien(data, params, jenis_grafik) {
        var formData = JSON.stringify(params);

        var ctx = document.getElementById('myChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: jenis_grafik,
            data: 
            {
                labels: ["Pasien"],
                datasets: [
                    {
                        label: "Laki-Laki",
                        backgroundColor: "#00DF98",
                        borderColor: "#00DF98",
                        borderWidth: 2,
                        borderRadius: 5,
                        data: [data.laki],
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
                        label: "Perempuan",
                        backgroundColor: "#A175FF",
                        borderColor: "#A175FF",
                        borderWidth: 2,
                        borderRadius: 5,
                        data: [data.perempuan],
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
                    }
                ]
            },
            plugins: [ChartDataLabels],
            options:{
                layout: {
                    padding: {
                        right: 10
                    }
                },
                plugins: {
                    tooltip: {
                        enabled: false
                    },
                    datalabels: {
                        display: true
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


        // var ctx = document.getElementById('myChart').getContext('2d');
        // var myChart = new Chart(ctx, {
        //     type: jenis_grafik,
        //     data: {
        //         labels: ["Pasien"],
        //         datasets: [{
        //                 label: "Laki-Laki",
        //                 backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
        //                 data: data.laki
        //             },
        //             {
        //                 label: "Perempuan",
        //                 backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
        //                 data: data.perempuan
        //             },
        //             {
        //                 label: "-",
        //                 backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
        //                 data: data.other
        //             },
        //         ]
        //     },
        //     options: {
        //         maintainAspectRatio: true,
        //         legend: {
        //             display: false
        //         },
        //         title: {
        //             display: true,
        //             text: "Pasien"
        //         }
        //     }
        // });

    }

    function grafikBatangLaboratorium(data, params, jenis_grafik) {
        var formData = JSON.stringify(params);

        var ctx = document.getElementById('myChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: jenis_grafik,
            data: {
                labels: data.name,
                datasets: [{
                    // label: data.name,
                    backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                    data: data.total
                }, ]
            },
            options: {
                maintainAspectRatio: true,
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: "Laboratorium"
                }
            }
        });

    }

    function grafikBatangAsuransi(data, params, jenis_grafik) {
        var formData = JSON.stringify(params);

        var ctx = document.getElementById('myChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: jenis_grafik,
            data: {
                labels: data.name,
                datasets: [{
                        label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.laki
                    },
                    {
                        label: "Perempuan",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.perempuan
                    },
                    {
                        label: "other",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.other
                    },
                ]
            },
            options: {
                maintainAspectRatio: true,
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: "Asuransi"
                }
            }
        });

        // myChart.update();
    }

    function grafikBatangPenyakit(data, params, jenis_grafik) {
        var formData = JSON.stringify(params);
        console.log('grafik batang penyakit');
        var ctx = document.getElementById('myChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: jenis_grafik,
            data: {
                labels: data.diseaseName,
                datasets: [{
                    // label: "laki-laki",
                    backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                    data: data.amount
                }, ]
            },
            options: {
                maintainAspectRatio: true,
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: "Penyakit"
                }
            }
        });

        // myChart.update();
    }

    function grafikBatangObat(data, params, jenis_grafik) {
        var formData = JSON.stringify(params);

        var ctx = document.getElementById('myChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: jenis_grafik,
            data: {
                labels: data.obat,
                datasets: [{
                        // label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.anak
                    },
                    {
                        // label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.gigi
                    },
                    {
                        // label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.gigi_
                    },
                    {
                        // label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.kb
                    },
                    {
                        // label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.kia
                    },
                    {
                        // label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.kia_Kesehatan_Ibu_Dan_Anak
                    },
                    {
                        // label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.mtbs_Manajemen_Terpadu_Balita_Sakit
                    },
                    {
                        // label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.pediatri
                    },
                    {
                        // label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.obgyn
                    },
                    {
                        // label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.poli_test_umum_migrasi_setting
                    },
                    {
                        // label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.politeknik
                    },
                    {
                        // label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.ranap
                    },
                    {
                        // label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.umum
                    },
                    {
                        // label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.umum_
                    },
                    {
                        // label: "laki-laki",
                        backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#2E8B57", "#FF7F50", "#FFDAB9"],
                        data: data.undefined
                    },
                ]
            },
            options: {
                maintainAspectRatio: true,
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: "Obat"
                }
            }
        });

        // myChart.update();
    }

    function grafikLingkaranJenisPasien(data, params) {
        var ctx = document.getElementById('pieChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: data.title,
                datasets: [{
                        backgroundColor: [
                            "rgba(173, 162, 229, 1)",
                            "rgba(92, 70, 204,1)"
                        ],
                        data: data.baru
                    },
                    {
                        backgroundColor: [
                            "rgba(173, 162, 229, 1)",
                            "rgba(92, 70, 204,1)"
                        ],
                        data: data.lama
                    },
                ]
            }
        });
    }

    function createTable(result, params, title_grafik) {

        var totalLaki = 0;
        var totalPerempuan = 0;
        var totalJumlah = 0;
        var totalOther = 0;
        $('#table1').html('');
        // craete judul
        $("#table1").append("<thead class='thead-tosca text-center' style='color: #fff; background-color: #00DF98;'><tr>").prepend("</tr></thead>");
        $("#table1").append("<tbody>").prepend("</tr></thead>"); //.addClass("text-center");
        if (title_grafik === 'kunjungan_pasien') {
            $("#table1>thead>tr").append(`
                <th></th>
                <th class='text-center'>Lama</th>
                <th class='text-center'>Baru</th>
                <th class='text-center'>Jumlah</th>
            `);
            result.table.forEach(el => {
                let gen = '';
                // console.log(el);
                if (el.gender === 'L') {
                    gen = 'Laki-laki';
                } else if (el.gender === 'P') {
                    gen = 'Perempuan';
                } else {
                    gen = '-';
                }
                totalLaki = totalLaki + el.lama;
                totalPerempuan = totalPerempuan + el.baru;
                totalJumlah = totalJumlah + el.total;
                $("#table1>tbody").append(
                    `<tr>
                    <td>${gen}</td>
                    <td class='text-center'>${el.lama}</td>
                    <td class='text-center'>${el.baru}</td>
                    <td class='text-center'>${el.total}</td>
                    </tr>
                    `
                );
            });
            $("#table1>tbody").append(
                `<tr>
                    <th>Total</th>
                    <th class='text-center'>${totalLaki}</th>
                    <th class='text-center'>${totalPerempuan}</th>
                    <th class='text-center'>${totalJumlah}</th>
                    </tr>
                    `
            );
        } else if (title_grafik === 'pelayanan_pasien') {
            $("#table1>thead>tr").append(`
                <th></th>
                <th class='text-center'>Laki-Laki</th>
                <th class='text-center'>Perempuan</th>
                <th class='text-center'>Jumlah</th>
            `);
            result.table.forEach(el => {
                let gen = '';
                totalLaki = totalLaki + parseInt(el.lakilaki);
                totalPerempuan = totalPerempuan + el.perempuan;
                totalJumlah = totalJumlah + (el.lakilaki + el.perempuan);

                $("#table1>tbody").append(
                    `<tr>
                    <td class='text-center'>${el.poliname}</td>
                    <td class='text-center'>${el.lakilaki}</td>
                    <td class='text-center'>${el.perempuan}</td>
                    <td class='text-center'>${el.lakilaki+el.perempuan}</td>
                    </tr>
                    `
                );
            });
            $("#table1>tbody").append(
                `<tr>
                    <th class='text-center'>Total</th>
                    <th class='text-center'>${totalLaki}</th>
                    <th class='text-center'>${totalPerempuan}</th>
                    <th class='text-center'>${totalJumlah}</th>
                    </tr>
                    `
            );
        } else if (title_grafik === 'pasien') {
            $("#table1>thead>tr").append(`
                <th class='text-center'>Keterangan</th>
                <th class='text-center'>Pasien</th>
            `);

            Object.keys(result).forEach(key => {
                if (result[key] != null) {
                    if(key == "laki"){
                        laki = "Laki-Laki";
                        $("#table1>tbody").append(
                            `<tr>
                                <td class='text-center'>${laki}</td>
                                <td class='text-center'>${result[key]}</td>
                            </tr>`
                        );
                    }else if(key == "perempuan"){
                        perempuan = "Perempuan";
                        $("#table1>tbody").append(
                            `<tr>
                                <td class='text-center'>${perempuan}</td>
                                <td class='text-center'>${result[key]}</td>
                            </tr>`
                        );
                    }else if(key == "total"){
                        total = "Total";
                        $("#table1>tbody").append(
                            `<tr>
                                <td class='text-center'>${total}</td>
                                <td class='text-center'>${result[key]}</td>
                            </tr>`
                        );
                    }
                        // $("#table1>tbody").append(
                        //     `<tr>
                        //         <td class='text-center'>${key}</td>
                        //         <td class='text-center'>${result[key]}</td>
                        //     </tr>`
                        // );
                }
            });

            // result.table.forEach(function(el, i) {
            //     Object.keys(el).forEach(key => {
            //         if (el[key] != null) {
            //             $("#table1>tbody").append(
            //                 `<tr>
            //                     <td class='text-center'>${key}</td>
            //                     <td class='text-center'>${el[key]}</td>
            //                 </tr>`
            //             );
            //         }
            //     });
            // });
        } else if (title_grafik === 'laboratorium') {
            $("#table1>thead>tr").append(`
                <th></th>
                <th class='text-center'>Total Pemeriksaan</th>
            `);
            result.table.forEach(el => {
                let gen = '';
                totalJumlah = totalJumlah + parseInt(el.total);

                $("#table1>tbody").append(
                    `<tr>
                    <td class='text-center'>${el.name}</td>
                    <td class='text-center'>${el.total}</td>
                    </tr>
                    `
                );
            });
            $("#table1>tbody").append(
                `<tr>
                    <th>Total</th>
                    <th class='text-center'>${totalJumlah}</th>
                    </tr>
                    `
            );
        } else if (title_grafik === 'asuransi') {
            $("#table1>thead>tr").append(`
                <th></th>
                <th class='text-center'>Laki-Laki</th>
                <th class='text-center'>Perempuan</th>
                <th class='text-center'>Other</th>
                <th class='text-center'>Jumlah</th>
            `);
            result.table.forEach(el => {
                let gen = '';
                // console.log(el);
                // console.log(totalLaki);
                // console.log('el laki=', el.lakilaki);
                // console.log(el.lakilaki + totalLaki);
                totalLaki = totalLaki + parseInt(el.lakilaki);
                totalPerempuan = totalPerempuan + el.perempuan;
                totalOther = totalOther + el.other;
                totalJumlah = totalJumlah + el.total;

                $("#table1>tbody").append(
                    `<tr>
                    <td class='text-center'>${el.name}</td>
                    <td class='text-center'>${el.lakilaki}</td>
                    <td class='text-center'>${el.perempuan}</td>
                    <td class='text-center'>${el.other}</td>
                    <td class='text-center'>${el.total}</td>
                    </tr>
                    `
                );
            });
            $("#table1>tbody").append(
                `<tr>
                    <th>Total</th>
                    <th class='text-center'>${totalLaki}</th>
                    <th class='text-center'>${totalPerempuan}</th>
                    <th class='text-center'>${totalOther}</th>
                    <th class='text-center'>${totalJumlah}</th>
                    </tr>
                    `
            );
        } else if (title_grafik === 'laboratorium') {
            $("#table1>thead>tr").append(`
                <th></th>
                <th class='text-center'>Total Pemeriksaan</th>
            `);
            result.table.forEach(el => {
                let gen = '';
                totalJumlah = totalJumlah + parseInt(el.total);

                $("#table1>tbody").append(
                    `<tr>
                    <td class='text-center'>${el.name}</td>
                    <td class='text-center'>${el.total}</td>
                    </tr>
                    `
                );
            });
            $("#table1>tbody").append(
                `<tr>
                    <th>Total</th>
                    <th class='text-center'>${totalJumlah}</th>
                    </tr>
                    `
            );
        } else if (title_grafik === 'penyakit') {
            $("#table1>thead>tr").append(`
                <th class='text-center'>Nama Penyakit</th>
                <th class='text-center'>Jumlah</th>
            `);
            result.table.forEach(el => {
                let gen = '';
                totalJumlah = totalJumlah + el.amount;

                $("#table1>tbody").append(
                    `<tr>
                    <td class='text-center'>${el.diseaseName}</td>
                    <td class='text-center'>${el.amount}</td>
                    </tr>
                    `
                );
            });
            $("#table1>tbody").append(
                `<tr>
                    <th>Total</th>
                    <th class='text-center'>${totalJumlah}</th>
                    </tr>
                    `
            );
        } else if (title_grafik === 'laboratorium') {
            $("#table1>thead>tr").append(`
                <th></th>
                <th class='text-center'>Total Pemeriksaan</th>
            `);
            result.table.forEach(el => {
                let gen = '';
                totalJumlah = totalJumlah + parseInt(el.total);

                $("#table1>tbody").append(
                    `<tr>
                    <td class='text-center'>${el.name}</td>
                    <td class='text-center'>${el.total}</td>
                    </tr>
                    `
                );
            });
            $("#table1>tbody").append(
                `<tr>
                    <th>Total</th>
                    <th class='text-center'>${totalJumlah}</th>
                    </tr>
                    `
            );
        } else if (title_grafik === 'obat') {
            $("#table1>thead>tr").append(`
                 <th></th>
                <th class='text-center'>Anak</th>
                <th class='text-center'>Gigi</th>
                <th class='text-center'>Gigi_</th>
                <th class='text-center'>kb</th>
                <th class='text-center'>ki</th>
                <th class='text-center'>kia_Kesehatan_Ibu_Dan_Anak</th>
                <th class='text-center'>mtbs_Manajemen_Terpadu_Balita_Sakit</th>
                <th class='text-center'>obgyn</th>
                <th class='text-center'>pediatri</th>
                <th class='text-center'>poli_test_umum_migrasi_setting</th>
                <th class='text-center'>politeknik</th>
                <th class='text-center'>ranap</th>
                <th class='text-center'>umum</th>
                <th class='text-center'>umum_</th>
                <th class='text-center'>undefined</th>
            `);
            var totalAnak = 0;
            var totalGigi = 0;
            var totalGigi_ = 0;
            var totalKb = 0;
            var totalKia = 0;
            var totalkia_Kesehatan_Ibu_Dan_Anak = 0;
            var totalObgyn = 0;
            var totalPediatri = 0;
            var totalPolitest = 0;
            var totalPoliteknik = 0;
            var totalRanap = 0;
            var totalUmum = 0;
            var totalUmum_ = 0;
            var totalUndefined = 0;
            result.table.forEach(el => {
                let gen = '';
                totalJumlah = totalJumlah + parseInt(el.total);
                totalAnak = totalAnak + parseInt(el.anak);
                totalGigi = totalGigi + parseInt(el.gigi);
                totalGigi_ = totalGigi_ + parseInt(el.gigi_);
                totalKb = totalKb + parseInt(el.kb);
                totalKia = totalKia + parseInt(el.kia);
                totalkia_Kesehatan_Ibu_Dan_Anak = totalkia_Kesehatan_Ibu_Dan_Anak + parseInt(el.kia_Kesehatan_Ibu_Dan_Anak);
                totalObgyn = totalObgyn + parseInt(el.obgyn);
                totalPediatri = totalPediatri + parseInt(el.pediatri);
                totalPolitest = totalPolitest + parseInt(el.poli_test_umum_migrasi_setting);
                totalPoliteknik = totalPoliteknik + parseInt(el.politeknik);
                totalRanap = totalRanap + parseInt(el.ranap);
                totalUmum = totalUmum + parseInt(el.umum);
                totalUmum_ = totalUmum_ + parseInt(el.umum_);
                totalUndefined = totalUndefined + parseInt(el.undefined);
                $("#table1>tbody").append(
                    `<tr>
                    <td class='text-center'>${el.obat}</td>
                    <td class='text-center'>${el.anak}</td>
                    <td class='text-center'>${el.gigi}</td>
                    <td class='text-center'>${el.gigi_}</td>
                    <td class='text-center'>${el.kb}</td>
                    <td class='text-center'>${el.kia}</td>
                    <td class='text-center'>${el.kia_Kesehatan_Ibu_Dan_Anak}</td>
                    <td class='text-center'>${el.mtbs_Manajemen_Terpadu_Balita_Sakit}</td>
                    <td class='text-center'>${el.obgyn}</td>
                    <td class='text-center'>${el.pediatri}</td>
                    <td class='text-center'>${el.poli_test_umum_migrasi_setting}</td>
                    <td class='text-center'>${el.politeknik}</td>
                    <td class='text-center'>${el.ranap}</td>
                    <td class='text-center'>${el.umum}</td>
                    <td class='text-center'>${el.umum_}</td>
                    <td class='text-center'>${el.undefined}</td>
                    </tr>
                    `
                );
            });
            $("#table1>tbody").append(
                `<tr>
                    <th>Total</th>
                    <th class='text-center'>${totalAnak}</th>
                    <th class='text-center'>${totalGigi}</th>
                    <th class='text-center'>${totalGigi_}</th>
                    <th class='text-center'>${totalKb}</th>
                    <th class='text-center'>${totalKia}</th>
                    <th class='text-center'>${totalkia_Kesehatan_Ibu_Dan_Anak}</th>
                    <th class='text-center'>${totalObgyn}</th>
                    <th class='text-center'>${totalPediatri}</th>
                    <th class='text-center'>${totalPolitest}</th>
                    <th class='text-center'>${totalPoliteknik}</th>
                    <th class='text-center'>${totalRanap}</th>
                    <th class='text-center'>${totalUmum}</th>
                    <th class='text-center'>${totalUmum_}</th>
                    <th class='text-center'>${totalUndefined}</th>
                    </tr>
                    `
            );
        }
    }


</script>
<style>
    canvas {
        max-height: 500px !important;
        max-width: 500px !important;
        margin: auto;
    }

    @media print {
        body * {
            visibility: visible;
        }

        #isian * {
            visibility: hidden;
            display:none;
        }
        marquee{
            visibility: hidden;
        }

        .div2 {
            position: absolute;
            top: 40px;
            left: 30px;
        }
    }
</style>
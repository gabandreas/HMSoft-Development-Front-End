<x-nav-dash></x-nav-dash>
<div id="sec-b-dash" style="margin-bottom: 50px;">
    <div class="bg">
        <div class="container" id="sect-b-dash-container">
            <div class="row">
                <div class="col text-center">
                    <h2 id="heading-dash" class="HMS-B-font">Selamat Datang, {{ session('name') }}!</h2>
                </div>
            </div>
            <div class="row justify-content-center mt-4 mb-n3">
                <div class="{{ $class['classFaskes'] }} col-modul-dashboard" id="col-bg-green" style="display: {{ $display['displayFaskes'] }};">
                    <a class="link-modul" href="/adm-faskes">
                        <div class="row align-items-center">
                            <div class="col-xl-3 text-center">
                                <img src="img/icon-faskes.svg" class="img-module" alt="Modul Faskes" style="width: auto; height:35px;">
                            </div>
                            <div class="col-9 col-dash-stat-number text-center">
                                <h3 class="text-break dash-h">Faskes</h3>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="{{ $class['classPendaftaran'] }} col-modul-dashboard" id="col-bg-blue" style="display: {{ $display['displayPendaftaran'] }};">
                    <a class="link-modul" href="/adm-pendaftaran/home">
                        <div class="row align-items-center" style="height: 100%;">
                            <div class="col-xl-3 text-center">
                                <img src="img/icon-pendaftaran.svg" class="img-module" alt="Modul Pendaftaran" style="width: auto; height:35px;">
                            </div>
                            <div class="col-9 col-dash-stat-number text-center">
                                <h3 class="text-break dash-h">Pendaftaran</h3>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="{{ $class['classDokter'] }} col-modul-dashboard" id="col-bg-purple" style="display: {{ $display['displayDokter'] }};">
                    <a class="link-modul" href="/dokter/home">
                        <div class="row align-items-center" style="height: 100%;">
                            <div class="col-xl-3 text-center">
                                <img src="img/icon-dokter.svg" class="img-module" alt="Modul Dokter" style="width: auto; height:35px;">
                            </div>
                            <div class="col-9 col-dash-stat-number text-center">
                                <h3 class="text-break dash-h">Dokter</h3>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="{{ $class['classFarmasi'] }} col-modul-dashboard" id="col-bg-green" style="display: {{ $display['displayFarmasi'] }};">
                    <a class="link-modul" href="/farmasi/home">
                        <div class="row align-items-center" style="height: 100%;">
                            <div class="col-xl-3 text-center">
                                <img src="img/icon-farmasi.svg" class="img-module" alt="Modul Farmasi" style="width: auto; height:35px;">
                            </div>
                            <div class="col-9 col-dash-stat-number text-center">
                                <h3 class="text-break dash-h">Farmasi</h3>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="{{ $class['classKasir'] }} col-modul-dashboard" id="col-bg-blue" style="display: {{ $display['displayKasir'] }};">
                    <a class="link-modul" href="/kasir/home">
                        <div class="row align-items-center" style="height: 100%;">
                            <div class="col-xl-3 text-center">
                                <img src="img/icon-kasir.svg" class="img-module" alt="Modul Kasir" style="width: auto; height:35px;">
                            </div>
                            <div class="col-9 col-dash-stat-number text-center">
                                <h3 class="text-break dash-h">Kasir</h3>
                            </div>
                        </div>
                    </a>
                </div>
            </div>


            <div class="row" id="row-stat-dash">
                <div class="col col-dash-stat" id="col-pasien-terdaftar">
                    <div class="row align-items-center">
                        <div class="col-xl-7">
                            <p class="dash-p">Jumlah Pasien Terdaftar</p>
                        </div>
                        <div class="col-xl-5 col-dash-stat-number text-center">
                            <h3 class="text-break dash-h"><b>{{ $responses['jmlh_pasien'] }}</b></h3>
                        </div>
                    </div>
                </div>
                <div class="col col-dash-stat" id="col-kunjungan-loket">
                    <div class="row align-items-center">
                        <div class="col-xl-7">
                            <p class="dash-p">Kunjungan Loket</p>
                        </div>
                        <div class="col-xl-5 col-dash-stat-number text-center">
                            <h3 class="text-break dash-h"><b>{{ $responses['kunj_loket'] }}</b></h3>
                        </div>
                    </div>
                </div>
                <div class="col col-dash-stat" id="col-kunjungan-BPJS">
                    <div class="row align-items-center">
                        <div class="col-xl-7">
                            <p class="dash-p">Kunjungan BPJS</p>
                        </div>
                        <div class="col-xl-5 col-dash-stat-number text-center">
                            <h3 class="text-break dash-h"><b>{{ $responses['kunj_bpjs'] }}</b></h3>
                        </div>
                    </div>
                </div>
                <div class="col col-dash-stat" id="col-new-pasien">
                    <div class="row align-items-center">
                        <div class="col-xl-7">
                            <p class="dash-p">Pasien Baru</p>
                        </div>
                        <div class="col-xl-5 col-dash-stat-number text-center">
                            <h3 class="text-break dash-h"><b>{{ $responses['pasienbaru'] }}</b></h3>
                        </div>
                    </div>
                </div>
                <div class="col col-dash-stat" id="col-this-month">
                    <div class="row align-items-center">
                        <div class="col-xl-7">
                            <p class="dash-p">Kunjungan Bulan Ini</p>
                        </div>
                        <div class="col-xl-5 col-dash-stat-number text-center">
                            <h3 class="text-break dash-h"><b>{{ $responses['kunj_thismonth'] }}</b></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row pt-5 pb-5">
                <div class="col-sm-12 col-md-6">
                    <div class="col-dash-chart" id="cols-dash1">
                        <div class="row">
                            <h6 class="col-sm-8 col-md-9 col-lg-9 col-xl-9 color-gray HMS-font">Pasien</h6>
                            <div class="col-sm-4 col-md-3 col-lg-3 col-xl-3">
                                <h6 class="text-center bg-chart color-gray HMS-font" id="umur_year">{{ date('Y') }}</h6>
                            </div>
                        </div>
                        <h4 class="color-black HMS-B-font">Poli Umum</h4>
                        <hr>
                        <div><canvas id="chartpoliumum"></canvas></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6">
                    <div class="col-dash-chart" id="cols-dash2">
                        <div class="row">
                            <h6 class="col-sm-8 col-md-9 col-lg-9 col-xl-9 color-gray HMS-font">Pasien</h6>
                            <div class="col-sm-4 col-md-3 col-lg-3 col-xl-3">
                                <h6 class="text-center bg-chart color-gray HMS-font" id="gigi_year">{{ date('Y') }}</h6>
                            </div>
                        </div>
                        <h4 class="color-black HMS-B-font">Poli Gigi</h4>
                        <hr>
                        <div><canvas id="chartpoligigi"></canvas></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col text-center" style="padding:20px;">
                    <h4 class="HMS-B-font">Diagnosa Kasus Bulan Ini</h4>
                    <div class="table-responsive text-break table-borderless HMS-table-style table-striped">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 25%;">Kode Kasus</th>
                                    <th style="width: 50%;">Nama Penyakit</th>
                                    <th style="width: 25%;">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="HMS-font">
                        @if (!empty($top5))
                                @foreach ($top5 as $val)
                            <tr>
                                <td>{{ $val->icdX }}<br></td>
                                <td>{{ $val->diagnosis }}</td>
                                <td>{{ $val->total }}</td>
                            </tr>
                                @endforeach
                        @else
                            <tr>
                                <td colspan="10" align="center" class="color-black" style="background: #E6FCF5">Data tidak tersedia!</td>
                            </tr>
                        @endif
                            </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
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
                    






































































               


            
            
            
            
            
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        


<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->

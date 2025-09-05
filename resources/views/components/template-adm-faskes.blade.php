<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>HMSoft - Faskes</title>
  
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <!-- <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script> -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4-4.1.1/dt-1.10.18/datatables.min.css" />

  <script type="text/javascript" src="https://cdn.datatables.net/v/bs4-4.1.1/dt-1.10.18/datatables.min.js"></script>


  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  
  
  <link rel="icon" href="/HMS-icon.png" type="image/png" sizes="16x16">
  <!-- {{ asset('')}} -->
  <link rel="stylesheet" type="text/css" href="{{ asset('css-admpuskesmas/dashboard.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('bootstrap/css/bootstrap.min.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('css-admpuskesmas/custom.css')}}">
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet" media="screen" />
</head>

<body>
  <!-- <script src="assets/bootstrap/js/jquery-3.3.1.min.js"></script>
  <script src="assets/bootstrap/js/popper.min.js"></script>
  <script src="assets/bootstrap/js/bootstrap.min.js"></script> -->
  <!-- <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script> -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<style>
        /* Gaya untuk memastikan teks tidak terhalang */
        .dataTables_length {
            display: flex; /* Menggunakan flexbox untuk tata letak yang lebih baik */
            align-items: center; /* Menjaga item di tengah vertikal */
        }

        .dataTables_length label {
            margin: 0 10px 0 0; /* Jarak antara label dan dropdown */
        }
</style>
  <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
  <script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>
  <script type="text/javascript">
    var BASE_URL = "";
    var Broadcast = {
      POST: "",
      BROADCAST_URL: "",
      BROADCAST_PORT: "",
    };
    $(function() {
      $('[data-toggle="tooltip"]').tooltip();
      // console.log('test');
    })
  </script>
  <script type="text/javascript" src="{{ asset('app/Connection2.js')}}"></script>
  <style type="text/css">
    .table-responsive .pagination {
      float: right !important;
    }

    @media print {
      .btn-noprint {
        visibility: hidden;
      }
    }
    </style>
  
  <nav class="navbar navbar-light navbar-expand-md navigation-clean-button" id="navbar" style="padding-top: 16px; background-color: #ffffffe0; z-index: 1; position: fixed; backdrop-filter: blur(2px); width: 100%;">
    <div class="container"><a class="navbar-brand" href="adm-faskes/home" style="background-image: url('/img/Color.png?h=e8ae59085cc5483843a8c634fca5ba27');width: 146px;height: 44px;background-repeat: no-repeat;margin-bottom: 0px;background-size: contain;"></a><button data-toggle="collapse" class="navbar-toggler" data-target="#navcol-1"><span class="sr-only">Toggle navigation</span><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="navcol-1">
        <ul class="nav navbar-nav mx-auto">
          <li class="nav-item" role="presentation">
            <a class="nav-link nav-hms-style" href="/dashboard">Dashboard</a>
          </li>
          <li class="nav-item" role="presentation"><a class="nav-link nav-hms-style" href="adm-faskes/home">Home</a></li>
          <li class="nav-item dropdown"><a class="dropdown-toggle nav-link nav-hms-style" data-toggle="dropdown" aria-expanded="false" id="link-setting" href="#">Settings</a>
            <div class="dropdown-menu" role="menu">
              <a class="dropdown-item" role="presentation" href="/setting_poli">Layanan</a>
              <a class="dropdown-item" role="presentation" href="/setting_jadwal">Jadwal Dokter</a>
              <a class="dropdown-item" role="presentation" href="/setting_icdx">ICDX</a>
              <a class="dropdown-item" role="presentation" href="/asuransi">Penjamin</a>
              <a class="dropdown-item" role="presentation" href="/payment_method">Metode Pembayaran</a>
            </div>
          </li>
          <li class="nav-item dropdown"><a class="dropdown-toggle nav-link nav-hms-style" data-toggle="dropdown" aria-expanded="false" id="link-setting" href="#">Laporan</a>
            <div class="dropdown-menu" role="menu">
              <a class="dropdown-item" role="presentation" href="/setting_rm">Rekam Medis Faskes</a>
              <a class="dropdown-item" role="presentation" href="/adm-faskes/laporan/grafik">Laporan Berdasarkan Grafik</a>
              <a class="dropdown-item" role="presentation" href="/adm-faskes/laporan/harian_poli">Laporan Harian Poli</a>
              <a class="dropdown-item" role="presentation" href="/adm-faskes/laporan/edit_penjamin">Pemindahan Penjamin Pasien</a>
              <a class="dropdown-item" role="presentation" href="/adm-faskes/laporan/penyakit_rajal">Laporan Penyakit Rawat Jalan</a>
              <a class="dropdown-item" role="presentation" href="/adm-faskes/laporan/report_dasar_faskes">Laporan Data Dasar Faskes</a>
            </div>
          </li>
        </ul>

        <div class="dropdown">
          <a href="#" class="nav-link dropdown-toggle profile-dropdown" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true">
            <span class="username">
            @if (strlen(session('username')) < 10) 
                <span style="padding-left:10px;padding-right:30px;">{{ session('username') }}</span>
            @else 
                {{ session('username') }}
            @endif
            </span>
            <span class="caret"></span>
          </a>
          <div class="dropdown-menu user-account">
            <a class="dropdown-item" href="/adm-faskes/editusermodule">Profile</a>
            <a class="dropdown-item" href="javascript:ShowForm('Ganti Password','home/ganti_password')">Ganti Password</a>
            <a class="dropdown-item" href="adm-faskes/home/logout">Logout</a>
          </div>
        </div>
        <img src="/css/assets/icons/username-icon.png" class="icon-username">

      </div>
    </div>
  </nav>

  <!-- Page Content -->
  <div class="bg">
    <div class="container">
      <div class="dashboard">
        <div class="dashboard-background-dashboard">
          <div class="clearfix-75"></div>
        </div>
        <!--end dashboard-background-dashboard-->

        <div class="rectangle-20" id="marquee">
          <div class="row">
            <div class="col-lg-12">
              <!-- <marquee>
                <ul class="marqueez">
                  <?php
                  if (!empty($runtxt)) {
                    foreach ($runtxt as $val) { ?>


                      <li>-Antrian Poli <?php echo $val->poliName; ?> : <?php echo $val->total; ?></li>

                    <?php }
                  } else { ?>
                    <li>- Data Tidak Ada</li>
                  <?php } ?>
                </ul>
              </marquee> -->
            </div>
          </div>
        </div>
        <!--end rectangle-20-->
      </div>
    </div>
  </div>


  <!-- Modal -->
  <style type="text/css">
    @media print {
      #marquee {
        visibility: hidden;
        display: none;
      }
    }

    #popup-title,
    #popup-title-file,
    #modal-popup2 {
      margin-bottom: 0 !important;
      padding-bottom: 0 !important;
    }

    .modal-header {
      border-bottom: 0 none !important;
    }

    .modal-footer {
      border-top: 0 none !important;
    }
  </style>
  <div class="modal fade" id="modal-popup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header text-center">
          <h4 class="modal-title w-100" id="popup-title"></h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="post" id="form-popup" onsubmit="return checkForm(this.action)">
          <div class="modal-body" id="modal-body">

          </div>
          <div class="modal-footer justify-content-center" id="modal-footer">

          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- Modal -->
  <div class="modal fade bd-ambilantrian" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" id="sw" role="document">
      <div class="modal-content">
        <div class="modal-body">
          <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa fa-times"></i></span>
            </button>   -->
          <div class="pendaftaran-pasien text-center">
            <i class="fa fa-check-circle text-success extra-big-icon"></i>
            <div class="content-pendaftaran-pasien">
              <h4>Berhasil</h4>
              <div class="modal-note" id="modal_note"></div>
              <div id="link_btn"></div>
              <!--  -->
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="modal-popup-file" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header text-center">
          <h4 class="modal-title w-100" id="popup-title-file"></h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="post" enctype="multipart/form-data" id="form-popup-file" onsubmit="return checkFormFile(this.action)">
          <div class="modal-body" id="modal-body-file">

          </div>
          <div class="modal-footer justify-content-center" id="modal-footer-file">

          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- Modal -->
  <script>
    var idleTime = 0;
    setInterval(function() {
      timerIncrement()
    }, 60000);
    $(this).mousemove(function(a) {
      idleTime = 0
    });
    $(this).keypress(function(a) {
      idleTime = 0
    });

    function timerIncrement() {
      idleTime = idleTime + 1;
      console.log(idleTime);
      if (idleTime > 180) {
        forcetimeout()
      }
    }

    function forcetimeout() {
      var x = "";
      x = "adm-faskes/home/logout";
      $(location).attr('href', x);
    }

    function ShowForm(title, param) {

      $("#form-popup").trigger("reset");
      $('#modal-popup').modal('show');
      $('#popup-title').html(title);
      $('#modal-body').html('Loading...');
      url = "/home/ganti_password" + param;
      $.get(url, function(data, status) {
        
        var result = JSON.parse(data);

        $('#form-popup').attr('action', result.action);
        $('#modal-body').html(result.body);
        $('#modal-footer').html(result.footer);
        //$('#form-popup').append('{{csrf_field()}}');
        $('#messages').hide();
      });

    }

    function checkForm(action) {
      var allData = $('#form-popup').serializeArray();
      $('#messages').html('<div class="alert alert-info">Please wait...</div>').show();
      $('.btn-kirim-popup').attr("disabled", true);

      $.post(action, allData, function(data, status) {
        var result = JSON.parse(data);
        if (result.message == '1') {
          $('#messages').html('<div class="alert alert-success">Data berhasil disimpan</div>').show();
          setTimeout(function() {
            location.reload();
          }, 2000);
        } else {
          $('#messages').html(result.message).show();
        }
        $('.btn-kirim-popup').attr("disabled", false);

      });
      return false;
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

</html>
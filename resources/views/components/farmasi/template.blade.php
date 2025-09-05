<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>HMSoft - Farmasi</title>
  <!-- before -->
  <!-- <script src="http://code.jquery.com/jquery-1.11.3.min.js"></script> -->
  <script src="{{ asset('bootstrap/js/jquery-3.3.1.min.js')}}"></script>
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4-4.1.1/dt-1.10.18/datatables.min.css" />

  <script type="text/javascript" src="https://cdn.datatables.net/v/bs4-4.1.1/dt-1.10.18/datatables.min.js"></script>
  <!-- before -->
  <link rel="icon" href="/HMS-icon.png" type="image/png" sizes="16x16">
  <link rel="stylesheet" type="text/css" href="{{ asset('/farmasi/dashboard.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('bootstrap/css/bootstrap.min.css')}}">
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet" media="screen" />
</head>

<body>
  <script src="{{ asset('bootstrap/js/popper.min.js')}}"></script>
  <script src="{{ asset('bootstrap/js/bootstrap.min.js')}}"></script>
  <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
  <script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>

  <!-- Navigation -->
  <nav class="navbar navbar-light navbar-expand-md navigation-clean-button" id="navbar" style="padding-top: 16px; background-color: #ffffffe0; z-index: 1; position: fixed; backdrop-filter: blur(2px); width: 100%;">
    <div class="container"><a class="navbar-brand" href="farmasi/home" style="background-image: url('/img/Color.png?h=e8ae59085cc5483843a8c634fca5ba27');width: 146px;height: 44px;background-repeat: no-repeat;margin-bottom: 0px;background-size: contain;"></a><button data-toggle="collapse" class="navbar-toggler" data-target="#navcol-1"><span class="sr-only">Toggle navigation</span><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="navcol-1">
        <ul class="nav navbar-nav mx-auto">
          <li class="nav-item pr-0" role="presentation">
            <a class="nav-link nav-hms-style" href="/dashboard">Dashboard</a>
          </li>
          <li class="nav-item pr-0" role="presentation">
            <a class="nav-link nav-hms-style" href="/farmasi/home">Home</a>
          </li>
          <li class="nav-item dropdown pr-0"><a class="dropdown-toggle nav-link nav-hms-style" data-toggle="dropdown" aria-expanded="false" id="link-setting" href="#">Resep</a>
            <div class="dropdown-menu" role="menu">
              <a class="dropdown-item" role="presentation" href="/farmasi/resep_rawat_jalan">Resep Obat</a>
              <a class="dropdown-item" role="presentation" href="/farmasi/riwayat_rajal">Resep Selesai</a>
            </div>
          </li>
          <li class="nav-item dropdown pr-0"><a class="dropdown-toggle nav-link nav-hms-style" data-toggle="dropdown" aria-expanded="false" id="link-setting" href="#">Laporan</a>
            <div class="dropdown-menu" role="menu">
              <a class="dropdown-item" role="presentation" href="/farmasi/mutasi_obat">Mutasi Obat</a>
            </div>
          </li>
          <li class="nav-item pr-0" role="presentation">
            <a class="nav-link nav-hms-style" href="/farmasi/bentuk_obat">Bentuk & Satuan Obat</a>
          </li>
          <li class="nav-item dropdown pr-0"><a class="dropdown-toggle nav-link nav-hms-style" data-toggle="dropdown" aria-expanded="false" id="link-setting" href="#">Inventory</a>
            <div class="dropdown-menu" role="menu">
              <a class="dropdown-item" role="presentation" href="/farmasi/inventory">Inventory Farmasi</a>
              <a class="dropdown-item" role="presentation" href="/farmasi/konversi_obat">Konversi Obat</a>
              <a class="dropdown-item" role="presentation" href="/farmasi/riwayat_obat">Riwayat Keluar-Masuk Obat</a>
              <a class="dropdown-item" role="presentation" href="/farmasi/history">History Cancel Obat</a>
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
            <a class="dropdown-item" href="/farmasi/profile">Profile</a>
            <a class="dropdown-item" href="javascript:void(0);" onclick="ShowForm('Ganti Password', 'home/ganti_password')">Ganti Password</a>
            <a class="dropdown-item" href="/logout">Logout</a>
          </div>
        </div>
        <img src="/css/assets/icons/username-icon.png" class="icon-username">

      </div>
    </div>
  </nav>

  <!-- Page Content -->
  <div class="bg">
    <div class="container no-padding">
      <div class="dashboard">
        <div class="dashboard-background-dashboard">
          <div class="clearfix-75"></div>


          <div class="container no-padding">
            <div class="dashboard">
              <div class="dashboard-background-dashboard">
                <!--   <div class="clearfix-75"></div> -->
                
              </div>
              <!--end dashboard-background-dashboard-->

            </div>
          </div>

          <!-- Modal -->
          <div class="modal fade" id="modal-popup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header text-center">
                        <h4 class="modal-title w-100" id="popup-title"></h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form method="POST" id="form-popup" action="{{ url('/farmasi/updatepassword') }}">
                        @csrf 
                        <div class="modal-body" id="modal-body">
                            <div class="form-group row">
                                <label for="password_lama" class="col-sm-4 col-form-label">Password Lama</label>
                                <div class="col-sm-8">
                                    <input type="password" name="password_lama" id="password_lama" class="form-control" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="password_baru" class="col-sm-4 col-form-label">Password Baru</label>
                                <div class="col-sm-8">
                                    <input type="password" name="password_baru" id="password_baru" class="form-control" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="konfirmasi_password" class="col-sm-4 col-form-label">Konfirmasi Password</label>
                                <div class="col-sm-8">
                                    <input type="password" name="konfirmasi_password" id="konfirmasi_password" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-center" id="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
                            <button type="submit" class="btn btn-primary">Ganti Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>



<!-- <script src="assets/bootstrap/js/jquery-3.3.1.min.js"></script> -->
<script src="{{ asset('bootstrap/js/popper.min.js')}}"></script>
<script src="{{ asset('bootstrap/js/bootstrap.min.js')}}"></script>
  
<script type="text/javascript">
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
      x = "farmasi/home/logout";
      $(location).attr('href', x);
    }


    function ShowForm(title, param) {
      // console.log(title, param)
      $("#form-popup").trigger("reset");
      $('#modal-popup').modal('show');
      // console.log('#modal-popup')
      $('#popup-title').html(title);
      // $('#modal-body').html('Loading...');

      // Menyiapkan URL endpoint untuk ganti password
      let url = "/farmasi/" + param;

      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
      });

      $.get(url, function(data) {
          $('#form-popup').attr('action', data.action);
          $('#modal-body').html(data.body);
          $('#modal-footer').html(data.footer);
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


  <style type="text/css">
    #popup-title,
    #popup-title-file {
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

</body>

</html>
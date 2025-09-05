<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
  <title></title>
  <link rel="icon" href="/HMS-icon.png" type="image/png" sizes="16x16">

  <!-- CSS -->
  <link rel="stylesheet" href="https://cdn.rawgit.com/tonystar/bootstrap-float-label/v3.0.1/dist/bootstrap-float-label.min.css" />
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,400i" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <link href="https://fonts.googleapis.com/css?family=Rubik:400,700" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.3.1/css/swiper.min.css">
  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" href="css/datepicker.css">
  <link rel="stylesheet" href="css/ProximaNovaRegular.css">
  <link rel="stylesheet" href="css/Custom-File-Upload.css?h=8abe4d20a151d98af7974f6c0cd75902">
  <link rel="stylesheet" href="css/Navigation-with-Button.css?h=5400eb62280060e1c2f1d0c335ef1264">
  <link rel="stylesheet" href="/css/Simple-Slider.css?h=da830b6503e0457b5735b0129f20b163">
  <link rel="stylesheet" href="css/datatables.css">
  <link rel="stylesheet" href="css/custom.css">
  <link rel="stylesheet" href="css/styles.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

  <style>
    .has-float-label.py-3 label,
    .has-float-label.py-3 > span {
      top: -1.2em;
    }
    .has-float-label .form-control:placeholder-shown:not(:focus)+* {
      font-size: 100%;
      opacity: .5;
      top: 1.6em !important;
      font-weight: 400;
    }
  </style>

  <!-- Javascript -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.3.1/js/swiper.jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.js"></script>
  <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.js"></script>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="js/bootstrap.bundle.js"></script>
  <script src="js/datepicker.js"></script>
  <script src="js/jquery-validation-1.19.3/jquery.validate.min.js"></script>
  <script src="js/bs-init.js?h=c189169f92849cadffecb94c9d25dd"></script>
  <script src="js/Simple-Slider.js?h=df0233ec69d965b7833f56606b8826"></script>
  <script src="js/jquery-number.js"></script>
</head>

<nav class="navbar navbar-light navbar-expand-md navigation-clean-button" id="navbar" style="background-color: #ffffffe0; z-index: 1; position: fixed; backdrop-filter: blur(2px); width: 100%;">
  <div class="container d-flex justify-content-between">
    <a class="navbar-brand mx-auto" href="{{ url('dashboard') }}" style="background-image: url('/img/Color.png?h=e8ae59085cc5483843a8c634fca5ba27'); width: 146px; height: 44px; background-repeat: no-repeat; background-size: contain;"></a>
    
    <button data-toggle="collapse" class="navbar-toggler" data-target="#navcol-1"><span class="sr-only">Toggle navigation</span><span class="navbar-toggler-icon"></span></button>
    
    <div class="collapse navbar-collapse justify-content-center" id="navcol-1">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>
        <li class="nav-item dropdown">
          <a class="dropdown-toggle nav-link" data-toggle="dropdown" aria-expanded="false" id="link-supports" href="#">Bantuan</a>
          <div class="dropdown-menu">
            <a href="{{ url('/pusat_bantuan') }}" class="dropdown-item"><img src="/img/support_pusat_bantuan.png">&emsp;Pusat Bantuan</a>
            <a href="{{ url('/partner_page') }}" class="dropdown-item"><img src="/img/support_partner_page.png">&emsp;Halaman Partner</a>
            <a href="{{ url('/faq') }}" class="dropdown-item"><img src="/img/support_FAQ.png">&emsp;FAQ</a>
            <a href="{{ url('/kontak_kami') }}" class="dropdown-item"><img src="/img/support_kontak_kami.png">&emsp;Kontak Kami</a>
          </div>
        </li>
        @if (strtolower(session('role')) == 'superuser')
        <li class="nav-item"><a class="nav-link" href="{{ url('/billing') }}">Pembayaran</a></li>
        <li class="nav-item dropdown">
          <a class="dropdown-toggle nav-link" data-toggle="dropdown" aria-expanded="false" id="link-setting" href="#">Pengaturan</a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="{{ url('/general-setting') }}"><img src="img/icon_setting.png">&emsp;Pengaturan Umum</a>
            <a class="dropdown-item" href="{{ url('/usermanagement') }}"><img src="img/icon_manajemen_user.png">&emsp;Manajemen User</a>
          </div>
        </li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/modul') }}">Modul</a></li>
        @endif
      </ul>
    </div>
    
    <ul class="navbar-nav ml-auto">
      <li class="dropdown">
        <a class="dropdown-toggle" style="color: black;" id="profile-drop" href="#" data-toggle="dropdown" aria-expanded="false">{{ session('name') }}</a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="profile-drop">
          <a class="dropdown-item" href="javascript:ShowForm('Ganti Password')">Reset Password</a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
          </form>
          <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Keluar</a>
        </div>
      </li>
      <li class="nav-item"><i class="fa fa-user-circle" id="profile" style="color:#00DF98;"></i></li>
    </ul>
  </div>
</nav>
  <div id="acountchangepassword" style="display: none;">
    <h3 id="formTitle">Ganti Password</h3>
    <form action="{{ route('change.password') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="currentPassword" class="form-label">Password Saat Ini</label>
            <input type="password" class="form-control" id="currentPassword" name="currentPassword" required>
        </div>
        <div class="mb-3">
            <label for="newPassword" class="form-label">Password Baru</label>
            <input type="password" class="form-control" id="newPassword" name="newPassword" required>
        </div>
        <div class="mb-3">
            <label for="newPasswordConfirmation" class="form-label">Konfirmasi Password Baru</label>
            <input type="password" class="form-control" id="newPasswordConfirmation" name="newPasswordConfirmation" required>
        </div>
        <button type="submit" class="btn btn-primary">Ganti Password</button>
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('acountchangepassword').style.display='none'">Batal</button>
    </form>
</div>


<script type="text/javascript">
    function ShowForm(title) {
      $(".btn-kirim-popup").attr('disabled', false);
      $('#messages').hide();
      $('#messages').html('');
      $("#oldpassword").attr('class', 'form-control HMS-form-style');
      $("#formResetPassword").trigger("reset");
      $('#modal-popup').modal('show');
      $('#popup-title').html(title);
    }

    $("#formResetPassword").validate({
      rules       : {
        oldpassword: {
          required: true
        },
        password_baru: {
          required: true
        },
        konfirmasi_password: {
          required:true,
          equalTo: "#password_baru"
        }
      },
      submitHandler : function (e) {
        const url       = "dashboard/submitresetpassword";
        const form      = document.getElementById("formResetPassword");
        postFormReset(url, form);
      }
    });

    function postFormReset(url, form) {
      $.ajax({
        type        : 'POST',
        url         : url,
        enctype     : 'multipart/form-data',
        processData : false, 
        contentType : false,
        cache       : false,
        dataType    : 'json',
        data        : new FormData(form),
        beforeSend: function () {
          loading();
        },
        success: function (res) {
          Swal.close();
          if (res == 'success') {
            success(res);
            setTimeout(function(){
              location.reload();
            }, 2000);
          } else {
            failed(res);
          }
        },
        error: function (xhr) {
          failed("Sistem sedang gangguan");
        },
      });
    }

    function loading() {
        let timerInterval
        Swal.fire({
        title: 'Loading...',
        html: '',
        timer: 60000,
        timerProgressBar: true,
        didOpen: () => {
            Swal.showLoading()
            const b = Swal.getHtmlContainer().querySelector('b')
            timerInterval = setInterval(() => {
            b.textContent = Swal.getTimerLeft()
            }, 100)
        },
        willClose: () => {
            clearInterval(timerInterval)
        }
        }).then((result) => {
        if (result.dismiss === Swal.DismissReason.timer) {
            console.log('I was closed by the timer')
        }
        })
    }

    function success(msg) {
        Swal.fire({
        title: 'Berhasil',
        text: "",
        icon: 'success',
        showCancelButton: false,
        allowOutsideClick: false,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oke'
        }).then((result) => {
        if (result.isConfirmed) {
            location.reload();
        }
        })
    }

    function failed(msg) {
        Swal.fire(
        msg,
        '',
        'warning'
        )
    }
  </script>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <link rel="icon" href="HMS-icon.png" type="image/png" sizes="16x16">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sofia+Sans:wght@600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,400i" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Rubik:400,700" rel="stylesheet">
    <link rel="stylesheet" href="css/ProximaNovaRegular.css">
    <link rel="stylesheet" href="css/Custom-File-Upload.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.3.1/css/swiper.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/Navigation-with-Button.css">
    <link rel="stylesheet" href="css/Simple-Slider.css">
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</head>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-md">
    <a href="/">
    <img src="img/Color.png" alt="HMSoft" class="logo-custom ms-5 img-fluid">
    </a>
    <button class="navbar-toggler" "" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
  <div class="collapse navbar-collapse justify-content-center" id="navbarSupportedContent">
      <ul class="navbar-nav mb-2 mb-lg-0">
      <li class="nav-item">
          <a class="nav-link" href="/tentang_kami">Tentang Kami</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Fitur</a>
        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="{{ url('/modul_faskes') }}"> <img src="img/fitur_modul_faskes.png" class="me-3">Modul Faskes</a></li>
            <li><a class="dropdown-item" href="{{ url('/modul_pendaftaran') }}"> <img src="img/fitur_modul_pendaftaran.png" class="me-3" >Modul Pendaftaran</a></li>
            <li><a class="dropdown-item" href="{{ url('/modul_dokter') }}"> <img src="img/fitur_modul_dokter.png" class="me-3">Modul Dokter</a></li>
            <li><a class="dropdown-item" href="{{ url('/modul_farmasi') }}"> <img src="img/fitur_modul_farmasi.png" class="me-3">Modul Farmasi</a></li>
            <li><a class="dropdown-item" href="{{ url('/modul_kasir') }}"> <img src="img/fitur_modul_kasir.png" class="me-3">Modul Kasir</a></li>
        </ul>
        </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Support</a>
        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="{{ url('/pusat_bantuan') }}"> <img src="img/support_pusat_bantuan.png" class="me-3">Pusat Bantuan</a></li>
            <li><a class="dropdown-item" href="{{ url('/partner_page') }}"> <img src="img/support_partner_page.png" class="me-3" >Partner Page</a></li>
            <li><a class="dropdown-item" href="{{ url('/faq') }}"> <img src="img/support_FAQ.png" class="me-3">FAQ</a></li>
            <li><a class="dropdown-item" href="{{ url('/kontak_kami') }}"> <img src="img/support_kontak_kami.png" class="me-3">Kontak Kami</a></li>
        </ul>
      </li>
    </div>
      </ul> 
      
     
      <div class="d-flex me-5">
        @if (!empty($fullname))
            <div class="dropdown">
                <a class="dropdown-toggle color-black HMS-font" data-toggle="dropdown" aria-expanded="false" id="profile-drop" href="#">{{ $fullname }}</a>
                <div class="dropdown-menu dropdown-menu-right" role="menu">
                    <!-- <a class="dropdown-item" role="presentation" href="javascript:ShowForm('Ganti Password','acountchangepassword')">Reset Password</a> -->

                    <a class="dropdown-item" role="presentation" href="{{ url('dashboard') }}">Dashboard</a>
                    <div class="dropdown-divider" role="presentation"></div>
                    <a class="dropdown-item" role="presentation" href="{{ url('dashboard/logout') }}">Keluar</a>
                </div>
            </div>
        @else
            <a href="{{ url('/login') }}">
              <button class="HMS-btn-blue" type="submit">Login</button>
            </a>
        @endif
            
      </div>
     
      </li>
      
        
    </nav>
<div>
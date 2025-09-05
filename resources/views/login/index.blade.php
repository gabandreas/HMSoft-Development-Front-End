<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HMSoft - Healthcare Management Software</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sofia+Sans:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:400,400i">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Rubik:400,700">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</head>
<x-logintemp></x-logintemp>
<div class="col hms-login-style">
    <div class="container">
        <h2 class="color-green HMS-B-font">Login</h2>
        <p class="color-black HMS-login-p">Selamat Datang di <b>HMSoft</b></p>
        <p class="color-gray HMS-font">Silahkan masuk untuk memulai layanan kami</p>
        <form id="form" method="POST" action="/login"> 
            @csrf
            <div class="form-group">
                <div class="message"></div>
            </div>
                <div class="form-group">
                    <div class="color-gray HMS-font">Email</div>
                    <input class="form-control color-black bg-color-gray HMS-font" type="text" id="email" name="email" placeholder="Email" required autofocus value="{{old ('email')}}">
                    @error('email')
                        <div class="invalid-feedback">
                            {{$message}}
                        </div>
                    @enderror      
                </div>
                <div class="form-group" style="position:relative;">
                    <div class="color-gray HMS-font">Password</div>
                    <input class="form-control color-black bg-color-gray HMS-font" style="position:relative;" type="password" id="password" name="password" placeholder="Password" required>
                    <img onclick="show_pass()" id="pass_icon" src="img/Invisible.png" style="position:absolute; top:40%; right:2%; cursor:pointer;">
                </div>
            <div class="form-group">
                <a id="link-forget-pass" href="">Anda Lupa Password?</a>
            </div>
            <div class="form-group text-center" style="padding-top: 42px;">
                <button class="btn-color-white HMS-btn-green HMS-B-font" id="btn-login" type="submit" style="font-size: 26px;">Masuk</button>
            </div>
            <a class="btn color-white HMS-btn-blue" href="/register" style="font-size: 26px;" id="btn-daftar">Daftar</a>
        </form>
    </div>
</div>
<script type="text/javascript">
function checkForm(action){
    var allData = $('#form').serializeArray();
    $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
    $('#btn-login').attr("disabled", false);
     $.post(action,allData, function(data, status){
        
       var result = JSON.parse(data); 
        if(result.message=='1'){ 
            location.href="/dashboard";
            
        }else{
            $('.message').html(result.message).show();
        }
        $('#btn-login').attr("disabled", false);    
       
    }); 
    return false;
} 

function show_pass(){
        var passwordInput = document.getElementById("password");
        // Toggle antara tipe password dan text
        if (passwordInput.type === "password") {
            passwordInput.type = "text"; // Menampilkan password
        } else {
            passwordInput.type = "password"; // Menyembunyikan password
        }
    }

</script>

<x-navbar></x-navbar>
<style>
    .term:hover {
        text-decoration: underline;
        color: #e44c53;
    }

    .term {
        color: #e44c53;
        /* text-decoration: underline; */
    }
</style>
<section style="margin: 50px 0px 150px 0px;margin-top: 50px;">
    <div class="container">
        <div class="row">
            <div class="col text-center">
                <h2 class="color-black HMS-B-font" style="padding-bottom:20px;">Registrasi</h2>
                <p class="color-gray HMS-font" style="padding-bottom:40px;">Silahkan lakukan registrasi terlebih dahulu untuk memulai demo layanan kami</p>
            </div>
        </div>
        <div class="row" id="row-demo" style="background-color: #E6FCF5;margin: 0px 150px;">
            <div class="col" style="padding: 36px;">
                <h5 class="color-green HMS-B-font" style="margin: 8px 0px;margin-bottom: 24px;">DAPATKAN DEMO SECARA GRATIS!</h5>
                <p class="color-gray HMS-font">Dengan Fitur penuh yang sesuai dengan kebutuhan Fasilitas Layanan Kesehatan anda.</p>
                <p class="color-gray HMS-font">1. Akses Semua Modul<br>2. Gratis dalam 30 hari percobaan<br>3. Tanpa batasan user!!</p>
            </div>
        </div>
        <div class="row" style="margin: 30px 150px;">
            <div class="col text-center">
                <form id="form">
                    <div class="form-group message-div" style="display: none">
                        <div class="message" style="display: none"> </div>
                    </div>
                    <div class="form-group">
                        <div class="form-row">
                            <div class="col">
                                <label for="" class="color-gray HMS-font ml-2">Nama Depan</label>
                                <input class="form-control HMS-form-style" type="text" id="nama-depan" required="" placeholder="Nama Depan PIC*" name="namadepan">
                            </div>
                            <div class="col">
                                <label for="" class="color-gray HMS-font ml-2">Nama Belakang</label>
                                <input class="form-control HMS-form-style" type="text" id="nama-blkng" required="" placeholder="Nama Belakang PIC*" name="namablkng">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="" class="color-gray HMS-font ml-2">Email</label>
                        <input class="form-control HMS-form-style" type="text" id="email" required="" placeholder="Email PIC*" name="email">
                    </div>
                    <div class="form-group">
                        <label for="" class="color-gray HMS-font ml-2">Phone Number</label>
                        <input class="form-control HMS-form-style" type="tel" id="no-hp" name="nohp" placeholder="+62 8521....." required="">
                    </div>
                    <div class="form-group">
                        <label for="" class="color-gray HMS-font ml-2">Provinsi</label>
                        <select class="custom-select HMS-select-style" id="prov-select" name="provselect" onchange="get_kotkab(this.value)" required="">
                            <option value="" disabled selected>Pilih Provinsi</option>
                        </select>
                        <input type="hidden" name="prov" id="prov">
                    </div>
                    <div class="form-group">
                        <label for="Kota/Kabupaten"></label>
                        <select class="custom-select HMS-select-style" onchange="getkotkabname()" id="kotkab-select" name="kotkabselect" required="">
                            <option value="" disabled selected>Pilih Provinsi Terlebih Dahulu</option>
                        </select>
                        <input type="hidden" name="kotkab" id="kotkab">

                    </div>
                    <div class="form-group">
                        <label for="" class="color-gray HMS-font ml-2">Nama Faskes</label>
                        <input class="form-control HMS-form-style" type="text" id="nama-faskes" required="" placeholder="Nama Faskes*" name="namafaskes">
                    </div>
                    <div class="form-group" style="display: none;">
                        <label for="" class="color-gray HMS-font ml-2">Jenis Fasilitas</label>
                        <select class="custom-select HMS-select-style" id="fasilitas" name="fasilitas" required="">
                            <option value="" disabled>Pilih Jenis Fasilitas*</option>
                            <option value="Klinik">Klinik</option>
                            <option value="Praktek Sendiri">Praktek Sendiri</option>
                            <option value="Puskesmas" selected>Puskesmas</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <div class="form-row">
                            <div class="col-xl-12" style="position:relative;">
                                <label for="" class="color-gray HMS-font ml-2">Password</label>
                                <input type="password" class="form-control HMS-form-style" id="password" style="position:relative;" placeholder="Password*" name="password" required minlength="8" />
                                <img onclick="showpass()" id="pass_icon" src="img/Invisible.png" style="position:absolute; top:48%; right:2%; cursor:pointer;">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="form-row">
                            <div class="col-xl-11 text-left">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="term" class="custom-control-input" id="customCheck1" onchange="checklistTerm(this)">
                                    <label class="custom-control-label color-gray HMS-font" for="customCheck1">Saya menyetujui<a class="term" target="_blank" href="('term_condition') ?>"> Syarat dan Ketentuan </a> aplikasi HMSoft</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group text-center" style="margin-top: 38px;">
                        <button class="btn color-white HMS-btn-green" style="width:100%;" id="btn-kirim" type="submit" disabled>Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>



<script type="text/javascript" src="assets/js/getprovkotkab.js"></script>
<script type="text/javascript">
    getprov();

    $("#form").validate({
        rules       : {
            namadepan: {
                required: true
            },
            namablkng: {
                required: true
            },
            email: {
                required: true,
                email: true
            },
            nohp: {
                required: true,
                number: true
            },
            provselect: {
                required: true
            },
            kotkabselect: {
                required: true
            },
            namafaskes: {
                required: true
            },
            fasilitas: {
                required: true
            },
            password: {
                required: true
            }
        },
        submitHandler : function (e) {
        const url       = "('coba_gratis/submit_regist')";
        const form      = document.getElementById("form");
        postForm(url, form);
        }
    });

    function checklistTerm(e) {
        if (e.checked == true) {
            $('#btn-kirim').prop('disabled', false);

        } else {
            $('#btn-kirim').prop('disabled', true);
        }
    }

    function postForm(url, form) {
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
            if (res == 'success') {
                success('Registrasi Berhasil');
            } else {
                failed(res);
            }
        },
        error: function (xhr) {
            failed('System error, Please contact your administrator');
        },
        });
    }
    
    function showpass() {
        if ($("#password").attr("type") == "password") {
            $("#password").attr("type", "text");
            $("#pass_icon").attr("src", "img/Visible.png");
        } else {
            $("#password").attr("type", "password");
            $("#pass_icon").attr("src", "img/Invisible.png");
        }
        // var pass = document.getElementById("password");
        // if (pass.type === "password") {
        //     document.getElementById("iconpass").className = "fa fa-eye-slash";
        //     pass.type = "text";
        // } else {
        //     document.getElementById("iconpass").className = "fa fa-eye";
        //     pass.type = "password";
        // }
    }

    function success(msg) {
        Swal.fire({
            title: 'Berhasil',
            text: "",
            icon: 'success',
            showCancelButton: false,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Oke'
            }).then((result) => {
            if (result.isConfirmed) {
                window.location = "login";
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
</script>

<x-navbar></x-navbar>
<div class="kontak-hms">
    <div style="margin: 0px 0px 150px 0px;">
        <div class="container" style="padding-top: 75px; max-width: 800px;"> <!-- Batasan lebar container -->
            <div class="row">
                <div class="col-12 text-center">
                    <h2 class="color-black HMS-B-font" style="text-align: center;">Hubungi Kami</h2>
                    <p class="color-gray HMS-font" style="text-align: center;">Hubungi kami untuk informasi lebih lanjut mengenai fitur dan layanan aplikasi HMSoft. Kami senang berbagi informasi dengan anda</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10"> <!-- Mengatur lebar form -->
                    <form method="post" action="" id="form-kontak" onsubmit="" style="padding: 20px;"> <!-- Menambahkan padding pada form -->
                    @csrf
                        <div class="form-group row">
                            <label for="nama" class="col-md-4 col-form-label color-gray HMS-font" style="padding-top: 7px;">Nama</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control color-black bg-color-gray HMS-font" id="nama" name="nama" style="margin-bottom: 10px; width: 100%;"> <!-- Menambahkan width 100% -->
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label color-gray HMS-font" style="padding-top: 7px;">Email</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control color-black bg-color-gray HMS-font" id="email" name="email" style="margin-bottom: 10px; width: 100%;">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="subject" class="col-md-4 col-form-label color-gray HMS-font" style="padding-top: 7px;">Subject</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control color-black bg-color-gray HMS-font" id="subject" name="subject" style="margin-bottom: 10px; width: 100%;">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="question-txt-area" class="col-md-4 col-form-label color-gray HMS-font" style="padding-top: 7px;">Pertanyaan</label>
                            <div class="col-md-8">
                                <textarea class="form-control color-black bg-color-gray HMS-font" id="question-txt-area" name="question" style="margin-bottom: 10px; width: 100%;"></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-4"></div>
                            <div class="col-md-8 form-check text-left">
                                <input class="form-check-input" type="checkbox" id="setuju" name="setuju" onclick="kliksetuju()">
                                <label class="form-check-label" for="setuju" style="font-family: Rubik, sans-serif;color: #919191;font-size: 12px;">
                                    Saya berkenan pada HMSoft untuk menyimpan informasi yang saya kirim
                                </label>
                            </div>
                        </div>
                        <div class="form-group row justify-content-end">
                            <div class="col-md-8 text-end"> <!-- Memindahkan tombol ke kanan -->
                                <button class="btn text-center color-white HMS-btn-green" style="font-size: 18px;" id="btn-hubungi" type="submit">Kirim</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>




<script type="text/javascript">

     $(document).ready(function() {
        $("#btn-hubungi").attr("disabled", true);
      });

       function kliksetuju(){
        if ($("#setuju").is(":checked")) {
              $("#btn-hubungi").attr("disabled", false);
        }else{
            $("#btn-hubungi").attr("disabled", true);
        }
       }

      function checkPost(action){
      var allData = $('#form-kontak').serializeArray();
      $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
      $('#btn-hubungi').attr("disabled", true);

      $.post(action,allData, function(data, status){
        var result = JSON.parse(data);
        // console.log(result);
           $('.message').html(result.message).show(); 
           $('#btn-hubungi').attr("disabled", false);  
        
      });
      return false;
    }
</script>



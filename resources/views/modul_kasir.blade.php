<x-navbar></x-navbar>
<section id="modul" style="padding-top: 30px;">
    <div class="container-fluid" style="padding-bottom: 60px;">
        <div class="row text-center">
            <div class="col-md-12 col-lg-12 offset-lg-0" style="padding: 25px 0px;">
            <a href="{{ route('modul_faskes') }}" class="btn color-black  HMS-font modul-hover" role="button" style="margin: 5px;">Modul Faskes</a>
            <a href="{{ route('modul_pendaftaran') }}" class="btn color-black  HMS-font modul-hover" role="button" style="margin: 5px;">Modul Pendaftaran</a>
            <a href="{{ route('modul_dokter') }}" class="btn color-black  HMS-font modul-hover" role="button" style="margin: 5px;">Modul Dokter</a>
            <a href="{{ route('modul_farmasi') }}" class="btn color-black  HMS-font modul-hover" role="button" style="margin: 5px;">Modul Farmasi</a>
            <a href="{{ route('modul_kasir') }}" class="btn color-green bg-color-gray HMS-font" role="button" style="margin: 5px;">Modul Kasir</a>
        </div>
    </div>
    <div class="row" style="padding: 15px 0px;padding-top: 40px;">
        <div class="col-lg-4 offset-lg-2 text-center"><img class="img-fluid" src="/img/home-kasir.png"></div>
        <div class="col-lg-4">
            <h4 class="HMS-modul">Modul Kasir</h4>
            <p class="color-gray HMS-font">Modul Kasir HMSoft membantu bagian Kasir dalam mengelola kegiatan transaksi pembayaran pemeriksaan Pasien di dalam Fasilitas Layanan Kesehatan Anda. Dari pembayaran Layanan Rawat Jalan dan Farmasi (Resep Obat). Mencetak invoice Riwayat pembayaran juga dapat dilihat secara detail dan dapat dicetak ulang.</p>
        </div>
    </div>
    <div class="row" style="padding: 15px 0px;padding-top: 40px;">
        <div class="col-lg-4 offset-lg-2 text-center"><img class="img-fluid" src="/img/pembayaran-kasir.png"></div>
        <div class="col-lg-4">
            <h4 class="HMS-modul">Pembayaran Pasien</h4>
            <p class="color-gray HMS-font">Pencarian pasien dalam daftar sesuai dengan nama atau jumlah tagihan. Proses pembayaran yang mudah dan sudah tertera tagihan yang sesuai dengan jenis pemeriksaan pasien. Mencetak invoice untuk pasien dan bagian finance di fasilitas kesehatan Anda.</p>
        </div>
    </div>
    <div class="row" style="padding: 15px 0px;padding-top: 40px;">
        <div class="col-lg-4 offset-lg-2 text-center"><img class="img-fluid" src="/img/riwayat-kasir.png"></div>
        <div class="col-lg-4">
            <h4 class="HMS-modul">Riwayat Pembayaran</h4>
            <p class="color-gray HMS-font">Pencarian riwayat pembayaran pasien dalam daftar sesuai dengan nama atau jumlah tagihan. Melihat detail dan mencetak ulang apabila diperlukan.</p>
        </div>
    </div>
</div>
</div>

</section>
<x-coba_gratis></x-coba_gratis>
<x-footer></x-footer>
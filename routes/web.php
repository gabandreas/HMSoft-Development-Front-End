<?php

use App\Http\Controllers\admfaskes\Home;
use App\Http\Controllers\admfaskes\Laporan;
use App\Http\Controllers\admfaskes\Settings;
use App\Http\Controllers\admpusat\Settings as AdmpusatSettings;
use App\Http\Controllers\admpendaftaran\HomePendaftaran;
use App\Http\Controllers\admpendaftaran\Pendaftaran;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\dokter\HomeDokter;
use App\Http\Controllers\dokter\RawatJalan;
use App\Http\Controllers\farmasi\HomeFarmasi;
use App\Http\Controllers\farmasi\Inventory;
use App\Http\Controllers\farmasi\Resep;
use App\Http\Controllers\farmasi\SatuanObat;
use App\Http\Controllers\Fitur;
use App\Http\Controllers\kasir\Cetak;
use App\Http\Controllers\kasir\HomeKasir;
use App\Http\Controllers\kasir\Layanan;
use App\Http\Controllers\kasir\Report;
use App\Http\Controllers\kasir\Summary;
use App\Http\Controllers\Login;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Modul;
use App\Http\Controllers\ProvKotKab;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserManagement;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\Route;
use PhpParser\Node\Stmt\Return_;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/product', function () {
    return view('product');
});
Route::get('/tentang_kami', function () {
    return view('tentang_kami');
});
Route::get('/contact', function () {
    return view('contact');
});
Route::get('/form', function () {
    return view('form');
});
Route::get('/modul_faskes', function () {
    return view('modul_faskes'); 
})->name('modul_faskes');

Route::get('/modul_pendaftaran', function () {
    return view('modul_pendaftaran');
})->name('modul_pendaftaran');

Route::get('/modul_dokter', function () {
    return view('modul_dokter'); 
})->name('modul_dokter');

Route::get('/modul_farmasi', function () {
    return view('modul_farmasi'); 
})->name('modul_farmasi');

Route::get('/modul_kasir', function () {
    return view('modul_kasir'); 
})->name('modul_kasir');


Route::get('/pusat_bantuan', function () {
    return view('pusat_bantuan'); 
});

Route::get('/partner_page', function () {
    return view('partner_page');
});

Route::get('/faq', function () {
    return view('faq'); 
});

Route::get('/kontak_kami', function () {
    return view('kontak_kami'); 
});

//Route Login
Route::get('/login', [LoginController::class, 'index']);

Route::post('/login', [LoginController::class, 'authenticate']);

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::post('/change-password', [LoginController::class, 'changePassword'])->name('change.password');

Route::get('/register', [RegisterController::class, 'index']);





//Route Dashboard
Route::get('/dashboard', [DashboardController::class, 'index']);

Route::get('/billing', [BillingController::class, 'index']);

Route::get('/pusat-bantuan', [DashboardController::class, 'pusat_bantuandash']);

Route::get('/partner', [DashboardController::class, 'partnerdash']);

Route::get('/faq', [DashboardController::class, 'faqdash']);

Route::get('/kontak-kami', [DashboardController::class, 'kontak_kamidash']);

Route::get('/general-setting', [DashboardController::class, 'general_setting']);

Route::get('/usermanagement', [UserManagement::class, 'index']);

Route::get('/tambah-user', [UserManagement::class, 'tambahuser']);

Route::get('province', [ProvKotKab::class, 'province']);

Route::post('/usermanagement/submit_data_general', [UserManagement::class, 'submit_data_general'])->name('form.general');

Route::post('/usermanagement/submit_data_pendidikan', [UserManagement::class, 'submit_data_pendidikan'])->name('form.pendidikan');

Route::post('/usermanagement/submit_data_user', [UserManagement::class, 'submit_data_pendidikan']);

Route::post('/provkotkab/get_kotkab', [ProvKotKab::class, 'get_kotkab']);






// ROUTE ADMINISTRASI FASKES SETTING
Route::get('/adm-faskes', [Home::class,'index']);

Route::get('/setting_poli', [Settings::class,'index']);

Route::get('/setting_dokter', [Settings::class,'setting_dokter']);

Route::get('/setting_tarif', [Settings::class,'setting_tarif']);

Route::get('/edit_tarif/{id}/{rateComponent}/{price}/{notes}/{rateType}', [Settings::class,'edit_komp_tarif']);

Route::get('/tambah_setting_tarif', [Settings::class,'tambah_setting_tarif']);

Route::get('/setting_jadwal', [Settings::class,'setting_jadwal']);

Route::get('/setting_jadwal_dokter', [Settings::class,'jadwal_dokter']);

Route::get('/setting_icdx', [Settings::class,'icdx']);

Route::get('/setting_get_icdx', [Settings::class,'get_data_tables']);

Route::get('/tambah_icdx', [Settings::class,'tambah_icdx']);

Route::post('/seticdxprice', [Settings::class,'seticdxprice']);

Route::get('/asuransi', [Settings::class,'asuransi']);

Route::get('/edit_asuransi/{nomor}',[Settings::class,'edit_asuransi']);

Route::get('/payment_method',[Settings::class,'metode_pembayaran']);

Route::get('/getlistbankmet{mettype}',[Settings::class,'getlistbankmet']);

Route::get('/setting_rm' , [Laporan::class,'rekam_medis']);

Route::get('/detail_rm/{medicalRecord}' , [Laporan::class,'periksa_pasien']);

Route::get('/detail_all_rm/{poliQueueId}/{medicalRecord}' , [Laporan::class,'detail_all_rm']);















//Route Administrasi Faskes Laporan

Route::get('/adm-faskes/laporan/grafik', [Laporan::class,'grafik']);

Route::get('/adm-faskes/laporan/harian_poli', [Laporan::class,'harian_poli']);

Route::get('/adm-faskes/laporan/edit_penjamin', [Laporan::class,'edit_penjamin']);

Route::get('/adm-faskes/laporan/penyakit_rajal', [Laporan::class,'report_penyakit_rajal']);

Route::post('/adm-faskes/laporan/penyakit_rajal', [Laporan::class,'report_penyakit_rajal']);

Route::get('/adm-faskes/laporan/report_dasar_faskes', [Laporan::class,'report_dasar_faskes']);



Route::get('/adm-faskes/editusermodule',[Home::class,'profile']);
Route::get('/home/ganti_password', [Home::class, 'ganti_password'])->name('ganti.password');






Route::get('/adm-pendaftaran/home', [HomePendaftaran::class,'index']);
Route::get('/adm-pendaftaran/pendaftaran_pasien', [Pendaftaran::class,'pendaftaran_pasien']);
Route::get('/adm-pendaftaran/tambah_pasien', [Pendaftaran::class,'tambah_pasien']);
Route::post('/adm-pendaftaran/getkotkab',[Pendaftaran::class,'getkotkab']);
Route::post('/adm-pendaftaran/getkecamatan',[Pendaftaran::class,'getkecamatan']);
Route::post('/adm-pendaftaran/getkelurahan',[Pendaftaran::class,'getkel']);
Route::get('/adm-pendaftaran/pendaftaran-antrian',[Pendaftaran::class,'pendaftaran_antrian']);
Route::get('/adm-pendaftaran/detail_pasien/{nomor}',[Pendaftaran::class,'detail_pasien']);
Route::get('/adm-pendaftaran/cetak_kartu_pasien/{nomor}',[Pendaftaran::class,'cetakkartupasien']);
Route::get('/adm-pendaftaran/edit_pendaftaran_pasien/{nomor}',[Pendaftaran::class,'edit_pasien']);
Route::post('/adm-pendaftaran/show_dokter_detail',[Pendaftaran::class,'show_dokter_detail']);


Route::get('/dokter/home',[HomeDokter::class,'index']);
Route::get('/dokter/rawat_jalan',[RawatJalan::class,'index']);
Route::get('/dokter/setting_rm',[RawatJalan::class,'rekam_medis']);
Route::get('/dokter/detail_rm/{nomor}',[RawatJalan::class,'periksa_pasien']);
Route::post('/dokter/submit_pinjam_rm',[RawatJalan::class,'submit_pinjam_rm']);
Route::get('/dokter/riwayat_rawatjalan',[RawatJalan::class,'riwayat_pemeriksaan']);
Route::post('/dokter/riwayat_rawatjalan',[RawatJalan::class,'riwayat_pemeriksaan']);
Route::get('/dokter/pasien_periksa/{idpasien}',[RawatJalan::class,'pasien_periksa']);
Route::get('/detail_all_rm_dokter/{poliQueueId}/{medicalRecord}' , [RawatJalan::class,'detail_all_rm']);


Route::get('/farmasi/home',[HomeFarmasi::class,'index']);
Route::get('/farmasi/resep_rawat_jalan',[HomeFarmasi::class,'resep']);
Route::middleware('auth')->group(function () {
    Route::post('/farmasi/updatepassword', [HomeFarmasi::class, 'update_password']);
});
Route::get('/logout', [HomeFarmasi::class, 'logout'])->name('logout');
// Route::get('/farmasi/profile',[HomeFarmasi::class,'profile']);
Route::get('/farmasi/profile',[Home::class,'profile']);
Route::get('/farmasi/riwayat_rajal',[Resep::class,'resep_selesai']);
Route::get('/farmasi/mutasi_obat',[Resep::class,'mutasi_obat']);
Route::post('/farmasi/mutasi_obat',[Resep::class,'mutasi_obat']);
Route::get('/farmasi/satuan_obat',[SatuanObat::class,'index']);
Route::get('/farmasi/bentuk_obat',[SatuanObat::class,'bentuk_obat']);
Route::get('/farmasi/inventory',[Inventory::class,'inventory']);
Route::get('/farmasi/edit_inventory',[Inventory::class,'edit_inventory_obat']);
Route::get('/farmasi/inventory_non_obat',[Inventory::class,'inventory_non_obat']);
Route::get('/farmasi/konversi_obat',[Inventory::class,'konversi_obat']);
Route::get('/farmasi/menu_konversi/{medicine_id}',[Inventory::class,'menu_konversi']);
Route::get('/farmasi/riwayat_obat',[Inventory::class,'riwayat_obat']);
Route::get('/farmasi/history',[Inventory::class,'history']);
Route::get('/farmasi/popup_detail_history/{cancelId}',[Inventory::class,'show_detail_history']);


Route::get('/kasir/home',[HomeKasir::class,'index']);
Route::get('/logout', [HomeKasir::class, 'logout'])->name('logout');
Route::middleware('auth')->group(function () {
    Route::post('/farmasi/updatepassword', [HomeKasir::class, 'update_password']);
});
Route::get('/kasir/daftar_pembayaran',[Layanan::class,'index']);
Route::get('/kasir/daftar_pembayaran/detail_rawat_jalan/{bill_id}',[Layanan::class,'detail_daftar_pembayaran']);
Route::get('/kasir/riwayat_pembayaran',[Layanan::class,'riwayat_pembayaran']);
Route::get('/rawat_jalan/show_cetak/{id}', [Layanan::class, 'show_cetak']);
Route::get('/report/summary', [Summary::class, 'summary']);
Route::post('/shift/update-status', [Summary::class, 'updateStatus']);
Route::post('/shift/close', [Summary::class, 'closeShift'])->name('shift.close');
Route::get('/kasir/report/{shiftCashierId}', [Report::class, 'index']);
Route::post('/kasir/report/{shiftCashierId}', [Report::class, 'index']);
Route::get('/kasir/cetak_tebus_dalam', [Cetak::class, 'cetak_tebus_dalam']);
Route::get('/kasir/cetak_tebus_luar', [Cetak::class, 'cetak_tebus_luar']);
Route::get('/kasir/print_resep/{poliQueueId}/{bill_id}/{puskesmasId}', [Cetak::class, 'print_cetak_dalam']);
Route::post('/toggle-shift-status', [Summary::class, 'toggleShiftStatus'])->name('toggle.shift.status');




Route::get('/modul',[Modul::class, 'index']);
Route::post('/modul',[Modul::class, 'create_modul']);










<x-nav-dash></x-nav-dash>
<section>
    <div class="container" style="padding-top: 75px;">
        <div class="row">
            <div class="col text-center">
                <h3 class="HMS-B-font bill-h">User Management</h3>
            </div>
        </div>

        <form method="POST" id="form">
            <div class="row mt-3">
                <div class="col-12 col-md-4 d-flex">
                    <input class="form-control HMS-form-style" type="text" name="search" id="search" placeholder="Cari...">
                    <button onclick="formPost()" type="button" id="btn-search" class="HMS-btn-purple mx-1" style="font-size:16px;"> Cari </button>
                </div>
                <div class="col-12 col-md-5"></div>
                <div class="col-12 col-md-3">
                    <a href="/tambah-user" class="btn HMS-btn-green float-right" style="width:170px;font-size:16px;">
                        <img src="img/icon_plus.png"> Tambah User
                    </a>
                </div>
            </div>

            <div id="dataUser"></div>
        </form>
    
    </div>
</section>

<!-- Modal Non Aktifkan User -->
<div class="modal fade" id="modalDisable" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body py-4">
        <form id="formDisable">
            <input type="hidden" name="id" id="idDisable" value="">
            <div class="row">
                <div class="col-12 mb-4">
                    <h5 class="modal-title text-center">Non Aktifkan User</h5>
                </div>
                <div class="col-12 text-center">
                    Anda yakin akan menonaktifkan user ini?
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="justify-content-center text-center">
                        <a class="btn HMS-btn-kembali-green mx-1" data-dismiss="modal">Kembali</a>
                        <button class="btn HMS-btn-green mx-1" style="width:70px;font-size:16px;" type="submit">Ya</button>
                    </div>
                </div>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Atur Sebagai Super Admin -->
<div class="modal fade" id="modalUser" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body py-4">
        <form id="formUser">
            <input type="hidden" name="id" id="idUser" value="">
            <div class="row">
                <div class="col-12 mb-4">
                    <h5 class="modal-title text-center">Atur Sebagai Super Admin</h5>
                </div>
                <div class="col-12 text-center">
                    Anda yakin akan membuat user ini menjadi Super Admin?
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="justify-content-center text-center">
                        <a class="btn HMS-btn-kembali-green mx-1" data-dismiss="modal">Tidak</a>
                        <button class="btn HMS-btn-green mx-1" style="width:70px;font-size:16px;" type="submit">Ya</button>
                    </div>
                </div>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Aktifkan User -->
<div class="modal fade" id="modalActivated" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body py-4">
        <form id="formActivated">
            <input type="hidden" name="id" id="idActivated" value="">
            <input type="hidden" name="status" id="statusUser" value="">
            <div class="row">
                <div class="col-12 mb-4">
                    <h5 class="modal-title text-center" id="aktifasi"></h5>
                </div>
                <div class="col-12 text-center" id="aktifasi_text"></div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="justify-content-center text-center">
                        <a class="btn HMS-btn-kembali-green mx-1" data-dismiss="modal">Tidak</a>
                        <button class="btn HMS-btn-green mx-1" style="width:70px;font-size:16px;" type="submit">Ya</button>
                    </div>
                </div>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Table with Data -->
<div class="container">
<div class="row mt-3">
    <div class="col-12">
        <div class="table-responsive text-center HMS-font table-borderless HMS-table-style">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. Hp</th>
                        <th>Role</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="HMS-font">
                 @if (count($data['content']) > 0)
                    @foreach ($data['content'] as $no => $user)
                <tr>
                    <td class="text-center">{{ $no + 1 }}</td>
                    <td class="text-center">{{ $user['fullname'] }}</td>
                    <td class="text-center">{{ $user['email'] }}</td>
                    <td class="text-center">{{ $user['phone'] ?? '-' }}</td>
                    <td class="text-center">{{ $user['role'] }}</td>
                    <td class="text-center">{{ $user['city'] , $user['province']}}</td>
                    <td class="text-center">
                         @if (($user['status']) == 'non_aktif')
                            <div class="HMS-btn-non color-black" style="cursor:auto;">Non-Aktif</div>
                            @else
                            <div class="HMS-btn-green color-black" style="font-size:18px; cursor:auto;">{{ $user['status'] }}</div>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="row">
                            <a href="" class="mr-1 tooltips" style="font-size: 2vh;" data-toggle="tooltip" data-placement="top" title="Edit"><img src="img/icon_edit.png"></a>
                        </div>
                    </td>
                </tr>
                    @endforeach
                @else
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data</td>
                </tr>
                @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>


                   


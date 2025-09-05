<div class="form-group row">
    <label for="inputKTP" class="col-sm-4 col-form-label label-form no-padding">Password Lama</label>
    <div class="col-sm-8 form-field no-padding">
        <input type="password" name="password_lama" class="form-control" required="required">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
    </div>
</div>
<div class="form-group row">
    <label for="inputKTP" class="col-sm-4 col-form-label label-form no-padding">Password Baru</label>
    <div class="col-sm-8 form-field no-padding">
        <input type="password" name="password_baru" class="form-control" required="required">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
    </div>
</div>
<div class="form-group row">
    <label for="inputKTP" class="col-sm-4 col-form-label label-form no-padding">Konfirmasi Password</label>
    <div class="col-sm-8 form-field no-padding">
        <input type="password" name="konfirmasi_password" class="form-control" required="required">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
    </div>
</div>

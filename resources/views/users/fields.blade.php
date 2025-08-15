<!-- First Name Field -->
<div class="form-group col-sm-6 mb-4">
    {!! Form::label('first_name', 'Nama Depan:', ['class' => 'fw-bold form-label form-label-sm']) !!}
    {!! Form::text('first_name', null, ['class' => 'form-control form-control-sm  form-control-solid']) !!}
</div>

<!-- Last Name Field -->
<div class="form-group col-sm-6 mb-4">
    {!! Form::label('last_name', 'Nama Belakang:', ['class' => 'fw-bold form-label form-label-sm']) !!}
    {!! Form::text('last_name', null, ['class' => 'form-control form-control-sm  form-control-solid']) !!}
</div>

<!-- Phone Field -->
<div class="form-group col-sm-6 mb-4">
    {!! Form::label('phone', 'Telepon:', ['class' => 'fw-bold form-label form-label-sm']) !!}
    {!! Form::text('phone', null, ['class' => 'form-control form-control-sm  form-control-solid']) !!}
</div>

<!-- Email Field -->
<div class="form-group col-sm-6">
    {!! Form::label('email', 'Email:') !!}
    {!! Form::email('email', null, [
        'class' => 'form-control form-control-sm  form-control-solid',
        'maxlength' => 255,
        'maxlength' => 255,
    ]) !!}
</div>

<!-- Status Field -->
<div class="form-group col-sm-6 mb-4">
    {!! Form::label('status', 'Status', ['class' => 'fw-bold form-label form-label-sm']) !!}
    {!! Form::select('status', ['1' => 'Aktif', '0' => 'Nonaktif'], null, [
        'class' => 'form-select  form-select-sm form-select-solid',
    ]) !!}
</div>

<!-- Gender Field -->
<div class="form-group col-sm-6 mb-4">
    {!! Form::label('gender', 'Jenis Kelamin', ['class' => 'fw-bold form-label form-label-sm']) !!}
    {!! Form::select('gender', ['1' => 'Laki-laki', '0' => 'Perempuan'], null, [
        'class' => 'form-select  form-select-sm form-select-solid',
    ]) !!}
</div>

<!-- address -->
<div class="form-group col-sm-6 mb-4">
    {!! Form::label('address', 'Alamat:', ['class' => 'fw-bold form-label form-label-sm']) !!}
    {!! Form::text('address', null, ['class' => 'form-control form-control-sm  form-control-solid']) !!}
</div>

<div class="form-group col-sm-6 mb-4">
    {!! Form::label('photo', 'Unggah Foto:', ['class' => 'fw-bold form-label form-label-sm']) !!}
    <input class="form-control mb-4" type="file" name="product_image_1" id="product-image-1"
        accept="image/png, image/jpeg" />
    @if (isset($users) && isset($users->photo))
        <img src="{{ asset('storage/user/' . $users->photo) }}" alt="" id="image-1" width="200px"
            height="200px" />
    @else
        <img src="{{ asset('enviro/media/avatars/blank.png') }}" alt="" id="image-1" width="200px"
            height="200px" />
    @endif
</div>

@push('third_party_scripts')
    <!-- preview image -->
    <script>
        $('#product-image-1').change(function() {
            const file = this.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function(event) {
                    console.log(event.target.result);
                    $('#image-1').attr('src', event.target.result);
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endpush

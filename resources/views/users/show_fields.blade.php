<!-- First Name Field -->
<div class="form-group col-sm-6 mb-4">
    {!! Form::label('first_name', 'Nama Depan:', ['class' => 'fw-bold form-label form-label-sm']) !!}
    {!! Form::text('first_name', $users->first_name, [
        'disabled',
        'class' => 'form-control form-control-sm  form-control-solid',
    ]) !!}
</div>

<!-- Last Name Field -->
<div class="form-group col-sm-6 mb-4">
    {!! Form::label('last_name', 'Nama Belakang:', ['class' => 'fw-bold form-label form-label-sm']) !!}
    {!! Form::text('last_name', $users->last_name, [
        'disabled',
        'class' => 'form-control form-control-sm  form-control-solid',
    ]) !!}
</div>

<!-- Phone Field -->
<div class="form-group col-sm-6 mb-4">
    {!! Form::label('phone', 'Telepon:', ['class' => 'fw-bold form-label form-label-sm']) !!}
    {!! Form::text('phone', $users->phone, [
        'disabled',
        'class' => 'form-control form-control-sm  form-control-solid',
    ]) !!}
</div>

<!-- Email Field -->
<div class="form-group col-sm-6">
    {!! Form::label('email', 'Email:') !!}
    {!! Form::email('email', $users->emaail, [
        'disabled',
        'class' => 'form-control form-control-sm  form-control-solid',
        'maxlength' => 255,
        'maxlength' => 255,
    ]) !!}
</div>

<!-- Status Field -->
<div class="form-group col-sm-6 mb-4">
    {!! Form::label('status', 'Status', ['class' => 'fw-bold form-label form-label-sm']) !!}
    {!! Form::text('status', $users->status == 1 ? 'Aktif' : 'Nonaktif', [
        'disabled',
        'class' => 'form-control  form-control-sm form-control-solid',
    ]) !!}
</div>

<!-- Gender Field -->
<div class="form-group col-sm-6 mb-4">
    {!! Form::label('gender', 'Jenis Kelamin', ['class' => 'fw-bold form-label form-label-sm']) !!}
    {!! Form::text('gender', $users->gener == 1 ? 'Laki-laki' : 'Perempuan', [
        'disabled',
        'class' => 'form-control  form-control-sm form-control-solid',
    ]) !!}
</div>

<!-- Default Sc Id Field -->
<div class="form-group col-sm-6 mb-4">
    {!! Form::label('default_sc_id', 'Default Sport Center:', ['class' => 'fw-bold form-label form-label-sm']) !!}
    {!! Form::text('default_sc_id', $users->sc_name, [
        'disabled',
        'class' => 'form-control form-control-sm  form-control-solid',
    ]) !!}
</div>

<!-- address -->
<div class="form-group col-sm-6 mb-4">
    {!! Form::label('address', 'Alamat:', ['class' => 'fw-bold form-label form-label-sm']) !!}
    {!! Form::text('address', $users->address, [
        'disabled',
        'class' => 'form-control form-control-sm  form-control-solid',
    ]) !!}
</div>

<!-- Province Id Field -->
<div class="form-group col-sm-6 mb-4">
    {!! Form::label('province_id', 'Provinsi:', ['class' => 'fw-bold form-label form-label-sm']) !!}
    {!! Form::text('address', $users->province_name, [
        'disabled',
        'class' => 'form-control form-control-sm  form-control-solid',
    ]) !!}
</div>

<!-- City Id Field -->
<div class="form-group col-sm-6 mb-4">
    {!! Form::label('city_id', 'Kabupaten/Kota:', ['class' => 'fw-bold form-label form-label-sm']) !!}
    {!! Form::text('address', $users->city_name, [
        'disabled',
        'class' => 'form-control form-control-sm  form-control-solid',
    ]) !!}
</div>

<div class="form-group col-sm-6 mb-4">
    {!! Form::label('photo', 'Foto:', ['class' => 'fw-bold form-label form-label-sm']) !!}
    <div class="mb-4"></div>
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

    <!-- nested dropdown -->
    <script>
        $(document).ready(function() {
            var url_location = "{{ url('users/location') }}";
            $('#province_id').on('change', function() {
                var province_id = $(this).val();
                console.log(province_id);
                if (province_id) {
                    $.ajax({
                        url: url_location + '/city/' + province_id,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('#city_id').empty();
                            $('#city_id').append(
                                '<option value="" class="form-control form-control-sm  form-control-solid">Pilih Kabupaten/Kota</option>'
                                );

                            $.each(data, function(key, value) {
                                $('#city_id').append('<option value="' + value.id +
                                    '" class="form-control form-control-sm  form-control-solid">' +
                                    value.name + '</option>');
                            });
                        }
                    });
                } else {
                    $('#city_id').empty();
                    $('#city_id').append(
                        '<option class="form-control form-control-sm  form-control-solid" value="">Pilih Kabupaten/Kota</option>'
                        );
                }
            });
        });
    </script>
@endpush

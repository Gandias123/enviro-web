<!-- Name Field -->
<div class="col-sm-12">
    {!! Form::label('name', 'Name:',['class'=>'fw-bold form-label']) !!}
    <p>{{ $permissions->name }}</p>
</div>

<!-- Guard Name Field -->
<div class="col-sm-12">
    {!! Form::label('guard_name', 'Guard Name:',['class'=>'fw-bold form-label']) !!}
    <p>{{ $permissions->guard_name }}</p>
</div>


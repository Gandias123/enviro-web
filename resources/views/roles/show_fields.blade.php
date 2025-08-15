<!-- Created At Field -->
<div class="col-sm-12">
    {!! Form::label('created_at', 'Created At:',['class'=>'fw-bold form-label']) !!}
    <p>{{ $role->created_at }}</p>
</div>

<!-- Updated At Field -->
<div class="col-sm-12">
    {!! Form::label('updated_at', 'Updated At:',['class'=>'fw-bold form-label']) !!}
    <p>{{ $role->updated_at }}</p>
</div>


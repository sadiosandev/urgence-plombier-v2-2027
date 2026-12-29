<!-- Path Field -->
<div class="form-group col-sm-6">
    {!! Form::label('path', 'Path:') !!}
    {!! Form::file('path') !!}
</div>
<div class="clearfix"></div>

<!-- Img Alt Field -->
<div class="form-group col-sm-6">
    {!! Form::label('img_alt', 'Img Alt:') !!}
    {!! Form::text('img_alt', null, ['class' => 'form-control']) !!}
</div>

<!-- Ville Id Field -->
<div class="form-group col-sm-6">
    {!! Form::label('ville_id', 'Ville Id:') !!}
    {!! Form::number('ville_id', null, ['class' => 'form-control']) !!}
</div>

<!-- Submit Field -->
<div class="form-group col-sm-12">
    {!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
    <a href="{{ route('villeImages.index') }}" class="btn btn-default">Cancel</a>
</div>

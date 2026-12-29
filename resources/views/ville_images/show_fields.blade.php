<!-- Path Field -->
<div class="form-group">
    {!! Form::label('path', 'Path:') !!}
    <p>{{ $villeImage->path }}</p>
</div>

<!-- Img Alt Field -->
<div class="form-group">
    {!! Form::label('img_alt', 'Img Alt:') !!}
    <p>{{ $villeImage->img_alt }}</p>
</div>

<!-- Ville Id Field -->
<div class="form-group">
    {!! Form::label('ville_id', 'Ville Id:') !!}
    <p>{{ $villeImage->ville_id }}</p>
</div>

<!-- Created At Field -->
<div class="form-group">
    {!! Form::label('created_at', 'Created At:') !!}
    <p>{{ $villeImage->created_at }}</p>
</div>

<!-- Updated At Field -->
<div class="form-group">
    {!! Form::label('updated_at', 'Updated At:') !!}
    <p>{{ $villeImage->updated_at }}</p>
</div>


<!-- Ville Name Field -->
<div class="form-group">
    {!! Form::label('ville_name', 'Ville Name:') !!}
    <p>{{ $ville->ville_name }}</p>
</div>

<!-- Link Label Field -->
<div class="form-group">
    {!! Form::label('link_label', 'Link Label:') !!}
    <p>{{ $ville->link_label }}</p>
</div>

<!-- Slug Field -->
<div class="form-group">
    {!! Form::label('slug', 'Slug:') !!}
    <p>{{ $ville->slug }}</p>
</div>

<!-- Is Ville Field -->
<div class="form-group">
    {!! Form::label('is_ville', 'Is Ville:') !!}
    <p>{{ $ville->is_ville }}</p>
</div>

<!-- Parent Field -->
<div class="form-group">
    {!! Form::label('parent', 'Parent:') !!}
    <p>{{ $ville->parent }}</p>
</div>

<!-- Metatags Field -->
<div class="form-group">
    {!! Form::label('metatags', 'Metatags:') !!}
    <p>{{ $ville->metatags }}</p>
</div>

<!-- Metadescription Field -->
<div class="form-group">
    {!! Form::label('metadescription', 'Metadescription:') !!}
    <p>{{ $ville->metadescription }}</p>
</div>

<!-- Is Plomberie Field -->
<div class="form-group">
    {!! Form::label('is_plomberie', 'Is Plomberie:') !!}
    <p>{{ $ville->is_plomberie }}</p>
</div>

<!-- Is Serrurerie Field -->
<div class="form-group">
    {!! Form::label('is_serrurerie', 'Is Serrurerie:') !!}
    <p>{{ $ville->is_serrurerie }}</p>
</div>

<!-- Created At Field -->
<div class="form-group">
    {!! Form::label('created_at', 'Created At:') !!}
    <p>{{ $ville->created_at }}</p>
</div>

<!-- Updated At Field -->
<div class="form-group">
    {!! Form::label('updated_at', 'Updated At:') !!}
    <p>{{ $ville->updated_at }}</p>
</div>


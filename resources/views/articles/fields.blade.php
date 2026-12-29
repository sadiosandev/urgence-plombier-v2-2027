<div class="col-md-6 input-col">
    {!! Form::label('title', 'Titre') !!}  {{-- <label for="title">Titre</label> --}}
    {!! Form::text('title', null, ['class' => 'form-control input-control', 'id' => 'titre', 'placeholder' => 'Ajouter un titre']) !!} {{-- <input type="text" name="titre" class="form-control" id="titre" /> --}}
</div>
<div class="col-md-6 input-col">
    {!! Form::label('categorie', 'Categorie') !!}  {{-- <label for="titre">Titre</label> --}}
    {!! Form::select('category_id', $categories, null, ['class' => 'form-control input-control', 'id' => 'titre', 'placeholder' => 'Sélectionner une catégorie']) !!} {{-- <input type="text" class="form-control" id="titre" /> --}}
</div>

<div class="col-md-6 input-col">
    {!! Form::label('image', 'Image') !!}
    {!! Form::file('image', ['class' => 'form-control input-control']) !!}
</div>
<div class="col-md-12 input-col">
    {!! Form::label('tags', 'Mots clés') !!} <br />
    @foreach ($tags as $item)
        {!! Form::checkbox('tags[]', $item->id, false, ['class' => 'checkbox-control']) !!}
        <span class="checkbox-label"> {{ $item->name }} </span>
    @endforeach
    
</div>
<!-- Content Field -->
<div class="form-group col-sm-12 col-lg-12">
    {!! Form::label('content', 'Content:') !!}
    {!! Form::textarea('content', null, ['class' => 'form-control input-control', 'id' => 'input-content']) !!}
</div>
<!-- Submit Field -->
<div class="form-group col-sm-12">
    {!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
    <a href="{{ route('articles.index') }}" class="btn btn-default">Cancel</a>
</div>



@push('scripts')
    <script type="text/javascript">
        CKEDITOR.replace('input-content', {
            filebrowserUploadUrl: "{{route('ckeditor.upload', ['_token' => csrf_token() ])}}",
            filebrowserUploadMethod: 'form'
        });
    </script>
@endpush

<!-- Ville Name Field -->
<div class="form-group col-sm-6">
    {!! Form::label('ville_name', 'Ville Name:') !!}
    {!! Form::text('ville_name', null, ['class' => 'form-control']) !!}
</div>

<!-- Link Label Field -->
<div class="form-group col-sm-6">
    {!! Form::label('link_label', 'Link Label:') !!}
    {!! Form::text('link_label', null, ['class' => 'form-control']) !!}
</div>

<!-- Is Ville Field -->
<div class="form-group col-sm-6">
    {!! Form::label('is_ville', 'Est-ce une ville ?') !!}
    {!! Form::select('is_ville', ['placeholder' => 'Choisir', 1 => 'Oui c\'est une ville', 0 => 'Non c\'est un quartier'], null, ['class' => 'form-control', 'onchange' => 'isVilleHandleChange(this.value)']) !!}
</div>

<!-- Parent Field -->
<div class="form-group col-sm-6" id="ville_child_input_container">
    {!! Form::label('parent', 'Parent:') !!}
    {!! Form::select('parent', $villes, null, ['class' => 'form-control']) !!}
</div>

<!-- Is Plomberie Field -->
<div class="form-group col-sm-6">
    {!! Form::label('is_plomberie', 'Plomberie:') !!}
    {!! Form::select('is_plomberie', ['placeholder' => 'Choisir', 1 => 'OUI', 0 => 'NON'], null, ['class' => 'form-control']) !!}
</div>

<!-- Is Serrurerie Field -->
<div class="form-group col-sm-6">
    {!! Form::label('is_serrurerie', 'Serrurerie:') !!}
    {!! Form::select('is_serrurerie', ['placeholder' => 'Choisir', 1 => 'OUI', 0 => 'NON'], null, ['class' => 'form-control']) !!}
</div>
<div class="clearfix"></div>
<section class="dynamical">
    <div class="row dt-row">
        <div class="form-group col-md-5">
            {!! Form::label('img_alt', 'Texte alternatif :') !!}
            {!! Form::text('images[0][img_alt]', null, ['class' => 'form-control', 'placeholder' => "Texte alternatif"]) !!}
        </div>
        <div class="form-group col-md-5">
            {!! Form::label('image_technos', 'Image :') !!}
            {!! Form::file('images[0][file]', ['class' => 'form-control']) !!}
        </div>
        <div class="col-md-2 add-field-btn-col">
            <button class="btn btn-success volkeno-btn-success" id="add_item">
                <i class="fa fa-plus"></i>&nbsp;
            </button>
        </div>
    </div>
    <div id="dynamic_field" class="row row dynamical_row"></div>
</section>

<!-- Metatags Field -->
<div class="form-group col-sm-6">
    {!! Form::label('metatags', 'Metatags:') !!}
    {!! Form::text('metatags', null, ['class' => 'form-control']) !!}
</div>

<!-- Metadescription Field -->
<div class="form-group col-sm-12 col-lg-12">
    {!! Form::label('metadescription', 'Metadescription:') !!}
    {!! Form::textarea('metadescription', null, ['class' => 'form-control']) !!}
</div>

<!-- Submit Field -->
<div class="form-group col-sm-12">
    {!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
    <a href="{{ route('villes.index') }}" class="btn btn-default">Cancel</a>
</div>

@push('scripts')
    <script>
        function isVilleHandleChange(val) {
            console.log(typeof(val))
            if(val === "0"){
                $('#ville_child_input_container').css('display', 'block');
            }else{
                $('#ville_child_input_container').css('display', 'none');
            }
        }

        var j=0;  
        $('#add_item').click(function(e){  
            e.preventDefault()
            // var title = $("#title").val();
            j++;  
            $('#dynamic_field').append('<div id="item'+j+'" class="form-group col-md-5"><input type="text" name="images['+j+'][img_alt]" placeholder="Texte alternatif" class="form-control dynamic_input" /></div> <div id="item-image-'+j+'" class="form-group col-md-5"><input type="file" id="file'+j+'" name="images['+j+'][file]" class="form-control" /></div><div class="delete-btn-container col-md-2"><button type="button" name="remove" data-id="'+ j +'" id="del-item-'+j+'" class="btn btn-danger item_btn_remove">X</button></div>');  
        });  

        $(document).on('click', '.item_btn_remove', function(e){  
            e.preventDefault()
            var button_id = $(this).attr("data-id");  
            console.log(button_id) 
            $('#item'+button_id).remove(); 
            $('#file'+button_id).remove();  
            $('#item-image-'+button_id).remove();
            $('#del-item-'+button_id+'').parent().remove();  
        });

    </script>
@endpush

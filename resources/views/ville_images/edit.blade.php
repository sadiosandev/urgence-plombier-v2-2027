@extends('layouts.app')

@section('content')
    <section class="content-header">
        <h1>
            Ville Image
        </h1>
   </section>
   <div class="content">
       @include('adminlte-templates::common.errors')
       <div class="box box-primary">
           <div class="box-body">
               <div class="row">
                   {!! Form::model($villeImage, ['route' => ['villeImages.update', $villeImage->id], 'method' => 'patch', 'files' => true]) !!}

                        @include('ville_images.fields')

                   {!! Form::close() !!}
               </div>
           </div>
       </div>
   </div>
@endsection
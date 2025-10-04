@extends('actors::components.layouts.master')

@section('title')
    Esperantos-Acteurs
@endsection

@section('content')
    <div class="container">
        <div class="row mb-2 align-items-center">
            <div class="col-12 col-md-10 mb-2 mb-md-0">
                <h2>Historique</h2>
            </div>

            <div class="col-12 col-md-2 text-md-end">
                <a href="{{route('shipments.index')}}" class="btn btn-success rounded-pill w-100 w-md-auto">
                     Liste
                </a>
            </div>
        </div>


        <div class="row">
            @foreach ($historics as $historic)
                <p>{{$historic->attribution_date. ": " .$historic->comment}}</p>
            @endforeach
        </div>
    </div>
@endsection
@extends('customers::components.layouts.master')

@section('title')
    Esperantos-Acteurs
@endsection

@section('content')
  My Dashboard  {{auth()->user()->username}}
@endsection
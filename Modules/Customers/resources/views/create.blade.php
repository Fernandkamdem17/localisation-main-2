@extends('actors::components.layouts.master')

@section('title')
    Esperantos-Ajouter
@endsection

@section('content')
        <div class="container ">
            <div class="row mb-2 align-items-center">
                <div class="col-12 col-md-10 mb-2 mb-md-0">
                    <h2>Ajouter un client</h2>
                </div>

                <div class="col-12 col-md-2 text-md-end">
                    <a href="{{route('customers.index')}}" class="btn btn-primary rounded-pill w-100 w-md-auto">
                        Liste des clients
                    </a>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-12 col-md-8">
                    <form action="{{route('customers.store')}}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label  for="first_name" class="form-label">Nom <span class="text-danger">*</span></label>
                            <input id="first_name" type="text" name="first_name" class="form-control" value="{{old('first_name', $customer->first_name?? '')}}" >
                            @error('first_name')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  for="last_name" class="form-label">Prénom</label>
                            <input name="last_name" id="last_name" class="form-control" value="{{old('last_name', $customer->last_name?? '')}}">
                            @error('last_name')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input id="email" type="email" name="email" class="form-control" value="{{old('email', $customer->email?? '')}}" >
                            @error('email')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  for="phone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                            <input id="phone" type="text" name="phone" class="form-control" value="{{old('phone', $customer->phone?? '')}}" >
                            @error('phone')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  for="gps_coordinates" class="form-label">Coordonnées GPS <span class="text-danger">*</span></label>
                            <input id="gps_coordinates" type="text" name="gps_coordinates" class="form-control" readonly value="{{old('gps_coordinates', $customer->gps_coordinates?? '')}}" >
                            @error('gps_coordinates')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  for="username" class="form-label">Nom d'utilisateur <span class="text-danger">*</span></label>
                            <input id="username" type="text" name="username" class="form-control" value="{{old('username', $customer->username?? '')}}" >
                            @error('username')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  for="password" class="form-label">Mot de Passe <span class="text-danger">*</span></label>
                            <input id="password" type="password" name="password" class="form-control" value="{{old('password', $customer->password?? '')}}" >
                            @error('password')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  for="password_confirmation" class="form-label">Confirmed Mot de Passe <span class="text-danger">*</span></label>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" value="{{old('password_confirmation', $customer->password_confirmation?? '')}}" >
                            @error('password_confirmation')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="float-end btn btn-success ">Ajouter</button>
                            <a href="{{route('customers.index')}}" type="submit" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            if ("geolocation" in navigator) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const coords = {
                            latitude: position.coords.latitude,
                            longitude: position.coords.longitude
                        };
                        document.getElementById('gps_coordinates').value = JSON.stringify(coords);
                    },
                    function(error) {
                        console.warn("Erreur de géolocalisation : ", error.message);
                        //Valeur par défaut
                        document.getElementById('gps_coordinates').value = JSON.stringify({
                            latitude: 0,
                            longitude: 0
                        });

                    }
                );
            } else {
                alert("La géolocalisation n'est pas supportée par votre navigateur.");
            }
        });
    </script>
@endsection
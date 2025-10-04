@extends('actors::components.layouts.master')

@section('title')
    Esperantos-Expéditions
@endsection

@section('content')
    <div class="container">
        <div class="row mb-2 align-items-center">
            <div class="col-12 col-md-10 mb-2 mb-md-0">
                <h2>Ajouter une expédition</h2>
            </div>

            <div class="col-12 col-md-2 text-md-end">
                <a href="{{route('shipments.index')}}" class="btn btn-success rounded-pill w-100 w-md-auto">
                     Liste
                </a>
            </div>
        </div>


        <div class="row">
           @if(session('failed'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('failed') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif


            <div class="row justify-content-center">
                <div class="col-12 col-md-8">
                    <form action="{{route('shipments.store')}}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label  for="customer_id" class="form-label">Client<span class="text-danger">*</span></label>
                            <select name="customer_id" id="customer_id" class="form-select">
                                <option value="" disabled selected>Sélectionnez le client</option>

                                @if ($customers && $customers->count()>0)
                                    @foreach ($customers as $customer)
                                        <option value="{{$customer->id}}">
                                            {{$customer->first_name ." ". $customer->last_name}}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('delivery_adress')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  for="delivery_adress" class="form-label">Adresse de Livraison<span class="text-danger">*</span></label>
                            <input name="delivery_adress" type="text" id="delivery_adress" class="form-control" value="{{old('delivery_adress', $shipment->delivery_adress?? '')}}">
                            @error('delivery_adress')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  for="recipient" class="form-label">Destinataire <span class="text-danger">*</span></label>
                            <input id="recipient" type="text" name="recipient" class="form-control" value="{{old('recipient', $shipment->recipient?? '')}}" >
                            @error('recipient')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  for="package_number" class="form-label">Nombre de colis <span class="text-danger">*</span></label>
                            <input id="package_number" type="int" name="package_number" class="form-control" value="{{old('package_number', $shipment->package_number?? '')}}" >
                            @error('package_number')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  for="total_weight" class="form-label">Poids total en kg<span class="text-danger">*</span></label>
                            <input id="total_weight" type="text" name="total_weight" class="form-control" value="{{old('total_weight', $shipment->total_weight?? '')}}" >
                            @error('total_weight')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  for="total_volume" class="form-label">Volume total</label>
                            <input id="total_volume" type="text" name="total_volume" class="form-control" value="{{old('total_volume', $shipment->total_volume?? '')}}" >
                            @error('total_volume')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  for="value_package" class="form-label">Valeur du colis<span class="text-danger">*</span></label>
                            <input id="value_package" type="text" name="value_package" class="form-control" value="{{old('value_package', $shipment->value_package?? '')}}" >
                            @error('value_package')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  for="shipment_fees" class="form-label">Frais d'expédition<span class="text-danger">*</span></label>
                            <input id="shipment_fees" type="text" name="shipment_fees" class="form-control" value="{{old('shipment_fees', $shipment->shipment_fees?? '')}}" >
                            @error('shipment_fees')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  for="description" class="form-label">Description</label>
                            <input id="description" type="text" name="description" class="form-control" value="{{old('description', $shipment->description?? '')}}" >
                            @error('description')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="float-end btn btn-success ">Ajouter</button>
                            <a href="{{route('shipments.index')}}" type="submit" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection

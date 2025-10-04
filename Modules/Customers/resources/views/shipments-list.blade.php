@extends('customers::components.layouts.master')

@section('title')
    Esperantos-Expéditions
@endsection

@section('content')
    <div class="container">
        <div class="row mb-2 align-items-center">
            <div class="col-12 col-md-10 mb-2 mb-md-0">
                <h2>Mes expéditions</h2>
            </div>
        </div>


        <div class="row">
           @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Numéro de suivi</th>
                            <th scope="col">Date d'expédition</th>
                            <th scope="col">Adresse de Livraison</th>
                            <th scope="col">Destinataire</th>
                            <th scope="col">Nombre de colis</th>
                            <th scope="col">Poids total</th>
                            <th scope="col">Frais d'expédition</th>
                            {{-- <th scope="col">Description</th> --}}
                            <th scope="col">Statut</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($myShipments && $myShipments->count()>0)
                            @foreach ($myShipments as $myShipment)
                                <tr>
                                    <td scope="col">{{$loop->iteration}}</td>
                                    <td scope="col">{{$myShipment->tracking_number}}</td>
                                    <td scope="col">{{$myShipment->shipment_date}}</td>
                                    <td scope="col">{{$myShipment->delivery_adress}}</td>
                                    <td scope="col">{{$myShipment->recipient}}</td>
                                    <td scope="col">{{$myShipment->package_number}}</td>
                                    <td scope="col">{{$myShipment->total_weight}}</td>
                                    <td scope="col">{{$myShipment->shipment_fees}}</td>
                                    {{-- <td scope="col">{{$myShipment->description}}</td> --}}
                                    <td scope="col">
                                        @php
                                            $statusClass = match($shipment->status) {
                                                'pending' => 'secondary',
                                                'in_transit' => 'primary',
                                                'out_for_delivery' => 'info',
                                                'delivered' => 'success',
                                                'exception' => 'danger',
                                                default => 'light',
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                                        </span>
                                    </td>
                                    <td scope="col">
                                        <a href="#" class="btn btn-sm btn-primary">
                                            suivre le livreur
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="10" class="text-center">Aucune donnée trouvée</td>
                            </tr> 
                        @endif  
                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection
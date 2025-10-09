<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Liste des expéditions') }}</h2>
    </x-slot>
    <div class="container p-5">
        <div class="row mb-2 align-items-center">
            <div class="col-12 col-md-2 text-md-end">
                <a href="{{route('shipments.create')}}" class="btn btn-success rounded-pill w-100 w-md-auto">
                     Ajouter
                </a>
            </div>
        </div>

        <div class="row">
           @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif
           @if(session('attribution_success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('attribution_success') }}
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
                            <th scope="col">Description</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($shipments && $shipments->count()>0)
                            @foreach ($shipments as $shipment)
                                <tr>
                                    <td scope="col">{{$loop->iteration}}</td>
                                    <td scope="col">{{$shipment->tracking_number}}</td>
                                    <td scope="col">{{$shipment->shipment_date}}</td>
                                    <td scope="col">{{$shipment->delivery_adress}}</td>
                                    <td scope="col">{{$shipment->recipient}}</td>
                                    <td scope="col">{{$shipment->package_number}}</td>
                                    <td scope="col">{{$shipment->total_weight}}</td>
                                    <td scope="col">{{$shipment->description}}</td>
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
                                    <td scope="col" class="d-flex">
                                        <button type="button" class="btn btn-sm btn-primary me-1" data-bs-toggle="modal" data-bs-target="#assignModal{{$shipment->id}}" title="Attribuer">
                                            <i class="bi bi-person-plus"></i>
                                        </button>
                                        <form action="{{ route('actor-shipments.historic') }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="shipment_id" value="{{ $shipment->id }}">
                                            <input type="hidden" name="tracking_number" value="{{ $shipment->tracking_number }}">
                                            <button type="submit" class="btn btn-sm btn-secondary" title="Historique">
                                                <i class="bi bi-clock-history"></i>
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                                <div class="modal fade" id="assignModal{{$shipment->id}}" tabindex="-1" aria-labelledby="assignModalLabel{{$shipment->id}}" aria-hidden="true">
                                  <div class="modal-dialog">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title">Attribuer un colis à un acteur</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                      </div>
                                      <form action="{{route('actor-shipments.create')}}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <label for="actor{{$shipment->id}}">Acteur</label>
                                            <select name="actor_id" id="actor{{$shipment->id}}" class="form-select" required>
                                                <option value="" selected disabled> Sélectionnez un acteur</option>
                                                @if ($actors && $actors->count()>0)
                                                    @foreach ($actors as $actor)
                                                        <option value="{{$actor->id}}">
                                                            {{$actor->first_name . " (" . $actor->function . ")" }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <input type="hidden" name="shipment_id" value="{{$shipment->id}}">
                                            <div class="my-3">
                                                <label for="comment{{$shipment->id}}" class="form-label">Commentaire</label>
                                                <textarea class="form-control" name="comment" id="comment{{$shipment->id}}" rows="3"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-success">Attribuer</button>
                                        </div>
                                      </form>
                                    </div>
                                  </div>
                                </div>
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
</x-app-layout>

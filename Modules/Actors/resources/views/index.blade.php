@extends('actors::components.layouts.master')

@section('title')
    Esperantos-Acteurs
@endsection

@section('content')
    <div class="container">
        <div class="row mb-2 align-items-center">
            <div class="col-12 col-md-10 mb-2 mb-md-0">
                <h2>Liste des acteurs</h2>
            </div>

            <div class="col-12 col-md-2 text-md-end">
                <a href="{{route('actors.create')}}" class="btn btn-success rounded-pill w-100 w-md-auto">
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
           @if(session('create_success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('create_success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Nom</th>
                            <th scope="col">Prénom</th>
                            <th scope="col">Email</th>
                            <th scope="col">Téléphone</th>
                            <th scope="col">Fonction</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($actors && $actors->count()>0)
                            @foreach($actors as $actor)
                                <tr>
                                    <th scope="row">{{$loop->iteration}}</th>
                                    <td>{{$actor->first_name}}</td>
                                    <td>{{$actor->last_name}}</td>
                                    <td>{{$actor->email}}</td>
                                    <td>{{$actor->phone}}</td>
                                    <td>{{$actor->function}}</td>
                                    <td>
                                        <a href="{{route('actors.edit', ['actor' => $actor->slug])}}" title="Modifier" class="text-primary mx-2"><i class="bi bi-pencil-square"></i></a>
                                        @if (!$actor->trashed())
                                            <form action="{{route('actors.destroy', ['actor' => $actor])}}" method="POST" style="display: inline-block" onsubmit="return confirm('Etes-vous sûr de supprimer cet acteur ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link p-0 m-0 text-danger" title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{route('actors.restore', ['actor' => $actor->id])}}" method="POST" style="display: inline-block" onsubmit="return confirm('Etes-vous sûr de restaurer cet acteur ?')">
                                                @csrf
                                                 @method('PATCH')
                                                <button type="submit" class="text-success border-0 bg-transparent" title="Restaurer">
                                                    <i class="bi bi-arrow-clockwise"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center">Aucune donnée trouvée</td>
                            </tr>
                        @endif
                        
                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection
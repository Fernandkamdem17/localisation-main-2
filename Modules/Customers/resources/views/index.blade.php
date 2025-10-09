<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Liste des clients') }}</h2>
    </x-slot>
    <div class="container p-5">
        <div class="row mb-2 align-items-center">
            <div class="col-12 col-md-2 text-md-end">
                <a href="{{route('customers.create')}}" class="btn btn-success rounded-pill w-100 w-md-auto">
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

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">First Name</th>
                            <th scope="col">Last Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Téléphone</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($customers && $customers->count()>0)
                            @foreach($customers as $customer)
                                <tr>
                                    <th scope="row">{{$loop->iteration}}</th>
                                    <td>{{$customer->first_name}}</td>
                                    <td>{{$customer->last_name}}</td>
                                    <td>{{$customer->email}}</td>
                                    <td>{{$customer->phone}}</td>
                                    <td>
                                        <a href="{{route('customers.edit', ['customer' => $customer->slug])}}" title="Modifier" class="text-primary mx-2"><i class="bi bi-pencil-square"></i></a>
                                        @if (!$customer->trashed())
                                            <form action="{{route('customers.destroy', ['customer' => $customer])}}" method="POST" style="display: inline-block" onsubmit="return confirm('Etes-vous sûr de supprimer ce client ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link p-0 m-0 text-danger" title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{route('customers.restore', ['customer' => $customer->id])}}" method="POST" style="display: inline-block" onsubmit="return confirm('Etes-vous sûr de restaurer ce client ?')">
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
                                <td colspan="6" class="text-center">Aucune donnée trouvée</td>
                            </tr>
                        @endif
                        
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
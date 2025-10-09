<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Historique du colis N°'. $tracking_number) }}</h2>
    </x-slot>

    <div class="container p-5">
        <div class="row mb-2 align-items-center">
            <div class="col-12 col-md-2 text-md-end">
                <a href="{{route('shipments.index')}}" class="btn btn-primary rounded-pill w-100 w-md-auto">
                     Liste des expéditions
                </a>
            </div>
        </div>
        <div class="row">
            @foreach ($historics as $historic)
                <p>{{$historic->attribution_date. ": " .$historic->comment}} </p>
            @endforeach
        </div>
    </div>
</x-app-layout>

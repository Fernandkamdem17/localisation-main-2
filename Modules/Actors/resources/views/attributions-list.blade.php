<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Mes attributions') }}</h2>
    </x-slot>

    <div class="container p-5">
        <div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Numéro de suivi</th>
                <th>Destinataire</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @if($attributions && $attributions->count()>0)
                @foreach($attributions as $attribution)
                    <tr>
                        <th>{{$loop->iteration}}</th>
                        <td>{{$attribution->shipment->tracking_number}}</td>
                        <td>{{$attribution->shipment->recipient}}</td>
                        <td>
                            <a href="{{ route('tracking.show', $attribution->shipment->tracking_number) }}" class="btn btn-primary">
                                Suivre le trajet
                            </a>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4" class="text-center">Aucune donnée trouvée</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    document.querySelectorAll('.start-tracking-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const shipmentId = btn.dataset.shipment;
        const trackingCode = btn.dataset.tracking; // ajoute le tracking code si nécessaire
        btn.disabled = true;

        if (navigator.geolocation) {
            setInterval(() => {
                navigator.geolocation.getCurrentPosition(position => {
                    const pos = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };

                    // Envoi direct via whisper
                    window.Echo.private(`travel-live-location.${trackingCode}`)
                        .whisper('driver-location', pos);

                    console.log('Position envoyée via whisper :', pos);
                });
            }, 5000);
        } else {
            alert('Geolocation non supportée');
        }
    });
});

</script>
    </div>

</x-app-layout>

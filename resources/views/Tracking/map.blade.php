<x-app-layout>
    <x-slot name="header">
        @if (Auth::user()->hasRole('customer'))
            <h2 class="font-semibold text-xl">{{ __('Suivi du Livreur') }}</h2>
        @endif

        @if (Auth::user()->hasRole('actor'))
            <h2 class="font-semibold text-xl">{{ __('Suivi du destinataire') }}</h2>
        @endif

    </x-slot>

    <div id="map" style="height: 600px;"></div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>

    @vite('resources/js/app.js')

    <script>
    document.addEventListener('DOMContentLoaded', () => {

        if (!window.Echo) return console.error("Echo n'est pas disponible !");

        const clientCoords = @json($shipment->clientCoords());
        const trackingCode = "{{ $shipment->tracking_number }}";
        const userRole = "{{ auth()->user()->hasRole('actor') ? 'actor' : 'customer' }}";

        const map = L.map('map').setView([clientCoords.lat, clientCoords.lng], 18);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);

        const driverIcon = L.icon({ iconUrl: '/img/taxi.png', iconSize: [40,40], iconAnchor:[20,40] });
        const clientIcon = L.icon({ iconUrl: '/img/client.png', iconSize: [40,40], iconAnchor:[20,40] });

        const clientMarker = L.marker([clientCoords.lat, clientCoords.lng], { icon: clientIcon }).addTo(map);

        let driverMarker = null;
        let routingControl = L.Routing.control({
            waypoints: [],
            lineOptions: { styles:[{ color:'red', opacity:0.7, weight:3 }] },
            addWaypoints: false, draggableWaypoints:false,
            createMarker: ()=>null, show:false
        }).addTo(map);

        if(userRole === 'actor' && navigator.geolocation){
    let lastSent = 0;

    navigator.geolocation.watchPosition(pos => {
        const lat = pos.coords.latitude;
        const lng = pos.coords.longitude;

        // Marqueur chauffeur
        if(!driverMarker) driverMarker = L.marker([lat,lng], {icon: driverIcon}).addTo(map);
        else driverMarker.setLatLng([lat,lng]);

        routingControl.setWaypoints([L.latLng(lat,lng), L.latLng(clientCoords.lat, clientCoords.lng)]);
        map.panTo([lat,lng]);

        // Envoi max toutes les 5 secondes
        const now = Date.now();
        if(now - lastSent > 5000){
            lastSent = now;
            window.Echo.private(`travel-live-location.${trackingCode}`)
                .whisper('driver-location', {lat,lng});
        }

    }, err => console.error(err), { enableHighAccuracy:true, maximumAge:5000, timeout:15000 });
}
 else {
            // --- CLIENT : écoute la position du chauffeur
            window.Echo.private(`travel-live-location.${trackingCode}`)
                .listenForWhisper('driver-location', data=>{
                    if(!driverMarker) driverMarker = L.marker([data.lat,data.lng],{icon:driverIcon}).addTo(map);
                    else driverMarker.setLatLng([data.lat,data.lng]);

                    routingControl.setWaypoints([L.latLng(data.lat,data.lng), L.latLng(clientCoords.lat,clientCoords.lng)]);
                    map.panTo([data.lat,data.lng]);
                });
        }

    });
    </script>
</x-app-layout>



<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Dashboard') }}</h2>
    </x-slot>

     <div class="container p-5">
        My Dashboard  {{auth()->user()->username}}
     </div>
</x-app-layout>

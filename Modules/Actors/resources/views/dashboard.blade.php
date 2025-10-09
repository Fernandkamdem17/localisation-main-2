<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Tableau de bord') }}</h2>
    </x-slot>

    <div class="container p-5">
        My dashboard {{Auth::user()->username}}
    </div>
</x-app-layout>
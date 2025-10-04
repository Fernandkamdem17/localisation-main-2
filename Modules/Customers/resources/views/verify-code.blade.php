<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Merci pour votre inscription ! Veuillez saisir le code que vous avez reçu par email.') }}
    </div>

    {{-- Messages flash --}}
    @if(session('error'))
        <div class="mb-4 text-red-600">{{ session('error') }}</div>
    @endif

    @if (session('success'))
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ session('success') }}
        </div>
    @endif

    {{-- Formulaire de saisie du code --}}
    <form method="POST" action="{{auth()->user()->hasRole('customer')?route('customer.code.verify'):route('actor.code.verify')}}" id="verify-form">
        @csrf
        <div class="mt-4">
            <x-text-input id="code" class="block mt-1 w-full text-center"
                type="text" name="code" placeholder="Entrez le code" />
        </div>
        @error('code')
            <div class="text-red-500 text-sm mt-1">
                {{ $message }}
            </div>
        @enderror

        <div class="mt-4 text-center">
            <x-primary-button class="w-full py-2 bg-green-600 text-white">
                Valider le code
            </x-primary-button>
        </div>
    </form>
    
    <div class="mt-4 text-center">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <x-primary-button class="bg-gray-500 hover:bg-gray-600 text-white">
            {{ __('Annuler') }}
        </x-primary-button>
    </form>
</div>
</div>


    <!-- Timer -->
    <div class="mt-4 text-center text-gray-500">
        Temps restant : <span id="timer">120</span> secondes
    </div>

    <!-- Bouton pour renvoyer le code -->
    <div class="mt-4 text-center" id="resend-container">
        <form method="POST" action="{{auth()->user()->hasRole('customer')?route('verification.code.resend'):route('actor.code.resend')}}">
            @csrf
            <x-primary-button class="bg-blue-600 text-white">
                {{ __('Renvoyer le code') }}
            </x-primary-button>
        </form>
    </div>

    <script>
        let timer = 120;
        const timerElement = document.getElementById('timer');

        const countdown = setInterval(() => {
            timer--;
            timerElement.innerText = timer;

            if (timer <= 0) {
                clearInterval(countdown);
                timerElement.innerText = 'Expiré';
            }
        }, 1000);
    </script>
</x-guest-layout>

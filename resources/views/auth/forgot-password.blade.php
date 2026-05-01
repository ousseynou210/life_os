<x-guest-layout>
    <p class="mb-5 text-sm text-gray-600 text-center">
        Mot de passe oublié ? Indiquez votre adresse e-mail et nous vous enverrons un lien de réinitialisation.
    </p>

    <!-- Statut de session -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full py-2 rounded-lg text-sm font-semibold text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#534AB7]" style="background-color: #534AB7;">
                Envoyer le lien de réinitialisation
            </button>
        </div>

        <div class="mt-5 text-center">
            <a href="{{ route('login') }}" class="text-sm hover:underline" style="color: #534AB7;">Retour à la connexion</a>
        </div>
    </form>
</x-guest-layout>

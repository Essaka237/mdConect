<div class="flex flex-col gap-6">
    <div>
        <h1 class="text-xl font-semibold text-zinc-900 dark:text-white">
            Créer un dossier client MD CONNECT
        </h1>
        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">
            Renseignez vos informations de base pour ouvrir votre espace candidat.
        </p>
    </div>

    <form wire:submit="register" class="flex flex-col gap-4">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <flux:input
                wire:model="first_name"
                label="Prénom"
                type="text"
                required
                autofocus
            />
            <flux:input
                wire:model="last_name"
                label="Nom"
                type="text"
                required
            />
        </div>

        <flux:input
            wire:model="email"
            label="Adresse e-mail"
            type="email"
            required
        />

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <flux:input
                wire:model="phone"
                label="Téléphone (WhatsApp)"
                type="text"
                placeholder="+237 6XX XXX XXX"
                required
            />
            <flux:input
                wire:model="passport_number"
                label="N° Passeport (optionnel)"
                type="text"
            />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <flux:input
                wire:model="city"
                label="Ville"
                type="text"
                placeholder="Yaoundé, Douala..."
            />
            <flux:input
                wire:model="country"
                label="Pays"
                type="text"
            />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <flux:input
                wire:model="password"
                label="Mot de passe"
                type="password"
                required
            />
            <flux:input
                wire:model="password_confirmation"
                label="Confirmer le mot de passe"
                type="password"
                required
            />
        </div>

        <div class="flex flex-col gap-1">
            <label class="flex items-start gap-2 text-sm text-zinc-700 dark:text-zinc-300">
                <input
                    type="checkbox"
                    wire:model="data_consent"
                    class="mt-1 rounded border-zinc-300 text-zinc-900 focus:ring-zinc-500 dark:border-zinc-700 dark:bg-zinc-900"
                    required
                />
                <span>
                    J'accepte le traitement de mes données personnelles par MD Consulting Group conformément à la loi n° 2024/017.
                </span>
            </label>
            @error('data_consent')
                <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <flux:button type="submit" variant="primary" class="w-full" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="register">Créer mon compte client</span>
            <span wire:loading wire:target="register">Création en cours...</span>
        </flux:button>
    </form>

    <div class="text-center text-sm text-zinc-600 dark:text-zinc-400">
        Déjà inscrit ?
        <a href="{{ route('login') }}" class="font-medium text-zinc-900 underline dark:text-white" wire:navigate>
            Se connecter
        </a>
    </div>
</div>
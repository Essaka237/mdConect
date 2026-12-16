<div class="mx-auto max-w-6xl space-y-8 p-4 sm:p-6">
    @if (session('status'))
        <div class="rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-200">
            {{ session('status') }}
        </div>
    @endif

    <div class="flex flex-col justify-between gap-4 rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-semibold text-zinc-900 dark:text-white">Mon Dossier Candidat</h1>
                <span class="rounded-md bg-zinc-100 px-2.5 py-1 font-mono text-xs font-semibold text-zinc-800 dark:bg-zinc-800 dark:text-zinc-200">
                    {{ $profile->reference_code }}
                </span>
            </div>
            <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">
                Complétez votre identité, votre consentement Loi n° 2024/017 et vos rubriques (formation, expérience, langues, projets).
            </p>
        </div>

        <div class="min-w-48 rounded-lg border border-zinc-200 p-3 dark:border-zinc-800">
            <div class="flex items-center justify-between text-xs font-medium text-zinc-600 dark:text-zinc-400">
                <span>Complétion dossier</span>
                <span class="font-semibold text-zinc-900 dark:text-white">{{ $completion }}%</span>
            </div>
            <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-800">
                <div class="h-full bg-zinc-900 transition-all dark:bg-white" style="width: {{ $completion }}%"></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
        {{-- Colonne gauche : Identité & Légal --}}
        <div class="lg:col-span-5">
            <form wire:submit="saveIdentity" class="space-y-4 rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">
                <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Identité & Passeport</h2>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <flux:input wire:model="first_name" label="Prénom" required />
                    <flux:input wire:model="last_name" label="Nom" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <flux:input wire:model="email" label="E-mail" type="email" required />
                    <flux:input wire:model="phone" label="Téléphone" required />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <flux:input wire:model="date_of_birth" label="Date de naissance" type="date" />
                    <flux:input wire:model="place_of_birth" label="Lieu de naissance" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <flux:input wire:model="nationality" label="Nationalité" />
                    <flux:input wire:model="passport_number" label="N° Passeport" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <flux:input wire:model="passport_expires_at" label="Expiration passeport" type="date" />
                    <flux:input wire:model="city" label="Ville" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <flux:input wire:model="country" label="Pays" />
                    <flux:input wire:model="address" label="Adresse" />
                </div>

                <label class="flex items-start gap-2 pt-1 text-xs text-zinc-700 dark:text-zinc-300">
                    <input type="checkbox" wire:model="data_consent" class="mt-0.5 rounded border-zinc-300" required />
                    <span>Consentement Loi n° 2024/017 actif pour le traitement de mon dossier par MD Consulting Group.</span>
                </label>
                @error('data_consent')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror

                <flux:button type="submit" variant="primary" class="w-full">
                    Enregistrer l'identité
                </flux:button>
            </form>
        </div>

        {{-- Colonne droite : Sections du profil --}}
        <div class="space-y-6 lg:col-span-7">
            <form wire:submit="saveSection" class="space-y-4 rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">
                        {{ $editingSectionId ? 'Modifier la section' : 'Ajouter une section au profil' }}
                    </h2>
                    @if ($editingSectionId)
                        <button type="button" wire:click="resetSectionForm" class="text-xs underline text-zinc-600 dark:text-zinc-400">
                            Annuler l'édition
                        </button>
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <flux:select wire:model.live="type" label="Catégorie">
                        @foreach ($types as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </flux:select>

                    <flux:input
                        wire:model="title"
                        label="{{ match($type) { 'education' => 'Diplôme / Cursus', 'experience' => 'Poste occupé', 'language' => 'Langue (ex. Français, Anglais)', 'project' => 'Intitulé du projet / Visa', default => 'Titre' } }}"
                        required
                    />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <flux:input
                        wire:model="subtitle"
                        label="{{ match($type) { 'education' => 'Établissement / Université', 'experience' => 'Entreprise / Organisation', 'language' => 'Test / Certification (ex. DELF, IELTS)', 'project' => 'Pays cible / Programme', default => 'Sous-titre' } }}"
                    />
                    <flux:input
                        wire:model="detail_primary"
                        label="{{ match($type) { 'education' => 'Spécialité / Mention', 'experience' => 'Type de contrat / Secteur', 'language' => 'Niveau (ex. B2, C1, Courant)', 'project' => 'Horizon / Budget estimé', default => 'Détail principal' } }}"
                    />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <flux:input wire:model="start_date" label="Date de début" type="date" />
                    <flux:input wire:model="end_date" label="Date de fin" type="date" :disabled="$is_current" />
                    <div class="flex items-end pb-2">
                        <label class="flex items-center gap-2 text-sm text-zinc-700 dark:text-zinc-300">
                            <input type="checkbox" wire:model.live="is_current" class="rounded border-zinc-300" />
                            <span>En cours</span>
                        </label>
                    </div>
                </div>

                <flux:textarea wire:model="notes" label="Précisions / Pièces justificatives" rows="2" />

                <flux:button type="submit" variant="primary">
                    {{ $editingSectionId ? 'Mettre à jour la section' : 'Ajouter la section' }}
                </flux:button>
            </form>

            {{-- Liste des sections enregistrées --}}
            <div class="space-y-3 rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">
                <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">
                    Éléments enregistrés ({{ $profile->sections->count() }})
                </h2>

                @forelse ($profile->sections as $section)
                    <div class="flex flex-col justify-between gap-3 rounded-lg border border-zinc-200 p-4 dark:border-zinc-800 sm:flex-row sm:items-start">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-800 dark:bg-zinc-800 dark:text-zinc-200">
                                    {{ $types[$section->type] ?? $section->type }}
                                </span>
                                <span class="rounded px-2 py-0.5 text-xs font-medium {{ match($section->status) {
                                    'verified' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
                                    'rejected' => 'bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300',
                                    default => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
                                } }}">
                                    {{ $statuses[$section->status] ?? $section->status }}
                                </span>
                                <span class="font-semibold text-zinc-900 dark:text-white">{{ $section->title }}</span>
                            </div>

                            @if ($section->subtitle)
                                <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ $section->subtitle }}</p>
                            @endif

                            @if (! empty($section->payload['detail_primary']))
                                <p class="text-xs text-zinc-500">Détail : {{ $section->payload['detail_primary'] }}</p>
                            @endif

                            @if ($section->status === 'rejected' && $section->rejection_reason)
                                <p class="text-xs font-medium text-red-600 dark:text-red-400">
                                    Motif de correction : {{ $section->rejection_reason }}
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <flux:button size="sm" variant="ghost" wire:click="editSection({{ $section->id }})">
                                Modifier
                            </flux:button>
                            <flux:button size="sm" variant="danger" wire:click="deleteSection({{ $section->id }})">
                                Supprimer
                            </flux:button>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">
                        Aucune section ajoutée pour le moment. Utilisez le formulaire ci-dessus pour renseigner votre formation, expérience, langues ou projet.
                    </p>
                @endforelse
            </div>
        </div>
    </div>
</div>
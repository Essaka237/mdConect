<div class="mx-auto max-w-7xl space-y-8 p-4 sm:p-6">
    @if (session('status'))
        <div class="rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-200">
            {{ session('status') }}
        </div>
    @endif

    {{-- Indicateurs globaux --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-medium text-zinc-500">Dossiers candidats</p>
            <p class="mt-1 text-2xl font-semibold text-zinc-900 dark:text-white">{{ $totalProfiles }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-medium text-zinc-500">Sections en attente</p>
            <p class="mt-1 text-2xl font-semibold text-amber-600">{{ $pendingSectionsCount }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-medium text-zinc-500">Sections vérifiées</p>
            <p class="mt-1 text-2xl font-semibold text-emerald-600">{{ $verifiedSectionsCount }}</p>
        </div>
    </div>

    {{-- Création rapide d'un dossier client par l'admin --}}
    <form wire:submit="createClient" class="space-y-4 rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">
        <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Nouveau dossier client (Accueil / Cabinet)</h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
            <flux:input wire:model="new_first_name" label="Prénom" required />
            <flux:input wire:model="new_last_name" label="Nom" required />
            <flux:input wire:model="new_email" label="E-mail" type="email" required />
            <flux:input wire:model="new_phone" label="Téléphone" required />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
            <flux:input wire:model="new_passport_number" label="N° Passeport" />
            <flux:input wire:model="new_city" label="Ville" />
            <flux:input wire:model="new_country" label="Pays" />
            <flux:input wire:model="new_password" label="Mot de passe (optionnel)" type="password" />
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4">
            <label class="flex items-center gap-2 text-xs text-zinc-600 dark:text-zinc-400">
                <input type="checkbox" wire:model="new_data_consent" class="rounded border-zinc-300" required />
                <span>Consentement Loi n° 2024/017 recueilli</span>
            </label>

            <flux:button type="submit" variant="primary">
                Enregistrer / Dédupliquer le client
            </flux:button>
        </div>
    </form>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
        {{-- Liste des dossiers --}}
        <div class="space-y-4 rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900 lg:col-span-5">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Dossiers</h2>
            </div>

            <flux:input wire:model.live.debounce.300ms="search" placeholder="Rechercher MDC-..., nom, email, téléphone, passeport..." />

            <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @forelse ($profiles as $item)
                    <button
                        type="button"
                        wire:click="selectProfile({{ $item->id }})"
                        class="flex w-full items-center justify-between gap-3 py-3 text-left transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50 {{ optional($selectedProfile)->id === $item->id ? 'bg-zinc-50 dark:bg-zinc-800/70' : '' }}"
                    >
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-xs font-semibold text-zinc-900 dark:text-white">{{ $item->reference_code }}</span>
                                <span class="text-sm font-medium text-zinc-800 dark:text-zinc-200">{{ $item->full_name }}</span>
                            </div>
                            <p class="text-xs text-zinc-500">{{ $item->phone }} • {{ $item->email }}</p>
                        </div>
                        <span class="rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">
                            {{ $item->completionScore() }}%
                        </span>
                    </button>
                @empty
                    <p class="py-4 text-sm text-zinc-500">Aucun dossier trouvé.</p>
                @endforelse
            </div>

            <div>
                {{ $profiles->links() }}
            </div>
        </div>

        {{-- Détail & validation des sections du dossier sélectionné --}}
        <div class="space-y-6 rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900 lg:col-span-7">
            @if ($selectedProfile)
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-zinc-200 pb-4 dark:border-zinc-800">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">{{ $selectedProfile->full_name }}</h2>
                            <span class="rounded bg-zinc-100 px-2 py-0.5 font-mono text-xs font-semibold text-zinc-800 dark:bg-zinc-800 dark:text-zinc-200">
                                {{ $selectedProfile->reference_code }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-zinc-500">
                            Passeport : {{ $selectedProfile->passport_number ?: 'Non renseigné' }} •
                            Consentement 2024/017 : {{ $selectedProfile->data_consent_at ? $selectedProfile->data_consent_at->format('d/m/Y H:i') : 'Non' }}
                        </p>
                    </div>
                    <span class="text-sm font-semibold text-zinc-900 dark:text-white">
                        Complétion : {{ $selectedProfile->completionScore() }}%
                    </span>
                </div>

                {{-- Notes internes agent --}}
                <form wire:submit="saveAgentNotes" class="space-y-2">
                    <flux:textarea wire:model="agent_notes" label="Notes internes de l'agent / consultant" rows="2" />
                    <flux:button type="submit" size="sm" variant="outline">
                        Enregistrer la note interne
                    </flux:button>
                </form>

                {{-- Sections soumises par le candidat --}}
                <div class="space-y-3">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-zinc-500">
                        Sections du dossier ({{ $selectedProfile->sections->count() }})
                    </h3>

                    @forelse ($selectedProfile->sections as $section)
                        <div class="space-y-3 rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="rounded bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-800 dark:bg-zinc-800 dark:text-zinc-200">
                                        {{ $types[$section->type] ?? $section->type }}
                                    </span>
                                    <span class="font-semibold text-zinc-900 dark:text-white">{{ $section->title }}</span>
                                </div>

                                <span class="rounded px-2 py-0.5 text-xs font-medium {{ match($section->status) {
                                    'verified' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
                                    'rejected' => 'bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300',
                                    default => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
                                } }}">
                                    {{ $statuses[$section->status] ?? $section->status }}
                                </span>
                            </div>

                            @if ($section->subtitle)
                                <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ $section->subtitle }}</p>
                            @endif

                            @if (! empty($section->payload))
                                <p class="text-xs text-zinc-500">
                                    {{ collect($section->payload)->filter()->implode(' • ') }}
                                </p>
                            @endif

                            @if ($section->rejection_reason)
                                <p class="text-xs text-red-600 dark:text-red-400">Motif actuel : {{ $section->rejection_reason }}</p>
                            @endif

                            <div class="flex flex-col gap-2 pt-1 sm:flex-row sm:items-center">
                                <flux:button size="sm" variant="primary" wire:click="verifySection({{ $section->id }})">
                                    Valider
                                </flux:button>

                                <div class="flex flex-1 items-center gap-2">
                                    <input
                                        type="text"
                                        wire:model="rejectionReasons.{{ $section->id }}"
                                        placeholder="Motif si rejet..."
                                        class="w-full rounded-md border border-zinc-300 px-3 py-1.5 text-xs dark:border-zinc-700 dark:bg-zinc-950"
                                    />
                                    <flux:button size="sm" variant="danger" wire:click="rejectSection({{ $section->id }})">
                                        Rejeter
                                    </flux:button>
                                </div>
                            </div>
                            @error("rejectionReasons.{$section->id}")
                                <p class="text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @empty
                        <p class="text-sm text-zinc-500">Le candidat n'a encore ajouté aucune section.</p>
                    @endforelse
                </div>
            @else
                <p class="text-sm text-zinc-500">Sélectionnez un dossier dans la liste pour consulter et valider ses sections.</p>
            @endif
        </div>
    </div>
</div>
<?php

namespace App\Livewire\Admin;

use App\Models\Profile;
use App\Models\ProfileSection;
use App\Services\ClientRegistrationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class AdminDossiers extends Component
{
    use WithPagination;

    public string $search = '';

    public ?int $selectedProfileId = null;

    public string $agent_notes = '';

    public array $rejectionReasons = [];

    // Création rapide d'un client par l'admin
    public string $new_first_name = '';

    public string $new_last_name = '';

    public string $new_email = '';

    public string $new_phone = '';

    public string $new_passport_number = '';

    public string $new_city = '';

    public string $new_country = 'Cameroun';

    public string $new_password = '';

    public bool $new_data_consent = true;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function selectProfile(int $profileId): void
    {
        $profile = Profile::query()->with('sections')->findOrFail($profileId);
        $this->selectedProfileId = $profile->id;
        $this->agent_notes = (string) $profile->agent_notes;
    }

    public function saveAgentNotes(): void
    {
        if (! $this->selectedProfileId) {
            return;
        }

        $profile = Profile::query()->findOrFail($this->selectedProfileId);
        $profile->update(['agent_notes' => $this->agent_notes]);

        session()->flash('status', 'Notes internes enregistrées pour '.$profile->reference_code.'.');
    }

    public function verifySection(int $sectionId): void
    {
        $section = ProfileSection::query()->findOrFail($sectionId);
        $section->update([
            'status' => 'verified',
            'rejection_reason' => null,
            'verified_at' => now(),
            'verified_by' => Auth::id(),
        ]);

        session()->flash('status', 'Section marquée comme vérifiée.');
    }

    public function rejectSection(int $sectionId): void
    {
        $reason = trim((string) ($this->rejectionReasons[$sectionId] ?? ''));

        if ($reason === '') {
            $this->addError("rejectionReasons.$sectionId", 'Indiquez un motif de rejet.');

            return;
        }

        $section = ProfileSection::query()->findOrFail($sectionId);
        $section->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'verified_at' => null,
            'verified_by' => Auth::id(),
        ]);

        session()->flash('status', 'Section renvoyée au client pour correction.');
    }

    public function createClient(ClientRegistrationService $service): void
    {
        $validated = $this->validate([
            'new_first_name' => ['required', 'string', 'max:100'],
            'new_last_name' => ['required', 'string', 'max:100'],
            'new_email' => ['required', 'email', 'max:255'],
            'new_phone' => ['required', 'string', 'max:30'],
            'new_passport_number' => ['nullable', 'string', 'max:50'],
            'new_city' => ['nullable', 'string', 'max:100'],
            'new_country' => ['nullable', 'string', 'max:100'],
            'new_password' => ['nullable', 'string', 'min:8'],
            'new_data_consent' => ['accepted'],
        ]);

        $profile = $service->register([
            'first_name' => $validated['new_first_name'],
            'last_name' => $validated['new_last_name'],
            'email' => $validated['new_email'],
            'phone' => $validated['new_phone'],
            'passport_number' => $validated['new_passport_number'] ?: null,
            'city' => $validated['new_city'] ?: null,
            'country' => $validated['new_country'] ?: 'Cameroun',
            'password' => $validated['new_password'] ?: str()->random(12),
            'data_consent' => true,
        ]);

        $this->new_first_name = '';
        $this->new_last_name = '';
        $this->new_email = '';
        $this->new_phone = '';
        $this->new_passport_number = '';
        $this->new_city = '';
        $this->new_password = '';
        $this->selectProfile($profile->id);

        session()->flash('status', 'Dossier traité : '.$profile->reference_code.' ('.$profile->full_name.').');
    }

    public function render()
    {
        $profiles = Profile::query()
            ->with(['user', 'sections'])
            ->when($this->search !== '', function ($q): void {
                $term = '%'.$this->search.'%';
                $q->where(function ($sub) use ($term): void {
                    $sub->where('reference_code', 'like', $term)
                        ->orWhere('first_name', 'like', $term)
                        ->orWhere('last_name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('passport_number', 'like', $term);
                });
            })
            ->latest('id')
            ->paginate(10);

        $selectedProfile = $this->selectedProfileId
            ? Profile::query()->with(['user', 'sections'])->find($this->selectedProfileId)
            : $profiles->first();

        if ($selectedProfile && $this->selectedProfileId !== $selectedProfile->id) {
            $this->selectedProfileId = $selectedProfile->id;
            $this->agent_notes = (string) $selectedProfile->agent_notes;
        }

        return view('livewire.admin.admin-dossiers', [
            'profiles' => $profiles,
            'selectedProfile' => $selectedProfile,
            'types' => ProfileSection::TYPES,
            'statuses' => ProfileSection::STATUSES,
            'totalProfiles' => Profile::query()->count(),
            'pendingSectionsCount' => ProfileSection::query()->where('status', 'pending')->count(),
            'verifiedSectionsCount' => ProfileSection::query()->where('status', 'verified')->count(),
        ]);
    }
}

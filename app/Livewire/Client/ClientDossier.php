<?php

namespace App\Livewire\Client;

use App\Models\Profile;
use App\Models\ProfileSection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ClientDossier extends Component
{
    public Profile $profile;

    // Infos générales
    public string $first_name = '';

    public string $last_name = '';

    public string $phone = '';

    public string $email = '';

    public string $date_of_birth = '';

    public string $place_of_birth = '';

    public string $nationality = '';

    public string $passport_number = '';

    public string $passport_expires_at = '';

    public string $city = '';

    public string $country = '';

    public string $address = '';

    public bool $data_consent = false;

    // Formulaire section
    public ?int $editingSectionId = null;

    public string $type = 'education';

    public string $title = '';

    public string $subtitle = '';

    public string $start_date = '';

    public string $end_date = '';

    public bool $is_current = false;

    public string $detail_primary = '';

    public string $detail_secondary = '';

    public string $notes = '';

    public function mount(): void
    {
        $user = Auth::user();
        $profile = Profile::query()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'first_name' => $user->name,
                'last_name' => '',
                'email' => $user->email,
                'data_consent_at' => now(),
            ]
        );

        $this->loadProfile($profile);
    }

    protected function loadProfile(Profile $profile): void
    {
        $this->profile = $profile->load('sections');
        $this->first_name = (string) $this->profile->first_name;
        $this->last_name = (string) $this->profile->last_name;
        $this->phone = (string) $this->profile->phone;
        $this->email = (string) $this->profile->email;
        $this->date_of_birth = optional($this->profile->date_of_birth)->format('Y-m-d') ?? '';
        $this->place_of_birth = (string) $this->profile->place_of_birth;
        $this->nationality = (string) $this->profile->nationality;
        $this->passport_number = (string) $this->profile->passport_number;
        $this->passport_expires_at = optional($this->profile->passport_expires_at)->format('Y-m-d') ?? '';
        $this->city = (string) $this->profile->city;
        $this->country = (string) $this->profile->country;
        $this->address = (string) $this->profile->address;
        $this->data_consent = ! is_null($this->profile->data_consent_at);
    }

    public function saveIdentity(): void
    {
        $validated = $this->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'place_of_birth' => ['nullable', 'string', 'max:120'],
            'nationality' => ['nullable', 'string', 'max:100'],
            'passport_number' => ['nullable', 'string', 'max:50'],
            'passport_expires_at' => ['nullable', 'date'],
            'city' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'data_consent' => ['accepted'],
        ], [
            'data_consent.accepted' => 'Le consentement Loi n° 2024/017 est requis pour maintenir le dossier actif.',
        ]);

        $this->profile->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'] ?? '',
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'date_of_birth' => $validated['date_of_birth'] ?: null,
            'place_of_birth' => $validated['place_of_birth'] ?: null,
            'nationality' => $validated['nationality'] ?: null,
            'passport_number' => $validated['passport_number'] ?: null,
            'passport_expires_at' => $validated['passport_expires_at'] ?: null,
            'city' => $validated['city'] ?: null,
            'country' => $validated['country'] ?: null,
            'address' => $validated['address'] ?: null,
            'data_consent_at' => $this->profile->data_consent_at ?? now(),
        ]);

        $this->loadProfile($this->profile->fresh());
        session()->flash('status', 'Informations d\'identité et consentement mis à jour.');
    }

    public function editSection(int $sectionId): void
    {
        $section = $this->profile->sections()->findOrFail($sectionId);
        $payload = $section->payload ?? [];

        $this->editingSectionId = $section->id;
        $this->type = $section->type;
        $this->title = $section->title;
        $this->subtitle = (string) $section->subtitle;
        $this->start_date = optional($section->start_date)->format('Y-m-d') ?? '';
        $this->end_date = optional($section->end_date)->format('Y-m-d') ?? '';
        $this->is_current = (bool) $section->is_current;
        $this->detail_primary = (string) ($payload['detail_primary'] ?? '');
        $this->detail_secondary = (string) ($payload['detail_secondary'] ?? '');
        $this->notes = (string) ($payload['notes'] ?? '');
    }

    public function resetSectionForm(): void
    {
        $this->editingSectionId = null;
        $this->title = '';
        $this->subtitle = '';
        $this->start_date = '';
        $this->end_date = '';
        $this->is_current = false;
        $this->detail_primary = '';
        $this->detail_secondary = '';
        $this->notes = '';
    }

    public function saveSection(): void
    {
        $validated = $this->validate([
            'type' => ['required', 'in:education,experience,language,project'],
            'title' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:180'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['boolean'],
            'detail_primary' => ['nullable', 'string', 'max:150'],
            'detail_secondary' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $payload = array_filter([
            'detail_primary' => $validated['detail_primary'] ?: null,
            'detail_secondary' => $validated['detail_secondary'] ?: null,
            'notes' => $validated['notes'] ?: null,
        ], fn ($v) => ! is_null($v));

        $data = [
            'type' => $validated['type'],
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?: null,
            'start_date' => $validated['start_date'] ?: null,
            'end_date' => $validated['is_current'] ? null : ($validated['end_date'] ?: null),
            'is_current' => $validated['is_current'],
            'payload' => $payload,
            'status' => 'pending',
            'rejection_reason' => null,
        ];

        if ($this->editingSectionId) {
            $section = $this->profile->sections()->findOrFail($this->editingSectionId);
            $section->update($data);
            session()->flash('status', 'Section mise à jour et repassée en attente de vérification.');
        } else {
            $data['sort_order'] = ((int) $this->profile->sections()->max('sort_order')) + 1;
            $this->profile->sections()->create($data);
            session()->flash('status', 'Nouvelle section ajoutée au dossier.');
        }

        $this->resetSectionForm();
        $this->loadProfile($this->profile->fresh());
    }

    public function deleteSection(int $sectionId): void
    {
        $section = $this->profile->sections()->findOrFail($sectionId);
        $section->delete();

        if ($this->editingSectionId === $sectionId) {
            $this->resetSectionForm();
        }

        $this->loadProfile($this->profile->fresh());
        session()->flash('status', 'Section supprimée.');
    }

    public function render()
    {
        return view('livewire.client.client-dossier', [
            'types' => ProfileSection::TYPES,
            'statuses' => ProfileSection::STATUSES,
            'completion' => $this->profile->completionScore(),
        ]);
    }
}

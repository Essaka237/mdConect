<?php

namespace App\Livewire\Auth;

use App\Services\ClientRegistrationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.auth')]
class RegisterClient extends Component
{
    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone = '';

    public string $passport_number = '';

    public string $nationality = '';

    public string $city = '';

    public string $country = 'Cameroun';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $data_consent = false;

    public function register(ClientRegistrationService $registrationService): void
    {
        $validated = $this->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'passport_number' => ['nullable', 'string', 'max:50'],
            'nationality' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'data_consent' => ['accepted'],
        ], [
            'data_consent.accepted' => 'Vous devez accepter le traitement de vos données personnelles (Loi n° 2024/017).',
        ]);

        $profile = $registrationService->register($validated);
        $user = $profile->user->fresh(['currentTeam', 'teams']);

        Auth::login($user);

        $team = $user->currentTeam ?? $user->teams->first();

        if ($team) {
            $teamParam = $team->slug ?? $team->getKey();
            $this->redirectRoute('dashboard', ['current_team' => $teamParam], navigate: true);

            return;
        }

        $this->redirect('/', navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.register-client');
    }
}

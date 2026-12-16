<?php

namespace App\Services;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ClientRegistrationService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function register(array $data): Profile
    {
        return DB::transaction(function () use ($data): Profile {
            $user = User::create([
                'name' => trim($data['first_name'].' '.$data['last_name']),
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $existingProfile = Profile::query()
                ->where(function ($query) use ($data): void {
                    if (! empty($data['passport_number'])) {
                        $query->orWhere('passport_number', $data['passport_number']);
                    }
                    if (! empty($data['phone'])) {
                        $query->orWhere('phone', $data['phone']);
                    }
                })
                ->first();

            if ($existingProfile) {
                $existingProfile->update([
                    'user_id' => $existingProfile->user_id ?? $user->id,
                    'email' => $existingProfile->email ?? $data['email'],
                    'data_consent_at' => $existingProfile->data_consent_at ?? now(),
                ]);

                return $existingProfile;
            }

            return Profile::create([
                'user_id' => $user->id,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'place_of_birth' => $data['place_of_birth'] ?? null,
                'nationality' => $data['nationality'] ?? null,
                'passport_number' => $data['passport_number'] ?? null,
                'passport_expires_at' => $data['passport_expires_at'] ?? null,
                'phone' => $data['phone'] ?? null,
                'email' => $data['email'],
                'city' => $data['city'] ?? null,
                'country' => $data['country'] ?? null,
                'address' => $data['address'] ?? null,
                'data_consent_at' => now(),
            ]);
        });
    }
}

<?php

namespace App\Services;

use App\Models\User;
use Laravel\Socialite\Contracts\User as ProviderUser;

class SocialAccountService
{
    /**
     * Find or create a user based on social provider information.
     *
     * @param ProviderUser $providerUser
     * @param string $provider
     * @return User
     */
    public function findOrCreate(ProviderUser $providerUser, string $provider): User
    {
        $user = User::where('provider', $provider)
            ->where('provider_id', $providerUser->getId())
            ->first();

        if ($user) {
            return $user;
        }

        $email = $providerUser->getEmail() ?? $providerUser->getId() . '@' . $provider . '.com';

        // Check if user exists by email
        $user = User::where('email', $email)->first();

        if (!$user) {
            // Create new user
            $user = User::create([
                'name' => $providerUser->getName(),
                'email' => $email,
                'student_id' => '23810310131', // Fixed student ID as requested
                'provider' => $provider,
                'provider_id' => $providerUser->getId(),
                'avatar' => $providerUser->getAvatar(),
                'password' => null, // No password for social accounts
            ]);
        } else {
            // Link social account to existing user
            $user->update([
                'provider' => $provider,
                'provider_id' => $providerUser->getId(),
                'avatar' => $providerUser->getAvatar(),
            ]);
        }

        return $user;
    }
}

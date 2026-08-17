<?php

namespace App\Contract;

interface AuthContract
{
    /**
     * Attempt login with credentials.
     *
     * @param array $credentials
     * @return bool
     */
    public function attempt(array $credentials): bool;

    /**
     * Log the current user out.
     *
     * @return void
     */
    public function logout(): void;
}

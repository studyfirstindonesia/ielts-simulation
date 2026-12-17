<?php

namespace App\Policies;

use App\Models\Attempt;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AttemptPolicy
{
    public function view(User $user, Attempt $attempt): Response
    {
        return (int) $attempt->user_id === $user->id
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}

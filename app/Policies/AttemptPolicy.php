<?php

namespace App\Policies;

use App\Models\Attempt;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AttemptPolicy
{
    public function view(User $user, Attempt $attempt): bool
    {
        return (int) $attempt->user_id === $user->id;
    }

    public function update(User $user, Attempt $attempt): bool
    {
        return $this->view($user, $attempt);
    }

    public function viewHistory(User $user, Attempt $attempt): Response
    {
        return $this->view($user, $attempt)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function review(User $user, Attempt $attempt): Response
    {
        if ((int) $attempt->user_id !== $user->id) {
            return Response::denyAsNotFound();
        }

        if (! in_array($attempt->status, ['submitted', 'graded'], true)) {
            return Response::deny('Pembahasan tersedia setelah tes selesai.');
        }

        if (! $attempt->testVersion->isPractice()) {
            return Response::deny('Pembahasan hanya tersedia untuk mode Practice.');
        }

        return Response::allow();
    }
}

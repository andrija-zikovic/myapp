<?php

namespace App\Policies;

use App\Models\JobRequest;
use App\Models\User;

class JobRequestPolicy
{
    public function update(User $user, JobRequest $jobRequest): bool
    {
        return $user->id === $jobRequest->user_id;
    }

    public function delete(User $user, JobRequest $jobRequest): bool
    {
        return $user->id === $jobRequest->user_id;
    }
}

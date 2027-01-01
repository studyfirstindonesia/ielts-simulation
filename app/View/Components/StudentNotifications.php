<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StudentNotifications extends Component
{
    public function render(): View
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();

        return view('components.student-notifications', [
            'notifications' => $user?->notifications()->latest()->limit(8)->get() ?? collect(),
            'unreadCount' => $user?->unreadNotifications()->count() ?? 0,
        ]);
    }
}

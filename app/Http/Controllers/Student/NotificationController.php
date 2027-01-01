<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NotificationController extends Controller
{
    public function open(Request $request, string $notification): RedirectResponse
    {
        abort_unless(Str::isUuid($notification), 404);

        $studentNotification = $request->user()->notifications()
            ->whereKey($notification)
            ->firstOrFail();

        $studentNotification->markAsRead();

        $url = $studentNotification->data['url'] ?? null;

        if (! is_string($url) || ! preg_match('~^/(?!/)[^\\\\\x00-\x20\x7f]*$~D', $url)) {
            return redirect()->route('student.dashboard');
        }

        return redirect()->to($url);
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('status', 'Semua notifikasi sudah ditandai dibaca.');
    }
}

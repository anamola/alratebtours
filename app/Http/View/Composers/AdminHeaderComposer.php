<?php

namespace App\Http\View\Composers;

use App\Models\ContactMessage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminHeaderComposer
{
    public function compose(View $view): void
    {
        $admin = auth('admin')->user();
        $headerUnreadMessages = 0;
        $headerLatestMessages = collect();
        $headerNotifications = collect();

        if ($admin && Schema::hasTable('contact_messages')) {
            $headerUnreadMessages = ContactMessage::where('is_read', false)->count();
            $headerLatestMessages = ContactMessage::latest()->limit(5)->get();
            $headerNotifications = ContactMessage::where('is_read', false)
                ->latest()
                ->limit(5)
                ->get()
                ->map(function (ContactMessage $message) {
                    return [
                        'id' => $message->id,
                        'title' => 'رسالة جديدة من ' . $message->name,
                        'body' => Str::limit($message->subject ?: $message->message, 70),
                        'time' => $message->created_at,
                        'url' => route('admin.messages.show', $message),
                    ];
                });
        }

        $view->with(compact(
            'admin',
            'headerUnreadMessages',
            'headerLatestMessages',
            'headerNotifications'
        ));
    }
}

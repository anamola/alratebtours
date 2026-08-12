<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class HeaderController extends Controller
{
    public function stats(): JsonResponse
    {
        if (!Schema::hasTable('contact_messages')) {
            return response()->json([
                'unread_messages' => 0,
                'messages' => [],
                'notifications' => [],
            ]);
        }

        $unread = ContactMessage::where('is_read', false)->count();
        $latest = ContactMessage::latest()->limit(5)->get();
        $notifications = ContactMessage::where('is_read', false)
            ->latest()
            ->limit(5)
            ->get()
            ->map(function (ContactMessage $message) {
                return [
                    'id' => $message->id,
                    'title' => 'رسالة جديدة من ' . $message->name,
                    'body' => Str::limit($message->subject ?: $message->message, 70),
                    'time' => $message->created_at->diffForHumans(),
                    'url' => route('admin.messages.show', $message),
                ];
            });

        $messages = $latest->map(function (ContactMessage $message) {
            return [
                'id' => $message->id,
                'name' => $message->name,
                'preview' => Str::limit($message->subject ?: $message->message, 70),
                'time' => $message->created_at->diffForHumans(),
                'is_read' => (bool) $message->is_read,
                'url' => route('admin.messages.show', $message),
            ];
        });

        return response()->json([
            'unread_messages' => $unread,
            'messages' => $messages,
            'notifications' => $notifications,
        ]);
    }
}

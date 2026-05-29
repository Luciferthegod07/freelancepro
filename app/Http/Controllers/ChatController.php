<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Client;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Project;
use App\Models\ActivityLog;

class ChatController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'client') {

            $conversations = Conversation::where('client_user_id', auth()->id())
                ->latest()
                ->get();

        } elseif (auth()->user()->role === 'freelancer') {

            $conversations = Conversation::where('freelancer_user_id', auth()->id())
                ->latest()
                ->get();

        } else {
            abort(403);
        }

        return view('chat.index', compact('conversations'));
    }

    public function start($freelancerId)
    {
        if (auth()->user()->role !== 'client') {
            abort(403);
        }

        $freelancer = User::where('role', 'freelancer')
            ->findOrFail($freelancerId);

        $clientRecord = Client::where('email', auth()->user()->email)->first();

        $hasProject = $clientRecord
            ? Project::where('client_id', $clientRecord->id)
                ->where('user_id', $freelancer->id)
                ->whereIn('status', ['ongoing', 'completed'])
                ->exists()
            : false;

        if (!$hasProject) {
            return back()->with('error', 'You can chat only after hiring this freelancer.');
        }

        $conversation = Conversation::firstOrCreate([
            'client_user_id' => auth()->id(),
            'freelancer_user_id' => $freelancer->id,
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Chat Opened',
            'description' => auth()->user()->name . ' opened chat with ' . $freelancer->name . '.',
            'type' => 'chat',
            'icon' => '💬',
            'color' => 'bg-indigo-600',
            'url' => '/chat/' . $conversation->id,
        ]);

        return redirect('/chat/' . $conversation->id);
    }

    public function show($id)
    {
        $conversation = Conversation::findOrFail($id);

        if (
            (int) $conversation->client_user_id !== auth()->id() &&
            (int) $conversation->freelancer_user_id !== auth()->id()
        ) {
            abort(403);
        }

        if (!$this->hasAcceptedProject($conversation)) {
            abort(403, 'Chat is available only after work offer is accepted.');
        }

        Message::where('conversation_id', $conversation->id)
            ->where('receiver_user_id', auth()->id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
            ]);

        $messages = Message::where('conversation_id', $conversation->id)
            ->oldest()
            ->get();

        return view('chat.show', compact('conversation', 'messages'));
    }

    public function send(Request $request, $id)
    {
        $request->validate([
            'message' => 'nullable|string|max:2000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,xls,xlsx,ppt,pptx,txt,zip,mp4,mov,webm|max:10240',
        ]);

        if (!$request->filled('message') && !$request->hasFile('attachment')) {
            return back()->with('error', 'Please type a message or attach a file.');
        }

        $conversation = Conversation::findOrFail($id);

        if (
            (int) $conversation->client_user_id !== auth()->id() &&
            (int) $conversation->freelancer_user_id !== auth()->id()
        ) {
            abort(403);
        }

        if (!$this->hasAcceptedProject($conversation)) {
            abort(403, 'Chat is available only after work offer is accepted.');
        }

        $receiverId = auth()->id() === (int) $conversation->client_user_id
            ? $conversation->freelancer_user_id
            : $conversation->client_user_id;

        $receiver = User::find($receiverId);

        $attachmentPath = null;
        $attachmentName = null;
        $attachmentType = null;

        if ($request->hasFile('attachment')) {

            $file = $request->file('attachment');

            $attachmentPath = $file->store('chat-attachments', 'public');

            $attachmentName = $file->getClientOriginalName();

            $attachmentType = strtolower($file->getClientOriginalExtension());
        }

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_user_id' => auth()->id(),
            'receiver_user_id' => $receiverId,
            'message' => $request->message,
            'attachment' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'attachment_type' => $attachmentType,
            'is_read' => false,
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $attachmentPath ? 'Chat Attachment Sent' : 'Chat Message Sent',
            'description' => auth()->user()->name . ($attachmentPath
                ? ' sent an attachment to ' . ($receiver->name ?? 'a user') . '.'
                : ' sent a message to ' . ($receiver->name ?? 'a user') . '.'),
            'type' => 'chat',
            'icon' => $attachmentPath ? '📎' : '💬',
            'color' => $attachmentPath ? 'bg-purple-600' : 'bg-indigo-600',
            'url' => '/chat/' . $conversation->id,
        ]);

        ActivityLog::create([
            'user_id' => $receiverId,
            'action' => $attachmentPath ? 'Chat Attachment Received' : 'Chat Message Received',
            'description' => auth()->user()->name . ($attachmentPath
                ? ' sent you an attachment.'
                : ' sent you a message.'),
            'type' => 'chat',
            'icon' => $attachmentPath ? '📎' : '💬',
            'color' => $attachmentPath ? 'bg-purple-600' : 'bg-indigo-600',
            'url' => '/chat/' . $conversation->id,
        ]);

        Notification::create([
            'user_id' => $receiverId,
            'title' => $attachmentPath ? 'New Chat Attachment' : 'New Chat Message',
            'message' => auth()->user()->name . ($attachmentPath ? ' sent you an attachment.' : ' sent you a message.'),
            'type' => 'chat',
            'url' => '/chat/' . $conversation->id,
        ]);

        return back()->with('success', 'Message sent.');
    }

    private function hasAcceptedProject(Conversation $conversation): bool
    {
        $clientUser = User::find($conversation->client_user_id);

        if (!$clientUser) {
            return false;
        }

        $clientRecord = Client::where('email', $clientUser->email)->first();

        if (!$clientRecord) {
            return false;
        }

        return Project::where('client_id', $clientRecord->id)
            ->where('user_id', $conversation->freelancer_user_id)
            ->whereIn('status', ['ongoing', 'completed'])
            ->exists();
    }
}
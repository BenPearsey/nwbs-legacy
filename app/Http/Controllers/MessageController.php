<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /* ===============================================================
     |  INDEX  – decide which Blade view to show
     * ===============================================================*/
    public function index()
    {
        $auth = auth()->user();

        /* ---------- ADMIN ---------- */
        if ($auth->role === 'admin') {
            $users      = User::where('id', '!=', $auth->id)->get();
            $activeUser = $users->first();
            $messages   = $activeUser ? $this->getConversationWith($activeUser->id) : collect();

            return view('admin.messages', compact('users', 'activeUser', 'messages'));
        }

        /* ---------- TOP-LEVEL AGENT (recruiter) ---------- */
        if ($auth->role === 'agent' && is_null($auth->referrer_id)) {
            $agents      = $auth->downlineAgents;
            $activeAgent = $agents->first();      // first agent for initial view

            /*
             | recruiter’s own thread with the selected agent
             | PLUS any direct admin->recruiter pings
             */
            $query = Message::query();

            if ($activeAgent) {
                $query->where(function ($q) use ($auth, $activeAgent) {
                    $q->where('sender_id',  $auth->id)
                      ->where('receiver_id', $activeAgent->id)
                      ->orWhere(function ($q2) use ($auth, $activeAgent) {
                          $q2->where('sender_id',  $activeAgent->id)
                             ->where('receiver_id', $auth->id);
                      });
                });
            }

            // any admin → recruiter rows
            $query->orWhere(function ($q) use ($auth) {
                $q->where('receiver_id', $auth->id)
                  ->whereHas('sender', fn ($s) => $s->where('role', 'admin'));
            });

            $messages = $query->latest()->get();

            return view('recruiter.messages', [
                'users'       => $agents,
                'activeUser'  => $activeAgent,
                'messages'    => $messages,
            ]);
        }

        /* ---------- REGULAR AGENT ---------- */
        if ($auth->role === 'agent') {
            if (!$auth->referrer_id || ! $recruiter = User::find($auth->referrer_id)) {
                return redirect()->route('agent.dashboard')
                     ->withErrors(['error' => 'No recruiter assigned. Please contact support.']);
            }

            // every row where the agent is sender OR receiver (includes admin pings)
            $messages = Message::where('sender_id',  $auth->id)
                               ->orWhere('receiver_id', $auth->id)
                               ->latest()
                               ->get();

            return view('agent.messages', compact('messages', 'recruiter'));
        }

        abort(403, 'Unauthorized.');
    }

    /* ===============================================================
     |  VIEW  – open a specific conversation
     * ===============================================================*/
    public function view(User $user)
    {
        $auth = auth()->user();

        /* ----- ADMIN ----- */
        if ($auth->role === 'admin') {
            return $this->renderConversationFor(
                $auth,
                $user,
                'admin.messages',
                User::where('id', '!=', $auth->id)->get()
            );
        }

        /* ----- RECRUITER (top-level agent) ----- */
        if ($auth->role === 'agent' && is_null($auth->referrer_id)) {
            if ($user->referrer_id !== $auth->id) {
                abort(403, 'That agent is not in your team.');
            }

            return $this->renderConversationFor(
                $auth,
                $user,
                'recruiter.messages',
                $auth->downlineAgents
            );
        }

        abort(403);
    }

    /* ===============================================================
     |  SEND
     * ===============================================================*/
    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content'     => 'required|string',
        ]);

        $auth       = $request->user();
        $receiverId = (int) $request->receiver_id;

        /* --- Role-based guards ------------------------------------ */
        if ($auth->role === 'admin') {
            // admin may message anyone
        } elseif ($auth->role === 'agent' && is_null($auth->referrer_id)) {
            // recruiter may message only their down-line
            $inTeam = User::where('id', $receiverId)
                          ->where('referrer_id', $auth->id)
                          ->exists();
            if (! $inTeam) {
                return back()->withErrors(['unauthorized' => 'That user is not in your team.']);
            }
        } else {
            /* regular agent → only to recruiter */
            if ($receiverId !== $auth->referrer_id) {
                return back()->withErrors(['unauthorized' => 'You can only message your recruiter.']);
            }
        }
        /* ----------------------------------------------------------- */

        Message::create([
            'sender_id'   => $auth->id,
            'receiver_id' => $receiverId,
            'content'     => $request->content,
        ]);

        return back()->with('success', 'Message sent!');
    }

    /* ===============================================================
     |  OPTIONAL JSON API
     * ===============================================================*/
    public function apiIndex(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return response()->json(Message::latest()->get());
        }

        // both recruiter & regular agent → all rows where they’re sender or receiver
        return response()->json(
            Message::where('sender_id',  $user->id)
                   ->orWhere('receiver_id', $user->id)
                   ->latest()
                   ->get()
        );
    }

    /* ===============================================================
     |  Helpers
     * ===============================================================*/
    private function getConversationWith(int $otherUserId)
    {
        $authId = auth()->id();

        return Message::where(function ($q) use ($authId, $otherUserId) {
                        $q->where('sender_id',  $authId)
                          ->where('receiver_id', $otherUserId);
                    })
                    ->orWhere(function ($q) use ($authId, $otherUserId) {
                        $q->where('sender_id',  $otherUserId)
                          ->where('receiver_id', $authId);
                    })
                    ->latest()
                    ->get();
    }

    private function renderConversationFor(User $auth,
                                           User $other,
                                           string $view,
                                           $userCollection)
    {
        return view($view, [
            'users'       => $userCollection,
            'activeUser'  => $other,
            'messages'    => $this->getConversationWith($other->id),
        ]);
    }
}

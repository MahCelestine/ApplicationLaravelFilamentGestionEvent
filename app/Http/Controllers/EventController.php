<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Invitation;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::query()
            ->where('is_public', true)
            ->where('start_time', '>=', now())
            ->orderBy('start_time', 'asc')
            ->simplepaginate(6);

        return view('evenements', compact('events'));
    }

    public function archive()
    {
        $events = Event::query()
            ->where('is_public', true)
            ->where('start_time', '<', now())
            ->orderBy('start_time', 'asc')
            ->simplepaginate(6);

        return view('evenements_past', compact('events'));
    }

    public function show(Event $event): View
    {
        $isPast = $event->start_time < now();

        $viewName = $isPast ? 'evenement_detail_past' : 'evenement_detail';

        if ($event->is_public === 0) {
            $token = request()->query('token');

            $invitation = Invitation::where('event_id', $event->id)
                ->where('token', $token)
                ->first();

            if (!$invitation) {
                abort(403, 'Cette événement est privé. Vous devez aboir une invitation valide.');
            }

            if (trim(strtolower($invitation->status)) === 'declined') {
                abort(403, 'Vous avez décliné cette invitation.');
            }  
        }

        return view($viewName, compact('event'));
    }
}
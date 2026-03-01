<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Event;
use App\Mail\RegistrationConfirmation;
use App\Mail\AdminRegistrationNotification;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\Invitation;


class GuestController extends Controller
{
    public function store(Request $request)
    {
        $event = Event::with('user')->findOrFail($request->event_id);

        $invitation = null;

        if (!$event->is_public) {
            $token = $request->input('token') ?? $request->query('token');

            $invitation = Invitation::where('event_id', $event->id)
                ->where('token', $token)
                ->where('status', 'pending') // On ne peut s'inscrire que si on est en attente
                ->first();

            if (!$invitation) {
                abort(403, "Désolé, cette invitation est invalide, déjà utilisée ou l'événement est privé.");
            }
        }

        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'dietary_info' => 'required|string',
            'plus_ones' => 'nullable|array|max:' . $event->max_plus_ones,
            'plus_ones.*.first_name' => 'required|string|max:255',
            'plus_ones.*.last_name' => 'required|string|max:255',
            'plus_ones.*.dietary_info' => 'required|string',
        ]);

        $newGuestsCount = 1 + (isset($validated['plus_ones']) ? count($validated['plus_ones']) : 0);

        if ($event->max_participants) {
            $currentParticipants = $event->guests()->count();

            if (($currentParticipants + $newGuestsCount) > $event->max_participants) {
                throw ValidationException::withMessages([
                    'event_id' => "Désolé, il ne reste plus assez de places (places restantes : " . ($event->max_participants - $currentParticipants) . ")."
                ]);
            }
        }

        return DB::transaction(function () use ($validated, $event, $newGuestsCount, $invitation) {
            $mainGuest = Guest::create([
                'event_id' => $validated['event_id'],
                'parent_id' => null,
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'dietary_info' => $validated['dietary_info'],
            ]);

            if (isset($validated['plus_ones'])) {
                foreach ($validated['plus_ones'] as $plusOneData) {
                    Guest::create([
                        'event_id' => $validated['event_id'],
                        'parent_id' => $mainGuest->id,
                        'first_name' => $plusOneData['first_name'],
                        'last_name' => $plusOneData['last_name'],
                        'email' => null,
                        'dietary_info' => $plusOneData['dietary_info'],
                    ]);
                }
            }

            if ($invitation) {
                $invitation->update(['status' => 'accepted']);
            }

            if ($mainGuest->email) {
                Mail::to($mainGuest->email)->send(new RegistrationConfirmation($mainGuest));
            }

            // if ($event->user && $event->user->email) {
            //     Mail::to($event->user->email)->send(new AdminRegistrationNotification($mainGuest));
            // }

            return redirect()->route('inscription_validee')->with('mainGuest', $mainGuest);
        });
    }

    public function declineInvitation(Request $request)
{
    $invitation = Invitation::where('token', $request->token)
        ->where('status', 'pending')
        ->firstOrFail();

    $invitation->update(['status' => 'declined']);

    // Redirection vers une page de confirmation ou accueil avec message
    return view('inscription_decliner', compact('invitation'));
}
}
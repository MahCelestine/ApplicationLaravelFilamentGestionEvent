<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Event $event)
    {
        $validated = $request->validate([
            'user_name' => 'required|string|max:255',
            'email' => 'required|email',
            'comment' => 'required|string|min:10',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $isGuest = Guest::where('event_id', $event->id)
            ->where('email', $request->email)
            ->exists();

        if (!$isGuest) {
            return back()
                ->withInput()
                ->withError(['email' => 'Cet email ne figure pas dans la liste des invités pour cet événement.']);
        }

        $alreadyReviewed = Review::where('event_id', $event->id)
            ->where('email', $request->email)
            ->exists();
        
        if ($alreadyReviewed) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'Vous avez déjà laissé un avis pour cet événement.']);
        }

        $event->reviews()->create([
            'user_name' => $validated['user_name'],
            'email' => $validated['email'],
            'comment' => $validated['comment'],
            'rating' => $validated['rating'],
        ]);

        return back()->with('success', 'Merci pour votre avis !');
    }
}
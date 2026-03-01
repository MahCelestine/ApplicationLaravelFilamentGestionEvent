<?php

namespace App\Console\Commands;

use App\Models\Guest;
use App\Models\Event;
use App\Mail\RequestReviewMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;


class SendReviewRequests extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-review-requests';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envoi un mail aux guests une fois l\'event finit';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $events = Event::where('end_time', '<', now())
            ->where('review_requests_sent', false)
            ->get();

        if ($events->isEmpty()) {
            $this->info('Aucun événement terminé');
            return;
        }

        foreach ($events as $event) {
            $guests = Guest::where('event_id', $event->id)->get();

            foreach ($guests as $guest) {
            try {
                Mail::to($guest->email)->send(new RequestReviewMail($event, $guest));
                $this->info("Mail envoyé à : {$guest->email}");
                
            } catch (\Exception $e) {
                $this->error("Erreur pour {$guest->email} : " . $e->getMessage());
            }
        }

            $event->review_requests_sent = true;
            $event->save();

            $this->info("Demande d'avis envoyée pour l'événement : {$event->title}");
        }
    }
}

<x-mail::message>
    # Bonjour,

    Vous avez été invité à l'événement {{ $invitation->event->title }}.

    **Date :** {{ \Carbon\Carbon::parse($invitation->event->start_time)->format('d/m/Y à H:i') }}
    **Lieu :** {{ $invitation->event->location ?? 'À définir' }}

    Pour confirmer votre présence ou décliner l'invitation, veuillez cliquer sur le bouton ci-dessous. Vous pourrez
    également voir les détails de l'événement.
    
    <x-mail::button :url="url('/events/' . $invitation->event->slug . '?token=' . $invitation->token)">
        Voir l'événement
    </x-mail::button>

    Merci,
    L'équipe {{ config('app.name') }}
</x-mail::message>
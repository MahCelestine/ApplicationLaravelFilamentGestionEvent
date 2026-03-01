<x-mail::message>
    # Merci pour votre inscription, {{ $guest->first_name }} !

    Nous avons bien enregistré votre participation à l'événement **{{ $guest->event->title }}**.

    **Détails de l'inscription :**
    **Lieu :** {{ $guest->event->location }}
    **Date :** {{ $guest->event->start_time }}
    **Accompagnants :** {{ $guest->plusOnes->count() }}

    <x-mail::button url="{{ url('/events/' . $guest->event->slug) }}">
    Voir l'événement
    </x-mail::button>

    À bientôt,<br>
    L'équipe de Marine
</x-mail::message>
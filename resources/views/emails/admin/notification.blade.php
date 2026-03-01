<x-mail::message>
# Nouvelle inscription reçue !

Un nouvel invité vient de s'inscrire à l'événement **{{ $guest->event->title }}**.

**Détails de l'inscrit :**
- **Nom :** {{ $guest->first_name }} {{ $guest->last_name }}
- **Email :** {{ $guest->email }}
- **Statut :** {{ $guest->status }}
@if($guest->dietary_info)
- **Infos diététiques :** {{ $guest->dietary_info }}
@endif
@if($guest->parent)
- **Accompagnateur de :** {{ $guest->parent->first_name }} {{ $guest->parent->last_name }}
@endif

<x-mail::button url="{{ url('/events/' . $guest->event->slug) }}">
    Voir l'événement
</x-mail::button>

Merci,<br>
Votre système de gestion
</x-mail::message>
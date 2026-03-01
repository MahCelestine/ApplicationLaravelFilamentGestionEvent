<x-mail::message>
# Merci de votre participation !

Bonjour {{ $guest->user_name }},

Nous espérons que vous avez passé un excellent moment lors de l'événement **{{ $event->title }}**.

Votre avis est précieux pour nous et pour les futurs participants. Pourriez-vous prendre un instant pour nous dire ce que vous en avez pensé et laisser une note ?

<x-mail::button :url="$url">
Laisser un avis
</x-mail::button>

**Détails de l'événement :**
* **Date :** {{ \Carbon\Carbon::parse($event->start_time)->format('d/m/Y') }}
* **Lieu :** {{ $event->location }}

Merci encore pour votre présence,

L'équipe {{ config('app.name') }}
</x-mail::message>
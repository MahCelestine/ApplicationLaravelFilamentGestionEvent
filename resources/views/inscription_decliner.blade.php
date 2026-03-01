<x-layout>
    <x-slot:title>Invitation déclinée</x-slot:title>

    <div class="max-w-xl mx-auto px-6" style="padding-top:6rem; padding-bottom:4rem; text-align:center;">

        <div style="width:72px; height:72px; background:#FEF0EA; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; margin-bottom:1.5rem;">
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
                <path d="M9 9l10 10M19 9L9 19" stroke="var(--terra)" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
        </div>

        <h1 class="font-display fade-up" style="font-size:2.2rem; color:var(--ink); margin-bottom:0.75rem;">
            Invitation déclinée
        </h1>
        <p class="fade-up-2" style="font-size:0.95rem; color:var(--muted); line-height:1.7; margin-bottom:2rem;">
            Vous avez choisi de ne pas participer à cet événement. Nous espérons vous retrouver lors d'une prochaine occasion.
        </p>

        <a href="/events" class="btn-primary" style="display:inline-flex;">
            ← Voir les événements
        </a>

    </div>
</x-layout>
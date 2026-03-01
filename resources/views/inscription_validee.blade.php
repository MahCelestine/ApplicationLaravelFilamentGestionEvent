<x-layout>
    <x-slot:title>Inscription confirmée</x-slot:title>

    <div class="max-w-xl mx-auto px-6" style="padding-top:6rem; padding-bottom:4rem; text-align:center;">

        {{-- Icone check --}}
        <div style="width:72px; height:72px; background:var(--sage-pale); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; margin-bottom:1.5rem;">
            <svg width="30" height="30" viewBox="0 0 30 30" fill="none">
                <path d="M7 15.5l5.5 5.5L23 9" stroke="var(--sage)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <h1 class="font-display fade-up" style="font-size:2.2rem; color:var(--ink); margin-bottom:0.75rem;">
            Inscription confirmée !
        </h1>
        <p class="fade-up-2" style="font-size:0.95rem; color:var(--muted); line-height:1.7; margin-bottom:2rem;">
            Merci, votre inscription a bien été enregistrée. Un email de confirmation vous a été envoyé.
        </p>

        @if(session('mainGuest'))
        <div class="fade-up-3" style="background:white; border-radius:16px; padding:1.5rem; text-align:left; margin-bottom:2rem; box-shadow:0 2px 12px rgba(0,0,0,0.05);">
            <p style="font-size:0.72rem; text-transform:uppercase; letter-spacing:0.1em; color:var(--muted); margin-bottom:1rem;">Récapitulatif</p>
            <div style="display:flex; flex-direction:column; gap:0.6rem;">
                <div style="display:flex; justify-content:space-between; font-size:0.875rem;">
                    <span style="color:var(--muted);">Prénom</span>
                    <span style="font-weight:500; color:var(--ink);">{{ session('mainGuest')->first_name }}</span>
                </div>
                <div style="height:1px; background:var(--beige-dark);"></div>
                <div style="display:flex; justify-content:space-between; font-size:0.875rem;">
                    <span style="color:var(--muted);">Nom</span>
                    <span style="font-weight:500; color:var(--ink);">{{ session('mainGuest')->last_name }}</span>
                </div>
                <div style="height:1px; background:var(--beige-dark);"></div>
                <div style="display:flex; justify-content:space-between; font-size:0.875rem;">
                    <span style="color:var(--muted);">Email</span>
                    <span style="font-weight:500; color:var(--ink);">{{ session('mainGuest')->email }}</span>
                </div>
                <div style="height:1px; background:var(--beige-dark);"></div>
                <div style="display:flex; justify-content:space-between; font-size:0.875rem;">
                    <span style="color:var(--muted);">Régime</span>
                    <span style="font-weight:500; color:var(--ink);">{{ session('mainGuest')->dietary_info }}</span>
                </div>
            </div>
        </div>
        @endif

        <a href="/events" class="btn-primary" style="display:inline-flex;">
            ← Retour aux événements
        </a>

    </div>
</x-layout>
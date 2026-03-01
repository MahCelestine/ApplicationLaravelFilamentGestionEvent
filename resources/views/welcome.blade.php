<x-layout>
    <x-slot:title>Accueil</x-slot:title>

    {{-- ===================== HERO ===================== --}}
    <section style="background: var(--beige); padding: 7rem 1.5rem 5rem;">
        <div class="max-w-6xl mx-auto">
            <div class="grid md:grid-cols-2 gap-12 items-center">

                {{-- Texte --}}
                <div>
                    <span class="tag fade-up" style="margin-bottom:1.5rem; display:inline-block;">✦ Agence d'événementiel</span>
                    <h1 class="font-display fade-up-2"
                        style="font-size: clamp(2.8rem, 6vw, 4.5rem); line-height: 1.1; color: var(--ink); margin: 0 0 1.5rem;">
                        Des événements<br>
                        <em style="color: var(--sage);">qui restent</em><br>
                        en mémoire.
                    </h1>
                    <p class="fade-up-3"
                       style="font-size:1rem; color:var(--muted); line-height:1.75; max-width:420px; margin-bottom:2.5rem;">
                        Nous concevons et organisons vos soirées, séminaires et célébrations avec soin, du premier au dernier détail.
                    </p>
                    <div class="fade-up-4" style="display:flex; gap:1rem; flex-wrap:wrap;">
                        <a href="/events" class="btn-primary">Voir les événements →</a>
                        <a href="/evenements_passe" class="btn-secondary">Nos réalisations</a>
                    </div>
                </div>

                {{-- Illustration / Stats --}}
                <div class="fade-up-3">
                    <div style="background: white; border-radius: 24px; padding: 2rem; box-shadow: 0 4px 30px rgba(0,0,0,0.06);">
                        {{-- Decorative blob --}}
                        <div style="background: var(--sage-pale); border-radius: 16px; height: 180px; display:flex; align-items:center; justify-content:center; margin-bottom:1.5rem; position:relative; overflow:hidden;">
                            <div style="position:absolute; top:-20px; right:-20px; width:120px; height:120px; background: var(--terra-light); border-radius: 50%; opacity:0.25;"></div>
                            <div style="position:absolute; bottom:-30px; left:0px; width:100px; height:100px; background: var(--sage); border-radius: 50%; opacity:0.15;"></div>
                            <svg width="60" height="60" viewBox="0 0 60 60" fill="none">
                                <circle cx="30" cy="30" r="28" stroke="var(--sage)" stroke-width="1.5" stroke-dasharray="4 3"/>
                                <circle cx="30" cy="30" r="18" fill="var(--sage-pale)" stroke="var(--sage)" stroke-width="1.5"/>
                                <path d="M30 22v9l5 3" stroke="var(--sage)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>

                        {{-- Mini stats --}}
                        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:1rem; text-align:center;">
                            <div>
                                <div class="font-display" style="font-size:1.8rem; color:var(--terra);">120+</div>
                                <div style="font-size:0.72rem; color:var(--muted); margin-top:0.2rem;">Événements</div>
                            </div>
                            <div style="border-left:1px solid var(--beige-dark); border-right:1px solid var(--beige-dark);">
                                <div class="font-display" style="font-size:1.8rem; color:var(--sage);">8 ans</div>
                                <div style="font-size:0.72rem; color:var(--muted); margin-top:0.2rem;">d'expérience</div>
                            </div>
                            <div>
                                <div class="font-display" style="font-size:1.8rem; color:var(--terra);">98%</div>
                                <div style="font-size:0.72rem; color:var(--muted); margin-top:0.2rem;">Satisfaction</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ===================== VALEURS ===================== --}}
    <section style="padding: 4rem 1.5rem; background: white;">
        <div class="max-w-6xl mx-auto">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
                @foreach([
                    ['🎯', 'Sur-mesure', 'Chaque événement est conçu selon vos besoins et votre identité.'],
                    ['🌿', 'Éco-responsable', 'Nous intégrons des pratiques durables dans chacun de nos projets.'],
                    ['✨', 'Créatif', 'Des concepts originaux pour des expériences qui sortent de l\'ordinaire.'],
                    ['🤝', 'Accompagnement', 'Une équipe à vos côtés de la conception jusqu\'au dernier invité.'],
                ] as $item)
                <div style="padding:1.5rem; border-radius:16px; background:var(--beige); transition:transform 0.3s, box-shadow 0.3s;"
                     onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 32px rgba(0,0,0,0.08)'"
                     onmouseout="this.style.transform=''; this.style.boxShadow=''">
                    <div style="font-size:1.6rem; margin-bottom:0.75rem;">{{ $item[0] }}</div>
                    <div style="font-weight:600; font-size:0.9rem; margin-bottom:0.4rem; color:var(--ink);">{{ $item[1] }}</div>
                    <div style="font-size:0.82rem; color:var(--muted); line-height:1.6;">{{ $item[2] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== CTA ===================== --}}
    <section style="padding: 5rem 1.5rem;">
        <div class="max-w-2xl mx-auto text-center">
            <h2 class="font-display" style="font-size:clamp(2rem, 4vw, 2.8rem); margin-bottom:1rem; color:var(--ink);">
                Un projet en tête ?
            </h2>
            <p style="color:var(--muted); font-size:0.95rem; line-height:1.7; margin-bottom:2rem;">
                Découvrez nos prochains événements ou parcourez nos réalisations passées.
            </p>
            <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
                <a href="/events" class="btn-primary">Événements à venir</a>
                <a href="/evenements_passe" class="btn-secondary">Événements passés</a>
            </div>
        </div>
    </section>

</x-layout>
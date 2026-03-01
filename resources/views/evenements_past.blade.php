<x-layout>
    <x-slot:title>Événements passés</x-slot:title>

    {{-- Header --}}
    <div style="background: white; padding: 3.5rem 1.5rem 2.5rem; border-bottom: 1.5px solid var(--beige-dark);">
        <div class="max-w-6xl mx-auto">
            <span class="tag tag-terra">Archives</span>
            <h1 class="font-display fade-up"
                style="font-size: clamp(2rem, 5vw, 3rem); margin: 0.75rem 0 0.5rem; color: var(--ink);">
                Nos réalisations
            </h1>
            <p style="color: var(--muted); font-size:0.9rem;">
                Un aperçu des événements que nous avons organisés.
            </p>
        </div>
    </div>

    {{-- Grille --}}
    <section style="padding: 3rem 1.5rem;">
        <div class="max-w-6xl mx-auto">

            @if($events->isEmpty())
                <div style="text-align:center; padding:5rem 1rem;">
                    <div style="font-size:2.5rem; margin-bottom:1rem;">📸</div>
                    <p class="font-display" style="font-size:1.4rem; color:var(--ink); margin-bottom:0.5rem;">Aucune réalisation pour l'instant</p>
                    <p style="color:var(--muted); font-size:0.875rem;">Nos archives seront bientôt disponibles.</p>
                </div>
            @else
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
                    @foreach($events as $event)
                    <a href="{{ route('evenement_detail_past', $event->slug) }}" class="event-card">

                        <div style="height:160px; background: linear-gradient(135deg, #FDF0EA, #EEF4F0); position:relative; overflow:hidden;">
                            @if(isset($event->image_url) && $event->image_url)
                                <img src="{{ $event->image_url }}" alt="{{ $event->title }}"
                                     style="width:100%; height:100%; object-fit:cover; filter:brightness(0.92);">
                            @else
                                <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center;">
                                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" opacity="0.35">
                                        <rect x="4" y="8" width="32" height="24" rx="3" stroke="var(--terra)" stroke-width="1.5"/>
                                        <circle cx="14" cy="18" r="3.5" stroke="var(--terra)" stroke-width="1.5"/>
                                        <path d="M4 28l8-6 6 5 5-4 9 7" stroke="var(--terra)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            @endif

                            {{-- Badge "Passé" --}}
                            <div style="position:absolute; top:12px; right:12px;">
                                <span class="tag tag-terra" style="font-size:0.65rem;">✓ Passé</span>
                            </div>

                            {{-- Avis moyen si disponible --}}
                            @if($event->reviews && $event->reviews->count() > 0)
                            <div style="position:absolute; bottom:12px; left:12px; background:rgba(255,255,255,0.92); border-radius:100px; padding:0.2rem 0.6rem; display:flex; align-items:center; gap:0.3rem;">
                                <span style="color:#E8A040; font-size:0.75rem;">★</span>
                                <span style="font-size:0.72rem; font-weight:600; color:var(--ink);">{{ number_format($event->reviews->avg('rating'), 1) }}</span>
                                <span style="font-size:0.68rem; color:var(--muted);">({{ $event->reviews->count() }})</span>
                            </div>
                            @endif
                        </div>

                        <div style="padding: 1.25rem 1.5rem 1.5rem;">
                            <h2 style="font-size:1.05rem; font-weight:600; margin:0 0 0.6rem; color:var(--ink); line-height:1.3;">
                                {{ $event->title }}
                            </h2>

                            <div style="display:flex; flex-direction:column; gap:0.35rem; margin-bottom:1rem;">
                                <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.8rem; color:var(--muted);">
                                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="6.5" r="5.5" stroke="var(--terra)" stroke-width="1.2"/><path d="M6.5 4v3l2 1.2" stroke="var(--terra)" stroke-width="1.2" stroke-linecap="round"/></svg>
                                    {{ \Carbon\Carbon::parse($event->start_time)->format('d M Y') }}
                                </div>
                                <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.8rem; color:var(--muted);">
                                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><path d="M6.5 1.5C4.6 1.5 3 3 3 5c0 3 3.5 6.5 3.5 6.5S10 8 10 5c0-2-1.6-3.5-3.5-3.5z" stroke="var(--terra)" stroke-width="1.2"/><circle cx="6.5" cy="5" r="1.2" stroke="var(--terra)" stroke-width="1.1"/></svg>
                                    {{ $event->location }}
                                </div>
                            </div>

                            <span style="font-size:0.78rem; font-weight:500; color:var(--terra);">Voir les avis →</span>
                        </div>
                    </a>
                    @endforeach
                </div>

                <div style="margin-top:3rem; display:flex; justify-content:center;">
                    {{ $events->links() }}
                </div>
            @endif

        </div>
    </section>

</x-layout>
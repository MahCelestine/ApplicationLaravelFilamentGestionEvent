<x-layout>
    <x-slot:title>Événements à venir</x-slot:title>

    {{-- Header de page --}}
    <div style="background: white; padding: 3.5rem 1.5rem 2.5rem; border-bottom: 1.5px solid var(--beige-dark);">
        <div class="max-w-6xl mx-auto">
            <span class="tag">Agenda</span>
            <h1 class="font-display fade-up"
                style="font-size: clamp(2rem, 5vw, 3rem); margin: 0.75rem 0 0.5rem; color: var(--ink);">
                Événements à venir
            </h1>
            <p style="color: var(--muted); font-size:0.9rem;">
                Découvrez nos prochaines dates et réservez votre place.
            </p>
        </div>
    </div>

    {{-- Grille --}}
    <section style="padding: 3rem 1.5rem;">
        <div class="max-w-6xl mx-auto">

            @if($events->isEmpty())
                <div style="text-align:center; padding:5rem 1rem;">
                    <div style="font-size:2.5rem; margin-bottom:1rem;">📅</div>
                    <p class="font-display" style="font-size:1.4rem; color:var(--ink); margin-bottom:0.5rem;">Aucun événement prévu</p>
                    <p style="color:var(--muted); font-size:0.875rem;">Revenez bientôt, de nouvelles dates arrivent !</p>
                </div>
            @else
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
                    @foreach($events as $event)
                    <a href="{{ route('evenement_detail', $event->slug) }}" class="event-card">

                        {{-- Image placeholder ou image réelle --}}
                        <div style="height:160px; background: linear-gradient(135deg, var(--sage-pale), var(--beige-dark)); position:relative; overflow:hidden;">
                            @if(isset($event->image_url) && $event->image_url)
                                <img src="{{ $event->image_url }}" alt="{{ $event->title }}"
                                     style="width:100%; height:100%; object-fit:cover;">
                            @else
                                <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center;">
                                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" opacity="0.35">
                                        <circle cx="20" cy="20" r="18" stroke="var(--sage)" stroke-width="1.5"/>
                                        <path d="M20 13v8l4.5 2.5" stroke="var(--sage)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            @endif
                            {{-- Badge public/privé --}}
                            <div style="position:absolute; top:12px; right:12px;">
                                <span class="tag {{ $event->is_public ? '' : 'tag-terra' }}" style="font-size:0.65rem;">
                                    {{ $event->is_public ? '🌐 Public' : '🔒 Privé' }}
                                </span>
                            </div>
                        </div>

                        <div style="padding: 1.25rem 1.5rem 1.5rem;">
                            <h2 style="font-size:1.05rem; font-weight:600; margin:0 0 0.6rem; color:var(--ink); line-height:1.3;">
                                {{ $event->title }}
                            </h2>

                            <div style="display:flex; flex-direction:column; gap:0.35rem; margin-bottom:1rem;">
                                <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.8rem; color:var(--muted);">
                                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="6.5" r="5.5" stroke="var(--sage)" stroke-width="1.2"/><path d="M6.5 4v3l2 1.2" stroke="var(--sage)" stroke-width="1.2" stroke-linecap="round"/></svg>
                                    {{ \Carbon\Carbon::parse($event->start_time)->format('d M Y · H\hi') }}
                                </div>
                                <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.8rem; color:var(--muted);">
                                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><path d="M6.5 1.5C4.6 1.5 3 3 3 5c0 3 3.5 6.5 3.5 6.5S10 8 10 5c0-2-1.6-3.5-3.5-3.5z" stroke="var(--terra)" stroke-width="1.2"/><circle cx="6.5" cy="5" r="1.2" stroke="var(--terra)" stroke-width="1.1"/></svg>
                                    {{ $event->location }}
                                </div>
                                @if($event->max_participants !== null)
                                <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.8rem; color:var(--muted);">
                                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><circle cx="5" cy="4.5" r="2" stroke="var(--sage)" stroke-width="1.2"/><path d="M1.5 10.5c0-2 1.6-3 3.5-3s3.5 1 3.5 3" stroke="var(--sage)" stroke-width="1.2" stroke-linecap="round"/><circle cx="9.5" cy="4.5" r="1.5" stroke="var(--sage)" stroke-width="1.1"/><path d="M11.5 10.5c0-1.5-1-2.3-2-2.5" stroke="var(--sage)" stroke-width="1.1" stroke-linecap="round"/></svg>
                                    {{ $event->max_participants - $event->guests()->count() }} place(s) restante(s)
                                </div>
                                @endif
                            </div>

                            <div style="display:flex; align-items:center; justify-content:space-between;">
                                <span style="font-size:0.78rem; font-weight:500; color:var(--sage);">Voir & s'inscrire →</span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div style="margin-top:3rem; display:flex; justify-content:center;">
                    {{ $events->links() }}
                </div>
            @endif

        </div>
    </section>

</x-layout>
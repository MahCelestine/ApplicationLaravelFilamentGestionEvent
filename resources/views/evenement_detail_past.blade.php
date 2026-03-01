<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<x-layout>

    <div class="max-w-6xl mx-auto px-6" style="padding-top:5rem; padding-bottom:4rem;">

        {{-- Breadcrumb --}}
        <div style="margin-bottom:2rem; font-size:0.8rem; color:var(--muted); display:flex; align-items:center; gap:0.5rem;">
            <a href="/evenements_passe" style="color:var(--terra); text-decoration:none;">Événements passés</a>
            <span>›</span>
            <span>{{ $event->title }}</span>
        </div>

        {{-- Hero image --}}
        @if($event->image_url)
        <div style="height:340px; border-radius:20px; overflow:hidden; margin-bottom:2.5rem;">
            <img src="{{ $event->image_url }}" alt="{{ $event->title }}"
                 style="width:100%; height:100%; object-fit:cover;">
        </div>
        @endif

        <div class="grid md:grid-cols-3 gap-10 items-start">

            {{-- ========== INFO + AVIS (2/3) ========== --}}
            <div style="grid-column: span 2;">

                <span class="tag tag-terra fade-up" style="display:inline-block; margin-bottom:1rem;">✓ Événement passé</span>
                <h1 class="font-display fade-up-2"
                    style="font-size: clamp(1.8rem, 4vw, 2.8rem); margin:0 0 1.5rem; line-height:1.15; color:var(--ink);">
                    {{ $event->title }}
                </h1>

                {{-- Méta --}}
                <div style="display:flex; flex-wrap:wrap; gap:1rem; margin-bottom:2rem;">
                    <span style="display:flex; align-items:center; gap:0.4rem; font-size:0.82rem; color:var(--muted); background:white; padding:0.4rem 0.85rem; border-radius:100px;">
                        <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="6.5" r="5.5" stroke="var(--terra)" stroke-width="1.2"/><path d="M6.5 4v3l2 1.2" stroke="var(--terra)" stroke-width="1.2" stroke-linecap="round"/></svg>
                        {{ \Carbon\Carbon::parse($event->start_time)->format('d F Y') }}
                    </span>
                    <span style="display:flex; align-items:center; gap:0.4rem; font-size:0.82rem; color:var(--muted); background:white; padding:0.4rem 0.85rem; border-radius:100px;">
                        <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><path d="M6.5 1.5C4.6 1.5 3 3 3 5c0 3 3.5 6.5 3.5 6.5S10 8 10 5c0-2-1.6-3.5-3.5-3.5z" stroke="var(--terra)" stroke-width="1.2"/><circle cx="6.5" cy="5" r="1.2" stroke="var(--terra)" stroke-width="1.1"/></svg>
                        {{ $event->location }}
                    </span>
                </div>

                {{-- Description --}}
                <div style="background: white; border-radius:16px; padding:1.5rem; margin-bottom:2.5rem;">
                    <h3 style="font-size:0.72rem; text-transform:uppercase; letter-spacing:0.1em; color:var(--muted); margin-bottom:1rem;">À propos</h3>
                    <p style="font-size:0.95rem; line-height:1.8; color:var(--ink);">{{ $event->description }}</p>
                </div>

                {{-- ---- AVIS ---- --}}
                <div>
                    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
                        <h2 class="font-display" style="font-size:1.5rem; color:var(--ink); margin:0;">
                            Avis des participants
                        </h2>
                        @if($event->reviews->count() > 0)
                        @php $average = $event->reviews->avg('rating'); @endphp
                        <div style="display:flex; align-items:center; gap:0.5rem; background:white; padding:0.5rem 1rem; border-radius:100px;">
                            <span style="color:#E8A040; font-size:1rem;">★</span>
                            <span style="font-weight:600; font-size:0.95rem;">{{ number_format($average, 1) }}</span>
                            <span style="font-size:0.8rem; color:var(--muted);">/ 5 · {{ $event->reviews->count() }} avis</span>
                        </div>
                        @endif
                    </div>

                    {{-- Liste des avis --}}
                    @forelse($event->reviews as $review)
                    <div style="background:white; border-radius:14px; padding:1.25rem 1.5rem; margin-bottom:1rem;">
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.6rem;">
                            <div style="font-weight:600; font-size:0.9rem; color:var(--ink);">{{ $review->user_name }}</div>
                            <div style="display:flex; gap:1px;">
                                @for($i = 1; $i <= 5; $i++)
                                    <span style="font-size:0.85rem; color:{{ $i <= $review->rating ? '#E8A040' : '#DDD5C8' }};">★</span>
                                @endfor
                            </div>
                        </div>
                        <p style="font-size:0.875rem; color:#555; line-height:1.65; margin:0 0 0.5rem;">{{ $review->comment }}</p>
                        <div style="font-size:0.72rem; color:var(--muted);">
                            {{ \Carbon\Carbon::parse($review->created_at)->format('d/m/Y') }}
                        </div>
                    </div>
                    @empty
                    <div style="background:var(--sage-pale); border-radius:14px; padding:2rem; text-align:center;">
                        <div style="font-size:1.5rem; margin-bottom:0.5rem;">💬</div>
                        <p style="font-size:0.875rem; color:var(--sage); margin:0;">Aucun avis pour l'instant. Soyez le premier !</p>
                    </div>
                    @endforelse
                </div>

            </div>

            {{-- ========== FORMULAIRE AVIS (1/3) ========== --}}
            <div>
                <div style="background:white; border-radius:20px; padding:1.75rem; position:sticky; top:80px; box-shadow:0 4px 30px rgba(0,0,0,0.06);">

                    <h2 style="font-size:1rem; font-weight:600; margin-bottom:0.25rem; color:var(--ink);">Laisser un avis</h2>
                    <p style="font-size:0.78rem; color:var(--muted); margin-bottom:1.5rem; line-height:1.5;">Utilisez l'email de votre inscription.</p>

                    @if(session('review_success'))
                        <div class="alert-success" style="margin-bottom:1rem;">{{ session('review_success') }}</div>
                    @endif

                    <form action="{{ route('reviews.store', $event) }}" method="POST"
                          style="display:flex; flex-direction:column; gap:1rem;">
                        @csrf
                        <input type="hidden" name="event_id" value="{{ $event->id }}">

                        <div class="form-field">
                            <label class="form-label">Votre email</label>
                            <input type="email" name="email" class="form-input" placeholder="marie@example.com" required>
                            @error('email')
                                <span style="font-size:0.75rem; color:var(--terra);">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-field">
                            <label class="form-label">Votre nom (public)</label>
                            <input type="text" name="user_name" class="form-input" placeholder="Marie D." required>
                        </div>

                        {{-- Note étoiles --}}
                        <div class="form-field" x-data="{ rating: 0, hover: 0 }">
                            <label class="form-label">Note</label>
                            <div style="display:flex; gap:4px; margin: 0.25rem 0;">
                                @for($i = 1; $i <= 5; $i++)
                                <span
                                    x-on:click="rating = {{ $i }}"
                                    x-on:mouseover="hover = {{ $i }}"
                                    x-on:mouseleave="hover = 0"
                                    style="font-size:1.5rem; cursor:pointer; transition: transform 0.1s;"
                                    :style="(hover >= {{ $i }} || rating >= {{ $i }}) ? 'color:#E8A040; transform:scale(1.15)' : 'color:#DDD5C8'"
                                >★</span>
                                @endfor
                            </div>
                            <input type="hidden" name="rating" :value="rating" required>
                            @error('rating')
                                <span style="font-size:0.75rem; color:var(--terra);">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-field">
                            <label class="form-label">Votre avis</label>
                            <textarea name="comment" class="form-input" rows="4"
                                      placeholder="Partagez votre expérience..." required
                                      style="resize:vertical;"></textarea>
                        </div>

                        <button type="submit" class="btn-primary"
                                style="width:100%; justify-content:center; border-radius:12px; padding:0.85rem;">
                            Publier l'avis →
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

</x-layout>
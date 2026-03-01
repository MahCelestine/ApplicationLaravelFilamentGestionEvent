<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<x-layout>

    <div class="max-w-6xl mx-auto px-6 py-12" style="padding-top:6rem;">

        {{-- Breadcrumb --}}
        <div style="margin-bottom:2rem; font-size:0.8rem; color:var(--muted); display:flex; align-items:center; gap:0.5rem;">
            <a href="/events" style="color:var(--sage); text-decoration:none;">Événements</a>
            <span>›</span>
            <span>{{ $event->title }}</span>
        </div>

        <div class="grid md:grid-cols-3 gap-10 items-start">

            {{-- ========== COLONNE INFO (2/3) ========== --}}
            <div style="grid-column: span 2;">

                {{-- Badge + Titre --}}
                <span class="tag fade-up" style="display:inline-block; margin-bottom:1rem;">
                    📅 Événement à venir
                </span>
                <h1 class="font-display fade-up-2"
                    style="font-size: clamp(1.8rem, 4vw, 2.8rem); margin:0 0 1.5rem; line-height:1.15; color:var(--ink);">
                    {{ $event->title }}
                </h1>

                {{-- Méta-infos --}}
                <div style="display:flex; flex-direction:column; gap:0.75rem; margin-bottom:2rem; padding:1.25rem 1.5rem; background:white; border-radius:16px;">
                    <div style="display:flex; align-items:center; gap:0.75rem; font-size:0.875rem; color:var(--ink);">
                        <span style="width:32px; height:32px; background:var(--sage-pale); border-radius:8px; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="5.5" stroke="var(--sage)" stroke-width="1.3"/><path d="M7 4.5v3l2.2 1.3" stroke="var(--sage)" stroke-width="1.3" stroke-linecap="round"/></svg>
                        </span>
                        <div>
                            <div style="font-size:0.7rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.05em;">Date</div>
                            <div style="font-weight:500;">{{ \Carbon\Carbon::parse($event->start_time)->format('d F Y à H\hi') }}</div>
                        </div>
                    </div>

                    <div style="height:1px; background:var(--beige-dark);"></div>

                    <div style="display:flex; align-items:center; gap:0.75rem; font-size:0.875rem; color:var(--ink);">
                        <span style="width:32px; height:32px; background:#FDF0EA; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M7 1.5C4.8 1.5 3 3.2 3 5.5c0 3.5 4 7 4 7s4-3.5 4-7c0-2.3-1.8-4-4-4z" stroke="var(--terra)" stroke-width="1.3"/><circle cx="7" cy="5.5" r="1.3" stroke="var(--terra)" stroke-width="1.2"/></svg>
                        </span>
                        <div>
                            <div style="font-size:0.7rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.05em;">Lieu</div>
                            <div style="font-weight:500;">{{ $event->location }}</div>
                        </div>
                    </div>

                    @if($event->max_participants !== null)
                    <div style="height:1px; background:var(--beige-dark);"></div>
                    <div style="display:flex; align-items:center; gap:0.75rem; font-size:0.875rem; color:var(--ink);">
                        <span style="width:32px; height:32px; background:var(--sage-pale); border-radius:8px; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="5.5" cy="5" r="2.2" stroke="var(--sage)" stroke-width="1.2"/><path d="M1.5 11.5c0-2.2 1.8-3.5 4-3.5s4 1.3 4 3.5" stroke="var(--sage)" stroke-width="1.2" stroke-linecap="round"/><circle cx="10.5" cy="5" r="1.7" stroke="var(--sage)" stroke-width="1.1"/><path d="M12.5 11.5c0-1.7-1.1-2.7-2.3-3" stroke="var(--sage)" stroke-width="1.1" stroke-linecap="round"/></svg>
                        </span>
                        <div>
                            <div style="font-size:0.7rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.05em;">Places restantes</div>
                            <div style="font-weight:500;">{{ $event->max_participants - $event->guests()->count() }} / {{ $event->max_participants }}</div>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Description --}}
                <div style="background: white; border-radius:16px; padding:1.5rem;">
                    <h3 style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.1em; color:var(--muted); margin-bottom:1rem;">À propos de cet événement</h3>
                    <p style="font-size:0.95rem; line-height:1.8; color:var(--ink);">{{ $event->description }}</p>
                </div>

            </div>

            {{-- ========== COLONNE FORMULAIRE (1/3) ========== --}}
            <div x-data="{
                plusOnes: [],
                maxPlusOne: {{ intval($event->max_plus_ones ?? 0) }},
                add() {
                    if (this.plusOnes.length < this.maxPlusOne) {
                        this.plusOnes.push({ first_name: '', last_name: '', dietary_info: 'none' });
                    }
                }
            }">
                <div style="background: white; border-radius:20px; padding:1.75rem; position:sticky; top:80px; box-shadow: 0 4px 30px rgba(0,0,0,0.06);">

                    <h2 style="font-size:1rem; font-weight:600; margin-bottom:1.5rem; color:var(--ink);">Votre inscription</h2>

                    {{-- Flash messages --}}
                    @if (session('success'))
                        <div class="alert-success" style="margin-bottom:1rem;">{{ session('success') }}</div>
                    @endif
                    @error('event_id')
                        <div class="alert-error" style="margin-bottom:1rem;">{{ $message }}</div>
                    @enderror

                    <form action="{{ route('guest.store') }}" method="POST" style="display:flex; flex-direction:column; gap:1rem;">
                        @csrf
                        <input type="hidden" name="event_id" value="{{ $event->id }}">
                        <input type="hidden" name="token" value="{{ request()->query('token') }}">

                        <div class="form-field">
                            <label class="form-label">Prénom</label>
                            <input type="text" name="first_name" class="form-input" placeholder="Marie" required>
                        </div>
                        <div class="form-field">
                            <label class="form-label">Nom</label>
                            <input type="text" name="last_name" class="form-input" placeholder="Dupont" required>
                        </div>
                        <div class="form-field">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-input" placeholder="marie@example.com" required>
                        </div>
                        <div class="form-field">
                            <label class="form-label">Régime alimentaire</label>
                            <select name="dietary_info" class="form-input">
                                <option value="none">Aucun régime particulier</option>
                                <option value="vegetarian">Végétarien</option>
                            </select>
                        </div>

                        {{-- Accompagnants --}}
                        @if(($event->max_plus_ones ?? 0) > 0)
                        <div style="padding:1rem; background:var(--beige); border-radius:12px;">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.75rem;">
                                <span style="font-size:0.78rem; font-weight:500; color:var(--ink);">Accompagnants</span>
                                <span style="font-size:0.78rem; color:var(--muted);"><span x-text="plusOnes.length"></span> / <span x-text="maxPlusOne"></span></span>
                            </div>

                            <template x-for="(guest, index) in plusOnes" :key="index">
                                <div style="background:white; border-radius:10px; padding:1rem; margin-bottom:0.75rem; border:1px solid var(--beige-dark);">
                                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.75rem;">
                                        <span style="font-size:0.78rem; font-weight:600; color:var(--sage);">Accompagnant <span x-text="index + 1"></span></span>
                                        <button type="button" @click="plusOnes.splice(index, 1)"
                                            style="background:none; border:none; cursor:pointer; color:var(--terra); font-size:0.75rem; padding:0;">
                                            Supprimer ✕
                                        </button>
                                    </div>
                                    <div style="display:flex; flex-direction:column; gap:0.6rem;">
                                        <input type="text" :name="'plus_ones['+index+'][first_name]'" class="form-input" placeholder="Prénom" required>
                                        <input type="text" :name="'plus_ones['+index+'][last_name]'" class="form-input" placeholder="Nom" required>
                                        <select :name="'plus_ones['+index+'][dietary_info]'" class="form-input" required>
                                            <option value="none">Aucun régime</option>
                                            <option value="vegetarian">Végétarien</option>
                                        </select>
                                    </div>
                                </div>
                            </template>

                            <button type="button" @click="add()"
                                class="btn-secondary"
                                style="width:100%; justify-content:center; font-size:0.78rem; padding:0.55rem 1rem; border-radius:10px;"
                                :disabled="plusOnes.length >= maxPlusOne"
                                :style="plusOnes.length >= maxPlusOne ? 'opacity:0.4; cursor:not-allowed;' : ''">
                                + Ajouter un accompagnant
                            </button>
                        </div>
                        @endif

                        <button type="submit" class="btn-primary" style="width:100%; justify-content:center; border-radius:12px; padding:0.85rem;">
                            Valider l'inscription →
                        </button>
                    </form>

                    {{-- Décliner (événement privé) --}}
                    @if($event->is_public === 0)
                    <div style="margin-top:1rem; text-align:center;">
                        <form action="{{ route('inscription_decline') }}" method="GET">
                            <input type="hidden" name="token" value="{{ request()->query('token') }}">
                            <button type="submit"
                                style="background:none; border:none; cursor:pointer; font-size:0.78rem; color:var(--muted); text-decoration:underline; font-family:'DM Sans',sans-serif;">
                                Décliner l'invitation
                            </button>
                        </form>
                    </div>
                    @endif

                </div>
            </div>

        </div>
    </div>

</x-layout>
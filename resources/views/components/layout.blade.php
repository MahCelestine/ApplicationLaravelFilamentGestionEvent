<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Tempo Events' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    <style>
        :root {
            --sage: #7C9E8A;
            --sage-light: #A8C4B3;
            --sage-pale: #EEF4F0;
            --terra: #C4714A;
            --terra-light: #E8A080;
            --beige: #F5F0E8;
            --beige-dark: #E8E0D0;
            --ink: #2C2C2C;
            --muted: #8A8278;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--beige);
            color: var(--ink);
            margin: 0;
        }

        .font-display { font-family: 'DM Serif Display', serif; }

        .nav-link {
            font-size: 0.82rem;
            font-weight: 400;
            letter-spacing: 0.03em;
            color: var(--ink);
            text-decoration: none;
            position: relative;
            padding-bottom: 2px;
            transition: color 0.25s;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 0; height: 1.5px;
            background: var(--terra);
            transition: width 0.3s ease;
        }
        .nav-link:hover { color: var(--terra); }
        .nav-link:hover::after { width: 100%; }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--sage);
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 0.7rem 1.6rem;
            border-radius: 100px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background 0.25s, transform 0.2s, box-shadow 0.25s;
        }
        .btn-primary:hover {
            background: #6B8E7A;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(124,158,138,0.35);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: transparent;
            color: var(--terra);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 0.7rem 1.6rem;
            border-radius: 100px;
            border: 1.5px solid var(--terra);
            text-decoration: none;
            cursor: pointer;
            transition: background 0.25s, color 0.25s, transform 0.2s;
        }
        .btn-secondary:hover {
            background: var(--terra);
            color: white;
            transform: translateY(-2px);
        }

        .btn-admin {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: var(--beige-dark);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.78rem;
            font-weight: 500;
            padding: 0.5rem 1.1rem;
            border-radius: 100px;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn-admin:hover { background: #D8CEC0; }

        .event-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.35s ease;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .event-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 48px rgba(0,0,0,0.1);
        }

        .tag {
            display: inline-block;
            background: var(--sage-pale);
            color: var(--sage);
            font-size: 0.7rem;
            font-weight: 500;
            padding: 0.25rem 0.75rem;
            border-radius: 100px;
            letter-spacing: 0.04em;
        }

        .tag-terra {
            background: #FDF0EA;
            color: var(--terra);
        }

        .form-field { display: flex; flex-direction: column; gap: 0.35rem; }

        .form-label {
            font-size: 0.72rem;
            font-weight: 500;
            color: var(--muted);
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .form-input {
            width: 100%;
            background: var(--beige);
            border: 1.5px solid var(--beige-dark);
            border-radius: 10px;
            padding: 0.7rem 1rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem;
            color: var(--ink);
            outline: none;
            transition: border-color 0.25s, box-shadow 0.25s;
        }
        .form-input:focus {
            border-color: var(--sage);
            box-shadow: 0 0 0 3px rgba(124,158,138,0.15);
        }
        .form-input::placeholder { color: #C0B8AC; }

        .alert-success {
            background: var(--sage-pale);
            border-left: 3px solid var(--sage);
            color: #3D6B50;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
        }
        .alert-error {
            background: #FEF0EA;
            border-left: 3px solid var(--terra);
            color: #8B3A1F;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
        }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: var(--beige); }
        ::-webkit-scrollbar-thumb { background: var(--sage-light); border-radius: 10px; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-up   { animation: fadeUp 0.5s ease both; }
        .fade-up-2 { animation: fadeUp 0.5s 0.08s ease both; }
        .fade-up-3 { animation: fadeUp 0.5s 0.16s ease both; }
        .fade-up-4 { animation: fadeUp 0.5s 0.24s ease both; }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header style="background: var(--beige); border-bottom: 1.5px solid var(--beige-dark);" class="sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 flex items-center justify-between" style="height: 64px;">

            <a href="/" style="text-decoration:none; display:flex; align-items:center; gap:0.6rem;">
                <span style="width:32px; height:32px; background:var(--sage); border-radius:10px; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <circle cx="8" cy="8" r="5.5" stroke="white" stroke-width="1.5"/>
                        <path d="M8 5v3.5l2.2 1.3" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="font-display text-xl" style="color:var(--ink);">Tempo</span>
            </a>

            <nav class="hidden md:flex items-center gap-8">
                <a href="/events" class="nav-link">Événements à venir</a>
                <a href="/evenements_passe" class="nav-link">Événements passés</a>
                <a href="{{ route('filament.admin.auth.login') }}" class="btn-admin">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                        <rect x="1" y="5" width="10" height="6.5" rx="1.5" stroke="currentColor" stroke-width="1.2"/>
                        <path d="M3.5 5V3.5a2.5 2.5 0 015 0V5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
                    </svg>
                    Espace privé
                </a>
            </nav>

            <button onclick="document.getElementById('mob-nav').classList.toggle('hidden')"
                class="md:hidden p-2 rounded-lg"
                style="background:var(--beige-dark); border:none; cursor:pointer;">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                    <path d="M2 5h14M2 9h14M2 13h14" stroke="var(--ink)" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </button>
        </div>

        <div id="mob-nav" class="hidden md:hidden px-6 pb-5 flex flex-col gap-4"
             style="border-top: 1px solid var(--beige-dark);">
            <a href="/events" class="nav-link" style="padding-top:1rem;">Événements à venir</a>
            <a href="/evenements_passe" class="nav-link">Événements passés</a>
            <a href="{{ route('filament.admin.auth.login') }}" class="btn-admin self-start mt-1">Espace privé</a>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer style="background: var(--ink); color: var(--beige);" class="mt-24">
        <div class="max-w-6xl mx-auto px-6 py-14">
            <div class="flex flex-col md:flex-row justify-between items-start gap-10">
                <div>
                    <div class="font-display text-2xl mb-2" style="color:white;">Tempo</div>
                    <p style="color:#9A9187; font-size:0.85rem; line-height:1.7; max-width:240px;">
                        L'événementiel au service de vos moments forts.
                    </p>
                </div>
                <div>
                    <p style="color:#6B6459; font-size:0.7rem; letter-spacing:0.1em; text-transform:uppercase; margin-bottom:1rem;">Navigation</p>
                    <div class="flex flex-col gap-3">
                        <a href="/events" style="color:#9A9187; text-decoration:none; font-size:0.85rem; transition:color 0.2s;" onmouseover="this.style.color='white'" onmouseout="this.style.color='#9A9187'">Événements à venir</a>
                        <a href="/evenements_passe" style="color:#9A9187; text-decoration:none; font-size:0.85rem; transition:color 0.2s;" onmouseover="this.style.color='white'" onmouseout="this.style.color='#9A9187'">Événements passés</a>
                        <a href="{{ route('filament.admin.auth.login') }}" style="color:#9A9187; text-decoration:none; font-size:0.85rem; transition:color 0.2s;" onmouseover="this.style.color='white'" onmouseout="this.style.color='#9A9187'">Espace privé</a>
                    </div>
                </div>
            </div>
            <div style="border-top:1px solid #3A3530; margin-top:3rem; padding-top:1.5rem; text-align:center; font-size:0.75rem; color:#4A443E;">
                © {{ date('Y') }} Tempo Events · Tous droits réservés
            </div>
        </div>
    </footer>

</body>
</html>
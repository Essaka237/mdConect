@php
    // Liens sûrs : si une route n'existe pas encore, on retombe sur une adresse par défaut au lieu de planter.
    $has = fn (string $name) => \Illuminate\Support\Facades\Route::has($name);
    $homeUrl     = $has('home') ? route('home') : url('/');
    $loginUrl    = $has('login') ? route('login') : url('/login');
    $registerUrl = $has('client.register') ? route('client.register') : ($has('register') ? route('register') : url('/register'));
    $dossierUrl  = $has('client.dossier') ? route('client.dossier') : url('/dashboard');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MD CONNECT, suivi de dossier client | MD Consulting Group</title>
    <meta name="description" content="Créez votre dossier, déposez vos documents et suivez chaque étape de votre projet avec les conseillers de MD Consulting Group.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;800;900&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Couleur de la charte : modifier ici pour changer le rouge partout. */
        :root { --mdc-red: #D0111B; --mdc-red-dark: #A80D15; }
        body { font-family: 'Public Sans', ui-sans-serif, system-ui, sans-serif; }
        .font-display { font-family: 'Archivo', ui-sans-serif, system-ui, sans-serif; }
        a:focus-visible, button:focus-visible { outline: 2px solid currentColor; outline-offset: 3px; }
    </style>
</head>
<body class="min-h-screen bg-white text-black antialiased">

    <!-- Barre de marque + navigation -->
    <div class="h-1 bg-[var(--mdc-red)]"></div>
    <header class="sticky top-0 z-40 border-b border-white/10 bg-black text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ $homeUrl }}" class="flex items-center gap-3">
                @if(file_exists(public_path('images/logo-md.png')))
                    <span class="rounded bg-white p-1.5">
                        <img src="{{ asset('images/logo-md.png') }}" alt="MD Consulting Group" class="h-8 w-auto object-contain">
                    </span>
                @else
                    <span class="font-display flex h-10 w-10 items-center justify-center rounded bg-[var(--mdc-red)] text-lg font-black text-white">MD</span>
                @endif
                <span class="leading-tight">
                    <span class="font-display block text-base font-extrabold tracking-tight">MD CONNECT</span>
                    <span class="block text-xs text-white/60">MD Consulting Group</span>
                </span>
            </a>

            <nav class="hidden items-center gap-8 text-sm font-medium text-white/75 md:flex" aria-label="Navigation principale">
                <a href="#parcours" class="transition hover:text-white">Comment ça marche</a>
                <a href="#rubriques" class="transition hover:text-white">Votre dossier</a>
                <a href="#donnees" class="transition hover:text-white">Vos données</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="rounded bg-[var(--mdc-red)] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[var(--mdc-red-dark)]">Mon espace</a>
                @else
                    <a href="{{ $loginUrl }}" class="rounded border border-white/30 px-3 py-2 text-sm font-semibold text-white transition hover:bg-white hover:text-black sm:px-4">Se connecter</a>
                    <a href="{{ $registerUrl }}" class="rounded bg-[var(--mdc-red)] px-3 py-2 text-sm font-semibold text-white transition hover:bg-[var(--mdc-red-dark)] sm:px-4">S’inscrire</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <!-- Accueil -->
        <section class="bg-black text-white">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:gap-16 lg:px-8 lg:py-24">
                <div class="lg:col-span-7">
                    <p class="flex items-center gap-3 text-sm font-medium text-white/70">
                        <span class="inline-block h-3 w-3 bg-[var(--mdc-red)]"></span>
                        Portail de suivi client de MD Consulting Group, Douala
                    </p>

                    <h1 class="font-display mt-6 text-4xl font-black leading-[1.05] tracking-tight sm:text-5xl lg:text-6xl">
                        Suivez votre projet de mobilité internationale, étape par étape.
                    </h1>

                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
                        Réunissez vos diplômes, vos expériences, vos tests de langue et vos projets dans un seul espace sécurisé. Les conseillers de MD Consulting Group vérifient chaque rubrique avec vous.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        @auth
                            <a href="{{ $dossierUrl }}" class="rounded bg-[var(--mdc-red)] px-6 py-3.5 text-base font-bold text-white transition hover:bg-[var(--mdc-red-dark)]">Accéder à mon dossier</a>
                        @else
                            <a href="{{ $registerUrl }}" class="rounded bg-[var(--mdc-red)] px-6 py-3.5 text-base font-bold text-white transition hover:bg-[var(--mdc-red-dark)]">Créer mon dossier</a>
                            <a href="{{ $loginUrl }}" class="rounded border border-white/40 px-6 py-3.5 text-base font-semibold text-white transition hover:bg-white hover:text-black">Se connecter</a>
                        @endauth
                    </div>

                    <dl class="mt-12 grid gap-6 sm:grid-cols-3">
                        <div class="border-t-2 border-[var(--mdc-red)] pt-3">
                            <dt class="font-semibold">Un matricule unique</dt>
                            <dd class="mt-1 text-sm text-white/60">Remis dès votre inscription, il identifie votre dossier.</dd>
                        </div>
                        <div class="border-t-2 border-[var(--mdc-red)] pt-3">
                            <dt class="font-semibold">Rubrique par rubrique</dt>
                            <dd class="mt-1 text-sm text-white/60">Chaque section est examinée puis validée séparément.</dd>
                        </div>
                        <div class="border-t-2 border-[var(--mdc-red)] pt-3">
                            <dt class="font-semibold">Consentement daté</dt>
                            <dd class="mt-1 text-sm text-white/60">Votre accord est enregistré avant toute collecte.</dd>
                        </div>
                    </dl>
                </div>

                <!-- Fiche de dossier -->
                <div class="lg:col-span-5">
                    @if(file_exists(public_path('images/hero-consulting.jpg')))
                        <img src="{{ asset('images/hero-consulting.jpg') }}" alt="Accompagnement par MD Consulting Group" class="h-96 w-full rounded-md object-cover">
                    @else
                        <div class="rounded-md border-t-8 border-[var(--mdc-red)] bg-white p-6 text-black shadow-2xl">
                            <p class="text-xs font-semibold text-black/55">Exemple de fiche de dossier</p>
                            <div class="mt-2 flex items-start justify-between gap-4 border-b border-black/10 pb-4">
                                <p class="font-mono text-xl font-bold tracking-tight">MDC-2026-000142</p>
                                <span class="rounded-full bg-black px-3 py-1 text-xs font-semibold text-white">En cours</span>
                            </div>

                            <div class="mt-5">
                                <div class="flex justify-between text-sm font-semibold">
                                    <span>Dossier complété</span>
                                    <span class="text-[var(--mdc-red)]">85 %</span>
                                </div>
                                <div class="mt-2 h-2 w-full rounded-full bg-black/10" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" aria-label="Dossier complété à 85 %">
                                    <div class="h-2 w-[85%] rounded-full bg-[var(--mdc-red)]"></div>
                                </div>
                            </div>

                            <ul class="mt-6 divide-y divide-black/10 text-sm">
                                <li class="flex items-center justify-between py-3"><span class="font-medium">Parcours académique</span><span class="font-semibold text-emerald-700">Validé</span></li>
                                <li class="flex items-center justify-between py-3"><span class="font-medium">Expériences professionnelles</span><span class="font-semibold text-emerald-700">Validé</span></li>
                                <li class="flex items-center justify-between py-3"><span class="font-medium">Compétences linguistiques</span><span class="font-semibold text-amber-700">En revue</span></li>
                                <li class="flex items-center justify-between py-3"><span class="font-medium">Projet de mobilité</span><span class="font-semibold text-black/50">À compléter</span></li>
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <!-- Parcours en 3 étapes -->
        <section id="parcours" class="py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="font-display max-w-2xl text-3xl font-extrabold tracking-tight sm:text-4xl">De l’inscription à la validation, en trois étapes</h2>

                <ol class="mt-12 grid gap-10 md:grid-cols-3">
                    <li class="border-t-4 border-black pt-6">
                        <span class="font-display text-5xl font-black text-[var(--mdc-red)]">1</span>
                        <h3 class="font-display mt-4 text-xl font-extrabold">Inscrivez-vous et recevez votre matricule</h3>
                        <p class="mt-3 leading-relaxed text-black/70">Créez votre compte, donnez votre consentement et obtenez votre identifiant personnel <span class="font-mono font-semibold text-black">MDC-2026-XXXXXX</span>.</p>
                    </li>
                    <li class="border-t-4 border-black pt-6">
                        <span class="font-display text-5xl font-black text-[var(--mdc-red)]">2</span>
                        <h3 class="font-display mt-4 text-xl font-extrabold">Remplissez vos rubriques</h3>
                        <p class="mt-3 leading-relaxed text-black/70">Études, expériences, niveaux de langue et projet de mobilité : avancez à votre rythme, vous pouvez reprendre plus tard.</p>
                    </li>
                    <li class="border-t-4 border-black pt-6">
                        <span class="font-display text-5xl font-black text-[var(--mdc-red)]">3</span>
                        <h3 class="font-display mt-4 text-xl font-extrabold">Faites valider votre dossier</h3>
                        <p class="mt-3 leading-relaxed text-black/70">Nos conseillers vérifient chaque rubrique, ajoutent leurs recommandations et vous indiquent la suite.</p>
                    </li>
                </ol>
            </div>
        </section>

        <!-- Rubriques du dossier -->
        <section id="rubriques" class="bg-neutral-100 py-20">
            <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
                <div class="lg:col-span-4">
                    <h2 class="font-display text-3xl font-extrabold tracking-tight sm:text-4xl">Quatre rubriques dans votre dossier</h2>
                    <p class="mt-4 max-w-sm leading-relaxed text-black/70">Chaque rubrique est examinée séparément, pour que vous sachiez exactement ce qui est validé et ce qu’il reste à faire.</p>
                </div>

                <dl class="lg:col-span-8">
                    <div class="grid gap-2 border-t-2 border-black py-6 sm:grid-cols-3 sm:gap-8">
                        <dt class="font-display text-lg font-extrabold">Formation et diplômes</dt>
                        <dd class="leading-relaxed text-black/70 sm:col-span-2">Établissements, années d’obtention, spécialités et attestations.</dd>
                    </div>
                    <div class="grid gap-2 border-t border-black/20 py-6 sm:grid-cols-3 sm:gap-8">
                        <dt class="font-display text-lg font-extrabold">Expérience professionnelle</dt>
                        <dd class="leading-relaxed text-black/70 sm:col-span-2">Postes occupés, employeurs, durées et responsabilités principales.</dd>
                    </div>
                    <div class="grid gap-2 border-t border-black/20 py-6 sm:grid-cols-3 sm:gap-8">
                        <dt class="font-display text-lg font-extrabold">Langues et certifications</dt>
                        <dd class="leading-relaxed text-black/70 sm:col-span-2">Français, anglais et résultats officiels (TEF, TCF, IELTS, etc.).</dd>
                    </div>
                    <div class="grid gap-2 border-y border-black/20 py-6 sm:grid-cols-3 sm:gap-8">
                        <dt class="font-display text-lg font-extrabold">Projet et objectifs</dt>
                        <dd class="leading-relaxed text-black/70 sm:col-span-2">Destination visée, programme d’études, emploi ou installation.</dd>
                    </div>
                </dl>
            </div>
        </section>

        <!-- Données personnelles -->
        <section id="donnees" class="bg-[var(--mdc-red)] py-16 text-white sm:py-20">
            <div class="mx-auto flex max-w-7xl flex-col justify-between gap-8 px-4 sm:px-6 lg:flex-row lg:items-center lg:px-8">
                <div class="max-w-2xl">
                    <h2 class="font-display text-2xl font-extrabold tracking-tight sm:text-3xl">Vos données personnelles sont collectées avec votre accord</h2>
                    <p class="mt-4 leading-relaxed text-white/90">
                        Vos informations d’identité et vos pièces justificatives servent uniquement à l’étude et au suivi de votre dossier par MD Consulting Group. La collecte est encadrée par la loi n° 2024/017 relative à la protection des données à caractère personnel, et votre consentement est enregistré avec sa date.
                    </p>
                </div>
                <div class="shrink-0">
                    @auth
                        <a href="{{ $dossierUrl }}" class="inline-block rounded bg-black px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white hover:text-black">Accéder à mon dossier</a>
                    @else
                        <a href="{{ $registerUrl }}" class="inline-block rounded bg-black px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white hover:text-black">Créer mon dossier</a>
                    @endauth
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-black py-10 text-sm text-white/60">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 text-center sm:flex-row sm:px-6 sm:text-left lg:px-8">
            <p class="font-semibold text-white">© {{ date('Y') }} MD Consulting Group, MD CONNECT. Tous droits réservés.</p>
            <p>Douala, Cameroun. Collecte de données encadrée par la loi n° 2024/017.</p>
        </div>
    </footer>

</body>
</html>
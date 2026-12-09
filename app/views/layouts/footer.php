<footer class="mt-32 w-full border-t border-border-strong/60 py-8">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-[11px] font-mono tracking-widest text-muted-foreground uppercase">

        <div>
            © 2026 YANN LE FLOHIC — CHÂTEAUROUX, FR
        </div>

        <div class="flex items-center gap-4">
            <span>DÉVELOPPÉ & DESIGNÉ MAISON</span>
            <span class="text-border-strong">|</span>
            <div class="flex items-center gap-4">
                <a href="/mentions-legales" class="hover:text-foreground transition-colors duration-200">
                    Mentions Légales
                </a>
                <button type="button" id="open-cookie-settings"
                        class="uppercase tracking-widest cursor-pointer hover:text-foreground transition-colors duration-200"
                        aria-haspopup="dialog" aria-controls="cookie-settings">
                    Gérer mes cookies
                </button>
                <a href="/admin/login" class="hover:text-accent transition-colors duration-200">
                    ADMIN
                </a>
            </div>
        </div>

    </div>
    <!-- Badge Status / EXIF discret en bas à gauche -->
    <div class="fixed bottom-15 left-4 z-40 hidden lg:block pointer-events-none">
        <div class="bg-zinc-900/90 backdrop-blur-md border border-zinc-800 px-3 py-1.5 rounded-full font-mono text-[11px] shadow-lg">
            <!-- Statut Dev -->
            <div class="flex items-center gap-2 text-zinc-400 [html[data-mode='photo']_&]:hidden">
                <span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span>
                <span>status: 200 OK</span>
                <span class="text-zinc-600">|</span>
                <span class="text-zinc-500">branch: main</span>
            </div>

            <!-- Statut EXIF Photo -->
            <div class="hidden [html[data-mode='photo']_&]:flex items-center gap-2 text-amber-400">
                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                <span>1/1000s</span>
                <span class="text-amber-400/40">•</span>
                <span>f/1.8</span>
                <span class="text-amber-400/40">•</span>
                <span>ISO 100</span>
            </div>
        </div>
    </div>
</footer>

<!-- Panneau « Gérer mes cookies » (accessible depuis chaque page via le footer) -->
<dialog id="cookie-settings" aria-labelledby="cookie-settings-title"
        class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-xl border border-border-strong bg-background-2 p-6 font-mono text-xs text-muted-foreground backdrop:bg-black/60">
    <div class="flex flex-col gap-4">
        <h2 id="cookie-settings-title" class="text-sm uppercase tracking-widest text-foreground">Gérer mes cookies</h2>
        <p class="leading-relaxed">
            Ce site n'utilise aucun cookie publicitaire, de mesure d'audience ni aucun traceur tiers.
            Aucun consentement n'est donc collecté et aucune donnée n'est déposée sur votre appareil à des fins de suivi.
        </p>
        <ul class="flex flex-col divide-y divide-border-strong border-y">
            <li class="flex items-center justify-between gap-4 py-3">
                <span>Strictement nécessaires (fonctionnement du site)</span>
                <span class="text-foreground">Toujours actifs</span>
            </li>
            <li class="flex items-center justify-between gap-4 py-3">
                <span>Mesure d'audience / publicité / réseaux sociaux</span>
                <span class="text-foreground">Aucun</span>
            </li>
        </ul>
        <p class="leading-relaxed">
            Le bouton ci-dessous efface toutes les préférences et cookies non essentiels éventuellement
            enregistrés par ce site dans votre navigateur.
        </p>
        <p id="cookie-settings-status" class="text-accent" role="status" aria-live="polite"></p>
        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
            <a href="/mentions-legales#donnees-personnelles" class="underline hover:text-foreground transition-colors">
                Politique de confidentialité
            </a>
            <div class="flex gap-2">
                <button type="button" id="cookie-settings-reset"
                        class="rounded-full border border-border-strong px-4 py-2 uppercase cursor-pointer hover:border-accent hover:text-foreground transition-colors">
                    Tout refuser / effacer
                </button>
                <button type="button" id="cookie-settings-close"
                        class="rounded-full bg-accent px-4 py-2 uppercase text-accent-contrast cursor-pointer">
                    Fermer
                </button>
            </div>
        </div>
    </div>
</dialog>

<script>
    (function () {
        var dialog = document.getElementById('cookie-settings');
        var openBtn = document.getElementById('open-cookie-settings');
        if (!dialog || !openBtn) return;
        var status = document.getElementById('cookie-settings-status');

        openBtn.addEventListener('click', function () {
            status.textContent = '';
            dialog.showModal();
        });
        document.getElementById('cookie-settings-close').addEventListener('click', function () {
            dialog.close();
        });
        dialog.addEventListener('click', function (e) {
            if (e.target === dialog) dialog.close();
        });

        // Retrait du consentement : supprime tout cookie non essentiel et le stockage local du site.
        document.getElementById('cookie-settings-reset').addEventListener('click', function () {
            var essentials = ['PHPSESSID'];
            document.cookie.split(';').forEach(function (c) {
                var name = c.split('=')[0].trim();
                if (!name || essentials.indexOf(name) !== -1) return;
                document.cookie = name + '=; Max-Age=0; path=/';
                document.cookie = name + '=; Max-Age=0; path=/; domain=' + location.hostname;
            });
            try { localStorage.clear(); } catch (e) {}
            try { sessionStorage.clear(); } catch (e) {}
            status.textContent = 'Vos préférences ont été effacées. Aucun traceur n\'est actif sur ce site.';
        });
    })();
</script>

<!-- Curseur personnalisé (masqué sur mobile via hidden md:block) -->
<div id="custom-cursor"
     class="pointer-events-none fixed top-0 left-0 z-50 -translate-x-1/2 -translate-y-1/2 transition-opacity duration-300 opacity-0 hidden md:block">

    <!-- Design Mode DEV : Curseurs Terminal (|) -->
    <div class="mode-dev-cursor flex items-center gap-1 font-mono text-accent text-xs font-bold tracking-widest select-none">
        <span>&lt;</span><span class="w-1 h-1 bg-accent rounded-full"></span><span>&gt;</span>
    </div>

    <!-- Design Mode PHOTO : Collimateur d'autofocus -->
    <div class="mode-photo-cursor relative w-7 h-5 border border-amber-400/70 flex items-center justify-center select-none">
        <div class="w-1 h-1 bg-amber-400 rounded-full"></div>
    </div>

</div>

<script src="/js/main.js"></script>
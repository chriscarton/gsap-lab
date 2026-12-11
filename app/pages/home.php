<main class="mx-auto max-w-6xl p-10">

    <div class="mb-12">
        <span class="text-sm font-medium text-violet-400">
            WELCOME TO YOUR PLAYGROUND
        </span>

        <h1 class="mt-4 text-4xl font-bold tracking-tight">
            Explore GSAP.
            <span class="text-violet-400">Experiment.</span>
        </h1>

        <p class="mt-4 max-w-2xl leading-7 text-zinc-400">
            Un laboratoire interactif pour découvrir, comprendre et expérimenter
            les possibilités offertes par GSAP.
        </p>
    </div>

    <section class="mb-12 rounded-xl border border-white/10 bg-zinc-900 p-6">
        <h2 class="text-xl font-semibold">Ajouter une démonstration</h2>
        <p class="mt-3 max-w-3xl leading-7 text-zinc-400">
            Chaque démo est un petit paquet autonome. Créez un dossier dans
            <code class="rounded bg-zinc-950 px-1.5 py-0.5 text-violet-300">app/demos</code>,
            puis ajoutez-y les trois fichiers ci-dessous :
        </p>

        <pre class="mt-4 overflow-x-auto rounded-lg bg-zinc-950 p-4 text-sm leading-6 text-violet-300"><code>app/demos/
└── basics/
    └── mon-exemple/
        ├── index.html
        ├── style.css
        └── script.js</code></pre>

        <ol class="mt-5 list-inside list-decimal space-y-2 text-sm leading-6 text-zinc-300">
            <li>Placez le HTML de la démonstration dans <code class="text-violet-300">index.html</code>.</li>
            <li>
                Écrivez ses styles dans <code class="text-violet-300">style.css</code> et utilisez cette structure pour les limiter à votre démo :
                <pre class="mt-3 overflow-x-auto rounded-lg bg-zinc-950 p-4 text-sm leading-6 text-violet-300"><code>[data-example="basics/mon-exemple"] .ma-cible {
    /* styles de la cible */
}</code></pre>
                Remplacez <code class="text-violet-300">.ma-cible</code> par la classe de votre élément. L'attribut <code class="text-violet-300">data-example</code> est ajouté automatiquement par la page.
            </li>
            <li>Dans <code class="text-violet-300">script.js</code>, exportez une fonction <code class="text-violet-300">init(container)</code>. Elle reçoit le conteneur de la démo ; importez GSAP avec <code class="text-violet-300">import { gsap } from "gsap";</code>.</li>
        </ol>

        <pre class="mt-4 overflow-x-auto rounded-lg bg-zinc-950 p-4 text-sm leading-6 text-violet-300"><code>import { gsap } from "gsap";

export function init(container) {
    const cible = container.querySelector(".ma-cible");
    if (!cible) return;

    gsap.to(cible, { x: 100, duration: 1 });
}</code></pre>

        <p class="mt-4 text-sm leading-6 text-zinc-400">
            Utilisez un dossier de catégorie et un dossier de démo (par exemple
            <code class="text-violet-300">basics/mon-exemple</code>). La page
            <code class="text-violet-300">/basics/mon-exemple</code>, les onglets de code,
            la carte d'accueil et le lien du menu sont générés automatiquement : aucune route
            ni inscription manuelle n'est nécessaire.
        </p>
    </section>

    <h2 class="mb-5 text-lg font-semibold">Fondamentaux</h2>

    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        <?php foreach (demoPackages(__DIR__ . '/../demos') as $homeDemoName): ?>
            <?php
            [$category, $name] = explode('/', $homeDemoName, 2);
            $demoPath = '/' . $homeDemoName;
            $displayName = demoDisplayName($homeDemoName);
            ?>
            <a href="<?= htmlspecialchars($demoPath, ENT_QUOTES, 'UTF-8') ?>"
               class="group rounded-xl border border-white/10 bg-zinc-900 p-6 transition hover:border-violet-500/50">

                <span class="text-xs font-medium uppercase tracking-wider text-violet-400">
                    <?= htmlspecialchars(ucwords(str_replace('-', ' ', $category)), ENT_QUOTES, 'UTF-8') ?>
                </span>

                <h3 class="mt-3 text-xl font-semibold group-hover:text-violet-400">
                    <?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?>
                </h3>

                <p class="mt-3 text-sm leading-6 text-zinc-400">
                    Ouvrir cette démonstration GSAP.
                </p>

                <span class="mt-6 inline-flex items-center gap-2 text-sm text-violet-400">
                    Explorer
                    <span>→</span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>

</main>
<aside class="fixed inset-y-0 left-0 w-64 border-r border-white/10 bg-zinc-950 p-6">

    <a href="/" class="mb-10 flex items-center gap-3">
        <div class="flex size-10 items-center justify-center rounded-xl bg-violet-600 font-bold">
            G
        </div>

        <div>
            <div class="font-bold tracking-wide">GSAP LAB</div>
            <div class="text-xs text-zinc-500">Animation playground</div>
        </div>
    </a>

    <nav class="space-y-7">

        <div>
            <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-zinc-500">
                Général
            </p>

            <a href="/"
               class="block rounded-lg px-3 py-2 text-sm <?= $activePage === '/' ? 'bg-violet-500/10 text-violet-400' : 'text-zinc-400 hover:bg-white/5 hover:text-white' ?>">
                Accueil
            </a>
        </div>

        <?php
        $demoGroups = [];
        foreach (demoPackages(__DIR__ . '/../demos') as $sidebarDemoName) {
            [$category] = explode('/', $sidebarDemoName, 2);
            $demoGroups[$category][] = $sidebarDemoName;
        }
        ?>
        <?php foreach ($demoGroups as $category => $sidebarDemos): ?>
            <div>
                <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-zinc-500">
                    <?= htmlspecialchars(ucwords(str_replace('-', ' ', $category)), ENT_QUOTES, 'UTF-8') ?>
                </p>

                <?php foreach ($sidebarDemos as $sidebarDemoName): ?>
                    <?php $demoPath = '/' . $sidebarDemoName; ?>
                    <a href="<?= htmlspecialchars($demoPath, ENT_QUOTES, 'UTF-8') ?>"
                       class="block rounded-lg px-3 py-2 text-sm <?= $activePage === $demoPath ? 'bg-violet-500/10 text-violet-400' : 'text-zinc-400 hover:bg-white/5 hover:text-white' ?>">
                        <?= htmlspecialchars(demoDisplayName($sidebarDemoName), ENT_QUOTES, 'UTF-8') ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

    </nav>

    <div class="absolute bottom-6 left-6 text-xs text-zinc-600">
        GSAP Lab · Version 0.1
    </div>

</aside>

<div class="ml-64 min-h-screen">
    <header class="flex h-16 items-center justify-between border-b border-white/10 px-8">
        <span class="text-sm text-zinc-400">
            Laboratory / <?= htmlspecialchars($title) ?>
        </span>

        <span class="text-xs text-zinc-500">Development environment</span>
    </header>
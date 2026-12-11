<?php

if (!isset($demoName) || !preg_match('/^[a-z0-9_-]+(?:\/[a-z0-9_-]+)$/', $demoName)) {
    http_response_code(404);
    echo '<main class="p-10"><h1 class="text-3xl font-bold">404 - Démonstration introuvable</h1></main>';
    return;
}

$demoRoot = __DIR__ . '/../demos/' . $demoName;
$demoFiles = [
    'html' => $demoRoot . '/index.html',
    'css' => $demoRoot . '/style.css',
    'js' => $demoRoot . '/script.js',
];

foreach ($demoFiles as $demoFile) {
    if (!is_file($demoFile)) {
        http_response_code(404);
        echo '<main class="p-10"><h1 class="text-3xl font-bold">404 - Démonstration introuvable</h1></main>';
        return;
    }
}

require_once __DIR__ . '/../includes/demo-discovery.php';

$demoTitle = demoDisplayName($demoName);
?>

<main class="mx-auto max-w-6xl p-10">
    <div class="mb-10">
        <div class="mb-3 text-sm text-violet-400">
            FUNDAMENTALS / TWEEN
        </div>

        <h1 class="text-4xl font-bold"><?= htmlspecialchars($demoTitle, ENT_QUOTES, 'UTF-8') ?></h1>
    </div>

    <div data-example="<?= htmlspecialchars($demoName, ENT_QUOTES, 'UTF-8') ?>" class="space-y-8">
        <section class="rounded-xl border border-white/10 bg-zinc-900 p-6">
            <div class="mb-6 flex items-center justify-between">
                <h2 class="font-semibold">Live preview</h2>
                <span class="text-xs text-zinc-500">Interactive demo</span>
            </div>

            <div class="demo-to-stage rounded-lg bg-zinc-950 p-8">
                <?php require $demoFiles['html']; ?>
            </div>

            <div class="mt-6 flex gap-3">
                <button type="button" data-play
                        class="rounded-lg bg-violet-600 px-5 py-2.5 text-sm font-medium transition hover:bg-violet-500">
                    Play animation
                </button>

                <button type="button" data-reset
                        class="rounded-lg border border-white/10 px-5 py-2.5 text-sm font-medium transition hover:bg-white/5">
                    Reset
                </button>
            </div>
        </section>

        <section class="rounded-xl border border-white/10 bg-zinc-900 p-6">
            <h2 class="mb-4 text-xl font-semibold">
                Comprendre <?= htmlspecialchars($demoTitle, ENT_QUOTES, 'UTF-8') ?>
            </h2>

            <?php
            $tabGroupId = 'demo-' . str_replace('/', '-', $demoName) . '-code';
            $codeTabs = [
                ['id' => 'html', 'label' => 'HTML', 'path' => $demoFiles['html']],
                ['id' => 'css', 'label' => 'CSS', 'path' => $demoFiles['css']],
                ['id' => 'js', 'label' => 'JavaScript', 'path' => $demoFiles['js']],
            ];
            require __DIR__ . '/../includes/code-tabs.php';
            ?>
        </section>
    </div>
</main>

<?php

if (!isset($codeTabs) || !is_array($codeTabs)) {
    return;
}

$tabGroupId = $tabGroupId ?? 'code-tabs';
?>

<div class="code-tabs rounded-xl border border-white/10 bg-zinc-950" data-code-tabs="<?= htmlspecialchars($tabGroupId, ENT_QUOTES, 'UTF-8') ?>">
    <div class="flex items-center justify-between border-b border-white/10 px-3" role="tablist" aria-label="Code source">
        <div class="flex">
            <?php foreach ($codeTabs as $index => $tab): ?>
                <?php
                $tabId = $tabGroupId . '-' . $tab['id'];
                $selected = $index === 0;
                ?>
                <button
                    type="button"
                    role="tab"
                    id="<?= htmlspecialchars($tabId, ENT_QUOTES, 'UTF-8') ?>-tab"
                    aria-controls="<?= htmlspecialchars($tabId, ENT_QUOTES, 'UTF-8') ?>"
                    aria-selected="<?= $selected ? 'true' : 'false' ?>"
                    tabindex="<?= $selected ? '0' : '-1' ?>"
                    data-code-tab="<?= htmlspecialchars($tab['id'], ENT_QUOTES, 'UTF-8') ?>"
                    class="code-tab border-b-2 px-4 py-3 text-sm font-medium <?= $selected ? 'border-violet-500 text-violet-300' : 'border-transparent text-zinc-500' ?>">
                    <?= htmlspecialchars($tab['label'], ENT_QUOTES, 'UTF-8') ?>
                </button>
            <?php endforeach; ?>
        </div>

        <button type="button" data-copy-code class="rounded-lg px-3 py-2 text-xs text-zinc-400 transition hover:bg-white/5 hover:text-white">
            Copier
        </button>
    </div>

    <?php foreach ($codeTabs as $index => $tab): ?>
        <?php
        $tabId = $tabGroupId . '-' . $tab['id'];
        $source = file_get_contents($tab['path']);
        ?>
        <div
            role="tabpanel"
            id="<?= htmlspecialchars($tabId, ENT_QUOTES, 'UTF-8') ?>"
            aria-labelledby="<?= htmlspecialchars($tabId, ENT_QUOTES, 'UTF-8') ?>-tab"
            data-code-panel="<?= htmlspecialchars($tab['id'], ENT_QUOTES, 'UTF-8') ?>"
            <?= $index === 0 ? '' : 'hidden' ?>>
            <pre class="max-h-[32rem] overflow-auto p-5 text-sm leading-7 text-violet-300"><code><?= htmlspecialchars($source, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></code></pre>
        </div>
    <?php endforeach; ?>
</div>

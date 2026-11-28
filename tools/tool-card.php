<?php
    $cardId = 'tool-' . preg_replace('/[^a-z0-9]+/i', '-', strtolower($tool['name']));
    $renderReleaseNotes = function ($notes, $themeBg) {
        $noteLines = preg_split('/\r\n|\r|\n/', trim((string) $notes));
        $noteItems = [];
        $noteParagraphs = [];
        foreach ($noteLines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }
            if (preg_match('/^#{1,6}\s+(.+)$/', $trimmed)) {
                continue;
            }
            if (preg_match('/^[-*+]\s+\*\*(.+?)\*\*:?\s*(.*)$/', $trimmed, $m)) {
                $noteItems[] = ['label' => $m[1], 'text' => $m[2]];
                continue;
            }
            if (preg_match('/^[-*+]\s+(.*)$/', $trimmed, $m)) {
                $noteItems[] = ['label' => '', 'text' => $m[1]];
                continue;
            }
            $noteParagraphs[] = $trimmed;
        }
        ob_start();
        if (!empty($noteItems)) {
            echo '<ul class="space-y-2.5">';
            foreach ($noteItems as $item) {
                echo '<li class="flex items-start gap-2.5 text-sm">';
                echo '<span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-[#389DED] shrink-0"></span>';
                echo '<div class="min-w-0">';
                if (!empty($item['label'])) {
                    echo '<span class="font-semibold text-[#F1F5F9]">' . htmlspecialchars($item['label']) . ':</span> ';
                    echo '<span class="text-[#94A3B8]">' . htmlspecialchars($item['text']) . '</span>';
                } else {
                    echo '<span class="text-[#94A3B8]">' . htmlspecialchars($item['text']) . '</span>';
                }
                echo '</div></li>';
            }
            echo '</ul>';
        }
        if (!empty($noteParagraphs)) {
            echo '<div class="' . (!empty($noteItems) ? 'mt-3 pt-3 border-t border-[#1E293B] ' : '') . 'space-y-1">';
            foreach ($noteParagraphs as $paragraph) {
                echo '<p class="text-sm leading-relaxed text-[#94A3B8]">' . htmlspecialchars($paragraph) . '</p>';
            }
            echo '</div>';
        }
        if (empty($noteItems) && empty($noteParagraphs)) {
            echo '<p class="text-sm leading-relaxed text-[#94A3B8]">No release notes available.</p>';
        }
        return ob_get_clean();
    };
    $versionNotes = [];
    foreach ($tool['versions'] as $version => $details) {
        $notes = is_array($details) ? ($details['notes'] ?? '') : '';
        $versionNotes[$version] = $renderReleaseNotes($notes, $tool['theme']['bg']);
    }
?>
<div id="<?= htmlspecialchars($cardId) ?>" class="reveal bg-[#0F172A] border border-[#1E293B] rounded-xl p-6 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-6 items-start lg:items-stretch">
    <!-- Left: Tool Info, Actions, Release History -->
    <div class="lg:col-span-5 space-y-4">
        <div class="flex items-start justify-between">
            <div class="flex items-center gap-3">
                <div class="w-16 h-16 rounded-xl bg-slate-900 border border-slate-800 shadow-md flex items-center justify-center shrink-0 p-0 overflow-hidden">
                    <?= $tool['icon'] ?>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-bold text-[#F1F5F9]"><?= $tool['name'] ?></h2>
                        <span class="<?= $tool['theme']['light_bg'] ?> <?= $tool['theme']['text'] ?> text-xs font-semibold px-2 py-0.5 rounded-full border <?= $tool['theme']['border'] ?>"><?= $tool['latest_version'] ?></span>
                    </div>
                    <span class="inline-block bg-[#1E293B] text-[#94A3B8] text-xs px-2 py-0.5 rounded mt-1 font-medium"><?= $tool['category'] ?></span>
                </div>
            </div>
        </div>

        <?php if(!empty($tool['description'])): ?>
            <p class="text-[#94A3B8] text-sm leading-relaxed"><?= htmlspecialchars($tool['description']) ?></p>
        <?php endif; ?>

        <div class="flex items-center gap-4 text-xs text-[#94A3B8]">
            <span class="flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg> Updated: <?= $tool['date'] ?></span>
        </div>

        <div class="flex flex-col gap-2.5">
            <a href="<?= htmlspecialchars($tool['download_url']) ?>" download data-download-btn class="w-full <?= $tool['theme']['bg'] ?> hover:opacity-90 text-white font-medium px-4 py-2.5 rounded-lg flex items-center justify-center gap-2 text-sm transition-opacity shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg> <span data-download-label>Download <?= htmlspecialchars($tool['latest_version']) ?></span>
            </a>
            <a href="<?= $tool['repo_url'] ?>" target="_blank" class="w-full bg-[#0F1A30] hover:bg-[#1E293B] border border-[#1E293B] text-[#F1F5F9] font-medium px-4 py-2 rounded-lg flex items-center justify-center gap-2 text-sm transition-colors">
                <svg class="w-4 h-4 text-[#94A3B8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg> View Repository
            </a>
        </div>

        <div class="border-t border-[#1E293B] pt-4">
            <div class="text-xs font-semibold text-[#94A3B8] uppercase tracking-wider mb-3">Release History</div>
            <div class="relative pl-6 space-y-3 text-sm before:absolute before:left-1 before:top-2 before:bottom-2 before:w-0.5 before:bg-[#1E293B]">
                   <?php 
                $is_first = true;
                foreach($tool['versions'] as $version => $details): 
                    $link = is_array($details) ? ($details['url'] ?? '#') : $details;
                    $versionDownload = is_array($details) ? ($details['download_url'] ?? '') : '';
                    if ($versionDownload === '') {
                        $versionDownload = $tool['download_url'];
                    }
                ?>
                <div class="relative flex items-center justify-between <?= !$is_first ? 'text-[#94A3B8]' : '' ?>" data-release-row="<?= htmlspecialchars($version) ?>">
                    <span data-release-dot="<?= htmlspecialchars($version) ?>" class="absolute -left-6 top-1.5 w-2.5 h-2.5 rounded-full <?= $is_first ? 'bg-[#389DED]' : 'bg-[#1E293B]' ?> ring-4 ring-[#0F172A] transition-colors duration-200"></span>
                    <div class="flex items-center gap-2">
                        <button type="button"
                            data-release-btn
                            data-release-card="<?= htmlspecialchars($cardId) ?>"
                            data-release-version="<?= htmlspecialchars($version) ?>"
                            data-release-download="<?= htmlspecialchars($versionDownload) ?>"
                            class="<?= $is_first ? 'font-bold text-[#F1F5F9]' : 'font-medium text-[#94A3B8]' ?> hover:text-[#389DED] transition-colors cursor-pointer text-left">
                            <?= htmlspecialchars($version) ?>
                        </button>
                        <?php if($is_first): ?>
                            <span class="bg-[#389DED]/15 text-[#389DED] text-[10px] font-bold px-1.5 py-0.2 rounded">Latest</span>
                        <?php endif; ?>
                    </div>
                    <a href="<?= $link ?>" target="_blank" class="text-xs <?= $tool['theme']['text'] ?> hover:underline">View details &#x25BE;</a>
                </div>
                <?php 
                $is_first = false;
                endforeach; 
                ?>
            </div>
        </div>
    </div>

    <!-- Right: Release Notes -->
    <div class="lg:col-span-7 lg:relative lg:min-h-0">
        <?php if(!empty($tool['latest_notes'])): ?>
            <div class="bg-[#0F172A] border border-[#1E293B] rounded-xl p-4 sm:p-5 shadow-sm flex flex-col lg:absolute lg:inset-0">
                <div class="flex items-center gap-2 mb-4">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-[#389DED]/15 text-[#389DED] shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-[#F1F5F9] leading-tight">Release Notes</p>
                        <p class="text-[11px] text-[#94A3B8]">Click a version in Release History to highlight its notes</p>
                    </div>
                </div>

                <div data-notes-container class="space-y-3 max-h-[26rem] lg:max-h-none lg:flex-1 min-h-0 overflow-y-auto pr-1 scroll-smooth">
                    <?php $isFirstNote = true; foreach ($versionNotes as $version => $notesHtml): ?>
                        <div data-version-notes="<?= htmlspecialchars($version) ?>" class="release-note-block <?= $isFirstNote ? 'release-note-active' : '' ?>">
                            <div class="flex items-center gap-2 mb-2.5">
                                <span class="text-sm font-semibold text-[#F1F5F9]"><?= htmlspecialchars($version) ?></span>
                                <?php if ($isFirstNote): ?>
                                    <span class="bg-[#389DED]/15 text-[#389DED] text-[10px] font-bold px-1.5 py-0.2 rounded">Latest</span>
                                <?php endif; ?>
                            </div>
                            <?= $notesHtml ?>
                        </div>
                    <?php $isFirstNote = false; endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<script>
(() => {
    if (window.__releaseNotesSwitchInit) return;
    window.__releaseNotesSwitchInit = true;
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-release-btn]');
        if (!btn) return;
        const cardId = btn.getAttribute('data-release-card');
        const version = btn.getAttribute('data-release-version');
        const card = document.getElementById(cardId);
        if (!card || !version) return;

        card.querySelectorAll('[data-version-notes]').forEach((el) => {
            const active = el.getAttribute('data-version-notes') === version;
            el.classList.toggle('release-note-active', active);
            if (active) {
                el.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
            }
        });

        card.querySelectorAll('[data-release-btn]').forEach((el) => {
            const active = el.getAttribute('data-release-version') === version;
            el.classList.toggle('font-bold', active);
            el.classList.toggle('text-[#F1F5F9]', active);
            el.classList.toggle('font-medium', !active);
            el.classList.toggle('text-[#94A3B8]', !active);
        });

        card.querySelectorAll('[data-release-dot]').forEach((el) => {
            const active = el.getAttribute('data-release-dot') === version;
            el.classList.toggle('bg-[#389DED]', active);
            el.classList.toggle('bg-[#1E293B]', !active);
        });

        const downloadBtn = card.querySelector('[data-download-btn]');
        const downloadLabel = card.querySelector('[data-download-label]');
        const downloadUrl = btn.getAttribute('data-release-download');
        if (downloadBtn && downloadUrl) downloadBtn.setAttribute('href', downloadUrl);
        if (downloadLabel) downloadLabel.textContent = 'Download ' + version;
    });
})();
</script>
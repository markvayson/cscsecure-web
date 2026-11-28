<div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
    <!-- Left Info: Title, Description & Latest Tag Notes -->
    <div class="lg:col-span-5 space-y-3">
        <div class="flex items-start justify-between">
            <div class="flex items-center gap-3">
         <div class="w-16 h-16 rounded-xl bg-slate-900 border border-slate-800 shadow-md flex items-center justify-center shrink-0 p-0 overflow-hidden">
    <?= $tool['icon'] ?>
</div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-bold text-slate-900"><?= $tool['name'] ?></h2>
                        <span class="<?= $tool['theme']['light_bg'] ?> <?= $tool['theme']['text'] ?> text-xs font-semibold px-2 py-0.5 rounded-full border <?= $tool['theme']['border'] ?>"><?= $tool['latest_version'] ?></span>
                    </div>
                    <span class="inline-block bg-slate-100 text-slate-600 text-xs px-2 py-0.5 rounded mt-1 font-medium"><?= $tool['category'] ?></span>
                </div>
            </div>
        </div>

        <!-- Main Repository Description -->
        <?php if(!empty($tool['description'])): ?>
            <p class="text-slate-600 text-sm leading-relaxed"><?= htmlspecialchars($tool['description']) ?></p>
        <?php endif; ?>

        <!-- Latest Release Notes Callout Box -->
        <?php if(!empty($tool['latest_notes'])): ?>
            <?php
                $noteLines = preg_split('/\r\n|\r|\n/', trim($tool['latest_notes']));
                $noteItems = [];
                $noteParagraphs = [];
                foreach ($noteLines as $line) {
                    $trimmed = trim($line);
                    if ($trimmed === '') {
                        continue;
                    }
                    if (preg_match('/^#{1,6}\s+(.+)$/', $trimmed)) {
                        // Skip markdown headings; the card already shows the version heading.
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
            ?>
            <div class="bg-gradient-to-br from-slate-50 to-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <div class="flex items-center gap-2 mb-3">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900 leading-tight">What's new in <?= htmlspecialchars($tool['latest_version']) ?></p>
                        <p class="text-[11px] text-slate-500">Latest release highlights</p>
                    </div>
                </div>

                <?php if (!empty($noteItems)): ?>
                    <ul class="space-y-2.5">
                        <?php foreach ($noteItems as $item): ?>
                            <li class="flex items-start gap-2.5 text-sm">
                                <span class="mt-1.5 w-1.5 h-1.5 rounded-full <?= htmlspecialchars($tool['theme']['bg']) ?> shrink-0"></span>
                                <div class="min-w-0">
                                    <?php if (!empty($item['label'])): ?>
                                        <span class="font-semibold text-slate-800"><?= htmlspecialchars($item['label']) ?>:</span>
                                        <span class="text-slate-600"><?= htmlspecialchars($item['text']) ?></span>
                                    <?php else: ?>
                                        <span class="text-slate-600"><?= htmlspecialchars($item['text']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($noteParagraphs)): ?>
                    <div class="<?= !empty($noteItems) ? 'mt-3 pt-3 border-t border-slate-100' : '' ?> space-y-1">
                        <?php foreach ($noteParagraphs as $paragraph): ?>
                            <p class="text-sm leading-relaxed text-slate-600"><?= htmlspecialchars($paragraph) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="flex items-center gap-4 text-xs text-slate-400 pt-1">
            <span class="flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg> Updated: <?= $tool['date'] ?></span>
        </div>
    </div>

    <!-- Middle: Release Timeline -->
    <div class="lg:col-span-4 border-t lg:border-t-0 lg:border-l border-slate-100 pt-4 lg:pt-0 lg:pl-8">
        <div class="text-xs font-semibold text-slate-900 uppercase tracking-wider mb-3">Release History</div>
        <div class="relative pl-6 space-y-3 text-sm before:absolute before:left-1 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
               <?php 
            $is_first = true;
            foreach($tool['versions'] as $version => $details): 
                $link = is_array($details) ? ($details['url'] ?? '#') : $details;
            ?>
            <div class="relative flex items-center justify-between <?= !$is_first ? 'text-slate-500' : '' ?>">
                <span class="absolute -left-6 top-1.5 w-2.5 h-2.5 rounded-full <?= $is_first ? $tool['theme']['bg'] : 'bg-slate-300' ?> ring-4 ring-white"></span>
                <div class="flex items-center gap-2">
                    <span class="<?= $is_first ? 'font-bold text-slate-800' : 'font-medium text-slate-700' ?>"><?= $version ?></span>
                    <?php if($is_first): ?>
                        <span class="bg-emerald-100 text-emerald-700 text-[10px] font-bold px-1.5 py-0.2 rounded">Latest</span>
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

    <!-- Right Actions -->
    <div class="lg:col-span-3 flex flex-col gap-2.5 justify-center">
        <a href="<?= $tool['download_url'] ?>" download class="w-full <?= $tool['theme']['bg'] ?> hover:opacity-90 text-white font-medium px-4 py-2.5 rounded-lg flex items-center justify-center gap-2 text-sm transition-opacity shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg> Download Latest
        </a>
        <a href="<?= $tool['repo_url'] ?>" target="_blank" class="w-full bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 font-medium px-4 py-2 rounded-lg flex items-center justify-center gap-2 text-sm transition-colors">
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg> View Repository
        </a>
    </div>
</div>
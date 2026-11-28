<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$dataFile = __DIR__ . '/data/tools_data.json';
$localData = [];
if (file_exists($dataFile)) {
    $localData = json_decode(file_get_contents($dataFile), true) ?? [];
}

// Extract CST tool data with safe key fallbacks
$cstData = $localData['markvayson/CST'] ?? [];

$latestVersion   = $cstData['latest'] ?? 'v4.1.0';
$updatedDate     = $cstData['date'] ?? 'Aug 02, 2026';
$downloadUrl     = $cstData['download_url'] ?? 'downloads/CSCsecure-v4.1.0.exe';
$repoDescription = $cstData['description'] ?? $cstData['repo_description'] ?? 'Standalone Windows desktop security utility for IT hardening and compliance with Abu Dhabi Healthcare Information and Cyber Security standards.';
$versions        = $cstData['versions'] ?? [
    'v4.1.0' => [
        'url'   => 'https://github.com/markvayson/CST/releases/tag/v4.1.0',
        'notes' => 'Added multithreaded fast local disk search and FortiGate CLI Telnet management hardening.'
    ]
];

// Extract latest tag release notes safely
$latestNotes = '';
if (!empty($versions) && is_array($versions)) {
    $firstVersion = reset($versions);
    if (is_array($firstVersion) && !empty($firstVersion['notes'])) {
        $latestNotes = $firstVersion['notes'];
    }
}

$tools_list = [
    [
        'name'           => 'CSCsecure',
        'latest_version' => $latestVersion,
        'category'       => 'Security Compliance',
        'description'    => $repoDescription,
        'latest_notes'   => $latestNotes,
        'date'           => $updatedDate,
        'repo_url'       => 'https://github.com/markvayson/CST',
        'download_url'   => $downloadUrl,
  'icon' => '<img src="../assets/cscsecure-icon.png" class="w-full h-full object-contain" alt="CSCsecure Icon">',
   'theme'          => [
            'bg'       => 'bg-[#389DED]',
            'text'     => 'text-[#389DED]',
            'light_bg' => 'bg-[#389DED]/10',
            'border'   => 'border-[#389DED]/30',
            'shadow'   => 'shadow-[#389DED]/20'
        ],
        'versions'       => $versions
    ]
];
?>

<!-- Include Header Component -->
<?php include 'header.php'; ?>

    <main class="relative overflow-hidden">
        <div class="hero-glow top-[-10rem] left-[-8rem]"></div>
        <div class="hero-glow top-[8rem] right-[-14rem]" style="animation-delay:-4s; opacity:.25;"></div>
        <div class="absolute inset-0 hero-grid pointer-events-none"></div>

        <section class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10 lg:pt-24 lg:pb-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 max-w-4xl">
                    <p class="reveal inline-flex items-center gap-2 text-xs font-semibold tracking-[0.22em] uppercase text-[#389DED] mb-5" style="transition-delay:0ms">
                        <span class="w-8 h-px bg-[#389DED]/70"></span>
                        Comtech Systems Computer
                    </p>
                    <h1 class="reveal text-4xl sm:text-6xl lg:text-7xl font-black tracking-tight leading-[0.95] text-[#F1F5F9]" style="transition-delay:80ms">
                        Secure tools.
                        <span class="block text-[#389DED]">Built for IT control.</span>
                    </h1>
                    <p class="reveal mt-6 max-w-2xl text-base sm:text-lg text-[#94A3B8] leading-relaxed" style="transition-delay:160ms">
                        Download CSCsecure releases, track version history, and see what's new in every update - all in one clean, fast workspace.
                    </p>

                    <div class="reveal mt-8 flex flex-wrap items-center gap-4" style="transition-delay:240ms">
                        <a href="#tools-list" class="inline-flex items-center gap-2 bg-[#389DED] hover:opacity-90 text-white font-semibold px-5 py-3 rounded-xl transition-opacity shadow-sm">
                            Explore Tools
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                        <div class="bg-[#0F172A]/80 border border-[#1E293B] rounded-xl px-4 py-3 flex items-center gap-3 backdrop-blur-sm">
                            <div class="p-2 bg-[#389DED]/15 text-[#389DED] rounded-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            </div>
                            <div>
                                <div class="text-lg font-bold text-[#F1F5F9] leading-none"><?= count($tools_list) ?></div>
                                <div class="text-xs text-[#94A3B8] mt-1">Tools Available</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 reveal" style="transition-delay:320ms">
                    <div class="relative rounded-2xl border border-[#1E293B] bg-[#0F172A]/70 p-2 shadow-2xl backdrop-blur-sm">
                        <div class="absolute -inset-4 bg-[#389DED]/10 blur-2xl rounded-full pointer-events-none"></div>
                        <img src="../assets/cscsecure-app-preview.webp" alt="CSCsecure app preview" class="relative w-full h-auto rounded-xl border border-[#1E293B] object-cover">
                    </div>
                </div>
            </div>
        </section>

        <section id="tools-list" class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 space-y-6">
            <div class="reveal flex items-end justify-between gap-4 border-b border-[#1E293B] pb-4">
                <div>
                    <p class="text-xs font-semibold tracking-[0.18em] uppercase text-[#389DED]">Release Center</p>
                </div>
                <p class="text-sm text-[#94A3B8] hidden sm:block">Select a version to view its notes and download.</p>
            </div>

            <div class="space-y-6">
                <?php 
                foreach ($tools_list as $tool) {
                    include 'tool-card.php'; 
                }
                ?>
            </div>
        </section>
    </main>

<!-- Include Footer Component -->
<?php include 'footer.php'; ?>
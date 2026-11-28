<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSC Secure</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">
    <style>
        :root { --bg:#0B132B; --panel:#0F172A; --card:#0F1A30; --border:#1E293B; --text:#F1F5F9; --muted:#94A3B8; --accent:#389DED; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            cursor: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24'%3E%3Cpath fill='%23F1F5F9' stroke='%23389DED' stroke-width='1.5' d='M5 3l12 9-7 1-3 7z'/%3E%3C/svg%3E") 3 2, auto;
            user-select: none;
            -webkit-user-select: none;
        }
        [data-notes-container], [data-notes-container] * {
            user-select: text;
            -webkit-user-select: text;
        }
        a, button, [role='button'], input[type='submit'], .cursor-pointer {
            cursor: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24'%3E%3Cpath fill='%23389DED' stroke='%23F1F5F9' stroke-width='1.5' d='M5 3l12 9-7 1-3 7z'/%3E%3Ccircle cx='17' cy='17' r='3' fill='none' stroke='%23389DED' stroke-width='1.5'/%3E%3C/svg%3E") 3 2, pointer;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeSwap {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes heroGlow {
            0%,100% { transform: translate(-20%, -20%) scale(1); opacity:.35; }
            50% { transform: translate(-10%, -10%) scale(1.15); opacity:.55; }
        }
        .anim-fade-up { animation: fadeUp .6s cubic-bezier(.2,.8,.2,1) both; }
        .anim-fade-swap { animation: fadeSwap .32s cubic-bezier(.2,.8,.2,1) both; }
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .7s cubic-bezier(.2,.8,.2,1), transform .7s cubic-bezier(.2,.8,.2,1), border-color .3s ease, background-color .3s ease; }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }
        .release-note-block { border: 1px solid transparent; border-radius: 0.875rem; padding: 1rem; transition: border-color .28s ease, background-color .28s ease, transform .28s ease; }
        .release-note-active { border-color: rgba(56,157,237,.45); background: rgba(56,157,237,.07); box-shadow: inset 0 0 0 1px rgba(56,157,237,.12); }
        [data-notes-container] { scrollbar-width: thin; scrollbar-color: #389DED #0F1A30; }
        [data-notes-container]::-webkit-scrollbar { width: 8px; }
        [data-notes-container]::-webkit-scrollbar-track { background: #0F1A30; border-radius: 9999px; }
        [data-notes-container]::-webkit-scrollbar-thumb { background: linear-gradient(180deg, #389DED, #1E293B); border-radius: 9999px; border: 2px solid #0F1A30; }
        [data-notes-container]::-webkit-scrollbar-thumb:hover { background: #389DED; }
        .hero-glow { position:absolute; width:42rem; height:42rem; border-radius:9999px; background:radial-gradient(circle, rgba(56,157,237,.22) 0%, rgba(56,157,237,0) 70%); filter: blur(10px); animation: heroGlow 10s ease-in-out infinite; pointer-events:none; }
        .hero-grid { background-image: linear-gradient(rgba(30,41,59,.35) 1px, transparent 1px), linear-gradient(90deg, rgba(30,41,59,.35) 1px, transparent 1px); background-size: 48px 48px; mask-image: radial-gradient(ellipse at center, black 35%, transparent 75%); -webkit-mask-image: radial-gradient(ellipse at center, black 35%, transparent 75%); }
        @media (prefers-reduced-motion: reduce) {
            .anim-fade-up, .anim-fade-swap, .hero-glow { animation: none !important; }
            .reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
        }
    </style>
</head>
<body class="bg-[#0B132B] text-[#F1F5F9] min-h-screen flex flex-col font-sans antialiased">
    <!-- Main content wrapper that expands to push footer down -->
    <main class="flex-1">
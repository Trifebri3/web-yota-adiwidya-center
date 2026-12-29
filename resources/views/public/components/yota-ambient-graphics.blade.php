{{-- ========================================================================= --}}
{{-- YOTA LIVING AMBIENT GRAPHICS (TOPOGRAFI NUSANTARA & KONSTELASI 6 PILAR)   --}}
{{-- GPU-accelerated, ultra-ringan, pointer-events-none, reduced-motion safe   --}}
{{-- ========================================================================= --}}
<div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none select-none" aria-hidden="true">
    {{-- Base Calm Off-White Botanical Canvas --}}
    <div class="absolute inset-0 bg-gradient-to-b from-[#FAFBF9] via-[#F7FAF6] to-[#F3F7F2]"></div>

    {{-- Soft Breathing Botanical Light Orbs --}}
    <div class="yota-orb-1 absolute -top-32 -right-24 w-[520px] h-[520px] rounded-full bg-[#BEF264]/20 blur-[110px]"></div>
    <div class="yota-orb-2 absolute top-[38%] -left-32 w-[480px] h-[480px] rounded-full bg-[#144D29]/[0.07] blur-[120px]"></div>
    <div class="yota-orb-3 absolute bottom-[-120px] right-[18%] w-[460px] h-[460px] rounded-full bg-emerald-300/15 blur-[115px]"></div>

    {{-- Animated Topographic Contour Lines (Geospasial & Alam Indonesia) --}}
    <svg class="yota-topo-drift absolute inset-0 w-[115%] h-[115%] -left-[7%] -top-[7%] opacity-[0.075]"
         viewBox="0 0 1440 900" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
        <defs>
            <linearGradient id="yotaContourGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#144D29" stop-opacity="0.9"/>
                <stop offset="50%" stop-color="#15803D" stop-opacity="0.5"/>
                <stop offset="100%" stop-color="#84CC16" stop-opacity="0.8"/>
            </linearGradient>
        </defs>
        {{-- Flowing Organic Contours --}}
        <path d="M-80 210 C 220 120, 420 320, 740 240 C 1060 160, 1240 310, 1520 200" stroke="url(#yotaContourGrad)" stroke-width="1.4"/>
        <path d="M-80 265 C 240 175, 440 375, 760 295 C 1080 215, 1260 365, 1520 255" stroke="url(#yotaContourGrad)" stroke-width="1.1"/>
        <path d="M-80 320 C 260 230, 460 430, 780 350 C 1100 270, 1280 420, 1520 310" stroke="url(#yotaContourGrad)" stroke-width="0.9"/>

        <path d="M-100 620 C 260 520, 520 710, 860 610 C 1160 520, 1320 670, 1540 590" stroke="url(#yotaContourGrad)" stroke-width="1.4"/>
        <path d="M-100 675 C 280 575, 540 765, 880 665 C 1180 575, 1340 725, 1540 645" stroke="url(#yotaContourGrad)" stroke-width="1.0"/>
        <path d="M-100 730 C 300 630, 560 820, 900 720 C 1200 630, 1360 780, 1540 700" stroke="url(#yotaContourGrad)" stroke-width="0.8"/>

        {{-- 6-Pillar Connected Ecosystem Constellation Arcs --}}
        <g class="yota-constellation" stroke="#144D29" stroke-width="1" stroke-dasharray="4 6" opacity="0.65">
            <path d="M180 180 Q 420 90, 680 220 T 1220 190"/>
            <path d="M220 680 Q 560 560, 860 660 T 1280 560"/>
        </g>

        {{-- 6 Subtle Glowing Pillar Nodes --}}
        <g fill="#144D29">
            <circle cx="180" cy="180" r="4" class="yota-node-pulse"/>
            <circle cx="680" cy="220" r="4.5" class="yota-node-pulse" style="animation-delay: 1.2s;"/>
            <circle cx="1220" cy="190" r="4" class="yota-node-pulse" style="animation-delay: 2.4s;"/>
            <circle cx="220" cy="680" r="4" class="yota-node-pulse" style="animation-delay: 0.8s;"/>
            <circle cx="860" cy="660" r="4.5" class="yota-node-pulse" style="animation-delay: 1.8s;"/>
            <circle cx="1280" cy="560" r="4" class="yota-node-pulse" style="animation-delay: 3s;"/>
        </g>
    </svg>

    {{-- Subtle Floating Botanical Leaf Watermark (Right Corner) --}}
    <svg class="yota-leaf-float absolute top-[22%] right-[-40px] w-72 h-72 opacity-[0.045] text-[#144D29]"
         viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M168 32C112 36 62 72 42 138C38 152 36 164 36 168C40 168 52 166 66 162C132 142 168 92 168 32Z" stroke="currentColor" stroke-width="2.5"/>
        <path d="M36 168C76 128 118 88 168 32" stroke="currentColor" stroke-width="2"/>
        <path d="M84 120C82 98 92 80 108 68" stroke="currentColor" stroke-width="1.5"/>
        <path d="M114 92C112 76 120 62 132 52" stroke="currentColor" stroke-width="1.5"/>
        <path d="M84 120C104 122 122 114 136 100" stroke="currentColor" stroke-width="1.5"/>
    </svg>

    {{-- Subtle Floating Botanical Leaf Watermark (Bottom Left) --}}
    <svg class="yota-leaf-float-reverse absolute bottom-[12%] left-[-30px] w-64 h-64 opacity-[0.04] text-[#144D29]"
         viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M32 32C88 36 138 72 158 138C162 152 164 164 164 168C160 168 148 166 134 162C68 142 32 92 32 32Z" stroke="currentColor" stroke-width="2.5"/>
        <path d="M164 168C124 128 82 88 32 32" stroke="currentColor" stroke-width="2"/>
    </svg>
</div>

<style>
    @keyframes yotaTopoDrift {
        0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
        50% { transform: translate3d(-1.8%, -1.2%, 0) scale(1.02); }
    }
    @keyframes yotaOrbFloat1 {
        0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
        50% { transform: translate3d(-28px, 22px, 0) scale(1.08); }
    }
    @keyframes yotaOrbFloat2 {
        0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
        50% { transform: translate3d(32px, -24px, 0) scale(1.06); }
    }
    @keyframes yotaLeafFloat {
        0%, 100% { transform: translate3d(0, 0, 0) rotate(0deg); }
        50% { transform: translate3d(-12px, -16px, 0) rotate(4deg); }
    }
    @keyframes yotaLeafFloatReverse {
        0%, 100% { transform: translate3d(0, 0, 0) rotate(0deg); }
        50% { transform: translate3d(14px, -12px, 0) rotate(-4deg); }
    }
    @keyframes yotaNodePulse {
        0%, 100% { opacity: 0.35; }
        50% { opacity: 0.95; }
    }

    .yota-topo-drift { animation: yotaTopoDrift 26s ease-in-out infinite; will-change: transform; }
    .yota-orb-1 { animation: yotaOrbFloat1 18s ease-in-out infinite; will-change: transform; }
    .yota-orb-2 { animation: yotaOrbFloat2 22s ease-in-out infinite; will-change: transform; }
    .yota-orb-3 { animation: yotaOrbFloat1 24s ease-in-out infinite reverse; will-change: transform; }
    .yota-leaf-float { animation: yotaLeafFloat 16s ease-in-out infinite; will-change: transform; }
    .yota-leaf-float-reverse { animation: yotaLeafFloatReverse 20s ease-in-out infinite; will-change: transform; }
    .yota-node-pulse { animation: yotaNodePulse 4.5s ease-in-out infinite; }
</style>

<style>
    /* Auto-rapih untuk konten Rich Text Editor & copy-paste Microsoft Word */
    .yota-rich-prose {
        color: #334155;
        line-height: 1.85;
        word-break: break-word;
    }
    .yota-rich-prose p,
    .yota-rich-prose div:not(.yota-table-wrap),
    .yota-rich-prose span {
        font-family: inherit !important;
        background-color: transparent !important;
    }
    .yota-rich-prose p {
        margin-bottom: 1.25rem;
    }
    .yota-rich-prose h1,
    .yota-rich-prose h2,
    .yota-rich-prose h3,
    .yota-rich-prose h4 {
        color: #052c24 !important;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        font-weight: 800 !important;
        line-height: 1.3 !important;
        margin-top: 2rem !important;
        margin-bottom: 0.85rem !important;
    }
    .yota-rich-prose h2 { font-size: 1.35rem !important; }
    .yota-rich-prose h3 { font-size: 1.15rem !important; }
    .yota-rich-prose h4 { font-size: 1rem !important; }
    .yota-rich-prose ul,
    .yota-rich-prose ol {
        margin: 1rem 0 1.4rem 1.5rem !important;
        padding-left: 0.5rem !important;
    }
    .yota-rich-prose ul { list-style-type: disc !important; }
    .yota-rich-prose ol { list-style-type: decimal !important; }
    .yota-rich-prose li {
        margin-bottom: 0.45rem;
        padding-left: 0.25rem;
    }
    .yota-rich-prose blockquote {
        border-left: 4px solid #BEF264 !important;
        background: #f8fafc !important;
        padding: 1.15rem 1.5rem !important;
        margin: 1.5rem 0 !important;
        border-radius: 0 1rem 1rem 0 !important;
        font-style: italic !important;
        color: #1e293b !important;
    }
    .yota-rich-prose a {
        color: #144D29 !important;
        font-weight: 700;
        text-decoration: underline;
        text-underline-offset: 3px;
    }
    .yota-rich-prose img {
        display: block;
        max-width: 100% !important;
        height: auto !important;
        margin: 1.75rem auto !important;
        border-radius: 1rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 25px -12px rgba(5, 44, 36, 0.18);
    }
    .yota-rich-prose .yota-table-wrap {
        width: 100%;
        overflow-x: auto;
        margin: 1.5rem 0;
        border-radius: 0.85rem;
        border: 1px solid #e2e8f0;
    }
    .yota-rich-prose table {
        width: 100% !important;
        border-collapse: collapse !important;
        margin: 0 !important;
        font-size: 0.875rem !important;
    }
    .yota-rich-prose th {
        background: #052c24 !important;
        color: #BEF264 !important;
        font-weight: 700 !important;
        padding: 0.75rem 1rem !important;
        text-align: left;
    }
    .yota-rich-prose td {
        border-top: 1px solid #e2e8f0 !important;
        padding: 0.7rem 1rem !important;
        vertical-align: top;
    }
    .yota-rich-prose tr:nth-child(even) td {
        background: #f8fafc;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.yota-rich-prose').forEach(function (root) {
        // Bungkus tabel agar responsif di layar HP
        root.querySelectorAll('table').forEach(function (tbl) {
            if (!tbl.parentElement || !tbl.parentElement.classList.contains('yota-table-wrap')) {
                const wrap = document.createElement('div');
                wrap.className = 'yota-table-wrap';
                tbl.parentNode.insertBefore(wrap, tbl);
                wrap.appendChild(tbl);
            }
            tbl.removeAttribute('width');
            tbl.style.width = '100%';
        });

        // Rapikan paragraf kosong berlebih hasil copy-paste Word
        root.querySelectorAll('p').forEach(function (p) {
            if (!p.querySelector('img, video, iframe, table') && p.textContent.replace(/\u00a0/g, '').trim() === '') {
                p.remove();
            }
        });
    });
});
</script>

<x-layouts title="{{ $p->title }} · MahasiswaHub">
<style>
/* ═══════════════════════════════════════════════════════════
   ALL CSS SCOPED TO .art-detail — tidak menyentuh body/html
═══════════════════════════════════════════════════════════ */
@import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap');
.art-detail {
    --bg:       #f8f9fc;
    --surface:  #ffffff;
    --border:   rgba(0,0,0,0.07);
    --border-2: rgba(0,0,0,0.11);
    --ink:      #09090b;
    --ink-2:    #18181b;
    --muted:    #71717a;
    --faint:    #a1a1aa;
    --blue:     #2563eb;
    --blue-d:   #1d4ed8;
    --blue-l:   #3b82f6;
    --cyan:     #06b6d4;
    --emerald:  #059669;
    --rose:     #e11d48;
    --amber:    #d97706;
    --sh-xs: 0 1px 3px rgba(0,0,0,.04);
    --sh-sm: 0 2px 8px rgba(0,0,0,.06),0 1px 2px rgba(0,0,0,.04);
    --sh-md: 0 4px 20px rgba(0,0,0,.07),0 1px 4px rgba(0,0,0,.04);
    --sh-lg: 0 8px 32px rgba(0,0,0,.09);
    --sh-xl: 0 20px 60px rgba(0,0,0,.10);
    --r-sm:8px; --r-md:12px; --r-lg:16px;
    --r-xl:20px; --r-2xl:24px; --r-3xl:32px;
    --ease: cubic-bezier(0.16,1,0.3,1);
    --t: 0.2s; --t2: 0.35s;
    font-family: 'Inter',-apple-system,system-ui,sans-serif;
    -webkit-font-smoothing: antialiased;
    background: var(--bg);
}
/* Keyframes */
@keyframes ad-fadeUp { from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:none;} }
@keyframes ad-grad   { 0%,100%{background-position:0% 50%;}50%{background-position:100% 50%;} }
@keyframes ad-pulse  { 0%,100%{transform:scale(1);opacity:.7;}50%{transform:scale(1.4);opacity:0;} }
/* Scroll reveal */
.art-detail .sr  { opacity:0;transform:translateY(18px);transition:opacity .55s var(--ease),transform .55s var(--ease); }
.art-detail .sr.on{ opacity:1;transform:none; }
.art-detail .d1{ transition-delay:.05s; } .art-detail .d2{ transition-delay:.10s; }
.art-detail .d3{ transition-delay:.15s; } .art-detail .d4{ transition-delay:.20s; }
/* Layout */
.art-detail .ad-wrap  { max-width:760px; margin:0 auto; padding:0 20px 80px; }
.art-detail .ad-wide  { max-width:1040px; margin:0 auto; padding:0 20px; }
@media(min-width:768px){ .art-detail .ad-wrap,.art-detail .ad-wide { padding-left:32px;padding-right:32px; } }
/* ── Buttons ── */
.art-detail .btn {
    display:inline-flex; align-items:center; gap:6px;
    font-size:13px; font-weight:700; padding:9px 18px;
    border-radius:var(--r-md); border:none; cursor:pointer;
    transition:all var(--t2) var(--ease); white-space:nowrap;
    font-family:'Inter',inherit; text-decoration:none;
}
.art-detail .btn-primary { background:var(--blue); color:#fff !important; box-shadow:0 4px 12px rgba(37,99,235,.25); }
.art-detail .btn-primary:hover { background:var(--blue-d); transform:translateY(-1px); box-shadow:0 6px 18px rgba(37,99,235,.35); }
.art-detail .btn-outline { background:var(--surface); color:var(--ink); border:1.5px solid var(--border-2); }
.art-detail .btn-outline:hover { background:var(--bg); transform:translateY(-1px); }
.art-detail .btn-sm { font-size:12px; padding:7px 14px; }
/* Back link */
.art-detail .ad-back {
    display:inline-flex; align-items:center; gap:7px;
    font-size:13px; font-weight:600; color:var(--muted);
    padding:8px 16px; border-radius:99px;
    background:var(--surface); border:1.5px solid var(--border-2);
    box-shadow:var(--sh-xs); text-decoration:none;
    transition:all var(--t2) var(--ease);
    margin-bottom:24px; margin-top:24px;
}
.art-detail .ad-back:hover { color:var(--ink); transform:translateX(-2px); box-shadow:var(--sh-sm); }
.art-detail .ad-back svg { transition:transform var(--t2) var(--ease); }
.art-detail .ad-back:hover svg { transform:translateX(-3px); }
/* ══════════════════════════════════════
   MAIN ARTICLE CARD
══════════════════════════════════════ */
.art-detail .ad-card {
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-3xl); overflow:hidden;
    box-shadow:var(--sh-md); margin-bottom:28px;
    animation:ad-fadeUp .6s var(--ease) both;
}
/* Cover */
.art-detail .ad-cover { position:relative; overflow:hidden; height:400px; }
@media(max-width:640px){ .art-detail .ad-cover { height:260px; } }
.art-detail .ad-cover-img { width:100%;height:100%;object-fit:cover; }
.art-detail .ad-cover-grad { position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8) 0%,rgba(0,0,0,.3) 45%,rgba(0,0,0,.05) 100%); }
/* No-cover hero */
.art-detail .ad-hero-grad {
    padding:52px 36px 40px; position:relative; overflow:hidden;
    background:linear-gradient(135deg,#07070a 0%,#0f1728 45%,#1a2a6c 80%,#2563eb 100%);
}
.art-detail .ad-hero-grid {
    position:absolute;inset:0;pointer-events:none;
    background-image:linear-gradient(rgba(255,255,255,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px);
    background-size:48px 48px;
    -webkit-mask-image:radial-gradient(ellipse 100% 100% at 50% 0%,black,transparent);
    mask-image:radial-gradient(ellipse 100% 100% at 50% 0%,black,transparent);
}
.art-detail .ad-hero-orb {
    position:absolute;border-radius:50%;pointer-events:none;filter:blur(60px);
}
/* Cover metadata */
.art-detail .ad-cover-meta {
    position:absolute;bottom:0;left:0;right:0;
    padding:28px 32px;
}
@media(max-width:640px){ .art-detail .ad-cover-meta { padding:20px; } }
.art-detail .ad-hero-meta { position:relative; z-index:2; }
.art-detail .ad-cat {
    display:inline-flex;align-items:center;
    font-size:10.5px;font-weight:800;padding:5px 13px;border-radius:99px;
    letter-spacing:.06em;text-transform:uppercase;
    background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);
    color:#fff;backdrop-filter:blur(8px);
    text-decoration:none; transition:background var(--t);
    margin-bottom:14px;
}
.art-detail .ad-cat:hover { background:rgba(255,255,255,.25); }
.art-detail .ad-headline {
    font-size:clamp(1.4rem,3.5vw,2rem); font-weight:800;
    letter-spacing:-.03em; line-height:1.2; color:#fff;
    margin-bottom:18px; text-shadow:0 2px 12px rgba(0,0,0,.3);
}
.art-detail .ad-byline { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
.art-detail .ad-author-link { display:flex; align-items:center; gap:10px; text-decoration:none; }
.art-detail .ad-author-ava { width:38px; height:38px; border-radius:12px; object-fit:cover; border:2px solid rgba(255,255,255,.4); }
.art-detail .ad-author-name { font-size:13px; font-weight:700; color:#fff; }
.art-detail .ad-author-date { font-size:11px; color:rgba(255,255,255,.55); }
.art-detail .ad-metrics { display:flex; align-items:center; gap:14px; }
.art-detail .ad-metric { display:flex; align-items:center; gap:5px; font-size:12px; font-weight:600; color:rgba(255,255,255,.65); }
/* Tags */
.art-detail .ad-tags { display:flex; flex-wrap:wrap; gap:8px; padding:18px 32px; border-bottom:1px solid var(--border); }
@media(max-width:640px){ .art-detail .ad-tags { padding:14px 20px; } }
.art-detail .ad-tag {
    display:inline-flex; align-items:center; gap:4px;
    font-size:11.5px; font-weight:700; padding:5px 13px; border-radius:99px;
    background:var(--bg); border:1.5px solid var(--border-2); color:var(--muted);
    text-decoration:none; transition:all var(--t2) var(--ease); letter-spacing:.02em;
}
.art-detail .ad-tag:hover { background:rgba(37,99,235,.07); border-color:rgba(37,99,235,.2); color:var(--blue); transform:translateY(-1px); }
/* ══════════════════════════════════════
   ARTICLE BODY TYPOGRAPHY
══════════════════════════════════════ */
.art-detail .ad-body-wrap { padding:40px 36px; }
@media(max-width:640px){ .art-detail .ad-body-wrap { padding:28px 20px; } }
.art-detail .article-body { font-size:16.5px; color:var(--muted); line-height:1.85; }
.art-detail .article-body h1,
.art-detail .article-body h2,
.art-detail .article-body h3,
.art-detail .article-body h4 {
    font-family:'Inter',sans-serif; font-weight:800;
    color:var(--ink); letter-spacing:-.025em; margin:2rem 0 .875rem;
}
.art-detail .article-body h1 { font-size:1.75rem; }
.art-detail .article-body h2 { font-size:1.4rem; }
.art-detail .article-body h3 { font-size:1.15rem; }
.art-detail .article-body h4 { font-size:1rem; }
.art-detail .article-body p  { margin-bottom:1.2rem; }
.art-detail .article-body ul,
.art-detail .article-body ol { padding-left:1.6rem; margin-bottom:1.2rem; }
.art-detail .article-body li { margin-bottom:.5rem; line-height:1.8; }
.art-detail .article-body strong { color:var(--ink); font-weight:700; }
.art-detail .article-body a  { color:var(--blue); font-weight:600; text-decoration:underline; text-underline-offset:3px; transition:color var(--t); }
.art-detail .article-body a:hover { color:var(--blue-d); }
.art-detail .article-body blockquote {
    border-left:3px solid var(--blue); padding:16px 20px;
    background:rgba(37,99,235,.04); border-radius:0 var(--r-md) var(--r-md) 0;
    color:var(--ink-2); font-style:italic; margin:1.5rem 0;
    font-family:'Instrument Serif',Georgia,serif; font-size:1.1rem; line-height:1.7;
}
.art-detail .article-body img { border-radius:var(--r-xl); max-width:100%; margin:2rem 0; box-shadow:var(--sh-md); }
.art-detail .article-body code {
    background:var(--bg); border:1px solid var(--border-2);
    padding:2px 6px; border-radius:5px; font-size:.875em; color:var(--ink-2);
}
.art-detail .article-body pre {
    background:#09090b; border-radius:var(--r-lg); padding:20px;
    overflow-x:auto; margin:1.5rem 0;
}
.art-detail .article-body pre code { background:none; border:none; color:#e5e7eb; font-size:.875rem; }
.art-detail .article-body hr { border:none; height:1px; background:var(--border); margin:2.5rem 0; }
/* ══════════════════════════════════════
   GALLERY
══════════════════════════════════════ */
.art-detail .ad-gallery { padding:0 36px 36px; border-top:none; }
@media(max-width:640px){ .art-detail .ad-gallery { padding:0 20px 28px; } }
.art-detail .ad-gallery-title {
    display:flex; align-items:center; gap:9px;
    font-size:13.5px; font-weight:800; color:var(--ink-2);
    letter-spacing:-.012em; margin-bottom:14px;
}
.art-detail .gallery-thumb {
    cursor:pointer; overflow:hidden; border-radius:var(--r-lg);
    background:var(--bg); border:1.5px solid var(--border);
    transition:transform var(--t2) var(--ease), box-shadow var(--t2), border-color var(--t2);
}
.art-detail .gallery-thumb:hover { transform:scale(1.02); box-shadow:var(--sh-lg); border-color:rgba(37,99,235,.14); }
.art-detail .gallery-thumb img { width:100%;height:100%;object-fit:cover;transition:transform .5s var(--ease); }
.art-detail .gallery-thumb:hover img { transform:scale(1.05); }
.art-detail .ad-gallery-divider { height:1px; background:var(--border); margin:0 36px 32px; }
/* Lightbox */
#ad-lightbox {
    display:none; position:fixed; inset:0;
    background:rgba(0,0,0,.93); z-index:9999;
    align-items:center; justify-content:center;
    padding:20px; backdrop-filter:blur(4px);
}
#ad-lightbox.open { display:flex; }
#ad-lightbox img { max-width:100%; max-height:85vh; border-radius:var(--r-xl); object-fit:contain; box-shadow:0 32px 80px rgba(0,0,0,.5); }
.ad-lb-btn {
    position:absolute; top:50%; transform:translateY(-50%);
    width:44px;height:44px; border-radius:50%;
    background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.15);
    color:#fff; display:flex; align-items:center; justify-content:center;
    font-size:1.25rem; cursor:pointer; transition:background var(--t);
    backdrop-filter:blur(4px);
}
.ad-lb-btn:hover { background:rgba(255,255,255,.22); }
#ad-lb-prev { left:20px; } #ad-lb-next { right:20px; }
#ad-lb-close { top:20px; right:20px; transform:none; font-size:1rem; }
/* ══════════════════════════════════════
   ACTION BAR (like, bookmark, share)
══════════════════════════════════════ */
.art-detail .ad-actions {
    padding:18px 32px; border-top:1px solid var(--border);
    display:flex; flex-wrap:wrap; align-items:center; gap:10px;
}
@media(max-width:640px){ .art-detail .ad-actions { padding:14px 18px; gap:8px; } }
.art-detail .ad-action-btn {
    display:inline-flex; align-items:center; gap:7px;
    font-size:13px; font-weight:700; padding:9px 18px; border-radius:var(--r-md);
    background:var(--surface); border:1.5px solid var(--border-2);
    color:var(--muted); cursor:pointer; font-family:'Inter',inherit;
    transition:all var(--t2) var(--ease); text-decoration:none;
    box-shadow:var(--sh-xs);
}
.art-detail .ad-action-btn:hover { border-color:rgba(0,0,0,.16); color:var(--ink); transform:translateY(-1px); box-shadow:var(--sh-sm); }
.art-detail .ad-action-btn.liked      { background:#fff5f5; border-color:#fca5a5; color:#e11d48 !important; }
.art-detail .ad-action-btn.bookmarked { background:#eff6ff; border-color:#93c5fd; color:var(--blue) !important; }
.art-detail .ad-action-btn-wa { background:#22c55e; border-color:#22c55e; color:#fff !important; box-shadow:0 4px 12px rgba(34,197,94,.25); }
.art-detail .ad-action-btn-wa:hover { background:#16a34a; border-color:#16a34a; color:#fff !important; box-shadow:0 6px 18px rgba(34,197,94,.35); }
/* ══════════════════════════════════════
   AUTHOR CARD
══════════════════════════════════════ */
.art-detail .ad-author-card {
    margin:0 24px 24px; border-radius:var(--r-2xl);
    background:linear-gradient(135deg,rgba(37,99,235,.04),rgba(6,182,212,.04));
    border:1.5px solid rgba(37,99,235,.10); padding:22px 24px;
    display:flex; align-items:center; gap:16px; flex-wrap:wrap;
}
.art-detail .ad-acard-ava { width:60px;height:60px;border-radius:16px;object-fit:cover;flex-shrink:0;border:2px solid rgba(37,99,235,.12); }
.art-detail .ad-acard-info { flex:1; min-width:0; }
.art-detail .ad-acard-by  { font-size:10.5px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--faint);margin-bottom:3px; }
.art-detail .ad-acard-name { font-size:16px;font-weight:800;letter-spacing:-.02em;color:var(--ink);text-decoration:none;transition:color var(--t); }
.art-detail .ad-acard-name:hover { color:var(--blue); }
.art-detail .ad-acard-sub  { font-size:12px;color:var(--muted);margin-top:2px; }
.art-detail .ad-acard-bio  { font-size:12.5px;color:var(--faint);margin-top:6px;line-height:1.6;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden; }
/* ══════════════════════════════════════
   COMMENTS
══════════════════════════════════════ */
.art-detail .ad-comments { padding:28px 32px; border-top:1px solid var(--border); }
@media(max-width:640px){ .art-detail .ad-comments { padding:22px 20px; } }
.art-detail .ad-comments-title {
    font-size:1.1rem; font-weight:800; color:var(--ink); letter-spacing:-.022em;
    display:flex; align-items:center; gap:9px; margin-bottom:20px;
}
.art-detail .ad-comments-count { background:var(--bg); color:var(--muted); font-size:11.5px; font-weight:700; padding:3px 11px; border-radius:99px; }
.art-detail .ad-comment-form { display:flex; gap:12px; margin-bottom:24px; }
.art-detail .ad-comment-ava { width:38px;height:38px;border-radius:12px;object-fit:cover;flex-shrink:0;border:1.5px solid var(--border-2); }
.art-detail .ad-comment-field {
    flex:1; background:var(--bg); border:1.5px solid var(--border-2);
    border-radius:var(--r-lg); padding:12px 16px; font-size:14px;
    color:var(--ink); font-family:'Inter',inherit; resize:none;
    outline:none; transition:border-color var(--t),box-shadow var(--t),background var(--t);
    width:100%;
}
.art-detail .ad-comment-field:focus { border-color:var(--blue); background:var(--surface); box-shadow:0 0 0 3px rgba(37,99,235,.08); }
.art-detail .ad-comment-field::placeholder { color:var(--faint); }
.art-detail .ad-comment-form-inner { flex:1; }
.art-detail .ad-comment-submit {
    margin-top:8px; background:linear-gradient(135deg,var(--blue-d),var(--blue));
    color:#fff; font-size:13px; font-weight:700; padding:9px 20px;
    border-radius:var(--r-md); border:none; cursor:pointer; font-family:'Inter',inherit;
    transition:all var(--t2) var(--ease); box-shadow:0 4px 12px rgba(37,99,235,.25);
}
.art-detail .ad-comment-submit:hover { transform:translateY(-1px); box-shadow:0 6px 18px rgba(37,99,235,.35); }
.art-detail .ad-comment-login {
    background:rgba(37,99,235,.05); border:1.5px solid rgba(37,99,235,.12);
    border-radius:var(--r-lg); padding:14px 18px; margin-bottom:20px;
    font-size:13.5px; color:var(--muted);
}
.art-detail .ad-comment-login a { color:var(--blue); font-weight:700; }
/* Single comment */
.art-detail .ad-comment-list { display:flex; flex-direction:column; gap:12px; }
.art-detail .ad-comment-item { display:flex; gap:10px; }
.art-detail .ad-cmt-ava { width:36px;height:36px;border-radius:11px;object-fit:cover;flex-shrink:0;border:1.5px solid var(--border); }
.art-detail .ad-cmt-bubble {
    flex:1; background:var(--bg); border:1.5px solid var(--border);
    border-radius:4px var(--r-lg) var(--r-lg) var(--r-lg);
    padding:12px 16px;
}
.art-detail .ad-cmt-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:6px; }
.art-detail .ad-cmt-author { font-size:13px;font-weight:700;color:var(--ink);text-decoration:none;transition:color var(--t); }
.art-detail .ad-cmt-author:hover { color:var(--blue); }
.art-detail .ad-cmt-time { font-size:11px;color:var(--faint); }
.art-detail .ad-cmt-del { font-size:11.5px;color:var(--faint);background:none;border:none;cursor:pointer;font-family:inherit;transition:color var(--t); }
.art-detail .ad-cmt-del:hover { color:var(--rose); }
.art-detail .ad-cmt-body { font-size:13.5px;color:var(--muted);line-height:1.7; }
.art-detail .ad-cmt-empty { display:flex;flex-direction:column;align-items:center;padding:40px 20px;text-align:center;background:var(--bg);border:1.5px solid var(--border);border-radius:var(--r-2xl); }
.art-detail .ad-cmt-empty-icon { width:52px;height:52px;border-radius:16px;background:var(--surface);border:1.5px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:12px; }
/* Alert */
.art-detail .ad-alert-success { background:#f0fdf4;border:1.5px solid #bbf7d0;color:var(--emerald);border-radius:var(--r-lg);padding:12px 16px;font-size:13.5px;font-weight:600;margin-bottom:16px;display:flex;align-items:center;gap:8px; }
/* ══════════════════════════════════════
   RELATED ARTICLES
══════════════════════════════════════ */
.art-detail .ad-related { margin-top:36px; animation:ad-fadeUp .6s var(--ease) .15s both; }
.art-detail .ad-related-title { font-size:1.1rem;font-weight:800;color:var(--ink);letter-spacing:-.022em;margin-bottom:16px;display:flex;align-items:center;gap:9px; }
.art-detail .ad-related-grid { display:grid;grid-template-columns:1fr;gap:14px; }
@media(min-width:640px){ .art-detail .ad-related-grid { grid-template-columns:repeat(3,1fr); } }
.art-detail .ad-rel-card {
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-xl); overflow:hidden; text-decoration:none;
    box-shadow:var(--sh-xs);
    transition:translate var(--t2) var(--ease), box-shadow var(--t2), border-color var(--t2);
}
.art-detail .ad-rel-card:hover { translate:0 -4px; box-shadow:var(--sh-lg); border-color:rgba(37,99,235,.12); }
.art-detail .ad-rel-thumb { height:120px;overflow:hidden;background:var(--bg); }
.art-detail .ad-rel-thumb img { width:100%;height:100%;object-fit:cover;transition:transform .5s var(--ease); }
.art-detail .ad-rel-card:hover .ad-rel-thumb img { transform:scale(1.06); }
.art-detail .ad-rel-no-thumb { width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:1.75rem;background:linear-gradient(135deg,var(--bg),#eceef4); }
.art-detail .ad-rel-body { padding:14px; }
.art-detail .ad-rel-title { font-size:13px;font-weight:700;color:var(--ink);line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin-bottom:8px;transition:color var(--t); }
.art-detail .ad-rel-card:hover .ad-rel-title { color:var(--blue); }
.art-detail .ad-rel-author { display:flex;align-items:center;gap:6px;font-size:11.5px;color:var(--faint);font-weight:500; }
.art-detail .ad-rel-author img { width:18px;height:18px;border-radius:6px;object-fit:cover; }
/* ══════════════════════════════════════
   STATIC CONTENT BLOCKS
══════════════════════════════════════ */
/* Reading progress bar */
.art-detail .reading-progress {
    position:fixed; top:0; left:0; height:3px; z-index:9998;
    background:linear-gradient(90deg,var(--blue),var(--cyan));
    transition:width .1s; border-radius:0 99px 99px 0;
    box-shadow:0 0 8px rgba(37,99,235,.5);
}
/* Floating TOC pill */
.art-detail .ad-reading-time {
    display:inline-flex; align-items:center; gap:6px;
    font-size:11.5px; font-weight:700; color:var(--muted);
    background:var(--bg); border:1.5px solid var(--border);
    padding:5px 13px; border-radius:99px; margin-bottom:20px;
}
/* Toast */
.art-detail .ad-toast {
    position:fixed; bottom:28px; left:50%; transform:translateX(-50%) translateY(14px);
    background:#09090b; color:#fff; font-size:13.5px; font-weight:600;
    padding:10px 22px; border-radius:99px; z-index:9997; pointer-events:none;
    opacity:0; transition:all .3s var(--ease); white-space:nowrap;
    box-shadow:0 8px 32px rgba(0,0,0,.25);
}
.art-detail .ad-toast.show { opacity:1; transform:translateX(-50%) translateY(0); }
@media(max-width:480px){
    .art-detail .ad-actions { gap:6px; }
    .art-detail .ad-action-btn { padding:8px 13px; font-size:12px; }
}
</style>
<div class="art-detail">
{{-- Reading progress bar --}}
<div class="reading-progress" id="ad-rp" style="width:0%"></div>
<div class="ad-wrap">
    {{-- Back --}}
    <a href="/artikel" class="ad-back">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
        Kembali ke Artikel
    </a>
    {{-- Main article card --}}
    <div class="ad-card sr">
        {{-- ── Cover / Hero ── --}}
        @if($p->cover_image)
        <div class="ad-cover">
            <img src="{{ asset($p->cover_image) }}" class="ad-cover-img" alt="{{ $p->title }}">
            <div class="ad-cover-grad"></div>
            <div class="ad-cover-meta">
                <a href="/topik/{{ $p->categori->slug }}" class="ad-cat">{{ $p->categori->name }}</a>
                <h1 class="ad-headline">{{ $p->title }}</h1>
                <div class="ad-byline">
                    <a href="/mahasiswa/{{ $p->author->username }}" class="ad-author-link">
                        <img src="{{ $p->author->avatar ? asset($p->author->avatar) : asset('img/avatar_default.png') }}" class="ad-author-ava" alt="">
                        <div>
                            <div class="ad-author-name">{{ $p->author->name }}</div>
                            <div class="ad-author-date">{{ $p->created_at->format('d F Y') }}</div>
                        </div>
                    </a>
                    <div class="ad-metrics">
                        <span class="ad-metric">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            {{ number_format($p->views) }}
                        </span>
                        <span class="ad-metric">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                            {{ $p->likes_count }}
                        </span>
                        <span class="ad-metric">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                            {{ $p->comments->count() }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="ad-hero-grad">
            <div class="ad-hero-grid"></div>
            <div class="ad-hero-orb" style="width:400px;height:400px;top:-180px;right:-80px;background:radial-gradient(circle,rgba(37,99,235,.25),transparent 65%);"></div>
            <div class="ad-hero-orb" style="width:250px;height:250px;bottom:-80px;left:60px;background:radial-gradient(circle,rgba(6,182,212,.15),transparent 65%);"></div>
            <div class="ad-hero-meta">
                <a href="/topik/{{ $p->categori->slug }}" class="ad-cat">{{ $p->categori->name }}</a>
                <h1 class="ad-headline">{{ $p->title }}</h1>
                <div class="ad-byline">
                    <a href="/mahasiswa/{{ $p->author->username }}" class="ad-author-link">
                        <img src="{{ $p->author->avatar ? asset($p->author->avatar) : asset('img/avatar_default.png') }}" class="ad-author-ava" alt="">
                        <div>
                            <div class="ad-author-name">{{ $p->author->name }}</div>
                            <div class="ad-author-date">{{ $p->created_at->format('d F Y') }}</div>
                        </div>
                    </a>
                    <div class="ad-metrics">
                        <span class="ad-metric">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            {{ number_format($p->views) }}
                        </span>
                        <span class="ad-metric">❤️ {{ $p->likes_count }}</span>
                        <span class="ad-metric">💬 {{ $p->comments->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endif
        {{-- Tags --}}
        @if($p->tags->count() > 0)
        <div class="ad-tags">
            @foreach($p->tags as $tag)
            <a href="/tag/{{ $tag->slug }}" class="ad-tag"># {{ $tag->name }}</a>
            @endforeach
        </div>
        @endif
        {{-- Reading time static static indicator --}}
        <div style="padding:16px 36px 0;" class="d1">
            @php $words = str_word_count(strip_tags($p->body)); $mins = max(1, round($words / 238)); @endphp
            <span class="ad-reading-time">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                {{ $mins }} menit membaca · {{ number_format($words) }} kata
            </span>
        </div>
        {{-- Article Body --}}
        <div class="ad-body-wrap">
            <div class="article-body">{!! $p->body !!}</div>
        </div>
        {{-- Gallery --}}
        @if($p->images->count() > 0)
        <div class="ad-gallery-divider"></div>
        <div class="ad-gallery sr d2">
            <div class="ad-gallery-title">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                Galeri Foto
                <span style="font-size:11px;background:var(--bg);color:var(--faint);padding:2px 9px;border-radius:99px;font-weight:700;">{{ $p->images->count() }}</span>
            </div>
            @php $imgs = $p->images; $cnt = $imgs->count(); @endphp
            @if($cnt === 1)
            <div class="gallery-thumb" style="height:360px;" onclick="adOpenLb(0)"><img src="{{ asset($imgs[0]->image_path) }}" alt="{{ $imgs[0]->caption ?? '' }}"></div>
            @elseif($cnt === 2)
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                @foreach($imgs as $i => $img)
                <div class="gallery-thumb" style="height:250px;" onclick="adOpenLb({{ $i }})"><img src="{{ asset($img->image_path) }}" alt=""></div>
                @endforeach
            </div>
            @elseif($cnt === 3)
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div class="gallery-thumb" style="height:280px;" onclick="adOpenLb(0)"><img src="{{ asset($imgs[0]->image_path) }}" alt=""></div>
                <div style="display:grid;grid-template-rows:1fr 1fr;gap:10px;">
                    <div class="gallery-thumb" style="height:135px;" onclick="adOpenLb(1)"><img src="{{ asset($imgs[1]->image_path) }}" alt=""></div>
                    <div class="gallery-thumb" style="height:135px;" onclick="adOpenLb(2)"><img src="{{ asset($imgs[2]->image_path) }}" alt=""></div>
                </div>
            </div>
            @elseif($cnt === 4)
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                @foreach($imgs as $i => $img)
                <div class="gallery-thumb" style="height:185px;" onclick="adOpenLb({{ $i }})"><img src="{{ asset($img->image_path) }}" alt=""></div>
                @endforeach
            </div>
            @else
            <div style="display:grid;grid-template-columns:2fr 1fr;gap:10px;">
                <div class="gallery-thumb" style="height:240px;" onclick="adOpenLb(0)"><img src="{{ asset($imgs[0]->image_path) }}" alt=""></div>
                <div style="display:grid;grid-template-rows:1fr 1fr;gap:10px;">
                    <div class="gallery-thumb" style="height:115px;" onclick="adOpenLb(1)"><img src="{{ asset($imgs[1]->image_path) }}" alt=""></div>
                    <div class="gallery-thumb" style="height:115px;position:relative;" onclick="adOpenLb(2)">
                        <img src="{{ asset($imgs[2]->image_path) }}" alt="">
                        @if($cnt > 3)
                        <div style="position:absolute;inset:0;background:rgba(0,0,0,.6);display:flex;align-items:center;justify-content:center;border-radius:var(--r-lg);color:#fff;text-align:center;">
                            <div><div style="font-size:1.5rem;font-weight:900;">+{{ $cnt - 2 }}</div><div style="font-size:11px;">lainnya</div></div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endif
        {{-- Lightbox --}}
        <div id="ad-lightbox" onclick="if(event.target===this)adCloseLb()">
            <button class="ad-lb-btn" id="ad-lb-prev" onclick="adPrevImg()">‹</button>
            <div style="position:relative;text-align:center;">
                <img id="ad-lb-img" src="" alt="">
                <p id="ad-lb-counter" style="color:rgba(255,255,255,.4);font-size:12px;margin-top:10px;font-weight:600;"></p>
            </div>
            <button class="ad-lb-btn" id="ad-lb-next" onclick="adNextImg()">›</button>
            <button class="ad-lb-btn" id="ad-lb-close" onclick="adCloseLb()">✕</button>
        </div>
        {{-- Action bar --}}
        <div class="ad-actions">
            @auth
            <button type="button" onclick="adToggleLike(this)"
                class="ad-action-btn {{ $p->isLikedBy(Auth::id()) ? 'liked' : '' }}"
                data-liked="{{ $p->isLikedBy(Auth::id()) ? '1' : '0' }}">
                <span id="ad-like-icon">{{ $p->isLikedBy(Auth::id()) ? '❤️' : '🤍' }}</span>
                <span id="ad-like-count">{{ $p->likes_count }}</span>
                <span>Suka</span>
            </button>
            <button type="button" onclick="adToggleBookmark(this)"
                class="ad-action-btn {{ $p->isBookmarkedBy(Auth::id()) ? 'bookmarked' : '' }}"
                data-saved="{{ $p->isBookmarkedBy(Auth::id()) ? '1' : '0' }}">
                <span id="ad-bm-icon">{{ $p->isBookmarkedBy(Auth::id()) ? '🔖' : '📌' }}</span>
                <span id="ad-bm-text">{{ $p->isBookmarkedBy(Auth::id()) ? 'Tersimpan' : 'Simpan' }}</span>
            </button>
            @else
            <a href="/login" class="ad-action-btn">🤍 {{ $p->likes_count }} Suka</a>
            @endauth
            <div style="margin-left:auto;display:flex;gap:8px;flex-wrap:wrap;">
                <a href="https://wa.me/?text={{ urlencode($p->title.' '.url('/artikel/'.$p->slug)) }}" target="_blank" class="ad-action-btn ad-action-btn-wa">
                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    WhatsApp
                </a>
                <button onclick="adCopyLink()" class="ad-action-btn">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>
                    Salin
                </button>
            </div>
        </div>
        {{-- Author card --}}
        <div class="ad-author-card sr d2">
            <img src="{{ $p->author->avatar ? asset($p->author->avatar) : asset('img/avatar_default.png') }}" class="ad-acard-ava" alt="">
            <div class="ad-acard-info">
                <div class="ad-acard-by">Ditulis oleh</div>
                <a href="/mahasiswa/{{ $p->author->username }}" class="ad-acard-name">{{ $p->author->name }}</a>
                <div class="ad-acard-sub">{{ $p->author->prodi ?? '' }}{{ $p->author->angkatan ? ' · Angkatan '.$p->author->angkatan : '' }}</div>
                @if($p->author->bio)<div class="ad-acard-bio">{{ $p->author->bio }}</div>@endif
            </div>
            <a href="/mahasiswa/{{ $p->author->username }}" class="btn btn-outline btn-sm" style="flex-shrink:0;">
                Lihat Profil →
            </a>
        </div>
        {{-- Comments --}}
        <div class="ad-comments sr d3">
            <div class="ad-comments-title">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                Komentar
                <span class="ad-comments-count">{{ $p->comments->count() }}</span>
            </div>
            @if(session('comment_success'))
            <div class="ad-alert-success">✅ {{ session('comment_success') }}</div>
            @endif
            @auth
            <form action="/artikel/{{ $p->id }}/komentar" method="POST" style="margin-bottom:24px;">
                @csrf
                <div class="ad-comment-form">
                    <img src="{{ Auth::user()->avatar ? asset(Auth::user()->avatar) : asset('img/avatar_default.png') }}" class="ad-comment-ava" alt="">
                    <div class="ad-comment-form-inner">
                        <textarea name="body" rows="3" placeholder="Tulis komentarmu..." class="ad-comment-field @error('body') border-red-400 @enderror">{{ old('body') }}</textarea>
                        @error('body')<p style="color:var(--rose);font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
                        <button type="submit" class="ad-comment-submit">Kirim Komentar</button>
                    </div>
                </div>
            </form>
            @else
            <div class="ad-comment-login">
                <a href="/login">Masuk</a> untuk bergabung dalam diskusi dan meninggalkan komentar.
            </div>
            @endauth
            <div class="ad-comment-list">
                @forelse($p->comments as $comment)
                <div class="ad-comment-item">
                    <img src="{{ $comment->user->avatar ? asset($comment->user->avatar) : asset('img/avatar_default.png') }}" class="ad-cmt-ava" alt="">
                    <div class="ad-cmt-bubble">
                        <div class="ad-cmt-head">
                            <div style="display:flex;align-items:center;gap:8px;">
                                <a href="/mahasiswa/{{ $comment->user->username }}" class="ad-cmt-author">{{ $comment->user->name }}</a>
                                <span class="ad-cmt-time">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            @auth
                            @if(Auth::id() === $comment->user_id || Auth::user()->isAdmin())
                            <form action="/komentar/{{ $comment->id }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button class="ad-cmt-del">Hapus</button>
                            </form>
                            @endif
                            @endauth
                        </div>
                        <p class="ad-cmt-body">{{ $comment->body }}</p>
                    </div>
                </div>
                @empty
                <div class="ad-cmt-empty">
                    <div class="ad-cmt-empty-icon">💬</div>
                    <div style="font-size:14px;font-weight:800;color:var(--ink);margin-bottom:6px;">Jadilah yang pertama berkomentar</div>
                    <p style="font-size:13px;color:var(--faint);">Bagikan pendapat atau pertanyaanmu tentang artikel ini.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>{{-- /ad-card --}}
    {{-- Related Articles --}}
    @if($related->count() > 0)
    <div class="ad-related">
        <div class="ad-related-title">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
            Artikel Terkait
        </div>
        <div class="ad-related-grid">
            @foreach($related as $r)
            <a href="/artikel/{{ $r->slug }}" class="ad-rel-card">
                <div class="ad-rel-thumb">
                    @if($r->cover_image)
                    <img src="{{ asset($r->cover_image) }}" alt="{{ $r->title }}">
                    @else
                    <div class="ad-rel-no-thumb">📝</div>
                    @endif
                </div>
                <div class="ad-rel-body">
                    <div class="ad-rel-title">{{ $r->title }}</div>
                    <div class="ad-rel-author">
                        <img src="{{ $r->author->avatar ? asset($r->author->avatar) : asset('img/avatar_default.png') }}" alt="">
                        {{ $r->author->name }}
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>{{-- /ad-wrap --}}
{{-- Toast --}}
<div class="ad-toast" id="ad-toast"></div>
</div>{{-- /art-detail --}}
<script>
(function(){
    'use strict';
    /* Reading progress */
    const rp = document.getElementById('ad-rp');
    window.addEventListener('scroll', () => {
        const body = document.body, html = document.documentElement;
        const total = Math.max(body.scrollHeight, html.scrollHeight) - html.clientHeight;
        rp.style.width = Math.min(100, (window.scrollY / total) * 100) + '%';
    }, { passive:true });
    /* Gallery lightbox */
    @php
        $galleryData = $p->images->map(fn($i) => ['src' => asset($i->image_path), 'caption' => $i->caption ?? '']);
    @endphp
    const adImgs = @json($galleryData);
    let adCi = 0;
    const adLb = document.getElementById('ad-lightbox');
    const adLbImg = document.getElementById('ad-lb-img');
    const adLbCtr = document.getElementById('ad-lb-counter');
    function adUpd() { adLbImg.src = adImgs[adCi].src; adLbCtr.textContent = (adCi+1)+' / '+adImgs.length; }
    window.adOpenLb  = i => { adCi=i; adUpd(); adLb.classList.add('open'); document.body.style.overflow='hidden'; };
    window.adCloseLb = () => { adLb.classList.remove('open'); document.body.style.overflow=''; };
    window.adPrevImg = () => { adCi=(adCi-1+adImgs.length)%adImgs.length; adUpd(); };
    window.adNextImg = () => { adCi=(adCi+1)%adImgs.length; adUpd(); };
    document.addEventListener('keydown', e => {
        if(!adLb.classList.contains('open')) return;
        if(e.key==='ArrowLeft')  adPrevImg();
        if(e.key==='ArrowRight') adNextImg();
        if(e.key==='Escape')     adCloseLb();
    });
    /* Toast helper */
    function adToast(msg) {
        const t = document.getElementById('ad-toast');
        t.textContent = msg; t.classList.add('show');
        setTimeout(() => t.classList.remove('show'), 2200);
    }
    /* Like AJAX */
    window.adToggleLike = async function(btn) {
        const res = await fetch('/like/{{ $p->id }}', {
            method:'POST',
            headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json','X-Requested-With':'XMLHttpRequest'}
        });
        const d = await res.json();
        btn.classList.toggle('liked', d.liked);
        document.getElementById('ad-like-icon').textContent = d.liked ? '❤️' : '🤍';
        document.getElementById('ad-like-count').textContent = d.count;
        adToast(d.liked ? '❤️ Artikel disukai!' : 'Batal menyukai');
    };
    /* Bookmark AJAX */
    window.adToggleBookmark = async function(btn) {
        const res = await fetch('/bookmark/{{ $p->id }}', {
            method:'POST',
            headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json','X-Requested-With':'XMLHttpRequest'}
        });
        const d = await res.json();
        btn.classList.toggle('bookmarked', d.saved);
        document.getElementById('ad-bm-icon').textContent = d.saved ? '🔖' : '📌';
        document.getElementById('ad-bm-text').textContent = d.saved ? 'Tersimpan' : 'Simpan';
        adToast(d.saved ? '🔖 Disimpan ke bookmark!' : 'Dihapus dari bookmark');
    };
    /* Copy link */
    window.adCopyLink = function() {
        navigator.clipboard.writeText(window.location.href).then(() => adToast('🔗 Link disalin!'));
    };
    /* Scroll reveal */
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => { if(e.isIntersecting){ e.target.classList.add('on'); io.unobserve(e.target); } });
    }, { threshold:0.06, rootMargin:'0px 0px -20px 0px' });
    document.querySelectorAll('.art-detail .sr').forEach(el => io.observe(el));
})();
</script>
</x-layouts>
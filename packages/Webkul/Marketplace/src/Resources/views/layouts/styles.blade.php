<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

<style>
:root{--primary:#0f766e;--primary-600:#115e59;--primary-50:#f0fdfa;--primary-100:#ccfbf1;--primary-ink:#115e59;--on-primary:#fff;--link:#0f766e;--accent:#10b981;--heading:#1e293b;--header-bg:#1e293b;--utility-bg:#0f172a;--header-ink:#f8fafc;--header-ink-2:#cbd5e1;--header-line:#ffffff1f;--header-hover:#ffffff14;--logo-accent:#5eead4;--sidebar-bg:#0f172a;--sidebar-ink:#cbd5e1;--sidebar-ink-2:#94a3b8;--sidebar-ink-3:#94a3b8;--bg:#f8fafc;--card:#fff;--surface-2:#f8fafc;--row-hover:#f1f5f9;--text:#1e293b;--text-2:#475569;--text-3:#5b6b82;--border:#e2e8f0;--slate-100:#f1f5f9;--slate-200:#e2e8f0;--slate-300:#cbd5e1;--slate-400:#94a3b8;--slate-500:#64748b;--navy-700:#334155;--navy-900:#1e293b;--success:#047857;--success-50:#ecfdf5;--success-100:#d1fae5;--success-ink:#065f46;--warning:#b45309;--warning-50:#fffbeb;--warning-100:#fef3c7;--warning-ink:#92400e;--danger:#b91c1c;--danger-50:#fef2f2;--danger-100:#fee2e2;--danger-ink:#991b1b;--info:#0369a1;--info-50:#f0f9ff;--info-100:#e0f2fe;--info-ink:#075985;--violet:#6d28d9;--violet-50:#f5f3ff;--violet-100:#ede9fe;--violet-ink:#5b21b6;--orange:#c2410c;--orange-50:#fff7ed;--orange-100:#ffedd5;--orange-ink:#9a3412;--on-status:#fff;--overlay:#0f172a80;--focus:#0f766e;--radius-sm:8px;--radius:12px;--radius-lg:16px;--radius-pill:999px;--shadow-sm:none;--shadow:none;--shadow-hover:0 4px 14px #0f172a14;--shadow-lg:0 12px 32px #0f172a2e;--font:"Inter", ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;--font-head:"IBM Plex Sans", "Inter", ui-sans-serif, system-ui, sans-serif;--mono:"JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;--topbar-h:64px;--sidebar-w:248px;--lightningcss-light:initial;--lightningcss-dark: ;color-scheme:light}
[data-theme=dark]{--primary:#14b8a6;--primary-600:#2dd4bf;--primary-50:#0d2c2e;--primary-100:#134e4a;--primary-ink:#5eead4;--on-primary:#042f2e;--link:#5eead4;--accent:#34d399;--heading:#f1f5f9;--header-bg:#0b1220;--utility-bg:#060b16;--header-line:#ffffff1a;--sidebar-bg:#060b16;--bg:#0b1220;--card:#111a2c;--surface-2:#16213a;--row-hover:#1a2742;--text:#e2e8f0;--text-2:#cbd5e1;--text-3:#94a3b8;--border:#26334d;--slate-100:#1c2740;--slate-200:#2b3a57;--slate-300:#3b4c6d;--slate-400:#64748b;--slate-500:#94a3b8;--navy-700:#cbd5e1;--navy-900:#e2e8f0;--success:#34d399;--success-50:#0b2a21;--success-100:#14533d;--success-ink:#6ee7b7;--warning:#fbbf24;--warning-50:#2a2010;--warning-100:#4a3510;--warning-ink:#fcd34d;--danger:#f87171;--danger-50:#2c1517;--danger-100:#4c1d1f;--danger-ink:#fca5a5;--info:#38bdf8;--info-50:#0b2233;--info-100:#0c3a55;--info-ink:#7dd3fc;--violet:#a78bfa;--violet-50:#1f1838;--violet-100:#2e2457;--violet-ink:#c4b5fd;--orange:#fb923c;--orange-50:#2a1a0e;--orange-100:#4a2a12;--orange-ink:#fdba74;--on-status:#0b1220;--overlay:#020617b3;--focus:#5eead4;--shadow-hover:0 4px 14px #00000059;--shadow-lg:0 12px 32px #00000080;--lightningcss-light: ;--lightningcss-dark:initial;color-scheme:dark}
*{box-sizing:border-box}
html,body{height:100%}
body{font-family:var(--font);color:var(--text);background:var(--bg);-webkit-font-smoothing:antialiased;margin:0;font-size:15px;line-height:1.55}
a{color:var(--link);text-decoration:none}
a:hover{text-decoration:underline}
button{font-family:inherit}
h1,h2,h3,h4{line-height:1.25;font-family:var(--font-head);color:var(--heading);margin:0}
p{margin:0}
img{max-width:100%;display:block}
:focus-visible{outline:2px solid var(--focus);outline-offset:2px}
.sr-only{clip:rect(0 0 0 0);white-space:nowrap;border:0;width:1px;height:1px;margin:-1px;padding:0;position:absolute;overflow:hidden}
.skip-link{z-index:300;background:var(--primary);color:var(--on-primary);border-radius:var(--radius);padding:8px 12px;position:absolute;top:-40px;left:8px}
.skip-link:focus{top:8px}
.mono{font-family:var(--mono);font-variant-numeric:tabular-nums;letter-spacing:-.01em}
.num,.tnum{font-variant-numeric:tabular-nums}
.muted{color:var(--text-3)}
.small{font-size:13.5px}
.xs{font-size:12.5px}
.bold{font-weight:600}
.caps{text-transform:uppercase;letter-spacing:.06em;font-size:11.5px;font-weight:600}
.right{text-align:right}
.nowrap{white-space:nowrap}
.row{align-items:center;gap:8px;display:flex}
.row-between{justify-content:space-between;align-items:center;gap:12px;display:flex}
.col{flex-direction:column;gap:8px;display:flex}
.wrap{flex-wrap:wrap}
.grow{flex:1;min-width:0}
.stack-12>*+*{margin-top:12px}
.stack-16>*+*{margin-top:16px}
.stack-20>*+*{margin-top:20px}
.grid{gap:16px;display:grid}
.g-2{grid-template-columns:repeat(2,minmax(0,1fr))}
.g-3{grid-template-columns:repeat(3,minmax(0,1fr))}
.g-4{grid-template-columns:repeat(4,minmax(0,1fr))}
.g-6{grid-template-columns:repeat(6,minmax(0,1fr))}
@media (max-width:1100px){.g-6{grid-template-columns:repeat(3,1fr)}
.g-4{grid-template-columns:repeat(2,1fr)}
}
@media (max-width:720px){.g-2,.g-3,.g-4,.g-6{grid-template-columns:1fr}
}
.topbar{height:var(--topbar-h);background:var(--header-bg);color:var(--header-ink);z-index:40;border-bottom:1px solid var(--header-line);align-items:center;gap:14px;padding:0 18px;display:flex;position:sticky;top:0}
.topbar .divider{background:var(--header-line);width:1px;height:22px}
.logo{font-family:var(--font-head);letter-spacing:-.02em;color:var(--header-ink);white-space:nowrap;font-size:21px;font-weight:700}
.logo .accent{color:var(--logo-accent)}
.topbar .spacer{flex:1}
.icon-btn{border-radius:var(--radius);width:38px;height:38px;color:inherit;cursor:pointer;background:0 0;border:1px solid #0000;place-items:center;display:inline-grid;position:relative}
.icon-btn:hover{background:var(--header-hover)}
.icon-btn.light:hover{background:var(--slate-100)}
.icon-btn .dot{background:var(--danger);min-width:16px;height:16px;color:var(--on-status);border:2px solid var(--header-bg);border-radius:8px;place-items:center;padding:0 4px;font-size:10px;font-weight:700;display:grid;position:absolute;top:4px;right:4px}
.topbar-user{color:var(--header-ink-2);align-items:center;gap:8px;font-size:13px;display:flex}
.shell{min-height:calc(100vh - var(--topbar-h));display:flex}
.sidebar{width:var(--sidebar-w);background:var(--sidebar-bg);color:var(--sidebar-ink);top:var(--topbar-h);height:calc(100vh - var(--topbar-h));flex-direction:column;flex-shrink:0;gap:14px;padding:16px 12px;display:flex;position:sticky;overflow-y:auto}
.sb-brand{padding:4px 8px 0}
.sb-brand .logo{font-size:18px}
.sb-portal{letter-spacing:.14em;color:var(--logo-accent);margin-top:2px;font-size:11px;font-weight:700}
.sb-user{background:var(--header-hover);border:1px solid var(--header-line);border-radius:var(--radius);align-items:center;gap:10px;padding:10px;display:flex}
.sb-user .name{color:var(--header-ink);font-size:13.5px;font-weight:600;line-height:1.2}
.sb-user .meta{color:var(--sidebar-ink-2);text-overflow:ellipsis;white-space:nowrap;font-size:11.5px;overflow:hidden}
.sb-section{letter-spacing:.12em;color:var(--sidebar-ink-3);padding:6px 10px 2px;font-size:11px;font-weight:700}
.sb-nav{flex-direction:column;gap:2px;display:flex}
.sb-link{border-radius:var(--radius);color:var(--sidebar-ink);align-items:center;gap:10px;padding:8px 10px;font-size:14px;font-weight:500;display:flex;text-decoration:none!important}
.sb-link:hover{background:var(--header-hover);color:var(--header-ink)}
.sb-link.active{background:var(--primary);color:var(--on-primary)}
.sb-link.sub{padding-left:30px;font-size:13.5px}
.sb-link.locked{opacity:.45;cursor:not-allowed}
.sb-link .badge{background:var(--header-line);border-radius:var(--radius-sm);font-variant-numeric:tabular-nums;margin-left:auto;padding:0 7px;font-size:11px}
.sb-link.active .badge{background:#0000002e}
.sb-foot{color:var(--sidebar-ink-3);margin-top:auto;padding:0 8px;font-size:12px}
.content{flex:1;min-width:0;padding:22px 28px 48px}
.container{max-width:1080px;margin:0 auto}
.container.wide{max-width:none}
.scrim{display:none}
@media (max-width:900px){.menu-toggle{display:inline-grid}
.long{display:none!important}
.topbar,.topbar-inner{gap:8px;padding:0 10px}
.sidebar{left:0;top:var(--topbar-h);z-index:50;transition:transform .2s;position:fixed;transform:translate(-100%)}
.sidebar.open{box-shadow:var(--shadow-lg);transform:none}
.scrim.open{inset:var(--topbar-h) 0 0 0;background:var(--overlay);z-index:45;display:block;position:fixed}
.content{padding:16px 14px 40px}
}
.page-header{flex-wrap:wrap;align-items:flex-start;gap:14px;margin-bottom:20px;display:flex}
.page-header .ph-icon{border-radius:var(--radius);background:var(--primary-50);width:44px;height:44px;color:var(--primary-ink);border:1px solid var(--primary-100);flex-shrink:0;place-items:center;display:grid}
.page-header h1{letter-spacing:-.01em;font-size:24px;font-weight:600}
.page-header p{color:var(--text-3);margin-top:3px;font-size:14.5px}
.page-header .ph-actions{flex-wrap:wrap;align-items:center;gap:8px;margin-left:auto;display:flex}
.card{background:var(--card);border-radius:var(--radius-lg);border:1px solid var(--border)}
.card-pad{padding:22px}
.card-head{border-bottom:1px solid var(--border);flex-wrap:wrap;align-items:center;gap:10px;padding:18px 22px;display:flex}
.card-head h3{font-size:17px;font-weight:700}
.card-head .sub{color:var(--text-3);font-size:13px}
.card-body{padding:20px 22px}
.card-foot{border-top:1px solid var(--border);justify-content:flex-end;gap:8px;padding:12px 20px;display:flex}
.card.locked{opacity:.6;background:var(--surface-2)}
.card.locked .lock-hint{color:var(--text-3);font-size:12.5px;font-style:italic}
.kpi{align-items:flex-start;gap:14px;padding:16px 18px;display:flex}
.kpi .tile{border-radius:var(--radius);flex-shrink:0;place-items:center;width:42px;height:42px;display:grid}
.kpi .label{letter-spacing:.07em;color:var(--text-3);text-transform:uppercase;font-size:11.5px;font-weight:600}
.kpi .value{letter-spacing:-.02em;font-variant-numeric:tabular-nums;color:var(--heading);margin-top:2px;font-size:24px;font-weight:700;line-height:1.2}
.kpi .help{color:var(--text-3);margin-top:2px;font-size:12.5px}
.tone-indigo{background:var(--primary-50);color:var(--primary-ink)}
.tone-green{background:var(--success-50);color:var(--success-ink)}
.tone-amber{background:var(--warning-50);color:var(--warning-ink)}
.tone-red{background:var(--danger-50);color:var(--danger-ink)}
.tone-blue{background:var(--info-50);color:var(--info-ink)}
.tone-slate{background:var(--slate-100);color:var(--text-2)}
.tone-violet{background:var(--violet-50);color:var(--violet-ink)}
.btn{border-radius:var(--radius-pill);cursor:pointer;white-space:nowrap;border:1px solid #0000;justify-content:center;align-items:center;gap:7px;height:38px;padding:0 18px;font-size:14px;font-weight:600;transition:background .15s,border-color .15s,box-shadow .15s,color .15s;display:inline-flex;text-decoration:none!important}
.btn-primary{background:var(--primary);color:var(--on-primary)}
.btn-primary:hover{background:var(--primary-600)}
.btn-secondary{background:var(--slate-100);color:var(--text);border-color:var(--slate-200)}
.btn-secondary:hover{background:var(--slate-200)}
.btn-ghost{color:var(--text-2);background:0 0}
.btn-ghost:hover{background:var(--slate-100);color:var(--text)}
.btn-danger{background:var(--danger);color:var(--on-status)}
.btn-danger:hover{filter:brightness(.92)}
.btn-success{background:var(--success);color:var(--on-status)}
.btn-success:hover{filter:brightness(.92)}
.btn-warning{background:var(--warning);color:var(--on-status)}
.btn-outline-danger{background:var(--card);color:var(--danger);border-color:var(--danger-100)}
.btn-outline-danger:hover{background:var(--danger-50)}
.btn-sm{height:32px;padding:0 12px;font-size:13px}
.btn-xs{gap:4px;height:26px;padding:0 10px;font-size:12px}
.btn-lg{height:46px;padding:0 22px;font-size:15px}
.btn-block{width:100%}
.btn:disabled,.btn[aria-disabled=true]{opacity:.45;cursor:not-allowed;filter:none}
.field{flex-direction:column;gap:5px;display:flex}
.field label,.label{color:var(--text-2);font-size:13px;font-weight:600}
.field .hint{color:var(--text-3);font-size:12px}
.field .err,.err{color:var(--danger);font-size:12.5px}
.input,.select,.textarea{border:1px solid var(--slate-300);border-radius:var(--radius);background:var(--card);height:40px;color:var(--text);width:100%;padding:0 12px;font-family:inherit;font-size:14.5px;transition:border-color .12s,box-shadow .12s}
.textarea{resize:vertical;height:auto;min-height:88px;padding:10px 12px}
.input:focus,.select:focus,.textarea:focus{border-color:var(--primary);box-shadow:0 0 0 3px var(--primary-100);outline:none}
.input.invalid,.select.invalid,.textarea.invalid{border-color:var(--danger)}
.input:disabled,.select:disabled{background:var(--slate-100);color:var(--text-3)}
.input-group{gap:8px;display:flex}
.input-icon{position:relative}
.input-icon svg{color:var(--slate-500);position:absolute;top:50%;left:11px;transform:translateY(-50%)}
.input-icon .input{padding-left:34px}
.check{cursor:pointer;align-items:flex-start;gap:8px;font-size:14px;display:flex}
.check input{accent-color:var(--primary);margin-top:3px}
input[type=checkbox],input[type=radio],input[type=range]{accent-color:var(--primary)}
.otp-boxes{justify-content:center;gap:8px;display:flex}
.otp-boxes input{text-align:center;width:46px;height:52px;font-size:20px;font-family:var(--mono);border:1px solid var(--slate-300);border-radius:var(--radius);background:var(--card);color:var(--text)}
.otp-boxes input:focus{border-color:var(--primary);box-shadow:0 0 0 3px var(--primary-100);outline:none}
.tabs{background:var(--card);border:1px solid var(--border);border-radius:var(--radius-pill);flex-wrap:wrap;gap:2px;padding:3px;display:inline-flex}
.tabs.block{display:flex}
.tab{border-radius:var(--radius-pill);color:var(--text-2);cursor:pointer;background:0 0;border:0;align-items:center;gap:7px;padding:7px 14px;font-size:14px;font-weight:600;transition:background .15s,color .15s;display:inline-flex}
.tab:hover{background:var(--slate-100);color:var(--text)}
.tab.active{background:var(--primary);color:var(--on-primary)}
.tab .count{border-radius:var(--radius-pill);background:var(--slate-100);color:var(--text-2);font-variant-numeric:tabular-nums;padding:0 7px;font-size:11.5px}
.tab.active .count{color:var(--on-primary);background:#0000002e}
.tab:disabled{opacity:.5;cursor:not-allowed}
.pill{border-radius:var(--radius-pill);white-space:nowrap;border:1px solid #0000;align-items:center;gap:4px;padding:1px 9px;font-size:12px;font-weight:600;line-height:1.55;display:inline-flex}
.pill.green{background:var(--success-50);color:var(--success-ink);border-color:var(--success-100)}
.pill.amber{background:var(--warning-50);color:var(--warning-ink);border-color:var(--warning-100)}
.pill.red{background:var(--danger-50);color:var(--danger-ink);border-color:var(--danger-100)}
.pill.blue{background:var(--info-50);color:var(--info-ink);border-color:var(--info-100)}
.pill.grey{background:var(--slate-100);color:var(--text-2);border-color:var(--slate-200)}
.pill.indigo{background:var(--primary-50);color:var(--primary-ink);border-color:var(--primary-100)}
.pill.violet{background:var(--violet-50);color:var(--violet-ink);border-color:var(--violet-100)}
.pill.orange{background:var(--orange-50);color:var(--orange-ink);border-color:var(--orange-100)}
.pill.solid-orange{background:var(--orange);color:var(--on-status)}
.pill.dark{background:var(--heading);color:var(--card)}
.pill.strong{letter-spacing:.05em;font-size:11px;font-weight:700}
.banner{border-radius:var(--radius);border:1px solid;flex-wrap:wrap;align-items:flex-start;gap:12px;padding:12px 16px;font-size:14px;display:flex}
.banner .b-icon{flex-shrink:0;margin-top:2px}
.banner b{font-weight:700}
.banner .b-actions{align-items:center;gap:8px;margin-left:auto;display:flex}
.banner.info{background:var(--info-50);border-color:var(--info-100);color:var(--info-ink)}
.banner.warning{background:var(--warning-50);border-color:var(--warning-100);color:var(--warning-ink)}
.banner.danger{background:var(--danger-50);border-color:var(--danger-100);color:var(--danger-ink)}
.banner.success{background:var(--success-50);border-color:var(--success-100);color:var(--success-ink)}
.table-wrap{overflow-x:auto}
table.tbl{border-collapse:collapse;width:100%;font-size:14px}
.tbl th{text-align:left;letter-spacing:.06em;text-transform:uppercase;color:var(--text-3);background:var(--surface-2);border-bottom:1px solid var(--border);white-space:nowrap;padding:9px 12px;font-size:11.5px;font-weight:600}
.tbl td{border-bottom:1px solid var(--border);vertical-align:middle;padding:9px 12px}
.tbl tr:last-child td{border-bottom:0}
.tbl tbody tr:hover{background:var(--row-hover)}
.tbl tr.clickable{cursor:pointer}
.tbl .t-name{color:var(--text);font-weight:600}
.tbl .t-sub{color:var(--text-3);font-size:12.5px}
.tbl .num{text-align:right;font-family:var(--mono);font-variant-numeric:tabular-nums;white-space:nowrap}
.empty{text-align:center;color:var(--text-3);padding:40px 20px}
.empty .e-icon{border-radius:var(--radius);background:var(--slate-100);width:54px;height:54px;color:var(--slate-500);place-items:center;margin:0 auto 12px;display:grid}
.empty h4{color:var(--text);margin-bottom:4px;font-size:15px}
.auth-page{background:var(--bg);grid-template-columns:1.05fr 1fr;min-height:100vh;display:grid}
.auth-hero{background:var(--header-bg);color:var(--header-ink);flex-direction:column;gap:26px;padding:40px 48px;display:flex}
.auth-hero h2{letter-spacing:-.02em;max-width:480px;color:var(--header-ink);font-size:34px;font-weight:600;line-height:1.15}
.auth-hero h2 em{color:var(--logo-accent);font-style:normal}
.auth-hero p.lead{color:var(--header-ink-2);max-width:440px;font-size:15px}
.auth-feature{color:var(--header-ink-2);align-items:flex-start;gap:12px;font-size:14px;display:flex}
.auth-feature .af-icon{border-radius:var(--radius);background:var(--header-hover);width:36px;height:36px;color:var(--logo-accent);flex-shrink:0;place-items:center;display:grid}
.auth-feature b{color:var(--header-ink);display:block}
.auth-panel{justify-content:center;align-items:center;padding:32px 20px;display:flex}
.auth-card{width:100%;max-width:440px}
.auth-card h1{letter-spacing:-.01em;font-size:24px;font-weight:600}
.demo-creds{border:1px dashed var(--primary-100);background:var(--primary-50);border-radius:var(--radius);padding:10px}
.demo-row{border-radius:var(--radius-sm);cursor:pointer;text-align:left;width:100%;color:var(--text);background:0 0;border:0;align-items:center;gap:10px;padding:7px 8px;font-size:12.5px;display:flex}
.demo-row:hover{background:var(--card)}
.demo-row .role{width:80px;color:var(--primary-ink);font-weight:700}
@media (max-width:900px){.auth-page{grid-template-columns:1fr}
.auth-hero{gap:16px;padding:24px}
.auth-hero h2{font-size:24px}
.auth-hero .features{display:none}
}
.stepper{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);grid-template-columns:repeat(3,1fr);gap:4px;padding:4px;display:grid}
.step{text-align:left;border-radius:var(--radius-sm);cursor:pointer;color:var(--text-2);background:0 0;border:0;align-items:center;gap:10px;padding:10px 12px;font-family:inherit;display:flex}
.step:hover:not(:disabled){background:var(--slate-100)}
.step:disabled{opacity:.5;cursor:not-allowed}
.step-num{border-radius:var(--radius-sm);background:var(--slate-100);width:30px;height:30px;font-family:var(--mono);flex-shrink:0;place-items:center;font-size:13px;font-weight:600;display:grid}
.step-k{letter-spacing:.08em;text-transform:uppercase;color:var(--text-3);font-size:11px;font-weight:700;display:block}
.step-l{font-size:14px;font-weight:600;display:block}
.step.done .step-num{background:var(--success-50);color:var(--success-ink)}
.step.active{background:var(--primary);color:var(--on-primary)}
.step.active .step-k{color:var(--on-primary);opacity:.8}
.step.active .step-num{color:var(--on-primary);background:#0000002e}
@media (max-width:720px){.stepper{grid-template-columns:1fr}
}
.kgrid .hero{grid-row:span 2;display:flex}
.kgrid .hero>.stat{flex:1}
@media (max-width:1100px){.kgrid{grid-template-columns:repeat(2,minmax(0,1fr))}
.kgrid .hero{grid-area:auto/span 2}
}
@media (max-width:560px){.kgrid{grid-template-columns:minmax(0,1fr)}
.kgrid .hero{grid-column:auto}
}
.stat{background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);flex-direction:column;gap:6px;padding:20px 22px;transition:border-color .15s;display:flex}
.stat-top{justify-content:space-between;align-items:center;gap:8px;display:flex}
.stat-label{letter-spacing:.08em;text-transform:uppercase;color:var(--text-3);font-size:12px;font-weight:700}
.stat-icon{color:var(--text-3)}
.stat-value{letter-spacing:-.02em;color:var(--heading);font-variant-numeric:tabular-nums;margin-top:auto;font-size:32px;font-weight:800;line-height:1.1}
.stat-cap{color:var(--text-3);font-size:13.5px}
.stat.attn-red{border-color:var(--danger-100)}
.stat.attn-red .stat-label,.stat.attn-red .stat-value,.stat.attn-red .stat-icon{color:var(--danger-ink)}
.stat.attn-amber{border-color:var(--warning-100)}
.stat.attn-amber .stat-label,.stat.attn-amber .stat-value,.stat.attn-amber .stat-icon{color:var(--warning-ink)}
.stat.hero{gap:10px;padding:22px 24px}
.stat.hero .stat-value{font-size:40px}
.icon-chip{border-radius:var(--radius);background:var(--primary-50);width:34px;height:34px;color:var(--primary-ink);place-items:center;display:grid}
.trend{white-space:nowrap;border-radius:var(--radius-pill);font-variant-numeric:tabular-nums;align-items:center;gap:4px;padding:3px 10px;font-size:12.5px;font-weight:700;display:inline-flex}
.trend.up{background:var(--success-50);color:var(--success-ink)}
.trend.down{background:var(--danger-50);color:var(--danger-ink)}
.hero-bottom{flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:16px;margin-top:auto;display:flex}
.stat{min-width:0}
.segbar{gap:4px;margin-top:4px;display:flex}
.segbar span{border-radius:var(--radius-pill);background:var(--slate-200);flex:1;height:8px}
.segbar span.on{background:var(--primary)}
.segbar span.warn{background:var(--warning)}
.segbar span.bad{background:var(--danger)}
.fchips{flex-wrap:wrap;gap:6px;display:flex}
.fchip{border-radius:var(--radius-pill);border:1px solid var(--border);background:var(--card);height:32px;color:var(--text-2);font:inherit;cursor:pointer;align-items:center;gap:6px;padding:0 12px;font-size:13px;font-weight:600;transition:background .15s,color .15s,border-color .15s;display:inline-flex}
.fchip:hover{background:var(--slate-100);color:var(--text)}
.fchip[aria-pressed=true]{background:var(--heading);border-color:var(--heading);color:var(--card)}
.fchip .n{font-family:var(--mono);border-radius:var(--radius-pill);background:var(--slate-100);color:var(--text-2);padding:0 6px;font-size:11.5px}
.fchip[aria-pressed=true] .n{color:inherit;background:#ffffff2e}
.split{grid-template-columns:minmax(0,48fr) minmax(0,52fr);align-items:start;gap:18px;display:grid}
@media (max-width:1023px){.split{grid-template-columns:minmax(0,1fr)}
}
.kcard{background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:22px}
.kcard-head{flex-wrap:wrap;align-items:center;gap:10px;margin-bottom:14px;display:flex}
.kcard-head h2{letter-spacing:-.01em;font-size:20px;font-weight:700;font-family:var(--font)}
.count-pill{border-radius:var(--radius-pill);background:var(--slate-100);min-width:26px;height:24px;color:var(--text-2);font-variant-numeric:tabular-nums;place-items:center;padding:0 8px;font-size:12.5px;font-weight:700;display:inline-grid}
.view-all{color:var(--primary-ink);align-items:center;gap:4px;margin-left:auto;font-size:14px;font-weight:600;display:inline-flex}
.arow{border-radius:var(--radius);background:var(--surface-2);border:1px solid #0000;align-items:center;gap:12px;padding:12px 14px;transition:border-color .15s,background .15s;display:flex}
.arow+.arow{margin-top:8px}
.arow:hover{border-color:var(--border)}
@media (max-width:560px){.arow{flex-wrap:wrap}
.arow>.grow{flex:calc(100% - 52px)}
.arow>.btn{margin-left:50px}
.arow-sub{white-space:normal}
}
.arow.critical{border-color:var(--danger-100);background:var(--danger-50)}
.arow-icon{border-radius:var(--radius);flex-shrink:0;place-items:center;width:38px;height:38px;display:grid}
.arow-title{color:var(--heading);font-size:14.5px;font-weight:700}
.arow-sub{color:var(--text-3);text-overflow:ellipsis;white-space:nowrap;font-size:13px;overflow:hidden}
.mono-id{font-family:var(--mono);color:var(--text-3);letter-spacing:-.01em;font-size:.86em;font-weight:500}
.mono-id.strong{color:var(--heading);font-size:.92em;font-weight:700}
.dtable{border-collapse:collapse;width:100%;font-size:14px}
.dtable th{text-align:left;letter-spacing:.08em;text-transform:uppercase;color:var(--text-3);border-bottom:1px solid var(--border);padding:8px 10px;font-size:11.5px;font-weight:700}
.dtable td{border-bottom:1px solid var(--border);vertical-align:middle;padding:12px 10px}
.dtable tr:last-child td{border-bottom:0}
.th-sort{font:inherit;color:inherit;text-transform:inherit;letter-spacing:inherit;cursor:pointer;background:0 0;border:0;align-items:center;gap:4px;padding:0;display:inline-flex}
.th-sort:hover{color:var(--text)}
.th-sort[aria-sort=ascending],.th-sort[aria-sort=descending]{color:var(--primary-ink)}
.spec-table td:first-child{color:var(--text-3);width:40%}
.overlay{background:var(--overlay);z-index:100;place-items:center;padding:20px;animation:.12s fade;display:grid;position:fixed;inset:0}
.modal{background:var(--card);color:var(--text);border-radius:var(--radius-lg);width:100%;max-width:540px;max-height:calc(100vh - 40px);box-shadow:var(--shadow-lg);border:1px solid var(--border);flex-direction:column;animation:.14s pop;display:flex}
.modal.lg{max-width:780px}
.modal-head{border-bottom:1px solid var(--border);align-items:center;gap:10px;padding:16px 20px;display:flex}
.modal-head h3{font-size:16px;font-weight:600}
.modal-body{padding:18px 20px;overflow-y:auto}
.modal-foot{border-top:1px solid var(--border);flex-wrap:wrap;justify-content:flex-end;gap:8px;padding:12px 20px;display:flex}
.drawer-overlay{background:var(--overlay);z-index:100;animation:.12s fade;position:fixed;inset:0}
.drawer{background:var(--card);width:min(460px,100vw);color:var(--text);z-index:101;box-shadow:var(--shadow-lg);flex-direction:column;animation:.18s slide;display:flex;position:fixed;top:0;bottom:0;right:0}
@keyframes fade{0%{opacity:0}
}
@keyframes pop{0%{opacity:0;transform:translateY(8px)scale(.98)}
}
.toasts{z-index:200;flex-direction:column;gap:8px;display:flex;position:fixed;bottom:20px;right:20px}
.toast{background:var(--header-bg);min-width:280px;max-width:380px;color:var(--header-ink);border-radius:var(--radius);box-shadow:var(--shadow-lg);border:1px solid var(--header-line);align-items:flex-start;gap:10px;padding:12px 14px;font-size:14px;animation:.15s pop;display:flex}
.toast .t-title{font-weight:600}
.ic{display:inline-block;flex-shrink:0;vertical-align:middle}
.menu-toggle{display:none;color:inherit}
.topbar form{margin:0}
.theme-btn{color:var(--header-ink-2)}
.progress{background:var(--slate-200);border-radius:var(--radius-pill);height:8px;overflow:hidden}
.progress span{background:var(--primary);display:block;height:100%;border-radius:inherit;transition:width .3s}
.checklist{display:flex;flex-direction:column;gap:8px}
.check-row{display:flex;align-items:center;gap:14px;padding:14px 16px;border:1px solid var(--border);border-radius:var(--radius);background:var(--card)}
.check-row .num{width:32px;height:32px;border-radius:var(--radius-sm);display:grid;place-items:center;background:var(--slate-100);font-family:var(--mono);font-weight:600;font-size:13px;flex-shrink:0}
.check-row.done .num{background:var(--success-50);color:var(--success-ink)}
.check-row.in_progress .num{background:var(--warning-50);color:var(--warning-ink)}
.check-row.locked{opacity:.6;background:var(--surface-2)}
.check-row .title{font-weight:600;color:var(--heading)}
.check-row .desc{font-size:13px;color:var(--text-3)}
.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.form-grid .span-2{grid-column:span 2}
@media (max-width:720px){.form-grid{grid-template-columns:1fr}.form-grid .span-2{grid-column:auto}}
.chips{display:flex;flex-wrap:wrap;gap:8px}
.chip-check{display:inline-flex;align-items:center;gap:6px;border:1px solid var(--border);border-radius:var(--radius-pill);padding:6px 12px;font-size:13.5px;font-weight:500;cursor:pointer;background:var(--card)}
.chip-check:has(input:checked){background:var(--primary-50);border-color:var(--primary);color:var(--primary-ink)}
.chip-check input{margin:0}
.doc-row{display:flex;align-items:center;gap:14px;padding:16px 22px;border-bottom:1px solid var(--border);flex-wrap:wrap}
.doc-row:last-child{border-bottom:0}
.doc-row .doc-main{flex:1;min-width:220px}
.doc-row form.inline{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.doc-row input[type=file]{font-size:13px;max-width:230px}
.reject-box{display:flex;gap:6px;align-items:center}
.reject-box .input{height:32px;font-size:13px;width:220px}
details.reveal>summary{list-style:none;cursor:pointer}
details.reveal>summary::-webkit-details-marker{display:none}
details.reveal[open]>summary{margin-bottom:10px}
.flash-stack{display:flex;flex-direction:column;gap:10px;margin-bottom:16px}
.pager{display:flex;gap:6px;justify-content:flex-end;padding:12px 16px;align-items:center}
.otp-input{letter-spacing:.5em;text-align:center;font-family:var(--mono);font-size:20px;height:50px}
.verify-card{border:1px solid var(--border);border-radius:var(--radius);padding:16px;background:var(--card)}
.verify-card.ok{border-color:var(--success-100);background:var(--success-50)}
.kgrid{display:grid;gap:16px}
@media (min-width:1101px){.kgrid{grid-template-columns:repeat(4,minmax(0,1fr))}}
.err-list{margin:0;padding-left:18px}
@media (min-width:1024px){.split.wide-left{grid-template-columns:minmax(0,62fr) minmax(0,38fr)}}
.kv{grid-template-columns:180px 1fr;gap:8px 14px;font-size:14px;display:grid;margin:0}
.kv dt{color:var(--text-3)}
.kv dd{margin:0;font-weight:500;min-width:0;overflow-wrap:anywhere}
@media (max-width:560px){.kv{grid-template-columns:1fr}.kv dd{margin-bottom:6px}}
.crumbs{color:var(--text-3);flex-wrap:wrap;align-items:center;gap:4px;margin-bottom:12px;font-size:13px;display:flex}
.crumbs a{color:var(--text-2)}
.crumbs [aria-current]{color:var(--text);font-weight:500}
.banner>div:not(.b-actions){flex:1;min-width:0}
.thumb{width:40px;height:40px;border-radius:var(--radius-sm);object-fit:cover;border:1px solid var(--border);flex-shrink:0}
.thumb-empty{display:grid;place-items:center;background:var(--slate-100);color:var(--slate-500)}
.photo-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:12px}
.photo-tile{display:flex;flex-direction:column;gap:6px}
.photo-tile img{width:100%;aspect-ratio:1;object-fit:cover;border-radius:var(--radius);border:1px solid var(--border)}
.tier-table td{padding:6px 8px}
.tier-table .input{height:36px}
.dropzone input[type=file]{font-size:13px}
</style>

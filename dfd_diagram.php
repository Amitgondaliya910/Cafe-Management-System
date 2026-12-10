<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CafePremium – DFD Documentation</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
    :root{--p:#c49a6c;--pd:#8b5a2b;--a:#d4a373;--bg:#0f0f0f;--s:#1a1a1a;--s2:#242424;--b:#333;--t:#f0e8dc;--m:#9a8878;--w:#fff;--gr:#4caf50;--bl:#2196f3;--pu:#9c27b0;--or:#ff9800;--re:#f44336;--cy:#00bcd4;}
    .lm{--bg:#f5f0eb;--s:#fff;--s2:#f0e8dc;--b:#ddd;--t:#2c1810;--m:#8b6f5e;}
    *{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'Outfit',sans-serif;background:var(--bg);color:var(--t);min-height:100vh;transition:background .3s,color .3s;}
    .topnav{background:linear-gradient(135deg,#1a1a1a,#2d1f0e);border-bottom:2px solid var(--p);padding:14px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:0 4px 24px rgba(0,0,0,.5);}
    .brand{display:flex;align-items:center;gap:12px;text-decoration:none;}
    .bicon{width:40px;height:40px;background:linear-gradient(135deg,var(--p),var(--pd));border-radius:10px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(196,154,108,.3);}
    .bicon i{color:#fff;font-size:1.1rem;}
    .btitle{font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:700;color:#fff;}
    .btitle span{color:var(--a);}
    .navact{display:flex;gap:10px;align-items:center;}
    .bnav{padding:8px 16px;border-radius:25px;border:1.5px solid var(--p);color:var(--p);background:transparent;font-weight:600;cursor:pointer;transition:all .2s;font-size:.85rem;text-decoration:none;display:flex;align-items:center;gap:6px;font-family:'Outfit',sans-serif;}
    .bnav:hover{background:var(--p);color:#fff;}
    .bnavp{background:linear-gradient(135deg,var(--p),var(--pd));color:#fff;border-color:transparent;}
    .bnavp:hover{opacity:.9;color:#fff;}
    .hero{background:linear-gradient(135deg,#1a0d05,#2d1f0e 50%,#1a1a1a);padding:60px 28px 48px;text-align:center;border-bottom:1px solid var(--b);position:relative;overflow:hidden;}
    .hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 50% 0%,rgba(196,154,108,.15),transparent 70%);}
    .hbadge{display:inline-flex;align-items:center;gap:8px;background:rgba(196,154,108,.15);border:1px solid rgba(196,154,108,.4);border-radius:25px;padding:6px 18px;font-size:.8rem;color:var(--a);font-weight:600;margin-bottom:20px;text-transform:uppercase;letter-spacing:1px;}
    .hero h1{font-family:'Playfair Display',serif;font-size:clamp(2rem,5vw,3.2rem);color:#fff;font-weight:700;margin-bottom:14px;position:relative;}
    .hero h1 span{color:var(--a);}
    .hero p{color:var(--m);font-size:1.05rem;max-width:640px;margin:0 auto 28px;}
    .hstats{display:flex;justify-content:center;gap:32px;flex-wrap:wrap;position:relative;}
    .sc{background:rgba(255,255,255,.05);border:1px solid rgba(196,154,108,.2);border-radius:12px;padding:14px 24px;text-align:center;min-width:100px;}
    .sc .n{font-size:1.6rem;font-weight:800;color:var(--a);}
    .sc .l{font-size:.75rem;color:var(--m);text-transform:uppercase;letter-spacing:1px;}
    .tabbar{background:var(--s);border-bottom:1px solid var(--b);display:flex;overflow-x:auto;position:sticky;top:70px;z-index:90;scrollbar-width:none;}
    .tabbar::-webkit-scrollbar{display:none;}
    .tbtn{padding:16px 28px;border:none;background:transparent;color:var(--m);font-weight:600;font-size:.9rem;cursor:pointer;border-bottom:3px solid transparent;white-space:nowrap;transition:all .2s;display:flex;align-items:center;gap:8px;font-family:'Outfit',sans-serif;}
    .tbtn:hover{color:var(--p);background:rgba(196,154,108,.05);}
    .tbtn.act{color:var(--p);border-bottom-color:var(--p);background:rgba(196,154,108,.08);}
    .tc{display:none;}
    .tc.act{display:block;}
    .sw{max-width:1300px;margin:0 auto;padding:40px 24px;}
    .sh{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:28px;flex-wrap:wrap;}
    .st{font-size:1.6rem;font-weight:700;color:#fff;}
    .ss{color:var(--m);font-size:.95rem;margin-top:4px;}
    .lb{padding:4px 14px;border-radius:20px;font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;}
    .lb0{background:rgba(33,150,243,.2);color:var(--bl);border:1px solid rgba(33,150,243,.4);}
    .lb1{background:rgba(76,175,80,.2);color:var(--gr);border:1px solid rgba(76,175,80,.4);}
    .lb2{background:rgba(156,39,176,.2);color:var(--pu);border:1px solid rgba(156,39,176,.4);}
    .dw{background:var(--s);border:1px solid var(--b);border-radius:16px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,.4);margin-bottom:32px;}
    .dtb{background:var(--s2);border-bottom:1px solid var(--b);padding:10px 16px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;}
    .dtb span{font-size:.82rem;color:var(--m);font-weight:600;margin-right:4px;}
    .toob{padding:6px 14px;border-radius:8px;border:1px solid var(--b);background:var(--s);color:var(--t);font-size:.8rem;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:6px;font-family:'Outfit',sans-serif;}
    .toob:hover{border-color:var(--p);color:var(--p);}
    .zdsp{background:var(--s2);border:1px solid var(--b);border-radius:6px;padding:5px 12px;font-size:.8rem;color:var(--a);font-weight:700;min-width:58px;text-align:center;}
    .dca{width:100%;height:620px;overflow:hidden;cursor:grab;position:relative;background:radial-gradient(circle,rgba(196,154,108,.05) 1px,transparent 1px);background-size:32px 32px;}
    .dca:active{cursor:grabbing;}
    .dsvg{position:absolute;top:0;left:0;transform-origin:0 0;user-select:none;}
    .leg{display:flex;gap:20px;flex-wrap:wrap;background:var(--s2);border-top:1px solid var(--b);padding:12px 20px;}
    .li{display:flex;align-items:center;gap:8px;font-size:.8rem;color:var(--m);}
    .ld{width:16px;height:16px;border-radius:4px;flex-shrink:0;}
    .ig{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:18px;margin-bottom:32px;}
    .ic{background:var(--s);border:1px solid var(--b);border-radius:14px;padding:20px;position:relative;overflow:hidden;transition:border-color .2s,box-shadow .2s;}
    .ic:hover{border-color:var(--p);box-shadow:0 4px 20px rgba(196,154,108,.15);}
    .ici{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;margin-bottom:14px;}
    .ic h4{font-size:1rem;font-weight:700;color:#fff;margin-bottom:6px;}
    .ic p{font-size:.83rem;color:var(--m);line-height:1.55;}
    .cg{position:absolute;top:-20px;right:-20px;width:80px;height:80px;border-radius:50%;filter:blur(30px);opacity:.3;pointer-events:none;}
    .ftw{background:var(--s);border:1px solid var(--b);border-radius:14px;overflow:hidden;margin-bottom:32px;}
    .ftw h4{padding:16px 20px;font-size:1rem;font-weight:700;border-bottom:1px solid var(--b);color:#fff;background:var(--s2);margin:0;}
    .ft{width:100%;border-collapse:collapse;}
    .ft th{background:var(--s2);padding:12px 16px;font-size:.8rem;text-transform:uppercase;letter-spacing:1px;color:var(--m);text-align:left;border-bottom:1px solid var(--b);}
    .ft td{padding:12px 16px;font-size:.85rem;color:var(--t);border-bottom:1px solid rgba(255,255,255,.05);}
    .ft tr:last-child td{border-bottom:none;}
    .ft tr:hover td{background:rgba(196,154,108,.05);}
    .tag{display:inline-block;padding:2px 10px;border-radius:12px;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;}
    .ti{background:rgba(76,175,80,.2);color:var(--gr);}
    .to{background:rgba(33,150,243,.2);color:var(--bl);}
    .tb2{background:rgba(196,154,108,.2);color:var(--a);}
    @media(max-width:600px){.topnav{flex-wrap:wrap;gap:10px;}.hero h1{font-size:1.8rem;}.dca{height:420px;}.tbtn{padding:12px 18px;font-size:.82rem;}}
    </style>
</head>
<body>

<nav class="topnav">
    <a href="index.php" class="brand">
        <div class="bicon"><i class="fa-solid fa-mug-hot"></i></div>
        <span class="btitle">Cafe<span>Premium</span></span>
    </a>
    <div class="navact">
        <button class="bnav" id="modeBtn" onclick="toggleMode()"><i class="fa-solid fa-moon"></i> Dark/Light</button>
        <button class="bnav bnavp" onclick="exportAll()"><i class="fa-solid fa-download"></i> Export All SVG</button>
        <a href="index.php" class="bnav"><i class="fa-solid fa-house"></i> Home</a>
    </div>
</nav>

<div class="hero">
    <div class="hbadge"><i class="fa-solid fa-diagram-project"></i> System Documentation</div>
    <h1>Data Flow Diagram<br><span>CafePremium Management System</span></h1>
    <p>Interactive 2D DFD showing how data moves through every module — from customer ordering to admin analytics. Drag to pan, scroll to zoom.</p>
    <div class="hstats">
        <div class="sc"><div class="n">3</div><div class="l">DFD Levels</div></div>
        <div class="sc"><div class="n">4</div><div class="l">User Roles</div></div>
        <div class="sc"><div class="n">8</div><div class="l">Processes</div></div>
        <div class="sc"><div class="n">6</div><div class="l">Data Stores</div></div>
        <div class="sc"><div class="n">24+</div><div class="l">Data Flows</div></div>
    </div>
</div>

<div class="tabbar">
    <button class="tbtn act" onclick="sw('l0',this)"><i class="fa-solid fa-circle"></i> Level 0 – Context</button>
    <button class="tbtn" onclick="sw('l1',this)"><i class="fa-solid fa-circle-half-stroke"></i> Level 1 – Processes</button>
    <button class="tbtn" onclick="sw('l2',this)"><i class="fa-solid fa-circle-dot"></i> Level 2 – Sub Processes</button>
    <button class="tbtn" onclick="sw('dd',this)"><i class="fa-solid fa-table"></i> Data Dictionary</button>
    <button class="tbtn" onclick="sw('ov',this)"><i class="fa-solid fa-book-open"></i> Documentation</button>
</div>

<!-- ===== LEVEL 0 ===== -->
<div class="tc act" id="tc-l0"><div class="sw">
    <div class="sh"><div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;"><span class="lb lb0">Level 0</span></div>
        <div class="st">Context Diagram (DFD Level 0)</div>
        <div class="ss">High-level view: 4 external entities interact with the CafePremium system as a single process.</div>
    </div></div>
    <div class="dw">
        <div class="dtb"><span>Tools:</span>
            <button class="toob" onclick="zi('d0')"><i class="fa-solid fa-magnifying-glass-plus"></i> Zoom In</button>
            <button class="toob" onclick="zo('d0')"><i class="fa-solid fa-magnifying-glass-minus"></i> Zoom Out</button>
            <button class="toob" onclick="fit('d0')"><i class="fa-solid fa-expand"></i> Fit</button>
            <div class="zdsp" id="zd-d0">100%</div>
            <button class="toob" onclick="exp('d0')"><i class="fa-solid fa-download"></i> Save SVG</button>
        </div>
        <div class="dca" id="cv-d0">
<svg id="d0" class="dsvg" width="1200" height="600" xmlns="http://www.w3.org/2000/svg">
<defs>
<marker id="ar0" markerWidth="10" markerHeight="7" refX="9" refY="3.5" orient="auto"><polygon points="0 0,10 3.5,0 7" fill="#c49a6c"/></marker>
<marker id="ag0" markerWidth="10" markerHeight="7" refX="9" refY="3.5" orient="auto"><polygon points="0 0,10 3.5,0 7" fill="#4caf50"/></marker>
</defs>
<!-- Central process circle (flat 2D) -->
<circle cx="600" cy="300" r="120" fill="#1a2e1a" stroke="#4caf50" stroke-width="2.5"/>
<text x="600" y="288" text-anchor="middle" fill="#fff" font-size="17" font-weight="700" font-family="Outfit,sans-serif">CafePremium</text>
<text x="600" y="309" text-anchor="middle" fill="#4caf50" font-size="13" font-family="Outfit,sans-serif">Management System</text>
<text x="600" y="330" text-anchor="middle" fill="#aaa" font-size="11" font-family="Outfit,sans-serif">Process 0</text>
<!-- E1 Customer (flat rectangle, no rounded corners) -->
<rect x="30" y="240" width="148" height="108" fill="#0d2040" stroke="#2196f3" stroke-width="2"/>
<text x="104" y="284" text-anchor="middle" fill="#fff" font-size="14" font-weight="700" font-family="Outfit,sans-serif">Customer</text>
<text x="104" y="303" text-anchor="middle" fill="#7eb8f7" font-size="11" font-family="Outfit,sans-serif">External Entity</text>
<text x="104" y="322" text-anchor="middle" fill="#aaa" font-size="11" font-family="Outfit,sans-serif">E1</text>
<!-- E2 Admin (flat rectangle) -->
<rect x="474" y="30" width="148" height="100" fill="#0d2040" stroke="#2196f3" stroke-width="2"/>
<text x="548" y="72" text-anchor="middle" fill="#fff" font-size="14" font-weight="700" font-family="Outfit,sans-serif">Admin</text>
<text x="548" y="91" text-anchor="middle" fill="#7eb8f7" font-size="11" font-family="Outfit,sans-serif">External Entity</text>
<text x="548" y="110" text-anchor="middle" fill="#aaa" font-size="11" font-family="Outfit,sans-serif">E2</text>
<!-- E3 Staff (flat rectangle) -->
<rect x="474" y="468" width="148" height="100" fill="#0d2040" stroke="#2196f3" stroke-width="2"/>
<text x="548" y="510" text-anchor="middle" fill="#fff" font-size="14" font-weight="700" font-family="Outfit,sans-serif">Staff</text>
<text x="548" y="529" text-anchor="middle" fill="#7eb8f7" font-size="11" font-family="Outfit,sans-serif">External Entity</text>
<text x="548" y="548" text-anchor="middle" fill="#aaa" font-size="11" font-family="Outfit,sans-serif">E3</text>
<!-- E4 Payment Gateway (flat rectangle) -->
<rect x="1022" y="238" width="148" height="108" fill="#0d2040" stroke="#2196f3" stroke-width="2"/>
<text x="1096" y="278" text-anchor="middle" fill="#fff" font-size="14" font-weight="700" font-family="Outfit,sans-serif">Payment</text>
<text x="1096" y="297" text-anchor="middle" fill="#fff" font-size="14" font-weight="700" font-family="Outfit,sans-serif">Gateway</text>
<text x="1096" y="316" text-anchor="middle" fill="#7eb8f7" font-size="11" font-family="Outfit,sans-serif">External Entity</text>
<text x="1096" y="334" text-anchor="middle" fill="#aaa" font-size="11" font-family="Outfit,sans-serif">E4</text>
<!-- E1 -> System: Login/Order -->
<line x1="178" y1="268" x2="480" y2="268" stroke="#c49a6c" stroke-width="2" marker-end="url(#ar0)"/>
<text x="329" y="258" text-anchor="middle" fill="#d4a373" font-size="11" font-family="Outfit,sans-serif">Login / Order Request</text>
<!-- System -> E1: Confirm/Invoice -->
<line x1="480" y1="320" x2="178" y2="320" stroke="#4caf50" stroke-width="2" marker-end="url(#ag0)"/>
<text x="329" y="340" text-anchor="middle" fill="#4caf50" font-size="11" font-family="Outfit,sans-serif">Order Confirm / Invoice</text>
<!-- E2 -> System -->
<line x1="548" y1="130" x2="566" y2="180" stroke="#c49a6c" stroke-width="2" marker-end="url(#ar0)"/>
<text x="510" y="158" text-anchor="middle" fill="#d4a373" font-size="11" font-family="Outfit,sans-serif">Manage / Config Data</text>
<!-- System -> E2 -->
<line x1="612" y1="180" x2="630" y2="130" stroke="#4caf50" stroke-width="2" marker-end="url(#ag0)"/>
<text x="680" y="158" text-anchor="middle" fill="#4caf50" font-size="11" font-family="Outfit,sans-serif">Reports / Analytics</text>
<!-- E3 -> System -->
<line x1="548" y1="468" x2="562" y2="420" stroke="#c49a6c" stroke-width="2" marker-end="url(#ar0)"/>
<text x="504" y="446" text-anchor="middle" fill="#d4a373" font-size="11" font-family="Outfit,sans-serif">Update Order Status</text>
<!-- System -> E3 -->
<line x1="614" y1="420" x2="628" y2="468" stroke="#4caf50" stroke-width="2" marker-end="url(#ag0)"/>
<text x="680" y="446" text-anchor="middle" fill="#4caf50" font-size="11" font-family="Outfit,sans-serif">Live Order Feed</text>
<!-- System -> E4 -->
<line x1="720" y1="278" x2="1022" y2="280" stroke="#c49a6c" stroke-width="2" marker-end="url(#ar0)"/>
<text x="871" y="268" text-anchor="middle" fill="#d4a373" font-size="11" font-family="Outfit,sans-serif">Payment Request</text>
<!-- E4 -> System -->
<line x1="1022" y1="316" x2="720" y2="318" stroke="#4caf50" stroke-width="2" marker-end="url(#ag0)"/>
<text x="871" y="338" text-anchor="middle" fill="#4caf50" font-size="11" font-family="Outfit,sans-serif">Payment Confirmation</text>
</svg>
        </div>
        <div class="leg">
            <div class="li"><div class="ld" style="background:rgba(33,150,243,.6);border:2px solid #2196f3;border-radius:2px;"></div> External Entity (Rectangle)</div>
            <div class="li"><div class="ld" style="background:rgba(76,175,80,.25);border:2px solid #4caf50;border-radius:50%;"></div> Process (Circle)</div>
            <div class="li"><div class="ld" style="width:24px;height:2px;background:#c49a6c;border:none;border-radius:2px;"></div> Input Data Flow</div>
            <div class="li"><div class="ld" style="width:24px;height:2px;background:#4caf50;border:none;border-radius:2px;"></div> Output Data Flow</div>
        </div>
    </div>
</div></div>

<!-- ===== LEVEL 1 ===== -->
<div class="tc" id="tc-l1"><div class="sw">
    <div class="sh"><div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;"><span class="lb lb1">Level 1</span></div>
        <div class="st">Level 1 DFD – Expanded Processes</div>
        <div class="ss">8 major processes, 6 data stores. Drag to pan · Scroll to zoom.</div>
    </div></div>
    <div class="dw">
        <div class="dtb"><span>Tools:</span>
            <button class="toob" onclick="zi('d1')"><i class="fa-solid fa-magnifying-glass-plus"></i> Zoom In</button>
            <button class="toob" onclick="zo('d1')"><i class="fa-solid fa-magnifying-glass-minus"></i> Zoom Out</button>
            <button class="toob" onclick="fit('d1')"><i class="fa-solid fa-expand"></i> Fit</button>
            <div class="zdsp" id="zd-d1">100%</div>
            <button class="toob" onclick="exp('d1')"><i class="fa-solid fa-download"></i> Save SVG</button>
        </div>
        <div class="dca" id="cv-d1">
<svg id="d1" class="dsvg" width="1400" height="900" xmlns="http://www.w3.org/2000/svg">
<defs>
<marker id="ar1" markerWidth="10" markerHeight="7" refX="9" refY="3.5" orient="auto"><polygon points="0 0,10 3.5,0 7" fill="#c49a6c"/></marker>
<marker id="ag1" markerWidth="10" markerHeight="7" refX="9" refY="3.5" orient="auto"><polygon points="0 0,10 3.5,0 7" fill="#4caf50"/></marker>
<filter id="sh1"><feDropShadow dx="0" dy="3" stdDeviation="5" flood-color="rgba(0,0,0,.5)"/></filter>
</defs>
<!-- External entities -->
<rect x="18" y="378" width="124" height="80" rx="8" fill="#1a3a5c" stroke="#2196f3" stroke-width="2" filter="url(#sh1)"/>
<text x="80" y="412" text-anchor="middle" fill="#fff" font-size="13" font-weight="700" font-family="Outfit,sans-serif">Customer</text>
<text x="80" y="432" text-anchor="middle" fill="#7eb8f7" font-size="10" font-family="Outfit,sans-serif">E1</text>
<rect x="1258" y="55" width="124" height="80" rx="8" fill="#1a3a5c" stroke="#2196f3" stroke-width="2" filter="url(#sh1)"/>
<text x="1320" y="89" text-anchor="middle" fill="#fff" font-size="13" font-weight="700" font-family="Outfit,sans-serif">Admin</text>
<text x="1320" y="109" text-anchor="middle" fill="#7eb8f7" font-size="10" font-family="Outfit,sans-serif">E2</text>
<rect x="1258" y="775" width="124" height="80" rx="8" fill="#1a3a5c" stroke="#2196f3" stroke-width="2" filter="url(#sh1)"/>
<text x="1320" y="809" text-anchor="middle" fill="#fff" font-size="13" font-weight="700" font-family="Outfit,sans-serif">Staff</text>
<text x="1320" y="829" text-anchor="middle" fill="#7eb8f7" font-size="10" font-family="Outfit,sans-serif">E3</text>
<!-- Processes -->
<circle cx="280" cy="148" r="70" fill="#1e3a1e" stroke="#4caf50" stroke-width="2.5" filter="url(#sh1)"/>
<text x="280" y="140" text-anchor="middle" fill="#fff" font-size="12" font-weight="700" font-family="Outfit,sans-serif">P1</text>
<text x="280" y="156" text-anchor="middle" fill="#4caf50" font-size="11" font-family="Outfit,sans-serif">User Auth</text>
<text x="280" y="178" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">auth/login.php</text>
<circle cx="550" cy="148" r="70" fill="#1e3a1e" stroke="#4caf50" stroke-width="2.5" filter="url(#sh1)"/>
<text x="550" y="140" text-anchor="middle" fill="#fff" font-size="12" font-weight="700" font-family="Outfit,sans-serif">P2</text>
<text x="550" y="156" text-anchor="middle" fill="#4caf50" font-size="11" font-family="Outfit,sans-serif">Menu Browse</text>
<text x="550" y="178" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">menu.php</text>
<circle cx="820" cy="275" r="78" fill="#1e3a1e" stroke="#4caf50" stroke-width="2.5" filter="url(#sh1)"/>
<text x="820" y="262" text-anchor="middle" fill="#fff" font-size="12" font-weight="700" font-family="Outfit,sans-serif">P3</text>
<text x="820" y="278" text-anchor="middle" fill="#4caf50" font-size="11" font-family="Outfit,sans-serif">Order Mgmt</text>
<text x="820" y="302" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">place_order.php</text>
<circle cx="280" cy="455" r="70" fill="#1e3a1e" stroke="#4caf50" stroke-width="2.5" filter="url(#sh1)"/>
<text x="280" y="447" text-anchor="middle" fill="#fff" font-size="12" font-weight="700" font-family="Outfit,sans-serif">P4</text>
<text x="280" y="463" text-anchor="middle" fill="#4caf50" font-size="11" font-family="Outfit,sans-serif">Cust. Profile</text>
<text x="280" y="485" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">customer/profile.php</text>
<circle cx="1060" cy="148" r="78" fill="#1e3a1e" stroke="#4caf50" stroke-width="2.5" filter="url(#sh1)"/>
<text x="1060" y="135" text-anchor="middle" fill="#fff" font-size="12" font-weight="700" font-family="Outfit,sans-serif">P5</text>
<text x="1060" y="151" text-anchor="middle" fill="#4caf50" font-size="11" font-family="Outfit,sans-serif">Admin Mgmt</text>
<text x="1060" y="175" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">admin/dashboard.php</text>
<circle cx="1060" cy="715" r="70" fill="#1e3a1e" stroke="#4caf50" stroke-width="2.5" filter="url(#sh1)"/>
<text x="1060" y="707" text-anchor="middle" fill="#fff" font-size="12" font-weight="700" font-family="Outfit,sans-serif">P6</text>
<text x="1060" y="723" text-anchor="middle" fill="#4caf50" font-size="11" font-family="Outfit,sans-serif">Staff Process</text>
<text x="1060" y="745" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">staff/manage_orders.php</text>
<circle cx="820" cy="535" r="70" fill="#1e3a1e" stroke="#4caf50" stroke-width="2.5" filter="url(#sh1)"/>
<text x="820" y="527" text-anchor="middle" fill="#fff" font-size="12" font-weight="700" font-family="Outfit,sans-serif">P7</text>
<text x="820" y="543" text-anchor="middle" fill="#4caf50" font-size="11" font-family="Outfit,sans-serif">Analytics</text>
<text x="820" y="565" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">admin/analytics.php</text>
<circle cx="550" cy="675" r="60" fill="#1e3a1e" stroke="#4caf50" stroke-width="2.5" filter="url(#sh1)"/>
<text x="550" y="667" text-anchor="middle" fill="#fff" font-size="12" font-weight="700" font-family="Outfit,sans-serif">P8</text>
<text x="550" y="683" text-anchor="middle" fill="#4caf50" font-size="11" font-family="Outfit,sans-serif">Reviews</text>
<text x="550" y="701" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">review_modal.php</text>
<!-- Data stores -->
<line x1="162" y1="308" x2="396" y2="308" stroke="#ff9800" stroke-width="2"/>
<line x1="162" y1="333" x2="396" y2="333" stroke="#ff9800" stroke-width="2"/>
<rect x="162" y="308" width="234" height="25" fill="#120d00" fill-opacity=".85"/>
<text x="178" y="325" fill="#ffa726" font-size="11" font-family="Outfit,sans-serif" font-weight="600">DS1  users</text>
<line x1="418" y1="252" x2="682" y2="252" stroke="#ff9800" stroke-width="2"/>
<line x1="418" y1="277" x2="682" y2="277" stroke="#ff9800" stroke-width="2"/>
<rect x="418" y="252" width="264" height="25" fill="#120d00" fill-opacity=".85"/>
<text x="434" y="269" fill="#ffa726" font-size="11" font-family="Outfit,sans-serif" font-weight="600">DS2  menu_items / categories</text>
<line x1="645" y1="442" x2="995" y2="442" stroke="#ff9800" stroke-width="2"/>
<line x1="645" y1="467" x2="995" y2="467" stroke="#ff9800" stroke-width="2"/>
<rect x="645" y="442" width="350" height="25" fill="#120d00" fill-opacity=".85"/>
<text x="661" y="459" fill="#ffa726" font-size="11" font-family="Outfit,sans-serif" font-weight="600">DS3  orders / order_items</text>
<line x1="354" y1="615" x2="686" y2="615" stroke="#ff9800" stroke-width="2"/>
<line x1="354" y1="640" x2="686" y2="640" stroke="#ff9800" stroke-width="2"/>
<rect x="354" y="615" width="332" height="25" fill="#120d00" fill-opacity=".85"/>
<text x="370" y="632" fill="#ffa726" font-size="11" font-family="Outfit,sans-serif" font-weight="600">DS4  reviews / ratings</text>
<line x1="162" y1="555" x2="396" y2="555" stroke="#ff9800" stroke-width="2"/>
<line x1="162" y1="580" x2="396" y2="580" stroke="#ff9800" stroke-width="2"/>
<rect x="162" y="555" width="234" height="25" fill="#120d00" fill-opacity=".85"/>
<text x="178" y="572" fill="#ffa726" font-size="11" font-family="Outfit,sans-serif" font-weight="600">DS5  contact_messages</text>
<line x1="615" y1="795" x2="855" y2="795" stroke="#ff9800" stroke-width="2"/>
<line x1="615" y1="820" x2="855" y2="820" stroke="#ff9800" stroke-width="2"/>
<rect x="615" y="795" width="240" height="25" fill="#120d00" fill-opacity=".85"/>
<text x="631" y="812" fill="#ffa726" font-size="11" font-family="Outfit,sans-serif" font-weight="600">DS6  offers / specials</text>
<!-- Arrows -->
<path d="M 142 398 L 210 215" stroke="#c49a6c" stroke-width="1.8" fill="none" marker-end="url(#ar1)"/>
<rect x="108" y="290" width="114" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="165" y="303" text-anchor="middle" fill="#d4a373" font-size="10" font-family="Outfit,sans-serif">Credentials</text>
<path d="M 300 218 L 300 308" stroke="#c49a6c" stroke-width="1.5" fill="none" marker-end="url(#ar1)"/>
<rect x="260" y="260" width="102" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="311" y="273" text-anchor="middle" fill="#d4a373" font-size="9" font-family="Outfit,sans-serif">Store User</text>
<path d="M 254 308 L 232 218" stroke="#4caf50" stroke-width="1.5" fill="none" marker-end="url(#ag1)"/>
<rect x="206" y="262" width="88" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="250" y="275" text-anchor="middle" fill="#4caf50" font-size="9" font-family="Outfit,sans-serif">Verify User</text>
<path d="M 350 148 L 480 148" stroke="#4caf50" stroke-width="1.8" fill="none" marker-end="url(#ag1)"/>
<rect x="356" y="134" width="106" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="409" y="147" text-anchor="middle" fill="#4caf50" font-size="10" font-family="Outfit,sans-serif">Authenticated</text>
<path d="M 547 218 L 543 252" stroke="#4caf50" stroke-width="1.5" fill="none" marker-end="url(#ag1)"/>
<rect x="500" y="232" width="88" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="544" y="245" text-anchor="middle" fill="#4caf50" font-size="9" font-family="Outfit,sans-serif">Read Menu</text>
<path d="M 620 148 L 694 216" stroke="#4caf50" stroke-width="1.8" fill="none" marker-end="url(#ag1)"/>
<rect x="622" y="160" width="92" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="668" y="173" text-anchor="middle" fill="#4caf50" font-size="10" font-family="Outfit,sans-serif">Add to Cart</text>
<path d="M 828 353 L 822 442" stroke="#c49a6c" stroke-width="1.5" fill="none" marker-end="url(#ar1)"/>
<rect x="782" y="392" width="92" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="828" y="405" text-anchor="middle" fill="#d4a373" font-size="9" font-family="Outfit,sans-serif">Save Order</text>
<path d="M 990 454 L 998 645" stroke="#c49a6c" stroke-width="1.5" fill="none" marker-end="url(#ar1)"/>
<rect x="992" y="544" width="104" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="1044" y="557" text-anchor="middle" fill="#d4a373" font-size="9" font-family="Outfit,sans-serif">Pending Orders</text>
<path d="M 996 693 L 982 469" stroke="#4caf50" stroke-width="1.5" fill="none" marker-end="url(#ag1)"/>
<rect x="932" y="582" width="112" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="988" y="595" text-anchor="middle" fill="#4caf50" font-size="9" font-family="Outfit,sans-serif">Update Status</text>
<path d="M 1130 715 L 1260 808" stroke="#4caf50" stroke-width="1.8" fill="none" marker-end="url(#ag1)"/>
<rect x="1162" y="754" width="94" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="1209" y="767" text-anchor="middle" fill="#4caf50" font-size="10" font-family="Outfit,sans-serif">Order Feed</text>
<path d="M 1260 798 L 1128 746" stroke="#c49a6c" stroke-width="1.8" fill="none" marker-end="url(#ar1)"/>
<rect x="1162" y="784" width="108" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="1216" y="797" text-anchor="middle" fill="#d4a373" font-size="10" font-family="Outfit,sans-serif">Status Update</text>
<path d="M 1258 96 L 1138 145" stroke="#c49a6c" stroke-width="1.8" fill="none" marker-end="url(#ar1)"/>
<rect x="1158" y="103" width="108" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="1212" y="116" text-anchor="middle" fill="#d4a373" font-size="10" font-family="Outfit,sans-serif">Admin Data</text>
<path d="M 1136 126 L 1260 106" stroke="#4caf50" stroke-width="1.8" fill="none" marker-end="url(#ag1)"/>
<rect x="1148" y="130" width="114" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="1205" y="143" text-anchor="middle" fill="#4caf50" font-size="10" font-family="Outfit,sans-serif">Dashboard Data</text>
<path d="M 982 150 L 682 268" stroke="#c49a6c" stroke-width="1.5" fill="none" marker-end="url(#ar1)"/>
<rect x="818" y="185" width="98" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="867" y="198" text-anchor="middle" fill="#d4a373" font-size="9" font-family="Outfit,sans-serif">CRUD Catalog</text>
<path d="M 814 467 L 810 535" stroke="#c49a6c" stroke-width="1.5" fill="none" marker-end="url(#ar1)"/>
<rect x="772" y="496" width="80" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="812" y="509" text-anchor="middle" fill="#d4a373" font-size="9" font-family="Outfit,sans-serif">Sales Data</text>
<path d="M 888 535 L 1020 226" stroke="#4caf50" stroke-width="1.5" fill="none" marker-end="url(#ag1)"/>
<rect x="946" y="365" width="88" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="990" y="378" text-anchor="middle" fill="#4caf50" font-size="9" font-family="Outfit,sans-serif">Report Data</text>
<path d="M 142 418 L 210 452" stroke="#c49a6c" stroke-width="1.8" fill="none" marker-end="url(#ar1)"/>
<rect x="120" y="428" width="98" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="169" y="441" text-anchor="middle" fill="#d4a373" font-size="10" font-family="Outfit,sans-serif">Profile Edit</text>
<path d="M 278 385 L 278 333" stroke="#c49a6c" stroke-width="1.5" fill="none" marker-end="url(#ar1)"/>
<rect x="230" y="354" width="100" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="280" y="367" text-anchor="middle" fill="#d4a373" font-size="9" font-family="Outfit,sans-serif">Update Profile</text>
<path d="M 540 615 L 518 640" stroke="#c49a6c" stroke-width="1.5" fill="none" marker-end="url(#ar1)"/>
<rect x="468" y="624" width="90" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="513" y="637" text-anchor="middle" fill="#d4a373" font-size="9" font-family="Outfit,sans-serif">Save Review</text>
<path d="M 142 438 L 422 668" stroke="#c49a6c" stroke-width="1.8" fill="none" stroke-dasharray="6,3" marker-end="url(#ar1)"/>
<rect x="216" y="544" width="84" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="258" y="557" text-anchor="middle" fill="#d4a373" font-size="9" font-family="Outfit,sans-serif">Review</text>
</svg>
        </div>
        <div class="leg">
            <div class="li"><div class="ld" style="background:rgba(33,150,243,.6);border:2px solid #2196f3;border-radius:2px;"></div> External Entity</div>
            <div class="li"><div class="ld" style="background:rgba(76,175,80,.25);border:2px solid #4caf50;border-radius:50%;"></div> Process (Pn)</div>
            <div class="li"><div class="ld" style="background:rgba(255,152,0,.15);border-top:2px solid #ff9800;border-bottom:2px solid #ff9800;border-radius:0;height:14px;width:22px;"></div> Data Store (DSn)</div>
            <div class="li"><div class="ld" style="width:24px;height:2px;background:#c49a6c;border:none;border-radius:2px;"></div> Input Flow</div>
            <div class="li"><div class="ld" style="width:24px;height:2px;background:#4caf50;border:none;border-radius:2px;"></div> Output Flow</div>
        </div>
    </div>
</div></div>

<!-- ===== LEVEL 2 ===== -->
<div class="tc" id="tc-l2"><div class="sw">
    <div class="sh"><div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;"><span class="lb lb2">Level 2</span></div>
        <div class="st">Level 2 DFD – Order Management (P3 Exploded)</div>
        <div class="ss">8 sub-processes: browse → cart → place → payment → track → prepare → complete → cancel.</div>
    </div></div>
    <div class="dw">
        <div class="dtb"><span>Tools:</span>
            <button class="toob" onclick="zi('d2')"><i class="fa-solid fa-magnifying-glass-plus"></i> Zoom In</button>
            <button class="toob" onclick="zo('d2')"><i class="fa-solid fa-magnifying-glass-minus"></i> Zoom Out</button>
            <button class="toob" onclick="fit('d2')"><i class="fa-solid fa-expand"></i> Fit</button>
            <div class="zdsp" id="zd-d2">100%</div>
            <button class="toob" onclick="exp('d2')"><i class="fa-solid fa-download"></i> Save SVG</button>
        </div>
        <div class="dca" id="cv-d2">
<svg id="d2" class="dsvg" width="1300" height="800" xmlns="http://www.w3.org/2000/svg">
<defs>
<marker id="ar2" markerWidth="10" markerHeight="7" refX="9" refY="3.5" orient="auto"><polygon points="0 0,10 3.5,0 7" fill="#c49a6c"/></marker>
<marker id="ag2" markerWidth="10" markerHeight="7" refX="9" refY="3.5" orient="auto"><polygon points="0 0,10 3.5,0 7" fill="#4caf50"/></marker>
<marker id="ared" markerWidth="10" markerHeight="7" refX="9" refY="3.5" orient="auto"><polygon points="0 0,10 3.5,0 7" fill="#f44336"/></marker>
<filter id="sh2"><feDropShadow dx="0" dy="3" stdDeviation="5" flood-color="rgba(0,0,0,.5)"/></filter>
</defs>
<!-- External entities -->
<rect x="18" y="338" width="120" height="74" rx="8" fill="#1a3a5c" stroke="#2196f3" stroke-width="2" filter="url(#sh2)"/>
<text x="78" y="370" text-anchor="middle" fill="#fff" font-size="13" font-weight="700" font-family="Outfit,sans-serif">Customer</text>
<text x="78" y="390" text-anchor="middle" fill="#7eb8f7" font-size="10" font-family="Outfit,sans-serif">E1</text>
<rect x="1162" y="338" width="120" height="74" rx="8" fill="#1a3a5c" stroke="#2196f3" stroke-width="2" filter="url(#sh2)"/>
<text x="1222" y="370" text-anchor="middle" fill="#fff" font-size="13" font-weight="700" font-family="Outfit,sans-serif">Admin</text>
<text x="1222" y="390" text-anchor="middle" fill="#7eb8f7" font-size="10" font-family="Outfit,sans-serif">E2</text>
<rect x="1162" y="578" width="120" height="74" rx="8" fill="#1a3a5c" stroke="#2196f3" stroke-width="2" filter="url(#sh2)"/>
<text x="1222" y="610" text-anchor="middle" fill="#fff" font-size="13" font-weight="700" font-family="Outfit,sans-serif">Staff</text>
<text x="1222" y="630" text-anchor="middle" fill="#7eb8f7" font-size="10" font-family="Outfit,sans-serif">E3</text>
<!-- Sub-processes row 1 -->
<circle cx="240" cy="155" r="74" fill="#1e2a3e" stroke="#2196f3" stroke-width="2.5" filter="url(#sh2)"/>
<text x="240" y="143" text-anchor="middle" fill="#fff" font-size="11" font-weight="700" font-family="Outfit,sans-serif">P3.1</text>
<text x="240" y="159" text-anchor="middle" fill="#7eb8f7" font-size="10" font-family="Outfit,sans-serif">Browse Items</text>
<text x="240" y="179" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">customer_menu.php</text>
<circle cx="500" cy="155" r="74" fill="#1e2a3e" stroke="#2196f3" stroke-width="2.5" filter="url(#sh2)"/>
<text x="500" y="143" text-anchor="middle" fill="#fff" font-size="11" font-weight="700" font-family="Outfit,sans-serif">P3.2</text>
<text x="500" y="159" text-anchor="middle" fill="#7eb8f7" font-size="10" font-family="Outfit,sans-serif">Cart Mgmt</text>
<text x="500" y="179" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">menu.php (cart)</text>
<circle cx="760" cy="155" r="74" fill="#1e2a3e" stroke="#2196f3" stroke-width="2.5" filter="url(#sh2)"/>
<text x="760" y="143" text-anchor="middle" fill="#fff" font-size="11" font-weight="700" font-family="Outfit,sans-serif">P3.3</text>
<text x="760" y="159" text-anchor="middle" fill="#7eb8f7" font-size="10" font-family="Outfit,sans-serif">Place Order</text>
<text x="760" y="179" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">place_order.php</text>
<circle cx="1020" cy="155" r="74" fill="#1e2a3e" stroke="#2196f3" stroke-width="2.5" filter="url(#sh2)"/>
<text x="1020" y="143" text-anchor="middle" fill="#fff" font-size="11" font-weight="700" font-family="Outfit,sans-serif">P3.4</text>
<text x="1020" y="159" text-anchor="middle" fill="#7eb8f7" font-size="10" font-family="Outfit,sans-serif">Payment Valid.</text>
<text x="1020" y="179" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">place_order.php</text>
<!-- Sub-processes row 2 -->
<circle cx="280" cy="498" r="74" fill="#1e2a3e" stroke="#2196f3" stroke-width="2.5" filter="url(#sh2)"/>
<text x="280" y="486" text-anchor="middle" fill="#fff" font-size="11" font-weight="700" font-family="Outfit,sans-serif">P3.5</text>
<text x="280" y="502" text-anchor="middle" fill="#7eb8f7" font-size="10" font-family="Outfit,sans-serif">Track Status</text>
<text x="280" y="522" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">my_orders.php</text>
<circle cx="640" cy="498" r="74" fill="#1e2a3e" stroke="#2196f3" stroke-width="2.5" filter="url(#sh2)"/>
<text x="640" y="486" text-anchor="middle" fill="#fff" font-size="11" font-weight="700" font-family="Outfit,sans-serif">P3.6</text>
<text x="640" y="502" text-anchor="middle" fill="#7eb8f7" font-size="10" font-family="Outfit,sans-serif">Prepare Order</text>
<text x="640" y="522" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">manage_orders.php</text>
<circle cx="1000" cy="498" r="74" fill="#1e2a3e" stroke="#2196f3" stroke-width="2.5" filter="url(#sh2)"/>
<text x="1000" y="486" text-anchor="middle" fill="#fff" font-size="11" font-weight="700" font-family="Outfit,sans-serif">P3.7</text>
<text x="1000" y="502" text-anchor="middle" fill="#7eb8f7" font-size="10" font-family="Outfit,sans-serif">Complete &amp; Invoice</text>
<text x="1000" y="522" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">orders.php</text>
<circle cx="640" cy="698" r="58" fill="#3a1e1e" stroke="#f44336" stroke-width="2.5" filter="url(#sh2)"/>
<text x="640" y="691" text-anchor="middle" fill="#fff" font-size="11" font-weight="700" font-family="Outfit,sans-serif">P3.8</text>
<text x="640" y="707" text-anchor="middle" fill="#ef5350" font-size="10" font-family="Outfit,sans-serif">Cancel Order</text>
<text x="640" y="723" text-anchor="middle" fill="rgba(255,255,255,.3)" font-size="9" font-family="Outfit,sans-serif">cancel_order.php</text>
<!-- Data Stores -->
<line x1="96" y1="265" x2="362" y2="265" stroke="#ff9800" stroke-width="2"/>
<line x1="96" y1="290" x2="362" y2="290" stroke="#ff9800" stroke-width="2"/>
<rect x="96" y="265" width="266" height="25" fill="#120d00" fill-opacity=".88"/>
<text x="112" y="282" fill="#ffa726" font-size="11" font-family="Outfit,sans-serif" font-weight="600">DS2  menu_items</text>
<line x1="496" y1="376" x2="1016" y2="376" stroke="#ff9800" stroke-width="2"/>
<line x1="496" y1="401" x2="1016" y2="401" stroke="#ff9800" stroke-width="2"/>
<rect x="496" y="376" width="520" height="25" fill="#120d00" fill-opacity=".88"/>
<text x="512" y="393" fill="#ffa726" font-size="11" font-family="Outfit,sans-serif" font-weight="600">DS3  orders / order_items</text>
<!-- Arrows -->
<path d="M 138 358 L 168 210" stroke="#c49a6c" stroke-width="1.8" fill="none" marker-end="url(#ar2)"/>
<rect x="96" y="275" width="92" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="142" y="288" text-anchor="middle" fill="#d4a373" font-size="10" font-family="Outfit,sans-serif">Browse Menu</text>
<path d="M 244 229 L 244 265" stroke="#4caf50" stroke-width="1.5" fill="none" marker-end="url(#ag2)"/>
<rect x="204" y="244" width="82" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="245" y="257" text-anchor="middle" fill="#4caf50" font-size="9" font-family="Outfit,sans-serif">Read Items</text>
<path d="M 314 155 L 426 155" stroke="#c49a6c" stroke-width="1.8" fill="none" marker-end="url(#ar2)"/>
<rect x="322" y="141" width="96" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="370" y="154" text-anchor="middle" fill="#d4a373" font-size="10" font-family="Outfit,sans-serif">Selected Items</text>
<path d="M 574 155 L 686 155" stroke="#c49a6c" stroke-width="1.8" fill="none" marker-end="url(#ar2)"/>
<rect x="582" y="141" width="96" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="630" y="154" text-anchor="middle" fill="#d4a373" font-size="10" font-family="Outfit,sans-serif">Cart Summary</text>
<path d="M 834 155 L 946 155" stroke="#c49a6c" stroke-width="1.8" fill="none" marker-end="url(#ar2)"/>
<rect x="838" y="141" width="110" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="893" y="154" text-anchor="middle" fill="#d4a373" font-size="10" font-family="Outfit,sans-serif">Payment Details</text>
<path d="M 1018 229 L 1016 376" stroke="#c49a6c" stroke-width="1.5" fill="none" marker-end="url(#ar2)"/>
<rect x="976" y="296" width="84" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="1018" y="309" text-anchor="middle" fill="#d4a373" font-size="9" font-family="Outfit,sans-serif">Save Order</text>
<path d="M 744 229 L 742 376" stroke="#c49a6c" stroke-width="1.5" fill="none" marker-end="url(#ar2)"/>
<rect x="700" y="295" width="88" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="744" y="308" text-anchor="middle" fill="#d4a373" font-size="9" font-family="Outfit,sans-serif">Order Data</text>
<path d="M 546 398 L 320 460" stroke="#4caf50" stroke-width="1.5" fill="none" marker-end="url(#ag2)"/>
<rect x="382" y="416" width="100" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="432" y="429" text-anchor="middle" fill="#4caf50" font-size="9" font-family="Outfit,sans-serif">My Orders</text>
<path d="M 636 401 L 634 424" stroke="#4caf50" stroke-width="1.5" fill="none" marker-end="url(#ag2)"/>
<rect x="588" y="408" width="102" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="639" y="421" text-anchor="middle" fill="#4caf50" font-size="9" font-family="Outfit,sans-serif">Pending Orders</text>
<path d="M 672 424 L 676 401" stroke="#c49a6c" stroke-width="1.5" fill="none" marker-end="url(#ar2)"/>
<rect x="680" y="402" width="112" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="736" y="415" text-anchor="middle" fill="#d4a373" font-size="9" font-family="Outfit,sans-serif">Status: Preparing</text>
<path d="M 714 498 L 926 498" stroke="#4caf50" stroke-width="1.8" fill="none" marker-end="url(#ag2)"/>
<rect x="752" y="484" width="118" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="811" y="497" text-anchor="middle" fill="#4caf50" font-size="10" font-family="Outfit,sans-serif">Order Complete</text>
<path d="M 1162 612 L 714 538" stroke="#c49a6c" stroke-width="1.8" fill="none" marker-end="url(#ar2)"/>
<rect x="892" y="560" width="106" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="945" y="573" text-anchor="middle" fill="#d4a373" font-size="10" font-family="Outfit,sans-serif">Mark as Done</text>
<path d="M 1074 498 L 1162 370" stroke="#4caf50" stroke-width="1.8" fill="none" marker-end="url(#ag2)"/>
<rect x="1088" y="418" width="100" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="1138" y="431" text-anchor="middle" fill="#4caf50" font-size="10" font-family="Outfit,sans-serif">Invoice / Report</text>
<path d="M 962 418 L 956 401" stroke="#4caf50" stroke-width="1.5" fill="none" marker-end="url(#ag2)"/>
<rect x="892" y="402" width="84" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="934" y="415" text-anchor="middle" fill="#4caf50" font-size="9" font-family="Outfit,sans-serif">Mark Delivered</text>
<path d="M 204 498 L 138 396" stroke="#4caf50" stroke-width="1.8" fill="none" marker-end="url(#ag2)"/>
<rect x="120" y="436" width="102" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="171" y="449" text-anchor="middle" fill="#4caf50" font-size="10" font-family="Outfit,sans-serif">Order Status</text>
<path d="M 138 388 L 566 660" stroke="#f44336" stroke-width="1.8" fill="none" stroke-dasharray="6,3" marker-end="url(#ared)"/>
<rect x="246" y="514" width="92" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="292" y="527" text-anchor="middle" fill="#ef5350" font-size="9" font-family="Outfit,sans-serif">Cancel Req.</text>
<path d="M 638 640 L 698 401" stroke="#f44336" stroke-width="1.5" fill="none" stroke-dasharray="4,3" marker-end="url(#ared)"/>
<rect x="620" y="514" width="102" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="671" y="527" text-anchor="middle" fill="#ef5350" font-size="9" font-family="Outfit,sans-serif">Status: Cancelled</text>
<path d="M 946 165 L 138 371" stroke="#4caf50" stroke-width="1.5" fill="none" stroke-dasharray="5,3" marker-end="url(#ag2)"/>
<rect x="424" y="238" width="128" height="19" rx="3" fill="rgba(0,0,0,.75)"/>
<text x="488" y="251" text-anchor="middle" fill="#4caf50" font-size="9" font-family="Outfit,sans-serif">Payment Confirmed</text>
</svg>
        </div>
        <div class="leg">
            <div class="li"><div class="ld" style="background:rgba(33,150,243,.6);border:2px solid #2196f3;border-radius:2px;"></div> External Entity</div>
            <div class="li"><div class="ld" style="background:rgba(33,150,243,.25);border:2px solid #2196f3;border-radius:50%;"></div> Sub-Process (P3.x)</div>
            <div class="li"><div class="ld" style="background:rgba(255,152,0,.15);border-top:2px solid #ff9800;border-bottom:2px solid #ff9800;border-radius:0;height:14px;width:22px;"></div> Data Store</div>
            <div class="li"><div class="ld" style="width:24px;height:2px;background:#c49a6c;border:none;border-radius:2px;"></div> Write Flow</div>
            <div class="li"><div class="ld" style="width:24px;height:2px;background:#4caf50;border:none;border-radius:2px;"></div> Read Flow</div>
            <div class="li"><div class="ld" style="width:24px;height:2px;background:#f44336;border:none;border-radius:2px;"></div> Cancel Flow</div>
        </div>
    </div>
</div></div>

<!-- ===== DATA DICTIONARY ===== -->
<div class="tc" id="tc-dd"><div class="sw">
    <div class="sh"><div><div class="st">Data Dictionary</div><div class="ss">All entities, processes, stores and flows formally defined.</div></div></div>
    <div class="ftw"><h4><i class="fa-solid fa-users me-2" style="color:#2196f3"></i> External Entities</h4>
    <table class="ft"><tr><th>ID</th><th>Name</th><th>Description</th><th>Module</th></tr>
    <tr><td><b>E1</b></td><td>Customer</td><td>Registered end-user who browses menus, places orders, reviews items, and manages profile.</td><td>auth/customer_register.php</td></tr>
    <tr><td><b>E2</b></td><td>Admin</td><td>Super-user with full access to catalog, orders, analytics, and system configuration.</td><td>admin/dashboard.php</td></tr>
    <tr><td><b>E3</b></td><td>Staff</td><td>Kitchen/service staff who view live orders and update preparation and delivery status.</td><td>staff/manage_orders.php</td></tr>
    <tr><td><b>E4</b></td><td>Payment Gateway</td><td>External payment processor that confirms or rejects transaction requests.</td><td>place_order.php</td></tr>
    </table></div>
    <div class="ftw"><h4><i class="fa-solid fa-circle-dot me-2" style="color:#4caf50"></i> Processes</h4>
    <table class="ft"><tr><th>ID</th><th>Name</th><th>Description</th><th>File</th></tr>
    <tr><td><b>P1</b></td><td>User Authentication</td><td>Login, registration, password reset. Validates credentials, creates session.</td><td>auth/login.php, auth/customer_register.php</td></tr>
    <tr><td><b>P2</b></td><td>Menu Browsing</td><td>Displays items by category with filtering, search, and offer tagging.</td><td>menu.php, customer/customer_menu.php</td></tr>
    <tr><td><b>P3</b></td><td>Order Management</td><td>Full lifecycle: cart &#8594; checkout &#8594; payment &#8594; confirmation &#8594; preparation &#8594; delivery.</td><td>place_order.php, customer/my_orders.php</td></tr>
    <tr><td><b>P4</b></td><td>Customer Profile</td><td>Customers view and update personal info and profile photo.</td><td>customer/profile.php, customer/update_profile.php</td></tr>
    <tr><td><b>P5</b></td><td>Admin Management</td><td>CRUD on catalog, view reports, manage customers, configure offers.</td><td>admin/catalog.php, admin/customers.php</td></tr>
    <tr><td><b>P6</b></td><td>Staff Order Processing</td><td>Real-time order feed; staff update status (Preparing &#8594; Ready &#8594; Delivered).</td><td>staff/manage_orders.php, staff/get_live_orders.php</td></tr>
    <tr><td><b>P7</b></td><td>Analytics &amp; Reports</td><td>Revenue charts, best-selling items, customer stats, and date-range filters.</td><td>admin/analytics.php</td></tr>
    <tr><td><b>P8</b></td><td>Reviews &amp; Feedback</td><td>Customers submit star ratings and text reviews post-delivery.</td><td>includes/review_modal.php, includes/submit_review.php</td></tr>
    </table></div>
    <div class="ftw"><h4><i class="fa-solid fa-database me-2" style="color:#ff9800"></i> Data Stores</h4>
    <table class="ft"><tr><th>ID</th><th>Table(s)</th><th>Key Fields</th><th>Used By</th></tr>
    <tr><td><b>DS1</b></td><td>users</td><td>id, name, email, password_hash, role, profile_photo, phone</td><td>P1, P4, P5</td></tr>
    <tr><td><b>DS2</b></td><td>menu_items, categories</td><td>id, name, price, category_id, image, is_available</td><td>P2, P3, P5</td></tr>
    <tr><td><b>DS3</b></td><td>orders, order_items</td><td>orders(id, user_id, total_amount, order_status); order_items(order_id, menu_item_id, qty)</td><td>P3, P5, P6, P7</td></tr>
    <tr><td><b>DS4</b></td><td>reviews</td><td>id, user_id, menu_item_id, rating, review_text, created_at</td><td>P8, P2</td></tr>
    <tr><td><b>DS5</b></td><td>contact_messages</td><td>id, name, email, subject, message, created_at</td><td>P5</td></tr>
    <tr><td><b>DS6</b></td><td>offers/specials</td><td>id, title, discount_percent, valid_days, image</td><td>P2, P5, index.php</td></tr>
    </table></div>
    <div class="ftw"><h4><i class="fa-solid fa-arrows-left-right me-2" style="color:#c49a6c"></i> Data Flows</h4>
    <table class="ft"><tr><th>ID</th><th>Name</th><th>From</th><th>To</th><th>Type</th><th>Data</th></tr>
    <tr><td>F01</td><td>Login Credentials</td><td>E1</td><td>P1</td><td><span class="tag ti">Input</span></td><td>email, password</td></tr>
    <tr><td>F02</td><td>Session Token</td><td>P1</td><td>E1</td><td><span class="tag to">Output</span></td><td>session_id, role</td></tr>
    <tr><td>F03</td><td>User Record</td><td>P1</td><td>DS1</td><td><span class="tag ti">Input</span></td><td>name, email, password_hash</td></tr>
    <tr><td>F04</td><td>Menu Data</td><td>DS2</td><td>P2</td><td><span class="tag to">Output</span></td><td>item name, price, category, image</td></tr>
    <tr><td>F05</td><td>Cart Items</td><td>P2</td><td>P3</td><td><span class="tag tb2">Internal</span></td><td>item_id, qty, price</td></tr>
    <tr><td>F06</td><td>Order Request</td><td>E1</td><td>P3</td><td><span class="tag ti">Input</span></td><td>user_id, cart_items, total, payment_method</td></tr>
    <tr><td>F07</td><td>Order Confirmation</td><td>P3</td><td>E1</td><td><span class="tag to">Output</span></td><td>order_id, status, total_amount</td></tr>
    <tr><td>F08</td><td>Order Record</td><td>P3</td><td>DS3</td><td><span class="tag ti">Input</span></td><td>full order + order_items rows</td></tr>
    <tr><td>F09</td><td>Pending Orders</td><td>DS3</td><td>P6</td><td><span class="tag to">Output</span></td><td>order details, customer info</td></tr>
    <tr><td>F10</td><td>Status Update</td><td>E3</td><td>DS3</td><td><span class="tag ti">Input</span></td><td>order_id, new_status</td></tr>
    <tr><td>F11</td><td>Admin Commands</td><td>E2</td><td>P5</td><td><span class="tag ti">Input</span></td><td>CRUD operations, config</td></tr>
    <tr><td>F12</td><td>Analytics Report</td><td>P7</td><td>E2</td><td><span class="tag to">Output</span></td><td>charts, revenue, top items</td></tr>
    <tr><td>F13</td><td>Review Data</td><td>E1</td><td>P8</td><td><span class="tag ti">Input</span></td><td>rating, review_text, item_id</td></tr>
    <tr><td>F14</td><td>Payment Request</td><td>P3</td><td>E4</td><td><span class="tag to">Output</span></td><td>amount, order_id, method</td></tr>
    <tr><td>F15</td><td>Payment Confirmation</td><td>E4</td><td>P3</td><td><span class="tag ti">Input</span></td><td>transaction_id, status</td></tr>
    </table></div>
</div></div>

<!-- ===== DOCUMENTATION ===== -->
<div class="tc" id="tc-ov"><div class="sw">
    <div class="sh"><div><div class="st">System Documentation Overview</div><div class="ss">Architecture, modules, technology stack and file map of CafePremium.</div></div></div>
    <div class="ig">
        <div class="ic"><div class="cg" style="background:#2196f3;"></div><div class="ici" style="background:rgba(33,150,243,.15);color:#2196f3"><i class="fa-solid fa-user-shield"></i></div><h4>Authentication</h4><p>Session-based PHP auth with RBAC. Supports login, registration, forgot/reset password, profile photos.</p></div>
        <div class="ic"><div class="cg" style="background:#4caf50;"></div><div class="ici" style="background:rgba(76,175,80,.15);color:#4caf50"><i class="fa-solid fa-utensils"></i></div><h4>Menu &amp; Catalog</h4><p>Dynamic menu with categories, images, pricing, availability toggle and offer tagging. Full admin CRUD.</p></div>
        <div class="ic"><div class="cg" style="background:#ff9800;"></div><div class="ici" style="background:rgba(255,152,0,.15);color:#ff9800"><i class="fa-solid fa-cart-shopping"></i></div><h4>Order Management</h4><p>Full cart-to-delivery pipeline: cart → checkout → payment → placed → staff prepares → delivered.</p></div>
        <div class="ic"><div class="cg" style="background:#9c27b0;"></div><div class="ici" style="background:rgba(156,39,176,.15);color:#9c27b0"><i class="fa-solid fa-chart-line"></i></div><h4>Analytics &amp; Reports</h4><p>Revenue trends, best-selling items, customer count, open orders, and date-range breakdowns.</p></div>
        <div class="ic"><div class="cg" style="background:#00bcd4;"></div><div class="ici" style="background:rgba(0,188,212,.15);color:#00bcd4"><i class="fa-solid fa-star"></i></div><h4>Reviews &amp; Ratings</h4><p>Post-delivery star ratings and text reviews displayed on menu to guide future customers.</p></div>
        <div class="ic"><div class="cg" style="background:#f44336;"></div><div class="ici" style="background:rgba(244,67,54,.15);color:#f44336"><i class="fa-solid fa-bolt"></i></div><h4>Real-Time Staff View</h4><p>AJAX live order feed. Status updates (Preparing → Ready → Delivered) reflect to customers instantly.</p></div>
        <div class="ic"><div class="cg" style="background:#c49a6c;"></div><div class="ici" style="background:rgba(196,154,108,.15);color:#c49a6c"><i class="fa-solid fa-tags"></i></div><h4>Offers &amp; Specials</h4><p>Admin creates daily/weekly discount offers shown on homepage and menu. Claimable at checkout.</p></div>
        <div class="ic"><div class="cg" style="background:#4caf50;"></div><div class="ici" style="background:rgba(76,175,80,.15);color:#4caf50"><i class="fa-solid fa-envelope"></i></div><h4>Contact &amp; Messages</h4><p>Customer queries stored in DB, viewable by admin in the messages module.</p></div>
    </div>
    <div class="ftw"><h4><i class="fa-solid fa-layer-group me-2" style="color:#c49a6c"></i> Technology Stack</h4>
    <table class="ft"><tr><th>Layer</th><th>Technology</th><th>Purpose</th></tr>
    <tr><td>Frontend</td><td>HTML5, CSS3, Bootstrap 5.3, Font Awesome 6</td><td>Responsive UI, icons, component library</td></tr>
    <tr><td>Scripting</td><td>Vanilla JS, AJAX (fetch / XMLHttpRequest)</td><td>Dynamic updates, real-time order feed, cart</td></tr>
    <tr><td>Backend</td><td>PHP 8.x (procedural)</td><td>Session management, DB queries, business logic</td></tr>
    <tr><td>Database</td><td>MySQL / MariaDB (XAMPP)</td><td>Persistent data storage</td></tr>
    <tr><td>Animation</td><td>AOS.js, GLightbox, CSS transitions</td><td>Scroll animations, gallery lightbox</td></tr>
    <tr><td>Fonts</td><td>Google Fonts: Outfit, Playfair Display</td><td>Typography system</td></tr>
    <tr><td>Server</td><td>Apache (XAMPP)</td><td>Local development / deployment</td></tr>
    </table></div>
    <div class="ftw"><h4><i class="fa-solid fa-folder-tree me-2" style="color:#c49a6c"></i> File / Module Map</h4>
    <table class="ft"><tr><th>File / Folder</th><th>Role</th><th>Key Functions</th></tr>
    <tr><td>index.php</td><td>Homepage</td><td>Hero, menu preview, offers, contact form, testimonials</td></tr>
    <tr><td>menu.php</td><td>Full Menu</td><td>Category filter, cart, offers, AJAX add-to-cart</td></tr>
    <tr><td>place_order.php</td><td>Checkout</td><td>Cart summary, payment method, order insertion</td></tr>
    <tr><td>auth/login.php</td><td>Login</td><td>Credential validation, session creation, role redirect</td></tr>
    <tr><td>auth/customer_register.php</td><td>Register</td><td>User creation, validation, duplicate check</td></tr>
    <tr><td>auth/forgot-password.php</td><td>Password Recovery</td><td>Token generation, email reset link</td></tr>
    <tr><td>admin/dashboard.php</td><td>Admin Home</td><td>KPIs, recent orders, best sellers, revenue chart</td></tr>
    <tr><td>admin/catalog.php</td><td>Menu Admin</td><td>Add/Edit/Delete menu items, image upload</td></tr>
    <tr><td>admin/orders.php</td><td>Order Admin</td><td>All orders list, status update, filters</td></tr>
    <tr><td>admin/analytics.php</td><td>Analytics</td><td>Revenue charts, item stats, date-range filters</td></tr>
    <tr><td>admin/customers.php</td><td>Customer Admin</td><td>View all customers, order history</td></tr>
    <tr><td>customer/dashboard.php</td><td>Customer Home</td><td>Order history, profile summary, quick actions</td></tr>
    <tr><td>customer/my_orders.php</td><td>Orders</td><td>Order list, status tracking, cancel, review</td></tr>
    <tr><td>customer/profile.php</td><td>Profile</td><td>View/edit personal info, photo</td></tr>
    <tr><td>staff/manage_orders.php</td><td>Staff View</td><td>Live order feed, status update, filters</td></tr>
    <tr><td>includes/db.php</td><td>DB Config</td><td>MySQLi connection shared across all PHP files</td></tr>
    <tr><td>includes/header.php</td><td>Navbar</td><td>Shared navigation with dynamic auth state</td></tr>
    <tr><td>includes/review_modal.php</td><td>Review UI</td><td>Star rating modal for post-order feedback</td></tr>
    </table></div>
</div></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ─── TAB SWITCHING ───────────────────────────────────────────
function sw(id,btn){
    document.querySelectorAll('.tc').forEach(t=>t.classList.remove('act'));
    document.querySelectorAll('.tbtn').forEach(b=>b.classList.remove('act'));
    document.getElementById('tc-'+id).classList.add('act');
    btn.classList.add('act');
    setTimeout(()=>['d0','d1','d2'].forEach(d=>fit(d)),60);
}

// ─── ZOOM / PAN ENGINE ───────────────────────────────────────
const ST={};
function initD(id){
    const svg=document.getElementById(id);
    const cv=document.getElementById('cv-'+id);
    if(!svg||!cv||ST[id])return;
    ST[id]={sc:1,tx:0,ty:0,drag:false,sx:0,sy:0};
    cv.addEventListener('wheel',e=>{
        e.preventDefault();
        const s=ST[id];
        s.sc=Math.min(4,Math.max(.15,s.sc*(e.deltaY>0?.9:1.1)));
        applyT(id);
    },{passive:false});
    cv.addEventListener('mousedown',e=>{
        if(e.button!==0)return;
        const s=ST[id];s.drag=true;
        s.sx=e.clientX-s.tx;s.sy=e.clientY-s.ty;
        cv.style.cursor='grabbing';
    });
    window.addEventListener('mousemove',e=>{
        const s=ST[id];if(!s||!s.drag)return;
        s.tx=e.clientX-s.sx;s.ty=e.clientY-s.sy;applyT(id);
    });
    window.addEventListener('mouseup',()=>{
        const s=ST[id];if(s&&s.drag){s.drag=false;
            const c=document.getElementById('cv-'+id);if(c)c.style.cursor='grab';}
    });
    let ld=0;
    cv.addEventListener('touchstart',e=>{
        if(e.touches.length===1){const s=ST[id];s.drag=true;s.sx=e.touches[0].clientX-s.tx;s.sy=e.touches[0].clientY-s.ty;}
        else if(e.touches.length===2)ld=Math.hypot(e.touches[0].clientX-e.touches[1].clientX,e.touches[0].clientY-e.touches[1].clientY);
    },{passive:true});
    cv.addEventListener('touchmove',e=>{
        e.preventDefault();const s=ST[id];
        if(e.touches.length===1&&s.drag){s.tx=e.touches[0].clientX-s.sx;s.ty=e.touches[0].clientY-s.sy;applyT(id);}
        else if(e.touches.length===2){
            const d=Math.hypot(e.touches[0].clientX-e.touches[1].clientX,e.touches[0].clientY-e.touches[1].clientY);
            if(ld>0){s.sc=Math.min(4,Math.max(.15,s.sc*(d/ld)));applyT(id);}ld=d;
        }
    },{passive:false});
    cv.addEventListener('touchend',()=>{const s=ST[id];if(s)s.drag=false;ld=0;});
    fit(id);
}
function applyT(id){
    const svg=document.getElementById(id);const s=ST[id];
    svg.style.transform='translate('+s.tx+'px,'+s.ty+'px) scale('+s.sc+')';
    const zd=document.getElementById('zd-'+id);
    if(zd)zd.textContent=Math.round(s.sc*100)+'%';
}
function fit(id){
    const svg=document.getElementById(id);const cv=document.getElementById('cv-'+id);
    const s=ST[id];if(!svg||!cv||!s)return;
    const sw2=parseFloat(svg.getAttribute('width'));
    const sh2=parseFloat(svg.getAttribute('height'));
    const cw=cv.clientWidth||cv.offsetWidth;const ch=cv.clientHeight||cv.offsetHeight;
    if(!cw||!ch)return;
    s.sc=Math.min((cw-40)/sw2,(ch-40)/sh2,1);
    s.tx=(cw-sw2*s.sc)/2;s.ty=(ch-sh2*s.sc)/2;
    applyT(id);
}
function zi(id){const s=ST[id];if(s){s.sc=Math.min(4,s.sc*1.2);applyT(id);}}
function zo(id){const s=ST[id];if(s){s.sc=Math.max(.1,s.sc*.85);applyT(id);}}

// ─── SVG EXPORT ──────────────────────────────────────────────
const names={d0:'CafePremium_DFD_Level0_Context',d1:'CafePremium_DFD_Level1_Processes',d2:'CafePremium_DFD_Level2_OrderMgmt'};
function exp(id){
    const svg=document.getElementById(id);
    const ot=svg.style.transform;svg.style.transform='';
    const src='<?xml version="1.0" encoding="UTF-8"?>\n'+new XMLSerializer().serializeToString(svg);
    svg.style.transform=ot;
    const a=document.createElement('a');
    a.href=URL.createObjectURL(new Blob([src],{type:'image/svg+xml;charset=utf-8'}));
    a.download=(names[id]||id)+'.svg';a.click();
}
function exportAll(){['d0','d1','d2'].forEach((id,i)=>setTimeout(()=>exp(id),i*600));}

// ─── DARK / LIGHT ────────────────────────────────────────────
function toggleMode(){
    document.body.classList.toggle('lm');
    const b=document.getElementById('modeBtn');
    b.innerHTML=document.body.classList.contains('lm')?'<i class="fa-solid fa-sun"></i> Dark/Light':'<i class="fa-solid fa-moon"></i> Dark/Light';
}

// ─── INIT ─────────────────────────────────────────────────────
window.addEventListener('load',()=>['d0','d1','d2'].forEach(id=>initD(id)));
window.addEventListener('resize',()=>['d0','d1','d2'].forEach(id=>fit(id)));
</script>
</body>
</html>
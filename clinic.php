<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Plant Clinic — Green Basket Nursery</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;1,9..144,500&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">

<style>

  :root{
    --paper:#f4efe4;
    --paper-deep:#e9e1cd;
    --ink:#25301f;
    --forest:#2f4525;
    --forest-deep:#1c2a16;
    --terracotta:#b8583a;
    --terracotta-deep:#93412a;
    --sage:#8ba178;
    --line: rgba(37,48,31,0.16);
  }

  *{ box-sizing:border-box; }

  body{
    margin:0;
    background:var(--paper);
    color:var(--ink);
    font-family:'Work Sans', sans-serif;
    -webkit-font-smoothing:antialiased;
    overflow-x:hidden;
  }

  h1,h2,h3{
    font-family:'Fraunces', serif;
    margin:0;
    color:var(--forest-deep);
  }

  a{ color:inherit; }

  /* texture: faint leaf-vein grain over the whole page */
  .grain{
    position:fixed;
    inset:0;
    pointer-events:none;
    z-index:5;
    opacity:0.05;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
  }

  /* ---------- breadcrumb bar ---------- */
  .crumb{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:18px 6vw;
    font-size:13px;
    letter-spacing:0.06em;
    text-transform:uppercase;
    border-bottom:1px solid var(--line);
  }
  .crumb a{ text-decoration:none; color:var(--forest); font-weight:600; }
  .crumb a:hover{ color:var(--terracotta); }
  .crumb span{ color:var(--ink); opacity:0.55; }

  /* ---------- hero: split, asymmetric ---------- */
  .hero{
    position:relative;
    display:grid;
    grid-template-columns: 1.15fr 0.85fr;
    align-items:stretch;
    min-height:74vh;
    border-bottom:1px solid var(--line);
  }

  .hero-copy{
    padding:9vh 6vw 8vh 6vw;
    display:flex;
    flex-direction:column;
    justify-content:center;
    position:relative;
    z-index:2;
  }

  .kicker{
    font-size:13px;
    letter-spacing:0.18em;
    text-transform:uppercase;
    color:var(--terracotta-deep);
    font-weight:600;
    margin-bottom:22px;
    opacity:0;
    animation:rise 0.7s ease forwards;
  }

  .hero-copy h1{
    font-size:clamp(40px, 5.4vw, 74px);
    line-height:1.02;
    font-weight:600;
    letter-spacing:-0.01em;
    max-width:11ch;
    opacity:0;
    animation:rise 0.8s ease forwards 0.12s;
  }

  .hero-copy h1 em{
    font-style:italic;
    font-weight:400;
    color:var(--terracotta);
  }

  .hero-copy p{
    margin-top:28px;
    max-width:44ch;
    font-size:17px;
    line-height:1.65;
    color:var(--ink);
    opacity:0;
    animation:rise 0.8s ease forwards 0.24s;
  }

  .hero-actions{
    margin-top:38px;
    display:flex;
    gap:16px;
    align-items:center;
    opacity:0;
    animation:rise 0.8s ease forwards 0.36s;
  }

  .btn-primary{
    background:var(--forest-deep);
    color:var(--paper);
    border:none;
    padding:15px 30px;
    border-radius:100px;
    font-family:'Work Sans', sans-serif;
    font-weight:600;
    font-size:15px;
    cursor:pointer;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    gap:10px;
    transition:transform 0.25s ease, background 0.25s ease;
  }
  .btn-primary:hover{ background:var(--terracotta-deep); transform:translateY(-2px); }
  .btn-primary svg{ transition:transform 0.25s ease; }
  .btn-primary:hover svg{ transform:translateX(3px); }

  .link-ghost{
    font-size:14px;
    font-weight:600;
    text-decoration:underline;
    text-underline-offset:4px;
    text-decoration-color:var(--sage);
  }

  @keyframes rise{
    from{ opacity:0; transform:translateY(16px); }
    to{ opacity:1; transform:translateY(0); }
  }

  /* hero visual: layered botanical rings, CSS/SVG only */
  .hero-visual{
    position:relative;
    background:
      radial-gradient(circle at 70% 30%, rgba(184,88,58,0.16), transparent 55%),
      linear-gradient(155deg, var(--forest) 0%, var(--forest-deep) 100%);
    overflow:hidden;
  }

  .hero-visual svg{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
  }

  .pulse-ring{
    transform-origin:center;
    animation:pulse 3.6s ease-in-out infinite;
  }
  .pulse-ring.r2{ animation-delay:0.6s; }
  .pulse-ring.r3{ animation-delay:1.2s; }

  @keyframes pulse{
    0%,100%{ opacity:0.25; transform:scale(1); }
    50%{ opacity:0.55; transform:scale(1.04); }
  }

  .leaf-badge{
    position:absolute;
    bottom:8%;
    left:10%;
    background:rgba(244,239,228,0.95);
    color:var(--forest-deep);
    padding:16px 20px;
    border-radius:16px;
    max-width:230px;
    font-size:13px;
    line-height:1.5;
    box-shadow:0 18px 40px rgba(0,0,0,0.28);
  }
  .leaf-badge strong{
    display:block;
    font-family:'Fraunces', serif;
    font-size:22px;
    font-weight:600;
    margin-bottom:4px;
  }

  /* ---------- section shell ---------- */
  section{
    padding:9vh 6vw;
  }

  .section-head{
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap:40px;
    align-items:end;
    margin-bottom:56px;
  }
  .section-head h2{
    font-size:clamp(30px, 3.4vw, 46px);
    line-height:1.08;
    font-weight:600;
  }
  .section-head p{
    font-size:16px;
    line-height:1.7;
    color:var(--ink);
    opacity:0.8;
  }

  /* ---------- symptom cards: staggered asymmetric grid ---------- */
  .symptoms{
    background:var(--paper-deep);
    border-top:1px solid var(--line);
    border-bottom:1px solid var(--line);
  }

  .symptom-grid{
    display:grid;
    grid-template-columns:repeat(6, 1fr);
    gap:22px;
  }

  .symptom-card{
    grid-column:span 2;
    background:var(--paper);
    border:1px solid var(--line);
    border-radius:20px;
    padding:28px 26px;
    position:relative;
    cursor:default;
    transition:transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
  }
  .symptom-card:nth-child(3n+2){ transform:translateY(22px); }
  .symptom-card:hover{
    transform:translateY(-6px);
    box-shadow:0 22px 44px rgba(37,48,31,0.14);
    border-color:var(--sage);
  }
  .symptom-card:nth-child(3n+2):hover{ transform:translateY(16px); }

  .symptom-card .num{
    font-family:'Fraunces', serif;
    font-style:italic;
    font-size:14px;
    color:var(--terracotta);
    margin-bottom:14px;
    display:block;
  }

  .symptom-card h3{
    font-size:21px;
    font-weight:600;
    margin-bottom:10px;
  }

  .symptom-card .cause{
    font-size:13px;
    text-transform:uppercase;
    letter-spacing:0.06em;
    color:var(--forest);
    font-weight:600;
    opacity:0.75;
    margin-bottom:12px;
  }

  .symptom-card p{
    font-size:14.5px;
    line-height:1.65;
    color:var(--ink);
    opacity:0.85;
    margin:0;
  }

  /* ---------- process rail ---------- */
  .process{
    display:grid;
    grid-template-columns:repeat(4, 1fr);
    gap:0;
    counter-reset:step;
  }
  .step{
    position:relative;
    padding:0 26px 0 0;
    border-right:1px dashed var(--line);
  }
  .step:last-child{ border-right:none; padding-right:0; }
  .step::before{
    counter-increment:step;
    content: counter(step, decimal-leading-zero);
    font-family:'Fraunces', serif;
    font-style:italic;
    font-size:34px;
    color:var(--sage);
    display:block;
    margin-bottom:18px;
  }
  .step h3{
    font-size:18px;
    font-weight:600;
    margin-bottom:10px;
  }
  .step p{
    font-size:14px;
    line-height:1.6;
    opacity:0.8;
    margin:0;
  }

  /* ---------- doctor + booking split ---------- */
  .consult{
    background:var(--forest-deep);
    color:var(--paper);
    border-radius:28px;
    margin:0 6vw 9vh 6vw;
    padding:0;
    display:grid;
    grid-template-columns:0.85fr 1.15fr;
    overflow:hidden;
  }

  .consult-doctor{
    padding:64px 48px;
    position:relative;
    border-right:1px solid rgba(244,239,228,0.14);
  }

  .doctor-avatar{
    width:64px;
    height:64px;
    border-radius:50%;
    background:linear-gradient(135deg, var(--sage), var(--terracotta));
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:'Fraunces', serif;
    font-weight:600;
    font-size:22px;
    color:var(--forest-deep);
    margin-bottom:26px;
  }

  .consult-doctor h2{
    color:var(--paper);
    font-size:30px;
    font-weight:600;
    margin-bottom:6px;
  }

  .consult-doctor .role{
    font-size:13px;
    text-transform:uppercase;
    letter-spacing:0.08em;
    color:var(--sage);
    font-weight:600;
    margin-bottom:22px;
  }

  .consult-doctor p{
    font-size:15px;
    line-height:1.7;
    color:rgba(244,239,228,0.78);
    margin-bottom:28px;
  }

  .consult-facts{
    list-style:none;
    padding:0;
    margin:0;
    font-size:14px;
    color:rgba(244,239,228,0.85);
  }
  .consult-facts li{
    padding:10px 0;
    border-top:1px solid rgba(244,239,228,0.14);
    display:flex;
    justify-content:space-between;
    gap:16px;
  }
  .consult-facts li span:last-child{ color:var(--paper); font-weight:600; }

  /* ---------- form ---------- */
  .consult-form{
    padding:64px 56px;
    background:rgba(244,239,228,0.04);
  }

  .consult-form h3{
    color:var(--paper);
    font-size:22px;
    font-weight:600;
    margin-bottom:8px;
  }
  .consult-form > p{
    color:rgba(244,239,228,0.68);
    font-size:14px;
    margin-bottom:30px;
  }

  .field-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
    margin-bottom:18px;
  }

  .field{ display:flex; flex-direction:column; gap:8px; }
  .field.full{ grid-column:1 / -1; }

  .field label{
    font-size:12.5px;
    text-transform:uppercase;
    letter-spacing:0.06em;
    color:rgba(244,239,228,0.6);
    font-weight:600;
  }

  .field input,
  .field select,
  .field textarea{
    background:rgba(244,239,228,0.08);
    border:1px solid rgba(244,239,228,0.22);
    border-radius:10px;
    padding:13px 14px;
    color:var(--paper);
    font-family:'Work Sans', sans-serif;
    font-size:14.5px;
    outline:none;
    transition:border-color 0.2s ease, background 0.2s ease;
  }
  .field textarea{ resize:vertical; min-height:88px; }
  .field input::placeholder,
  .field textarea::placeholder{ color:rgba(244,239,228,0.35); }

  .field input:focus,
  .field select:focus,
  .field textarea:focus{
    border-color:var(--sage);
    background:rgba(244,239,228,0.13);
  }

  .field select option{ color:var(--ink); }

  .field.error input,
  .field.error select,
  .field.error textarea{
    border-color:#d98b6f;
  }
  .field .err-msg{
    font-size:12px;
    color:#e2a084;
    display:none;
  }
  .field.error .err-msg{ display:block; }

  .consult-form .submit-row{
    display:flex;
    align-items:center;
    gap:18px;
    margin-top:26px;
    flex-wrap:wrap;
  }

  .btn-submit{
    background:var(--terracotta);
    color:var(--paper);
    border:none;
    padding:15px 32px;
    border-radius:100px;
    font-weight:600;
    font-size:15px;
    cursor:pointer;
    font-family:'Work Sans', sans-serif;
    transition:background 0.25s ease, transform 0.25s ease;
  }
  .btn-submit:hover{ background:#a34d33; transform:translateY(-2px); }
  .btn-submit:disabled{ opacity:0.6; cursor:default; transform:none; }

  .submit-note{
    font-size:12.5px;
    color:rgba(244,239,228,0.55);
  }

  .confirm-panel{
    display:none;
    align-items:flex-start;
    gap:14px;
    background:rgba(139,161,120,0.16);
    border:1px solid rgba(139,161,120,0.5);
    border-radius:14px;
    padding:18px 20px;
    margin-top:22px;
  }
  .confirm-panel.show{ display:flex; }
  .confirm-panel svg{ flex-shrink:0; margin-top:2px; }
  .confirm-panel strong{ display:block; color:var(--paper); font-size:14.5px; margin-bottom:4px; }
  .confirm-panel span{ font-size:13px; color:rgba(244,239,228,0.7); }

  /* ---------- footer, matched to site convention ---------- */
  .footer{
    background:#90ee90;
    display:flex;
    justify-content:space-around;
    padding:30px 6vw;
    color:#000;
    flex-wrap:wrap;
    gap:24px;
  }
  .footer-box{ min-width:200px; }
  .footer-box h3{ font-family:'Work Sans', sans-serif; color:#1c2a16; margin-bottom:14px; font-size:16px; }
  .footer-box p{ margin:8px 0; font-size:14px; }

  /* ---------- responsive ---------- */
  @media (max-width: 900px){
    .hero{ grid-template-columns:1fr; }
    .hero-visual{ min-height:340px; order:-1; }
    .section-head{ grid-template-columns:1fr; }
    .symptom-grid{ grid-template-columns:repeat(2, 1fr); }
    .symptom-card{ grid-column:span 1; }
    .symptom-card:nth-child(3n+2){ transform:none; }
    .symptom-card:nth-child(3n+2):hover{ transform:translateY(-6px); }
    .process{ grid-template-columns:1fr 1fr; row-gap:32px; }
    .step{ border-right:none; padding-right:0; }
    .consult{ grid-template-columns:1fr; margin:0 4vw 8vh 4vw; border-radius:20px; }
    .consult-doctor{ border-right:none; border-bottom:1px solid rgba(244,239,228,0.14); padding:44px 32px; }
    .consult-form{ padding:44px 32px; }
    .field-row{ grid-template-columns:1fr; }
  }

</style>
</head>

<body>

<div class="grain"></div>

<nav class="crumb">
  <a href="shop.php">&larr; Green Basket Nursery</a>
  <span>Plant Clinic</span>
</nav>

<header class="hero">
  <div class="hero-copy">
    <div class="kicker">Plant Clinic &mdash; Kolar, Karnataka</div>
    <h1>Your plant looks <em>tired.</em> Let's find out why.</h1>
    <p>Bring us a leaf, a photo, or just a worry. Our resident horticulturist diagnoses the real cause behind wilting, yellowing, and pests &mdash; then sends you home with a plan, not just a bottle of something green.</p>
    <div class="hero-actions">
      <a href="#book" class="btn-primary">
        Book a diagnosis
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8H13M13 8L9 4M13 8L9 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </a>
      <a href="#symptoms" class="link-ghost">See common symptoms</a>
    </div>
  </div>
  <div class="hero-visual">
    <svg viewBox="0 0 400 500" preserveAspectRatio="xMidYMid slice">
      <circle class="pulse-ring r1" cx="220" cy="230" r="70" stroke="#e9e1cd" stroke-width="1" fill="none" opacity="0.3"/>
      <circle class="pulse-ring r2" cx="220" cy="230" r="120" stroke="#e9e1cd" stroke-width="1" fill="none" opacity="0.2"/>
      <circle class="pulse-ring r3" cx="220" cy="230" r="170" stroke="#e9e1cd" stroke-width="1" fill="none" opacity="0.12"/>
      <path d="M220 230 C170 190, 160 120, 205 70 C250 120, 240 190, 220 230 Z" fill="#8ba178" opacity="0.85"/>
      <path d="M220 230 C260 210, 320 220, 340 270 C290 290, 240 270, 220 230 Z" fill="#b8583a" opacity="0.55"/>
      <path d="M220 230 C180 260, 130 270, 95 240 C130 210, 185 210, 220 230 Z" fill="#e9e1cd" opacity="0.35"/>
      <line x1="220" y1="230" x2="220" y2="410" stroke="#e9e1cd" stroke-width="2" opacity="0.4"/>
    </svg>
    <div class="leaf-badge">
      <strong>612</strong>
      plants diagnosed at the clinic bench this year
    </div>
  </div>
</header>

<section id="symptoms" class="symptoms">
  <div class="section-head">
    <h2>Start with what you're seeing</h2>
    <p>Most plant trouble falls into a handful of patterns. Find the closest match below &mdash; it'll help you describe the problem faster when you book, and might save you a trip entirely.</p>
  </div>

  <div class="symptom-grid">

    <div class="symptom-card">
      <span class="num">01</span>
      <div class="cause">Overwatering &middot; poor drainage</div>
      <h3>Yellowing lower leaves</h3>
      <p>Leaves turn pale from the base upward and feel soft, not crisp. Usually roots sitting in water. Check the pot for standing water 20 minutes after a soak.</p>
    </div>

    <div class="symptom-card">
      <span class="num">02</span>
      <div class="cause">Low humidity &middot; salt buildup</div>
      <h3>Crisp brown leaf tips</h3>
      <p>Edges and tips turn papery brown while the rest of the leaf stays green. Common near heaters, or with tap water high in fluoride and salts.</p>
    </div>

    <div class="symptom-card">
      <span class="num">03</span>
      <div class="cause">Mealybugs &middot; spider mites</div>
      <h3>Sticky residue or fine webbing</h3>
      <p>Cottony clumps in leaf joints, or a faint web under leaves with pinprick speckling on top. Catch it early &mdash; both spread fast to neighboring pots.</p>
    </div>

    <div class="symptom-card">
      <span class="num">04</span>
      <div class="cause">Root rot &middot; fungal infection</div>
      <h3>Wilting despite wet soil</h3>
      <p>The plant droops even though the soil is damp. Pull it gently &mdash; if roots are brown and mushy rather than white and firm, it's rot, not thirst.</p>
    </div>

    <div class="symptom-card">
      <span class="num">05</span>
      <div class="cause">Low light &middot; nitrogen shortage</div>
      <h3>Leggy, stretched-out growth</h3>
      <p>Long gaps between leaves, new growth pale and thin, plant leaning hard toward the window. Fixable with light rotation and a feeding schedule.</p>
    </div>

    <div class="symptom-card">
      <span class="num">06</span>
      <div class="cause">Transplant shock &middot; cold draft</div>
      <h3>Sudden leaf drop</h3>
      <p>Several healthy-looking leaves fall within days of a move, repotting, or a cold night. Often temporary &mdash; but worth ruling out root damage.</p>
    </div>

  </div>
</section>

<section>
  <div class="section-head">
    <h2>How a clinic visit works</h2>
    <p>Fifteen minutes at the bench, most of the time. Longer if your fern has really been through something.</p>
  </div>
  <div class="process">
    <div class="step">
      <h3>Bring it in</h3>
      <p>Pot, cutting, or clear photos of the leaves, stem base, and roots if you can get them.</p>
    </div>
    <div class="step">
      <h3>We examine</h3>
      <p>Soil moisture, root condition, leaf pattern, and a look under the leaves for pests with a loupe.</p>
    </div>
    <div class="step">
      <h3>You get a diagnosis</h3>
      <p>Plain-language explanation of what's actually wrong, not a guess at every possible cause.</p>
    </div>
    <div class="step">
      <h3>A written care plan</h3>
      <p>Watering schedule, treatment if needed, and a re-check date so you know it's working.</p>
    </div>
  </div>
</section>

<section id="book" class="consult" style="padding:0;">
  <div class="consult-doctor">
    <div class="doctor-avatar">CR</div>
    <h2>Chandrakala Reddy</h2>
    <div class="role">Senior Horticulturist, Clinic Lead</div>
    <p>Fourteen years walking people through wilting monsteras and confused tomato plants. Chandrakala runs the clinic bench Tuesday through Sunday and personally reviews every intake form before your visit.</p>
    <ul class="consult-facts">
      <li><span>Diagnosis visit</span> <span>&#8377;149</span></li>
      <li><span>Follow-up re-check</span> <span>Free within 14 days</span></li>
      <li><span>Typical wait</span> <span>Same day &ndash; next day</span></li>
      <li><span>Clinic bench hours</span> <span>10:00 &ndash; 18:30</span></li>
    </ul>
  </div>

  <div class="consult-form">
    <h3>Book a diagnosis</h3>
    <p>Tell us what's going on. We'll confirm a bench slot by phone within a few hours.</p>

    <form id="clinicForm" novalidate>
      <div class="field-row">
        <div class="field" data-field="name">
          <label for="ownerName">Your name</label>
          <input type="text" id="ownerName" placeholder="e.g. Meera Deshpande">
          <span class="err-msg">Please tell us your name.</span>
        </div>
        <div class="field" data-field="phone">
          <label for="ownerPhone">Phone number</label>
          <input type="tel" id="ownerPhone" placeholder="e.g. 98450 12233">
          <span class="err-msg">A 10-digit phone number helps us confirm your slot.</span>
        </div>
      </div>

      <div class="field-row">
        <div class="field" data-field="plant">
          <label for="plantType">Plant type</label>
          <input type="text" id="plantType" placeholder="e.g. Money plant, Areca palm">
          <span class="err-msg">Even a rough guess is fine.</span>
        </div>
        <div class="field" data-field="symptom">
          <label for="symptomSelect">Closest symptom</label>
          <select id="symptomSelect">
            <option value="">Choose one&hellip;</option>
            <option>Yellowing lower leaves</option>
            <option>Crisp brown leaf tips</option>
            <option>Sticky residue or webbing</option>
            <option>Wilting despite wet soil</option>
            <option>Leggy, stretched-out growth</option>
            <option>Sudden leaf drop</option>
            <option>Something else</option>
          </select>
          <span class="err-msg">Pick the closest match, or "Something else".</span>
        </div>
      </div>

      <div class="field-row">
        <div class="field full" data-field="notes">
          <label for="notes">What's happening</label>
          <textarea id="notes" placeholder="When did you first notice it? Any recent repotting, watering changes, or new spot in the house?"></textarea>
          <span class="err-msg">A couple of sentences is enough to get started.</span>
        </div>
      </div>

      <div class="submit-row">
        <button type="submit" class="btn-submit" id="submitBtn">Request my slot</button>
        <span class="submit-note">No payment now &mdash; you pay &#8377;149 at the bench.</span>
      </div>

      <div class="confirm-panel" id="confirmPanel">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="9" stroke="#8ba178" stroke-width="1.4"/><path d="M6 10.5L8.7 13L14 7.5" stroke="#8ba178" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <div>
          <strong id="confirmName">Request received.</strong>
          <span>Chandrakala's team will call within a few hours to confirm your bench slot. Keep your phone nearby.</span>
        </div>
      </div>
    </form>
  </div>
</section>

<div class="footer">
  <div class="footer-box">
    <h3>About the Clinic</h3>
    <p>Part of Green Basket Nursery, offering plant diagnosis and care plans alongside our indoor, outdoor, and pot collections.</p>
  </div>
  <div class="footer-box">
    <h3>Visit</h3>
    <p>Green Basket Nursery</p>
    <p>Kolar, Karnataka</p>
    <p>Phone: +91 83101 35530</p>
  </div>
  <div class="footer-box">
    <h3>Clinic Hours</h3>
    <p>Tuesday &ndash; Sunday</p>
    <p>10:00 AM &ndash; 6:30 PM</p>
    <p>Closed Mondays</p>
  </div>
</div>

<script>
(function(){
  var form = document.getElementById('clinicForm');
  var confirmPanel = document.getElementById('confirmPanel');
  var confirmName = document.getElementById('confirmName');
  var submitBtn = document.getElementById('submitBtn');

  var validators = {
    name: function(){ return document.getElementById('ownerName').value.trim().length > 1; },
    phone: function(){ return document.getElementById('ownerPhone').value.replace(/\D/g,'').length >= 10; },
    plant: function(){ return document.getElementById('plantType').value.trim().length > 1; },
    symptom: function(){ return document.getElementById('symptomSelect').value !== ''; },
    notes: function(){ return document.getElementById('notes').value.trim().length > 4; }
  };

  form.addEventListener('submit', function(e){
    e.preventDefault();
    var allValid = true;

    Object.keys(validators).forEach(function(key){
      var wrapper = form.querySelector('[data-field="' + key + '"]');
      var valid = validators[key]();
      wrapper.classList.toggle('error', !valid);
      if(!valid) allValid = false;
    });

    if(!allValid){
      confirmPanel.classList.remove('show');
      return;
    }

    var name = document.getElementById('ownerName').value.trim();
    confirmName.textContent = 'Thanks, ' + name.split(' ')[0] + ' — request received.';
    confirmPanel.classList.add('show');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Request sent';
  });

  Object.keys(validators).forEach(function(key){
    var wrapper = form.querySelector('[data-field="' + key + '"]');
    var input = wrapper.querySelector('input, select, textarea');
    input.addEventListener('input', function(){
      if(validators[key]()) wrapper.classList.remove('error');
    });
  });
})();
</script>

</body>
</html>

@extends('layouts.app')

@section('title', 'Legal — Privacy, Terms, Cookies & Policies | GWISS')
@section('meta_description', 'Read the GWISS legal centre: privacy policy, terms & conditions, cookie policy and school policies. God\'s Wisdom International Secondary School, Ozubulu, Anambra State.')
@section('og_title', 'GWISS Legal Centre — Privacy, Terms, Cookies & Policies')
@section('og_description', 'Everything you need to know about how GWISS protects your data, the terms of using our website and services, how cookies are used, and our school-wide policies.')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:opsz,wght@9..144,500;9..144,700&display=swap" rel="stylesheet">
<style>
.legal-page{
  --navy:#0B1F4B; --navy-2:#13306F; --ink:#0A1226; --gold:#E0B43A; --gold-soft:#FBF1CF; --gold-dk:#7A5B08;
  --paper:#F5F6FA; --white:#fff; --muted:#5A6479; --line:#E1E5EF; --sky:#2C6E9B; --crimson:#9B2033;
  --head:'Fraunces',Georgia,serif; --body:'DM Sans',system-ui,sans-serif;
  --r-lg:28px; --r-md:16px; --r-sm:10px; --nav-h:78px;
  font-family:var(--body); color:var(--ink); background:var(--paper); line-height:1.7;
  -webkit-font-smoothing:antialiased; overflow-x:clip;
}
.legal-page *{box-sizing:border-box}
.legal-page h1,.legal-page h2,.legal-page h3,.legal-page h4{font-family:var(--head);font-weight:700;line-height:1.15;letter-spacing:-.02em;margin:0;text-wrap:balance}
.legal-page p{margin:0}
.legal-page :focus-visible{outline:3px solid var(--gold);outline-offset:3px;border-radius:6px}
.wrap{width:min(1180px,92%);margin-inline:auto}
.btn{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:0 24px;border-radius:999px;font-weight:700;font-size:.92rem;border:1.5px solid transparent;text-decoration:none;transition:background .2s,transform .2s,border-color .2s}
.btn-gold{background:var(--gold);color:var(--ink)} .btn-gold:hover{background:#ECC456;transform:translateY(-2px)}
.btn-ghost{border-color:rgba(255,255,255,.35);color:#fff} .btn-ghost:hover{border-color:var(--gold);color:var(--gold)}

/* Hero */
.hero{background:var(--navy);color:#fff;padding:clamp(56px,8vw,96px) 0 clamp(112px,12vw,140px);position:relative;overflow:hidden}
.hero::after{content:'';position:absolute;width:620px;height:620px;right:-180px;top:-240px;border-radius:50%;background:radial-gradient(circle,rgba(224,180,58,.28),transparent 68%)}
.hero .wrap{position:relative;z-index:1}
.crumb{display:flex;gap:8px;font-size:.86rem;color:#9AA6C2;margin-bottom:28px}
.crumb a{color:var(--gold);text-decoration:none} .crumb a:hover{text-decoration:underline}
.hero h1{font-size:clamp(2.5rem,6vw,4.6rem);font-weight:500;max-width:14ch}
.hero h1 em{font-style:italic;color:var(--gold)}
.hero p{margin:22px 0 26px;max-width:56ch;color:#C9D3EA;font-size:1.08rem}
.hero-meta{display:flex;gap:8px;flex-wrap:wrap}
.hero-meta span{padding:6px 14px;border-radius:999px;border:1px solid rgba(255,255,255,.18);font-size:.84rem;color:#C9D3EA}

/* Stats */
.stats{position:relative;z-index:3;margin-top:-60px}
.stats .wrap{display:grid;grid-template-columns:repeat(4,1fr);background:var(--white);border:1px solid var(--line);border-radius:var(--r-lg);box-shadow:0 24px 50px -28px rgba(11,31,75,.35);overflow:hidden}
.stats div{padding:24px 16px;text-align:center;border-right:1px solid var(--line)}
.stats div:last-child{border:0}
.stats b{display:block;font:700 clamp(1.5rem,3.6vw,2.3rem) var(--head);color:var(--navy);line-height:1.1}
.stats span{font-size:.86rem;color:var(--muted)}
@media(max-width:640px){.stats .wrap{grid-template-columns:repeat(2,1fr)}.stats div:nth-child(2){border-right:0}.stats div:nth-child(-n+2){border-bottom:1px solid var(--line)}}

/* Tabs */
.tabs-bar{position:sticky;top:var(--nav-h);z-index:30;padding:14px 0;background:rgba(245,246,250,.92);backdrop-filter:blur(12px)}
.tabs{display:flex;gap:6px;overflow-x:auto;scrollbar-width:none}
.tabs::-webkit-scrollbar{display:none}
.tabs button{padding:10px 20px;border-radius:999px;border:1px solid var(--line);background:var(--white);font:500 .92rem var(--body);color:var(--muted);cursor:pointer;white-space:nowrap;min-height:44px;transition:all .2s}
.tabs button:hover{border-color:var(--navy);color:var(--navy)}
.tabs button[aria-selected="true"]{background:var(--navy);border-color:var(--navy);color:#fff}

/* Layout */
.body{padding:24px 0 clamp(64px,9vw,104px)}
.layout{display:block}
.toc-m{background:var(--white);border:1px solid var(--line);border-radius:var(--r-md);margin-bottom:20px;overflow:hidden}
.toc-m button{width:100%;min-height:52px;padding:0 18px;display:flex;justify-content:space-between;align-items:center;background:none;border:0;font:700 1rem var(--head);color:var(--navy);cursor:pointer}
.toc-m .chev{width:9px;height:9px;border-right:2px solid currentColor;border-bottom:2px solid currentColor;transform:rotate(45deg);transition:transform .25s}
.toc-m button[aria-expanded="true"] .chev{transform:rotate(-135deg)}
.toc-m .list{max-height:0;overflow:hidden;transition:max-height .35s;border-top:1px solid transparent}
.toc-m .list.open{max-height:60vh;overflow-y:auto;border-top-color:var(--line)}
.toc{display:none}
.toc ul{list-style:none;margin:0;padding:8px}
.toc a{display:block;padding:9px 14px;border-radius:var(--r-sm);font-size:.9rem;color:var(--muted);text-decoration:none;border-left:3px solid transparent;min-height:40px}
.toc a:hover{background:var(--paper);color:var(--navy)}
.toc a.on{background:var(--gold-soft);color:var(--gold-dk);border-left-color:var(--gold);font-weight:700}
@media(min-width:1000px){
  .layout{display:grid;grid-template-columns:260px minmax(0,1fr);gap:40px;align-items:start}
  .toc-m{display:none}
  .toc{display:block;position:sticky;top:calc(var(--nav-h) + 84px);background:var(--white);border:1px solid var(--line);border-radius:var(--r-md);padding:12px;max-height:calc(100vh - var(--nav-h) - 110px);overflow-y:auto}
  .toc h4{font:700 1rem var(--head);padding:8px 14px 4px;color:var(--navy)}
}

/* Document */
.doc{background:var(--white);border:1px solid var(--line);border-radius:var(--r-lg);padding:clamp(22px,4.5vw,56px);min-width:0}
.panel{display:none;max-width:72ch}
.panel.on{display:block;animation:fade .4s}
@keyframes fade{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}
.doc h2{font-size:clamp(1.9rem,4vw,2.8rem);color:var(--navy);margin-bottom:10px}
.meta{display:flex;flex-wrap:wrap;gap:6px 18px;font-size:.86rem;color:var(--muted);padding-bottom:20px;margin-bottom:24px;border-bottom:1px solid var(--line)}
.meta b{color:var(--ink)}
.doc h3{font-size:clamp(1.25rem,2.4vw,1.55rem);color:var(--navy);margin:38px 0 10px;scroll-margin-top:170px}
.doc h4{font:700 1rem var(--body);letter-spacing:0;color:var(--ink);margin:20px 0 6px}
.doc p{margin-bottom:14px}
.doc p.small{font-size:.86rem;color:var(--muted)}
.doc ul,.doc ol{padding-left:22px;margin:0 0 16px}
.doc li{margin-bottom:8px}
.doc li::marker{color:var(--gold-dk)}
.doc a{color:var(--navy);font-weight:700;text-decoration:underline;text-decoration-color:var(--gold);text-underline-offset:3px}
.doc a:hover{color:var(--gold-dk)}
.note{padding:16px 20px;border-radius:var(--r-md);background:var(--gold-soft);border-left:4px solid var(--gold);color:#4A3A07;margin:0 0 24px;font-size:.95rem}
.note.info{background:#EAF3FA;border-left-color:var(--sky);color:#16405F}
.note.warn{background:#FBECEE;border-left-color:var(--crimson);color:#6B1624}

/* Tables */
.doc table{width:100%;border-collapse:separate;border-spacing:0;margin:14px 0 24px;font-size:.92rem;border:1px solid var(--line);border-radius:var(--r-md);overflow:hidden}
.doc th{background:var(--navy);color:#fff;text-align:left;padding:12px 16px;font-weight:700}
.doc td{padding:12px 16px;border-top:1px solid var(--line);vertical-align:top}
.doc tbody tr:nth-child(even) td{background:var(--paper)}
@media(max-width:700px){
  .doc table,.doc thead,.doc tbody,.doc tr,.doc td{display:block;width:100%}
  .doc table{border:0;border-radius:0}
  .doc thead{display:none}
  .doc tr{border:1px solid var(--line);border-radius:var(--r-md);margin-bottom:10px;overflow:hidden}
  .doc tbody tr:nth-child(even) td{background:transparent}
  .doc td:first-child{border-top:0}
  .doc td::before{content:attr(data-label);display:block;font-size:.8rem;font-weight:700;color:var(--gold-dk)}
}

/* CTA */
.cta{background:var(--navy);color:#fff;text-align:center;padding:clamp(64px,9vw,104px) 0}
.cta h2{font-size:clamp(2rem,4.5vw,3.2rem);max-width:16ch;margin:0 auto 16px;font-weight:500}
.cta h2 em{font-style:italic;color:var(--gold)}
.cta p{color:#C9D3EA;max-width:50ch;margin:0 auto 28px}
.cta .row{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}

@media(prefers-reduced-motion:reduce){.legal-page *{animation-duration:.01ms!important;transition-duration:.01ms!important;scroll-behavior:auto!important}}
@media print{
  .hero,.stats,.tabs-bar,.toc,.toc-m,.cta{display:none!important}
  .legal-page{background:#fff}.doc{border:0;padding:0}
  .panel{display:block!important;max-width:none;page-break-before:always}.panel:first-child{page-break-before:auto}
}
</style>
@endpush

@section('content')
@php
  $validTabs = ['privacy','terms','cookies','policies'];
  $activeTab = in_array(request('tab'), $validTabs, true) ? request('tab') : 'privacy';
  $tabs = ['privacy'=>'Privacy','terms'=>'Terms','cookies'=>'Cookies','policies'=>'School policies'];
  $tabTitles = ['privacy'=>'Privacy Policy','terms'=>'Terms & Conditions','cookies'=>'Cookie Policy','policies'=>'School Policies'];
@endphp

<div class="legal-page" id="legal">

  <header class="hero">
    <div class="wrap">
      <nav class="crumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span>/</span><span>Legal</span></nav>
      <h1>Clear terms, <em>honest policies.</em></h1>
      <p>How GWISS protects your data, the terms for using our website and services, how we use cookies, and the rules that guide our school community, all in one place.</p>
      <div class="hero-meta"><span>Updated 4 September 2026</span><span>Version 1.0</span><span>Governed by the laws of Nigeria</span></div>
    </div>
  </header>

  <div class="stats">
    <div class="wrap">
      <div><b>4</b><span>Documents</span></div>
      <div><b>NDPA</b><span>Data protection</span></div>
      <div><b>SSL</b><span>Encrypted</span></div>
      <div><b>30 days</b><span>To answer data requests</span></div>
    </div>
  </div>

  <div class="tabs-bar">
    <div class="wrap">
      <div class="tabs" role="tablist" aria-label="Legal documents">
        @foreach($tabs as $key => $label)
          <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" aria-selected="{{ $activeTab === $key ? 'true' : 'false' }}" data-tab="{{ $key }}" title="{{ $tabTitles[$key] }}">{{ $label }}</button>
        @endforeach
      </div>
    </div>
  </div>

  <section class="body">
    <div class="wrap layout">

      <div class="toc-m">
        <button type="button" id="tocMobileToggle" aria-expanded="false" aria-controls="tocMobileList"><span>On this page</span><span class="chev" aria-hidden="true"></span></button>
        <div class="list" id="tocMobileList"><ul id="tocListMobile" style="list-style:none;margin:0;padding:8px"></ul></div>
      </div>

      <aside class="toc" aria-label="On this page">
        <h4>On this page</h4>
        <ul id="tocList"></ul>
      </aside>

      <article class="doc" aria-live="polite">

        {{-- PRIVACY --}}
        <div class="panel {{ $activeTab === 'privacy' ? 'on' : '' }}" id="panel-privacy" role="tabpanel" aria-labelledby="tab-privacy" tabindex="0">
          <h2>Privacy Policy</h2>
          <p class="meta"><span><b>Effective:</b> 4 Sep 2026</span><span><b>Last updated:</b> 4 Sep 2026</span><span><b>Version:</b> 1.0</span></p>

          <div class="note info"><b>In short:</b> We collect only what we need to run the school and our website, we never sell your data, and you have the right to ask what we hold about you or your child.</div>

          <h3 id="privacy-who">1. Who We Are</h3>
          <p>God's Wisdom International Secondary School ("GWISS", "we", "us", "our") is a full-boarding secondary school located at <b>Behind UNIZIK Teaching Hospital Permanent Site, Eziora Enugwu, Ozubulu, Ekwusigo L.G.A., Anambra State, Nigeria</b>. We are the data controller for personal information collected through <a href="{{ url('/') }}">{{ parse_url(url('/'), PHP_URL_HOST) }}</a>, the GWISS Portal and our admissions process.</p>
          <p><b>Contact for data matters:</b> <a href="mailto:privacy@gwiss.edu.ng">privacy@gwiss.edu.ng</a> · <a href="tel:+2340000000000">+234 000 000 0000</a></p>

          <h3 id="privacy-what">2. Information We Collect</h3>
          <p>We collect information in three broad ways:</p>
          <h4>a) Information you give us</h4>
          <ul>
            <li><b>Applicants &amp; families:</b> names, dates of birth, contact details, previous school records, photographs and any health information relevant to your child's welfare.</li>
            <li><b>Website visitors:</b> name, email, phone and message when you use our contact form or subscribe to our newsletter.</li>
            <li><b>Portal users:</b> login credentials, role (student / parent / staff / admin) and any content you upload.</li>
          </ul>
          <h4>b) Information we collect automatically</h4>
          <ul>
            <li>IP address, browser type, device type, pages visited and timestamps.</li>
            <li>Cookies and similar technologies (see our <a href="?tab=cookies#cookies-what">Cookie Policy</a>).</li>
          </ul>
          <h4>c) Information from third parties</h4>
          <ul>
            <li>Previous schools, examination bodies (WAEC, NECO, JAMB) and referees.</li>
            <li>Payment processors, when fees are paid online.</li>
          </ul>

          <h3 id="privacy-why">3. How and Why We Use Your Information</h3>
          <table>
            <thead><tr><th>Purpose</th><th>Lawful basis (NDPA)</th></tr></thead>
            <tbody>
              <tr><td data-label="Purpose">Processing admissions applications</td><td data-label="Lawful basis">Contract / legitimate interest</td></tr>
              <tr><td data-label="Purpose">Delivering education and boarding services</td><td data-label="Lawful basis">Contract</td></tr>
              <tr><td data-label="Purpose">Communicating with parents, guardians and staff</td><td data-label="Lawful basis">Contract / legitimate interest</td></tr>
              <tr><td data-label="Purpose">Health, safety and safeguarding</td><td data-label="Lawful basis">Vital interest / legal obligation</td></tr>
              <tr><td data-label="Purpose">Billing, fees and financial records</td><td data-label="Lawful basis">Legal obligation</td></tr>
              <tr><td data-label="Purpose">Website analytics and improvement</td><td data-label="Lawful basis">Consent / legitimate interest</td></tr>
              <tr><td data-label="Purpose">Marketing and newsletters</td><td data-label="Lawful basis">Consent (opt-in)</td></tr>
            </tbody>
          </table>

          <h3 id="privacy-share">4. Who We Share With</h3>
          <p>We do <b>not</b> sell your personal data. We share it only with:</p>
          <ul>
            <li><b>Service providers</b> who help us run the website, portal, email and payments — all bound by confidentiality.</li>
            <li><b>Regulators and authorities</b> such as WAEC, NECO, JAMB, the Anambra State Ministry of Education and law enforcement, where required by law.</li>
            <li><b>Medical professionals</b>, in a genuine emergency or for your child's wellbeing.</li>
          </ul>

          <h3 id="privacy-retention">5. How Long We Keep It</h3>
          <ul>
            <li><b>Applicant records (not enrolled):</b> up to 24 months.</li>
            <li><b>Student academic records:</b> retained permanently (in line with Nigerian education-record norms).</li>
            <li><b>Website enquiries:</b> up to 24 months.</li>
            <li><b>Financial records:</b> 7 years, in line with tax rules.</li>
          </ul>

          <h3 id="privacy-security">6. How We Protect It</h3>
          <p>We use TLS/SSL encryption in transit, hashed passwords, role-based access controls and regular backups. Staff access is restricted on a need-to-know basis and we review our controls regularly. No system is 100% secure, but we work hard to safeguard your data.</p>

          <h3 id="privacy-rights">7. Your Rights</h3>
          <p>Under the <b>Nigeria Data Protection Act 2023 (NDPA)</b>, you have the right to:</p>
          <ul>
            <li>Access a copy of the personal data we hold about you.</li>
            <li>Ask us to correct inaccurate or incomplete data.</li>
            <li>Ask us to delete data we no longer need (subject to legal retention obligations).</li>
            <li>Object to, or ask us to restrict, certain processing.</li>
            <li>Withdraw consent at any time (e.g. for marketing).</li>
            <li>Lodge a complaint with the <b>Nigeria Data Protection Commission (NDPC)</b>.</li>
          </ul>
          <p>To exercise any of these, email <a href="mailto:privacy@gwiss.edu.ng">privacy@gwiss.edu.ng</a>. We respond within <b>30 days</b>.</p>

          <h3 id="privacy-children">8. Children's Privacy</h3>
          <p>Our services are directed to parents and guardians. Where we collect data about a child under 18, we do so with the consent of a parent or guardian, and only for the educational and welfare purposes described above.</p>

          <h3 id="privacy-changes">9. Changes to This Policy</h3>
          <p>We may update this policy from time to time. Material changes will be announced on this page and, where appropriate, by email. The "Last updated" date at the top always reflects the latest version.</p>

          <h3 id="privacy-contact">10. Contact Us</h3>
          <p>Questions? Email <a href="mailto:privacy@gwiss.edu.ng">privacy@gwiss.edu.ng</a> or write to: The Data Protection Officer, God's Wisdom International Secondary School, Behind UNIZIK Teaching Hospital Permanent Site, Eziora Enugwu, Ozubulu, Anambra State, Nigeria.</p>
        </div>

        {{-- TERMS --}}
        <div class="panel {{ $activeTab === 'terms' ? 'on' : '' }}" id="panel-terms" role="tabpanel" aria-labelledby="tab-terms" tabindex="0">
          <h2>Terms &amp; Conditions</h2>
          <p class="meta"><span><b>Effective:</b> 4 Sep 2026</span><span><b>Last updated:</b> 4 Sep 2026</span><span><b>Version:</b> 1.0</span></p>

          <div class="note"><b>Please read carefully.</b> By using this website, the GWISS Portal, or any of our online services, you agree to these Terms.</div>

          <h3 id="terms-acceptance">1. Acceptance of Terms</h3>
          <p>These Terms &amp; Conditions ("Terms") govern your access to and use of the GWISS website at <a href="{{ url('/') }}">{{ parse_url(url('/'), PHP_URL_HOST) }}</a>, the GWISS Portal and any related online services (collectively, the "Services"). If you do not agree, please do not use the Services.</p>

          <h3 id="terms-use">2. Use of the Services</h3>
          <p>You agree to use the Services only for lawful purposes and in a way that does not infringe the rights of, or restrict the use of, anyone else. In particular, you must not:</p>
          <ul>
            <li>Attempt to gain unauthorised access to the Portal or other users' accounts.</li>
            <li>Upload viruses, malware or any code designed to disrupt the Services.</li>
            <li>Use the Services to send unsolicited commercial communications.</li>
            <li>Copy, scrape or resell any part of the Services without our written permission.</li>
            <li>Impersonate another person or misrepresent your affiliation with GWISS.</li>
          </ul>

          <h3 id="terms-accounts">3. Accounts &amp; Credentials</h3>
          <p>Portal accounts are issued to enrolled students, their parents/guardians, and staff. You are responsible for keeping your login details confidential. Notify us immediately at <a href="mailto:support@gwiss.edu.ng">support@gwiss.edu.ng</a> if you suspect any unauthorised use. We may suspend accounts that breach these Terms.</p>

          <h3 id="terms-admissions">4. Admissions &amp; Fees</h3>
          <p>Submitting an application does not guarantee a place at GWISS. Offers are made subject to the entrance examination, interview, and space availability. All fees quoted are per term and must be paid on or before resumption, in accordance with the school's published fee schedule.</p>

          <h3 id="terms-ip">5. Intellectual Property</h3>
          <p>All content on the Services — including text, design, logos, images and the GWISS crest — is owned by GWISS or our licensors and is protected by Nigerian and international copyright laws. You may view and print pages for personal, non-commercial use only.</p>

          <h3 id="terms-thirdparty">6. Third-Party Links</h3>
          <p>The Services may contain links to third-party websites (for example, Google Maps, WhatsApp, or educational partners). We are not responsible for the content or privacy practices of those sites.</p>

          <h3 id="terms-liability">7. Limitation of Liability</h3>
          <p>To the fullest extent permitted by Nigerian law, GWISS shall not be liable for any indirect, incidental, special or consequential damages arising out of or in connection with your use of the Services. Nothing in these Terms excludes liability that cannot lawfully be excluded — for example, liability for fraud or death/personal injury caused by negligence.</p>

          <h3 id="terms-availability">8. Availability</h3>
          <p>We aim to keep the Services available at all times, but we do not guarantee uninterrupted access. We may suspend the Services for maintenance, upgrades or reasons outside our reasonable control.</p>

          <h3 id="terms-termination">9. Termination</h3>
          <p>We may suspend or terminate your access to the Services at any time if you breach these Terms or if we are required to do so by law. Provisions that by their nature should survive termination (such as intellectual property and liability) will continue to apply.</p>

          <h3 id="terms-law">10. Governing Law</h3>
          <p>These Terms are governed by the laws of the <b>Federal Republic of Nigeria</b>. Any dispute shall be subject to the exclusive jurisdiction of the courts of Anambra State.</p>

          <h3 id="terms-changes">11. Changes to These Terms</h3>
          <p>We may revise these Terms from time to time. The revised version will be posted on this page with an updated "Last updated" date. Continued use of the Services after a change constitutes acceptance of the revised Terms.</p>

          <h3 id="terms-contact">12. Contact</h3>
          <p>Questions about these Terms? Email <a href="mailto:legal@gwiss.edu.ng">legal@gwiss.edu.ng</a>.</p>
        </div>

        {{-- COOKIES --}}
        <div class="panel {{ $activeTab === 'cookies' ? 'on' : '' }}" id="panel-cookies" role="tabpanel" aria-labelledby="tab-cookies" tabindex="0">
          <h2>Cookie Policy</h2>
          <p class="meta"><span><b>Effective:</b> 4 Sep 2026</span><span><b>Last updated:</b> 4 Sep 2026</span><span><b>Version:</b> 1.0</span></p>

          <div class="note info"><b>In short:</b> We use a small number of cookies to keep the site working, remember your preferences and understand how it's used. You can control them in your browser at any time.</div>

          <h3 id="cookies-what">1. What Are Cookies?</h3>
          <p>Cookies are small text files placed on your device when you visit a website. They help the site remember your actions and preferences (such as login state, language and font size) over a period of time, so you don't have to re-enter them on every page.</p>

          <h3 id="cookies-types">2. Types of Cookies We Use</h3>
          <table>
            <thead><tr><th>Category</th><th>What it does</th><th>Example</th></tr></thead>
            <tbody>
              <tr><td data-label="Category"><b>Strictly necessary</b></td><td data-label="What it does">Required for the site and Portal to function. Cannot be switched off.</td><td data-label="Example">Session cookie, CSRF token, login cookie</td></tr>
              <tr><td data-label="Category"><b>Preference</b></td><td data-label="What it does">Remember your settings (e.g. selected portal role).</td><td data-label="Example">Portal tab preference</td></tr>
              <tr><td data-label="Category"><b>Analytics</b></td><td data-label="What it does">Help us understand how visitors use the site so we can improve it.</td><td data-label="Example">Aggregated page-view counts</td></tr>
              <tr><td data-label="Category"><b>Marketing</b></td><td data-label="What it does">Used (only with your consent) to measure the effectiveness of campaigns.</td><td data-label="Example">Social media pixels</td></tr>
            </tbody>
          </table>

          <h3 id="cookies-thirdparty">3. Third-Party Cookies</h3>
          <p>Some features — such as the embedded Google Map on our Contact page or WhatsApp chat links — may set their own cookies. These are controlled by the third party, not by GWISS, and are subject to their own policies.</p>

          <h3 id="cookies-manage">4. How to Manage Cookies</h3>
          <p>You can control and delete cookies through your browser settings. For guidance:</p>
          <ul>
            <li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener noreferrer">Google Chrome</a></li>
            <li><a href="https://support.mozilla.org/en-US/kb/enhanced-tracking-protection-firefox-desktop" target="_blank" rel="noopener noreferrer">Mozilla Firefox</a></li>
            <li><a href="https://support.apple.com/guide/safari/manage-cookies-and-website-data-sfri11471/mac" target="_blank" rel="noopener noreferrer">Safari</a></li>
            <li><a href="https://support.microsoft.com/en-us/microsoft-edge/delete-cookies-in-microsoft-edge-63947406-40ac-c3b8-57b9-2a946a29ae09" target="_blank" rel="noopener noreferrer">Microsoft Edge</a></li>
          </ul>
          <p class="small">Note: disabling strictly necessary cookies may prevent parts of the site — including the Portal — from working correctly.</p>

          <h3 id="cookies-updates">5. Updates</h3>
          <p>We may update this Cookie Policy from time to time. Any changes will appear on this page with an updated "Last updated" date.</p>

          <h3 id="cookies-contact">6. Contact</h3>
          <p>Questions about cookies? Email <a href="mailto:privacy@gwiss.edu.ng">privacy@gwiss.edu.ng</a>.</p>
        </div>

        {{-- SCHOOL POLICIES --}}
        <div class="panel {{ $activeTab === 'policies' ? 'on' : '' }}" id="panel-policies" role="tabpanel" aria-labelledby="tab-policies" tabindex="0">
          <h2>School Policies &amp; Rules</h2>
          <p class="meta"><span><b>Effective:</b> 4 Sep 2026</span><span><b>Last updated:</b> 4 Sep 2026</span><span><b>Version:</b> 1.0</span></p>

          <div class="note warn"><b>Important:</b> Parents and students are expected to carefully read these rules before resumption. Violation of any provision shall not be condoned.</div>

          <h3 id="policies-intro">1. Introduction</h3>
          <p>The purpose of these rules and regulations is to create a safe, respectful, and conducive environment for learning and personal development at God's Wisdom International Secondary School. All boarding students are expected to adhere to these guidelines to ensure a harmonious living and learning atmosphere.</p>

          <h3 id="policies-conduct">2. General Conduct</h3>
          <ul>
            <li><b>Respect:</b> Students must treat staff, fellow students, and the school property with respect at all times.</li>
            <li><b>Discipline:</b> Students are expected to maintain discipline and follow instructions from school authorities without argument.</li>
            <li><b>Behaviour:</b> Any form of bullying, harassment, or discrimination will not be tolerated and may result in disciplinary action.</li>
          </ul>

          <h3 id="policies-attendance">3. Attendance &amp; Punctuality</h3>
          <ul>
            <li><b>Class attendance:</b> All boarding students must attend all classes punctually. Absences must be reported to the school administration with valid reasons.</li>
            <li><b>Curfew:</b> Students must adhere to the established curfew hours for returning to the dormitory. The curfew will be strictly enforced.</li>
          </ul>

          <h3 id="policies-fees">4. School Fees</h3>
          <p>School fees must be paid on or before resumption. <b>Students without evidence of payment at resumption will not be allowed into the school.</b></p>

          <h3 id="policies-boarding">5. Boarding &amp; Dormitory Regulations</h3>
          <p>God's Wisdom International Secondary School offers a comprehensive boarding school system that emphasises academic excellence, moral integrity, and personal development.</p>
          <ul>
            <li>Students arrive at school in their dormitory wear.</li>
            <li><b>Room assignments:</b> Students will be assigned to specific rooms. Room changes must be approved by dormitory supervisors.</li>
            <li><b>Cleanliness:</b> Students are responsible for keeping their rooms clean and organised. Regular inspections will be conducted.</li>
            <li><b>Visitors:</b> No visitors are allowed in the dormitory without prior permission from the dormitory supervisor.</li>
            <li><b>Quiet hours:</b> 10 PM to 6 AM. Noise should be kept to a minimum.</li>
            <li>The school provides grocery services with students operating <b>Tuck Shop Accounts</b> domiciled in the school account. Students shall not carry money on themselves at any time. Accounts are funded with a minimum of ₦10,000.</li>
            <li>Only items listed in the <b>Boarders Requirements</b> are permitted. No provisions may be brought to school.</li>
            <li>The School provides: hostel uniforms, bed, bed sheets, and pillow cases.</li>
            <li>On resumption, students are registered by House Fathers/Mothers and luggage is searched.</li>
            <li><b>Visiting Day:</b> once a term — the second Saturday of the month, 12:00 noon to 4:00 pm. Parents may bring food and drinks.</li>
            <li>No student may possess a mobile phone. All phone communication between parents and students passes through House Fathers/Mothers.</li>
          </ul>

          <h3 id="policies-dress">6. Dress Code</h3>
          <ul>
            <li>Students must wear the prescribed school uniform during school hours and designated activities. No other wear is allowed.</li>
            <li>Casual clothing is <b>not permitted</b> in the hostel.</li>
            <li>Indecent dressing by parents is <b>not permitted</b> on campus. Parents are advised to comply to gain access to the school.</li>
          </ul>

          <h3 id="policies-discipline">7. Discipline</h3>
          <p>Acts of indiscipline such as sexual immorality, cultism, taking of alcohol, smoking etc. shall attract <b>summary expulsion</b>. Punishment for breaking bounds, insubordination, defiance to authority, fighting and stealing shall be decided by the disciplinary committee of the school.</p>

          <h3 id="policies-food">8. Food &amp; Nutrition</h3>
          <ul>
            <li>Students must attend all scheduled meal times. Special dietary needs should be communicated to the school administration in advance.</li>
            <li>Students eat all meals in the dining hall with appropriate cutlery.</li>
            <li>All students enter the dining hall together, pray together, finish within the stipulated time, say the closing prayer together and leave together.</li>
            <li>Food shall not be taken to the dormitories.</li>
          </ul>

          <h3 id="policies-devotion">9. Devotion</h3>
          <ul>
            <li>Every student must have a copy of the Holy Bible (KJV) and the Ancient &amp; Modern hymn book.</li>
            <li>All students must take part in and attend all Christian activities/fellowships organised or allowed by the school.</li>
          </ul>

          <h3 id="policies-bullying">10. Bullying</h3>
          <p>No student (including prefects) is authorised to punish, insult, assault or harass a fellow student for any reason whatsoever. Offenders may be suspended from school.</p>

          <h3 id="policies-damages">11. Payment for Damages</h3>
          <p>Any damage to school furniture, equipment and fittings shall attract a surcharge for the offender, in accordance with the prevailing rate.</p>

          <h3 id="policies-tech">12. Technology Use</h3>
          <ul>
            <li><b>Devices:</b> Personal computers may be used during designated times only. Usage during class hours is prohibited unless permitted by a teacher.</li>
            <li><b>Internet:</b> Internet access is provided for educational purposes only. Any misuse will result in disciplinary action.</li>
          </ul>

          <h3 id="policies-contraband">13. Contrabands</h3>
          <p>Handsets, electronics, video games, music players, heaters, electric cookers, kettles, pressing irons, memory cards, hard disks, external drives, flashes etc. are <b>not permitted</b> on school premises.</p>
          <p><b>Hard drugs and substances:</b> Any child found with hard drugs, cigarettes, alcohol, wines or similar sedatives will be summarily dismissed. GWISS has <b>zero tolerance</b> for these offences.</p>

          <h3 id="policies-health">14. Health &amp; Safety</h3>
          <p>Students must report any illness to the school nurse immediately. Self-medication is not allowed. All health matters shall be referred to the school clinic or hospital approved by the school. Parents are required to fill a form revealing any peculiar ailments and prescribed drugs, with the doctor's name, address, phone number(s) and hospital address.</p>

          <h3 id="policies-parents">15. Parental Involvement</h3>
          <ul>
            <li><b>Communication:</b> Parents are encouraged to communicate with school officials about their child's progress and any concerns.</li>
            <li><b>Meetings:</b> Regular meetings will be held to discuss student welfare, and parents will be invited to participate.</li>
          </ul>

          <h3 id="policies-other">16. Other Regulations &amp; Code of Conduct</h3>
          <ul>
            <li>All students must resume on the first day of resumption, not later than 5:00 pm. Late resumption is penalised.</li>
            <li>Hair must be cut neatly. Perming or weave-on is not allowed. SS3 girls may be permitted to plait their hair.</li>
            <li>Noise-making and loitering are not permitted in the school.</li>
            <li><b>Cult activities:</b> Zero tolerance. Offenders shall be expelled.</li>
            <li>All forms of undue familiarity (boyfriend/girlfriend) are <b>not permitted</b>. Offenders shall be expelled.</li>
            <li>The dominant language on school premises is <b>English</b>.</li>
            <li>Where a student is publicly punished for a grievous offence, the name shall be recorded in the Students Punishment Book.</li>
            <li>Students must wear correct uniforms, be neatly dressed and be prompt in all school activities.</li>
            <li>All students must be at morning assembly by 7:30 am.</li>
            <li>All students must be polite to all members of staff. If late to any occasion, they must apologise to the officer in charge.</li>
            <li>No student may visit staff quarters.</li>
            <li>No student shall use candles or jewellery in the school.</li>
            <li><b>Examination malpractice:</b> Zero tolerance. A student found guilty shall repeat the class or be expelled.</li>
          </ul>

          <h3 id="policies-measures">17. Disciplinary Measures</h3>
          <p>Violations may result in consequences ranging from <b>warnings</b> to <b>suspension</b> or <b>expulsion</b>, depending on severity. A Disciplinary Committee reviews serious infractions and determines appropriate action.</p>

          <h3 id="policies-amendments">18. Amendments</h3>
          <p>These rules and regulations are subject to amendments as deemed necessary by the school administration. Students will be notified of any changes.</p>

          <h3 id="policies-commitment">19. Commitment</h3>
          <p>By signing and acknowledging these rules and regulations, students and their parents contribute positively to the community at God's Wisdom International Secondary School. Adherence fosters an environment where everyone can thrive academically, socially, and personally.</p>
        </div>

      </article>
    </div>
  </section>

  <section class="cta">
    <div class="wrap">
      <h2>Not sure about <em>something?</em></h2>
      <p>If anything in these documents is unclear, or you'd like to exercise a data right, our team is one message away.</p>
      <div class="row">
        <a href="{{ route('contact') }}" class="btn btn-gold">Contact us</a>
        <a href="mailto:privacy@gwiss.edu.ng" class="btn btn-ghost">Email the privacy team</a>
      </div>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script>
(function(){
  'use strict';
  const KEY='gwiss.legal.tab', valid=['privacy','terms','cookies','policies'];
  const tabs=[...document.querySelectorAll('.tabs [role="tab"]')];
  const panels=[...document.querySelectorAll('.panel')];
  const lists=[document.getElementById('tocList'),document.getElementById('tocListMobile')];
  const mToggle=document.getElementById('tocMobileToggle'), mList=document.getElementById('tocMobileList');
  const navH=parseInt(getComputedStyle(document.querySelector('.legal-page')).getPropertyValue('--nav-h'))||78;
  const OFFSET=navH+84;

  function scrollToEl(el){ window.scrollTo({top:el.getBoundingClientRect().top+scrollY-OFFSET,behavior:'smooth'}); }
  function closeMobile(){ if(mToggle){mToggle.setAttribute('aria-expanded','false');mList.classList.remove('open')} }

  mToggle&&mToggle.addEventListener('click',()=>{
    const open=mToggle.getAttribute('aria-expanded')==='true';
    mToggle.setAttribute('aria-expanded',String(!open)); mList.classList.toggle('open',!open);
  });

  function buildTOC(tab){
    const hs=document.querySelectorAll('#panel-'+tab+' h3[id]');
    lists.forEach(ul=>{
      if(!ul) return; ul.innerHTML='';
      hs.forEach(h=>{
        const li=document.createElement('li'), a=document.createElement('a');
        a.href='#'+h.id; a.textContent=h.textContent.replace(/^\d+\.\s*/,'').trim();
        a.addEventListener('click',e=>{
          e.preventDefault(); scrollToEl(h);
          history.replaceState(null,'','?tab='+tab+'#'+h.id); closeMobile();
        });
        li.appendChild(a); ul.appendChild(li);
      });
    });
    observe();
  }

  let io;
  function observe(){
    io&&io.disconnect();
    if(!('IntersectionObserver' in window)) return;
    io=new IntersectionObserver(es=>es.forEach(e=>{
      if(!e.isIntersecting) return;
      lists.forEach(ul=>ul&&ul.querySelectorAll('a').forEach(a=>a.classList.toggle('on',a.getAttribute('href')==='#'+e.target.id)));
    }),{rootMargin:'-'+(OFFSET+10)+'px 0px -65% 0px'});
    document.querySelectorAll('.panel.on h3[id]').forEach(h=>io.observe(h));
  }

  function setTab(tab,save){
    if(!valid.includes(tab)) tab='privacy';
    tabs.forEach(t=>{const on=t.dataset.tab===tab;t.setAttribute('aria-selected',String(on));t.tabIndex=on?0:-1});
    panels.forEach(p=>p.classList.toggle('on',p.id==='panel-'+tab));
    if(save){
      const u=new URL(location.href); u.searchParams.set('tab',tab); u.hash='';
      history.replaceState(null,'',u);
      try{sessionStorage.setItem(KEY,tab)}catch(e){}
    }
    buildTOC(tab);
    const id=location.hash.slice(1), t=id&&document.getElementById(id);
    if(t&&t.closest('.panel')&&t.closest('.panel').id==='panel-'+tab) setTimeout(()=>scrollToEl(t),60);
  }

  tabs.forEach((tab,i)=>{
    tab.addEventListener('click',()=>{ setTab(tab.dataset.tab,true); });
    tab.addEventListener('keydown',e=>{
      let n=null;
      if(e.key==='ArrowRight'||e.key==='ArrowDown') n=tabs[(i+1)%tabs.length];
      else if(e.key==='ArrowLeft'||e.key==='ArrowUp') n=tabs[(i-1+tabs.length)%tabs.length];
      else if(e.key==='Home') n=tabs[0]; else if(e.key==='End') n=tabs[tabs.length-1];
      if(n){e.preventDefault();n.focus();setTab(n.dataset.tab,true)}
    });
  });

  /* In-document links like ?tab=cookies#cookies-what switch tabs without reloading */
  document.querySelectorAll('.doc a[href^="?tab="]').forEach(a=>a.addEventListener('click',e=>{
    e.preventDefault();
    const u=new URL(a.getAttribute('href'),location.href);
    history.replaceState(null,'',u);
    setTab(u.searchParams.get('tab'),false);
  }));

  const urlTab=new URLSearchParams(location.search).get('tab');
  let stored=null; try{stored=sessionStorage.getItem(KEY)}catch(e){}
  setTab(valid.includes(urlTab)?urlTab:(valid.includes(stored)?stored:'privacy'),false);
})();
</script>
@endpush
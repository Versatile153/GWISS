@extends('layouts.app')

@section('title', 'Apply for Admission — God\'s Wisdom International Secondary School')
@section('meta_description', 'Begin your child\'s application to GWISS. Five simple steps — family details, scholar information, academic history, entrance exam, and confirmation. Online for the 2026/2027 session.')

@push('styles')
<style>
/* ============================================================
   ADMISSIONS — "The Digital Prospectus"
   Multi-step registration. Cream paper. Gold seals.
   ============================================================ */
.register-page{
  --ink:#03060F;
  --navy:#0A1F44;
  --navy-deep:#061530;
  --navy-soft:#102a5c;
  --gold:#C9A227;
  --gold-light:#E8C766;
  --gold-deep:#8B6B12;
  --crimson:#8B1E2D;
  --emerald:#1F5F4A;
  --sky:#2C6E9B;
  --ivory:#FBF8F1;
  --paper:#FDFBF6;
  --parchment:#F3ECDD;
  --charcoal:#1C1C1E;
  --slate:#4A5568;
  --line: rgba(10,31,68,.09);
  --line-strong: rgba(10,31,68,.16);
  --line-gold: rgba(201,162,39,.32);

  --font-head:'Cormorant Garamond', Georgia, serif;
  --font-body:'Inter', system-ui, -apple-system, sans-serif;
  --font-mono:'JetBrains Mono', ui-monospace, monospace;
  --font-script:'Great Vibes', cursive;

  --shadow-sm: 0 2px 8px -2px rgba(10,31,68,.06);
  --shadow-md: 0 12px 32px -12px rgba(10,31,68,.14);
  --shadow-lg: 0 24px 60px -20px rgba(10,31,68,.22);
  --grad-gold: linear-gradient(135deg, #E8C766 0%, #C9A227 100%);
  --grad-navy: linear-gradient(150deg, #0A1F44 0%, #1a3a6b 100%);

  --ease: cubic-bezier(.22,.61,.36,1);
  --ease-expo: cubic-bezier(.16,1,.3,1);

  background: var(--paper); color: var(--charcoal);
  font-family: var(--font-body); line-height: 1.65;
  -webkit-font-smoothing: antialiased;
  overflow-x: hidden;
  position: relative;
}
.register-page::before{
  content: ''; position: fixed; inset: 0; pointer-events: none; z-index: 0;
  background-image:
    radial-gradient(rgba(10,31,68,.014) 1px, transparent 1px),
    radial-gradient(rgba(201,162,39,.018) 1px, transparent 1px);
  background-size: 32px 32px, 32px 32px;
  background-position: 0 0, 16px 16px;
  opacity: .85;
}
.register-page h1,.register-page h2,.register-page h3,.register-page h4{
  font-family: var(--font-head); color: var(--navy);
  line-height: 1.1; font-weight: 700; letter-spacing: -.015em;
  text-wrap: balance;
}
.register-page .container{
  width: min(1220px, 94%); margin-inline: auto; position: relative; z-index: 2;
}

/* ---------- HERO ---------- */
.reg-hero{
  position: relative; padding: clamp(64px, 10vw, 120px) 0 clamp(32px, 5vw, 56px);
  background:
    linear-gradient(180deg, var(--paper) 0%, var(--parchment) 100%);
  overflow: hidden; isolation: isolate;
}
.reg-hero::before{
  content: ''; position: absolute; inset: 0; pointer-events: none; z-index: 0;
  background-image:
    linear-gradient(rgba(10,31,68,.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(10,31,68,.04) 1px, transparent 1px);
  background-size: 60px 60px;
  mask-image: radial-gradient(ellipse at center, #000 30%, transparent 85%);
  -webkit-mask-image: radial-gradient(ellipse at center, #000 30%, transparent 85%);
}
.reg-hero .container{ position: relative; z-index: 2; }
.reg-crumb{
  display: flex; gap: 8px; align-items: center; flex-wrap: wrap;
  font-size: .82rem; color: var(--slate); margin-bottom: 20px;
  font-family: var(--font-mono); letter-spacing: .08em;
}
.reg-crumb a{ color: var(--gold-deep); text-decoration: none; font-weight: 600; }
.reg-crumb a:hover{ color: var(--navy); }
.reg-crumb .sep{ opacity: .4; }

.reg-badge{
  display: inline-flex; align-items: center; gap: 10px;
  padding: 8px 16px; border-radius: 999px;
  background: rgba(201,162,39,.14);
  border: 1px solid rgba(201,162,39,.4);
  color: var(--gold-deep);
  font-family: var(--font-mono); font-size: .68rem;
  letter-spacing: .18em; text-transform: uppercase;
  font-weight: 700; margin-bottom: 24px;
}
.reg-badge .dot{
  width: 8px; height: 8px; border-radius: 50%; background: var(--gold);
  box-shadow: 0 0 0 4px rgba(201,162,39,.22);
  animation: regPulse 2s ease-in-out infinite;
}
@keyframes regPulse{
  0%,100%{ box-shadow: 0 0 0 4px rgba(201,162,39,.22); }
  50%{ box-shadow: 0 0 0 9px rgba(201,162,39,.04); }
}

.reg-hero h1{
  font-size: clamp(2rem, 5vw, 3.6rem);
  line-height: 1.02; letter-spacing: -.03em;
  max-width: 18ch; margin: 0 0 20px;
}
.reg-hero h1 .accent{
  font-family: var(--font-script); font-style: italic;
  font-weight: 400;
  background: linear-gradient(135deg, #E8C766, #C9A227 55%, #8B6B12);
  -webkit-background-clip: text; background-clip: text;
  -webkit-text-fill-color: transparent;
}
.reg-hero p.lead{
  max-width: 56ch; color: var(--slate);
  font-size: clamp(.96rem, 1.3vw, 1.08rem);
  margin: 0 0 28px;
}
.reg-hero .meta-row{
  display: flex; flex-wrap: wrap; gap: 24px;
  padding-top: 24px; border-top: 1px solid var(--line);
  font-family: var(--font-mono); font-size: .72rem;
  letter-spacing: .14em; text-transform: uppercase;
  color: var(--slate);
}
.reg-hero .meta-row span{
  display: inline-flex; align-items: center; gap: 8px;
}
.reg-hero .meta-row b{
  color: var(--navy); font-weight: 700;
}

/* ---------- MAIN LAYOUT ---------- */
.reg-main{
  padding: clamp(40px, 6vw, 72px) 0 clamp(80px, 10vw, 140px);
}
.reg-shell{
  display: grid; grid-template-columns: 1fr; gap: 40px;
  align-items: start;
}
@media (min-width: 980px){
  .reg-shell{ grid-template-columns: 1fr 380px; gap: 56px; }
}

/* ---------- STEP INDICATOR ---------- */
.step-rail{
  display: flex; align-items: flex-start; gap: 0;
  margin-bottom: 32px; padding: 0;
  position: relative;
}
.step-rail .step{
  flex: 1; display: flex; flex-direction: column;
  align-items: center; text-align: center;
  position: relative;
  padding: 0 4px;
}
.step-rail .step::before{
  content: ''; position: absolute;
  top: 20px; left: calc(-50% + 20px); right: calc(50% + 20px);
  height: 2px; background: var(--line-strong);
  transition: background .4s var(--ease);
}
.step-rail .step:first-child::before{ display: none; }
.step-rail .step.completed::before,
.step-rail .step.active::before{
  background: var(--grad-gold);
}
.step-rail .step-dot{
  width: 40px; height: 40px; border-radius: 50%;
  background: #fff; border: 2px solid var(--line-strong);
  display: grid; place-items: center;
  font-family: var(--font-mono); font-size: .82rem;
  font-weight: 700; color: var(--slate);
  transition: all .3s var(--ease);
  position: relative; z-index: 1;
  margin-bottom: 10px;
}
.step-rail .step.active .step-dot{
  background: var(--gold); border-color: var(--gold); color: var(--navy);
  box-shadow: 0 0 0 6px rgba(201,162,39,.18);
}
.step-rail .step.completed .step-dot{
  background: var(--grad-gold); border-color: var(--gold); color: var(--navy);
}
.step-rail .step.completed .step-dot::before{
  content: '✓';
  font-family: var(--font-body);
  font-size: .9rem; font-weight: 800;
}
.step-rail .step.completed .step-dot > span{ display: none; }
.step-rail .step-label{
  font-family: var(--font-mono); font-size: .58rem;
  letter-spacing: .1em; text-transform: uppercase;
  color: var(--slate); font-weight: 600;
  line-height: 1.3;
}
.step-rail .step.active .step-label,
.step-rail .step.completed .step-label{ color: var(--navy); }
@media (max-width: 640px){
  .step-rail .step-label{ font-size: .52rem; letter-spacing: .04em; }
  .step-rail .step-dot{ width: 34px; height: 34px; font-size: .72rem; }
  .step-rail .step::before{ top: 17px; }
}

/* ---------- FORM CARD ---------- */
.form-card{
  background: #fff;
  border: 1px solid var(--line);
  border-radius: 20px;
  padding: clamp(28px, 4vw, 48px);
  box-shadow: var(--shadow-lg);
  position: relative;
  overflow: hidden;
}
.form-card::before{
  content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px;
  background: var(--grad-gold);
}
.form-step{ display: none; }
.form-step.active{
  display: block;
  animation: stepIn .5s var(--ease-expo);
}
@keyframes stepIn{
  from{ opacity: 0; transform: translateX(12px); }
  to{ opacity: 1; transform: none; }
}

.step-head{
  margin-bottom: 28px;
  padding-bottom: 20px;
  border-bottom: 1px solid var(--line);
}
.step-head .step-num{
  font-family: var(--font-mono); font-size: .68rem;
  letter-spacing: .22em; text-transform: uppercase;
  color: var(--gold-deep); font-weight: 700;
  margin-bottom: 10px;
}
.step-head h2{
  font-size: clamp(1.4rem, 2.8vw, 2rem);
  margin: 0 0 8px;
}
.step-head p{
  color: var(--slate); font-size: .94rem;
  margin: 0; max-width: 54ch;
}

/* ---------- FORM FIELDS ---------- */
.field-row{
  display: grid; grid-template-columns: 1fr; gap: 18px;
  margin-bottom: 18px;
}
@media (min-width: 600px){
  .field-row.two{ grid-template-columns: 1fr 1fr; }
}
.field{
  display: flex; flex-direction: column; gap: 6px;
  min-width: 0;
}
.field label{
  font-family: var(--font-mono); font-size: .66rem;
  letter-spacing: .12em; text-transform: uppercase;
  color: var(--navy); font-weight: 700;
  display: flex; justify-content: space-between; align-items: baseline;
  gap: 8px;
}
.field label .req{ color: var(--crimson); font-weight: 800; }
.field label .opt{ color: var(--slate); font-weight: 500; font-size: .58rem; }
.field input,
.field select,
.field textarea{
  width: 100%; padding: 12px 14px;
  border: 1.5px solid var(--line-strong);
  border-radius: 10px;
  font-family: var(--font-body); font-size: 15px;
  color: var(--charcoal); background: var(--paper);
  transition: border-color .2s, box-shadow .2s, background .2s;
  min-height: 44px;
}
.field input:focus,
.field select:focus,
.field textarea:focus{
  outline: none;
  border-color: var(--gold);
  background: #fff;
  box-shadow: 0 0 0 4px rgba(201,162,39,.16);
}
.field input:disabled{
  background: var(--parchment); color: var(--slate); cursor: not-allowed;
}
.field textarea{
  resize: vertical; min-height: 90px;
  font-family: var(--font-body);
}
.field .hint{
  font-size: .76rem; color: var(--slate);
  font-style: italic; margin-top: 2px;
}

/* Radio cards */
.radio-group{
  display: grid; grid-template-columns: 1fr; gap: 10px;
  margin-bottom: 18px;
}
@media (min-width: 600px){
  .radio-group.two{ grid-template-columns: 1fr 1fr; }
  .radio-group.three{ grid-template-columns: repeat(3, 1fr); }
}
.radio-card{
  display: flex; align-items: flex-start; gap: 10px;
  padding: 14px 16px;
  border: 1.5px solid var(--line-strong);
  border-radius: 10px;
  background: var(--paper);
  cursor: pointer;
  transition: all .2s var(--ease);
  position: relative;
}
.radio-card:hover{
  border-color: var(--gold);
  background: #fff;
}
.radio-card input[type="radio"],
.radio-card input[type="checkbox"]{
  position: absolute; opacity: 0; pointer-events: none;
}
.radio-card .rc-mark{
  width: 18px; height: 18px; border-radius: 50%;
  border: 2px solid var(--line-strong);
  flex-shrink: 0; margin-top: 2px;
  position: relative;
  transition: all .2s;
}
.radio-card input[type="checkbox"] + .rc-mark{
  border-radius: 4px;
}
.radio-card input:checked ~ .rc-mark{
  border-color: var(--gold);
  background: var(--gold);
  box-shadow: 0 0 0 3px rgba(201,162,39,.2);
}
.radio-card input:checked ~ .rc-mark::after{
  content: ''; position: absolute; inset: 0;
  background:
    radial-gradient(circle at 50% 50%, var(--navy) 0 4px, transparent 5px);
}
.radio-card input[type="checkbox"]:checked ~ .rc-mark::after{
  content: '✓';
  background: none;
  font-family: var(--font-body);
  font-size: .72rem; font-weight: 900;
  color: var(--navy);
  display: grid; place-items: center;
  inset: 0;
}
.radio-card .rc-body{
  flex: 1;
}
.radio-card .rc-body b{
  display: block; font-size: .92rem; color: var(--navy);
  font-weight: 700; margin-bottom: 2px;
}
.radio-card .rc-body span{
  font-size: .82rem; color: var(--slate);
  line-height: 1.4;
}
.radio-card:has(input:checked){
  border-color: var(--gold);
  background: #fff;
  box-shadow: 0 4px 16px -8px rgba(201,162,39,.3);
}

/* Document upload */
.doc-upload{
  display: flex; flex-direction: column; gap: 10px;
  padding: 20px;
  border: 2px dashed var(--line-strong);
  border-radius: 12px;
  background: var(--paper);
  text-align: center;
  transition: all .25s var(--ease);
  cursor: pointer;
  margin-bottom: 12px;
}
.doc-upload:hover{
  border-color: var(--gold);
  background: #fff;
}
.doc-upload .du-icon{
  width: 44px; height: 44px; margin: 0 auto;
  border-radius: 12px;
  background: rgba(201,162,39,.14);
  display: grid; place-items: center;
  font-size: 1.2rem;
}
.doc-upload b{
  font-size: .92rem; color: var(--navy);
}
.doc-upload span{
  font-size: .78rem; color: var(--slate);
}
.doc-upload input{ display: none; }

/* Info note */
.info-note{
  display: flex; gap: 12px; padding: 14px 16px;
  background: rgba(201,162,39,.06);
  border-left: 3px solid var(--gold);
  border-radius: 8px;
  margin-bottom: 20px;
  font-size: .88rem;
  color: var(--slate);
  line-height: 1.55;
}
.info-note b{ color: var(--navy); }

/* Declaration box */
.declaration{
  background: var(--parchment);
  border-radius: 12px;
  padding: 20px;
  margin-bottom: 20px;
  border: 1px solid var(--line);
}
.declaration h4{
  font-size: 1rem; margin-bottom: 10px;
  color: var(--navy);
}
.declaration p{
  font-size: .88rem; color: var(--slate);
  line-height: 1.65; margin: 0 0 14px;
}
.declaration .checkbox-row{
  display: flex; gap: 12px; align-items: flex-start;
  padding: 12px 14px;
  background: #fff;
  border-radius: 8px;
  border: 1px solid var(--line);
  cursor: pointer;
  transition: border-color .2s;
}
.declaration .checkbox-row:hover{ border-color: var(--gold); }
.declaration .checkbox-row input{
  margin-top: 3px; width: 18px; height: 18px;
  accent-color: var(--gold);
  flex-shrink: 0;
}
.declaration .checkbox-row span{
  font-size: .86rem; color: var(--charcoal);
  line-height: 1.5;
}

/* ---------- NAV BUTTONS ---------- */
.form-nav{
  display: flex; justify-content: space-between; align-items: center;
  gap: 12px; margin-top: 32px;
  padding-top: 24px;
  border-top: 1px solid var(--line);
  flex-wrap: wrap;
}
.form-nav .nav-info{
  font-family: var(--font-mono); font-size: .68rem;
  letter-spacing: .14em; text-transform: uppercase;
  color: var(--slate);
  order: 3; width: 100%; text-align: center;
}
@media (min-width: 640px){
  .form-nav .nav-info{ order: 2; width: auto; }
}
.nav-btn{
  display: inline-flex; align-items: center; justify-content: center; gap: 8px;
  padding: 13px 26px; border-radius: 999px;
  font-family: var(--font-body); font-weight: 700;
  font-size: .92rem; letter-spacing: .02em;
  border: none; cursor: pointer;
  min-height: 46px;
  transition: all .3s var(--ease);
  white-space: nowrap;
}
.nav-btn-primary{
  background: var(--grad-gold); color: var(--navy);
  box-shadow: 0 12px 28px -12px rgba(201,162,39,.55);
}
.nav-btn-primary:hover{
  transform: translateY(-2px);
  box-shadow: 0 18px 36px -12px rgba(201,162,39,.75);
}
.nav-btn-secondary{
  background: transparent; color: var(--navy);
  border: 1.5px solid var(--line-strong);
}
.nav-btn-secondary:hover{
  border-color: var(--navy);
  background: rgba(10,31,68,.04);
}
.nav-btn:disabled{
  opacity: .4; cursor: not-allowed;
  transform: none !important;
}

/* ---------- SIDEBAR RECEIPT ---------- */
.receipt{
  position: sticky; top: 100px;
  background: #fff;
  border: 1px solid var(--line);
  border-radius: 16px;
  padding: 24px;
  box-shadow: var(--shadow-md);
}
@media (max-width: 979px){
  .receipt{ position: static; }
}
.receipt::before{
  content: ''; position: absolute; top: -1px; left: 24px; right: 24px;
  height: 4px; background: var(--grad-gold);
  border-radius: 0 0 4px 4px;
}
.receipt-head{
  padding-bottom: 16px;
  margin-bottom: 16px;
  border-bottom: 1px dashed var(--line-strong);
  display: flex; justify-content: space-between; align-items: flex-start;
  gap: 12px;
}
.receipt-head .rh-left h3{
  font-size: 1.15rem; margin: 0 0 4px;
}
.receipt-head .rh-left p{
  font-family: var(--font-mono); font-size: .6rem;
  letter-spacing: .16em; text-transform: uppercase;
  color: var(--slate); margin: 0;
}
.receipt-head .rh-seal{
  width: 40px; height: 40px;
  border-radius: 50%;
  background: var(--grad-gold);
  display: grid; place-items: center;
  font-family: var(--font-head); font-weight: 700;
  font-size: .84rem; color: var(--navy);
  flex-shrink: 0;
  box-shadow: 0 4px 12px -4px rgba(201,162,39,.5);
}
.receipt-ref{
  display: flex; justify-content: space-between; align-items: center;
  padding: 10px 12px;
  background: var(--parchment);
  border-radius: 8px;
  margin-bottom: 18px;
  font-family: var(--font-mono); font-size: .72rem;
}
.receipt-ref .rr-label{
  color: var(--slate); letter-spacing: .1em;
  text-transform: uppercase; font-size: .6rem;
}
.receipt-ref .rr-value{
  color: var(--navy); font-weight: 700;
  letter-spacing: .04em;
}

.receipt-section{
  padding: 12px 0;
  border-bottom: 1px dashed var(--line);
}
.receipt-section:last-of-type{ border-bottom: 0; }
.receipt-section .rs-label{
  font-family: var(--font-mono); font-size: .58rem;
  letter-spacing: .18em; text-transform: uppercase;
  color: var(--gold-deep); font-weight: 700;
  margin-bottom: 6px;
}
.receipt-section .rs-value{
  font-size: .88rem; color: var(--navy);
  font-weight: 600; line-height: 1.4;
}
.receipt-section .rs-value.empty{
  color: var(--slate); font-weight: 400; font-style: italic;
}

.receipt-total{
  margin-top: 18px; padding-top: 16px;
  border-top: 2px solid var(--line-strong);
  display: flex; justify-content: space-between; align-items: baseline;
}
.receipt-total .rt-label{
  font-family: var(--font-mono); font-size: .68rem;
  letter-spacing: .14em; text-transform: uppercase;
  color: var(--slate); font-weight: 700;
}
.receipt-total .rt-value{
  font-family: var(--font-head); font-size: 1.5rem;
  color: var(--navy); font-weight: 700;
  letter-spacing: -.02em;
}
.receipt-foot{
  margin-top: 16px; padding-top: 16px;
  border-top: 1px dashed var(--line-strong);
  font-size: .74rem; color: var(--slate);
  line-height: 1.55;
  display: flex; gap: 8px; align-items: flex-start;
}
.receipt-foot .rf-icon{
  color: var(--gold-deep); flex-shrink: 0;
  font-size: 1rem;
}

/* Sidebar helper card */
.side-help{
  background: var(--navy);
  border-radius: 16px;
  padding: 24px;
  color: #fff;
  margin-top: 20px;
  position: relative;
  overflow: hidden;
  box-shadow: var(--shadow-md);
}
.side-help::before{
  content: ''; position: absolute; inset: 0; pointer-events: none;
  background-image:
    radial-gradient(rgba(201,162,39,.14) 1px, transparent 1px);
  background-size: 24px 24px;
  opacity: .5;
}
.side-help > *{ position: relative; z-index: 1; }
.side-help .sh-label{
  font-family: var(--font-mono); font-size: .6rem;
  letter-spacing: .18em; text-transform: uppercase;
  color: var(--gold-light); font-weight: 700;
  margin-bottom: 10px;
}
.side-help h4{
  color: #fff; font-size: 1.05rem;
  margin: 0 0 8px;
}
.side-help p{
  color: #c7d1e2; font-size: .86rem;
  margin: 0 0 14px; line-height: 1.55;
}
.side-help a{
  display: inline-flex; align-items: center; gap: 6px;
  font-family: var(--font-mono); font-size: .72rem;
  letter-spacing: .12em; text-transform: uppercase;
  color: var(--gold-light); font-weight: 700;
  text-decoration: none;
  border-bottom: 1px solid transparent;
  transition: border-color .2s;
}
.side-help a:hover{ border-color: var(--gold-light); }

/* ---------- SUCCESS STATE ---------- */
.success-shell{
  max-width: 720px; margin: 0 auto; text-align: center;
  padding: clamp(40px, 8vw, 80px) clamp(24px, 5vw, 48px);
  background: #fff;
  border-radius: 24px;
  border: 1px solid var(--line);
  box-shadow: var(--shadow-xl, 0 40px 80px -30px rgba(10,31,68,.35));
  position: relative;
  overflow: hidden;
}
.success-shell::before{
  content: ''; position: absolute; top: 0; left: 0; right: 0; height: 6px;
  background: var(--grad-gold);
}
.success-seal{
  width: 90px; height: 90px; margin: 0 auto 24px;
  border-radius: 50%;
  background: var(--grad-gold);
  display: grid; place-items: center;
  font-size: 2.2rem;
  box-shadow:
    0 0 0 8px rgba(201,162,39,.15),
    0 20px 40px -12px rgba(201,162,39,.5);
  animation: sealPop .8s var(--ease-expo);
}
@keyframes sealPop{
  0%{ transform: scale(.4); opacity: 0; }
  60%{ transform: scale(1.1); }
  100%{ transform: scale(1); opacity: 1; }
}
.success-shell h1{
  font-size: clamp(1.6rem, 4vw, 2.6rem);
  margin: 0 0 16px;
}
.success-shell p{
  color: var(--slate); font-size: clamp(.96rem, 1.3vw, 1.08rem);
  max-width: 52ch; margin: 0 auto 28px;
  line-height: 1.7;
}
.success-shell .s-ref{
  display: inline-flex; align-items: center; gap: 10px;
  padding: 12px 20px;
  background: var(--parchment);
  border-radius: 10px;
  font-family: var(--font-mono); font-size: .82rem;
  letter-spacing: .08em;
  color: var(--navy); font-weight: 700;
  margin-bottom: 32px;
}
.success-shell .s-ref span{
  color: var(--slate); font-weight: 500;
  font-size: .68rem; letter-spacing: .14em;
  text-transform: uppercase;
}
.success-shell .s-actions{
  display: flex; gap: 12px; justify-content: center;
  flex-wrap: wrap;
}
.success-shell .s-actions .nav-btn{ min-width: 160px; }
.success-shell .s-note{
  margin-top: 32px; padding-top: 24px;
  border-top: 1px solid var(--line);
  font-size: .82rem; color: var(--slate);
}

/* Reduce motion */
@media (prefers-reduced-motion: reduce){
  .register-page *, .register-page *::before, .register-page *::after{
    animation-duration: .01ms !important;
    transition-duration: .01ms !important;
  }
}
</style>
@endpush

@section('content')
<div class="register-page">

  {{-- ============ HERO ============ --}}
  <section class="reg-hero">
    <div class="container">
      <nav class="reg-crumb" aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a>
        <span class="sep">/</span>
        <a href="{{ route('admissions') ?? url('/admissions') }}">Admissions</a>
        <span class="sep">/</span>
        <span>Application</span>
      </nav>

      <div class="reg-badge">
        <span class="dot" aria-hidden="true"></span>
        Session 2026/2027 · Applications Open
      </div>

      <h1>Begin the <span class="accent">next chapter.</span></h1>
      <p class="lead">
        Five short steps. No account needed. Save your progress, come back anytime, and receive a decision within 14 days of your entrance exam.
      </p>

      <div class="meta-row">
        <span><b>5</b> steps</span>
        <span>~<b>8</b> min to complete</span>
        <span>Instant <b>reference</b> number</span>
      </div>
    </div>
  </section>

  {{-- ============ MAIN ============ --}}
  <section class="reg-main" id="apply">
    <div class="container">
      <div class="reg-shell">

        {{-- LEFT: FORM --}}
        <div>
          {{-- STEP RAIL --}}
          <div class="step-rail" role="tablist" aria-label="Application steps">
            <div class="step active" data-step="1">
              <div class="step-dot"><span>1</span></div>
              <div class="step-label">Family</div>
            </div>
            <div class="step" data-step="2">
              <div class="step-dot"><span>2</span></div>
              <div class="step-label">Scholar</div>
            </div>
            <div class="step" data-step="3">
              <div class="step-dot"><span>3</span></div>
              <div class="step-label">Academic</div>
            </div>
            <div class="step" data-step="4">
              <div class="step-dot"><span>4</span></div>
              <div class="step-label">Documents</div>
            </div>
            <div class="step" data-step="5">
              <div class="step-dot"><span>5</span></div>
              <div class="step-label">Confirm</div>
            </div>
          </div>

          {{-- FORM CARD --}}
          <div class="form-card">
            <form id="registrationForm" method="POST" action="{{ route('admissions.store') ?? url('/admissions/store') }}" enctype="multipart/form-data" novalidate>
              @csrf

              {{-- ============ STEP 1: FAMILY ============ --}}
              <div class="form-step active" data-step="1">
                <div class="step-head">
                  <div class="step-num">Step 1 of 5</div>
                  <h2>Family details</h2>
                  <p>Tell us about the parent or guardian submitting this application. We'll use these details for all correspondence.</p>
                </div>

                <div class="field-row two">
                  <div class="field">
                    <label for="parentFirst">Parent's first name <span class="req">*</span></label>
                    <input type="text" id="parentFirst" name="parent_first_name" required autocomplete="given-name" placeholder="e.g. Ngozi" />
                  </div>
                  <div class="field">
                    <label for="parentLast">Parent's last name <span class="req">*</span></label>
                    <input type="text" id="parentLast" name="parent_last_name" required autocomplete="family-name" placeholder="e.g. Okafor" />
                  </div>
                </div>

                <div class="field-row two">
                  <div class="field">
                    <label for="parentEmail">Email address <span class="req">*</span></label>
                    <input type="email" id="parentEmail" name="parent_email" required autocomplete="email" placeholder="you@example.com" />
                    <span class="hint">All updates will go to this email.</span>
                  </div>
                  <div class="field">
                    <label for="parentPhone">Phone number <span class="req">*</span></label>
                    <input type="tel" id="parentPhone" name="parent_phone" required autocomplete="tel" placeholder="+234 800 000 0000" />
                  </div>
                </div>

                <div class="field">
                  <label for="parentAddress">Home address <span class="req">*</span></label>
                  <textarea id="parentAddress" name="parent_address" required placeholder="Street, city, state — the address where your family currently resides." rows="3"></textarea>
                </div>

                <div class="field-row two">
                  <div class="field">
                    <label for="parentRelation">Relationship to scholar <span class="req">*</span></label>
                    <select id="parentRelation" name="parent_relation" required>
                      <option value="">Select relationship…</option>
                      <option value="mother">Mother</option>
                      <option value="father">Father</option>
                      <option value="guardian">Legal guardian</option>
                      <option value="other">Other relative</option>
                    </select>
                  </div>
                  <div class="field">
                    <label for="parentOccupation">Occupation <span class="opt">Optional</span></label>
                    <input type="text" id="parentOccupation" name="parent_occupation" placeholder="e.g. Teacher, Engineer, Trader" />
                  </div>
                </div>

                <div class="form-nav">
                  <button type="button" class="nav-btn nav-btn-secondary" disabled>← Back</button>
                  <span class="nav-info">Step 1 of 5</span>
                  <button type="button" class="nav-btn nav-btn-primary" data-next>Continue →</button>
                </div>
              </div>

              {{-- ============ STEP 2: SCHOLAR ============ --}}
              <div class="form-step" data-step="2">
                <div class="step-head">
                  <div class="step-num">Step 2 of 5</div>
                  <h2>About the scholar</h2>
                  <p>The young person you're enrolling. Please use their legal name as it appears on their birth certificate.</p>
                </div>

                <div class="field-row two">
                  <div class="field">
                    <label for="studentFirst">First name <span class="req">*</span></label>
                    <input type="text" id="studentFirst" name="student_first_name" required placeholder="e.g. Chidi" />
                  </div>
                  <div class="field">
                    <label for="studentLast">Last name <span class="req">*</span></label>
                    <input type="text" id="studentLast" name="student_last_name" required placeholder="e.g. Okafor" />
                  </div>
                </div>

                <div class="field-row two">
                  <div class="field">
                    <label for="studentDob">Date of birth <span class="req">*</span></label>
                    <input type="date" id="studentDob" name="student_dob" required />
                  </div>
                  <div class="field">
                    <label for="studentGender">Gender <span class="req">*</span></label>
                    <select id="studentGender" name="student_gender" required>
                      <option value="">Select gender…</option>
                      <option value="male">Male</option>
                      <option value="female">Female</option>
                    </select>
                  </div>
                </div>

                <div class="field-row two">
                  <div class="field">
                    <label for="studentState">State of origin <span class="req">*</span></label>
                    <input type="text" id="studentState" name="student_state" required placeholder="e.g. Anambra" />
                  </div>
                  <div class="field">
                    <label for="studentLga">Local government area <span class="opt">Optional</span></label>
                    <input type="text" id="studentLga" name="student_lga" placeholder="e.g. Ekwusigo" />
                  </div>
                </div>

                <div class="field">
                  <label>Class applying for <span class="req">*</span></label>
                  <div class="radio-group three">
                    <label class="radio-card">
                      <input type="radio" name="class_applying" value="jss1" required />
                      <span class="rc-mark"></span>
                      <div class="rc-body">
                        <b>JSS 1</b>
                        <span>Junior Secondary — Year 1</span>
                      </div>
                    </label>
                    <label class="radio-card">
                      <input type="radio" name="class_applying" value="jss2" />
                      <span class="rc-mark"></span>
                      <div class="rc-body">
                        <b>JSS 2</b>
                        <span>Transfer candidate</span>
                      </div>
                    </label>
                    <label class="radio-card">
                      <input type="radio" name="class_applying" value="jss3" />
                      <span class="rc-mark"></span>
                      <div class="rc-body">
                        <b>JSS 3</b>
                        <span>Transfer candidate</span>
                      </div>
                    </label>
                  </div>
                </div>

                <div class="field">
                  <label>Boarding preference <span class="req">*</span></label>
                  <div class="radio-group two">
                    <label class="radio-card">
                      <input type="radio" name="boarding_pref" value="boarding" required />
                      <span class="rc-mark"></span>
                      <div class="rc-body">
                        <b>Full boarding</b>
                        <span>Resides on campus during the term</span>
                      </div>
                    </label>
                    <label class="radio-card">
                      <input type="radio" name="boarding_pref" value="day" />
                      <span class="rc-mark"></span>
                      <div class="rc-body">
                        <b>Day student</b>
                        <span>Commutes from home daily</span>
                      </div>
                    </label>
                  </div>
                </div>

                <div class="form-nav">
                  <button type="button" class="nav-btn nav-btn-secondary" data-prev>← Back</button>
                  <span class="nav-info">Step 2 of 5</span>
                  <button type="button" class="nav-btn nav-btn-primary" data-next>Continue →</button>
                </div>
              </div>

              {{-- ============ STEP 3: ACADEMIC ============ --}}
              <div class="form-step" data-step="3">
                <div class="step-head">
                  <div class="step-num">Step 3 of 5</div>
                  <h2>Academic history</h2>
                  <p>Help us understand your child's learning journey so far. This shapes how we prepare for their entrance exam.</p>
                </div>

                <div class="field">
                  <label for="prevSchool">Previous / current school <span class="req">*</span></label>
                  <input type="text" id="prevSchool" name="prev_school" required placeholder="Name of primary school attended" />
                </div>

                <div class="field-row two">
                  <div class="field">
                    <label for="prevClass">Last class completed <span class="req">*</span></label>
                    <select id="prevClass" name="prev_class" required>
                      <option value="">Select class…</option>
                      <option value="primary4">Primary 4</option>
                      <option value="primary5">Primary 5</option>
                      <option value="primary6">Primary 6</option>
                      <option value="jss1">JSS 1</option>
                      <option value="jss2">JSS 2</option>
                    </select>
                  </div>
                  <div class="field">
                    <label for="prevYear">Year completed <span class="req">*</span></label>
                    <input type="text" id="prevYear" name="prev_year" required placeholder="e.g. 2026" inputmode="numeric" maxlength="4" />
                  </div>
                </div>

                <div class="field">
                  <label for="prevAddress">School location <span class="opt">Optional</span></label>
                  <input type="text" id="prevAddress" name="prev_school_location" placeholder="City and state" />
                </div>

                <div class="field">
                  <label>Subjects of strongest interest <span class="opt">Optional — choose any</span></label>
                  <div class="radio-group" style="grid-template-columns: repeat(2, 1fr);">
                    <label class="radio-card">
                      <input type="checkbox" name="interests[]" value="mathematics" />
                      <span class="rc-mark"></span>
                      <div class="rc-body"><b>Mathematics</b></div>
                    </label>
                    <label class="radio-card">
                      <input type="checkbox" name="interests[]" value="sciences" />
                      <span class="rc-mark"></span>
                      <div class="rc-body"><b>Sciences</b></div>
                    </label>
                    <label class="radio-card">
                      <input type="checkbox" name="interests[]" value="languages" />
                      <span class="rc-mark"></span>
                      <div class="rc-body"><b>Languages</b></div>
                    </label>
                    <label class="radio-card">
                      <input type="checkbox" name="interests[]" value="arts" />
                      <span class="rc-mark"></span>
                      <div class="rc-body"><b>Arts &amp; Culture</b></div>
                    </label>
                    <label class="radio-card">
                      <input type="checkbox" name="interests[]" value="tech" />
                      <span class="rc-mark"></span>
                      <div class="rc-body"><b>Technology</b></div>
                    </label>
                    <label class="radio-card">
                      <input type="checkbox" name="interests[]" value="sports" />
                      <span class="rc-mark"></span>
                      <div class="rc-body"><b>Sports</b></div>
                    </label>
                  </div>
                </div>

                <div class="field">
                  <label for="learningNeeds">Any learning needs we should know about? <span class="opt">Optional</span></label>
                  <textarea id="learningNeeds" name="learning_needs" rows="3" placeholder="Medical conditions, learning support requirements, allergies — anything that helps us care for your child well."></textarea>
                </div>

                <div class="form-nav">
                  <button type="button" class="nav-btn nav-btn-secondary" data-prev>← Back</button>
                  <span class="nav-info">Step 3 of 5</span>
                  <button type="button" class="nav-btn nav-btn-primary" data-next>Continue →</button>
                </div>
              </div>

              {{-- ============ STEP 4: DOCUMENTS ============ --}}
              <div class="form-step" data-step="4">
                <div class="step-head">
                  <div class="step-num">Step 4 of 5</div>
                  <h2>Documents</h2>
                  <p>Upload the required documents. Accepted formats: PDF, JPG, PNG. Maximum 5MB per file.</p>
                </div>

                <div class="info-note">
                  <span aria-hidden="true">📎</span>
                  <div>
                    <b>You can also bring these documents to the school office</b> during your entrance exam if uploads are not convenient. Your application will still be accepted.
                  </div>
                </div>

                <div class="field">
                  <label>Birth certificate <span class="req">*</span></label>
                  <label class="doc-upload">
                    <div class="du-icon" aria-hidden="true">📄</div>
                    <b>Click to upload birth certificate</b>
                    <span>PDF, JPG or PNG · up to 5MB</span>
                    <input type="file" name="doc_birth_cert" accept=".pdf,.jpg,.jpeg,.png" />
                  </label>
                </div>

                <div class="field">
                  <label>Primary school results <span class="req">*</span></label>
                  <label class="doc-upload">
                    <div class="du-icon" aria-hidden="true">📊</div>
                    <b>Click to upload last term results</b>
                    <span>PDF, JPG or PNG · up to 5MB</span>
                    <input type="file" name="doc_results" accept=".pdf,.jpg,.jpeg,.png" />
                  </label>
                </div>

                <div class="field">
                  <label>Passport photograph <span class="req">*</span></label>
                  <label class="doc-upload">
                    <div class="du-icon" aria-hidden="true">🪪</div>
                    <b>Click to upload passport photo</b>
                    <span>JPG or PNG · recent, white background</span>
                    <input type="file" name="doc_passport" accept=".jpg,.jpeg,.png" />
                  </label>
                </div>

                <div class="field">
                  <label>Any other supporting documents <span class="opt">Optional</span></label>
                  <label class="doc-upload">
                    <div class="du-icon" aria-hidden="true">📎</div>
                    <b>Click to upload additional documents</b>
                    <span>Transfer certificate, medical records, awards</span>
                    <input type="file" name="doc_extra" accept=".pdf,.jpg,.jpeg,.png" />
                  </label>
                </div>

                <div class="form-nav">
                  <button type="button" class="nav-btn nav-btn-secondary" data-prev>← Back</button>
                  <span class="nav-info">Step 4 of 5</span>
                  <button type="button" class="nav-btn nav-btn-primary" data-next>Continue →</button>
                </div>
              </div>

              {{-- ============ STEP 5: CONFIRM ============ --}}
              <div class="form-step" data-step="5">
                <div class="step-head">
                  <div class="step-num">Step 5 of 5</div>
                  <h2>Review &amp; confirm</h2>
                  <p>Almost done. Review the summary on the right, then confirm your declaration to submit.</p>
                </div>

                <div class="declaration">
                  <h4>Declaration</h4>
                  <p>Please read carefully before submitting. This is a formal application.</p>
                  <label class="checkbox-row">
                    <input type="checkbox" name="declaration_confirm" required />
                    <span>I confirm that all information provided in this application is true and accurate to the best of my knowledge. I understand that false information may result in the withdrawal of any offer of admission.</span>
                  </label>
                  <label class="checkbox-row" style="margin-top: 10px;">
                    <input type="checkbox" name="declaration_consent" required />
                    <span>I consent to GWISS processing this information for the purpose of admission, and I understand that documents will be retained securely as part of the scholar's record.</span>
                  </label>
                </div>

                <div class="info-note">
                  <span aria-hidden="true">✉️</span>
                  <div>
                    <b>What happens next?</b> You'll receive an email confirming your application within minutes. The admissions team will contact you within 5 working days to schedule your entrance exam.
                  </div>
                </div>

                <div class="form-nav">
                  <button type="button" class="nav-btn nav-btn-secondary" data-prev>← Back</button>
                  <span class="nav-info">Step 5 of 5</span>
                  <button type="submit" class="nav-btn nav-btn-primary" data-submit>Submit Application →</button>
                </div>
              </div>

            </form>
          </div>
        </div>

        {{-- RIGHT: SIDEBAR RECEIPT --}}
        <aside class="receipt" aria-label="Application summary">
          <div class="receipt-head">
            <div class="rh-left">
              <h3>Application Summary</h3>
              <p>Live · Updates as you type</p>
            </div>
            <div class="rh-seal" aria-hidden="true">GW</div>
          </div>

          <div class="receipt-ref">
            <span class="rr-label">Reference</span>
            <span class="rr-value" id="refValue">GWISS-DRAFT</span>
          </div>

          <div class="receipt-section">
            <div class="rs-label">Parent / Guardian</div>
            <div class="rs-value empty" id="sum-parent">Not yet provided</div>
          </div>

          <div class="receipt-section">
            <div class="rs-label">Scholar</div>
            <div class="rs-value empty" id="sum-scholar">Not yet provided</div>
          </div>

          <div class="receipt-section">
            <div class="rs-label">Class applying</div>
            <div class="rs-value empty" id="sum-class">Not yet selected</div>
          </div>

          <div class="receipt-section">
            <div class="rs-label">Boarding</div>
            <div class="rs-value empty" id="sum-boarding">Not yet selected</div>
          </div>

          <div class="receipt-section">
            <div class="rs-label">Documents uploaded</div>
            <div class="rs-value empty" id="sum-docs">0 of 3 required</div>
          </div>

          <div class="receipt-total">
            <span class="rt-label">Application Fee</span>
            <span class="rt-value">₦5,000</span>
          </div>

          <div class="receipt-foot">
            <span class="rf-icon" aria-hidden="true">ℹ️</span>
            <span>The application fee is paid after submission, on the confirmation page. Your draft is saved automatically.</span>
          </div>
        </aside>

      </div>
    </div>
  </section>

  {{-- ============ SUCCESS STATE (hidden until submit) ============ --}}
  <section class="reg-main" id="successSection" style="display: none;">
    <div class="container">
      <div class="success-shell">
        <div class="success-seal" aria-hidden="true">✓</div>
        <h1>Application received.</h1>
        <p>
          Thank you. Your application has been submitted successfully. Our admissions team will review it and reach out within 5 working days.
        </p>
        <div class="s-ref">
          <span>Reference</span>
          <span id="successRef">GWISS-2026-0001</span>
        </div>
        <div class="s-actions">
          <a href="{{ url('/') }}" class="nav-btn nav-btn-primary">Back to Home</a>
          <a href="{{ route('contact') ?? url('/contact') }}" class="nav-btn nav-btn-secondary">Contact Admissions</a>
        </div>
        <div class="s-note">
          A confirmation email has been sent to <b id="successEmail">your email address</b>. Keep this reference number safe — you'll need it to check your application status.
        </div>
      </div>
    </div>
  </section>

</div>
@endsection

@push('scripts')
<script>
(function(){
  'use strict';

  /* ---------- Step navigation ---------- */
  const form = document.getElementById('registrationForm');
  const steps = Array.from(document.querySelectorAll('.form-step'));
  const stepRail = Array.from(document.querySelectorAll('.step-rail .step'));
  const nextBtns = form.querySelectorAll('[data-next]');
  const prevBtns = form.querySelectorAll('[data-prev]');
  const submitBtn = form.querySelector('[data-submit]');

  let currentStep = 1;
  const totalSteps = steps.length;

  function goToStep(n){
    n = Math.max(1, Math.min(totalSteps, n));
    currentStep = n;

    steps.forEach((s, i) => {
      s.classList.toggle('active', i + 1 === n);
    });

    stepRail.forEach((r, i) => {
      const num = i + 1;
      r.classList.toggle('active', num === n);
      r.classList.toggle('completed', num < n);
    });

    // Update nav-info text in the active step
    const info = steps[n - 1].querySelector('.nav-info');
    if (info) info.textContent = `Step ${n} of ${totalSteps}`;

    // Scroll to top of form card
    const card = document.querySelector('.form-card');
    if (card) {
      const top = card.getBoundingClientRect().top + window.scrollY - 90;
      window.scrollTo({ top, behavior: 'smooth' });
    }
  }

  nextBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      if (validateStep(currentStep)) {
        goToStep(currentStep + 1);
      }
    });
  });

  prevBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      goToStep(currentStep - 1);
    });
  });

  /* ---------- Basic validation per step ---------- */
  function validateStep(step){
    const active = steps[step - 1];
    if (!active) return true;
    let valid = true;

    // Required text/email/tel/date/textarea
    active.querySelectorAll('[required]').forEach(input => {
      if (input.type === 'checkbox' || input.type === 'radio') {
        if (input.type === 'radio') {
          const name = input.name;
          const anyChecked = active.querySelector(`input[name="${name}"]:checked`);
          if (!anyChecked) {
            valid = false;
            markInvalid(input);
          } else {
            clearInvalid(active.querySelectorAll(`input[name="${name}"]`));
          }
        } else if (!input.checked) {
          valid = false;
          markInvalid(input);
        } else {
          clearInvalid([input]);
        }
      } else if (!input.value.trim()) {
        valid = false;
        markInvalid(input);
      } else {
        clearInvalid([input]);
      }
    });

    if (!valid) {
      // Scroll to first invalid
      const firstInvalid = active.querySelector('.field-invalid');
      if (firstInvalid) {
        const top = firstInvalid.getBoundingClientRect().top + window.scrollY - 120;
        window.scrollTo({ top, behavior: 'smooth' });
        const focusable = firstInvalid.querySelector('input, select, textarea');
        if (focusable) focusable.focus({ preventScroll: true });
      }
    }
    return valid;
  }

  function markInvalid(input){
    const field = input.closest('.field') || input.closest('.declaration') || input.closest('.radio-card');
    if (field) {
      field.classList.add('field-invalid');
      const style = field.style;
      style.boxShadow = '0 0 0 3px rgba(139,30,45,.15)';
      style.borderColor = '#8B1E2D';
    }
  }

  function clearInvalid(inputs){
    inputs.forEach(input => {
      const field = input.closest('.field') || input.closest('.declaration') || input.closest('.radio-card');
      if (field) {
        field.classList.remove('field-invalid');
        field.style.boxShadow = '';
        field.style.borderColor = '';
      }
    });
  }

  /* ---------- Live summary updates ---------- */
  function updateSummary(){
    const parentFirst = form.querySelector('[name="parent_first_name"]')?.value.trim();
    const parentLast  = form.querySelector('[name="parent_last_name"]')?.value.trim();
    const parentRel   = form.querySelector('[name="parent_relation"]')?.value;
    const sumParent   = document.getElementById('sum-parent');
    if (parentFirst || parentLast) {
      const relMap = { mother:'Mother', father:'Father', guardian:'Guardian', other:'Relative' };
      const rel = relMap[parentRel] ? ` · ${relMap[parentRel]}` : '';
      sumParent.textContent = `${parentFirst || ''} ${parentLast || ''}${rel}`.trim();
      sumParent.classList.remove('empty');
    } else {
      sumParent.textContent = 'Not yet provided';
      sumParent.classList.add('empty');
    }

    const studentFirst = form.querySelector('[name="student_first_name"]')?.value.trim();
    const studentLast  = form.querySelector('[name="student_last_name"]')?.value.trim();
    const studentDob   = form.querySelector('[name="student_dob"]')?.value;
    const sumScholar   = document.getElementById('sum-scholar');
    if (studentFirst || studentLast) {
      let text = `${studentFirst || ''} ${studentLast || ''}`.trim();
      if (studentDob) {
        const d = new Date(studentDob);
        if (!isNaN(d)) {
          text += ` · ${d.toLocaleDateString('en-GB', { day:'numeric', month:'short', year:'numeric' })}`;
        }
      }
      sumScholar.textContent = text;
      sumScholar.classList.remove('empty');
    } else {
      sumScholar.textContent = 'Not yet provided';
      sumScholar.classList.add('empty');
    }

    const classRadio = form.querySelector('[name="class_applying"]:checked');
    const sumClass   = document.getElementById('sum-class');
    if (classRadio) {
      const label = classRadio.closest('.radio-card')?.querySelector('b')?.textContent || classRadio.value.toUpperCase();
      sumClass.textContent = label;
      sumClass.classList.remove('empty');
    } else {
      sumClass.textContent = 'Not yet selected';
      sumClass.classList.add('empty');
    }

    const boardingRadio = form.querySelector('[name="boarding_pref"]:checked');
    const sumBoarding   = document.getElementById('sum-boarding');
    if (boardingRadio) {
      sumBoarding.textContent = boardingRadio.value === 'boarding' ? 'Full boarding' : 'Day student';
      sumBoarding.classList.remove('empty');
    } else {
      sumBoarding.textContent = 'Not yet selected';
      sumBoarding.classList.add('empty');
    }

    // Documents
    const requiredDocs = ['doc_birth_cert', 'doc_results', 'doc_passport'];
    let uploaded = 0;
    requiredDocs.forEach(name => {
      const input = form.querySelector(`[name="${name}"]`);
      if (input && input.files && input.files.length > 0) uploaded++;
    });
    const sumDocs = document.getElementById('sum-docs');
    sumDocs.textContent = `${uploaded} of ${requiredDocs.length} required`;
    sumDocs.classList.toggle('empty', uploaded === 0);
  }

  form.addEventListener('input', updateSummary);
  form.addEventListener('change', updateSummary);

  /* ---------- Reference number generation ---------- */
  function generateReference(){
    const year = new Date().getFullYear();
    const rand = Math.floor(1000 + Math.random() * 9000);
    return `GWISS-${year}-${rand}`;
  }
  const refEl = document.getElementById('refValue');
  if (refEl) refEl.textContent = generateReference();

  /* ---------- Document upload preview ---------- */
  document.querySelectorAll('.doc-upload input[type="file"]').forEach(input => {
    input.addEventListener('change', () => {
      const label = input.closest('.doc-upload');
      const file = input.files[0];
      if (!label || !file) return;
      const titleEl = label.querySelector('b');
      const spanEl = label.querySelector('span');
      if (titleEl) titleEl.textContent = file.name.length > 40 ? file.name.slice(0, 37) + '…' : file.name;
      if (spanEl) spanEl.textContent = `${(file.size / 1024 / 1024).toFixed(2)} MB · Uploaded ✓`;
      label.style.borderColor = 'var(--gold)';
      label.style.background = 'rgba(201,162,39,.04)';
      updateSummary();
    });
  });

  /* ---------- Form submit — demo mode ---------- */
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    if (!validateStep(5)) return;

    // Demo: show success state
    const successSection = document.getElementById('successSection');
    const formSection = document.querySelector('.reg-main#apply');
    const successRef = document.getElementById('successRef');
    const successEmail = document.getElementById('successEmail');
    const parentEmail = form.querySelector('[name="parent_email"]')?.value;

    if (successRef) successRef.textContent = refEl ? refEl.textContent : 'GWISS-2026-0001';
    if (successEmail && parentEmail) successEmail.textContent = parentEmail;

    if (formSection) formSection.style.display = 'none';
    if (successSection) {
      successSection.style.display = 'block';
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // In production, replace with:
    // form.submit(); // or fetch() to your /admissions/store endpoint
  });

  /* ---------- Init ---------- */
  updateSummary();
})();
</script>
@endpush
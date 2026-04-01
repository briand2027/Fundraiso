<?php
// ================================================================
//  FUNDRAISO — index.php | Page d'accueil v2
//  - Visiteurs sans compte requis pour demander un prêt
//  - Logo PNG officiel Fundraiso
//  - Multilingue : EN / IT / DE / HR / ES
// ================================================================
session_start();

$lang = isset($_GET['lang']) ? trim($_GET['lang']) : (isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en');
$allowed = ['en','it','de','hr','es'];
if (!in_array($lang, $allowed)) $lang = 'en';
$_SESSION['lang'] = $lang;

// ── Traductions ─────────────────────────────────────────────────
$T = [
/* ======== ENGLISH ======== */
'en' => [
  'nav_home'    => 'Home',
  'nav_about'   => 'About Us',
  'nav_contact' => 'Contact',
  'nav_loan'    => 'Apply for a Loan',
  'hero_badge'  => 'No account required · 100% Online',
  'hero_title'  => 'Fast & Transparent<br><span class="hl">Loan Solutions</span><br>For Everyone',
  'hero_sub'    => 'Individuals and businesses can apply in minutes — no account needed. Fixed interest rate of <strong>2% per year</strong>. Decision within 48 hours.',
  'hero_cta'    => 'Apply Now — It\'s Free',
  'hero_cta2'   => 'Learn More',
  'hero_note'   => 'No account required to apply',
  's1v'=>'15,000+','s1l'=>'Satisfied Clients',
  's2v'=>'€250M+', 's2l'=>'Loans Granted',
  's3v'=>'2%',     's3l'=>'Fixed Annual Rate',
  's4v'=>'96%',    's4l'=>'Approval Rate',
  'about_badge' => 'WHO WE ARE',
  'about_title' => 'A Trusted Financial<br><span>Partner Since 2015</span>',
  'about_t1'    => 'Fundraiso is a licensed financial intermediary dedicated to helping individuals and businesses access tailored loan solutions with full transparency — no account, no hidden steps.',
  'about_t2'    => 'Since 2015, we have supported thousands of clients across Europe in realising their personal and professional projects, with a simple, fast and secure process.',
  'about_cta'   => 'Our Story',
  'f1t'=>'No Account Needed', 'f1x'=>'Submit your loan request in minutes, with no prior registration.',
  'f2t'=>'100% Transparent',  'f2x'=>'Fixed 2% rate, no hidden fees, no surprises ever.',
  'f3t'=>'Licensed & Secure', 'f3x'=>'Regulated intermediary. Your data is encrypted and protected.',
  'how_badge'   => '3 SIMPLE STEPS',
  'how_title'   => 'How to Get Your Loan',
  'h1t'=>'Fill the Form',    'h1x'=>'Complete our secure online form with your personal, financial and banking details. No account needed.',
  'h2t'=>'We Review',        'h2x'=>'Our team examines your application and supporting documents within 24 to 48 hours.',
  'h3t'=>'Funds Transferred','h3x'=>'Once approved, funds are sent directly to your bank account quickly and securely.',
  'calc_badge'  => 'LOAN CALCULATOR',
  'calc_title'  => 'Estimate Your Repayments',
  'ca'=>'Loan Amount (€)', 'cm'=>'Duration (months)', 'cr'=>'Interest Rate',
  'res'=>'Your Estimate',  'rm'=>'Monthly Payment',   'ri'=>'Total Interest', 'rt'=>'Total Repayment',
  'calc_note'   => 'Indicative simulation — subject to final approval.',
  'calc_cta'    => 'Apply for This Loan',
  'why_badge'   => 'WHY FUNDRAISO',
  'why_title'   => 'Your Benefits at a Glance',
  'w1t'=>'No Registration', 'w1x'=>'Apply directly without creating an account.',
  'w2t'=>'48h Decision',    'w2x'=>'Fast review and response within two business days.',
  'w3t'=>'Fixed 2% Rate',   'w3x'=>'One clear rate. No hidden charges or extra fees.',
  'w4t'=>'Expert Advisors', 'w4x'=>'Our team is available 7 days a week to guide you.',
  'w5t'=>'Flexible Terms',  'w5x'=>'Durations from 6 to 120 months to fit your needs.',
  'w6t'=>'All Profiles',    'w6x'=>'Solutions for private individuals and companies alike.',
  'test_badge'  => 'TESTIMONIALS',
  'test_title'  => 'What Our Clients Say',
  'cta_title'   => 'Ready to Apply? No Account Needed.',
  'cta_text'    => 'Fill in the form, send your documents and receive a decision within 48 hours — it\'s that simple.',
  'cta_btn'     => 'Start My Application',
  'footer_desc' => 'Trusted loan solutions for individuals and businesses. Fast, transparent, secure.',
  'fl'=>'Quick Links', 'fc'=>'Contact Us',
  'copy'        => '© '.date('Y').' Fundraiso. All rights reserved.',
],
/* ======== ITALIANO ======== */
'it' => [
  'nav_home'=>'Home','nav_about'=>'Chi Siamo','nav_contact'=>'Contatti','nav_loan'=>'Richiedi un Prestito',
  'hero_badge'=>'Nessun account richiesto · 100% Online',
  'hero_title'=>'Soluzioni di Prestito<br><span class="hl">Rapide e Trasparenti</span><br>Per Tutti',
  'hero_sub'=>'Privati e aziende possono fare richiesta in pochi minuti — senza creare un account. Tasso fisso del <strong>2% annuo</strong>. Risposta entro 48 ore.',
  'hero_cta'=>'Richiedi Ora — È Gratuito','hero_cta2'=>'Scopri di più','hero_note'=>'Nessun account necessario',
  's1v'=>'15.000+','s1l'=>'Clienti Soddisfatti','s2v'=>'€250M+','s2l'=>'Prestiti Concessi','s3v'=>'2%','s3l'=>'Tasso Fisso Annuo','s4v'=>'96%','s4l'=>'Tasso di Approvazione',
  'about_badge'=>'CHI SIAMO','about_title'=>'Un Partner Finanziario<br><span>di Fiducia dal 2015</span>',
  'about_t1'=>'Fundraiso è un intermediario finanziario autorizzato dedicato ad aiutare privati e aziende ad accedere a soluzioni di prestito su misura — senza account, senza passaggi nascosti.',
  'about_t2'=>'Dal 2015 abbiamo supportato migliaia di clienti in tutta Europa nei loro progetti personali e professionali.',
  'about_cta'=>'La Nostra Storia',
  'f1t'=>'Nessun Account','f1x'=>'Invia la tua richiesta in pochi minuti, senza registrazione.',
  'f2t'=>'100% Trasparente','f2x'=>'Tasso fisso 2%, nessuna commissione nascosta.',
  'f3t'=>'Autorizzato & Sicuro','f3x'=>'Intermediario regolamentato. Dati cifrati e protetti.',
  'how_badge'=>'3 PASSI SEMPLICI','how_title'=>'Come Ottenere il Tuo Prestito',
  'h1t'=>'Compila il Modulo','h1x'=>'Inserisci i tuoi dati personali, finanziari e bancari. Nessun account richiesto.',
  'h2t'=>'Revisione','h2x'=>'Il nostro team esamina la tua domanda entro 24-48 ore.',
  'h3t'=>'Fondi Trasferiti','h3x'=>'Dopo l\'approvazione, i fondi vengono accreditati sul tuo conto.',
  'calc_badge'=>'CALCOLATORE','calc_title'=>'Stima le Tue Rate',
  'ca'=>'Importo (€)','cm'=>'Durata (mesi)','cr'=>'Tasso','res'=>'Stima','rm'=>'Rata Mensile','ri'=>'Interessi Totali','rt'=>'Totale da Rimborsare',
  'calc_note'=>'Simulazione indicativa — soggetta ad approvazione finale.','calc_cta'=>'Richiedi Questo Prestito',
  'why_badge'=>'PERCHÉ FUNDRAISO','why_title'=>'I Tuoi Vantaggi',
  'w1t'=>'Nessuna Registrazione','w1x'=>'Fai richiesta senza creare un account.',
  'w2t'=>'Risposta in 48h','w2x'=>'Revisione rapida entro due giorni lavorativi.',
  'w3t'=>'Tasso Fisso 2%','w3x'=>'Nessuna commissione nascosta.',
  'w4t'=>'Consulenti Esperti','w4x'=>'Disponibili 7 giorni su 7.',
  'w5t'=>'Termini Flessibili','w5x'=>'Da 6 a 120 mesi.',
  'w6t'=>'Tutti i Profili','w6x'=>'Privati e aziende.',
  'test_badge'=>'TESTIMONIANZE','test_title'=>'Cosa Dicono i Clienti',
  'cta_title'=>'Pronto a fare richiesta? Nessun account necessario.',
  'cta_text'=>'Compila il modulo, invia i documenti e ricevi una risposta entro 48 ore.',
  'cta_btn'=>'Inizia la Domanda',
  'footer_desc'=>'Soluzioni di prestito per privati e aziende. Rapide, trasparenti, sicure.',
  'fl'=>'Link Rapidi','fc'=>'Contattaci','copy'=>'© '.date('Y').' Fundraiso. Tutti i diritti riservati.',
],
/* ======== DEUTSCH ======== */
'de' => [
  'nav_home'=>'Startseite','nav_about'=>'Über uns','nav_contact'=>'Kontakt','nav_loan'=>'Kredit beantragen',
  'hero_badge'=>'Kein Konto erforderlich · 100% Online',
  'hero_title'=>'Schnelle & Transparente<br><span class="hl">Kreditlösungen</span><br>Für Alle',
  'hero_sub'=>'Privatpersonen und Unternehmen können in Minuten beantragen — kein Konto nötig. Fixer Zinssatz von <strong>2% pro Jahr</strong>. Entscheidung in 48 Stunden.',
  'hero_cta'=>'Jetzt beantragen — Kostenlos','hero_cta2'=>'Mehr erfahren','hero_note'=>'Kein Konto erforderlich',
  's1v'=>'15.000+','s1l'=>'Zufriedene Kunden','s2v'=>'€250M+','s2l'=>'Vergebene Kredite','s3v'=>'2%','s3l'=>'Fixer Jahreszins','s4v'=>'96%','s4l'=>'Genehmigungsrate',
  'about_badge'=>'WER WIR SIND','about_title'=>'Ein Vertrauenswürdiger<br><span>Finanzpartner seit 2015</span>',
  'about_t1'=>'Fundraiso ist ein lizenzierter Finanzvermittler, der Einzelpersonen und Unternehmen hilft, maßgeschneiderte Kreditlösungen zu erhalten — ohne Konto, ohne versteckte Schritte.',
  'about_t2'=>'Seit 2015 haben wir Tausende von Kunden in ganz Europa bei der Verwirklichung ihrer Projekte unterstützt.',
  'about_cta'=>'Unsere Geschichte',
  'f1t'=>'Kein Konto Nötig','f1x'=>'Stellen Sie Ihren Antrag in Minuten ohne Registrierung.',
  'f2t'=>'100% Transparent','f2x'=>'Fixer 2%-Satz, keine versteckten Gebühren.',
  'f3t'=>'Lizenziert & Sicher','f3x'=>'Regulierter Vermittler. Ihre Daten sind verschlüsselt.',
  'how_badge'=>'3 EINFACHE SCHRITTE','how_title'=>'So Erhalten Sie Ihren Kredit',
  'h1t'=>'Formular ausfüllen','h1x'=>'Persönliche, finanzielle und Bankdaten eingeben. Kein Konto erforderlich.',
  'h2t'=>'Wir prüfen','h2x'=>'Unser Team prüft Ihren Antrag innerhalb von 24-48 Stunden.',
  'h3t'=>'Gelder überwiesen','h3x'=>'Nach der Genehmigung wird das Geld direkt auf Ihr Konto überwiesen.',
  'calc_badge'=>'KREDITRECHNER','calc_title'=>'Raten Berechnen',
  'ca'=>'Kreditbetrag (€)','cm'=>'Laufzeit (Monate)','cr'=>'Zinssatz','res'=>'Ihre Schätzung','rm'=>'Monatliche Rate','ri'=>'Gesamtzinsen','rt'=>'Gesamtrückzahlung',
  'calc_note'=>'Indikative Simulation — vorbehaltlich endgültiger Genehmigung.','calc_cta'=>'Diesen Kredit beantragen',
  'why_badge'=>'WARUM FUNDRAISO','why_title'=>'Ihre Vorteile auf einen Blick',
  'w1t'=>'Keine Registrierung','w1x'=>'Antrag ohne Konto stellen.',
  'w2t'=>'48h Entscheidung','w2x'=>'Schnelle Prüfung innerhalb von zwei Werktagen.',
  'w3t'=>'Fixer 2%-Zinssatz','w3x'=>'Keine versteckten Kosten.',
  'w4t'=>'Expertenberater','w4x'=>'7 Tage die Woche verfügbar.',
  'w5t'=>'Flexible Laufzeiten','w5x'=>'Von 6 bis 120 Monate.',
  'w6t'=>'Alle Profile','w6x'=>'Für Privatpersonen und Unternehmen.',
  'test_badge'=>'TESTIMONIALS','test_title'=>'Was Kunden Sagen',
  'cta_title'=>'Bereit zu beantragen? Kein Konto erforderlich.',
  'cta_text'=>'Formular ausfüllen, Dokumente senden und Entscheidung in 48 Stunden erhalten.',
  'cta_btn'=>'Antrag starten',
  'footer_desc'=>'Kreditlösungen für Privatpersonen und Unternehmen. Schnell, transparent, sicher.',
  'fl'=>'Schnelllinks','fc'=>'Kontakt','copy'=>'© '.date('Y').' Fundraiso. Alle Rechte vorbehalten.',
],
/* ======== HRVATSKI ======== */
'hr' => [
  'nav_home'=>'Početna','nav_about'=>'O nama','nav_contact'=>'Kontakt','nav_loan'=>'Zatražite Zajam',
  'hero_badge'=>'Nije potreban račun · 100% Online',
  'hero_title'=>'Brza i Transparentna<br><span class="hl">Kreditna Rješenja</span><br>Za Sve',
  'hero_sub'=>'Fizičke i pravne osobe mogu podnijeti zahtjev za nekoliko minuta — bez otvaranja računa. Fiksna kamatna stopa od <strong>2% godišnje</strong>. Odluka u roku od 48 sati.',
  'hero_cta'=>'Prijavite se — Besplatno','hero_cta2'=>'Saznajte više','hero_note'=>'Nije potreban korisnički račun',
  's1v'=>'15.000+','s1l'=>'Zadovoljnih klijenata','s2v'=>'€250M+','s2l'=>'Odobrenih zajmova','s3v'=>'2%','s3l'=>'Fiksna godišnja stopa','s4v'=>'96%','s4l'=>'Stopa odobrenja',
  'about_badge'=>'TKO SMO MI','about_title'=>'Pouzdani Financijski<br><span>Partner od 2015.</span>',
  'about_t1'=>'Fundraiso je licencirani financijski posrednik posvećen pomaganju pojedincima i tvrtkama da dobiju prilagođena kreditna rješenja — bez računa, bez skrivenih koraka.',
  'about_t2'=>'Od 2015. podržali smo tisuće klijenata diljem Europe u ostvarivanju njihovih projekata.',
  'about_cta'=>'Naša Priča',
  'f1t'=>'Nije Potreban Račun','f1x'=>'Podnesite zahtjev za nekoliko minuta bez registracije.',
  'f2t'=>'100% Transparentno','f2x'=>'Fiksna stopa 2%, bez skrivenih naknada.',
  'f3t'=>'Licencirani i Sigurni','f3x'=>'Regulirani posrednik. Vaši podaci su šifrirani.',
  'how_badge'=>'3 JEDNOSTAVNA KORAKA','how_title'=>'Kako Dobiti Zajam',
  'h1t'=>'Ispunite Obrazac','h1x'=>'Unesite osobne, financijske i bankarske podatke. Račun nije potreban.',
  'h2t'=>'Pregledavamo','h2x'=>'Naš tim pregledava vaš zahtjev u roku od 24-48 sati.',
  'h3t'=>'Sredstva Prenesena','h3x'=>'Nakon odobrenja, sredstva se prenose izravno na vaš račun.',
  'calc_badge'=>'KALKULATOR','calc_title'=>'Procijenite Svoje Rate',
  'ca'=>'Iznos zajma (€)','cm'=>'Trajanje (mjes.)','cr'=>'Kamatna stopa','res'=>'Vaša Procjena','rm'=>'Mjesečna rata','ri'=>'Ukupne kamate','rt'=>'Ukupna otplata',
  'calc_note'=>'Indikativna simulacija — podložna konačnom odobrenju.','calc_cta'=>'Zatražite Ovaj Zajam',
  'why_badge'=>'ZAŠTO FUNDRAISO','why_title'=>'Vaše Prednosti',
  'w1t'=>'Bez Registracije','w1x'=>'Pošaljite zahtjev bez otvaranja računa.',
  'w2t'=>'Odluka u 48h','w2x'=>'Brzi pregled u roku od dva radna dana.',
  'w3t'=>'Fiksna Stopa 2%','w3x'=>'Bez skrivenih troškova.',
  'w4t'=>'Stručni Savjetnici','w4x'=>'Dostupni 7 dana tjedno.',
  'w5t'=>'Fleksibilni Uvjeti','w5x'=>'Od 6 do 120 mjeseci.',
  'w6t'=>'Svi Profili','w6x'=>'Za fizičke i pravne osobe.',
  'test_badge'=>'SVJEDOČANSTVA','test_title'=>'Što Kažu Klijenti',
  'cta_title'=>'Spremi za prijavu? Račun nije potreban.',
  'cta_text'=>'Ispunite obrazac, pošaljite dokumente i primite odluku u roku od 48 sati.',
  'cta_btn'=>'Pokreni Zahtjev',
  'footer_desc'=>'Kreditna rješenja za fizičke i pravne osobe. Brzo, transparentno, sigurno.',
  'fl'=>'Brze Veze','fc'=>'Kontaktirajte Nas','copy'=>'© '.date('Y').' Fundraiso. Sva prava pridržana.',
],
/* ======== ESPAÑOL ======== */
'es' => [
  'nav_home'=>'Inicio','nav_about'=>'Sobre nosotros','nav_contact'=>'Contacto','nav_loan'=>'Solicitar Préstamo',
  'hero_badge'=>'Sin cuenta requerida · 100% Online',
  'hero_title'=>'Soluciones de Préstamo<br><span class="hl">Rápidas y Transparentes</span><br>Para Todos',
  'hero_sub'=>'Particulares y empresas pueden solicitar en minutos — sin crear cuenta. Tasa fija del <strong>2% anual</strong>. Decisión en 48 horas.',
  'hero_cta'=>'Solicitar Ahora — Es Gratis','hero_cta2'=>'Saber más','hero_note'=>'No se requiere cuenta',
  's1v'=>'15.000+','s1l'=>'Clientes satisfechos','s2v'=>'€250M+','s2l'=>'Préstamos concedidos','s3v'=>'2%','s3l'=>'Tasa fija anual','s4v'=>'96%','s4l'=>'Tasa de aprobación',
  'about_badge'=>'QUIÉNES SOMOS','about_title'=>'Un Socio Financiero<br><span>de Confianza desde 2015</span>',
  'about_t1'=>'Fundraiso es un intermediario financiero autorizado dedicado a ayudar a particulares y empresas a acceder a soluciones de préstamo personalizadas — sin cuenta, sin pasos ocultos.',
  'about_t2'=>'Desde 2015, hemos apoyado a miles de clientes en toda Europa en la realización de sus proyectos.',
  'about_cta'=>'Nuestra Historia',
  'f1t'=>'Sin Cuenta','f1x'=>'Solicita en minutos sin registro previo.',
  'f2t'=>'100% Transparente','f2x'=>'Tasa fija 2%, sin comisiones ocultas.',
  'f3t'=>'Autorizado y Seguro','f3x'=>'Intermediario regulado. Datos cifrados.',
  'how_badge'=>'3 PASOS SIMPLES','how_title'=>'Cómo Obtener Tu Préstamo',
  'h1t'=>'Rellena el Formulario','h1x'=>'Introduce tus datos personales, financieros y bancarios. Sin cuenta.',
  'h2t'=>'Revisamos','h2x'=>'Nuestro equipo revisa tu solicitud en 24-48 horas.',
  'h3t'=>'Fondos Transferidos','h3x'=>'Tras la aprobación, los fondos se transfieren directamente a tu cuenta.',
  'calc_badge'=>'CALCULADORA','calc_title'=>'Estima Tus Cuotas',
  'ca'=>'Monto (€)','cm'=>'Duración (meses)','cr'=>'Tasa de interés','res'=>'Tu Estimación','rm'=>'Cuota mensual','ri'=>'Intereses totales','rt'=>'Total a devolver',
  'calc_note'=>'Simulación indicativa — sujeta a aprobación final.','calc_cta'=>'Solicitar Este Préstamo',
  'why_badge'=>'POR QUÉ FUNDRAISO','why_title'=>'Tus Ventajas de un Vistazo',
  'w1t'=>'Sin Registro','w1x'=>'Solicita sin crear una cuenta.',
  'w2t'=>'Decisión en 48h','w2x'=>'Revisión rápida en dos días hábiles.',
  'w3t'=>'Tasa Fija 2%','w3x'=>'Sin cargos ocultos ni sorpresas.',
  'w4t'=>'Asesores Expertos','w4x'=>'Disponibles 7 días a la semana.',
  'w5t'=>'Plazos Flexibles','w5x'=>'De 6 a 120 meses.',
  'w6t'=>'Todos los Perfiles','w6x'=>'Para particulares y empresas.',
  'test_badge'=>'TESTIMONIOS','test_title'=>'Lo Que Dicen Nuestros Clientes',
  'cta_title'=>'¿Listo para solicitar? No necesitas cuenta.',
  'cta_text'=>'Rellena el formulario, envía tus documentos y recibe una decisión en 48 horas.',
  'cta_btn'=>'Iniciar Solicitud',
  'footer_desc'=>'Soluciones de préstamo para particulares y empresas. Rápidas, transparentes, seguras.',
  'fl'=>'Links Rápidos','fc'=>'Contáctanos','copy'=>'© '.date('Y').' Fundraiso. Todos los derechos reservados.',
],
];

$v = $T[$lang];
$flags = ['en'=>['f'=>'🇬🇧','l'=>'EN'],'it'=>['f'=>'🇮🇹','l'=>'IT'],'de'=>['f'=>'🇩🇪','l'=>'DE'],'hr'=>['f'=>'🇭🇷','l'=>'HR'],'es'=>['f'=>'🇪🇸','l'=>'ES']];
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fundraiso – <?= htmlspecialchars($v['nav_loan']) ?></title>
<meta name="description" content="Fundraiso — Fast loan solutions at a fixed 2% rate. No account required. Apply online in minutes.">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
<style>
/* ============================================================
   DESIGN SYSTEM — FUNDRAISO
   Brand : #F4A100 (gold) · #0D1117 (dark) · #0B3D91 (blue)
   ============================================================ */
:root{
  --gold:    #F4A100;
  --gold-l:  #FFB930;
  --blue:    #0B3D91;
  --blue-l:  #1557C0;
  --blue-d:  #072B6A;
  --dark:    #0D1117;
  --dark2:   #161B2E;
  --g100:    #F8F9FC;
  --g200:    #EEF1F8;
  --g400:    #A0AABB;
  --g600:    #6B7280;
  --g800:    #2D3748;
  --white:   #FFFFFF;
  --fd: 'Playfair Display', Georgia, serif;
  --fb: 'DM Sans', sans-serif;
  --rr: 12px;
  --rl: 20px;
  --sh:  0 4px 24px rgba(11,61,145,.11);
  --shl: 0 14px 50px rgba(11,61,145,.17);
  --tr: .34s cubic-bezier(.4,0,.2,1);
}
*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:var(--fb);color:var(--g800);background:var(--white);overflow-x:hidden}
::-webkit-scrollbar{width:6px}
::-webkit-scrollbar-track{background:var(--g200)}
::-webkit-scrollbar-thumb{background:var(--blue);border-radius:3px}

/* ── NAVBAR ─────────────────────────────────── */
#nav{
  position:fixed;top:0;left:0;right:0;z-index:1050;
  padding:1rem 0;
  transition:background var(--tr),box-shadow var(--tr),padding var(--tr);
  background:transparent;
}
#nav.sc{
  background:rgba(7,43,106,.97);
  backdrop-filter:blur(16px);
  box-shadow:0 2px 28px rgba(0,0,0,.22);
  padding:.58rem 0;
}

/* ─ Logo wrapper ─ */
.nav-logo{
  display:flex;align-items:center;text-decoration:none;
  height:44px;
}
.nav-logo img{
  height:38px;
  width:auto;
  object-fit:contain;
  /* Le logo a un fond noir — on garde le fond noir visible en header */
  border-radius:6px;
  transition:transform var(--tr),filter var(--tr);
}
/* Quand le nav est transparent (hero), on laisse le logo tel quel */
/* Quand scrollé sur fond bleu foncé, on enlève le fond noir du logo */
#nav.sc .nav-logo img{
  filter:brightness(0) invert(1) sepia(1) saturate(5) hue-rotate(5deg);
  /* résultat : fond blanc/transparent, texte + icône restent dorés */
}

.nav-link{
  color:rgba(255,255,255,.86)!important;
  font-weight:500;font-size:.93rem;
  padding:.44rem .8rem!important;
  border-radius:7px;
  transition:all var(--tr);
  position:relative;
}
.nav-link::after{
  content:'';position:absolute;bottom:2px;left:50%;right:50%;
  height:2px;background:var(--gold);border-radius:2px;
  transition:left var(--tr),right var(--tr);
}
.nav-link:hover::after,.nav-link.active::after{left:12px;right:12px}
.nav-link:hover{color:var(--white)!important;background:rgba(255,255,255,.08)}

.btn-nl{
  background:var(--gold)!important;
  color:var(--dark)!important;
  font-weight:700;border-radius:40px;
  padding:.46rem 1.25rem!important;
  box-shadow:0 4px 14px rgba(244,161,0,.32);
  transition:all var(--tr);
}
.btn-nl::after{display:none}
.btn-nl:hover{background:var(--gold-l)!important;transform:translateY(-2px);box-shadow:0 8px 22px rgba(244,161,0,.42)}

/* Lang dropdown */
.lsw{position:relative}
.lbtn{
  background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);
  color:var(--white);border-radius:8px;padding:.34rem .68rem;
  font-size:.82rem;font-weight:600;cursor:pointer;
  transition:all var(--tr);display:flex;align-items:center;gap:.32rem;
}
.lbtn:hover{background:rgba(255,255,255,.2)}
.ldrop{
  position:absolute;right:0;top:calc(100% + 8px);
  background:var(--dark2);border:1px solid rgba(255,255,255,.12);
  border-radius:var(--rr);min-width:128px;
  box-shadow:var(--shl);display:none;z-index:200;
  animation:fdw .18s ease;
}
.ldrop.open{display:block}
.lopt{
  display:flex;align-items:center;gap:.52rem;
  padding:.52rem .95rem;color:rgba(255,255,255,.72);
  font-size:.85rem;font-weight:500;text-decoration:none;
  transition:background var(--tr);
}
.lopt:hover,.lopt.cur{background:rgba(255,255,255,.1);color:var(--white)}
.navbar-toggler{border:none;padding:.38rem}
.navbar-toggler-icon{
  background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255,255,255,.9)' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e")
}

/* ── HERO ───────────────────────────────────── */
.hero{
  min-height:100vh;position:relative;
  display:flex;align-items:center;overflow:hidden;
  background:linear-gradient(135deg, var(--dark) 0%, #0d2a6e 55%, var(--blue-l) 100%);
}
.h-bg{
  position:absolute;inset:0;
  background:
    radial-gradient(ellipse 60% 70% at 15% 60%, rgba(244,161,0,.10) 0%, transparent 60%),
    radial-gradient(ellipse 50% 60% at 85% 25%, rgba(255,255,255,.04) 0%, transparent 55%),
    url("data:image/svg+xml,%3Csvg width='56' height='56' viewBox='0 0 56 56' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.025'%3E%3Cpath d='M28 0l28 28-28 28L0 28z'/%3E%3C/g%3E%3C/svg%3E");
}
.h-ring1{position:absolute;right:-120px;top:-120px;width:700px;height:700px;border-radius:50%;border:90px solid rgba(255,255,255,.04);animation:spin 35s linear infinite}
.h-ring2{position:absolute;left:-80px;bottom:-140px;width:420px;height:420px;border-radius:50%;border:55px solid rgba(244,161,0,.07);animation:spin 22s linear infinite reverse}
.h-wrap{position:relative;z-index:2}

/* Badge hero */
.h-badge{
  display:inline-flex;align-items:center;gap:.5rem;
  background:rgba(244,161,0,.15);border:1px solid rgba(244,161,0,.3);
  color:var(--gold-l);padding:.38rem 1rem;border-radius:40px;
  font-size:.78rem;font-weight:700;letter-spacing:.06em;
  text-transform:uppercase;margin-bottom:1.4rem;
}
.hero h1{
  font-family:var(--fd);font-size:clamp(2.3rem,4.8vw,3.8rem);
  font-weight:700;color:var(--white);line-height:1.17;margin-bottom:1.3rem;
}
.hero h1 .hl{color:var(--gold);position:relative}
.hero h1 .hl::after{
  content:'';position:absolute;bottom:-4px;left:0;right:0;
  height:3px;background:linear-gradient(90deg,var(--gold),transparent);border-radius:2px;
}
.hero p{font-size:1.07rem;color:rgba(255,255,255,.74);line-height:1.75;max-width:540px;margin-bottom:1.9rem}
.hero p strong{color:var(--gold-l)}

/* Boutons hero */
.bph{
  background:var(--gold);color:var(--dark);font-weight:700;font-size:.97rem;
  padding:.88rem 2.1rem;border-radius:50px;border:none;
  box-shadow:0 8px 28px rgba(244,161,0,.38);
  transition:all var(--tr);text-decoration:none;
  display:inline-flex;align-items:center;gap:.45rem;
}
.bph:hover{background:var(--gold-l);transform:translateY(-3px);box-shadow:0 14px 38px rgba(244,161,0,.5);color:var(--dark)}
.boh{
  border:2px solid rgba(255,255,255,.3);color:var(--white);
  font-weight:600;font-size:.95rem;padding:.86rem 1.85rem;border-radius:50px;
  transition:all var(--tr);text-decoration:none;
  display:inline-flex;align-items:center;gap:.45rem;backdrop-filter:blur(6px);
}
.boh:hover{border-color:var(--white);background:rgba(255,255,255,.1);color:var(--white);transform:translateY(-2px)}

/* Note "sans compte" */
.h-note{
  display:inline-flex;align-items:center;gap:.4rem;
  margin-top:1rem;font-size:.82rem;color:rgba(255,255,255,.55);
}
.h-note i{color:var(--gold)}

/* Carte flottante */
.h-card{
  background:rgba(255,255,255,.08);backdrop-filter:blur(18px);
  border:1px solid rgba(255,255,255,.16);border-radius:var(--rl);
  padding:2rem;color:var(--white);
  animation:float 4.5s ease-in-out infinite;
}
.rate-box{
  background:var(--gold);color:var(--dark);font-weight:800;
  font-size:1.95rem;border-radius:10px;padding:.5rem 1.1rem;
  display:inline-block;margin-bottom:.85rem;font-family:var(--fd);
}
.h-pill{
  background:rgba(255,255,255,.12);border-radius:8px;
  padding:.42rem .78rem;font-size:.8rem;font-weight:500;
  display:flex;align-items:center;gap:.36rem;margin-bottom:.42rem;
}
.h-pill i{color:var(--gold-l)}
.h-stats{
  display:flex;justify-content:space-between;
  border-top:1px solid rgba(255,255,255,.13);
  padding-top:.85rem;margin-top:.85rem;
}
.h-stats .hv{font-size:1.35rem;font-weight:700;color:var(--white);font-family:var(--fd)}
.h-stats .hl2{font-size:.73rem;color:rgba(255,255,255,.52);text-transform:uppercase;letter-spacing:.05em}

/* Scroll indicator */
.sci{
  position:absolute;bottom:2rem;left:50%;transform:translateX(-50%);
  display:flex;flex-direction:column;align-items:center;gap:.32rem;
  z-index:2;animation:bnc 2s infinite;cursor:pointer;
}
.sci span{font-size:.7rem;color:rgba(255,255,255,.42);letter-spacing:.1em;text-transform:uppercase}
.sci-dot{width:22px;height:36px;border:2px solid rgba(255,255,255,.26);border-radius:11px;display:flex;justify-content:center;padding-top:5px}
.sci-dot::before{content:'';width:4px;height:7px;background:var(--gold);border-radius:2px;animation:sd 1.8s infinite}

/* ── STATS STRIP ─────────────────────────────── */
.sstrip{
  background:linear-gradient(90deg,var(--blue-d),var(--blue));
  padding:2.5rem 0;position:relative;overflow:hidden;
}
.sstrip::before{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23fff' fill-opacity='0.025'%3E%3Cpath d='M0 40L40 0H20L0 20M40 40V20L20 40'/%3E%3C/g%3E%3C/svg%3E")}
.sitem{text-align:center;padding:.85rem;position:relative;z-index:1}
.sitem+.sitem::before{content:'';position:absolute;left:0;top:18%;bottom:18%;width:1px;background:rgba(255,255,255,.13)}
.sval{font-family:var(--fd);font-size:2.25rem;font-weight:900;color:var(--gold);line-height:1;margin-bottom:.26rem}
.slbl{font-size:.8rem;color:rgba(255,255,255,.58);font-weight:500;text-transform:uppercase;letter-spacing:.05em}

/* ── SECTIONS COMMUNES ───────────────────────── */
section{padding:5.5rem 0}
.sbadge{
  display:inline-flex;align-items:center;
  background:rgba(11,61,145,.08);color:var(--blue);
  font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;
  padding:.3rem .88rem;border-radius:40px;margin-bottom:.85rem;
  border:1px solid rgba(11,61,145,.12);
}
.stitle{
  font-family:var(--fd);font-size:clamp(1.75rem,3vw,2.65rem);
  font-weight:700;color:var(--dark);line-height:1.24;margin-bottom:1rem;
}
.stitle span{color:var(--blue)}
.slead{font-size:1.04rem;color:var(--g600);line-height:1.75;max-width:560px}

/* ── ABOUT ───────────────────────────────────── */
.ab-sec{background:var(--g100)}
.aiw{position:relative;border-radius:var(--rl);overflow:hidden;box-shadow:var(--shl)}
.aiw img{width:100%;height:430px;object-fit:cover}
.aib{
  position:absolute;bottom:1.7rem;left:1.7rem;background:var(--white);
  border-radius:var(--rr);padding:.85rem 1.15rem;box-shadow:var(--sh);
  display:flex;align-items:center;gap:.7rem;
}
.aii{width:40px;height:40px;background:linear-gradient(135deg,var(--blue),var(--blue-l));border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--white);font-size:1.05rem}
.ait strong{display:block;font-size:.98rem;color:var(--dark)}
.ait span{font-size:.74rem;color:var(--g600)}
.afeature{
  display:flex;align-items:flex-start;gap:.88rem;
  padding:.95rem;background:var(--white);border-radius:var(--rr);
  margin-bottom:.65rem;border:1px solid var(--g200);transition:all var(--tr);
}
.afeature:hover{border-color:var(--blue);box-shadow:var(--sh);transform:translateX(4px)}
.aficon{
  width:42px;height:42px;min-width:42px;
  background:linear-gradient(135deg,rgba(11,61,145,.1),rgba(11,61,145,.04));
  border-radius:9px;display:flex;align-items:center;justify-content:center;
  color:var(--blue);font-size:1.1rem;
}
.afeature h6{margin:0 0 .15rem;font-weight:600;color:var(--dark);font-size:.89rem}
.afeature p{margin:0;font-size:.8rem;color:var(--g600)}

/* ── HOW IT WORKS ────────────────────────────── */
.step-card{
  text-align:center;padding:2.1rem 1.5rem;
  background:var(--white);border-radius:var(--rl);
  border:1px solid var(--g200);box-shadow:var(--sh);
  position:relative;overflow:hidden;transition:all var(--tr);
}
.step-card::before{
  content:'';position:absolute;top:0;left:0;right:0;height:4px;
  background:linear-gradient(90deg,var(--blue),var(--gold));
  transform:scaleX(0);transition:transform var(--tr);
}
.step-card:hover{transform:translateY(-6px);box-shadow:var(--shl)}
.step-card:hover::before{transform:scaleX(1)}
.step-num{
  font-family:var(--fd);font-size:4.2rem;font-weight:900;
  color:rgba(11,61,145,.05);position:absolute;top:-1rem;right:.9rem;
  line-height:1;pointer-events:none;
}
.step-ico{
  width:72px;height:72px;margin:0 auto 1.3rem;border-radius:50%;
  background:linear-gradient(135deg,var(--blue),var(--blue-l));
  display:flex;align-items:center;justify-content:center;
  color:var(--white);font-size:1.8rem;
  box-shadow:0 8px 22px rgba(11,61,145,.28);position:relative;z-index:1;
}
.step-card h4{font-family:var(--fd);font-weight:700;color:var(--dark);margin-bottom:.65rem}
.step-card p{color:var(--g600);font-size:.9rem;line-height:1.7;margin:0}
.step-arr{position:absolute;right:-22px;top:50%;transform:translateY(-50%);z-index:10;color:var(--gold);font-size:1.35rem}

/* ── CALCULATOR ──────────────────────────────── */
.calc-sec{background:linear-gradient(135deg,var(--dark) 0%,#0d2a6e 55%,var(--blue) 100%)}
.ccard{
  background:rgba(255,255,255,.07);backdrop-filter:blur(14px);
  border:1px solid rgba(255,255,255,.14);border-radius:var(--rl);padding:2.1rem;
}
.ccard .form-label{color:rgba(255,255,255,.75);font-size:.85rem;font-weight:500}
.ccard .form-control,.ccard .form-select{
  background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.18);
  color:var(--white);border-radius:9px;padding:.7rem 1rem;
}
.ccard .form-control:focus,.ccard .form-select:focus{
  background:rgba(255,255,255,.14);border-color:var(--gold);
  box-shadow:0 0 0 3px rgba(244,161,0,.18);color:var(--white);
}
.ccard .form-control::placeholder{color:rgba(255,255,255,.36)}
.ccard .form-select option{background:var(--blue-d);color:var(--white)}
.calc-range{
  -webkit-appearance:none;width:100%;height:5px;
  border-radius:3px;background:rgba(255,255,255,.17);outline:none;
}
.calc-range::-webkit-slider-thumb{
  -webkit-appearance:none;width:20px;height:20px;
  border-radius:50%;background:var(--gold);cursor:pointer;
  box-shadow:0 2px 7px rgba(244,161,0,.38);
}
.rcard{background:var(--white);border-radius:var(--rl);padding:1.75rem}
.ritem{padding:.95rem 0;border-bottom:1px solid var(--g200)}
.ritem:last-child{border-bottom:none}
.rlabel{font-size:.82rem;color:var(--g600);font-weight:500}
.rval{font-family:var(--fd);font-size:1.3rem;font-weight:700;color:var(--dark)}
.rval.hi{color:var(--blue)}
.rval.gold{color:var(--gold);font-size:1.65rem}

/* ── WHY ─────────────────────────────────────── */
.why-sec{background:var(--g100)}
.wcard{
  background:var(--white);border-radius:var(--rl);padding:1.8rem;
  border:1px solid var(--g200);box-shadow:var(--sh);
  transition:all var(--tr);height:100%;
}
.wcard:hover{transform:translateY(-5px);border-color:var(--blue);box-shadow:var(--shl)}
.wico{width:52px;height:52px;border-radius:var(--rr);display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:1rem}
.wcard h5{font-family:var(--fd);font-weight:700;color:var(--dark);margin-bottom:.55rem}
.wcard p{color:var(--g600);font-size:.87rem;line-height:1.7;margin:0}
.ic1{background:rgba(11,61,145,.09);color:var(--blue)}
.ic2{background:rgba(16,185,129,.09);color:#10B981}
.ic3{background:rgba(244,161,0,.11);color:var(--gold)}
.ic4{background:rgba(99,102,241,.09);color:#6366F1}
.ic5{background:rgba(236,72,153,.09);color:#EC4899}
.ic6{background:rgba(20,184,166,.09);color:#14B8A6}

/* ── TESTIMONIALS ────────────────────────────── */
.tcard{
  background:var(--white);border-radius:var(--rl);padding:1.8rem;
  border:1px solid var(--g200);box-shadow:var(--sh);height:100%;
}
.tquo{font-size:2.6rem;color:var(--blue);opacity:.13;font-family:Georgia,serif;line-height:1;margin-bottom:.35rem}
.tstars i{color:var(--gold);font-size:.88rem}
.ttext{color:var(--g800);font-size:.88rem;line-height:1.75;font-style:italic;margin:1rem 0 1.2rem}
.tauthor{display:flex;align-items:center;gap:.7rem}
.tavatar{width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--blue-l));display:flex;align-items:center;justify-content:center;color:var(--white);font-weight:700;font-size:.88rem}
.tname{font-weight:600;color:var(--dark);font-size:.87rem}
.trole{font-size:.74rem;color:var(--g600)}

/* ── CTA ─────────────────────────────────────── */
.cta-sec{
  background:linear-gradient(135deg,var(--gold) 0%,var(--gold-l) 100%);
  padding:4.8rem 0;position:relative;overflow:hidden;
}
.cta-sec::before{
  content:'';position:absolute;inset:0;
  background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23000' fill-opacity='0.04'%3E%3Ccircle cx='30' cy='30' r='14'/%3E%3C/g%3E%3C/svg%3E");
}
.cta-sec h2{font-family:var(--fd);font-size:clamp(1.85rem,3.2vw,2.7rem);font-weight:700;color:var(--dark);margin-bottom:.85rem}
.cta-sec p{color:rgba(0,0,0,.6);font-size:1.04rem}
.bcta{
  background:var(--dark);color:var(--white);font-weight:700;
  padding:.92rem 2.2rem;border-radius:50px;border:none;font-size:.97rem;
  transition:all var(--tr);text-decoration:none;
  display:inline-flex;align-items:center;gap:.44rem;
  box-shadow:0 8px 22px rgba(0,0,0,.18);
}
.bcta:hover{background:var(--blue);color:var(--white);transform:translateY(-3px);box-shadow:0 14px 34px rgba(0,0,0,.24)}

/* badge "no account" sur CTA */
.cta-no-acc{
  display:inline-flex;align-items:center;gap:.4rem;
  background:rgba(0,0,0,.1);border:1px solid rgba(0,0,0,.12);
  color:rgba(0,0,0,.55);padding:.32rem .85rem;border-radius:40px;
  font-size:.78rem;font-weight:600;margin-bottom:1.2rem;
}

/* ── FOOTER ──────────────────────────────────── */
.ft{background:var(--dark);padding:4rem 0 1.8rem;color:rgba(255,255,255,.58)}
.fbrand{display:flex;align-items:center;margin-bottom:.85rem}
.fbrand img{height:32px;width:auto;object-fit:contain;filter:brightness(0) invert(1) sepia(1) saturate(5) hue-rotate(5deg);border-radius:4px}
.fdesc{font-size:.87rem;line-height:1.75;max-width:265px}
.ft h6{color:var(--white);font-weight:700;font-size:.82rem;text-transform:uppercase;letter-spacing:.08em;margin-bottom:1rem}
.flink{color:rgba(255,255,255,.5);text-decoration:none;font-size:.87rem;display:flex;align-items:center;gap:.36rem;padding:.26rem 0;transition:color var(--tr)}
.flink:hover{color:var(--gold)}
.flink i{font-size:.7rem;transition:transform var(--tr)}
.flink:hover i{transform:translateX(3px)}
.fci{display:flex;align-items:center;gap:.62rem;padding:.36rem 0;font-size:.85rem}
.fci i{color:var(--gold);width:16px;text-align:center}
.fdiv{border-color:rgba(255,255,255,.08);margin:2rem 0 1.3rem}
.fbot{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.85rem;font-size:.79rem}
.socials{display:flex;gap:.5rem}
.soc-a{width:33px;height:33px;background:rgba(255,255,255,.08);border-radius:7px;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.52);font-size:.88rem;transition:all var(--tr);text-decoration:none}
.soc-a:hover{background:var(--blue);color:var(--white);transform:translateY(-2px)}

/* back to top */
#btt{position:fixed;bottom:1.7rem;right:1.7rem;width:42px;height:42px;background:var(--blue);color:var(--white);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1rem;box-shadow:var(--shl);cursor:pointer;transition:all var(--tr);opacity:0;pointer-events:none;z-index:900;text-decoration:none}
#btt.vis{opacity:1;pointer-events:auto}
#btt:hover{background:var(--gold);transform:translateY(-3px)}

/* pulse ring */
.pr{display:inline-block;position:relative}
.pr::before{content:'';position:absolute;inset:-8px;border-radius:50px;border:2px solid var(--gold);animation:pulse 2s ease infinite}

/* keyframes */
@keyframes spin{to{transform:rotate(360deg)}}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
@keyframes bnc{0%,100%{transform:translateX(-50%) translateY(0)}50%{transform:translateX(-50%) translateY(-7px)}}
@keyframes sd{0%{opacity:1;transform:translateY(0)}80%{opacity:0;transform:translateY(7px)}100%{opacity:0}}
@keyframes fdw{from{opacity:0;transform:translateY(-7px)}to{opacity:1;transform:translateY(0)}}
@keyframes pulse{0%{transform:scale(1);opacity:.8}100%{transform:scale(1.15);opacity:0}}

/* responsive */
@media(max-width:991px){
  .hero{min-height:auto;padding:8.5rem 0 4.5rem}
  .h-card{margin-top:2.5rem}
  .step-arr{display:none}
  .sitem+.sitem::before{display:none}
  .sitem{border-bottom:1px solid rgba(255,255,255,.08)}
}
@media(max-width:768px){section{padding:3.8rem 0}.hero h1{font-size:2rem}.rval.gold{font-size:1.35rem}}
</style>
</head>
<body>

<!-- ══════════════════════════════════════════
     NAVBAR
     ══════════════════════════════════════════ -->
<nav id="nav" class="navbar navbar-expand-lg">
  <div class="container">

    <!-- LOGO PNG officiel -->
    <a class="nav-logo" href="index.php?lang=<?= $lang ?>">
      <img src="../images/Fundraiso_logo.png" alt="Fundraiso" title="Fundraiso">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nc">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nc">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link active" href="index.php?lang=<?= $lang ?>"><?= $v['nav_home'] ?></a></li>
        <li class="nav-item"><a class="nav-link" href="about.php?lang=<?= $lang ?>"><?= $v['nav_about'] ?></a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php?lang=<?= $lang ?>"><?= $v['nav_contact'] ?></a></li>
        <li class="nav-item ms-lg-2">
          <a class="nav-link btn-nl" href="apply.php?lang=<?= $lang ?>">
            <i class="bi bi-pencil-square me-1"></i><?= $v['nav_loan'] ?>
          </a>
        </li>
        <!-- Sélecteur de langue -->
        <li class="nav-item ms-lg-2">
          <div class="lsw">
            <button class="lbtn" onclick="tLD()">
              <?= $flags[$lang]['f'] ?> <?= $flags[$lang]['l'] ?>
              <i class="bi bi-chevron-down" style="font-size:.62rem"></i>
            </button>
            <div class="ldrop" id="ld">
              <?php foreach($flags as $c=>$f): ?>
              <a href="?lang=<?= $c ?>" class="lopt <?= $c===$lang?'cur':'' ?>">
                <?= $f['f'] ?> <?= $f['l'] ?>
              </a>
              <?php endforeach; ?>
            </div>
          </div>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- ══════════════════════════════════════════
     HERO
     ══════════════════════════════════════════ -->
<section class="hero" id="home">
  <div class="h-bg"></div>
  <div class="h-ring1"></div>
  <div class="h-ring2"></div>
  <div class="container h-wrap py-5">
    <div class="row align-items-center g-5">

      <!-- Texte gauche -->
      <div class="col-lg-6" data-aos="fade-right" data-aos-duration="900">
        <div class="h-badge"><i class="bi bi-patch-check-fill"></i> <?= $v['hero_badge'] ?></div>
        <h1><?= $v['hero_title'] ?></h1>
        <p><?= $v['hero_sub'] ?></p>
        <div class="d-flex flex-wrap gap-3">
          <a href="apply.php?lang=<?= $lang ?>" class="bph pr">
            <i class="bi bi-arrow-right-circle-fill"></i> <?= $v['hero_cta'] ?>
          </a>
          <a href="#about" class="boh">
            <i class="bi bi-play-circle"></i> <?= $v['hero_cta2'] ?>
          </a>
        </div>
        <div class="h-note"><i class="bi bi-check-circle-fill"></i> <?= $v['hero_note'] ?></div>
      </div>

      <!-- Carte droite -->
      <div class="col-lg-6" data-aos="fade-left" data-aos-duration="900" data-aos-delay="160">
        <div class="h-card">
          <div class="h-pill"><i class="bi bi-lock-fill"></i> Fixed Annual Interest Rate</div>
          <div class="rate-box">2% / year</div>
          <p style="color:rgba(255,255,255,.66);font-size:.86rem;margin-bottom:.85rem">
            Transparent financing — no hidden fees, no surprises.
          </p>
          <div class="h-pill"><i class="bi bi-lightning-charge-fill"></i> Decision in 48 hours</div>
          <div class="h-pill"><i class="bi bi-person-check-fill"></i> No account required</div>
          <div class="h-pill"><i class="bi bi-globe2"></i> International bank transfers accepted</div>
          <div class="h-stats">
            <div><div class="hv">€250M+</div><div class="hl2">Granted</div></div>
            <div><div class="hv">15K+</div><div class="hl2">Clients</div></div>
            <div><div class="hv">96%</div><div class="hl2">Approval</div></div>
          </div>
        </div>
      </div>

    </div>
  </div>
  <div class="sci" onclick="document.getElementById('stats').scrollIntoView({behavior:'smooth'})">
    <div class="sci-dot"></div><span>Scroll</span>
  </div>
</section>

<!-- ══════════════════════════════════════════
     STATS STRIP
     ══════════════════════════════════════════ -->
<div class="sstrip" id="stats">
  <div class="container">
    <div class="row">
      <?php
      $stats = [
        [$v['s1v'],$v['s1l'],'people-fill'],
        [$v['s2v'],$v['s2l'],'cash-stack'],
        [$v['s3v'],$v['s3l'],'percent'],
        [$v['s4v'],$v['s4l'],'graph-up-arrow'],
      ];
      foreach($stats as $i=>$s):
      ?>
      <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="<?= $i*70 ?>">
        <div class="sitem">
          <div class="sval counter"
            data-raw="<?= preg_replace('/[^0-9]/','',$s[0]) ?>"
            data-suf="<?= preg_replace('/[0-9.,]/','',$s[0]) ?>">
            <?= $s[0] ?>
          </div>
          <div class="slbl"><i class="bi bi-<?= $s[2] ?> me-1"></i><?= $s[1] ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════
     ABOUT
     ══════════════════════════════════════════ -->
<section class="ab-sec" id="about">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5" data-aos="fade-right">
        <div class="aiw">
          <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?w=800&q=80" alt="Fundraiso team">
          <div class="aib">
            <div class="aii"><i class="bi bi-award-fill"></i></div>
            <div class="ait"><strong>Since 2015</strong><span>Trusted Financial Partner</span></div>
          </div>
        </div>
      </div>
      <div class="col-lg-7" data-aos="fade-left">
        <div class="sbadge"><?= $v['about_badge'] ?></div>
        <h2 class="stitle"><?= $v['about_title'] ?></h2>
        <p class="slead mb-3"><?= $v['about_t1'] ?></p>
        <p style="font-size:.92rem;color:var(--g600);line-height:1.8;margin-bottom:1.7rem"><?= $v['about_t2'] ?></p>
        <?php
        $feats = [
          ['bi-person-fill-check', $v['f1t'], $v['f1x']],
          ['bi-eye',               $v['f2t'], $v['f2x']],
          ['bi-shield-lock-fill',  $v['f3t'], $v['f3x']],
        ];
        foreach($feats as $i=>$f): ?>
        <div class="afeature" data-aos="fade-up" data-aos-delay="<?= $i*80 ?>">
          <div class="aficon"><i class="bi <?= $f[0] ?>"></i></div>
          <div><h6><?= $f[1] ?></h6><p><?= $f[2] ?></p></div>
        </div>
        <?php endforeach; ?>
        <a href="about.php?lang=<?= $lang ?>" class="btn btn-primary mt-3 px-4 py-2 rounded-pill">
          <?= $v['about_cta'] ?> <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     HOW IT WORKS
     ══════════════════════════════════════════ -->
<section id="how">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="sbadge"><?= $v['how_badge'] ?></div>
      <h2 class="stitle"><?= $v['how_title'] ?></h2>
    </div>
    <div class="row g-4 position-relative">
      <?php
      $steps = [
        ['bi-ui-checks-grid', $v['h1t'], $v['h1x'], '01'],
        ['bi-file-earmark-check', $v['h2t'], $v['h2x'], '02'],
        ['bi-bank', $v['h3t'], $v['h3x'], '03'],
      ];
      foreach($steps as $i=>$s): ?>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $i*110 ?>">
        <div class="step-card">
          <div class="step-num"><?= $s[3] ?></div>
          <div class="step-ico"><i class="bi <?= $s[0] ?>"></i></div>
          <h4><?= $s[1] ?></h4>
          <p><?= $s[2] ?></p>
          <?php if($i < 2): ?>
          <div class="step-arr"><i class="bi bi-arrow-right-circle-fill"></i></div>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     CALCULATEUR
     ══════════════════════════════════════════ -->
<section class="calc-sec" id="calculator">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="sbadge" style="background:rgba(244,161,0,.15);color:var(--gold-l);border-color:rgba(244,161,0,.26)">
        <?= $v['calc_badge'] ?>
      </div>
      <h2 class="stitle" style="color:var(--white)"><?= $v['calc_title'] ?></h2>
    </div>
    <div class="row g-5 align-items-start" data-aos="fade-up" data-aos-delay="80">
      <!-- Contrôles -->
      <div class="col-lg-7">
        <div class="ccard">
          <!-- Montant -->
          <div class="mb-4">
            <label class="form-label fw-semibold"><?= $v['ca'] ?></label>
            <input type="number" class="form-control mb-2" id="cA" value="10000" min="500" max="1000000" oninput="calcL()">
            <input type="range" class="calc-range" id="cAR" min="500" max="500000" step="500" value="10000"
              oninput="document.getElementById('cA').value=this.value;calcL()">
            <div class="d-flex justify-content-between mt-1" style="color:rgba(255,255,255,.38);font-size:.74rem">
              <span>€500</span><span>€500,000</span>
            </div>
          </div>
          <!-- Durée -->
          <div class="mb-4">
            <label class="form-label fw-semibold"><?= $v['cm'] ?></label>
            <select class="form-select" id="cM" onchange="calcL()">
              <?php foreach([6,12,18,24,36,48,60,72,84,96,120] as $m): ?>
              <option value="<?= $m ?>" <?= $m==24?'selected':'' ?>><?= $m ?> mois / months</option>
              <?php endforeach; ?>
            </select>
          </div>
          <!-- Taux (verrouillé) -->
          <div>
            <label class="form-label fw-semibold"><?= $v['cr'] ?></label>
            <div class="form-control d-flex align-items-center gap-2" style="cursor:default">
              <i class="bi bi-lock-fill" style="color:var(--gold)"></i>
              <strong style="color:var(--gold);font-size:1.1rem">2%</strong>
              <span style="color:rgba(255,255,255,.42);font-size:.78rem">Annual Fixed Rate / Taux Fixe Annuel</span>
            </div>
          </div>
        </div>
      </div>
      <!-- Résultats -->
      <div class="col-lg-5">
        <div class="rcard">
          <h5 style="font-family:var(--fd);font-weight:700;color:var(--dark);margin-bottom:1.3rem;padding-bottom:.85rem;border-bottom:2px solid var(--g200)">
            <i class="bi bi-calculator-fill me-2" style="color:var(--blue)"></i><?= $v['res'] ?>
          </h5>
          <div class="ritem">
            <div class="rlabel"><?= $v['rm'] ?></div>
            <div class="rval gold" id="rM">€0.00</div>
          </div>
          <div class="ritem">
            <div class="rlabel"><?= $v['ri'] ?></div>
            <div class="rval" id="rI">€0.00</div>
          </div>
          <div class="ritem">
            <div class="rlabel"><?= $v['rt'] ?></div>
            <div class="rval hi" id="rT">€0.00</div>
          </div>
          <a href="apply.php?lang=<?= $lang ?>" class="btn btn-primary w-100 mt-3 py-3 rounded-pill fw-bold">
            <i class="bi bi-arrow-right-circle-fill me-2"></i><?= $v['calc_cta'] ?>
          </a>
        </div>
        <p class="text-center mt-3" style="color:rgba(255,255,255,.38);font-size:.76rem">
          <i class="bi bi-info-circle me-1"></i><?= $v['calc_note'] ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     WHY FUNDRAISO
     ══════════════════════════════════════════ -->
<section class="why-sec" id="why">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="sbadge"><?= $v['why_badge'] ?></div>
      <h2 class="stitle"><?= $v['why_title'] ?></h2>
    </div>
    <div class="row g-4">
      <?php
      $why = [
        ['bi-person-fill-check','ic1',$v['w1t'],$v['w1x']],
        ['bi-lightning-charge-fill','ic2',$v['w2t'],$v['w2x']],
        ['bi-percent','ic3',$v['w3t'],$v['w3x']],
        ['bi-headset','ic4',$v['w4t'],$v['w4x']],
        ['bi-calendar-range','ic5',$v['w5t'],$v['w5x']],
        ['bi-building-check','ic6',$v['w6t'],$v['w6x']],
      ];
      foreach($why as $i=>$c): ?>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $i*55 ?>">
        <div class="wcard">
          <div class="wico <?= $c[1] ?>"><i class="bi <?= $c[0] ?>"></i></div>
          <h5><?= $c[2] ?></h5>
          <p><?= $c[3] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     TESTIMONIALS
     ══════════════════════════════════════════ -->
<section id="testimonials">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="sbadge"><?= $v['test_badge'] ?></div>
      <h2 class="stitle"><?= $v['test_title'] ?></h2>
    </div>
    <div class="row g-4">
      <?php
      $tests = [
        ['Marc D.','Small Business Owner, France','MD','Fundraiso helped me finance my business expansion at an unbeatable 2% rate. No account needed, just a simple form. Approved in 36 hours!'],
        ['Sophie M.','Freelance Designer, Belgium','SM','The team guided me through every step. The process was incredibly smooth — I submitted my documents online and received my funds within days.'],
        ['Klaus W.','CEO, TechVentures GmbH','KW','As a company we needed quick substantial financing. Fundraiso delivered — completely transparent, no surprises, no hidden costs. Highly recommended.'],
      ];
      foreach($tests as $i=>$tm): ?>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $i*90 ?>">
        <div class="tcard">
          <div class="tquo">"</div>
          <div class="tstars mb-1"><?= str_repeat('<i class="bi bi-star-fill"></i>',5) ?></div>
          <p class="ttext"><?= $tm[3] ?></p>
          <div class="tauthor">
            <div class="tavatar"><?= $tm[2] ?></div>
            <div><div class="tname"><?= $tm[0] ?></div><div class="trole"><?= $tm[1] ?></div></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     CTA FINAL
     ══════════════════════════════════════════ -->
<section class="cta-sec">
  <div class="container text-center position-relative" style="z-index:2" data-aos="zoom-in">
    <div class="cta-no-acc"><i class="bi bi-person-fill-check"></i> <?= $v['hero_note'] ?></div>
    <h2><?= $v['cta_title'] ?></h2>
    <p class="mb-4"><?= $v['cta_text'] ?></p>
    <a href="apply.php?lang=<?= $lang ?>" class="bcta">
      <i class="bi bi-arrow-right-circle-fill"></i> <?= $v['cta_btn'] ?>
    </a>
  </div>
</section>

<!-- ══════════════════════════════════════════
     FOOTER
     ══════════════════════════════════════════ -->
<footer class="ft">
  <div class="container">
    <div class="row g-4">
      <!-- Brand -->
      <div class="col-lg-4">
        <div class="fbrand">
          <img src="Fundraiso_logo.png" alt="Fundraiso">
        </div>
        <p class="fdesc"><?= $v['footer_desc'] ?></p>
        <div class="socials mt-3">
          <a href="#" class="soc-a" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
          <a href="#" class="soc-a" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="soc-a" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="soc-a" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
        </div>
      </div>
      <!-- Quick links -->
      <div class="col-sm-4 col-lg-2 offset-lg-1">
        <h6><?= $v['fl'] ?></h6>
        <ul class="list-unstyled mb-0">
          <li><a href="index.php?lang=<?= $lang ?>" class="flink"><i class="bi bi-chevron-right"></i><?= $v['nav_home'] ?></a></li>
          <li><a href="about.php?lang=<?= $lang ?>" class="flink"><i class="bi bi-chevron-right"></i><?= $v['nav_about'] ?></a></li>
          <li><a href="contact.php?lang=<?= $lang ?>" class="flink"><i class="bi bi-chevron-right"></i><?= $v['nav_contact'] ?></a></li>
          <li><a href="apply.php?lang=<?= $lang ?>" class="flink"><i class="bi bi-chevron-right"></i><?= $v['nav_loan'] ?></a></li>
        </ul>
      </div>
      <!-- Legal -->
      <div class="col-sm-4 col-lg-2">
        <h6>Legal</h6>
        <ul class="list-unstyled mb-0">
          <li><a href="#" class="flink"><i class="bi bi-chevron-right"></i>Privacy Policy</a></li>
          <li><a href="#" class="flink"><i class="bi bi-chevron-right"></i>Terms of Use</a></li>
          <li><a href="#" class="flink"><i class="bi bi-chevron-right"></i>Cookie Policy</a></li>
          <li><a href="#" class="flink"><i class="bi bi-chevron-right"></i>FAQ</a></li>
        </ul>
      </div>
      <!-- Contact -->
      <div class="col-sm-4 col-lg-3">
        <h6><?= $v['fc'] ?></h6>
        <div class="fci"><i class="bi bi-envelope-fill"></i> contact@fundraiso.com</div>
        <div class="fci"><i class="bi bi-telephone-fill"></i> +1 800 FUNDRAISO</div>
        <div class="fci"><i class="bi bi-geo-alt-fill"></i> 1 Finance Ave, Zurich, CH</div>
        <div class="fci"><i class="bi bi-clock-fill"></i> Mon – Fri · 8:00 – 20:00</div>
      </div>
    </div>

    <hr class="fdiv">
    <div class="fbot">
      <span><?= $v['copy'] ?></span>
      <div class="d-flex gap-3 flex-wrap">
        <?php foreach($flags as $c=>$f): ?>
        <a href="?lang=<?= $c ?>" style="color:rgba(255,255,255,<?= $c===$lang?'.88':'.36' ?>);font-size:.79rem;text-decoration:none;transition:color .2s">
          <?= $f['f'] ?> <?= $f['l'] ?>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</footer>

<!-- Retour en haut -->
<a id="btt" href="#home" aria-label="Back to top"><i class="bi bi-arrow-up"></i></a>

<!-- ══════════════════════════════════════════
     SCRIPTS
     ══════════════════════════════════════════ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
// ── AOS
AOS.init({duration:780,easing:'ease-out-quad',once:true,offset:55});

// ── Navbar scroll
const nav = document.getElementById('nav');
const btt = document.getElementById('btt');
window.addEventListener('scroll', () => {
  const y = window.scrollY;
  nav.classList.toggle('sc', y > 55);
  btt.classList.toggle('vis', y > 420);
});

// ── Lang dropdown
function tLD() { document.getElementById('ld').classList.toggle('open'); }
document.addEventListener('click', e => {
  if (!e.target.closest('.lsw')) document.getElementById('ld').classList.remove('open');
});

// ── Calculateur de prêt (taux fixe 2%)
function fmt(n) {
  return '€' + n.toLocaleString('fr-CH', {minimumFractionDigits:2, maximumFractionDigits:2});
}
function calcL() {
  const a = parseFloat(document.getElementById('cA').value) || 0;
  const m = parseInt(document.getElementById('cM').value) || 12;
  const r = 2; // taux annuel fixe
  // Intérêts simples : montant × taux × (durée en années)
  const interet = +(a * (r / 100) * (m / 12)).toFixed(2);
  const total   = +(a + interet).toFixed(2);
  const mensual = +(total / m).toFixed(2);
  document.getElementById('rM').textContent = fmt(mensual);
  document.getElementById('rI').textContent = fmt(interet);
  document.getElementById('rT').textContent = fmt(total);
  // Sync slider ↔ input
  document.getElementById('cAR').value = Math.min(a, 500000);
}
calcL();
document.getElementById('cAR').addEventListener('input', function() {
  document.getElementById('cA').value = this.value; calcL();
});
document.getElementById('cA').addEventListener('input', function() {
  document.getElementById('cAR').value = Math.min(this.value, 500000); calcL();
});

// ── Counter animation sur les stats
function animCounters() {
  document.querySelectorAll('.counter').forEach(el => {
    const raw = parseInt(el.getAttribute('data-raw')) || 0;
    const suf = el.getAttribute('data-suf') || '';
    if (!raw) return;
    const hasPlus = suf.includes('+');
    const isEuro  = suf.includes('€');
    const isPct   = suf.includes('%');
    let cur = 0;
    const step = Math.max(1, Math.ceil(raw / 65));
    const timer = setInterval(() => {
      cur = Math.min(cur + step, raw);
      let txt = cur.toLocaleString('fr-CH');
      if (isEuro)  txt = '€' + txt + '+';
      else if (isPct) txt = txt + '%';
      else if (hasPlus) txt = txt + '+';
      el.textContent = txt;
      if (cur >= raw) clearInterval(timer);
    }, 22);
  });
}
let counted = false;
new IntersectionObserver(entries => {
  if (entries[0].isIntersecting && !counted) { counted = true; animCounters(); }
}, { threshold: 0.35 }).observe(document.getElementById('stats'));

// ── Active nav on scroll
const sections = document.querySelectorAll('[id]');
window.addEventListener('scroll', () => {
  let cur = '';
  sections.forEach(s => { if (window.scrollY >= s.offsetTop - 130) cur = s.id; });
  document.querySelectorAll('#nav .nav-link').forEach(a => {
    a.classList.toggle('active', a.getAttribute('href') && a.getAttribute('href').includes('#') && a.getAttribute('href').includes(cur));
  });
});
</script>
</body>
</html>

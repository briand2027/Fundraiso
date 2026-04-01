<?php
session_start();
$lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en');
$allowed = ['en','it','de','hr','es'];
if(!in_array($lang,$allowed)) $lang='en';
$_SESSION['lang']=$lang;

$t=[
 'en'=>['nav_home'=>'Home','nav_about'=>'About Us','nav_contact'=>'Contact','nav_loan'=>'Apply for a Loan','hero_title'=>'Your Trusted Partner for<br><span class="highlight">Loan Solutions</span>','hero_sub'=>'Fast, secure and transparent financing for individuals and businesses. Fixed interest rate of 2%. Get approved in 48 hours.','hero_cta'=>'Apply Now','hero_cta2'=>'Learn More','s1v'=>'15,000+','s1l'=>'Satisfied Clients','s2v'=>'€250M+','s2l'=>'Loans Granted','s3v'=>'2%','s3l'=>'Fixed Interest Rate','s4v'=>'96%','s4l'=>'Approval Rate','about_badge'=>'A TRUSTED FINANCIAL PARTNER','about_title'=>'Who We Are','about_t1'=>'Fundraiso is a financial intermediary dedicated to helping both individuals and businesses secure tailored loan solutions with complete transparency and competitive rates.','about_t2'=>'Since our founding, we have helped thousands of clients achieve their financial goals — from personal projects to major business expansions — with a simple, fast and secure process.','about_cta'=>'Discover Our Story','how_badge'=>'3 SIMPLE STEPS','how_title'=>'How It Works','s1t'=>'Fill Your Application','s1tx'=>'Complete our secure online form with your personal and financial details in just a few minutes.','s2t'=>'Document Review','s2tx'=>'Our team reviews your application and supporting documents within 24-48 hours.','s3t'=>'Receive Your Funds','s3tx'=>'Once approved, funds are transferred directly to your bank account quickly and securely.','calc_badge'=>'CALCULATE YOUR LOAN','calc_title'=>'Loan Calculator','ca'=>'Loan Amount (€)','cm'=>'Duration (months)','cr'=>'Interest Rate','res'=>'Estimated Results','rm'=>'Monthly Payment','ri'=>'Total Interest','rt'=>'Total Repayment','calc_cta'=>'Apply for this Loan','why_badge'=>'OUR ADVANTAGES','why_title'=>'Why Choose Fundraiso','w1t'=>'Fast Processing','w1x'=>'Application reviewed within 24-48 hours.','w2t'=>'Bank-Level Security','w2x'=>'Your data is protected with state-of-the-art encryption.','w3t'=>'Fixed 2% Rate','w3x'=>'Transparent with no hidden fees.','w4t'=>'Expert Support','w4x'=>'Advisors available 7 days a week.','w5t'=>'Flexible Terms','w5x'=>'Durations adapted to your capacity.','w6t'=>'All Profiles','w6x'=>'Solutions for individuals and companies.','test_badge'=>'TESTIMONIALS','test_title'=>'What Our Clients Say','cta_title'=>'Ready to Get Your Loan?','cta_text'=>'Join thousands of satisfied clients and take the first step toward your financial goals today.','cta_btn'=>'Start Your Application','fd'=>'Your trusted partner for fast and transparent loan solutions.','fl'=>'Quick Links','fc'=>'Contact','copy'=>'© 2024 Fundraiso. All rights reserved.'],
 'it'=>['nav_home'=>'Home','nav_about'=>'Chi Siamo','nav_contact'=>'Contatti','nav_loan'=>'Richiedi un Prestito','hero_title'=>'Il Tuo Partner di Fiducia per<br><span class="highlight">Soluzioni di Prestito</span>','hero_sub'=>'Finanziamenti rapidi, sicuri e trasparenti per privati e aziende. Tasso fisso del 2%. Approvazione in 48 ore.','hero_cta'=>'Richiedi Ora','hero_cta2'=>'Scopri di più','s1v'=>'15.000+','s1l'=>'Clienti Soddisfatti','s2v'=>'€250M+','s2l'=>'Prestiti Concessi','s3v'=>'2%','s3l'=>'Tasso Fisso','s4v'=>'96%','s4l'=>'Tasso di Approvazione','about_badge'=>'UN PARTNER FINANZIARIO DI FIDUCIA','about_title'=>'Chi Siamo','about_t1'=>'Fundraiso è un intermediario finanziario dedicato ad aiutare privati e aziende a ottenere soluzioni di prestito personalizzate con totale trasparenza.','about_t2'=>"Dall'inizio, abbiamo aiutato migliaia di clienti a raggiungere i loro obiettivi finanziari.",'about_cta'=>'Scopri la Nostra Storia','how_badge'=>'3 SEMPLICI PASSI','how_title'=>'Come Funziona','s1t'=>'Compila la Domanda','s1tx'=>'Completa il nostro modulo sicuro online.','s2t'=>'Revisione Documenti','s2tx'=>'Il nostro team esamina la tua domanda entro 24-48 ore.','s3t'=>'Ricevi i Fondi','s3tx'=>"Dopo l'approvazione, i fondi vengono trasferiti sul tuo conto.",'calc_badge'=>'CALCOLA IL TUO PRESTITO','calc_title'=>'Calcolatore di Prestito','ca'=>'Importo (€)','cm'=>'Durata (mesi)','cr'=>'Tasso di Interesse','res'=>'Risultati Stimati','rm'=>'Pagamento Mensile','ri'=>'Interessi Totali','rt'=>'Importo Totale','calc_cta'=>'Richiedi questo Prestito','why_badge'=>'I NOSTRI VANTAGGI','why_title'=>'Perché Scegliere Fundraiso','w1t'=>'Elaborazione Rapida','w1x'=>'Domanda esaminata entro 24-48 ore.','w2t'=>'Sicurezza Bancaria','w2x'=>'Dati protetti con crittografia avanzata.','w3t'=>'Tasso Fisso 2%','w3x'=>'Trasparente senza costi nascosti.','w4t'=>'Supporto Esperto','w4x'=>'Consulenti disponibili 7 giorni su 7.','w5t'=>'Termini Flessibili','w5x'=>'Durate adattate alle tue esigenze.','w6t'=>'Tutti i Profili','w6x'=>'Soluzioni per privati e imprese.','test_badge'=>'TESTIMONIANZE','test_title'=>'Cosa Dicono i Clienti','cta_title'=>'Pronto per il Tuo Prestito?','cta_text'=>'Unisciti a migliaia di clienti soddisfatti.','cta_btn'=>'Inizia la Domanda','fd'=>'Il tuo partner di fiducia per soluzioni di prestito.','fl'=>'Link Rapidi','fc'=>'Contatti','copy'=>'© 2024 Fundraiso. Tutti i diritti riservati.'],
 'de'=>['nav_home'=>'Startseite','nav_about'=>'Über uns','nav_contact'=>'Kontakt','nav_loan'=>'Kredit beantragen','hero_title'=>'Ihr vertrauenswürdiger Partner für<br><span class="highlight">Kreditlösungen</span>','hero_sub'=>'Schnelle, sichere Finanzierung für Privatpersonen und Unternehmen. Fixer Zinssatz von 2%. Genehmigung in 48 Stunden.','hero_cta'=>'Jetzt beantragen','hero_cta2'=>'Mehr erfahren','s1v'=>'15.000+','s1l'=>'Zufriedene Kunden','s2v'=>'€250M+','s2l'=>'Vergebene Kredite','s3v'=>'2%','s3l'=>'Fixer Zinssatz','s4v'=>'96%','s4l'=>'Genehmigungsrate','about_badge'=>'EIN VERTRAUENSWÜRDIGER FINANZPARTNER','about_title'=>'Wer Wir Sind','about_t1'=>'Fundraiso ist ein Finanzvermittler, der Einzelpersonen und Unternehmen hilft, maßgeschneiderte Kreditlösungen zu erhalten.','about_t2'=>'Seit unserer Gründung haben wir Tausenden von Kunden geholfen, ihre finanziellen Ziele zu erreichen.','about_cta'=>'Unsere Geschichte','how_badge'=>'3 EINFACHE SCHRITTE','how_title'=>'Wie es Funktioniert','s1t'=>'Antrag ausfüllen','s1tx'=>'Füllen Sie unser sicheres Online-Formular aus.','s2t'=>'Dokumentenprüfung','s2tx'=>'Unser Team prüft Ihren Antrag innerhalb von 24-48 Stunden.','s3t'=>'Gelder erhalten','s3tx'=>'Nach der Genehmigung wird das Geld auf Ihr Konto überwiesen.','calc_badge'=>'KREDIT BERECHNEN','calc_title'=>'Kreditrechner','ca'=>'Kreditbetrag (€)','cm'=>'Laufzeit (Monate)','cr'=>'Zinssatz','res'=>'Geschätzte Ergebnisse','rm'=>'Monatliche Rate','ri'=>'Gesamtzinsen','rt'=>'Gesamtbetrag','calc_cta'=>'Kredit beantragen','why_badge'=>'UNSERE VORTEILE','why_title'=>'Warum Fundraiso Wählen','w1t'=>'Schnelle Bearbeitung','w1x'=>'Antrag in 24-48 Stunden geprüft.','w2t'=>'Banksicherheit','w2x'=>'Daten mit moderner Verschlüsselung geschützt.','w3t'=>'2% Zinssatz','w3x'=>'Transparent ohne versteckte Gebühren.','w4t'=>'Expertenunterstützung','w4x'=>'Berater 7 Tage verfügbar.','w5t'=>'Flexible Laufzeiten','w5x'=>'An Ihre Bedürfnisse angepasst.','w6t'=>'Alle Profile','w6x'=>'Für Privatpersonen und Unternehmen.','test_badge'=>'TESTIMONIALS','test_title'=>'Was Kunden Sagen','cta_title'=>'Bereit für Ihren Kredit?','cta_text'=>'Schließen Sie sich Tausenden zufriedener Kunden an.','cta_btn'=>'Antrag starten','fd'=>'Ihr Partner für Kreditlösungen.','fl'=>'Schnelllinks','fc'=>'Kontakt','copy'=>'© 2024 Fundraiso. Alle Rechte vorbehalten.'],
 'hr'=>['nav_home'=>'Početna','nav_about'=>'O nama','nav_contact'=>'Kontakt','nav_loan'=>'Zatražite Zajam','hero_title'=>'Vaš Pouzdani Partner za<br><span class="highlight">Kreditna Rješenja</span>','hero_sub'=>'Brzo, sigurno i transparentno financiranje. Fiksna kamatna stopa od 2%. Odobrenje za 48 sati.','hero_cta'=>'Prijavite se sada','hero_cta2'=>'Saznajte više','s1v'=>'15.000+','s1l'=>'Zadovoljnih klijenata','s2v'=>'€250M+','s2l'=>'Odobrenih zajmova','s3v'=>'2%','s3l'=>'Fiksna kamatna stopa','s4v'=>'96%','s4l'=>'Stopa odobrenja','about_badge'=>'POUZDANI FINANCIJSKI PARTNER','about_title'=>'Tko Smo Mi','about_t1'=>'Fundraiso je financijski posrednik posvećen pomaganju pojedincima i poduzećima da osiguraju prilagođena kreditna rješenja.','about_t2'=>'Od osnivanja smo pomogli tisućama klijenata ostvariti svoje financijske ciljeve.','about_cta'=>'Otkrijte naš dossier','how_badge'=>'3 JEDNOSTAVNA KORAKA','how_title'=>'Kako Funkcionira','s1t'=>'Ispunite zahtjev','s1tx'=>'Ispunite naš sigurni online obrazac.','s2t'=>'Pregled dokumenata','s2tx'=>'Naš tim pregledava zahtjev unutar 24-48 sati.','s3t'=>'Primit ćete sredstva','s3tx'=>'Nakon odobrenja, sredstva se prenose izravno na vaš račun.','calc_badge'=>'IZRAČUNAJTE ZAJAM','calc_title'=>'Kalkulator zajma','ca'=>'Iznos zajma (€)','cm'=>'Trajanje (mjeseci)','cr'=>'Kamatna stopa','res'=>'Procijenjeni rezultati','rm'=>'Mjesečna rata','ri'=>'Ukupne kamate','rt'=>'Ukupni iznos','calc_cta'=>'Zatražite ovaj zajam','why_badge'=>'NAŠE PREDNOSTI','why_title'=>'Zašto Fundraiso','w1t'=>'Brza obrada','w1x'=>'Zahtjev obrađen u 24-48 sati.','w2t'=>'Bankovna sigurnost','w2x'=>'Vaši podaci zaštićeni naprednom enkripcijom.','w3t'=>'Fiksna stopa 2%','w3x'=>'Transparentna bez skrivenih naknada.','w4t'=>'Stručna podrška','w4x'=>'Savjetnici dostupni 7 dana tjedno.','w5t'=>'Fleksibilni uvjeti','w5x'=>'Prilagođeno vašim potrebama.','w6t'=>'Svi profili','w6x'=>'Rješenja za sve.','test_badge'=>'SVJEDOČANSTVA','test_title'=>'Što Kažu Klijenti','cta_title'=>'Spremi za zajam?','cta_text'=>'Pridružite se tisućama zadovoljnih klijenata.','cta_btn'=>'Pokrenite zahtjev','fd'=>'Vaš pouzdani partner za kreditna rješenja.','fl'=>'Brze veze','fc'=>'Kontakt','copy'=>'© 2024 Fundraiso. Sva prava pridržana.'],
 'es'=>['nav_home'=>'Inicio','nav_about'=>'Sobre nosotros','nav_contact'=>'Contacto','nav_loan'=>'Solicitar un Préstamo','hero_title'=>'Tu Socio de Confianza para<br><span class="highlight">Soluciones de Préstamo</span>','hero_sub'=>'Financiamiento rápido, seguro y transparente. Tasa fija del 2%. Aprobación en 48 horas.','hero_cta'=>'Solicitar ahora','hero_cta2'=>'Saber más','s1v'=>'15.000+','s1l'=>'Clientes satisfechos','s2v'=>'€250M+','s2l'=>'Préstamos concedidos','s3v'=>'2%','s3l'=>'Tasa fija','s4v'=>'96%','s4l'=>'Tasa de aprobación','about_badge'=>'UN SOCIO FINANCIERO DE CONFIANZA','about_title'=>'Quiénes Somos','about_t1'=>'Fundraiso es un intermediario financiero dedicado a ayudar a particulares y empresas a obtener soluciones de préstamo personalizadas.','about_t2'=>'Desde nuestra fundación, hemos ayudado a miles de clientes a alcanzar sus metas financieras.','about_cta'=>'Descubrir Nuestra Historia','how_badge'=>'3 PASOS SIMPLES','how_title'=>'Cómo Funciona','s1t'=>'Rellena la Solicitud','s1tx'=>'Completa nuestro formulario seguro en línea.','s2t'=>'Revisión de Documentos','s2tx'=>'Nuestro equipo revisa tu solicitud en 24-48 horas.','s3t'=>'Recibe tus Fondos','s3tx'=>'Tras la aprobación, los fondos se transfieren a tu cuenta.','calc_badge'=>'CALCULA TU PRÉSTAMO','calc_title'=>'Calculadora de Préstamos','ca'=>'Monto (€)','cm'=>'Duración (meses)','cr'=>'Tasa de interés','res'=>'Resultados Estimados','rm'=>'Pago mensual','ri'=>'Intereses totales','rt'=>'Monto total','calc_cta'=>'Solicitar este Préstamo','why_badge'=>'NUESTRAS VENTAJAS','why_title'=>'Por Qué Elegir Fundraiso','w1t'=>'Procesamiento Rápido','w1x'=>'Solicitud revisada en 24-48 horas.','w2t'=>'Seguridad Bancaria','w2x'=>'Datos protegidos con cifrado avanzado.','w3t'=>'Tasa Fija 2%','w3x'=>'Transparente sin cargos ocultos.','w4t'=>'Soporte Experto','w4x'=>'Asesores disponibles 7 días.','w5t'=>'Plazos Flexibles','w5x'=>'Adaptados a tus necesidades.','w6t'=>'Todos los Perfiles','w6x'=>'Soluciones para todos.','test_badge'=>'TESTIMONIOS','test_title'=>'Lo Que Dicen Nuestros Clientes','cta_title'=>'¿Listo para tu Préstamo?','cta_text'=>'Únete a miles de clientes satisfechos.','cta_btn'=>'Iniciar Solicitud','fd'=>'Tu socio de confianza para préstamos.','fl'=>'Enlace Rápidos','fc'=>'Contacto','copy'=>'© 2024 Fundraiso. Todos los derechos reservados.'],
];
$v=$t[$lang];
$flags=['en'=>['f'=>'🇬🇧','l'=>'EN'],'it'=>['f'=>'🇮🇹','l'=>'IT'],'de'=>['f'=>'🇩🇪','l'=>'DE'],'hr'=>['f'=>'🇭🇷','l'=>'HR'],'es'=>['f'=>'🇪🇸','l'=>'ES']];
?>
<!DOCTYPE html>
<html lang="<?=$lang?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Fundraiso – Trusted Loan Solutions</title>
<meta name="description" content="Fundraiso provides fast, secure loan solutions for individuals and businesses at a fixed 2% interest rate.">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
<style>
:root{--p:#0B3D91;--pl:#1557C0;--pd:#072B6A;--ac:#F4A100;--al:#FFB930;--dk:#0D1117;--d2:#161B2E;--g1:#F8F9FC;--g2:#EEF1F8;--g5:#8892A4;--g7:#4A5568;--wh:#FFFFFF;--fd:'Playfair Display',Georgia,serif;--fb:'DM Sans',sans-serif;--r:12px;--rl:20px;--sh:0 4px 24px rgba(11,61,145,.12);--sl:0 12px 48px rgba(11,61,145,.18);--tr:.35s cubic-bezier(.4,0,.2,1)}
*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:var(--fb);color:var(--g7);background:var(--wh);overflow-x:hidden}
::-webkit-scrollbar{width:6px}::-webkit-scrollbar-track{background:var(--g2)}::-webkit-scrollbar-thumb{background:var(--p);border-radius:3px}

/* NAV */
#mn{position:fixed;top:0;left:0;right:0;z-index:1050;padding:1.1rem 0;transition:background var(--tr),box-shadow var(--tr),padding var(--tr);background:transparent}
#mn.sc{background:rgba(7,43,106,.96);backdrop-filter:blur(14px);box-shadow:0 2px 24px rgba(0,0,0,.2);padding:.6rem 0}
.navbar-brand{font-family:var(--fd);font-size:1.7rem;font-weight:900;color:var(--wh)!important;letter-spacing:-.5px;display:flex;align-items:center;gap:.4rem;text-decoration:none}
.li{width:36px;height:36px;background:var(--ac);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:1rem;transition:transform var(--tr)}
.navbar-brand:hover .li{transform:rotate(15deg)scale(1.1)}
.nav-link{color:rgba(255,255,255,.85)!important;font-weight:500;font-size:.93rem;padding:.44rem .8rem!important;border-radius:7px;transition:all var(--tr);position:relative}
.nav-link::after{content:'';position:absolute;bottom:2px;left:50%;right:50%;height:2px;background:var(--ac);border-radius:2px;transition:left var(--tr),right var(--tr)}
.nav-link:hover::after,.nav-link.active::after{left:12px;right:12px}
.nav-link:hover{color:var(--wh)!important;background:rgba(255,255,255,.08)}
.btn-nl{background:var(--ac);color:var(--dk)!important;font-weight:700;border-radius:40px;padding:.48rem 1.3rem!important;box-shadow:0 4px 14px rgba(244,161,0,.32);transition:all var(--tr)}
.btn-nl::after{display:none}
.btn-nl:hover{background:var(--al);transform:translateY(-2px);box-shadow:0 8px 22px rgba(244,161,0,.42)}
.lang-sw{position:relative}
.lbtn{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:var(--wh);border-radius:8px;padding:.36rem .7rem;font-size:.83rem;font-weight:600;cursor:pointer;transition:all var(--tr);display:flex;align-items:center;gap:.35rem}
.lbtn:hover{background:rgba(255,255,255,.2)}
.ldrop{position:absolute;right:0;top:calc(100% + 8px);background:var(--d2);border:1px solid rgba(255,255,255,.12);border-radius:var(--r);min-width:130px;box-shadow:var(--sl);display:none;z-index:200;animation:fdw .2s ease}
.ldrop.show{display:block}
.lopt{display:flex;align-items:center;gap:.55rem;padding:.55rem 1rem;color:rgba(255,255,255,.75);font-size:.86rem;font-weight:500;text-decoration:none;transition:background var(--tr)}
.lopt:hover,.lopt.ac{background:rgba(255,255,255,.1);color:var(--wh)}
.navbar-toggler{border:none;padding:.4rem}
.navbar-toggler-icon{background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255,255,255,0.9)' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e")}

/* HERO */
.hero{min-height:100vh;position:relative;display:flex;align-items:center;overflow:hidden;background:linear-gradient(135deg,var(--pd) 0%,var(--p) 50%,#1a4fa8 100%)}
.hbg{position:absolute;inset:0;background:radial-gradient(circle at 20% 50%,rgba(244,161,0,.1) 0%,transparent 50%),radial-gradient(circle at 80% 20%,rgba(255,255,255,.04) 0%,transparent 40%)}
.hsh{position:absolute;right:-80px;top:-80px;width:650px;height:650px;border-radius:50%;border:90px solid rgba(255,255,255,.04);animation:rot 30s linear infinite}
.hsh2{position:absolute;right:60px;bottom:-120px;width:380px;height:380px;border-radius:50%;border:55px solid rgba(244,161,0,.06);animation:rot 20s linear infinite reverse}
.hc{position:relative;z-index:2}
.hbadge{display:inline-flex;align-items:center;gap:.45rem;background:rgba(244,161,0,.16);border:1px solid rgba(244,161,0,.32);color:var(--al);padding:.38rem .95rem;border-radius:40px;font-size:.78rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;margin-bottom:1.4rem}
.hero h1{font-family:var(--fd);font-size:clamp(2.4rem,5vw,4rem);font-weight:700;color:var(--wh);line-height:1.18;margin-bottom:1.4rem}
.hero h1 .highlight{color:var(--ac);position:relative}
.hero h1 .highlight::after{content:'';position:absolute;bottom:-3px;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--ac),transparent);border-radius:2px}
.hero p{font-size:1.08rem;color:rgba(255,255,255,.75);line-height:1.75;max-width:530px;margin-bottom:2rem}
.bph{background:var(--ac);color:var(--dk);font-weight:700;font-size:.98rem;padding:.88rem 2.1rem;border-radius:50px;border:none;box-shadow:0 8px 28px rgba(244,161,0,.38);transition:all var(--tr);text-decoration:none;display:inline-flex;align-items:center;gap:.45rem}
.bph:hover{background:var(--al);transform:translateY(-3px);box-shadow:0 14px 38px rgba(244,161,0,.48);color:var(--dk)}
.boh{border:2px solid rgba(255,255,255,.32);color:var(--wh);font-weight:600;font-size:.98rem;padding:.86rem 1.9rem;border-radius:50px;transition:all var(--tr);text-decoration:none;display:inline-flex;align-items:center;gap:.45rem;backdrop-filter:blur(6px)}
.boh:hover{border-color:var(--wh);background:rgba(255,255,255,.11);color:var(--wh);transform:translateY(-2px)}
.hcard{background:rgba(255,255,255,.09);backdrop-filter:blur(16px);border:1px solid rgba(255,255,255,.17);border-radius:var(--rl);padding:2rem;color:var(--wh);animation:flt 4s ease-in-out infinite}
.rbadge{background:var(--ac);color:var(--dk);font-weight:800;font-size:2rem;border-radius:10px;padding:.55rem 1.1rem;display:inline-block;margin-bottom:.9rem;font-family:var(--fd)}
.hcs{display:flex;justify-content:space-between;border-top:1px solid rgba(255,255,255,.14);padding-top:.9rem;margin-top:.9rem}
.hcs .vl{font-size:1.4rem;font-weight:700;color:var(--wh);font-family:var(--fd)}
.hcs .lb{font-size:.75rem;color:rgba(255,255,255,.55);text-transform:uppercase;letter-spacing:.05em}
.hmb{background:rgba(255,255,255,.13);border-radius:8px;padding:.45rem .8rem;font-size:.8rem;font-weight:500;display:flex;align-items:center;gap:.38rem;margin-bottom:.45rem}
.hmb i{color:var(--al)}
.sci{position:absolute;bottom:2.2rem;left:50%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:.35rem;z-index:2;animation:bnc 2s infinite;cursor:pointer}
.sci span{font-size:.72rem;color:rgba(255,255,255,.45);letter-spacing:.1em;text-transform:uppercase}
.scd{width:22px;height:38px;border:2px solid rgba(255,255,255,.28);border-radius:11px;display:flex;justify-content:center;padding-top:5px}
.scd::before{content:'';width:4px;height:7px;background:var(--ac);border-radius:2px;animation:sd 1.8s infinite}

/* STATS */
.ss{background:linear-gradient(90deg,var(--pd),var(--p));padding:2.6rem 0;position:relative;overflow:hidden}
.ss::before{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M0 40L40 0H20L0 20M40 40V20L20 40'/%3E%3C/g%3E%3C/svg%3E")}
.si{text-align:center;padding:.9rem;position:relative;z-index:1}
.si+.si::before{content:'';position:absolute;left:0;top:20%;bottom:20%;width:1px;background:rgba(255,255,255,.14)}
.sv{font-family:var(--fd);font-size:2.3rem;font-weight:900;color:var(--ac);line-height:1;margin-bottom:.28rem}
.sl{font-size:.82rem;color:rgba(255,255,255,.6);font-weight:500;text-transform:uppercase;letter-spacing:.05em}

/* SECTIONS */
section{padding:5.5rem 0}
.sbadge{display:inline-flex;align-items:center;background:rgba(11,61,145,.08);color:var(--p);font-size:.73rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;padding:.32rem .9rem;border-radius:40px;margin-bottom:.9rem;border:1px solid rgba(11,61,145,.12)}
.st{font-family:var(--fd);font-size:clamp(1.8rem,3.2vw,2.7rem);font-weight:700;color:var(--dk);line-height:1.25;margin-bottom:1.1rem}
.st span{color:var(--p)}
.sl2{font-size:1.05rem;color:var(--g5);line-height:1.75;max-width:560px}

/* ABOUT */
.ab-sec{background:var(--g1)}
.aiw{position:relative;border-radius:var(--rl);overflow:hidden;box-shadow:var(--sl)}
.aiw img{width:100%;height:440px;object-fit:cover}
.aib{position:absolute;bottom:1.8rem;left:1.8rem;background:var(--wh);border-radius:var(--r);padding:.9rem 1.2rem;box-shadow:var(--sh);display:flex;align-items:center;gap:.75rem}
.aii{width:42px;height:42px;background:linear-gradient(135deg,var(--p),var(--pl));border-radius:9px;display:flex;align-items:center;justify-content:center;color:var(--wh);font-size:1.1rem}
.ait strong{display:block;font-size:1rem;color:var(--dk)}
.ait span{font-size:.75rem;color:var(--g5)}
.af{display:flex;align-items:flex-start;gap:.9rem;padding:1rem;background:var(--wh);border-radius:var(--r);margin-bottom:.7rem;border:1px solid var(--g2);transition:all var(--tr)}
.af:hover{border-color:var(--p);box-shadow:var(--sh);transform:translateX(4px)}
.afi{width:44px;height:44px;min-width:44px;background:linear-gradient(135deg,rgba(11,61,145,.1),rgba(11,61,145,.04));border-radius:9px;display:flex;align-items:center;justify-content:center;color:var(--p);font-size:1.15rem}
.af h6{margin:0 0 .18rem;font-weight:600;color:var(--dk);font-size:.9rem}
.af p{margin:0;font-size:.81rem;color:var(--g5)}

/* STEPS */
.scard{text-align:center;padding:2.2rem 1.6rem;background:var(--wh);border-radius:var(--rl);border:1px solid var(--g2);box-shadow:var(--sh);position:relative;overflow:hidden;transition:all var(--tr)}
.scard::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,var(--p),var(--ac));transform:scaleX(0);transition:transform var(--tr)}
.scard:hover{transform:translateY(-6px);box-shadow:var(--sl)}
.scard:hover::before{transform:scaleX(1)}
.sn{font-family:var(--fd);font-size:4.5rem;font-weight:900;color:rgba(11,61,145,.05);position:absolute;top:-1rem;right:1rem;line-height:1;pointer-events:none}
.siw{width:76px;height:76px;margin:0 auto 1.4rem;border-radius:50%;background:linear-gradient(135deg,var(--p),var(--pl));display:flex;align-items:center;justify-content:center;color:var(--wh);font-size:1.9rem;box-shadow:0 8px 22px rgba(11,61,145,.28);position:relative;z-index:1}
.scard h4{font-family:var(--fd);font-weight:700;color:var(--dk);margin-bottom:.7rem}
.scard p{color:var(--g5);font-size:.92rem;line-height:1.7;margin:0}
.scon{position:absolute;right:-24px;top:50%;transform:translateY(-50%);z-index:10;color:var(--ac);font-size:1.4rem}

/* CALC */
.cs{background:linear-gradient(135deg,var(--pd) 0%,var(--p) 100%)}
.ccard{background:rgba(255,255,255,.06);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.14);border-radius:var(--rl);padding:2.2rem}
.ccard .form-label{color:rgba(255,255,255,.78);font-size:.86rem;font-weight:500}
.ccard .form-control,.ccard .form-select{background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.18);color:var(--wh);border-radius:9px;padding:.72rem 1rem}
.ccard .form-control:focus,.ccard .form-select:focus{background:rgba(255,255,255,.14);border-color:var(--ac);box-shadow:0 0 0 3px rgba(244,161,0,.18);color:var(--wh)}
.ccard .form-control::placeholder{color:rgba(255,255,255,.38)}
.ccard .form-select option{background:var(--pd);color:var(--wh)}
.cr2{-webkit-appearance:none;width:100%;height:5px;border-radius:3px;background:rgba(255,255,255,.18);outline:none}
.cr2::-webkit-slider-thumb{-webkit-appearance:none;width:20px;height:20px;border-radius:50%;background:var(--ac);cursor:pointer;box-shadow:0 2px 7px rgba(244,161,0,.38)}
.rcard{background:var(--wh);border-radius:var(--rl);padding:1.8rem}
.ri2{padding:1rem 0;border-bottom:1px solid var(--g2)}
.ri2:last-child{border-bottom:none}
.rl2{font-size:.83rem;color:var(--g5);font-weight:500}
.rv{font-family:var(--fd);font-size:1.35rem;font-weight:700;color:var(--dk)}
.rv.hi{color:var(--p)}
.rv.ac{color:var(--ac);font-size:1.7rem}

/* WHY */
.wy{background:var(--g1)}
.wcard{background:var(--wh);border-radius:var(--rl);padding:1.9rem;border:1px solid var(--g2);box-shadow:var(--sh);transition:all var(--tr);height:100%}
.wcard:hover{transform:translateY(-5px);border-color:var(--p);box-shadow:var(--sl)}
.wico{width:55px;height:55px;border-radius:var(--r);display:flex;align-items:center;justify-content:center;font-size:1.35rem;margin-bottom:1.1rem}
.wcard h5{font-family:var(--fd);font-weight:700;color:var(--dk);margin-bottom:.6rem}
.wcard p{color:var(--g5);font-size:.88rem;line-height:1.7;margin:0}
.ic1{background:rgba(11,61,145,.1);color:var(--p)}
.ic2{background:rgba(16,185,129,.1);color:#10B981}
.ic3{background:rgba(244,161,0,.12);color:var(--ac)}
.ic4{background:rgba(99,102,241,.1);color:#6366F1}
.ic5{background:rgba(236,72,153,.1);color:#EC4899}
.ic6{background:rgba(20,184,166,.1);color:#14B8A6}

/* TESTIMONIALS */
.tcard{background:var(--wh);border-radius:var(--rl);padding:1.9rem;border:1px solid var(--g2);box-shadow:var(--sh);height:100%}
.qico{font-size:2.8rem;color:var(--p);opacity:.14;font-family:Georgia,serif;line-height:1;margin-bottom:.4rem}
.stars i{color:var(--ac);font-size:.92rem}
.tt{color:var(--g7);font-size:.9rem;line-height:1.75;font-style:italic;margin:1rem 0 1.3rem}
.tau{display:flex;align-items:center;gap:.75rem}
.tav{width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--p),var(--pl));display:flex;align-items:center;justify-content:center;color:var(--wh);font-weight:700;font-size:.9rem}
.tan{font-weight:600;color:var(--dk);font-size:.88rem}
.tar{font-size:.76rem;color:var(--g5)}

/* CTA */
.ctas{background:linear-gradient(135deg,var(--ac) 0%,var(--al) 100%);padding:5rem 0;position:relative;overflow:hidden}
.ctas::before{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23000000' fill-opacity='0.04'%3E%3Ccircle cx='30' cy='30' r='15'/%3E%3C/g%3E%3C/svg%3E")}
.ctas h2{font-family:var(--fd);font-size:clamp(1.9rem,3.5vw,2.8rem);font-weight:700;color:var(--dk);margin-bottom:.9rem}
.ctas p{color:rgba(0,0,0,.62);font-size:1.05rem}
.bcta{background:var(--dk);color:var(--wh);font-weight:700;padding:.95rem 2.3rem;border-radius:50px;border:none;font-size:.98rem;transition:all var(--tr);text-decoration:none;display:inline-flex;align-items:center;gap:.45rem;box-shadow:0 8px 22px rgba(0,0,0,.18)}
.bcta:hover{background:var(--p);color:var(--wh);transform:translateY(-3px);box-shadow:0 14px 34px rgba(0,0,0,.24)}

/* FOOTER */
.ft{background:var(--dk);padding:4rem 0 1.8rem;color:rgba(255,255,255,.6)}
.fbr{font-family:var(--fd);font-size:1.55rem;font-weight:900;color:var(--wh);display:flex;align-items:center;gap:.45rem;margin-bottom:.9rem}
.fdesc{font-size:.88rem;line-height:1.75;max-width:270px}
.ft h6{color:var(--wh);font-weight:700;font-size:.83rem;text-transform:uppercase;letter-spacing:.08em;margin-bottom:1.1rem}
.flink{color:rgba(255,255,255,.52);text-decoration:none;font-size:.88rem;display:flex;align-items:center;gap:.38rem;padding:.28rem 0;transition:color var(--tr)}
.flink:hover{color:var(--ac)}
.flink i{font-size:.72rem;transition:transform var(--tr)}
.flink:hover i{transform:translateX(3px)}
.fci{display:flex;align-items:center;gap:.65rem;padding:.38rem 0;font-size:.86rem}
.fci i{color:var(--ac);width:17px;text-align:center}
.fdiv{border-color:rgba(255,255,255,.08);margin:2.2rem 0 1.4rem}
.fbot{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;font-size:.8rem}
.soc{display:flex;gap:.55rem}
.sl3{width:34px;height:34px;background:rgba(255,255,255,.08);border-radius:7px;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.55);font-size:.9rem;transition:all var(--tr);text-decoration:none}
.sl3:hover{background:var(--p);color:var(--wh);transform:translateY(-2px)}

/* BACK TO TOP */
#btt{position:fixed;bottom:1.8rem;right:1.8rem;width:44px;height:44px;background:var(--p);color:var(--wh);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.05rem;box-shadow:var(--sl);cursor:pointer;transition:all var(--tr);opacity:0;pointer-events:none;z-index:900;text-decoration:none}
#btt.vis{opacity:1;pointer-events:auto}
#btt:hover{background:var(--ac);transform:translateY(-3px)}

/* PULSE */
.pr{display:inline-block;position:relative}
.pr::before{content:'';position:absolute;inset:-8px;border-radius:50px;border:2px solid var(--ac);animation:pr 2s ease infinite}

/* KEYFRAMES */
@keyframes rot{to{transform:rotate(360deg)}}
@keyframes flt{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
@keyframes bnc{0%,100%{transform:translateX(-50%) translateY(0)}50%{transform:translateX(-50%) translateY(-7px)}}
@keyframes sd{0%{opacity:1;transform:translateY(0)}80%{opacity:0;transform:translateY(7px)}100%{opacity:0}}
@keyframes fdw{from{opacity:0;transform:translateY(-7px)}to{opacity:1;transform:translateY(0)}}
@keyframes pr{0%{transform:scale(1);opacity:.8}100%{transform:scale(1.15);opacity:0}}

@media(max-width:991px){.hero{min-height:auto;padding:8.5rem 0 4.5rem}.hcard{margin-top:2.5rem}.scon{display:none}.si+.si::before{display:none}.si{border-bottom:1px solid rgba(255,255,255,.09)}}
@media(max-width:768px){section{padding:3.8rem 0}.hero h1{font-size:2.1rem}.rv.ac{font-size:1.35rem}}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav id="mn" class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php?lang=<?=$lang?>">
      <div class="li"><i class="bi bi-bank2"></i></div>Fundraiso
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nc">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nc">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link active" href="index.php?lang=<?=$lang?>"><?=$v['nav_home']?></a></li>
        <li class="nav-item"><a class="nav-link" href="about.php?lang=<?=$lang?>"><?=$v['nav_about']?></a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php?lang=<?=$lang?>"><?=$v['nav_contact']?></a></li>
        <li class="nav-item ms-lg-2"><a class="nav-link btn-nl" href="apply.php?lang=<?=$lang?>"><i class="bi bi-pencil-square me-1"></i><?=$v['nav_loan']?></a></li>
        <li class="nav-item ms-lg-2">
          <div class="lang-sw">
            <button class="lbtn" onclick="toggleLD()"><?=$flags[$lang]['f']?> <?=$flags[$lang]['l']?> <i class="bi bi-chevron-down" style="font-size:.65rem"></i></button>
            <div class="ldrop" id="ld">
              <?php foreach($flags as $c=>$f):?><a href="?lang=<?=$c?>" class="lopt <?=$c===$lang?'ac':''?>"><?=$f['f']?> <?=$f['l']?></a><?php endforeach;?>
            </div>
          </div>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero" id="home">
  <div class="hbg"></div>
  <div class="hsh"></div>
  <div class="hsh2"></div>
  <div class="container hc py-5">
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-right" data-aos-duration="900">
        <div class="hbadge"><i class="bi bi-shield-check-fill"></i> Trusted · Secure · Transparent</div>
        <h1><?=$v['hero_title']?></h1>
        <p><?=$v['hero_sub']?></p>
        <div class="d-flex flex-wrap gap-3">
          <a href="apply.php?lang=<?=$lang?>" class="bph pr"><i class="bi bi-arrow-right-circle-fill"></i> <?=$v['hero_cta']?></a>
          <a href="#about" class="boh"><i class="bi bi-play-circle"></i> <?=$v['hero_cta2']?></a>
        </div>
      </div>
      <div class="col-lg-6" data-aos="fade-left" data-aos-duration="900" data-aos-delay="150">
        <div class="hcard">
          <div class="hmb"><i class="bi bi-check-circle-fill"></i> Fixed Annual Rate</div>
          <div class="rbadge">2% / year</div>
          <p style="color:rgba(255,255,255,.68);font-size:.87rem;margin-bottom:.9rem">No hidden fees. Simple and transparent financing.</p>
          <div class="hmb"><i class="bi bi-lightning-charge-fill"></i> 48h approval</div>
          <div class="hmb"><i class="bi bi-globe2"></i> International bank transfers</div>
          <div class="hcs">
            <div><div class="vl">€250M+</div><div class="lb">Granted</div></div>
            <div><div class="vl">15K+</div><div class="lb">Clients</div></div>
            <div><div class="vl">96%</div><div class="lb">Approval</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="sci" onclick="document.getElementById('stats').scrollIntoView({behavior:'smooth'})">
    <div class="scd"></div><span>Scroll</span>
  </div>
</section>

<!-- STATS -->
<div class="ss" id="stats">
  <div class="container">
    <div class="row">
      <?php $stats=[[$v['s1v'],$v['s1l'],'people-fill'],[$v['s2v'],$v['s2l'],'cash-stack'],[$v['s3v'],$v['s3l'],'percent'],[$v['s4v'],$v['s4l'],'graph-up-arrow']];
      foreach($stats as $i=>$s):?>
      <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="<?=$i*70?>">
        <div class="si">
          <div class="sv counter" data-raw="<?=preg_replace('/[^0-9]/','',$s[0])?>" data-suf="<?=preg_replace('/[0-9.,]/','',$s[0])?>"><?=$s[0]?></div>
          <div class="sl"><i class="bi bi-<?=$s[2]?> me-1"></i><?=$s[1]?></div>
        </div>
      </div>
      <?php endforeach;?>
    </div>
  </div>
</div>

<!-- ABOUT -->
<section class="ab-sec" id="about">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5" data-aos="fade-right">
        <div class="aiw">
          <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?w=800&q=80" alt="About Fundraiso">
          <div class="aib">
            <div class="aii"><i class="bi bi-award-fill"></i></div>
            <div class="ait"><strong>Since 2015</strong><span>Trusted Financial Partner</span></div>
          </div>
        </div>
      </div>
      <div class="col-lg-7" data-aos="fade-left">
        <div class="sbadge"><?=$v['about_badge']?></div>
        <h2 class="st"><?=$v['about_title']?> <span>Fundraiso</span></h2>
        <p class="sl2 mb-3"><?=$v['about_t1']?></p>
        <p style="font-size:.93rem;color:var(--g5);line-height:1.8;margin-bottom:1.8rem"><?=$v['about_t2']?></p>
        <?php $feats=[['bi-shield-check','100% Secure & Regulated','Licensed intermediary under strict European regulations.'],['bi-people','Dedicated to All Profiles','Solutions for individuals and businesses alike.'],['bi-graph-up','Transparent Fixed Rate','Our 2% annual rate with absolutely no hidden fees.']];
        foreach($feats as $i=>$f):?>
        <div class="af" data-aos="fade-up" data-aos-delay="<?=$i*80?>">
          <div class="afi"><i class="bi <?=$f[0]?>"></i></div>
          <div><h6><?=$f[1]?></h6><p><?=$f[2]?></p></div>
        </div>
        <?php endforeach;?>
        <a href="about.php?lang=<?=$lang?>" class="btn btn-primary mt-3 px-4 py-2 rounded-pill"><?=$v['about_cta']?> <i class="bi bi-arrow-right ms-1"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section id="how">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="sbadge"><?=$v['how_badge']?></div>
      <h2 class="st"><?=$v['how_title']?></h2>
    </div>
    <div class="row g-4 position-relative">
      <?php $steps=[['bi-pencil-square',$v['s1t'],$v['s1tx'],'01'],['bi-file-earmark-check',$v['s2t'],$v['s2tx'],'02'],['bi-bank',$v['s3t'],$v['s3tx'],'03']];
      foreach($steps as $i=>$s):?>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?=$i*110?>">
        <div class="scard">
          <div class="sn"><?=$s[3]?></div>
          <div class="siw"><i class="bi <?=$s[0]?>"></i></div>
          <h4><?=$s[1]?></h4>
          <p><?=$s[2]?></p>
          <?php if($i<2):?><div class="scon"><i class="bi bi-arrow-right-circle-fill"></i></div><?php endif;?>
        </div>
      </div>
      <?php endforeach;?>
    </div>
  </div>
</section>

<!-- CALCULATOR -->
<section class="cs" id="calculator">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="sbadge" style="background:rgba(244,161,0,.16);color:var(--al);border-color:rgba(244,161,0,.28)"><?=$v['calc_badge']?></div>
      <h2 class="st" style="color:var(--wh)"><?=$v['calc_title']?></h2>
    </div>
    <div class="row g-5 align-items-start" data-aos="fade-up" data-aos-delay="80">
      <div class="col-lg-7">
        <div class="ccard">
          <div class="mb-4">
            <label class="form-label fw-semibold"><?=$v['ca']?></label>
            <input type="number" class="form-control mb-2" id="cA" value="10000" min="500" max="1000000" oninput="calcL()">
            <input type="range" class="cr2" id="cAR" min="500" max="500000" step="500" value="10000" oninput="document.getElementById('cA').value=this.value;calcL()">
            <div class="d-flex justify-content-between mt-1" style="color:rgba(255,255,255,.4);font-size:.76rem"><span>€500</span><span>€500,000</span></div>
          </div>
          <div class="mb-4">
            <label class="form-label fw-semibold"><?=$v['cm']?></label>
            <select class="form-select" id="cM" onchange="calcL()">
              <?php foreach([6,12,18,24,36,48,60,72,84,96,120] as $m):?><option value="<?=$m?>" <?=$m==24?'selected':''?>><?=$m?> months (<?=round($m/12,1)?> yr<?=$m>12?'s':''?>)</option><?php endforeach;?>
            </select>
          </div>
          <div>
            <label class="form-label fw-semibold"><?=$v['cr']?></label>
            <div class="form-control d-flex align-items-center gap-2" style="cursor:default">
              <i class="bi bi-lock-fill" style="color:var(--ac)"></i>
              <strong style="color:var(--ac);font-size:1.1rem">2%</strong>
              <span style="color:rgba(255,255,255,.45);font-size:.8rem">Annual Fixed Rate</span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="rcard">
          <h5 style="font-family:var(--fd);font-weight:700;color:var(--dk);margin-bottom:1.4rem;padding-bottom:.9rem;border-bottom:2px solid var(--g2)">
            <i class="bi bi-calculator-fill me-2" style="color:var(--p)"></i><?=$v['res']?>
          </h5>
          <div class="ri2"><div class="rl2"><?=$v['rm']?></div><div class="rv ac" id="rM">€0.00</div></div>
          <div class="ri2"><div class="rl2"><?=$v['ri']?></div><div class="rv" id="rI">€0.00</div></div>
          <div class="ri2"><div class="rl2"><?=$v['rt']?></div><div class="rv hi" id="rT">€0.00</div></div>
          <a href="apply.php?lang=<?=$lang?>" class="btn btn-primary w-100 mt-3 py-3 rounded-pill fw-bold">
            <i class="bi bi-arrow-right-circle-fill me-2"></i><?=$v['calc_cta']?>
          </a>
        </div>
        <div class="text-center mt-3" style="color:rgba(255,255,255,.42);font-size:.78rem">
          <i class="bi bi-info-circle me-1"></i>Indicative calculation – Subject to final approval.
        </div>
      </div>
    </div>
  </div>
</section>

<!-- WHY -->
<section class="wy" id="why">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="sbadge"><?=$v['why_badge']?></div>
      <h2 class="st"><?=$v['why_title']?></h2>
    </div>
    <div class="row g-4">
      <?php $why=[['bi-lightning-charge-fill','ic1',$v['w1t'],$v['w1x']],['bi-shield-lock-fill','ic2',$v['w2t'],$v['w2x']],['bi-percent','ic3',$v['w3t'],$v['w3x']],['bi-headset','ic4',$v['w4t'],$v['w4x']],['bi-calendar-check','ic5',$v['w5t'],$v['w5x']],['bi-building','ic6',$v['w6t'],$v['w6x']]];
      foreach($why as $i=>$c):?>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?=$i*55?>">
        <div class="wcard">
          <div class="wico <?=$c[1]?>"><i class="bi <?=$c[0]?>"></i></div>
          <h5><?=$c[2]?></h5><p><?=$c[3]?></p>
        </div>
      </div>
      <?php endforeach;?>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section id="testimonials">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="sbadge"><?=$v['test_badge']?></div>
      <h2 class="st"><?=$v['test_title']?></h2>
    </div>
    <div class="row g-4">
      <?php $tests=[['Marc Dubois','Small Business Owner','MD','Fundraiso helped me finance my business expansion. The process was smooth, transparent and incredibly fast. Approved in under 2 days!'],['Sophie Martini','Freelance Designer','SM','The team guided me through every step with patience. The 2% rate is genuinely unbeatable. Funds transferred in record time.'],['Klaus Weber','CEO, TechVentures GmbH','KW','As a company we needed substantial financing quickly. Fundraiso delivered on every promise with complete transparency. Highly recommended.']];
      foreach($tests as $i=>$tm):?>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?=$i*90?>">
        <div class="tcard">
          <div class="qico">"</div>
          <div class="stars mb-2"><?=str_repeat('<i class="bi bi-star-fill"></i>',5)?></div>
          <p class="tt"><?=$tm[3]?></p>
          <div class="tau">
            <div class="tav"><?=$tm[2]?></div>
            <div><div class="tan"><?=$tm[0]?></div><div class="tar"><?=$tm[1]?></div></div>
          </div>
        </div>
      </div>
      <?php endforeach;?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="ctas">
  <div class="container text-center position-relative" style="z-index:2" data-aos="zoom-in">
    <h2><?=$v['cta_title']?></h2>
    <p class="mb-4"><?=$v['cta_text']?></p>
    <a href="apply.php?lang=<?=$lang?>" class="bcta"><i class="bi bi-arrow-right-circle-fill"></i> <?=$v['cta_btn']?></a>
  </div>
</section>

<!-- FOOTER -->
<footer class="ft">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="fbr"><i class="bi bi-bank2" style="color:var(--ac)"></i> Fundraiso</div>
        <p class="fdesc"><?=$v['fd']?></p>
        <div class="soc mt-3">
          <a href="#" class="sl3"><i class="bi bi-linkedin"></i></a>
          <a href="#" class="sl3"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="sl3"><i class="bi bi-facebook"></i></a>
          <a href="#" class="sl3"><i class="bi bi-instagram"></i></a>
        </div>
      </div>
      <div class="col-sm-4 col-lg-2 offset-lg-1">
        <h6><?=$v['fl']?></h6>
        <ul class="list-unstyled mb-0">
          <li><a href="index.php?lang=<?=$lang?>" class="flink"><i class="bi bi-chevron-right"></i><?=$v['nav_home']?></a></li>
          <li><a href="about.php?lang=<?=$lang?>" class="flink"><i class="bi bi-chevron-right"></i><?=$v['nav_about']?></a></li>
          <li><a href="contact.php?lang=<?=$lang?>" class="flink"><i class="bi bi-chevron-right"></i><?=$v['nav_contact']?></a></li>
          <li><a href="apply.php?lang=<?=$lang?>" class="flink"><i class="bi bi-chevron-right"></i><?=$v['nav_loan']?></a></li>
        </ul>
      </div>
      <div class="col-sm-4 col-lg-2">
        <h6>Legal</h6>
        <ul class="list-unstyled mb-0">
          <li><a href="#" class="flink"><i class="bi bi-chevron-right"></i>Privacy Policy</a></li>
          <li><a href="#" class="flink"><i class="bi bi-chevron-right"></i>Terms of Use</a></li>
          <li><a href="#" class="flink"><i class="bi bi-chevron-right"></i>Cookie Policy</a></li>
          <li><a href="#" class="flink"><i class="bi bi-chevron-right"></i>FAQ</a></li>
        </ul>
      </div>
      <div class="col-sm-4 col-lg-3">
        <h6><?=$v['fc']?></h6>
        <div class="fci"><i class="bi bi-envelope-fill"></i> contact@fundraiso.com</div>
        <div class="fci"><i class="bi bi-telephone-fill"></i> +1 800 FUNDRAISO</div>
        <div class="fci"><i class="bi bi-geo-alt-fill"></i> 1 Finance Avenue, Zurich</div>
        <div class="fci"><i class="bi bi-clock-fill"></i> Mon–Fri: 8:00 – 20:00</div>
      </div>
    </div>
    <hr class="fdiv">
    <div class="fbot">
      <span><?=$v['copy']?></span>
      <div class="d-flex gap-3">
        <?php foreach($flags as $c=>$f):?>
        <a href="?lang=<?=$c?>" style="color:rgba(255,255,255,<?=$c===$lang?'.88':'.38'?>);font-size:.8rem;text-decoration:none;transition:color .2s"><?=$f['f']?> <?=$f['l']?></a>
        <?php endforeach;?>
      </div>
    </div>
  </div>
</footer>

<a id="btt" href="#home"><i class="bi bi-arrow-up"></i></a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
AOS.init({duration:780,easing:'ease-out-quad',once:true,offset:55});

// Navbar scroll
const nav=document.getElementById('mn');
window.addEventListener('scroll',()=>{
  nav.classList.toggle('sc',window.scrollY>50);
  document.getElementById('btt').classList.toggle('vis',window.scrollY>400);
});

// Lang dropdown
function toggleLD(){document.getElementById('ld').classList.toggle('show')}
document.addEventListener('click',e=>{if(!e.target.closest('.lang-sw'))document.getElementById('ld').classList.remove('show')});

// Calculator
function fmt(v){return'€'+v.toLocaleString('en-EU',{minimumFractionDigits:2,maximumFractionDigits:2})}
function calcL(){
  const a=parseFloat(document.getElementById('cA').value)||0;
  const m=parseInt(document.getElementById('cM').value)||12;
  const i=a*(2/100)*(m/12);
  const tot=a+i;
  document.getElementById('rM').textContent=fmt(tot/m);
  document.getElementById('rI').textContent=fmt(i);
  document.getElementById('rT').textContent=fmt(tot);
  document.getElementById('cAR').value=Math.min(a,500000);
}
calcL();
document.getElementById('cAR').addEventListener('input',function(){document.getElementById('cA').value=this.value;calcL()});
document.getElementById('cA').addEventListener('input',function(){document.getElementById('cAR').value=Math.min(this.value,500000);calcL()});

// Counter animation
function animateC(){
  document.querySelectorAll('.counter').forEach(el=>{
    const raw=parseInt(el.getAttribute('data-raw'))||0;
    const suf=el.getAttribute('data-suf')||'';
    const hasPl=suf.includes('+');
    const sym=suf.replace('+','').replace('%','').trim();
    const isP=suf.includes('%');
    if(!raw)return;
    let cur=0,step=Math.ceil(raw/60);
    const t=setInterval(()=>{
      cur=Math.min(cur+step,raw);
      el.textContent=(isP?'':sym)+cur.toLocaleString()+(isP?'%':'')+(hasPl?'+':'');
      if(cur>=raw)clearInterval(t);
    },22);
  });
}
let cnt=false;
new IntersectionObserver(e=>{if(e[0].isIntersecting&&!cnt){cnt=true;animateC()}},{threshold:.3}).observe(document.getElementById('stats'));
</script>
</body>
</html>

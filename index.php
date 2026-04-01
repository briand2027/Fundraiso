<?php
// Language management
$lang = isset($_GET['lang']) ? $_GET['lang'] : 'en';
$allowed_langs = ['en', 'it', 'de', 'hr', 'es'];
if (!in_array($lang, $allowed_langs)) $lang = 'en';

// Translations
$translations = [
  'en' => [
    'nav_home'       => 'Home',
    'nav_about'      => 'About Us',
    'nav_contact'    => 'Contact',
    'nav_loan'       => 'Apply for a Loan',
    'hero_title'     => 'Fast & Trusted Loan Solutions',
    'hero_sub'       => 'We help businesses and individuals access the financing they need — quickly, transparently, and professionally.',
    'hero_cta'       => 'Apply Now',
    'hero_cta2'      => 'Learn More',
    'hero_note'      => 'No account required · 100% Online',
    'stats_clients'  => 'Clients Served',
    'stats_amount'   => 'Funded',
    'stats_rate'     => 'Approval Rate',
    'stats_speed'    => 'Avg. Response Time',
    'stats_hours'    => '24 hrs',
    'how_title'      => 'How It Works',
    'step1_title'    => 'Submit Your Request',
    'step1_text'     => 'Fill in our simple online form with your loan details and personal or business information. No account needed.',
    'step2_title'    => 'Get Evaluated',
    'step2_text'     => 'Our experts analyze your profile and connect you with the best financing options available.',
    'step3_title'    => 'Receive Your Funds',
    'step3_text'     => 'Once approved, funds are disbursed rapidly to your account. Fast, secure, and reliable.',
    'services_title' => 'Our Loan Categories',
    'srv1_title'     => 'Personal Loans',
    'srv1_text'      => 'Flexible personal financing for any life project — from travel to home renovation.',
    'srv2_title'     => 'Business Loans',
    'srv2_text'      => 'Capital solutions for SMEs and startups looking to grow and scale operations.',
    'srv3_title'     => 'Real Estate Loans',
    'srv3_text'      => 'Finance your property purchase or renovation with competitive mortgage rates.',
    'srv4_title'     => 'Emergency Loans',
    'srv4_text'      => 'Urgent funds when you need them most, with fast approval and minimal paperwork.',
    'testimonials_title' => 'What Our Clients Say',
    'cta_title'      => 'Ready to Get Started?',
    'cta_sub'        => 'Join thousands of satisfied clients. Apply for your loan in minutes — no account required.',
    'cta_btn'        => 'Start Your Application',
    'footer_rights'  => '© 2026 Fundraiso. All rights reserved.',
    'footer_privacy' => 'Privacy Policy',
    'footer_terms'   => 'Terms & Conditions',
    'footer_tagline' => 'Your trusted partner in financial solutions.',
    'lang_label'     => 'Language',
    'trust_badge'    => 'Trusted by 12,000+ clients across Europe',
    'rate_label'     => 'Fixed Interest Rate',
    'no_account'     => 'No account required',
  ],
  'it' => [
    'nav_home'       => 'Home',
    'nav_about'      => 'Chi Siamo',
    'nav_contact'    => 'Contatto',
    'nav_loan'       => 'Richiedere un Prestito',
    'hero_title'     => 'Soluzioni di Prestito Rapide e Affidabili',
    'hero_sub'       => 'Aiutiamo imprese e privati ad accedere ai finanziamenti necessari — rapidamente, in modo trasparente e professionale.',
    'hero_cta'       => 'Richiedi Ora',
    'hero_cta2'      => 'Scopri di Più',
    'hero_note'      => 'Nessun account richiesto · 100% Online',
    'stats_clients'  => 'Clienti Serviti',
    'stats_amount'   => 'Finanziati',
    'stats_rate'     => 'Tasso di Approvazione',
    'stats_speed'    => 'Tempo Medio di Risposta',
    'stats_hours'    => '24 ore',
    'how_title'      => 'Come Funziona',
    'step1_title'    => 'Invia la tua Richiesta',
    'step1_text'     => 'Compila il nostro semplice modulo online con i dettagli del prestito. Nessun account richiesto.',
    'step2_title'    => 'Valutazione',
    'step2_text'     => 'I nostri esperti analizzano il tuo profilo e ti collegano con le migliori opzioni.',
    'step3_title'    => 'Ricevi i Fondi',
    'step3_text'     => 'Una volta approvato, i fondi vengono erogati rapidamente sul tuo conto.',
    'services_title' => 'Le Nostre Categorie di Prestiti',
    'srv1_title'     => 'Prestiti Personali',
    'srv1_text'      => 'Finanziamento personale flessibile per qualsiasi progetto di vita.',
    'srv2_title'     => 'Prestiti Aziendali',
    'srv2_text'      => 'Soluzioni di capitale per PMI e startup che desiderano crescere.',
    'srv3_title'     => 'Prestiti Immobiliari',
    'srv3_text'      => 'Finanzia l\'acquisto o la ristrutturazione di immobili.',
    'srv4_title'     => 'Prestiti di Emergenza',
    'srv4_text'      => 'Fondi urgenti quando ne hai più bisogno, con approvazione rapida.',
    'testimonials_title' => 'Cosa Dicono i Nostri Clienti',
    'cta_title'      => 'Pronto per Iniziare?',
    'cta_sub'        => 'Unisciti a migliaia di clienti soddisfatti. Richiedi il tuo prestito in pochi minuti.',
    'cta_btn'        => 'Inizia la tua Richiesta',
    'footer_rights'  => '© 2026 Fundraiso. Tutti i diritti riservati.',
    'footer_privacy' => 'Privacy Policy',
    'footer_terms'   => 'Termini e Condizioni',
    'footer_tagline' => 'Il tuo partner di fiducia nelle soluzioni finanziarie.',
    'lang_label'     => 'Lingua',
    'trust_badge'    => 'Scelto da oltre 12.000 clienti in Europa',
    'rate_label'     => 'Tasso Fisso Annuo',
    'no_account'     => 'Nessun account richiesto',
  ],
  'de' => [
    'nav_home'       => 'Startseite',
    'nav_about'      => 'Über Uns',
    'nav_contact'    => 'Kontakt',
    'nav_loan'       => 'Kredit Beantragen',
    'hero_title'     => 'Schnelle & Vertrauenswürdige Kreditlösungen',
    'hero_sub'       => 'Wir helfen Unternehmen und Einzelpersonen, die benötigte Finanzierung zu erhalten — schnell, transparent und professionell.',
    'hero_cta'       => 'Jetzt Beantragen',
    'hero_cta2'      => 'Mehr Erfahren',
    'hero_note'      => 'Kein Konto erforderlich · 100% Online',
    'stats_clients'  => 'Betreute Kunden',
    'stats_amount'   => 'Finanziert',
    'stats_rate'     => 'Genehmigungsrate',
    'stats_speed'    => 'Ø Antwortzeit',
    'stats_hours'    => '24 Std.',
    'how_title'      => 'So Funktioniert Es',
    'step1_title'    => 'Antrag Einreichen',
    'step1_text'     => 'Füllen Sie unser einfaches Online-Formular mit Ihren Kreditdaten aus. Kein Konto erforderlich.',
    'step2_title'    => 'Bewertung',
    'step2_text'     => 'Unsere Experten analysieren Ihr Profil und verbinden Sie mit den besten Optionen.',
    'step3_title'    => 'Mittel Erhalten',
    'step3_text'     => 'Nach der Genehmigung werden die Mittel schnell auf Ihr Konto ausgezahlt.',
    'services_title' => 'Unsere Kreditkategorien',
    'srv1_title'     => 'Privatkredite',
    'srv1_text'      => 'Flexible Privatfinanzierung für jedes Lebensprojekt.',
    'srv2_title'     => 'Unternehmenskredite',
    'srv2_text'      => 'Kapitallösungen für KMU und Startups.',
    'srv3_title'     => 'Immobilienkredite',
    'srv3_text'      => 'Finanzieren Sie Ihren Immobilienkauf oder Renovierung.',
    'srv4_title'     => 'Notfallkredite',
    'srv4_text'      => 'Dringende Mittel wenn Sie sie am meisten brauchen.',
    'testimonials_title' => 'Was Unsere Kunden Sagen',
    'cta_title'      => 'Bereit Loszulegen?',
    'cta_sub'        => 'Schließen Sie sich Tausenden zufriedener Kunden an.',
    'cta_btn'        => 'Antrag Starten',
    'footer_rights'  => '© 2026 Fundraiso. Alle Rechte vorbehalten.',
    'footer_privacy' => 'Datenschutzrichtlinie',
    'footer_terms'   => 'Nutzungsbedingungen',
    'footer_tagline' => 'Ihr vertrauenswürdiger Partner für Finanzlösungen.',
    'lang_label'     => 'Sprache',
    'trust_badge'    => 'Von über 12.000 Kunden in Europa gewählt',
    'rate_label'     => 'Fester Jahreszins',
    'no_account'     => 'Kein Konto erforderlich',
  ],
  'hr' => [
    'nav_home'       => 'Početna',
    'nav_about'      => 'O Nama',
    'nav_contact'    => 'Kontakt',
    'nav_loan'       => 'Zatražite Kredit',
    'hero_title'     => 'Brza i Pouzdana Kreditna Rješenja',
    'hero_sub'       => 'Pomažemo tvrtkama i pojedincima pristupiti potrebnom financiranju — brzo, transparentno i profesionalno.',
    'hero_cta'       => 'Prijavite Se Odmah',
    'hero_cta2'      => 'Saznajte Više',
    'hero_note'      => 'Nije potreban račun · 100% Online',
    'stats_clients'  => 'Klijenti',
    'stats_amount'   => 'Financirano',
    'stats_rate'     => 'Stopa Odobrenja',
    'stats_speed'    => 'Prosj. Vrijeme Odgovora',
    'stats_hours'    => '24 sata',
    'how_title'      => 'Kako Funkcionira',
    'step1_title'    => 'Pošaljite Zahtjev',
    'step1_text'     => 'Ispunite naš jednostavan online obrazac s podacima o kreditu. Račun nije potreban.',
    'step2_title'    => 'Procjena',
    'step2_text'     => 'Naši stručnjaci analiziraju vaš profil i povezuju vas s najboljim opcijama.',
    'step3_title'    => 'Primite Sredstva',
    'step3_text'     => 'Nakon odobrenja, sredstva se brzo isplaćuju na vaš račun.',
    'services_title' => 'Naše Kategorije Kredita',
    'srv1_title'     => 'Osobni Krediti',
    'srv1_text'      => 'Fleksibilno osobno financiranje za svaki životni projekt.',
    'srv2_title'     => 'Poslovni Krediti',
    'srv2_text'      => 'Kapitalna rješenja za mala i srednja poduzeća.',
    'srv3_title'     => 'Krediti za Nekretnine',
    'srv3_text'      => 'Financirajte kupnju ili renovaciju nekretnine.',
    'srv4_title'     => 'Hitni Krediti',
    'srv4_text'      => 'Hitna sredstva kada su vam najpotrebnija.',
    'testimonials_title' => 'Što Kažu Naši Klijenti',
    'cta_title'      => 'Spremni za Početak?',
    'cta_sub'        => 'Pridružite se tisućama zadovoljnih klijenata.',
    'cta_btn'        => 'Pokrenite Zahtjev',
    'footer_rights'  => '© 2026 Fundraiso. Sva prava pridržana.',
    'footer_privacy' => 'Politika Privatnosti',
    'footer_terms'   => 'Uvjeti Korištenja',
    'footer_tagline' => 'Vaš pouzdani partner za financijska rješenja.',
    'lang_label'     => 'Jezik',
    'trust_badge'    => 'Odabrano od strane 12.000+ klijenata u Europi',
    'rate_label'     => 'Fiksna godišnja stopa',
    'no_account'     => 'Nije potreban korisnički račun',
  ],
  'es' => [
    'nav_home'       => 'Inicio',
    'nav_about'      => 'Sobre Nosotros',
    'nav_contact'    => 'Contacto',
    'nav_loan'       => 'Solicitar un Préstamo',
    'hero_title'     => 'Soluciones de Préstamo Rápidas y Confiables',
    'hero_sub'       => 'Ayudamos a empresas e individuos a acceder al financiamiento que necesitan — rápido, transparente y profesional.',
    'hero_cta'       => 'Solicitar Ahora',
    'hero_cta2'      => 'Saber Más',
    'hero_note'      => 'Sin cuenta requerida · 100% Online',
    'stats_clients'  => 'Clientes Atendidos',
    'stats_amount'   => 'Financiado',
    'stats_rate'     => 'Tasa de Aprobación',
    'stats_speed'    => 'Tiempo Medio de Respuesta',
    'stats_hours'    => '24 hrs',
    'how_title'      => 'Cómo Funciona',
    'step1_title'    => 'Envíe su Solicitud',
    'step1_text'     => 'Complete nuestro sencillo formulario en línea con los detalles de su préstamo. Sin cuenta requerida.',
    'step2_title'    => 'Evaluación',
    'step2_text'     => 'Nuestros expertos analizan su perfil y lo conectan con las mejores opciones.',
    'step3_title'    => 'Reciba sus Fondos',
    'step3_text'     => 'Una vez aprobado, los fondos se desembolsan rápidamente en su cuenta.',
    'services_title' => 'Nuestras Categorías de Préstamos',
    'srv1_title'     => 'Préstamos Personales',
    'srv1_text'      => 'Financiamiento personal flexible para cualquier proyecto de vida.',
    'srv2_title'     => 'Préstamos Empresariales',
    'srv2_text'      => 'Soluciones de capital para PYMES y startups.',
    'srv3_title'     => 'Préstamos Inmobiliarios',
    'srv3_text'      => 'Financie su compra o renovación de propiedad.',
    'srv4_title'     => 'Préstamos de Emergencia',
    'srv4_text'      => 'Fondos urgentes cuando más los necesita.',
    'testimonials_title' => 'Lo que Dicen Nuestros Clientes',
    'cta_title'      => '¿Listo para Empezar?',
    'cta_sub'        => 'Únase a miles de clientes satisfechos. Solicite su préstamo en minutos.',
    'cta_btn'        => 'Iniciar su Solicitud',
    'footer_rights'  => '© 2026 Fundraiso. Todos los derechos reservados.',
    'footer_privacy' => 'Política de Privacidad',
    'footer_terms'   => 'Términos y Condiciones',
    'footer_tagline' => 'Su socio de confianza en soluciones financieras.',
    'lang_label'     => 'Idioma',
    'trust_badge'    => 'Elegido por más de 12.000 clientes en Europa',
    'rate_label'     => 'Tasa Fija Anual',
    'no_account'     => 'Sin cuenta requerida',
  ],
];

$t = $translations[$lang];

$lang_flags = ['en'=>'🇬🇧','it'=>'🇮🇹','de'=>'🇩🇪','hr'=>'🇭🇷','es'=>'🇪🇸'];
$lang_names = ['en'=>'English','it'=>'Italiano','de'=>'Deutsch','hr'=>'Hrvatski','es'=>'Español'];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fundraiso – <?php echo $t['hero_title']; ?></title>
  <meta name="description" content="<?php echo $t['hero_sub']; ?>">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,400&display=swap" rel="stylesheet"/>

  <style>
    /* ============================================================
       VARIABLES & RESET
       ============================================================ */
    :root {
      --primary:      #0a3d62;
      --primary-dark: #061f35;
      --accent:       #f0a500;
      --accent-light: #ffd166;
      --light-bg:     #f5f8fc;
      --text-dark:    #12192e;
      --text-muted:   #5a6a82;
      --white:        #ffffff;
      --card-shadow:  0 8px 32px rgba(10,61,98,0.10);
      --card-shadow-h:0 20px 52px rgba(10,61,98,0.18);
      --radius:       18px;
      --transition:   0.38s cubic-bezier(.4,0,.2,1);
    }
    *, *::before, *::after { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'DM Sans', sans-serif;
      color: var(--text-dark);
      background: #fff;
      overflow-x: hidden;
    }
    h1, h2, h3, h4, h5, .brand-name { font-family: 'Sora', sans-serif; }

    /* ============================================================
       NAVBAR
       ============================================================ */
    .navbar {
      background: rgba(255,255,255,0.92);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      box-shadow: 0 2px 24px rgba(10,61,98,0.08);
      padding: 0.85rem 0;
      position: sticky;
      top: 0;
      z-index: 1000;
      transition: box-shadow var(--transition), background var(--transition);
    }
    .navbar.scrolled {
      background: rgba(255,255,255,0.98);
      box-shadow: 0 4px 32px rgba(10,61,98,0.14);
    }
    .navbar-brand {
      display: flex; align-items: center; gap: 10px; text-decoration: none;
    }
    /* Logo PNG Fundraiso */
    .navbar-brand img.site-logo {
      height: 38px;
      width: auto;
      object-fit: contain;
      transition: transform var(--transition);
    }
    .navbar-brand:hover img.site-logo { transform: scale(1.04); }

    /* Fallback si pas de logo PNG */
    .brand-logo-icon {
      width: 42px; height: 42px;
      background: linear-gradient(135deg, var(--primary) 60%, var(--accent));
      border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
    }
    .brand-logo-icon svg { width: 26px; height: 26px; fill: #fff; }
    .brand-name { font-size: 1.35rem; font-weight: 800; color: var(--primary); letter-spacing: -0.5px; }
    .brand-name span { color: var(--accent); }

    .navbar-nav .nav-link {
      font-weight: 500;
      color: var(--text-dark);
      padding: 0.45rem 1rem !important;
      border-radius: 8px;
      font-size: 0.97rem;
      transition: background var(--transition), color var(--transition);
      position: relative;
    }
    .navbar-nav .nav-link::after {
      content: '';
      display: block; height: 2px;
      background: var(--accent); border-radius: 2px;
      width: 0; transition: width var(--transition); margin-top: 2px;
    }
    .navbar-nav .nav-link:hover::after,
    .navbar-nav .nav-link.active::after { width: 100%; }
    .navbar-nav .nav-link:hover { color: var(--primary); }

    .btn-loan-nav {
      background: linear-gradient(90deg, var(--accent), var(--accent-light));
      color: var(--primary-dark) !important;
      font-weight: 700;
      padding: 0.5rem 1.3rem !important;
      border-radius: 50px !important;
      border: none;
      box-shadow: 0 4px 16px rgba(240,165,0,0.25);
      transition: transform var(--transition), box-shadow var(--transition);
    }
    .btn-loan-nav:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(240,165,0,0.38);
    }
    .btn-loan-nav::after { display: none !important; }

    .lang-dropdown .dropdown-toggle {
      font-weight: 500; color: var(--text-muted); font-size: 0.92rem;
      background: transparent; border: 1.5px solid #dde3ef; border-radius: 50px;
      padding: 0.35rem 1rem; display: flex; align-items: center; gap: 6px;
    }
    .lang-dropdown .dropdown-menu {
      border-radius: 14px; box-shadow: 0 8px 32px rgba(10,61,98,0.13);
      border: none; overflow: hidden; min-width: 150px;
    }
    .lang-dropdown .dropdown-item {
      font-size: 0.9rem; padding: 0.55rem 1.2rem;
      display: flex; align-items: center; gap: 8px;
    }
    .lang-dropdown .dropdown-item:hover { background: var(--light-bg); }
    .lang-dropdown .dropdown-item.active { background: var(--primary); color: #fff; }

    /* ============================================================
       HERO — IMAGE DE FOND + OVERLAY FLOU
       ============================================================ */
    .hero {
      min-height: 92vh;
      position: relative;
      display: flex;
      align-items: center;
      overflow: hidden;
    }
    /* Image de fond réelle (Unsplash) avec overlay */
    .hero-bg-img {
      position: absolute;
      inset: 0;
      background-image: url('https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?w=1800&q=80');
      background-size: cover;
      background-position: center 30%;
      transform: scale(1.04);
      transition: transform 8s ease;
      will-change: transform;
    }
    .hero-bg-img.loaded { transform: scale(1); }

    /* Overlay dégradé semi-opaque — garde la lisibilité */
    .hero-overlay {
      position: absolute; inset: 0;
      background:
        linear-gradient(135deg,
          rgba(6,31,53,0.91) 0%,
          rgba(10,61,98,0.82) 55%,
          rgba(21,101,160,0.68) 100%);
    }
    /* Reflet doré subtil en haut à droite */
    .hero-glow {
      position: absolute; inset: 0;
      background: radial-gradient(ellipse 55% 55% at 80% 20%, rgba(240,165,0,0.14) 0%, transparent 65%);
      pointer-events: none;
    }
    /* Grille légère */
    .hero-grid-bg {
      position: absolute; inset: 0;
      background-image:
        linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
      background-size: 52px 52px;
      pointer-events: none;
    }

    .hero-content { position: relative; z-index: 2; }

    .hero-badge {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(255,255,255,0.10);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.18);
      border-radius: 50px;
      padding: 0.42rem 1.1rem;
      font-size: 0.84rem;
      color: var(--accent-light);
      margin-bottom: 1.4rem;
      animation: fadeSlideDown 0.7s ease both;
    }
    .hero-badge i { font-size: 0.78rem; }

    .hero h1 {
      font-size: clamp(2.2rem, 5vw, 3.6rem);
      font-weight: 800;
      color: #fff;
      line-height: 1.15;
      letter-spacing: -1px;
      margin-bottom: 1.2rem;
      animation: fadeSlideDown 0.7s 0.15s ease both;
    }
    .hero h1 .accent-word { color: var(--accent-light); }

    .hero p.lead {
      font-size: 1.12rem;
      color: rgba(255,255,255,0.78);
      max-width: 520px;
      line-height: 1.8;
      margin-bottom: 2rem;
      animation: fadeSlideDown 0.7s 0.28s ease both;
    }
    .hero-note {
      display: inline-flex; align-items: center; gap: 6px;
      color: rgba(255,255,255,0.5); font-size: 0.82rem;
      margin-top: 1rem;
      animation: fadeSlideDown 0.7s 0.55s ease both;
    }
    .hero-note i { color: var(--accent); }
    .hero-buttons { animation: fadeSlideDown 0.7s 0.42s ease both; }

    .btn-hero-primary {
      background: linear-gradient(90deg, var(--accent), var(--accent-light));
      color: var(--primary-dark);
      font-weight: 700; font-size: 1.05rem;
      padding: 0.85rem 2.2rem; border-radius: 50px; border: none;
      box-shadow: 0 6px 28px rgba(240,165,0,0.42);
      transition: transform var(--transition), box-shadow var(--transition);
    }
    .btn-hero-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 38px rgba(240,165,0,0.58);
      color: var(--primary-dark);
    }
    .btn-hero-secondary {
      background: rgba(255,255,255,0.10);
      backdrop-filter: blur(8px);
      color: #fff; font-weight: 600; font-size: 1.05rem;
      padding: 0.85rem 2rem; border-radius: 50px;
      border: 1.5px solid rgba(255,255,255,0.28);
      transition: background var(--transition), border-color var(--transition);
    }
    .btn-hero-secondary:hover {
      background: rgba(255,255,255,0.18); color: #fff;
      border-color: rgba(255,255,255,0.5);
    }

    /* Carte flottante droite */
    .hero-visual {
      position: relative; z-index: 2;
      animation: fadeSlideLeft 0.8s 0.3s ease both;
    }
    .hero-card {
      background: rgba(255,255,255,0.10);
      backdrop-filter: blur(22px);
      -webkit-backdrop-filter: blur(22px);
      border: 1px solid rgba(255,255,255,0.18);
      border-radius: 24px;
      padding: 2rem;
      color: #fff;
      box-shadow: 0 24px 64px rgba(0,0,0,0.32);
    }
    .hero-card-stat {
      display: flex; align-items: center; gap: 14px;
      padding: 0.85rem;
      background: rgba(255,255,255,0.07);
      border-radius: 14px; margin-bottom: 0.75rem;
      transition: background var(--transition);
      border: 1px solid rgba(255,255,255,0.07);
    }
    .hero-card-stat:hover { background: rgba(255,255,255,0.14); }
    .hero-stat-icon {
      width: 44px; height: 44px; border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.3rem; flex-shrink: 0;
    }
    .icon-gold  { background: rgba(240,165,0,0.22);  color: var(--accent-light); }
    .icon-green { background: rgba(39,174,96,0.22);   color: #6fcf97; }
    .icon-blue  { background: rgba(86,204,242,0.22);  color: #56ccf2; }
    .hero-stat-label { font-size: 0.78rem; opacity: 0.65; margin-bottom: 2px; }
    .hero-stat-value { font-size: 1.15rem; font-weight: 700; font-family: 'Sora', sans-serif; }

    /* Badge "2%" flottant */
    .rate-pill {
      background: linear-gradient(135deg, var(--accent), var(--accent-light));
      color: var(--primary-dark);
      border-radius: 12px; padding: 0.6rem 1rem;
      margin-bottom: 0.85rem;
      display: flex; align-items: center; justify-content: space-between;
    }
    .rate-pill .rp-label { font-size: 0.76rem; opacity: 0.75; }
    .rate-pill .rp-value { font-size: 1.55rem; font-weight: 800; font-family: 'Sora', sans-serif; line-height: 1; }

    .floating-badge {
      position: absolute;
      background: linear-gradient(135deg, var(--accent), var(--accent-light));
      color: var(--primary-dark);
      border-radius: 50px; padding: 0.4rem 1rem;
      font-size: 0.8rem; font-weight: 700;
      box-shadow: 0 4px 18px rgba(240,165,0,0.4);
      animation: floatAnim 3s ease-in-out infinite;
      white-space: nowrap;
    }
    .floating-badge.top-right { top: -18px; right: 18px; }
    .floating-badge.bot-left  { bottom: -18px; left: 18px; animation-delay: 1.5s; }

    /* ============================================================
       STATS BAR — Fond photo floutée
       ============================================================ */
    .stats-bar {
      position: relative;
      padding: 3rem 0;
      overflow: hidden;
    }
    .stats-bar-bg {
      position: absolute; inset: 0;
      background-image: url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1400&q=75');
      background-size: cover;
      background-position: center;
      filter: blur(3px) brightness(0.25);
      transform: scale(1.05);
    }
    .stats-bar-overlay {
      position: absolute; inset: 0;
      background: linear-gradient(90deg, rgba(10,61,98,0.75) 0%, rgba(6,31,53,0.85) 100%);
    }
    .stat-item {
      position: relative; z-index: 1;
      text-align: center; color: #fff; padding: 1rem;
    }
    .stat-number {
      font-family: 'Sora', sans-serif;
      font-size: 2.5rem; font-weight: 800;
      color: var(--accent-light); line-height: 1;
    }
    .stat-label {
      font-size: 0.85rem; color: rgba(255,255,255,0.68);
      margin-top: 0.45rem; text-transform: uppercase; letter-spacing: 0.6px;
    }
    .stats-bar .col:not(:last-child) {
      border-right: 1px solid rgba(255,255,255,0.10);
    }

    /* ============================================================
       HOW IT WORKS — Fond doux avec motif
       ============================================================ */
    .how-section {
      padding: 6rem 0;
      background: var(--light-bg);
      position: relative;
    }
    .how-section::before {
      content: '';
      position: absolute; inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%230a3d62' fill-opacity='0.028'%3E%3Ccircle cx='30' cy='30' r='12'/%3E%3C/g%3E%3C/svg%3E");
      pointer-events: none;
    }
    .section-label {
      font-size: 0.82rem; font-weight: 700; letter-spacing: 2px;
      text-transform: uppercase; color: var(--accent); margin-bottom: 0.75rem;
    }
    .section-title {
      font-size: clamp(1.8rem, 3.5vw, 2.6rem);
      font-weight: 800; color: var(--text-dark); letter-spacing: -0.5px;
    }
    .step-card {
      background: #fff; border-radius: var(--radius);
      padding: 2.2rem; box-shadow: var(--card-shadow);
      height: 100%; position: relative; overflow: hidden;
      transition: transform var(--transition), box-shadow var(--transition);
      border: 1.5px solid transparent;
    }
    .step-card::before {
      content: '';
      position: absolute; top: 0; left: 0; right: 0; height: 4px;
      background: linear-gradient(90deg, var(--primary), var(--accent));
      transform: scaleX(0.3); transform-origin: left;
      transition: transform var(--transition);
    }
    .step-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--card-shadow-h);
      border-color: rgba(240,165,0,0.18);
    }
    .step-card:hover::before { transform: scaleX(1); }
    .step-number {
      font-family: 'Sora', sans-serif; font-size: 3.5rem; font-weight: 800;
      color: rgba(10,61,98,0.07); position: absolute; top: 1rem; right: 1.5rem; line-height: 1;
    }
    .step-icon {
      width: 58px; height: 58px; border-radius: 14px;
      background: linear-gradient(135deg, var(--primary), #1565a0);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.55rem; color: #fff; margin-bottom: 1.2rem;
      box-shadow: 0 6px 18px rgba(10,61,98,0.22);
      transition: transform var(--transition);
    }
    .step-card:hover .step-icon { transform: scale(1.1) rotate(-4deg); }
    .step-card h4 { font-size: 1.15rem; font-weight: 700; color: var(--text-dark); margin-bottom: 0.75rem; }
    .step-card p  { color: var(--text-muted); font-size: 0.95rem; line-height: 1.7; }
    .step-connector {
      display: flex; align-items: center; justify-content: center; padding-top: 2.5rem;
    }
    .step-connector .arrow {
      width: 40px; height: 2px;
      background: linear-gradient(90deg, var(--primary), var(--accent)); position: relative;
    }
    .step-connector .arrow::after {
      content: ''; position: absolute; right: -1px; top: -4px;
      width: 0; height: 0;
      border-left: 8px solid var(--accent);
      border-top: 5px solid transparent;
      border-bottom: 5px solid transparent;
    }

    /* ============================================================
       SERVICES — Fond blanc avec image floutée en déco
       ============================================================ */
    .services-section {
      padding: 6rem 0;
      background: #fff;
      position: relative;
      overflow: hidden;
    }
    /* Demi-cercle déco fond droit */
    .services-section::after {
      content: '';
      position: absolute; right: -120px; top: 50%;
      transform: translateY(-50%);
      width: 380px; height: 380px; border-radius: 50%;
      background: radial-gradient(circle, rgba(240,165,0,0.07) 0%, transparent 70%);
      pointer-events: none;
    }

    .service-card {
      background: var(--light-bg); border-radius: var(--radius);
      padding: 2rem; height: 100%;
      border: 1.5px solid transparent;
      transition: border-color var(--transition), background var(--transition), transform var(--transition), box-shadow var(--transition);
      position: relative; overflow: hidden; cursor: pointer;
    }
    .service-card::before {
      content: '';
      position: absolute; inset: 0;
      background: linear-gradient(135deg, rgba(10,61,98,0.03) 0%, transparent 60%);
      opacity: 0; transition: opacity var(--transition);
    }
    .service-card:hover {
      border-color: var(--accent); background: #fff;
      transform: translateY(-5px);
      box-shadow: 0 16px 44px rgba(10,61,98,0.13);
    }
    .service-card:hover::before { opacity: 1; }
    .service-icon {
      width: 64px; height: 64px; border-radius: 16px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.7rem; margin-bottom: 1.2rem;
      transition: transform var(--transition);
    }
    .service-card:hover .service-icon { transform: scale(1.08); }
    .srv-personal   { background: linear-gradient(135deg,#e8f0fe,#c2d5fb); color: #2563eb; }
    .srv-business   { background: linear-gradient(135deg,#fef9e7,#fde68a); color: #b45309; }
    .srv-realestate { background: linear-gradient(135deg,#ecfdf5,#a7f3d0); color: #065f46; }
    .srv-emergency  { background: linear-gradient(135deg,#fef2f2,#fecaca); color: #b91c1c; }
    .service-card h4 { font-size: 1.1rem; font-weight: 700; margin-bottom: 0.6rem; }
    .service-card p  { color: var(--text-muted); font-size: 0.93rem; line-height: 1.65; margin-bottom: 1rem; }
    .service-link {
      font-size: 0.88rem; font-weight: 600; color: var(--primary);
      text-decoration: none; display: inline-flex; align-items: center; gap: 5px;
      transition: gap var(--transition), color var(--transition);
    }
    .service-link:hover { gap: 10px; color: var(--accent); }
    .corner-deco {
      position: absolute; bottom: -16px; right: -16px;
      width: 72px; height: 72px; border-radius: 50%;
      background: rgba(240,165,0,0.07);
      transition: transform var(--transition);
    }
    .service-card:hover .corner-deco { transform: scale(2.2); }

    /* ============================================================
       TESTIMONIALS — Image de fond avec flou et overlay
       ============================================================ */
    .testimonials-section {
      padding: 6rem 0;
      position: relative;
      overflow: hidden;
    }
    .testimonials-bg {
      position: absolute; inset: 0;
      background-image: url('https://images.unsplash.com/photo-1521791136064-7986c2920216?w=1600&q=75');
      background-size: cover;
      background-position: center 40%;
      filter: blur(4px) brightness(0.22);
      transform: scale(1.06);
    }
    .testimonials-overlay {
      position: absolute; inset: 0;
      background: linear-gradient(135deg, rgba(6,31,53,0.88) 0%, rgba(10,61,98,0.82) 60%, rgba(21,101,160,0.78) 100%);
    }
    .testimonials-glow {
      position: absolute; inset: 0;
      background: radial-gradient(ellipse 70% 60% at 80% 20%, rgba(240,165,0,0.10) 0%, transparent 65%);
      pointer-events: none;
    }
    .testimonials-section .section-title { color: #fff; }
    .testimonials-section .section-label { color: var(--accent-light); }

    .testimonial-card {
      background: rgba(255,255,255,0.07);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border: 1px solid rgba(255,255,255,0.13);
      border-radius: var(--radius); padding: 2rem; height: 100%;
      transition: transform var(--transition), background var(--transition), border-color var(--transition);
    }
    .testimonial-card:hover {
      transform: translateY(-5px);
      background: rgba(255,255,255,0.12);
      border-color: rgba(240,165,0,0.3);
    }
    .testimonial-stars { color: var(--accent-light); font-size: 1.05rem; margin-bottom: 1rem; letter-spacing: 2px; }
    .testimonial-text {
      color: rgba(255,255,255,0.85); font-size: 0.97rem;
      line-height: 1.78; font-style: italic; margin-bottom: 1.5rem;
    }
    .testimonial-author { display: flex; align-items: center; gap: 12px; }
    .author-avatar {
      width: 46px; height: 46px; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-weight: 700; font-size: 1rem; color: var(--primary-dark); flex-shrink: 0;
    }
    .author-name { font-weight: 600; color: #fff; font-size: 0.95rem; }
    .author-role { font-size: 0.82rem; color: rgba(255,255,255,0.52); }

    /* ============================================================
       CTA — Image fond floutée
       ============================================================ */
    .cta-section { padding: 6rem 0; background: var(--light-bg); }
    .cta-box {
      position: relative; border-radius: 28px;
      padding: 4.5rem 3rem; text-align: center; overflow: hidden;
    }
    .cta-box-bg {
      position: absolute; inset: 0; border-radius: 28px;
      background-image: url('https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=1200&q=75');
      background-size: cover; background-position: center 25%;
      filter: blur(3px) brightness(0.18);
      transform: scale(1.04);
    }
    .cta-box-overlay {
      position: absolute; inset: 0; border-radius: 28px;
      background: linear-gradient(135deg, rgba(6,31,53,0.92) 0%, rgba(10,61,98,0.88) 55%, rgba(21,101,160,0.82) 100%);
    }
    .cta-box-deco1 {
      position: absolute; top: -60px; right: -60px;
      width: 220px; height: 220px; border-radius: 50%;
      background: rgba(240,165,0,0.12);
    }
    .cta-box-deco2 {
      position: absolute; bottom: -80px; left: -40px;
      width: 180px; height: 180px; border-radius: 50%;
      background: rgba(255,255,255,0.05);
    }
    .cta-box-content { position: relative; z-index: 1; }
    .cta-box h2 {
      font-size: clamp(1.8rem, 3.5vw, 2.6rem); font-weight: 800;
      color: #fff; margin-bottom: 1rem;
    }
    .cta-box p { color: rgba(255,255,255,0.75); font-size: 1.1rem; margin-bottom: 2rem; }
    .btn-cta {
      background: linear-gradient(90deg, var(--accent), var(--accent-light));
      color: var(--primary-dark); font-weight: 700; font-size: 1.1rem;
      padding: 0.95rem 2.8rem; border-radius: 50px; border: none;
      box-shadow: 0 8px 30px rgba(240,165,0,0.48);
      transition: transform var(--transition), box-shadow var(--transition);
      display: inline-block; text-decoration: none;
    }
    .btn-cta:hover {
      transform: translateY(-3px);
      box-shadow: 0 14px 42px rgba(240,165,0,0.62);
      color: var(--primary-dark);
    }
    .cta-trust {
      margin-top: 1.4rem; display: flex; align-items: center; justify-content: center; gap: 8px;
      color: rgba(255,255,255,0.45); font-size: 0.82rem;
    }
    .cta-trust i { color: var(--accent-light); }

    /* ============================================================
       FOOTER
       ============================================================ */
    footer {
      background: var(--primary-dark);
      color: rgba(255,255,255,0.65);
      padding: 3.5rem 0 2rem;
      position: relative; overflow: hidden;
    }
    footer::before {
      content: '';
      position: absolute; top: 0; left: 0; right: 0; height: 3px;
      background: linear-gradient(90deg, var(--primary), var(--accent), var(--primary));
    }
    .footer-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 0.75rem; }
    /* Logo footer */
    .footer-brand img.site-logo {
      height: 30px; width: auto; object-fit: contain;
      filter: brightness(0) invert(1) sepia(1) saturate(4) hue-rotate(5deg);
      opacity: 0.9;
    }
    .footer-tagline { font-size: 0.9rem; color: rgba(255,255,255,0.48); margin-bottom: 1.5rem; }
    footer h6 { color: #fff; font-weight: 700; font-size: 0.88rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1rem; }
    footer ul { list-style: none; padding: 0; margin: 0; }
    footer ul li a {
      color: rgba(255,255,255,0.52); text-decoration: none; font-size: 0.9rem;
      display: block; padding: 0.25rem 0;
      transition: color var(--transition), padding-left var(--transition);
    }
    footer ul li a:hover { color: var(--accent-light); padding-left: 5px; }
    .footer-divider { border-color: rgba(255,255,255,0.08); margin: 2rem 0 1.5rem; }
    .footer-bottom { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
    .footer-bottom span { font-size: 0.85rem; }
    .footer-links a {
      color: rgba(255,255,255,0.42); font-size: 0.82rem; text-decoration: none;
      margin-left: 1.2rem; transition: color var(--transition);
    }
    .footer-links a:hover { color: var(--accent-light); }
    .social-links { display: flex; gap: 10px; margin-top: 1rem; }
    .social-link {
      width: 36px; height: 36px; border-radius: 10px;
      background: rgba(255,255,255,0.07);
      display: flex; align-items: center; justify-content: center;
      color: rgba(255,255,255,0.52); font-size: 1rem; text-decoration: none;
      transition: background var(--transition), color var(--transition), transform var(--transition);
    }
    .social-link:hover { background: var(--accent); color: var(--primary-dark); transform: translateY(-2px); }

    /* ============================================================
       ANIMATIONS
       ============================================================ */
    @keyframes fadeSlideDown {
      from { opacity: 0; transform: translateY(-24px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeSlideLeft {
      from { opacity: 0; transform: translateX(40px); }
      to   { opacity: 1; transform: translateX(0); }
    }
    @keyframes floatAnim {
      0%, 100% { transform: translateY(0); }
      50%       { transform: translateY(-10px); }
    }
    @keyframes pulseRing {
      0%   { box-shadow: 0 0 0 0 rgba(240,165,0,0.35); }
      70%  { box-shadow: 0 0 0 12px rgba(240,165,0,0); }
      100% { box-shadow: 0 0 0 0 rgba(240,165,0,0); }
    }
    @keyframes shimmer {
      0%   { background-position: -200% center; }
      100% { background-position: 200% center; }
    }

    /* Reveal on scroll */
    .reveal {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.65s ease, transform 0.65s ease;
    }
    .reveal.visible { opacity: 1; transform: translateY(0); }

    /* Bouton CTA pulse discret */
    .btn-hero-primary { animation: pulseRing 2.8s ease-out infinite; }
    .btn-hero-primary:hover { animation: none; }

    /* Scroll-to-top */
    .scroll-top-btn {
      position: fixed; bottom: 2rem; right: 2rem;
      width: 46px; height: 46px;
      background: var(--primary); color: #fff;
      border: none; border-radius: 50%; font-size: 1.15rem;
      box-shadow: 0 4px 18px rgba(10,61,98,0.35); cursor: pointer;
      display: none; align-items: center; justify-content: center;
      transition: background var(--transition), transform var(--transition);
      z-index: 999;
    }
    .scroll-top-btn.show { display: flex; }
    .scroll-top-btn:hover { background: var(--accent); color: var(--primary-dark); transform: translateY(-3px); }

    /* ============================================================
       RESPONSIVE
       ============================================================ */
    @media (max-width: 991.98px) {
      .hero { min-height: auto; padding: 5rem 0 4rem; }
      .hero-visual { margin-top: 3rem; }
      .stats-bar .col:not(:last-child) { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.10); }
    }
    @media (max-width: 767.98px) {
      .step-connector { display: none; }
      .cta-box { padding: 2.5rem 1.5rem; }
      .footer-bottom { flex-direction: column; align-items: flex-start; }
    }
  </style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg" id="mainNav">
  <div class="container">
    <a class="navbar-brand" href="index.php?lang=<?php echo $lang; ?>">
      <!-- Logo PNG officiel (à placer dans le même dossier) -->
      <img src="Fundraiso_logo.png" alt="Fundraiso" class="site-logo"
           onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
      <!-- Fallback si logo absent -->
      <div class="brand-logo-icon" style="display:none">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
        </svg>
      </div>
      <span class="brand-name" style="display:none">Fund<span>raiso</span></span>
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item">
          <a class="nav-link active" href="index.php?lang=<?php echo $lang; ?>"><?php echo $t['nav_home']; ?></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="about.php?lang=<?php echo $lang; ?>"><?php echo $t['nav_about']; ?></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="contact.php?lang=<?php echo $lang; ?>"><?php echo $t['nav_contact']; ?></a>
        </li>
      </ul>

      <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
        <!-- Language Switcher -->
        <div class="dropdown lang-dropdown">
          <button class="btn dropdown-toggle" data-bs-toggle="dropdown">
            <?php echo $lang_flags[$lang]; ?> <?php echo strtoupper($lang); ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <?php foreach ($allowed_langs as $l): ?>
            <li>
              <a class="dropdown-item <?php echo $l === $lang ? 'active' : ''; ?>"
                 href="?lang=<?php echo $l; ?>">
                <?php echo $lang_flags[$l]; ?> <?php echo $lang_names[$l]; ?>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <!-- CTA -->
        <a href="loan-request.php?lang=<?php echo $lang; ?>" class="nav-link btn-loan-nav">
          <i class="bi bi-file-earmark-text me-1"></i>
          <?php echo $t['nav_loan']; ?>
        </a>
      </div>
    </div>
  </div>
</nav>

<!-- ===== HERO ===== -->
<section class="hero">
  <!-- Image de fond avec zoom léger au chargement -->
  <div class="hero-bg-img" id="heroBg"></div>
  <div class="hero-overlay"></div>
  <div class="hero-glow"></div>
  <div class="hero-grid-bg"></div>

  <div class="container py-5">
    <div class="row align-items-center gy-4">

      <!-- Texte -->
      <div class="col-lg-6 hero-content">
        <div class="hero-badge">
          <i class="bi bi-shield-check-fill"></i>
          <?php echo $t['trust_badge']; ?>
        </div>
        <h1>
          <?php
            $words = explode(' ', $t['hero_title']);
            $mid = ceil(count($words) / 2);
            $first  = implode(' ', array_slice($words, 0, $mid));
            $second = implode(' ', array_slice($words, $mid));
            echo $first . ' <span class="accent-word">' . $second . '</span>';
          ?>
        </h1>
        <p class="lead"><?php echo $t['hero_sub']; ?></p>
        <div class="hero-buttons d-flex flex-wrap gap-3">
          <a href="loan-request.php?lang=<?php echo $lang; ?>" class="btn btn-hero-primary">
            <i class="bi bi-arrow-right-circle me-2"></i><?php echo $t['hero_cta']; ?>
          </a>
          <a href="about.php?lang=<?php echo $lang; ?>" class="btn btn-hero-secondary">
            <?php echo $t['hero_cta2']; ?> <i class="bi bi-chevron-right ms-1"></i>
          </a>
        </div>
        <div class="hero-note">
          <i class="bi bi-check-circle-fill"></i>
          <?php echo $t['hero_note']; ?>
        </div>
      </div>

      <!-- Carte flottante -->
      <div class="col-lg-5 offset-lg-1 hero-visual">
        <div class="position-relative">
          <div class="floating-badge top-right">✓ Instant Approval</div>
          <div class="hero-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <span style="font-weight:700;font-family:'Sora',sans-serif;color:#fff;font-size:1rem;">Loan Overview</span>
              <span style="font-size:0.78rem;color:rgba(255,255,255,0.45);">Live Dashboard</span>
            </div>
            <!-- Taux mis en avant -->
            <div class="rate-pill mb-3">
              <div>
                <div class="rp-label"><?php echo $t['rate_label']; ?></div>
                <div class="rp-value">2% / yr</div>
              </div>
              <i class="bi bi-lock-fill" style="font-size:1.3rem;opacity:0.7"></i>
            </div>
            <div class="hero-card-stat">
              <div class="hero-stat-icon icon-gold"><i class="bi bi-people-fill"></i></div>
              <div>
                <div class="hero-stat-label"><?php echo $t['stats_clients']; ?></div>
                <div class="hero-stat-value">15,000+</div>
              </div>
            </div>
            <div class="hero-card-stat">
              <div class="hero-stat-icon icon-green"><i class="bi bi-cash-coin"></i></div>
              <div>
                <div class="hero-stat-label"><?php echo $t['stats_amount']; ?></div>
                <div class="hero-stat-value">€ 250M+</div>
              </div>
            </div>
            <div class="hero-card-stat">
              <div class="hero-stat-icon icon-blue"><i class="bi bi-lightning-charge-fill"></i></div>
              <div>
                <div class="hero-stat-label"><?php echo $t['stats_speed']; ?></div>
                <div class="hero-stat-value"><?php echo $t['stats_hours']; ?></div>
              </div>
            </div>
          </div>
          <div class="floating-badge bot-left">📈 96% <?php echo $t['stats_rate']; ?></div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ===== STATS BAR — fond photo floutée ===== -->
<section class="stats-bar">
  <div class="stats-bar-bg"></div>
  <div class="stats-bar-overlay"></div>
  <div class="container">
    <div class="row text-center">
      <div class="col-6 col-md-3 stat-item reveal">
        <div class="stat-number" data-target="15000">0</div>
        <div class="stat-label">+ <?php echo $t['stats_clients']; ?></div>
      </div>
      <div class="col-6 col-md-3 stat-item reveal" style="transition-delay:0.1s">
        <div class="stat-number">€250M+</div>
        <div class="stat-label"><?php echo $t['stats_amount']; ?></div>
      </div>
      <div class="col-6 col-md-3 stat-item reveal" style="transition-delay:0.2s">
        <div class="stat-number">96%</div>
        <div class="stat-label"><?php echo $t['stats_rate']; ?></div>
      </div>
      <div class="col-6 col-md-3 stat-item reveal" style="transition-delay:0.3s">
        <div class="stat-number"><?php echo $t['stats_hours']; ?></div>
        <div class="stat-label"><?php echo $t['stats_speed']; ?></div>
      </div>
    </div>
  </div>
</section>

<!-- ===== HOW IT WORKS ===== -->
<section class="how-section" id="how">
  <div class="container position-relative" style="z-index:1">
    <div class="text-center mb-5 reveal">
      <div class="section-label">Process</div>
      <h2 class="section-title"><?php echo $t['how_title']; ?></h2>
    </div>
    <div class="row align-items-stretch gy-4">
      <div class="col-lg-3 col-md-6 reveal">
        <div class="step-card">
          <div class="step-number">01</div>
          <div class="step-icon"><i class="bi bi-file-earmark-text-fill"></i></div>
          <h4><?php echo $t['step1_title']; ?></h4>
          <p><?php echo $t['step1_text']; ?></p>
        </div>
      </div>
      <div class="col-lg-1 d-none d-lg-flex step-connector reveal" style="transition-delay:0.15s">
        <div class="arrow"></div>
      </div>
      <div class="col-lg-3 col-md-6 reveal" style="transition-delay:0.2s">
        <div class="step-card">
          <div class="step-number">02</div>
          <div class="step-icon"><i class="bi bi-search-heart-fill"></i></div>
          <h4><?php echo $t['step2_title']; ?></h4>
          <p><?php echo $t['step2_text']; ?></p>
        </div>
      </div>
      <div class="col-lg-1 d-none d-lg-flex step-connector reveal" style="transition-delay:0.3s">
        <div class="arrow"></div>
      </div>
      <div class="col-lg-3 col-md-6 reveal" style="transition-delay:0.35s">
        <div class="step-card">
          <div class="step-number">03</div>
          <div class="step-icon"><i class="bi bi-bank2"></i></div>
          <h4><?php echo $t['step3_title']; ?></h4>
          <p><?php echo $t['step3_text']; ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== SERVICES ===== -->
<section class="services-section" id="services">
  <div class="container position-relative" style="z-index:1">
    <div class="text-center mb-5 reveal">
      <div class="section-label">Solutions</div>
      <h2 class="section-title"><?php echo $t['services_title']; ?></h2>
    </div>
    <div class="row g-4">
      <?php
      $services = [
        ['srv-personal',  'bi-person-fill',    $t['srv1_title'], $t['srv1_text'],  'personal'],
        ['srv-business',  'bi-briefcase-fill', $t['srv2_title'], $t['srv2_text'],  'business'],
        ['srv-realestate','bi-house-fill',     $t['srv3_title'], $t['srv3_text'],  'realestate'],
        ['srv-emergency', 'bi-lightning-fill', $t['srv4_title'], $t['srv4_text'],  'emergency'],
      ];
      foreach ($services as $i => $srv): ?>
      <div class="col-md-6 col-lg-3 reveal" style="transition-delay:<?php echo $i*0.1; ?>s">
        <div class="service-card">
          <div class="service-icon <?php echo $srv[0]; ?>"><i class="bi <?php echo $srv[1]; ?>"></i></div>
          <h4><?php echo $srv[2]; ?></h4>
          <p><?php echo $srv[3]; ?></p>
          <a href="loan-request.php?type=<?php echo $srv[4]; ?>&lang=<?php echo $lang; ?>" class="service-link">
            <?php echo $t['hero_cta']; ?> <i class="bi bi-arrow-right"></i>
          </a>
          <div class="corner-deco"></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== TESTIMONIALS — fond photo floutée ===== -->
<section class="testimonials-section" id="testimonials">
  <div class="testimonials-bg"></div>
  <div class="testimonials-overlay"></div>
  <div class="testimonials-glow"></div>
  <div class="container position-relative" style="z-index:2">
    <div class="text-center mb-5 reveal">
      <div class="section-label"><?php echo $t['testimonials_title']; ?></div>
      <h2 class="section-title"><?php echo $t['testimonials_title']; ?></h2>
    </div>
    <div class="row g-4">
      <?php
      $testimonials = [
        ['name'=>'Marco Ricci',  'role'=>'Business Owner',       'color'=>'#f0a500','text'=>'Fundraiso helped our startup secure the funding we needed in record time. The process was smooth, transparent, and professional. I highly recommend their services.','rating'=>5],
        ['name'=>'Sophie Müller','role'=>'Private Client',        'color'=>'#27ae60','text'=>'I was amazed by how quick and easy the loan application was. Within 24 hours I had a response and funds were available shortly after. Excellent service!','rating'=>5],
        ['name'=>'Carlos Vega',  'role'=>'Real Estate Investor',  'color'=>'#2980b9','text'=>'Their real estate loan solutions gave me the flexibility I needed for my property investment. Clear terms, competitive rates, and great support throughout.','rating'=>5],
      ];
      foreach ($testimonials as $i => $t_item): ?>
      <div class="col-md-4 reveal" style="transition-delay:<?php echo $i * 0.12; ?>s">
        <div class="testimonial-card">
          <div class="testimonial-stars">
            <?php echo str_repeat('★', $t_item['rating']); ?>
          </div>
          <p class="testimonial-text">"<?php echo $t_item['text']; ?>"</p>
          <div class="testimonial-author">
            <div class="author-avatar" style="background:<?php echo $t_item['color']; ?>22;color:<?php echo $t_item['color']; ?>">
              <?php echo strtoupper(substr($t_item['name'],0,1)); ?>
            </div>
            <div>
              <div class="author-name"><?php echo $t_item['name']; ?></div>
              <div class="author-role"><?php echo $t_item['role']; ?></div>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== CTA — fond photo floutée ===== -->
<section class="cta-section">
  <div class="container">
    <div class="cta-box reveal">
      <div class="cta-box-bg"></div>
      <div class="cta-box-overlay"></div>
      <div class="cta-box-deco1"></div>
      <div class="cta-box-deco2"></div>
      <div class="cta-box-content">
        <h2><?php echo $t['cta_title']; ?></h2>
        <p><?php echo $t['cta_sub']; ?></p>
        <a href="loan-request.php?lang=<?php echo $lang; ?>" class="btn-cta">
          <i class="bi bi-arrow-right-circle-fill me-2"></i>
          <?php echo $t['cta_btn']; ?>
        </a>
        <div class="cta-trust">
          <i class="bi bi-check-circle-fill"></i>
          <?php echo $t['no_account']; ?> &nbsp;·&nbsp;
          <i class="bi bi-shield-lock-fill"></i>
          100% Secure &nbsp;·&nbsp;
          <i class="bi bi-lightning-fill"></i>
          Fast Approval
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-4 col-md-6">
        <div class="footer-brand">
          <!-- Logo footer en version claire -->
          <img src="Fundraiso_logo.png" alt="Fundraiso" class="site-logo"
               onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
          <div class="brand-logo-icon" style="display:none">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
            </svg>
          </div>
          <span class="brand-name" style="display:none;color:#fff">Fund<span>raiso</span></span>
        </div>
        <p class="footer-tagline"><?php echo $t['footer_tagline']; ?></p>
        <div class="social-links">
          <a href="#" class="social-link" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
          <a href="#" class="social-link" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="social-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
        </div>
      </div>
      <div class="col-lg-2 col-md-6 col-6">
        <h6>Navigation</h6>
        <ul>
          <li><a href="index.php?lang=<?php echo $lang; ?>"><?php echo $t['nav_home']; ?></a></li>
          <li><a href="about.php?lang=<?php echo $lang; ?>"><?php echo $t['nav_about']; ?></a></li>
          <li><a href="contact.php?lang=<?php echo $lang; ?>"><?php echo $t['nav_contact']; ?></a></li>
          <li><a href="loan-request.php?lang=<?php echo $lang; ?>"><?php echo $t['nav_loan']; ?></a></li>
        </ul>
      </div>
      <div class="col-lg-2 col-md-6 col-6">
        <h6>Loan Types</h6>
        <ul>
          <li><a href="loan-request.php?type=personal&lang=<?php echo $lang; ?>"><?php echo $t['srv1_title']; ?></a></li>
          <li><a href="loan-request.php?type=business&lang=<?php echo $lang; ?>"><?php echo $t['srv2_title']; ?></a></li>
          <li><a href="loan-request.php?type=realestate&lang=<?php echo $lang; ?>"><?php echo $t['srv3_title']; ?></a></li>
          <li><a href="loan-request.php?type=emergency&lang=<?php echo $lang; ?>"><?php echo $t['srv4_title']; ?></a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-md-6">
        <h6>Contact</h6>
        <ul>
          <li><a href="mailto:contact@fundraiso.com"><i class="bi bi-envelope me-2"></i>contact@fundraiso.com</a></li>
          <li><a href="tel:+41000000000"><i class="bi bi-telephone me-2"></i>+41 00 000 00 00</a></li>
          <li><a href="#"><i class="bi bi-geo-alt me-2"></i>Zurich, Switzerland</a></li>
        </ul>
      </div>
    </div>
    <hr class="footer-divider"/>
    <div class="footer-bottom">
      <span><?php echo $t['footer_rights']; ?></span>
      <div class="footer-links">
        <a href="#"><?php echo $t['footer_privacy']; ?></a>
        <a href="#"><?php echo $t['footer_terms']; ?></a>
      </div>
    </div>
  </div>
</footer>

<!-- Scroll to top -->
<button class="scroll-top-btn" id="scrollTopBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})">
  <i class="bi bi-arrow-up"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ===== Hero bg zoom on load =====
window.addEventListener('load', () => {
  document.getElementById('heroBg').classList.add('loaded');
});

// ===== Scroll reveal =====
const reveals = document.querySelectorAll('.reveal');
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.11 });
reveals.forEach(el => revealObserver.observe(el));

// ===== Counter animation =====
function animateCounter(el, target, duration = 1800) {
  let start = 0;
  const step = target / (duration / 16);
  const timer = setInterval(() => {
    start += step;
    if (start >= target) {
      el.textContent = target.toLocaleString() + '+';
      clearInterval(timer);
    } else {
      el.textContent = Math.floor(start).toLocaleString();
    }
  }, 16);
}
const counterEls = document.querySelectorAll('[data-target]');
const counterObserver = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      animateCounter(e.target, parseInt(e.target.dataset.target));
      counterObserver.unobserve(e.target);
    }
  });
}, { threshold: 0.5 });
counterEls.forEach(el => counterObserver.observe(el));

// ===== Scroll-to-top =====
const scrollBtn = document.getElementById('scrollTopBtn');
window.addEventListener('scroll', () => {
  scrollBtn.classList.toggle('show', window.scrollY > 400);
});

// ===== Navbar: scrolled class + shadow =====
const navbar = document.getElementById('mainNav');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 30);
});

// ===== Service card: subtle parallax tilt =====
document.querySelectorAll('.service-card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const rect = card.getBoundingClientRect();
    const x = (e.clientX - rect.left) / rect.width  - 0.5;
    const y = (e.clientY - rect.top)  / rect.height - 0.5;
    card.style.transform = `translateY(-5px) rotateX(${-y*4}deg) rotateY(${x*4}deg)`;
  });
  card.addEventListener('mouseleave', () => { card.style.transform = ''; });
});

// ===== Parallax léger sur image hero au scroll =====
const heroBg = document.getElementById('heroBg');
window.addEventListener('scroll', () => {
  if (!heroBg) return;
  const y = window.scrollY;
  heroBg.style.transform = `scale(1) translateY(${y * 0.18}px)`;
}, { passive: true });
</script>
</body>
</html>

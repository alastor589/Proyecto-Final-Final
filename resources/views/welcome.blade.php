<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Pixu Solutions — Diseño web, Cableado y Redes, Software para oficinas</title>
  <link rel="icon" type="image/png" href="{{ asset('imagenes/favicon.png') }}" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <script src="https://js.stripe.com/v3/"></script>
  <style>
    /* ========== DISEÑO ORIGINAL ELEGANTE + RESPONSIVO ========== */
    :root {
      --color-bg:           #faf8fb;
      --color-bg-alt:       #f4eff6;
      --color-primary:      #a349a4;
      --color-primary-dark: #82377f;
      --color-accent:       #a8643a;
      --color-accent-light: #f3e3d6;
      --color-text:         #221a26;
      --color-muted:        #6b6070;
      --color-border:       #e4d9e6;
      --color-white:        #ffffff;
      --color-pink-soft:    #f3e6f4;
      --font-display: 'Cormorant Garamond', Georgia, serif;
      --font-body:    'Jost', sans-serif;
      --radius:    12px;
      --radius-lg: 20px;
      --shadow:    0 8px 28px rgba(163,73,164,0.08);
      --shadow-lg: 0 18px 42px rgba(163,73,164,0.12);
      --transition: 0.25s cubic-bezier(0.2, 0, 0, 1);
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      font-family: var(--font-body);
      background-color: var(--color-bg);
      color: var(--color-text);
      line-height: 1.65;
      overflow-x: hidden;
      font-size: clamp(0.95rem, 1vw, 1.05rem);
    }
    a { text-decoration: none; color: inherit; }
    img { max-width: 100%; display: block; object-fit: cover; }

    /* ===== NAVBAR SUPERIOR ===== */
    .navbar {
      display: flex; align-items: center; justify-content: space-between; gap: 1rem;
      padding: 0.9rem clamp(1rem, 3vw, 3rem);
      background-color: rgba(250, 248, 251, 0.96);
      backdrop-filter: blur(12px); border-bottom: 1px solid var(--color-border);
      position: sticky; top: 0; z-index: 200;
    }
    .navbar__brand-group { display: flex; align-items: center; gap: 0.85rem; min-width: 0; }
    .navbar__logo { display: flex; align-items: center; gap: 0.7rem; min-width: 0; }
    .navbar__logo img { width: 48px; height: 48px; flex-shrink: 0; border-radius: 0 !important; object-fit: contain !important; }
    .navbar__logo-text { display: flex; flex-direction: column; line-height: 1.1; min-width: 0; }
    .navbar__logo-name { font-family: var(--font-display); font-size: clamp(1.25rem, 1.8vw, 1.6rem); font-weight: 700; color: var(--color-primary); white-space: nowrap; }
    .navbar__logo-tagline { font-size: 0.62rem; font-weight: 500; color: var(--color-muted); letter-spacing: 0.12em; text-transform: uppercase; white-space: nowrap; }
    .navbar__links { display: flex; gap: clamp(1rem, 2vw, 2.2rem); flex-wrap: wrap; }
    .navbar__links a { font-size: 0.88rem; font-weight: 500; color: var(--color-muted); text-transform: uppercase; position: relative; transition: color var(--transition); white-space: nowrap; }
    .navbar__links a::after { content: ''; position: absolute; bottom: -4px; left: 0; width: 0; height: 1.5px; background: var(--color-primary); transition: width var(--transition); }
    .navbar__links a:hover { color: var(--color-primary); }
    .navbar__links a:hover::after { width: 100%; }
    .navbar__actions { display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap; justify-content: flex-end; }
    .navbar__greeting { font-size: 0.85rem; font-weight: 600; color: var(--color-primary); white-space: nowrap; }

    /* Botón menú lateral */
    .menu-lateral-btn {
      background: transparent;
      border: 1.5px solid var(--color-border);
      border-radius: var(--radius);
      padding: 0.5rem 0.9rem;
      cursor: pointer;
      font-size: 0.95rem;
      color: var(--color-primary);
      transition: all var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      flex-shrink: 0;
    }
    .menu-lateral-btn:hover {
      background: var(--color-primary);
      color: white;
      border-color: var(--color-primary);
    }

    /* MENÚ LATERAL DESPLEGABLE */
    .side-menu {
      position: fixed;
      top: 0;
      left: -340px;
      width: min(320px, 88vw);
      height: 100vh;
      background: rgba(250, 248, 251, 0.98);
      backdrop-filter: blur(16px);
      border-right: 1px solid var(--color-border);
      z-index: 1000;
      transition: left 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
      padding: 1.75rem 1rem;
      box-shadow: 4px 0 20px rgba(0,0,0,0.05);
      overflow-y: auto;
    }
    .side-menu.open { left: 0; }
    .side-menu-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid var(--color-border);
    }
    .side-menu-header h3 { font-family: var(--font-display); color: var(--color-primary); font-size: 1.5rem; }
    .close-menu { background: none; border: none; font-size: 1.8rem; cursor: pointer; color: var(--color-muted); transition: color 0.2s; line-height: 1; }
    .close-menu:hover { color: var(--color-primary); }
    .side-menu-category {
      width: 100%;
      text-align: left;
      background: transparent;
      border: none;
      padding: 0.85rem 1rem;
      margin-bottom: 0.45rem;
      font-family: var(--font-body);
      font-size: 0.98rem;
      font-weight: 500;
      color: var(--color-muted);
      border-radius: var(--radius);
      cursor: pointer;
      transition: all var(--transition);
      display: flex;
      align-items: center;
      gap: 0.8rem;
    }
    .side-menu-category i { width: 24px; color: var(--color-accent); font-size: 1.05rem; flex-shrink: 0; }
    .side-menu-category:hover { background-color: var(--color-pink-soft); color: var(--color-primary); }
    .side-menu-category.active-cat { background-color: var(--color-primary); color: white; }
    .side-menu-category.active-cat i { color: white; }
    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.35);
      z-index: 999;
      display: none;
    }
    .overlay.show { display: block; }

    /* BOTONES */
    .btn {
      display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
      padding: 0.7rem 1.5rem;
      border-radius: var(--radius); font-family: var(--font-body); font-size: 0.86rem;
      font-weight: 600; cursor: pointer; border: 1.5px solid transparent;
      letter-spacing: 0.06em; text-transform: uppercase; transition: all var(--transition);
    }
    .btn--primary { background-color: var(--color-primary); color: var(--color-white); border-color: var(--color-primary); }
    .btn--primary:hover { background-color: var(--color-primary-dark); transform: translateY(-2px); box-shadow: 0 8px 20px rgba(163,73,164,0.25); }
    .btn--outline { background-color: transparent; color: var(--color-primary); border-color: var(--color-primary); }
    .btn--outline:hover { background-color: var(--color-primary); color: white; }
    .btn--ghost { background-color: transparent; color: var(--color-text); border-color: var(--color-border); text-transform: none; }
    .btn--ghost:hover { border-color: var(--color-primary); color: var(--color-primary); }
    .btn--sm { padding: 0.45rem 0.9rem; font-size: 0.76rem; }

    /* HERO */
    .hero {
      display: grid; grid-template-columns: 1fr 1fr; min-height: min(86vh, 780px); align-items: center; gap: 1.5rem;
    }
    .hero__content { padding: clamp(2.5rem, 5vw, 5rem) clamp(1.25rem, 4vw, 4rem); }
    .hero__eyebrow { display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: var(--color-accent); margin-bottom: 1.25rem; }
    .hero__eyebrow::before { content: ''; width: 28px; height: 1.5px; background: var(--color-accent); }
    .hero__title { font-family: var(--font-display); font-size: clamp(2.3rem, 4.2vw, 3.8rem); font-weight: 700; line-height: 1.14; margin-bottom: 1.25rem; }
    .hero__title em { font-style: italic; color: var(--color-primary); }
    .hero__subtitle { font-size: clamp(0.95rem, 1.2vw, 1.05rem); color: var(--color-muted); margin-bottom: 2rem; max-width: 460px; }
    .hero__cta { display: flex; gap: 0.9rem; flex-wrap: wrap; }
    .hero__visual {
      position: relative; overflow: hidden;
      background: linear-gradient(135deg, #f3e6f4 0%, #efe3f0 80%);
      height: 100%; min-height: 360px;
      border-radius: var(--radius-lg) 0 0 var(--radius-lg);
      display: flex; align-items: center; justify-content: center;
    }
    .hero__visual img.hero__logo { width: 100%; max-height: 460px; object-fit: contain; opacity: 1; padding: clamp(1.5rem, 4vw, 3.5rem); }
    .hero__visual-badge {
      position: absolute; bottom: 1.5rem; left: 1.5rem;
      background: rgba(250, 248, 251, 0.95); backdrop-filter: blur(8px);
      border-radius: var(--radius); padding: 0.8rem 1.25rem; border: 1px solid var(--color-border);
    }

    /* SECCIONES */
    .section { padding: clamp(3rem, 6vw, 5rem) clamp(1rem, 3vw, 2rem); }
    .section--alt { background-color: var(--color-bg-alt); }
    .container { max-width: 1280px; margin: 0 auto; }
    .container--narrow { max-width: 760px; margin: 0 auto; }
    .section__header { text-align: center; margin-bottom: clamp(2rem, 4vw, 3rem); }
    .section__eyebrow { display: inline-block; font-size: 0.72rem; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: var(--color-accent); margin-bottom: 0.65rem; }
    .section__title { font-family: var(--font-display); font-size: clamp(1.9rem, 3.2vw, 2.6rem); font-weight: 700; line-height: 1.2; }
    .section__subtitle { color: var(--color-muted); max-width: 640px; margin: 0.6rem auto 0; }
    .divider { display: flex; align-items: center; justify-content: center; gap: 0.8rem; margin-top: 1rem; }
    .divider span { width: 40px; height: 1px; background: var(--color-accent); opacity: 0.5; }

    /* CATEGORÍAS */
    .categories {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.25rem;
    }
    .category-card {
      background-color: var(--color-white); border: 1px solid var(--color-border);
      border-radius: var(--radius-lg); padding: 1.6rem 1.35rem; text-align: center;
      cursor: pointer; transition: all var(--transition);
    }
    .category-card:hover { border-color: var(--color-primary); transform: translateY(-5px); box-shadow: var(--shadow-lg); }
    .category-card h4 { font-family: var(--font-display); font-size: 1.3rem; margin-bottom: 0.65rem; color: var(--color-primary); }
    .category-card p { font-size: 0.84rem; color: var(--color-muted); line-height: 1.5; }

    /* PRODUCTOS */
    .products {
      display: grid; grid-template-columns: repeat(auto-fill, minmax(270px, 1fr)); gap: 1.5rem;
    }
    .product-card {
      background: var(--color-white); border: 1px solid var(--color-border);
      border-radius: var(--radius-lg); overflow: hidden; transition: all var(--transition);
      display: flex; flex-direction: column;
    }
    .product-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
    .product-card__image { height: 210px; overflow: hidden; background: var(--color-pink-soft); position: relative; }
    .product-card__image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
    .product-card:hover .product-card__image img { transform: scale(1.03); }
    .product-card__badge { position: absolute; top: 0.9rem; left: 0.9rem; background: var(--color-primary); color: white; font-size: 0.7rem; font-weight: 700; padding: 0.25rem 0.7rem; border-radius: 40px; z-index: 2; }
    .product-card__body { padding: 1.35rem; flex: 1; display: flex; flex-direction: column; gap: 0.55rem; }
    .product-card__tag { font-size: 0.7rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--color-accent); }
    .product-card__name { font-family: var(--font-display); font-size: 1.35rem; font-weight: 700; line-height: 1.25; }
    .product-card__desc { font-size: 0.88rem; color: var(--color-muted); line-height: 1.55; }
    .product-card__footer {
      display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; flex-wrap: wrap;
      margin-top: auto; padding-top: 0.85rem; border-top: 1px solid var(--color-border);
    }
    .product-card__price { font-family: var(--font-display); font-size: 1.3rem; font-weight: 700; color: var(--color-primary); }
    .note-input {
      margin-top: 0.5rem; padding: 0.65rem 0.85rem; border: 1.5px solid var(--color-border);
      border-radius: var(--radius); font-family: var(--font-body); font-size: 0.84rem;
      width: 100%; background: #fdfcfe; transition: all 0.2s;
    }
    .note-input:focus { border-color: var(--color-accent); outline: none; box-shadow: 0 0 0 2px rgba(168,100,58,0.2); }

    /* CARRITO FLOTANTE Y MODALES */
    .cart-floating {
      position: fixed; bottom: 1.25rem; right: 1.25rem;
      background: var(--color-primary); color: white;
      width: 56px; height: 56px; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      cursor: pointer; z-index: 900; box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      transition: all var(--transition);
    }
    .cart-floating:hover { transform: scale(1.05); background: var(--color-primary-dark); }
    .cart-count {
      position: absolute; top: -4px; right: -4px;
      background: var(--color-accent); color: var(--color-text);
      border-radius: 50%; width: 22px; height: 22px;
      display: flex; align-items: center; justify-content: center;
      font-size: 0.74rem; font-weight: bold;
    }
    .cart-modal {
      display: none; position: fixed; inset: 0;
      background: rgba(0,0,0,0.5); z-index: 1001;
      justify-content: center; align-items: center; padding: 1rem;
    }
    .cart-modal-content {
      background: white; width: 100%; max-width: 550px; max-height: 88vh;
      border-radius: var(--radius-lg); padding: clamp(1rem, 3vw, 1.6rem);
      overflow-y: auto;
    }
    .cart-item { display: flex; justify-content: space-between; align-items: flex-start; gap: 0.75rem; padding: 0.8rem 0; border-bottom: 1px solid var(--color-border); }

    /* NOSOTROS */
    .about-section { max-width: 1000px; margin: 0 auto; text-align: center; }
    .about-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; margin-top: 2rem; }
    .about-card {
      background: var(--color-white); padding: 1.65rem;
      border-radius: var(--radius-lg); border: 1px solid var(--color-border);
      transition: all var(--transition); text-align: left;
    }
    .about-card:hover { transform: translateY(-4px); border-color: var(--color-accent); box-shadow: var(--shadow-lg); }
    .about-card h3 { font-family: var(--font-display); font-size: 1.35rem; color: var(--color-primary); margin-bottom: 0.65rem; }
    .about-card p { color: var(--color-muted); line-height: 1.6; font-size: 0.92rem; }
    .about-quote {
      margin-top: 2rem; padding: 1.5rem;
      background: var(--color-pink-soft); border-radius: var(--radius-lg);
      font-style: italic; font-size: clamp(1rem, 1.4vw, 1.15rem);
      color: var(--color-primary-dark); border-left: 4px solid var(--color-accent);
    }

    /* CTA, CONTACTO Y FOOTER */
    .cta-banner { background: linear-gradient(125deg, var(--color-primary) 0%, var(--color-primary-dark) 100%); padding: clamp(2.5rem, 5vw, 4rem) clamp(1rem, 3vw, 2rem); text-align: center; }
    .cta-banner h2 { font-family: var(--font-display); font-size: clamp(1.8rem, 3vw, 2.4rem); color: white; line-height: 1.2; }
    .cta-banner p { color: rgba(255,255,255,0.92); margin: 0.9rem 0 1.5rem; }
    .btn--white { background: white; color: var(--color-primary); border-color: white; }
    .contact-form { display: flex; flex-direction: column; gap: 1rem; max-width: 600px; margin: 0 auto; }
    .input {
      width: 100%; padding: 0.85rem 1.1rem;
      border: 1.5px solid var(--color-border); border-radius: var(--radius);
      background: var(--color-white); font-family: var(--font-body); font-size: 0.92rem;
    }
    .input:focus { border-color: var(--color-primary); outline: none; }
    .footer { background-color: var(--color-text); color: #e4d9e6; padding: clamp(2.5rem, 5vw, 3rem) clamp(1rem, 3vw, 2rem); }
    .footer__inner { max-width: 1280px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 2rem; }
    .footer__brand { display: flex; align-items: center; gap: 0.8rem; }
    .footer__brand img { width: 52px; height: 52px; object-fit: contain; background: #fff; border-radius: 12px; padding: 4px; flex-shrink: 0; }
    .footer__brand-name { font-family: var(--font-display); font-size: 1.45rem; font-weight: 700; color: #fff; }
    .footer h5 { color: #fff; font-size: 0.85rem; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 0.8rem; }
    .footer li { margin-bottom: 0.45rem; font-size: 0.88rem; }
    .footer a:hover { color: var(--color-accent-light); }
    .footer__bottom { max-width: 1280px; margin: 0 auto; padding-top: 1.5rem; font-size: 0.8rem; text-align: center; opacity: 0.8; }

    /* ORGANIGRAMA / EQUIPO */
    .org { max-width: 760px; margin: 0 auto; }
    .org-card { background: var(--color-white); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 1.5rem; text-align: center; transition: all var(--transition); }
    .org-card:hover { transform: translateY(-4px); border-color: var(--color-accent); box-shadow: var(--shadow-lg); }
    .org-card .avatar { width: 52px; height: 52px; border-radius: 50%; margin: 0 auto 0.75rem; display: flex; align-items: center; justify-content: center; background: var(--color-pink-soft); color: var(--color-primary); font-size: 1.3rem; }
    .org-card h3 { font-family: var(--font-display); font-size: 1.25rem; color: var(--color-primary); margin-bottom: 0.6rem; line-height: 1.2; }
    .org-card ul { list-style: none; color: var(--color-muted); font-size: 0.9rem; }
    .org-card li::before { content: '•'; color: var(--color-accent); margin-right: 0.5rem; }
    .org-top { max-width: 340px; margin: 0 auto; }
    .org-top::after { content: ''; display: block; width: 2px; height: 18px; background: var(--color-accent); margin: 0 auto; }
    .org-branch { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; position: relative; padding-top: 18px; }
    .org-branch::before { content: ''; position: absolute; top: 0; left: 25%; right: 25%; border-top: 2px solid var(--color-accent); }
    .org-branch > .org-card { position: relative; }
    .org-branch > .org-card::before { content: ''; position: absolute; top: -18px; left: 50%; width: 2px; height: 18px; background: var(--color-accent); }

    /* MÉTODOS DE PAGO */
    .pago-opcion { cursor: pointer; display: block; }
    .pago-opcion input[type="radio"] { display: none; }
    .pago-card {
      display: flex; align-items: flex-start; gap: 0.85rem;
      padding: 0.85rem 1rem; border: 1.5px solid var(--color-border);
      border-radius: var(--radius); transition: all 0.2s; background: white;
    }
    .pago-card:hover { border-color: var(--color-primary); background: var(--color-pink-soft); }
    .pago-opcion input[type="radio"]:checked + .pago-card {
      border-color: var(--color-primary); background: var(--color-pink-soft);
      box-shadow: 0 0 0 3px rgba(163, 73, 164, 0.12);
    }
    .pago-icon { font-size: 1.45rem; flex-shrink: 0; margin-top: 0.1rem; }
    .pago-card strong { display: block; font-size: 0.9rem; color: var(--color-text); margin-bottom: 0.2rem; }
    .pago-card p { font-size: 0.8rem; color: var(--color-muted); margin: 0; line-height: 1.4; }

    /* BREAKPOINTS RESPONSIVOS */
    @media (max-width: 1024px) {
      .navbar { flex-wrap: wrap; }
      .navbar__links { order: 3; width: 100%; justify-content: center; padding-top: 0.5rem; border-top: 1px solid var(--color-border); gap: 1rem 1.5rem; }
    }

    @media (max-width: 900px) {
      .hero { grid-template-columns: 1fr; min-height: auto; }
      .hero__content { padding: 2.5rem 1.25rem 1.5rem; }
      .hero__subtitle { max-width: 100%; }
      .hero__visual { border-radius: var(--radius-lg); margin: 0 1.25rem 2rem; min-height: 280px; }
      .hero__visual img.hero__logo { max-height: 240px; padding: 1.5rem; }
      .about-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 700px) {
      .org-branch { grid-template-columns: 1fr; }
      .org-branch::before, .org-branch > .org-card::before { display: none; }
      .org-top { max-width: 100%; }
    }

    @media (max-width: 540px) {
      .navbar { padding: 0.75rem 1rem; }
      .menu-lateral-btn span { display: none; }
      .navbar__actions { width: 100%; justify-content: space-between; }
      .navbar__actions .btn { flex: 1; padding: 0.5rem 0.65rem; font-size: 0.74rem; }
      .hero__cta .btn { width: 100%; }
      .cart-floating { width: 52px; height: 52px; bottom: 1rem; right: 1rem; }
    }
  </style>
</head>
<body>

<div class="overlay" id="overlay"></div>
<div class="side-menu" id="sideMenu">
  <div class="side-menu-header">
    <h3>Categorías</h3>
    <button class="close-menu" id="closeMenuBtn">&times;</button>
  </div>
  <div id="sideMenuCategories"></div>
</div>

<header class="navbar">
  <div class="navbar__brand-group">
    <button class="menu-lateral-btn" id="openMenuBtn"><i class="fas fa-bars"></i> <span>Categorías</span></button>
    <div class="navbar__logo">
      <img src="{{ asset('imagenes/logo.png') }}" alt="Pixu Solutions">
      <div class="navbar__logo-text"><span class="navbar__logo-name">Pixu Solutions</span><span class="navbar__logo-tagline">Soluciones tecnológicas</span></div>
    </div>
  </div>
  <nav class="navbar__links"><a href="#catalogo">Catálogo</a><a href="#categorias">Categorías</a><a href="#nosotros">Nosotros</a><a href="#equipo">Equipo</a><a href="#contacto">Contacto</a></nav>
  <div class="navbar__actions">
    @auth
      @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="btn btn--outline btn--sm">⚙️ Panel Admin</a>
      @endif
      <span class="navbar__greeting">Hola, {{ explode(' ', auth()->user()->name)[0] }}</span>
      <form method="POST" action="{{ route('logout') }}" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn--ghost btn--sm">Salir</button>
      </form>
    @else
      <a href="{{ route('login') }}" class="btn btn--outline btn--sm">Iniciar sesión</a>
      <a href="{{ route('register') }}" class="btn btn--primary btn--sm">Registrarse</a>
    @endauth
    <button class="btn btn--ghost btn--sm" id="cartIconNav">🛒 Mi selección (<span id="cartCountNav">0</span>)</button>
  </div>
</header>

<section class="hero">
  <div class="hero__content">
    <span class="hero__eyebrow">Soluciones tecnológicas</span>
    <h1 class="hero__title">Impulsamos tu negocio, <em>transformamos tus ideas</em></h1>
    <p class="hero__subtitle">Diseño y desarrollo web · Cableado y redes · Software para oficinas. <strong>12 servicios</strong> para digitalizar y conectar tu empresa. Elige lo que necesitas y solicita tu cotización.</p>
    <div class="hero__cta"><a href="#catalogo" class="btn btn--primary">Ver servicios</a><a href="#categorias" class="btn btn--outline">Explorar categorías</a></div>
  </div>
  <div class="hero__visual">
    <img class="hero__logo" src="{{ asset('imagenes/logo.png') }}" alt="Pixu Solutions">
    <div class="hero__visual-badge"><p>Desde</p><strong>$2,500 MXN</strong></div>
  </div>
</section>

<section class="section" id="categorias">
  <div class="container">
    <div class="section__header">
      <span class="section__eyebrow">nuestros servicios</span>
      <h2 class="section__title">Servicios para tu negocio</h2>
      <div class="divider"><span></span><span></span></div>
    </div>
    <div class="categories" id="categoryList"></div>
  </div>
</section>

<section class="section section--alt" id="catalogo">
  <div class="container">
    <div class="section__header">
      <span class="section__eyebrow">servicios profesionales</span>
      <h2 class="section__title" id="categoriaActual">Todos los servicios</h2>
      <p class="section__subtitle">Los precios son estimados «desde». Agrega los detalles de tu proyecto y te enviamos una cotización final.</p>
    </div>
    <div class="products" id="productosContainer"></div>
  </div>
</section>

<!-- NOSOTROS -->
<section class="section" id="nosotros">
  <div class="container">
    <div class="section__header">
      <span class="section__eyebrow">Quiénes somos</span>
      <h2 class="section__title">Tecnología al servicio de tu negocio</h2>
      <div class="divider"><span></span><span></span></div>
    </div>
    <div class="about-section">
      <div class="about-grid">
        <div class="about-card">
          <h3>Diseño con experiencia de usuario</h3>
          <p>Creamos sitios web con una interfaz y un diseño que cumplen con UIX, pensados para que tus clientes encuentren lo que buscan y vuelvan.</p>
        </div>
        <div class="about-card">
          <h3>Digitalización de procesos</h3>
          <p>Llevamos las tareas de tu empresa al mundo digital para que ahorres tiempo, reduzcas errores y tengas el control de tu operación.</p>
        </div>
        <div class="about-card">
          <h3>Conectividad confiable</h3>
          <p>Instalamos cableado de redes con la garantía de una buena conectividad, para que tu oficina trabaje sin interrupciones.</p>
        </div>
        <div class="about-card">
          <h3>Automatización de oficinas</h3>
          <p>Sistemas de gestión para la automatización de procesos diarios: clientes, inventarios, contratos y facturación en un solo lugar.</p>
        </div>
      </div>
      <div class="about-quote">
        "Impulsamos tu negocio. Transformamos tus ideas. Conectamos tu futuro."
      </div>
    </div>
  </div>
</section>

<!-- EQUIPO / ORGANIGRAMA -->
<section class="section section--alt" id="equipo">
  <div class="container">
    <div class="section__header">
      <span class="section__eyebrow">Nuestro equipo</span>
      <h2 class="section__title">Las personas detrás de Pixu</h2>
      <div class="divider"><span></span><span></span></div>
    </div>
    <div class="org">
      <div class="org-top">
        <div class="org-card">
          <div class="avatar"><i class="fas fa-user-tie"></i></div>
          <h3>Carla Consuelo Balanzar Ponce</h3>
          <ul><li>Gerente</li><li>Coordinadora técnica</li><li>Área de compras (proveedores)</li></ul>
        </div>
      </div>
      <div class="org-branch">
        <div class="org-card">
          <div class="avatar"><i class="fas fa-handshake"></i></div>
          <h3>Cesar Orlando Bautista Castillo</h3>
          <ul><li>Ventas</li><li>Atención al cliente</li><li>Recursos humanos</li></ul>
        </div>
        <div class="org-card">
          <div class="avatar"><i class="fas fa-laptop-code"></i></div>
          <h3>Jocelyn Crisóstomo González</h3>
          <ul><li>Programación</li><li>Soporte técnico</li><li>Marketing</li></ul>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="cta-banner">
  <div class="container--narrow">
    <h2>¿Necesitas una solución a tu medida?</h2>
    <p>Cuéntanos tu proyecto y lo diseñamos contigo. Conectamos tu futuro.</p>
    <a href="#contacto" class="btn btn--white">Solicitar cotización</a>
  </div>
</section>

<section class="section section--alt" id="contacto">
  <div class="container--narrow">
    <div class="section__header">
      <span class="section__eyebrow">Estamos aquí</span>
      <h2 class="section__title">¿Hablamos de tu proyecto?</h2>
      <p>Escríbenos y te ayudamos a elegir el servicio ideal para tu negocio. Tu mensaje se enviará por WhatsApp.</p>
    </div>
    <form class="contact-form" id="contactForm">
      <input type="text" class="input" id="cfNombre" placeholder="Tu nombre" required>
      <input type="email" class="input" id="cfCorreo" placeholder="Correo electrónico" required>
      <textarea class="input" id="cfMensaje" placeholder="Cuéntanos qué servicio o proyecto necesitas..." rows="4"></textarea>
      <button type="submit" class="btn btn--primary" style="align-self: center;">Enviar por WhatsApp</button>
    </form>
  </div>
</section>

<footer class="footer">
  <div class="footer__inner">
    <div>
      <div class="footer__brand">
        <img src="{{ asset('imagenes/logo.png') }}" alt="Pixu Solutions">
        <div><div class="footer__brand-name">Pixu Solutions</div><div style="font-size:0.7rem;">Soluciones tecnológicas</div></div>
      </div>
      <p style="margin-top: 1rem; font-size: 0.8rem;">Impulsamos tu negocio. Transformamos tus ideas. Conectamos tu futuro.</p>
    </div>
    <div><h5>Explorar</h5><ul style="list-style:none;"><li><a href="#catalogo">Catálogo</a></li><li><a href="#categorias">Categorías</a></li><li><a href="#nosotros">Nosotros</a></li><li><a href="#equipo">Equipo</a></li></ul></div>
    <div><h5>Contacto</h5><ul style="list-style:none;"><li><a href="https://wa.me/5217411468601" target="_blank" rel="noopener">WhatsApp +52 1 741 146 8601</a></li></ul></div>
  </div>
  <div class="footer__bottom">© 2026 Pixu Solutions® — Todos los derechos reservados</div>
</footer>

<div class="cart-floating" id="cartFloating"><i class="fas fa-shopping-cart" style="font-size: 1.4rem;"></i><span class="cart-count" id="cartCountFloat">0</span></div>
<div class="cart-modal" id="cartModal">
  <div class="cart-modal-content">
    <h3>Tu selección <span style="float:right; cursor:pointer;" id="closeCart">&times;</span></h3>
    <div id="cartItemsList"></div>
    <div style="margin-top:1rem;"><strong>Total estimado: $<span id="cartTotal">0</span> MXN</strong></div>
    <button class="btn btn--primary" style="margin-top:1rem; width:100%;" id="checkoutBtnFinal">📦 Solicitar servicio</button>
    <p style="font-size:0.75rem; margin-top:0.7rem; background:#f6f2f8; padding:0.5rem; border-radius:10px;">Debes iniciar sesión para registrar tu pedido y enviarlo a nuestro equipo.</p>
  </div>
</div>

<!-- ===== MODAL DE CHECKOUT / MÉTODO DE PAGO ===== -->
<div class="cart-modal" id="checkoutModal">
  <div class="cart-modal-content" style="max-width:600px;">
    <h3 style="font-family:var(--font-display); color:var(--color-primary);">
      Finalizar solicitud
      <span style="float:right; cursor:pointer; font-weight:300;" id="closeCheckout">&times;</span>
    </h3>
    <p style="font-size:0.85rem; color:var(--color-muted); margin-bottom:1.2rem;">Llena tus datos y elige cómo quieres pagar. Te confirmaremos por WhatsApp.</p>

    <!-- Resumen del pedido -->
    <div style="background:#faf8fb; border-radius:var(--radius); padding:0.8rem 1rem; margin-bottom:1.2rem; font-size:0.85rem;">
      <strong>🛒 Resumen:</strong> <span id="checkoutResumen"></span>
      <div style="margin-top:0.4rem; font-size:1rem; color:var(--color-primary); font-weight:700;">Total estimado: $<span id="checkoutTotal">0</span> MXN</div>
    </div>

    <!-- Datos de envío -->
    <div style="margin-bottom:1.2rem;">
      <h4 style="font-size:0.9rem; font-weight:600; margin-bottom:0.8rem; color:var(--color-text);">📍 Datos del cliente y del servicio</h4>
      <div style="display:flex; flex-direction:column; gap:0.6rem;">
        <input type="text" class="input" id="chkNombre" placeholder="Tu nombre completo *" value="{{ auth()->check() ? auth()->user()->name : '' }}" style="font-size:0.88rem;">
        <input type="tel" class="input" id="chkTelefono" placeholder="Teléfono / WhatsApp *" style="font-size:0.88rem;">
        <input type="text" class="input" id="chkDireccion" placeholder="Dirección del negocio o lugar del servicio *" style="font-size:0.88rem;">
        <input type="text" class="input" id="chkColonia" placeholder="Ciudad / Municipio" style="font-size:0.88rem;">
        <input type="text" class="input" id="chkFecha" placeholder="📅 Fecha preferida de inicio o visita (ej: 15 de diciembre de 2026)" style="font-size:0.88rem;">
        <input type="text" class="input" id="chkHora" placeholder="⏰ Hora preferida (ej: 11:00 am - 1:00 pm)" style="font-size:0.88rem;">
      </div>
    </div>

    <!-- Método de pago -->
    <div style="margin-bottom:1.2rem;">
      <h4 style="font-size:0.9rem; font-weight:600; margin-bottom:0.8rem; color:var(--color-text);">💳 Elige método de pago</h4>
      <div style="display:flex; flex-direction:column; gap:0.6rem;" id="metodoPagoOpciones">

        <label class="pago-opcion" data-metodo="tarjeta">
          <input type="radio" name="metodoPago" value="tarjeta" onclick="seleccionarMetodoPago('tarjeta')">
          <div class="pago-card">
            <span class="pago-icon">💳</span>
            <div>
              <strong>Tarjeta de crédito / débito</strong>
              <p>Visa, Mastercard, American Express. Pago seguro con Stripe.</p>
            </div>
          </div>
        </label>

        <label class="pago-opcion" data-metodo="transferencia">
          <input type="radio" name="metodoPago" value="transferencia" onclick="seleccionarMetodoPago('transferencia')">
          <div class="pago-card">
            <span class="pago-icon">🏦</span>
            <div>
              <strong>Transferencia / SPEI</strong>
              <p>Transferencia bancaria. Te enviamos los datos por WhatsApp.</p>
            </div>
          </div>
        </label>

        <label class="pago-opcion" data-metodo="codi">
          <input type="radio" name="metodoPago" value="codi" onclick="seleccionarMetodoPago('codi')">
          <div class="pago-card">
            <span class="pago-icon">📱</span>
            <div>
              <strong>CoDi / Clip / Mercado Pago</strong>
              <p>Pago rápido por código QR o link de cobro al instante.</p>
            </div>
          </div>
        </label>

        <label class="pago-opcion" data-metodo="oxxo">
          <input type="radio" name="metodoPago" value="oxxo" onclick="seleccionarMetodoPago('oxxo')">
          <div class="pago-card">
            <span class="pago-icon">🏪</span>
            <div>
              <strong>Pago en OXXO</strong>
              <p>Te mandamos una referencia de pago. Paga en cualquier OXXO.</p>
            </div>
          </div>
        </label>

        <label class="pago-opcion" data-metodo="contraentrega">
          <input type="radio" name="metodoPago" value="contraentrega" onclick="seleccionarMetodoPago('contraentrega')">
          <div class="pago-card">
            <span class="pago-icon">🤝</span>
            <div>
              <strong>Pago al finalizar el servicio</strong>
              <p>Pagas en efectivo al concluir el servicio. Solo zona local.</p>
            </div>
          </div>
        </label>

      </div>

      <!-- Instrucciones según método -->
      <div id="instruccionesPago" style="display:none; margin-top:0.8rem; padding:0.9rem 1rem; border-radius:var(--radius); font-size:0.83rem; line-height:1.6; border: 1.5px solid var(--color-accent); background: var(--color-accent-light);"></div>

      <!-- ===== FORMULARIO STRIPE TARJETA ===== -->
      <div id="stripeCardForm" style="display:none; margin-top:1rem;">
        <div style="background: linear-gradient(135deg, #a349a4 0%, #82377f 100%); border-radius: var(--radius-lg); padding: 1.4rem 1.6rem; margin-bottom: 1rem; color: white; position: relative; overflow: hidden;">
          <div style="position:absolute; top:-20px; right:-20px; width:100px; height:100px; background:rgba(255,255,255,0.08); border-radius:50%;"></div>
          <div style="position:absolute; bottom:-30px; right:30px; width:70px; height:70px; background:rgba(255,255,255,0.06); border-radius:50%;"></div>
          <div style="font-size:0.65rem; letter-spacing:0.15em; text-transform:uppercase; opacity:0.8; margin-bottom:0.3rem;">Pixu Solutions — Pago Seguro</div>
          <div style="font-family: var(--font-display); font-size:1.5rem; letter-spacing:0.1em; margin-bottom:1rem;" id="cardPreviewNumber">•••• •••• •••• ••••</div>
          <div style="display:flex; justify-content:space-between; align-items:flex-end; gap:0.5rem; flex-wrap:wrap;">
            <div>
              <div style="font-size:0.6rem; opacity:0.7; text-transform:uppercase; letter-spacing:0.1em;">Titular</div>
              <div style="font-size:0.85rem;" id="cardPreviewName">TU NOMBRE</div>
            </div>
            <div style="text-align:right;">
              <div style="font-size:0.6rem; opacity:0.7; text-transform:uppercase; letter-spacing:0.1em;">Vence</div>
              <div style="font-size:0.85rem;" id="cardPreviewExpiry">MM/AA</div>
            </div>
            <div style="font-size:1.5rem; opacity:0.9;">💳</div>
          </div>
        </div>

        <div style="display:flex; flex-direction:column; gap:0.8rem;">
          <div>
            <label style="font-size:0.75rem; font-weight:600; color:var(--color-muted); display:block; margin-bottom:0.4rem; text-transform:uppercase; letter-spacing:0.08em;">Nombre en la tarjeta</label>
            <input type="text" id="stripeCardName" class="input" placeholder="Como aparece en tu tarjeta" style="font-size:0.88rem;" oninput="document.getElementById('cardPreviewName').innerText = this.value.toUpperCase() || 'TU NOMBRE'">
          </div>

          <div>
            <label style="font-size:0.75rem; font-weight:600; color:var(--color-muted); display:block; margin-bottom:0.4rem; text-transform:uppercase; letter-spacing:0.08em;">Datos de la tarjeta</label>
            <div id="stripe-card-element" style="padding: 0.85rem 1.1rem; border: 1.5px solid var(--color-border); border-radius: var(--radius); background: white; transition: border-color 0.2s; font-family: var(--font-body);"></div>
            <div id="stripe-card-errors" style="color:#a349a4; font-size:0.78rem; margin-top:0.4rem; min-height:1.2rem;"></div>
          </div>

          <div style="background: #f6f2f8; border-radius: var(--radius); padding: 0.7rem 1rem; font-size: 0.75rem; color: var(--color-muted); display:flex; align-items:center; gap:0.5rem;">
            🔒 Pago 100% seguro con cifrado SSL. Stripe no almacena tu información en nuestros servidores.
          </div>

          <div style="background: var(--color-accent-light); border-radius: var(--radius); padding: 0.7rem 1rem; font-size: 0.75rem; color: var(--color-muted); border: 1px dashed var(--color-accent);">
            🧪 <strong>Modo de prueba.</strong> Usa la tarjeta <strong>4242 4242 4242 4242</strong>, cualquier fecha futura y cualquier CVC de 3 dígitos.
          </div>
        </div>

        <button class="btn btn--primary" style="width:100%; font-size:0.9rem; margin-top:1rem;" id="btnPagarStripe">
          🔐 Pagar con tarjeta
        </button>
        <div id="stripeLoadingMsg" style="display:none; text-align:center; margin-top:0.7rem; font-size:0.82rem; color:var(--color-muted);">
          ⏳ Procesando pago...
        </div>
      </div>
    </div>

    <!-- Botón final (WhatsApp) — se oculta si eligen tarjeta -->
    <button class="btn btn--primary" style="width:100%; font-size:0.9rem;" id="btnEnviarWhatsapp">
      ✅ Enviar solicitud por WhatsApp
    </button>
    <p style="font-size:0.72rem; color:var(--color-muted); margin-top:0.6rem; text-align:center;" id="whatsappHint">
      Al dar clic se guardará tu pedido en el sistema y se abrirá WhatsApp con todos los detalles.
    </p>
  </div>
</div>

<script>
  // ============================================================
  // 🎯 SERVICIOS CARGADOS DESDE LA BASE DE DATOS LARAVEL
  // ============================================================
  @php
      $formattedServices = $servicesGrouped->map(function ($items) {
          return $items->map(function ($s) {
              return [
                  'id' => $s->id,
                  'name' => $s->name,
                  'price' => (float) $s->price,
                  'desc' => $s->description,
                  'img' => asset($s->image),
              ];
          });
      });
  @endphp

  const productsData = {{ \Illuminate\Support\Js::from($formattedServices) }};

  const isAuthenticated = {{ \Illuminate\Support\Js::from(auth()->check()) }};
  const LOGIN_URL = "{{ route('login') }}";
  const ORDERS_STORE_URL = "{{ route('orders.store') }}";

  const categoryDescriptions = {
    "Diseño y Desarrollo Web": "Creación de sitios web con una interfaz y diseño que cumple con UIX. Digitalización de procesos.",
    "Cableado y Redes": "Instalación de cableado de redes con garantía de una buena conectividad.",
    "Software para Oficinas": "Sistema de gestión para la automatización de procesos diarios."
  };

  const fmt = n => Number(n).toLocaleString('es-MX');
  const WHATSAPP_URL = 'https://wa.me/5217411468601';
  const categoriesList = Object.keys(productsData);
  let cart = [];
  let currentCategory = "Todos";
  let enviandoPedido = false;

  async function guardarPedidoEnServidor(datosPedido) {
    try {
      const response = await fetch(ORDERS_STORE_URL, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "Accept": "application/json",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(datosPedido)
      });
      return await response.json();
    } catch (e) {
      console.error("Error guardando pedido en Laravel:", e);
      return null;
    }
  }

  function renderSideMenu() {
    const container = document.getElementById('sideMenuCategories');
    container.innerHTML = '';
    const allBtn = document.createElement('button');
    allBtn.className = 'side-menu-category';
    allBtn.innerHTML = '<i class="fas fa-border-all"></i> Todos los productos';
    allBtn.onclick = () => { currentCategory = "Todos"; document.getElementById('categoriaActual').innerText = "Todos los servicios"; renderProducts(); closeSideMenu(); };
    container.appendChild(allBtn);
    categoriesList.forEach(cat => {
      const btn = document.createElement('button');
      btn.className = 'side-menu-category';
      const icons = { "Diseño y Desarrollo Web": "fa-laptop-code", "Cableado y Redes": "fa-network-wired", "Software para Oficinas": "fa-desktop" };
      const icon = icons[cat] || "fa-layer-group";
      btn.innerHTML = `<i class="fas ${icon}"></i> ${cat}`;
      btn.title = categoryDescriptions[cat] || "";
      btn.onclick = () => { currentCategory = cat; document.getElementById('categoriaActual').innerText = cat; renderProducts(); closeSideMenu(); document.getElementById('catalogo').scrollIntoView({ behavior: 'smooth' }); };
      container.appendChild(btn);
    });
  }

  function renderCategories() {
    const container = document.getElementById('categoryList');
    container.innerHTML = '';
    categoriesList.forEach(cat => {
      const card = document.createElement('div');
      card.className = 'category-card';
      card.innerHTML = `
        <h4>${cat}</h4>
        <p>${categoryDescriptions[cat] || "Descubre nuestra selección especial."}</p>
      `;
      card.onclick = () => { currentCategory = cat; document.getElementById('categoriaActual').innerText = cat; renderProducts(); document.getElementById('catalogo').scrollIntoView({ behavior: 'smooth' }); };
      container.appendChild(card);
    });
  }

  function renderProducts() {
    const container = document.getElementById('productosContainer');
    let productsToShow = [];
    if (currentCategory === "Todos") {
      for (let cat in productsData) productsToShow.push(...productsData[cat].map(x => ({...x, cat})));
    } else {
      productsToShow = (productsData[currentCategory] || []).map(x => ({...x, cat: currentCategory}));
    }
    container.innerHTML = '';
    productsToShow.forEach(prod => {
      const card = document.createElement('div');
      card.className = 'product-card';
      card.innerHTML = `
        <div class="product-card__image">
          <img src="${prod.img}" alt="${prod.name}" onerror="this.src='https://placehold.co/300x240/f3e6f4/a349a4?text=Pixu+Solutions'">
          <span class="product-card__badge">✨</span>
        </div>
        <div class="product-card__body">
          <span class="product-card__tag">${prod.cat}</span>
          <h3 class="product-card__name">${prod.name}</h3>
          <p class="product-card__desc">${prod.desc}</p>
          <input type="text" class="note-input" placeholder="💬 Detalles de tu proyecto (ej: 'Oficina con 8 equipos')" id="note-${prod.id}">
          <div class="product-card__footer">
            <span class="product-card__price"><small style="font-size:0.7rem;font-weight:500;color:var(--color-muted);">Desde </small>$${fmt(prod.price)} MXN</span>
            <button class="btn btn--primary btn--sm add-to-cart" data-id="${prod.id}" data-name="${prod.name}" data-price="${prod.price}" data-img="${prod.img}">Agregar</button>
          </div>
        </div>
      `;
      container.appendChild(card);
    });
    document.querySelectorAll('.add-to-cart').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        const name = btn.dataset.name;
        const price = parseFloat(btn.dataset.price);
        const noteInput = document.getElementById(`note-${id}`);
        const note = noteInput ? noteInput.value.trim() : '';
        addToCart({ id, name, price, note: note || "Sin detalles adicionales", img: btn.dataset.img });
      });
    });
  }

  function addToCart(item) {
    cart.push({ ...item });
    updateCartUI();
    const toast = document.createElement('div');
    toast.innerText = `✨ "${item.name}" agregado`;
    toast.style.position = 'fixed'; toast.style.bottom = '80px'; toast.style.right = '20px';
    toast.style.backgroundColor = '#a349a4'; toast.style.color = 'white'; toast.style.padding = '0.7rem 1.2rem';
    toast.style.borderRadius = '40px'; toast.style.fontSize = '0.8rem'; toast.style.zIndex = '999';
    toast.style.boxShadow = '0 4px 12px rgba(0,0,0,0.2)';
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2500);
  }

  function updateCartUI() {
    const count = cart.length;
    document.getElementById('cartCountNav').innerText = count;
    document.getElementById('cartCountFloat').innerText = count;
    const total = cart.reduce((acc, i) => acc + i.price, 0);
    document.getElementById('cartTotal').innerText = fmt(total);
    const cartItemsDiv = document.getElementById('cartItemsList');
    if (cartItemsDiv) {
      cartItemsDiv.innerHTML = cart.map((item, idx) => `
        <div class="cart-item">
          <div><strong>${item.name}</strong><br><small>📝 Detalles: ${item.note}</small></div>
          <div>$${fmt(item.price)} <button style="background:none; border:none; color:#a349a4; cursor:pointer; font-size:1.1rem;" onclick="removeFromCart(${idx})">🗑️</button></div>
        </div>
      `).join('');
    }
  }
  window.removeFromCart = (idx) => { cart.splice(idx, 1); updateCartUI(); };

  // ===== STRIPE SETUP =====
  const STRIPE_PK = 'pk_test_51TX9122ILtkFSAzVhFLBk9hI6ugjRkfhfqbGgGvzkmLePh0T9ObLGyP9AnmJhWdGhqPjwkZGoZfGVektwNwuNaLY00PExa7r4i';

  let stripe = null;
  let stripeElements = null;
  let stripeCardElement = null;

  function initStripe() {
    if (stripeCardElement) {
      try { stripeCardElement.destroy(); } catch(e) {}
      stripeCardElement = null;
    }

    const container = document.getElementById('stripe-card-element');
    if (!container) return;
    container.innerHTML = '';

    try {
      if (!stripe) stripe = Stripe(STRIPE_PK);
      if (!stripeElements) {
        stripeElements = stripe.elements({
          fonts: [{ cssSrc: 'https://fonts.googleapis.com/css2?family=Jost:wght@400;500&display=swap' }]
        });
      }
      stripeCardElement = stripeElements.create('card', {
        style: {
          base: {
            color: '#221a26',
            fontFamily: "'Jost', sans-serif",
            fontSmoothing: 'antialiased',
            fontSize: '15px',
            '::placeholder': { color: '#6b6070' },
            iconColor: '#a349a4'
          },
          invalid: { color: '#a349a4', iconColor: '#a349a4' }
        },
        hidePostalCode: true
      });
      stripeCardElement.mount('#stripe-card-element');
      stripeCardElement.on('change', (event) => {
        const errDiv = document.getElementById('stripe-card-errors');
        if (errDiv) errDiv.innerText = event.error ? event.error.message : '';
        container.style.borderColor = event.error ? '#a349a4' : (event.complete ? '#4caf50' : 'var(--color-border)');
      });
    } catch(e) {
      console.error('Error al inicializar Stripe:', e);
      container.innerHTML = '<div style="color:#a349a4; font-size:0.82rem; padding:0.5rem 0;">⚠️ Error al cargar el formulario de pago. Recarga la página.</div>';
    }
  }

  const instruccionesPorMetodo = {
    transferencia: `
      🏦 <strong>Datos para transferencia SPEI:</strong><br>
      Institución: Mercado Pago W<br>
      Beneficiario: Cesar Orlando Bautista Castillo<br>
      CLABE: 7229 6901 0541 9233 01<br>
      Referencia: tu nombre completo<br>
      <em>Envíanos el comprobante por WhatsApp y confirmamos tu solicitud.</em>
    `,
    codi: `
      📱 <strong>Pago por CoDi / Mercado Pago / Clip:</strong><br>
      Al confirmar por WhatsApp te enviamos el link de pago o código QR.<br>
      Tu solicitud se procesa en cuanto recibamos la confirmación de pago.
    `,
    oxxo: `
      🏪 <strong>Pago en OXXO:</strong><br>
      Al confirmar por WhatsApp te enviaremos una referencia de pago OXXO.<br>
      Tienes 48 horas para realizar el pago. Guarda tu ticket como comprobante.
    `,
    contraentrega: `
      🤝 <strong>Pago contra entrega:</strong><br>
      Pagas en efectivo al momento de concluir el servicio.<br>
      Solo disponible en zona local. Confirmamos disponibilidad por WhatsApp.
    `
  };

  window.seleccionarMetodoPago = function(valor) {
    const instrDiv = document.getElementById('instruccionesPago');
    const stripeForm = document.getElementById('stripeCardForm');
    const whatsappBtn = document.getElementById('btnEnviarWhatsapp');
    const whatsappHint = document.getElementById('whatsappHint');

    if (valor === 'tarjeta') {
      instrDiv.style.display = 'none';
      stripeForm.style.display = 'block';
      whatsappBtn.style.display = 'none';
      whatsappHint.style.display = 'none';
      setTimeout(initStripe, 50);
    } else {
      stripeForm.style.display = 'none';
      whatsappBtn.style.display = 'block';
      whatsappHint.style.display = 'block';
      instrDiv.style.display = 'block';
      instrDiv.innerHTML = instruccionesPorMetodo[valor] || '';
    }
  };

  // ===== BOTÓN PAGAR CON STRIPE =====
  document.getElementById('btnPagarStripe').addEventListener('click', async () => {
    if (enviandoPedido) return;

    const nombre = document.getElementById('chkNombre').value.trim();
    const telefono = document.getElementById('chkTelefono').value.trim();
    const direccion = document.getElementById('chkDireccion').value.trim();
    const colonia = document.getElementById('chkColonia').value.trim();
    const fecha = document.getElementById('chkFecha').value.trim();
    const hora = document.getElementById('chkHora').value.trim();

    if (!nombre || !telefono || !direccion) {
      alert("⚠️ Por favor llena nombre, teléfono y dirección antes de pagar.");
      return;
    }
    const cardName = document.getElementById('stripeCardName').value.trim();
    if (!cardName) {
      alert("⚠️ Escribe el nombre como aparece en tu tarjeta.");
      return;
    }
    if (!stripe || !stripeCardElement) {
      alert("⚠️ Stripe no está inicializado. Verifica tu API key.");
      return;
    }

    const btn = document.getElementById('btnPagarStripe');
    const loadingMsg = document.getElementById('stripeLoadingMsg');
    enviandoPedido = true;
    btn.disabled = true;
    btn.innerText = '⏳ Procesando...';
    loadingMsg.style.display = 'block';

    try {
      const { paymentMethod, error } = await stripe.createPaymentMethod({
        type: 'card',
        card: stripeCardElement,
        billing_details: {
          name: cardName,
          phone: telefono,
          address: { line1: direccion }
        }
      });

      if (error) {
        document.getElementById('stripe-card-errors').innerText = error.message;
        return;
      }

      const total = cart.reduce((a, b) => a + b.price, 0);

      await guardarPedidoEnServidor({
        phone: telefono,
        address: direccion,
        city: colonia,
        preferred_date: fecha,
        preferred_time: hora,
        payment_method: `Tarjeta Stripe (•••• ${paymentMethod.card.last4})`,
        total: total,
        items: cart
      });

      document.getElementById('checkoutModal').style.display = 'none';

      const successModal = document.createElement('div');
      successModal.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;display:flex;align-items:center;justify-content:center;padding:1rem;';
      successModal.innerHTML = `
        <div style="background:white;border-radius:20px;padding:clamp(1.5rem,4vw,2.5rem);max-width:420px;width:100%;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,0.2);">
          <div style="font-size:3.5rem;margin-bottom:1rem;">✅</div>
          <h2 style="font-family:var(--font-display);color:var(--color-primary);font-size:1.8rem;margin-bottom:0.5rem;">¡Pago exitoso!</h2>
          <p style="color:var(--color-muted);font-size:0.88rem;margin-bottom:0.5rem;">Modo de prueba — no se realizó un cargo real y tu solicitud ya quedó guardada.</p>
          <div style="background:var(--color-pink-soft);border-radius:12px;padding:1rem;margin:1.2rem 0;font-size:0.82rem;color:var(--color-text);">
            <strong>💳 Tarjeta:</strong> •••• •••• •••• ${paymentMethod.card.last4}<br>
            <strong>💰 Total:</strong> $${fmt(total)} MXN<br>
            <strong>🆔 ID:</strong> ${paymentMethod.id.slice(0,24)}...
          </div>
          <p style="font-size:0.8rem;color:var(--color-muted);margin-bottom:1.2rem;">Nos pondremos en contacto contigo para coordinar el servicio.</p>
          <button onclick="this.closest('div[style*=fixed]').remove(); cart=[]; updateCartUI();" style="background:var(--color-primary);color:white;border:none;border-radius:12px;padding:0.8rem 2rem;font-size:0.9rem;cursor:pointer;font-family:var(--font-body);font-weight:600;">Cerrar</button>
        </div>
      `;
      document.body.appendChild(successModal);

    } catch(err) {
      console.error(err);
      alert('❌ Error al procesar el pago. Intenta de nuevo.');
    } finally {
      enviandoPedido = false;
      btn.disabled = false;
      btn.innerText = '🔐 Pagar con tarjeta';
      loadingMsg.style.display = 'none';
    }
  });

  // Abrir checkout modal desde el carrito (EXIGE SESIÓN INICIADA)
  function abrirCheckout() {
    if (!isAuthenticated) {
      alert("🔐 Por favor inicia sesión o regístrate para poder solicitar un servicio.");
      window.location.href = LOGIN_URL;
      return;
    }
    if (cart.length === 0) {
      alert("🛒 Tu carrito está vacío. Agrega algún producto.");
      return;
    }
    document.getElementById('cartModal').style.display = 'none';
    document.getElementById('checkoutResumen').innerText = cart.map(i => i.name).join(', ');
    document.getElementById('checkoutTotal').innerText = fmt(cart.reduce((a, b) => a + b.price, 0));
    document.querySelectorAll('input[name="metodoPago"]').forEach(r => r.checked = false);
    document.getElementById('instruccionesPago').style.display = 'none';
    document.getElementById('stripeCardForm').style.display = 'none';
    document.getElementById('btnEnviarWhatsapp').style.display = 'block';
    document.getElementById('whatsappHint').style.display = 'block';
    if (stripeCardElement) {
      try { stripeCardElement.destroy(); } catch(e) {}
      stripeCardElement = null;
    }
    document.getElementById('checkoutModal').style.display = 'flex';
  }

  document.getElementById('closeCheckout').onclick = () => {
    document.getElementById('checkoutModal').style.display = 'none';
  };
  window.addEventListener('click', (e) => {
    if (e.target === document.getElementById('checkoutModal'))
      document.getElementById('checkoutModal').style.display = 'none';
  });

  // Enviar pedido por WhatsApp (GUARDA EN LARAVEL + TRYTON Y ABRE WHATSAPP)
  const btnEnviarWhatsapp = document.getElementById('btnEnviarWhatsapp');
  btnEnviarWhatsapp.onclick = async () => {
    if (enviandoPedido) return;

    const nombre = document.getElementById('chkNombre').value.trim();
    const telefono = document.getElementById('chkTelefono').value.trim();
    const direccion = document.getElementById('chkDireccion').value.trim();
    const colonia = document.getElementById('chkColonia').value.trim();
    const fecha = document.getElementById('chkFecha').value.trim();
    const hora = document.getElementById('chkHora').value.trim();
    const metodoPago = document.querySelector('input[name="metodoPago"]:checked');

    if (!nombre || !telefono || !direccion) {
      alert("⚠️ Por favor llena nombre, teléfono y dirección antes de continuar.");
      return;
    }
    if (!metodoPago) {
      alert("💳 Selecciona un método de pago para continuar.");
      return;
    }

    const metodos = {
      transferencia: 'Transferencia SPEI',
      codi: 'CoDi / Mercado Pago / Clip',
      oxxo: 'Pago en OXXO',
      contraentrega: 'Pago contra entrega',
      tarjeta: 'Tarjeta (Stripe)'
    };

    const total = cart.reduce((a, b) => a + b.price, 0);

    enviandoPedido = true;
    btnEnviarWhatsapp.disabled = true;
    const textoOriginal = btnEnviarWhatsapp.innerText;
    btnEnviarWhatsapp.innerText = '⏳ Guardando solicitud...';

    try {
      await guardarPedidoEnServidor({
        phone: telefono,
        address: direccion,
        city: colonia,
        preferred_date: fecha,
        preferred_time: hora,
        payment_method: metodos[metodoPago.value],
        total: total,
        items: cart
      });

      let msg = `¡Hola Pixu Solutions! Quiero solicitar una cotización 💻\n\n`;
      msg += `👤 *Nombre:* ${nombre}\n`;
      msg += `📞 *Teléfono:* ${telefono}\n`;
      msg += `📍 *Dirección:* ${direccion}${colonia ? ', ' + colonia : ''}\n`;
      if (fecha) msg += `📅 *Fecha preferida:* ${fecha}\n`;
      if (hora) msg += `⏰ *Hora preferida:* ${hora}\n`;
      msg += `\n🛠️ *Servicios:*\n`;
      cart.forEach(item => {
        msg += `• ${item.name} — desde $${fmt(item.price)} MXN\n`;
        if (item.note && item.note !== 'Sin detalles adicionales') msg += `  📝 Detalles: ${item.note}\n`;
      });
      msg += `\n💰 *Total estimado: $${fmt(total)} MXN*\n`;
      msg += `💳 *Método de pago:* ${metodos[metodoPago.value]}\n\n`;
      msg += `Quedo atento(a) a su confirmación y cotización final. ¡Gracias!`;

      document.getElementById('checkoutModal').style.display = 'none';
      cart = [];
      updateCartUI();

      window.open(`${WHATSAPP_URL}?text=${encodeURIComponent(msg)}`, '_blank');
    } finally {
      enviandoPedido = false;
      btnEnviarWhatsapp.disabled = false;
      btnEnviarWhatsapp.innerText = textoOriginal;
    }
  };

  function finalizarPorWhatsApp() {
    abrirCheckout();
  }

  const sideMenu = document.getElementById('sideMenu');
  const overlay = document.getElementById('overlay');
  function openSideMenu() { sideMenu.classList.add('open'); overlay.classList.add('show'); }
  function closeSideMenu() { sideMenu.classList.remove('open'); overlay.classList.remove('show'); }
  document.getElementById('openMenuBtn').addEventListener('click', openSideMenu);
  document.getElementById('closeMenuBtn').addEventListener('click', closeSideMenu);
  overlay.addEventListener('click', closeSideMenu);

  const cartFloatBtn = document.getElementById('cartFloating');
  const cartModal = document.getElementById('cartModal');
  const closeModal = document.getElementById('closeCart');
  cartFloatBtn.onclick = () => { cartModal.style.display = 'flex'; updateCartUI(); };
  closeModal.onclick = () => cartModal.style.display = 'none';
  window.onclick = (e) => { if(e.target === cartModal) cartModal.style.display = 'none'; };
  document.getElementById('cartIconNav').onclick = () => { cartModal.style.display = 'flex'; updateCartUI(); };
  document.getElementById('checkoutBtnFinal').onclick = finalizarPorWhatsApp;
  document.getElementById('contactForm').addEventListener('submit', (e) => {
    e.preventDefault();
    const n = document.getElementById('cfNombre').value.trim();
    const c = document.getElementById('cfCorreo').value.trim();
    const m = document.getElementById('cfMensaje').value.trim();
    const txt = `¡Hola Pixu Solutions! Soy ${n} (${c}).\n\n${m || 'Me gustaría recibir más información sobre sus servicios.'}`;
    window.open(`${WHATSAPP_URL}?text=${encodeURIComponent(txt)}`, '_blank');
    e.target.reset();
  });

  renderSideMenu();
  renderCategories();
  currentCategory = "Todos";
  renderProducts();
</script>
</body>
</html>
```[cite: 7]



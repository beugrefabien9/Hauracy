<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hauracy Assurances | Protégez ce qui compte</title>

  <style>
    :root {
      --primary-color: #007bff;
      --secondary-color: #f9fbff;
      --text-color: #333;
      --accent-color: #0056b3;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Poppins", sans-serif;
      background-color: var(--secondary-color);
      color: var(--text-color);
      line-height: 1.6;
      overflow-x: hidden;
    }

    /* ---------- HEADER ---------- */
    header {
      background-color: var(--primary-color);
      color: white;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 15px 10%;
      position: relative;
    }

    header h1 {
      font-size: 1.6rem;
      letter-spacing: 1px;
    }

    nav {
      display: flex;
      gap: 20px;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: opacity 0.3s;
    }

    nav a:hover {
      opacity: 0.8;
    }

    /* ---------- MENU BURGER ---------- */
    .menu-toggle {
      display: none;
      flex-direction: column;
      justify-content: center;
      cursor: pointer;
    }

    .menu-toggle span {
      background: white;
      height: 3px;
      width: 25px;
      margin: 4px 0;
      border-radius: 2px;
    }

    .mobile-nav {
      display: none;
      flex-direction: column;
      background-color: var(--primary-color);
      position: absolute;
      top: 60px;
      right: 0;
      width: 100%;
      text-align: center;
      padding: 10px 0;
    }

    .mobile-nav a {
      padding: 10px;
      border-top: 1px solid rgba(255,255,255,0.2);
      color: white;
      text-decoration: none;
      display: block;
    }

    .mobile-nav.show {
      display: flex;
    }

    /* ---------- HERO ---------- */
    .hero {
      background: url('https://images.unsplash.com/photo-1581090700227-1e37b190418e?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
      color: white;
      text-align: center;
      padding: 120px 20px;
    }

    .hero h2 {
      font-size: 2.5rem;
      margin-bottom: 10px;
      text-shadow: 1px 1px 4px rgba(0,0,0,0.4);
    }

    .hero p {
      font-size: 1.2rem;
      max-width: 700px;
      margin: auto;
    }

    /* ---------- SERVICES ---------- */
    section {
      padding: 60px 10%;
      background-color: white;
      margin-bottom: 20px;
      border-radius: 12px;
    }

    section h3 {
      color: var(--primary-color);
      margin-bottom: 30px;
      font-size: 1.8rem;
      text-align: center;
    }

    .assurances {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 20px;
    }

    .card {
      background: var(--secondary-color);
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 14px rgba(0,0,0,0.1);
    }

    .card h4 {
      color: var(--accent-color);
      margin-bottom: 10px;
    }

    /* ---------- WHY ---------- */
    .why {
      background-color: var(--secondary-color);
      text-align: center;
      padding: 60px 10%;
      border-radius: 12px;
    }

    .why ul {
      list-style: none;
      padding: 0;
      line-height: 2;
      max-width: 600px;
      margin: 0 auto;
      text-align: left;
    }

    /* ---------- CONTACT ---------- */
    .contact-section {
      padding: 80px 10%;
      background: linear-gradient(to right, var(--primary-color), var(--accent-color));
      color: white;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: center;
      gap: 50px;
    }

    .contact-text {
      flex: 1;
      min-width: 300px;
    }

    .contact-text h2 {
      font-size: 2rem;
      margin-bottom: 15px;
    }

    .contact-text p {
      font-size: 1.1rem;
      opacity: 0.9;
    }

    .contact-form {
      background-color: white;
      color: var(--text-color);
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      flex: 1;
      min-width: 320px;
      max-width: 500px;
    }

    .contact-form h3 {
      color: var(--primary-color);
      margin-bottom: 20px;
      text-align: center;
    }

    .contact-form form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .contact-form input,
    .contact-form textarea {
      padding: 12px 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
      transition: 0.3s;
    }

    .contact-form input:focus,
    .contact-form textarea:focus {
      border-color: var(--primary-color);
      outline: none;
      box-shadow: 0 0 5px rgba(0, 123, 255, 0.4);
    }

    .contact-form textarea {
      resize: vertical;
      min-height: 120px;
    }

    .contact-form button {
      background-color: var(--primary-color);
      color: white;
      padding: 14px;
      font-size: 1rem;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
      font-weight: 600;
    }

    .contact-form button:hover {
      background-color: var(--accent-color);
    }

    @media (max-width: 768px) {
      .contact-section {
        flex-direction: column;
        padding: 60px 8%;
      }

      .contact-text {
        text-align: center;
      }
    }

    /* ---------- FOOTER ---------- */
    footer {
      background-color: #111;
      color: white;
      text-align: center;
      padding: 10px 0; /* Réduction de la hauteur */
      font-size: 0.8rem; /* Texte plus fin */
      letter-spacing: 0.3px;
    }

    /* ---------- RESPONSIVE DESIGN ---------- */
    @media (max-width: 900px) {
      header {
        padding: 15px 5%;
      }

      nav {
        display: none;
      }

      .menu-toggle {
        display: flex;
      }

      .hero {
        padding: 100px 30px;
      }

      .hero h2 {
        font-size: 2rem;
      }

      .hero p {
        font-size: 1rem;
      }

      section {
        padding: 40px 6%;
      }
      
    }

    @media (max-width: 500px) {
      header h1 {
        font-size: 1.3rem;
      }

      .hero {
        padding: 80px 15px;
      }

      .hero h2 {
        font-size: 1.6rem;
      }

      .card {
        padding: 20px;
      }

      footer {
        font-size: 0.75rem;
        padding: 8px 0;
      }
    }
  </style>
</head>
<body>
  <header>
    <h1>Hauracy Assurances</h1>
    <nav>
      <a href="/">Accueil</a>
      <a href="#services">Nos services</a>
      <a href="#contact">Contact</a>
    </nav>

    <div class="menu-toggle" id="menu-toggle">
      <span></span>
      <span></span>
      <span></span>
    </div>

    <div class="mobile-nav" id="mobile-nav">
      <a href="/">Accueil</a>
      <a href="#services">Nos services</a>
      <a href="#contact">Contact</a>
    </div>
  </header>

  <div class="hero">
    <h2>Protéger aujourd’hui, pour un avenir plus sûr</h2>
    <p>Auto, habitation, santé, entreprise, voyage — Hauracy Assurances veille sur vous.</p>
  </div>

  <section id="services">
    <h3>Nos Domaines d’Assurance</h3>
    <div class="assurances">
      <div class="card">
        <h4>🚗 Assurance Automobile</h4>
        <p>Protégez votre véhicule et conduisez l’esprit tranquille avec nos formules souples et personnalisées.</p>
      </div>
      <div class="card">
        <h4>🏠 Assurance Habitation</h4>
        <p>Couvrez vos biens et votre famille en cas de sinistre, avec une protection sur mesure.</p>
      </div>
      <div class="card">
        <h4>❤️ Assurance Santé</h4>
        <p>Des garanties santé fiables, adaptées à vos besoins et à votre budget.</p>
      </div>
      <div class="card">
        <h4>🧳 Assurance Voyage</h4>
        <p>Voyagez en toute sérénité avec une couverture complète contre les imprévus.</p>
      </div>
      <div class="card">
        <h4>🏢 Assurance Entreprise</h4>
        <p>Protégez votre activité, vos employés et vos biens professionnels grâce à nos solutions sur mesure.</p>
      </div>
    </div>
  </section>

  <section class="why">
    <h3>Pourquoi Choisir Hauracy Assurances ?</h3>
    <ul>
      <li>✅ Offres personnalisées selon vos besoins</li>
      <li>✅ Équipe à l’écoute et proche de vous</li>
      <li>✅ Expertise fiable et accompagnement humain</li>
      <li>✅ Tarifs transparents et compétitifs</li>
      <li>✅ Assistance disponible à tout moment</li>
    </ul>
  </section>

 <section class="contact-section" id="contact">
    <div class="contact-text">
      <h2>Contactez-nous dès aujourd’hui</h2>
      <p>Notre équipe est à votre écoute pour répondre à toutes vos questions et vous proposer une solution d’assurance adaptée à vos besoins.</p>
      <p><strong>📧 Email :</strong> contact@hauracy.com</p>
      <p><strong>📞 Téléphone :</strong> +225 0718821343</p>
    </div>

    <div class="contact-form">
      <h3>Envoyez-nous un message</h3>
      <form action="send_email.php" method="POST">
      <input type="text" name="name" placeholder="Votre nom complet" required />
      <input type="email" name="email" placeholder="Votre adresse email" required />
      <input type="tel" name="phone" placeholder="Votre numéro de téléphone" />
      <textarea name="message" placeholder="Votre message..." required></textarea>
      <button type="submit">Envoyer le message</button>
    </form>
    </div>
  </section>

  <footer>
    © 2025 Hauracy Assurances — Tous droits réservés.
  </footer>

  <script>
    // Menu burger responsive
    const toggle = document.getElementById('menu-toggle');
    const mobileNav = document.getElementById('mobile-nav');

    toggle.addEventListener('click', () => {
      mobileNav.classList.toggle('show');
    });
  </script>
</body>
</html>

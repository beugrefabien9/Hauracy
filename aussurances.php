<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hauracy Assurances | Protégez ce qui compte</title>
  <style>
    :root {
      --primary-color: #007bff;
      --secondary-color: #f5f5f5;
      --text-color: #333;
      --accent-color: #0056b3;
    }

    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background-color: var(--secondary-color);
      color: var(--text-color);
      line-height: 1.6;
    }

    header {
      background-color: var(--primary-color);
      color: white;
      padding: 20px 10%;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    header h1 {
      margin: 0;
      font-size: 1.6rem;
      letter-spacing: 1px;
    }

    nav a {
      color: white;
      text-decoration: none;
      margin-left: 20px;
      font-weight: 500;
    }

    nav a:hover {
      text-decoration: underline;
    }

    .hero {
      background: url('https://images.unsplash.com/photo-1581090700227-1e37b190418e?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
      color: white;
      text-align: center;
      padding: 100px 20px;
    }

    .hero h2 {
      font-size: 2.5rem;
      margin-bottom: 10px;
    }

    .hero p {
      font-size: 1.2rem;
    }

    section {
      padding: 60px 10%;
      background-color: white;
      margin-bottom: 20px;
      border-radius: 12px;
    }

    section h3 {
      color: var(--primary-color);
      margin-bottom: 20px;
      font-size: 1.8rem;
      text-align: center;
    }

    .assurances {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }

    .card {
      background: var(--secondary-color);
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card h4 {
      color: var(--accent-color);
      margin-bottom: 10px;
    }

    .why {
      background-color: #f9fbff;
    }

    .why ul {
      list-style: none;
      padding: 0;
      line-height: 2;
      max-width: 600px;
      margin: auto;
    }

    .contact {
      text-align: center;
      background-color: var(--primary-color);
      color: white;
      padding: 60px 20px;
      border-radius: 12px;
    }

    .contact a {
      background-color: white;
      color: var(--primary-color);
      padding: 12px 25px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: 600;
      transition: background 0.3s;
    }

    .contact a:hover {
      background-color: var(--accent-color);
      color: white;
    }

    footer {
      background-color: #111;
      color: white;
      text-align: center;
      padding: 20px;
      font-size: 0.9rem;
    }

    @media (max-width: 600px) {
      .hero h2 {
        font-size: 2rem;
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

  <section class="contact" id="contact">
    <h3>Contactez-nous dès aujourd’hui</h3>
    <p>Besoin d’un devis ou d’un conseil ? Nos conseillers sont à votre écoute.</p>
    <p>
      📧 Email : <strong>contact@hauracy.com</strong><br />
      📞 Téléphone : <strong>+225 00 00 00 00</strong>
    </p>
    <a href="mailto:contact@hauracy.com">Demander un devis</a>
  </section>

  <footer>
    © 2025 Hauracy Assurances — Tous droits réservés.
  </footer>
</body>
</html>

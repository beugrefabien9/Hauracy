<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Hauracy - Support en ligne</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Segoe UI", Roboto, Arial, sans-serif;
      background: #f8f9fa;
      color: #212529;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      text-align: center;
      padding: 20px;
    }
 .chat-btn {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: linear-gradient(135deg, #0d6efd, #00b4d8);
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    padding: 14px 24px;
    border: none;
    border-radius: 50px;
    box-shadow: 0 6px 14px rgba(0,0,0,0.2);
    cursor: pointer;
    transition: all 0.3s ease-in-out;
    z-index: 9999;
  }

  .chat-btn:hover {
    background: linear-gradient(135deg, #00b4d8, #0d6efd);
    transform: scale(1.05);
  }
    header {
      margin-bottom: 40px;
    }

    h1 {
      font-size: 2.2rem;
      color: #0d6efd;
      margin-bottom: 10px;
    }

    p {
      font-size: 1.1rem;
      color: #495057;
      max-width: 600px;
      margin: 0 auto;
    }

    .card {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
      max-width: 700px;
      width: 100%;
      margin-top: 20px;
    }

    footer {
      margin-top: 40px;
      font-size: 0.9rem;
      color: #6c757d;
    }

    @media (max-width: 600px) {
      h1 {
        font-size: 1.8rem;
      }
      .card {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>Bienvenue chez Hauracy</h1>
    <p>Votre partenaire en développement web et mobile. 
       Discutez avec nous en direct via le chat intégré.</p>
  </header>

  <div class="card">
    <p>Notre équipe est disponible pour répondre à vos questions.</p>
    <p>Utilisez le widget en bas à droite pour démarrer une conversation.</p>
  </div>

  <footer>
    &copy; 2025 Hauracy. Tous droits réservés.
  </footer>

  <!--Start of Tawk.to Script-->
  
<!-- Bouton personnalisé -->
<button class="chat-btn" onclick="Tawk_API.maximize();">💬 Discuter avec nous</button>

<!-- Script Tawk.to -->
<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/68d0a07164b9ae19220be333/1j5rnak5k';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->

<script>
  // Masquer le widget par défaut au chargement
  Tawk_API = Tawk_API || {};
  Tawk_API.onLoad = function(){
    Tawk_API.hideWidget();
  };
</script>
  <!--End of Tawk.to Script-->

</body>
</html>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="reutilisable/style.css">
  <link rel="stylesheet" href="Accueil/style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Alegreya:ital,wght@0,400..900;1,400..900&family=Parisienne&display=swap"
    rel="stylesheet" />
  <script
    src="https://kit.fontawesome.com/33caa7bc1a.js"
    crossorigin="anonymous"></script>
  <title>Sandy et Miky Design</title>
</head>

<body>
  <?php include "reutilisable/header.php" ?>
  <main>
    <img
      class="fleurblancheg1"
      src="reutilisable/images/fleurblanche_ecru.png"
      alt="fleurblanche" />
    <div class="div1">
      <div class="chapeletfaitmain">
        <h1 class="grandtitre">Chapelets Artisanaux</h1>
        <p class="grandtitretexte">
          Découvrez notre sélection de chapelets faits main pour vos priérés.
        </p>
        <a class="etsy" href="https://www.etsy.com/de/shop/SandyetMikydesign">Visitez Notre Boutique Etsy
          <i class="fa-brands fa-etsy logoetsy"></i></a>
      </div>
      <div class="photovideo">
        <div class="containervideo">
          <video
            class="croixor"
            src="Accueil/videos/presentationchapelet.mp4"
            controls></video>
        </div>
        <img
          class="croixargent"
          src="Accueil/images/chapelet-croix-argent.png"
          alt="chapelet" />
      </div>
    </div>
    <img
      class="fleurblanched1"
      src="reutilisable/images/fleurblanche_ecru.png"
      alt="fleurblanche" />
    <section class="section1">
      <article>
        <img
          class="imgarticle"
          src="Accueil/images/chapelet-classique.png"
          alt="chapelet" />
        <h4>Chapelets Classiques</h4>
        <p>Elégance intemporelle</p>
        <a class="etsy" href="https://www.etsy.com/de/shop/SandyetMikydesign?section_id=56098454">Découvrez</a>
      </article>
      <article>
        <img
          class="imgarticle"
          src="Accueil/images/chapelet-personnalise.png"
          alt="chapelet" />
        <h4>Chapelets Personnalisés</h4>
        <p>Modèles uniques</p>
        <a class="etsy" href="https://www.etsy.com/de/shop/SandyetMikydesign?section_id=53833674">Découvrez</a>
      </article>
      <article>
        <img class="imgarticle" src="Accueil/images/dizainier.png" alt="chapelet" />
        <h4>Dizainiers Classiques</h4>
        <p>Petits Modèles</p>
        <a class="etsy" href="https://www.etsy.com/de/shop/SandyetMikydesign?section_id=50426340">Découvrez</a>
      </article>
    </section>
    <img class="aureole1" src="reutilisable/images/aureole_ivoire.jpg" alt="chapelet artisanal">
    <section id="section2">
      <p class="notemoyenne">
        🌟 Note moyenne : 5 / 5 basée sur les avis clients ! 🌟
      </p>
      <section class="carousel">
        <button class="fgauche">
          <i class="fa-solid fa-circle-arrow-left fa-3x"></i>
        </button>
        <img
          src="Accueil/avis clients/avis-cecilia.png"
          alt="chapelet artisanal"
          class="carousel-image move0to5 carousel-image-0 carousel-image-opacity" />
        <img
          src="Accueil/avis clients/avis-clotilde.png"
          alt="chapelet artisanal"
          class="carousel-image move1to0 carousel-image-1 carousel-image-opacity" />
        <img
          src="Accueil/avis clients/avis-emilie.png"
          alt="chapelet artisanal"
          class="carousel-image move2to1 carousel-image-2" />
        <img
          src="Accueil/avis clients/avis-ilona.png"
          alt="chapelet artisanal"
          class="carousel-image move3to2 carousel-image-3 carousel-image-opacity" />
        <img
          src="Accueil/avis clients/avis-petit.png"
          alt="chapelet artisanal"
          class="carousel-image move4to3 carousel-image-4 carousel-image-opacity" />
        <img
          src="Accueil/avis clients/avis-stefanie.png"
          alt="chapelet artisanal"
          class="carousel-image move5to4 carousel-image-5 carousel-image-opacity" />
        <button class="fdroite">
          <i class="fa-solid fa-circle-arrow-right fa-3x"></i>
        </button>
      </section>
    </section>
    <img
      class="fleurblancheg2"
      src="reutilisable/images/fleurblanche_ecru.png"
      alt="fleurblanche" />
    <div class="div2">
      <h2 class="goetsy">Prêt à acheter votre chapelet ?</h2>
      <p class="visite">
        Visitez notre boutique <a href="https://www.etsy.com/de/shop/SandyetMikydesign" class="goetsy2">Etsy</a> et découvrez
        tous nos modèles.
      </p>
      <a class="etsy" href="https://www.etsy.com/de/shop/SandyetMikydesign">Aller sur Etsy <i class="fa-brands fa-etsy logoetsy"></i></a>
    </div>
    <img
      class="fleurblanched2"
      src="reutilisable/images/fleurblanche_ecru.png"
      alt="fleurblanche" />
  </main>
  <?php include "reutilisable/footer.php" ?>
  <script src="reutilisable/script.js"></script>
</body>

</html>
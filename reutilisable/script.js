class Carousel {
  // Le Constructeur initialise le carousel
  constructor(container) {
    // obtient les elements de l'image, créer une boucle avec container.querySelector
    this.img = [];
for (let i = 0; i < 6; i++) {
  this.img[i] = container.querySelector(".carousel-image-" + i);
}
    // Creer un tableau avec les classes d'animation
    this.animForward = [
      "move0to5",
      "move1to0",
      "move2to1",
      "move3to2",
      "move4to3",
      "move5to4",
    ];
    this.animBackward = [
      "move0to1",
      "move1to2",
      "move2to3",
      "move3to4",
      "move4to5",
      "move5to0",
    ];
    // Reinitialise le carousel
    this.reset();

//Lie les boutons au carousel, chaque carousel gère ses proprent boutons
container.querySelector(".fdroite").addEventListener("click", () => {
  this.previous();
});
container.querySelector(".fgauche").addEventListener("click", () => {
  this.next();
});

  }

  // Defini l'image
  setImage(pos, src) {
    this.img[(pos + this.currentImage + 4) % 6].src = src;
  }

  // Cacher une image a la position donne
  hideImage(pos) {
    this.img[(pos + this.currentImage + 4) % 6].style.visibility = "hidden";
  }

  // Afficher une image a la position donne
  showImage(pos) {
    this.img[(pos + this.currentImage + 4) % 6].style.visibility = "visible";
  }

  // Reset supprime toute les animations et remet l'image 2 par defaut au milieu
  reset() {
    // Supprimer les animations
    this.img.forEach((image) => {
      this.animForward.forEach((animation) => {
        image.classList.remove(animation);
      });
      this.animBackward.forEach((animation) => {
        image.classList.remove(animation);
      });
    });
    this.currentImage = 2;
  }

  // Anime une image vers l'avant, si nextImage est defini, remplacer l'image cache ( a la position 5 ) par la nouvelle image
  next(nextImage) {
    // Defini la nouvelle image si c'est requis
    if (nextImage !== undefined) this.setImage(5, nextImage);
    //  Anime
    this.img.forEach((image, i) => {
      // Supprime les animations
      this.animForward.forEach((animation) => {
        image.classList.remove(animation);
      });
      this.animBackward.forEach((animation) => {
        image.classList.remove(animation);
      });
      // Anime vers l'image suivante
      image.classList.add(this.animForward[(-this.currentImage + i + 8) % 6]);
    });
    // Augmente l'index vers l'image suivante
    this.currentImage = (this.currentImage + 1) % 6;
  }
  previous(previousImage) {
    if (previousImage !== undefined) this.setImage(5, previousImage);
    this.img.forEach((image, i) => {
      this.animBackward.forEach((animation) => {
        image.classList.remove(animation);
      });
      this.animForward.forEach((animation) => {
        image.classList.remove(animation);
      });
      image.classList.add(this.animBackward[(-this.currentImage + i + 8) % 6]);
    });
    this.currentImage = (this.currentImage + 5) % 6;
  }
}
//créer un carousel pour chaque section carousel trouvée
document.querySelectorAll(".carousel").forEach((container) => {
  new Carousel(container);
}
)
const nav = document.querySelector("nav")
const burger = document.querySelector(".burger")
burger.addEventListener("click", function() {nav.classList.toggle("deroule") });
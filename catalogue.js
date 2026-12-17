(function () {
  const articlesDeBase = [
    { id: "sac-elegant", nom: "Sac élégant", prix: 15000, image: "Sac1.jpg", anciensNoms: ["Sac_Elegant"] },
    { id: "sac-cuir", nom: "Sac en cuir", prix: 15000, image: "Sac2.jpg", anciensNoms: ["Sac_cuire"] },
    { id: "sac-ancestral-vert", nom: "Sac ancestral vert", prix: 15000, image: "Sac3.jpg", anciensNoms: ["Sac_Ancestrale vert"] },
    { id: "ensemble-tailleur-rose", nom: "Ensemble tailleur rose", prix: 18000, image: "Vetement1.jpg", anciensNoms: ["Ensemble_tailleur_Rose"] },
    { id: "robe-longue-marron", nom: "Robe longue marron", prix: 15000, image: "Vetement2.jpg", anciensNoms: ["Robe_longue_Marron"] },
    { id: "robe-courte-verte", nom: "Robe courte verte", prix: 15000, image: "Vetement3.jpg", anciensNoms: ["Robe_Courte_Verte"] }
  ];
  function lireJSON(cle, defaut) {
    try {
      const valeur = localStorage.getItem(cle);
      return valeur === null ? defaut : JSON.parse(valeur);
    } catch (erreur) { return defaut; }
  }
  function lireArticles() {
    const articles = lireJSON("articlesBoutique", articlesDeBase);
    if (!Array.isArray(articles)) return articlesDeBase.slice();
    return articles.filter(function (article) {
      return article && article.id && article.nom && Number(article.prix) > 0 && article.image;
    });
  }
  function enregistrerArticles(articles) {
    localStorage.setItem("articlesBoutique", JSON.stringify(articles));
  }
  function lireCommandes() {
    const commandes = lireJSON("commandes", []);
    return Array.isArray(commandes) ? commandes : [];
  }
  function ajouterCommande(commande) {
    const commandes = lireCommandes();
    commandes.unshift(commande);
    localStorage.setItem("commandes", JSON.stringify(commandes));
  }
  window.AwaData = {
    articlesDeBase: articlesDeBase,
    lireArticles: lireArticles,
    enregistrerArticles: enregistrerArticles,
    lireCommandes: lireCommandes,
    ajouterCommande: ajouterCommande
  };
})();
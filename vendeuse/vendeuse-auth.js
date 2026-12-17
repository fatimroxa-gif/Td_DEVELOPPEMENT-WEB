(function () {
  const CLE_SESSION = "awaVendeuseConnectee";
  const IDENTIFIANT_DEMO = "awa";
  const MOT_DE_PASSE_DEMO = "awa2026";
  window.AwaVendeuse = {
    connecter: function (identifiant, motDePasse) {
      if (identifiant !== IDENTIFIANT_DEMO || motDePasse !== MOT_DE_PASSE_DEMO) return false;
      sessionStorage.setItem(CLE_SESSION, "oui");
      return true;
    },
    exigerConnexion: function () {
      if (sessionStorage.getItem(CLE_SESSION) === "oui") return true;
      window.location.replace("connexion.html");
      return false;
    },
    deconnecter: function () {
      sessionStorage.removeItem(CLE_SESSION);
      window.location.href = "connexion.html";
    }
  };
})();
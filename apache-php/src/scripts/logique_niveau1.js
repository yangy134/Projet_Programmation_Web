let map = interface.map;

map.on("click", function (evt) {

  map.forEachFeatureAtPixel(evt.pixel, function (feature) {
    let json = feature.get("jason");

    // Si jamais l'item est récupérable on le place dans l'inventaire 
    if (json != null && json.type == "recuperable") {
      interface.unplot_item(feature);
      interface.placer_dans_inventaire(feature);
      if (json.name=='disqueuse' && interface.objectif.startsWith('Acheter')){
        interface.addScore(50);
        interface.dialogTxt = "Oui bon 2€ c'était pas suffisant... bravo tu as bien l'âme d'un voleur\nMaintenant il faut aller mettre le camion à la fenêtre de la galerie d'Apollon (Une belle vitre du côté de la Seine au Louvre)";
        document.getElementById("dialog").showModal();
        interface.set_objectif("Placer le camion à la vitre de la galerie d'Apollon (côté Seine au Louvre)");
      } 
    } 

    // Si c'est un code, quand on lique dessus on affiche le code
    else if (json != null && json.type == "code") {
      interface.addScore(50);
      console.log(json.valeur);
      interface.dialogTxt = 'Voici le code du garage : '+json.valeur+"\nRetrouve le camion à l'Ouest de la Grande Brûlée"
      document.getElementById("dialog").showModal();
      interface.set_objectif("Récupère le camion à l'Ouest de la Grande Brûlée");
    }

    // Si c'est un item_bloque (par un code)
    else if (json != null && json.type == "bloque") {
      let code = prompt('Code : ');
      if (code==json.valeur) {
        interface.addScore(50);
        interface.unplot_item(feature);
        interface.placer_dans_inventaire(feature);
        
        if (interface.IsInInventaire('disqueuse')){
          interface.dialogTxt = "Bravo !!! Tu as un booo camion\nOh et tu as déjà trouvé la disqueuse parfait !!!\n Maintenant il faut aller mettre le camion à la fenêtre de la galerie d'Apollon (Une belle vitre du côté de la Seine au Louvre)";
          document.getElementById("dialog").showModal();
          interface.set_objectif("Placer le camion à la vitre de la galerie d'Apollon (côté Seine au Louvre)");
        } else {
          interface.dialogTxt = "Bravo !!! Tu as un booo camion\nPar contre il te faudrait de quoi casser la vitre, tiens 2€ va acheter une disqueuse à Brico Repo.\nJ'ai entendu dire qu'il y en avait un au nord d'un musée d'art moderne à l'architecture... douteuse";
          document.getElementById("dialog").showModal();
          interface.set_objectif("Acheter une disqueuse à Brico Repo au 'nord d'un musée d'art moderne à l'architecture... douteuse'");
        }
      } else {
        interface.addScore(-25);
        interface.dialogTxt = 'Nope';
        document.getElementById("dialog").showModal();
      }
    }

    // Si on est sur la vitre et qu'il faut placer le camion et qu'on a sélectionné le camion 
    else if (json != null && json.name == "vitre" && interface.selectedItem=='monte_charge' && interface.IsInInventaire('disqueuse')) {
        interface.addScore(50);
        interface.retirer_de_inventaire('monte_charge');
        interface.dialogTxt = 'Il faut casser la vitre avec la disqueuse maintenant, VIIIIITE';
        document.getElementById("dialog").showModal(); 
        interface.set_objectif('Briser la vitre avec la disqueuse');
    }

    // Si on est sur la vitre et qu'il faut placer la disqueuse
    else if (json != null && json.name == "vitre" && interface.selectedItem=='disqueuse' && interface.get_objectif()=='Briser la vitre avec la disqueuse') {
        interface.addScore(50);
        interface.retirer_de_inventaire('disqueuse');
        interface.map.addLayer(interface.ItemFinal);
        interface.dialogTxt = 'Récupère le joyaux VIIIIIIIITE !!!!!';
        document.getElementById("dialog").showModal();
        interface.set_objectif('Voler les joyaux');
    }

    // Si on est sur les joyaux alors c'est gagné
    else if (json != null && json.name == "joyaux") {
        interface.addScore(100);
        interface.dialogTxt = 'Gagné !!!';
        // On commence par récupérer le temps
        let tmp = interface.sec;
        // On regarde si le joueur a trouvé la solution en moins de 2 minutes
        if (tmp<120){
          // Si oui, moins il a mis de temps plus il a de points
          interface.addScore((120 - tmp)*4);
          // Sinon il a pas de bonus de temps
        }
        document.getElementById("dialog").showModal();
        window.location.replace("http://localhost:1234/score_nv1?score=" + encodeURIComponent(interface.score));
    }

  });
});
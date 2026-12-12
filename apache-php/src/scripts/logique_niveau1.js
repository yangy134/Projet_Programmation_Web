let map = interface.map;

map.on("click", function (evt) {

  map.forEachFeatureAtPixel(evt.pixel, function (feature) {
    let json = feature.get("jason");

    // Si jamais l'item est récupérable on le place dans l'inventaire 
    if (json != null && json.type == "recuperable") {
      interface.unplot_item(feature);
      interface.placer_dans_inventaire(feature);
      if (json.name=='disqueuse' && interface.objectif.startsWith('Acheter')){
        alert("Oui bon 2€ c'était pas suffisant... bravo tu as bien l'âme d'un voleur\nMaintenant il faut aller mettre le camion à la fenêtre de la galerie d'Apollon (Une belle vitre du côté de la Seine au Louvre)");
        interface.set_objectif("Placer le camion à la vitre de la galerie d'Apollon (côté Seine au Louvre)");
      } 
    } 

    // Si c'est un code, quand on lique dessus on affiche le code
    else if (json != null && json.type == "code") {
      alert('Voici le code du garage : '+json.valeur+"\nRetrouve le camion à l'Ouest de la Grande Brûlée");
      interface.set_objectif("Récupère le camion à l'Ouest de la Grande Brûlée");
    }

    // Si c'est un item_bloque (par un code)
    else if (json != null && json.type == "bloque") {
      let code = prompt('Code : ');
      if (code==json.valeur) {
        interface.unplot_item(feature);
        interface.placer_dans_inventaire(feature);
        
        if (interface.IsInInventaire('disqueuse')){
          alert("Bravo !!! Tu as un booo camion\nOh et tu as déjà trouvé la disqueuse parfait !!!\n Maintenant il faut aller mettre le camion à la fenêtre de la galerie d'Apollon (Une belle vitre du côté de la Seine au Louvre)");
          interface.set_objectif("Placer le camion à la vitre de la galerie d'Apollon (côté Seine au Louvre)");
        } else {
          alert("Bravo !!! Tu as un booo camion\nPar contre il te faudrait de quoi casser la vitre, tiens 2€ va acheter une disqueuse à Brico Repo.\nJ'ai entendu dire qu'il y en avait un au nord d'un musée d'art moderne à l'architecture... douteuse");
          interface.set_objectif("Acheter une disqueuse à Brico Repo au 'nord d'un musée d'art moderne à l'architecture... douteuse'");
        }
      } else {
        alert('Nope');
      }
    }

    // Si on est sur la vitre et qu'il faut placer le camion et qu'on a sélectionné le camion 
    else if (json != null && json.name == "vitre" && interface.selectedItem=='monte_charge' && interface.IsInInventaire('disqueuse')) {
        interface.retirer_de_inventaire('monte_charge');
        alert('Il faut casser la vitre avec la disqueuse maintenant, VIIIIITE');
        interface.set_objectif('Briser la vitre avec la disqueuse');
    }

    // Si on est sur la vitre et qu'il faut placer la disqueuse
    else if (json != null && json.name == "vitre" && interface.selectedItem=='disqueuse' && interface.get_objectif()=='Briser la vitre avec la disqueuse') {
        interface.retirer_de_inventaire('disqueuse');
        interface.map.addLayer(interface.ItemFinal);
        alert('Récupère le joyaux VIIIIIIIITE !!!!!');
        interface.set_objectif('Voler les joyaux');
    }

    // Si on est sur les joyaux alors c'est gagné
    else if (json != null && json.name == "joyaux") {
        alert('Gagné !!!!');
        window.location.replace("http://localhost:1234");
    }
  });
});

function mesurerTemps() {
    let minutes = String(Math.floor(interface.sec / 60));
    let seconds = String(interface.sec - minutes * 60);
    minutes = minutes.length == 1 ? '0' + minutes : minutes;
    seconds = seconds.length == 1 ? '0' + seconds : seconds;
    interface.duree = minutes + ':' + seconds;
    interface.sec += 1;
}

setInterval(mesurerTemps,1000)
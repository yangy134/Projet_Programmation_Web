let map = interface.map;

map.on("click", function (evt) {
  console.log(map.getView().getZoom());
  map.forEachFeatureAtPixel(evt.pixel, function (feature) {
    let json = feature.get("jason");
    // Si jamais l'item est récupérable on le place dans l'inventaire 
    if (json != null && json.type == "item_libre") {
      interface.unplot_item(feature);
      interface.placer_dans_inventaire(feature);
    } 
    // Si c'est un code, quand on lique dessus on affiche le code
    else if (json != null && json.type == "code") {
      console.log(json.valeur);
      alert('Voici le code du garage : '+json.valeur);
    }
    // Si c'est un item_bloque (par un code)
    else if (json != null && json.type == "item_bloque") {
      let code = prompt('Quel est le code du garage pour accéder au camion ? : ');
      if (code==json.valeur) {
        interface.unplot_item(feature);
        interface.placer_dans_inventaire(feature);
      }
    }
  });
});
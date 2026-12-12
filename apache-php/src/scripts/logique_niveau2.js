

map.on("click", function (evt) {

  map.forEachFeatureAtPixel(evt.pixel, function (feature) {
    let json = feature.get("jason");

    // Si jamais l'item est récupérable on le place dans l'inventaire 
    if (json != null && json.type == "recuperable") {
      interface.unplot_item(feature);
      interface.placer_dans_inventaire(feature);
    } 

    // Si c'est un item_bloque (par un code)
    else if (json != null && json.type == "bloque") {
      let code = prompt('Code : ');
      if (code==json.valeur) {
        interface.unplot_item(feature);
        interface.placer_dans_inventaire(feature);
      } else {
        alert('Nope');
      }
    }
  });
});



function debug() {
  console.log(map.getView().getZoom());
  console.log(map.getView().getCenter());
  console.log('---------------------');
}


setInterval(debug,500);




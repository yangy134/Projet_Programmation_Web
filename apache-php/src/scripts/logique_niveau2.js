let map = interface.map;

map.on("click", function (evt) {

  map.forEachFeatureAtPixel(evt.pixel, function (feature) {
    let json = feature.get("jason");

    if (json != null && json.type == "recuperable") {
      interface.unplot_item(feature);
      interface.placer_dans_inventaire(feature);
    } 




  });
});


// Ajout du fond de carte avec les régions
let sourceRegions = new ol.source.TileWMS({
  url: "http://localhost:8080/geoserver/wms",
  params: { LAYERS: "contours_reg", TILED: true },
  crossOrigin: "anonymous",
});

let layerRegions = new ol.layer.Tile({
  source: sourceRegions,
});

interface.map.addLayer(layerRegions);


// CLiquer sur m et p pour zoom précisemment (m et p)
document.addEventListener('keydown', (evt) => {
  if (evt.key=='p') {
    map.getView().setZoom(map.getView().getZoom() + 0.05);
  };
  if (evt.key=='m') {
    map.getView().setZoom(map.getView().getZoom() - 0.05);
  };
}, true)




// Logique pour la gestion de la carte de correze

function checkView() {
  let zoom = map.getView().getZoom();
  let pos = map.getView().getCenter();
  
  let conditionZoom = (zoom > 8.447) && (zoom < 8.647);
  let conditionPos0 = (pos[0] > 207537.6765558615 && pos[0] < 214233.11435885145);
  let conditionPos1 = (pos[1] > 5672221.975110241 && pos[1] < 5677662.018325168);
  if (conditionZoom && conditionPos0 && conditionPos1) {
    map.getView().animate({
      zoom: 8.547237106663705,
      center: [210813.7694341961, 5675143.054410767],
      duration: 50,
    });
  };
}
207537.6765558615
function checkSelectedItem() {
  if (interface.selectedItem=='carte_indice') {
    checkView();
  }
}
setInterval(checkSelectedItem,100)







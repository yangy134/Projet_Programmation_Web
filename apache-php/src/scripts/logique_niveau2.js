let map = interface.map;
let markerMusee = null;

map.on("click", function (evt) {

  map.forEachFeatureAtPixel(evt.pixel, function (feature) {
    let json = feature.get("jason");

    if (json != null && json.type == "recuperable") {
      interface.unplot_item(feature);
      interface.placer_dans_inventaire(feature);

      if (json.name == 'carte_indice') {
        interface.dialogTxt = 'Voici une drôle de carte, regarde là et trouve à quoi correspond ce point. Je te conseille de prendre du recul'
        document.getElementById("dialog").showModal();
        interface.set_objectif('Trouver à quoi correspond la carte: prendre du recul (utilise p et m pour le zoom précis)');
      }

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
    map.getView().setZoom(map.getView().getZoom() + 0.02);
  };
  if (evt.key=='m') {
    map.getView().setZoom(map.getView().getZoom() - 0.02);
  };
}, true)




// Logique pour la gestion de la carte de correze

function checkView() {
  let zoom = map.getView().getZoom();
  let pos = map.getView().getCenter();
  
  let conditionZoom = (zoom > 8.442) && (zoom < 8.65);
  let conditionPos0 = (pos[0] > 205537.6765558615 && pos[0] < 215233.11435885145);
  let conditionPos1 = (pos[1] > 5670221.975110241 && pos[1] < 5680662.018325168);
  if (conditionZoom && conditionPos0 && conditionPos1) {
    map.getView().animate({
      zoom: 8.547237106663705,
      center: [210813.7694341961, 5675143.054410767],
      duration: 50,
    });
    let position=[1.9399892620647325,45.40807078599331];
    let feature = new ol.Feature(
      new ol.geom.Point(ol.proj.fromLonLat(position)),
    );
    if (markerMusee==null) {
      markerMusee = new ol.layer.Vector({
        source: new ol.source.Vector({
          features: [feature],
        }),
        style: new ol.style.Style({
          image: new ol.style.Circle({
            radius: 10,
            fill: new ol.style.Fill({
              color: 'red',
            }),
            stroke: new ol.style.Stroke({
              width: 1,
              color: 'blue',
            }),
          }),
        }),
        maxZoom: 19,
      })
      map.addLayer(markerMusee);
    }
  };
}
207537.6765558615
function checkSelectedItem() {
  if (interface.selectedItem=='carte_indice') {
    checkView();
  }
}
setInterval(checkSelectedItem,100)
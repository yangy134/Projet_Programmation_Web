let map = interface.map;

map.on("click", function (evt) {

  map.forEachFeatureAtPixel(evt.pixel, function (feature) {
    let json = feature.get("jason");
  });
});
let gestion_item = Vue.createApp({
    data() {
        return {
            inventaire: [],
            initialisation: false,
            selectedIndex: null,
            selectedItem: null,
        };
    },

    methods: {
        plot_item() {
            if (!this.initialisation) {
            console.log('bonjour');
            fetch("/api/objets")
            .then(function (resultHTTP) {
                console.log('au revoir');
                return resultHTTP.json();
            })
            .then(function (results) {
                results.forEach((result) => {
                    let position = [result.lat, result.long];
                    let maFeature = new ol.Feature(
                        new ol.geom.Point(ol.proj.fromLonLat(position)),
                    );
                    maFeature.set("jason", result);
                    let marker = new ol.layer.Vector({
                        source: new ol.source.Vector({
                            features: [maFeature],
                        }),
                        style: new ol.style.Style({
                            image: new ol.style.Icon({
                                src: result.path,
                                anchor: [0.5, 0.5],
                                scale: 0.2,
                            }),
                        }),
                        minZoom: 15,
                    });
                    console.log('haha');
                    interface.$data.myItems.getLayers().push(marker);
                });
            });
            this.initialisation = true;
            }
        },
    },
}).mount("#inventaire");
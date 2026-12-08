// Création de l'app qui gère l'interface 
let interface = Vue.createApp({
  data () {
    return {
      zoom : 13,
      initialisation: false,
      Items : false,
    };
  },

  // Si l'app est crée
  mounted() {
    // On crée la carte
    this.initCarte();
  },

  // Avant de quitter l'app on efface la carte
  beforeUnmount() {
    if (this.map) this.map.setTarget(null)
  },

  methods: {
    // --------------------------
    // Initialisation de la carte
    // --------------------------
    initCarte() {

      // Première position d'affichage et de zoom de la carte
      let firstView = new ol.View({
        center: ol.proj.fromLonLat([2.35, 48.85]),
        zoom: 13,
      });

      // Le layer du fond de la carte 
      let fondCarte = new ol.layer.Tile({
        source: new ol.source.XYZ({
        url: "https://tile.openstreetmap.org/{z}/{x}/{y}.png",
        maxZoom: 19,
        attribution:
          '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        }),
      });

      // --------------------
      // Création de la carte
      // --------------------
      this.map = new ol.Map({
        // On dit sur quoi sera branché la carte 
        // this.$refs permet de récupérer les balises html marquées avec ref dans l'app, on veut ici la carte
        // La target c'est ce sur quoi va être la carte dans le html
        target: this.$refs.carte,
        // On ajoute notre fond de carte à la liste des layers
        layers: [fondCarte],
        // On initie la position sur la carte
        view: firstView,
      });

      // Création du layer group des items
      this.myItems = new ol.layer.Group({
        name: "items",
        layers: [],
      });
      // Ajout aux layers de la carte
      this.map.addLayer(this.myItems);
      this.Items = this.myItems;
    },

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
            this.myItems.getLayers().push(marker);
          });
        });
        this.initialisation = true;
      }
    },

  },


}).mount("#interface");

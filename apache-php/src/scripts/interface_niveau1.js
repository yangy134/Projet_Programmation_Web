// Création de l'app qui gère l'interface 
let interface = Vue.createApp({
  data () {
    return {
      zoom : 13,
      initialisation: false,
      inventaire: [],
      selectedIndex: null,
      selectedItem: null,
      objectif: '',
      quete: '',
      score_malus: null,
      duree: '...',
      sec: 0,
      is_heatmap: false,
      dialogTxt: '...',
      score: 0,
    };
  },

  // Si l'app est crée
  mounted() {
    // On crée la carte
    this.initCarte();
    this.plot_item();
    let quete = 'Voler les joyaux de la couronne'
    this.set_quete(quete);
    let objectif = 'Retrouve le complice qui a le code du garage à la fontaine de Châtelet-Les Halles'
    this.set_objectif(objectif);
  },

  // Avant de quitter l'app on efface la carte
  beforeUnmount() {
    if (this.map) this.map.setTarget(null)
  },

  methods: {
    set_quete(quete) {
      this.quete = quete;
    },

    get_quete() {
      return this.quete;
    },

    set_objectif(obj) {
      this.objectif = obj;
    },

    get_objectif() {
      return this.objectif;
    },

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
        controls: [],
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
      this.ItemFinal = new ol.layer.Group({
        name: "itemFinal",
        layers: [],
      });
      this.map.addLayer(this.myItems);

      this.heatmapLayer = new ol.layer.Tile({
        source : new ol.source.TileWMS({
          url : 'http://localhost:8080/geoserver/wms',
          params: {
            LAYERS: 'projetweb:objets',
            CQL_FILTER: "niveau==1",
          },
        }),
      });
    },

    plot_item() {
      if (!this.initialisation) {
        fetch("/api/objets/niveau1")
        .then((resultHTTP) =>{
          return resultHTTP.json();
        })
        .then((results) => {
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
              minZoom: result.minzoom,
            });
            // On ajoute les layers des items à la carte sauf si c'est un itam final, sinon on le met dans le layerGroup itemFinal
            if (result.type=='cache') {
              this.ItemFinal.getLayers().push(marker);
            } else {
              this.myItems.getLayers().push(marker);
            } 
          });
        });
        
        this.initialisation = true;

      }
    },

    unplot_item(feature) {
      this.myItems
        .getLayers()
        .getArray()
        .forEach((layer) => {
          if (layer.getSource().getFeatures()[0] == feature) {
            this.myItems.getLayers().remove(layer);
          }
        });
    },

    placer_dans_inventaire(feature) {
      this.inventaire.push(feature);
    },

    retirer_de_inventaire(name) {
      if (this.IsInInventaire(name)){
        let new_inventaire = [];
        this.inventaire.forEach(element => {
          if (element.get("jason").name==name) {
            this.selectedItem = name == this.selectedItem ? null : this.selectedItem;
            this.selectedIndex = this.selectedItem == null ? null : this.selectedIndex;
          } else {
            new_inventaire.push(element);
          }
          this.inventaire = new_inventaire;
        });
      };
    },

    get_inventaire() {
      let my_inventaire = this.inventaire.slice();
      if (this.inventaire.length < 4) {
        for (let i = this.inventaire.length; i < 4; i++) {
          my_inventaire.push(null);
        }
      }
      return my_inventaire;
    },

    selectItem(i) {
      if (this.get_inventaire()[i] === null) return; // slot vide : on ignore
        this.selectedIndex = this.selectedIndex === i ? null : i;
        this.selectedItem = this.selectedItem === this.inventaire[i].get("jason").name ? null : this.inventaire[i].get("jason").name;
    },

    IsInInventaire(name) {
      return this.inventaire.some(element => element != null && element.get("jason").name==name);
    },

    HeatMap() {
      if (this.is_heatmap==false) {
        console.log('Affiche la heatmap');
        this.map.addLayer(this.heatmapLayer);
        this.is_heatmap = true;
      } else {
        console.log('Enleve la heatmap');
        this.map.removeLayer(this.heatmapLayer);
        this.is_heatmap = false;
      }
    },    

    play() {
      console.log('...');
      const divCarte = document.querySelector("#carte");
      divCarte.style.display = "";
      const divTxt = document.querySelector("#txt_histoire");
      divCarte.style.display = "none";
    },

    getScore() {
      return this.score;
    },

    addScore(ds) {
      this.score+=ds;
    },

  },
}).mount("#interface");


function mesurerTemps() {
  if (document.getElementById('carte').style.display == 'block'){
    let minutes = String(Math.floor(interface.sec / 60));
    let seconds = String(interface.sec - minutes * 60);
    minutes = minutes.length == 1 ? '0' + minutes : minutes;
    seconds = seconds.length == 1 ? '0' + seconds : seconds;
    interface.duree = minutes + ':' + seconds;
    interface.sec += 1;
  };
};


setInterval(mesurerTemps,1000);


document.getElementById('play').addEventListener('click', () => {
  document.getElementById('txt_histoire').style.display = 'none';
  document.getElementById('carte').style.display = 'block';
})
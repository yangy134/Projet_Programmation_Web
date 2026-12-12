<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GamePage</title>
    <link rel="stylesheet" href="assets/style_niveauN.css">
    <link rel="stylesheet" href="assets/style_niveau2.css">
    <link rel="stylesheet" 
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
          crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""></script>
    <script src="https://cdn.jsdelivr.net/npm/vue"></script>
    <link rel="stylesheet" href="https://unpkg.com/ol/ol.css">
    <script src="https://unpkg.com/ol/dist/ol.js"></script>
    
</head>
<body>

    <div id="interface">

        <div id="carte" ref="carte">
            <div id="nav">
                <img id="pause" src="images/pause.png" alt="">
                <p id="temps">{{duree}}</p>
            </div>
            <img id="carte19" src="images/carte19.png" alt="">
            
        </div>

        <div id="inventaire">
            
            <div v-for="(item, i) in get_inventaire()"
                class="item"
                :class="{ selected: selectedIndex === i, vide: item === null }"
                @click="selectItem(i)">
                <img v-if="item !== null" :src="item.get('jason').path" alt="">
            </div>

        </div>
        
        
        <div id="indications" class="ecriture">
            <p class="quete">Quête: {{get_quete()}}</p>
            <p class="objectif">Objectif actuel: {{get_objectif()}}</p>  
        </div> 
    
    </div>
    <script src="scripts/interface_niveau2.js"></script>
    <script src="scripts/logique_niveau2.js"></script>


</body>
</html>
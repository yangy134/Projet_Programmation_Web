<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GamePage</title>
    <link rel="stylesheet" href="assets/style_navigation.css">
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mogra&display=swap" rel="stylesheet">
    
</head>
<body>

    <header>
        <nav>
            <a href="/">
                <img src="images/Logo-escapegame-blanc.png" alt="logo de l'escape game">
            </a>
            <ul>
                <li>La meilleure escape game du monde!!!</li>
            </ul>
            <?php 
                if(isset($_POST['user'])){
                $_SESSION['user'] = $_POST['user'];
                };
                if (isset($_SESSION['user'])) { 
                ?>
                    <form action="/connexion">
                        <button type="submit"> Bonjour <?php echo $_SESSION['user'] ?> </button>
                    </form> 
                <?
                } else { 
                ?> 
                <form action="/connexion">
                    <button type="submit">Se connecter</button>
                </form>
                <?
                } 
            ?>
        </nav>
    </header>

    <div id="interface">

        <div id="carte" ref="carte">
            <img v-if="selectedItem=='carte_indice'" id="carte19" src="images/carte19.png" alt="">
            <div id="navi">
                <img id="pause" src="images/pause.png" alt="" @click="HeatMap()">
                <p id="temps">{{duree}}</p>
            </div>
            <dialog id="dialog">
                <p>{{dialogTxt}}</p>
                <form method="dialog">
                    <button >Fermer</button>
                </form>
            </dialog>
        </div>

        <div id="txt_histoire">
            <h1>Bonjour à vous brigand</h1>
            <p>On doit voler un musée mais on ne sait pas lequel... pour des raisons de sécurités notre commanditaire ne veut pas encore nous dire. Comme première indication nous avons "LA REPUBLIQUE, C'EST MOI", je ne vois pas trop ce que ça veut dire... </p>
            <button id="play">PLAY</button>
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
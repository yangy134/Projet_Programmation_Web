-- Activer PostGIS
CREATE EXTENSION IF NOT EXISTS postgis;

-- Créer une table points avec un champ géométrie
CREATE TABLE points (
    id SERIAL PRIMARY KEY,
    name TEXT,
    geom geometry(Point, 4326)
);

CREATE TABLE joueur (
    id SERIAL PRIMARY KEY,
    pseudo TEXT,
    mdp TEXT,
    nv1_fini boolean,
    nv1_score integer,
    nv2_fini boolean,
    nv2_score integer,
    nv3_fini boolean,
    nv3_score integer,
    nv4_fini boolean,
    nv4_score integer
);

-- Insérer des données exemples
INSERT INTO points (name, geom) VALUES
('Paris', ST_SetSRID(ST_MakePoint(2.3522, 48.8566), 4326)),
('Lyon', ST_SetSRID(ST_MakePoint(4.8357, 45.7640), 4326)),
('Marseille', ST_SetSRID(ST_MakePoint(5.3698, 43.2965), 4326));


CREATE TABLE objets (
    id SERIAL PRIMARY KEY,
    name TEXT,
    type TEXT,
    valeur TEXT,
    niveau integer,
    path TEXT,
    position geometry(Point, 4326),
    minZoom float
);

INSERT INTO objets (name,type,valeur,niveau,path,position,minZoom) VALUES 
('code_garage', 'code','web.iamvdo.me', 1, 'images/papier.png', ST_SetSRID(ST_MakePoint(2.348024754127242,48.860632031047224), 4326),19),
('monte_charge', 'bloque','web.iamvdo.me', 1, 'images/monte_charge.png', ST_SetSRID(ST_MakePoint(2.3485728650841966,48.85345708995664), 4326),18.5),
('gilet', 'recuperable','', 1, 'images/gilet.png', ST_SetSRID(ST_MakePoint(2.363843798830071,48.86750835012972), 4326),20),
('disqueuse', 'recuperable','', 1, 'images/disqueuse.png', ST_SetSRID(ST_MakePoint(2.352400353111358,48.86157463062865), 4326),19),
('joyaux', 'cache','', 1, 'images/joyaux.png', ST_SetSRID(ST_MakePoint(2.3367686545276554,48.85974880711286), 4326),19),
('vitre', 'interactif','', 1, 'images/vitre.png', ST_SetSRID(ST_MakePoint(2.3366414944856233,48.85949355480865), 4326),19),
('carte_indice', 'recuperable','', 2, 'images/papier.png', ST_SetSRID(ST_MakePoint(2.348024754127242,48.860632031047224), 4326),19);
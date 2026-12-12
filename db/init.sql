-- Activer PostGIS
CREATE EXTENSION IF NOT EXISTS postgis;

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

-- Objets du niveau 1
INSERT INTO objets (name,type,valeur,niveau,path,position,minZoom) VALUES 
('code_garage', 'code','web.iamvdo.me', 1, 'images/code_garage.png', ST_SetSRID(ST_MakePoint(2.348024754127242,48.860632031047224), 4326),19),
('monte_charge', 'bloque','web.iamvdo.me', 1, 'images/monte_charge.png', ST_SetSRID(ST_MakePoint(2.3485728650841966,48.85345708995664), 4326),18.5),
('disqueuse', 'recuperable','', 1, 'images/disqueuse.png', ST_SetSRID(ST_MakePoint(2.352400353111358,48.86157463062865), 4326),19),
('joyaux', 'cache','', 1, 'images/joyaux.png', ST_SetSRID(ST_MakePoint(2.3367686545276554,48.85974880711286), 4326),19),
('vitre', 'interactif','', 1, 'images/vitre.png', ST_SetSRID(ST_MakePoint(2.3366414944856233,48.85949355480865), 4326),19);

-- Objects niveau 2
INSERT INTO objets (name,type,valeur,niveau,path,position,minZoom) VALUES 
('musee', 'interactif','', 2, 'images/musee.png', ST_SetSRID(ST_MakePoint(1.939971077861677,45.408066752848015), 4326),13);


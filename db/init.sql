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
    nv4_score integer,
);

-- Insérer des données exemples
INSERT INTO points (name, geom) VALUES
('Paris', ST_SetSRID(ST_MakePoint(2.3522, 48.8566), 4326)),
('Lyon', ST_SetSRID(ST_MakePoint(4.8357, 45.7640), 4326)),
('Marseille', ST_SetSRID(ST_MakePoint(5.3698, 43.2965), 4326));
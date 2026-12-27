document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('canvas-confettis');
    const ctx = canvas.getContext('2d');
    
    function redimensionner() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    window.addEventListener('resize', redimensionner);
    redimensionner();

    const couleurs = ['#ffd700', '#ff4757', '#2ed573', '#1e90ff', '#ffa502'];
    const particules = [];

    function creerParticule(cote) {
        const estGauche = cote === 'gauche';
        // Angle vers le haut et le centre
        const angle = estGauche 
            ? (-Math.PI / 4) + (Math.random() * 0.5 - 0.25) 
            : (-3 * Math.PI / 4) + (Math.random() * 0.5 - 0.25);
        const vitesse = Math.random() * 10 + 5;

        particules.push({
            x: estGauche ? 0 : canvas.width,
            y: canvas.height * 0.7,
            vx: Math.cos(angle) * vitesse,
            vy: Math.sin(angle) * vitesse,
            taille: Math.random() * 8 + 4,
            couleur: couleurs[Math.floor(Math.random() * couleurs.length)],
            rotation: Math.random() * 360,
            vitesseRotation: Math.random() * 10 - 5
        });
    }

    function animer() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        // Tire 3 confettis de chaque côté à chaque image
        for (let i = 0; i < 2; i++) {
            creerParticule('gauche');
            creerParticule('droite');
        }

        for (let i = particules.length - 1; i >= 0; i--) {
            const p = particules[i];
            p.x += p.vx;
            p.y += p.vy;
            p.vy += 0.35; // Gravité
            p.vx *= 0.99; // Résistance de l'air
            p.rotation += p.vitesseRotation;

            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.rotate((p.rotation * Math.PI) / 180);
            ctx.fillStyle = p.couleur;
            ctx.fillRect(-p.taille / 2, -p.taille / 2, p.taille, p.taille * 0.6);
            ctx.restore();

            // Supprime les confettis sortis de l'écran en bas
            if (p.y > canvas.height + 20) {
                particules.splice(i, 1);
            }
        }

        requestAnimationFrame(animer);
    }

    animer();
});
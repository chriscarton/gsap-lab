# Intro

Petit projet permettant d'expérimenter avec gsap.

# Start

docker compose up
http://localhost:8000

# Créer des démos

Dans app/demos/"categorie", créer trois fichier : 

index.html
    
    <div>Ma démo</div>

script.js

    import { gsap } from "gsap";

    export function init(container) {
        const cible = container.querySelector(".ma-cible");
        if (!cible) return;

        gsap.to(cible, { x: 100, duration: 1 });
    }

style.css

    [data-example="basics/mon-exemple"] .ma-cible {
        /* styles de la cible */
    }
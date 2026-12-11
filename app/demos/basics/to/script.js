import { gsap } from "gsap";
import "./style.css";

export function init(container) {

    const target = container.querySelector("[data-target]");
    const playButton = container.querySelector("[data-play]");
    const resetButton = container.querySelector("[data-reset]");

    if (!target || !playButton || !resetButton) return;

    const animation = gsap.to(target, {
        x: 200,
        rotation: 360,
        duration: 1,
        ease: "power2.out",
        paused: true
    });

    playButton.addEventListener("click", () => {
        animation.restart();
    });

    resetButton.addEventListener("click", () => {
        animation.pause(0);
        gsap.set(target, {
            x: 0,
            rotation: 0
        });
    });

}
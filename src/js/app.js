import "../css/app.css";

function initCodeTabs() {
    document.querySelectorAll("[data-code-tabs]").forEach((tabList) => {
        const tabs = [...tabList.querySelectorAll("[data-code-tab]")];
        const panels = [...tabList.querySelectorAll("[data-code-panel]")];

        const activate = (tab) => {
            tabs.forEach((item) => {
                const selected = item === tab;
                item.setAttribute("aria-selected", String(selected));
                item.tabIndex = selected ? 0 : -1;
                item.classList.toggle("border-violet-500", selected);
                item.classList.toggle("text-violet-300", selected);
                item.classList.toggle("border-transparent", !selected);
                item.classList.toggle("text-zinc-500", !selected);
            });

            panels.forEach((panel) => {
                panel.hidden = panel.dataset.codePanel !== tab.dataset.codeTab;
            });
        };

        tabs.forEach((tab, index) => {
            tab.addEventListener("click", () => activate(tab));
            tab.addEventListener("keydown", (event) => {
                if (!["ArrowLeft", "ArrowRight", "Home", "End"].includes(event.key)) return;

                event.preventDefault();
                let nextIndex = index;
                if (event.key === "ArrowLeft") nextIndex = (index - 1 + tabs.length) % tabs.length;
                if (event.key === "ArrowRight") nextIndex = (index + 1) % tabs.length;
                if (event.key === "Home") nextIndex = 0;
                if (event.key === "End") nextIndex = tabs.length - 1;

                activate(tabs[nextIndex]);
                tabs[nextIndex].focus();
            });
        });

        tabList.querySelector("[data-copy-code]")?.addEventListener("click", async (event) => {
            const activePanel = panels.find((panel) => !panel.hidden);
            const source = activePanel?.querySelector("code")?.textContent ?? "";

            try {
                await navigator.clipboard.writeText(source);
                event.currentTarget.textContent = "Copié !";
                window.setTimeout(() => {
                    event.currentTarget.textContent = "Copier";
                }, 1200);
            } catch {
                event.currentTarget.textContent = "Sélectionner puis copier";
            }
        });
    });
}

initCodeTabs();

import.meta.glob("../../app/demos/**/style.css", { eager: true });

const demoModules = import.meta.glob("../../app/demos/**/script.js");

const container = document.querySelector("[data-example]");

if (container) {
    const name = container.dataset.example;
    const modulePath = Object.keys(demoModules).find((path) => {
        const match = path.match(/\/demos\/([^/]+\/[^/]+)\/script\.js$/);
        return match?.[1] === name;
    });

    if (modulePath) {
        demoModules[modulePath]().then(({ init }) => init(container));
    }
}
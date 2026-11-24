// DIAGRAM (searchfunct)
const svg = document.querySelector(".lines");

function connect(div1, div2) {
    const rect1 = div1.getBoundingClientRect();
    const rect2 = div2.getBoundingClientRect();
    const parent = document.querySelector(".diagram-container").getBoundingClientRect();

    const x1 = rect1.left + rect1.width / 2 - parent.left;
    const y1 = rect1.top + rect1.height / 2 - parent.top;
    const x2 = rect2.left + rect2.width / 2 - parent.left;
    const y2 = rect2.top + rect2.height / 2 - parent.top;

    const line = document.createElementNS("http://www.w3.org/2000/svg", "line");
    line.setAttribute("x1", x1);
    line.setAttribute("y1", y1);
    line.setAttribute("x2", x2);
    line.setAttribute("y2", y2);
    line.setAttribute("stroke", "var(--colorNV)");
    line.setAttribute("stroke-width", "2");

    svg.appendChild(line);
}

function draw() {
    svg.innerHTML = "";

    if (window.innerWidth <= 1248) {
        return;
    } else {
        connect(accueil, services);
        connect(accueil, devis);
        connect(accueil, missions);
        connect(accueil, team);
        connect(accueil, actus);
        connect(accueil, docs);
        connect(accueil, user);
        connect(actus, arts);
        connect(docs, arts);
        connect(docs, tl);
        connect(docs, faqp);
        connect(docs, statuts);
    }
}

function init() {
    draw();

    if (window.innerWidth <= 768) {
        document.getElementById("docs").style.display = "none";
        document.getElementById("docs1").style.display = "block";
    }
}

window.addEventListener("load", init);
window.addEventListener("resize", draw);
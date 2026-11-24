// Fonction redirection vers une page (searchfunct)
function toThisPage(index, page) { window.open("https://alous.fr/" + index + "?page=" + page, "_self"); }

function responsiveFunctPOPUP(setup, hauteur = 0) {
    if (setup) {
        document.body.style.overflowY = "hidden";
        window.scrollTo({
            top: hauteur,
            behavior: "smooth"
        });
        
        document.querySelectorAll('.megaBlockModal').forEach(block => {
            block.style.top = 0;
        });
    
        return;
    }
    document.body.style.overflowY = "scroll";
}
function megaBlockedModalOpened(type, zone) {
    setTimeout(() => {
        const condition = window.innerWidth <= 865;
        document.getElementById(type).style.display = "flex";

        if (type !== 'megaBlockedModalDEVIS') {
            document.getElementById("megaBlockedModal").style.display = "flex";
            if (!condition) {
                document.getElementById("thissection").scrollTo({ top: 0, behavior: 'smooth' });
            } else { responsiveFunctPOPUP(1, 220) }
        } else {
            document.getElementById(type).style.overflowY = 710;
            if (!condition) {
                document.getElementById("thissection").scrollTo({ top: 700 + 10, behavior: 'smooth' });
            } else { responsiveFunctPOPUP(1, 1165) }
        }

    }, 200);
    document.getElementById("thissection").style.overflowY = "hidden";
    document.querySelectorAll('[data-target]').forEach(btn => {
        if (btn.dataset.target != zone) {
            btn.classList.add("customUNUSABLE");
        }
    });
}

// pop-up suppression compte "annuler" (searchfunct)
function openTHIStoDEL(identity, zone) {
    document.getElementById(identity).style.display = "none";
    document.getElementById("megaBlockedModal").style.display = "none";
    responsiveFunctPOPUP(0);
    document.getElementById("thissection").style.overflowY = "scroll";
    document.querySelectorAll('[data-target]').forEach(btn => {
        if (btn.dataset.target != zone) {
            btn.classList.remove("customUNUSABLE");
        }
    });
}

// popup verif MDP (searchfunct)
function passwordautopr(type, num) {
    const mdpvalid = document.getElementById("mdpVALID");
    const modal = document.getElementById(type);

    if (num === 1) {
        document.body.style.overflowY = "hidden";
        mdpvalid.style.display = "flex";
        modal.style.display = "flex";
    } else if (num === 0) {
        document.body.style.overflowY = "scroll";
        mdpvalid.style.display = "none";
        modal.style.display = "none";
    }
    window.onclick = function(event) {
        if (event.target == mdpvalid) {
        modal.style.animation = "disappearMDPVALID 0.4s forwards";
        mdpvalid.style.display = "none";
        setTimeout(() => {
            modal.style.display = "none";
            modal.style.animation = "appearMDPVALID 0.5s forwards";
        }, 400);
        document.body.style.overflowY = "auto";
        }
    }
}

// "fermer" popup : new devis & reset fait (searchfunct)
function ClosePopUPSTAR(arg) {
    let modal = 0;
    if (arg === "RESETEDpasswordPOP") {
        modal = document.getElementById('RESETEDpasswordPOP');
    } else if (arg === "SUCCEDDEDDevisPOP") {
        modal = document.getElementById('SUCCEDDEDDevisPOP');
    }
    modal.style.animation = "disappearMDPVALID 0.4s forwards";
    setTimeout(() => {
        modal.style.display = "none";
        modal.style.animation = "appearMDPVALID 0.5s forwards";
    }, 400);
    document.body.style.overflowY = "auto";
}

// Fonction : info bulles works-content (searchfunct)
function infoBullsetupSTART() {
    const icons = document.querySelectorAll('.infobullPrix');
    icons.forEach(icon => {
        const container = icon.closest('.containerInfos');
        const popup = container.querySelector('.infoBullPOPUP');

        icon.addEventListener('mouseenter', () => {
            popup.style.display = 'block';
        });

        icon.addEventListener('mouseleave', () => {
            setTimeout(() => {
                popup.style.display = 'none';
            }, 200);
        });
    });
}
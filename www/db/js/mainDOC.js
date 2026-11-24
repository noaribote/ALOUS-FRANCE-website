// Navigation avancée DOCS (searchfunct)
function showDOC(data) {
    window.location.href = "https://www.alous.fr/documents#" + data;
    setTimeout(() => {
        location.reload();
    }, 100);
}

document.addEventListener("DOMContentLoaded", function () {
    function showDoc(id) {
        document.querySelectorAll('.doc').forEach(div => {
            div.classList.remove('active');
        });
        const target = document.getElementById(id);
        if (target) {
            target.classList.add('active');
        }
    }
    window.addEventListener("DOMContentLoaded", function() {
        if (window.location.hash) {
            const hashElement = document.querySelector(window.location.hash);
            if (hashElement) {
                const parentDoc = hashElement.closest('.doc');
                if (parentDoc) {
                    showDoc(parentDoc.id);
                    setTimeout(() => {
                        hashElement.scrollIntoView({ behavior: "smooth" });
                    }, 100);
                }
            }
        }
    });
});

// responsive navbar documents.php (searchfunct)
function responsiveNavbarDOCS(nb) {
    if (nb) {
        document.body.style.overflow = "hidden";
        document.getElementById("navbarELT-DOC").style.display = "flex";
    } else {
        document.body.style.overflow = "auto";
        document.getElementById("navbarELT-DOC").style.display = "none";
    }
}

// HT <-> TTC Buttons (searchfunct)
function initPrices() {
    document.querySelectorAll(".spanouPRIX").forEach(span => {
        if (!span.dataset.ht) {
            span.dataset.ht = extractNumber(span.textContent);
        }
    });
}
function TTCEnabledOR(mode) {
    localStorage.setItem("affichage", mode);
    applyDisplay(mode);
    updateDisplayBTN(mode)
}
function applyDisplay(mode) {
    document.querySelectorAll(".spanouPRIX").forEach(span => {
        let ht = parseFloat(span.dataset.ht);
        let price = mode === "TTC" ? ht * 1.20 : ht;
        span.textContent = formatPrice(price) + " €";
    });
}
function extractNumber(text) {
    return parseFloat(
        text
            .replace(/\s/g, "")
            .replace("€", "")
            .replace(",", ".")
    );
}
function formatPrice(value) {
    let hasDecimals = value < 1000;
    let parts = value.toFixed(hasDecimals ? 2 : 0).split(".");
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, " ");
    return hasDecimals
        ? parts[0] + "," + parts[1]
        : parts[0];
}
function updateDisplayBTN(val) {
    if (val === "TTC") {
        document.getElementById("buttonTTCTOHT").classList.remove("activeDisplayBTNSHTTTC");
        document.getElementById("buttonHTTOTTC").classList.add("activeDisplayBTNSHTTTC");
    }
    else if (val === "HT") {
        document.getElementById("buttonHTTOTTC").classList.remove("activeDisplayBTNSHTTTC");
        document.getElementById("buttonTTCTOHT").classList.add("activeDisplayBTNSHTTTC");
    }
}

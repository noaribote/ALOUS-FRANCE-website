// search bar "simple" (searchfunct)
function search_pseudosSC() {
    const offElement = document.getElementById("ifNotIn");
    let input = document.getElementById('searchbarElementsSCRIPTS').value;
    input = input.toLowerCase();
    let x = document.getElementsByClassName('project');
    let isAvailable = false;
    
    for (let i = 0; i < x.length; i++) {
        if (!x[i].innerHTML.toLowerCase().includes(input)) {
            x[i].style.display = "none";
        } else {
            x[i].style.display = "flex";
            isAvailable = true;
        }
    }

    if (isAvailable) {
        offElement.style.display = "none";
    } else {
        offElement.style.display = "flex";
    }
}



// search selection "simple" (searchfunct)
function filterItems(category) {
    const offElement = document.getElementById("ifNotIn");
    var items = document.querySelectorAll('.project');
    items.forEach(function(item) {
        if (category === 'all' || item.classList.contains(category)) {
            item.style.display = 'flex';
            offElement.style.display = "none";
        } else {
            item.style.display = 'none';
        }
    });
}
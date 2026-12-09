<section id="mainSection" class="notHaveIMG topscroll FlexCenter">
    <div class="cls_SecondeNav FlexCenter2">
        <input id="searchbarElementsSCRIPTS" onkeyup="search_pseudosSC()" type="text" name="search" placeholder="Rechercher..." style="user-select: none;">
        <div class="searchselectElements">
            <select id="options" onchange="filterItems(value.toLowerCase())">
                <option value="all">Filtre</option>

                <option disabled>- Sites de contenus</option>
                <option value="binum">Bibliothèque numérique</option>

                <option disabled>- Sites commerciaux</option>
                <option value="scollab">Site collaboratif</option>

                <option disabled>- Outils & services</option>
                <option value="dashboard">Dashboard</option>
                <option value="toolonline">Outil en ligne</option>

                <option disabled>- Sites technique/spécifique</option>
                <option value="sop">Site one-page</option>
                <option value="opsrc">Site open source</option>
                <option value="sheb">Site hébergé</option>
                <option value="sexp">Site expérimental</option>
                <option value="sitemobile">Mobile-first</option>
                <option value="exe">Exécutable</option>
            </select>
        </div>
    </div>
    <div class="classCommune AllProjectsConcluded FlexCenter">

        <div id="ifNotIn" class="FlexCenter">
            <h1>Prestation introuvable</h1>
            <p>Essayez d'actualiser en vérifiant l'orthographe.
                <br>Si le problème persiste, veuillez le signaler&nbsp;<a class="DoNotThisOne9275" href="documents#report">ici</a>.
            </p>
        </div>

        <?php include 'source/works-content.php'; ?>

    </div>
</section>
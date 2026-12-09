<section id="mainSection" class="notHaveIMG topscroll FlexCenter">
    <div class="adsCLASSNotCommune FlexCenter">
        <div class="adsSECMAI FlexCenter">
            <div class="adsMAINSection">
                <div id="backgroundSAMEHome" class="FlexCenter">
                    <div class="barre_blue1"></div>
                    <div class="barre_blue2"></div>
                    <h1>
                        Créez votre <span id="s0001">site&nbsp;web</span>
                        <span id="s0002"><mark>site </mark>web</span>
                    </h1>
                    <div class="backgroundGROW FlexCenter">
                        <button class="FlexCenter" onclick="window.scrollTo({ top: 600, behavior: 'smooth' });">
                            <i class="fa-solid fa-angles-down"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    <div class="adsPROMPTS classCommune">
        <section class="FlexCenter">
            <h1>Développement</h1>
            <p>
                Nous assurons la création et le développement sur-mesure et fait main de votre site internet
            </p>
            <div class="deco_backgroundELT"></div>
            <div class="deco_backgroundELTsecond"></div>
        </section>
        <section class="FlexCenter">
            <h1>Maintenance</h1>
            <p>
                Nous sommes disposés à maintenir votre site internet en ligne avec des mises à jour régulières
            </p>
            <div class="deco_backgroundELT"></div>
            <div class="deco_backgroundELTsecond"></div>
        </section>
        <section id="troisiemmm" class="FlexCenter">
            <h1>Assistance</h1>
            <p>
                Nous pouvons vous aider à concevoir, développer et publier votre site internet sur les moteurs de recherche
            </p>
            <div class="deco_backgroundELT"></div>
            <div class="deco_backgroundELTsecond"></div>
        </section>
    </div>
    <div class="classCommune AllProjectsConcluded FlexCenter">
        <?php
            function getAllprojectBlocks() {
                $filePath = __DIR__ . '/source/works-content.php';
                if (!file_exists($filePath)) {
                    header("Location: error/404.html");
                    die;
                }
                $content = file_get_contents($filePath);
                libxml_use_internal_errors(true);
                $dom = new DOMDocument('1.0', 'UTF-8');
                $dom->loadHTML('<?xml encoding="UTF-8">' . $content);
                $xpath = new DOMXPath($dom);
                $nodes = $xpath->query('//a[contains(concat(" ", normalize-space(@class), " "), " project ")]');
                $projects = [];
                foreach ($nodes as $node) {
                    $projects[] = $dom->saveHTML($node);
                }
                return $projects;
            }
            $allprojectBlocks = getAllprojectBlocks();
            if (!empty($allprojectBlocks)) {
                shuffle($allprojectBlocks);
                $selectedProjects = array_slice($allprojectBlocks, 0, 2);
                foreach ($selectedProjects as $project) {
                    echo $project;
                }
            }
        ?>
        <a id="invalidResponsiveResized" class="project" href="index?page=works" target="_self">
            <div class="diffProjectMORE FlexCenter">
                <h1>Voir plus <i class="fa-solid fa-angle-right"></i></h1>
                <p>Découvrez l'ensemble des prestations effectuées par ALOUS&nbsp;FRANCE</p>
            </div>
        </a>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                initPrices(); applyDisplay(localStorage.getItem("affichage") || "HT");
                infoBullsetupSTART();
            });
        </script>
    </div>
</section>

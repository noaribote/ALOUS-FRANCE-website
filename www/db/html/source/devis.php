<style>
    @page {
        size: A4;
        margin: 0;
    }
    @media print {
        .divBoDY {
            width: 210mm;
            height: 297mm;
        }
    }
    .divBoDY {
        width: 210mm;
        height: 297mm;
        padding: 0; margin: 0;
        position: relative;
        top: 0;
        font-family: Arial, Helvetica, sans-serif;
        background: white;
    }

    .FlexCenter {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .devisAUTOMATIQUE_header {
        position: absolute;
        top: 0; left: 0;
        width: calc(100% - 2px); height: calc(100% - 2px);
        /* border: 2px solid black; */
    }

    .devisAUTOMATIQUE_header img {
        z-index: 999 !important;
        position: absolute;
        left: 50px; top: 20px;
        width: auto; max-height: 140px;
    }

    .devisAUTOMATIQUE_header h1 {
        font-size: 70px;
        color: white;
        position: absolute;
        z-index: 999 !important;
        top: 10px; left: calc(140px + 50px);
    }

    .logDevis {
        color: white;
        position: absolute;
        top: 0; right: 10px;
    } .logDevis * {
        text-align: end;
    }

    .top_devisAUTO {
        position: absolute;
        top: 0; left: 0;
        width: calc(100% - (2% * 2)); height: calc(200px - (2% * 2));
        margin: 2%;
        background: rgb(3, 14, 44);
    }

    .top_devisAUTO p {
        padding: 0; margin: 5px;
        font-size: 11px;
    }

    .devisCLIENT {
        border: 1px solid black;
        width: 49%; height: auto;
        position: absolute;
        top: calc(2% + 200px); right: 0;
    }

    .devisALOUS {
        width: 49%; height: auto;
        position: absolute;
        top: calc(2% + 200px); left: 0;
    }

    .tableauDEVISAUTO {
        position: absolute;
        top: 380px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        width: 100% !important; height: 400px !important;
    }

    .devisautoGRID {
        width: 100%; height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        font-size: 11px;
    }

    .devisautoGRID h1 {
        font-size: 13px;
    }

    .titledDEVIS {
        background: #e9e9ed;
    }

    .IDDDevisTVA {
        position: absolute;
        top: 800px;
        background: #949496;
        width: 100%;
        color: white;
    }

    .IDDDevisTVA p.droit {
        position: absolute;
        right: 0;
        color: black;
        font-size: 13px;
        position: absolute;
        right: 100px;
    }

    p.droit span {
        font-weight: 700;
        color: black;
        position: absolute;
        right: -100px;
    }

    .devisBONACCORD {
        border: 2px dashed black;
        width: 550px; height: 145px;
        position: absolute;
        top: 830px;
    }

    .footerDEVISAUTO {
        position: absolute;
        top: calc(297mm - 135px); right: 0;
        background: #e9e9ed;
        width: 100%; height: 100px;
    }
</style>
<div class="divBoDY">
    <div class="devisAUTOMATIQUE_header FlexCenter">
        <img src="db/content/image/logo/logo-500x500-removedBG-white.png">
        <h1>Alous</h1>
    </div>
    <div class="top_devisAUTO">
        <div class="logDevis">
            <h3>DEVIS</h3>
            <p>nᵒ&nbsp;<span><?= $identifiant ?></span></p>
            <p>Emission: <span><?= $emission ?></span></p>
            <p>Expiration: <span><?= $expiration ?></span></p>
            <p>Durée validité: <span><?= $duree ?></span></p>
        </div>
        <div class="devisCLIENT">
            <p>Client: <span><?= $_SESSION['entreprise'] ?? 'Non renseigné'; ?></span></p>
            <p>
                <?= $_SESSION['adresse'] ?? 'Non renseigné'; ?>,
                <?= $_SESSION['codePostal'] ?? 'Non renseigné'; ?>
                <?= $_SESSION['ville'] ?? 'Non renseigné'; ?>
            </p>
            <p><span>SIRET/SIREN:</span>&nbsp;<span><?= $_SESSION['siretsiren'] ?? 'Non renseigné'; ?></span></p>
        </div>
        <div class="devisALOUS">
            <p>ALOUS FRANCE - Micro-entreprise</p>
            <p>26800 Portes-lès-Valence, France</p>
            <p>SIRET: 10324840700019</p>
            <p>service-client@alous.fr</p>
            <p>+33 4 26 42 36 07</p>
            <p>www.alous.fr</p>
        </div>
        <div class="tableauDEVISAUTO">
            <div class="devisautoGRID titledDEVIS"><h1>Description</h1></div>
            <div class="devisautoGRID titledDEVIS"><h1>Quantité</div>
            <div class="devisautoGRID titledDEVIS"><h1>Prix unitaire HT</h1></div>
            <div class="devisautoGRID titledDEVIS"><h1>Total HT</h1></div>
            
            <div class="devisautoGRID">Prestation SITE WEB
                <?php
                    if ($seuilBase == 550) {
                        echo '(ambitieux)';
                    } elseif ($seuilBase == 325) {
                        echo '(standard)';
                    } else {
                        echo '(minimaliste)';
                    }
                ?>
            </div>
            <div class="devisautoGRID">x1</div>
            <div class="devisautoGRID"></div>
            <div class="devisautoGRID"><?= $seuilBase ?>&nbsp;€</div>
            
            <div class="devisautoGRID">Design
                <?= ($listDesign['STA'] > 0) ? '(non fourni)' : '(fourni)' ?>
                <?= ($listDesign['STY'] === $seuilBase * 0.5) ? 'premium' : 'basique' ?>
            </div>
            <div class="devisautoGRID">x1</div>
            <div class="devisautoGRID"></div>
            <div class="devisautoGRID"><?= $listDesign['STA'] + $listDesign['STY'] ?>&nbsp;€</div>
            
            <div class="devisautoGRID">Navigation&nbsp;<?= ($navBase === $seuilBase * 1.5) ? 'avancée' : 'simple' ?></div>
            <div class="devisautoGRID">x1</div>
            <div class="devisautoGRID"></div>
            <div class="devisautoGRID"><?= $navBase ?>&nbsp;€</div>
            
            <?php
                $optionsActives = array_map(
                    fn($k, $v) => ["nom" => $k, "val" => $v],
                    array_keys($optionsActives),
                    $optionsActives
                );

                $optionsActives = array_values($optionsActives);

                $nbLignes = 8;

                for ($i = 0; $i < $nbLignes; $i++) {

                    if (isset($optionsActives[$i])) {
                        $nom = $optionsActives[$i]['nom'];
                        $val = $optionsActives[$i]['val'];

                        echo "<div class='devisautoGRID'>{$nom}</div>";
                        echo "<div class='devisautoGRID'>x1</div>";
                        echo "<div class='devisautoGRID'></div>";
                        echo "<div class='devisautoGRID'>{$val} €</div>";
                    } else {
                        echo "<div class='devisautoGRID'></div>";
                        echo "<div class='devisautoGRID'></div>";
                        echo "<div class='devisautoGRID'></div>";
                        echo "<div class='devisautoGRID'></div>";
                    }
                }
            ?>

        </div>
        <div class="IDDDevisTVA">
            <p>TVA non applicable, article 293 B du CGI</p>
            <P class="droit">A payer:<br>
                <br>TOTAL HT:<span><?= $totalCalc ?>&nbsp;€</span>
                <br>TVA (20%):<span><?= $totalTVA ?>&nbsp;€</span>
                <br>TOTAL TTC:<span><?= $totalCalcTVA ?>&nbsp;€</span>
            </P>
        </div>
        <div class="devisBONACCORD">
            <p>Date:</p><br><p>Bon pour accord (Signature):</p>
        </div>
        <div class="footerDEVISAUTO">
            <p>
                <br>Délai de paiement: 30 jours
                <br>Modalités : virement, chèque, espèces (présentiel)
                <br>Taux de pénalités en cas de retard : taux directeur de la BCE en vigueur majoré de 10 points.
                <br>
                <br>Mention obligatoire : Indemnité forfaitaire pour frais de recouvrement : 40 € (article L441-10 du Code de commerce)
            </p>
        </div>
    </div>
</div>
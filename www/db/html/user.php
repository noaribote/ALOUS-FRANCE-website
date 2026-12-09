<?php
    function valueOrEmpty($val) {
        return (!empty($val) && $val !== 'Non renseigné') ? htmlspecialchars($val) : '';
    }


    // devis auto (searchPHP)

    $sql = "SELECT seuil, designSTA, designSTY,
            navTYP, opSDC, opSDP, opSDFB, opSDF, opES,
            opIDP, opM3D, heb, dateHeure, dureeValidi
            FROM devis WHERE id_users = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $dataa = $stmt->fetch();

    $dateHeure      = $dataa['dateHeure'];
    $dureeValidi    = $dataa['dureeValidi'];
    $seuilBase      = $dataa['seuil'];

    $navBase        = ($dataa['navTYP'] == 1) ? $seuilBase * 1.5 : $seuilBase * 0.5;
    $optionSDC      = ($dataa['opSDC'] == 1) ? $seuilBase * 2.0 : 0;
    $optionSDP      = ($dataa['opSDP'] == 1) ? $seuilBase * 10.0 : 0;
    $optionSDFB     = ($dataa['opSDFB'] == 1) ? $seuilBase * 0.15 : 0;
    $optionSDF      = ($dataa['opSDF'] == 1) ? $seuilBase * 30.0 : 0;
    $optionES       = ($dataa['opES'] == 1) ? $seuilBase * 0.4 : 0;
    $optionIDP      = ($dataa['opIDP'] == 1) ? $seuilBase * 0.1 : 0;
    $optionM3D      = ($dataa['opM3D'] == 1) ? $seuilBase * 0.3 : 0;
    $optionHEB      = ($dataa['heb'] == 1) ? 80 : 0;
    $listDesign     = [ 'STA' => ($dataa['designSTA'] == 1) ? $seuilBase * 1.6 : 0,
                        'STY' => ($dataa['designSTY'] == 1) ? $seuilBase * 0.5 : $seuilBase * 0.2 ];

    $totalCalc = $seuilBase
                + $navBase
                + $optionSDC
                + $optionSDP
                + $optionSDFB
                + $optionSDF
                + $optionES
                + $optionIDP
                + $optionM3D
                + $optionHEB
                + $listDesign['STA']
                + $listDesign['STY'];
    $totalTVA = $totalCalc * 0.2;
    $totalCalcTVA = $totalCalc + $totalTVA;




    $date = new DateTime($dateHeure);
    $datePart = $date->format('dmy');
    $heurePart = $date->format('His');
    $identifiant = $datePart . $heurePart;
    $emission = $date->format('d/m/Y');

    $enCoursValiditee = false;
    $bientotFinValiditee = false;
    $FinValiditee = false;
    $NonValid = false;

    if ($dureeValidi == "1") {
        $dateExpiration = clone $date;
        $dateExpiration->modify('+30 days');
        $expiration = $dateExpiration->format('d/m/Y');
        $duree = "30 jours";

        $now = new DateTime();
        $seuilBientot = clone $dateExpiration;
        $seuilBientot->modify('-5 days');
        if ($now > $dateExpiration) {
            $FinValiditee = true;
        } elseif ($now >= $seuilBientot) {
            $bientotFinValiditee = true;
        } else {
            $enCoursValiditee = true;
        }
    } else {
        $expiration = $emission;
        $duree = "Non contractuel";

        $NonValid = true;
    }


    $optionsAZ = [
        "Système de Connexion" => $optionSDC,
        "Système de Payement" => $optionSDP,
        "Système de Feedback" => $optionSDFB,
        "Système de Forum" => $optionSDF,
        "E-mail Sending" => $optionES,
        "Implémentation de publicité" => $optionIDP,
        "Modèles 3D" => $optionM3D,
        "Hébergement 12 mois" => $optionHEB
    ];
    $optionsActives = array_filter($optionsAZ, fn($val) => $val > 0);

?>

<section id="mainSection" class="notHaveIMG topscroll FlexCenter">
    <div class="FlexCenter2 usersProfilSetupPage classCommune <?= !isset($_SESSION['user_id']) ? '' : 'bvResponsiveVH' ?>">
        <?php if (!isset($_SESSION['user_id'])): ?>

        <div class="FlexCenter">
            <img src="db/content/image/logo/logo-256x256.ico">
        </div>
        <div class="FlexCenter limitForThisDIV">
            <form method="POST" id="loginBT-2">
                <input type="hidden" name="form_id" value="loginBT-2">
                <input class="inputStyleSheetIDED" type="email" name="login_email" placeholder="E-mail" required>
                <div class="password_container_eye">
                    <input class="inputStyleSheetIDED" type="password" name="login_password" placeholder="Mot de passe" required>
                    <span class="toggle_password" onclick="togglePassword()">
                        <i class="eyeID fa-solid fa-eye-slash"></i>
                    </span>
                </div>
                <div class="err erreurCTB" style="display: none;">
                    <p><i class="fa-solid fa-circle-exclamation"></i>&nbsp;Compte temporairement bloqué.</p>
                </div>
                <div class="err erreurRAISON" style="display: none;">
                    <p><i class="fa-solid fa-circle-exclamation"></i>&nbsp;Identifiants incorrects.</p>
                </div>
                <div class="err erreurCAPTCHA" style="display: none;">
                    <p><i class="fa-solid fa-circle-exclamation"></i>&nbsp;Captcha invalide.</p>
                </div>
                <div class="cf-turnstile" data-sitekey="0x4AAAAAACnt4y2T-li5Ac14" style="max-height: 70px;"></div>
                <a class="mdpoublieeConnexion" href="index?page=forgot" target="_self">Mot de passe oublié ?</a>
                <button class="loginButton" type="submit" name="login">Connexion</button>
                <button class="outCLS" type="button" onclick="toggleForms('registerBT-2','loginBT-2')">Créer un compte</button>
            </form>

            <form method="POST" id="registerBT-2">
                <input type="hidden" name="form_id" value="registerBT-2">
                <input class="inputStyleSheetIDED" type="text" name="nom" placeholder="Nom" required>
                <input class="inputStyleSheetIDED" type="text" name="prenom" placeholder="Prénom" required>
                <input class="inputStyleSheetIDED" type="text" name="entreprise" placeholder="Entreprise (facultatif)">
                <input class="inputStyleSheetIDED" type="email" name="email" placeholder="E-mail" required>
                <input class="inputStyleSheetIDED" type="text" name="telephone" placeholder="Téléphone (facultatif)">
                <div class="password_container_eye">
                    <input class="inputStyleSheetIDED" type="password" name="password" placeholder="Mot de passe" required>
                    <span class="toggle_password" onclick="togglePassword()">
                        <i class="eyeID fa-solid fa-eye-slash"></i>
                    </span>
                </div>
                <div class="password_container_eye">
                    <input class="inputStyleSheetIDED" type="password" name="password_confirm" placeholder="Confirmation mot de passe" required>
                    <span class="toggle_password" onclick="togglePassword()">
                        <i class="eyeID fa-solid fa-eye-slash"></i>
                    </span>
                </div>
                <div class="err erreurWHAT" style="display: none;">
                    <p><i class="fa-solid fa-circle-exclamation"></i>&nbsp;Un compte est déjà associé à cette adresse e-mail.</p>
                </div>
                <div class="err erreurMDPCompo" style="display: none;">
                    <p><i class="fa-solid fa-circle-exclamation"></i>&nbsp;Le mot de passe doit contenir au moins:</p>
                    <ul>
                        <li>1 lettre minuscule</li>
                        <li>1 lettre majuscule</li>
                        <li>1 chiffre</li>
                        <li>1 caractère spécial</li>
                        <li>7 caractères</li>
                    </ul>
                </div>
                <div class="err erreurMDPDuo" style="display: none;">
                    <p><i class="fa-solid fa-circle-exclamation"></i>&nbsp;Mots de passe différents.</p>
                </div>
                <div class="err erreurCAPTCHA" style="display: none;">
                    <p><i class="fa-solid fa-circle-exclamation"></i>&nbsp;Captcha invalide.</p>
                </div>
                <div class="cf-turnstile" data-sitekey="0x4AAAAAACnt4y2T-li5Ac14" style="max-height: 70px;"></div>
                <button class="loginButton" type="submit" name="register">S'inscrire</button>
                <button class="outCLS" type="button" onclick="toggleForms('loginBT-2','registerBT-2')">J'ai déjà un compte</button>
            </form>

            <script>
                document.getElementById("loginBT-2").addEventListener("submit", function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    fetch("config/components/login.php", {
                        method: "POST",
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.erreur === "erreurCTB") {
                            document.querySelectorAll(".erreurCTB").forEach(e => { e.style.display = "block" });
                            document.querySelectorAll(".erreurRAISON").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurMDPDuo").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurWHAT").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurMDPCompo").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurCAPTCHA").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll('.cf-turnstile').forEach(widget => { turnstile.reset(widget) });
                        } else if (data.erreur === "erreurRAISON") {
                            document.querySelectorAll(".erreurCTB").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurRAISON").forEach(e => { e.style.display = "block" });
                            document.querySelectorAll(".erreurMDPDuo").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurWHAT").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurMDPCompo").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurCAPTCHA").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll('.cf-turnstile').forEach(widget => { turnstile.reset(widget) });
                        } else if (data.erreur === "captcha") {
                            document.querySelectorAll(".erreurCTB").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurRAISON").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurMDPDuo").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurWHAT").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurMDPCompo").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurCAPTCHA").forEach(e => { e.style.display = "block" });
                            document.querySelectorAll('.cf-turnstile').forEach(widget => { turnstile.reset(widget) });
                        } else if (data.erreur === "none") {
                            window.location.reload();
                        } else if (data.erreur === "redirect") {
                            window.location.href = "https://www.alous.fr/index?page=estimate&devis=1";
                        }
                    })
                    .catch(error => console.error("Erreur fetch :", error));
                });
                document.getElementById("registerBT-2").addEventListener("submit", function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    fetch("config/components/login.php", {
                        method: "POST",
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.erreur === "erreurMDPDuo") {
                            document.querySelectorAll(".erreurCTB").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurRAISON").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurMDPDuo").forEach(e => { e.style.display = "block" });
                            document.querySelectorAll(".erreurWHAT").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurMDPCompo").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurCAPTCHA").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll('.cf-turnstile').forEach(widget => { turnstile.reset(widget) });
                        } else if (data.erreur === "erreurCOMPTE") {
                            document.querySelectorAll(".erreurCTB").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurRAISON").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurMDPDuo").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurWHAT").forEach(e => { e.style.display = "block" });
                            document.querySelectorAll(".erreurMDPCompo").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurCAPTCHA").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll('.cf-turnstile').forEach(widget => { turnstile.reset(widget) });
                        } else if (data.erreur === "erreurMDPCompo") {
                            document.querySelectorAll(".erreurCTB").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurRAISON").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurMDPDuo").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurWHAT").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurMDPCompo").forEach(e => { e.style.display = "block" });
                            document.querySelectorAll(".erreurCAPTCHA").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll('.cf-turnstile').forEach(widget => { turnstile.reset(widget) });
                        } else if (data.erreur === "captcha") {
                            document.querySelectorAll(".erreurCTB").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurRAISON").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurMDPDuo").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurWHAT").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurMDPCompo").forEach(e => { e.style.display = "none" });
                            document.querySelectorAll(".erreurCAPTCHA").forEach(e => { e.style.display = "block" });
                            document.querySelectorAll('.cf-turnstile').forEach(widget => { turnstile.reset(widget) });
                        }
                        else if (data.erreur === "none") {
                            window.location.reload();
                        } else if (data.erreur === "redirect") {
                            window.location.href = "https://www.alous.fr/index?page=estimate&devis=1";
                        }
                    })
                    .catch(error => console.error("Erreur fetch :", error));
                });
            </script>
        </div>


        <?php else: ?>
   
            <nav class="FlexCenter">
                <h2 style="text-transform: uppercase;"><?= $_SESSION['nom'] ?? 'Nom'; ?>&nbsp;<?= $_SESSION['prenom'] ?? 'Prénom'; ?></h2>
                <p><?= $_SESSION['email'] ?? 'Adresse E-mail'; ?></p>
                <button class="buttonNOTDeleted" data-target="f1MarkedArea">Compte <i class="fa-solid fa-caret-right"></i></button>
                <button class="buttonNOTDeleted" data-target="s2MarkedArea">Devis <i class="fa-solid fa-caret-right"></i></button>
                <button class="buttonNOTDeleted" data-target="t3MarkedArea">Commandes <i class="fa-solid fa-caret-right"></i></button>
                <button class="buttonNOTDeleted" data-target="f4MarkedArea">Paramètres <i class="fa-solid fa-caret-right"></i></button>
            </nav>
            <div class="contentFromNavUSER">
                <section id="thissection">
                    <div id="f1MarkedArea" class="classifiedINFOS sectionsDelimitedAreas">
                        <div class="spanFromUserInfos">
                            <h1>Personnel</h1>
                            <p>
                                <span>nom</span>
                                <span class="num2" style="text-transform: uppercase;"><?= $_SESSION['nom'] ?? 'Nom'; ?></span>
                            </p>
                            <p>
                                <span>prenom</span>
                                <span class="num2"><?= mb_convert_case($_SESSION['prenom'] ?? 'Prénom', MB_CASE_TITLE, "UTF-8"); ?></span>
                            </p>
                            <p>
                                <span>e-mail</span>
                                <span class="num2"><?= $_SESSION['email'] ?? 'Adresse E-mail'; ?></span>
                            </p>
                            <p>
                                <span>mot de passe</span>
                                <span class="num2">*********</span>
                            </p>
                            <p>
                                <span>téléphone</span>
                                <span class="num2"><?= $_SESSION['telephone'] ?? 'Non renseigné'; ?></span>
                            </p>
                            <br><br><br><button onclick="megaBlockedModalOpened('blockedModalPers', 'f1MarkedArea')" class="buttonBTNFromSection">Modifier</button>
                        </div>
                        <div class="spanFromUserInfos">
                            <h1>Entreprise</h1>
                            <p>
                                <span>entreprise</span>
                                <span class="num2"><?= $_SESSION['entreprise'] ?? 'Non renseigné'; ?></span>
                            </p>
                            <p>
                                <span>SIRET/SIREN</span>
                                <span class="num2"><?= $_SESSION['siretsiren'] ?? 'Non renseigné'; ?></span>
                            </p>
                            <p>
                                <span>code Postal</span>
                                <span class="num2"><?= $_SESSION['codePostal'] ?? 'Non renseigné'; ?></span>
                            </p>
                            <p>
                                <span>ville</span>
                                <span class="num2"><?= $_SESSION['ville'] ?? 'Non renseigné'; ?></span>
                            </p>
                            <p>
                                <span>adresse</span>
                                <span class="num2"><?= $_SESSION['adresse'] ?? 'Non renseigné'; ?></span>
                            </p>
                            <br><br><br><button onclick="megaBlockedModalOpened('blockedModalEntre', 'f1MarkedArea')" class="buttonBTNFromSection">Modifier</button>
                        </div>
                        <div class="thisForOptionsAccout FlexCenter2">
                            <form method="POST">
                                <button class="logoutButton" type="submit" name="logout">Déconnexion</button>
                            </form>
                            <button class="logoutButton secondlogoutTOmAIN" onclick="megaBlockedModalOpened('deleteAcount', 'f1MarkedArea')">Supprimer</button>
                        </div>

                        <div id="megaBlockedModal" class="megaBlockModal FlexCenter">
                            <div id="blockedModalPers" class="FlexCenter">
                                <h1>Personnel</h1>
                                <form method="POST" class="FlexCenter" style="width: 100% !important;">
                                    <input class="inputStyleSheetIDED" type="text" name="nom"
                                        value="<?= htmlspecialchars($_SESSION['nom'] ?? '') ?>"
                                        placeholder="Nom">
                                    <input class="inputStyleSheetIDED" type="text" name="prenom"
                                        value="<?= htmlspecialchars($_SESSION['prenom'] ?? '') ?>"
                                        placeholder="Prénom">
                                    <input class="inputStyleSheetIDED" type="email" name="email"
                                        value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>"
                                        placeholder="Adresse e-mail">
                                    <input class="inputStyleSheetIDED" type="password"
                                        name="password"
                                        placeholder="Nouveau mot de passe">
                                    <input class="inputStyleSheetIDED" type="password"
                                        name="password_confirm"
                                        placeholder="Confirmation mot de passe">
                                    <input class="inputStyleSheetIDED" type="text" name="telephone"
                                        value="<?= valueOrEmpty($_SESSION['telephone'] ?? null) ?>"
                                        placeholder="Téléphone">
                                    
                                    <div id="erreurWHAT" class="err" style="display: <?= $erreurWHAT ? 'block' : 'none' ?>;">
                                        <p><i class="fa-solid fa-circle-exclamation"></i>&nbsp;Une erreur est survenue.<br>Veuillez réessayer ultérieurement.</p>
                                    </div>
                                    <div id="erreurMDPCompo" class="err" style="display: <?= $erreurMDPCompo ? 'block' : 'none' ?>;">
                                        <p><i class="fa-solid fa-circle-exclamation"></i>&nbsp;Le mot de passe doit contenir au moins:</p>
                                        <ul>
                                            <li>1 lettre minuscule</li>
                                            <li>1 lettre majuscule</li>
                                            <li>1 chiffre</li>
                                            <li>1 caractère spécial</li>
                                            <li>7 caractères</li>
                                        </ul>
                                    </div>
                                    <div id="erreurMDPDuo" class="err" style="display: <?= $erreurMDPDuo ? 'block' : 'none' ?>;">
                                        <p><i class="fa-solid fa-circle-exclamation"></i>&nbsp;Mots de passe différents.</p>
                                    </div>
                                    
                                    <button class="loginButton" type="submit" name="modifiedINFOS">
                                        Valider
                                    </button>
                                </form>
                            </div>
                            <div id="blockedModalEntre" class="FlexCenter">
                                <h1>Entreprise</h1>
                                <form method="POST" class="FlexCenter" style="width: 100% !important;">
                                    <input class="inputStyleSheetIDED" type="text" name="entreprise"
                                        value="<?= valueOrEmpty($_SESSION['entreprise'] ?? null) ?>"
                                        placeholder="Entreprise">
                                    <input class="inputStyleSheetIDED" type="text" name="siretsiren"
                                        value="<?= valueOrEmpty($_SESSION['siretsiren'] ?? null) ?>"
                                        placeholder="SIRET / SIREN">
                                    <input class="inputStyleSheetIDED" type="text" name="codePostal"
                                        value="<?= valueOrEmpty($_SESSION['codePostal'] ?? null) ?>"
                                        placeholder="Code postal">
                                    <input class="inputStyleSheetIDED" type="text" name="ville"
                                        value="<?= valueOrEmpty($_SESSION['ville'] ?? null) ?>"
                                        placeholder="Ville">
                                    <input class="inputStyleSheetIDED" type="text" name="adresse"
                                        value="<?= valueOrEmpty($_SESSION['adresse'] ?? null) ?>"
                                        placeholder="Adresse">
                                    <button class="loginButton" type="submit" name="modifiedINFOSentreprise">
                                        Valider
                                    </button>
                                </form>
                            </div>
                            <div id="deleteAcount" class="classpopupDaleteDef FlexCenter">
                                <p class="FlexCenter">
                                    Êtes-vous sûr de vouloir supprimer votre compte&nbsp;?
                                    <br><mark>Votre compte ALOUS FRANCE sera supprimé définitivement</mark>
                                </p>
                                <main class="FlexCenter2">
                                    <button class="logoutButton" onclick="passwordautopr('ToDeleteAccount', 1)">Supprimer</button>
                                    <button onclick="openTHIStoDEL('deleteAcount', 'f1MarkedArea')">Annuler</button>
                                </main>
                            </div>
                        </div>

                    </div>
                    <div id="s2MarkedArea" class="sectionsDelimitedAreas FlexCenter">
                        <hr>

                        <div class="containerDevis <?= ($seuilBase === NULL) ? 'ThereIsNoDevis' : '' ?>">

                            <div class="noDevisThere" style="<?= ($seuilBase === NULL) ? 'display: block;' : 'display: none;' ?>">
                                <div class="classContentSpeCLS FlexCenter2">
                                    <div class="statusAnim FlexCenter"><i class="fa-solid fa-x"></i></div>
                                    <h1>Aucun devis</h1>
                                </div>
                                <div class="FlexCenter classContentSpeContentCLS">
                                    <p>Faites un <a href="index?page=estimate" target="_self">devis en ligne gratuit</a>.</p>
                                </div>
                            </div>

                            <h1>
                                <span>DEVIS</span>
                                <span>nᵒ<?= $identifiant ?></span>
                            </h1>
                            <hr id="hrNotDeletedResponsiveDEvis_Acted">
                            <div class="containerInfosDevisExtract">
                                <p>
                                    <span>Crée le</span>
                                    <span><?= $emission ?></span>
                                </p>
                                <p>
                                    <span>Expire le</span>
                                    <span><?= $expiration ?></span>
                                    <span class="InfoGraphicsLayouts <?= $enCoursValiditee ? 'displayFlexToDISPLAYED' : '' ?>" style="color: var(--colorValideGreenContent);"><i class="fa-regular fa-clock"></i>&nbsp;Valide</span>
                                    <span class="InfoGraphicsLayouts <?= $bientotFinValiditee ? 'displayFlexToDISPLAYED' : '' ?>" style="color: var(--colorMidOrangeContent);"><i class="fa-regular fa-clock"></i>&nbsp;Expire bientôt</span>
                                    <span class="InfoGraphicsLayouts <?= $FinValiditee ? 'displayFlexToDISPLAYED' : '' ?>" style="color: red;"><i class="fa-regular fa-clock"></i>&nbsp;Expiré</span>
                                    <span class="InfoGraphicsLayouts <?= $NonValid ? 'displayFlexToDISPLAYED' : '' ?>" style="color: red;"><i class="fa-solid fa-circle-info"></i>&nbsp;Non contractuel</span>
                                </p>
                            </div>
                            <p id="responsiveToDeltedRN">
                                <span>Montant HT:</span>
                                <span><strong><?= $totalCalc ?>&nbsp;€</strong></span>
                            </p>

                            <div class="devisContainerTableau">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Description</th>
                                            <th class="textR">Quantité</th>
                                            <th class="textR">Prix HT</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><strong>Prestation SITE WEB
                                                <?php
                                                    if ($seuilBase == 550) {
                                                        echo '(ambitieux)';
                                                    } elseif ($seuilBase == 325) {
                                                        echo '(standard)';
                                                    } else {
                                                        echo '(minimaliste)';
                                                    }
                                                ?>
                                            </strong></td>
                                            <td class="textR">x1</td>
                                            <td class="textR"><strong><?= $seuilBase ?>&nbsp;€</strong></td>
                                        </tr>
                                        <tr>
                                            <td>Design
                                                <?= ($listDesign['STA'] > 0) ? '(non fourni)' : '(fourni)' ?>
                                                <?= ($listDesign['STY'] === $seuilBase * 0.5) ? 'premium' : 'basique' ?>
                                            </td>
                                            <td class="textR">x1</td>
                                            <td class="textR"><?= $listDesign['STA'] + $listDesign['STY'] ?>&nbsp;€</td>
                                        </tr>
                                        <tr>
                                            <td>Navigation&nbsp;<?= ($navBase === $seuilBase * 1.5) ? 'avancée' : 'simple' ?></td>
                                            <td class="textR">x1</td>
                                            <td class="textR"><?= $navBase ?>&nbsp;€</td>
                                        </tr>
                                        <?php
                                            foreach ($optionsActives as $nom => $val) {
                                                echo "<tr>";
                                                echo "<td>{$nom}</td>";
                                                echo '<td class="textR">1</td>';
                                                echo "<td class='textR'>{$val}&nbsp;€</td>";
                                                echo "</tr>";
                                            }
                                        ?>
                                    </tbody>
                                </table>
                                <div class="summary">
                                    <div class="summaryrow">
                                        <span>TOTAL HT:</span>
                                        <span><strong><?= $totalCalc ?>&nbsp;€</strong></span>
                                    </div>
                                    <div class="summaryrow">
                                        <span>TVA (20%):</span>
                                        <span><strong><?= $totalTVA ?>&nbsp;€</strong></span>
                                    </div>
                                    <div class="divider"></div>
                                    <div class="summaryrow total">
                                        <span>TOTAL TTC:</span>
                                        <span><?= $totalCalcTVA ?>&nbsp;€</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="containerBTNsDevis FlexCenter2">
                                <button onclick="imprimerDiv()">Imprimer</button>
                                <button class="todelete" onclick="megaBlockedModalOpened('megaBlockedModalDEVIS', 's2MarkedArea')">Supprimer</button>
                            </div>
                        </div>

                        <div id="megaBlockedModalDEVIS" class="megaBlockModal FlexCenter">
                            <div id="TodeleteDevis" class="classpopupDaleteDef FlexCenter">
                                <p class="FlexCenter">
                                    Êtes-vous sûr de vouloir supprimer votre devis&nbsp;?
                                    <br><mark>Votre devis sera supprimé définitivement</mark>
                                </p>
                                <main class="FlexCenter2">
                                    <form id="deleteDevisDef" method="POST">
                                        <button class="logoutButton" type="submit" name="deleteDevisAutoManu">Supprimer</button>
                                    </form>
                                    <button onclick="openTHIStoDEL('megaBlockedModalDEVIS', 's2MarkedArea')">Annuler</button>
                                </main>
                            </div>
                        </div>
                        
                        <div id="toImpress" style="display: none;"> <?php include 'source/devis.php'; ?> </div>
                        <script>
                            function imprimerDiv() {
                                var contenu = document.getElementById("toImpress").innerHTML;
                                var fenetre = window.open('', '', 'width=800,height=600');
                                fenetre.document.write('<html><head><title>Devis</title></head><body>');
                                fenetre.document.write(contenu);
                                fenetre.document.write('</body></html>');
                                fenetre.document.close();
                                fenetre.print();
                                fenetre.close();
                            }
                        </script>

                    </div>
                    <div id="t3MarkedArea" class="sectionsDelimitedAreas FlexCenter">
                        <hr>
                        <div id="statusCO-0" class="creatExceptionAA" style="display:<?= $statu === 0 ? 'block' : 'none' ?> !important;">
                            <div class="classContentSpeCLS FlexCenter2">
                                <div class="statusAnim FlexCenter"><i class="fa-solid fa-x"></i></div>
                                <h1>Aucune commande</h1>
                            </div>
                            <div class="FlexCenter classContentSpeContentCLS">
                                <p>Voulez-vous passer commande chez nous ?<br>Faites un <a href="index?page=estimate" target="_self">devis en ligne gratuit</a>.</p>
                            </div>
                        </div>
                        <div id="statusCO-1" class="creatExceptionAA" style="display:<?= $statu === 1 ? 'block' : 'none' ?> !important;">
                            <div class="classContentSpeCLS FlexCenter2">
                                <div class="statusAnim FlexCenter"><i class="fa-solid fa-check"></i></div>
                                <h1>Commande passée, merci !</h1>
                            </div>
                            <div class="FlexCenter classContentSpeContentCLS">
                                <p>Nous allons bientôt prendre en charge votre commande.
                                    <br><i class="fa-solid fa-arrow-right-long"></i> " <mark><?= htmlspecialchars($nom_commande) ?></mark> "
                                </p>
                            </div>
                        </div>
                        <div id="statusCO-2" class="creatExceptionAA" style="display:<?= $statu === 2 ? 'block' : 'none' ?> !important;">
                            <div class="classContentSpeCLS FlexCenter2">
                                <div class="statusAnim FlexCenter"><i class="fa-solid fa-circle"></i></div>
                                <h1>En cours de préparation</h1>
                            </div>
                            <div class="FlexCenter classContentSpeContentCLS">
                                <p>Nous préparons votre commande.
                                    <br><i class="fa-solid fa-arrow-right-long"></i> " <mark><?= htmlspecialchars($nom_commande) ?></mark> "
                                </p>
                            </div>
                        </div>
                        <div id="statusCO-3" class="creatExceptionAA" style="display:<?= $statu === 3 ? 'block' : 'none' ?> !important;">
                            <div class="classContentSpeCLS FlexCenter2">
                                <div class="statusAnim FlexCenter"><i class="fa-solid fa-check"></i></div>
                                <h1>Commande Livrée !</h1>
                            </div>
                            <div class="FlexCenter classContentSpeContentCLS">
                                <p>Votre commande est désormais disponible.
                                    <br><i class="fa-solid fa-arrow-right-long"></i> " <mark><?= htmlspecialchars($nom_commande) ?></mark> "
                                </p>
                            </div>
                            <div class="FlexCenter DownloadTheFinalVDOC">
                                <a href="download.php" target="_self">
                                    <i class="fa-solid fa-download"></i>
                                    <span>Télécharger</span>
                                </a>
                            </div>
                        </div>
                        <div id="statusCO-4" class="creatExceptionAA" style="display:<?= $statu === 4 ? 'block' : 'none' ?> !important;">
                            <div class="classContentSpeCLS FlexCenter2">
                                <div class="statusAnim FlexCenter"><i class="fa-solid fa-circle"></i></div>
                                <h1>Livraison prolongée</h1>
                            </div>
                            <div class="FlexCenter classContentSpeContentCLS">
                                <p>Nous avons besoin davantage de temps pour finaliser votre commande.
                                    <br><i class="fa-solid fa-arrow-right-long"></i> " <mark><?= htmlspecialchars($nom_commande) ?></mark> "
                                </p>
                            </div>
                        </div>
                    </div>
                    <div id="f4MarkedArea" class="sectionsDelimitedAreas FlexCenter">
                        <hr>
                        <div class="FlexCenter2 classedOnclickBTNsPRIX">
                            <div class="ContentForBTNSF4">
                                <h1>Paramètres</h1>
                                <h3 style="font-weight: 500;">Affichage&nbsp;:</h3>
                                <div class="contentElementsTYPESBTNS_settings">
                                    <button id="buttonHTTOTTC" onclick="TTCEnabledOR('TTC')">
                                        <span class="iconELEToggle_settings"></span>
                                    </button>
                                    <p>Prix TTC</p>
                                </div>
                                <div class="contentElementsTYPESBTNS_settings">
                                    <button id="buttonTTCTOHT" onclick="TTCEnabledOR('HT')">
                                        <span class="iconELEToggle_settings"></span>
                                    </button>
                                    <p>Prix HT</p>
                                </div>
                                <script>
                                    document.addEventListener("DOMContentLoaded", () => { updateDisplayBTN(localStorage.getItem("affichage") || "HT") });
                                </script>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <script>
                const container = document.getElementById('thissection');
                const buttons = document.querySelectorAll('[data-target]');
                const sections = [...buttons].map(btn =>
                    document.getElementById(btn.dataset.target)
                );
                buttons.forEach((btn, index) => {

                    btn.addEventListener('click', () => {

                        if (btn.dataset.target === "f1MarkedArea") { offsetAddon = 0; }
                        else if (btn.dataset.target === "s2MarkedArea") { offsetAddon = 10; }
                        else if (btn.dataset.target === "t3MarkedArea") { offsetAddon = 15; }
                        else if (btn.dataset.target === "f4MarkedArea") { offsetAddon = 25; };

                        buttons.forEach(b => b.classList.remove('customBORDERUS'));
                        btn.classList.add('customBORDERUS');
                        const target = sections[index];
                        const containerRect = container.getBoundingClientRect();
                        const targetRect = target.getBoundingClientRect();
                        const offset = targetRect.top - containerRect.top + container.scrollTop;
                        container.scrollTo({ top: offset + offsetAddon, behavior: 'smooth' });
                    });


                });
                container.addEventListener('scroll', () => {
                    const containerTop = container.getBoundingClientRect().top;
                    let activeIndex = 0;
                    sections.forEach((section, index) => {
                        const rect = section.getBoundingClientRect();
                        if (rect.top - containerTop <= 350) {
                            activeIndex = index;
                        }
                    });
                    buttons.forEach((btn, i) => { btn.classList.toggle('customBORDERUS', i === activeIndex); });
                });
            </script>

        <?php endif; ?>
    </div>
</section>
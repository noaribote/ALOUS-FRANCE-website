<section id="ImgTxt"></section>
<section id="mainSection" class="responsiveToClose_mainSection_home" style="margin-bottom: calc(var(--FOOTERheight) + 50px + var(--thisPADDINGA));">
    <div class="FlexCenter responsiveNotDisplayed_ELT0275">
        <div class="bouleSame">
            <div class="FlexCenter first_content">
                <h3>Créez votre <mark>site web</mark> pro</h3>
                <button id="button_scroll" onclick="window.scrollTo({ top: 785, behavior: 'smooth' });">
                    <i class="fa-solid fa-arrow-down"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="classForResponsiveResponsabilitiesNamed_TEXT FlexCenter">
        <div class="FlexCenter">
            <h1>
                Faites&nbsp;créer&nbsp;votre
                <br><span><mark>site&nbsp;web</mark><br>&nbsp;pro</span>
                <!-- <br>Devis&nbsp;GRATUIT -->
            </h1>
        </div>
        <button onclick="window.scrollTo({ top: 660, behavior: 'smooth' });">
            <i class="fa-solid fa-angles-down"></i>
        </button>
    </div>

    <div class="infosdivs FlexCenter2">
        <div class="alt1 FlexCenter">
            <h2 class="FlexCenter2">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>Livraison rapide</span>
            </h2>
            <p>
                Grâce à nos procédés optimisés,
                nous développons et livrons votre commande en un temps record,
                sans compromis sur la qualité.
                Bénéficiez d’un service prêt à l’emploi en quelques jours seulement.
            </p>
        </div>
        <div class="alt2 FlexCenter">
            <h2 class="FlexCenter2">
                <i class="fa-solid fa-headset"></i>
                <span>Prise en charge immédiate</span>
            </h2>
            <p>
                Pas d’attente :
                nous nous mobilisons à votre demande afin d'analyser vos besoins et de démarrer le travail.
                Profitez d’un accompagnement réactif,
                dédié et sur-mesure dès le premier jour.
            </p>
        </div>
    </div>

    <div class="FlexCenter">
        <div class="FlexCenter2 usersProfilSetupPage classCommune HomeResponsiveResponsability">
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
                    <div class="cf-turnstile" data-sitekey="0x4AAAAAACnt4y2T-li5Ac14"></div>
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
                    <div class="cf-turnstile" data-sitekey="0x4AAAAAACnt4y2T-li5Ac14"></div>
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
                <a id="pageUserRedirection_AfterCO" class="FlexCenter" href="index?page=user" target="_self">
                    <span class="ssZ"><i class="fa-solid fa-circle-user"></i></span>
                    <span class="ssA">
                        <span style="text-transform: uppercase;">
                            <?= $_SESSION['nom'] ?? 'Nom'; ?>
                        </span>
                        <?= mb_convert_case($_SESSION['prenom'] ?? 'Prénom', MB_CASE_TITLE, "UTF-8"); ?>
                    </span>
                    <span class="ssB">Mon Compte & mes Commandes&nbsp;&nbsp;&nbsp;<i class="fa-solid fa-caret-right"></i></span>
                </a>
            <?php endif; ?>
        </div>
    </div>


    <div class="empiet">
        <div class="FlexCenter">
            <div id="content_div_for_GRID" class="grid_content_div">
                <div id="grid_elt0"></div>
                <div id="grid_elt1" class="FlexCenter">
                    <h1>Fait-main</h1>
                    <p>
                        Créations façonnées à la main et s'adaptent à vos envies
                    </p>
                    <div class="deco_backgroundELT"></div>
                    <div class="deco_backgroundELTsecond"></div>
                </div>
                <div id="grid_elt2" class="FlexCenter">
                    <h1>Sur-mesure</h1>
                    <p>
                        Un site web dédié est un site web unique
                    </p>
                    <div class="deco_backgroundELT"></div>
                    <div class="deco_backgroundELTsecond"></div>
                </div>
                <div id="grid_elt3" class="FlexCenter">
                    <h1>Dans l'action</h1>
                    <p>
                        Avec nous, ça bouge, ça crée, et ça se concrétise
                    </p>
                    <div class="deco_backgroundELT"></div>
                    <div class="deco_backgroundELTsecond"></div>
                </div>
                <div id="grid_elt4" class="FlexCenter">
                    <h1>Fait en France</h1>
                    <p>
                        Nous assumons le travail de qualité française
                    </p>
                    <div class="deco_backgroundELT"></div>
                    <div class="deco_backgroundELTsecond"></div>
                </div>
            </div>
        </div>
    </div>
</section>

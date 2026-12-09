<?php

    // pages sys (searchPHP)
    $page = $_GET['page'] ?? 'home';

    $pages = [
        'home'       => 'home.php',
        'estimate'   => 'estimate.php',
        'works'      => 'works.php',
        'developers' => 'developers.php',
        'news'       => 'news.php',
        'services'   => 'services.php',
        'user'       => 'user.php',
        'forgot'     => 'forgot.php',
        'reset'      => 'reset.php',
    ];

    if (!array_key_exists($page, $pages)) {
        header("Location: error/404.html");
        exit;
    }






    // session + require (searchPHP) 
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_samesite', 'Strict');
    session_start();


    require_once 'config/database.php';
    require_once 'config/smtp.php';
    require_once 'config/components/fonctions.php';
    require 'tools/PHPMailer/src/PHPMailer.php';
    require 'tools/PHPMailer/src/SMTP.php';
    require 'tools/PHPMailer/src/Exception.php';




    // recup commandes (searchPHP)
    $stmt = $pdo->prepare("
        SELECT nom_cm, statu 
        FROM orders 
        WHERE id_users = :user_id
    ");
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $nom_commande = $row ? $row['nom_cm'] : "Erreur lors du chargement. Veuillez réessayer ultérieurement.";
    $statu = $row ? (int)$row['statu'] : 0;





   // Modifier infos personnelles (searchPHP)
    if (isset($_POST['modifiedINFOS'])) {

        // Flags d'erreurs
        $erreurWHAT = false;
        $erreurMDPCompo = false;
        $erreurMDPDuo = false;

        if (!isset($_SESSION['user_id'])) {
            header("Location: error/403.html");
            exit;
        }

        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $current = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$current) {
            $erreurWHAT = true;
        }

        // Champs protégés
        $nom = trim($_POST['nom']) !== '' ? trim($_POST['nom']) : $current['nom'];
        $prenom = trim($_POST['prenom']) !== '' ? trim($_POST['prenom']) : $current['prenom'];

        if (!empty($_POST['email']) && filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $email = $_POST['email'];
        } else {
            $email = $current['email'];
        }

        // Champs supprimables
        $telephone = trim($_POST['telephone']) !== '' ? trim($_POST['telephone']) : null;

        // Mot de passe (optionnel)
        if (!empty($_POST['password']) || !empty($_POST['password_confirm'])) {

            if (empty($_POST['password']) || empty($_POST['password_confirm'])) {
                $erreurMDPDuo = true;
            }

            if ($_POST['password'] !== $_POST['password_confirm']) {
                $erreurMDPDuo = true;
            }

            if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{7,}$/', $_POST['password'])) {
                $erreurMDPCompo = true;
            }

            $passwordHash = password_hash($_POST['password'], PASSWORD_ARGON2ID);
        } else {
            $passwordHash = $current['password'];
        }

        // Mise à jour uniquement si aucune erreur
        if (!$erreurWHAT && !$erreurMDPCompo && !$erreurMDPDuo) {

            $stmt = $pdo->prepare("
                UPDATE users 
                SET nom = ?, prenom = ?, email = ?, telephone = ?, password = ?
                WHERE id = ?
            ");

            $stmt->execute([
                htmlspecialchars($nom),
                htmlspecialchars($prenom),
                $email,
                $telephone,
                $passwordHash,
                $_SESSION['user_id']
            ]);

            // Mise à jour session
            $_SESSION['nom'] = $nom;
            $_SESSION['prenom'] = $prenom;
            $_SESSION['email'] = $email;
            $_SESSION['telephone'] = $telephone;

            header("Location: index?page=user");
            exit;
        }
    }





    // Modifier infos entreprise (searchPHP)
    if (isset($_POST['modifiedINFOSentreprise'])) {

        if (!isset($_SESSION['user_id'])) {
            header("Location: error/403.html");
            exit;
        }

        // Flags d'erreurs (ici on pourrait ajouter des validations si nécessaire)
        $erreurEntreprise = false;

        $entreprise = trim($_POST['entreprise']) !== '' ? trim($_POST['entreprise']) : null;
        $siretsiren = trim($_POST['siretsiren']) !== '' ? trim($_POST['siretsiren']) : null;
        $codePostal = trim($_POST['codePostal']) !== '' ? trim($_POST['codePostal']) : null;
        $ville = trim($_POST['ville']) !== '' ? trim($_POST['ville']) : null;
        $adresse = trim($_POST['adresse']) !== '' ? trim($_POST['adresse']) : null;

        // Mise à jour uniquement si aucune erreur
        if (!$erreurEntreprise) {

            $stmt = $pdo->prepare("
                UPDATE users 
                SET entreprise = ?, siretsiren = ?, codePostal = ?, ville = ?, adresse = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $entreprise,
                $siretsiren,
                $codePostal,
                $ville,
                $adresse,
                $_SESSION['user_id']
            ]);

            // Mise à jour session
            $_SESSION['entreprise'] = $entreprise ?? 'Non renseigné';
            $_SESSION['siretsiren'] = $siretsiren ?? 'Non renseigné';
            $_SESSION['codePostal'] = $codePostal ?? 'Non renseigné';
            $_SESSION['ville'] = $ville ?? 'Non renseigné';
            $_SESSION['adresse'] = $adresse ?? 'Non renseigné';

            header("Location: index?page=user");
            exit;
        }
    }



    // déconnexion (searchPHP)
    if (isset($_POST['logout'])) {
        session_destroy();
        header("Location: index?page=home");
        exit;
    }



    // mdp oublié (searchPHP)
    use PHPMailer\PHPMailer\PHPMailer;

    if (isset($_POST['forgotPSW'])) {

        // Honeypot anti-bot
        if (!empty($_POST['website'])) {
            header("Location: index?page=forgot&sent=1");
            exit;
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

        if ($email) {

            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {

                $now = time();
                $lastAttempt = $user['reset_last_attempt']
                    ? strtotime($user['reset_last_attempt'])
                    : 0;

                // 1 demande minimum toutes les 60 secondes
                if ($lastAttempt > $now - 60) {
                    header("Location: index?page=forgot&sent=1");
                    exit;
                }

                // Max 5 demandes / heure
                if (
                    $user['reset_attempts'] >= 5 &&
                    $lastAttempt > $now - 3600
                ) {
                    header("Location: index?page=forgot&sent=1");
                    exit;
                }

                $token = bin2hex(random_bytes(32));
                $tokenHash = password_hash($token, PASSWORD_DEFAULT);
                $expire = date('Y-m-d H:i:s', $now + 3600);

                $pdo->prepare("
                    UPDATE users 
                    SET reset_token_hash = ?, 
                        reset_expire = ?, 
                        reset_attempts = reset_attempts + 1,
                        reset_last_attempt = NOW()
                    WHERE id = ?
                ")->execute([$tokenHash, $expire, $user['id']]);

                $resetLink = "https://www.alous.fr/index?page=reset&token=" . $token;
                
                $mail = new PHPMailer(true);
                $mail->CharSet = 'UTF-8';
                $mail->Encoding = 'base64';

                try {

                    $mail->isSMTP();
                    $mail->Host       = SMTP_HOST;
                    $mail->SMTPAuth   = true;
                    $mail->Username   = SMTP_USER;
                    $mail->Password   = SMTP_PASS;
                    $mail->Port       = SMTP_PORT;

                    // Correspondance port / sécurité
                    if (SMTP_PORT == 465) {
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    } else {
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    }

                    $mail->setFrom(SMTP_USER, 'ALOUS FRANCE');
                    $mail->addAddress($email);

                    $mail->isHTML(true);
                    $mail->Subject = 'Réinitialisation mot de passe';
                    $mail->Body    = '
                        <!DOCTYPE html>
                        <html lang="fr-FR">
                        <head>
                        <meta charset="UTF-8">
                        </head>
                        <body style="font-family: Arial, sans-serif; line-height:1.6;">

                        <div style="height: auto; position: relative; background-color: rgb(3, 14, 44); border-radius: 5px; padding: 5px 20px;">
                        <img src="https://alous.fr/db/content/image/logo/logo-500x500-removedBG.png" style="
                        position: absolute;
                        top: 5%; left: 2.5%;
                        width: auto; height: 80px;
                        ">

                        <h2 style="color: white;">Bonjour,</h2>

                        <p style="color: white;">Nous avons reçu une demande de réinitialisation du mot de passe pour votre compte Alous.
                        Si vous êtes à l\'origine de cette opération, cliquez sur le bouton ci-dessous :
                        </p>
                        </div>

                        <div style="position: relative; margin:50px 0;">
                            <p style="font-style: italic; display: flex; justify-content: center;">
                            <a href="'.$resetLink.'" 
                            style="font-style: normal; display:inline-block;padding:12px 20px;background:#006eff;color:#fff;text-decoration:none;border-radius:15px;">
                            Réinitialiser mon mot de passe
                            </a>
                            </p><p style="display: flex; justify-content: center;">Expire dans 1 heure</p>
                        </div>

                        <p style="text-align: center; background: #e9e9ed; padding: 5px;">Si vous n\'avez pas effectué cette demande, vous pouvez ignorer cet e-mail en toute sécurité.</p>

                        <hr>

                        <p style="font-size:12px;color:#666;"">
                            E-mail envoyé automatiquement par ALOUS FRANCE.<br>
                            Ne pas répondre à ce message.
                        </p>

                        </body>
                        </html>
                    ';
                    $mail->AltBody = "Bonjour,\n\nNous avons reçu une demande de réinitialisation.\n\nLien : $resetLink\n\nValide 1 heure.\n\nSi vous n'êtes pas à l'origine, ignorez ce message.";

                    $mail->addReplyTo('systeme-client@alous.fr', 'Système automatique de ALOUS FRANCE');
                    $mail->Sender = SMTP_USER;
                    $mail->MessageID = '<'.uniqid().'@alous.fr>';
                    $mail->XMailer = ' ';

                    $mail->send();

                } catch (Exception $e) { }
            }
        }

        // PRG pattern obligatoire
        header("Location: index?page=forgot&sent=1");
        exit;
    }




    // Reset password (searchPHP)
    if (isset($_POST['submitRESET'])) {

        $RESETcompoErr = false;
        $RESETmdpDiffErr = false;

        if (!isset($_GET['token']) || empty($_GET['token'])) {
            header("Location: error/401.html");
            exit;
        }

        $token = $_GET['token'];

        $stmt = $pdo->prepare("
            SELECT id, reset_token_hash 
            FROM users 
            WHERE reset_expire > NOW()
        ");
        $stmt->execute();

        $user = null;

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if ($row['reset_token_hash'] && password_verify($token, $row['reset_token_hash'])) {
                $user = $row;
                break;
            }
        }

        if (!$user) {
            header("Location: error/419.html");
            exit;
        }

        $password = $_POST['passwordRESET'] ?? '';
        $confirm  = $_POST['confirmRESET'] ?? '';

        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{7,}$/', $password)) {
            $RESETcompoErr = true;
        } else {

            if ($password !== $confirm) {
                $RESETmdpDiffErr = true;
            } else {

                if (!$RESETcompoErr && !$RESETmdpDiffErr) {
                    $hash = password_hash($password, PASSWORD_ARGON2ID);

                    $pdo->prepare("
                        UPDATE users 
                        SET password = ?, 
                            reset_token_hash = NULL,
                            reset_expire = NULL,
                            reset_attempts = 0
                        WHERE id = ?
                    ")->execute([$hash, $user['id']]);

                    header("Location: index?page=home&success=1");
                    exit;
                }

            }

        }
    }






    // devis auto (searchPHP)
    if (!isset($_SESSION['form_token'])) {
        regenTokenPOSTDEVIS();
    }

    if (isset($_POST['generationDevis'])) {

        if (!isset($_POST['token']) || $_POST['token'] !== $_SESSION['form_token']) {
            header("Location: error/400.html");
            exit;
        }

        $options = $_POST['options'] ?? [];
        $data = [
            'seuil'     => $_POST['seuil'] ?? null,
            'designSTA' => $_POST['designSTA'] ?? null,
            'designSTY' => $_POST['designSTY'] ?? null,
            'navTYP'    => $_POST['navTYP'] ?? null,
            'opSDC'     => in_array('SYS_co', $options) ? 1 : 0,
            'opSDP'     => in_array('SYS_pa', $options) ? 1 : 0,
            'opSDFB'    => in_array('SYS_fb', $options) ? 1 : 0,
            'opSDF'     => in_array('SYS_fo', $options) ? 1 : 0,
            'opES'      => in_array('OP_ems', $options) ? 1 : 0,
            'opIDP'     => in_array('OP_idp', $options) ? 1 : 0,
            'opM3D'     => in_array('OP_m3d', $options) ? 1 : 0,
            'heb'       => $_POST['heb'] ?? 0,
            'dureeValidi' => 0
        ];

        if (!isset($_SESSION['user_id'])) {
            $_SESSION['devis_temp'] = $data;
            $_SESSION['devis_temp_time'] = time();
            header("Location: index?page=user");
            exit;
        }

        saveDevis($pdo, $_SESSION['user_id'], $data);

        $_SESSION['flash'] = "Devis enregistré avec succès";
        regenTokenPOSTDEVIS();

        header("Location: index?page=estimate&devis=1");
        exit;
    }

    if (isset($_POST['deleteDevisAutoManu'])) {
        $requeteSQL = "UPDATE devis SET
                    seuil = NULL, designSTA = NULL, designSTY = NULL,
                    navTYP = NULL, opSDC = NULL, opSDP = NULL,
                    opSDFB = NULL, opSDF = NULL, opES = NULL, opIDP = NULL,
                    opM3D = NULL, heb = NULL
                    WHERE id_users = ?";
        $stmta = $pdo->prepare($requeteSQL);
        $stmta->execute([$_SESSION['user_id']]);
        $zresult = $stmta->fetch();

        header("Location: index?page=user");
        exit;
    }

?>
<!DOCTYPE html>
<html lang="fr-FR" translate="yes">
<head>
<meta charset="utf-8">
<title>ALOUS FRANCE | Développement de Sites & Services</title>
<link rel="icon" type="image/png" sizes="16x16" href="db/content/image/logo/logo-256x256.ico">
<link rel="stylesheet" href="db/css/style.css">
<link rel="stylesheet" href="db/css/nav.css">
<link rel="stylesheet" href="db/css/researchSYS.css">
<link rel="stylesheet" href="db/css/footer.css">
<link rel="stylesheet" href="db/css/main.css">
<link rel="stylesheet" href="db/css/loading.css">
<link rel="stylesheet" href="db/css/loaded.css">
<link rel="stylesheet" href="db/css/err.css">
<link rel="stylesheet" href="db/css/page/estimate.css">
<link rel="stylesheet" href="db/css/page/devs.css">
<link rel="stylesheet" href="db/css/page/servs.css">
<link rel="stylesheet" href="db/css/page/works.css">
<link rel="stylesheet" href="db/css/page/actu.css">
<link rel="stylesheet" href="db/css/page/user.css">
<link rel="stylesheet" href="db/css/page/forgot.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer">
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Suez+One&display=swap" rel="stylesheet">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="description" content="Développement WEB, Assistance, Maintenance | Devis Gratuits">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lozad/dist/lozad.min.js"></script>
<link rel="icon" href="favicon.ico" type="image/x-icon">
<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
<script type="application/ld+json">{"@context": "https://schema.org","@type": "WebSite","name": "ALOUS FRANCE","url": "https://www.alous.fr/"}</script>
<meta property="og:site_name" content="ALOUS FRANCE">
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.alous.fr">
<meta property="og:image" content="https://alous.fr/db/content/image/logo/logo-256x256.ico">
<meta name="theme-color" content="#006eff">
<meta name="twitter:card" content="summary_image">
<meta name="author" content="ALOUS FRANCE">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=print" />
<script async src="https://fundingchoicesmessages.google.com/i/pub-8769745729105064?ers=1" nonce="Un7pbDxBL0YKudShjl2LvQ"></script><script nonce="Un7pbDxBL0YKudShjl2LvQ">(function() {function signalGooglefcPresent() {if (!window.frames['googlefcPresent']) {if (document.body) {const iframe = document.createElement('iframe'); iframe.style = 'width: 0; height: 0; border: none; z-index: -1000; left: -1000px; top: -1000px;'; iframe.style.display = 'none'; iframe.name = 'googlefcPresent'; document.body.appendChild(iframe);} else {setTimeout(signalGooglefcPresent, 0);}}}signalGooglefcPresent();})();</script>
<meta name="color-scheme" content="light">
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" defer></script>
</head>
<body>
<section id="section_loading">
    <div class="loadingDIV FlexCenter2">
        <div class="C1"></div>
        <div class="C2"></div>
    </div>
</section>

<section id="section_loaded">
    <nav id="navbar-001" class="navdisplayed">

        <?php include 'db/html/source/mdpvalid.php'; ?>
        <?php $succededRESET = false; if (isset($_GET['success'])) { $succededRESET = true; } ?>
        <section id="RESETEDpasswordPOP" class="POPmdpVALID FlexCenter" style="display: <?= $succededRESET ? 'flex' : 'none' ?> !important;">
            <div class="FlexCenter">
                <h1>SUCCÈS !</h1>
                <p class="success"><i class="fa-solid fa-check"></i>&nbsp;Mot de passe réinitialiser avec succès !</p>
                <button class="loginButton" onclick="window.location.href = 'index?page=user';" style="width:100%  !important;">Se connecter</button>
                <button class="loginButton" onclick="ClosePopUPSTAR('RESETEDpasswordPOP')" style="width:100%  !important; color: black !important; background-color: var(--greatGREY) !important;">Fermer</button>
            </div>
            <script>
                if (document.getElementById('RESETEDpasswordPOP').style.display === "flex") { document.body.style.overflowY = "hidden"; }
            </script>
        </section>

        <?php $succededDEVIS = false; if (isset($_GET['devis'])) { $succededDEVIS = true; } ?>
        <section id="SUCCEDDEDDevisPOP" class="POPmdpVALID FlexCenter" style="display: <?= $succededDEVIS ? 'flex' : 'none' ?> !important;">
            <div class="FlexCenter">
                <h1>NOUVEAU DEVIS</h1>
                <p>Votre devis est désormais disponible dans votre espace utilisateur.</p>
                <button class="loginButton" onclick="window.location.href = 'index?page=user';" style="width:100%  !important;">Voir le devis</button>
                <button class="loginButton" onclick="ClosePopUPSTAR('SUCCEDDEDDevisPOP')" style="width:100%  !important; color: black !important; background-color: var(--greatGREY) !important;">Fermer</button>
            </div>
            <script>
                if (document.getElementById('SUCCEDDEDDevisPOP').style.display === "flex") { document.body.style.overflowY = "hidden"; }
            </script>
        </section>

        <a class="eventForResponsive" href="index?page=home">
            <div class="loadedDIV FlexCenter2">
                <div class="C1"></div>
                <div class="C2"></div>
            </div>
            <div class="markName">
                <h1>Alous</h1>
            </div>
        </a>
        <div class="offreCH"><p><i class='fa-solid fa-phone'></i>0611 270 226</p></div>
        <div class="paramsNAVBTN">
            <button onclick="ouvrirCO()" class="button_params" id="openBTN">
                <i class="fa-solid fa-circle-user"></i>
            </button>
            <button id="closeBTN" class="close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="paramsNAVBTNRespons">
            <button onclick="ResponsiveNavbarToggle()"><i class="fa-solid fa-bars"></i></button>
        </div>
        <div id="modalop" class="modalOpened animationCLS1">
            <?php if (!isset($_SESSION['user_id'])): ?>

            <form method="POST" id="loginBT">
                <input type="hidden" name="form_id" value="loginBT">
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
                <button type="button" onclick="toggleForms('registerBT','loginBT')">Créer un compte</button>
            </form>

            <form method="POST" id="registerBT">
                <input type="hidden" name="form_id" value="registerBT">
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
                <button type="button" onclick="toggleForms('loginBT','registerBT')">J'ai déjà un compte</button>
            </form>

            <script>
                document.getElementById("loginBT").addEventListener("submit", function(e) {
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
                document.getElementById("registerBT").addEventListener("submit", function(e) {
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
           

            <?php else: ?>
                <h2>Bonjour <span><?= mb_convert_case($_SESSION['prenom'] ?? 'Prénom', MB_CASE_TITLE, "UTF-8"); ?></span></h2>
                <p><?= $_SESSION['email'] ?? 'Adresse E-mail'; ?></p>
                <div class="modalGRIDcml">
                    <button class="ToFunctionTitleName" data-page="user">Compte</button>
                    <button class="ToFunctionTitleName" data-page="user">Commandes</button>
                </div>
                <button class="loginButton" onclick='window.open("https:\/\/share.google/FaFgUbn3xybOeFhGS", "_blank")'><i class="fa-brands fa-google"></i> Partagez votre expérience</button>
                <form method="POST">
                    <button class="logoutButton" type="submit" name="logout" style="width:100% !important;">Déconnexion</button>
                </form>
            <?php endif; ?>
        </div>
        <div id="ModalResponsiveTracedArea"></div>
        <div id="ModalResponsive" class="FlexCenter2 navbarDIV_bottom">
            <button id="CloseResponsive"><i class="fa-solid fa-xmark"></i></button>
            <div class="onlyResponsiveDiv FlexCenter2">
                <div class="C1"></div>
                <div class="C2"></div>
            </div>
            <a href="index?page=news" data-page="news" class="nav-link">
                <span><i class="fa-solid fa-bullhorn"></i>&nbsp;&nbsp;&nbsp;</span>Actualités
            </a>
            <a href="index?page=services" data-page="services" class="nav-link">
                <span><i class="fa-solid fa-person-chalkboard"></i>&nbsp;&nbsp;&nbsp;</span>Nos Services
            </a>
            <a href="<?= (strpos($_SERVER['HTTP_HOST'], 'www.') === 0) ? 'https://www.alous.fr/index?page=estimate' : 'https://alous.fr/index?page=estimate' ?>" target="_self">
                <span><i class="fa-solid fa-file-lines"></i>&nbsp;&nbsp;&nbsp;</span>Devis Automatique
            </a>
            <a href="index?page=works" data-page="works" class="nav-link">
                <span><i class="fa-solid fa-rocket"></i>&nbsp;&nbsp;&nbsp;</span>Missions
            </a>
            <a href="index?page=developers" data-page="developers" class="nav-link">
                <span><i class="fa-solid fa-user-group"></i>&nbsp;&nbsp;&nbsp;</span>Notre Equipe
            </a>
            <div class="contentBTNSCloseResponCLS FlexCenter">
                <?php if (!isset($_SESSION['user_id'])): ?>
                <button class="CloseResponsiveCLS loginButton" onclick="window.location.href = 'index?page=user';">Se connecter</button>
                <button class="CloseResponsiveCLS" onclick="window.location.href = 'index?page=user';">Créer un compte</button>
                <?php else: ?>
                    <button class="CloseResponsiveCLS" onclick="window.location.href = 'index?page=user';">Compte</button>
                    <button class="CloseResponsiveCLS" onclick="window.location.href = 'index?page=user';">Commandes</button>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <nav id="navbar-002" class="navNOTdisplayed">
        <button id="nv000BTN">
            <div class="loadedDIV FlexCenter2">
                <div class="C1"></div>
                <div class="C2"></div>
            </div>
            <div class="markName">
                <h1>Alous</h1>
            </div>
        </button>
    </nav>



    <div id="infoPOPUPStartLaunch" class="FlexCenter">
        <div class="infoPOPUPStartLaunch_f">
            <h1>COOKIES</h1>
            <p>
                Le site vous offre généreusement quelques cookies afin de vous remercier de votre passage.
                Ces cookies sont essentiels au fonctionnement du site et aucun d'entre eux n'est susceptible de sortir d'ici.
                Vous pouvez accéder à plus de détails concernant ces derniers dans notre <a href="https://alous.fr/documents#politique-de-confidentialite" target="_blank">politique de confidentialité (RGPD)</a>.
            </p>
            <img src="db/content/image/src/chocolateCookie.png">
            <button onclick="
                localStorage.setItem('cookiesLS', 'true');
                document.getElementById('infoPOPUPStartLaunch').style.display = 'none';
            ">J'ai compris</button>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (localStorage.getItem('cookiesLS') === "true") {
                document.getElementById('infoPOPUPStartLaunch').style.display = 'none';
            }
        });
    </script>



    <main id="content"> <?php require __DIR__ . '/db/html/' . $pages[$page]; ?> </main>
    <footer>
        <div class="allfooterFOOT FlexCenter">
            <div class="zoneforhyperlinks FlexCenter2">
                <div>
                    <iframe src="./src/widgets/000.html" class="iframeHere01035" loading="lazy" allowfullscreen></iframe>
                </div>
                <div class="zoneHyperLinks">
                    <div>
                        <h3>Informations</h3>
                        <ul>
                            <li><a href="https://alous.fr/google" target="_blank">Page Google</a></li>
                            <li><a href="index?page=developers" target="_self">Nos visages</a></li>
                            <li><a href="index?page=works" target="_self">Nos missions</a></li>
                            <li><a href="documents#plan" target="_self">Plan du Site</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3>ALOUS.FR</h3>
                        <ul>
                            <li><a href="documents#cgv" target="_self" id="ResponsiveTextCGV">Conditions Générales de Vente</a></li>
                            <li><a href="documents#cgu" target="_self" id="ResponsiveTextCGU">Conditions Générales d'Utilisation</a></li>
                            <li><a href="documents#politique-de-confidentialite" target="_self" id="ResponsiveTextCGV">Politique de Confidentialité</a></li>
                            <li><a href="documents#mentions-legales" target="_self">Mentions Légales</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3>Besoin d'aide</h3>
                        <ul>
                            <li><a href="documents#report" target="_self">Signalez un problème</a></li>
                            <li><a href="documents#solutions" target="_self">Questions fréquentes (FAQ)</a></li>
                            <li><p>service-client@alous.fr</p></li>
                        </ul>
                    </div>
                    <div>
                        <h3>Contactez-nous</h3>
                        <ul>
                            <li>
                                <p>
                                    <!-- <i id="numINFO" class="fa-solid fa-circle-info"></i> -->
                                    <span id="TelResponsiveMethode"></span>
                                </p>
                                <!-- <div id="numHoveredINFO" class="FlexCenter">
                                    <p>Ouvert le mercredi et le samedi de 14h à 17h</p>
                                </div>
                                <script>
                                    const numINFO = document.getElementById("numINFO");
                                    const numHoveredINFO = document.getElementById("numHoveredINFO");

                                    numINFO.addEventListener("click", () => {
                                        numHoveredINFO.style.display = "block";
                                        numHoveredINFO.style.animation = "toUndisplayELT 4.5s forwards";
                                        setTimeout(() => {
                                            numHoveredINFO.style.display = "none";
                                        }, 4500);
                                    });
                                </script> -->
                            </li>
                            <li><p>contact@alous.fr</p></li>
                            <li><a href="index?page=developers" target="_self">Contact ciblé</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="FlexCenter">
                <div class="socialMediaALOUS FlexCenter">
                    <a class="FlexCenter" href="https://www.linkedin.com/company/alous-france" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a class="FlexCenter" href="https://www.youtube.com/@alousfrance" target="_blank"><i class="fa-brands fa-youtube"></i></a>
                    <a class="FlexCenter" href="https://www.tiktok.com/@alousfrance" target="_blank"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
            <div id="iframeDevlpdALOUS">
                <iframe src="./src/widgets/001.html" style="border:none; width:100%; height:100%; overflow:hidden;" loading="lazy" allowfullscreen></iframe>
            </div>
        </div>
        <div class="FlexCenter">
            <div id="s61365832875973190593-justForResponsiveDetails" class="FlexCenter">
                <p style="margin: 10px;">
                    Les prix TTC affichés sont susceptibles de varier selon le pays de résidence du client et incluent la TVA française en vigueur
                </p>
                <div class="FlexCenter2">

                    <span>SIRET: 10324840700019</span>
                    <hr class="hr-vertic">
                    <span>SIREN: 103248407</span>

                </div>
                <p>
                    ©&nbsp;2026 - <span class="anneeACTUELd">0000</span> ALOUS FRANCE
                </p>
            </div>
        </div>
    </footer>
</section>
</body>
<script src="db/js/main.js"></script>
<script src="db/js/pops.js"></script>
<script src="db/js/searchbase.js"></script>
<script src="db/js/logResg.js"></script>
<script src="db/js/BasedLocalStorage.js" defer></script>
</html>
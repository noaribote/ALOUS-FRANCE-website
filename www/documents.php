<?php
    session_start();

    if (!isset($_SESSION['signalements'])) {
        $_SESSION['signalements'] = [];
    }

    if (isset($_POST['SignalementBTN'])) {
        $email = htmlspecialchars($_POST['emailPerson']);
        $description = htmlspecialchars($_POST['descriptionPerson']);

        $now = time();

        //  On garde seulement les envois de la dernière heure
        $_SESSION['signalements'] = array_filter($_SESSION['signalements'], function($timestamp) use ($now) {
            return ($now - $timestamp) < 3600;
        });

        // Si quota dépassé
        if (count($_SESSION['signalements']) >= 2) {
            header("Location: " . $_SERVER['PHP_SELF'] . "?quotaExceeded=1");
            exit();
        }

        //  Sinon on envoie
        $to = "service-client@alous.fr";
        $subject = "Problème détecté";

        $message = "Un utilisateur a signalé un problème.\n\n";
        $message .= "E-mail : " . $email . "\n\n";
        $message .= "Message :\n" . $description;

        $headers = "From: systeme-client@alous.fr\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";

        if (mail($to, $subject, $message, $headers)) {
            // On enregistre l'envoi
            $_SESSION['signalements'][] = $now;

            header("Location: " . $_SERVER['PHP_SELF'] . "?signalementSent=1");
            exit();
        } else {
            echo "Erreur lors de l'envoi.";
        }
    }
?>
<!DOCTYPE html>
<html lang="fr-FR" translate="yes">
<head>
<meta charset="utf-8">
<title>ALOUS FRANCE | Informations, aides et actualités</title>
<link rel="icon" type="image/png" sizes="16x16" href="db/content/image/logo/logo-256x256.ico">
<link rel="stylesheet" href="db/css/style.css">
<link rel="stylesheet" href="db/css/err.css">
<link rel="stylesheet" href="db/css/page/doc.css">
<link rel="stylesheet" href="db/css/page/arts.css">
<link rel="stylesheet" href="db/css/page/actu.css">
<link rel="stylesheet" href="db/css/page/sitemap.css">
<link rel="stylesheet" href="db/css/page/faq-pb.css">
<link rel="stylesheet" href="db/css/page/status.css">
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
<script async src="https://fundingchoicesmessages.google.com/i/pub-8769745729105064?ers=1" nonce="Un7pbDxBL0YKudShjl2LvQ"></script><script nonce="Un7pbDxBL0YKudShjl2LvQ">(function() {function signalGooglefcPresent() {if (!window.frames['googlefcPresent']) {if (document.body) {const iframe = document.createElement('iframe'); iframe.style = 'width: 0; height: 0; border: none; z-index: -1000; left: -1000px; top: -1000px;'; iframe.style.display = 'none'; iframe.name = 'googlefcPresent'; document.body.appendChild(iframe);} else {setTimeout(signalGooglefcPresent, 0);}}}signalGooglefcPresent();})();</script>
<meta name="color-scheme" content="light">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<header>
    <button class="TitlePageName" onclick="toThisPage('index', 'home')">ALOUS<span id="deletedItem2759">&nbsp;FRANCE</span></button>
    <nav id="navbarELT-DOC">
        <button id="CloseNavbarDOC" onclick="responsiveNavbarDOCS(false)"><i class="fa-solid fa-xmark"></i></button>
        <button class="navDOC" onclick="showDOC('maincontent')">Accueil</button>
        <button class="navDOC" onclick="showDOC('texts')">Textes légales</button>
        <button class="navDOC" onclick="showDOC('maincontent')">Actualités</button>
        <p id="displayONLYresponsiveDOC">©&nbsp;<span class="anneeACTUELd">0000</span>&nbsp;ALOUS FRANCE. Tous droits réservés.</p>
    </nav>
    <button class="responsivenavbarDOC" onclick="responsiveNavbarDOCS(true)"><i class="fa-solid fa-bars"></i></button>
</header>
<section class="container">
    <main id="content">
        <div id="maincontent" class="doc active"><?php include 'db/html/articles/welcome.php'; ?></div>
        <div id="texts" class="doc"><?php include 'db/html/articles/texts.php'; ?></div>
        <div id="plan" class="doc"><?php include 'db/html/articles/sitemap.php'; ?></div>
        <div id="status" class="doc"><?php include 'db/html/articles/status.php'; ?></div>
        <div id="solutions" class="doc"><?php include 'db/html/articles/solutions.php'; ?></div>
        <div id="premiers-pas-030426" class="doc"><?php include 'db/html/articles/030426-premiers-pas.php'; ?></div>
        <div id="marque-deposee-030426" class="doc"><?php include 'db/html/articles/030426-marque-deposee.php'; ?></div>
        <div id="entreprise-cree-030426" class="doc"><?php include 'db/html/articles/030426-entreprise-cree.php'; ?></div>
        <div id="domaine-achete-030426" class="doc"><?php include 'db/html/articles/030426-domaine-achete.php'; ?></div>
    </main>
</section>
<footer>
    <span>© <span class="anneeACTUELd">0000</span> ALOUS FRANCE. Tous droits réservés.</span>
</footer>
<script src="db/js/main.js"></script>
<script src="db/js/mainDOC.js"></script>
<script src="db/js/pops.js"></script>
<script src="db/js/diagram.js"></script>
</body>
</html>
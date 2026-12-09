<?php
    header('Content-Type: application/json');

    session_start();
    require_once '../database.php';
    require_once 'fonctions.php';





    // TurnStile Cloudflares (searchPHP)
    require_once '../cloudflares.php';
    function verifyTurnstile($secret, $token) {
        $verify = file_get_contents(
            "https://challenges.cloudflare.com/turnstile/v0/siteverify",
            false,
            stream_context_create([
                'http' => [
                    'method'  => 'POST',
                    'header'  => "Content-type: application/x-www-form-urlencoded",
                    'content' => http_build_query([
                        'secret' => $secret,
                        'response' => $token,
                        'remoteip' => $_SERVER['REMOTE_ADDR']
                    ])
                ]
            ])
        );
        return json_decode($verify);
    }
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['cf-turnstile-response'])) {

        $result = verifyTurnstile($secret, $_POST['cf-turnstile-response']);
        if ($result->success) {



            // register (searchPHP)
            if (isset($_POST['form_id']) && ($_POST['form_id'] === 'registerBT' || $_POST['form_id'] === 'registerBT-2')) {

                $nom = trim($_POST['nom']);
                $prenom = trim($_POST['prenom']);
                $entreprise = trim($_POST['entreprise']) ?: null;
                $telephone = trim($_POST['telephone']) ?: null;
                $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
                $password = $_POST['password'];
                $password_confirm = $_POST['password_confirm'];

                // Initialisation des flags
                $erreurMDPDuo = false;
                $erreurMDPCompo = false;
                $erreurCOMPTE = false;

                // Vérifications
                if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{7,}$/', $password)) {
                    $erreurMDPCompo = true;
                    echo json_encode(["erreur" => "erreurMDPCompo"]);
                    exit;
                } elseif (!$email || $password !== $password_confirm) {
                    $erreurMDPDuo = true;
                    echo json_encode(["erreur" => "erreurMDPDuo"]);
                    exit;
                } else {
                    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                    $check->execute([$email]);
                    if ($check->rowCount()) {
                        $erreurCOMPTE = true;
                        echo json_encode(["erreur" => "erreurCOMPTE"]);
                        exit;
                    }
                }

                // Si aucune erreur, on insère
                if (!$erreurMDPDuo && !$erreurMDPCompo && !$erreurCOMPTE) {

                    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    $hash = password_hash($password, PASSWORD_ARGON2ID);
                    $adresse = null;
                    $ville = null;
                    $codePostal = null;
                    $siretsiren = null;
                    try {
                        $pdo->beginTransaction();
                        $stmtUser = $pdo->prepare("
                            INSERT INTO users 
                            (nom, prenom, entreprise, email, telephone, adresse, ville, codePostal, siretsiren, password)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                        ");
                        $stmtUser->execute([
                            htmlspecialchars($nom),
                            htmlspecialchars($prenom),
                            $entreprise,
                            $email,
                            $telephone,
                            $adresse,
                            $ville,
                            $codePostal,
                            $siretsiren,
                            $hash
                        ]);

                        $userId = $pdo->lastInsertId();
                        
                        $stmtOrder = $pdo->prepare("INSERT INTO orders (id_users, statu) VALUES (?, 0)");
                        $stmtOrder->execute([$userId]);

                        $stmtDevis = $pdo->prepare("INSERT INTO devis (id_users) VALUES (?)");
                        $stmtDevis->execute([$userId]);

                        $pdo->commit();

                        echo json_encode(["erreur" => "none"]);
                        exit;
                    } catch (Exception $e) {
                        $pdo->rollBack();
                        echo json_encode(["erreur" => "none"]);
                        exit;
                    }

                }
            };




            // login (searchPHP)
            if (isset($_POST['form_id']) && ($_POST['form_id'] === 'loginBT' || $_POST['form_id'] === 'loginBT-2')) {

                $email = filter_input(INPUT_POST, 'login_email', FILTER_VALIDATE_EMAIL);
                $password = $_POST['login_password'];

                if (!$email) {
                    echo json_encode(["erreur" => "erreurRAISON"]);
                    exit;
                } else {
                    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
                    $stmt->execute([$email]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (!$user) {
                        echo json_encode(["erreur" => "erreurRAISON"]);
                        exit;
                    } else {
                        // check blocage
                        if ($user['login_attempts'] >= 5 && strtotime($user['last_attempt']) > time() - 900) {
                            echo json_encode(["erreur" => "erreurCTB"]);
                            exit;
                        } elseif (password_verify($password, $user['password'])) {
                            // connexion réussie
                            session_regenerate_id(true);

                            $pdo->prepare("UPDATE users SET login_attempts = 0, last_attempt = NULL WHERE id = ?")
                                ->execute([$user['id']]);

                            $_SESSION['user_id']    = $user['id'];
                            $_SESSION['prenom']     = htmlspecialchars($user['prenom']);
                            $_SESSION['nom']        = htmlspecialchars($user['nom']);
                            $_SESSION['email']      = htmlspecialchars($user['email']);
                            $_SESSION['entreprise'] = htmlspecialchars($user['entreprise'] ?? 'Non renseigné');

                            if (!$user['telephone']) {
                                $_SESSION['telephone'] = htmlspecialchars('Non renseigné');
                            } else {
                                $_SESSION['telephone']  = htmlspecialchars(trim(chunk_split($user['telephone'], 2, ' ')));
                            };
                                // $_SESSION['telephone']  = htmlspecialchars($user['telephone'] ?? 'Non renseigné');


                            $_SESSION['adresse']    = htmlspecialchars($user['adresse'] ?? 'Non renseigné');
                            $_SESSION['ville']      = htmlspecialchars($user['ville'] ?? 'Non renseigné');
                            $_SESSION['codePostal'] = htmlspecialchars($user['codePostal'] ?? 'Non renseigné');
                            $_SESSION['siretsiren'] = htmlspecialchars($user['siretsiren'] ?? 'Non renseigné');

                            // reprise devis après login
                            if (isset($_SESSION['devis_temp'], $_SESSION['devis_temp_time'])) {
                                if (time() - $_SESSION['devis_temp_time'] <= 900) {
                                    saveDevis($pdo, $_SESSION['user_id'], $_SESSION['devis_temp']);
                                    unset($_SESSION['devis_temp'], $_SESSION['devis_temp_time']);
                                    regenTokenPOSTDEVIS();
                                    echo json_encode(["erreur" => "redirect"]);
                                    exit;
                                } else {
                                    unset($_SESSION['devis_temp'], $_SESSION['devis_temp_time']);
                                }
                            }
                            echo json_encode(["erreur" => "none"]);
                            exit;
                        } else {
                            $pdo->prepare("UPDATE users SET login_attempts = login_attempts + 1, last_attempt = NOW() WHERE id = ?")
                                ->execute([$user['id']]);
                            echo json_encode(["erreur" => "erreurRAISON"]);
                            exit;
                        }
                    }
                }
            };
        } else {
            echo json_encode(["erreur" => "captcha"]);
            exit;
        }
    }
?>
<?php
    function saveDevis($pdo, $user_id, $data) {

        $sql = "
        INSERT INTO devis (
            id_users, seuil, designSTA, designSTY, navTYP,
            opSDC, opSDP, opSDFB, opSDF,
            opES, opIDP, opM3D, heb, dureeValidi
        ) VALUES (
            :user_id, :seuil, :designSTA, :designSTY, :navTYP,
            :opSDC, :opSDP, :opSDFB, :opSDF,
            :opES, :opIDP, :opM3D, :heb, :dureeValidi
        )
        ON DUPLICATE KEY UPDATE
            seuil = VALUES(seuil),
            designSTA = VALUES(designSTA),
            designSTY = VALUES(designSTY),
            navTYP = VALUES(navTYP),
            opSDC = VALUES(opSDC),
            opSDP = VALUES(opSDP),
            opSDFB = VALUES(opSDFB),
            opSDF = VALUES(opSDF),
            opES = VALUES(opES),
            opIDP = VALUES(opIDP),
            opM3D = VALUES(opM3D),
            heb = VALUES(heb),
            dureeValidi = VALUES(dureeValidi)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'user_id'   => $user_id,
            'seuil'     => $data['seuil'],
            'designSTA' => $data['designSTA'],
            'designSTY' => $data['designSTY'],
            'navTYP'    => $data['navTYP'],
            'opSDC'     => $data['opSDC'],
            'opSDP'     => $data['opSDP'],
            'opSDFB'    => $data['opSDFB'],
            'opSDF'     => $data['opSDF'],
            'opES'      => $data['opES'],
            'opIDP'     => $data['opIDP'],
            'opM3D'     => $data['opM3D'],
            'heb'       => $data['heb'],
            'dureeValidi' => $data['dureeValidi']
        ]);
    }
    function regenTokenPOSTDEVIS() {
        $_SESSION['form_token'] = bin2hex(random_bytes(32));
    }
?>
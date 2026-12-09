<section id="mainSection" class="notHaveIMG topscroll FlexCenter">
    <div class="classCommune ResponsiveSpecialCHART">
        <article id="forgetPSWD" class="FlexCenter">
            <div class="ffgtpwd FlexCenter">
                <h1>Réinitialisez votre mot&nbsp;de&nbsp;passe</h1>
                <form method="POST">
                    
                    <div class="password_container_eye">
                        <input class="inputStyleSheetIDED" type="password" name="passwordRESET" placeholder="Nouveau mot de passe" required>
                        <span class="toggle_password" onclick="togglePassword()">
                            <i class="eyeID fa-solid fa-eye-slash"></i>
                        </span>
                    </div>
                    <div class="password_container_eye">
                        <input class="inputStyleSheetIDED" type="password" name="confirmRESET" placeholder="Confirmation mot de passe" required>
                        <span class="toggle_password" onclick="togglePassword()">
                            <i class="eyeID fa-solid fa-eye-slash"></i>
                        </span>
                    </div>
                    
                    <div id="RESETcompoErr" class="err" style="display: <?= $RESETcompoErr ? 'block' : 'none' ?>;">
                        <p><i class="fa-solid fa-circle-exclamation"></i>&nbsp;Le mot de passe doit contenir au moins:</p>
                        <ul>
                            <li>1 lettre minuscule</li>
                            <li>1 lettre majuscule</li>
                            <li>1 chiffre</li>
                            <li>1 caractère spécial</li>
                            <li>7 caractères</li>
                        </ul>
                    </div>
                    <div id="RESETmdpDiffErr" class="err" style="display: <?= $RESETmdpDiffErr ? 'block' : 'none' ?>;">
                        <p><i class="fa-solid fa-circle-exclamation"></i>&nbsp;Mots de passe différents.</p>
                    </div>
                    <button class="loginButton" type="submit" name="submitRESET">Réinitialiser</button>
                </form>
            </div>
        </article>
    </div>
</section>
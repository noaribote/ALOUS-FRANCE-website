<section id="mainSection" class="notHaveIMG topscroll FlexCenter">
    <div class="classCommune ResponsiveSpecialCHART">
        <article id="forgetPSWD" class="FlexCenter">
            <div class="ffgtpwd FlexCenter">
                <h1>Mot de passe oublié&nbsp;?</h1>
                <form method="POST">
                    <input class="inputStyleSheetIDED" type="email" name="email" placeholder="Votre e-mail" required>
                    <input type="text" name="website" style="display:none">
                    <?php if (isset($_GET['sent'])): ?>
                        <p class="success"><i class="fa-solid fa-check"></i>&nbsp;E-mail envoyé avec succès&nbsp;!</p>
                    <?php endif; ?>
                    <button class="loginButton" type="submit" name="forgotPSW">Envoyer</button>
                    <?php if (isset($_GET['sent'])): ?>
                        <p class="infoHelpMAIL">Vous n'avez pas reçu l'e-mail ?<br><a class="docStyleA" href="documents#solutions">Obtenir de l'aide</a>.</p>
                    <?php endif; ?>
                </form>
            </div>
        </article>
    </div>
</section>
<section id="mdpVALID" class="POPmdpVALID FlexCenter">
    <div class="FlexCenter">
        <h1>VERIFICATION</h1>
        <form method="POST" id="ToDeleteAccount" class="FlexCenter">
             <div class="password_container_eye">
                <input class="inputStyleSheetIDED" type="password" name="passwordT" placeholder="Mot de passe" required>
                <span class="toggle_password" onclick="togglePassword()">
                    <i class="eyeID fa-solid fa-eye-slash"></i>
                </span>
            </div>
            <div id="erreurMDPIncorrect" class="err" style="display: none;">
                <p><i class="fa-solid fa-circle-exclamation"></i>&nbsp;Mot de passe incorrect.</p>
            </div>
            <div id="erreurSTATUNotZero" class="err" style="display: none;">
                <p><i class="fa-solid fa-circle-exclamation"></i>&nbsp;Suppression impossible :<br>Vous avez une commande en cours.</p>
            </div>
            <button class="loginButton" style="width:100%  !important;" type="submit" name="delete">Valider</button>
        </form>
    </div>
    <script>
        document.getElementById("ToDeleteAccount").addEventListener("submit", function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch("db/html/source/delete_account.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {

                if (data.status === "success") {
                    window.location.href = "index?page=home";
                } else if (data.status === "error") {
                    document.getElementById("erreurSTATUNotZero").style.display = "none";
                    document.getElementById("erreurMDPIncorrect").style.display = "block";
                } else if (data.status === "ordersStatu") {
                    document.getElementById("erreurMDPIncorrect").style.display = "none";
                    document.getElementById("erreurSTATUNotZero").style.display = "block";
                }

            })
            .catch(error => console.error("Erreur fetch :", error));
        });
    </script>
</section>

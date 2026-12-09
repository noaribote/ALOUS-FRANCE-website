<section id="mainSection" class="notHaveIMG topscroll FlexCenter">

    <h1 class="GIANT_titledELT">DEVIS AUTOMATIQUE</h1>
    <button id="button_scroll" class="exceptAccordingPAGE" onclick="
        if (window.innerWidth <= 1542) {
            window.scrollTo({ top: 750, behavior: 'smooth' });
        } else {
            window.scrollTo({ top: 950, behavior: 'smooth' });
        }
    ">
        <i class="fa-solid fa-arrow-down"></i>
    </button>

    <div class="separations2 FlexCenter">
        <svg class="firstSVG" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="#f4f6f9" fill-opacity="1" d="M0,128L34.3,138.7C68.6,149,137,171,206,160C274.3,149,343,107,411,90.7C480,75,549,85,617,117.3C685.7,149,754,203,823,229.3C891.4,256,960,256,1029,229.3C1097.1,203,1166,149,1234,117.3C1302.9,85,1371,75,1406,69.3L1440,64L1440,0L1405.7,0C1371.4,0,1303,0,1234,0C1165.7,0,1097,0,1029,0C960,0,891,0,823,0C754.3,0,686,0,617,0C548.6,0,480,0,411,0C342.9,0,274,0,206,0C137.1,0,69,0,34,0L0,0Z"></path></svg>
        <div id="simulation" class="classCommune">

            <div id="simu-firstDisplay" class="FlexCenter">
                <form method="POST" style="width: 100%;">




                    <div class="mashup_simu">
                        <h1>Seuil de prestation</h1>
                        <select name="seuil">
                            <option value="100">100€ (Projet minimaliste)</option>
                            <option value="325">325€ (Projet standard)</option>
                            <option value="550">550€ (Projet ambitieux)</option>
                        </select>
                    </div>
                    <div class="mashup_simu">
                        <h1>Design</h1>
                        <select name="designSTA">
                            <option value="1">Non-Fourni</option>
                            <option value="0">Fourni</option>
                        </select>
                        <select name="designSTY">
                            <option value="0">Basique</option>
                            <option value="1">Premium</option>
                        </select>
                    </div>
                    <div class="mashup_simu">
                        <h1>Navigation</h1>
                        <select name="navTYP">
                            <option value="0">Simple</option>
                            <option value="1">Avancée</option>
                        </select>
                    </div>
                    <div class="mashup_simu">
                        <h1>Options</h1>
                        <div class="otherDIV">
                            <div class="ChckCardBox">
                                <input type="checkbox" name="options[]" value="SYS_co"><p>Système de Connexion</p>
                            </div>
                            <div class="ChckCardBox">
                                <input type="checkbox" name="options[]" value="SYS_pa"><p>Système de Payement</p>
                            </div>
                            <div class="ChckCardBox">
                                <input type="checkbox" name="options[]" value="SYS_fb"><p>Système de Feedback</p>
                            </div>
                            <div class="ChckCardBox">
                                <input type="checkbox" name="options[]" value="SYS_fo"><p>Système de Forum</p>
                            </div>
                        </div>
                    </div>
                    <div class="mashup_simu">
                        <div class="otherDIV">
                            <div class="ChckCardBox">
                                <input type="checkbox" name="options[]" value="OP_ems"><p>E-mail Sanding</p>
                            </div>
                            <div class="ChckCardBox">
                                <input type="checkbox" name="options[]" value="OP_idp"><p>Implémentation de publicité</p>
                            </div>
                            <div class="ChckCardBox">
                                <input type="checkbox" name="options[]" value="OP_m3d"><p>Modèles 3D</p>
                            </div>
                        </div>
                    </div>
                    <div class="mashup_simu">
                        <h1>Autre</h1>
                        <select name="heb">
                            <option value="0">Aucun</option>
                            <option value="1">Hébergement & Maintenance</option>
                        </select>
                    </div>
                    <input type="hidden" name="token" value="<?= $_SESSION['form_token'] ?>">
                    <div class="mashup_button FlexCenter">
                        <button type="submit" name="generationDevis">Générer le Devis</button>
                    </div>




                </form>
                <p class="mashup_text_INFO_imp">
                    <i class="fa-solid fa-circle-info"></i>&nbsp;&nbsp;&nbsp;Nos simulations fournissent une estimation indicative du coût de votre projet.
                    Pour obtenir un chiffrage précis et personnalisé, nous vous invitons à contacter gratuitement l’un de nos experts en ligne.
                    <br><br>Les devis générés automatiquement sont donnés à titre informatif et ne constituent pas un document contractuel.
                </p>
            </div>

        </div>
        <svg class="secondSVG" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="#f4f6f9" fill-opacity="1" d="M0,128L34.3,138.7C68.6,149,137,171,206,160C274.3,149,343,107,411,90.7C480,75,549,85,617,117.3C685.7,149,754,203,823,229.3C891.4,256,960,256,1029,229.3C1097.1,203,1166,149,1234,117.3C1302.9,85,1371,75,1406,69.3L1440,64L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path></svg>
    </div>
</section>
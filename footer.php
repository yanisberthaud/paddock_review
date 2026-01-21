
<footer class="f1-footer">
    <div class="footer-container">
        <div class="footer-content">
            <!-- Colonne Logos -->
                <div class="footer-column footer-brand"> 
                    <div class="footer-logos">
                        <img src="<?php echo get_template_directory_uri(); ?>/image/logo_declinaison.png" alt="Paddock Review" class="footer-logo-paddock">
                        <a href="https://www.formula1.com/"> <img src="<?php echo get_template_directory_uri(); ?>/image/logo-f1.png" alt="Formula 1" class="footer-logo-f1"> </a>
                    </div>
                    <p class="footer-description">Votre source d'informations et de statistiques sur la Formule 1. Suivez l'actualité, les résultats et les classements en temps réel.</p>
                </div>

            <!-- Colonne Navigation -->
            <div class="footer-column">
                <h4 class="footer-title">Navigation</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo home_url('/'); ?>">Accueil</a></li>
                    <li><a href="<?php echo home_url('/pilotes'); ?>">Pilotes</a></li>
                    <li><a href="<?php echo home_url('/ecuries'); ?>">Écuries</a></li>
                    <li><a href="<?php echo home_url('/circuits'); ?>">Circuits</a></li>
                </ul>
            </div>

            <!-- Colonne Informations -->
            <div class="footer-column">
                <h4 class="footer-title">Informations</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo home_url('/a-propos'); ?>">À propos</a></li>
                    <li><a href="<?php echo home_url('/contact'); ?>">Contact</a></li>
                    <li><a href="<?php echo home_url('/mentions-legales'); ?>">Mentions légales</a></li>
                    <li><a href="<?php echo home_url('/politique-confidentialite'); ?>">Politique de confidentialité</a></li>
                </ul>
            </div>

            <!-- Colonne Réseaux Sociaux -->
            <div class="footer-column">
                <h4 class="footer-title">Suivez-nous</h4>
                <div class="footer-social">
                    <a href="https://www.facebook.com/Formula1" class="social-link" target="_blank">Facebook</a>
                    <a href="https://x.com/F1" class="social-link" target="_blank">Twitter</a>
                    <a href="https://www.instagram.com/f1/?__pwa=1" class="social-link" target="_blank">Instagram</a>
                    <a href="https://www.youtube.com/channel/UCB_qr75-ydFVKSF9Dmo6izg" class="social-link" target="_blank">YouTube</a>
                </div>
            </div>
        </div>

        <!-- Barre de copyright -->
        <div class="footer-bottom">
            <div class="footer-bar"></div>
            <p class="footer-copyright">© <?php echo date('Y'); ?> Paddock Review - Tous droits réservés</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
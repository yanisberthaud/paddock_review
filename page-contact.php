<?php
get_header();
?>

<div class="contact-page">
    <div class="contact-container">
        <h1 class="contact-title">CONTACTEZ-NOUS</h1>
        
        <div class="contact-wrapper">
            <!-- Colonne gauche : Formulaire -->
            <div class="contact-form-section">
                <?php
                // Traitement du formulaire
                if(isset($_POST['contact_submit'])) {
                    $nom = sanitize_text_field($_POST['nom']);
                    $email = sanitize_email($_POST['email']);
                    $sujet = sanitize_text_field($_POST['sujet']);
                    $message = sanitize_textarea_field($_POST['message']);
        
                    $to = 'yanis.berthaud@my-digital-school.org';
                    $subject = 'Contact Paddock Review - ' . $sujet;
                    $body = "Nom: $nom\n";
                    $body .= "Email: $email\n\n";
                    $body .= "Message:\n$message";
                    $headers = array('Content-Type: text/html; charset=UTF-8', 'From: ' . $nom . ' <' . $email . '>');
                    
                    if(wp_mail($to, $subject, $body, $headers)) {
                        echo '<div class="contact-success">Message envoyé avec succès !</div>';
                    } else {
                        echo '<div class="contact-error">Erreur lors de l\'envoi. Veuillez réessayer.</div>';
                    }
                }
                ?>
                
                <form method="POST" class="contact-form">
                    <div class="form-group">
                        <label for="nom">Nom complet *</label>
                        <input type="text" id="nom" name="nom" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="sujet">Sujet *</label>
                        <input type="text" id="sujet" name="sujet" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="6" required></textarea>
                    </div>
                    
                    <button type="submit" name="contact_submit" class="contact-submit-btn">
                        Envoyer le message
                    </button>
                </form>
            </div>
            
            <!-- Colonne droite : Informations -->
            <div class="contact-info-section">
                <h2 class="info-title">INFORMATIONS</h2>
                
                <div class="info-item">
                    <h3>Email</h3>
                    <p>
                        yanis.berthaud@my-digital-school.org <br>
                        theo.daubies@my-digital-school.org
                    </p>    
                </div>
                
                <div class="info-item">
                    <h3>Réseaux sociaux</h3>
                    <div class="social-links">
                        <a href="https://www.facebook.com/Formula1" target="_blank">Facebook</a>
                        <a href="https://x.com/F1" target="_blank">Twitter</a>
                        <a href="https://www.instagram.com/f1/?__pwa=1" target="_blank">Instagram</a>
                        <a href="https://www.youtube.com/channel/UCB_qr75-ydFVKSF9Dmo6izg" target="_blank">YouTube</a>
                    </div>
                </div>
                
                <div class="info-item">
                    <h3>Temps de réponse</h3>
                    <p>Nous répondons généralement sous 24-48h</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
get_footer();
?>
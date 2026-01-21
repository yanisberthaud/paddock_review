<?php
get_header();
?>

<!-- Section Hero Circuit -->
<div class="circuit-hero">
    <div class="circuit-hero-wrapper">
        <!-- Tracé du circuit en fond -->
        <div class="circuit-trace-bg">
            <?php 
            $id_trace = get_post_meta(get_the_ID(), 'trace_circuit', true);
            if($id_trace) :
                $url_trace = wp_get_attachment_url($id_trace);
            ?>
                <img src="<?php echo esc_url($url_trace); ?>" alt="Tracé circuit" class="trace-circuit-img">
            <?php endif; ?>
        </div>
        
        <!-- Titre Grand Prix -->
        <div class="circuit-title-overlay">
            <h1 class="gp-title">Grand Prix</h1>
            <h2 class="gp-pays"><?php echo strtoupper(esc_html(get_post_meta(get_the_ID(), 'pays', true))); ?></h2>
        </div>

        <?php 
        $id_drapeau = get_post_meta(get_the_ID(), 'drapeau_pays', true);
        if($id_drapeau) :
            $url_drapeau = wp_get_attachment_url($id_drapeau);
        ?>
            <img src="<?php echo esc_url($url_drapeau); ?>" alt="Drapeau" class="drapeau-hero">
        <?php endif; ?> 
    </div>
</div>

<!-- Section Contenu Principal -->
<div class="circuit-main-section">
    <div class="circuit-content-wrapper">
        <!-- Colonne gauche : Image du circuit -->
        <div class="circuit-image-column">
            <?php 
            $id_petite_image = get_post_meta(get_the_ID(), 'petite_image', true);
            if($id_petite_image) :
                $url_petite_image = wp_get_attachment_url($id_petite_image);
            ?>
                <img src="<?php echo esc_url($url_petite_image); ?>" alt="Circuit" class="circuit-photo">
            <?php endif; ?>
        </div>
        
        <!-- Colonne droite : Résumé du circuit -->
        <div class="circuit-resume-column">
            <h3 class="resume-title">RÉSUMÉ DU CIRCUIT</h3>
            
            <div class="circuit-info-list">
                <div class="circuit-info-item">
                    <span class="info-label">Dernier Gagnant</span>
                    <span class="info-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'dernier_gagnant', true)); ?></span>
                </div>
                
                <div class="circuit-info-item">
                    <span class="info-label">Ville</span>
                    <span class="info-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'ville', true)); ?></span>
                </div>
                
                <div class="circuit-info-item">
                    <span class="info-label">Années d'appui</span>
                    <span class="info-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'annees_de_presence', true)); ?></span>
                </div>
                
                <div class="circuit-info-item">
                    <span class="info-label">Meilleur Tour</span>
                    <span class="info-value1"><?php echo esc_html(get_post_meta(get_the_ID(), 'meilleur_tour', true)); ?></span>
                </div>
                
                <div class="circuit-info-item">
                    <span class="info-label">Nombre de virages</span>
                    <span class="info-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'nombres_de_virage', true)); ?></span>
                </div>
                
                <div class="circuit-info-item">
                    <span class="info-label">Nombre de places disponibles</span>
                    <span class="info-value"><?php 
                        $places = get_post_meta(get_the_ID(), 'nombres_de_places_disponibles', true);
                        echo is_numeric($places) ? number_format($places, 0, ',', ' ') : esc_html($places);
                        ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section Save the Date -->
<div class="circuit-save-date">
    <div class="date-content">
        <h2 class="date-large"><?php echo strtoupper(esc_html(get_post_meta(get_the_ID(), 'date', true))); ?></h2>
        <p class="date-hashtag">#save the date !</p>
    </div>
    
    <?php 
    $id_grande_image = get_post_meta(get_the_ID(), 'grande_image', true);
    if($id_grande_image) :
        $url_grande_image = wp_get_attachment_url($id_grande_image);
    ?>
        <img src="<?php echo esc_url($url_grande_image); ?>" alt="Course" class="course-image">
    <?php endif; ?>
</div>

<?php
get_footer();
?>
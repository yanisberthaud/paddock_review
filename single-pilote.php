<?php
get_header();
?>

<?php 
$couleur_ecurie = get_post_meta(get_the_ID(), 'couleur_ecurie', true);
$couleur_ecurie = $couleur_ecurie ? $couleur_ecurie : '#e10600';
?>

<!-- Section Hero Pilote -->
<div class="pilote-hero">
    <div class="pilote-hero-wrapper">
        <!-- Image du pilote à gauche -->
        <div class="pilote-hero-image">
            <?php 
            $id_image = get_post_meta(get_the_ID(), 'image_pilote', true);
            if($id_image) :
                $url_image = wp_get_attachment_url($id_image);
            ?>
                <img src="<?php echo esc_url($url_image); ?>" alt="<?php the_title(); ?>" class="pilote-photo">
            <?php endif; ?>
        </div>
        
        <!-- Informations à droite -->
        <div class="pilote-hero-info">
            <!-- Ligne du haut : Drapeau + Pays | Équipe | Numéro -->
            <div class="pilote-top-info">
                <div class="pilote-pays">
                <?php 
                    $id_drapeau = get_post_meta(get_the_ID(), 'drapeau', true);
                    if($id_drapeau) :
                        $url_drapeau = wp_get_attachment_url($id_drapeau);
                ?>
                <img src="<?php echo esc_url($url_drapeau); ?>" alt="Drapeau" class="drapeau-icon">
                <?php endif; ?>
                <span><?php echo esc_html(get_post_meta(get_the_ID(), 'nationalite', true)); ?></span>
            </div>
                
                <div class="pilote-equipe-nom">
                    <?php echo esc_html(get_post_meta(get_the_ID(), 'equipe', true)); ?>
                </div>
                
                <div class="pilote-numero-top">
                    <?php echo esc_html(get_post_meta(get_the_ID(), 'numero', true)); ?>
                </div>
            </div>
            
            <!-- Nom du pilote -->
            <div class="pilote-nom-complet">
                <div class="pilote-prenom"><?php echo esc_html(get_post_meta(get_the_ID(), 'prenom', true)); ?></div>
                <div class="pilote-nom"><?php echo esc_html(get_post_meta(get_the_ID(), 'nom', true)); ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Section Statistiques -->
<div class="stats-container">
    <h2 class="stats-title">STATISTIQUES</h2>
    
    <div class="stats-wrapper">
        <!-- Colonne gauche : Statistiques de la saison -->
        <div class="stats-column stats-saison">
            <h3 class="column-title">SAISON 2026</h3>
            
            <div class="stat-row">
                <div>
                    <div class="stat-label">Position de saison</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'position_de_saison', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">Points de saison</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'points_de_saison', true)); ?></div>
                </div>
            </div>
            
            <div class="stat-row">
                <div>
                    <div class="stat-label">Participations en Grands Prix</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'participations_en_grands_prix', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">Points en Grand Prix</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'points_en_grand_prix', true)); ?></div>
                </div>
            </div>
            
            <div class="stat-row">
                <div>
                    <div class="stat-label">Victoires</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'victoires', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">Podiums</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'podiums', true)); ?></div>
                </div>
            </div>
            
            <div class="stat-row">
                <div>
                    <div class="stat-label">Poles</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'poles', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">Top 10</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'top_10', true)); ?></div>
                </div>
            </div>
            
            <div class="stat-row">
                <div>
                    <div class="stat-label">Fastest Lap</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'fastest_lap', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">DNF</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'dnf', true)); ?></div>
                </div>
            </div>
            
            <div class="stat-row">
                <div>
                    <div class="stat-label">Courses Sprint</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'courses_sprint', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">Points en Sprint</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'points_en_sprint', true)); ?></div>
                </div>
            </div>
            
            <div class="stat-row">
                <div>
                    <div class="stat-label">Sprint Wins</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'sprint_wins', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">Sprint Podiums</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'sprint_podiums', true)); ?></div>
                </div>
            </div>
            
            <div class="stat-row">
                <div>
                    <div class="stat-label">Sprint Poles</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'sprint_poles', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">Sprint Top 10</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'sprint_top_10', true)); ?></div>
                </div>
            </div>
        </div>
        
        <!-- Colonne droite : Carrière -->
        <div class="stats-column stats-resume">
            <h3 class="column-title">CARRIÈRE</h3>
            
            <div class="stat-row2">
                <div>
                    <div class="stat-label">Grand Prix en Carrière</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'grand_prix_en_carriere', true)); ?></div>
                </div>
                <div></div>
            </div>
            
            <div class="stat-row2">
                <div>
                    <div class="stat-label">Points en Carrière</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'points_en_carriere', true)); ?></div>
                </div>
                <div></div>
            </div>
            
            <div class="stat-row2">
                <div>
                    <div class="stat-label">Highest Race Finish</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'highest_race_', true)); ?></div>
                </div>
                <div></div>
            </div>
            
            <div class="stat-row2">
                <div>
                    <div class="stat-label">Podiums en Carrière</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'podiums_en_carriere', true)); ?></div>
                </div>
                <div></div>
            </div>
            
            <div class="stat-row2">
                <div>
                    <div class="stat-label">Highest Grid Position</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'highest_grid_position', true)); ?></div>
                </div>
                <div></div>
            </div>
            
            <div class="stat-row2">
                <div>
                    <div class="stat-label">Pole Positions</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'pole_positions', true)); ?></div>
                </div>
                <div></div>
            </div>
            
            <div class="stat-row2">
                <div>
                    <div class="stat-label">World Championship</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'world_championship', true)); ?></div>
                </div>
                <div></div>
            </div>
            
            <div class="stat-row2">
                <div>
                    <div class="stat-label">DNF en Carrière</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'dnf_en_carriere', true)); ?></div>
                </div>
                <div></div>
            </div>
        </div>
    </div>
</div>

<div class="f1-divider-center">
    <div class="f1-line-solid"></div>
    <div class="f1-line-angled"></div>
</div>

<!-- Section Biographie -->
<div class="biography-section" style="background: linear-gradient(to bottom, var(--black), <?php echo esc_attr($couleur_ecurie); ?>);">
    <div class="biography-container">
        <h2 class="biography-title">BIOGRAPHIE</h2>
        
        <div class="biography-wrapper">
            <!-- Colonne gauche : Texte -->
            <div class="biography-content">
                <!-- Date et lieu de naissance -->
                <div class="birth-info">
                    <div class="birth-item">
                        <span class="birth-label">DATE DE NAISSANCE</span>
                        <span class="birth-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'date_de_naissance', true)); ?></span>
                    </div>
                    <div class="birth-item">
                        <span class="birth-label">LIEU DE NAISSANCE</span>
                        <span class="birth-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'lieu_de_naissance', true)); ?></span>
                    </div>
                </div>
                
                <!-- Description -->
                <div class="biography-text">
                    <?php echo wp_kses_post(get_post_meta(get_the_ID(), 'description', true)); ?>
                </div>
            </div>
            
            <!-- Colonne droite : Petite image uniquement -->
            <div class="biography-images">
                <?php 
                $id_petite_image = get_post_meta(get_the_ID(), 'petite_image', true);
                if($id_petite_image) :
                    $url_petite_image = wp_get_attachment_url($id_petite_image);
                ?>
                    <img src="<?php echo esc_url($url_petite_image); ?>" alt="Casque" class="bio-image-small">
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Grande image en pleine largeur en dessous -->
        <?php 
        $id_grande_image = get_post_meta(get_the_ID(), 'grande_image', true);
        if($id_grande_image) :
            $url_grande_image = wp_get_attachment_url($id_grande_image);
        ?>
        <div class="biography-image-full">
            <img src="<?php echo esc_url($url_grande_image); ?>" alt="Portrait" class="bio-image-large">
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
get_footer();
?>
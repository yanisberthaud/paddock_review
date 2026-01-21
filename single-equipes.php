<?php
get_header();
?>
<section class="section-label">
    <h2 class="pilote">PILOTES</h2>
    <div class="team-header">
        <?php 
            $nom_ecurie = get_post_meta(get_the_ID(), 'nom_ecurie', true);
            if($nom_ecurie) : 
        ?>
        <span class="team-name"><?php echo esc_html($nom_ecurie); ?></span>
        <?php endif; ?>
    
        <?php 
        $id_logo = get_post_meta(get_the_ID(), 'logo_ecurie', true);
        if($id_logo) :
            $url_logo = wp_get_attachment_url($id_logo);
        ?>
        <img src="<?php echo esc_url($url_logo); ?>" alt="Logo Ecurie" class="team-logo">
        <?php endif; ?>
    </div>
</section>
<div class="pilotes-wrapper">
    <section class="pilotes-section">
    
        <div class="pilote-container">
            <?php 
            $id_pilote1 = get_post_meta(get_the_ID(), 'pilote_1', true); 
            if($id_pilote1) :
                // On transforme l'ID en URL
                $url_pilote1 = wp_get_attachment_url($id_pilote1); 
            ?>
                <img src="<?php echo esc_url($url_pilote1); ?>" alt="Pilote 1" class="pilote-image">
            <?php endif; ?>
        </div>

        <div class="pilote-container" style="flex: 1;">
            <?php 
            $id_pilote2 = get_post_meta(get_the_ID(), 'pilote_2', true); 
            if($id_pilote2) :
                // On transforme l'ID en URL
                $url_pilote2 = wp_get_attachment_url($id_pilote2); 
            ?>
                <img src="<?php echo esc_url($url_pilote2); ?>" alt="Pilote 2" style="width: 100%; height: auto; border-radius: 10px;">
            <?php endif; ?>
        </div>
    </section>
</div>

<div class="f1-divider">
    <div class="f1-line-solid"></div>
    <div class="f1-line-angled"></div>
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
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'position_saison', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">Points de saison</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'points_saison', true)); ?></div>
                </div>
            </div>
            
            <div class="stat-row">
                <div>
                    <div class="stat-label">Courses de Grand Prix</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'participations', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">Points du Grand Prix</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'points_grand_prix', true)); ?></div>
                </div>
            </div>
            
            <div class="stat-row">
                <div>
                    <div class="stat-label">Victoires en Grand Prix</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'victoires_grand_prix', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">Podiums des Grands Prix</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'podiums_grand_prix', true)); ?></div>
                </div>
            </div>
            
            <div class="stat-row">
                <div>
                    <div class="stat-label">Poles du Grand Prix</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'pole_position', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">Top 10 du Grand Prix</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'top_10', true)); ?></div>
                </div>
            </div>
            
            <div class="stat-row">
                <div>
                    <div class="stat-label">Tours les plus rapides de DHL</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'fastest_lap', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">DNFs</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'dnf', true)); ?></div>
                </div>
            </div>
            
            <div class="stat-row">
                <div>
                    <div class="stat-label">Courses de sprint</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'course_sprint', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">Points de sprint</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'points_sprint', true)); ?></div>
                </div>
            </div>
            
            <div class="stat-row">
                <div>
                    <div class="stat-label">Victoires au sprint</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'victoires_sprint', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">Podiums de sprint</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'podiums_sprint', true)); ?></div>
                </div>
            </div>
            
            <div class="stat-row">
                <div>
                    <div class="stat-label">Sprint Poles</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'sprint_poles', true)); ?></div>
                </div>
                <div>
                    <div class="stat-label">Top 10 du sprint</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'top_10_sprint', true)); ?></div>
                </div>
            </div>
        </div>
        
        <!-- Colonne droite : Résumé de l'équipe -->
        <div class="stats-column stats-resume">
            <h3 class="column-title">RÉSUMÉ DE L'ÉQUIPE</h3>
            
            <div class="stat-row2">
                <div>
                    <div class="stat-label">Grand Prix Inscrit</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'grand_prix_inscrit', true)); ?></div>
                </div>
                <div></div>
            </div>
            
            <div class="stat-row2">
                <div>
                    <div class="stat-label">Points de l'Équipe</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'points_historiques', true)); ?></div>
                </div>
                <div></div>
            </div>
            
            <div class="stat-row2">
                <div>
                    <div class="stat-label">Meilleur résultat en course</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'best_results', true)); ?></div>
                </div>
                <div></div>
            </div>
            
            <div class="stat-row2">
                <div>
                    <div class="stat-label">Podiums</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'podiums_historiques', true)); ?></div>
                </div>
                <div></div>
            </div>
            
            <div class="stat-row2">
                <div>
                    <div class="stat-label">Position la plus élevée sur la grille</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'best_position_grille', true)); ?></div>
                </div>
                <div></div>
            </div>
            
            <div class="stat-row2">
                <div>
                    <div class="stat-label">Pole Positions</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'poles_positions', true)); ?></div>
                </div>
                <div></div>
            </div>
            
            <div class="stat-row2">
                <div>
                    <div class="stat-label">Championnats du monde</div>
                    <div class="stat-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'championnats_du_monde', true)); ?></div>
                </div>
                <div></div>
            </div>
        </div>
    </div>
</div>

<?php 
$couleur_equipe = get_post_meta(get_the_ID(), 'couleur_ecurie', true);
$couleur_equipe = $couleur_equipe ? $couleur_equipe : '#e10600';
?>

<!-- Conteneur global avec le dégradé -->
<div class="voiture-info-global" style="background: linear-gradient(to bottom, var(--black), <?php echo esc_attr($couleur_equipe); ?>);">
    
    <!-- Section Voiture -->
    <div class="voiture-section">
        <?php 
        $id_voiture = get_post_meta(get_the_ID(), 'photo_voiture', true);
        if($id_voiture) :
            $url_voiture = wp_get_attachment_url($id_voiture);
        ?>
            <img src="<?php echo esc_url($url_voiture); ?>" alt="Voiture" class="voiture-image">
        <?php endif; ?>
    </div>

    <!-- Section Informations Équipe -->
    <div class="team-info-section">
        <div class="team-info-wrapper">
            <!-- Colonne gauche : Informations -->
            <div class="team-info-content">
                <div class="info-item">
                    <span class="info-label">Nom Complet</span>
                    <span class="info-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'nom_ecurie', true)); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Team Principal</span>
                    <span class="info-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'team_principal', true)); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Chassis</span>
                    <span class="info-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'chassis', true)); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Motoriste</span>
                    <span class="info-value"><?php echo esc_html(get_post_meta(get_the_ID(), 'motoriste', true)); ?></span>
                </div>
                
                <div class="team-description">
                    <?php echo wp_kses_post(get_post_meta(get_the_ID(), 'description_equipe', true)); ?>
                </div>
            </div>
            
            <!-- Colonne droite : Image circuit -->
            <div class="team-info-image">
                <?php 
                $id_circuit = get_post_meta(get_the_ID(), 'image_circuit', true);
                if($id_circuit) :
                    $url_circuit = wp_get_attachment_url($id_circuit);
                ?>
                    <img src="<?php echo esc_url($url_circuit); ?>" alt="Circuit" class="circuit-image">
                <?php endif; ?>
                
                <!-- Motifs graphiques décoratifs -->
                <div class="graphic-pattern pattern-1"></div>
                <div class="graphic-pattern pattern-2"></div>
                <div class="graphic-pattern pattern-3"></div>
            </div>
        </div>
    </div>
    
</div>

<?php
    get_footer();
?>
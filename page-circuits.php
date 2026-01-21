<?php
/**
 * Template Name: Circuits
 */

get_header();
?>

<div class="circuits-page">
    <div class="circuits-container">
        <h1 class="circuits-title">CALENDRIER 2026</h1>
        
        <div class="circuits-grid">
            
            <!-- Circuit 1 - Exemple -->
            <a href="http://paddockreview.local/circuit/melbourne-australie/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX D'AUSTRALIE</h2>
                    <p class="circuit-pays">Melbourne</p>
                    <p class="circuit-date">06-08 Mars 2026</p>
                    
                    <?php 
                    $drapeau_australie = get_template_directory_uri() . '/image/Circuit/Australie/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_australie; ?>" alt="Drapeau Australie" class="circuit-drapeau">
                </div>
            </a>
            
            <!-- Circuit 2 -->
            <a href="http://paddockreview.local/circuit/chine/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DE CHINE</h2>
                    <p class="circuit-pays">Shanghai</p>
                    <p class="circuit-date">13-15 Mars 2026</p>
                    
                    <?php 
                    $drapeau_chine = get_template_directory_uri() . '/image/Circuit/Chine/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_chine; ?>" alt="Drapeau Chine" class="circuit-drapeau">
                </div>
            </a>
            
            <!-- Circuit 3 -->
            <a href="http://paddockreview.local/circuit/japon/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DU JAPON</h2>
                    <p class="circuit-pays">Suzuka</p>
                    <p class="circuit-date">27-29 Mars 2026</p>
                    
                    <?php 
                    $drapeau_japon = get_template_directory_uri() . '/image/Circuit/Japon/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_japon; ?>" alt="Drapeau Japon" class="circuit-drapeau">
                </div>
            </a>
            
            <!-- Circuit 4 -->
            <a href="http://paddockreview.local/circuit/bahrein/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DE BAHREIN</h2>
                    <p class="circuit-pays">Sakhir</p>
                    <p class="circuit-date">10-12 Avril 2026</p>
                    
                    <?php 
                    $drapeau_bahrein = get_template_directory_uri() . '/image/Circuit/Bahrein/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_bahrein; ?>" alt="Drapeau Bahreïn" class="circuit-drapeau">
                </div>
            </a>
            
            <!-- Circuit 5 -->
            <a href="http://paddockreview.local/circuit/arabie-saoudite/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name lignes3">GRAND PRIX D'ARABIE SAOUDITE</h2>
                    <p class="circuit-pays">Jeddah</p>
                    <p class="circuit-date">17-19 Avril 2026</p>
                    
                    <?php 
                    $drapeau_arabie = get_template_directory_uri() . '/image/Circuit/Saudi Arabia/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_arabie; ?>" alt="Drapeau Arabie" class="circuit-drapeau">
                </div>
            </a>
            
            <!-- Circuit 6 -->
            <a href="http://paddockreview.local/circuit/miami/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DE MIAMI</h2>
                    <p class="circuit-pays">Miami</p>
                    <p class="circuit-date">01-03 Mai 2026</p>
                    
                    <?php 
                    $drapeau_usa = get_template_directory_uri() . '/image/Circuit/Miami/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_usa; ?>" alt="Drapeau USA" class="circuit-drapeau">
                </div>
            </a>
            
            <!-- Circuit 7 -->
            <a href="http://paddockreview.local/circuit/canada/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DU CANADA</h2>
                    <p class="circuit-pays">Montreal</p>
                    <p class="circuit-date">22-24 Mai 2026</p>
                    
                    <?php 
                    $drapeau_italie = get_template_directory_uri() . '/image/Circuit/Canada/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_italie; ?>" alt="Drapeau Italie" class="circuit-drapeau">
                </div>
            </a>
            
            <!-- Circuit 8 -->
            <a href="http://paddockreview.local/circuit/monaco/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DE MONACO</h2>
                    <p class="circuit-pays">Monte-Carlo</p>
                    <p class="circuit-date">05-07 Juin 2026</p>
                    
                    <?php 
                    $drapeau_monaco = get_template_directory_uri() . '/image/Circuit/Monaco/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_monaco; ?>" alt="Drapeau Monaco" class="circuit-drapeau">
                </div>
            </a>

            <a href="http://paddockreview.local/circuit/barcelona/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DE BARCELONE</h2>
                    <p class="circuit-pays">Barcelone</p>
                    <p class="circuit-date">12-14 Juin 2026</p>
                    
                    <?php 
                    $drapeau_barcelone = get_template_directory_uri() . '/image/Circuit/Barcelona/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_barcelone; ?>" alt="Drapeau Barcelone" class="circuit-drapeau">
                </div>
            </a>

            <a href="http://paddockreview.local/circuit/autriche/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX D'AUTRICHE</h2>
                    <p class="circuit-pays">Spielberg</p>
                    <p class="circuit-date">26-28 Juin 2026</p>
                    
                    <?php 
                    $drapeau_autriche = get_template_directory_uri() . '/image/Circuit/Austria/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_autriche; ?>" alt="Drapeau Autriche" class="circuit-drapeau">
                </div>
            </a>

            <a href="http://paddockreview.local/circuit/grande-bretagne/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name lignes3">GRAND PRIX DE GRANDE-BRETAGNE</h2>
                    <p class="circuit-pays">Silverstone</p>
                    <p class="circuit-date">03-05 Juillet 2026</p>
                    
                    <?php 
                    $drapeau_grande_bretagne = get_template_directory_uri() . '/image/Circuit/Great Britain/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_grande_bretagne; ?>" alt="Drapeau Grande-Bretagne" class="circuit-drapeau">
                </div>
            </a>

            <a href="http://paddockreview.local/circuit/belgique/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DE BELGIQUE</h2>
                    <p class="circuit-pays">Spa-Franchorchamps</p>
                    <p class="circuit-date">17-19 Juillet 2026</p>
                    
                    <?php 
                    $drapeau_belgique = get_template_directory_uri() . '/image/Circuit/Belgium/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_belgique; ?>" alt="Drapeau Belgique" class="circuit-drapeau">
                </div>
            </a>

            <a href="http://paddockreview.local/circuit/hongrie/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DE HONGRIE</h2>
                    <p class="circuit-pays">Budapest</p>
                    <p class="circuit-date">24-26 Juillet 2026</p>
                    
                    <?php 
                    $drapeau_hongrie = get_template_directory_uri() . '/image/Circuit/Hungary/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_hongrie; ?>" alt="Drapeau Hongrie" class="circuit-drapeau">
                </div>
            </a>

            <a href="http://paddockreview.local/circuit/pays-bas/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DES PAYS-BAS</h2>
                    <p class="circuit-pays">Zandvoort</p>
                    <p class="circuit-date">21-23 Aout 2026</p>
                    
                    <?php 
                    $drapeau_pays_bas = get_template_directory_uri() . '/image/Circuit/Netherlands/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_pays_bas; ?>" alt="Drapeau Pays-Bas" class="circuit-drapeau">
                </div>
            </a>

            <a href="http://paddockreview.local/circuit/italy/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX D'ITALIE</h2>
                    <p class="circuit-pays">Monza</p>
                    <p class="circuit-date">04-06 Sept. 2026</p>
                    
                    <?php 
                    $drapeau_italie = get_template_directory_uri() . '/image/Circuit/Italy/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_italie; ?>" alt="Drapeau Italie" class="circuit-drapeau">
                </div>
            </a>

            <a href="http://paddockreview.local/circuit/espagne/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX D'ESPAGNE</h2>
                    <p class="circuit-pays">Madrid</p>
                    <p class="circuit-date">11-13 Sept. 2026</p>
                    
                    <?php 
                    $drapeau_espagne = get_template_directory_uri() . '/image/Circuit/Barcelona/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_espagne; ?>" alt="Drapeau Espagne" class="circuit-drapeau">
                </div>
            </a>

            <a href="http://paddockreview.local/circuit/azerbaidjan/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX D'AZERBAIDJAN</h2>
                    <p class="circuit-pays">Baku</p>
                    <p class="circuit-date">24-26 Sept. 2026</p>
                    
                    <?php 
                    $drapeau_azerbaidjan = get_template_directory_uri() . '/image/Circuit/Baku/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_azerbaidjan; ?>" alt="Drapeau Azerbaidjan" class="circuit-drapeau">
                </div>
            </a>

            <a href="http://paddockreview.local/circuit/singapour/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DE SINGAPOUR</h2>
                    <p class="circuit-pays">Singapore</p>
                    <p class="circuit-date">09-11 Oct. 2026</p>
                    
                    <?php 
                    $drapeau_singapore = get_template_directory_uri() . '/image/Circuit/Singapore/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_singapore; ?>" alt="Drapeau Singapore" class="circuit-drapeau">
                </div>
            </a>

            <a href="http://paddockreview.local/circuit/etats-unis/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DES ETATS-UNIS</h2>
                    <p class="circuit-pays">Austin</p>
                    <p class="circuit-date">23-25 Oct. 2026</p>
                    
                    <?php 
                    $drapeau_etats_unis = get_template_directory_uri() . '/image/Circuit/Miami/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_etats_unis; ?>" alt="Drapeau Etats-Unis" class="circuit-drapeau">
                </div>
            </a>

            <a href="http://paddockreview.local/circuit/mexico/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DU MEXIQUE</h2>
                    <p class="circuit-pays">México</p>
                    <p class="circuit-date">30 Oct. - 01 Nov. 2026</p>
                    
                    <?php 
                    $drapeau_mexique = get_template_directory_uri() . '/image/Circuit/Mexico/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_mexique; ?>" alt="Drapeau Mexique" class="circuit-drapeau">
                </div>
            </a>

            <a href="http://paddockreview.local/circuit/bresil/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DU BRESIL</h2>
                    <p class="circuit-pays">Interlagos</p>
                    <p class="circuit-date">06-08 Nov. 2026</p>
                    
                    <?php 
                    $drapeau_bresil = get_template_directory_uri() . '/image/Circuit/Brazil/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_bresil; ?>" alt="Drapeau Bresil" class="circuit-drapeau">
                </div>
            </a>

            <a href="http://paddockreview.local/circuit/las-vegas/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DE LAS VEGAS</h2>
                    <p class="circuit-pays">Las Vegas</p>
                    <p class="circuit-date">19-21 Nov. 2026</p>
                    
                    <?php 
                    $drapeau_las_vegas = get_template_directory_uri() . '/image/Circuit/Miami/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_las_vegas; ?>" alt="Drapeau Las Vegas" class="circuit-drapeau">
                </div>
            </a>

            <a href="http://paddockreview.local/circuit/qatar/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX DU QATAR</h2>
                    <p class="circuit-pays">Losaïl</p>
                    <p class="circuit-date">27-29 Nov. 2026</p>
                    
                    <?php 
                    $drapeau_qatar = get_template_directory_uri() . '/image/Circuit/Qatar/flag.png';
                    ?>
                    <img src="<?php echo $drapeau_qatar; ?>" alt="Drapeau Qatar" class="circuit-drapeau">
                </div>
            </a>
            
            <a href="http://paddockreview.local/circuit/abu-dhabi/" class="circuit-card">
                <div class="circuit-card-content">
                    <h2 class="circuit-gp-name">GRAND PRIX D'ABU DHABI</h2>
                    <p class="circuit-pays">Abu Dhabi</p>
                    <p class="circuit-date">04-06 Dec. 2026</p>
                    
                    <?php 
                    $drapeau_abu_dhabi = get_template_directory_uri() . '/image/Circuit/Abu Dhabi/flag.jpg';
                    ?>
                    <img src="<?php echo $drapeau_abu_dhabi; ?>" alt="Drapeau Abu Dhabi" class="circuit-drapeau">
                </div>
            </a>
            
            <!-- Ajoute autant de circuits que nécessaire en copiant le bloc ci-dessus -->
            
        </div>
    </div>
</div>

<?php
get_footer();
?>
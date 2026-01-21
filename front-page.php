<?php
get_header();
?>

<main id="primary" class="site-main">

    <!-- Hero Banner -->
    <section class="homepage-hero">
        <div class="homepage-hero-content">
            <img src="<?php echo get_template_directory_uri(); ?>/image/homepage/voiture_2026.png" alt="F1 Car" class="homepage-hero-image">
            <div class="homepage-hero-overlay">
                <h1 class="homepage-hero-title">La nouvelle<br>réglementation</h1>
                <a href="https://www.youtube.com/watch?v=wT4_KzRedLY" class="homepage-hero-btn">En savoir plus</a>
            </div>
        </div>
    </section>

	<!-- Section Actualités -->
	<div class="f1-section-actualites">
		<h2 class="pilotes-title"> Actualités </h2>
		<div class="actualites">
			<a href="https://www.instagram.com/p/DTsheJGCvW6/?img_index=1" class="tenue-ferrari">
				<img src="<?php echo get_template_directory_uri(); ?>/image/homepage/actu/combinaison_ferrari.png" alt="Nouvelle combinaison Ferrari">
				<div class="texte-ferrari">
					<h3 class="news-title"> News </h3>
					<p class="text-actu1"> Ferrari a dévoilé la combinaison de ses pilotes pour la saison 2026 </p>
				</div>
			</a>
			<a href="https://f1only.fr/hadjar-aborde-sans-peur-le-deuxieme-baquet-red-bull/" class="hadjar-red-bull">
				<img src="<?php echo get_template_directory_uri(); ?>/image/homepage/actu/hadjar_red_bull_second_baquet.png" alt="Isack Hadjar chez Red Bull">
				<p class="text-actu2"> Hadjar aborde sans peur le "second" baquet Red Bull. </p>
			</a>
			<a href="https://www.formula1.com/en/latest/article/gallery-check-out-every-angle-of-haas-livery-design-for-2026.F8aBXbh0IdujXCPIf6ArC" class="haas-livery-2026">
				<img src="<?php echo get_template_directory_uri(); ?>/image/homepage/actu/livree_haas.png" alt="Livery Haas 2026">
				<p class="text-actu2"> Découvrez la livrée Haas pour la saison 2026 ! </p>
			</a>
			<a href="https://www.formula1.com/en/latest/article/first-look-red-bull-unveil-striking-new-livery-for-2026-f1-season.61MNwo6zMoxUtOAjS8JH0S" class="red-bull-livery-2026">
				<img src="<?php echo get_template_directory_uri(); ?>/image/homepage/actu/livree_red_bull.png" alt="Livery Red Bull 2026">
				<p class="text-actu2"> Découvrez la livrée Red Bull pour la saison 2026 ! </p>
			</a>
			<a href="https://fr.motorsport.com/f1/news/voiture-securite-aston-martin-termine/10791204/#:~:text=Mercedes%20sera%20le%20seul%20constructeur,de%20Formule%201%20en%202026.&text=Mercedes%20sera%20l'unique%20fournisseur,accord%20avec%20la%20cat%C3%A9gorie%20reine." class="safety_car_aston_martin">
				<img src="<?php echo get_template_directory_uri(); ?>/image/homepage/actu/safety_car_aston_martin.png" alt="Safety Car Aston Martin 2026">
				<p class="text-actu2"> Il n'y aura plus de safety car Aston Martin en 2026 ! </p>
			</a>
		</div>
	</div>

	<!-- Section Grands Prix 2026 -->
	<div class="f1-section-gp-2026" style="background-image: url('<?php echo get_template_directory_uri(); ?>/image/homepage/banniere.png');">
    	<div class="gp-content">
        	<h2 class="gp-title-homepage">Voulez-vous découvrir les grands prix de la saison 2026 de Formule 1 ?</h2>
        	<a href="http://paddockreview.local/circuits/" class="gp-button">En savoir plus</a>
    	</div>
	</div>

	<!-- Pilotes Section -->
	<div class="f1-section-pilotes">
		<h2 class="pilotes-title"> LES PILOTES </h2>
		<div class="f1-divider">
    		<div class="f1-line-solid"></div>
    		<div class="f1-line-angled"></div>
		</div>
	</div>

	

	<div id="pilotes" class="pilotes">
		<div class="box-3"> <a href="http://paddockreview.local/pilote/lando-norris/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/lando_norris.png" alt="Lando Norris"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/max-verstappen/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/max_verstappen.png" alt="Max Verstappen"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/oscar-piastri/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/oscar_piastri.png" alt="Oscar Piastri"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/george-russell/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/george_russell.png" alt="George Russell"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/charles-leclerc/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/charles_leclerc.png" alt="Charles Leclerc"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/lewis-hamilton/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/lewis_hamilton.png" alt="Lewis Hamilton"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/andrea-kimi-antonelli/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/andrea_kimi_antonelli.png" alt="Andrea Kimi Antonelli"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/alexander-albon/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/alexander_albon.png" alt="Alexander Albon"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/carlos-sainz/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/carlos_sainz.png" alt="Carlos Sainz"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/fernando-alonso/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/fernando_alonso.png" alt="Fernando Alonso"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/nico-hulkenberg/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/nico_hulkenberg.png" alt="Nico Hulkenberg"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/isack-hadjar/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/isack_hadjar.png" alt="Isack Hadjar"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/oliver-bearman/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/oliver_bearman.png" alt="Oliver Bearman"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/liam-lawson/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/liam_lawson.png" alt="Liam Lawson"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/esteban-ocon/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/esteban_ocon.png" alt="Esteban Ocon"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/lance-stroll/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/lance_stroll.png" alt="Lance Stroll"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/pierre-gasly/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/pierre_gasly.png" alt="Pierre Gasly"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/gabriel-bortoleto/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/gabriel_bortoleto.png" alt="Gabriel Bortoleto"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/franco-colapinto/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/franco_colapinto.png" alt="Franco Colapinto"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/valterri-bottas/"><img class="" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/valterri_bottas.png" alt=""></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/sergio-perez/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/sergio_perez.png" alt="Sergio Perez"></a></div>
		<div class="box-3"> <a href="http://paddockreview.local/pilote/arvid-lindblad/"><img class="cover" src="<?php echo get_template_directory_uri(); ?>/image/homepage/pilotes/arvid_lindblad.png" alt="Arvid Lindblad"></a></div>
	</div>

</main>

<?php
get_footer();
?>
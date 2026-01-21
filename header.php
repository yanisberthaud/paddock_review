<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'formula1' ); ?></a>

	<header id="masthead" class="site-header">
		<!-- Navbar principale -->
		<div class="main-navbar">
			<div class="navbar-container">
				<!-- Logo -->
				<div class="site-branding">
					<?php
					if (has_custom_logo()) {
						the_custom_logo();
					} else {
						?>
						<a href="http://paddockreview.local/" class="custom-logo-link">
							<img src="<?php echo get_template_directory_uri(); ?>/image/logo.png" alt="Logo Paddock Review" class="site-Logo">
						</a>
						<?php
					}
					?>
				</div>

				<!-- Menu de navigation -->
				<nav id="site-navigation" class="main-navigation">
					<?php
					wp_nav_menu(array(
						'theme_location' => 'menu-1',
						'menu_id'        => 'primary-menu',
						'container'      => false,
					));
					?>
				</nav>

				<!-- Icônes à droite -->
				<div class="navbar-icons">
					<a href="http://paddockreview.local/circuits/" class="nav-icon">
						<i class="far fa-calendar"></i>
					</a>
					<button class="menu-toggle nav-icon" aria-controls="primary-menu" aria-expanded="false">
						<i class="fas fa-bars"></i>
					</button>
				</div>
			</div>
		</div>

		<!-- Barre des logos d'écuries -->
		<div class="teams-bar">
    		<div class="teams-container">
        		<?php
        			wp_nav_menu(array(
           				'theme_location' => 'teams-menu',
            			'menu_id'        => 'teams-menu',
            			'container'      => false,
        			));
        		?>
    		</div>
		</div>
	</header><!-- #masthead -->
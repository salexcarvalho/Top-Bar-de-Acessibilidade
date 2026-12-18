<?php
/**
 * Plugin Name:       Top Bar de Acessibilidade
 * Plugin URI:        https://github.com/salexcarvalho/Top-Bar-de-Acessibilidade
 * Description:       Adds an accessibility top bar (skip links with access keys, dark mode switch and font resizer) to the header of the Astra theme.
 * Version:           1.0
 * Requires at least: 5.0
 * Requires PHP:      7.2
 * Author:            Sergio Alexandre de Carvalho
 * Author URI:        https://github.com/salexcarvalho
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       top-bar-de-acessibilidade
 *
 * @package Top_Bar_De_Acessibilidade
 */

// Evita acesso direto aos arquivos.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renderiza a top bar de acessibilidade antes do header do tema Astra.
 */
function tbacc_add_top_bar() {
	?>
	<nav class="navbar navbar-light border-bottom border-2 border-dark d-none d-lg-block navbar-acessibilidade sticky-top" aria-label="<?php esc_attr_e( 'Acessibilidade', 'top-bar-de-acessibilidade' ); ?>">
		<div class="container d-flex navbar-acessibilidade-content" style="width: 1220px;">
			<div class="d-flex col-1">
				<a class="nav-link dosis-menu-acessibility" href="#acessibilidade" style="margin-right: 90px;"><?php esc_html_e( 'Acessibilidade', 'top-bar-de-acessibilidade' ); ?></a>
				<a class="nav-link dosis-menu-acessibility" href="#astra_content_before" accesskey="1" style="margin-right: 32px;"><?php esc_html_e( '1 Ir para Conteúdo', 'top-bar-de-acessibilidade' ); ?></a>
				<a class="nav-link dosis-menu-acessibility" href="#menu-principal" accesskey="2" style="margin-right: 32px;"><?php esc_html_e( '2 Ir para Menu', 'top-bar-de-acessibilidade' ); ?></a>
				<a class="nav-link dosis-menu-acessibility" href="#menu-search" accesskey="3" style="margin-right: 32px;"><?php esc_html_e( '3 Ir para Busca', 'top-bar-de-acessibilidade' ); ?></a>
				<a class="nav-link dosis-menu-acessibility" href="#rodape" accesskey="4" style="margin-right: 32px;"><?php esc_html_e( '4 Ir para Rodapé', 'top-bar-de-acessibilidade' ); ?></a>
				<a class="nav-link dosis-menu-acessibility" href="<?php echo esc_url( home_url( '/fale-conosco' ) ); ?>" accesskey="5" style="margin-right: 32px;"><?php esc_html_e( '5 Fale Conosco', 'top-bar-de-acessibilidade' ); ?></a>
			</div>
			<div class="d-flex col-2">
				<?php
				// A saída dos shortcodes é gerada e escapada pelos plugins que os registram.
				if ( shortcode_exists( 'darkmysite' ) ) {
					echo do_shortcode( '[darkmysite switch="1" width_height="32px" border_radius="15px" icon_width="22px" light_mode_bg="transparent" dark_mode_bg="transparent" light_mode_icon_color="#ffffff" dark_mode_icon_color="#ffffff"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				if ( shortcode_exists( 'wpavefrsz-resizer' ) ) {
					echo do_shortcode( '[wpavefrsz-resizer]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
		</div>
	</nav>
	<?php
}
add_action( 'astra_header_before', 'tbacc_add_top_bar' );

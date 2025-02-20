<?php
/*
Plugin Name: Top Bar de Acessibilidade
Description: Adiciona uma top bar de acessibilidade no header do tema Astra.
Version: 1.0
Author: Sergio Alexandre de Carvalho
*/

// Evita acesso direto aos arquivos
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function add_top_bar() { ?>
  <nav class="navbar navbar-light border-bottom border-2 border-dark d-none d-lg-block navbar-acessibilidade sticky-top">
    <div class="container d-flex navbar-acessibilidade-content" style="width: 1220px;">
      <div class="d-flex col-1">
        <a class="nav-link dosis-menu-acessibility" href="#acessibilidade" style="margin-right: 90px;">Acessibilidade</a>
        <a class="nav-link dosis-menu-acessibility" href="#astra_content_before" accesskey="1" style="margin-right: 32px;">1 Ir para Conteúdo</a>
        <a class="nav-link dosis-menu-acessibility" href="#menu-principal" accesskey="2" style="margin-right: 32px;">2 Ir para Menu</a>
        <a class="nav-link dosis-menu-acessibility" href="#menu-search" accesskey="3" style="margin-right: 32px;">3 Ir para Busca</a>
        <a class="nav-link dosis-menu-acessibility" href="#rodape" accesskey="4" style="margin-right: 32px;">4 Ir para Rodapé</a>
        <a class="nav-link dosis-menu-acessibility" href="/fale-conosco" accesskey="5" style="margin-right: 32px;">5 Fale Conosco</a>
      </div>
      <div class="d-flex col-2">
        <?php
        echo do_shortcode('[darkmysite switch="1" width_height="32px" border_radius="15px" icon_width="22px" light_mode_bg="transparent" dark_mode_bg="transparent" light_mode_icon_color="#ffffff" dark_mode_icon_color="#ffffff"]');
        echo do_shortcode('[wpavefrsz-resizer]');
        ?>
      </div>
    </div>
  </nav>
<?php
}
add_action('astra_header_before', 'add_top_bar');

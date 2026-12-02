<?php if (!defined('ABSPATH')) { exit; }
/*
 * Invitación a probar Alchemist Coder (pedido del dueño, 7-oct-2026; texto del kit de lanzamiento de MarketingEngine).
 * Solo nombres de los agentes, sin logos de terceros ni superlativos. Enlace a la última versión publicada en GitHub.
 */
$shot = tac_app_shots('coder');
$repo = 'https://github.com/Alekla0126/alchemist-coder';
?>
<section class="tac-sec tac-coder-sec" style="padding-top:40px">
  <div class="tac-wrap">
    <div class="tac-coder" data-reveal>
      <div class="tx">
        <div class="tac-label"><img src="<?php echo esc_url(tac_icon('coder')); ?>" alt="" width="22" height="22"> <?php tac_e('Open source · hecho por nosotros', 'Open source · built by us'); ?></div>
        <h2><?php tac_e('Construye tu próximo producto con Alchemist Coder', 'Build your next product with Alchemist Coder'); ?></h2>
        <p><?php tac_e('El espacio de trabajo de código abierto para indie hackers y vibe coders: coordina agentes de IA, navega, automatiza y prepara tus lanzamientos.', 'The open-source workspace for indie hackers and vibe coders: coordinate AI coding agents, browse the web, automate workflows and prepare launches.'); ?></p>
        <ul class="tac-coder-meta"><li><a href="<?php echo esc_url($repo . '/releases/latest'); ?>"><?php tac_e('Última versión', 'Latest release'); ?></a></li><li>macOS · Windows · Linux</li><li>AGPL-3.0</li></ul>
        <div class="tac-ctas">
          <a class="tac-btn tac-btn-primary" href="<?php echo esc_url(tac_t('https://coder.alekla.com/es/', 'https://coder.alekla.com/')); ?>" target="_blank" rel="noopener"><?php tac_e('Pruébalo gratis', 'Try it free'); ?> <span class="arr">↗</span></a>
          <a class="tac-btn tac-btn-line" href="<?php echo esc_url($repo); ?>" target="_blank" rel="noopener"><?php tac_e('Da una estrella en GitHub', 'Star on GitHub'); ?></a>
        </div>
        <?php if (tac_app_url('coder') && tac_current_view() !== 'app') : ?><a class="tac-more" href="<?php echo esc_url(tac_app_url('coder')); ?>"><?php tac_e('Más sobre el editor', 'More about the editor'); ?> <span aria-hidden="true">→</span></a><?php endif; ?>
      </div>
      <?php if (!empty($shot[0])) : ?>
        <figure class="tac-browser tac-coder-shot">
          <div class="bar"><i></i><i></i><i></i><span>Alchemist Coder</span></div>
          <img src="<?php echo esc_url($shot[0]['src']); ?>"<?php echo $shot[0]['srcset']; // phpcs:ignore -- escapado en tac_srcset() ?> width="<?php echo (int) $shot[0]['w']; ?>" height="<?php echo (int) $shot[0]['h']; ?>" alt="<?php echo esc_attr(tac_t('Alchemist Coder: un agente principal con sus subagentes y el historial de conversaciones', 'Alchemist Coder: a main agent with its subagents and conversation history')); ?>" loading="lazy" decoding="async">
        </figure>
      <?php endif; ?>
    </div>
  </div>
</section>

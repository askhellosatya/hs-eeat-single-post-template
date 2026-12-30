<?php
/**
 * Frequently asked questions: native Details elements that open when clicked, or
 * a list with the answers showing (setting "FAQ style").
 *
 * Override: copy to <theme>/hs-eeat-single-post-template/parts/faq.php.
 *
 * @package HelloSatya\EEATPostTemplate
 *
 * @var array $args { @type array $data Data::for_post(). }
 */

use HelloSatya\EEATPostTemplate\Api;

defined( 'ABSPATH' ) || exit;

$eeat_pt_closed = 'list' !== Api::get_setting( 'faq_style', 'accordion' );

$eeat_pt_heading_id = 'eeat-pt-faq-' . (int) $args['data']['post_id'];
?>
<section class="eeat-pt-faq" aria-labelledby="<?php echo esc_attr( $eeat_pt_heading_id ); ?>">
	<h2 id="<?php echo esc_attr( $eeat_pt_heading_id ); ?>"><?php esc_html_e( 'Frequently asked questions', 'hs-eeat-single-post-template' ); ?></h2>
	<?php foreach ( $args['data']['faq'] as $eeat_pt_index => $eeat_pt_row ) : ?>
		<?php if ( $eeat_pt_closed ) : ?>
			<details class="eeat-pt-faq__item eeat-pt-faq__item--toggle"<?php echo 0 === $eeat_pt_index ? ' open' : ''; ?>>
				<summary><h3 class="eeat-pt-faq__question"><?php echo esc_html( $eeat_pt_row['q'] ); ?></h3></summary>
				<div class="eeat-pt-faq__answer"><?php echo wp_kses_post( wpautop( $eeat_pt_row['a'] ) ); ?></div>
			</details>
			<?php continue; ?>
		<?php endif; ?>
		<div class="eeat-pt-faq__item">
			<h3 class="eeat-pt-faq__question"><?php echo esc_html( $eeat_pt_row['q'] ); ?></h3>
			<div class="eeat-pt-faq__answer"><?php echo wp_kses_post( wpautop( $eeat_pt_row['a'] ) ); ?></div>
		</div>
	<?php endforeach; ?>
</section>

<?php
/**
 * Disclosure notice: sponsorships, affiliate links, free products. The points
 * and the link come from the settings (Trust).
 *
 * Override: copy to <theme>/hs-eeat-single-post-template/parts/disclosure.php.
 *
 * @package HelloSatya\EEATPostTemplate
 *
 * @var array $args { @type array $data Data::for_post(). }
 */

defined( 'ABSPATH' ) || exit;

$eeat_pt_points = isset( $args['data']['points'] ) ? $args['data']['points'] : array();
$eeat_pt_url    = isset( $args['data']['points_url'] ) ? $args['data']['points_url'] : '';
?>
<aside class="eeat-pt-disclosure" aria-label="<?php esc_attr_e( 'Disclosure', 'hs-eeat-single-post-template' ); ?>">
	<p><strong><?php esc_html_e( 'Disclosure:', 'hs-eeat-single-post-template' ); ?></strong> <?php echo esc_html( $args['data']['disclosure'] ); ?></p>
	<?php if ( $eeat_pt_points ) : ?>
		<details>
			<summary><?php esc_html_e( 'What this means for you', 'hs-eeat-single-post-template' ); ?></summary>
			<ul>
				<?php foreach ( $eeat_pt_points as $eeat_pt_point ) : ?>
					<li><?php echo esc_html( $eeat_pt_point ); ?></li>
				<?php endforeach; ?>
			</ul>
		</details>
	<?php endif; ?>
	<?php if ( '' !== $eeat_pt_url ) : ?>
		<p><a href="<?php echo esc_url( $eeat_pt_url ); ?>"><?php esc_html_e( 'How we earn money', 'hs-eeat-single-post-template' ); ?></a></p>
	<?php endif; ?>
</aside>

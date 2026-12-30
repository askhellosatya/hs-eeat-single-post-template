<?php
/**
 * FAQ pattern made of native blocks, and the style it uses.
 *
 * The pattern is a Group block with the class Patterns::FAQ_CLASS around a
 * core Accordion block (WordPress 6.9), or Details blocks on older versions.
 * The class is what tells the plugin to add FAQPage schema: see
 * Data::content_faq() and Frontend\Schema.
 *
 * @package HelloSatya\EEATPostTemplate
 */

namespace HelloSatya\EEATPostTemplate\Blocks;

use HelloSatya\EEATPostTemplate\Api;
use HelloSatya\EEATPostTemplate\Frontend\Frontend;

defined( 'ABSPATH' ) || exit;

/**
 * FAQ pattern.
 */
class Patterns extends Api {

	/**
	 * Class of the Group block around the questions.
	 */
	const FAQ_CLASS = 'eeat-pt-faqs';

	/**
	 * Register hooks.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register' ), 20 ); // After core registered its blocks.
		add_filter( 'render_block_core/group', array( $this, 'enqueue_style' ), 10, 2 );
	}

	/**
	 * Register the category, the pattern and the Accordion style.
	 *
	 * @return void
	 */
	public function register() {
		register_block_pattern_category(
			'hs-eeat',
			array( 'label' => __( 'HS EEAT', 'hs-eeat-single-post-template' ) )
		);

		register_block_style(
			'core/accordion',
			array(
				'name'         => 'eeat-panel',
				'label'        => __( 'FAQ panel', 'hs-eeat-single-post-template' ),
				'style_handle' => Frontend::HANDLE,
			)
		);

		register_block_pattern(
			'hs-eeat-single-post-template/faq',
			array(
				'title'       => __( 'FAQ with schema', 'hs-eeat-single-post-template' ),
				'description' => __( 'A heading and questions that open when clicked, in one bordered panel. Adds FAQ schema.', 'hs-eeat-single-post-template' ),
				'categories'  => array( 'hs-eeat', 'text' ),
				'keywords'    => array( 'faq', 'questions', 'accordion', 'schema' ),
				'content'     => self::content(),
			)
		);
	}

	/**
	 * Load the stylesheet on any page that shows the pattern.
	 *
	 * @param string               $html  Block HTML.
	 * @param array<string, mixed> $block Parsed block.
	 * @return string
	 */
	public function enqueue_style( $html, $block ) {
		if ( isset( $block['attrs']['className'] ) && false !== strpos( (string) $block['attrs']['className'], self::FAQ_CLASS ) ) {
			wp_enqueue_style( Frontend::HANDLE );
		}
		return $html;
	}

	/**
	 * Sample questions. They explain how to write a good answer.
	 *
	 * @return array<int, array{q: string, a: string}>
	 */
	private static function samples() {
		return array(
			array(
				'q' => __( 'What does it cost?', 'hs-eeat-single-post-template' ),
				'a' => __( 'Start with the answer itself, such as the price. Add what is included in the next sentence.', 'hs-eeat-single-post-template' ),
			),
			array(
				'q' => __( 'How long does it take?', 'hs-eeat-single-post-template' ),
				'a' => __( 'Give a clear range and say what can change it.', 'hs-eeat-single-post-template' ),
			),
			array(
				'q' => __( 'What do I need before I start?', 'hs-eeat-single-post-template' ),
				'a' => __( 'List the few things readers must have. Link to a guide if it needs more than a line or two.', 'hs-eeat-single-post-template' ),
			),
			array(
				'q' => __( 'Who can I ask if I get stuck?', 'hs-eeat-single-post-template' ),
				'a' => __( 'Name the person or page that helps, and how soon readers can expect a reply.', 'hs-eeat-single-post-template' ),
			),
		);
	}

	/**
	 * Questions as an Accordion block, or Details blocks before WordPress 6.9.
	 *
	 * @param array<int, array{q: string, a: string}> $faq Questions and answers.
	 * @return string Block markup.
	 */
	public static function questions( array $faq ) {
		$native = \WP_Block_Type_Registry::get_instance()->is_registered( 'core/accordion' );
		$items  = array();

		foreach ( $faq as $index => $row ) {
			$question = esc_html( $row['q'] );
			$answer   = "<!-- wp:paragraph -->\n<p>" . esc_html( $row['a'] ) . "</p>\n<!-- /wp:paragraph -->";
			if ( ! $native ) {
				$items[] = "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>" . $question . '</summary>' . $answer . "</details>\n<!-- /wp:details -->";
				continue;
			}
			$items[] = ( 0 === $index ? '<!-- wp:accordion-item {"openByDefault":true} -->' : '<!-- wp:accordion-item -->' )
				. "\n" . '<div class="wp-block-accordion-item' . ( 0 === $index ? ' is-open' : '' ) . '"><!-- wp:accordion-heading -->'
				. "\n" . '<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">' . $question . '</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>'
				. "\n<!-- /wp:accordion-heading -->\n\n<!-- wp:accordion-panel -->\n"
				. '<div role="region" class="wp-block-accordion-panel">' . $answer . '</div>'
				. "\n<!-- /wp:accordion-panel --></div>\n<!-- /wp:accordion-item -->";
		}

		$items = implode( "\n\n", $items );
		if ( ! $native ) {
			return $items;
		}
		return '<!-- wp:accordion {"className":"is-style-eeat-panel"} -->' . "\n"
			. '<div role="group" class="wp-block-accordion is-style-eeat-panel">' . $items . "</div>\n<!-- /wp:accordion -->";
	}

	/**
	 * The pattern. The class of the Group block switches the schema on.
	 *
	 * @return string
	 */
	public static function content() {
		$attributes = array(
			'metadata'  => array( 'name' => __( 'FAQ (adds schema)', 'hs-eeat-single-post-template' ) ),
			'className' => self::FAQ_CLASS,
			'layout'    => array( 'type' => 'constrained' ),
		);
		return '<!-- wp:group ' . serialize_block_attributes( $attributes ) . " -->\n"
			. '<div class="wp-block-group ' . self::FAQ_CLASS . '">'
			. "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html__( 'Frequently asked questions', 'hs-eeat-single-post-template' ) . "</h2>\n<!-- /wp:heading -->\n\n"
			. self::questions( self::samples() )
			. "</div>\n<!-- /wp:group -->";
	}
}

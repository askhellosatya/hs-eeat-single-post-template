<?php
/**
 * Front end: shows the E-E-A-T parts on single posts.
 *
 * The parts are templates in templates/parts/ (header, summary, byline, toc,
 * disclosure, faq, sources, author, share, related), which a theme can
 * override by copying them to <theme>/hs-eeat-single-post-template/parts/. Where they
 * go depends on the Placement setting (Data::placement()):
 *
 * - template: a two-column layout. Classic themes get
 *             templates/single-post.php; block themes get the block template
 *             from Blocks\Blocks. The post is on the left; the table of
 *             contents, share buttons and related posts on the right.
 * - auto:     added to the post content of the theme's own template: summary,
 *             author, table of contents and disclosure before it; FAQ,
 *             sources, author box, share buttons and related posts after it.
 * - manual:   only where the E-E-A-T section block is placed.
 *
 * @package HelloSatya\EEATPostTemplate
 */

namespace HelloSatya\EEATPostTemplate\Frontend;

use HelloSatya\EEATPostTemplate\Api;
use HelloSatya\EEATPostTemplate\Data;

defined( 'ABSPATH' ) || exit;

/**
 * Front-end layout.
 */
class Frontend extends Api {

	/**
	 * Style and script handle.
	 */
	const HANDLE = 'eeat-pt-frontend';

	/**
	 * Every part.
	 */
	const PARTS = array( 'header', 'summary', 'byline', 'toc', 'disclosure', 'faq', 'sources', 'author', 'share', 'related' );

	/**
	 * Groups of parts, in page order.
	 *
	 * - top / bottom:  before and after the content (placement "auto").
	 * - after-content: after the content in the two-column template.
	 * - sidebar:       the right-hand column of the two-column template.
	 * - below:         full width, under the two columns.
	 */
	const GROUPS = array(
		'top'           => array( 'summary', 'byline', 'toc', 'disclosure' ),
		'bottom'        => array( 'faq', 'sources', 'author', 'share', 'related' ),
		'after-content' => array( 'faq', 'sources', 'author' ),
		'sidebar'       => array( 'toc', 'share', 'related' ),
		'below'         => array( 'related' ),
		'all'           => array( 'summary', 'byline', 'toc', 'disclosure', 'faq', 'sources', 'author', 'share', 'related' ),
	);

	/**
	 * Old part names, still accepted by the block.
	 */
	const ALIASES = array( 'answer' => 'summary' );

	/**
	 * Register front-end hooks.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_assets' ), 5 ); // Before blocks register, as block.json uses the handle.
		add_action( 'enqueue_block_assets', array( $this, 'add_accent' ), 1 ); // Front end and editor.
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_filter( 'the_content', array( $this, 'add_heading_ids' ), 12 );
		add_filter( 'the_content', array( $this, 'add_to_content' ), 20 ); // After blocks, wpautop and shortcodes.
		add_filter( 'template_include', array( $this, 'classic_template' ) );
		add_filter( 'body_class', array( $this, 'body_class' ) );
	}

	/**
	 * Register the stylesheet and the small script (copy link, table of
	 * contents highlight). The E-E-A-T section block uses the stylesheet too.
	 *
	 * @return void
	 */
	public function register_assets() {
		wp_register_style( self::HANDLE, self::asset_url( 'assets/css/frontend.css' ), array(), self::asset_version( 'assets/css/frontend.css' ) );

		wp_register_script(
			self::HANDLE,
			self::asset_url( 'assets/js/frontend.js' ),
			array(),
			self::asset_version( 'assets/js/frontend.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_localize_script(
			self::HANDLE,
			'eeatPtData',
			array(
				'copied' => __( 'Link copied', 'hs-eeat-single-post-template' ),
			)
		);
	}

	/**
	 * Print the accent colour as CSS variables: the theme's own, or the setting.
	 *
	 * --eeat-pt-accent is for lines and bars. Text in the accent colour uses
	 * --eeat-pt-accent-text, which is mixed with the text colour when the accent
	 * alone would be hard to read (for example a pale yellow).
	 *
	 * @return void
	 */
	public function add_accent() {
		$accent = sanitize_hex_color( (string) self::get_setting( 'accent_color' ) );
		$accent = $accent ? $accent : '#1d4ed8';
		$value  = $accent;
		$page   = '#ffffff';

		if ( self::get_setting( 'theme_accent', 0 ) ) {
			$palette = self::theme_palette();
			foreach ( array( 'base', 'background' ) as $slug ) {
				if ( isset( $palette[ $slug ] ) ) {
					$page = $palette[ $slug ];
					break;
				}
			}
			foreach ( array( 'primary', 'accent', 'accent-1' ) as $slug ) {
				if ( isset( $palette[ $slug ] ) ) {
					$accent = $palette[ $slug ];
					$value  = 'var(--wp--preset--color--' . $slug . ',' . $accent . ')';
					break;
				}
			}
		}

		$css = '--eeat-pt-accent:' . $value . ';';
		if ( self::contrast( $accent, $page ) < 4.5 ) {
			$css .= '--eeat-pt-accent-text:color-mix(in srgb,var(--eeat-pt-accent) 40%,currentcolor);';
		}
		if ( self::contrast( $accent, '#ffffff' ) < 4.5 ) {
			$css .= '--eeat-pt-on-accent:#111;';
		}
		wp_add_inline_style( self::HANDLE, ':root{' . $css . '}' );
	}

	/**
	 * The theme's palette, only plain hex colours: slug => colour.
	 *
	 * @return array<string, string>
	 */
	private static function theme_palette() {
		$saved   = wp_get_global_settings( array( 'color', 'palette' ) );
		$palette = array();
		foreach ( array( 'theme', 'custom' ) as $origin ) {
			$colors = is_array( $saved ) && isset( $saved[ $origin ] ) && is_array( $saved[ $origin ] ) ? $saved[ $origin ] : array();
			foreach ( $colors as $color ) {
				$hex = isset( $color['color'] ) ? sanitize_hex_color( (string) $color['color'] ) : '';
				if ( $hex && isset( $color['slug'] ) ) {
					$palette[ sanitize_key( $color['slug'] ) ] = $hex;
				}
			}
		}
		return $palette;
	}

	/**
	 * Contrast ratio of two hex colours (WCAG): 1 to 21. Text needs 4.5.
	 *
	 * @param string $one Hex colour, 3 or 6 digits.
	 * @param string $two Hex colour, 3 or 6 digits.
	 * @return float
	 */
	public static function contrast( $one, $two ) {
		$light = array();
		foreach ( array( $one, $two ) as $color ) {
			$hex = ltrim( $color, '#' );
			if ( 3 === strlen( $hex ) ) {
				$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
			}
			$sum = 0.0;
			foreach ( array( 0.2126, 0.7152, 0.0722 ) as $i => $weight ) {
				$channel = hexdec( substr( $hex, $i * 2, 2 ) ) / 255;
				$sum    += $weight * ( $channel <= 0.03928 ? $channel / 12.92 : pow( ( $channel + 0.055 ) / 1.055, 2.4 ) );
			}
			$light[] = $sum + 0.05;
		}
		return max( $light ) / min( $light );
	}

	/**
	 * Load the stylesheet and script on posts that use the layout.
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		if ( is_singular() && Data::is_enabled( get_queried_object_id() ) ) {
			wp_enqueue_style( self::HANDLE );
			wp_enqueue_script( self::HANDLE );
		}
	}

	/**
	 * Mark the page when the two-column template is used.
	 *
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	public function body_class( $classes ) {
		if ( 'template' === Data::placement() && is_singular() && Data::is_enabled( get_queried_object_id() ) ) {
			$classes[] = 'eeat-pt-has-layout';
		}
		return $classes;
	}

	/**
	 * Give the main post's headings ids, so the table of contents can link to them.
	 *
	 * @param string $content Post content.
	 * @return string
	 */
	public function add_heading_ids( $content ) {
		if ( ! self::get_setting( 'show_toc', 1 ) || ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		$post_id = get_the_ID();
		if ( ! $post_id || get_queried_object_id() !== $post_id || ! Data::is_enabled( $post_id ) ) {
			return $content;
		}

		$used = array();
		return (string) preg_replace_callback(
			'#<h([2-6])(\s[^>]*)?>(.*?)</h\1>#is',
			static function ( $found ) use ( &$used ) {
				$attributes = (string) $found[2];
				$id         = Data::heading_id( $attributes, $found[3], $used );
				if ( '' === $id || preg_match( '/\sid=/i', $attributes ) ) {
					return $found[0];
				}
				return '<h' . $found[1] . ' id="' . esc_attr( $id ) . '"' . $attributes . '>' . $found[3] . '</h' . $found[1] . '>';
			},
			$content
		);
	}

	/**
	 * Placement "auto": wrap the main post's content with the parts.
	 *
	 * @param string $content Post content.
	 * @return string
	 */
	public function add_to_content( $content ) {
		if ( 'auto' !== Data::placement() || ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}

		$post_id = get_the_ID();
		if ( ! $post_id || get_queried_object_id() !== $post_id || ! Data::is_enabled( $post_id ) ) {
			return $content;
		}

		// A part (or a filter it runs) may apply the_content again: add the parts once.
		static $running = false;
		if ( $running ) {
			return $content;
		}
		$running = true;
		$html    = self::render_group( 'top', $post_id ) . $content . self::render_group( 'bottom', $post_id );
		$running = false;

		return $html;
	}

	/**
	 * Placement "template" on a classic theme: use templates/single-post.php.
	 *
	 * @param string $template Template WordPress picked.
	 * @return string
	 */
	public function classic_template( $template ) {
		if ( 'template' !== Data::placement() || wp_is_block_theme() || ! is_singular() ) {
			return $template;
		}
		if ( ! Data::is_enabled( get_queried_object_id() ) ) {
			return $template;
		}
		$file = self::locate_template( 'single-post.php' );
		return '' !== $file ? $file : $template;
	}

	/**
	 * HTML of a group of parts (see GROUPS).
	 *
	 * @param string $group   Group name.
	 * @param int    $post_id Post ID.
	 * @return string
	 */
	public static function render_group( $group, $post_id ) {
		if ( ! isset( self::GROUPS[ $group ] ) ) {
			return '';
		}
		if ( 'sidebar' === $group ) {
			// One sticky block, so nothing slides over the parts below it. When it is
			// taller than the screen it scrolls on its own (see frontend.css).
			$html = self::render_part( 'toc', $post_id, 'sidebar' )
				. self::render_part( 'share', $post_id, 'sidebar' );
			if ( 'below' !== self::get_setting( 'related_position', 'sidebar' ) ) {
				$html .= self::render_part( 'related', $post_id, 'sidebar' );
			}
			return '' !== $html ? '<div class="eeat-pt-sidebar__sticky">' . $html . '</div>' : '';
		}

		if ( 'below' === $group ) {
			return 'below' === self::get_setting( 'related_position', 'sidebar' ) ? self::render_part( 'related', $post_id, 'band' ) : '';
		}

		$html = '';
		foreach ( self::GROUPS[ $group ] as $part ) {
			$html .= self::render_part( $part, $post_id );
		}
		return $html;
	}

	/**
	 * HTML of one part, or an empty string when it has nothing to show.
	 *
	 * @param string $part    Part name (see PARTS).
	 * @param int    $post_id Post ID.
	 * @param string $context "inline" (in the post column), "sidebar" or "band" (full width).
	 * @return string
	 */
	public static function render_part( $part, $post_id, $context = 'inline' ) {
		$part = isset( self::ALIASES[ $part ] ) ? self::ALIASES[ $part ] : $part;
		if ( ! in_array( $part, self::PARTS, true ) ) {
			return '';
		}

		// Never render a part inside itself: a section block placed in the post can be
		// reached again while the post is being rendered.
		static $rendering = array();

		$key = $part . ':' . (int) $post_id;
		if ( isset( $rendering[ $key ] ) ) {
			return '';
		}

		$data = Data::for_post( $post_id );
		if ( ! $data || ! self::has_content( $part, $data ) ) {
			return '';
		}

		$rendering[ $key ] = true;
		$html              = self::render_part_html( $part, $post_id, $context, $data );
		unset( $rendering[ $key ] );

		return $html;
	}

	/**
	 * Build the HTML of one part (render_part() checks it may be shown).
	 *
	 * @param string               $part    Part name.
	 * @param int                  $post_id Post ID.
	 * @param string               $context "inline", "sidebar" or "band".
	 * @param array<string, mixed> $data    Data::for_post().
	 * @return string
	 */
	private static function render_part_html( $part, $post_id, $context, array $data ) {
		$args = array(
			'data'    => $data,
			'context' => in_array( $context, array( 'sidebar', 'band' ), true ) ? $context : 'inline',
		);

		if ( 'toc' === $part ) {
			$args['headings'] = Data::headings( $post_id );
			if ( count( $args['headings'] ) < (int) self::get_setting( 'toc_min', 2 ) ) {
				return '';
			}
			// The FAQ and sources follow the post, except where parts are placed by hand.
			if ( 'manual' !== Data::placement() ) {
				$extra = array(
					'faq'     => __( 'Frequently asked questions', 'hs-eeat-single-post-template' ),
					'sources' => __( 'Sources', 'hs-eeat-single-post-template' ),
				);
				foreach ( $extra as $name => $label ) {
					if ( self::has_content( $name, $data ) ) {
						$args['headings'][] = array(
							'level' => 2,
							'text'  => $label,
							'id'    => 'eeat-pt-' . $name . '-' . (int) $post_id,
						);
					}
				}
			}
		}
		if ( 'related' === $part ) {
			$args['posts'] = Data::related( $post_id, (int) self::get_setting( 'related_count', 3 ) );
			if ( ! $args['posts'] ) {
				return '';
			}
		}

		wp_enqueue_style( self::HANDLE );
		if ( in_array( $part, array( 'toc', 'share' ), true ) ) {
			wp_enqueue_script( self::HANDLE );
		}

		return self::render_template( 'parts/' . $part . '.php', $args );
	}

	/**
	 * Whether a part has anything to show, and is switched on in the settings.
	 *
	 * @param string               $part Part name.
	 * @param array<string, mixed> $data Data::for_post().
	 * @return bool
	 */
	public static function has_content( $part, array $data ) {
		switch ( $part ) {
			case 'header':
				return true;
			case 'summary':
				return (bool) self::get_setting( 'show_summary', 1 ) && '' !== $data['summary'];
			case 'byline':
				return (bool) self::get_setting( 'show_byline', 1 ) && ! empty( $data['author'] );
			case 'author':
				return (bool) self::get_setting( 'show_author_box', 1 ) && ! empty( $data['author'] );
			case 'disclosure':
				return '' !== $data['disclosure'];
			case 'faq':
				return ! empty( $data['faq'] );
			case 'sources':
				return ! empty( $data['sources'] );
			case 'toc':
				return (bool) self::get_setting( 'show_toc', 1 );
			case 'share':
				return (bool) self::get_setting( 'show_share', 1 );
			case 'related':
				return (bool) self::get_setting( 'show_related', 1 );
		}
		return false;
	}

	/**
	 * An icon from the core Social Icon block (GPL), e.g. "github", "x", "mail", "chain".
	 *
	 * @param string $service Service name.
	 * @return string SVG markup, or an empty string when the block isn't loaded.
	 */
	public static function icon( $service ) {
		if ( ! function_exists( 'block_core_social_link_get_icon' ) ) {
			return '';
		}
		return (string) block_core_social_link_get_icon( $service );
	}
}

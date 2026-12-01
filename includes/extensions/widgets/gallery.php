<?php
/**
 * Class CoreA11YforElementor\Extensions\Widgets\Gallery_Widget
 *
 * Adds an opt-in control to the Elementor Pro Gallery widget that names the
 * gallery and every image in it for screen readers.
 *
 * The Pro Gallery draws each image as a <div role="img"> whose aria-label comes
 * from the attachment's alt text. When that alt text is empty the label is empty
 * too, so the image (and the lightbox link around it) has no accessible name.
 *
 * @package CoreA11YforElementor
 */

namespace CoreA11YforElementor\Extensions\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

use Elementor\Controls_Stack;

/**
 * Class Gallery_Widget.
 *
 * @package CoreA11YforElementor\Extensions\Widgets
 */
class Gallery_Widget {

	/**
	 * Prefix for all control names
	 *
	 * @var string
	 */
	private $prefix;

	/**
	 * Gallery constructor.
	 */
	public function __construct() {
		// Prefix for all new controls.
		$this->prefix = 'core_a11y_';

		// Register the new control.
		add_action( 'elementor/element/gallery/settings/before_section_end', array( $this, 'register_new_controls' ), 10, 2 );

		// Edit the rendered HTML.
		add_filter( 'elementor/widget/render_content', array( $this, 'add_image_labels' ), 10, 2 );
	}

	/**
	 * Register Gallery widget controls.
	 *
	 * @param Controls_Stack $element Elementor element.
	 * @param array          $args    Section arguments.
	 */
	public function register_new_controls( Controls_Stack $element, $args ) {

		// SWITCHER - Label images for screen readers.
		$element->add_control(
			$this->prefix . 'gallery_label_images',
			array(
				'label'        => __( 'Label Images for Screen Readers', 'core-a11y-for-elementor' ),
				'description'  => __( 'Names the gallery and every image in it. Uses each image\'s alt text; when an image has none, it is named after the page, for example "Page title, photo 1 of 3".', 'core-a11y-for-elementor' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'core-a11y-for-elementor' ),
				'label_off'    => __( 'No', 'core-a11y-for-elementor' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
			)
		);
	}

	/**
	 * Add the gallery label and fill in empty image labels.
	 *
	 * @param string $content Rendered widget HTML.
	 * @param object $widget  Elementor widget.
	 * @return string
	 */
	public function add_image_labels( $content, $widget ) {

		if ( 'gallery' !== $widget->get_name() || 'yes' !== $widget->get_settings( $this->prefix . 'gallery_label_images' ) ) {
			return $content;
		}

		$title = trim( wp_strip_all_tags( get_the_title() ) );

		// Name the gallery itself.
		if ( '' !== $title ) {
			$group_label = sprintf(
				/* translators: %s: page title. */
				__( '%s photo gallery', 'core-a11y-for-elementor' ),
				$title
			);

			// A callback returns the text literally. A plain replacement string would
			// treat "$0" or "\0" in a page title as a back-reference to the match.
			$labelled = preg_replace_callback(
				'/<div class="elementor-gallery__container"/',
				function () use ( $group_label ) {
					return '<div role="group" aria-label="' . esc_attr( $group_label ) . '" class="elementor-gallery__container"';
				},
				$content,
				1
			);

			// A regex engine error returns null. Keep the original HTML rather than blank the widget.
			if ( null !== $labelled ) {
				$content = $labelled;
			}
		}

		// Find every image in the gallery, then label the ones that have no alt text.
		$image_tag = '/<div\b[^>]*(?<![\w-])elementor-gallery-item__image(?![\w-])[^>]*>/';
		$total     = preg_match_all( $image_tag, $content );
		$position  = 0;

		if ( ! $total ) {
			return $content;
		}

		$labelled = preg_replace_callback(
			$image_tag,
			function ( $matches ) use ( &$position, $total, $title ) {
				++$position;
				$tag = $matches[0];

				// Keep any label that already has text (the image's real alt text).
				if ( preg_match( '/(?<![\w-])aria-label="\s*[^"\s][^"]*"/', $tag ) ) {
					return $tag;
				}

				$label = ( '' !== $title )
					? sprintf(
						/* translators: 1: page title, 2: image position, 3: number of images. */
						__( '%1$s, photo %2$d of %3$d', 'core-a11y-for-elementor' ),
						$title,
						$position,
						$total
					)
					: sprintf(
						/* translators: 1: image position, 2: number of images. */
						__( 'Photo %1$d of %2$d', 'core-a11y-for-elementor' ),
						$position,
						$total
					);

				$attr = 'aria-label="' . esc_attr( $label ) . '"';

				// Replace the empty label if there is one, otherwise add it.
				if ( preg_match( '/(?<![\w-])aria-label="[^"]*"/', $tag ) ) {
					return preg_replace_callback(
						'/(?<![\w-])aria-label="[^"]*"/',
						function () use ( $attr ) {
							return $attr;
						},
						$tag,
						1
					);
				}

				// No label on the tag yet: insert before the closing ">" (plain string, no regex).
				return substr( $tag, 0, -1 ) . ' ' . $attr . '>';
			},
			$content
		);

		return ( null !== $labelled ) ? $labelled : $content;
	}
}
new Gallery_Widget();

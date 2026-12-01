<?php
/**
 * Class CoreA11YforElementor\Extensions\Kit\Widget_Attributes_Tab
 *
 * Adds a "Core A11Y" tab to Elementor's Site Settings where site builders can
 * set a role or ARIA attribute on every widget of a given type, instead of
 * editing each widget one by one.
 *
 * Rules are applied to the widget wrapper when it renders. Nothing is written
 * to saved page data, so removing a rule removes the attribute everywhere.
 *
 * @package CoreA11YforElementor
 */

namespace CoreA11YforElementor\Extensions\Kit;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Tab_Base;
use Elementor\Element_Base;
use Elementor\Plugin;
use Elementor\Repeater;

/**
 * Class Widget_Attributes_Tab.
 *
 * @package CoreA11YforElementor\Extensions\Kit
 */
class Widget_Attributes_Tab extends Tab_Base {

	/**
	 * Name of the kit setting that holds the rules.
	 */
	const SETTING = 'core_a11y_widget_attribute_rules';

	/**
	 * Attributes a rule may set. Anything else is ignored.
	 */
	const ATTRIBUTE_PATTERN = '/^(role|aria-[a-z]+)$/';

	/**
	 * Rules for the current request, cached after the first read.
	 *
	 * @var array|null
	 */
	private static $rules = null;

	/**
	 * Tab ID.
	 *
	 * @return string
	 */
	public function get_id() {
		return 'core-a11y-widget-attributes';
	}

	/**
	 * Tab title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Core A11Y', 'core-a11y-for-elementor' );
	}

	/**
	 * Tab group in the Site Settings menu.
	 *
	 * @return string
	 */
	public function get_group() {
		return 'settings';
	}

	/**
	 * Tab icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-accessibility';
	}

	/**
	 * Widgets that can be chosen, as slug => title, sorted by title.
	 *
	 * @return array
	 */
	private function get_widget_options() {
		$options = array();

		foreach ( Plugin::$instance->widgets_manager->get_widget_types() as $widget ) {
			if ( $widget->show_in_panel() ) {
				$options[ $widget->get_name() ] = $widget->get_title();
			}
		}

		asort( $options, SORT_NATURAL | SORT_FLAG_CASE );

		return array( '' => esc_html__( 'Choose a widget', 'core-a11y-for-elementor' ) ) + $options;
	}

	/**
	 * Register the controls.
	 */
	protected function register_tab_controls() {

		$this->start_controls_section(
			'section_' . $this->get_id(),
			array(
				'label' => esc_html__( 'Widget Attributes', 'core-a11y-for-elementor' ),
				'tab'   => $this->get_id(),
			)
		);

		$widgets = $this->get_widget_options();

		$repeater = new Repeater();

		// SELECT - Widget.
		$repeater->add_control(
			'widget',
			array(
				'label'   => esc_html__( 'Widget', 'core-a11y-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'options' => $widgets,
				'default' => '',
			)
		);

		// SELECT - Attribute.
		$repeater->add_control(
			'attribute',
			array(
				'label'   => esc_html__( 'Attribute', 'core-a11y-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'role'                 => 'role',
					'aria-label'           => 'aria-label',
					'aria-labelledby'      => 'aria-labelledby',
					'aria-describedby'     => 'aria-describedby',
					'aria-hidden'          => 'aria-hidden',
					'aria-live'            => 'aria-live',
					'aria-roledescription' => 'aria-roledescription',
					'custom'               => esc_html__( 'Other aria-…', 'core-a11y-for-elementor' ),
				),
				'default' => 'role',
			)
		);

		// TEXT - Any other aria-* attribute.
		$repeater->add_control(
			'custom_attribute',
			array(
				'label'       => esc_html__( 'Attribute Name', 'core-a11y-for-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => 'aria-current',
				'description' => esc_html__( 'Must be role or start with aria-. Anything else is ignored.', 'core-a11y-for-elementor' ),
				'condition'   => array(
					'attribute' => 'custom',
				),
			)
		);

		// TEXT - Value.
		$repeater->add_control(
			'value',
			array(
				'label'       => esc_html__( 'Value', 'core-a11y-for-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => 'group',
			)
		);

		// Row title: "Gallery · role: group". The map lets the title show the widget name, not its slug.
		// A rule that cannot be applied says so in its title, so it is not mistaken for a working one.
		$title_field = '<# var widgets = ' . wp_json_encode( $widgets, JSON_HEX_TAG | JSON_HEX_AMP ) . '; var name = ( "custom" === attribute ) ? ( custom_attribute || "" ) : attribute;'
			. ' var applied = widget && value && /^(role|aria-[a-z]+)$/i.test( ( name || "" ).trim() ); #>'
			// Double braces escape the output. Values are typed by editors, so never print them raw.
			. '{{ widgets[ widget ] || "' . esc_js( __( 'New rule', 'core-a11y-for-elementor' ) ) . '" }} · {{ name }}: {{ value }}'
			. '<# if ( ! applied ) { #> (' . esc_js( __( 'not applied', 'core-a11y-for-elementor' ) ) . ')<# } #>';

		$this->add_control(
			self::SETTING,
			array(
				'type'          => Controls_Manager::REPEATER,
				'fields'        => $repeater->get_controls(),
				'default'       => array(),
				'title_field'   => $title_field,
				'prevent_empty' => false,
				'button_text'   => esc_html__( 'Add rule', 'core-a11y-for-elementor' ),
			)
		);

		$this->add_control(
			'core_a11y_widget_attribute_rules_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Applies to the widget wrapper. A widget that sets the same attribute in its own Attributes tab keeps its own value. To label things inside a widget, such as gallery images, use that widget\'s own option.', 'core-a11y-for-elementor' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Get the valid rules from the kit settings.
	 *
	 * A rule is valid when it names a widget, uses role or an aria-* attribute,
	 * and has a value. Everything else is dropped.
	 *
	 * @return array List of arrays with widget, attribute and value.
	 */
	public static function get_rules() {

		if ( null !== self::$rules ) {
			return self::$rules;
		}

		self::$rules = array();

		$kit = Plugin::$instance->kits_manager->get_active_kit_for_frontend();
		$raw = $kit ? $kit->get_settings( self::SETTING ) : array();

		if ( ! is_array( $raw ) ) {
			return self::$rules;
		}

		foreach ( $raw as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}

			// Saved data can be anything, so only strings are accepted.
			$widget    = isset( $row['widget'] ) && is_string( $row['widget'] ) ? sanitize_key( $row['widget'] ) : '';
			$attribute = isset( $row['attribute'] ) && is_string( $row['attribute'] ) ? $row['attribute'] : '';
			$value     = isset( $row['value'] ) && is_string( $row['value'] ) ? trim( wp_strip_all_tags( $row['value'] ) ) : '';

			if ( 'custom' === $attribute ) {
				$attribute = isset( $row['custom_attribute'] ) && is_string( $row['custom_attribute'] ) ? $row['custom_attribute'] : '';
			}

			$attribute = strtolower( trim( $attribute ) );

			if ( '' === $widget || '' === $value || ! preg_match( self::ATTRIBUTE_PATTERN, $attribute ) ) {
				continue;
			}

			self::$rules[] = array(
				'widget'    => $widget,
				'attribute' => $attribute,
				'value'     => $value,
			);
		}

		return self::$rules;
	}

	/**
	 * Add the rules for this widget to its wrapper.
	 *
	 * Runs after Elementor Pro's Attributes tab (priority 10), so a value set on
	 * the widget itself is already on the wrapper and is left alone.
	 *
	 * @param Element_Base $element Elementor element.
	 */
	public static function apply_rules( $element ) {

		if ( 'widget' !== $element->get_type() ) {
			return;
		}

		$rules = self::get_rules();

		if ( ! $rules ) {
			return;
		}

		foreach ( $rules as $rule ) {
			if ( $rule['widget'] !== $element->get_name() ) {
				continue;
			}

			if ( null !== $element->get_render_attributes( '_wrapper', $rule['attribute'] ) ) {
				continue; // The widget (or an earlier rule) already set it.
			}

			$element->add_render_attribute( '_wrapper', $rule['attribute'], $rule['value'] );
		}
	}
}

// Register the tab with the Site Settings kit.
add_action(
	'elementor/kit/register_tabs',
	function ( $kit ) {
		$kit->register_tab( 'core-a11y-widget-attributes', Widget_Attributes_Tab::class );
	}
);

// Apply the rules when widgets render, after Elementor Pro's own attributes.
add_action( 'elementor/element/after_add_attributes', array( Widget_Attributes_Tab::class, 'apply_rules' ), 20 );

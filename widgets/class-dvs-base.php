<?php
/**
 * Abstract base class for every Devify Sections widget.
 *
 * Centralises content-control helpers, style-control helpers, and render
 * helpers so each concrete widget stays short, declarative, and consistent.
 *
 * @package Devify_Sections
 */

namespace DevifySections;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

defined( 'ABSPATH' ) || exit;

abstract class DVS_Base extends Widget_Base {

	/**
	 * All widgets share one Elementor category.
	 *
	 * @return string[]
	 */
	public function get_categories(): array {
		return array( 'devify-sections' );
	}

	/**
	 * Keywords help users find widgets in the editor search.
	 *
	 * @return string[]
	 */
	public function get_keywords(): array {
		return array( 'devify', 'section', 'block' );
	}

	/* =====================================================================
	 * CONTENT CONTROL HELPERS
	 * ===================================================================== */

	protected function add_text( string $id, string $label, string $default = '' ): void {
		$this->add_control(
			$id,
			array(
				'label'   => esc_html__( $label, 'devify-sections' ),
				'type'    => Controls_Manager::TEXT,
				'default' => $default,
			)
		);
	}

	protected function add_textarea( string $id, string $label, string $default = '', int $rows = 4 ): void {
		$this->add_control(
			$id,
			array(
				'label'   => esc_html__( $label, 'devify-sections' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => $default,
				'rows'    => $rows,
			)
		);
	}

	protected function add_url( string $id, string $label, string $default = '#' ): void {
		$this->add_control(
			$id,
			array(
				'label'         => esc_html__( $label, 'devify-sections' ),
				'type'          => Controls_Manager::URL,
				'default'       => array( 'url' => $default ),
				'show_external' => true,
			)
		);
	}

	protected function add_image( string $id, string $label ): void {
		$this->add_control(
			$id,
			array(
				'label'   => esc_html__( $label, 'devify-sections' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => '' ),
			)
		);
	}

	protected function add_icon( string $id, string $label, string $default = 'fas fa-star' ): void {
		$this->add_control(
			$id,
			array(
				'label'   => esc_html__( $label, 'devify-sections' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array(
					'value'   => $default,
					'library' => 'fa-solid',
				),
			)
		);
	}

	/* =====================================================================
	 * STYLE CONTROL HELPERS
	 * Each accepts a CSS selector so colours/spacing bind to the right node.
	 * ===================================================================== */

	/**
	 * Open a Style tab section.
	 */
	protected function begin_style( string $id, string $label ): void {
		$this->start_controls_section(
			$id,
			array(
				'label' => esc_html__( $label, 'devify-sections' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
	}

	/**
	 * A colour control bound to a CSS property on a selector.
	 *
	 * @param string $id       Control id.
	 * @param string $label    Editor label.
	 * @param string $selector Selector relative to {{WRAPPER}}.
	 * @param string $property CSS property to set (default color).
	 */
	protected function add_color( string $id, string $label, string $selector, string $property = 'color' ): void {
		$this->add_control(
			$id,
			array(
				'label'     => esc_html__( $label, 'devify-sections' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} ' . $selector => $property . ': {{VALUE}};',
				),
			)
		);
	}

	/**
	 * A typography group control bound to a selector.
	 */
	protected function add_typography( string $id, string $label, string $selector ): void {
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => $id,
				'label'    => esc_html__( $label, 'devify-sections' ),
				'selector' => '{{WRAPPER}} ' . $selector,
			)
		);
	}

	/**
	 * A padding (dimensions) control bound to a selector.
	 */
	protected function add_padding( string $id, string $label, string $selector ): void {
		$this->add_responsive_control(
			$id,
			array(
				'label'      => esc_html__( $label, 'devify-sections' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} ' . $selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);
	}

	/**
	 * An alignment control bound to text-align on a selector.
	 */
	protected function add_align( string $id, string $label, string $selector ): void {
		$this->add_responsive_control(
			$id,
			array(
				'label'     => esc_html__( $label, 'devify-sections' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'devify-sections' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'devify-sections' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'devify-sections' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} ' . $selector => 'text-align: {{VALUE}};',
				),
			)
		);
	}

	protected function end_style(): void {
		$this->end_controls_section();
	}

	/* =====================================================================
	 * RENDER HELPERS
	 * ===================================================================== */

	/**
	 * Render an image or a labelled placeholder when none is set.
	 *
	 * @param array  $image             Media control value.
	 * @param string $placeholder_label Placeholder caption.
	 * @param string $placeholder_class Sizing modifier.
	 * @param string $alt               Alt text.
	 */
	protected function render_image( array $image, string $placeholder_label = 'Image', string $placeholder_class = 'dvs-img--wide', string $alt = '' ): void {
		if ( ! empty( $image['url'] ) ) {
			echo '<img src="' . esc_url( $image['url'] ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy">';
		} else {
			echo '<div class="dvs-img-placeholder ' . esc_attr( $placeholder_class ) . '">' . esc_html( $placeholder_label ) . '</div>';
		}
	}

	/**
	 * Render a button from a label + URL control pair. Renders nothing when
	 * the label is empty, so optional buttons disappear cleanly.
	 */
	protected function render_btn( string $label_key, string $url_key, string $class = 'dvs-btn dvs-btn--primary' ): void {
		$label = $this->get_settings_for_display( $label_key );
		$url   = $this->get_settings_for_display( $url_key );

		if ( empty( $label ) ) {
			return;
		}

		$href   = ! empty( $url['url'] ) ? esc_url( $url['url'] ) : '#';
		$target = ! empty( $url['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';

		echo '<a href="' . $href . '" class="' . esc_attr( $class ) . '"' . $target . '>' . esc_html( $label ) . '</a>';
	}

	/**
	 * Render an optional eyebrow label.
	 */
	protected function render_eyebrow( string $text ): void {
		if ( ! $text ) {
			return;
		}
		echo '<span class="dvs-eyebrow">' . esc_html( $text ) . '</span>';
	}

	/**
	 * Render a section header (eyebrow + heading + optional subtitle).
	 */
	protected function render_header( array $s ): void {
		echo '<div class="dvs-head">';
		$this->render_eyebrow( $s['eyebrow'] ?? '' );
		if ( ! empty( $s['heading'] ) ) {
			echo '<h2 class="dvs-head__title">' . wp_kses_post( $s['heading'] ) . '</h2>';
		}
		if ( ! empty( $s['subtitle'] ) ) {
			echo '<p class="dvs-head__sub">' . wp_kses_post( $s['subtitle'] ) . '</p>';
		}
		echo '</div>';
	}
}

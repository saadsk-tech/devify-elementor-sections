<?php
/**
 * Hero — page-opening section with optional image and two CTAs.
 *
 * @package Devify_Sections
 */

namespace DevifySections;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-dvs-base.php';

class DVS_Hero extends DVS_Base {

	public function get_name(): string {
		return 'dvs-hero';
	}

	public function get_title(): string {
		return esc_html__( 'Hero', 'devify-sections' );
	}

	public function get_icon(): string {
		return 'eicon-header';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'devify-sections' ) ) );

		$this->add_control(
			'variant',
			array(
				'label'   => __( 'Layout', 'devify-sections' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'with-image',
				'options' => array(
					'with-image' => __( 'With Image', 'devify-sections' ),
					'text-only'  => __( 'Text Only (centered)', 'devify-sections' ),
				),
			)
		);

		$this->add_text( 'eyebrow', 'Eyebrow', 'Welcome' );
		$this->add_text( 'heading', 'Heading', 'A bold headline that sells the idea' );
		$this->add_textarea( 'subtitle', 'Subtitle', 'A supporting sentence that explains the value in plain language.' );
		$this->add_text( 'btn_primary_label', 'Primary Button', 'Get Started' );
		$this->add_url( 'btn_primary_url', 'Primary URL' );
		$this->add_text( 'btn_secondary_label', 'Secondary Button', 'Learn More' );
		$this->add_url( 'btn_secondary_url', 'Secondary URL' );
		$this->add_image( 'image', 'Hero Image' );

		$this->end_controls_section();

		// ---- Style ----
		$this->begin_style( 'style_section', 'Section' );
		$this->add_color( 'bg_color', 'Background', '', 'background-color' );
		$this->add_padding( 'pad', 'Padding', '.dvs-hero' );
		$this->end_style();

		$this->begin_style( 'style_heading', 'Heading' );
		$this->add_color( 'heading_color', 'Heading Color', '.dvs-hero__title' );
		$this->add_typography( 'heading_typo', 'Heading Typography', '.dvs-hero__title' );
		$this->add_color( 'sub_color', 'Subtitle Color', '.dvs-hero__sub' );
		$this->end_style();
	}

	protected function render(): void {
		$s       = $this->get_settings_for_display();
		$variant = $s['variant'] ?? 'with-image';
		$cls     = 'text-only' === $variant ? ' dvs-hero--text-only' : '';
		?>
		<div class="dvs-hero<?php echo esc_attr( $cls ); ?>">
		  <div class="dvs-container">
		    <div class="dvs-hero__grid">
		      <div class="dvs-hero__copy">
		        <?php $this->render_eyebrow( $s['eyebrow'] ?? '' ); ?>
		        <h1 class="dvs-hero__title"><?php echo wp_kses_post( $s['heading'] ?? '' ); ?></h1>
		        <p class="dvs-hero__sub"><?php echo wp_kses_post( $s['subtitle'] ?? '' ); ?></p>
		        <div class="dvs-actions">
		          <?php $this->render_btn( 'btn_primary_label', 'btn_primary_url' ); ?>
		          <?php $this->render_btn( 'btn_secondary_label', 'btn_secondary_url', 'dvs-btn dvs-btn--outline' ); ?>
		        </div>
		      </div>
		      <?php if ( 'with-image' === $variant ) : ?>
		      <div class="dvs-hero__media">
		        <?php $this->render_image( $s['image'] ?? array(), 'Hero Image', 'dvs-img--wide', $s['heading'] ?? '' ); ?>
		      </div>
		      <?php endif; ?>
		    </div>
		  </div>
		</div>
		<?php
	}
}

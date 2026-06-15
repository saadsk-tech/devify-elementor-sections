<?php
/**
 * CTA Band — a full-width call-to-action strip.
 *
 * @package Devify_Sections
 */

namespace DevifySections;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-dvs-base.php';

class DVS_CtaBand extends DVS_Base {

	public function get_name(): string {
		return 'dvs-cta-band';
	}

	public function get_title(): string {
		return esc_html__( 'CTA Band', 'devify-sections' );
	}

	public function get_icon(): string {
		return 'eicon-call-to-action';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'devify-sections' ) ) );

		$this->add_text( 'heading', 'Heading', 'Ready to get started?' );
		$this->add_textarea( 'subtitle', 'Subtitle', 'Join hundreds of happy customers today.' );
		$this->add_text( 'btn_label', 'Button Label', 'Get Started' );
		$this->add_url( 'btn_url', 'Button URL' );

		$this->end_controls_section();

		$this->begin_style( 'style_section', 'Section' );
		$this->add_color( 'bg_color', 'Background', '.dvs-cta', 'background-color' );
		$this->add_color( 'title_color', 'Heading Color', '.dvs-cta__title' );
		$this->add_color( 'sub_color', 'Subtitle Color', '.dvs-cta__sub' );
		$this->add_padding( 'pad', 'Padding', '.dvs-cta' );
		$this->end_style();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		?>
		<section class="dvs-section dvs-cta">
		  <div class="dvs-container">
		    <div class="dvs-cta__inner">
		      <div class="dvs-cta__copy">
		        <h2 class="dvs-cta__title"><?php echo wp_kses_post( $s['heading'] ?? '' ); ?></h2>
		        <p class="dvs-cta__sub"><?php echo wp_kses_post( $s['subtitle'] ?? '' ); ?></p>
		      </div>
		      <div class="dvs-cta__action"><?php $this->render_btn( 'btn_label', 'btn_url', 'dvs-btn dvs-btn--accent' ); ?></div>
		    </div>
		  </div>
		</section>
		<?php
	}
}

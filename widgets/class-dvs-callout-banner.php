<?php
/**
 * Callout Banner — a highlighted notice/announcement strip with optional link.
 *
 * @package Devify_Sections
 */

namespace DevifySections;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-dvs-base.php';

class DVS_CalloutBanner extends DVS_Base {

	public function get_name(): string {
		return 'dvs-callout-banner';
	}

	public function get_title(): string {
		return esc_html__( 'Callout Banner', 'devify-sections' );
	}

	public function get_icon(): string {
		return 'eicon-banner';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'devify-sections' ) ) );

		$this->add_control(
			'tone',
			array(
				'label'   => __( 'Tone', 'devify-sections' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'info',
				'options' => array(
					'info'    => __( 'Info', 'devify-sections' ),
					'success' => __( 'Success', 'devify-sections' ),
					'warning' => __( 'Warning', 'devify-sections' ),
				),
			)
		);

		$this->add_text( 'text', 'Message', 'Heads up — this is an important announcement.' );
		$this->add_text( 'link_label', 'Link Label', 'Learn more' );
		$this->add_url( 'link_url', 'Link URL' );

		$this->end_controls_section();

		$this->begin_style( 'style_section', 'Banner' );
		$this->add_color( 'bg_color', 'Background', '.dvs-callout', 'background-color' );
		$this->add_color( 'text_color', 'Text Color', '.dvs-callout__text' );
		$this->add_padding( 'pad', 'Padding', '.dvs-callout' );
		$this->end_style();
	}

	protected function render(): void {
		$s    = $this->get_settings_for_display();
		$tone = $s['tone'] ?? 'info';
		?>
		<section class="dvs-section dvs-callout-wrap">
		  <div class="dvs-container">
		    <div class="dvs-callout dvs-callout--<?php echo esc_attr( $tone ); ?>">
		      <span class="dvs-callout__text"><?php echo wp_kses_post( $s['text'] ?? '' ); ?></span>
		      <?php $this->render_btn( 'link_label', 'link_url', 'dvs-callout__link' ); ?>
		    </div>
		  </div>
		</section>
		<?php
	}
}

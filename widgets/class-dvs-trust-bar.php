<?php
/**
 * Trust Bar — a row of partner/client logos.
 *
 * @package Devify_Sections
 */

namespace DevifySections;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-dvs-base.php';

class DVS_TrustBar extends DVS_Base {

	public function get_name(): string {
		return 'dvs-trust-bar';
	}

	public function get_title(): string {
		return esc_html__( 'Logo / Trust Bar', 'devify-sections' );
	}

	public function get_icon(): string {
		return 'eicon-logo';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'devify-sections' ) ) );

		$this->add_text( 'heading', 'Heading', 'Trusted by teams everywhere' );

		$rep = new Repeater();
		$rep->add_control( 'logo', array( 'label' => __( 'Logo', 'devify-sections' ), 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => '' ) ) );
		$rep->add_control( 'name', array( 'label' => __( 'Name (alt/fallback)', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => 'Brand' ) );

		$this->add_control(
			'items',
			array(
				'label'       => __( 'Logos', 'devify-sections' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ name }}}',
				'default'     => array(
					array( 'name' => 'Brand One' ),
					array( 'name' => 'Brand Two' ),
					array( 'name' => 'Brand Three' ),
					array( 'name' => 'Brand Four' ),
				),
			)
		);

		$this->end_controls_section();

		$this->begin_style( 'style_section', 'Section' );
		$this->add_color( 'bg_color', 'Background', '.dvs-trust-wrap', 'background-color' );
		$this->add_color( 'heading_color', 'Heading Color', '.dvs-trust__heading' );
		$this->end_style();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		?>
		<section class="dvs-section dvs-trust-wrap">
		  <div class="dvs-container">
		    <?php if ( ! empty( $s['heading'] ) ) : ?><p class="dvs-trust__heading"><?php echo esc_html( $s['heading'] ); ?></p><?php endif; ?>
		    <div class="dvs-trust">
		      <?php foreach ( ( $s['items'] ?? array() ) as $logo ) : ?>
		      <div class="dvs-trust__item">
		        <?php if ( ! empty( $logo['logo']['url'] ) ) : ?>
		          <img src="<?php echo esc_url( $logo['logo']['url'] ); ?>" alt="<?php echo esc_attr( $logo['name'] ?? '' ); ?>" loading="lazy">
		        <?php else : ?>
		          <span class="dvs-trust__name"><?php echo esc_html( $logo['name'] ?? '' ); ?></span>
		        <?php endif; ?>
		      </div>
		      <?php endforeach; ?>
		    </div>
		  </div>
		</section>
		<?php
	}
}

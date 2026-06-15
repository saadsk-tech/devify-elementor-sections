<?php
/**
 * Stats — a row of headline numbers built from a repeater.
 *
 * @package Devify_Sections
 */

namespace DevifySections;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-dvs-base.php';

class DVS_Stats extends DVS_Base {

	public function get_name(): string {
		return 'dvs-stats';
	}

	public function get_title(): string {
		return esc_html__( 'Stats Row', 'devify-sections' );
	}

	public function get_icon(): string {
		return 'eicon-counter';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'devify-sections' ) ) );

		$this->add_text( 'eyebrow', 'Eyebrow', '' );
		$this->add_text( 'heading', 'Heading', '' );

		$rep = new Repeater();
		$rep->add_control( 'num', array( 'label' => __( 'Number', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => '100' ) );
		$rep->add_control( 'suffix', array( 'label' => __( 'Suffix', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => '+' ) );
		$rep->add_control( 'label', array( 'label' => __( 'Label', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => 'Happy clients' ) );

		$this->add_control(
			'items',
			array(
				'label'       => __( 'Stats', 'devify-sections' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ num }}}{{{ suffix }}} — {{{ label }}}',
				'default'     => array(
					array( 'num' => '100', 'suffix' => '+', 'label' => 'Happy clients' ),
					array( 'num' => '10', 'suffix' => '+', 'label' => 'Years experience' ),
					array( 'num' => '24', 'suffix' => '/7', 'label' => 'Support' ),
					array( 'num' => '99', 'suffix' => '%', 'label' => 'Satisfaction' ),
				),
			)
		);

		$this->end_controls_section();

		$this->begin_style( 'style_section', 'Section' );
		$this->add_color( 'bg_color', 'Background', '.dvs-stats-wrap', 'background-color' );
		$this->add_padding( 'pad', 'Padding', '.dvs-stats-wrap' );
		$this->end_style();

		$this->begin_style( 'style_num', 'Numbers' );
		$this->add_color( 'num_color', 'Number Color', '.dvs-stats__number' );
		$this->add_typography( 'num_typo', 'Number Typography', '.dvs-stats__number' );
		$this->add_color( 'label_color', 'Label Color', '.dvs-stats__label' );
		$this->end_style();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		?>
		<section class="dvs-section dvs-stats-wrap">
		  <div class="dvs-container">
		    <?php if ( ! empty( $s['heading'] ) || ! empty( $s['eyebrow'] ) ) {
				$this->render_header( $s );
		    } ?>
		    <div class="dvs-stats">
		      <?php foreach ( ( $s['items'] ?? array() ) as $st ) : ?>
		      <div class="dvs-stats__item">
		        <p class="dvs-stats__number"><?php echo esc_html( $st['num'] ?? '' ); ?><?php if ( ! empty( $st['suffix'] ) ) : ?><sup><?php echo esc_html( $st['suffix'] ); ?></sup><?php endif; ?></p>
		        <p class="dvs-stats__label"><?php echo esc_html( $st['label'] ?? '' ); ?></p>
		      </div>
		      <?php endforeach; ?>
		    </div>
		  </div>
		</section>
		<?php
	}
}

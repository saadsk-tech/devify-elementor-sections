<?php
/**
 * Testimonials — a grid of customer quotes with author + role.
 *
 * @package Devify_Sections
 */

namespace DevifySections;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-dvs-base.php';

class DVS_Testimonials extends DVS_Base {

	public function get_name(): string {
		return 'dvs-testimonials';
	}

	public function get_title(): string {
		return esc_html__( 'Testimonials', 'devify-sections' );
	}

	public function get_icon(): string {
		return 'eicon-testimonial';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'devify-sections' ) ) );

		$this->add_text( 'eyebrow', 'Eyebrow', 'Testimonials' );
		$this->add_text( 'heading', 'Heading', 'What clients say' );

		$rep = new Repeater();
		$rep->add_control( 'quote', array( 'label' => __( 'Quote', 'devify-sections' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'This team delivered beyond our expectations.' ) );
		$rep->add_control( 'author', array( 'label' => __( 'Author', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => 'Jane Doe' ) );
		$rep->add_control( 'role', array( 'label' => __( 'Role', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => 'CEO, Company' ) );

		$this->add_control(
			'items',
			array(
				'label'       => __( 'Testimonials', 'devify-sections' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ author }}}',
				'default'     => array(
					array( 'quote' => 'Delivered beyond our expectations, on time and on budget.', 'author' => 'Jane Doe', 'role' => 'CEO, Acme' ),
					array( 'quote' => 'A rare mix of design sense and engineering depth.', 'author' => 'John Smith', 'role' => 'CTO, Globex' ),
				),
			)
		);

		$this->end_controls_section();

		$this->begin_style( 'style_section', 'Section' );
		$this->add_color( 'bg_color', 'Background', '.dvs-tst-wrap', 'background-color' );
		$this->add_color( 'card_bg', 'Card Background', '.dvs-tst__card', 'background-color' );
		$this->add_color( 'quote_color', 'Quote Color', '.dvs-tst__quote' );
		$this->end_style();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		?>
		<section class="dvs-section dvs-tst-wrap">
		  <div class="dvs-container">
		    <?php $this->render_header( $s ); ?>
		    <div class="dvs-tst">
		      <?php foreach ( ( $s['items'] ?? array() ) as $t ) : ?>
		      <figure class="dvs-tst__card">
		        <blockquote class="dvs-tst__quote">&ldquo;<?php echo esc_html( $t['quote'] ?? '' ); ?>&rdquo;</blockquote>
		        <figcaption class="dvs-tst__by">
		          <span class="dvs-tst__author"><?php echo esc_html( $t['author'] ?? '' ); ?></span>
		          <span class="dvs-tst__role"><?php echo esc_html( $t['role'] ?? '' ); ?></span>
		        </figcaption>
		      </figure>
		      <?php endforeach; ?>
		    </div>
		  </div>
		</section>
		<?php
	}
}

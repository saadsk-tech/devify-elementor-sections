<?php
/**
 * Steps — a numbered "how it works" sequence.
 *
 * @package Devify_Sections
 */

namespace DevifySections;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-dvs-base.php';

class DVS_Steps extends DVS_Base {

	public function get_name(): string {
		return 'dvs-steps';
	}

	public function get_title(): string {
		return esc_html__( 'How It Works', 'devify-sections' );
	}

	public function get_icon(): string {
		return 'eicon-number-field';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'devify-sections' ) ) );

		$this->add_text( 'eyebrow', 'Eyebrow', 'Process' );
		$this->add_text( 'heading', 'Heading', 'How it works' );

		$rep = new Repeater();
		$rep->add_control( 'title', array( 'label' => __( 'Step Title', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => 'Step title' ) );
		$rep->add_control( 'text', array( 'label' => __( 'Description', 'devify-sections' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Describe this step.', 'rows' => 3 ) );

		$this->add_control(
			'items',
			array(
				'label'       => __( 'Steps', 'devify-sections' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => array(
					array( 'title' => 'Sign up', 'text' => 'Create your account in seconds.' ),
					array( 'title' => 'Configure', 'text' => 'Set things up the way you like.' ),
					array( 'title' => 'Go live', 'text' => 'Launch and start seeing results.' ),
				),
			)
		);

		$this->end_controls_section();

		$this->begin_style( 'style_section', 'Section' );
		$this->add_color( 'bg_color', 'Background', '.dvs-steps-wrap', 'background-color' );
		$this->add_color( 'num_bg', 'Step Number Background', '.dvs-steps__num', 'background-color' );
		$this->end_style();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		?>
		<section class="dvs-section dvs-steps-wrap">
		  <div class="dvs-container">
		    <?php $this->render_header( $s ); ?>
		    <ol class="dvs-steps">
		      <?php foreach ( ( $s['items'] ?? array() ) as $i => $step ) : ?>
		      <li class="dvs-steps__item">
		        <span class="dvs-steps__num" aria-hidden="true"><?php echo esc_html( (string) ( $i + 1 ) ); ?></span>
		        <h3 class="dvs-steps__title"><?php echo esc_html( $step['title'] ?? '' ); ?></h3>
		        <p class="dvs-steps__text"><?php echo esc_html( $step['text'] ?? '' ); ?></p>
		      </li>
		      <?php endforeach; ?>
		    </ol>
		  </div>
		</section>
		<?php
	}
}

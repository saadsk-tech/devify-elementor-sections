<?php
/**
 * FAQ — accessible accordion with WYSIWYG answers.
 *
 * @package Devify_Sections
 */

namespace DevifySections;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-dvs-base.php';

class DVS_Faq extends DVS_Base {

	public function get_name(): string {
		return 'dvs-faq';
	}

	public function get_title(): string {
		return esc_html__( 'FAQ Accordion', 'devify-sections' );
	}

	public function get_icon(): string {
		return 'eicon-accordion';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'devify-sections' ) ) );

		$this->add_text( 'eyebrow', 'Eyebrow', 'FAQ' );
		$this->add_text( 'heading', 'Heading', 'Frequently asked questions' );

		$rep = new Repeater();
		$rep->add_control( 'q', array( 'label' => __( 'Question', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => 'Your question here' ) );
		$rep->add_control( 'a', array( 'label' => __( 'Answer', 'devify-sections' ), 'type' => Controls_Manager::WYSIWYG, 'default' => '<p>Your answer here.</p>' ) );

		$this->add_control(
			'items',
			array(
				'label'       => __( 'Items', 'devify-sections' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ q }}}',
				'default'     => array(
					array( 'q' => 'How does it work?', 'a' => '<p>Explain the process in a sentence or two.</p>' ),
					array( 'q' => 'Is there support?', 'a' => '<p>Yes, describe your support here.</p>' ),
				),
			)
		);

		$this->end_controls_section();

		$this->begin_style( 'style_section', 'Section' );
		$this->add_color( 'bg_color', 'Background', '.dvs-faq-wrap', 'background-color' );
		$this->add_color( 'q_color', 'Question Color', '.dvs-faq__trigger' );
		$this->add_color( 'icon_color', 'Icon Color', '.dvs-faq__icon svg', 'stroke' );
		$this->end_style();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		?>
		<section class="dvs-section dvs-section--alt dvs-faq-wrap">
		  <div class="dvs-container">
		    <?php $this->render_header( $s ); ?>
		    <ul class="dvs-faq__list">
		      <?php foreach ( ( $s['items'] ?? array() ) as $i => $item ) : ?>
		      <li class="dvs-faq__item<?php echo 0 === $i ? ' is-open' : ''; ?>">
		        <button class="dvs-faq__trigger" aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>">
		          <?php echo esc_html( $item['q'] ); ?>
		          <span class="dvs-faq__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></span>
		        </button>
		        <div class="dvs-faq__body"><div class="dvs-faq__inner"><div class="dvs-faq__answer"><?php echo wp_kses_post( $item['a'] ); ?></div></div></div>
		      </li>
		      <?php endforeach; ?>
		    </ul>
		  </div>
		</section>
		<?php
	}
}

<?php
/**
 * Icon List — a checklist-style list of benefits with icons.
 *
 * @package Devify_Sections
 */

namespace DevifySections;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-dvs-base.php';

class DVS_IconList extends DVS_Base {

	public function get_name(): string {
		return 'dvs-icon-list';
	}

	public function get_title(): string {
		return esc_html__( 'Icon List', 'devify-sections' );
	}

	public function get_icon(): string {
		return 'eicon-bullet-list';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'devify-sections' ) ) );

		$this->add_text( 'eyebrow', 'Eyebrow', '' );
		$this->add_text( 'heading', 'Heading', 'Why choose us' );

		$rep = new Repeater();
		$rep->add_control( 'icon', array( 'label' => __( 'Icon', 'devify-sections' ), 'type' => Controls_Manager::ICONS, 'default' => array( 'value' => 'fas fa-check', 'library' => 'fa-solid' ) ) );
		$rep->add_control( 'text', array( 'label' => __( 'Text', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => 'A benefit worth listing' ) );

		$this->add_control(
			'items',
			array(
				'label'       => __( 'Items', 'devify-sections' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ text }}}',
				'default'     => array(
					array( 'text' => 'No hidden fees, ever' ),
					array( 'text' => 'Cancel anytime' ),
					array( 'text' => 'Dedicated support' ),
				),
			)
		);

		$this->end_controls_section();

		$this->begin_style( 'style_section', 'Section' );
		$this->add_color( 'bg_color', 'Background', '.dvs-ilist-wrap', 'background-color' );
		$this->add_color( 'icon_color', 'Icon Color', '.dvs-ilist__icon', 'color' );
		$this->add_color( 'text_color', 'Text Color', '.dvs-ilist__text' );
		$this->end_style();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		?>
		<section class="dvs-section dvs-ilist-wrap">
		  <div class="dvs-container">
		    <?php $this->render_header( $s ); ?>
		    <ul class="dvs-ilist">
		      <?php foreach ( ( $s['items'] ?? array() ) as $item ) : ?>
		      <li class="dvs-ilist__item">
		        <span class="dvs-ilist__icon"><?php
				if ( ! empty( $item['icon']['value'] ) ) {
					\Elementor\Icons_Manager::render_icon( $item['icon'], array( 'aria-hidden' => 'true' ) );
				}
		        ?></span>
		        <span class="dvs-ilist__text"><?php echo esc_html( $item['text'] ?? '' ); ?></span>
		      </li>
		      <?php endforeach; ?>
		    </ul>
		  </div>
		</section>
		<?php
	}
}

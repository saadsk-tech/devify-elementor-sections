<?php
/**
 * Feature Cards — a grid of icon + title + text cards.
 *
 * @package Devify_Sections
 */

namespace DevifySections;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-dvs-base.php';

class DVS_FeatureCards extends DVS_Base {

	public function get_name(): string {
		return 'dvs-feature-cards';
	}

	public function get_title(): string {
		return esc_html__( 'Feature Cards', 'devify-sections' );
	}

	public function get_icon(): string {
		return 'eicon-gallery-grid';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'devify-sections' ) ) );

		$this->add_text( 'eyebrow', 'Eyebrow', 'Features' );
		$this->add_text( 'heading', 'Heading', 'Everything you need' );

		$this->add_control(
			'columns',
			array(
				'label'   => __( 'Columns', 'devify-sections' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '3',
				'options' => array( '2' => '2', '3' => '3', '4' => '4' ),
			)
		);

		$rep = new Repeater();
		$rep->add_control( 'icon', array( 'label' => __( 'Icon', 'devify-sections' ), 'type' => Controls_Manager::ICONS, 'default' => array( 'value' => 'fas fa-bolt', 'library' => 'fa-solid' ) ) );
		$rep->add_control( 'title', array( 'label' => __( 'Title', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => 'Feature title' ) );
		$rep->add_control( 'text', array( 'label' => __( 'Description', 'devify-sections' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'A short description of this feature.', 'rows' => 3 ) );

		$this->add_control(
			'items',
			array(
				'label'       => __( 'Cards', 'devify-sections' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => array(
					array( 'title' => 'Fast', 'text' => 'Built for speed from the ground up.' ),
					array( 'title' => 'Secure', 'text' => 'Security baked in at every layer.' ),
					array( 'title' => 'Scalable', 'text' => 'Grows smoothly with your needs.' ),
				),
			)
		);

		$this->end_controls_section();

		$this->begin_style( 'style_section', 'Section' );
		$this->add_color( 'bg_color', 'Background', '.dvs-fcards-wrap', 'background-color' );
		$this->add_color( 'icon_color', 'Icon Color', '.dvs-fcard__icon', 'color' );
		$this->add_color( 'card_bg', 'Card Background', '.dvs-fcard', 'background-color' );
		$this->end_style();
	}

	protected function render(): void {
		$s    = $this->get_settings_for_display();
		$cols = (int) ( $s['columns'] ?? 3 );
		?>
		<section class="dvs-section dvs-fcards-wrap">
		  <div class="dvs-container">
		    <?php $this->render_header( $s ); ?>
		    <div class="dvs-fcards" style="--dvs-cols: <?php echo esc_attr( (string) $cols ); ?>;">
		      <?php foreach ( ( $s['items'] ?? array() ) as $card ) : ?>
		      <div class="dvs-fcard">
		        <span class="dvs-fcard__icon"><?php
				if ( ! empty( $card['icon']['value'] ) ) {
					\Elementor\Icons_Manager::render_icon( $card['icon'], array( 'aria-hidden' => 'true' ) );
				}
		        ?></span>
		        <h3 class="dvs-fcard__title"><?php echo esc_html( $card['title'] ?? '' ); ?></h3>
		        <p class="dvs-fcard__text"><?php echo esc_html( $card['text'] ?? '' ); ?></p>
		      </div>
		      <?php endforeach; ?>
		    </div>
		  </div>
		</section>
		<?php
	}
}

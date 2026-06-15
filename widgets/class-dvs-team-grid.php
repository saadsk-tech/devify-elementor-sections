<?php
/**
 * Team Grid — a grid of team members with photo, name, and role.
 *
 * @package Devify_Sections
 */

namespace DevifySections;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-dvs-base.php';

class DVS_TeamGrid extends DVS_Base {

	public function get_name(): string {
		return 'dvs-team-grid';
	}

	public function get_title(): string {
		return esc_html__( 'Team Grid', 'devify-sections' );
	}

	public function get_icon(): string {
		return 'eicon-person';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'devify-sections' ) ) );

		$this->add_text( 'eyebrow', 'Eyebrow', 'Our team' );
		$this->add_text( 'heading', 'Heading', 'Meet the people behind it' );

		$rep = new Repeater();
		$rep->add_control( 'photo', array( 'label' => __( 'Photo', 'devify-sections' ), 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => '' ) ) );
		$rep->add_control( 'name', array( 'label' => __( 'Name', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => 'Team member' ) );
		$rep->add_control( 'role', array( 'label' => __( 'Role', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => 'Job title' ) );

		$this->add_control(
			'items',
			array(
				'label'       => __( 'Members', 'devify-sections' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ name }}}',
				'default'     => array(
					array( 'name' => 'Alex Carter', 'role' => 'Founder' ),
					array( 'name' => 'Sam Rivera', 'role' => 'Lead Engineer' ),
					array( 'name' => 'Jordan Lee', 'role' => 'Designer' ),
				),
			)
		);

		$this->end_controls_section();

		$this->begin_style( 'style_section', 'Section' );
		$this->add_color( 'bg_color', 'Background', '.dvs-team-wrap', 'background-color' );
		$this->add_color( 'name_color', 'Name Color', '.dvs-team__name' );
		$this->end_style();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		?>
		<section class="dvs-section dvs-section--alt dvs-team-wrap">
		  <div class="dvs-container">
		    <?php $this->render_header( $s ); ?>
		    <div class="dvs-team">
		      <?php foreach ( ( $s['items'] ?? array() ) as $m ) : ?>
		      <figure class="dvs-team__card">
		        <div class="dvs-team__photo"><?php $this->render_image( $m['photo'] ?? array(), 'Photo', 'dvs-img--square', $m['name'] ?? '' ); ?></div>
		        <figcaption>
		          <span class="dvs-team__name"><?php echo esc_html( $m['name'] ?? '' ); ?></span>
		          <span class="dvs-team__role"><?php echo esc_html( $m['role'] ?? '' ); ?></span>
		        </figcaption>
		      </figure>
		      <?php endforeach; ?>
		    </div>
		  </div>
		</section>
		<?php
	}
}

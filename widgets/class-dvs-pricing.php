<?php
/**
 * Pricing — a row of pricing plans with feature lists and a "featured" flag.
 *
 * @package Devify_Sections
 */

namespace DevifySections;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-dvs-base.php';

class DVS_Pricing extends DVS_Base {

	public function get_name(): string {
		return 'dvs-pricing';
	}

	public function get_title(): string {
		return esc_html__( 'Pricing Table', 'devify-sections' );
	}

	public function get_icon(): string {
		return 'eicon-price-table';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'devify-sections' ) ) );

		$this->add_text( 'eyebrow', 'Eyebrow', 'Pricing' );
		$this->add_text( 'heading', 'Heading', 'Simple, transparent pricing' );

		$rep = new Repeater();
		$rep->add_control( 'name', array( 'label' => __( 'Plan Name', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => 'Starter' ) );
		$rep->add_control( 'price', array( 'label' => __( 'Price', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => '$19' ) );
		$rep->add_control( 'period', array( 'label' => __( 'Period', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => '/mo' ) );
		$rep->add_control( 'features', array( 'label' => __( 'Features (one per line)', 'devify-sections' ), 'type' => Controls_Manager::TEXTAREA, 'default' => "Feature one\nFeature two\nFeature three", 'rows' => 5 ) );
		$rep->add_control( 'btn_label', array( 'label' => __( 'Button Label', 'devify-sections' ), 'type' => Controls_Manager::TEXT, 'default' => 'Choose plan' ) );
		$rep->add_control( 'btn_url', array( 'label' => __( 'Button URL', 'devify-sections' ), 'type' => Controls_Manager::URL, 'default' => array( 'url' => '#' ) ) );
		$rep->add_control( 'featured', array( 'label' => __( 'Featured?', 'devify-sections' ), 'type' => Controls_Manager::SWITCHER, 'default' => '' ) );

		$this->add_control(
			'items',
			array(
				'label'       => __( 'Plans', 'devify-sections' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ name }}} — {{{ price }}}',
				'default'     => array(
					array( 'name' => 'Starter', 'price' => '$19', 'period' => '/mo', 'features' => "1 project\nBasic support\n1 GB storage", 'btn_label' => 'Choose', 'featured' => '' ),
					array( 'name' => 'Pro', 'price' => '$49', 'period' => '/mo', 'features' => "10 projects\nPriority support\n50 GB storage", 'btn_label' => 'Choose', 'featured' => 'yes' ),
					array( 'name' => 'Team', 'price' => '$99', 'period' => '/mo', 'features' => "Unlimited projects\n24/7 support\n500 GB storage", 'btn_label' => 'Choose', 'featured' => '' ),
				),
			)
		);

		$this->end_controls_section();

		$this->begin_style( 'style_section', 'Section' );
		$this->add_color( 'bg_color', 'Background', '.dvs-pricing-wrap', 'background-color' );
		$this->add_color( 'accent', 'Featured Accent', '.dvs-plan--featured', 'border-color' );
		$this->end_style();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		?>
		<section class="dvs-section dvs-section--alt dvs-pricing-wrap">
		  <div class="dvs-container">
		    <?php $this->render_header( $s ); ?>
		    <div class="dvs-plans">
		      <?php foreach ( ( $s['items'] ?? array() ) as $p ) :
				$featured = ! empty( $p['featured'] );
				$lines    = array_filter( array_map( 'trim', explode( "\n", (string) ( $p['features'] ?? '' ) ) ) );
				$url      = ! empty( $p['btn_url']['url'] ) ? $p['btn_url']['url'] : '#';
				$target   = ! empty( $p['btn_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
			?>
		      <div class="dvs-plan<?php echo $featured ? ' dvs-plan--featured' : ''; ?>">
		        <?php if ( $featured ) : ?><span class="dvs-plan__badge"><?php esc_html_e( 'Most popular', 'devify-sections' ); ?></span><?php endif; ?>
		        <h3 class="dvs-plan__name"><?php echo esc_html( $p['name'] ?? '' ); ?></h3>
		        <p class="dvs-plan__price"><?php echo esc_html( $p['price'] ?? '' ); ?><span class="dvs-plan__period"><?php echo esc_html( $p['period'] ?? '' ); ?></span></p>
		        <ul class="dvs-plan__features">
		          <?php foreach ( $lines as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?>
		        </ul>
		        <?php if ( ! empty( $p['btn_label'] ) ) : ?>
		        <a class="dvs-btn <?php echo $featured ? 'dvs-btn--accent' : 'dvs-btn--outline'; ?> dvs-plan__btn" href="<?php echo esc_url( $url ); ?>"<?php echo $target; ?>><?php echo esc_html( $p['btn_label'] ); ?></a>
		        <?php endif; ?>
		      </div>
		      <?php endforeach; ?>
		    </div>
		  </div>
		</section>
		<?php
	}
}

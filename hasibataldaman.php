<?php
/**
 * Plugin Name:       hasibataldaman
 * Plugin URI:        https://hasibataldaman.com/
 * Description:       Estimate your expected monthly pension from Saudi Arabia's Developed Social Security program, based on family size and income. Add it anywhere with the [hasibataldaman] shortcode.
 * Version:           1.0.0
 * Requires at least: 5.0
 * Requires PHP:      7.4
 * Author:            taniimax
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       hasibataldaman
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HASIBATALDAMAN_VERSION', '1.0.0' );
define( 'HASIBATALDAMAN_URL', plugin_dir_url( __FILE__ ) );
define( 'HASIBATALDAMAN_PATH', plugin_dir_path( __FILE__ ) );

/**
 * Enqueue calculator assets (only when the shortcode is used).
 */
function hasibataldaman_enqueue_assets() {
	wp_enqueue_style(
		'hasibataldaman-calculator',
		HASIBATALDAMAN_URL . 'assets/css/calculator.css',
		array(),
		HASIBATALDAMAN_VERSION
	);
	wp_enqueue_script(
		'hasibataldaman-calculator',
		HASIBATALDAMAN_URL . 'assets/js/calculator.js',
		array(),
		HASIBATALDAMAN_VERSION,
		true
	);
}

/**
 * Shortcode: [hasibataldaman] or [hasibataldaman credit="yes"]
 */
function hasibataldaman_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'credit' => '',
		),
		$atts,
		'hasibataldaman'
	);

	hasibataldaman_enqueue_assets();

	$show_credit = false;
	if ( 'yes' === strtolower( trim( $atts['credit'] ) ) ) {
		$show_credit = true;
	} elseif ( '' === trim( $atts['credit'] ) && 'yes' === get_option( 'hasibataldaman_credit', 'no' ) ) {
		$show_credit = true;
	}

	static $instance = 0;
	$instance++;
	$suffix = '-' . $instance;

	ob_start();
	?>
	<div class="hasibataldaman-calculator" dir="rtl" lang="ar">
		<h3 class="hasibataldaman-title">حاسبة الضمان الاجتماعي المطور</h3>
		<p class="hasibataldaman-intro">قدّر معاشك الشهري المتوقع من الضمان الاجتماعي المطور بناءً على عدد أفراد أسرتك ودخلها.</p>
		<form class="hasibataldaman-form">
			<div class="hasibataldaman-field">
				<label for="hasibataldaman-dependents<?php echo esc_attr( $suffix ); ?>">عدد التابعين المستحقين</label>
				<input type="number" id="hasibataldaman-dependents<?php echo esc_attr( $suffix ); ?>" class="hasibataldaman-dependents" min="0" step="1" value="0">
				<small>أدخل عدد التابعين المستحقين، دون احتساب العائل. وإذا كنت تتقدم بصفتك مستقلاً، فأدخل صفرًا.</small>
			</div>
			<div class="hasibataldaman-field">
				<label for="hasibataldaman-earned<?php echo esc_attr( $suffix ); ?>">الدخل المكتسب الشهري (ريال سعودي)</label>
				<input type="number" id="hasibataldaman-earned<?php echo esc_attr( $suffix ); ?>" class="hasibataldaman-earned" min="0" step="any" value="0">
				<small>إجمالي الدخل من الوظيفة أو الأنشطة التجارية لك ولأفراد الأسرة المشمولين بالحساب.</small>
			</div>
			<div class="hasibataldaman-field">
				<label for="hasibataldaman-unearned<?php echo esc_attr( $suffix ); ?>">الدخل غير المكتسب المحتسب شهريًا (ريال سعودي)</label>
				<input type="number" id="hasibataldaman-unearned<?php echo esc_attr( $suffix ); ?>" class="hasibataldaman-unearned" min="0" step="any" value="0">
				<small>المبالغ الشهرية من مصادر الدخل غير المكتسب التي تشملها قواعد الاحتساب، دون المبالغ المستثناة.</small>
			</div>
			<button type="submit" class="hasibataldaman-submit">احسب</button>
		</form>
		<div class="hasibataldaman-result" hidden>
			<div class="hasibataldaman-pension">
				<span>المعاش التقديري</span>
				<strong class="hasibataldaman-pension-value"></strong>
			</div>
			<div class="hasibataldaman-row">
				<span>الحد الأدنى المحتسب للمعاش</span>
				<strong class="hasibataldaman-minimum-value"></strong>
			</div>
			<div class="hasibataldaman-row">
				<span>الدخل المحتسب</span>
				<strong class="hasibataldaman-income-value"></strong>
			</div>
		</div>
		<p class="hasibataldaman-note">حاسبة الضمان أداة تقديرية مستقلة، ولا تحدد أهليتك الرسمية أو مبلغ المعاش الذي تعتمده وزارة الموارد البشرية والتنمية الاجتماعية.</p>
		<?php if ( $show_credit ) : ?>
		<p class="hasibataldaman-credit">بواسطة <a href="https://hasibataldaman.com/">حاسبة الضمان</a></p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'hasibataldaman', 'hasibataldaman_shortcode' );

/**
 * Settings page: Settings -> حاسبة الضمان
 */
function hasibataldaman_settings_init() {
	register_setting(
		'hasibataldaman_settings',
		'hasibataldaman_credit',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'hasibataldaman_sanitize_credit',
			'default'           => 'no',
		)
	);

	add_settings_section(
		'hasibataldaman_main',
		'',
		'__return_false',
		'hasibataldaman'
	);

	add_settings_field(
		'hasibataldaman_credit',
		'رابط الإسناد',
		'hasibataldaman_credit_field',
		'hasibataldaman',
		'hasibataldaman_main'
	);
}
add_action( 'admin_init', 'hasibataldaman_settings_init' );

function hasibataldaman_sanitize_credit( $value ) {
	return ( 'yes' === $value ) ? 'yes' : 'no';
}

function hasibataldaman_credit_field() {
	$value = get_option( 'hasibataldaman_credit', 'no' );
	?>
	<label>
		<input type="checkbox" name="hasibataldaman_credit" value="yes" <?php checked( $value, 'yes' ); ?>>
		إظهار رابط الإسناد (حاسبة الضمان) أسفل الحاسبة افتراضيًا
	</label>
	<?php
}

function hasibataldaman_settings_page() {
	?>
	<div class="wrap">
		<h1>حاسبة الضمان</h1>
		<p>أضف الحاسبة إلى أي منشور أو صفحة باستخدام الرمز المختصر التالي:</p>
		<p><code>[hasibataldaman]</code></p>
		<p>لإظهار رابط الإسناد أسفل الحاسبة، استخدم:</p>
		<p><code>[hasibataldaman credit="yes"]</code></p>
		<form method="post" action="options.php">
			<?php
			settings_fields( 'hasibataldaman_settings' );
			do_settings_sections( 'hasibataldaman' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}

function hasibataldaman_settings_menu() {
	add_options_page(
		'حاسبة الضمان',
		'حاسبة الضمان',
		'manage_options',
		'hasibataldaman',
		'hasibataldaman_settings_page'
	);
}
add_action( 'admin_menu', 'hasibataldaman_settings_menu' );

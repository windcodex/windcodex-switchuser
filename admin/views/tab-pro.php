<?php
/**
 * "Upgrade to Pro" tab. Information only: no Free feature is locked or limited.
 *
 * @package SwitchUser
 */

defined( 'ABSPATH' ) || exit;

$switchuser_promo_url = 'https://windcodex.com/product/woocommerce-user-switching-plugin/?utm_source=plugin&utm_medium=pro-tab&utm_campaign=switchuser';
$switchuser_promo_cta = __( 'Get SwitchUser PRO', 'windcodex-switchuser' );

// Situation, what happens with Free, what Pro does.
$switchuser_promo_cases = array(
	array( __( 'A customer asks who opened their account', 'windcodex-switchuser' ), __( 'No log to look at', 'windcodex-switchuser' ), __( 'A dated audit log with IP address', 'windcodex-switchuser' ) ),
	array( __( 'Staff forget they are switched in', 'windcodex-switchuser' ), __( 'No reminder bar on the shop', 'windcodex-switchuser' ), __( 'A front-end bar and switch-back button', 'windcodex-switchuser' ) ),
	array( __( 'Switching should happen from the office only', 'windcodex-switchuser' ), __( 'Allowed from anywhere', 'windcodex-switchuser' ), __( 'An IP allowlist and daily hours', 'windcodex-switchuser' ) ),
	array( __( 'Someone walks away mid-session', 'windcodex-switchuser' ), __( 'The session runs until it expires', 'windcodex-switchuser' ), __( 'Automatic switch-back when idle', 'windcodex-switchuser' ) ),
);

// Group => feature => whether Free has it too. Pro has all of them.
$switchuser_promo_compare = array(
	__( 'Switching', 'windcodex-switchuser' ) => array(
		__( 'From the users list, profiles, orders and the admin bar', 'windcodex-switchuser' ) => true,
		__( 'Choose which roles can switch', 'windcodex-switchuser' ) => true,
		__( 'Session length and administrator protection', 'windcodex-switchuser' ) => true,
	),
	__( 'Oversight', 'windcodex-switchuser' ) => array(
		__( 'Audit log with export', 'windcodex-switchuser' ) => false,
		__( 'Email notices and weekly summary', 'windcodex-switchuser' ) => false,
		__( 'Front-end bar and switch-back button', 'windcodex-switchuser' ) => false,
	),
	__( 'Security', 'windcodex-switchuser' ) => array(
		__( 'IP allowlist and daily hours', 'windcodex-switchuser' ) => false,
		__( 'Idle switch-back and password confirmation', 'windcodex-switchuser' ) => false,
		__( 'Locked users and per-person access', 'windcodex-switchuser' ) => false,
	),
);

$switchuser_promo_faq = array(
	__( 'Do I lose my current settings?', 'windcodex-switchuser' ) => __( 'No. PRO uses the same settings as the free plugin.', 'windcodex-switchuser' ),
	__( 'Does the free plugin keep working?', 'windcodex-switchuser' ) => __( 'Yes. Nothing in the free plugin is limited or time-bound.', 'windcodex-switchuser' ),
	__( 'Are passwords ever shared?', 'windcodex-switchuser' ) => __( 'No. Switching never uses or stores the other user\'s password.', 'windcodex-switchuser' ),
	__( 'Do I need WooCommerce?', 'windcodex-switchuser' ) => __( 'No. WooCommerce only adds switching from the order screen.', 'windcodex-switchuser' ),
);

$switchuser_promo_yes = '<span class="dashicons dashicons-yes-alt gg-pro-yes" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__( 'Yes', 'windcodex-switchuser' ) . '</span>';
$switchuser_promo_no  = '<span aria-hidden="true">&ndash;</span><span class="screen-reader-text">' . esc_html__( 'No', 'windcodex-switchuser' ) . '</span>';
?>
<div class="gg-pro">

	<div class="gg-pro-card gg-pro-offer">
		<span class="gg-pro-offer-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/></svg></span>
		<div class="gg-pro-offer-body">
			<span class="gg-pro-eyebrow"><?php esc_html_e( 'New customer offer', 'windcodex-switchuser' ); ?></span>
			<h4><?php esc_html_e( 'Take 20% off your first order', 'windcodex-switchuser' ); ?></h4>
			<p><?php esc_html_e( 'Enter the code at checkout. One use for each customer. Not valid on sale items.', 'windcodex-switchuser' ); ?></p>
		</div>
		<div class="gg-pro-offer-side">
			<div class="gg-pro-offer-code">
				<input type="text" id="gg-offer-code" readonly value="WELCOME20" aria-label="<?php esc_attr_e( 'Coupon code', 'windcodex-switchuser' ); ?>">
				<button type="button" data-gg-offer-copy="#gg-offer-code" data-gg-offer-copied="<?php esc_attr_e( 'Copied', 'windcodex-switchuser' ); ?>"><?php esc_html_e( 'Copy code', 'windcodex-switchuser' ); ?></button>
			</div>
			<a class="gg-pro-btn" href="<?php echo esc_url( $switchuser_promo_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $switchuser_promo_cta ); ?></a>
		</div>
	</div>

	<div class="gg-pro-card gg-pro-hero">
		<div class="gg-pro-hero-text">
			<span class="gg-pro-eyebrow"><?php esc_html_e( 'SwitchUser PRO', 'windcodex-switchuser' ); ?></span>
			<h3><?php esc_html_e( 'Know who switched, and when', 'windcodex-switchuser' ); ?></h3>
			<p class="gg-pro-muted gg-pro-lead"><?php esc_html_e( 'Add an audit log, an on-screen reminder and tighter rules to the switching you already use.', 'windcodex-switchuser' ); ?></p>
			<p class="gg-pro-actions">
				<a class="gg-pro-btn" href="<?php echo esc_url( $switchuser_promo_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $switchuser_promo_cta ); ?></a>
				<a class="gg-pro-btn-light" href="#gg-pro-compare"><?php esc_html_e( 'See what\'s included', 'windcodex-switchuser' ); ?></a>
			</p>
			<ul class="gg-pro-trust">
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.2 7.8-8 9-4.8-1.2-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></svg><?php esc_html_e( '14-day money-back guarantee', 'windcodex-switchuser' ); ?></li>
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/></svg><?php esc_html_e( 'Priority email support', 'windcodex-switchuser' ); ?></li>
			</ul>
		</div>
		<div class="gg-pro-hero-art" aria-hidden="true">
			<span class="gg-pro-stripe gg-pro-stripe-1"></span>
			<span class="gg-pro-stripe gg-pro-stripe-2"></span>
			<div class="gg-pro-window">
				<div class="gg-pro-window-bar"><i></i><i></i><i></i><strong><?php esc_html_e( 'Audit log', 'windcodex-switchuser' ); ?></strong><span><?php esc_html_e( 'Sample', 'windcodex-switchuser' ); ?></span></div>
				<div class="gg-pro-rule"><span class="gg-pro-sq"><span class="dashicons dashicons-admin-users"></span></span><span class="gg-pro-rule-text"><strong><?php esc_html_e( 'Admin switched to Jane', 'windcodex-switchuser' ); ?></strong><span><?php esc_html_e( '10:42, IP address saved', 'windcodex-switchuser' ); ?></span></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Logged', 'windcodex-switchuser' ); ?></span></div>
				<div class="gg-pro-rule"><span class="gg-pro-sq"><span class="dashicons dashicons-admin-users"></span></span><span class="gg-pro-rule-text"><strong><?php esc_html_e( 'Support switched to Sam', 'windcodex-switchuser' ); ?></strong><span><?php esc_html_e( '11:05, IP address saved', 'windcodex-switchuser' ); ?></span></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Logged', 'windcodex-switchuser' ); ?></span></div>
				<div class="gg-pro-rule"><span class="gg-pro-sq"><span class="dashicons dashicons-lock"></span></span><span class="gg-pro-rule-text"><strong><?php esc_html_e( 'Locked user', 'windcodex-switchuser' ); ?></strong><span><?php esc_html_e( 'Switching is not allowed', 'windcodex-switchuser' ); ?></span></span><span class="gg-pro-tag gg-pro-bad"><?php esc_html_e( 'Blocked', 'windcodex-switchuser' ); ?></span></div>
				<div class="gg-pro-strip"><span><?php esc_html_e( 'Viewing as Jane', 'windcodex-switchuser' ); ?></span><span><?php esc_html_e( 'Switch Back', 'windcodex-switchuser' ); ?></span></div>
			</div>
			<span class="gg-pro-float gg-pro-float-top"><span class="dashicons dashicons-list-view"></span><?php esc_html_e( 'Full audit trail', 'windcodex-switchuser' ); ?></span>
			<span class="gg-pro-float gg-pro-float-bottom"><span class="dashicons dashicons-yes"></span><span><strong><?php esc_html_e( 'Weekly summary', 'windcodex-switchuser' ); ?></strong><?php esc_html_e( 'Sent to you by email', 'windcodex-switchuser' ); ?></span></span>
		</div>
	</div>

	<div class="gg-pro-grid gg-pro-grid-3">
		<div class="gg-pro-card gg-pro-point"><span class="gg-pro-ico"><span class="dashicons dashicons-list-view" aria-hidden="true"></span></span><div><strong><?php esc_html_e( 'Keep a record', 'windcodex-switchuser' ); ?></strong><span><?php esc_html_e( 'Who switched, into whom and from where', 'windcodex-switchuser' ); ?></span></div></div>
		<div class="gg-pro-card gg-pro-point"><span class="gg-pro-ico"><span class="dashicons dashicons-visibility" aria-hidden="true"></span></span><div><strong><?php esc_html_e( 'Never lose track', 'windcodex-switchuser' ); ?></strong><span><?php esc_html_e( 'A bar shows that you are switched in', 'windcodex-switchuser' ); ?></span></div></div>
		<div class="gg-pro-card gg-pro-point"><span class="gg-pro-ico"><span class="dashicons dashicons-lock" aria-hidden="true"></span></span><div><strong><?php esc_html_e( 'Limit who and when', 'windcodex-switchuser' ); ?></strong><span><?php esc_html_e( 'IP addresses, hours and locked users', 'windcodex-switchuser' ); ?></span></div></div>
	</div>

	<div class="gg-pro-title">
		<span class="gg-pro-eyebrow"><?php esc_html_e( 'Before and after', 'windcodex-switchuser' ); ?></span>
		<h3><?php esc_html_e( 'Stop guessing who switched', 'windcodex-switchuser' ); ?></h3>
	</div>
	<div class="gg-pro-card gg-pro-cases">
		<table>
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Your situation', 'windcodex-switchuser' ); ?></th>
					<th scope="col"><?php esc_html_e( 'With Free', 'windcodex-switchuser' ); ?></th>
					<th scope="col"><?php esc_html_e( 'With PRO', 'windcodex-switchuser' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $switchuser_promo_cases as $switchuser_promo_case ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $switchuser_promo_case[0] ); ?></th>
						<td data-label="<?php esc_attr_e( 'With Free', 'windcodex-switchuser' ); ?>"><?php echo esc_html( $switchuser_promo_case[1] ); ?></td>
						<td data-label="<?php esc_attr_e( 'With PRO', 'windcodex-switchuser' ); ?>"><?php echo esc_html( $switchuser_promo_case[2] ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>

	<div class="gg-pro-title">
		<span class="gg-pro-eyebrow"><?php esc_html_e( 'What you unlock', 'windcodex-switchuser' ); ?></span>
		<h3><?php esc_html_e( 'Oversight for your whole team', 'windcodex-switchuser' ); ?></h3>
	</div>
	<div class="gg-pro-grid">
		<div class="gg-pro-card gg-pro-box">
			<div class="gg-pro-head"><span class="gg-pro-sq"><span class="dashicons dashicons-list-view" aria-hidden="true"></span></span><?php esc_html_e( 'Audit log', 'windcodex-switchuser' ); ?></div>
			<p class="gg-pro-muted"><?php esc_html_e( 'See who, into whom, IP, page and time. Export to CSV or JSON and clear old entries.', 'windcodex-switchuser' ); ?></p>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Switch to customer', 'windcodex-switchuser' ); ?></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Logged', 'windcodex-switchuser' ); ?></span></div>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Switch back', 'windcodex-switchuser' ); ?></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Logged', 'windcodex-switchuser' ); ?></span></div>
		</div>
		<div class="gg-pro-card gg-pro-box">
			<div class="gg-pro-head"><span class="gg-pro-sq"><span class="dashicons dashicons-visibility" aria-hidden="true"></span></span><?php esc_html_e( 'Front-end bar', 'windcodex-switchuser' ); ?></div>
			<p class="gg-pro-muted"><?php esc_html_e( 'Show who you are viewing as, with your own colour, label and button position.', 'windcodex-switchuser' ); ?></p>
			<span class="gg-pro-tag"><?php esc_html_e( 'Viewing as Jane', 'windcodex-switchuser' ); ?></span> <span class="gg-pro-tag"><?php esc_html_e( 'Switch Back', 'windcodex-switchuser' ); ?></span>
		</div>
		<div class="gg-pro-card gg-pro-box">
			<div class="gg-pro-head"><span class="gg-pro-sq"><span class="dashicons dashicons-lock" aria-hidden="true"></span></span><?php esc_html_e( 'Stricter access', 'windcodex-switchuser' ); ?></div>
			<p class="gg-pro-muted"><?php esc_html_e( 'Ask for a password before privileged switches, lock chosen users and grant access per person.', 'windcodex-switchuser' ); ?></p>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Switch into an editor', 'windcodex-switchuser' ); ?></span><span class="gg-pro-tag"><?php esc_html_e( 'Password needed', 'windcodex-switchuser' ); ?></span></div>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Locked user', 'windcodex-switchuser' ); ?></span><span class="gg-pro-tag gg-pro-bad"><?php esc_html_e( 'Blocked', 'windcodex-switchuser' ); ?></span></div>
		</div>
		<div class="gg-pro-card gg-pro-box">
			<div class="gg-pro-head"><span class="gg-pro-sq"><span class="dashicons dashicons-email" aria-hidden="true"></span></span><?php esc_html_e( 'Email notices', 'windcodex-switchuser' ); ?></div>
			<p class="gg-pro-muted"><?php esc_html_e( 'Get an email when switching happens, or a weekly summary.', 'windcodex-switchuser' ); ?></p>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Switch started', 'windcodex-switchuser' ); ?></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Email sent', 'windcodex-switchuser' ); ?></span></div>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Every week', 'windcodex-switchuser' ); ?></span><span class="gg-pro-tag"><?php esc_html_e( 'Summary', 'windcodex-switchuser' ); ?></span></div>
		</div>
	</div>

	<div class="gg-pro-title" id="gg-pro-compare">
		<span class="gg-pro-eyebrow"><?php esc_html_e( 'Compare', 'windcodex-switchuser' ); ?></span>
		<h3><?php esc_html_e( 'Free vs PRO, side by side', 'windcodex-switchuser' ); ?></h3>
	</div>
	<div class="gg-pro-card gg-pro-compare">
		<table>
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Feature', 'windcodex-switchuser' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Free', 'windcodex-switchuser' ); ?><span class="gg-pro-plan"><?php esc_html_e( 'Your plan', 'windcodex-switchuser' ); ?></span></th>
					<th scope="col"><?php esc_html_e( 'PRO', 'windcodex-switchuser' ); ?><span class="gg-pro-plan"><?php esc_html_e( 'Recommended', 'windcodex-switchuser' ); ?></span></th>
				</tr>
			</thead>
			<?php foreach ( $switchuser_promo_compare as $switchuser_promo_group => $switchuser_promo_features ) : ?>
				<tbody>
					<tr class="gg-pro-group">
						<th scope="rowgroup" colspan="2"><?php echo esc_html( $switchuser_promo_group ); ?></th>
						<td></td>
					</tr>
					<?php foreach ( $switchuser_promo_features as $switchuser_promo_feature => $switchuser_promo_in_free ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $switchuser_promo_feature ); ?></th>
							<td><?php echo $switchuser_promo_in_free ? $switchuser_promo_yes : $switchuser_promo_no; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from escaped parts. ?></td>
							<td><?php echo $switchuser_promo_yes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from escaped parts. ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			<?php endforeach; ?>
		</table>
	</div>

	<div class="gg-pro-title">
		<h3><?php esc_html_e( 'Questions before you buy', 'windcodex-switchuser' ); ?></h3>
	</div>
	<div class="gg-pro-card gg-pro-faq">
		<?php $switchuser_promo_first = true; ?>
		<?php foreach ( $switchuser_promo_faq as $switchuser_promo_question => $switchuser_promo_answer ) : ?>
			<details<?php echo $switchuser_promo_first ? ' open' : ''; ?>>
				<summary><?php echo esc_html( $switchuser_promo_question ); ?></summary>
				<p class="gg-pro-muted"><?php echo esc_html( $switchuser_promo_answer ); ?></p>
			</details>
			<?php $switchuser_promo_first = false; ?>
		<?php endforeach; ?>
	</div>

	<div class="gg-pro-final">
		<span class="gg-pro-stripe gg-pro-stripe-1" aria-hidden="true"></span>
		<span class="gg-pro-stripe gg-pro-stripe-2" aria-hidden="true"></span>
		<div class="gg-pro-final-body">
			<h3><?php esc_html_e( 'Help customers, and keep a record.', 'windcodex-switchuser' ); ?></h3>
			<p><?php esc_html_e( 'Your current settings move to PRO.', 'windcodex-switchuser' ); ?></p>
			<ul class="gg-pro-trust">
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.2 7.8-8 9-4.8-1.2-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></svg><?php esc_html_e( '14-day money-back guarantee', 'windcodex-switchuser' ); ?></li>
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/></svg><?php esc_html_e( 'Priority email support', 'windcodex-switchuser' ); ?></li>
			</ul>
			<a class="gg-pro-btn-white" href="<?php echo esc_url( $switchuser_promo_url ); ?>" target="_blank" rel="noopener"><svg class="gg-pro-hand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 14a8 8 0 0 1-8 8"/><path d="M18 11v-1a2 2 0 0 0-4 0"/><path d="M14 10V9a2 2 0 0 0-4 0v1"/><path d="M10 9.5V4a2 2 0 0 0-4 0v10"/><path d="M18 11a2 2 0 0 1 4 0v3a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.9-6-2.3l-3.6-3.6a2 2 0 0 1 2.8-2.8L7 15"/></svg><?php esc_html_e( 'Get started with PRO', 'windcodex-switchuser' ); ?></a>
		</div>
	</div>
</div>

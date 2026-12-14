<?php
/**
 * SwitchUser free settings page.
 *
 * @package SwitchUser_Free
 */

defined( 'ABSPATH' ) || exit;

// Prepare role data for the Allowed Switcher Roles row.
$switchuser_all_roles      = wp_roles()->roles;
$switchuser_switcher_csv   = (string) ( $settings['allowed_switcher_roles'] ?? '' );
$switchuser_switcher_roles = '' !== trim( $switchuser_switcher_csv )
	? array_filter( array_map( 'trim', explode( ',', $switchuser_switcher_csv ) ) )
	: array();
?>
<div class="sg-header-card">
	<div class="sg-header-card-inner">
		<div class="sg-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=switchuser-settings' ) ); ?>"><?php esc_html_e( 'SwitchUser', 'windcodex-switchuser' ); ?></a>
			<span class="sg-breadcrumb-sep">/</span>
			<span id="sg-breadcrumb-current"><?php esc_html_e( 'General', 'windcodex-switchuser' ); ?></span>
		</div>
		<div class="sg-help-wrap">
			<button type="button" class="sg-help-btn" id="sg-help-btn" aria-expanded="false" aria-haspopup="true" aria-controls="sg-help-dropdown">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6v13"/><path d="M12 6v13"/><path d="M21 6v13"/></svg>
				<?php esc_html_e( 'Help', 'windcodex-switchuser' ); ?>
			</button>
			<div class="sg-help-dropdown" id="sg-help-dropdown" hidden>
				<div class="sg-help-head">
					<strong><?php esc_html_e( 'Need a hand?', 'windcodex-switchuser' ); ?></strong>
					<span><?php esc_html_e( 'SwitchUser help and links', 'windcodex-switchuser' ); ?></span>
				</div>
				<a href="https://docs.windcodex.com/docs/switchuser" target="_blank" rel="noopener" class="sg-help-item">
					<svg class="sg-help-item-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6v13"/><path d="M12 6v13"/><path d="M21 6v13"/></svg>
					<?php esc_html_e( 'Documentation', 'windcodex-switchuser' ); ?>
					<svg class="sg-help-ext" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6"/><path d="M11 13l9-9"/><path d="M15 4h5v5"/></svg>
				</a>
				<a href="https://wordpress.org/support/plugin/windcodex-switchuser/" target="_blank" rel="noopener" class="sg-help-item">
					<svg class="sg-help-item-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="9"/><path d="M15 15l3.35 3.35"/><path d="M9 15l-3.35 3.35"/><path d="M5.65 5.65l3.35 3.35"/><path d="M18.35 5.65l-3.35 3.35"/></svg>
					<?php esc_html_e( 'Support Forum', 'windcodex-switchuser' ); ?>
					<svg class="sg-help-ext" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6"/><path d="M11 13l9-9"/><path d="M15 4h5v5"/></svg>
				</a>
				<a href="https://wordpress.org/support/plugin/windcodex-switchuser/reviews/#new-post" target="_blank" rel="noopener" class="sg-help-item">
					<svg class="sg-help-item-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 17.75l-6.17 3.25l1.18-6.87l-5-4.87l6.9-1l3.09-6.26l3.09 6.26l6.9 1l-5 4.87l1.18 6.87z"/></svg>
					<?php esc_html_e( 'Submit a Review', 'windcodex-switchuser' ); ?>
					<svg class="sg-help-ext" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6"/><path d="M11 13l9-9"/><path d="M15 4h5v5"/></svg>
				</a>
				<div class="sg-help-foot">
					<a href="#gg-pro" data-goto-tab="pro" class="sg-help-item">
						<?php esc_html_e( 'See PRO features', 'windcodex-switchuser' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="wrap sg-wrap">
<?php do_action( 'switchuser_before_settings' ); ?>
	<div class="sg-tabs-nav" role="tablist">
		<button class="sg-tab-btn sg-tab-active" data-tab="general" data-breadcrumb="<?php esc_attr_e( 'General', 'windcodex-switchuser' ); ?>"><span class="dashicons dashicons-admin-appearance"></span><?php esc_html_e( 'General', 'windcodex-switchuser' ); ?></button>
		<button class="sg-tab-btn" data-tab="pro" data-breadcrumb="<?php esc_attr_e( 'PRO Features', 'windcodex-switchuser' ); ?>"><span class="dashicons dashicons-awards"></span><?php esc_html_e( 'PRO Features', 'windcodex-switchuser' ); ?></button>
	</div>

	<form id="sg-settings-form" method="post">

		<!-- ══════════════════════════════════════════════════════════
		     TAB: GENERAL
		     ══════════════════════════════════════════════════════════ -->
		<div class="sg-tab-panel sg-tab-panel-active" data-panel="general">

			<?php
			if ( 'yes' !== ( $settings['enable_user_switching'] ?? 'yes' ) ) {
				$switchuser_bar_lead = __( 'User switching is switched off.', 'windcodex-switchuser' );
				$switchuser_bar_text = esc_html__( 'Turn on Enable User Switching to let trusted users switch into customer accounts.', 'windcodex-switchuser' );
			} else {
				$switchuser_bar_lead  = __( 'User switching is on.', 'windcodex-switchuser' );
				$switchuser_bar_roles = array_filter( array_map( 'trim', explode( ',', (string) ( $settings['allowed_switcher_roles'] ?? '' ) ) ) );
				if ( $switchuser_bar_roles ) {
					$switchuser_bar_names = wp_roles()->get_names();
					foreach ( $switchuser_bar_roles as $switchuser_bar_i => $switchuser_bar_role ) {
						$switchuser_bar_roles[ $switchuser_bar_i ] = translate_user_role( $switchuser_bar_names[ $switchuser_bar_role ] ?? $switchuser_bar_role );
					}
					/* translators: %s: list of role names */
					$switchuser_bar_text = sprintf( esc_html__( 'Roles that can switch: %s.', 'windcodex-switchuser' ), '<b>' . esc_html( implode( ', ', $switchuser_bar_roles ) ) . '</b>' );
				} else {
					$switchuser_bar_text = esc_html__( 'Anyone who can edit users can switch.', 'windcodex-switchuser' );
				}
				$switchuser_bar_hours = (int) ( $settings['session_ttl_hours'] ?? 48 );
				/* translators: %s: session length in hours */
				$switchuser_bar_text .= ' ' . sprintf( esc_html( _n( 'Sessions last %s hour.', 'Sessions last %s hours.', $switchuser_bar_hours, 'windcodex-switchuser' ) ), '<b>' . esc_html( (string) $switchuser_bar_hours ) . '</b>' );
				$switchuser_bar_text .= ' ' . ( 'yes' === ( $settings['block_admin_targets'] ?? 'no' )
					? esc_html__( 'Switching into administrators is blocked.', 'windcodex-switchuser' )
					: esc_html__( 'Switching into administrators is allowed.', 'windcodex-switchuser' ) );
			}
			?>
			<div class="sg-info-bar">
				<span class="dashicons dashicons-info-outline"></span>
				<div>
					<strong><?php echo esc_html( $switchuser_bar_lead ); ?></strong>
					<?php echo wp_kses( $switchuser_bar_text, array( 'b' => array() ) ); ?>
				</div>
			</div>


			<!-- ── Access Control ──────────────────────────────────── -->
			<div class="sg-card">
				<div class="sg-card-header">
					<div>
						<div class="sg-card-header-title"><?php esc_html_e( 'Access Control', 'windcodex-switchuser' ); ?></div>
						<div class="sg-card-header-sub"><?php esc_html_e( 'Control who can start switch sessions and which accounts can be switched into.', 'windcodex-switchuser' ); ?></div>
					</div>
				</div>

				<div class="sg-form-row">
					<div class="sg-row-label">
						<div class="sg-row-title"><?php esc_html_e( 'Enable User Switching', 'windcodex-switchuser' ); ?></div>
						<div class="sg-row-hint"><?php esc_html_e( 'Master switch. When disabled nobody can start an impersonation session, regardless of other settings.', 'windcodex-switchuser' ); ?></div>
					</div>
					<div class="sg-row-body">
						<label class="sg-toggle-wrap">
							<input type="checkbox" name="switchuser_settings[enable_user_switching]" value="yes" class="sg-toggle-checkbox" <?php checked( $settings['enable_user_switching'] ?? 'no', 'yes' ); ?>>
							<span class="sg-toggle-track sg-toggle-sm"><span class="sg-toggle-thumb"></span></span>
						</label>
					</div>
				</div>

				<div class="sg-form-row">
					<div class="sg-row-label">
						<div class="sg-row-title"><?php esc_html_e( 'Block Switching Into Administrators', 'windcodex-switchuser' ); ?></div>
						<div class="sg-row-hint"><?php esc_html_e( 'Hard block: no switch session can impersonate an administrator account. Equal-or-higher privilege targets are also denied automatically.', 'windcodex-switchuser' ); ?></div>
					</div>
					<div class="sg-row-body">
						<label class="sg-toggle-wrap">
							<input type="checkbox" name="switchuser_settings[block_admin_targets]" value="yes" class="sg-toggle-checkbox" <?php checked( $settings['block_admin_targets'] ?? 'no', 'yes' ); ?>>
							<span class="sg-toggle-track sg-toggle-sm"><span class="sg-toggle-thumb"></span></span>
						</label>
					</div>
				</div>

				<div class="sg-form-row">
					<div class="sg-row-label">
						<div class="sg-row-title"><?php esc_html_e( 'Allowed Switcher Roles', 'windcodex-switchuser' ); ?></div>
						<div class="sg-row-hint"><?php esc_html_e( 'Only users with at least one checked role can initiate a switch session. Leave all unchecked to allow any user with the edit_users capability (WordPress default).', 'windcodex-switchuser' ); ?></div>
					</div>
					<div class="sg-row-body">
						<input type="hidden"
							   name="switchuser_settings[allowed_switcher_roles]"
							   id="sg-switcher-roles-value"
							   value="<?php echo esc_attr( $switchuser_switcher_csv ); ?>">
						<div class="sg-role-grants-grid" id="sg-switcher-roles-grid">
							<?php foreach ( $switchuser_all_roles as $switchuser_role_slug => $switchuser_role_data ) : ?>
								<label class="sg-role-grant-option">
									<input type="checkbox"
										   class="sg-role-grant-cb"
										   value="<?php echo esc_attr( $switchuser_role_slug ); ?>"
										<?php checked( in_array( $switchuser_role_slug, $switchuser_switcher_roles, true ) ); ?>>
									<?php echo esc_html( translate_user_role( $switchuser_role_data['name'] ) ); ?>
								</label>
							<?php endforeach; ?>
						</div>
					</div>
				</div>

				<div class="sg-form-row sg-form-row-last">
					<div class="sg-row-label">
						<div class="sg-row-title"><?php esc_html_e( 'Session Duration', 'windcodex-switchuser' ); ?></div>
						<div class="sg-row-hint"><?php esc_html_e( 'How many hours the signed switch cookie stays valid (1–168, up to 7 days). Default: 48.', 'windcodex-switchuser' ); ?></div>
					</div>
					<div class="sg-row-body">
						<div class="sg-session-ttl-wrap">
							<input type="number"
								   name="switchuser_settings[session_ttl_hours]"
								   id="sg-session-ttl"
								   value="<?php echo esc_attr( (int) ( $settings['session_ttl_hours'] ?? 48 ) ); ?>"
								   min="1" max="168" step="1"
								   class="sg-input sg-ttl-input">
							<span class="sg-ttl-unit"><?php esc_html_e( 'hours', 'windcodex-switchuser' ); ?></span>
						</div>
					</div>
				</div>
			</div>

			<!-- ── Integration Points ──────────────────────────────── -->
			<div class="sg-card">
				<div class="sg-card-header">
					<div>
						<div class="sg-card-header-title"><?php esc_html_e( 'Integration Points', 'windcodex-switchuser' ); ?></div>
						<div class="sg-card-header-sub"><?php esc_html_e( 'Choose where switch actions appear across WordPress and WooCommerce.', 'windcodex-switchuser' ); ?></div>
					</div>
				</div>

				<div class="sg-form-row">
					<div class="sg-row-label">
						<div class="sg-row-title"><?php esc_html_e( 'Profile Screen Switch', 'windcodex-switchuser' ); ?></div>
						<div class="sg-row-hint"><?php esc_html_e( 'Shows a "Switch to this user" button on the user profile edit screen.', 'windcodex-switchuser' ); ?></div>
					</div>
					<div class="sg-row-body">
						<label class="sg-toggle-wrap">
							<input type="checkbox" name="switchuser_settings[profile_screen_enabled]" value="yes" class="sg-toggle-checkbox" <?php checked( $settings['profile_screen_enabled'] ?? 'yes', 'yes' ); ?>>
							<span class="sg-toggle-track sg-toggle-sm"><span class="sg-toggle-thumb"></span></span>
						</label>
					</div>
				</div>

				<div class="sg-form-row sg-form-row-last">
					<div class="sg-row-label">
						<div class="sg-row-title"><?php esc_html_e( 'WooCommerce Order Screen Switch', 'windcodex-switchuser' ); ?></div>
						<div class="sg-row-hint"><?php esc_html_e( 'Shows a "Switch to customer" meta box on WooCommerce order edit screens for quick impersonation.', 'windcodex-switchuser' ); ?></div>
					</div>
					<div class="sg-row-body">
						<label class="sg-toggle-wrap">
							<input type="checkbox" name="switchuser_settings[order_screen_enabled]" value="yes" class="sg-toggle-checkbox" <?php checked( $settings['order_screen_enabled'] ?? 'yes', 'yes' ); ?>>
							<span class="sg-toggle-track sg-toggle-sm"><span class="sg-toggle-thumb"></span></span>
						</label>
					</div>
				</div>
			</div>

		</div><!-- /.sg-tab-panel[general] -->

		<div class="sg-footer-bar" id="sg-footer-bar" data-tab-visible="general">
			<div class="sg-footer-left">
				<button type="button" id="sg-save-btn"  class="sg-btn-primary"><span class="sg-btn-label"><?php esc_html_e( 'Save Settings',     'windcodex-switchuser' ); ?></span></button>
				<button type="button" id="sg-reset-btn" class="sg-btn-reset">  <span class="sg-btn-label"><?php esc_html_e( 'Reset to Defaults',  'windcodex-switchuser' ); ?></span></button>
			</div>
			<div class="sg-toast" id="sg-toast" role="status" aria-live="polite" data-close="<?php esc_attr_e( 'Close', 'windcodex-switchuser' ); ?>"></div>
		</div>
	</form>

	<div class="sg-tab-panel" data-panel="pro">
		<?php require __DIR__ . '/tab-pro.php'; ?>
	</div>
</div>

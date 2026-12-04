<?php

declare(strict_types=1);

namespace Proof\Admin;

defined('ABSPATH') || exit;

use Proof\Contract\HasHooks;
use Proof\Service\OrderFeed;
use Proof\Settings\SettingsRepository;

/**
 * WooCommerce submenu settings page for Proof.
 *
 * Stores everything in the single `proof_settings` option (array). All input is
 * sanitised through {@see SettingsRepository::sanitize()}; all output is escaped
 * at the point of echo. The form is nonce-protected and the page requires the
 * `manage_woocommerce` capability.
 */
final class Settings implements HasHooks
{
    private const PAGE  = 'proof-settings';
    private const GROUP = 'proof_settings_group';

    private SettingsRepository $settings;

    private ?ProUpsell $proUpsell = null;

    public function __construct(SettingsRepository $settings)
    {
        $this->settings = $settings;
    }

    private function proUpsell(): ProUpsell
    {
        return $this->proUpsell ??= new ProUpsell();
    }

    public function registerHooks(): void
    {
        add_action('admin_menu', [$this, 'addMenuPage']);
        add_filter('plugin_action_links_' . plugin_basename(\Proof\PLUGIN_FILE), [$this, 'actionLinks']);
        add_action('admin_init', [$this, 'registerSettings']);
        add_action('admin_init', [$this, 'addPrivacyPolicyContent']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
        $this->proUpsell()->registerHooks();
    }

    /**
     * @param array<int|string, string> $links
     * @return array<int|string, string>
     */
    public function actionLinks(array $links): array
    {
        array_unshift($links, sprintf('<a href="%s">%s</a>', esc_url(admin_url('admin.php?page=' . self::PAGE)), esc_html__('Atesto', 'atesto')));

        return $links;
    }

    public function addMenuPage(): void
    {
        add_submenu_page(
            'woocommerce',
            __('Atesto: Sales Notifications', 'atesto'),
            __('Atesto', 'atesto'),
            'manage_woocommerce',
            self::PAGE,
            [$this, 'renderPage'],
        );
    }

    public function registerSettings(): void
    {
        register_setting(
            self::GROUP,
            SettingsRepository::OPTION,
            [
                'type'              => 'array',
                'sanitize_callback' => [$this, 'sanitizeAndFlush'],
                'default'           => $this->settings->defaults(),
            ],
        );
        // The submenu is gated on manage_woocommerce, but options.php checks
        // manage_options unless told otherwise. Without this a shop manager can
        // open the screen, fill it in, press Save and be told they are not
        // allowed to manage options for this site.
        add_filter(
            'option_page_capability_' . self::GROUP,
            static fn (): string => 'manage_woocommerce',
        );

    }

    /**
     * Sanitise on save and drop the cached feed so changes apply immediately.
     *
     * @param mixed $raw
     * @return array<string, mixed>
     */
    public function sanitizeAndFlush(mixed $raw): array
    {
        $clean = $this->settings->sanitize($raw);
        OrderFeed::flushCache();

        return $clean;
    }

    public function enqueueAssets(string $hookSuffix): void
    {
        if ($hookSuffix !== 'woocommerce_page_' . self::PAGE) {
            return;
        }

        wp_enqueue_style(
            'proof-admin',
            \Proof\Plugin::instance()->url('assets/css/admin.css'),
            [],
            \Proof\VERSION,
        );
    }

    public function renderPage(): void
    {
        if (! current_user_can('manage_woocommerce')) {
            return;
        }

        $s = $this->settings->all();

        echo '<div class="wrap proof-settings">';
        echo '<h1>' . esc_html__('Atesto: Sales Notifications', 'atesto') . '</h1>';

        $this->proUpsell()->banner();

        echo '<p class="proof-intro">' . esc_html__('Show small popups of recent real purchases to build trust and urgency. Only a first name and city are ever shown, never full names, emails or addresses.', 'atesto') . '</p>';

        echo '<div class="proof-cols">';
        echo '<form action="' . esc_url(admin_url('options.php')) . '" method="post" class="proof-form">';
        settings_fields(self::GROUP);

        $this->sectionGeneral($s);
        $this->sectionFields($s);
        $this->sectionTiming($s);

        submit_button(__('Save changes', 'atesto'));
        echo '</form>';

        $this->proUpsell()->aside();
        echo '</div>';

        $this->renderCompanionCard();

        $this->proUpsell()->cards();
        echo '</div>';
    }

    /**
     * Cross-recommendation card for sister plugins (Badgevo Trust Badges).
     * Strictly scoped to the Atesto settings screen per WordPress.org Guideline 11.
     */
    private function renderCompanionCard(): void
    {
        $isBadgevoActive = defined('\\Trust\\VERSION') || (function_exists('is_plugin_active') && (is_plugin_active('trust/badgevo.php') || is_plugin_active('badgevo/badgevo.php')));

        ?>
        <div class="proof-card proof-companion-card" style="max-width: 800px; margin-top: 24px; padding: 18px 22px; background: #fff; border: 1px solid #c3c4c7; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
            <h2 style="margin-top: 0; font-size: 15px;"><?php esc_html_e('Complementary integration: Badgevo - Trust Badges for WooCommerce', 'atesto'); ?></h2>
            <p style="color: #50575e; line-height: 1.5;">
                <?php esc_html_e('Pair recent sales popups with secure-checkout trust badges and payment icons on product pages and cart to reinforce customer confidence.', 'atesto'); ?>
            </p>
            <?php if ($isBadgevoActive) : ?>
                <p style="color: #007017; font-weight: 600; margin-bottom: 0;">
                    <span class="dashicons dashicons-yes-alt" style="vertical-align: text-bottom;"></span>
                    <?php esc_html_e('Badgevo is active.', 'atesto'); ?>
                </p>
            <?php else : ?>
                <p style="margin-bottom: 0;">
                    <a href="<?php echo esc_url(admin_url('plugin-install.php?s=' . rawurlencode('Badgevo - Trust Badges for WooCommerce') . '&tab=search&type=term')); ?>" class="button button-secondary">
                        <?php esc_html_e('Explore Badgevo Trust Badges', 'atesto'); ?> &rarr;
                    </a>
                </p>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * @param array<string, mixed> $s
     */
    private function sectionGeneral(array $s): void
    {
        echo '<div class="proof-card">';
        echo '<h2>' . esc_html__('General', 'atesto') . '</h2>';
        echo '<table class="form-table" role="presentation"><tbody>';

        $this->checkboxRow(
            'enabled',
            __('Enable Atesto', 'atesto'),
            __('Master switch. When off, no popups are loaded or rendered anywhere on the storefront.', 'atesto'),
            (bool) $s['enabled'],
        );

        $this->checkboxRow(
            'shop_only',
            __('Store pages only', 'atesto'),
            __('Only show sales notifications on the front page, shop catalogue, product pages, cart and checkout. Keeps standard pages and blog posts clean and free of assets.', 'atesto'),
            (bool) $s['shop_only'],
        );

        $this->selectRow(
            'position',
            __('Screen corner', 'atesto'),
            [
                'bottom-left'  => __('Bottom left', 'atesto'),
                'bottom-right' => __('Bottom right', 'atesto'),
                'top-left'     => __('Top left', 'atesto'),
                'top-right'    => __('Top right', 'atesto'),
            ],
            (string) $s['position'],
            __('Which corner of the screen the popup slides in from.', 'atesto'),
        );

        echo '</tbody></table>';
        echo '</div>';
    }

    /**
     * @param array<string, mixed> $s
     */
    private function sectionFields(array $s): void
    {
        echo '<div class="proof-card">';
        echo '<h2>' . esc_html__('What each popup shows', 'atesto') . '</h2>';
        echo '<p class="description">' . esc_html__('Each popup shows the buyer\'s first name, billing city, the product name and how long ago the purchase happened. Surnames, emails and full addresses are never shown.', 'atesto') . '</p>';

        $this->previewExample();

        echo '<table class="form-table" role="presentation"><tbody>';

        $this->textRow(
            'anonymous_name_text',
            __('Fallback name', 'atesto'),
            (string) $s['anonymous_name_text'],
            sprintf(
                /* translators: %s is the translated default word shown when an order has no first name. */
                __('Shown in place of a first name when the order has none. Leave blank to use the default, “%s”.', 'atesto'),
                __('Someone', 'atesto'),
            ),
        );

        echo '</tbody></table>';
        echo '</div>';
    }

    /**
     * @param array<string, mixed> $s
     */
    private function sectionTiming(array $s): void
    {
        echo '<div class="proof-card">';
        echo '<h2>' . esc_html__('Timing', 'atesto') . '</h2>';
        echo '<table class="form-table" role="presentation"><tbody>';

        $this->numberRow('initial_delay', __('Initial delay (seconds)', 'atesto'), (int) $s['initial_delay'], 0, 120, __('How long to wait after the page loads before the first popup appears. Default 5 seconds.', 'atesto'));
        $this->numberRow('display_time', __('Display time (seconds)', 'atesto'), (int) $s['display_time'], 2, 60, __('How long each popup stays on screen before sliding away. Default 6 seconds.', 'atesto'));
        $this->numberRow('interval', __('Interval between popups (seconds)', 'atesto'), (int) $s['interval'], 3, 600, __('Gap between one popup disappearing and the next appearing. Lower values show more popups; higher values feel calmer. Default 12 seconds.', 'atesto'));

        echo '</tbody></table>';
        echo '</div>';
    }

    /**
     * A small, static facsimile of a live popup so admins see the exact shape
     * and wording before saving, show, don't just describe.
     */
    private function previewExample(): void
    {
        echo '<figure class="proof-preview">';
        echo '<figcaption class="proof-preview__label">' . esc_html__('Example', 'atesto') . '</figcaption>';
        echo '<div class="proof-preview__slip" aria-hidden="true">';
        echo '<span class="proof-preview__seal">';
        // Inline check mark; decorative, hidden from assistive tech via parent aria-hidden.
        echo '<svg viewBox="0 0 20 20" width="13" height="13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 10.5l4 4 8-9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        echo '</span>';
        echo '<span class="proof-preview__body">';
        echo '<span class="proof-preview__text"><strong>' . esc_html__('Alex from Berlin', 'atesto') . '</strong> ' . esc_html__('bought Merino Hoodie', 'atesto') . '</span>';
        echo '<span class="proof-preview__time">' . esc_html__('2 hours ago', 'atesto') . '</span>';
        echo '</span>';
        echo '</div>';
        echo '</figure>';
    }

    private function fieldName(string $key): string
    {
        return SettingsRepository::OPTION . '[' . $key . ']';
    }

    private function checkboxRow(string $key, string $label, string $help, bool $checked): void
    {
        $id = 'proof_' . $key;
        echo '<tr><th scope="row">' . esc_html($label) . '</th><td>';
        echo '<label class="proof-toggle" for="' . esc_attr($id) . '">';
        echo '<input type="checkbox" id="' . esc_attr($id) . '" name="' . esc_attr($this->fieldName($key)) . '" value="1" ' . checked($checked, true, false) . ' aria-describedby="' . esc_attr($id . '_help') . '" />';
        echo '<span>' . esc_html__('Enabled', 'atesto') . '</span>';
        echo '</label>';
        echo '<p class="description" id="' . esc_attr($id . '_help') . '">' . esc_html($help) . '</p>';
        echo '</td></tr>';
    }

    private function textRow(string $key, string $label, string $value, string $help): void
    {
        $id = 'proof_' . $key;
        echo '<tr><th scope="row"><label for="' . esc_attr($id) . '">' . esc_html($label) . '</label></th><td>';
        echo '<input type="text" class="regular-text" id="' . esc_attr($id) . '" name="' . esc_attr($this->fieldName($key)) . '" value="' . esc_attr($value) . '" aria-describedby="' . esc_attr($id . '_help') . '" />';
        echo '<p class="description" id="' . esc_attr($id . '_help') . '">' . esc_html($help) . '</p>';
        echo '</td></tr>';
    }

    private function numberRow(string $key, string $label, int $value, int $min, int $max, string $help): void
    {
        $id = 'proof_' . $key;
        echo '<tr><th scope="row"><label for="' . esc_attr($id) . '">' . esc_html($label) . '</label></th><td>';
        echo '<input type="number" class="small-text" id="' . esc_attr($id) . '" name="' . esc_attr($this->fieldName($key)) . '" value="' . esc_attr((string) $value) . '" min="' . esc_attr((string) $min) . '" max="' . esc_attr((string) $max) . '" step="1" aria-describedby="' . esc_attr($id . '_help') . '" />';
        echo '<p class="description" id="' . esc_attr($id . '_help') . '">' . esc_html($help) . '</p>';
        echo '</td></tr>';
    }

    /**
     * @param array<string, string> $options
     */
    private function selectRow(string $key, string $label, array $options, string $current, string $help): void
    {
        $id = 'proof_' . $key;
        echo '<tr><th scope="row"><label for="' . esc_attr($id) . '">' . esc_html($label) . '</label></th><td>';
        echo '<select id="' . esc_attr($id) . '" name="' . esc_attr($this->fieldName($key)) . '" aria-describedby="' . esc_attr($id . '_help') . '">';
        foreach ($options as $value => $text) {
            echo '<option value="' . esc_attr($value) . '" ' . selected($current, $value, false) . '>' . esc_html($text) . '</option>';
        }
        echo '</select>';
        echo '<p class="description" id="' . esc_attr($id . '_help') . '">' . esc_html($help) . '</p>';
        echo '</td></tr>';
    }

    /**
     * Adds a pointer to the plugin's privacy notice to the Privacy Policy guide.
     */
    public function addPrivacyPolicyContent(): void
    {
        if (! function_exists('wp_add_privacy_policy_content')) {
            return;
        }

        wp_add_privacy_policy_content(
            'Atesto - Social Proof for WooCommerce',
            wp_kses_post(wpautop(sprintf(
                /* translators: %s: link to the privacy notice */
                __('What this plugin stores and sends is described at %s.', 'atesto'),
                '<a href="https://plogins.com/atesto/privacy/">plogins.com/atesto/privacy/</a>',
            ))),
        );
    }
}

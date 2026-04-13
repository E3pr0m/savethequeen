<?php
/**
 *
 * The framework's functions and definitions
 */

define( 'WOODMART_THEME_DIR', get_template_directory_uri() );
define( 'WOODMART_THEMEROOT', get_template_directory() );
define( 'WOODMART_IMAGES', WOODMART_THEME_DIR . '/images' );
define( 'WOODMART_SCRIPTS', WOODMART_THEME_DIR . '/js' );
define( 'WOODMART_STYLES', WOODMART_THEME_DIR . '/css' );
define( 'WOODMART_FRAMEWORK', '/inc' );
define( 'WOODMART_DUMMY', WOODMART_THEME_DIR . '/inc/dummy-content' );
define( 'WOODMART_CLASSES', WOODMART_THEMEROOT . '/inc/classes' );
define( 'WOODMART_CONFIGS', WOODMART_THEMEROOT . '/inc/configs' );
define( 'WOODMART_HEADER_BUILDER', WOODMART_THEME_DIR . '/inc/modules/header-builder' );
define( 'WOODMART_ASSETS', WOODMART_THEME_DIR . '/inc/admin/assets' );
define( 'WOODMART_ASSETS_IMAGES', WOODMART_ASSETS . '/images' );
define( 'WOODMART_API_URL', 'https://xtemos.com/wp-json/xts/v1/' );
define( 'WOODMART_DEMO_URL', 'https://woodmart.xtemos.com/' );
define( 'WOODMART_PLUGINS_URL', WOODMART_DEMO_URL . 'plugins/' );
define( 'WOODMART_DUMMY_URL', WOODMART_DEMO_URL . 'dummy-content-new/' );
define( 'WOODMART_TOOLTIP_URL', WOODMART_DEMO_URL . 'theme-settings-tooltips/' );
define( 'WOODMART_SLUG', 'woodmart' );
define( 'WOODMART_CORE_VERSION', '1.1.6' );
define( 'WOODMART_WPB_CSS_VERSION', '1.0.2' );

if ( ! function_exists( 'woodmart_load_classes' ) ) {
	/**
	 * Load theme PHP classes.
	 *
	 * @return void
	 */
	function woodmart_load_classes() {
		$classes = array(
			'class-singleton.php',
			'class-api.php',
			'class-config.php',
			'class-layout.php',
			'class-autoupdates.php',
			'class-activation.php',
			'class-notices.php',
			'class-theme.php',
			'class-registry.php',
		);

		foreach ( $classes as $class ) {
			require WOODMART_CLASSES . DIRECTORY_SEPARATOR . $class;
		}
	}
}

woodmart_load_classes();

new XTS\Theme();

define( 'WOODMART_VERSION', woodmart_get_theme_info( 'Version' ) );

add_filter( 'wpo_wcpdf_invoice_title', 'wpo_wcpdf_change_invoice_title', 10, 2 );
function wpo_wcpdf_change_invoice_title( $title, $order ) {
    return 'Proforma Invoice/Nota di incasso';
}

// Aggiunto il filtro per nascondere "Incluso di xxx IVA | Edit by GiuliaP. //

add_filter( 'woocommerce_countries_tax_or_vat', '__return_empty_string' );
add_filter( 'woocommerce_order_get_tax_totals', '__return_empty_array' );

// Modificata la grandezza  del font degli attributi, del nome prodotto in fattura, del prezzo e dei totali | Edit by GiuliaP. //

add_action( 'wpo_wcpdf_custom_styles', 'wpo_wcpdf_custom_styles', 10, 2 );
function wpo_wcpdf_custom_styles ( $document_type, $document ) {
    ?>
    /* 1. NOME DEL PRODOTTO */
    .product .item-name {
        font-size: 12pt !important;
        margin-bottom: 5px;
    }

    /* 2. ATTRIBUTI (SKU, Composizione, HS Code) */
    .product .item-meta, 
    .product .sku, 
    .product .weight {
        font-size: 11pt !important; 
        line-height: 1.4;
    }

    /* 3. PREZZI NELLA TABELLA PRODOTTI (Colonna Prezzo e Quantità) */
    .order-details td.price, 
    .order-details td.quantity {
        font-size: 11pt !important;
    }

    /* 4. TABELLA TOTALI (Subtotale, Spedizione, IVA) */
    table.totals tr th, 
    table.totals tr td {
        font-size: 11pt !important;
        padding: 4px 0;
    }

    /* 5. VALORE DEI PREZZI NEI TOTALI (Colonna destra dei totali) */
    table.totals .totals-price {
        font-size: 11pt !important;
    }

    /* 6. TOTALISSIMO (L'ultima riga della tabella) */
    table.totals tr.order_total th, 
    table.totals tr.order_total td,
    table.totals tr.order_total .totals-price {
        font-size: 12pt !important; 
        font-weight: bold;
    }

    .product .label {
        font-weight: bold;
        color: #000;
    }
    <?php
}


// ============================================================
// BONIFICO BANCARIO — solo paesi UE | Edit by GiuliaP.
// ============================================================

function woodmart_get_eu_countries() {
    return [
        'AT','BE','BG','CY','CZ','DE','DK','EE','ES','FI',
        'FR','GR','HR','HU','IE','IT','LT','LU','LV','MT',
        'NL','PL','PT','RO','SE','SI','SK'
    ];
}

add_filter( 'woocommerce_available_payment_gateways', 'woodmart_restrict_bacs_to_eu' );
function woodmart_restrict_bacs_to_eu( $gateways ) {
    if ( is_admin() || ! isset( $gateways['bacs'] ) ) {
        return $gateways;
    }

    $billing_country = '';

    // 1. post_data serializzato — come arriva nell'AJAX woocommerce_update_order_review
    //    (il checkout classico invia i campi del form come stringa dentro post_data).
    if ( ! empty( $_POST['post_data'] ) ) {
        parse_str( wp_unslash( $_POST['post_data'] ), $post_fields );
        if ( ! empty( $post_fields['billing_country'] ) ) {
            $billing_country = sanitize_text_field( $post_fields['billing_country'] );
        }
    }

    // 2. billing_country come campo POST diretto (alcune configurazioni AJAX).
    if ( empty( $billing_country ) && ! empty( $_POST['billing_country'] ) ) {
        $billing_country = sanitize_text_field( wp_unslash( $_POST['billing_country'] ) );
    }

    // 3. Sessione WooCommerce — utente registrato o form già compilato in precedenza.
    if ( empty( $billing_country ) && WC()->customer && WC()->customer->get_billing_country() ) {
        $billing_country = WC()->customer->get_billing_country();
    }

    // 4. Posizione default WooCommerce — include geolocalizzazione IP se attiva
    //    in WooCommerce → Impostazioni → Generale → "Posizione predefinita cliente".
    if ( empty( $billing_country ) ) {
        $location        = wc_get_customer_default_location();
        $billing_country = $location['country'] ?? '';
    }

    if ( ! empty( $billing_country ) && ! in_array( $billing_country, woodmart_get_eu_countries(), true ) ) {
        unset( $gateways['bacs'] );
    }

    return $gateways;
}

// ============================================================
// FINE BONIFICO BANCARIO — solo paesi UE
// ============================================================





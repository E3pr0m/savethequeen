<?php if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly ?>

<?php
// ============================================================
// RILEVAMENTO EXTRA-UE — calcolato subito per usarlo ovunque
// Edit by GiuliaP.
// ============================================================
$eu_countries_check = [
    'AT','BE','BG','CY','CZ','DE','DK','EE','ES','FI',
    'FR','GR','HR','HU','IE','IT','LT','LU','LV','MT',
    'NL','PL','PT','RO','SE','SI','SK'
];
$billing_country_check = $this->order->get_billing_country();
$is_extraeu = ! in_array( $billing_country_check, $eu_countries_check, true );

// ---------------------------------------------------------------
// Per ordini Extra-UE: traduce in inglese intestazioni tabella
// prodotti e label dei totali tramite filtri WPO WCPDF.
// Edit by GiuliaP.
// ---------------------------------------------------------------
if ( $is_extraeu ) {

    add_filter( 'wpo_wcpdf_simple_template_default_table_headers', function( $headers ) {
        return [
            'product'  => 'Product',
            'quantity' => 'Quantity',
            'price'    => 'Price',
        ];
    }, 20 );

    add_filter( 'wpo_wcpdf_woocommerce_totals', function( $totals ) {
        $en_labels = [
            'cart_subtotal' => 'Subtotal',
            'subtotal'      => 'Subtotal',
            'shipping'      => 'Shipping',
            'order_total'   => 'Total',
            'total'         => 'Total',
        ];
        foreach ( $totals as $key => &$total ) {
            if ( isset( $en_labels[ $key ] ) ) {
                $total['label'] = $en_labels[ $key ];
            }
        }
        return $totals;
    }, 20 );

}
?>

<?php do_action( 'wpo_wcpdf_before_document', $this->get_type(), $this->order ); ?>

<table class="head container">
	<tr>
		<td class="header">
			<?php if ( $this->has_header_logo() ) : ?>
				<?php do_action( 'wpo_wcpdf_before_shop_logo', $this->get_type(), $this->order ); ?>
				<?php $this->header_logo(); ?>
				<?php do_action( 'wpo_wcpdf_after_shop_logo', $this->get_type(), $this->order ); ?>
			<?php else : ?>
				<?php $this->title(); ?>
			<?php endif; ?>
		</td>
		<td class="shop-info">
			<?php do_action( 'wpo_wcpdf_before_shop_name', $this->get_type(), $this->order ); ?>
			<div class="shop-name"><h3><?php $this->shop_name(); ?></h3></div>
			<?php do_action( 'wpo_wcpdf_after_shop_name', $this->get_type(), $this->order ); ?>
			<?php do_action( 'wpo_wcpdf_before_shop_address', $this->get_type(), $this->order ); ?>
			<div class="shop-address"><?php $this->shop_address(); ?></div>
			<?php do_action( 'wpo_wcpdf_after_shop_address', $this->get_type(), $this->order ); ?>
			<?php do_action( 'wpo_wcpdf_before_shop_phone_number', $this->get_type(), $this->order ); ?>
			<?php if ( ! empty( $this->get_shop_phone_number() ) ) : ?>
				<div class="shop-phone-number"><?php $this->shop_phone_number(); ?></div>
			<?php endif; ?>
			<?php do_action( 'wpo_wcpdf_after_shop_phone_number', $this->get_type(), $this->order ); ?>
			<?php if ( ! empty( $this->get_shop_email_address() ) ) : ?>
				<div class="shop-email-address"><?php $this->shop_email_address(); ?></div>
			<?php endif; ?>
			<?php do_action( 'wpo_wcpdf_after_shop_email_address', $this->get_type(), $this->order ); ?>
		</td>
	</tr>
</table>

<?php do_action( 'wpo_wcpdf_before_document_label', $this->get_type(), $this->order ); ?>

<?php if ( $this->has_header_logo() ) : ?>
	<h1 class="document-type-label"><?php $this->title(); ?></h1>
<?php endif; ?>

<?php do_action( 'wpo_wcpdf_after_document_label', $this->get_type(), $this->order ); ?>

<table class="order-data-addresses">
	<tr>
		<td class="address billing-address">
			<h3><?php echo $is_extraeu ? 'Sold to:' : 'Venduto a:'; ?></h3> <?php do_action( 'wpo_wcpdf_before_billing_address', $this->get_type(), $this->order ); ?>
			<p><?php $this->billing_address(); ?></p>
			<?php do_action( 'wpo_wcpdf_after_billing_address', $this->get_type(), $this->order ); ?>
			<?php if ( isset( $this->settings['display_email'] ) ) : ?>
				<div class="billing-email"><?php $this->billing_email(); ?></div>
			<?php endif; ?>
			<?php if ( isset( $this->settings['display_phone'] ) ) : ?>
				<div class="billing-phone"><?php $this->billing_phone(); ?></div>
			<?php endif; ?>
		</td>
		<td class="address shipping-address">
			<?php if ( $this->show_shipping_address() ) : ?>
				<h3><?php echo $is_extraeu ? 'Ship to:' : ''; if ( ! $is_extraeu ) $this->shipping_address_title(); ?></h3>
				<?php do_action( 'wpo_wcpdf_before_shipping_address', $this->get_type(), $this->order ); ?>
				<p><?php $this->shipping_address(); ?></p>
				<?php do_action( 'wpo_wcpdf_after_shipping_address', $this->get_type(), $this->order ); ?>
				<?php if ( isset( $this->settings['display_phone'] ) ) : ?>
					<div class="shipping-phone"><?php $this->shipping_phone(); ?></div>
				<?php endif; ?>
			<?php endif; ?>
		</td>
		<td class="order-data">
			<table>
				<?php do_action( 'wpo_wcpdf_before_order_data', $this->get_type(), $this->order ); ?>
				<?php if ( isset( $this->settings['display_number'] ) ) : ?>
					<tr class="invoice-number">
						<th><?php echo $is_extraeu ? 'Invoice No.:' : ''; if ( ! $is_extraeu ) $this->number_title(); ?></th>
						<td><?php $this->number( $this->get_type() ); ?></td>
					</tr>
				<?php endif; ?>
				<?php if ( isset( $this->settings['display_date'] ) ) : ?>
					<tr class="invoice-date">
						<th><?php echo $is_extraeu ? 'Invoice Date:' : ''; if ( ! $is_extraeu ) $this->date_title(); ?></th>
						<td><?php $this->date( $this->get_type() ); ?></td>
					</tr>
				<?php endif; ?>
				<?php if ( $this->show_due_date() ) : ?>
					<tr class="due-date">
						<th><?php echo $is_extraeu ? 'Due Date:' : ''; if ( ! $is_extraeu ) $this->due_date_title(); ?></th>
						<td><?php $this->due_date(); ?></td>
					</tr>
				<?php endif; ?>
				<tr class="order-number">
					<th><?php echo $is_extraeu ? 'Order No.:' : ''; if ( ! $is_extraeu ) $this->order_number_title(); ?></th>
					<td><?php $this->order_number(); ?></td>
				</tr>
				<tr class="order-date">
					<th><?php echo $is_extraeu ? 'Order Date:' : ''; if ( ! $is_extraeu ) $this->order_date_title(); ?></th>
					<td><?php $this->order_date(); ?></td>
				</tr>
				<?php if ( $this->get_payment_method() ) : ?>
					<tr class="payment-method">
						<th><?php echo $is_extraeu ? 'Payment Method:' : ''; if ( ! $is_extraeu ) $this->payment_method_title(); ?></th>
						<td><?php $this->payment_method(); ?></td>
					</tr>
				<?php endif; ?>
				<?php do_action( 'wpo_wcpdf_after_order_data', $this->get_type(), $this->order ); ?>
			</table>
		</td>
	</tr>
</table>

<?php do_action( 'wpo_wcpdf_before_order_details', $this->get_type(), $this->order ); ?>

<table class="order-details">
	<thead>
		<tr>
			<?php foreach ( wpo_wcpdf_get_simple_template_default_table_headers( $this ) as $column_class => $column_title ) : ?>
				<th class="<?php echo esc_attr( $column_class ); ?>"><?php echo esc_html( $column_title ); ?></th>
			<?php endforeach; ?>
		</tr>
	</thead>
	<tbody>
		<?php foreach ( $this->get_order_items() as $item_id => $item ) : ?>
			<tr class="<?php echo esc_html( $item['row_class'] ); ?>">
				<td class="product">
					<p class="item-name"><?php echo esc_html( $item['name'] ); ?></p>

					<?php do_action( 'wpo_wcpdf_before_item_meta', $this->get_type(), $item, $this->order ); ?>
					<div class="item-meta">
						<?php if ( ! empty( $item['sku'] ) ) : ?>
							<p class="sku"><span class="label"><?php echo $is_extraeu ? 'Product Code:' : ''; if ( ! $is_extraeu ) $this->sku_title(); ?></span> <?php echo esc_attr( $item['sku'] ); ?></p>
						<?php endif; ?>

						<?php
						// Aggiunta Composizione + HS Code — query singola per prodotto | edit by GiuliaP.
						$product_id = $item['product_id'];
						if ( $product_id ) {
							$_product = wc_get_product( $product_id );
							if ( $_product ) {
								$composizione = $_product->get_attribute( 'composizione' );
								if ( ! empty( $composizione ) ) {
									$comp_label = $is_extraeu ? 'Composition:' : 'Composizione:';
									echo '<p class="sku"><span class="label">' . esc_html( $comp_label ) . '</span> ' . esc_html( $composizione ) . '</p>';
								}
								$hs_code = $_product->get_attribute( 'hs-code' );
								if ( ! empty( $hs_code ) ) {
									echo '<p class="sku"><span class="label">HS Code:</span> ' . esc_html( $hs_code ) . '</p>';
								}
							}
						}
						?>

						<?php if ( ! empty( $item['weight'] ) ) : ?>
							<p class="weight"><span class="label"><?php $this->weight_title(); ?></span> <?php echo esc_attr( $item['weight'] ); ?><?php echo esc_attr( get_option( 'woocommerce_weight_unit' ) ); ?></p>
						<?php endif; ?>
						<!-- ul.wc-item-meta -->
						<?php if ( ! empty( $item['meta'] ) ) : ?>
							<?php echo wp_kses_post( $item['meta'] ); ?>
						<?php endif; ?>
						<!-- / ul.wc-item-meta -->
					</div>
					<?php do_action( 'wpo_wcpdf_after_item_meta', $this->get_type(), $item, $this->order ); ?>
				</td>
				<td class="quantity"><?php echo esc_html( $item['quantity'] ); ?></td>
				<td class="price"><?php echo esc_html( $item['order_price'] ); ?></td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>

<table class="notes-totals">
	<tbody>
		<tr class="no-borders">
			<td class="no-borders notes-cell">
				<?php do_action( 'wpo_wcpdf_before_document_notes', $this->get_type(), $this->order ); ?>
				<?php if ( $this->get_document_notes() ) : ?>
					<div class="document-notes">
						<h3><?php $this->notes_title(); ?></h3>
						<?php $this->document_notes(); ?>
					</div>
				<?php endif; ?>
				<?php do_action( 'wpo_wcpdf_after_document_notes', $this->get_type(), $this->order ); ?>
				<?php do_action( 'wpo_wcpdf_before_customer_notes', $this->get_type(), $this->order ); ?>
				<?php if ( $this->get_shipping_notes() ) : ?>
					<div class="customer-notes">
						<h3><?php $this->customer_notes_title(); ?></h3>
						<?php $this->shipping_notes(); ?>
					</div>
				<?php endif; ?>
				<?php do_action( 'wpo_wcpdf_after_customer_notes', $this->get_type(), $this->order ); ?>
			</td>
			<td class="no-borders totals-cell">
				<!-- Sistemazione del valore dell'IVA sotto Spedizione | Edit by GiuliaP. -->
				<table class="totals">
					<tfoot>
						<?php foreach ( $this->get_woocommerce_totals() as $key => $total ) : ?>
							<tr class="<?php echo esc_attr( $key ); ?>">
								<th class="description"><?php echo esc_html( $total['label'] ); ?></th>
								<td class="price"><span class="totals-price"><?php echo esc_html( $total['value'] ); ?></span></td>
							</tr>
							<?php if ( $key == 'shipping' ) :
								/*
								 * CALCOLO IVA ORIGINALE (WooCommerce) — commentato per workaround | Edit by GiuliaP.
								 * Da ripristinare se WooCommerce risolve il problema di scorporo IVA sulla spedizione.
								 *
								 * $tax_amount = $this->order->get_total_tax();
								 * if ( $tax_amount > 0 ) :
								 *     echo '<tr class="tax-custom-row">';
								 *     echo '<th class="description">IVA Inclusa</th>';
								 *     echo '<td class="price"><span class="totals-price">' . wc_price( $tax_amount ) . '</span></td>';
								 *     echo '</tr>';
								 * endif;
								 */

								// CALCOLO IVA ALTERNATIVO — scorporo manuale: totale carrello × 0,18033 | Edit by GiuliaP.
								// Ragione: WooCommerce non scorpora correttamente l'IVA sulla spedizione.
								// Formula: IVA = imponibile × (aliquota / (100 + aliquota)) → 22% → 22/122 ≈ 0,18033
								$cart_total  = $this->order->get_total(); // totale ordine ivato (prodotti + spedizione)
								$tax_amount  = $cart_total * 0.18033;
								if ( $tax_amount > 0 ) : ?>
									<tr class="tax-custom-row">
										<th class="description"><?php echo $is_extraeu ? 'VAT Included' : 'IVA Inclusa'; ?></th>
										<td class="price"><span class="totals-price"><?php echo wc_price( $tax_amount ); ?></span></td>
									</tr>
								<?php endif;
							endif; ?>
						<?php endforeach; ?>
					</tfoot>
				</table>
				<!-- FINE Sistemazione IVA | Edit by GiuliaP. -->
			</td>
		</tr>
	</tbody>
</table>

<?php do_action( 'wpo_wcpdf_after_order_details', $this->get_type(), $this->order ); ?>

<div class="bottom-spacer"></div>

<?php
// ============================================================
// BLOCCO EXTRA-UE — visibile solo per paesi fuori dalla UE
// Edit by GiuliaP.
// ============================================================
// Nota: $is_extraeu è già calcolato in cima al template.
?>

<?php if ( $is_extraeu ) : ?>

<?php
// Prepara i valori dinamici per la dichiarazione.
$billing_country    = $billing_country_check; // riusa il valore già calcolato
$all_countries      = WC()->countries->get_countries();
$dest_country_name  = isset( $all_countries[ $billing_country ] )
                        ? $all_countries[ $billing_country ]
                        : $billing_country;

// Numero fattura proforma: usa il numero documento WPO se disponibile, altrimenti numero ordine WC.
$proforma_number = '';
if ( method_exists( $this, 'get_number' ) && $this->get_number() ) {
    $proforma_number = (string) $this->get_number();
} else {
    $proforma_number = $this->order->get_order_number();
}

// Data ordine formattata.
$order_date_formatted = $this->order->get_date_created()
                        ? $this->order->get_date_created()->date_i18n( 'd/m/Y' )
                        : '';

// Dati del destinatario (chi ha fatto l'ordine).
$customer_first_name = $this->order->get_billing_first_name();
$customer_last_name  = $this->order->get_billing_last_name();
$customer_company    = $this->order->get_billing_company();
$customer_address_1  = $this->order->get_billing_address_1();
$customer_address_2  = $this->order->get_billing_address_2();
$customer_city       = $this->order->get_billing_city();
$customer_state      = $this->order->get_billing_state();
$customer_postcode   = $this->order->get_billing_postcode();

// Riga CAP + città (omessa se entrambi vuoti).
$customer_city_line = trim( $customer_postcode . ' ' . $customer_city );

// Path logo Save the Queen:
// → carica il file in /wp-content/uploads/savethequeenlogo.png
$logo_url = WP_CONTENT_URL . '/uploads/savethequeenlogo.png';
?>

<!-- ================================================================
     Testo di dichiarazione doganale sull'invoice — resta sulla stessa
     pagina della fattura. Edit by GiuliaP.
     ================================================================ -->
<div class="extraeu-notes" style="margin-top: 30px; font-size: 10pt; line-height: 1.3;">

    <p style="font-weight: bold; text-transform: uppercase; margin-bottom: 14px;">
        THE EXPORTER OF THE PRODUCTS COVERED BY THIS DOCUMENT DECLARES THAT, EXCEPT WHERE OTHERWISE CLEARLY INDICATED, THESE PRODUCTS ARE OF ITALIAN / U.E. PREFERENTIAL ORIGIN. EORI #IT03683030484
    </p>

    <p>
        DATA &nbsp;………………………………………………. 
        &nbsp;&nbsp;&nbsp;&nbsp;
        N°. TRACKING &nbsp;…………………………………………………………
    </p>

    <p style="margin-top: 8px;">
        MARCO FANTINI SRL, VIA DEL PARADISO 118E &nbsp; 50013 CAMPI BISENZIO (FI)
    </p>

</div>

<!-- ================================================================
     DICHIARAZIONE DI LIBERA ESPORTAZIONE — nuova pagina
     Generata dinamicamente in PHP/HTML (sostituisce dichiarazione-extraeu.png)
     Edit by GiuliaP.
     ================================================================ -->
<div style="page-break-before: always; font-family: Arial, sans-serif; font-size: 9pt; line-height: 1.4; color: #000;">

    <!-- INTESTAZIONE: indirizzo azienda | logo -->
    <table width="100%" style="border-collapse: collapse; margin-bottom: 8px;">
        <tr>
            <td width="60%" style="vertical-align: top; padding: 0;">
                <p style="font-size: 11pt; font-weight: bold; margin: 0 0 2px 0;">MARCO FANTINI S.R.L.</p>
                <p style="margin: 0 0 1px 0;">Via del Paradiso, 118/e - 50013 Campi Bisenzio (FI)</p>
                <p style="margin: 0 0 1px 0;">Tel. +39.055.8958201 - Fax uff. comm.le +39.055.8952813</p>
                <p style="margin: 0 0 1px 0;">Fax uff. amm.vo +39.055.8953790</p>
                <p style="margin: 0 0 4px 0;">E-mail: info@marcofantini.com</p>
                <p style="font-size: 8pt; margin: 0 0 1px 0;">COD. FISC.-PARTITA I.V.A.-REG. IMP. FIRENZE 03683030484</p>
                <p style="font-size: 8pt; margin: 0;">R.E.A. FI 381081 - Capitale Sociale &euro; 100.000,00 interamente versato</p>
            </td>
            <td width="40%" style="vertical-align: top; text-align: right; padding: 0;">
                <!-- Logo Save the Queen
                     File: /wp-content/uploads/savethequeenlogo.png
                     Width fissa in mm obbligatoria per mPDF (no percentuali). -->
                <img src="<?php echo esc_url( $logo_url ); ?>" style="width:70mm; height:auto;" alt="Save the Queen" />
            </td>
        </tr>
    </table>

    <hr style="border: none; border-top: 1px solid #000; margin: 6px 0 10px 0;" />

    <!-- TITOLO -->
    <p style="text-align: center; font-weight: bold; text-decoration: underline; font-size: 10pt; margin: 0 0 14px 0;">
        OGGETTO: DICHIARAZIONE DI LIBERA ESPORTAZIONE
    </p>

    <!-- CORPO DICHIARAZIONE -->
    <p style="margin: 0 0 10px 0;">
        Consapevoli di assumere ogni conseguente responsabilit&agrave;, siamo a dichiararvi che tutto il materiale esportato con
        ns. fattura proforma n&deg;
        <strong><?php echo esc_html( $proforma_number ); ?></strong>
        del <strong><?php echo esc_html( $order_date_formatted ); ?></strong>
        con destinazione:
    </p>
    <p style="margin: 0 0 10px 0; padding-left: 16px; line-height: 1.6;">
        <?php echo esc_html( $customer_first_name . ' ' . $customer_last_name ); ?><br>
        <?php if ( $customer_company ) : ?>
            <?php echo esc_html( $customer_company ); ?><br>
        <?php endif; ?>
        <?php echo esc_html( $customer_address_1 ); ?><br>
        <?php if ( $customer_address_2 ) : ?>
            <?php echo esc_html( $customer_address_2 ); ?><br>
        <?php endif; ?>
        <?php if ( $customer_city_line ) : ?>
            <?php echo esc_html( $customer_city_line ); ?><br>
        <?php endif; ?>
        <?php if ( $customer_state ) : ?>
            <?php echo esc_html( $customer_state ); ?><br>
        <?php endif; ?>
        <?php echo esc_html( $dest_country_name ); ?>
    </p>

    <p style="margin: 0 0 10px 0;">Non &egrave; vincolato a licenze di esportazione e quindi:</p>

    <p style="margin: 0 0 10px 0; padding-left: 8px;">
        - non rientra nell&rsquo;elenco dei beni come da regolamento (CEE) n&deg; 428/2009 del Consiglio del 05 maggio 2009,
        che modifica e aggiorna il regolamento (CEE) n&deg; 1183/2007 che istituisce un regime comunitario di controllo
        delle esportazioni di prodotti e tecnologie a duplice uso.(DUAL-USE) (Y901)
    </p>

    <p style="margin: 0 0 10px 0; padding-left: 8px;">
        - non rientra nell&rsquo;elenco dei beni come da Regolamento(CEE) n&deg; 338/97 del Consiglio del 9 dicembre 1997,
        relativo alla protezione di specie della flora e della fauna selvatiche mediante il controllo del loro commercio
        (CONVENZIONE DI WASHINGTON &ndash; CITES) (Y900)
    </p>

    <p style="margin: 0 0 10px 0; padding-left: 8px;">
        - non rientra nell&rsquo;elenco dei beni come da Regolamento (CEE) n&deg;1523/2007, pertanto non contiene
        pelliccia di cane o di gatto (Y922)
    </p>

    <p style="margin: 0 0 10px 0; padding-left: 8px;">
        - non rientra nell&rsquo;elenco dei beni come da Regolamento (CEE) n&deg; 3911/92 del Consiglio del 9 dicembre 1992,
        relativo all&rsquo;esportazione dei beni culturali (Y903-Y905)
    </p>

    <p style="margin: 0 0 10px 0; padding-left: 8px;">
        - non rientra nell&rsquo;elenco dei beni come da Regolamento (CEE) n&deg; 1236/2005 del Consiglio del 27 giugno 2005,
        relativo al commercio di determinate merci che potrebbero essere utilizzate per la pena di morte, per la tortura
        o per altri trattamenti o pene crudeli, inumani o degradanti (Y904-Y906-Y907-Y908)
    </p>

    <p style="margin: 0 0 10px 0; padding-left: 8px;">
        - non rientra nell&rsquo;elenco dei beni come da Regolamento (CEE) n&deg; 0423/07 del Consiglio del 20 aprile 2007
        per i prodotti e tecnologie ad uso militare concernenti le misure restrittive nei confronti dell&rsquo;Iran (Y911)
    </p>

    <p style="margin: 0 0 10px 0; padding-left: 8px;">
        - non &egrave; soggetto alle disposizioni del Regolamento (CEE) n&deg; 689/2008 del Consiglio del 17 giugno 2008
        sull&rsquo;esportazione di sostanze chimiche allegato I e V (Y916-Y917).
    </p>

    <p style="margin: 0 0 16px 0; padding-left: 8px;">
        - non &egrave; soggetta alla presentazione di licenza di esportazione per sostanze che riducono lo strato di ozono
        (sostanze controllate, sostanze nuove, prodotti e apparecchiature che dipendono da tali sostanze) come da
        Regolamento CE 1005/2009 del Consiglio del 16/09/2009
    </p>

    <!-- PIE': data | firma -->
    <table width="100%" style="border-collapse: collapse; margin-top: 20px;">
        <tr>
            <td width="40%" style="vertical-align: bottom; padding: 0;">
                <p style="margin: 0;">data&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;.</p>
            </td>
            <td width="60%" style="vertical-align: bottom; text-align: right; padding: 0;">
                <p style="margin: 0;">timbro e firma del responsabile</p>
                <p style="font-weight: bold; margin: 2px 0 0 0;">MARCO FANTINI SRL</p>
            </td>
        </tr>
    </table>

</div>

<?php endif; ?>

<!-- ============================================================
     FINE BLOCCO EXTRA-UE
     ============================================================ -->

<?php if ( $this->get_footer() ) : ?>
	<htmlpagefooter name="docFooter"><!-- required for mPDF engine -->
		<div id="footer">
			<!-- hook available: wpo_wcpdf_before_footer -->
			<?php $this->footer(); ?>
			<!-- hook available: wpo_wcpdf_after_footer -->
		</div>
	</htmlpagefooter><!-- required for mPDF engine -->
<?php endif; ?>

<?php do_action( 'wpo_wcpdf_after_document', $this->get_type(), $this->order ); ?>

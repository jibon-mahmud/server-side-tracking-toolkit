<?php
/**
 * Push a GA4-standard purchase event to the dataLayer on the WooCommerce thank-you page.
 *
 * The event_id matches the one used by meta-capi-purchase.php, so browser and
 * server events can be deduplicated.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'woocommerce_thankyou', function ( $order_id ) {
	if ( ! $order_id ) {
		return;
	}

	$order = wc_get_order( $order_id );
	if ( ! $order || $order->get_meta( '_jm_dl_purchase_sent' ) ) {
		return; // Avoid duplicate pushes when the thank-you page is reloaded.
	}

	$items = array();
	foreach ( $order->get_items() as $item ) {
		$product = $item->get_product();
		$items[] = array(
			'item_id'   => $product ? ( $product->get_sku() ?: (string) $product->get_id() ) : '',
			'item_name' => $item->get_name(),
			'price'     => (float) $order->get_item_total( $item, false ),
			'quantity'  => (int) $item->get_quantity(),
		);
	}

	$payload = array(
		'event'     => 'purchase',
		'event_id'  => 'wc_' . $order->get_id(),
		'ecommerce' => array(
			'transaction_id' => (string) $order->get_order_number(),
			'value'          => (float) $order->get_total(),
			'tax'            => (float) $order->get_total_tax(),
			'shipping'       => (float) $order->get_shipping_total(),
			'currency'       => $order->get_currency(),
			'items'          => $items,
		),
	);

	$order->update_meta_data( '_jm_dl_purchase_sent', 1 );
	$order->save();
	?>
	<script>
		window.dataLayer = window.dataLayer || [];
		window.dataLayer.push({ ecommerce: null });
		window.dataLayer.push(<?php echo wp_json_encode( $payload ); ?>);
	</script>
	<?php
} );

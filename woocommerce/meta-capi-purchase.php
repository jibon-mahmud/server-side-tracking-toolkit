<?php
/**
 * Send a server-side Purchase event to Meta Conversions API when an order is paid.
 *
 * Requires in wp-config.php:
 *   define( 'META_PIXEL_ID', '...' );
 *   define( 'META_CAPI_TOKEN', '...' );
 * Optional, for Test Events:
 *   define( 'META_TEST_EVENT_CODE', 'TEST12345' );
 */

defined( 'ABSPATH' ) || exit;

function jm_capi_hash( $value ) {
	$value = strtolower( trim( (string) $value ) );
	return '' === $value ? null : hash( 'sha256', $value );
}

function jm_capi_send_purchase( $order_id ) {
	if ( ! defined( 'META_PIXEL_ID' ) || ! defined( 'META_CAPI_TOKEN' ) ) {
		return;
	}

	$order = wc_get_order( $order_id );
	if ( ! $order || $order->get_meta( '_jm_capi_purchase_sent' ) ) {
		return;
	}

	$phone = preg_replace( '/\D+/', '', (string) $order->get_billing_phone() );

	$user_data = array_filter( array(
		'em'                => jm_capi_hash( $order->get_billing_email() ),
		'ph'                => jm_capi_hash( $phone ),
		'fn'                => jm_capi_hash( $order->get_billing_first_name() ),
		'ln'                => jm_capi_hash( $order->get_billing_last_name() ),
		'ct'                => jm_capi_hash( str_replace( ' ', '', $order->get_billing_city() ) ),
		'country'           => jm_capi_hash( $order->get_billing_country() ),
		'external_id'       => jm_capi_hash( $order->get_customer_id() ?: $order->get_billing_email() ),
		'client_ip_address' => $order->get_customer_ip_address(),
		'client_user_agent' => $order->get_customer_user_agent(),
		'fbp'               => $order->get_meta( '_fbp' ) ?: null,
		'fbc'               => $order->get_meta( '_fbc' ) ?: null,
	) );

	$contents = array();
	foreach ( $order->get_items() as $item ) {
		$product    = $item->get_product();
		$contents[] = array(
			'id'         => $product ? ( $product->get_sku() ?: (string) $product->get_id() ) : '',
			'quantity'   => (int) $item->get_quantity(),
			'item_price' => (float) $order->get_item_total( $item, false ),
		);
	}

	$event = array(
		'event_name'       => 'Purchase',
		'event_time'       => time(),
		'event_id'         => 'wc_' . $order->get_id(), // Same as the browser event_id.
		'action_source'    => 'website',
		'event_source_url' => $order->get_checkout_order_received_url(),
		'user_data'        => $user_data,
		'custom_data'      => array(
			'currency'     => $order->get_currency(),
			'value'        => (float) $order->get_total(),
			'order_id'     => (string) $order->get_order_number(),
			'content_type' => 'product',
			'contents'     => $contents,
		),
	);

	$body = array( 'data' => array( $event ) );
	if ( defined( 'META_TEST_EVENT_CODE' ) ) {
		$body['test_event_code'] = META_TEST_EVENT_CODE;
	}

	$response = wp_remote_post(
		sprintf( 'https://graph.facebook.com/v21.0/%s/events', rawurlencode( META_PIXEL_ID ) ),
		array(
			'timeout' => 8,
			'headers' => array( 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode( $body + array( 'access_token' => META_CAPI_TOKEN ) ),
		)
	);

	if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
		$order->update_meta_data( '_jm_capi_purchase_sent', 1 );
		$order->save();
	} else {
		$order->add_order_note( 'Meta CAPI Purchase event failed. Check the debug log.' );
	}
}
add_action( 'woocommerce_payment_complete', 'jm_capi_send_purchase' );
add_action( 'woocommerce_order_status_processing', 'jm_capi_send_purchase' ); // Covers cash on delivery.

/**
 * Store Meta's _fbp / _fbc browser cookies on the order so the server event can match the browser.
 */
add_action( 'woocommerce_checkout_create_order', function ( $order ) {
	foreach ( array( '_fbp', '_fbc' ) as $cookie ) {
		if ( ! empty( $_COOKIE[ $cookie ] ) ) {
			$order->update_meta_data( $cookie, sanitize_text_field( wp_unslash( $_COOKIE[ $cookie ] ) ) );
		}
	}
} );

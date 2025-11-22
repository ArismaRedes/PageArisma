<?php
/**
 * This file belongs to the YIT Plugin Framework.
 *
 * This source file is subject to the GNU GENERAL PUBLIC LICENSE (GPL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://www.gnu.org/licenses/gpl-3.0.txt
 *
 * HTML Template Email Send Quote
 *
 * @since   1.0.0
 * @author  YITH
 * @version 2.2.7
 * @package YITH Woocommerce Request A Quote
 *
 * @var $order WC_Order
 * @var $raq_data array
 * @var $email_heading array
 * @var $email string
 * @var $email_description string
 * @var $email_title string
 */

do_action( 'woocommerce_email_header', $email_heading, $email );


$order_id = $order->get_id();
$exdata   = $order->get_meta( '_ywcm_request_expire' );

if ( function_exists( 'wc_format_datetime' ) ) {
	$order_date = wc_format_datetime( $order->get_date_created() );
	$exdata     = new WC_DateTime( $exdata, new DateTimeZone( 'UTC' ) );
	$exp_date   = wc_format_datetime( $exdata );
} else {
	$date_format = isset( $raq_data['lang'] ) ? ywraq_get_date_format( $raq_data['lang'] ) : wc_date_format();
	$order_date  = date_i18n( $date_format, strtotime( $order->get_date_created() ) );
	$exp_date    = date_i18n( $date_format, strtotime( $exdata ) );
}

?>

<h2><?php printf( ( '%1$s n. %2$s' ), apply_filters( 'wpml_translate_single_string', esc_html( $email_title ), 'admin_texts_woocommerce_ywraq_send_quote_settings', '[woocommerce_ywraq_send_quote_settings]email-title', $raq_data['lang'] ),  esc_html( $raq_data['order-number'] ) ); // phpcs:ignore ?></h2>

<p><?php echo apply_filters( 'wpml_translate_single_string', wp_kses_post( $email_description ), 'admin_texts_woocommerce_ywraq_send_quote_settings', '[woocommerce_ywraq_send_quote_settings]email-description', $raq_data['lang'] ); // phpcs:ignore ?></p>

<?php if ( get_option( 'ywraq_hide_table_is_pdf_attachment' ) === 'no' || get_option( 'ywraq_hide_table_is_pdf_attachment', '' ) === '' ) : ?>
	<p>
		<strong><?php esc_html_e( 'Fecha de solicitud', 'yith-woocommerce-request-a-quote' ); ?></strong>: <?php echo esc_html( $order_date ); ?>
	</p>
	<?php if ( '' !== $raq_data['expiration_data'] ) : ?>
		<p>
			<strong><?php esc_html_e( 'Fecha de expiración', 'yith-woocommerce-request-a-quote' ); ?></strong>: <?php echo esc_html( $exp_date ); ?>
		</p>
	<?php endif ?>

	<?php if ( ! empty( $raq_data['admin_message'] ) ) : ?>
		<p><?php echo wp_kses_post( $raq_data['admin_message'] ); ?></p>
	<?php endif ?>

	<?php
	wc_get_template(
		'emails/quote-table.php',
		array(
			'order' => $order,
		),
		'',
		YITH_YWRAQ_TEMPLATE_PATH . '/'
	);
	?>
	<p></p>
<?php endif ?>
<p>
	<?php if ( get_option( 'ywraq_show_accept_link' ) !== 'no' ) : ?>
		<a href="<?php echo esc_url( ywraq_get_accepted_quote_page( $order ) ); ?>"><?php esc_html( ywraq_get_label( 'accept', true ) ); ?></a>
		<?php
	endif;
	echo ( get_option( 'ywraq_show_accept_link' ) !== 'no' && get_option( 'ywraq_show_reject_link' ) !== 'no' ) ? ' | ' : '';
	if ( get_option( 'ywraq_show_reject_link' ) !== 'no' ) :
		?>
		<a href="<?php echo esc_url( ywraq_get_rejected_quote_page( $order ) ); ?>"><?php esc_html( ywraq_get_label( 'reject', true ) ); ?></a>
	<?php endif; ?>
</p>

<?php
$after_list = $order->get_meta( '_ywraq_request_response_after', true );
if ( '' !== $after_list ) :
	?>
	<p><?php echo wp_kses_post( apply_filters( 'ywraq_quote_after_list', nl2br( $after_list ), $order_id ) ); ?></p>
<?php endif; ?>

<?php

$user_name         = $order->get_meta( 'ywraq_customer_name', true );
$user_email        = $order->get_meta( 'ywraq_customer_email', true ); //phpcs:ignore
$formatted_address = $order->get_formatted_billing_address();
$billing_name      = $order->get_meta( '_billing_first_name', true );
$billing_surname   = $order->get_meta( '_billing_last_name', true );
$billing_phone     = $order->get_meta( 'ywraq_billing_phone', true );
$billing_phone     = empty( $billing_phone ) ? $order->get_meta( '_billing_phone', true ) : $billing_phone;
$billing_vat       = $order->get_meta( 'ywraq_billing_vat', true );
$billing_vat       = empty( $billing_vat ) ? $order->get_meta( '_billing_vat', true ) : $billing_vat;

?>

<h2><?php esc_html_e( 'Detalles de cliente', 'yith-woocommerce-request-a-quote' ); ?></h2>
<?php if ( empty( $billing_name ) && empty( $billing_surname ) ) : ?>
	<p>
		<strong><?php esc_html_e( 'Nombre:', 'yith-woocommerce-request-a-quote' ); ?></strong> <?php echo esc_html( $user_name ); ?>
	</p>
<?php endif; ?>

<p><?php echo wp_kses_post( $formatted_address ); ?></p>

<p><strong><?php esc_html_e( 'Correo:', 'yith-woocommerce-request-a-quote' ); ?></strong>
	<a href="mailto:<?php echo esc_html( $raq_data['user_email'] ); ?>"><?php echo esc_html( $raq_data['user_email'] ); ?></a>
</p>

<?php if ( '' !== $billing_vat ) : ?>
	<p>
		<strong><?php esc_html_e( 'IVA de facturación:', 'yith-woocommerce-request-a-quote' ); ?></strong> <?php echo esc_html( $billing_vat ); ?>
	</p>
<?php endif; ?>

<?php if ( '' !== $billing_phone ) : ?>
	<p>
		<strong><?php esc_html_e( 'Teléfono de facturación:', 'yith-woocommerce-request-a-quote' ); ?></strong> <?php echo esc_html( $billing_phone ); ?>
	</p>
<?php endif;

// Retro compatibility.
$af1 = $order->get_meta( 'ywraq_customer_additional_field', true );
if ( ! empty( $af1 ) ) {
	printf( '<p><strong>%s</strong>: %s</p>', esc_html( get_option( 'ywraq_additional_text_field_label' ) ), esc_html( $af1 ) );
}

$af2 = $order->get_meta( 'ywraq_customer_additional_field_2', true );
if ( ! empty( $af2 ) ) {
	printf( '<p><strong>%s</strong>: %s</p>', esc_html( get_option( 'ywraq_additional_text_field_label_2' ) ), esc_html( $af2 ) );
}

$af3 = $order->get_meta( 'ywraq_customer_additional_field_3', true );
if ( ! empty( $af3 ) ) {
	printf( '<p><strong>%s</strong>: %s</p>', esc_html( get_option( 'ywraq_additional_text_field_label_3' ) ), esc_html( $af3 ) );
}

$af4 = $order->get_meta( 'ywraq_customer_other_email_content', true );

if ( ! empty( $af4 ) ) {
	printf( '<p>%s</p>', esc_html( $af4 ) );
}

do_action( 'woocommerce_email_footer', $email );
?>

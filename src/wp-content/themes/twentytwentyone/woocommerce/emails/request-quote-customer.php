<?php
/**
 * This file belongs to the YIT Plugin Framework.
 *
 * This source file is subject to the GNU GENERAL PUBLIC LICENSE (GPL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://www.gnu.org/licenses/gpl-3.0.txt
 *
 * @package YITH Woocommerce Request A Quote
 */

/**
 * HTML Template Email Request a Quote
 *
 * @since   1.0.0
 * @author  YITH
 *
 * @package YITH Woocommerce Request A Quote
 * @version 2.2.7
 * @var $raq_data          array
 * @var $email_heading     array
 * @var $email             string
 * @var $email_description string
 * @var $sent_to_admin     bool
 * @var $plain_text        string
 */
$mail_options      = get_option( 'woocommerce_ywraq_email_settings' );
$order_id          = $raq_data['order_id'];
$order             = wc_get_order( $order_id ); //phpcs:ignore
$customer          = $order instanceof WC_Order ? $order->get_meta( '_customer_user' ) : 0;
$page_detail_admin = false;
$quote_number      = apply_filters( 'ywraq_quote_number', $raq_data['order_id'] );
do_action( 'woocommerce_email_header', $email_heading, $email );

?>

<p><?php echo wp_kses_post( $email_description ); ?></p>


<?php
wc_get_template(
	'emails/request-quote-table.php',
	array(
		'raq_data'   => $raq_data,
		'email_type' => $email->id,
	),
	'',
	YITH_YWRAQ_TEMPLATE_PATH . '/'
);
?>
<p></p>

<?php if ( ( 0 !== (int) $customer && ( get_option( 'ywraq_enable_order_creation', 'yes' ) === 'yes' ) ) ) : ?>
	<p>
	<?php
		$show_details = sprintf( '<a href="%s">#%s</a>', esc_url( YITH_YWRAQ_Order_Request()->get_view_order_url( $order_id ) ), esc_html( $quote_number ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo esc_html( __( 'Puedes ver los detalles:', 'yith-woocommerce-request-a-quote' ) ) . ' ' . wp_kses_post( apply_filters( 'ywraq_request_quote_email_show_detail', $show_details, $order_id ) )
	?>
	</p>
<?php endif ?>


<?php if ( ! empty( $raq_data['user_message'] ) ) : ?>
	<h2><?php esc_html_e( 'Tu mensaje', 'yith-woocommerce-request-a-quote' ); ?></h2>
	<p><?php echo wp_kses_post( stripslashes( $raq_data['user_message'] ) ); ?></p>
<?php endif ?>
<h2><?php esc_html_e( 'Tus detalles', 'yith-woocommerce-request-a-quote' ); ?></h2>

<?php
if ( ! isset( $raq_data['from_checkout'] ) ) {
	$country_code = isset( $raq_data['user_country'] ) ? $raq_data['user_country'] : '';

	foreach ( $raq_data as $key => $field ) {

		if ( ! isset( $field['id'] ) ) {
			continue;
		};

		$avoid_key = array(
			'customer_id',
			'raq_content',
			'user_country',
			'user_message',
			'user_email',
			'user_name',
			'order_id',
			'lang',
			'message',
			'user_additional_field',
			'user_additional_field_2',
			'user_additional_field_3',
		);

		if ( in_array( $key, $avoid_key, true ) ) {
			continue;
		}

		$field_type = strtolower( $field['type'] );

		switch ( $field_type ) {

			case 'ywraq_heading':
				?>
				<h3><?php echo esc_html( $field['label'] ); ?></h3>
				<?php
				break;

			case 'email':
				?>
				<p><strong><?php echo esc_html( $field['label'] ); ?></strong>: <a
						href="mailto:<?php echo esc_attr( ( $field['value'] ) ); ?>"><?php echo esc_html( $field['value'] ); ?></a>
				</p>
				<?php
				break;

			case 'country':
				$countries = WC()->countries->get_countries();
				?>
				<p>
					<strong><?php echo esc_html( $field['label'] ); ?></strong>: <?php echo esc_html( $countries[ $country_code ] ); ?>
				</p>
				<?php
				break;

			case 'state':
				$states = WC()->countries->get_states( $country_code );
				$state  = $states[ $field['value'] ]
				?>
				<p><strong><?php echo esc_html( $field['label'] ); ?></strong>
					: <?php echo esc_html( ( '' === $state ? $field['value'] : $state ) ); ?></p>
				<?php
				break;

			case 'ywraq_multiselect':
				?>
				<p>
					<strong><?php echo esc_html( $field['label'] ); ?></strong>: <?php echo wp_kses_post( implode( ', ', $field['value'] ) ); ?>
				</p>
				<?php
				break;

			case 'checkbox':
				$value = ( 1 === intval( $field['value'] ) ) ? apply_filters( 'yith_wraq_checkbox_yes_text', 'Yes' ) : apply_filters( 'yith_wraq_checkbox_no_text', 'No' );
				?>
				<p><strong><?php echo esc_html( $field['label'] ); ?></strong>: <?php echo wp_kses_post( $value ); ?>
				</p>
				<?php
				break;


			default:
				if ( 'ywraq_upload' !== $field_type ) {
					?>
					<p><strong><?php echo esc_html( $field['label'] ); ?></strong>
						: <?php echo wp_kses_post( $field['value'] ); ?></p>
					<?php
				}
		}
	}
} else {
	do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email );
}
?>

<?php if ( ! empty( $raq_data['user_additional_field'] ) || ! empty( $raq_data['user_additional_field_2'] ) || ! empty( $raq_data['user_additional_field_3'] ) ) : ?>
	<h2><?php esc_html_e( 'Tus campos adicionales', 'yith-woocommerce-request-a-quote' ); ?></h2>

	<?php if ( ! empty( $raq_data['user_additional_field'] ) ) : ?>
		<p><?php printf( '<strong>%s</strong>: %s', esc_html( get_option( 'ywraq_additional_text_field_label' ) ), esc_html( $raq_data['user_additional_field'] ) ); ?></p>
	<?php endif ?>

	<?php if ( ! empty( $raq_data['user_additional_field_2'] ) ) : ?>
		<p><?php printf( '<strong>%s</strong>: %s', esc_html( get_option( 'ywraq_additional_text_field_label_2' ) ), esc_html( $raq_data['user_additional_field_2'] ) ); ?></p>
	<?php endif ?>

	<?php if ( ! empty( $raq_data['user_additional_field_3'] ) ) : ?>
		<p><?php printf( '<strong>%s</strong>: %s', esc_html( get_option( 'ywraq_additional_text_field_label_3' ) ), esc_html( $raq_data['user_additional_field_3'] ) ); ?></p>
	<?php endif ?>

<?php endif ?>
<?php

do_action( 'woocommerce_email_footer', $email );

?>

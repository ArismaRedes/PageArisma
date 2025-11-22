<?php
/**
 * This file belongs to the YIT Plugin Framework.
 *
 * This source file is subject to the GNU GENERAL PUBLIC LICENSE (GPL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://www.gnu.org/licenses/gpl-3.0.txt
 *
 * My Quotes
 *
 * Shows recent orders on the account page
 *
 * @package YITH Woocommerce Request A Quote
 * @since   1.0.0
 * @version 2.2.7
 * @author  YITH
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! apply_filters( 'yith_ywraq_before_print_my_account_my_quotes', true ) ) {
	return;
}

do_action('yith_ywraq_before_my_quotes');

$text_align = is_rtl() ? 'right' : 'left';

$customer_quotes = wc_get_orders(
	apply_filters(
		'ywraq_my_account_my_quotes_query',
		array(
			'limit'     => 15,
			'ywraq_raq' => 'yes',
			'customer'  => get_current_user_id(),
			'status'    => array_merge( YITH_YWRAQ_Order_Request()->raq_order_status, array_keys( wc_get_order_statuses() ) ),
		)
	)
);

$hide_price = get_option( 'ywraq_hide_price', 'no' );


?>

<h2 class="ywraq_my_account_quotes_title"><?php echo wp_kses_post( apply_filters( 'ywraq_my_account_my_quotes_title', __( 'Mis cotizaciones', 'yith-woocommerce-request-a-quote' ) ) ); ?></h2>

<?php if ( $customer_quotes ) : ?>

	<table class="shop_table shop_table_responsive my_account_quotes my_account_orders">

		<thead>
		<tr>
			<th class="order-number">
				<span class="nobr"><?php esc_html_e( 'Número de cotización', 'yith-woocommerce-request-a-quote' ); ?></span>
			</th>
			<th class="order-date"><span
					class="nobr"><?php esc_html_e( 'Fecha', 'yith-woocommerce-request-a-quote' ); ?></span>
			<th class="total"><span
					class="nobr"><?php esc_html_e( 'Total', 'yith-woocommerce-request-a-quote' ); ?></span>
			<th class="order-status"></th>

		</tr>
		</thead>

		<tbody>
		<?php

		foreach ( $customer_quotes as $customer_order ) {

			$order_id   = $customer_order->get_id();
			$order      = $customer_order; //phpcs:ignore
			$item_count = $order->get_item_count();

			$is_a_quote = true;
			if ( ! $is_a_quote || 0 === $item_count ) {
				continue;
			}


			$order_date = $customer_order->get_date_created();
			$order_lang = $order->get_meta( 'wpml_language' );

			$show_price = 'no' === $hide_price && 'ywraq-new' !== $order->get_status();

			?>
			<tr class="quotes"
				data-url="<?php echo esc_url( YITH_YWRAQ_Order_Request()->get_view_order_url( $order_id ) ); ?>">
				<td class="quotes-number"
					data-title="<?php esc_attr_e( 'Orden número', 'yith-woocommerce-request-a-quote' ); ?>">
					#<?php echo esc_html( $order->get_order_number() ); ?>
				</td>
				<td class="quotes-date" data-title="<?php esc_attr_e( 'Fecha', 'yith-woocommerce-request-a-quote' ); ?>">
					<time datetime="<?php echo esc_attr( gmdate( 'Y-m-d', strtotime( $order_date ) ) ); ?>"
						title="<?php echo esc_attr( strtotime( $order_date ) ); ?>"><?php echo wp_kses_post( date_i18n( get_option( 'date_format' ), strtotime( $order_date ) ) ); ?></time>
				</td>
				<td class="quotes-total" data-title="<?php esc_html_e( 'Total', 'yith-woocommerce-request-a-quote' ); ?>">
					<?php
					if ( $show_price ) {
						$totals = $order->get_total(); //phpcs:ignore

						echo wp_kses_post( wc_price( $totals, array( 'currency' => $order->get_currency() ) ) );

						if ( YITH_Request_Quote()->enabled_checkout() && in_array( $order->get_status(), apply_filters( 'ywraq_valid_order_statuses_for_payment', array( 'pending', 'ywraq-accepted' ), $order ), true ) ) {
							$checkout_url = ywraq_get_accepted_quote_page( $order );
							echo '<a href="' . esc_url( $checkout_url ) . '" class="button accept">' . esc_html( __( 'Pagar ahora', 'yith-woocommerce-request-a-quote' ) ) . '</a>';
						}
					} else {
						echo '-';
					}
					?>
				</td>
				<td class="quotes-status" style="text-align:<?php echo esc_attr( $text_align ); ?>; white-space:nowrap;" data-title="<?php esc_html_e( 'Estado', 'yith-woocommerce-request-a-quote' ); ?>">
					<?php ywraq_get_order_status_tag( $order->get_status() ); ?>
				</td>
			</tr>
			<?php
		}
		?>
		</tbody>
	</table>


<?php else : ?>
	<p class="ywraq-no-quote-in-list"><?php esc_html_e( 'No hay solicitud de cotización disponible.', 'yith-woocommerce-request-a-quote' ); ?></p>
<?php endif; 
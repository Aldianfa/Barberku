<?php

namespace App\Contract;

use App\Models\Sale;

interface POSContract
{
    /**
     * Process a checkout from cart data inside a database transaction.
     *
     * @param array $checkoutData Contains: customer_id (null for walk-in), cashier_id, branch_id, subtotal, discount, tax, grand_total, payment_method, amount_paid, reference_no, items (array of [type => service/product, id, qty, price, discount, subtotal]), use_membership (bool)
     * @return Sale
     */
    public function processCheckout(array $checkoutData): Sale;

    /**
     * Update an existing sale invoice inside a database transaction, adjusting product stock levels.
     *
     * @param int $saleId
     * @param array $checkoutData
     * @return Sale
     */
    public function updateCheckout(int $saleId, array $checkoutData): Sale;
}

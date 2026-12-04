<?php

/**
 * Fixed service fee added to the price tenants and guests see.
 * The landlord's saved price is never changed.
 *
 * Under ₦500,000            ₦25,000
 * ₦500,000 – ₦2,000,000     ₦50,000
 * ₦2,000,000 – ₦10,000,000  ₦150,000
 * ₦10,000,000 – ₦50,000,000 ₦500,000
 * ₦50,000,000 and above     ₦1,000,000
 */
function homy_service_fee($price)
{
    $price = (float) $price;

    if ($price < 500000) {
        return 25000;
    }
    if ($price < 2000000) {
        return 50000;
    }
    if ($price < 10000000) {
        return 150000;
    }
    if ($price < 50000000) {
        return 500000;
    }

    return 1000000;
}

function homy_public_price($price)
{
    return (float) $price + homy_service_fee($price);
}

function homy_money($amount)
{
    return '₦' . number_format((float) $amount);
}

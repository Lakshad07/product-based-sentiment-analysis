<?php
// price_config.php

define('ACTUAL_PRICE_MULTIPLIER', 45); // Multiply the original price by 45
define('DISCOUNT_PRICE_MULTIPLIER', 36); // Multiply the original price by 36 for discounted price

// Function to format the price in INR (Indian Rupee)
function format_inr($amount) {
    // Round the amount to two decimal places
    $amount = number_format($amount, 2, '.', '');
    
    // Split into integer and decimal parts
    $parts = explode('.', $amount);
    $int = $parts[0];
    $decimal = $parts[1];

    // Format the integer part with commas
    $int_len = strlen($int);
    if ($int_len > 3) {
        $last3 = substr($int, -3);
        $rest = substr($int, 0, $int_len - 3);
        $rest = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest);
        $formatted = $rest . ',' . $last3;
    } else {
        $formatted = $int;
    }

    return '₹' . $formatted . '.' . $decimal;
}
?>

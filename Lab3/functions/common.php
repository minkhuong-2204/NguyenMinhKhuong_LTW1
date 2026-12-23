<?php

function formatPrice($price, $currency = "đ", $decimals = 0)
{
    return number_format($price, $decimals, ",", ".") . "$currency";
}

function getTotalQuantity($products)
{
    $total = 0;

    foreach ($products as $product) {
        $total += $product['quantity'];
    }

    return $total;
}

function getTotalPrice($products)
{
    $total = 0;
    foreach ($products as $product) {
        $total += $product['quantity'] * $product['price'];
    }
    return $total;
}

function showProductTable($products, $tableTitle, $currency = "đ", $decimals = 0)
{
    echo "<h3 class='mt-4 mb-3'>$tableTitle</h3>";
    echo "<table class='table table-bordered table-hover table-striped align-middle'>";
    echo "
        <thead class='table-dark text-center'>
            <tr>
                <th width='60'>STT</th>
                <th width='120'>Mã SP</th>
                <th>Tên sản phẩm</th>
                <th width='120'>Số lượng</th>
                <th width='180'>Giá nhập</th>
            </tr>
        </thead>
        <tbody>
    ";
    foreach ($products as $key => $product) {
        echo "<tr>";
        echo "<td class='text-center'>" . ($key + 1) . "</td>";
        echo "<td>{$product['id']}</td>";
        echo "<td>{$product['proname']}</td>";
        echo "<td class='text-center'>{$product['quantity']}</td>";
        echo "<td class='text-end'>" . formatPrice($product['price'], $currency, $decimals) . "</td>";
        echo "</tr>";
    }
    echo "
        </tbody>
        <tfoot class='table-warning fw-bold'>
            <tr>
                <td colspan='3' class='text-end'>Tổng cộng</td>
                <td class='text-center'>" . getTotalQuantity($products) . "</td>
                <td></td>
            </tr>
        </tfoot>
    ";
    echo "</table>";
}

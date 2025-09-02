<?php
// $products dikirim dari controller

echo '<!DOCTYPE html>';
echo '<html lang="id">';
echo '<head>';
echo '<meta charset="UTF-8">';
echo '<title>Daftar Produk</title>';
echo '</head>';
echo '<body>';

echo '<h1>Daftar Produk dari Database</h1>';

echo '<table border="1" cellpadding="5" cellspacing="0">';
echo '<tr><th>ID</th><th>Nama Produk</th><th>Harga</th></tr>';

foreach($products as $product){
    echo '<tr>';
    echo '<td>'.$product['id'].'</td>';
    echo '<td>'.$product['name'].'</td>';
    echo '<td>Rp '.number_format($product['price'],0,',','.').'</td>';
    echo '</tr>';
}

echo '</table>';

echo '</body>';
echo '</html>';

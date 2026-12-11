<?php

require_once ('./Jasa.php');
require_once ('./VirtualAccount.php');
require_once ('./Qris.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\Qris;

$produk = new Jasa();

$produk->setKode('P0001')->setNama('Laptop')->setHarga('10000000')->setStok(5);



echo "Produk: " . $produk->getNama();
echo "<br/>";

echo "Harga: " . $produk->getHarga();
echo "<br/>";

echo "Stok: " . $produk->getStok();
echo "<br/>";

echo "Pajak: " . $produk->getStok() . "%";
echo "<br/>";

echo "Total harga setelah pajak: Rp." . $produk->total();

echo "<br/>";
echo "Pembayaran: " . $produk->payment(new Qris());
echo "<br/>";
echo "Pembayaran: " . $produk->payment(new VirtualAccount());
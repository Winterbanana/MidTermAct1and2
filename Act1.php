<?php
echo "<h3>Basic Product List ===</h3>";

$productNames = ["Smartphone", "Laptop", "Tablet", "Smartwatch", "Wireless Earbuds"];
$productPrices = [15000, 45000, 12000, 8000, 3000];

echo "Products: " . implode(", ", $productNames) . "<br>";
echo "First product price: ₱" . $productPrices[0] . "<br>";
echo "Last product price: ₱" . $productPrices[count($productPrices) - 1] . "<br><br>";


echo "<h3>Detailed Product View</h3>";

$laptop = [
    "name" => "Laptop",
    "price" => 45000,
    "brand" => "TechMaster",
    "inStock" => true,
    "description" => "A powerful laptop for work and gaming."
];

echo "Name: " . $laptop["name"] . "<br>";
echo "Price: ₱" . $laptop["price"] . "<br>";
echo "Brand: " . $laptop["brand"] . "<br>";
echo "Available: " . ($laptop["inStock"] ? "Yes" : "No") . "<br>";
echo "Description: " . $laptop["description"] . "<br>";

$laptop["warranty"] = "2 years";
echo "Warranty: " . $laptop["warranty"] . "<br><br>";

echo "<h3>Full Catalog</h3>";

$catalog = [
    ["id" => 1, "name" => "Smartphone", "price" => 15000, "inStock" => true],
    ["id" => 2, "name" => "Laptop", "price" => 45000, "inStock" => true],
    ["id" => 3, "name" => "Tablet", "price" => 12000, "inStock" => false],
    ["id" => 4, "name" => "Smartwatch", "price" => 8000, "inStock" => true],
    ["id" => 5, "name" => "Wireless Earbuds", "price" => 3000, "inStock" => true]
];

foreach ($catalog as $product) {
    echo "- " . $product["name"] . " (₱" . $product["price"] . ")<br>";
}
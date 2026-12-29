<?php
// Name: Shadrack Kintoh | Student ID: 22489871 | Question: 2
declare(strict_types=1);

class Product
{
    protected string $name;
    protected float $price;
    private string $sku;

    public function __construct(string $name, float $price, string $sku)
    {
        $this->name = $name;
        $this->price = $price;
        $this->sku = $sku;
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function applyDiscount(float $percentage): void
    {
        if ($percentage < 0 || $percentage > 100) {
            throw new InvalidArgumentException("Invalid discount percentage.");
        }

        $this->price -= $this->price * ($percentage / 100);
    }

    public function getSummary(): string
    {
        return "{$this->name} ({$this->sku}) - GHS " .
            number_format($this->price, 2);
    }
}

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            " | Expiry Date: {$this->expiryDate}";
    }
}

class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
        $this->warrantyMonths = $warrantyMonths;
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            " | Warranty: {$this->warrantyMonths} months";
    }
}

class SmartPhone extends ElectronicItem
{
    private int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        $this->storageGB = $storageGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            " | Storage: {$this->storageGB}GB";
    }
}

// Testing inheritance
$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-06-01");
$food2 = new FoodItem("Cooking Oil", 85.00, "FD-002", "2027-12-31");

$electronic = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);

$phone = new SmartPhone("Smartphone", 3200.00, "SP-001", 24, 256);

echo "FOOD ITEMS\n";
echo $food1->getSummary() . PHP_EOL;
echo $food2->getSummary() . PHP_EOL;

echo "\nEXPIRY CHECK\n";
echo "Rice expired: " . ($food1->isExpired("2026-12-28") ? "Yes" : "No") . PHP_EOL;
echo "Cooking Oil expired: " . ($food2->isExpired("2026-12-28") ? "Yes" : "No") . PHP_EOL;

echo "\nELECTRONICS\n";
echo $electronic->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo "\nDISCOUNT TEST\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;

echo "\nINHERITANCE CHECK\n";
echo "Phone is a Product: " . ($phone instanceof Product ? "Yes" : "No") . PHP_EOL;
echo "Phone parent class: " . get_parent_class($phone) . PHP_EOL;
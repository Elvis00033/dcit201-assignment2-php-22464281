<?php
declare(strict_types=1);

// Osei Elvis Owusu, 22464281, Question 2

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

    public function getPrice(): float
    {
        return $this->price;
    }

    public function applyDiscount(float $percent): void
    {
        $this->price *= (100 - $percent) / 100;
    }

    public function getSummary(): string
    {
        return "{$this->name} ({$this->getSku()}) - GHS " . number_format($this->price, 2);
    }
}

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expiry: {$this->expiryDate}";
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
        return parent::getSummary() . " | Warranty: {$this->warrantyMonths} months";
    }
}

class SmartPhone extends ElectronicItem
{
    private int $storageGb;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        $this->storageGb = $storageGb;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGb}GB";
    }
}

$expiredFood = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2025-12-31");
$freshFood = new FoodItem("Fresh Milk", 18.50, "FD-002", "2027-06-30");
$laptop = new ElectronicItem("Laptop", 3500.00, "EL-001", 24);
$phone = new SmartPhone("Galaxy A54", 2800.00, "PH-001", 12, 256);

$today = "2026-12-27";

echo "{$expiredFood->getSummary()}\n";
echo "{$freshFood->getSummary()}\n";
echo "{$laptop->getSummary()}\n";
echo "{$phone->getSummary()}\n";
echo "Jasmine Rice expired: " . ($expiredFood->isExpired($today) ? "yes" : "no") . "\n";
echo "Fresh Milk expired: " . ($freshFood->isExpired($today) ? "yes" : "no") . "\n";

$phone->applyDiscount(10);
echo "Phone after 10% discount: {$phone->getSummary()}\n";
echo "SmartPhone is a Product: " . ($phone instanceof Product ? "yes" : "no") . "\n";
echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";

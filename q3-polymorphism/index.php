<?php
declare(strict_types=1);
// Name: Shadrack Kintoh | Student ID: 22489871 | Question: 3

enum Network: string
{
    case MTN = "MTN";
    case Telecel = "Telecel";
    case AirtelTigo = "AirtelTigo";
}

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException("Phone number must contain 10 digits and begin with 0.");
        }
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return "Bank Transfer (" . $this->bankName . ")";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "%s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

// Testing the different payment methods
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("Ghana Commercial Bank")
];

$totalFees = 0.0;

echo "PAYMENT METHODS\n";

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . PHP_EOL;
    $totalFees += $payment->getFee(200.00);
}

echo "\nTOTAL FEES: GHS " . number_format($totalFees, 2) . PHP_EOL;

// Testing invalid mobile money number
echo "\nINVALID PAYMENT TEST\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
    echo checkout($invalidPayment, 200.00);
} catch (InvalidArgumentException $error) {
    echo "Error: " . $error->getMessage() . PHP_EOL;
}

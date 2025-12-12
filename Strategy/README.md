# Strategy Design Pattern - PHP Example

This project demonstrates the Strategy Design Pattern in PHP.

## Structure
- `src/Model` → Product object that uses discount strategies
- `src/Strategies` → StrategyInterface and discount strategy implementations (NoDiscountStrategy, PercentageDiscountStrategy, BuyOneGetOneFreeStrategy)
- `src/Context` → Context class that executes strategies
- `public/index.php` → Example usage

## How to run
1. Install dependencies:
```composer dump-autoload ```
2. Run:
```php -S localhost:8000 -t public```
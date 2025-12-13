# Observer Design Pattern - PHP Example

This project demonstrates the Observer Design Pattern in PHP.

## Structure
- `src/Models` → Order class that implements SubjectInterface
- `src/Observers` → ObserverInterface and observer implementations (EmailObserver, SmsObserver, LogObserver)
- `src/Subjects` → SubjectInterface for subject classes
- `public/index.php` → Example usage

## How to run
1. Install dependencies:
```composer dump-autoload ```
2. Run:
```php -S localhost:8000 -t public```
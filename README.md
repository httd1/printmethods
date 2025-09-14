# PrintMethods

You may use this package with ```httd1/TelegramPhp```

## Installation
```shell
composer require httd1/PrintMethods
```

## Example

```php
use PrintMethods\PrintMethods;

// Simulate sending a message
PrintMethods::sendMessage([
    'chat_id' => 123456789,
    'text' => 'Hello, world!'
]);
```

**Output:**
```json
{
    "method": "sendMessage",
    "chat_id": 123456789,
    "text": "Hello, world!"
}
```
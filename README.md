# transmission-mos.ru

Static/PHP site for transmission repair service in Moscow.

## Deploy

Upload the repository contents to the hosting document root.

For form submissions, create `config.php` near `send.php`:

```php
<?php
return [
    'telegram_bot_token' => 'YOUR_TOKEN',
    'telegram_chat_id' => 'YOUR_CHAT_ID',
];
```

`config.php` is ignored by Git to avoid publishing secrets.

## Gallery

Upload images to `/photo`. The `/gallery` page reads this folder automatically.

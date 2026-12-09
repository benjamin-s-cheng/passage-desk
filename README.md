# passage-desk

PHP front door for a small corpus. A question is scored against passages. Under the threshold the script refuses.

```
php bin/ask.php "what cone does the kiln top out at"
php bin/ask.php "who won the league"
php tests/answer_test.php
```

The second command should refuse. There is no football note in this folder.

## Framework modules

Laravel controllers, services, and policies live in `app/`. Routes are in `routes/api.php`. The policy classes are plain PHP, so they can be read without booting Laravel. The controllers use Laravel's request and JSON response.

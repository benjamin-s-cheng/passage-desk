# passage-desk

PHP front door for a small corpus. A question is scored against passages. Under the threshold the script refuses.

```
php bin/ask.php "what cone does the kiln top out at"
php bin/ask.php "who won the league"
php tests/answer_test.php
```

The second command should refuse. There is no football note in this folder.

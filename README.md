# teto-word-of-the-day

**Teto Word Of The Day** · https://nikt.cloud/api/v1/teto/

```
$ curl -s https://nikt.cloud/api/v1/teto/
{"Teto Word Of The Day!":"BGP IS JUST GOSSIP","date":"2026-12-21"}
```

* the word depends only on the date (Europe/Warsaw), so it stays the same all day
* `?date=2027-04-01` shows the word for another day
* words live in `words.txt`, one per line, max 56 chars (that's what fits in the `/etc/issue` box on my server)
* a cron job at midnight pulls it and puts it in the console banner
* just a single php file, no database, no docker, no nothing

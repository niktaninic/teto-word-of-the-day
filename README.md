# teto-api

**Teto Word Of The Day** · https://nikt.cloud/api/v1/teto/

```
$ curl -s https://nikt.cloud/api/v1/teto/
{"Teto Word Of The Day!":"BAGUETTE","date":"2026-12-21"}
```

* słowo zależy tylko od daty (Europe/Warsaw) · cały dzień to samo · `?date=2027-04-01` pokaże inny dzień
* lista w `slowa.txt` · jedno na linijkę · max 56 znaków bo tyle mieści ramka w `/etc/issue` na i7
* czyta to `teto-issue.sh` na i7 (crontab roota o północy) i wrzuca w baner konsoli
* zwykły plik php na CT 116 (strony) · bez bazy, bez dockera, bez niczego

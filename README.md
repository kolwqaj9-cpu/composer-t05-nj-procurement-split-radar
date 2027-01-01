# t05-nj-procurement-split-radar (PHP Composer)

Air-gapped NJ procurement split-purchase and anomaly screening wrapper over 660,425 public purchasing rows.

- Certificate gate: https://determinationdata.com/statutory-desk/?sku=t05-nj-procurement-split-radar&gate=certificate&src=packagist
- Facts: 660,425 NJ YourMoney agency purchasing rows, split-purchase anomaly flags, Ed25519 certificate

```php
echo \DeterminationData\NjSplitRadar\Gate::url('packagist');
```

Thin wrapper only; no dataset is bundled. The gate above issues the certificate tier.

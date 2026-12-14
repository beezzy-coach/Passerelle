## Ticket

Closes #

## Ce que fait cette PR

<!-- 2 ou 3 phrases. Une capture d'écran si l'interface change. -->

## Comment tester

1.

## Checklist

- [ ] `vendor/bin/phpstan analyse` et `vendor/bin/phpunit` passent
- [ ] Le `TODO (PAS-0XX)` et le `markTestSkipped` du test du ticket sont retirés
- [ ] Testé **au clavier seul** (Tab, Maj+Tab, Entrée, Espace, Échap) : tout est atteignable, le focus est visible
- [ ] Testé avec un lecteur d'écran (NVDA, VoiceOver ou Orca) si l'interface change
- [ ] Le texte reste lisible à 200 % de zoom et en contraste renforcé
- [ ] Aucune donnée de demande d'aménagement n'est visible par une personne non autorisée (règle R-02)
- [ ] Pas de `dump()` oublié, pas de secret commité

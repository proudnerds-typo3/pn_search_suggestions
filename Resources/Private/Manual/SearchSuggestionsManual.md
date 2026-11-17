---
version: '1.0'
date: '2026-10-29'
---

# Zoeksuggesties

Met zoeksuggesties zet je bij een belangrijke zoekterm zelf gekozen links boven de
zoekresultaten van de website. Zoekt een bezoeker op "parkeren", dan staat de pagina
over de parkeervergunning bovenaan, ook als de zoekfunctie die zelf lager zou zetten.
Het werkt zoals gesponsorde resultaten in een zoekmachine, maar de webredactie
bepaalt wat er staat.

## Zo werken zoeksuggesties

- Een zoeksuggestie bestaat uit een **zoekwoord** (record **Searchword**) met een of
  meer **resultaten** (record **Result**). Een resultaat is een titel, een link en
  eventueel een korte beschrijving.
- De resultaten verschijnen alleen als de hele zoekopdracht van de bezoeker gelijk is
  aan het zoekwoord. Hoofdletters maken niet uit en een vraagteken telt niet mee. Het
  zoekwoord `parkeren` werkt dus voor "Parkeren" en "parkeren?", maar niet voor
  "parkeren centrum" of "parkeer".
- De resultaten staan alleen op de eerste pagina van de zoekresultaten, in de
  volgorde die je bij het zoekwoord hebt ingesteld.
- Een resultaat waarvan de link nergens heen gaat, bijvoorbeeld naar een verborgen of
  verwijderde pagina, wordt niet getoond.
- De pagina waar een resultaat naar verwijst, kan daaronder ook nog als gewoon
  zoekresultaat staan.

## Waar je de zoeksuggesties vindt

Alle zoekwoorden en resultaten staan in één map in de paginaboom. Die map heeft de
beheerder bij de inrichting van de website aangewezen. Zoekwoorden in een andere map
tellen niet mee. Weet je niet welke map het is, vraag het dan aan de beheerder.

Open de map met de module **Content > Records**. Je ziet daar twee lijsten:
**Searchword** en **Result**.

## Een zoeksuggestie maken

### Eerst de resultaten

Maak eerst de resultaten, want die kies je daarna bij het zoekwoord.

1. Maak in de map een nieuw record van het type **Result**.
2. Vul de velden in en sla op.

| Veld | Wat vul je in |
| --- | --- |
| Title | De titel die bezoekers zien. Dit is de klikbare kop van het resultaat. Verplicht. |
| Link | Waar het resultaat naartoe gaat: een pagina, een bestand of een adres buiten de website. Kies het met de knop naast het veld. Verplicht. |
| Description | Een korte toelichting onder de titel. Niet verplicht. |

Hetzelfde resultaat kun je aan meerdere zoekwoorden koppelen. Je hoeft het dus maar
één keer te maken.

### Dan het zoekwoord

1. Maak in dezelfde map een nieuw record van het type **Searchword**.
2. Vul bij **Keyword** het zoekwoord in, zoals bezoekers het intypen.
3. Kies bij **Results** de resultaten: klik in de lijst **Available Items** op een
   resultaat, dan komt het in **Selected Items** te staan. Zet de resultaten met de
   pijlknoppen naast die lijst in de goede volgorde.
4. Sla op.

De lijst **Available Items** toont alle resultaten van de hele installatie, op
alfabetische volgorde van de titel. Werk je met meer websites in één installatie, let
dan op dat je het resultaat van de goede website kiest.

### Meer schrijfwijzen

Een zoekwoord werkt alleen voor precies die tekst. Zoeken bezoekers op verschillende
manieren naar hetzelfde, maak dan per schrijfwijze een zoekwoord, bijvoorbeeld
`parkeren`, `parkeervergunning` en `parkeerkaart`, en koppel er dezelfde resultaten aan.

Maak geen twee zoekwoorden met dezelfde tekst. Dan geldt alleen het zoekwoord dat
het laatst is gewijzigd.

## Tijdelijk tonen of uitzetten

- Met de schakelaar **Visible** zet je een zoekwoord of resultaat aan of uit.
- Met **Publish Date** en **Expiration Date** op het tabblad **Access** laat je een
  zoekwoord of resultaat alleen in een bepaalde periode zien, bijvoorbeeld tijdens een
  campagne.
- Zet je één resultaat uit, dan blijven de andere resultaten van dat zoekwoord gewoon
  zichtbaar.

## Kapotte links

TYPO3 controleert de links van de resultaten, in het veld **Link** en in de tekst
bij **Description**, met de linkcontrole, de module
**Link Management > Check Links**. Is de link van een resultaat kapot, dan zie je dat
in de module **Records**:

- de regel van het resultaat krijgt een rode achtergrond en het waarschuwingsteken
  **Broken link**;
- bovenin verschijnt de melding **Broken links detected** met het aantal resultaten
  met een kapotte link.

Pas de link aan of verwijder het resultaat. De markering verdwijnt pas als de
linkcontrole opnieuw heeft gedraaid.

## Controleren op de website

Zoek na het opslaan zelf op de website op het zoekwoord en kijk of de resultaten
bovenaan staan. Zie je ze niet, controleer dan:

- of je precies het zoekwoord hebt gezocht, zonder extra woorden;
- of het zoekwoord en de resultaten zichtbaar zijn en binnen hun publicatieperiode
  vallen;
- of de links van de resultaten nog werken;
- of het zoekwoord in de map voor zoeksuggesties staat.

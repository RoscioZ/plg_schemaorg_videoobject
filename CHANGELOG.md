# Changelog — Schema.org - VideoObject (`plg_schemaorg_videoobject`)

> 🇮🇹 **Italiano** | 🇬🇧 **English below**

---

## 🇮🇹 Italiano

### — 2026-12-27
- **Aggiunto:** Collegamento del server di aggiornamento nativo (`<updateservers>`) al repository GitHub dedicato `RoscioZ/plg_schemaorg_videoobject`.
- **Aggiunto:** Dichiarazione esplicita dei file lingua `it-IT` ed `en-GB` e dei metadati autore nel manifest `videoobject.xml`.

### — 2026-12-26
- **Aggiunto:** Campo `creatorUrl` per collegare l'URL ufficiale dell'autore o organizzazione (`Person` / `Organization`) nello schema `VideoObject`.
- **Corretto:** Rimozione preventiva di `required="true"` dal subform `forms/schemaorg.xml` per evitare errori di validazione client-side negli articoli che non utilizzano `VideoObject`.

### — 2026-12-26
- **Rilascio iniziale:** Plugin nativo per Joomla! 6 con supporto completo a `VideoObject` nella scheda *Schema* degli articoli, normalizzazione miniature locali (`SchemaorgPrepareImageTrait`), conversione automatica ISO 8601 per `uploadDate` e `duration`, e gestione indipendente di `embedUrl` e `contentUrl`.

---

## 🇬🇧 English

### — 2026-12-27
- **Added:** Connected Joomla!'s native update server (`<updateservers>`) to the dedicated GitHub repository `RoscioZ/plg_schemaorg_videoobject`.
- **Added:** Explicit declaration of `it-IT` and `en-GB` language files and author metadata in `videoobject.xml`.

### — 2026-12-26
- **Added:** `creatorUrl` field to link the official URL of the video creator or organization (`Person` / `Organization`) inside `VideoObject`.
- **Fixed:** Removed `required="true"` attributes from `forms/schemaorg.xml` subform fields to prevent client-side validation errors on articles not using `VideoObject`.

### — 2026-12-26
- **Initial release:** Native Joomla! 6 plugin adding `VideoObject` support to the article *Schema* tab, automatic local thumbnail URL normalization (`SchemaorgPrepareImageTrait`), automatic ISO 8601 conversion for `uploadDate` and `duration`, and independent `embedUrl` / `contentUrl` fields.

---

## Environment Compatibility / Compatibilità Ambiente

| Version / Versione | Joomla! CMS | PHP | Notes / Note |
| :--- | :--- | :--- | :--- |
| `1.0.2` | Joomla! 6.x | PHP 8.1 – 8.4 | Full compatibility with `BeforeCompileHeadEvent` and `SchemaorgPluginTrait` |

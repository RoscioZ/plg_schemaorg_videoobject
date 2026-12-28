# Schema.org - VideoObject (`plg_schemaorg_videoobject`) for Joomla! 6

[![CI Watch](https://img.shields.io/github/actions/workflow/status/RoscioZ/plg_schemaorg_videoobject/compatibility-watch.yml?branch=main&label=CI%20Watch&logo=github)](https://github.com/RoscioZ/plg_schemaorg_videoobject/actions)
[![Release](https://img.shields.io/github/v/release/RoscioZ/plg_schemaorg_videoobject?label=releases&color=blue)](https://github.com/RoscioZ/plg_schemaorg_videoobject/releases)
![Joomla! 6](https://img.shields.io/badge/Joomla!-6.x-5091CD?logo=joomla&logoColor=white)
![PHP 8.1 - 8.5](https://img.shields.io/badge/PHP-8.1%20--%208.5-777BB4?logo=php&logoColor=white)
![License GPL-2.0](https://img.shields.io/badge/License-GPL--2.0-green)

> 🇮🇹 **Italiano** | 🇬🇧 **English below**

---

## 🇮🇹 Italiano

Plugin nativo per **Joomla! 6** che estende la scheda **Schema** degli articoli con il tipo **`VideoObject`**, generando automaticamente dati strutturati JSON-LD validi per i risultati arricchiti video di Google.

### Caratteristiche principali
- **Integrazione nativa nella scheda *Schema* di Joomla! 6:** nessun duplicato JSON-LD e piena compatibilità con il `@graph` nativo del CMS.
- **Gestione intelligente delle miniature:** normalizzazione automatica delle immagini locali (rimozione del suffisso `#joomlaImage://...` e conversione in URL assoluto) con fallback su miniatura esterna (`thumbnailUrlExternal`).
- **Conversione automatica dei formati ISO 8601:** trasforma automaticamente la data di caricamento (`uploadDate`) con il fuso orario del sito e la durata (`duration`) da `MM:SS` / `HH:MM:SS` a formato standard `PTxHxMxS`.
- **Supporto completo a URL e Autore:** gestisce in modo indipendente `embedUrl` e `contentUrl`, oltre a `creator` (*Person* / *Organization*) e `creatorUrl`.
- **Aggiornamenti nativi Joomla! 6** integrati tramite `<updateservers>` su GitHub.

### Requisiti
- **Joomla! CMS:** `6.0` o superiore
- **PHP:** `8.1` o superiore (testato su PHP `8.4`)

### Installazione e Aggiornamenti
1. Scarica l'ultimo pacchetto `.zip` dalla sezione **Releases** (a destra nella pagina principale del repository `RoscioZ/plg_schemaorg_videoobject`).
2. Nel pannello di amministrazione di Joomla! vai su **Sistema → Installa → Estensioni** e carica l'archivio `.zip`.
3. Attiva il plugin **Schema.org - VideoObject** in **Sistema → Gestione → Plugin**.
4. Gli aggiornamenti successivi verranno segnalati automaticamente in **Sistema → Aggiorna → Estensioni**.

---

## 🇬🇧 English

Native **Joomla! 6** plugin extending the article **Schema** tab with the **`VideoObject`** type, automatically generating valid JSON-LD structured data for Google Video Rich Results.

### Key Features
- **Native integration in Joomla! 6 *Schema* tab:** zero duplicate JSON-LD blocks and full compatibility with Joomla!'s native `@graph`.
- **Smart thumbnail handling:** automatically cleans local image paths (`#joomlaImage://...` suffix removal) and converts them into absolute URLs, with fallback to external thumbnail URLs (`thumbnailUrlExternal`).
- **Automatic ISO 8601 formatting:** converts upload dates (`uploadDate`) with the site's timezone and video durations (`duration`) from `MM:SS` / `HH:MM:SS` into standard `PTxHxMxS` format.
- **Full URL & Creator support:** independently handles `embedUrl` and `contentUrl`, as well as `creator` (*Person* / *Organization*) and `creatorUrl`.
- **Native Joomla! 6 updates** powered by GitHub `<updateservers>`.

### Requirements
- **Joomla! CMS:** `6.0` or higher
- **PHP:** `8.1` or higher (tested on PHP `8.4`)

### Installation & Updates
1. Download the latest `.zip` package from the **Releases** section on the right sidebar of `RoscioZ/plg_schemaorg_videoobject`.
2. In your Joomla! administrator panel go to **System → Install → Extensions** and upload the `.zip` archive.
3. Enable **Schema.org - VideoObject** under **System → Manage → Plugins**.
4. Future updates will automatically appear under **System → Update → Extensions**.

---

## License
Released under **GNU General Public License v2.0 or later** (`GPL-2.0`).

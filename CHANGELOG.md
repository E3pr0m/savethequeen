# Changelog — invoice.php

Tutte le modifiche sono state apportate rispetto al file originale in `php di partenza/invoice.php`.

---

## [2026-04-12] — Edit by GiuliaP

### Aggiunto
- **Dati destinatario nella dichiarazione di libera esportazione** (righe 255–278 e 328–354):
  il testo "con destinazione:" è seguito da un blocco indirizzo strutturato riga per riga,
  ricavato dai campi di fatturazione dell'ordine WooCommerce. Campi opzionali (azienda,
  seconda riga indirizzo, stato, CAP+città) compaiono solo se valorizzati.
  Layout prodotto:
  `Nome Cognome / Azienda (se presente) / Via / Via 2 (se presente) / CAP Città / Stato (se presente) / Paese`.

### Modificato
- **Calcolo IVA Inclusa — workaround scorporo manuale**: il valore dell'IVA non viene più letto da
  `get_total_tax()` (che restituisce un importo errato a causa di un problema WooCommerce con lo
  scorporo IVA sulla spedizione), ma calcolato come `get_total() × 0,18033`.
  - `get_total()` restituisce il totale lordo dell'ordine (prodotti + spedizione, IVA inclusa).
  - Il coefficiente `0,18033` corrisponde allo scorporo dell'aliquota al 22%: `22 ÷ 122 ≈ 0,18033`.
  - Esempio: ordine da 227,00 € → IVA = 227 × 0,18033 ≈ **40,93 €**.
  - Il calcolo originale con `get_total_tax()` è conservato commentato nel codice per un eventuale ripristino rapido.
  - **Bugfix intermedio**: prima versione usava `get_subtotal()` (netto prodotti senza spedizione),
    corretta con `get_total()` per includere anche la spedizione nel base di calcolo.

### Corretto
- **Fatal error `get_formatted_number()`** (riga 245): il metodo non esiste sulla classe
  `WPO\IPS\Documents\DocumentNumber`. Sostituito con cast a stringa `(string) $this->get_number()`,
  che sfrutta il `__toString()` nativo della classe e restituisce il numero documento formattato
  (es. `2026-0042`). Il fallback al numero ordine WooCommerce rimane invariato.

### Modificato
- **Dichiarazione di libera esportazione — da immagine statica a template PHP dinamico** (righe 282–385):
  la dichiarazione Extra-UE, precedentemente resa con l'immagine `dichiarazione-extraeu.png`, è stata
  sostituita con un template HTML/PHP generato dinamicamente a runtime. Vantaggi: dati aggiornati ad
  ogni ordine senza interventi manuali, testo sempre selezionabile/ricercabile nel PDF.
  - **Intestazione aziendale** (righe 290–308): tabella con indirizzo completo di MARCO FANTINI S.R.L.
    (tel., fax, e-mail, P.IVA, REA, capitale sociale) e logo Save the Queen caricato da
    `/wp-content/uploads/savethequeenlogo.png` via `WP_CONTENT_URL` (larghezza fissa `70mm` per mPDF).
  - **Corpo dichiarazione con variabili dinamiche** (righe 318–370):
    - `$proforma_number` — numero documento WPO formattato, con fallback al numero ordine WooCommerce.
    - `$order_date_formatted` — data creazione ordine in formato `dd/mm/yyyy` tramite `date_i18n()`.
    - `$dest_country_name` — nome paese di fatturazione risolto dalla lista WooCommerce (`WC()->countries->get_countries()`).
  - **7 esenzioni normative** elencate (regolamenti CEE su dual-use, CITES, pellicce, beni culturali,
    strumenti di tortura, Iran, sostanze chimiche/ozono).
  - **Salto pagina forzato** (`page-break-before: always`) per garantire che la dichiarazione parta
    sempre su pagina nuova rispetto alla fattura.
  - **Piè di pagina** con campo data e spazio timbro/firma MARCO FANTINI SRL.

---

## [2026-04-11] — Edit by GiuliaP

### Aggiunto
- **Blocco Extra-UE** (righe 229–274): nuova sezione condizionale visibile solo per ordini con paese di fatturazione fuori dall'Unione Europea.
  - Lista dei 27 paesi UE per il controllo del paese di fatturazione.
  - Dichiarazione esportatore con numero EORI (`IT03683030484`) e origine preferenziale italiana/UE.
  - Campo manuale per data e numero tracking.
  - Indirizzo mittente: `MARCO FANTINI SRL, VIA DEL PARADISO 118E, 50013 CAMPI BISENZIO (FI)`.
  - Immagine `dichiarazione-extraeu.png` (larghezza `220mm`) per la dichiarazione di libera esportazione.

### Modificato
- **Blocco Composizione** (righe 131–143): refactoring dell'indentazione e semplificazione dei commenti. La logica rimane invariata.
- **Blocco HS Code** (righe 145–157): refactoring dell'indentazione e semplificazione dei commenti. La logica rimane invariata.
- **Sezione totali** (righe 199–219): riformattazione con indentazione pulita e struttura `<tfoot>` inline. La logica di inserimento della riga "IVA Inclusa" dopo la spedizione rimane invariata.

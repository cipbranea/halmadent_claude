# Specificatii Modul CRM - Leads (Clienti Potentiali)

**Versiune:** 1.0  
**Data:** 2026-04-16  
**Surse analiza:** mefi.ro (screenshots), modul halmadent Vanzari/Contacte  

---

## 1. Scop si context

Modulul **Leads** urmareste ciclul de vanzare de la prima interactiune cu un potential client pana la conversia in client activ sau inchiderea lead-ului. Include managementul sarcinilor, al reminderurilor si al ofertelor (proformate), cu suport complet pentru echipe de vanzari.

**Comparatie cu modulul existent Contacte:**

| Aspect | Contacte (existent) | Leads (nou) |
|--------|---------------------|-------------|
| Focus | Interactiune punctuala | Ciclu complet de vanzare |
| Status | in lucru / finalizat / revenire | Pipeline configurbil cu etape |
| Entitate | Legat de client existent | Client potential (nou) |
| Actiuni | Solutionare simpla | Sarcini, memento, note, oferte |
| Pipeline | Nu | Da (etape vizuale) |
| Prioritate | Nu | Scazuta / Medie / Ridicata |

---

## 2. Entitati principale

### 2.1 Lead (Client Potential)

Entitatea centrala a modulului.

**Tabel: `leads`**

| Camp | Tip | Obligatoriu | Descriere |
|------|-----|-------------|-----------|
| `leadid` | INT PK AUTO | - | Cheie primara |
| `tip_client` | ENUM('PF','PJ') | Da | Persoana fizica / juridica |
| `nume` | VARCHAR(100) | Da | Numele (PF: prenume inclus) |
| `prenume` | VARCHAR(100) | Nu | Prenume (optional pentru PF) |
| `functie` | VARCHAR(100) | Nu | Functia in companie |
| `telefon` | VARCHAR(30) | Nu | Nr. telefon (cu prefix international) |
| `telefon_prefix` | VARCHAR(5) | Nu | Prefix tara (ex: +40) |
| `email` | VARCHAR(150) | Nu | Adresa email |
| `website` | VARCHAR(200) | Nu | URL site web |
| `companie` | VARCHAR(200) | Nu | Denumire companie |
| `cui` | VARCHAR(20) | Nu | CUI (PJ) sau Seria CI (PF) |
| `regcom` | VARCHAR(30) | Nu | Nr. Registrul Comertului |
| `adresa` | VARCHAR(250) | Nu | Adresa completa |
| `oras` | VARCHAR(100) | Nu | Oras |
| `judet` | VARCHAR(100) | Nu | Judet |
| `tara` | VARCHAR(100) | Nu | Tara (default: Romania) |
| `status_id` | INT FK | Da | FK -> `lead_status.status_id` |
| `prioritate` | ENUM('Scazuta','Medie','Ridicata') | Da | Prioritate (default: Medie) |
| `sursa` | ENUM('Facebook','Google','Recomandare','Showroom','Site','Teren','Altele') | Nu | Sursa lead-ului |
| `angajat_id` | INT FK | Nu | FK -> `angajati.angajatid` - responsabil |
| `public` | TINYINT(1) | Da | 1=vizibil tuturor, 0=privat |
| `etichete` | VARCHAR(500) | Nu | Etichete separate prin virgula |
| `observatii` | TEXT | Nu | Note libere |
| `data_creat` | DATETIME | Da | Data creare (auto) |
| `data_ultimul_contact` | DATE | Nu | Data ultimei interactiuni |
| `data_ultima_schimbare_status` | DATETIME | Nu | Timestamp schimbare status |
| `clientid` | INT FK | Nu | FK -> `clienti.clientid` dupa conversie |
| `isActive` | TINYINT(1) | Da | 1=activ, 0=sters logic |

---

### 2.2 Status Lead

Status-urile sunt configurabile (pipeline flexibil).

**Tabel: `lead_status`**

| Camp | Tip | Descriere |
|------|-----|-----------|
| `status_id` | INT PK AUTO | Cheie primara |
| `nume` | VARCHAR(100) | Denumire status |
| `culoare` | VARCHAR(20) | Cod culoare hex (ex: #3498db) |
| `ordine` | INT | Ordinea in pipeline |
| `tip` | ENUM('pipeline','final_pozitiv','final_negativ') | Tip etapa |
| `isActive` | TINYINT(1) | 1=activ |

**Status-uri initiale (conform mefi):**

| Ordine | Nume | Tip | Culoare |
|--------|------|-----|---------|
| 1 | I) Prospect | pipeline | #5bc0de |
| 2 | II) Identificarea nevoilor | pipeline | #428bca |
| 3 | III) Ofertare | pipeline | #f0ad4e |
| 4 | IV) Revenire raspuns oferta | pipeline | #d9534f |
| 5 | Amana decizia | pipeline | #777777 |
| 6 | Clienti | final_pozitiv | #5cb85c |
| 7 | Pierduti | final_negativ | #d9534f |
| 8 | Eliminati | final_negativ | #333333 |

---

### 2.3 Grupuri Lead

Grupurile se stocheaza in tabelele comune `category` / `category_value`, deja existente in sistem.

**Inregistrare in `category`:**

| categoryID | categoryName |
|------------|--------------|
| 6 (nou) | crm_grupuri |

**Valori in `category_value`** (`categoryID = 6`):

| catName | obs | isActive |
|---------|-----|----------|
| Consultanta | - | 1 |
| Distributie | - | 1 |
| Horeca | - | 1 |
| Prestari servicii | - | 1 |
| Productie | - | 1 |

Campurile relevante din `category_value`: `catID` (PK), `categoryID` (FK), `catName`, `isActive`.  
Administrarea valorilor se face din modulul existent de Configurare categorii (nu necesita tabel nou).

**Tabel: `lead_grupuri_map`** (relatie many-to-many lead <-> category_value)

| Camp | Tip | Descriere |
|------|-----|-----------|
| `leadid` | INT FK | FK -> `leads.leadid` |
| `catID` | INT FK | FK -> `category_value.catID` |

---

### 2.4 Urmatori Lead

**Tabel: `lead_urmatori`**

| Camp | Tip | Descriere |
|------|-----|-----------|
| `id` | INT PK AUTO | |
| `leadid` | INT FK | |
| `angajat_id` | INT FK | FK -> `angajati` |

---

### 2.5 Note (Notite)

**Tabel: `lead_note`**

| Camp | Tip | Obligatoriu | Descriere |
|------|-----|-------------|-----------|
| `nota_id` | INT PK AUTO | - | |
| `leadid` | INT FK | Da | |
| `angajat_id` | INT FK | Da | Autorul notitei |
| `continut` | TEXT | Da | Textul notitei (suport HTML/rich-text) |
| `data_creat` | DATETIME | Da | |
| `data_modificat` | DATETIME | Nu | |
| `isActive` | TINYINT(1) | Da | |

---

### 2.6 Sarcini (Tasks)

**Tabel: `lead_sarcini`**

| Camp | Tip | Obligatoriu | Descriere |
|------|-----|-------------|-----------|
| `sarcina_id` | INT PK AUTO | - | |
| `leadid` | INT FK | Da | |
| `angajat_id` | INT FK | Da | Responsabil |
| `titlu` | VARCHAR(200) | Da | Titlu sarcina |
| `descriere` | TEXT | Nu | Detalii sarcina |
| `termen` | DATE | Nu | Data limita |
| `prioritate` | ENUM('Scazuta','Medie','Ridicata') | Da | |
| `status` | ENUM('deschis','in_lucru','finalizat','anulat') | Da | |
| `data_creat` | DATETIME | Da | |
| `data_finalizat` | DATETIME | Nu | |
| `isActive` | TINYINT(1) | Da | |

---

### 2.7 Memento (Reminders)

**Tabel: `lead_memento`**

| Camp | Tip | Obligatoriu | Descriere |
|------|-----|-------------|-----------|
| `memento_id` | INT PK AUTO | - | |
| `leadid` | INT FK | Da | |
| `angajat_id` | INT FK | Da | |
| `titlu` | VARCHAR(200) | Da | |
| `data_memento` | DATETIME | Da | Cand se declanseaza |
| `canal` | ENUM('sistem','email','sms') | Da | Modalitate notificare |
| `notificat` | TINYINT(1) | Da | 0=asteptare, 1=trimis |
| `data_creat` | DATETIME | Da | |
| `isActive` | TINYINT(1) | Da | |

---

### 2.8 Interactiuni

**Tabel: `lead_interactiuni`**

| Camp | Tip | Obligatoriu | Descriere |
|------|-----|-------------|-----------|
| `interactiune_id` | INT PK AUTO | - | |
| `leadid` | INT FK | Da | |
| `angajat_id` | INT FK | Da | |
| `tip` | ENUM('apel','sms','whatsapp','email','vizita','altele') | Da | |
| `directie` | ENUM('inbound','outbound') | Nu | |
| `descriere` | TEXT | Nu | |
| `durata_sec` | INT | Nu | Durata apel in secunde |
| `data_interactiune` | DATETIME | Da | |
| `isActive` | TINYINT(1) | Da | |

---

### 2.9 Proforma

**Tabel: `lead_proforma`**

| Camp | Tip | Obligatoriu | Descriere |
|------|-----|-------------|-----------|
| `proforma_id` | INT PK AUTO | - | |
| `leadid` | INT FK | Nu | Client potential (daca nu e client final) |
| `clientid` | INT FK | Nu | FK -> `clienti` (daca e client final) |
| `nr_proforma` | VARCHAR(50) | Da | Format: PROFORMA-XXXX |
| `angajat_emitent` | INT FK | Da | FK -> `angajati` |
| `data_emisa` | DATE | Da | |
| `data_expirare` | DATE | Nu | |
| `valuta` | ENUM('RON','EUR','USD') | Da | |
| `curs_valutar` | DECIMAL(10,4) | Nu | Curs la data emiterii |
| `status` | ENUM('Schita','Trimis','Expirat','Refuzat','Acceptat') | Da | |
| `tip_reducere` | ENUM('per_reper','per_total') | Nu | |
| `reducere_procent` | DECIMAL(5,2) | Nu | % reducere totala |
| `reducere_valoare` | DECIMAL(10,2) | Nu | Reducere fixa totala |
| `subtotal` | DECIMAL(12,2) | Da | Fara TVA, fara reducere |
| `total_reducere` | DECIMAL(12,2) | Da | Valoare reducere aplicata |
| `total_fara_tva` | DECIMAL(12,2) | Da | |
| `total_tva` | DECIMAL(12,2) | Da | |
| `total` | DECIMAL(12,2) | Da | Total cu TVA |
| `total_ron` | DECIMAL(12,2) | Nu | Echivalent RON daca valuta != RON |
| `mesaj_client` | TEXT | Nu | Mesaj afisat pe proforma |
| `termeni_conditii` | TEXT | Nu | |
| `etichete` | VARCHAR(300) | Nu | |
| `referinta` | VARCHAR(100) | Nu | Referinta interna |
| `proiect` | VARCHAR(200) | Nu | |
| `data_creat` | DATETIME | Da | |
| `isActive` | TINYINT(1) | Da | |

**Tabel: `lead_proforma_det`** (linii proforma)

| Camp | Tip | Obligatoriu | Descriere |
|------|-----|-------------|-----------|
| `det_id` | INT PK AUTO | - | |
| `proforma_id` | INT FK | Da | |
| `articol_id` | INT FK | Nu | FK -> `articole` (optional) |
| `titlu` | VARCHAR(300) | Da | Denumire produs/serviciu |
| `descriere` | TEXT | Nu | |
| `cantitate` | DECIMAL(10,3) | Da | |
| `pret_unitar` | DECIMAL(12,4) | Da | Fara TVA |
| `reducere_procent` | DECIMAL(5,2) | Nu | % reducere per reper |
| `cota_tva` | DECIMAL(5,2) | Da | ex: 21, 19, 9, 5, 0 |
| `valoare_fara_tva` | DECIMAL(12,2) | Da | Calculat |
| `valoare_tva` | DECIMAL(12,2) | Da | Calculat |
| `valoare_total` | DECIMAL(12,2) | Da | Cu TVA |
| `ordine` | INT | Nu | Ordinea in tabel |

---

## 3. Pipeline si statusuri

### 3.1 Tranzitii permise

```
Prospect --> Identificarea nevoilor --> Ofertare --> Revenire raspuns oferta
                                                  --> Amana decizia (poate reveni)
                                                  --> Clienti [FINAL POZITIV]
                                                  --> Pierduti [FINAL NEGATIV]

Orice etapa --> Eliminati [FINAL NEGATIV - nu mai apare in pipeline normal]
```

### 3.2 Actiuni la schimbare status

| Tranzitie | Actiune automata |
|-----------|-----------------|
| -> Clienti | Convertire lead in `clienti` (creare inregistrare in tabel clienti) |
| -> Pierduti / Eliminati | Inactivare sarcini deschise, trimitere notificare manager |
| Orice schimbare | Actualizare `data_ultima_schimbare_status`, log in jurnal |

---

## 4. Actiuni disponibile

### 4.1 Actiuni pe lead individual

| Actiune | Descriere | Permisiune |
|---------|-----------|-----------|
| Adauga lead | Creare lead nou | PERM_CRM create |
| Editeaza | Modificare campuri profil | PERM_CRM update |
| Schimba status | Mutare in alt pas pipeline | PERM_CRM update |
| Adauga nota | Notita libera | PERM_CRM update |
| Adauga sarcina | Task cu termen si responsabil | PERM_CRM update |
| Adauga memento | Reminder cu notificare | PERM_CRM update |
| Logheaza interactiune | Apel, SMS, email, vizita | PERM_CRM update |
| Emite proforma | Creare proforma legata de lead | PERM_CRM create |
| Converteste in client | Creare client din lead | PERM_CRM update |
| Sterge | Stergere logica | PERM_CRM delete |
| Printeza | Fisa lead PDF | PERM_CRM read |
| Jurnal | Istoric modificari | PERM_CRM read |

### 4.2 Actiuni bulk (pe selectie multipla)

| Actiune | Campuri afectate |
|---------|-----------------|
| Schimba status | `status_id` |
| Schimba sursa | `sursa` |
| Adauga in grup | `lead_grupuri_map` (FK -> `category_value.catID`) |
| Schimba responsabil | `angajat_id` |
| Seteaza prioritate | `prioritate` |
| Seteaza vizibilitate | `public` |
| Adauga etichete | `etichete` |
| Actualizeaza ultimul contact | `data_ultimul_contact` |
| Sterge selectate | `isActive = 0` |

---

## 5. Interfata utilizator

### 5.1 Grid principal (lista leads)

**Coloane afisate:**
- Data creare
- Nume (+ companie pentru PJ)
- Email, Telefon
- Status (badge colorat)
- Responsabil
- Prioritate (icon colorat)
- Ultimul contact
- Actiuni rapide (dropdown inline)

**Filtre disponibile:**
- Status (selectie multipla)
- Responsabil
- Prioritate
- Sursa
- Grup
- Interval data creare
- Vizibilitate (public/privat)
- Cautare text (nume, companie, email, telefon)

**Panel contor statusuri** — numara lead-urile pe fiecare etapa, vizibil deasupra gridului.

### 5.2 Fisa lead (detaliu)

Structurata cu tab-uri:

| Tab | Continut |
|-----|----------|
| Profil | Campuri editabile ale lead-ului |
| Contacte | Persoane de contact asociate |
| Notite | Lista note cu adaugare inline |
| Sarcini | Tasks cu status si termen |
| Atasamente | Fisiere incarcate |
| Oferte | Oferte HalmaDent asociate |
| Proformate | Lista proformate emise |
| Memento | Remindere configurate |
| Interactiuni | Log apeluri, SMS, email, vizite |

**Panel lateral** (info rapida):
- Statusul curent cu buton schimbare
- Prioritate
- Responsabil + urmatori
- Sursa, Grupuri
- Contor interactiuni per tip (Apeluri / SMS / WhatsApp / Emailuri)
- Data creat, Data ultimul contact

---

## 6. API-uri necesare (endpoints AJAX)

Toate endpoint-urile folosesc pattern-ul existent: `req + 'ActionName'` (POST, JSON response).

### 6.1 Grid si navigare

| Endpoint | Metoda | Descriere |
|----------|--------|-----------|
| `LoadGridLeads` | POST | DataTables server-side - lista leads cu filtre |
| `getLeadDetails` | POST | Detalii complete lead (populate form + tabs) |
| `getLeadCounterStatus` | POST | Numarul de leads per status |

### 6.2 CRUD Lead

| Endpoint | Metoda | Parametri | Descriere |
|----------|--------|-----------|-----------|
| `saveLead` | POST | campuri din `leads` | Insert/update lead |
| `deleteLead` | POST | `leadid` | Stergere logica |
| `updateStatusLead` | POST | `leadid`, `status_id` | Schimbare status |
| `bulkActionLeads` | POST | `leadids[]`, `actiune`, `valoare` | Actiuni bulk |
| `convertLeadToClient` | POST | `leadid` | Creare client din lead |

### 6.3 Note

| Endpoint | Parametri | Descriere |
|----------|-----------|-----------|
| `saveLeadNota` | `leadid`, `continut` | Adauga/editeaza notita |
| `deleteLeadNota` | `nota_id` | Sterge notita |
| `LoadLeadNote` | `leadid` | Lista note pentru lead |

### 6.4 Sarcini

| Endpoint | Parametri | Descriere |
|----------|-----------|-----------|
| `saveLeadSarcina` | `leadid`, `titlu`, `termen`, `angajat_id`, `prioritate` | Adauga/editeaza sarcina |
| `updateStatusSarcina` | `sarcina_id`, `status` | Schimba status sarcina |
| `deleteLeadSarcina` | `sarcina_id` | Sterge sarcina |
| `LoadLeadSarcini` | `leadid` | Lista sarcini pentru lead |

### 6.5 Memento

| Endpoint | Parametri | Descriere |
|----------|-----------|-----------|
| `saveLeadMemento` | `leadid`, `titlu`, `data_memento`, `canal` | Adauga memento |
| `deleteLeadMemento` | `memento_id` | Sterge memento |
| `LoadLeadMemento` | `leadid` | Lista memento pentru lead |

### 6.6 Interactiuni

| Endpoint | Parametri | Descriere |
|----------|-----------|-----------|
| `saveLeadInteractiune` | `leadid`, `tip`, `directie`, `descriere`, `data_interactiune` | Logheaza interactiune |
| `deleteLeadInteractiune` | `interactiune_id` | Sterge interactiune |
| `LoadLeadInteractiuni` | `leadid` | Lista interactiuni |

### 6.7 Proforma

| Endpoint | Parametri | Descriere |
|----------|-----------|-----------|
| `saveLeadProforma` | campuri din `lead_proforma` + `det[]` | Creare/editare proforma |
| `deleteLeadProforma` | `proforma_id` | Sterge proforma |
| `updateStatusProforma` | `proforma_id`, `status` | Schimba status proforma |
| `LoadLeadProforma` | `leadid` | Lista proformate pentru lead |
| `getLeadProformaDetails` | `proforma_id` | Detalii proforma (populate form) |
| `printLeadProforma` | `proforma_id` | Generare PDF proforma |

### 6.8 Configurare

| Endpoint | Parametri | Descriere |
|----------|-----------|-----------|
| `LoadLeadStatusuri` | - | Lista statusuri configurate |
| `saveLeadStatus` | `status_id?`, `nume`, `culoare`, `ordine`, `tip` | Adauga/editeaza status |
| `deleteLeadStatus` | `status_id` | Sterge status (daca nu are leads) |
| `reorderLeadStatusuri` | `order[]` | Reordonare pipeline drag-drop |
| `LoadLeadGrupuri` | - | Lista grupuri din `category_value` WHERE `categoryID` = crm_grupuri |

---

## 7. Permisiuni

Constant nou: `PERM_CRM`

| Actiune | Nivel |
|---------|-------|
| Vizualizare grid | read |
| Vizualizare fisa lead | read |
| Adaugare lead | create |
| Editare lead | update |
| Schimbare status | update |
| Stergere | delete |
| Actiuni bulk | update |
| Configurare statusuri/grupuri | admin |

Adaugare in `config.php`:
```php
define('PERM_CRM', 'crm');
```

---

## 8. Schema SQL (creare tabele)

```sql
-- Status-uri pipeline
CREATE TABLE `lead_status` (
  `status_id` int(11) NOT NULL AUTO_INCREMENT,
  `nume` varchar(100) NOT NULL,
  `culoare` varchar(20) DEFAULT '#428bca',
  `ordine` int(11) DEFAULT 0,
  `tip` enum('pipeline','final_pozitiv','final_negativ') DEFAULT 'pipeline',
  `isActive` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`status_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Lead principal
CREATE TABLE `leads` (
  `leadid` int(11) NOT NULL AUTO_INCREMENT,
  `tip_client` enum('PF','PJ') NOT NULL DEFAULT 'PJ',
  `nume` varchar(100) NOT NULL,
  `prenume` varchar(100) DEFAULT NULL,
  `functie` varchar(100) DEFAULT NULL,
  `telefon` varchar(30) DEFAULT NULL,
  `telefon_prefix` varchar(5) DEFAULT '+40',
  `email` varchar(150) DEFAULT NULL,
  `website` varchar(200) DEFAULT NULL,
  `companie` varchar(200) DEFAULT NULL,
  `cui` varchar(20) DEFAULT NULL,
  `regcom` varchar(30) DEFAULT NULL,
  `adresa` varchar(250) DEFAULT NULL,
  `oras` varchar(100) DEFAULT NULL,
  `judet` varchar(100) DEFAULT NULL,
  `tara` varchar(100) DEFAULT 'Romania',
  `status_id` int(11) NOT NULL,
  `prioritate` enum('Scazuta','Medie','Ridicata') DEFAULT 'Medie',
  `sursa` enum('Facebook','Google','Recomandare','Showroom','Site','Teren','Altele') DEFAULT NULL,
  `angajat_id` int(11) DEFAULT NULL,
  `public` tinyint(1) DEFAULT 1,
  `etichete` varchar(500) DEFAULT NULL,
  `observatii` text,
  `data_creat` datetime NOT NULL,
  `data_ultimul_contact` date DEFAULT NULL,
  `data_ultima_schimbare_status` datetime DEFAULT NULL,
  `clientid` int(11) DEFAULT NULL,
  `isActive` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`leadid`),
  KEY `status_id` (`status_id`),
  KEY `angajat_id` (`angajat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Grupuri: nu necesita tabel nou, se folosesc category / category_value existente
-- Adaugare categorie 'crm_grupuri' in tabelul category:
INSERT INTO `category` (`categoryName`) VALUES ('crm_grupuri');
-- (retine categoryID-ul generat, ex: 6, si foloseste-l la INSERT-urile de mai jos)

-- Valori initiale grupuri in category_value:
INSERT INTO `category_value` (`categoryID`, `parent`, `catName`, `isActive`) VALUES
(6, 0, 'Consultanta', 1),
(6, 0, 'Distributie', 1),
(6, 0, 'Horeca', 1),
(6, 0, 'Prestari servicii', 1),
(6, 0, 'Productie', 1);

-- Relatie many-to-many lead <-> category_value (grup)
CREATE TABLE `lead_grupuri_map` (
  `leadid` int(11) NOT NULL,
  `catID` int(11) NOT NULL,
  PRIMARY KEY (`leadid`,`catID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Urmatori
CREATE TABLE `lead_urmatori` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `leadid` int(11) NOT NULL,
  `angajat_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lead_angajat` (`leadid`,`angajat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Note
CREATE TABLE `lead_note` (
  `nota_id` int(11) NOT NULL AUTO_INCREMENT,
  `leadid` int(11) NOT NULL,
  `angajat_id` int(11) NOT NULL,
  `continut` text NOT NULL,
  `data_creat` datetime NOT NULL,
  `data_modificat` datetime DEFAULT NULL,
  `isActive` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`nota_id`),
  KEY `leadid` (`leadid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Sarcini
CREATE TABLE `lead_sarcini` (
  `sarcina_id` int(11) NOT NULL AUTO_INCREMENT,
  `leadid` int(11) NOT NULL,
  `angajat_id` int(11) NOT NULL,
  `titlu` varchar(200) NOT NULL,
  `descriere` text,
  `termen` date DEFAULT NULL,
  `prioritate` enum('Scazuta','Medie','Ridicata') DEFAULT 'Medie',
  `status` enum('deschis','in_lucru','finalizat','anulat') DEFAULT 'deschis',
  `data_creat` datetime NOT NULL,
  `data_finalizat` datetime DEFAULT NULL,
  `isActive` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`sarcina_id`),
  KEY `leadid` (`leadid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Memento
CREATE TABLE `lead_memento` (
  `memento_id` int(11) NOT NULL AUTO_INCREMENT,
  `leadid` int(11) NOT NULL,
  `angajat_id` int(11) NOT NULL,
  `titlu` varchar(200) NOT NULL,
  `data_memento` datetime NOT NULL,
  `canal` enum('sistem','email','sms') DEFAULT 'sistem',
  `notificat` tinyint(1) DEFAULT 0,
  `data_creat` datetime NOT NULL,
  `isActive` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`memento_id`),
  KEY `leadid` (`leadid`),
  KEY `data_memento` (`data_memento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Interactiuni
CREATE TABLE `lead_interactiuni` (
  `interactiune_id` int(11) NOT NULL AUTO_INCREMENT,
  `leadid` int(11) NOT NULL,
  `angajat_id` int(11) NOT NULL,
  `tip` enum('apel','sms','whatsapp','email','vizita','altele') NOT NULL,
  `directie` enum('inbound','outbound') DEFAULT NULL,
  `descriere` text,
  `durata_sec` int(11) DEFAULT NULL,
  `data_interactiune` datetime NOT NULL,
  `isActive` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`interactiune_id`),
  KEY `leadid` (`leadid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Proforma header
CREATE TABLE `lead_proforma` (
  `proforma_id` int(11) NOT NULL AUTO_INCREMENT,
  `leadid` int(11) DEFAULT NULL,
  `clientid` int(11) DEFAULT NULL,
  `nr_proforma` varchar(50) NOT NULL,
  `angajat_emitent` int(11) NOT NULL,
  `data_emisa` date NOT NULL,
  `data_expirare` date DEFAULT NULL,
  `valuta` enum('RON','EUR','USD') DEFAULT 'RON',
  `curs_valutar` decimal(10,4) DEFAULT NULL,
  `status` enum('Schita','Trimis','Expirat','Refuzat','Acceptat') DEFAULT 'Schita',
  `tip_reducere` enum('per_reper','per_total') DEFAULT NULL,
  `reducere_procent` decimal(5,2) DEFAULT NULL,
  `reducere_valoare` decimal(10,2) DEFAULT NULL,
  `subtotal` decimal(12,2) DEFAULT 0,
  `total_reducere` decimal(12,2) DEFAULT 0,
  `total_fara_tva` decimal(12,2) DEFAULT 0,
  `total_tva` decimal(12,2) DEFAULT 0,
  `total` decimal(12,2) DEFAULT 0,
  `total_ron` decimal(12,2) DEFAULT NULL,
  `mesaj_client` text,
  `termeni_conditii` text,
  `etichete` varchar(300) DEFAULT NULL,
  `referinta` varchar(100) DEFAULT NULL,
  `proiect` varchar(200) DEFAULT NULL,
  `data_creat` datetime NOT NULL,
  `isActive` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`proforma_id`),
  KEY `leadid` (`leadid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Proforma linii
CREATE TABLE `lead_proforma_det` (
  `det_id` int(11) NOT NULL AUTO_INCREMENT,
  `proforma_id` int(11) NOT NULL,
  `articol_id` int(11) DEFAULT NULL,
  `titlu` varchar(300) NOT NULL,
  `descriere` text,
  `cantitate` decimal(10,3) NOT NULL DEFAULT 1,
  `pret_unitar` decimal(12,4) NOT NULL,
  `reducere_procent` decimal(5,2) DEFAULT NULL,
  `cota_tva` decimal(5,2) NOT NULL DEFAULT 21,
  `valoare_fara_tva` decimal(12,2) NOT NULL,
  `valoare_tva` decimal(12,2) NOT NULL,
  `valoare_total` decimal(12,2) NOT NULL,
  `ordine` int(11) DEFAULT 0,
  PRIMARY KEY (`det_id`),
  KEY `proforma_id` (`proforma_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Date initiale statusuri
INSERT INTO `lead_status` (`nume`, `culoare`, `ordine`, `tip`) VALUES
('I) Prospect', '#5bc0de', 1, 'pipeline'),
('II) Identificarea nevoilor', '#428bca', 2, 'pipeline'),
('III) Ofertare', '#f0ad4e', 3, 'pipeline'),
('IV) Revenire raspuns oferta', '#d9534f', 4, 'pipeline'),
('Amana decizia', '#777777', 5, 'pipeline'),
('Clienti', '#5cb85c', 6, 'final_pozitiv'),
('Pierduti', '#d9534f', 7, 'final_negativ'),
('Eliminati', '#333333', 8, 'final_negativ');

-- Grupurile sunt gestionate via category / category_value (vezi mai sus)
```

---

## 9. Fisiere de creat

### PHP (backend)

| Fisier | Descriere |
|--------|-----------|
| `app/page/PageCrm.php` | Controller principal - toate actiunile AJAX |
| `app/dbo/DboLeads.php` | Business logic leads |
| `app/dbo/DboLeadProforma.php` | Business logic proforma |
| `app/record/RecordLeads.php` | ORM tabel `leads` |
| `app/record/RecordLeadStatus.php` | ORM tabel `lead_status` |
| `app/record/RecordLeadNote.php` | ORM tabel `lead_note` |
| `app/record/RecordLeadSarcini.php` | ORM tabel `lead_sarcini` |
| `app/record/RecordLeadMemento.php` | ORM tabel `lead_memento` |
| `app/record/RecordLeadInteractiuni.php` | ORM tabel `lead_interactiuni` |
| `app/record/RecordLeadProforma.php` | ORM tabel `lead_proforma` |
| `app/record/RecordLeadProformaDet.php` | ORM tabel `lead_proforma_det` |

> **Nota:** Nu este necesar un Record nou pentru grupuri. Se reutilizeaza `RecordCategory` si `RecordCategory_value` existente. Administrarea valorilor de grupuri se face din setarile existente de categorii.|

### Views (frontend)

| Fisier | Descriere |
|--------|-----------|
| `web/view/default/crm/Leads.phtml` | Grid principal + filtre + panel statusuri |
| `web/view/default/crm/LeadFisa.phtml` | Fisa detaliata cu tab-uri |
| `web/view/default/crm/LeadProforma.phtml` | Formular emitere proforma |
| `web/view/default/crm/Configurare.phtml` | Configurare statusuri, grupuri, surse |

### JavaScript

| Fisier | Descriere |
|--------|-----------|
| `web/js/page/crm/Leads.js` | Grid, filtre, actiuni bulk |
| `web/js/page/crm/LeadFisa.js` | Tab-uri, note, sarcini, interactiuni |
| `web/js/page/crm/LeadProforma.js` | Calcule proforma, adaugare/editare linii |

### SQL

| Fisier | Descriere |
|--------|-----------|
| `sql/crm_leads.sql` | Schema completa + date initiale (vezi sectiunea 8) |

---

## 10. Rute de adaugat in routing.php

```php
// CRM - Leads
$routes['ro']['crm']                  = array('PageCrm', 'leads');
$routes['ro']['crm/leads']            = array('PageCrm', 'leads');
$routes['ro']['crm/lead']             = array('PageCrm', 'leadFisa');
$routes['ro']['crm/proforma']         = array('PageCrm', 'proforma');
$routes['ro']['crm/configurare']      = array('PageCrm', 'configurare');
```

---

## 11. Integrare cu module existente

| Modul | Integrare |
|-------|-----------|
| **Clienti** | La conversia lead -> client: creare automata in `clienti`, link `leads.clientid` |
| **Oferte** | Ofertele din `oferte` pot fi legate de un lead via `leadid` (camp de adaugat) |
| **Angajati** | Responsabil si urmatori selectati din `angajati WHERE isActive=1` |
| **Alerte** | Mementouri expirare genereaza alerte in sistemul existent (`alerts`) |
| **Vanzari/Contacte** | Contactele existente pot fi migrate/legate de leads |

---

*Document generat: 2026-04-16. Revizie necesara inainte de implementare pentru validare cu echipa.*

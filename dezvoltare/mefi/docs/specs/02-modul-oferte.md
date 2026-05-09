# Specificatii Modul Oferte (Versionate)

**Versiune:** 1.0  
**Data:** 2026-04-16  
**Surse analiza:** modul existent `vanzari/Oferte`, modul `vanzari/Comenzi`, tabele `oferte` + `oferte_det` din DB  

---

## 1. Scop si context

Modulul **Oferte** gestioneaza ciclul complet al unei oferte comerciale: de la creare, negociere (cu mai multe runde de modificari), trimitere catre client, pana la acceptare si convertire in **Comanda**.

**Principii cheie:**
- Structura identica cu `Comenzi`, fara legatura la miscari de stoc
- Fiecare salvare (update) creeaza automat o **versiune noua** — oferta curenta este intotdeauna cea mai recenta
- Istoricul complet al negocierii (ce s-a schimbat, cand, de catre cine) este vizibil
- O oferta acceptata se converteste cu un click in Comanda

**Stare actuala a modulului:**  
Tabelele `oferte` si `oferte_det` exista dar sunt incomplete fata de `comenzi`. View-ul `Oferte.phtml` exista dar e simplificat. DBO-urile sunt goale. **Necesita refactorizare + extensie** conform acestor specificatii.

---

## 2. Entitati

### 2.1 Oferta (header)

**Tabel: `oferte`** — se adauga/modifica campurile existente

#### Campuri existente (raman)

| Camp | Tip | Descriere |
|------|-----|-----------|
| `ofertaid` | INT PK AUTO | Cheie primara |
| `angajatid` | INT FK | Emisa de (angajat) |
| `clientid` | INT FK | Client |
| `adresaid` | INT FK | Adresa sediu social |
| `livrare_adresaid` | INT FK | Adresa livrare |
| `data` | DATETIME | Data ofertei |
| `valabil` | DATETIME | Data expirare oferta |
| `solicitare` | MEDIUMTEXT | Solicitare/cerinta client |
| `valoare` | DOUBLE(15,2) | Valoare totala RON (calculata) |
| `isActive` | TINYINT(1) | Stergere logica |

#### Campuri noi de adaugat

| Camp | Tip | Default | Descriere |
|------|-----|---------|-----------|
| `tip` | VARCHAR(4) | 'OF' | Tipul ofertei: OF=Oferta, PR=Proiect, SV=Service |
| `urgent` | TINYINT(1) | 0 | Flag urgenta |
| `tehn_v_id` | INT FK | NULL | Angajat responsabil vanzare |
| `versiune` | INT | 1 | Numarul versiunii curente |
| `status` | TINYINT(1) | 0 | Vezi sectiunea 3 — **inlocuieste campul existent** |
| `leadid` | INT FK | NULL | FK -> `leads.leadid` (daca vine din CRM) |
| `comandaid` | INT FK | NULL | FK -> `comenzi.comandaid` dupa conversie |
| `observatii_interne` | TEXT | NULL | Note vizibile doar intern |
| `reducere_procent` | DOUBLE(5,2) | 0 | Reducere globala % pe total oferta |

#### Camp de inlocuit

`status` existent: `ENUM(0,1,2)` cu valorile 'in curs / pregatire / finalizata' — **se extinde** la 6 valori (vezi sectiunea 3).

---

### 2.2 Detalii oferta (linii)

**Tabel: `oferte_det`** — se adauga campuri la cele existente

#### Campuri existente (raman, cu redenumire interna)

| Camp | Tip | Descriere |
|------|-----|-----------|
| `of_det_id` | INT PK AUTO | |
| `ofertaid` | INT FK | |
| `of_articolid` | INT FK | Articol din nomenclator |
| `of_ext_articolid` | INT | Cod articol extern |
| `of_parent` | INT | Parinte (pentru pachete) |
| `of_denumire` | MEDIUMTEXT | Denumire produs/serviciu |
| `of_serie` | VARCHAR(45) | Serie echipament |
| `of_cant` | DOUBLE(15,2) | Cantitate |
| `of_pret` | DOUBLE(15,2) | Pret unitar RON |
| `of_pretEuro` | DOUBLE(15,2) | Pret unitar EUR |
| `of_garantie` | INT | Garantie luni |
| `of_comanda` | INT | Flag "de comandat" |
| `of_observatii` | TEXT | Observatii interne |
| `isActive` | TINYINT(1) | |

#### Campuri noi de adaugat

| Camp | Tip | Default | Descriere |
|------|-----|---------|-----------|
| `of_observatii_client` | TEXT | NULL | Observatii vizibile clientului |
| `of_reducere_procent` | DOUBLE(5,2) | 0 | Reducere % per linie |
| `ordine` | INT | 0 | Ordinea de afisare |

---

### 2.3 Versiuni oferta (snapshot header)

**Tabel NOU: `oferte_versiuni`**

Stocat automat la fiecare save (update). Contine starea completa a headerului ofertei INAINTE de modificare.

| Camp | Tip | Descriere |
|------|-----|-----------|
| `versiune_id` | INT PK AUTO | |
| `ofertaid` | INT FK | FK -> `oferte.ofertaid` |
| `versiune` | INT | Numarul versiunii (1, 2, 3...) |
| `angajatid` | INT | Cine a emis aceasta versiune |
| `clientid` | INT | |
| `adresaid` | INT | |
| `data_oferta` | DATETIME | Data din oferta la momentul versiunii |
| `valabil` | DATETIME | |
| `solicitare` | MEDIUMTEXT | |
| `valoare` | DOUBLE(15,2) | |
| `status` | TINYINT(1) | |
| `reducere_procent` | DOUBLE(5,2) | |
| `observatii_interne` | TEXT | |
| `modificat_de` | INT FK | FK -> `angajati.angajatid` - cine a salvat |
| `data_modificare` | DATETIME | Timestamp salvare |
| `nota_modificare` | VARCHAR(300) | Motiv/nota pt modificare (optional) |

---

### 2.4 Versiuni detalii (snapshot linii)

**Tabel NOU: `oferte_versiuni_det`**

| Camp | Tip | Descriere |
|------|-----|-----------|
| `vdet_id` | INT PK AUTO | |
| `versiune_id` | INT FK | FK -> `oferte_versiuni.versiune_id` |
| `ofertaid` | INT | |
| `versiune` | INT | Redundant, util pentru query direct |
| `of_det_id` | INT | ID-ul original al liniei (pentru tracking) |
| `of_articolid` | INT | |
| `of_denumire` | MEDIUMTEXT | |
| `of_serie` | VARCHAR(45) | |
| `of_cant` | DOUBLE(15,2) | |
| `of_pret` | DOUBLE(15,2) | |
| `of_pretEuro` | DOUBLE(15,2) | |
| `of_garantie` | INT | |
| `of_reducere_procent` | DOUBLE(5,2) | |
| `of_observatii` | TEXT | |
| `of_observatii_client` | TEXT | |

---

## 3. Statusuri oferta

| Valoare | Denumire | Descriere | Tranzitii posibile |
|---------|----------|-----------|-------------------|
| 0 | Draft | Oferta in lucru, nevizualizata de client | -> 1, -> 5 |
| 1 | Trimisa | Trimisa catre client | -> 2, -> 3, -> 5 |
| 2 | In negociere | Client a raspuns, se lucreaza la modificari | -> 1, -> 3, -> 5 |
| 3 | Acceptata | Clientul a acceptat | -> 4 |
| 4 | Convertita | S-a generat comanda din oferta | final pozitiv |
| 5 | Refuzata | Clientul nu e interesat | final negativ |
| 6 | Expirata | Termenul de valabilitate a trecut | final negativ |

**Actiuni automate:**
- Trecere la status 3 (Acceptata) → se activeaza butonul "Converteste in Comanda"
- Trecere la status 4 (Convertita) → `oferte.comandaid` se populeaza cu ID-ul comenzii create
- Daca `valabil < today` si status IN (0,1,2) → se marcheaza automat ca Expirata (cron sau la deschidere)

---

## 4. Mecanismul de versionare

### 4.1 Regula de baza

> **La fiecare UPDATE al unei oferte existente**, inainte de a scrie modificarile, se face un snapshot al starii curente in `oferte_versiuni` + `oferte_versiuni_det`, si se incrementeaza `oferte.versiune`.

INSERT-ul initial (creare oferta noua) **NU** genereaza versiune — versiunea 1 este oferta curenta.

### 4.2 Flow salvare

```
User apasa "Salveaza" pe o oferta existenta
  |
  +--> Citeste starea curenta din oferte + oferte_det
  |
  +--> INSERT in oferte_versiuni (snapshot header, versiune = oferte.versiune)
  |
  +--> INSERT in oferte_versiuni_det (snapshot toate liniile active)
  |
  +--> UPDATE oferte SET ..., versiune = versiune + 1
  |
  +--> UPDATE / INSERT / DELETE in oferte_det (liniile modificate)
  |
  +--> Raspuns JSON cu noul numar de versiune
```

### 4.3 Vizualizare istoric

In fisa ofertei, tab **"Versiuni"** (sau sectiune colapsabila):

- Lista versiunilor: `v1 | v2 | v3 | ... | vN (curenta)`
- Click pe o versiune: afiseaza snapshot-ul (readonly) cu header + linii
- Evidentiaza diferentele fata de versiunea precedenta (highlight camp modificat)
- Arata: data modificarii, cine a modificat, nota de modificare (daca e completata)

### 4.4 Restaurare versiune (optional, faza 2)

Buton "Restaureaza aceasta versiune" pe o versiune din istoric → copiaza snapshot-ul in campurile curente si salveaza (generand o versiune noua cu starea restaurata).

---

## 5. Conversia Oferta → Comanda

### 5.1 Conditii

- Oferta trebuie sa aiba status >= 1 (nu Draft) sau status = 3 (Acceptata) — configurabil
- Oferta nu trebuie sa fie deja convertita (`comandaid IS NULL`)

### 5.2 Flow conversie

```
User apasa "Converteste in Comanda"
  |
  +--> Creare record in `comenzi`:
  |      - tip = 'CO'
  |      - clientid, adresaid, livrare_adresaid = din oferta
  |      - angajatid = userul curent (sau din oferta)
  |      - data = NOW()
  |      - solicitare = din oferta
  |      - plata = '' (de completat manual)
  |      - status = 0 (in curs)
  |
  +--> Creare records in `comenzi_det` (din oferte_det active):
  |      - articolid, denumire, serie, cant, pret, pretEuro, garantie, observatii
  |      - miscari_det_id = NULL (fara miscare stoc la acest pas)
  |
  +--> UPDATE oferte SET status=4, comandaid=<new_comandaid>
  |
  +--> Raspuns JSON cu link catre comanda creata
```

### 5.3 Camp de adaugat in comenzi

```sql
ALTER TABLE `comenzi` ADD `ofertaid` INT(10) UNSIGNED DEFAULT NULL AFTER `isActive`;
```

---

## 6. Interfata utilizator

### 6.1 Grid principal

**Coloane:**
- Nr. oferta, Data, Tip, Client, Localitate, Solicitare (truncata), Valoare RON, Status (badge), Versiune, Valabil pana

**Filtre:**
- Status (multi-select), Angajat emitent, Interval data, Tip, Urgent (checkbox), cu/fara lead CRM

**Actiuni rapide din grid:**
- Deschide, Duplica, Converteste in Comanda (doar daca status=3), Sterge

### 6.2 Fisa oferta

**Coloane layout:** form stanga (4 col) | detalii dreapta (8 col)

**Form header** — campuri fata de versiunea actuala:

| Grup | Campuri |
|------|---------|
| Identificare | Nr. doc (readonly), Data, Tip, Urgent (star), Versiune (readonly badge), Status |
| Emitent | Emisa de (angajat), Responsabil vanzare |
| Client | Client (autocomplete + add/edit), Adresa, Adresa livrare |
| Detalii | Solicitare client, Observatii interne, Reducere globala % |
| Valabilitate | Data valabilitate |

**Butoane actiuni:**
- `Adauga` | `Salveaza` | `Sterge` | `Duplica` | `Converteste in Comanda` (conditionat) | `Tipareste`

**Grid detalii** — identic cu Comenzi, coloane:  
Nr. | Denumire | Cant. | Pret RON | Pret EUR | Reducere % | Total RON | Garantie | Obs.

**Tab-uri sub form:**
- **Versiuni** — istoricul tuturor versiunilor (tabel: V#, Data, Modificat de, Nota, [Vezi])
- **Comenzi** — lista comenzilor generate din aceasta oferta (daca exista)
- **Lead CRM** — link catre lead-ul sursa (daca `leadid` este completat)

### 6.3 Modal versiune

Click pe "Vezi" dintr-o versiune deschide modal (read-only) cu:
- Header-ul ofertei la acea versiune
- Tabelul de linii la acea versiune
- Comparatie vizuala cu versiunea curenta (optional faza 2): campuri modificate marcate cu galben

### 6.4 Modal adaugare/editare linie

Identic cu cel existent, cu adaugarea campurilor noi:
- `of_observatii_client` (textarea)
- `of_reducere_procent` (input numeric)

---

## 7. API-uri necesare (endpoints AJAX)

### 7.1 CRUD oferta

| Endpoint | Parametri | Descriere |
|----------|-----------|-----------|
| `LoadGridOferte` | filtre DataTables | Server-side grid |
| `getOferta` | `ofertaid` | Detalii complete (header + linii) |
| `saveOferta` | campuri header | Insert (nou) sau Update (cu versionare automata) |
| `deleteOferta` | `ofertaid` | Stergere logica |
| `updateStatusOferta` | `ofertaid`, `status` | Schimbare rapida status |
| `duplicaOferta` | `ofertaid` | Copie noua fara versiuni, status=0 |
| `convertOfertaToComanda` | `ofertaid` | Creare comanda, actualizare status oferta |

### 7.2 Detalii oferta

| Endpoint | Parametri | Descriere |
|----------|-----------|-----------|
| `LoadDetOferte` | `ofertaid` | Liniile ofertei curente |
| `saveDetOferta` | campuri `oferte_det` | Insert/update linie |
| `deleteDetOferta` | `of_det_id` | Stergere logica linie |
| `reorderDetOferte` | `ofertaid`, `order[]` | Reordonare drag-drop |

### 7.3 Versiuni

| Endpoint | Parametri | Descriere |
|----------|-----------|-----------|
| `LoadVersiuniOferta` | `ofertaid` | Lista versiunilor (tabel istoric) |
| `getVersiuneOferta` | `versiune_id` | Snapshot complet al unei versiuni (header + linii) |
| `restaureazaVersiune` | `versiune_id` | (faza 2) Restaurare versiune ca stare curenta |

---

## 8. Schema SQL

```sql
-- ============================================================
-- Modificari tabel oferte (campuri noi)
-- ============================================================
ALTER TABLE `oferte`
  ADD `tip` varchar(4) NOT NULL DEFAULT 'OF' AFTER `ofertaid`,
  ADD `urgent` tinyint(1) UNSIGNED NOT NULL DEFAULT 0 AFTER `valabil`,
  ADD `tehn_v_id` int(10) UNSIGNED DEFAULT NULL AFTER `urgent`,
  ADD `versiune` int(11) NOT NULL DEFAULT 1 AFTER `tehn_v_id`,
  ADD `leadid` int(11) DEFAULT NULL AFTER `versiune`,
  ADD `comandaid` int(10) UNSIGNED DEFAULT NULL AFTER `leadid`,
  ADD `observatii_interne` text AFTER `solicitare`,
  ADD `reducere_procent` double(5,2) DEFAULT 0 AFTER `valoare`,
  MODIFY `status` tinyint(1) UNSIGNED NOT NULL DEFAULT 0;

-- ============================================================
-- Modificari tabel oferte_det (campuri noi)
-- ============================================================
ALTER TABLE `oferte_det`
  ADD `of_observatii_client` text AFTER `of_observatii`,
  ADD `of_reducere_procent` double(5,2) DEFAULT 0 AFTER `of_observatii_client`,
  ADD `ordine` int(11) DEFAULT 0 AFTER `of_reducere_procent`;

-- ============================================================
-- Legatura comenzi -> oferte
-- ============================================================
ALTER TABLE `comenzi`
  ADD `ofertaid` int(10) UNSIGNED DEFAULT NULL AFTER `isActive`;

-- ============================================================
-- Tabel versiuni header
-- ============================================================
CREATE TABLE `oferte_versiuni` (
  `versiune_id` int(11) NOT NULL AUTO_INCREMENT,
  `ofertaid` int(10) UNSIGNED NOT NULL,
  `versiune` int(11) NOT NULL,
  `angajatid` int(10) UNSIGNED DEFAULT NULL,
  `clientid` int(10) UNSIGNED DEFAULT NULL,
  `adresaid` int(10) UNSIGNED DEFAULT NULL,
  `livrare_adresaid` int(10) UNSIGNED DEFAULT NULL,
  `data_oferta` datetime DEFAULT NULL,
  `valabil` datetime DEFAULT NULL,
  `solicitare` mediumtext,
  `valoare` double(15,2) DEFAULT NULL,
  `status` tinyint(1) UNSIGNED DEFAULT NULL,
  `reducere_procent` double(5,2) DEFAULT 0,
  `observatii_interne` text,
  `modificat_de` int(10) UNSIGNED NOT NULL,
  `data_modificare` datetime NOT NULL,
  `nota_modificare` varchar(300) DEFAULT NULL,
  PRIMARY KEY (`versiune_id`),
  KEY `ofertaid` (`ofertaid`),
  KEY `ofertaid_versiune` (`ofertaid`, `versiune`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================================
-- Tabel versiuni detalii
-- ============================================================
CREATE TABLE `oferte_versiuni_det` (
  `vdet_id` int(11) NOT NULL AUTO_INCREMENT,
  `versiune_id` int(11) NOT NULL,
  `ofertaid` int(10) UNSIGNED NOT NULL,
  `versiune` int(11) NOT NULL,
  `of_det_id` int(10) UNSIGNED DEFAULT NULL,
  `of_articolid` int(10) UNSIGNED DEFAULT NULL,
  `of_denumire` mediumtext,
  `of_serie` varchar(45) DEFAULT NULL,
  `of_cant` double(15,2) DEFAULT NULL,
  `of_pret` double(15,2) DEFAULT NULL,
  `of_pretEuro` double(15,2) DEFAULT NULL,
  `of_garantie` int(10) UNSIGNED DEFAULT NULL,
  `of_reducere_procent` double(5,2) DEFAULT 0,
  `of_observatii` text,
  `of_observatii_client` text,
  PRIMARY KEY (`vdet_id`),
  KEY `versiune_id` (`versiune_id`),
  KEY `ofertaid_versiune` (`ofertaid`, `versiune`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
```

---

## 9. Logica backend (DboOferte)

Pseudocod pentru metoda de salvare cu versionare:

```php
// DboOferte::saveWithVersion($data, $angajat_id, $nota = '')
public function saveWithVersion($data, $angajat_id, $nota = '') {

    $ofertaid = (int)$data['ofertaid'];

    if ($ofertaid > 0) {
        // OFERTA EXISTENTA: snap inainte de modificare

        // 1. Citeste starea curenta
        $current = DboOferte::finder()->find($ofertaid);
        $currentDet = DboOferte_det::finder()->findAllByofertaid($ofertaid);
        // (doar isActive=1)

        // 2. Snapshot header
        $snap = new RecordOferte_versiuni();
        $snap->ofertaid       = $ofertaid;
        $snap->versiune       = $current->versiune;
        $snap->angajatid      = $current->angajatid;
        $snap->clientid       = $current->clientid;
        // ... toate campurile header ...
        $snap->modificat_de   = $angajat_id;
        $snap->data_modificare = date('Y-m-d H:i:s');
        $snap->nota_modificare = $nota;
        $snap->save();
        $versiune_id = $snap->versiune_id;

        // 3. Snapshot linii
        foreach ($currentDet as $det) {
            $snapDet = new RecordOferte_versiuni_det();
            $snapDet->versiune_id  = $versiune_id;
            $snapDet->ofertaid     = $ofertaid;
            $snapDet->versiune     = $current->versiune;
            $snapDet->of_det_id    = $det->of_det_id;
            // ... toate campurile det ...
            $snapDet->save();
        }

        // 4. Incrementeaza versiunea curenta
        $data['versiune'] = $current->versiune + 1;
    }

    // 5. Salveaza oferta curenta (INSERT sau UPDATE)
    // ... logica standard save ...
}
```

---

## 10. Fisiere de modificat / creat

### PHP

| Fisier | Actiune | Descriere |
|--------|---------|-----------|
| `app/record/RecordOferte.php` | Modifica | Adauga proprietatile noi |
| `app/record/RecordOferte_det.php` | Modifica | Adauga proprietatile noi |
| `app/record/RecordOferte_versiuni.php` | Creeaza | ORM tabel `oferte_versiuni` |
| `app/record/RecordOferte_versiuni_det.php` | Creeaza | ORM tabel `oferte_versiuni_det` |
| `app/dbo/DboOferte.php` | Modifica | Implementeaza `saveWithVersion`, `convertToComanda`, `duplica` |
| `app/dbo/DboOferte_det.php` | Modifica | Implementeaza logica linii |
| `app/page/PageVanzari.php` | Modifica | Adauga/actualizeaza actiunile AJAX pentru Oferte |

### View

| Fisier | Actiune | Descriere |
|--------|---------|-----------|
| `web/view/default/vanzari/Oferte.phtml` | Refactorizeaza | Aliniere cu Comenzi + tab Versiuni + butoane noi |

### JavaScript

| Fisier | Actiune | Descriere |
|--------|---------|-----------|
| `web/js/page/vanzari/Oferte.js` | Refactorizeaza | Grid, form, modal detalii, tab versiuni, conversie |

### SQL

| Fisier | Actiune | Descriere |
|--------|---------|-----------|
| `sql/oferte_versioning.sql` | Creeaza | ALTER TABLE-urile + CREATE TABLE-urile din sectiunea 8 |

---

## 11. Note implementare

- **Nu se sterg versiunile** — `oferte_versiuni` si `oferte_versiuni_det` nu au `isActive`; sunt read-only dupa INSERT
- **Duplicare oferta**: copiaza header + linii intr-o oferta noua cu `versiune=1`, fara a copia istoricul de versiuni
- **Stergere oferta**: `oferte.isActive=0` — versiunile raman in DB pentru audit
- **Performanta**: indexul `(ofertaid, versiune)` pe ambele tabele de versiuni asigura query rapid la incarcare istoric
- **Nota modificare**: campul `nota_modificare` este optional — UI poate afisa un prompt "Motiv modificare (optional)" la salvare sau il poate lasa gol

---

*Document generat: 2026-04-16. Revizie necesara inainte de implementare.*

# Migrare UI Metronic v3 → v8 în halmadent_claude

**Data:** 2026-06-14  
**Proiect:** halmadent_claude (`c:/xampp/htdocs/halmadent_claude`)  
**Sursă assets/template:** prodent_claude (`c:/xampp/htdocs/prodent_claude`)  
**Abordare:** Shell-first, incremental, cu testare după fiecare fază  

---

## Context

halmadent_claude folosește Metronic v3 (Bootstrap 3). prodent_claude are deja implementat Metronic v8+ (Bootstrap 5). Scopul este înlocuirea completă a UI-ului shell + conversia elementelor obsolete din paginile de conținut, **fără a modifica logica tabelelor/formularelor**.

---

## Faza 1 — Assets

### Ce se copiază din `prodent_claude/web/assets/` → `halmadent_claude/web/assets/`

| Sursă prodent | Destinație halmadent |
|---|---|
| `css/style.bundle.css` | `assets/css/style.bundle.css` |
| `css/select2.css` | `assets/css/select2.css` |
| `plugins/global/plugins.bundle.css` | `assets/plugins/global/plugins.bundle.css` |
| `plugins/global/plugins.bundle.js` | `assets/plugins/global/plugins.bundle.js` |
| `plugins/custom/datatables/datatables.bundle.min.css` | `assets/plugins/custom/datatables/datatables.bundle.min.css` |
| `plugins/custom/datatables/datatables.bundle.js` | `assets/plugins/custom/datatables/datatables.bundle.js` |
| `js/scripts.bundle.js` | `assets/js/scripts.bundle.js` |
| `media/` (întreg folderul) | `assets/media/` |

### Ce se păstrează din halmadent (neatins)
- `web/js/` — app.js, forms.js, sw2a.js, json.js, jquery.form.js, chat.js, layout.js, datatable.js, page/**
- `web/skin/default/css/page/` — CSS-uri specifice paginilor (Crm.css etc.)

### Icoane
- `simple-line-icons.min.css` se include **explicit** în `_header.phtml` (nu e în noul bundle), evitând conversia a sute de `icon-*` din conținut.
- Sidebar-ul nou va folosi `fa fa-*` (Font Awesome inclus în bundle).
- Keenicons (`ki-duotone ki-*`) — folosite doar în shell (header/sidebar), nu în conținut.

### Notă assets getJs()
Unele controllere (`PageGestiune`, `PageService` etc.) returnează în `getJs()` căi spre `assets/bootstrap-select/js/bootstrap-select`. Bootstrap-select **este inclus** în noul `plugins.bundle.js`, deci aceste referințe devin redundante. Se vor comenta/elimina din `getJs()` în controllere.

---

## Faza 2 — Layout Shell

### Structură nouă de template

Se creează `web/view/default/_template/` cu:

```
_template/
  _header.phtml          # <head> + CSS bundles (înlocuiește box/header.phtml)
  _footer.phtml          # JS bundles + variabile PHP (înlocuiește box/footer.phtml)
  partials/
    _header.html         # Navbar top (înlocuiește box/top_navigation.phtml)
    _sidebar.html        # Sidebar cu meniul halmadent (înlocuiește box/sidebar.phtml)
    _footer.html         # Footer simplu (versiune app)
    _scrolltop.phtml     # Buton scroll-to-top
```

Folderul `web/view/default/box/` rămâne pe disk dar nu mai este folosit.

### `_template/_header.phtml`
Adaptat din prodent. Conține:
- `<head>` cu meta tags
- Font Poppins (Google Fonts)
- `plugins.bundle.css`
- `style.bundle.css`
- `select2.css`
- `simple-line-icons.min.css` (explicit, pentru compatibilitate cu icon-* din conținut)
- CSS-uri specifice paginii din `web/skin/default/css/page/`

### `_template/_footer.phtml`
Adaptat din prodent, fără chat/clinică (specifice prodent). Conține:
- Variabile JS globale (pname, sub_name, skin, lang, web_path, dictio, req, angajatid, rep)
- `plugins.bundle.js`
- `scripts.bundle.js`
- `datatables.bundle.js`
- `js/jquery.form.js`
- `js/json.js`
- `js/app.js`
- `js/forms.js`
- `js/sw2a.js`
- JS-uri specifice paginii (din `$this->jsFiles`)
- Script activare meniu: `$('.'+pname).addClass('active open')`
- Script alert interval (din footer-ul vechi halmadent)

### `_template/partials/_sidebar.html`
Structura `kt_app_sidebar` din prodent, cu **meniul exact** din `box/sidebar.phtml` halmadent (Clienti, Contracte, CRM, Vanzari, Service, Agenda, Gestiune, Setari), convertit la clase BS5/Metronic v8.

### `_template/partials/_header.html`
Navbar top cu toggle sidebar mobil + brand logo + user info, adaptat din prodent.

### `web/view/default/Page.phtml` (rescriere)
```html
<?php include '_template/_header.phtml' ?>
<body id="<?php echo $this->pname;?>" class="app-default">
  <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
    <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
      <?php include '_template/partials/_header.html'; ?>
      <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
        <?php include '_template/partials/_sidebar.html'; ?>
        <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
          <div class="d-flex flex-column flex-column-fluid">
            <!-- CONTENT -->
          </div>
          <?php include '_template/partials/_footer.html'; ?>
        </div>
      </div>
    </div>
  </div>
  <?php include '_template/partials/_scrolltop.phtml' ?>
  <?php include '_template/_footer.phtml' ?>
</body>
</html>
```

### Paginile principale (Client.phtml, Service.phtml etc.)
Fiecare pagină principală include în prezent `box/header.phtml` și `box/footer.phtml` direct. Se vor actualiza să includă `_template/_header.phtml` și `_template/_footer.phtml`.

### `web/view/default/Login.phtml`
Rescriere completă cu markup-ul de login din prodent (Bootstrap 5, card centrat, `form-control-solid`).

### Modificări în `app/page/`
- Controllere care returnează `assets/bootstrap-select/...` în `getJs()` — se elimină referința (inclus în bundle).
- Controllere care returnează `assets/fancybox3/...` în `getJs()` — se verifică dacă fancybox3 e în noul bundle; dacă nu, se păstrează referința sau se copiază fancybox3 separat.
- Nu există referințe la `box/` din PHP — **nicio modificare necesară** în logica de includere a template-urilor din lib/Sw2aPage.php.

---

## Faza 3 — Conversie clase obsolete (~68 fișiere .phtml)

### Fișiere în scope
Toate `.phtml` din `web/view/default/` **exceptând**:
- `report/` (pagini de print standalone, fără shell)
- `box/` (înlocuit complet în Faza 2)

### Tabel de conversie sistematică

| Clasă veche | Clasă nouă | Note |
|---|---|---|
| `portlet` / `portlet light bordered` | `card` | |
| `portlet-title` | `card-header` | |
| `portlet-title .caption` | `card-header` (conținut direct) | |
| `portlet-body` | `card-body` | |
| `portlet-footer` | `card-footer` | |
| `form-horizontal` | eliminat | BS5 nu mai are |
| `form-group` | `mb-3` | |
| `control-label` | `form-label` | |
| `input-group-addon` | `input-group-text` | |
| `col-xs-*` | `col-*` | |
| `col-xs-12` | `col-12` | |
| `btn-default` | `btn-light` | |
| `label label-default` | `badge bg-secondary` | |
| `label label-primary` | `badge bg-primary` | |
| `label label-success` | `badge bg-success` | |
| `label label-danger` | `badge bg-danger` | |
| `label label-warning` | `badge bg-warning` | |
| `help-block` | `form-text text-muted` | |
| `data-toggle="modal"` | `data-bs-toggle="modal"` | |
| `data-target="#..."` | `data-bs-target="#..."` | |
| `data-dismiss="modal"` | `data-bs-dismiss="modal"` | |
| `data-toggle="tab"` | `data-bs-toggle="tab"` | |
| `data-toggle="tooltip"` | `data-bs-toggle="tooltip"` | |
| `data-toggle="collapse"` | `data-bs-toggle="collapse"` | |
| `data-parent="#..."` | `data-bs-parent="#..."` | |
| `<button class="close">` (modal header) | `<button class="btn-close" data-bs-dismiss="modal">` | |
| `nav-stacked` | `flex-column` | |
| `page-header` | `mb-4` | |
| `tabbable-bordered` | eliminat | |

### Fișiere excluse explicit din Faza 3
- `CopyOfContract.phtml`, `Copy_2_of_Contract.phtml` — duplicate inactive, se ignoră complet
- `gestiune/CopyOfArticole.phtml`, `gestiune/CopyOfMiscari.phtml` — idem
- `gestiune/Saga.phtml`, `gestiune/Solduri.phtml`, `gestiune/Stocuri.phtml` — pagini auxiliare inactive

### Ce NU se atinge
- Structura internă a `<table>`, `<thead>`, `<tbody>`, DataTables init
- Câmpurile de form (`<input>`, `<select>`, `<textarea>`) și atributele lor
- Logica PHP din phtml-uri
- JS inline specific paginilor
- Fișierele din `report/`

---

## Ordine de execuție

1. **Copiere assets** (Faza 1)
2. **Creare `_template/`** + rescriere `Page.phtml` + `Login.phtml` (Faza 2)
3. **Actualizare include-uri** în paginile principale (`Client.phtml`, `Service.phtml` etc.)
4. **Verificare vizuală** — aplicația trebuie să pornească cu noul shell
5. **Conversie clase obsolete** fișier cu fișier (Faza 3), în ordinea: pagini principale → sub-pagini → frm/

---

## Riscuri și mitigări

| Risc | Mitigare |
|---|---|
| `bootstrap-select` în getJs() + bundle → dublu init | Se elimină din getJs() după verificare |
| Fancybox3 absent din noul bundle | Se copiază separat sau se referențiază din assets vechi |
| `simple-line-icons` absent din bundle | Se include explicit în `_header.phtml` |
| jQuery version conflict (BS5 nu necesită jQuery, dar codul app-ului îl folosește) | jQuery este inclus în `plugins.bundle.js` — niciun conflict |
| DataTables bootstrap styling | Se folosește `datatables.bundle` din prodent care include stilul BS5 |

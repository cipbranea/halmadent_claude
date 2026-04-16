# CLAUDE.md - HalmaDent / ON-SERVICE

## Project Overview

**ON-SERVICE** (HalmaDent) is a dental/medical practice management system built on a custom PHP MVC framework. It manages clients, service orders, inventory, contracts, finance, scheduling, and integrations with external systems (Saga accounting, courier APIs, Google services).

- **Version**: 8
- **PHP**: 5.6+
- **Database**: MySQL/MariaDB (localhost, db: `halmadent`)
- **Frontend**: Bootstrap 3, jQuery, DataTables, FullCalendar, CKEditor
- **Server**: XAMPP (Apache + MySQL)

## Architecture

### MVC Pattern (Custom Framework)
```
index.php                          # Entry point - session, config, routing, page render
  -> config.php / config_local.php # Configuration & DB credentials
  -> routing.php                   # URL -> Page mapping (language-prefixed)
  -> Page<Name>                    # Controller (app/page/)
      -> PageBase -> Sw2aPage     # Base classes (lib/)
      -> Dbo<Name>                # Business logic (app/dbo/)
          -> Record<Name>         # ORM model (app/record/)
  -> View (web/view/default/)     # .phtml templates
  -> JS (web/js/page/)            # Page-specific JavaScript
  -> CSS (web/skin/default/css/)  # Page-specific stylesheets
```

### Key Directories
| Directory | Purpose |
|-----------|---------|
| `app/page/` | Page controllers (PageClient, PageService, etc.) |
| `app/dbo/` | Data Business Objects - business logic layer |
| `app/record/` | Record classes - ORM table mappings |
| `app/rep/` | Report generators |
| `lib/` | Core framework, drivers, 3rd-party libs |
| `lib/model/` | Database abstraction (ModelActiveRecord, ModelMySqlDriver) |
| `web/view/default/` | PHTML view templates |
| `web/js/page/` | Page-specific JavaScript |
| `web/skin/default/css/` | Stylesheets |
| `web/assets/` | 3rd-party frontend libs (Bootstrap, jQuery plugins) |
| `locale/default/` | Language files (ro, en, fr) |
| `cron/` | Cron job scripts |
| `sql/` | Database schema dumps |
| `uploads/` | User-uploaded files |

### Design Patterns
- **Registry (Singleton)**: `Registry::singleton()` - central service locator
- **Active Record ORM**: `Record<Table>` maps to DB columns, `Dbo<Table>` adds business logic
- **Finder Pattern**: `DboClienti::finder()->findAll()`, `->find($id)`
- **RBAC**: Roles, permissions, modules with CRUD access levels
- **Auto Page Creation**: `AUTOCREATE_OBJECTS=true` - framework auto-generates files for new pages

### Creating a New Module/Page

1. **Add route** in `routing.php` under the appropriate section
2. **Framework auto-creates** (or manually create):
   - `app/page/Page<Name>.php` - controller (extends PageBase)
   - `web/view/default/<Name>.phtml` - view template
   - `locale/default/<lang>/<Name>.lang.php` - translations
   - `web/skin/default/css/page/<Name>.css` - styles
   - `web/js/page/<Name>.js` - client-side logic
3. **If needed**, create:
   - `app/record/Record<Table>.php` - ORM mapping for new table
   - `app/dbo/Dbo<Table>.php` - business logic extending the record

### Database Tables (52+ tables)
Key tables: `clienti`, `articole`, `comenzi`, `comenzi_det`, `service`, `service_det`, `service_claim`, `contracte`, `contract_detalii`, `furnizori`, `angajati`, `users`, `events`, `miscari`, `miscari_det`, `inventar`, `documente`, `oferte`, `oferte_det`, `lucrari`, `lucrari_det`, `awb`, `permission`, `permission_user`, `alerts`, `history`

Full schema: `sql/halmadent_db.sql` (35,874 lines)

### Business Modules
| Module | Page Class | Routes |
|--------|-----------|--------|
| Clients | PageClient | info-clienti |
| Suppliers | PageFurnizor | info-furnizori |
| Service | PageService | solicitari, fisa_service, reclamatii, mentenanta |
| Sales | PageVanzari | contacte, oferte, comenzi, facturi, sms |
| Inventory | PageGestiune | articole, miscari, inventar, stocuri, intrari |
| Finance | PageFinance | fisa_client, restante, factura |
| Contracts | PageContract | contract |
| Scheduling | PageSchedule | agenda, recall |
| Work Orders | PageLucrare | lucrari |
| Maps | PageMaps | rute_service |
| Reports | PageReport | rapoarte, previzualizare, print-options |
| Settings | PageSettings | generale, utilizatori, manopere |
| Statistics | PageStatistics | statistici |
| Imaging | PageImage | imagistica |
| Alerts | PageAlerte | alerte |

### External Integrations
- **Saga** - accounting/ERP sync (local DB connection)
- **FanCourier / Cargus** - shipping/AWB generation
- **Google Calendar** - appointment sync
- **Google Drive** - image storage
- **PHPMailer** - email notifications
- **PHPExcel** - Excel export
- **SMS** - SMS notifications (separate DB: `smsd_halmadent`)

## Development Guidelines

### Code Style
- PHP classes use PascalCase: `PageClient`, `DboClienti`, `RecordClienti`
- Database tables use lowercase with underscores: `service_claim`, `comenzi_det`
- Views use PascalCase `.phtml`: `Client.phtml`, `Service.phtml`
- JS/CSS page files match view names: `Client.js`, `Client.css`
- Romanian language used in UI, table names, and variable naming

### AJAX Pattern
- Forms submit via AJAX (jQuery Form plugin)
- Response format: JSON with `status`, `message`, `errFields`
- DataTables use server-side processing
- Page data handled via `pageData()` method checking for 'ajax' segment

### Permission System
```php
// Check permission before action
$this->hasPerm(PERM_CLIENT, 'read')  // CRUD: create, read, update, delete
```
Permission constants defined in `config.php`: `PERM_CLIENT`, `PERM_SERVICE`, `PERM_FINANCE`, etc.

### Configuration
- `config_local.php` - local development settings
- `config_server.php` - production settings
- Auto-detection via `$_SERVER['SERVER_NAME']`
- **Never commit** sensitive credentials changes

### Important Notes
- Language: Romanian (default), English, French supported
- Timezone: Europe/Bucharest
- Session timeout: 8 hours
- Memory limit: 512MB
- Error reporting: E_ALL minus warnings/deprecated/notices
- The framework is custom-built - no Composer, no external PHP framework

## Task Management

New development tasks should be defined in **conversation with Claude** or in the `tasks/` directory as text files. For complex multi-step features, describe the requirements when starting a conversation and Claude will create a plan using the built-in task tracking system.

**Do NOT put task lists in CLAUDE.md** - this file is for project context and development guidelines only.

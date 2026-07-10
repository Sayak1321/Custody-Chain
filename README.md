# CustodyChain

A tamper-evident sample tracking system built with Laravel + MySQL. Every time a sample changes hands or status, a cryptographically chained custody event is created. If anyone edits a record directly in the database — bypassing the application — the chain breaks and becomes detectable.

Built as a portfolio project demonstrating Laravel backend skills: Eloquent ORM, migrations, middleware, hash-chaining logic, and chain verification.

---

## How the Chain Works

Each custody event stores two hash fields:

| Field | Description |
|---|---|
| `previous_hash` | The `current_hash` of the event directly before this one (null for the first event) |
| `current_hash` | `SHA256(sample_id + event_type + from_user + to_user + timestamp + notes + previous_hash)` |

Because `current_hash` depends on `previous_hash`, every event cryptographically "locks in" everything before it. Edit any field on any past event directly in the database, and every hash after it stops matching — detectable instantly by the verify endpoint.

```
Event #1 [created]
  previous_hash: null
  current_hash:  a3f9... ──┐
                            │ locked in
Event #2 [transferred]      │
  previous_hash: a3f9... ◄──┘
  current_hash:  b72c... ──┐
                            │ locked in
Event #3 [status_changed]   │
  previous_hash: b72c... ◄──┘
  current_hash:  e910...
```

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.2 / Laravel 12 |
| Database | MySQL (via XAMPP) |
| Auth | Laravel Breeze (Blade stack) |
| Frontend | Blade templates + Tailwind CSS |
| Hashing | PHP `hash('sha256', ...)` — native, no dependencies |

---

## Features

- **Auth + Roles** — Register/login via Laravel Breeze. Three roles: `admin`, `technician`, `researcher`. Role-based access enforced via custom middleware.
- **Sample CRUD** — Create, list, view, edit, and delete samples. Each sample has a unique code, type, description, and status.
- **Automatic Chain Events** — Every sample creation, transfer, and status change automatically creates a chained custody event. No manual hash management needed.
- **Custody Timeline** — Every sample's show page displays a chronological timeline of all custody events, with user names, timestamps, and hash fingerprints.
- **Transfer Action** — Transfer a sample to any registered user directly from the UI, creating a linked `transferred` event.
- **Verify Integrity** — One-click chain verification: recomputes every hash from stored data and compares to what's in the database. Reports exactly which event is tampered and why.
- **Tamper Demo** — An artisan command that directly edits a custody event in the database, bypassing the app — for live demos of the verification catching the break.

---

## Database Schema

```
users
  id, name, email, password
  role ENUM('admin', 'technician', 'researcher')

samples
  id, sample_code (unique), type, description
  status ENUM('received', 'in_progress', 'analyzed', 'archived')
  created_by → users.id
  created_at, updated_at

custody_events
  id
  sample_id → samples.id
  event_type ENUM('created', 'transferred', 'status_changed', 'archived')
  from_user_id → users.id  (nullable — null on first event)
  to_user_id   → users.id
  notes
  previous_hash  VARCHAR(64)  (null on first event)
  current_hash   VARCHAR(64)
  created_at
```

---

## Local Setup

### Prerequisites

- PHP 8.2+ (via [XAMPP](https://www.apachefriends.org/))
- Composer
- MySQL (via XAMPP Control Panel)
- Node.js + npm

### Installation

**1. Clone the repository**
```bash
git clone https://github.com/your-username/custody-chain.git
cd custody-chain
```

**2. Install PHP dependencies**
```bash
composer install
```

**3. Install Node dependencies and build assets**
```bash
npm install
npm run build
```

**4. Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

**5. Update `.env` with your database credentials**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=custody_chain
DB_USERNAME=root
DB_PASSWORD=
```

**6. Create the database**

Open phpMyAdmin (`http://localhost/phpmyadmin`) and create a database named `custody_chain`, or run:
```bash
mysql -u root -e "CREATE DATABASE custody_chain;"
```

**7. Run migrations**
```bash
php artisan migrate
```

**8. Start the development server**

In two separate terminals:
```bash
# Terminal 1 — Laravel server
php artisan serve

# Terminal 2 — Vite asset watcher
npm run dev
```

Visit `http://127.0.0.1:8000` and register an account.

---

## Demo: Tamper Detection

This is the core demonstration of the project.

### Step 1 — Create a sample and transfer it

1. Register as `admin` or `technician`
2. Create a new sample (e.g. `S-001`, type: `blood`)
3. Transfer it to another user once or twice
4. Click **Verify Chain** — all events should show ✓ VALID

### Step 2 — Tamper with the database directly

Run the tamper artisan command (bypasses the application entirely, edits the DB directly):

```bash
php artisan chain:tamper {sample_id} {event_id} --notes="altered notes"
```

Or do it manually in Tinker:
```bash
php artisan tinker
```
```php
// Directly update a custody event record — bypassing all app logic
DB::table('custody_events')->where('id', 1)->update(['notes' => 'ALTERED']);
```

### Step 3 — Verify again

Click **Verify Chain** on the sample. The verification will now show:

```
⚠ Chain integrity FAILED — tampering detected!

Event #1: created   ✓ VALID
Event #2: transferred   ✗ TAMPERED
  Stored hash:     88e9b8d5cf...
  Recomputed hash: a2aaf6e7c0...  ← no longer matches
```

The recomputed hash doesn't match what's stored, because the notes field that went into the original SHA-256 computation no longer matches what's actually in the row.

---

## Key Code Locations

| Concept | File |
|---|---|
| Hash-chaining logic | `app/Models/CustodyEvent.php` → `createChained()` |
| Chain verification algorithm | `app/Http/Controllers/SampleController.php` → `verify()` |
| Role middleware | `app/Http/Middleware/RoleMiddleware.php` |
| Custody event migration | `database/migrations/*_create_custody_events_table.php` |
| Chain timeline view | `resources/views/samples/show.blade.php` |
| Verification view | `resources/views/samples/verify.blade.php` |

---

## Role Permissions

| Action | admin | technician | researcher |
|---|---|---|---|
| View samples list | ✅ | ✅ | ❌ |
| Create samples | ✅ | ✅ | ❌ |
| Transfer samples | ✅ | ✅ | ❌ |
| Edit samples | ✅ | ✅ | ❌ |
| Verify chain | ✅ | ✅ | ❌ |
| Delete samples | ✅ | ✅ | ❌ |

---

## Architecture Notes

**Why not use a model event hook (`creating`) for hashing?**
We chose an explicit static method `CustodyEvent::createChained()` over an invisible Eloquent hook. This makes the chain logic easy to point to, explain, and reason about — important for a project that's specifically demonstrating understanding of the mechanism.

**Why SHA-256 over a blockchain library?**
The goal is auditability, not decentralization. SHA-256 gives us the cryptographic linking property (change anything upstream → every downstream hash breaks) without the complexity of a full blockchain. This is appropriate for internal audit trails, lab compliance, and evidence handling — which are the real-world use cases this pattern maps to.

**Why `useCurrent()` on `created_at` and explicit timestamp passing?**
Custody events are immutable history — they should never be "updated." Using `useCurrent()` at the database level makes this intent clear. Passing the exact `$timestamp` into both the hash computation and the `create()` call ensures the stored timestamp and the hashed timestamp are byte-for-byte identical — critical for verification to work correctly.

---

## License

MIT
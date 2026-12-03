# silokit/module-database: Database

> **Status: SCAFFOLD. Interfaces and implementation are not yet complete. Read the architecture and open decisions before contributing.**

| | |
| --- | --- |
| **Module ID** | `database` (`$kit->extension('database')`) |
| **Composer** | `silokit/module-database` |
| **Platform** | Infrastructure Platform |
| **Scheduled** | Gate 5 ([D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33)) |
| **Status** | SCAFFOLDED, 0.1.0-dev, not released |
| **Owner** | TBD (`silokit-database`) |
| **Architecture** | [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §10.3; this module approved by the BDFL on 3 Dec 2026 ([D37](https://github.com/Silokit/docs/blob/main/decisions.md#d37)) |

## 1. Purpose

Provide database provisioning and lifecycle metadata (connection, health and capacity) for Silo and Hub databases.

## 2. What this module must achieve

- Database resource contracts
- Connection and routing metadata
- Migration coordination interfaces
- Health and capacity metadata
- Backup integration
- Provider-specific database adapters

## 3. Scope and ownership

Database resource records and their lifecycle metadata.

## 4. Non-responsibilities

- Tenant routing and access enforcement (Core)
- Running migrations: Core’s `Migrator` runs them, `module-deploy` plans them (D31 C5)
- Changing the database engine: PostgreSQL only for Foundation v1 (D31 C6, D2)

## 5. Consumers

`silokit/cloud`, `module-backup`, `module-infrastructure`, Core (placement metadata). Applications never import this module's classes: they reach it through Core
(`$kit->extension('database')`), and `silokit module install database` adds it to their `composer.json`.

## 6. Dependencies

- `silokit/module-core-contracts` (the only build-time dependency, D27)
- `module-infrastructure` contracts

Dependencies between modules go through declared contracts, never another module's classes or
tables (SK-ARCH-13 §20). The manifest declares no module dependencies yet.

## 7. Public contracts and capabilities

| Capability | Contract | Status |
| --- | --- | --- |
| `database.extension` | `SiloKit\Contracts\Module\Extension` (Registry entry: `DatabaseExtension`) | Implemented (placeholder) |
| The responsibilities in §2 | To be drafted in `Silokit/contracts`, then `module-core-contracts` | Proposed |

## 8. Events

Proposed: `database.provisioned`, `database.capacity_warning`. Every event is versioned, carries Silo and correlation context, goes through the
Outbox and never carries secrets (SK-ARCH-13 §13).

## 9. Security and isolation

Credentials live in the vault. Nothing here can bypass Silo isolation or row-level security.

Deny by default: every action passes Core Policy and is audited. Never Raw: no raw database, HTTP,
shell or environment access outside approved adapters; Sniffer Dog's install scan enforces this.
The manifest grants **no** database, network, secret or Policy-action permissions yet; widen it only
together with the code and tests that need it.

## 10. Persistence and lifecycle

Database records in the Hub. Migrations only add; Core runs them (D31 C5). Every business table carries
`silo_id` and is protected with `silokit_protect_table()`.

## 11. Testing and conformance

Provisioning metadata matches Core placement; no path to raw tenant data.

Each module needs unit, integration (PostgreSQL), contract/conformance, failure-mode and
Silo-isolation tests (SK-ARCH-13 §22.2). Adapters must pass the canonical conformance suite (§22.6).

## 12. Development status

- **Exists:** the Registry entry (`src/Database/DatabaseExtension.php`), a least-privilege manifest
  (`silokit-module.json`), a unit test that the extension and manifest names match, a conformance
  test that validates the manifest against contracts 0.2.0, and CI.
- **Missing:** everything in §2. Nothing in §2 is built.
- **Verified:** `composer test` passes; Core's Registry accepts the module.

## 13. Where to start

1. Read this README, `docs/architecture.md` and SK-ARCH-13 §10.3.
2. Define the database resource contract
3. Agree the boundary with Core’s `Placements` and `PgConnections`
4. Add Silo-isolation and Policy tests before any feature code.
5. Open an ADR in `docs/decisions/` before changing a boundary above.

```bash
COMPOSER=composer.local.json composer install   # path repos to ../module-core-contracts and ../module-core
git clone https://github.com/Silokit/contracts .contracts && git -C .contracts checkout v0.2.0
composer test
```

## 14. Open decisions

- How dedicated vs shared-cluster Silos are modelled
- Every interface below is proposed until it is approved in `Silokit/contracts`.

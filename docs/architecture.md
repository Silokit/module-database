# Database: architecture

Source: [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §10.3.
Rulings that bind this module: [D31](https://github.com/Silokit/docs/blob/main/decisions.md#d31),
[D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33),
[D36](https://github.com/Silokit/docs/blob/main/decisions.md#d36).
Catalogue entry: [module-catalogue.md](https://github.com/Silokit/docs/blob/main/architecture/module-catalogue.md).

## Place in the platform

```
app ──► SiloKit facade (module-core) ──► Registry ──► module-database
                    │                                   │
                    └── Policy, Audit, Silo context ◄───┘  (every call)
module-database ──build-time──► module-core-contracts ──pinned──► Silokit/contracts
```

## Boundaries

**Owns:** Database resource records and their lifecycle metadata.

**Does not own:**

- Tenant routing and access enforcement (Core)
- Running migrations: Core’s `Migrator` runs them, `module-deploy` plans them (D31 C5)
- Changing the database engine: PostgreSQL only for Foundation v1 (D31 C6, D2)

## Design notes

None yet. Record each design decision as an ADR in [decisions/](decisions/).

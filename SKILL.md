---
name: silokit-module-database
description: Use when an app needs: Database provisioning and lifecycle metadata. Not yet built (skeleton).
---

1. Reach this module only through Core: `$kit->extension('database')`. Never import its classes.
2. It is a skeleton. Don't call anything beyond the Registry entry until its contracts exist.
3. It does not own: Tenant routing and access (Core); running migrations (Core).

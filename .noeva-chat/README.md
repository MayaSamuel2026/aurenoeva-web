# Optional GitHub dispatch transport

Operational reset · 4 December 2026

Follow [repository AGENTS.md](../AGENTS.md) and the [current global engineering directives](https://github.com/MayaSamuel2026/noeva-systems-web/blob/main/docs/NOEVA_ENGINEERING_DIRECTIVES.md). GitHub owns source; Hostinger owns hosting, publishing and recurring execution. GitLight is optional for fixed tests. CORE is retired and is not an execution authority. No central dispatch is required for a product release.

Existing allowlisted route: `aurenoeva-release`. The publisher still installs legacy CORE bridge code; do not treat it as an independently qualified replacement. Use the maintained Hostinger application routes and establish the actual consumer migration before removing the bridge.

If the existing gateway is useful, add one immutable request in `.noeva-chat/requests/<unique-id>.json` on main in its own commit. The workflow accepts only its existing allowlisted routes and schema, not arbitrary shell commands. A canary or dispatch receipt proves transport only, not installation or live functionality. Verify the downstream release and actual live result. Preserve existing authorization, integrity and rollback safeguards. Historical procedures remain in Git history.

Example transport-only request:

```json
{
  "schema": "noeva-chat-github-gateway/1.0",
  "request_id": "unique-canary-id-20261204",
  "repository": "MayaSamuel2026/aurenoeva-web",
  "action": "canary"
}
```

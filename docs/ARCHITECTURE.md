# Architecture

## Layering (single source of truth for the envelope)

```
Controller / Job / Listener
        │  ApiResponse::success(), ::error(), ::paginate() ...
        ▼
ApiResponseFactory ───────────────► PaginationBuilder
  (HTTP semantics + error codes)      (paginator → data/meta/links)
        │
        ▼
ResponseBuilder
  (the ONLY place the JSON envelope shape is defined)
        │
        ▼
Illuminate\Http\JsonResponse


Any uncaught Throwable
        │
        ▼
ExceptionRenderer ──► maps framework + ApiException → ApiResponseFactory
   (wired via L10 trait OR L11 ApiKit::handleExceptions)
```

The envelope is defined in exactly one class (`ResponseBuilder`). Everything else
delegates to it, so a format change is a one-file change.

## Why these boundaries

- **Contracts over concretes.** Controllers depend on `Contracts\ResponseFactory`,
  bound as a singleton. Swappable + mockable in tests.
- **ResponseBuilder is HTTP-agnostic.** It does not know what 401 means; it only
  shapes keys. This keeps the format stable even as error semantics evolve.
- **ExceptionRenderer is the only exception authority.** L10 and L11 differ in
  *where* you register a renderer, not in *what* it does — so both call the same
  class. No duplicated mapping logic.
- **Error codes are an enum implementing an interface.** Stable machine strings
  (`VALIDATION_FAILED`) decoupled from HTTP status and from human messages.
  Projects can ship their own enum implementing `Contracts\ErrorCode`.
- **Messages are translations, not hardcoded.** Publishable `lang/{id,en}`.

## Error code strategy

| Code               | HTTP | Trigger                                   |
|--------------------|------|-------------------------------------------|
| VALIDATION_FAILED  | 422  | ValidationException / explicit            |
| UNAUTHORIZED       | 401  | AuthenticationException                   |
| FORBIDDEN          | 403  | AuthorizationException                    |
| NOT_FOUND          | 404  | Model/Route/NotFoundHttpException         |
| BUSINESS_ERROR     | 400  | BusinessException (default)               |
| TOO_MANY_REQUESTS  | 429  | rate limiting                             |
| SERVER_ERROR       | 500  | any unexpected Throwable                  |

`include_code` (config) keeps the code out of the body by default to match the
minimal envelope, and on for stricter API contracts. Codes are namespaced by
project convention, e.g. `BILLING_INSUFFICIENT_BALANCE`, by defining a project
enum implementing the contract — never by hardcoding strings in controllers.

## Logging strategy

- 5xx → always logged (it is a bug/outage signal).
- 4xx → not logged by default (client's fault, would be noise); toggle via
  `logging.log_client_errors`.
- Channel/level configurable. Debug details only leak into the body when
  `app.debug` (or `api-kit.debug`) is true.

## Versioning strategy

- **SemVer**, tagged in the VCS repo, resolved by Composer.
- The **JSON envelope is the public contract** — any breaking change to its
  shape is a MAJOR bump, full stop. Adding an optional key is MINOR.
- Constrain consumers with `^1.0`. Run the test suite against the matrix
  L10/L11 × PHP 8.2/8.3 in CI before tagging.
- Keep a CHANGELOG; document envelope changes prominently.

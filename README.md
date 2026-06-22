# Statamic Site Health

A plain-English site‑health dashboard for the Statamic control panel. It runs a set of
automated checks — disk space, cache, debug mode, environment and app optimisation — and
presents them as colour‑coded cards with *"what this means"* and *"how to fix it"* guidance
written for non‑developers, not just engineers.

Built on top of [spatie/laravel-health](https://github.com/spatie/laravel-health) and
surfaced inside Statamic as a CP **Utility** plus a top‑level **Tools** nav link.

---

## Features

- ✅ **Five checks out of the box** — Used disk space (warn > 70 %, fail > 90 %), Cache,
  Debug mode, Environment, and Optimised app.
- 🗣️ **Plain English** — every check has a *what it means* line and a *how to fix* box, so
  clients and editors understand the result, not just developers.
- 🟢 🟠 🔴 **At‑a‑glance status** — passing / warning / needs‑attention pills with live counts.
- 🛠️ **Development‑aware** — checks that are only meant to pass in production (Debug Mode,
  Environment, Optimised App) are clearly flagged as *expected in dev* and won't alarm you
  while you're building locally. They go green automatically once deployed.
- 🔌 **Zero config** — registers itself via Laravel package discovery; nothing to publish.

## Requirements

| | |
| --- | --- |
| PHP | `^8.3` |
| Statamic | `^6.0` |
| Laravel | `^13.0` |
| spatie/laravel-health | `^1.40` (installed automatically) |

## Installation

This package isn't on Packagist yet, so add the repository to your project's `composer.json`:

```json
"repositories": [
    {
        "type": "vcs",
        "url": "https://gitlab.com/dnsk.work/statamic-site-health.git"
    }
]
```

Then require it:

```bash
composer require alexhalchenko/site-health
```

The addon auto‑registers — open the control panel and you'll find **Site Health** under
**Utilities**, plus a shortcut in the **Tools** nav.

## Usage

There's nothing to configure. Open **CP → Utilities → Site Health** (or click **Site Health**
in the Tools nav). Each card shows:

- the check name and a status pill,
- a short summary value (e.g. current disk usage %),
- and — when something needs attention — a **How to fix** box with concrete next steps.

In a non‑production environment a banner reminds you that *Debug Mode*, *Environment* and
*Optimised App* are **expected** to be red locally; they only need to pass on the live site.

### Tuning the checks

Checks are registered in `src/ServiceProvider.php` using spatie/laravel-health's fluent API.
For example, the disk thresholds:

```php
UsedDiskSpaceCheck::new()
    ->warnWhenUsedSpaceIsAbovePercentage(70)
    ->failWhenUsedSpaceIsAbovePercentage(90),
```

Add, remove or re‑tune checks to taste — see the
[spatie/laravel-health docs](https://spatie.be/docs/laravel-health/v1/available-checks/overview)
for the full catalogue of available checks.

## License

[MIT](LICENSE) — © dnsk.work. Built by [dnsk.work](https://dnsk.work).

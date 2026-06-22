<div align="center">

# Statamic Site Health

<img src="https://readme-typing-svg.demolab.com?font=Inter&weight=500&size=15&duration=3600&pause=1200&color=111111&center=true&vCenter=true&width=640&lines=Plain-English+health+checks+for+your+Statamic+control+panel" alt="" />

<p>
  <a href="https://packagist.org/packages/alexhalchenko/site-health"><img src="https://img.shields.io/packagist/v/alexhalchenko/site-health?style=flat-square&color=111111&label=packagist" alt="Packagist"></a>
  <a href="https://packagist.org/packages/alexhalchenko/site-health"><img src="https://img.shields.io/packagist/dt/alexhalchenko/site-health?style=flat-square&color=111111" alt="Downloads"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/License-MIT-111111?style=flat-square" alt="MIT"></a>
  <img src="https://img.shields.io/badge/PHP-%5E8.3-111111?style=flat-square" alt="PHP ^8.3">
  <img src="https://img.shields.io/badge/Statamic-%5E6.0-111111?style=flat-square" alt="Statamic ^6.0">
  <img src="https://img.shields.io/badge/Laravel-%5E13.0-111111?style=flat-square" alt="Laravel ^13.0">
  <a href="https://dnsk.work"><img src="https://img.shields.io/badge/by-dnsk.work-111111?style=flat-square" alt="by dnsk.work"></a>
</p>

</div>

A plain-English site-health dashboard for the Statamic control panel. It runs a set of
automated checks — disk space, cache, debug mode, environment and app optimisation — and
presents them as colour-coded cards with "what this means" and "how to fix it" guidance
written for non-developers, not just engineers.

Built on top of [spatie/laravel-health](https://github.com/spatie/laravel-health) and
surfaced inside Statamic as a CP **Utility** plus a top-level **Tools** nav link.

## Features

- **Five checks out of the box** — used disk space (warn > 70%, fail > 90%), cache, debug
  mode, environment, optimised app.
- **Plain English** — every check has a "what it means" line and a "how to fix" box, so
  clients and editors understand the result, not just developers.
- **At-a-glance status** — passing / warning / needs-attention counts.
- **Development-aware** — checks that only matter in production (debug mode, environment,
  optimised app) are flagged as expected in dev and go green automatically once deployed.
- **Zero config** — registers itself via Laravel package discovery; nothing to publish.

## Requirements

| | |
| --- | --- |
| PHP | `^8.3` |
| Statamic | `^6.0` |
| Laravel | `^13.0` |
| spatie/laravel-health | `^1.40` (installed automatically) |

## Installation

```bash
composer require alexhalchenko/site-health
```

The addon auto-registers. Open the control panel and you'll find **Site Health** under
**Utilities**, plus a shortcut in the **Tools** nav.

## Usage

Nothing to configure. Open **CP → Utilities → Site Health**. Each card shows the check name
and status, a short summary value (e.g. disk usage %), and — when something needs attention —
a "how to fix" box with concrete next steps.

In a non-production environment a banner reminds you that debug mode, environment and
optimised app are expected to be red locally; they only need to pass on the live site.

### Tuning the checks

Checks are registered in `src/ServiceProvider.php` using spatie/laravel-health's fluent API:

```php
UsedDiskSpaceCheck::new()
    ->warnWhenUsedSpaceIsAbovePercentage(70)
    ->failWhenUsedSpaceIsAbovePercentage(90),
```

Add, remove or re-tune checks to taste — see the
[spatie/laravel-health docs](https://spatie.be/docs/laravel-health/v1/available-checks/overview).

## License

[MIT](LICENSE) — © [dnsk.work](https://dnsk.work).

---

<div align="center">

**[dnsk.work](https://dnsk.work)** — a UI/UX design agency without the agency part.<br>
Senior-led, embedded, no six-week process.

</div>

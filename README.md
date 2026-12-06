# Gilded Rose in PHP

The [Gilded Rose kata](https://github.com/emilybache/GildedRose-Refactoring-Kata) refactored step by step, then extended with "Conjured" items. The rules are in [`GildedRoseRequirements.md`](GildedRoseRequirements.md). The `Item` class is not modified, as the kata requires.

## Run it

PHP 8.3 or later and [Composer](https://getcomposer.org) are required.

```sh
composer install
composer tests      # PHPUnit: unit tests, golden masters, approval tests
composer check-cs   # ECS, PER-CS style
composer phpstan    # PHPStan, level max, with the strict rules
composer check      # the three above, in this order
```

Print the stock over several days:

```sh
php fixtures/texttest_fixture.php 10
```

## Design

| File | Role |
| --- | --- |
| `src/GildedRose.php` | Checks every entry first, then asks the registry for a rule. It is the only place that modifies an `Item`. |
| `src/ItemState.php` | `sellIn` and `quality` as an immutable `readonly` value that carries the bounds of the quality. |
| `src/Updater/ItemUpdaters.php` | Chooses the updater from the item name. |
| `src/Updater/ItemUpdater.php` | The interface of an updater: it computes the state of the next day and changes nothing. |
| `src/Updater/DailyItemUpdater.php` | The steps of a day, written once. |
| `src/Updater/QualityRule.php` and its implementations | What differs per category: how the quality changes before and after the sell date. |
| `src/Updater/SulfurasUpdater.php` | The legendary item does not change. |

To add a category, write its `QualityRule` and register it in `ItemUpdaters`.

A rule is a small class behind an interface, and the steps of a day are shared by composition (`DailyItemUpdater` receives a rule) rather than by inheritance. Several categories therefore use the same steps without a base class that they all depend on.

### Rules beyond the original code

- A name that starts with `Conjured` loses quality twice as fast as a normal item.
- An inventory entry that is not an `Item` throws an `InvalidArgumentException`, before any item is changed. A missing inventory or a missing name is already refused by PHP through the declared types.

### What is deliberately not changed

- A quality outside 0 to 50 is not rejected: the original code processes it, so it still is.
- Names are matched exactly.

### Differences from the original code

None found. 45,402 scenarios were compared with the original code, with every integer quality from -20 to 120, and the results are identical.

## Choices and the alternatives rejected

- **Interface and small classes, not closures or one `match`.** A rule has a name, can be tested alone and can take a parameter (`DegradingRule(2)`). A `match` over names would keep all categories in one place that every change must edit. Closures would make the rules anonymous.
- **Composition, not a base class.** `DailyItemUpdater` receives a `QualityRule`, so the shared steps live once without a parent that every updater depends on. The cost is one more interface; a template-method base class, as in the teacher's Java, would be equally valid.
- **`Sulfuras` outside the day steps.** It changes nothing, so it implements `ItemUpdater` directly instead of providing two empty rules.
- **A registry built once, with a default.** An `if` chain on names would grow with every category. The registry maps exact names; only the `Conjured` family is matched by prefix, and near-misses (`conjured Mana Cake`, `Mana Cake Conjured`) are tested to pin it.
- **`ItemState` apart from `Item`.** `Item` cannot be changed, so the rules compute on an immutable copy and one method writes it back. Changing `Item` directly would spread the writes over every rule.
- **No rejection of a quality outside 0 to 50.** The original code accepts it, and a refactoring keeps behaviour, so it is recorded in tests instead of refused.

## The six principles

| Principle | Status | Evidence |
| --- | --- | --- |
| Nommer | acquis | Item names, bounds and thresholds are typed constants; methods are named after the business step (`forTheDay`, `oncePastSellDate`). |
| Découper en fonctions | acquis | `GildedRose::updateQuality()` is a loop that delegates; each class does one thing. |
| Maîtriser les effets de bord | partiel | One method writes to an `Item` (`GildedRose::write`), and the whole inventory is checked before anything changes. The `Item` itself stays mutable because the kata forbids changing it. |
| Préférer l'immuable | partiel | `ItemState`, the updaters, the rules and `GildedRose` are `readonly`. Same limit as above for `Item`. |
| Traiter les erreurs | acquis | An entry that is not an `Item` is rejected with an explicit message that a test checks. No behaviour is invented for odd qualities. |
| Éviter la duplication | acquis | The steps of a day exist once (`DailyItemUpdater`); normal and conjured items are one rule with a parameter. A new category touches two files: its rule and `ItemUpdaters`. |

## Tests

- `tests/GildedRoseTest.php`: the rules case by case, with the boundaries and the out-of-range qualities.
- `tests/GoldenMasterTest.php`: 3,690 combinations of name, sellIn and quality over 3 days, compared with files that are never regenerated from the current code. `golden-master.txt` was produced by the original kata code, `golden-master-conjured.txt` by the first Conjured implementation.
- `tests/ItemStateTest.php`: the state cannot be modified.
- `tests/ApprovalTest.php`: the approval tests that come with the kata, approved in `tests/approvals/`.

The approvals library is installed from its `Main` branch, as the kata asks, and raises PHP deprecations in its own code; they are ignored in `phpunit.xml`.

## License

The original kata is published under the [MIT license](license.txt).

# State & Progressive Events

SERIXA is **server-rendered first**: HTML is built and escaped in PHP, while lightweight progressive enhancement (`serixa.js`) attaches interactive behavior on the browser without a virtual DOM or client-side hydration engine.

## Request-Scoped Server State

- `StateManager` provides an in-memory key-value `WidgetState` store (`$widget->stateKey('filters')`).
- `StateManager::withInstance($manager, $callback)` scopes state cleanly within a single render pass and restores previous process state in `finally`.
- `RenderContext::stateManager()` isolates per-render state inside pipeline runs.

SERIXA deliberately does **not** claim client-side reactive virtual-DOM signals or bidirectional SPA data binding.

## Progressive Enhancement Runtime (`serixa.js` v2.0.0)

Attach handlers declaratively with `HasDomEvents` (`onClick()`, `onChange()`, `onInput()`, `onSubmit()`, etc.) and wire behaviors on the page:

```php
Button::make('Confirm')->onClick('confirmSave');
```

```javascript
window.Serixa.register('confirmSave', function (event, element) {
  console.log('Clicked:', element);
});
```

Built-in progressive modules mounted automatically when matching DOM markers appear:

- `modal` & `drawer` — focus trap, trigger return focus, `CSS.escape` ID lookup, and ordered `overlayStack` `Escape` closing (topmost overlay closes first).
- `dropdown` & `popover` — `aria-expanded` toggling and outside-click closing (toggling visibility on the panel element cleanly without hiding triggers).
- `tabs` — keyboard arrow navigation and synchronized `aria-selected` CSS styling (`.dark` and `[data-theme="dark"]` aware).
- `accordion` — accessible expanded/collapsed disclosures (`single` or `multiple`).
- `toast` — live-region auto-hide respecting `data-serixa-duration`, timer reset on re-trigger, and `[data-serixa-toast-dismiss]`.
- `tooltip` & `dismiss` (`alert`/`chip`).

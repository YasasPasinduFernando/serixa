# Forms & Validation

SERIXA separates **semantic HTML form widgets** (`serixa/framework`) from **validation and request data binding** (`serixa/forms`).

## Core Form Widgets (`serixa/framework`)

- `Form` — supports `method()`, `action()`, `enctype()`, `target()`, `novalidate()`, `onSubmit()`, and `csrf(string $token, string $fieldName = '_token')` to emit an escaped hidden CSRF field cleanly before children.
- Controls: `Input`, `PasswordInput`, `Textarea`, `Select`, `Checkbox`, `Radio`, `SwitchControl`, `SearchField`.
- Grouping & messaging: `FieldGroup`, `Label`, `HelperText`, `ErrorText`.

```php
use Serixa\Component\{Button, FieldGroup, Form, Input, Label};

$form = Form::make([
    FieldGroup::make([
        Label::make('Email')->for('email'),
        Input::make()->id('email')->name('email')->type('email')->required(),
    ]),
    Button::make('Save')->primary()->type('submit'),
])
    ->action('/settings')
    ->method('POST')
    ->csrf($sessionCsrfToken);
```

## Typed Form Builder & Validator (`serixa/forms`)

For full request binding, CSRF verification contracts, and validation rules:

```bash
composer require serixa/forms:^2.0
```

`serixa/forms` provides `FormBuilder`, `FormBinder`, `RequestData`, `Validator`, and `CsrfProvider`. See [`packages/forms/docs/forms.md`](../packages/forms/docs/forms.md) for package-level documentation.

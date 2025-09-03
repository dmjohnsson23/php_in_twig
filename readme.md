# PHP-in-Twig

Allows embedding PHP in Twig templates.

```twig
{% php %}
    echo "Hello World!";
{% endphp %}
```

## Ew, gross...why?

A very reasonable question. It feels a bit backward, doesn't it? But there are some use cases:

1. To implement complex template functions as "macros" which can be imported at will rather than polluting the global namespace.
2. For convenience when modernizing legacy plain-PHP code, to progressivly migrate to Twig without re-writing the most annoying bits (yet!).
3. For creating abominations, because why shouldn't you be allowed to shoot yourself in the foot if you're in to that sort of thing?

## Usage

In its most basic form, the PHP tag allows including raw PHP in twig templates, as seen above. Any text that is `yield`ed or `echo`ed will be reflected in the output template. ()

You may use most PHP features, with a few exceptions:

* You may not `use` classes or functions; you must specify the fully-qualified names for any classes or functions you call.
* You should not use the `return` statement in the outermost scope, as this will interfere with the extension's implementation.
* Stick with either `yield` or `echo`; using both interchangably in the same block may have unexpected results.
* Prefer using `yield` over `echo`; the latter will result in a deprecation warning from the Twig compiler.[^1]

[^1]: This warning is safe to ignore, but we can't easilly supress it. The extension uses output buffering to redirct all `echo`es to a single `yield`.

The PHP code will be executed in a separate scope from the main template logic, but you can pass variables into the scope using the same syntax used by built-in Twig tags, such as `include`:

```twig
{% php with {thing:1} %}
    yield "This is a $thing.";
{% endphp %}
```

Alternatively, you can expose the entire current Twig context with the following syntax, though changes in the PHP scope are *not* reflected back into the Twig scope.

```twig
{% php with context %}
    yield "This is a $thing.";
{% endphp %}
```

However, you can export values from the PHP scope back to the outer scope by adding a `set` argument to the `endphp` tag:

```twig
{% php with {thing:1} %}
    $thing = "This is a $thing.";
{% endphp set thing %}
{{ thing }}
```

As one of the main use-cases is to implement macros, a special `phpmacro` tag also exists, which is functionally equivilent to a `php` tag inside a `macro` tag:

```twig
{% phpmacro identify(thing) %}
    yield "This is a $thing.";
{% endphpmacro %}
```

Which would be funcationally identical to this:

```twig
{% macro identify(thing) %}
    {% php with context}
        yield "This is a $thing.";
    {% endphp %}
{% endmacro %}
```
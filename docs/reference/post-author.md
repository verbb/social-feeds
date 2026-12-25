# Post Author

A post author is the account that published a [post](docs:reference/post). Get it from a post’s `author` property. When the provider doesn’t supply author details, this is either `null` or an author with empty values, such as for Instagram hashtag posts, so check for a name before showing it.

```twig
{% if post.author and post.author.name %}
    {% if post.author.url %}
        <a href="{{ post.author.url }}">{{ post.author.name }}</a>
    {% else %}
        {{ post.author.name }}
    {% endif %}
{% endif %}
```

## Properties

::: reference
### `id`

**Type:** `string|null`

The author’s ID on the provider.
:::

::: reference
### `username`

**Type:** `string|null`

The author’s username on the provider, for providers that have one.
:::

::: reference
### `name`

**Type:** `string|null`

The author’s display name.
:::

::: reference
### `url`

**Type:** `string|null`

The URL of the author’s profile on the provider, when the provider reports it.
:::

::: reference
### `photo`

**Type:** `string|null`

The URL of the author’s profile photo.
:::

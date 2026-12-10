# LinkedIn
Follow these steps to configure LinkedIn for Social Feeds.

:::tip
The public LinkedIn API doesn't allow fetching posts for a Profile, so use a Company Page.
:::

## Connecting to LinkedIn

### Step 1: Register a LinkedIn App
1. Go to <a href="https://www.linkedin.com/developers/apps/new" target="_blank">LinkedIn Developer Apps</a> and login to your account.
1. Click the **Create App** button and complete all the required fields.
1. Navigate to the **Products** section.
1. Click the **Request Access** button for the **Community Management API** product.
    - You will be required to authenticate with your Company, and submit an access request form.
1. Navigate to the **Auth** section.
1. Click the edit icon for the **Authorized Redirect URLs** field.
1. Enter the value from the **Redirect URI** field in Social Feeds.
1. Copy the **Client ID** from LinkedIn and paste in the **Client ID** field in Social Feeds.
1. Copy the **Client Secret** from LinkedIn and paste in the **Client Secret** field in Social Feeds.

## Available Content
LinkedIn provides the following types of content as posts.

- Company Posts


## API Version
Social Feeds sends a `Linkedin-Version` header with each request, which pins the LinkedIn API version it was tested against. LinkedIn retires each version about a year after its release. If LinkedIn retires the version before you can update Social Feeds, you can set a newer version for the source in your [configuration](docs:get-started/configuration), using the source's handle as the key.

```php
return [
    'sources' => [
        'linkedIn' => [
            'config' => [
                'restVersion' => '202612',
            ],
        ],
    ],
];
```

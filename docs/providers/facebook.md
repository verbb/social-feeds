# Facebook
Follow these steps to configure Facebook for Social Feeds.

:::tip
Your Facebook App **does not** require review and approval by Facebook to use Social Feeds.
:::

## Connecting to Facebook

### Step 1. Admin Access to Facebook Page
In order to fetch posts from a Facebook Page, you must be an Admin for the page you want to access.

### Step 2: Register a Facebook App
1. Go to the <a href="https://developers.facebook.com/apps/" target="_blank">Meta for Developers</a> page.
1. Click the **Create App** button.
1. Select **I don’t want to connect a business portfolio yet.** and click the **Next** button.
1. Select **Other** and click the **Next** button.
1. Select **Business** and click the **Next** button.
1. Fill in the **App Name** and **App Contact Email**. The **Business Portfolio** is optional.

### Step 3: Setup Facebook Login for Business
1. Once created, in the left-hand sidebar, click the **Add Product** button.
1. Under **Facebook Login for Business** click the **Set Up** button.
1. Navigate to the **Facebook Login for Business** section in the left-hand sidebar, click **Settings**.
1. For the **Valid OAuth Redirect URIs** setting, enter the value from the **Redirect URI** field in Social Feeds.
1. Click the **Save Changes** button.
1. Navigate to **App Settings** → **Basic** item in the left-hand sidebar.
1. Enter your domain name to the **App Domains** field.
1. Click the **Save Changes** button.
1. Copy the **App ID** from Facebook and paste in the **Client ID** field in Social Feeds.
1. Copy the **App Secret** from Facebook and paste in the **Client Secret** field in Social Feeds.
1. Save the Social Feeds source, ready to connect.

### Step 4: Connect to Facebook
1. In the Social Feeds source settings, click the **Connect** button and login to Facebook.
1. Ensure you pick the Facebook Business account associated with the Page you need to access.
1. Ensure you pick the Facebook Page you have admin access to.

### Step 5: Select Your Facebook Page
1. Select a **Facebook Page** that you'd like connected to.
1. Click the **Save** button for the source.

## Available Content
Facebook provides the following types of content as posts.

- Page Feed (Posts from your Facebook page)
- Photos (Photos from your Facebook Photos page)
- Videos (Videos from your Facebook Videos page)
- Reels (Reels from your Facebook page)
- Events (Events from your Facebook Events page)


## API Version
Social Feeds uses Meta's Graph API v26.0. Meta supports each Graph API version for about two years. If Meta retires it before you can update Social Feeds, you can set a newer version for the source in your [configuration](docs:get-started/configuration), using the source's handle as the key.

```php
return [
    'sources' => [
        'facebook' => [
            'config' => [
                'graphApiVersion' => 'v27.0',
            ],
        ],
    ],
];
```

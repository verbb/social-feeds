# Instagram
Follow these steps to configure Instagram for Social Feeds.

:::tip
Your Facebook/Instagram App **does not** require review and approval by Facebook/Instagram to use Social Feeds.
:::

:::warning
In order to fetch from Instagram, you must ensure the following:

- Your Instagram account is set to "Business" and not "Creator".
- Your Instagram account is linked to a Facebook page.
:::

## Connecting to Instagram

### Step 1: Register a Facebook App
1. Go to the <a href="https://developers.facebook.com/apps/" target="_blank">Meta for Developers</a> page.
1. Click the **Create App** button.
1. Fill in the app details and click the **Next** button.
1. Select **Others** → **Other** and click the **Next** button.
1. If asked to connect to a business portfolio, select **I don’t want to connect a business portfolio yet.** and click the **Next** button.
1. Select **Business** as the app type and click the **Next** button.
1. Fill in the **App Name** and **App Contact Email**. The **Business Portfolio** is optional.

### Step 2: Setup Instagram Graph API
1. Once created, in the left-hand sidebar, click the **Add Product** button.
1. Under **Instagram** click the **Set Up** button.

### Step 3: Setup Facebook Login for Business
1. In the left-hand sidebar, click the **Add Product** button.
1. Under **Facebook Login for Business** click the **Set Up** button.
1. Navigate to the **Facebook Login for Business** section in the left-hand sidebar, click **Settings**.
1. For the **Valid OAuth Redirect URIs** setting, enter the value from the **Redirect URI** field in Social Feeds.
1. Click the **Save Changes** button.
1. Navigate to **App Settings** → **Basic** item in the left-hand sidebar.
1. Enter your domain name to the **App Domains** field.
1. Enter your **Privacy Policy URL** and **Terms of Service URL**.
1. Click the **Save Changes** button.
1. Copy the **App ID** from Facebook and paste in the **Client ID** field in Social Feeds.
1. Copy the **App Secret** from Facebook and paste in the **Client Secret** field in Social Feeds.
1. Save the Social Feeds source, ready to connect.

### Step 4: Connect to Instagram
1. In the Social Feeds source settings, click the **Connect** button and login to Instagram.
1. Ensure you pick the Facebook Business account associated with the Instagram account you need to access.
1. Ensure you pick the Facebook Page that has admin access to your Instagram account.
1. Ensure you pick the Instagram Account to access.

### Step 5: Select Your Instagram Business Account
1. Select the **Instagram Business Account** that is linked to your Facebook page, to pull content from.
1. Click the **Save** button for the account.

## Available Content
Instagram provides the following types of content as posts.

- Profile Posts (Posts from your Instagram profile)
- Hashtags (Posts containing hashtags)
- Tagged Posts (Posts you have been tagged in)


## API Version
Social Feeds uses Meta's Graph API v26.0. Meta supports each Graph API version for about two years. If Meta retires it before you can update Social Feeds, you can set a newer version for the source in your [configuration](docs:get-started/configuration), using the source's handle as the key.

```php
return [
    'sources' => [
        'instagram' => [
            'config' => [
                'graphApiVersion' => 'v27.0',
            ],
        ],
    ],
];
```

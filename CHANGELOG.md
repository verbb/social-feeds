# Changelog

## Unreleased

### Fixed
- Fixed code that’s deprecated in PHP 8.4 and later.

## 2.1.2 - 2026-12-28

### Changed
- Updated the minimum Auth requirement to `2.2.1`.
- Updated Plugin Kit to 2.6.2 and the frontend build toolchain to Vite 8.4.6.

### Fixed
- Fixed an error when getting posts if the **Cache Duration** setting was a number of seconds saved from the control panel, was zero, or was empty.
- Fixed a feed’s `sources` field in GraphQL returning every source on the site instead of the enabled, connected sources in the feed.
- Fixed an error when querying a source’s `isConnected` field in GraphQL.
- Fixed an error when querying `posts` directly inside `socialFeeds` in GraphQL. It now returns posts from every enabled, connected source.
- Fixed the **Mentions** option for X (Twitter) sources matching tweets that mention any account. It now only fetches tweets that mention the connected account.
- Fixed LinkedIn sources ignoring the `postsLimit` setting and the `--limit` console option, and always fetching 10 posts.
- Fixed the URL of posts from YouTube search sources missing the video ID.
- Fixed the URL of Facebook video and reel posts missing the domain.
- Fixed Instagram posts not including their number of likes and comments.
- Fixed posts from YouTube search sources not including their number of comments.

## 2.1.1 - 2026-12-19

### Changed
- Updating now adds Auth’s new index to its token table, so finding a connected account’s token stays fast on sites with many stored tokens.
- Update the minimum Auth requirement to `2.2.0`.

## 2.1.0 - 2026-12-11

### Added
- Add the option to set a source’s LinkedIn API version with `config.restVersion` in `config/social-feeds.php`, for when LinkedIn retires a version before a plugin update is out.

### Changed
- Facebook and Instagram sources now use Meta’s Graph API v26.0, as Meta no longer supports v15.0 or v19.0. Set `config.graphApiVersion` for a source to use a different version.

### Fixed
- Fixed a PHP deprecation notice when getting posts with caching disabled.

## 2.0.27 - 2026-11-29

### Fixed
- Fixed a high-severity information disclosure vulnerability.

## 2.0.26 - 2026-11-24

### Added
- Add a setup checklist to the Feeds page on new installs, which walks through adding and connecting a source and creating a feed, and stays until the first feed is created.
- Add empty states for the Sources and Feeds lists, and for the feed preview before posts are loaded or when no posts come back.

### Changed
- The control panel now uses Plugin Kit for its setup checklist and empty states.

## 2.0.25 - 2026-11-05

### Fixed
- Fixed an error when previewing a feed with no sources selected.
- Fixed a database error when saving a feed or source with a handle that’s already in use, which now shows a validation error.
- Fixed the Delete action showing on new feed and source pages.
- Fixed deleting a feed or source that could not be found returning a success response.

## 2.0.24 - 2026-11-01

### Fixed
- Fixed the Delete action on feed and source edit pages failing with an error.
- Fixed `craft.socialFeeds.getFeedByUid()` never returning a feed.

## 2.0.23 - 2026-10-22

### Changed
- Updated the frontend build toolchain to Vite 8.3.4.

## 2.0.22 - 2026-10-15

### Changed
- Updated Craft API usage to avoid deprecated calls.

## 2.0.21 - 2026-10-07

### Changed
- Require Verbb Base 3.0.20 or later so shared control-panel layouts use the current asset bundle namespace. ([verbb-base#3](https://github.com/verbb/verbb-base/issues/3))

## 2.0.20 - 2026-10-05

### Fixed
- Fixed a medium-severity resource exhaustion vulnerability.
- Fixed a low-severity resource exhaustion vulnerability.

## 2.0.19 - 2026-10-02

### Changed
- Updated the required version of `verbb/base` to 3.0.19.

### Fixed
- Fixed medium-severity information disclosure vulnerabilities.
- Fixed a potential information disclosure vulnerability.

## 2.0.18 - 2026-09-30

### Changed
- Route plugin settings through the plugin’s authorized settings controller.
- Update LinkedIn API version.

### Fixed
- Fixed a high-severity authorization vulnerability. ([GHSA-vfwr-67c5-cv69](https://github.com/verbb/social-feeds/security/advisories/GHSA-vfwr-67c5-cv69))
- Fixed a high-severity stored cross-site scripting vulnerability.
- Fixed OAuth callback transaction validation.
- Fixed authorization for connecting and disconnecting OAuth sources. ([GHSA-vfwr-67c5-cv69](https://github.com/verbb/social-feeds/security/advisories/GHSA-vfwr-67c5-cv69))
- Fixed OAuth callback redirects being evaluated as Twig templates.

## 2.0.17 - 2026-09-14

### Changed
- Align documentation filenames with page titles and update internal links.
- Updated documentation for clearer, more consistent guidance.

## 2.0.16 - 2026-09-13

### Changed
- Normalize plugin settings.

## 2.0.15 - 2026-05-03

### Changed
- Bump `verbb/auth` to allow `firebase/php-jwt` 7.x.

## 2.0.14 - 2026-04-29

### Added
- Add Reels support for Facebook.

## 2.0.13 - 2026-03-28

### Added
- Add the ability to override the default Redirect URI as a plugin setting.

## 2.0.12 - 2026-02-07

### Fixed
- Fix a redirect error when connecting to a source in the control panel.
- Fix an error when creating a new source.

## 2.0.11 - 2026-01-13

### Added
- Add additional action for refresh all enabled sources without handle.
- Add additional console output for post refresh console command.

## 2.0.10 - 2025-11-06

### Changed
- Update Linkedin API version.

## 2.0.9 - 2025-07-18

### Changed
- Update `symfony/property-access` and `symfony/serializer` dependency.

## 2.0.8 - 2025-07-18

### Changed
- Update English translations.

## 2.0.7 - 2025-05-20

### Added
- Add LinkedIn source.

## 2.0.6 - 2025-05-01

### Fixed
- Fix an error with fetching post image when provider is not set.
- Fix an error with Twitter/X source.
- Fix status indicator for various UI elements.

## 2.0.5 - 2025-03-04

### Changed
- Update support for Twitter to X.
- Improve accessibility of some items for posts.

## 2.0.4 - 2025-02-05

### Changed
- Update Facebook source to use `business_management` scope.

## 2.0.3 - 2024-09-14

### Removed
- Remove the ability to create feeds to a Facebook Group (no longer possible via Facebook’s API).

## 2.0.2 - 2024-09-07

### Added
- Add Craft Teams support for permissions.

## 2.0.1 - 2024-05-29

### Added
- Add support for `headlessMode` redirect URIs.
- Add `business_management` scope to Instagram.

### Changed
- Update English translations.
- Update `graphApiVersion` for Instagram.

## 2.0.0 - 2024-05-13

### Added
- Add improved session-handling for authorization and callback methods, to improve failed sessions in some cases.
- Improve error feedback for feeds preview.

### Changed
- Now requires PHP `8.2.0+`.
- Now requires Craft `5.0.0+`.

### Fixed
- Fix an error when uninstalling the plugin.
- Fix Facebook photos not returning all photos.
- Update `symfony/property-access` dependency.
- Fix an error when uninstalling.

## 1.0.16 - 2026-05-03

### Changed
- Bump `verbb/auth` to allow `firebase/php-jwt` 7.x.

## 1.0.15 - 2025-11-06

### Changed
- Update Linkedin API version.

## 1.0.14 - 2025-07-18

### Changed
- Update `symfony/property-access` and `symfony/serializer` dependency.

## 1.0.13 - 2025-07-18

### Changed
- Update English translations.

## 1.0.12 - 2025-05-20

### Added
- Add LinkedIn source.

## 1.0.11 - 2025-05-01

### Fixed
- Fix an error with fetching post image when provider is not set.
- Fix an error with Twitter/X source.

## 1.0.10 - 2025-03-04

### Changed
- Update support for Twitter to X.
- Improve accessibility of some items for posts.

## 1.0.9 - 2024-09-14

### Removed
- Remove the ability to create feeds to a Facebook Group (no longer possible via Facebook’s API).

## 1.0.8 - 2024-05-29

### Changed
- Update English translations.

## 1.0.7 - 2024-04-29

### Added
- Add support for `headlessMode` redirect URIs.

### Changed
- Update English translations.

## 1.0.6 - 2024-04-18

### Added
- Add `business_management` scope to Instagram.

### Changed
- Update `graphApiVersion` for Instagram.

## 1.0.5 - 2024-04-05

### Added
- Add improved session-handling for authorization and callback methods, to improve failed sessions in some cases.
- Improve error feedback for feeds preview.

### Fixed
- Fix an error when uninstalling the plugin.
- Fix Facebook photos not returning all photos.

## 1.0.4 - 2024-02-11

### Fixed
- Fix Facebook source not connecting.

## 1.0.3 - 2023-12-08

### Fixed
- Fix YouTube offline access type.

## 1.0.2 - 2023-09-26

### Added
- Add ability to set `scopes` and `authorizationOptions` for accounts in config files.
- Add current site support to Redirect URI for multi-sites.

## 1.0.1 - 2023-03-05

### Fixed
- Fix incorrect unique index for posts database table.
- Fix an issue when fetching posts when saving, when existing cache data exists.
- Fix an error when creating a source.
- Fix an error when saving a feed with no sources.
- Fix Redirect URI not working correctly for multi-sites.

## 1.0.0 - 2023-02-01

### Added
- Initial release

=== ACW Custom Messages for Password Protected Pages ===
Contributors: lorenzof
Tags: password, password protected, private, message, page
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.1.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Customize the message displayed on password protected content, globally or with a different message for each page or post.

== Description ==

By default, WordPress displays a message such as "This content is password protected. To view it please enter your password below:" on password protected posts and pages.

**ACW Custom Messages for Password Protected Pages** lets you replace that message with your own text or HTML. You can set a default message for all password protected content, and you can also assign a **different custom message to each specific page, post or custom post type** from the plugin settings screen.

Features:

* Change the default password protected message to any text/HTML, using the visual editor.
* Add as many content-specific messages as you like: select a page, post or custom post type item, write its custom message, and add another one for different content.
* Content-specific messages override the default message.
* The content dropdown only lists password protected items, so it stays short and easy to browse even on large sites.
* Optional "wrong password" message: write your own text in place of the short "Invalid password." notice of WordPress. It also works on versions before WordPress 6.8, which show no notice at all.
* Remove the "Protected:" and "Private:" prefixes from titles, so "Protected: Page Title" shows as "Page Title" (private content keeps being visible only to the users allowed to see it).
* Change the "Password" input label to any custom text.
* Dedicated settings screen under **Settings → Password Messages**.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/acw-password-protected-messages` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the "Plugins" screen in WordPress.
3. Go to **Settings → Password Messages** to configure your messages.

== Frequently Asked Questions ==

= Can I set a different message for each page or post? =

Yes. On the settings screen, under "Content-specific messages", select the content and write its custom message. Click "Add another message" to configure a different message for other content.

= What happens if a page or post has no specific message? =

The default message is shown. If no default message is set either, the standard WordPress message is displayed.

= Does it work with posts and custom post types too? =

Yes. Both the default message and the content-specific messages work with pages, posts and any public custom post type.

= Can I change the error shown when the password is wrong? =

Yes. Fill in the "Wrong password message" field on the settings screen and visitors will see it after a failed attempt. Leave it empty to keep the notice of WordPress: "Invalid password." since WordPress 6.8, nothing on earlier versions.

When the field is filled in, the plugin sets a technical cookie as the password is sent: it contains only the ID of the content and is deleted on the next page (it lasts one minute at most). It is what makes the message appear only after an attempt.

= Does it work on multilingual sites? =

Yes, with WPML or Polylang. The message set for a page or post is also shown on its translations, unless a translation has its own message on the settings screen. The texts can be translated with WPML String Translation or in the string translations of Polylang.

= Why doesn't my page appear in the dropdown? =

The dropdown only lists content that is password protected. Set the page visibility to "Password protected" first, then come back to the settings screen.

== Screenshots ==

1. Settings screen with the default message, the wrong password message and content-specific messages.
2. Custom message displayed on a password protected page.

== Changelog ==

= 1.1.3 =
* Fix: on sites in languages other than English and Italian, the texts you have not customized (message, label and button) stay in the language of the site instead of turning to English.
* Fix: in block themes the button of the form keeps the style of the theme.
* Fix: the "Wrong password message" also appears when the visitor comes from an address with parameters (e.g. `?utm_source=`) or from another page such as the home page, or when the browser does not send the referer.
* Fix: on multilingual sites made with WPML or Polylang, the message set for a content is also shown on its translations.

= 1.1.2 =
* Fix: when the "Wrong password message" is empty, the "Invalid password." notice of WordPress (6.8 or later) is no longer removed.
* Fix: visitors no longer land on a blank page after entering the password when the browser or the site does not send the referer (on WordPress 6.8 or later).
* Fix: the message shown is always the one of the content the form belongs to.
* Fix: a selected content is no longer marked as "no longer protected" when it is only missing from the list, on sites with more than 500 protected items.
* Tweak: with WPML, the wrong password message and the content-specific messages can be translated too.
* Tweak: the wrong password message is announced by screen readers.
* Tweak: uninstall removes the settings on every site of a multisite network.
* Readme: the plugin also removes the "Private:" prefix from titles.

= 1.1.1 =
* Fix: the bundled Italian translation is now loaded, so the plugin appears in Italian on sites set to Italian (it stays in English on sites in other languages).

= 1.1.0 =
* Content-specific messages now work with posts and custom post types, not just pages.
* The content dropdown only lists password protected items, grouped by post type.
* Previously saved selections stay visible even if the content is no longer password protected.
* New optional "wrong password" message, shown after a failed attempt (WordPress shows no feedback by default).

= 1.0.0 =
* Initial release.
* Dedicated settings page under Settings → Password Messages.
* Default message with visual editor.
* Multiple page-specific messages: select a page and assign it a custom message.
* Custom "Password" field label.

== Upgrade Notice ==

= 1.1.3 =
The texts you have not customized stay in the language of the site, and the wrong password message also appears to visitors who come from links with parameters.

= 1.1.2 =
The "Invalid password." notice of WordPress is shown again when you have not written your own message.

= 1.1.1 =
The settings page and messages now appear in Italian on sites set to Italian.

= 1.1.0 =
Custom messages can now be assigned to posts and custom post types, and you can show an error message after a wrong password attempt.

= 1.0.0 =
Initial release.

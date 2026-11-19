=== All in One Invite Codes ===
Contributors: svenl77, gfirem, marin25089, camiloluna
Tags: registration, invite only, invite codes
Requires at least: 5.9
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Invite-only registration: create invite codes, assign them to emails and let members invite friends. Add-ons for BuddyPress, BuddyForms, WooCommerce.

== Description ==

Get full control over the registration process by enabling invitation based Registration on your site.

[youtube https://www.youtube.com/watch?v=GQ9f_YpyReQ]

= What you get for free =

* Invite codes with a status and a disable action
* Per code: assign it to an email address, make it multi-use with a number of uses, set how many new codes the new member receives, and add a purpose
* Invite email sent automatically when a code is assigned to an email address, with editable templates
* Members can edit the subject and message of each invite before they send it
* Invite code field on the WordPress registration form
* Create many codes at once
* Tree view: invite tree, user tree, user tracker and basic statistics
* Shortcodes so members can see their codes and invite friends from any page

= How it works =

You create the first batch of invite codes and decide how many new codes each new member receives. Members can then invite their friends, and every friend who registers with a code receives new codes too, so your user base grows by invitation. You can also run the plugin invite-only without letting members invite others.

= Want more? Paid add-ons =

The core plugin is free. Three paid add-ons bring invite codes to BuddyPress, BuddyForms and WooCommerce. They are sold together in the Invite Codes Bundle.

* BuddyPress: invite-only BuddyPress or BuddyBoss signup, an "Invite Friends" profile tab where members create codes, send one or many invitations and track sent invites, an automatic friend request and follow from the new member to the inviter, and a widget with the member's codes
* BuddyForms: an invite code field for any BuddyForms form, filled in automatically from the invite link
* WooCommerce: invite-only products that ask for a valid code at checkout, selling invite codes as a product, and a WooCommerce purchase email template

[Get the Invite Codes Bundle on themekraft.com](https://themekraft.com/plugins/all-in-one-invite-codes/?utm_source=wordpress.org&utm_medium=referral&utm_campaign=free-vs-pro&utm_content=all-in-one-invite-codes)

= Use cases =

* Make your site launch more attractive
* Keep your member flow transparent
* Create a homogeneous user base
* Use it for marketing to generate a snowball effect
* Invite people to write on your site
* Find out who invited each member with the invite tree

== Installation ==
Install like any other WordPress plugin.
Upload the entire folder to the /wp-content/plugins/ directory or install the plugin through the WordPress plugins screen directly.
Activate the plugin through the 'Plugins' menu in WordPress.
Have fun!

== Frequently Asked Questions ==

= Is the plugin free? =

Yes. The core plugin is free, including invite codes, invite emails, the registration form field and the invite tree. You do not need a license to use it. Paid add-ons connect it to BuddyPress, BuddyForms and WooCommerce.

= Can I create invite codes for one specific email address? =

Yes. Assign a code to an email address and the invite email is sent automatically.

= Can I define how many new codes get created for each new user? =

Yes. Set it per code.

= Can I use this out of the box with the WordPress registration? =

Yes. The invite code field is added to the default WordPress registration form.

= Why does a visitor see "Too many attempts, please try again later"? =

After 10 wrong invite codes from the same IP address within an hour, that address cannot use invite codes for one hour. If your site is behind a proxy or CDN that does not pass the visitor's IP address to WordPress, all visitors share one address and can block each other. Ask your host to pass the real visitor IP, return it with the `all_in_one_invite_codes_client_ip` filter, or turn off "Limit failed invite code attempts" in Invite Codes > Settings > General Settings. Developers can change the numbers with the `all_in_one_invite_codes_failed_attempts_limit` filter.

= Can a code be used more than once? =

Yes. Make a code multi-use and set the number of uses.

= Can members write their own invite message? =

Yes. When a member sends an invite, the Subject and Message fields can be edited. They are pre-filled from the email templates you set.

= Can members manage their invite codes from their BuddyPress profile? =

That needs the paid BuddyPress add-on, which adds an "Invite Friends" tab to the profile. Without it, members can see their codes and invite friends from any page with the included shortcodes.

= Can I limit products to invited customers, or sell invite codes? =

Yes, with the paid WooCommerce add-on.

= Does it work with BuddyBoss? =

Yes. The paid BuddyPress add-on works with BuddyPress and BuddyBoss.

== Screenshots ==
1. Manage Invite Codes
2. Create new Invite Codes
3. General Settings
4. Mail Templates
5. List Codes on the Frontend
6. eMail Form

== Changelog ==
= 1.3.7 - 3 Dec 2026 =
* New invite codes are now 12 characters long. Existing codes keep working.
* Added a limit on failed invite code attempts: after 10 wrong invite codes from one IP address within an hour, that address cannot use invite codes for an hour. If your site is behind a proxy or CDN that hides visitor IP addresses, turn the limit off with the new "Limit failed invite code attempts" option in General Settings, or see the FAQ.
* Members can now send up to 20 invitations per day. Administrators are not limited. Use the `all_in_one_invite_codes_daily_invite_limit` filter to change it.
* The number of new invite codes a member sets on a code is now limited to the amount in the General settings. Administrators are not limited.
* The unassigned codes shortcode now lists only codes that can still be used.
* Invite codes are no longer exposed in the REST API.
* Fixed invites going out with an empty subject and message, and new codes giving no follow-up codes, on sites where the settings had never been saved.
* Fixed the `[all_in_one_invite_codes_create]` shortcode showing above the page on block themes.
* Tested up to WordPress 7.2.

= 1.3.6 - 20 Nov 2026 =
* Security: only administrators can create and edit invite codes in wp-admin. To allow other roles, use the `all_in_one_invite_codes_manage_codes_capability` filter.
* Security: disabled multiple use invite codes now stop working.
* Security: creating invite codes from the front end now checks who is creating them, and an existing invite code can no longer be created again.
* Security: member names are now escaped in the Tree View.

= 1.3.5 - 19 Nov 2026 =
* Fixed saving the General settings turning off the invite code requirement on the WordPress registration form. If you saved the General settings since version 1.3.0, check that "Default Registration" is still set the way you want after updating.
* Fixed the WooCommerce registration setting of the WooCommerce add-on not being saved.
* Fixed PHP warnings in the invited-by shortcode for logged-out visitors and when invites are created from the BuddyPress profile.

= 1.3.4 - 18 Nov 2026 =
* The premium version now satisfies add-ons that list All in One Invite Codes as a required plugin (WordPress 6.5+ plugin dependencies).
* Updated the Go Pro links to the current themekraft.com product pages.
* The Go Pro page now lists only what the Invite Codes Bundle includes, and the readme no longer announces add-ons that are not planned.

= 1.3.3 - 07 Oct 2026 =
* Fixed a fatal error when activating the premium version while the free version is active. Activating one version now deactivates the other one.
* Invite Codes Bundle licenses can now be activated in All in One Invite Codes, so the Go Pro menu is hidden for bundle owners.

= 1.3.2 - 05 Oct 2026 =
* Fixed a PHP warning on the WooCommerce order edit screen when High-Performance Order Storage (HPOS) is enabled.

= 1.3.1 - 03 Oct 2026 =
* Removed build tooling files that were accidentally included in the 1.3.0 package.

= 1.3.0 - 03 Oct 2026 =
* Plugin Check: fixed plugin-header License field, removed the invalid Network header, stripped hidden macOS metadata, and removed vestigial empty Freemius leftover directories.
* Plugin Check: hardened AJAX endpoints with proper nonce verification, ownership-based authorization (post owners and admins) for the user-facing manage / disable / resend actions, and full unslash + sanitize on every accepted input.
* Plugin Check: replaced raw output with escaped variants, replaced `rand()` with `wp_rand()`, fixed text-domain mismatches across the codebase, replaced concatenated translation strings with `sprintf()` plus translator notes, and added missing ABSPATH guards.
* Plugin Check: switched the settings sanitize callbacks from a passthrough to typed sanitizers and cached the direct `$wpdb` query used by the bulk tree admin screen.
* Plugin Check: dropped the manual `load_plugin_textdomain()` call — WordPress.org has loaded translations automatically since WP 4.6.
* Fixed a long-standing bug in the "Invite a Friend Now" handler that bound the recipient email to the invite code before checking whether `wp_mail()` actually delivered. A delivery failure no longer permanently locks the code to an address it never reached, so the inviter can retry from the same code.
* Cleaned up the user-facing English copy: typos ("manny", "thais", "below to" → "belong to", "Valide" → "Valid"), broken phrasing ("could not get send" → "could not be sent", "can not get changed/resent" → "cannot be changed/resent", "Multi use invite code limit reached" → "Use limit reached for this multi-use invite code"), and several rewritten admin descriptions for clarity. POT regenerated; bundled es_ES / pt_BR translations carried forward where the meaning was preserved.
* Updated Freemius SDK to 2.13.1.
* Wired Freemius bundle credentials so the Invite Codes Bundle license auto-activates after purchase.
* Reworked the Go Pro page to use the parameterized shared pricing-page submodule with three site-license tiers.
* Refreshed the Go Pro page card layout to a responsive CSS grid.
* Highlighted the Go Pro menu link in the admin sidebar.
* Plugin Check: cleaned up second-pass scan residuals — annotated helper-verified AJAX nonce reads (the `_check_nonce` helper sits between PCP and the unslashed `$_POST` access), suppressed sanitize-after-unslash false positives on the metabox save flow, repositioned the dynamic `$wpdb->prepare` placeholder ignore block in the bulk tree query, and aligned the read-only `$_GET` admin-tab routing reads with proper phpcs:disable/enable annotations. Three TextDomainMismatch warnings on the shared pricing-page submodule are now suppressed at the submodule layer.
* Plugin Check: aligned `@package` docblocks with the readable Plugin Name "All in One Invite Codes" (was the snake_case slug `all_in_one_invite_codes`).
* Trashed a stray `vendor/freemius/wordpress-sdk/assets/img/wc4bp.png` left over from cross-plugin Freemius admin browsing.
* Tested up to WordPress 6.9.
* The Go Pro page sells the Invite Codes Bundle, and it is hidden on sites with an active bundle license.
* Requires WordPress 5.9 or later and PHP 7.4 or later.
* Tested up to WordPress 7.1.

= 1.2.0 - 26 Jun 2025 =
* Updated Freemius SDK.
* Update Go Pro page.
* Tested up to WordPress 6.8.1.

= 1.1.15 - 10 Jul 2024 =
* Updated Freemius SDK.
* Tested up to WordPress 6.6

= 1.1.14 - 16 Nov 2023 =
* Updated Freemius SDK.
* Tested up to WordPress 6.4.1

= 1.1.13 - 02 Sep 2023 =
* Fixed issue with new invite codes amount in bulk creation process.
* Tested up to WordPress 6.3.1

= 1.1.12 - 25 Jul 2023 =
* Fixed issue with extension All in One Invite Codes BuddyPress.

= 1.1.11 - 05 Jul 2023 =
* Fixed XSS vulnerability issue.
* Tested up to WordPress 6.2.2

= 1.1.10 - 04 May 2023 =
* Tested up to WordPress 6.2
* Updated Freemius SDK.

= 1.1.9 - 24 Mar 2023 =
* Removed unwanted text line from settings page.
* Updated Freemius SDK.

= 1.1.8 - 14 Mar 2023 =
* Updated Freemius SDK.

= 1.1.7 - 08 Feb 2023 =
* Removed external images from go pro screen.
* Renamed some HTML elements to avoid conflicts with other screens.

= 1.1.6 - 05 Jan 2023 =
* Fixed issue with user tracker screen.
* Added Go Pro menu tab.

= 1.1.5 - 22 Dec 2022 =
* Fixed issue with HTML tags in email template.

= 1.1.4 - 16 Dec 2022 =
* Updated Freemius SDK.
* Added bundle license auto activation.

= 1.1.3 - 30 Nov 2022 =
* Updated Freemius SDK.

= 1.1.2 - 21 Nov 2022 =
* Fixed issue with invite codes bulk process.
* Tested up to WordPress 6.1.1

= 1.1.1 - 19 Oct 2022 =
* Fixed issue with email template default settings.
* Fixed issue with general section default settings.
* Fixed CSS issues with two shortcodes.
* Updated list of availables shortcodes.
* Tested up to WordPress 6.0.3

= 1.1.0 - 20 Jul 2022 =
* Fixed issue with invite email template.
* Fixed security issue.
* Tested up to WordPress 6.0.1

= 1.0.15 - 17 May 2022 =
* Fixed vulnerability issue.
* Fixed issue with tree view.
* Tested up to WordPress 6.0

= 1.0.14 - 17 May 2022 =
* Updated readme.txt

= 1.0.13 - 18 Mar 2022 =
* Fixed security issue.

= 1.0.12 - 1 Mar 2022 =
* Added new option to allow multiple use codes.
* Added new shortcode to create a list of unassigned codes on Frontend.
* Added new descriptive video in readme.txt file.
* Tested up to WordPress 5.9

= 1.0.11 - 19 Sep 2021 =
* Fixed: wp_mail error when destination email is empty
* Added Invite code length option
* Tested up with WordPress 5.8

= 1.0.10 - 8 Jun 2021 =
* Fixed: Show  descriptive message when an invite code was already used or got deactivated.
* Feature: Bulk Create Invite Codes.
* Fixed:  When default registration is disabled change the URL of the registration link.
* Feature: Added new hook to add custom email templates.
* Fixed: AIOIC  style overlaping Buddyforms li Tags.
* Tested up with WordPress 5.7.2

= 1.0.9 - 8 Mar 2021 =
* Added new feature to trace start to end of the invite codes information.
* Added shortcode to tracker who invited user from Front-end.
* Tested up with WordPress 5.7

= 1.0.8 - 26 Jan  2021 =
*  Added first styles

= 1.0.7 - 28 Dec  2020 =
* Added new filter all_in_one_invite_code_custom_email to allow developers email modifications.

= 1.0.6 - 14 Sept 2020 =
* Update the minimum wordpress version.

= 1.0.5 – 28 April. 2020
* Fixed case sensitive  email validation
* Fixed email template and registration link
* Updated the language files.
* Fixed send email when create invite code
* Fixed Add the front end assets to the all_in_one_invite_codes_list_codes_by_user shortcode
* Created invite code from profile
* Added the localization files.
* Added victor as contributor of the plugin

= 1.0.4 – 29 Jan. 2020
* Fixed several smaller issues reported by users.
* Update to the latest Freemius SDK

= 1.0.3 beta – 08 Jul. 2019
* Set the invite code to active if created
* Fixed some js issues.
* Moved the js from the shortcode into the front js file
* Added a new admin option pages for the tree view and statistics
* Added new function to update the invite code after registration
* fixed an issue with the avatar in the user statistics
* Added the invite code as title
* Merged functions and clean up the code
* Fixed a issue with the invite code disable ajax

= 1.0.2 beta – 26 Jun. 2019
* Fixed a validation issue in the invite codes validation on the server site

= 1.0.1 beta – 24 Jun. 2019
* Added front js
* Fixed the invite code link in the email
* Fixed some issues in the shortcode to display user invite codes
* Changed the message text
* Added a new status "Active" to the invite code
* remove print_r outputs from the settings pag

= 1.0 beta 1 – 14 Jun. 2019
* First BETA version

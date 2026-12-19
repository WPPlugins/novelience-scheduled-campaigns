=== Novelience Scheduled Campaigns ===
Tags: campaign, popup, dialog, schedule, accessibility
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.9
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Publishes scheduled, accessible campaign dialogs written in the block editor, shown once per visit and never on checkout pages.

== Description ==

Novelience Scheduled Campaigns announces a sale, an event or an opening with a dialog that appears only during the period you choose. The campaign is written in the block editor like any page, so it can hold text, images, buttons and links.

Writes each campaign in the block editor, with revisions.

Shows a campaign only between its start and end dates, entered in the site timezone. The editor checks the period while it is typed; a refused period never erases the schedule already saved.

Lists every campaign with its period and status: scheduled, running and shown, running but hidden by a more recent campaign, ended, not published or inactive.

Lets editors preview a campaign on the site while signed in, even outside its period, without affecting visitors.

Uses the native HTML dialog element, labelled by the campaign title, with a close button that stays visible and a visible keyboard focus.

Includes a responsive style scoped to the dialog; themes can refine it.

Opens a campaign once per browser session, so visitors are not interrupted on every page.

Never shows campaigns to signed-in users, in the administration, or on WooCommerce cart, checkout and account pages.

Loads its script only on pages that display a campaign, without inline JavaScript.

Ships in English with French, German, Spanish and Italian translations; the German, Spanish and Italian translations have not been reviewed by a native speaker.

When several campaigns overlap, the most recently published one is shown. The plugin needs no external service or account.

= Advanced edition =

Campaign Overlay Manager, the advanced edition published by Novelience, adds audience contexts, so that each campaign targets the visits it is meant for, multi-domain targeting with Domain Context Router (one campaign per entry domain), and developer filters and actions for selection, eligibility, content, dialog attributes, frequency and observability.

Switching: Campaign Overlay Manager keeps its own campaigns, so recreate there the campaigns you want to keep; nothing is copied automatically. Both plugins can stay active meanwhile.

Compare the editions: the [Campaign Overlay Manager page](https://novelience.com/en/produits/campagnes-planifiees/#features) details the WordPress edition that this plugin compares with; its [plans](https://novelience.com/en/produits/campagnes-planifiees/#offres) are listed on the same page.

Developed and maintained by Novelience.

== Installation ==

1. Install and activate Novelience Scheduled Campaigns.
2. Open Campaigns > Add campaign.
3. Write the campaign, set its start and end in the Schedule box, then publish it.
4. Check it with Preview on the site, in the Schedule box or under the campaign title in the Campaigns list: campaigns are not shown to signed-in users, so the site itself does not show it to you. A private browser window shows exactly what visitors get.

== Frequently Asked Questions ==

= Why don't I see my campaign? =

Campaigns are hidden from signed-in users and appear once per browser session. Use Preview on the site: it shows the campaign to you only, even outside its period. To see what visitors get, open the site in a new private window during the campaign period. The Campaigns screen shows whether a campaign is scheduled, running and shown, hidden by a more recent overlapping campaign, or ended.

= What can a campaign contain? =

Text, images, buttons and links. For safety the dialog content goes through the WordPress post content filter: form fields and embedded frames such as videos are removed, so link to a page that holds them instead.

= Does it require WooCommerce? =

No. When WooCommerce is active, its cart, checkout and account pages never show a campaign.

= Can I hide campaigns on other pages? =

Yes. Return true from the `novelience_scheduled_campaigns_request_excluded` filter for the requests that must not show a campaign.

= Can I use it with Campaign Overlay Manager? =

Yes. Each plugin keeps its own campaigns. On a page where Campaign Overlay Manager shows a campaign, Novelience Scheduled Campaigns stays silent, so a visitor never sees two dialogs.

= What happens when I delete the plugin? =

Deleting the plugin from the Plugins screen removes its campaigns. Deactivating it keeps them and stops their display.

== Changelog ==

= 1.2.9 =
Tested with WordPress 7.2. No change to the plugin code, campaigns, schedules, display rules or settings.

= 1.2.8 =
The Who sees it help of the Schedule box reads as short lines without list markers, and the running statuses of the Campaigns list are marked by a coloured edge instead of a round dot. The close bar of the dialog no longer covers the top of the campaign title. The readme lists are written as short paragraphs. No change to campaigns, schedules, display rules or settings.

= 1.2.7 =

Preview on the site: editors open any campaign on the home page while signed in, even outside its period, without counting the browser session. Visitors are not affected.

The Campaigns list shows each campaign's status, including a running campaign hidden by a more recent one, and a Preview action; an empty list explains the three steps to a first campaign.

The Schedule box names the site timezone, explains who sees a campaign and checks the period while it is typed: in the block editor, saving waits until the end is after the start. A refused period no longer erases the schedule already saved.

Campaign wording in the administration, Campaigns and Add campaign links on the Plugins screen, a Help tab to check a campaign; with Campaign Overlay Manager active, the menu reads Scheduled campaigns.

Campaigns, schedules, session frequency and exclusions are unchanged; an in-place update keeps every campaign.

= 1.2.6 =

Uninstalling removes campaigns in every status, trashed campaigns and drafts created by Add New included (get_posts() with the any status skipped them), with their metadata and revisions. Campaigns of Campaign Overlay Manager are never touched. Updating does not remove anything.

= 1.2.5 =

Documentation: the changelog now describes the first entry as the initial standalone free edition prepared for the WordPress.org directory. No change to the code, data or settings.

= 1.2.4 =

Added German (de_DE), Spanish (es_ES) and Italian (it_IT) translations of every message of the plugin, next to the existing French one.

A WordPress.org language pack keeps priority for its own locale only; the bundled catalogs still serve the other locales on WordPress 6.3 to 6.7.

The Advanced edition section explains how to switch and links to the comparison and the plans of the advanced edition on novelience.com; the same link is added to the plugin row on the Plugins screen. No data is sent and nothing is installed.

= 1.2.3 =

Aligned with the Campaign Overlay Manager 1.2.3 engine. Campaigns, schedules and display are unchanged, and an in-place update from 1.2.2 keeps every campaign.

= 1.2.2 =

Initial standalone free edition, prepared for the WordPress.org directory, built from the Campaign Overlay Manager 1.2.2 engine: block editor campaigns, scheduling, accessible responsive dialog, session frequency, transactional exclusions and French translation.

== Upgrade Notice ==

= 1.2.9 =
Compatibility with WordPress 7.2 confirmed. Every campaign and schedule is kept.

= 1.2.8 =
Presentation fixes only: schedule help, list statuses and the close bar of the dialog. Every campaign and schedule is kept.

= 1.2.7 =
Adds a preview for editors and clearer campaign screens. Every campaign and schedule is kept.

= 1.2.5 =
Documentation update only. No change to the plugin data or settings.

= 1.2.4 =
Adds German, Spanish and Italian translations. No change to the plugin data or settings.

= 1.2.3 =
Version aligned with Campaign Overlay Manager 1.2.3; every campaign and schedule is kept.

= 1.2.2 =
Initial standalone free edition.

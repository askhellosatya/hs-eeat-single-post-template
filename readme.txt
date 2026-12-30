=== HS EEAT Single Post Template – Author Box, TOC & FAQ Schema ===
Contributors: hellosatya
Tags: author box, table of contents, faq schema, single post template, eeat
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.4.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

A clean single post template that builds reader trust: author box with credentials, sticky table of contents, FAQ, sources and E-E-A-T schema.

== Description ==

**HS EEAT Single Post Template** gives every blog post a clear layout that shows who wrote it, why that person knows the topic, when it was last updated and where the facts come from. It adds matching structured data, so search engines can read the same details.

You fill in a few plain fields. The plugin does the layout and the schema. There are no shortcodes and no page builder to learn.

= Why E-E-A-T? =

E-E-A-T stands for Experience, Expertise, Authoritativeness and Trust. Google's guidelines for its search quality raters use it to describe content people can rely on. Readers look for the same things: a real author, clear dates, honest disclosures and sources.

= What your posts get =

* **Header:** category, title, a short summary, author, job title, dates and reading time. A reviewer and a link to your editorial policy show beside them when you add them.
* **Author box:** bio, credentials, areas of expertise and social icons.
* **Table of contents:** built from your headings. It stays in view, highlights the section being read and shows a progress bar.
* **Disclosure box:** for sponsorships, affiliate links or free products, per post or for the whole site. You can add points that explain what it means for readers.
* **FAQ:** questions that open when clicked, added in the details box under the editor.
* **Sources:** a list of links to the research you used.
* **Share buttons:** plain links for X, LinkedIn, Facebook, WhatsApp, email and copy link.
* **Related posts:** from the same category, in the sidebar or full width below the author box.

On phones the layout becomes one column, and the table of contents folds into an "On this page" menu.

= FAQ pattern for posts and pages =

Open the block inserter, go to **Patterns → HS EEAT** and add **FAQ with schema**. It uses the core Accordion block, or Details blocks before WordPress 6.9. You write each question once and the plugin reads the FAQ schema from the blocks.

= Schema =

The plugin adds JSON-LD for BlogPosting, Person (the author and the reviewer), the publisher and FAQPage. If Yoast SEO, Rank Math, All in One SEO, SEOPress or The SEO Framework is active, it leaves the article schema to that plugin.

= Works with your theme =

* **Block themes** get a "Single post with E-E-A-T" template you can edit in the Site Editor (WordPress 6.7 or later).
* **Classic themes** get the same layout between the theme's header and footer.
* **Your theme's own layout:** choose "Inside the post content" and the parts are added before and after the text.
* **Your own placement:** put the **E-E-A-T section** block in a post or a template.

The layout can follow your theme's accent colour. Any post can go back to the theme's normal layout with one tick.

== Installation ==

1. Go to **Plugins → Add New Plugin**, search for "HS EEAT Single Post Template", then install and activate it.
2. Go to **Users → Profile** and fill in "Author expertise (E-E-A-T)": job title, credentials, expertise and profile links.
3. Edit a post and fill in the **E-E-A-T details** box under the editor. Leave a field empty to hide that part.

To choose what shows, go to **Settings → HS EEAT Single Post Template**.

== Frequently Asked Questions ==

= Will this improve my rankings? =

No plugin can promise that. This one makes your author, dates, sources and disclosures visible, and describes them in schema. That helps readers judge your content and helps search engines understand it.

= Will my FAQ show as a dropdown in Google? =

No. Google stopped showing FAQ rich results in May 2026. The FAQ is there for your readers, and the schema stays valid for any service that reads it.

= Will I get duplicate schema with my SEO plugin? =

With the "Automatic" setting, the plugin adds no article schema when a known SEO plugin is active. It still adds FAQ schema for its own FAQ pattern, unless the post has that SEO plugin's FAQ block. You can also choose "Always" or "Never".

= Does it replace my theme's single post template? =

Yes, by default. Choose "Inside the post content" in the settings to keep your theme's layout, or tick "Use the theme's normal layout for this post" on a single post.

= Why does a post have no table of contents? =

Posts with fewer than two headings get none. You can change that number in the settings.

= Where do the author's photo and bio come from? =

The photo is the WordPress profile picture. The bio is the Biographical Info field in the user profile.

= Can I change how it looks? =

Use your theme's accent colour or pick your own in the settings. For bigger changes, copy a file from the plugin's `templates/` folder to `wp-content/themes/your-theme/hs-eeat-single-post-template/` and edit the copy.

= Can I use the layout on pages or custom post types? =

Yes, with the `eeat_pt_post_types` filter: `add_filter( 'eeat_pt_post_types', fn( $types ) => array( 'post', 'guide' ) );`. The FAQ pattern works in any post or page without it.

= I used "EEAT Post Template" before. What changes? =

Only the name and folder. Activate this version, then delete the old one. Your settings, post details and author fields carry over.

= Is my data deleted with the plugin? =

Only if you tick "Delete data on uninstall" in the settings.

= Where is the source code? =

On [GitHub](https://github.com/askhellosatya/hs-eeat-single-post-template). The JavaScript in `build/` is compiled from the `blocks/` folder there with `npm install && npm run build`. Third-party code is listed in `THIRD-PARTY-NOTICES.txt`.

== External services ==

The plugin has no tracking and sends no data to its author. It can involve these services:

* **Gravatar** shows author photos through WordPress's own avatar function, unless your site uses another source. The visitor's browser loads the image from Gravatar, which receives a hash of the author's email address and the visitor's IP address. [Terms](https://wordpress.com/tos/), [privacy](https://automattic.com/privacy/).
* **Share buttons** are plain links. Nothing loads from these services until a visitor clicks one, which opens that service with the post's title and link.
 * X: [terms](https://x.com/en/tos), [privacy](https://x.com/en/privacy)
 * LinkedIn: [terms](https://www.linkedin.com/legal/user-agreement), [privacy](https://www.linkedin.com/legal/privacy-policy)
 * Facebook: [terms](https://www.facebook.com/terms/), [privacy](https://www.facebook.com/privacy/policy/)
 * WhatsApp: [terms](https://www.whatsapp.com/legal/terms-of-service), [privacy](https://www.whatsapp.com/legal/privacy-policy)

== Screenshots ==

1. The single post template: title, summary, author, reviewer and featured image, beside the table of contents, share buttons and related posts.
2. The FAQ, sources and author box. The table of contents highlights the current section and shows reading progress.
3. On phones: one column, with the table of contents in an "On this page" menu.
4. The E-E-A-T details box under the post editor: summary, disclosure and FAQ.
5. Author expertise fields in the user profile.
6. The settings page.

== Changelog ==

= 1.4.0 =

* Show a reading progress bar and highlight the current section in the table of contents (#27)
* Add an FAQ pattern built with Accordion blocks, with FAQ schema read from the questions (#28)
* Match the layout to the theme's colours, add a full-width option for related posts and details to the disclosure box (#29)

= 1.3.7 =

* Maintenance release.

= 1.3.5 =

* Update tested version to 7.2 in readme.txt

= 1.3.4 =

* Fix a crash when the E-E-A-T section block showing the table of contents is placed inside a post

= 1.3.3 =

* Maintenance release.

= 1.3.2 =

* Maintenance release.

= 1.3.1 =

* Fix the sidebar's table of contents covering the related posts while scrolling

= 1.3.0 =

* Rename the plugin to HS EEAT Single Post Template and rewrite the readme

= 1.2.0 =

* Redesign the single post template: summary and author details under the title, featured image above or below, sticky table of contents, share buttons and related posts (#7)
* Show social icons for the author's profile links in the author box

= 1.1.0 =

* Add an E-E-A-T single post layout: author byline, quick answer, disclosure, FAQ, sources and author box
* Add Article, Person and FAQPage schema to posts

= 1.0.0 =

* Initial release.


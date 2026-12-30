<p align="center"><img src=".wordpress-org/banner-1544x500.png" alt="HS EEAT Single Post Template: posts readers trust. Author box, table of contents, FAQ schema." width="100%"></p>

# <img src=".wordpress-org/icon-128x128.png" alt="" width="40" height="40" align="top"> HS EEAT Single Post Template

**A clean single post template for WordPress that builds reader trust: author box with credentials, sticky table of contents, FAQ, sources and E-E-A-T schema.**

Every post shows who wrote it, why they know the topic, when it was updated and where the facts come from. Matching structured data tells search engines the same. Writers fill in a few plain fields; the plugin does the layout and the schema.

[![CI](https://github.com/askhellosatya/hs-eeat-single-post-template/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/askhellosatya/hs-eeat-single-post-template/actions/workflows/ci.yml)

[Plugin page on WordPress.org](https://wordpress.org/plugins/hs-eeat-single-post-template/) · [Support](https://wordpress.org/support/plugin/hs-eeat-single-post-template/) · By [Satyam Vishwakarma](https://hellosatya.com)

[**Try it in your browser →**](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/askhellosatya/hs-eeat-single-post-template/main/.wordpress-org/blueprints/blueprint.json)
A temporary WordPress site with the latest release and a sample post. Nothing is saved.

## What you get

![The single post template: title, summary, author, reviewer and featured image, beside the table of contents, share buttons and related posts.](.wordpress-org/screenshot-1.png)

- **Byline and author box:** photo, job title, credentials, expertise and social icons, with "Reviewed by" and an editorial policy link.
- **Table of contents:** built from the post's headings. It stays in view, highlights the current section and shows a progress bar.
- **Summary, disclosure, FAQ and sources** from one "E-E-A-T details" box under the editor.
- **FAQ pattern** for any post or page, made of core Accordion blocks (Details blocks before WordPress 6.9). The FAQ schema is read from the blocks.
- **Share buttons** that are plain links with no trackers, and **related posts** in the sidebar or full width below the author box.
- **Schema:** BlogPosting, Person, publisher, reviewer and FAQPage as JSON-LD. The article schema is left to your SEO plugin when one is active.
- **Any theme:** a block template for block themes, a PHP template for classic themes, or the parts inside your theme's own layout. The accent colour can follow the theme.

<table>
<tr>
<td width="50%"><img src=".wordpress-org/screenshot-2.png" alt="The FAQ, sources and author box beside the table of contents with its progress bar."><br><sub>FAQ, sources and author box, with reading progress</sub></td>
<td width="50%"><img src=".wordpress-org/screenshot-3.png" alt="Three phone screens: the post header, the On this page menu and the author box."><br><sub>One column on phones</sub></td>
</tr>
<tr>
<td><img src=".wordpress-org/screenshot-4.png" alt="The E-E-A-T details box under the post editor."><br><sub>The E-E-A-T details box in the editor</sub></td>
<td><img src=".wordpress-org/screenshot-5.png" alt="Author expertise fields in the user profile."><br><sub>Author expertise in the user profile</sub></td>
</tr>
</table>

## Quick start

1. In WordPress, go to **Plugins → Add New Plugin**, search for "HS EEAT Single Post Template", then install and activate it.
2. **Users → Profile:** add your job title, credentials, expertise and profile links.
3. **Edit a post:** fill in the E-E-A-T details box (summary, disclosure, FAQ, sources, reviewer).
4. Optional: add an FAQ to any post or page from the block inserter, under **Patterns → HS EEAT**.
5. Optional: **Settings → HS EEAT Single Post Template** for placement, featured image, sidebar parts, FAQ style, colours, editorial policy, disclosure and schema.

## Requirements

- WordPress 6.5 or later (6.7 or later for the block theme template)
- PHP 7.4 or later

## For developers

| Where | What |
|---|---|
| `templates/single-post.php` | Two-column template for classic themes |
| `src/Blocks/Blocks.php` | `single-eeat-post` block template for block themes, and the **E-E-A-T section** block |
| `src/Blocks/Patterns.php` | The FAQ pattern and the "FAQ panel" style for the Accordion block |
| `templates/parts/` | One template per part; override in `<theme>/hs-eeat-single-post-template/parts/` |
| `src/Frontend/Schema.php` | JSON-LD graph |

Filters: `eeat_pt_post_types`, `eeat_pt_post_data`, `eeat_pt_schema`, `eeat_pt_seo_plugin_active`,
`eeat_pt_block_template`, `eeat_pt_share_networks`, `eeat_pt_related_query`, `eeat_pt_template`,
`eeat_pt_allowed_html`, `eeat_pt_settings_fields`.
Settings and post data use the `eeat_pt_` prefix. Icons come from the core Social Icons block.

## Development

Built on [wordpress-plugin-boilerplate](https://github.com/wpgenius/wordpress-plugin-boilerplate).
The plugin runs straight from the checkout; Composer and npm are for development tools only.

**WordPress in Docker** (mounts this repo as the plugin):

```bash
cp .env.example .env
```

```bash
docker compose up -d
```

WordPress runs at http://localhost:8000 and phpMyAdmin at http://localhost:8080.
Change `WP_HTTP_PORT` / `PMA_HTTP_PORT` in `.env` if those ports are taken.

**Code checks:**

```bash
composer install
```

| Command | What it does |
|---|---|
| `composer lint` | PHP syntax check |
| `composer phpcs` / `composer phpcbf` | WordPress Coding Standards (check / auto-fix) |
| `composer phpstan` | Static analysis: wrong types, missing methods, unchecked `false`/`WP_Error` (level in `phpstan.neon.dist`) |
| `composer test` | Unit tests (PHPUnit + Brain Monkey, no WordPress needed) |
| `npm run env -- start` then `npm run test:integration` | Integration tests in a real WordPress (wp-env, needs Docker): activation, uninstall, REST, AJAX permissions. `npm run test:integration:multisite` runs them as a network. `npm run env -- stop` when done |
| `composer make-pot` | Regenerate `languages/*.pot` |
| `npm ci` | Install the JS tools |
| `npm run build` / `npm start` | Build the blocks into `build/` (once / watch) |
| `npm run lint` | JS and CSS lint |
| `bin/presubmit/run.sh` | Pre-submission checks in WordPress Playground (no Docker): Plugin Check with experimental checks, and a `WP_DEBUG` run on the lowest and newest PHP. |

Commit `build/` after changing a block; CI fails if it is out of date. `npm run build`
also adds the `ABSPATH` guard to the generated `build/*/*.asset.php` files
(`bin/asset-guard.js`).

**Claude Code skills.** [`.claude/skills/`](.claude/skills/) holds two skills from
[WordPress/agent-skills](https://github.com/WordPress/agent-skills), which Claude Code
loads in this repo: plugin development (hooks, lifecycle, Settings API, security) and
the WordPress.org directory guidelines (GPL, naming, Plugin Check). A monthly workflow
opens a pull request when they change upstream. They are not part of the plugin zip.

## Contributing

Bug reports and ideas are welcome: [open an issue](https://github.com/askhellosatya/hs-eeat-single-post-template/issues).
Every pull request starts from an issue; [CONTRIBUTING.md](CONTRIBUTING.md) explains the steps and the checks.
Report security problems privately, as described in [SECURITY.md](SECURITY.md).

## License

GPL-3.0-or-later. See [LICENSE](LICENSE).

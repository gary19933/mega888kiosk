# KioskSupply Malaysia

WordPress source and installation packages for [mega888kiosk.me](https://mega888kiosk.me/). The standalone edition includes a homepage, a platform directory and 15 guides, each with its own Featured Image.

## Standalone edition 3.0.0

For a new installation, download the [Hostinger package](outputs/KioskSupply-standalone/KioskSupply-Hostinger-Standalone.zip), extract it once and follow the [installation guide](wordpress/INSTALL-STANDALONE.md). The two inner ZIPs are also available separately.

| File | Upload in WordPress |
| --- | --- |
| [KioskSupply Site Kit plugin](outputs/KioskSupply-standalone/kiosksupply-site-kit.zip) | Plugins → Add New Plugin → Upload Plugin |
| [KioskSupply Guide theme](outputs/KioskSupply-standalone/kiosksupply-guide.zip) | Appearance → Themes → Add New Theme → Upload Theme |

On the published site, edit the existing pages under **Pages → All Pages** and change artwork through **Featured Image**. Keep the Site Kit active for redirects and fallback SEO metadata. Routine edits do not require another import.

The repository stores the original page content and artwork. Later edits in WordPress live in the hosted database and Media Library. Keep separate backups of those in Hostinger.

## Build the standalone package

Use a POSIX shell with Node.js, PHP, `zip` and `unzip` installed. Run the following from the repository root.

```sh
sh scripts/build-standalone.sh
```

The build generates the page data and catalogue, assembles the packages, checks PHP syntax and tests the ZIP files. Find the results in [outputs/KioskSupply-standalone](outputs/KioskSupply-standalone/). The plugin package includes shared page data and media added during the build.

| Directory | Contents |
| --- | --- |
| [wordpress/kiosksupply-guide](wordpress/kiosksupply-guide/) | Standalone theme, layouts, fonts and styles |
| [wordpress/kiosksupply-site-kit](wordpress/kiosksupply-site-kit/) | Setup, page migration, SEO metadata and redirects |
| [scripts](scripts/) | Page catalogue, original guide copy and build scripts |
| [wordpress/kiosksupply-import/media](wordpress/kiosksupply-import/media/) | 17 original WebP illustrations, documented in [ARTWORK.md](ARTWORK.md) |
| [preview](preview/) | Offline design preview. Open `index.html` after downloading the project. |
| [Site audit](outputs/KioskSupply-live-audit/) | Dated screenshots and an HTML report. Download the HTML file to view it in a browser. |

## Earlier versions

[WORDPRESS-PLAN.md](WORDPRESS-PLAN.md), [the pilot](outputs/KioskSupply-pilot/) and [the section package](outputs/KioskSupply-full/) document the earlier plan to host the pages under `/kiosksupply/`. The standalone site uses `/`, `/platform-information/` and short guide URLs such as `/mega888/`. The older section and importer directories supply shared build inputs. Leave those older plugins deactivated on the standalone site.

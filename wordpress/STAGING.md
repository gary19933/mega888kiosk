# KioskSupply Malaysia on Hostinger WordPress

This package covers the section home, directory and 15 guides. Each Page has editable WordPress blocks and its own WebP Featured Image. The existing theme stays active. The importer creates drafts only and leaves the site homepage, menus and permalink settings unchanged.

## Install or upgrade on staging

1. Back up the site. Sign in to a protected staging copy as an administrator who can install plugins, edit Pages and upload media. Check for WordPress 6.3 or later and PHP 7.4 or later.
2. Extract the outer ZIP. Under **Plugins → Add New Plugin → Upload Plugin**, install and activate **kiosksupply-section.zip** first, then **kiosksupply-import.zip**. For a pilot upgrade, replace the installed versions with the new ZIPs in that order. Keep both active during import.
3. Open **Tools → KioskSupply drafts**. Confirm that the parent ID matches the existing Page at `/kiosksupply/`. If it is missing, check which part of the site serves that address. Use the option to create a draft parent only on a clean staging installation. Review any occupied paths the importer will skip.
4. Select **Import missing drafts**. Keep the tab open until you see **No drafts left to import**. If there are no conflicts, a first import creates 17 drafts. An upgrade from the three-page pilot adds 14 and preserves the original edits, images and SEO fields.
5. **If interrupted**, reopen **Tools → KioskSupply drafts** and select **Import missing drafts** again. Each request handles one Page. The importer skips completed Pages and reuses uploaded artwork. With JavaScript disabled, click once per remaining draft. For a missing imported Page, check for a changed slug or an item in Trash.

## Review and edit

- Open **Preview** while signed in. Check each illustration on desktop and mobile, then test directory search, sorting, guide links and FAQs. Use the preview links to review unpublished Pages.
- **Keep `/kiosksupply-home-preview/` unpublished.** For an existing parent, this separate draft holds the proposed home design. After approval on staging, copy the reviewed blocks, title and SEO fields to the original parent. Select its Featured Image and the **KioskSupply section** template. Preserve the parent ID and slug. The directory and all guides are direct children of that Page.
- In **Pages → All Pages**, edit the Page title for the H1. Use List View for text, links, lists and FAQs. Keep Group classes and section anchors intact. Change the character in **Featured Image**. Confirm the SEO team can edit the intended Pages and metadata.
- Use one SEO plugin. The importer fills title and description fields for Yoast SEO or Rank Math when one is active. For other SEO plugins, check the fields manually. If available, **KioskSupply search preview** provides local fields.
- Deactivate **KioskSupply Draft Import** after review. Keep **KioskSupply Section** active for the shared layout. Recheck the previews after clearing the staging cache.

## Before publishing

The source left publisher and contact details blank. Add the verified legal name, registration number if applicable, address, business contact and corrections contact to the section home. Include a corrections contact in the directory.

The guides explain how to check claims. A listing or illustration establishes no affiliation, endorsement or licence. Verify sources and review dates before release. Publish only approved Pages. Check each public URL for one H1, title, description and canonical URL. Confirm that links and images use the production domain and drafts stay out of the sitemap.

## Intended URLs and character artwork

| Page | Public path | Character |
| --- | --- | --- |
| KioskSupply Malaysia | `/kiosksupply/` | Jade hornbill |
| Platform directory | `/kiosksupply/platform-information/` | Midnight owl |
| Mega888 | `/kiosksupply/mega888/` | Cloud dragon |
| Pussy888 | `/kiosksupply/pussy888/` | Moonlit panther |
| 918Kiss | `/kiosksupply/918kiss/` | Coral siren |
| Joker Gaming | `/kiosksupply/joker-gaming/` | Clockwork jester |
| Live22 | `/kiosksupply/live22/` | Storm falcon |
| Newtown | `/kiosksupply/newtown/` | Skyline architect |
| King855 | `/kiosksupply/king855/` | Crown lion |
| Xe88 | `/kiosksupply/xe88/` | Prism fox |
| SCR888 | `/kiosksupply/scr888/` | Scarab keeper |
| Evo888 | `/kiosksupply/evo888/` | Ember phoenix |
| Ace333 | `/kiosksupply/ace333/` | Desert cartographer |
| Lucky Palace | `/kiosksupply/lucky-palace/` | Palace peacock |
| PlayBoy Casino | `/kiosksupply/playboy/` | Velvet illusionist |
| Roller Casino | `/kiosksupply/roller-casino/` | Comet rider |
| SunCity | `/kiosksupply/suncity/` | Solar tiger |

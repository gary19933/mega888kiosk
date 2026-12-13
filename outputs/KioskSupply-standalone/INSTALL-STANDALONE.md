# KioskSupply on a dedicated Hostinger WordPress site

Version 3.0.0 includes the KioskSupply Guide theme and the KioskSupply Site Kit plugin. Use this edition on a website dedicated to KioskSupply. It changes the active design for the entire site. The installer uses your existing WordPress administrator account and works on the domain where the plugin runs.

## If you already imported the 17 drafts

1. In Hostinger, take a backup of the database and files. Confirm that your WordPress address is correct. Work on a protected staging copy first if available. Keep the original 17 Pages and images. No export or re-import is needed.
2. Extract the outer ZIP on your computer. Leave both inner ZIPs compressed.
3. In **Plugins → Installed Plugins**, deactivate **KioskSupply Draft Import** and **KioskSupply Section**. Keep them installed for rollback. Leave any current SEO plugin active.
4. In **Plugins → Add New Plugin → Upload Plugin**, choose **kiosksupply-site-kit.zip**, select **Install Now**, then **Activate Plugin**.
5. In **Appearance → Themes → Add New Theme → Upload Theme**, choose **kiosksupply-guide.zip**, install it and select **Activate**. The default blog view may show until you finish setup.
6. In **Tools → KioskSupply Setup**, verify the domain, **17 existing Pages found** and the list of original Page IDs. You should see 17 drafts if you have not published any yet. If you see **Import drafts**, stop. Check you are using the WordPress installation containing your drafts.
7. Tick the backup confirmation and select **Prepare short URLs**. This keeps existing publication status and moves the 16 directory and guide Pages to the top level. It updates links to the old paths inside the imported Pages. Permalinks change to Post name. If any of the 17 Pages are already published, their addresses can change immediately.
8. Select **Preview** beside KioskSupply Malaysia, the directory and a guide. Check the images, search and internal links. Verify your copy and SEO fields. Add verified publisher and corrections information to the homepage and the directory. Those details were absent from the source. Keep each Page’s assigned slug and the section template. Avoid changing parents or copying the drafts into new Pages.
9. Return to **Tools → KioskSupply Setup**. When the content is approved, tick the publication confirmation and click **Publish site** once. The 17 imported Pages become public on the current domain. KioskSupply Malaysia becomes the static homepage. Other posts, navigation menus, site name, timezone and search indexing preference are left alone. Keep the new theme and Site Kit active.
10. Clear any Hostinger, LiteSpeed or CDN caches you use. Check the website in a private browser window. On a public launch, review **Settings → Reading → Search engine visibility** and your SEO plugin. Keep staging private. Do not overwrite production with an older staging database.

## Check the new addresses

| Page | Previous path | Public path |
| --- | --- | --- |
| KioskSupply Malaysia | `/kiosksupply/` | `/` |
| Platform directory | `/kiosksupply/platform-information/` | `/platform-information/` |
| Mega888 | `/kiosksupply/mega888/` | `/mega888/` |
| 918Kiss | `/kiosksupply/918kiss/` | `/918kiss/` |
| All remaining guides | `/kiosksupply/<slug>/` | `/<slug>/` |

The homepage retains its WordPress slug internally. The public URL is the site root. Site Kit redirects the known old paths to their published destinations after launch. If pages show a 404, check **Settings → Permalinks → Post name → Save Changes** and clear caches. Confirm any hand-written links outside these Pages and any manually entered canonical URLs use the new addresses.

## Editing and recovery

Use **Pages → All Pages** to edit the title, paragraphs, lists and FAQs. The Featured Image controls the character. The default navigation links to the homepage, directory and current guide. An optional custom menu can be assigned to Primary under Appearance → Menus. A single active SEO plugin can supply titles and descriptions. When supported SEO plugins are absent, use the KioskSupply search preview fields in the Page editor.

Setup stops for occupied short paths, mismatched import markers, a different assigned homepage or missing artwork. Review the named Page and back up any edits before resolving a conflict. Do not delete the 17 drafts to restart setup.

**Restore previous setup** in Tools reverses the managed parent, link, publication and reading/permalink changes. It keeps the Pages and media. It does not switch themes or plugins or undo edits in other tools. Review changes after setup can prevent a safe automatic restore. Keep the Hostinger backup for full recovery. To return to the old kit, restore the structure first, then deactivate Site Kit, reactivate the earlier theme and reactivate KioskSupply Section. Clear cached redirects.

## Only for a completely empty installation

When there are no imported Pages, the setup screen offers **Import drafts**. Use this only for a new copy of the site. Confirm and leave the window open while it creates all 17 drafts with Featured Images. Refresh to resume if interrupted. Then follow steps 7–10.

Requires WordPress 6.3+ and PHP 7.4+. Keep the Site Kit active for setup, redirects and fallback metadata. Use your hosting provider’s current supported PHP version and test on your own installation.

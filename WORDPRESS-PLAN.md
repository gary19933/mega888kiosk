# KioskSupply Malaysia WordPress plan

**Keep the existing site and its theme. Use WordPress Pages for the whole KioskSupply section.** The SEO team can change a guide, replace its artwork or add a new guide in the page editor. A designer can change the shared guide layout once for all 15 guides.

This plan covers both tabs of the supplied Google Sheet, including [17 page drafts](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A1:J18) and [nine keyword entries](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=118009881&range=A1:D10). The link leads to a spreadsheet. Neither tab links to final artwork. The illustrations below are concepts.

## Decisions for the existing site

- Keep `/kiosksupply/` as the section landing page. Retain its page ID, address and existing links. Leave the site homepage, navigation outside this section and global theme settings alone.
- Plan for **16 child Pages** under KioskSupply. One is the directory and 15 are platform guides. For Mega888, set the [parent](https://wordpress.org/documentation/article/page-post-settings-sidebar/) to KioskSupply and the slug to `mega888`. This produces `/kiosksupply/mega888/`. Making the directory its parent would add an extra URL segment.
- In the [planning workbook](outputs/01a27092-a3cb-7c02-bd62-89d37550fae8/KioskSupply-WordPress-plan.xlsx), use **Page map → Sheet URL** in column C. Ignore the alternative paths in column D for a standalone site. WordPress becomes the source of published content after import. The workbook tracks decisions and image assignments.
- Check the current theme, page builder, SEO plugin and existing paths on staging first. The live WordPress installation has not been inspected. Reuse any matching Pages after review and flag conflicts. Preserve existing indexed addresses where possible.

## How the methods compare

| Approach | When a writer updates Mega888 | When the design changes |
| --- | --- | --- |
| Build every layout independently in Pages | The writer can edit it directly. | The team may need to adjust 15 layouts individually. |
| Put the articles and image paths in theme files | Routine changes require access to code and a deployment. | A designer can change the layout centrally, but the copy depends on that theme. |
| **Pages with shared templates** | **Edit one Page and its Featured Image.** | **Adjust the shared guide template once. The other parts of the site keep their current design.** |

Use the active theme’s existing template tools where compatible. With a block theme, create section-specific [templates](https://wordpress.org/documentation/article/template-editor/) that display the Page title, Featured Image and content. With a classic theme or builder, test the existing page template and apply styles only inside the KioskSupply section. Avoid editing the parent theme’s files. If the current layout already outputs a title or featured image, keep one instance of each.

## Editing responsibilities

| Task | Where to work | Scope |
| --- | --- | --- |
| Edit the visible heading, paragraphs, FAQs, sources or internal links | Pages → All Pages → Edit | One Page. Keep the URL intact when changing the title. |
| Replace a character | Page settings → Featured Image → Media Library | One illustration and its directory thumbnail. Upload a new file when replacing a shared asset. |
| Edit a search title or meta description | The existing SEO plugin on that Page | One search result preview. Use one SEO plugin for metadata, canonicals and the sitemap. |
| Change the image position, typography or mobile layout | Designer or administrator in the section template | Every Page assigned to that template. |
| Add a guide | Pages → Add New Page | Choose KioskSupply as parent, assign the guide layout and start with the guide pattern. |

Use an [unsynced block pattern](https://wordpress.org/documentation/article/block-pattern/) for the starting article sections so each writer gets an independent copy. Reserve synced content for wording that must change everywhere. If editors should manage only this section, arrange section-specific permissions. The standard [Editor role](https://wordpress.org/documentation/article/roles-and-capabilities/) can edit Pages across the site.

## Three layouts

1. **Section home** introduces KioskSupply Malaysia, names the publisher, shows a corrections contact and directs readers to the platform directory. Review proposed edits on staging without replacing the live parent during import.
2. **Platform directory** explains the difference between an operator, supplier and intermediary. Add the verification checklist. Use a [Query Loop](https://wordpress.org/documentation/article/query-loop-block/) for published guide cards with linked titles and Featured Images. Filter by the KioskSupply parent, exclude the directory itself and verify that no unrelated child appears. Allow for all 15 results or add pagination. If other child pages exist, restrict the list to approved guides. Leave unpublished names unlinked.
3. **Platform guide** pairs its title with a single original illustration. Follow with a short answer, specific evidence, source and review date, relevant safety notes, optional FAQs and a link back to the directory. The 918Kiss draft uses an information status section without FAQs.

## Page and illustration map

Each page name links to its source row. The headings are editorial proposals. Use them only once the article covers that question.

| Page | Planned URL | Original character | Proposed H1 |
| --- | --- | --- | --- |
| [KioskSupply home](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A2:J2) | `/kiosksupply/` | Jade hornbill | KioskSupply Malaysia and its platform directory |
| [Platform directory](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A18:J18) | `/kiosksupply/platform-information/` | Midnight owl | How to check the names in the platform directory |
| [Mega888](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A3:J3) | `/kiosksupply/mega888/` | Cloud dragon | How to check a Mega888 operator claim |
| [Pussy888](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A4:J4) | `/kiosksupply/pussy888/` | Moonlit panther | How to recognise a copied Pussy888 listing |
| [918Kiss](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A5:J5) | `/kiosksupply/918kiss/` | Coral siren | Who is responsible for a 918Kiss account? |
| [Joker Gaming](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A6:J6) | `/kiosksupply/joker-gaming/` | Clockwork jester | Who supplies Joker Gaming software and who runs the service? |
| [Live22](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A7:J7) | `/kiosksupply/live22/` | Storm falcon | How to check a Live22 support message |
| [Newtown](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A8:J8) | `/kiosksupply/newtown/` | Skyline architect | Which Newtown does the directory refer to? |
| [King855](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A9:J9) | `/kiosksupply/king855/` | Crown lion | How to check what a King855 licence claim covers |
| [Xe88](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A10:J10) | `/kiosksupply/xe88/` | Prism fox | Which details identify a Xe88 website? |
| [SCR888](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A11:J11) | `/kiosksupply/scr888/` | Scarab keeper | How to assess an SCR888 licence certificate |
| [Evo888](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A12:J12) | `/kiosksupply/evo888/` | Ember phoenix | What distinguishes Evo888 from similar names? |
| [Ace333](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A13:J13) | `/kiosksupply/ace333/` | Desert cartographer | Who manages accounts under the Ace333 name? |
| [Lucky Palace (LP)](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A14:J14) | `/kiosksupply/lucky-palace/` | Palace peacock | Does LP always mean Lucky Palace? |
| [PlayBoy / PlayBoy Casino](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A15:J15) | `/kiosksupply/playboy/` | Velvet illusionist | What does the PlayBoy Casino listing establish? |
| [Roller Casino](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A16:J16) | `/kiosksupply/roller-casino/` | Comet rider | Where does a Roller Casino authorisation apply? |
| [SunCity](https://docs.google.com/spreadsheets/d/1XLo97cADF35QUZZzPLkMsDsGjRj3oZ2YvajaxUwXgPc/edit#gid=546533095&range=A17:J17) | `/kiosksupply/suncity/` | Solar tiger | Which SunCity business is listed? |

### Artwork brief

Use one original static slot-style illustration per Page. Give the series consistent enamel and metal finishes, framing and lighting. Change the character, silhouette, prop and palette on every Page. Keep official logos and implied endorsements out of the illustrations.

Store responsive WebP files in the WordPress Media Library. Keep the face and key prop in the centre for mobile crops. Place the heading in live text next to the image. Use empty alt text for a purely decorative image and a short description for one that conveys information. Record each attachment ID in the workbook’s **Artwork** tab. Check the pictures side by side too, since different IDs can refer to identical artwork.

## Content and SEO before publication

- **Resolve six placeholders.** Five on the section home cover the legal entity, registration number where applicable, address, business contact and corrections contact. The directory needs a corrections contact too. Remove internal publishing notes from public copy.
- **Choose one visible heading.** All 17 body drafts in column J start with a Markdown heading. The 15 guides also have a proposed H1 in column I. Choose an approved title for the WordPress Page, let the template display it and omit the leading heading from the imported body. Convert the remaining sections into editable heading, paragraph and list blocks.
- **Match the search result to the article.** The 15 supplied guide titles in column G emphasise credits or points. Their articles mainly cover platform identity, verification and safety. Review the title, H1 and description together against the finished article. The workbook’s **SEO copy** tab offers alternatives following [Google’s title guidance](https://developers.google.com/search/docs/appearance/title-link).
- **Group related searches.** Six of the nine source phrases concern Mega888. Use one guide for the related questions that the article can answer. The remaining three map to the section home, Pussy888 and Live22. Treat purchase queries as research about search intent. Keep the articles informational as specified in the source.
- **Give each guide an independent purpose.** Put repeated general advice in the directory. For example, a Joker Gaming guide could explain provider and operator roles, while Live22 could examine a claimed support message. Add dated sources before asserting identities, affiliations or licence status. Keep a guide in draft if it adds no specific evidence or answer beyond the directory. See [Google’s guidance on very similar pages](https://developers.google.com/search/docs/essentials/spam-policies#doorway-abuse).
- **Keep the illustrations static.** [Hostinger’s content policy](https://www.hostinger.com/support/which-types-of-content-and-websites-are-allowed-at-hostinger/) permits informational gambling articles and prohibits hosting playable gambling games.

## Hostinger import and acceptance test

1. **Inspect and back up.** On a protected staging copy, confirm that the existing path belongs to a WordPress Page. Record its ID, existing child URLs, current SEO metadata and layout. If another system handles the path, resolve that routing before importing.
2. **Pilot three layouts.** Preview the existing parent with proposed edits, the directory and Mega888. Check desktop and phone crops. Confirm a writer can update the guide and its SEO fields without administrative access.
3. **Supply a one-time [WordPress importer plugin ZIP](https://www.hostinger.com/tutorials/how-to-install-wordpress-plugins/).** Preview the changes before applying them. Reuse the parent ID. Import missing child Pages as drafts with native content blocks, assigned local images and approved SEO fields. Include the parent’s image in the Media Library for manual review. Skip and report existing or conflicting records, including repeat imports. Keep any permanent styles and templates independent of the importer.
4. **Prove that edits survive.** Edit the Mega888 copy and replace its image. Check that its directory thumbnail follows the change, other guides stay intact and the main homepage is unchanged. Rerun setup to test duplicate prevention. Disable the importer and confirm the layouts, content, metadata and images remain.
5. **Release only reviewed Pages.** Apply the reviewed changes to the existing parent separately. Check titles, links, mobile layout, images and one canonical URL per published Page. Keep drafts out of public menus and the sitemap. Move only the approved section changes to production so unrelated updates survive. Check the live sitemap and inspect representative URLs in Search Console.

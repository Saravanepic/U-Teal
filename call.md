# U-teal call · Mon 7 Dec 2026 · 11:00 CET (3:30 PM IST) · ~45 min

Run sheet for Saravan. **Only topic: build the Spanish header, footer and menus together with Nadja.** Everything else (links, green formatting, bullets, case studies) is listed at the end as "after the call". Do not start it on the call.

## Facts to have in your head

- Header and footer were missing site-wide. Causes (email already says so): Spanish was the **default language**, her **Spanish header/footer copies** were set to "Entire site", plus Elementor 4.4.2. Fixed: default = EN, ES copies trashed, Elementor rolled back to **4.4.1**.
- Right now **Spanish pages have no header and no footer** (EN = Header 192 / Footer 193, DE = Header 289 / Footer 291).
- **No Spanish menus exist yet.** Existing menus: Main menu (4), Hauptmenü DE (32), Footer services (5), Footer Angebote DE (33).
- Connect Polylang for Elementor **copies the English layout** into the new ES template when you click "+". Rules she must follow later: never change the default language, never click "+" without us.
- Spanish pages (slugs): `/es/` Home · `/es/internacionalizacion-universitaria/` · `/es/consultoria-estrategica/` · `/es/desarrollo-organizacional/` · `/es/liderazgo-y-coaching/` · `/es/mujeres-en-el-liderazgo-universitario/` · `/es/metodos/` · `/es/referencias/` · `/es/blog-2/` · `/es/sobre-mi/` · `/es/contacto/` · `/es/aviso-legal/`. **The Spanish privacy page (771) is still a draft** → publish it before linking to it.

## Before the call (15 min earlier)

- [ ] **UpdraftPlus → Backup now** (Database + Plugins + Themes). Last backup is from 27 Nov.
- [ ] Languages → default language star is on **EN**. Plugins: **Connect Polylang for Elementor = active**. Elementor + Pro = **4.4.1**.
- [ ] Templates → Theme Builder → **Header** and **Footer**: only EN and DE rows exist (no ES rows, no "ZZ test").
- [ ] Open in tabs: Appearance → Menus, Theme Builder → Header, Theme Builder → Footer, the live site in a private window.
- [ ] Ask Claude to run the live check (header/footer on `/`, `/de/`, `/es/`) so you start from a known state.
- [ ] Start screen share + recording (ask first).

## 0:00 – 0:05 · What happened (short, no blame)

- "Three things together: Spanish had become the main language, the Spanish header/footer copies were set to the whole site, and a new Elementor version. All fixed, none of your Spanish text was lost."
- Two rules: **don't change the default language** (Languages), **don't click "+" on header/footer/menus alone**. Anything else on the site is safe to edit.
- Say what we do today: Spanish menus → Spanish header → Spanish footer → test.

## 0:05 – 0:18 · Step 1: Spanish menus (Appearance → Menus)

Create the menus first, so the header and footer only need to be pointed at them.

1. **Menu 1: "Menú principal ES"**
   - Create menu → name it → **Create Menu**.
   - Add items from the **Pages** box (tick the Spanish pages, "Add to menu"). Using the page list avoids typos in the links:
     - Inicio (Home – ES) · **Servicios** (custom link `/es/#services`) with 5 sub-items: Internacionalización, Consultoría estratégica, Desarrollo organizacional, Liderazgo y coaching, Mujeres en el liderazgo universitario · Métodos · Referencias · Blog · Sobre mí.
     - Order, same as English: Home, Services, Methods, Case studies, Blog, About, then the switcher.
   - Drag the 5 service pages slightly to the right to make them sub-items of Servicios.
   - Add the **Language switcher** (left box "Language switcher" → tick **Displays as dropdown** → Add to menu), same as the English menu.
   - **Save Menu.**
2. **Menu 2: "Footer servicios ES"** with the 5 service pages only (flat list, no sub-items). Save.
3. Do **not** tick any "Display location" box. The header and footer pick their menu in the widget (next steps).

Tip to show her: menu item labels can be changed in the item (arrow) → "Navigation Label", the link stays.

## 0:18 – 0:30 · Step 2: Spanish header

1. Templates → Theme Builder → **Header**. In the row **"Header"** (English, flag EN) click the **pencil/"+" under the ES flag**.
2. Connect Polylang creates "Header – ES" as a copy of the English header. The editor may open; if it does not, edit "Header – ES".
3. In the editor change:
   - **Menu widget** (left panel → Menu) → choose **Menú principal ES**.
   - **Logo link** → `/es/`.
   - **Button** "Let's talk" → text **"Hablemos"** (Nadja's wording), link `/es/contacto/`.
4. Click the arrow next to Publish → **Display conditions**: it should say **Include → Entire site** (same as "Header – DE"). If empty, add it.
5. Check the Polylang box in the page settings says **Spanish**.
6. **Publish.**
7. **Ask Claude to check the live site.** Expected: `/es/` shows the new header; `/` and `/de/` unchanged. **If English or German lose their header, stop and tell Claude** (see "If something breaks").

## 0:30 – 0:42 · Step 3: Spanish footer

1. Theme Builder → **Footer** → row "Footer" → ES **"+"** → "Footer – ES" opens.
2. Edit the texts (Nadja has the Spanish wording; she types, you point):
   - About text, contact title, "Servicios" title, newsletter title + text + note.
   - **Services menu widget** → Menu → **Footer servicios ES**. *(This is how she changes the "Servicios" links.)*
   - **Bottom bar:** `© 2026 Nadja Gmelch · U-teal · Aviso legal · Política de privacidad` with links `/es/aviso-legal/` and `/es/politica-de-privacidad/` (see below).
   - **Language links** (bottom right): `EN | DE | ES` with links `/`, `/de/`, `/es/`.
3. **Privacy link (the one that "jumps back to English"):** type the address **by hand** with the leading slash (`/es/politica-de-privacidad/`). Do not pick it with the page search box, it may offer the English page. Same in the **newsletter note** under the button. The page does not exist publicly yet, so first publish the Spanish privacy page (draft 771, title "Política de privacidad") or leave the text without a link and tell her it comes later.
4. **Newsletter form (decision with her):** the form sends sign-ups to a Brevo list by language (EN, DE). There is **no Spanish list**. Options: (a) leave Spanish sign-ups in the English list for now, (b) hide the form on ES until a Spanish list exists. Do not leave it unnoticed. Note her choice below.
5. Display conditions / language as in the header (Entire site, language = Spanish). **Publish.**
6. **Ask Claude to check the live site** again: `/es/` header + footer, `/` and `/de/` unchanged.

## 0:42 – 0:45 · Check together

- Private window → `/es/`, `/es/metodos/`, `/es/contacto/`: header menu opens, all links go to Spanish pages, footer links, language switch.
- Phone width: burger menu opens, "Hablemos" button in the footer area.
- Click the three privacy/legal links.
- Remind: ES is not yet in the language switcher for visitors until the switcher shows it (Polylang hides empty languages). Ask her when Spanish should go public. Until then Google can find `/es/`, so don't leave it half-built for long.

## If something breaks during the call

1. Do **not** change anything else.
2. Theme Builder → trash the **ES** header or footer you just created ("Move to Trash", never "Delete permanently").
3. Purge LiteSpeed Cache → ask Claude to check the live site. EN and DE come back as before.
4. Never touch: Languages default, Connect Polylang, the EN/DE header and footer.

## After the call (your list, not for the call)

- [ ] Spanish pages: **fix links that start with `es/` without a slash** (Home: leadership, contact, methods, about, blog, services; About: contact) and the women link that points to English. Targets: `/es/...` slugs above.
- [ ] Restore the **green** on Spanish Methods numbers (01, 02, 03, 07, 08, 11, 12, 13) and the 6 About years (only 2 of 8 are green).
- [ ] Spanish **case-study template** (copy of "Case study – single – DE", conditions → Spanish case studies) and the case-study copies (Bifröst first). Decision still open: Polylang Pro (~99 EUR/yr) or we prepare 7 copies.
- [ ] Leadership page (English): delete the empty bullet **before** promising how: check on the page whether it is an "e-list" item (list panel) or a layer. The steps in the email (Structure → right-click → Delete) are **not verified**; check first and correct the email if needed.
- [ ] Internal link / ID instructions in the email (Advanced → ID): check in the V4 editor where the ID field is.
- [ ] Brevo: Spanish list + double-opt-in mail, if she wants it.
- [ ] **Still open from last week:** admin username + login URL change (she suggested Friday; not done, tell her the new day), Search Console TXT record at Porkbun + owner access, check Yoast IndexNow. Reminder: changing the admin user disconnects the MCP/app password → create a new application password right after.
- [ ] Decide when to update Elementor again (4.4.2 broke nothing proven; keep auto-updates for Elementor + Pro **off** in Hostinger until tested on a copy).
- [ ] Update memory.md and client-notes.html with this incident (cause + rules) and the billing notes: Spanish setup done on the call = included; extra case-study copies / Polylang Pro = to be quoted.
- [ ] Send her a short "what we did + next steps" email after the call.

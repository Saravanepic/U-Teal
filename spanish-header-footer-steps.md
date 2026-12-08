# Spanish menus, header and footer: detailed steps

For the call on 7 Dec 2026. Do the parts in this order: **A. Menus → B. Header → C. Footer → D. Check.**
Anything marked **(verify)** is from memory of the editor and has not been checked on this site. Look at the screen before you tell Nadja to click it.

## 0. Before you start

1. Backup: UpdraftPlus → Backup now (database, plugins, themes).
2. Settings → Languages → the default-language star must be on **English**. Do not touch it.
3. Plugins: Elementor and Elementor Pro are on **4.4.1**. Connect Polylang for Elementor is **active**.
4. Templates → Theme Builder → **Header** and **Footer** each show only an EN row and a DE row.
5. Open the live site in a private window in a second tab. You will reload it after every publish.

---

## A. Menus (Appearance → Menus)

Make the menus first. Then the header and footer only need to be pointed at them.

### A1. "Menú principal ES" (header menu)

1. Appearance → Menus → **Create a new menu**.
2. Menu name: `Menú principal ES`. Click **Create Menu**.
3. Leave every "Display location" checkbox **unticked**. The header widget picks the menu itself.
4. In the left box **Pages**, open the **View All** tab. Tick these Spanish pages, then click **Add to Menu**:
   - Inicio (the Spanish Home)
   - Métodos (`/es/metodos/`)
   - Referencias (`/es/referencias/`)
   - Blog (`/es/blog-2/`)
   - Sobre mí (`/es/sobre-mi/`)
5. Tick the five service pages the same way:
   - Internacionalización universitaria
   - Consultoría estratégica
   - Desarrollo organizacional
   - Liderazgo y coaching
   - Mujeres en el liderazgo universitario
6. Add the parent item **Servicios**:
   - Left box **Custom Links**.
   - URL: `/es/#services`.
   - Link text: `Servicios`.
   - Click **Add to Menu**.
7. Drag the items into this order (same as English):
   1. Inicio
   2. Servicios
      - the 5 service pages, each dragged slightly **to the right** so they become sub-items
   3. Métodos
   4. Referencias
   5. Blog
   6. Sobre mí
8. Add the language switcher:
   - Left box **Language switcher**.
   - Tick **Displays as dropdown**. Click **Add to Menu**.
   - Drag it to the **end** of the menu.
9. Rename a label if needed: click the arrow on the item and edit **Navigation Label**. The link does not change.
10. Click **Save Menu**.

### A2. "Footer servicios ES" (footer menu)

1. **Create a new menu** and name it `Footer servicios ES`. Leave the Display location boxes unticked.
2. Add the 5 service pages. Keep them in one flat list with no sub-items.
3. **Save Menu**.

Check: Appearance → Menus → the menu dropdown now lists both new menus next to Main menu, Hauptmenü DE, Footer services and Footer Angebote DE.

---

## B. Spanish header

1. Templates → **Theme Builder** → left list **Header**.
2. Find the English row **"Header – EN flag"**. Click its **"…"** menu and look for a Spanish / translate option **(verify: the Theme Builder screen shows no flag columns)**.
   - If there is none, use the classic list: `/wp-admin/edit.php?post_type=elementor_library&tabs_group=theme&elementor_library_type=header`. It has a language column, and the **"+" under the ES flag** on the English row creates the copy.
3. Connect Polylang creates **"Header – ES"** as a copy of the English header. If the editor does not open, click **Edit** on "Header – ES".
4. In the editor, check that the page language is **Spanish** (Polylang box in the page settings, **verify** where it is shown).
5. Change these elements:
   - **Menu widget**: click it → Content → **Menu** → choose `Menú principal ES`.
   - **Logo**: set the link to `/es/`. Type it by hand.
   - **Button** (English "Let's talk"):
     - text: `Hablemos` (confirm with Nadja)
     - link: `/es/contacto/` (type it by hand)
   - Mobile (burger) menu: the same widget serves desktop and mobile. Switch the editor to the mobile view and check it opens the Spanish menu.
6. **Display conditions**: click the arrow next to **Publish** → **Display Conditions**.
   - It should read **Include → Entire site**, the same as "Header – DE".
   - If it is empty, add that condition.
7. Click **Publish**.
8. Reload the live site in the private window and check three pages: `/es/` shows the Spanish header, `/` and `/de/` look as before.
9. **If English or German lose their header, stop.** Go to "If something breaks" below.

---

## C. Spanish footer

1. Theme Builder → tab **Footer** → English row "Footer" → "…" menu → Spanish / translate option. If there is none, use the classic list `/wp-admin/edit.php?post_type=elementor_library&tabs_group=theme&elementor_library_type=footer` and click the **"+" under the ES flag**.
2. "Footer – ES" opens as a copy of the English footer. Nadja types the Spanish text and you point at what to change:
   - About text under the logo
   - Contact title and contact details
   - The "Servicios" title
   - Newsletter: title, text and the note under the button
3. **Services menu widget**: click it → **Menu** → choose `Footer servicios ES`. This is where she changes the "Servicios" links later.
4. **Bottom bar**: `© 2026 Nadja Gmelch · U-teal · Aviso legal · Política de privacidad`
   - Aviso legal → `/es/aviso-legal/`
   - Política de privacidad → `/es/politica-de-privacidad/`
   - **Type each link by hand with the leading slash.** The page search box may offer the English page, and that is why a link "jumps back to English".
   - The Spanish privacy page (draft 771) is **not public yet**. Publish it first, or leave the text without a link for now and tell her it comes later.
5. **Language links** (bottom right): `EN | DE | ES` with the links `/`, `/de/` and `/es/`.
6. **Newsletter form**:
   - The form only has English and German Brevo lists.
   - Decide with her:
     - (a) Spanish sign-ups go to the English list for now, or
     - (b) hide the form on Spanish pages until a Spanish list exists.
   - Write the decision down.
7. **Display conditions**: **Include → Entire site**, as for the header. Check the language is Spanish.
8. Click **Publish**.
9. Reload the private window and check `/es/`, `/` and `/de/` again.

---

## D. Check together (about 3 min)

1. Private window → `/es/`, `/es/metodos/` and `/es/contacto/`:
   - the header menu opens and every item goes to a Spanish page
   - the language dropdown works
   - the button goes to `/es/contacto/`
2. Footer: service links, legal links and EN/DE/ES links.
3. Phone width: the burger menu opens and the footer stacks properly.
4. Click the legal and privacy links. If the privacy page is still a draft, expect a 404 and say so.
5. Clear the cache: LiteSpeed → Purge All. Then ask Claude to check `/`, `/de/` and `/es/` live.

---

## If something breaks

1. Do **not** change anything else.
2. Theme Builder → the **ES** header or footer you just made → **Move to Trash** (never "Delete permanently").
3. LiteSpeed → Purge All. Ask Claude to check the live site. EN and DE come back as before.
4. Never touch: the default language, Connect Polylang, or the EN and DE header and footer.

## Two rules for Nadja afterwards

- Never change the default language (Settings → Languages).
- Never click "+" on a header, footer or menu without us. It copies the English layout and can change what the whole site shows.

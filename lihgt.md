# Design System Specification: High-Energy Editorial Light Mode

## 1. Overview & Creative North Star: "The Luminescent Pulse"
The Creative North Star for this design system is **"The Luminescent Pulse."** This vision moves beyond the static nature of traditional light-mode interfaces by treating the screen as a high-end editorial spread. It is characterized by high-energy typography, intentional asymmetry, and a "light-first" approach where depth is defined by luminosity rather than lines.

To break the "template" look, we favor **Organic Brutalism**: using the raw power of `Space Grotesk` against a hyper-clean, expansive white canvas. We avoid the rigid grid in favor of "floating" modules, where large-scale headlines drive the layout, often overlapping containers or bleeding off the margins to create a sense of forward motion and professional urgency.

---

## 2. Colors: Tonal Depth & The Lime Accent
This system utilizes a sophisticated Material Design 3 palette, anchored by a high-visibility lime green.

### Palette Highlights
- **Primary (`#4e6300` / `#cafd00`):** Our signature lime. Use the `primary_container` (`#cafd00`) for high-impact backgrounds and `primary` (`#4e6300`) for high-contrast text on light surfaces.
- **Surface Hierarchy:** 
    - `surface_container_lowest` (`#ffffff`): The base for cards and elevated modules.
    - `surface` (`#f5f6f7`): The standard page background.
    - `surface_container_high` (`#e0e3e4`): Used for "nested" content areas to provide subtle recession.

### The "No-Line" Rule
**Explicit Instruction:** Do not use 1px solid borders to define sections. Boundaries must be established through background color shifts. For example, a card (`surface_container_lowest`) should sit on a section background (`surface_container_low`) to create a natural edge.

### The "Glass & Gradient" Rule
To add "soul" to the professional layout:
- **Glassmorphism:** For floating navigation or modals, use `surface_container_lowest` at 80% opacity with a `24px` backdrop-blur.
- **Signature Gradients:** Use a subtle linear gradient from `primary_fixed` to `primary_fixed_dim` on primary CTAs to avoid a "flat" plastic look.

---

## 3. Typography: The Editorial Voice
Typography is the structural backbone of this system. We pair the technical, geometric energy of `Space Grotesk` with the humanistic clarity of `Manrope`.

| Level | Token | Font Family | Size | Character |
| :--- | :--- | :--- | :--- | :--- |
| **Display** | `display-lg` | Space Grotesk | 3.5rem | High-impact, tight tracking, editorial hero. |
| **Headline** | `headline-md` | Space Grotesk | 1.75rem | Section headers with energetic presence. |
| **Title** | `title-lg` | Manrope | 1.375rem | Content grouping and sub-headers. |
| **Body** | `body-lg` | Manrope | 1rem | Primary reading text; high legibility. |
| **Label** | `label-md` | Space Grotesk | 0.75rem | All-caps, tracked out for metadata. |

---

## 4. Elevation & Depth: Tonal Layering
We reject traditional drop shadows in favor of **Tonal Layering** and **Ambient Light**.

- **The Layering Principle:** Depth is achieved by stacking. Place a `surface_container_lowest` card (Pure White) on a `surface` background (`#f5f6f7`). The contrast is enough to define the shape without a border.
- **Ambient Shadows:** If a shadow is required for a "floating" state (e.g., a triggered dropdown), use a shadow tinted with `on_surface` at 6% opacity, with a `32px` blur and `8px` offset.
- **The "Ghost Border" Fallback:** If a container must be defined on a white background, use `outline_variant` (`#abadae`) at **15% opacity**. Never use a 100% opaque border.

---

## 5. Components

### Buttons
- **Primary:** `primary_container` background with `on_primary_container` text. Large horizontal padding (2rem) and `sm` (0.125rem) roundedness for a sharp, modern look.
- **Secondary:** `surface_container_high` background. No border.

### Cards & Lists
- **Rule:** Forbid the use of divider lines.
- **Implementation:** Separate list items using `0.5rem` of vertical whitespace. For cards, use background color shifts (e.g., a `surface_container_lowest` card on a `surface` background).

### Input Fields
- **Styling:** Use `surface_container_low` for the input fill. 
- **Active State:** The bottom border should animate to a 2px `primary` lime bar. Avoid full-box outlines to maintain the editorial "openness."

### Chips
- **Action Chips:** Use `secondary_container` with `label-md` (Space Grotesk). These should feel like technical annotations on a blueprint.

---

## 6. Do’s and Don’ts

### Do
- **DO** use excessive white space. Let the `primary` lime green provide the energy, not cluttered elements.
- **DO** overlap elements. Allow a `display-lg` headline to partially hang over a `surface_container` card to create depth.
- **DO** use `Space Grotesk` for all numerical data; its tabular figures feel professional and high-tech.

### Don’t
- **DON’T** use black (#000000). Use `on_surface` (`#2c2f30`) for high-contrast text to keep the "Light Mode" feeling sophisticated and soft.
- **DON’T** use the `DEFAULT` roundedness for everything. Mix `none` (0px) for large hero sections with `sm` (0.125rem) for buttons to create a custom, "tailored" architectural feel.
- **DON’T** use 1px dividers. If you feel the need to separate content, increase the `gap` or change the background tone.
# Design System Specification: Kinetic Editorial

## 1. Overview & Creative North Star

The Creative North Star for this design system is **"The High-Performance Editorial."** 

We are moving away from the "SaaS-in-a-box" aesthetic. Instead of a rigid grid of outlines and borders, we embrace an atmospheric, dark-mode experience that feels as much like a premium fitness magazine as it does a high-tech management tool. The design utilizes deep charcoal canvases, vibrant lime kinetic accents, and sophisticated tonal layering to create a sense of focused energy.

This system breaks the template look by prioritizing **intentional asymmetry** and **tonal depth**. We use high-contrast typography scales—where massive headers meet tight, technical labels—to guide the eye through complex fitness data with the grace of an athlete.

---

## 2. Colors

The palette is designed for a "Lights-Out" environment, where information is revealed through light and luminescence rather than physical lines.

### Core Palette
- **Primary (Accent):** `#cdcd00` (The Kinetic Lime). Use this for high-impact actions and key brand moments.
- **Secondary:** `#5ce065`. Reserved for "Success" states and secondary energetic pulses.
- **Tertiary:** `#ffffff`. Used for high-readability text and clean, editorial highlights.
- **Background/Surface:** Base canvas starts at `#131313`.

### The "No-Line" Rule
**Strict Prohibition:** 1px solid borders for sectioning are forbidden. 
Boundaries must be defined solely through background color shifts. To separate a header from a body or a sidebar from a main view, use `surface-container-low` against the `surface` background. Let the color change do the work.

### Surface Hierarchy & Nesting
Treat the UI as a series of physical layers. Use the Material tiers to define "importance" through depth:
1.  **Canvas:** `surface` (#131313)
2.  **Sectioning:** `surface-container-low` (#1b1b1c)
3.  **Floating Elements:** `surface-container-highest` (#353535)

### The "Glass & Gradient" Rule
To elevate the tech-forward feel, use **Glassmorphism** for floating cards and navigation overlays. Use `surface-variant` at 60% opacity with a `20px` backdrop-blur. 
*Signature Polish:* Main CTAs should utilize a subtle linear gradient from `primary` (#ffffff) to `primary-container` (#eaea13) to give the lime accents a "glow" that feels three-dimensional.

---

## 3. Typography

The typography strategy pairs the technical precision of **Space Grotesk** with the humanistic clarity of **Inter** and **Plus Jakarta Sans**.

- **Display & Headlines (Space Grotesk):** These are your "Editorial" voices. They should be bold and unapologetically large. Use `display-lg` (3.5rem) for hero statements to create massive visual impact.
- **Titles & Body (Inter):** Inter provides a stable, "pro" foundation for data-heavy views. It balances the energy of the display faces.
- **Labels (Plus Jakarta Sans):** Used for micro-copy and status chips. The slightly wider aperture of Jakarta makes small text highly legible in dark mode.

---

## 4. Elevation & Depth

In "The High-Performance Editorial," we do not use "shadows" in the traditional sense; we use **Tonal Layering.**

### The Layering Principle
Depth is achieved by stacking. Place a `surface-container-lowest` card (#0e0e0e) onto a `surface-container-low` (#1b1b1c) background. This creates a "recessed" or "inset" feel that is sophisticated and easy on the eyes.

### Ambient Shadows
If an element must float (e.g., a modal or a floating action button), use **Ambient Shadows**:
- **Blur:** 40px - 60px.
- **Opacity:** 6% of the `on-surface` color.
- **Offset:** Vertical only (8px - 12px).

### The "Ghost Border" Fallback
If accessibility requires a container edge, use a **Ghost Border**:
- `outline-variant` (#484832) at **15% opacity**.
- It should be felt, not seen.

---

## 5. Components

### Buttons
- **Primary:** `primary-fixed` (#eaea13) background with `on-primary-fixed` (#1d1d00) text. Sharp `md` (0.75rem) corners. No border.
- **Secondary (Ghost):** No background. `outline-variant` Ghost Border. Text in `on-surface`.
- **Tertiary:** `surface-container-high` background. Low contrast for utility actions.

### Cards & Lists
- **Rule:** Absolute prohibition of divider lines.
- **Execution:** Use a `1.5rem` (xl) vertical gap between list items or a subtle background shift to `surface-container-lowest` on hover.
- **Radii:** Cards use `lg` (1rem) for a modern, approachable feel.

### Chips (Performance Indicators)
- Use `secondary-container` (#11a734) with `on-secondary-fixed` (#002204) text for "Active" or "In-Gym" statuses. Chips must be `full` (9999px) roundedness.

### Input Fields
- **Base:** `surface-container-highest` background.
- **Active State:** The bottom edge glows with a 2px `primary` (#ffffff) underline (our only "line" exception).
- **Error State:** `error` (#ffb4ab) text with a subtle `error_container` glow.

### Additional Component: The "Performance HUD"
For fitness tracking, use a **Glassmorphic Overlay** (backdrop-blur: 12px) that sits at the bottom of the screen. This allows the user to see their gym floor/schedule data "bleeding through" the interface, reinforcing the tech-forward, integrated experience.

---

## 6. Do's and Don'ts

### Do:
- **Do** use massive whitespace. Let the dark background breathe to create a premium, editorial feel.
- **Do** use the `primary` lime sparingly. It is a "laser pointer" for the user's attention.
- **Do** lean into asymmetry. Align a headline to the left and a CTA to the far right with significant negative space between them.

### Don't:
- **Don't** use pure black (#000000). It kills the depth and makes "Ghost Borders" impossible to see.
- **Don't** use standard "drop shadows" with high opacity. They look "dirty" on dark themes.
- **Don't** use 1px dividers. If you feel the need to separate two things, increase the margin or change the surface tone.
- **Don't** use "default" system fonts. Stick strictly to the Space Grotesk / Inter / Plus Jakarta stack to maintain the high-end brand identity.
---
name: Industrial Precision
colors:
  surface: '#f7f9fb'
  surface-dim: '#d8dadc'
  surface-bright: '#f7f9fb'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f2f4f6'
  surface-container: '#eceef0'
  surface-container-high: '#e6e8ea'
  surface-container-highest: '#e0e3e5'
  on-surface: '#191c1e'
  on-surface-variant: '#45464d'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f3'
  outline: '#76777d'
  outline-variant: '#c6c6cd'
  surface-tint: '#565e74'
  primary: '#000000'
  on-primary: '#ffffff'
  primary-container: '#131b2e'
  on-primary-container: '#7c839b'
  inverse-primary: '#bec6e0'
  secondary: '#006780'
  on-secondary: '#ffffff'
  secondary-container: '#76dcff'
  on-secondary-container: '#006077'
  tertiary: '#000000'
  on-tertiary: '#ffffff'
  tertiary-container: '#0d1c2e'
  on-tertiary-container: '#77859a'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dae2fd'
  primary-fixed-dim: '#bec6e0'
  on-primary-fixed: '#131b2e'
  on-primary-fixed-variant: '#3f465c'
  secondary-fixed: '#b7eaff'
  secondary-fixed-dim: '#6cd3f7'
  on-secondary-fixed: '#001f28'
  on-secondary-fixed-variant: '#004e61'
  tertiary-fixed: '#d5e3fc'
  tertiary-fixed-dim: '#b9c7df'
  on-tertiary-fixed: '#0d1c2e'
  on-tertiary-fixed-variant: '#3a485b'
  background: '#f7f9fb'
  on-background: '#191c1e'
  surface-variant: '#e0e3e5'
typography:
  headline-lg:
    fontFamily: Inter
    fontSize: 30px
    fontWeight: '700'
    lineHeight: 38px
    letterSpacing: -0.02em
  headline-md:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
    letterSpacing: -0.01em
  headline-sm:
    fontFamily: Inter
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  body-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '400'
    lineHeight: 18px
  label-md:
    fontFamily: JetBrains Mono
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
    letterSpacing: 0.05em
  label-sm:
    fontFamily: JetBrains Mono
    fontSize: 10px
    fontWeight: '500'
    lineHeight: 14px
  headline-lg-mobile:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '700'
    lineHeight: 32px
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  base: 4px
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 48px
  gutter: 16px
  margin: 24px
  max-width: 1440px
---

## Brand & Style

This design system is engineered for high-stakes industrial environments where precision, reliability, and data density are paramount. The brand personality is utilitarian and authoritative, designed to instill confidence in shop floor managers and administrative planners alike.

The aesthetic leans into **Modern Corporate Minimalism** with a touch of **Technical Brutalism**. It prioritizes clarity over decoration, using structured layouts and rigid alignment to mirror the organized nature of woodworking and stonemasonry workshops. The UI should feel like a high-end calibration tool: calibrated, responsive, and indestructible. 

The emotional response should be one of "controlled efficiency"—reducing the cognitive load of complex ERP workflows through obsessive attention to hierarchy and functional spacing.

## Colors

The palette is anchored by **Deep Slate (#0F172A)**, providing a heavy, stable foundation for navigation and primary actions. **Industrial Teal (#0891B2)** serves as the high-contrast accent color, used sparingly for primary call-to-actions, active states, and focus indicators to ensure they are unmistakable in a busy environment.

Backgrounds utilize **Slate-50 (#F8FAFC)** to minimize screen glare, while borders and dividers use subtle grays to define boundaries without adding visual noise. Status colors (Success, Error, Warning) are slightly desaturated to maintain the professional, industrial tone while remaining functionally distinct.

## Typography

The typography system utilizes **Inter** for all primary interfaces to maximize legibility in high-density data tables and complex forms. For technical values, SKU numbers, and machine parameters, **JetBrains Mono** is introduced to provide a distinct visual cue for "data" versus "instruction," ensuring that numbers are easily scannable and distinct.

Tight letter spacing is applied to headlines to maintain a compact, "engineered" look. Line heights are kept generous enough for readability but constrained enough to allow for maximum information density on a single screen.

## Layout & Spacing

This design system uses a **Fixed-Fluid Hybrid Grid**. For the desktop experience (where the majority of ERP work occurs), we utilize a 12-column grid with a maximum container width of 1440px. This prevents data rows from stretching excessively on ultra-wide monitors.

The spacing rhythm is based on a **4px baseline scale**. 
- **Desktop:** 24px side margins, 16px gutters.
- **Tablet:** 16px side margins, 12px gutters. Content reflows into 6 columns.
- **Mobile:** 12px side margins. Layout switches to a single-column stack.

Information density is categorized into "Standard" and "Compact." In "Compact" views (e.g., inventory lists), vertical padding is reduced by 50% to maximize row visibility.

## Elevation & Depth

To maintain the "flat and precise" industrial aesthetic, elevation is communicated through **Tonal Layering** and **Low-Contrast Outlines** rather than heavy shadows.

- **Level 0 (Background):** Slate-50.
- **Level 1 (Cards/Main Surfaces):** Pure White with a 1px border (#E2E8F0). No shadow.
- **Level 2 (Modals/Popovers):** Pure White with a 1px border and a tight, low-opacity shadow (0px 4px 6px rgba(15, 23, 42, 0.08)) to suggest a subtle lift.
- **Interactions:** Hover states on interactive rows or cards use a subtle background shift to Slate-100 rather than a shadow increase. 

Depth is primarily used to separate the "System Navigation" (Deep Slate) from the "Workspace" (White/Light Gray).

## Shapes

The shape language is strictly **"Soft-Geometric."** We use a consistent 4px (0.25rem) corner radius for most elements (buttons, inputs, cards) to provide a modern feel without losing the "hard" precision required of an industrial tool. 

Rounded corners are avoided for any element that needs to appear "tileable" or "stackable," such as data table cells or status bars. Large-scale containers like sidebars should remain sharp-edged to reinforce the structural grid of the application.

## Components

### Buttons
- **Primary:** Solid Industrial Teal, white text, 4px radius. 
- **Secondary:** Transparent with a Slate-200 border, Deep Slate text.
- **Tertiary:** Text-only with an underline visible only on hover.

### Input Fields
- Inputs must have clear, persistent labels using `label-md`. 
- Focused states use a 2px Industrial Teal border. 
- Error states use a 1px Red-800 border with a Red-50 background tint.

### Data Tables (Critical Component)
- Header rows use a Slate-100 background with `label-sm` (monospaced) text.
- Row borders are 1px, Slate-100.
- Alternating row zebra-striping is used for tables exceeding 10 rows.

### Status Chips
- Rectangular with a 2px radius. 
- Use a "Light Background, Dark Text" formula (e.g., a "Completed" chip has a light green background with dark green text) to ensure readability without being distracting.

### Cards
- White background, 1px Slate-200 border, no shadow. 
- Header areas within cards should be separated by a 1px horizontal divider.

### Work Order Timeline
- A specialized component showing the flow of wood/stone through machine stages. Use thick, solid lines and Industrial Teal dots to represent completed stages.
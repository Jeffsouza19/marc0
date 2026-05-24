# Technical Documentation: Phase 07 - UI Modernization (Glass Edition)

## Summary
This phase involves a comprehensive visual overhaul of the Marc0 ERP, transitioning from a Material Design-inspired interface to a "Glass Edition" aesthetic. It leverages advanced CSS features like `backdrop-filter`, animated SVG/CSS backgrounds, and Tailwind CSS v4's modern theme system.

## Introduction
The goal of this modernization is to provide a premium, industrial, and high-tech feel to the shop floor ERP. By using frosted glass effects and a dark-themed translucent layout, the application aims to reduce visual fatigue and highlight critical production data through high-contrast accents (Indigo, Cyan, Rose).

## Task Description
The overhaul is divided into four main tracks:
1.  **Visual Foundation**: Setting up the Tailwind v4 theme, fonts (Inter, JetBrains Mono), and the animated mesh background with floating blobs.
2.  **Layout Refactoring**: Updating the Sidebar, Header, and Main Container to use translucent backgrounds and modern iconography (Lucide).
3.  **Component Styling**: Standardizing KPI cards, tables, and modals with glass utilities and indigo focus states.
4.  **Interactive Polish**: Adding entrance animations (`fadeIn`, `scaleUp`) and bar-grow effects for data visualization.

## Usage Examples
### Glass Utility Classes
```html
<div class="glass p-6 rounded-2xl">
    <h3 class="text-white">Translucent Container</h3>
    <p class="text-slate-400">Content with backdrop blur.</p>
</div>

<button class="glass-interactive px-4 py-2 rounded-xl text-white">
    Hover Me
</button>
```

### Mesh Background
The background is automatically applied via the `app.blade.php` layout:
```html
<div class="mesh-bg">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
</div>
```

## References
- Design Source: `@docs/new_design/marc0-industrial/`
- Tailwind CSS v4 Theme System
- Lucide Icon Library

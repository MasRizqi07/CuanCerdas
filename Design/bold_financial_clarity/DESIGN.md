---
name: Bold Financial Clarity
colors:
  surface: '#fcf8ff'
  surface-dim: '#dbd8e4'
  surface-bright: '#fcf8ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f5f2fe'
  surface-container: '#efecf8'
  surface-container-high: '#e9e6f3'
  surface-container-highest: '#e4e1ed'
  on-surface: '#1b1b23'
  on-surface-variant: '#464554'
  inverse-surface: '#303038'
  inverse-on-surface: '#f2effb'
  outline: '#767586'
  outline-variant: '#c7c4d7'
  surface-tint: '#494bd6'
  primary: '#4648d4'
  on-primary: '#ffffff'
  primary-container: '#6063ee'
  on-primary-container: '#fffbff'
  inverse-primary: '#c0c1ff'
  secondary: '#006e2f'
  on-secondary: '#ffffff'
  secondary-container: '#6bff8f'
  on-secondary-container: '#007432'
  tertiary: '#b61722'
  on-tertiary: '#ffffff'
  tertiary-container: '#da3437'
  on-tertiary-container: '#fffbff'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#e1e0ff'
  primary-fixed-dim: '#c0c1ff'
  on-primary-fixed: '#07006c'
  on-primary-fixed-variant: '#2f2ebe'
  secondary-fixed: '#6bff8f'
  secondary-fixed-dim: '#4ae176'
  on-secondary-fixed: '#002109'
  on-secondary-fixed-variant: '#005321'
  tertiary-fixed: '#ffdad7'
  tertiary-fixed-dim: '#ffb3ad'
  on-tertiary-fixed: '#410004'
  on-tertiary-fixed-variant: '#930013'
  background: '#fcf8ff'
  on-background: '#1b1b23'
  surface-variant: '#e4e1ed'
  growth-positive: '#22c55e'
  risk-negative: '#ef4444'
  brand-indigo: '#6366f1'
  dark-bg-primary: '#0c1222'
  dark-surface-raised: '#151b2e'
typography:
  display-hero:
    fontFamily: Plus Jakarta Sans
    fontSize: 48px
    fontWeight: '800'
    lineHeight: '1.1'
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 32px
    fontWeight: '700'
    lineHeight: '1.2'
  headline-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 24px
    fontWeight: '700'
    lineHeight: '1.3'
  portfolio-stat:
    fontFamily: Inter
    fontSize: 30px
    fontWeight: '700'
    lineHeight: '1'
  body-main:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.6'
  body-secondary:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: '1.5'
  label-bold:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '600'
    lineHeight: '1'
    letterSpacing: 0.05em
  headline-lg-mobile:
    fontFamily: Plus Jakarta Sans
    fontSize: 28px
    fontWeight: '700'
    lineHeight: '1.2'
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 4px
  gutter-xs: 0.5rem
  gutter-md: 1.5rem
  container-max: 1280px
  readable-max: 42rem
---

## Brand & Style

The design system is engineered for **CuanCerdas**, a robo-advisor targeting Gen Z users who value authenticity, speed, and clarity. The brand personality is **Trustworthy yet Energetic**—moving away from the "stale bank" aesthetic toward a high-vibrancy, tech-forward financial partner.

The chosen style is **Modern Flat with Bold Color-Blocking**. This approach prioritizes information density and legibility (critical for financial data) while using aggressive, saturated accents to maintain a youthful edge. 

**Design Principles:**
- **Clarity over Decoration:** Avoid unnecessary gradients or shadows that obscure financial figures.
- **Immediate Feedback:** Use bold color shifts (Lime for growth, Red for risk) to communicate portfolio health instantly.
- **Accessible Sophistication:** High-contrast layouts that feel professional enough for money management but dynamic enough for a gamified learning experience.

## Colors

The palette is anchored by **Indigo** to establish institutional trust, contrasted with **Lime Green** and **Red** for semantic financial signaling. 

### Implementation Rules
- **Light Mode:** Uses a crisp `#FFFFFF` base with soft gray surfaces (`#F8FAFC`) to maintain a clean, airy feel.
- **Dark Mode:** Is a purposeful redesign, not a simple inversion. It utilizes a deep navy base (`#0C1222`) rather than pure black to reduce eye strain and maintain brand depth. 
- **Elevation in Dark Mode:** Visual hierarchy is achieved by lightening the surface color (`#151B2E`) for elements with higher elevation, rather than using heavy shadows.
- **Semantic Contrast:** In Dark Mode, the growth and risk colors are lightened (e.g., `#4ADE80`) to ensure WCAG AA compliance against dark backgrounds.

## Typography

This design system uses a strategic pairing of **Plus Jakarta Sans** for expressive headings and **Inter** for high-utility body text.

**Key Requirements:**
- **Tabular Numerics:** All financial figures, portfolio balances, and percentage returns MUST use `font-variant-numeric: tabular-nums`. This ensures that digits align vertically in tables and don't "jump" during reactive data updates.
- **Hierarchy:** Use large font sizes (`portfolio-stat`) for the primary portfolio balance to ensure it is the first thing a user sees upon login.
- **Readability:** Body text is capped at a maximum width (e.g., `65ch`) within education modules to prevent line-length fatigue.

## Layout & Spacing

The layout philosophy follows a **Flexible Grid** model with specific focus on mobile-first navigation.

### Structure
- **Desktop Dashboard:** Utilizes a fixed left-hand sidebar for primary navigation (Dashboard, Simulation, Education) with a fluid content area.
- **Mobile Dashboard:** Transitions to a persistent bottom navigation bar, mimicking high-frequency consumer apps like Duolingo or modern neobanks.
- **Spacing Rhythm:** Based on a 4px scale. Standard card padding is 24px (`p-6`), while tighter utility lists use 16px (`p-4`).
- **Breakpoints:** 
  - Mobile: < 640px (single column, full-width cards).
  - Tablet: 640px - 1024px (2-column grids for dashboard widgets).
  - Desktop: > 1024px (12-column grid, max-width content containers).

## Elevation & Depth

In alignment with the **Flat Design** direction, this design system minimizes the use of realistic shadows. 

**Elevation Levels:**
- **Level 0 (Base):** The primary background color.
- **Level 1 (Cards):** Uses a very subtle, diffused shadow in light mode (`rgba(15, 23, 42, 0.08)`) and a 1px border. In dark mode, elevation is indicated solely by a lighter surface color (`--color-surface-raised`) and a low-opacity border (`rgba(255, 255, 255, 0.1)`).
- **Interactive State:** Hovering over cards or buttons should not increase shadow depth but rather trigger a background color shift or a bold 2px border accent.
- **Glassmorphism:** Reserved exclusively for overlay elements like "Locked" educational modules or modal backdrops to maintain a sense of context without sacrificing legibility.

## Shapes

The shape language is **Rounded (0.5rem / 8px)**, striking a balance between the friendliness of a consumer app and the structure of a financial tool.

- **Primary Elements:** Cards, input fields, and buttons use a standard `rounded-lg` (8px).
- **Secondary Elements:** Small chips and tags use `rounded-full` (pill-shaped) to distinguish them from actionable buttons.
- **Visual Consistency:** All icons should follow a consistent stroke width (2px) and rounded corner treatment to match the UI components.

## Components

### Buttons
- **Primary:** Bold Indigo background with white text. High-contrast block style.
- **Secondary:** Ghost style with a 2px Indigo border.
- **Growth/Positive:** Reserved for "Invest" or "Confirm" actions.

### Cards & Metrics
- **Metric Cards:** Must feature a large-format number (Inter Tabular) with a small label. 
- **Growth Indicators:** Up/Down arrows must accompany percentage changes. Never rely on color alone for financial trends; always include a visual icon or "+" / "-" sign.

### Education Chips & Badges
- **Earned Badges:** High-vibrancy color with a Lime Green background.
- **Locked Badges:** Grayscale with 40% opacity. Use a "lock" icon overlay to signify unavailability.
- **Progress Bars:** Use a thick (8px) bar with a rounded track. The fill should be the Brand Indigo.

### Input Fields
- **Focus State:** 2px Indigo border with no outer glow.
- **Error State:** Bold Red border with a small error icon suffix to ensure accessibility.

### Charts (Chart.js Integration)
- **Portfolio Growth:** A clean line chart with a subtle gradient fill. 
- **Asset Allocation:** Use a Ring (Doughnut) chart rather than a Pie chart for better whitespace management and central data labeling.
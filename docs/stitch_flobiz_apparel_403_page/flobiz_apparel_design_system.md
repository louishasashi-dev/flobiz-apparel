---
name: "Flobiz Apparel — Staff POS"
description: "Minimalist dark-mode design system with sharp architectural corners and a single cherry-red accent for the Flobiz Apparel men's clothing POS staff panel."
---

## Overview

Flobiz Apparel is a modern men's clothing retail POS and staff management platform. The staff panel embodies a sharp, tailored, minimalist aesthetic: near-black backgrounds, layered dark gray surfaces, zero-radius architectural edges, and a single decisive red accent. The interface prioritizes clarity, generous negative space, and crisp typographic hierarchy so staff can read system states and act immediately without visual clutter.

## Colors

The palette pairs near-black and dark slate neutrals with a single vivid cherry-red accent (`#CC1236` / `#E32944`). Surfaces step outward subtly through dark gray tiers (`#121415` → `#1A1C1D` → `#1E2021` → `#282A2B`) while muted gray (`#909192` / `#AAABAC`) handles secondary body copy and captions. Red is reserved strictly for critical system states, primary calls to action, and key status focal points.

```yaml
colors:
  accent-red: "#E32944"
  muted-text: "#909192"
  muted-light: "#AAABAC"
  light:
    primary: "#A20026"
    on-primary: "#FFFFFF"
    primary-container: "#CC1236"
    on-primary-container: "#FFDFDE"
    secondary: "#5D5E60"
    on-secondary: "#FFFFFF"
    secondary-container: "#DFDFE0"
    on-secondary-container: "#616364"
    tertiary: "#00585E"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#00727A"
    on-tertiary-container: "#9FF4FC"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#F9F9FA"
    on-background: "#1A1C1D"
    surface: "#F9F9FA"
    surface-dim: "#DADADB"
    surface-bright: "#F9F9FA"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F3F3F4"
    surface-container: "#EEEEEF"
    surface-container-high: "#E8E8E9"
    surface-container-highest: "#E2E2E3"
    on-surface: "#1A1C1D"
    surface-variant: "#FFDAD9"
    on-surface-variant: "#5C3F3F"
    outline: "#906F6F"
    outline-variant: "#E5BDBC"
    inverse-surface: "#2F3132"
    inverse-on-surface: "#F1F0F2"
    inverse-primary: "#FFB3B3"
    shadow: "#000000"
    scrim: "#000000"
  dark:
    primary: "#FFB3B3"
    on-primary: "#680015"
    primary-container: "#CC1236"
    on-primary-container: "#FFFFFF"
    secondary: "#C6C6C7"
    on-secondary: "#2F3132"
    secondary-container: "#454748"
    on-secondary-container: "#E2E2E3"
    tertiary: "#7FD4DC"
    on-tertiary: "#00363B"
    tertiary-container: "#00727A"
    on-tertiary-container: "#9FF4FC"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#121415"
    on-background: "#E2E2E3"
    surface: "#121415"
    surface-dim: "#121415"
    surface-bright: "#38393A"
    surface-container-lowest: "#0C0E0F"
    surface-container-low: "#1A1C1D"
    surface-container: "#1E2021"
    surface-container-high: "#282A2B"
    surface-container-highest: "#333536"
    on-surface: "#E2E2E3"
    surface-variant: "#5C3F3F"
    on-surface-variant: "#E5BDBC"
    outline: "#5D5E60"
    outline-variant: "#2F3132"
    inverse-surface: "#E2E2E3"
    inverse-on-surface: "#2F3132"
    inverse-primary: "#BF002F"
    shadow: "#000000"
    scrim: "#000000"
```

## Typography

**Inter** serves as the sole geometric sans-serif family for both headlines and body copy, delivering clean precision and high legibility across all screen sizes. **Source Code Pro** is reserved for monospace codes or terminal identifiers. Type hierarchy is strictly enforced through dramatic scale contrast—ranging from monumental display numerals down to restrained, comfortable body copy and crisp captions.

Icons: Inline SVG

```yaml
typography:
  display-xl:
    fontFamily: "Inter"
    fontSize: 112px
    fontWeight: 800
    lineHeight: 112px
    letterSpacing: -4px
  display-xl-mobile:
    fontFamily: "Inter"
    fontSize: 32px
    fontWeight: 800
    lineHeight: 36px
    letterSpacing: -1px
  display-lg:
    fontFamily: "Inter"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -1.5px
  display-lg-mobile:
    fontFamily: "Inter"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.75px
  headline-md:
    fontFamily: "Inter"
    fontSize: 22px
    fontWeight: 700
    lineHeight: 30px
    letterSpacing: -0.25px
  body-lg:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.25px
  label-md:
    fontFamily: "Inter"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0.25px
  mono-sm:
    fontFamily: "Source Code Pro"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.5px
```

## Layout & Spacing

Desktop views use a centered, generous single-column focus or a 12-column grid (max-width `1280px`) with wide outer margins (`48px` on desktop, `24px` on mobile) to preserve breathing room. A strict `8px` spacing scale governs all padding, margins, and gaps so stacked elements align cleanly without visual crowding.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 48px
```

## Elevation & Depth

Hierarchy is established through tonal contrast between near-black (`#121415`) and dark gray surface tiers (`#1A1C1D`, `#282A2B`) paired with crisp `1px` structural borders (`outline-variant: #2F3132`). Drop shadows and background blurs are avoided to preserve a flat, architectural feel.

## Shapes

All interactive controls, cards, containers, and surfaces use strict `0px` sharp corners (`border-radius: 0`). Rounded pills or soft corners are never used.

```yaml
rounded:
  none: 0px
  sm: 0px
  DEFAULT: 0px
  md: 0px
  lg: 0px
  xl: 0px
  full: 0px
```

## Motion & Micro-interaction

Motion is crisp and mechanical. Button hover and focus transitions land in `100ms` with `ease-out`, while surface appearances settle in `200ms`. Nothing loops or bounces.

```yaml
motion:
  state-change:
    duration: 100ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

Copy is written in direct, conversational Indonesian with dry wit where appropriate for internal staff error states, while keeping system permissions and actions unmistakable. Headings use sentence case or title case as specified; button labels are clear verb phrases ("Kembali Sadar Diri", "Keluar Baik-Baik").

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`

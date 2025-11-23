# SSIPMT Faculty Activity System - Theme Documentation

## Overview
This document provides comprehensive guidance on using and customizing the central theme system for the SSIPMT Faculty Activity website.

## Theme Structure

### 1. Central Theme File: `theme.css`
The `theme.css` file is the heart of the entire website's styling system. All visual elements are controlled through this single file, making it easy to:
- Change colors across the entire website
- Modify typography and spacing
- Update components like buttons, forms, and cards
- Maintain consistency across all pages

### 2. CSS Custom Properties (CSS Variables)
All theme customization is controlled through CSS variables defined in the `:root` selector. These variables make it easy to change the entire website's appearance by modifying just a few values.

## Customizing the Theme

### Color Customization
To change the website's color scheme, modify these key variables in `theme.css`:

```css
:root {
  /* Primary Color Palette - Main brand colors */
  --primary-500: #0ea5e9;    /* Main primary color - Change this for primary brand color */
  --primary-600: #0284c7;    /* Darker primary - used for hover states */
  --primary-700: #0369a1;    /* Darkest primary - used for active states */
  
  /* Secondary Color Palette - Accent colors */
  --secondary-500: #14b8a6;  /* Main secondary color */
  --secondary-600: #0d9488;  /* Darker secondary */
  
  /* Accent Colors - Special elements */
  --accent-primary: #4f46e5;      /* Purple accent - used in gradients */
  --accent-secondary: #7c3aed;    /* Violet accent - used in gradients */
  --accent-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
}
```

### Typography Customization
Change fonts and text sizes by modifying these variables:

```css
:root {
  /* Font Families */
  --font-family-primary: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
  --font-family-secondary: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  
  /* Font Sizes */
  --text-base: 1rem;       /* Base font size - 16px */
  --text-lg: 1.125rem;     /* Large text - 18px */
  --text-xl: 1.25rem;      /* Extra large - 20px */
}
```

### Spacing and Layout
Adjust spacing throughout the website:

```css
:root {
  /* Spacing Scale */
  --space-4: 1rem;         /* 16px - Standard spacing */
  --space-6: 1.5rem;       /* 24px - Medium spacing */
  --space-8: 2rem;         /* 32px - Large spacing */
}
```

## CSS Class System

### Layout Classes
- `.page-container` - Main content container for pages
- `.form-container` - Container for forms
- `.auth-main-container` - Authentication page layout
- `.auth-left-section` - Left side of auth pages (branding)
- `.auth-right-section` - Right side of auth pages (forms)

### Form Classes
- `.form-group` - Wrapper for form fields
- `.form-label` - Labels for form inputs
- `.form-input` - Styling for all input types
- `.entry-block` - Styled containers for form sections

### Button Classes
- `.btn` - Base button class
- `.btn-primary` - Primary action buttons (blue gradient)
- `.btn-secondary` - Secondary buttons (teal)
- `.btn-success` - Success buttons (green)
- `.btn-danger` - Danger/delete buttons (red)
- `.btn-info` - Info buttons (blue)
- `.btn-full` - Full-width buttons
- `.back-btn` - Back navigation buttons

### Utility Classes
- `.text-center` - Center align text
- `.text-primary` - Primary color text
- `.bg-white` - White background
- `.shadow-lg` - Large shadow
- `.rounded-xl` - Extra large border radius
- `.mb-4` - Bottom margin (medium)
- `.mt-6` - Top margin (large)

## Page Types and Implementation

### 1. Authentication Pages (Login/Register)
Use these classes for login and registration pages:
```html
<body class="auth-body">
  <div class="auth-main-container">
    <div class="auth-left-section">
      <!-- Logo and branding -->
    </div>
    <div class="auth-right-section">
      <!-- Form content -->
    </div>
  </div>
</body>
```

### 2. Form Pages
Use these classes for activity submission forms:
```html
<body>
  <div class="form-container">
    <h2>Form Title</h2>
    <form>
      <div class="entry-block">
        <!-- Form fields -->
      </div>
      <button type="submit" class="btn btn-primary">Submit</button>
    </form>
  </div>
</body>
```

### 3. Dashboard/Content Pages
Use these classes for pages with navigation:
```html
<body class="page-body">
  <div class="page-container">
    <!-- Content -->
  </div>
</body>
```

## Theme Variations

### Dark Mode Support
The theme includes commented-out dark mode support. To enable dark mode, uncomment the dark mode section at the bottom of `theme.css`:

```css
@media (prefers-color-scheme: dark) {
  :root {
    --gray-50: #1e293b;
    --gray-100: #334155;
    --gray-200: #475569;
    --gray-900: #f8fafc;
    --white: #0f172a;
    --form-bg: #1e293b;
    --form-border: #475569;
  }
}
```

### Creating Custom Color Themes

#### Academic Green Theme
```css
:root {
  --primary-500: #22c55e;
  --primary-600: #16a34a;
  --primary-700: #15803d;
  --accent-primary: #059669;
  --accent-secondary: #047857;
  --accent-gradient: linear-gradient(135deg, #059669 0%, #047857 100%);
}
```

#### Professional Purple Theme
```css
:root {
  --primary-500: #8b5cf6;
  --primary-600: #7c3aed;
  --primary-700: #6d28d9;
  --accent-primary: #a855f7;
  --accent-secondary: #9333ea;
  --accent-gradient: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
}
```

#### Corporate Red Theme
```css
:root {
  --primary-500: #ef4444;
  --primary-600: #dc2626;
  --primary-700: #b91c1c;
  --accent-primary: #f87171;
  --accent-secondary: #ef4444;
  --accent-gradient: linear-gradient(135deg, #f87171 0%, #ef4444 100%);
}
```

## Responsive Design

The theme includes responsive design for different screen sizes:
- **Desktop**: Full layout with sidebar and header
- **Tablet**: Adjusted spacing and simplified navigation
- **Mobile**: Stacked layout, full-width buttons, larger touch targets

## Best Practices

### 1. Always Use Theme Variables
Instead of hardcoding colors:
```css
/* ❌ Don't do this */
.my-button {
  background-color: #0ea5e9;
}

/* ✅ Do this instead */
.my-button {
  background-color: var(--primary-500);
}
```

### 2. Use Existing Classes
Before creating custom CSS, check if existing utility classes can be used:
```html
<!-- ❌ Don't create custom CSS for common patterns -->
<div style="text-align: center; margin-bottom: 1rem;">

<!-- ✅ Use existing utility classes -->
<div class="text-center mb-4">
```

### 3. Follow the Spacing Scale
Use the predefined spacing variables instead of arbitrary values:
```css
/* ❌ Don't use arbitrary spacing */
.my-element {
  margin: 15px;
  padding: 23px;
}

/* ✅ Use the spacing scale */
.my-element {
  margin: var(--space-4);
  padding: var(--space-6);
}
```

## File Structure

```
/activity/
├── theme.css                 # Central theme file (MAIN FILE)
├── modern-theme.css          # Original theme (can be removed)
├── index.php                 # Login page
├── register.php              # Registration page
├── dashboard.php             # Main dashboard
├── form1.php                 # Research paper form
├── form2.php                 # Book publication form
├── form3.php                 # Event organization form
├── form4.php                 # FDP attendance form
├── form5.php                 # Patent application form
├── form6.php                 # Course completion form
├── form7.php                 # Book chapter form
├── home.php                  # Faculty activity home
├── cca.php                   # Chair/Committee activities
├── la.php                    # Leadership activities
├── pd.php                    # Professional development
├── tlp.php                   # Teaching/Learning process
├── mis.php                   # Miscellaneous activities
├── bos.php                   # Board of studies
└── reports.php               # Reports page
```

## Quick Theme Changes

### Change Primary Color
1. Open `theme.css`
2. Find `:root` section
3. Modify `--primary-500`, `--primary-600`, `--primary-700`
4. Save and refresh

### Change Font
1. Open `theme.css`
2. Find `--font-family-primary`
3. Change to desired font
4. Add Google Fonts link to HTML files if needed

### Change Button Style
1. Find `.btn-primary` in `theme.css`
2. Modify background, padding, border-radius as needed
3. Save and refresh

## Troubleshooting

### Common Issues

1. **Styles not applying**: Ensure `theme.css` is linked correctly in HTML head
2. **Colors not changing**: Make sure you're modifying CSS variables in `:root`
3. **Layout breaking on mobile**: Check responsive breakpoints and mobile-specific styles
4. **Buttons not styled**: Ensure correct class names are applied (`btn btn-primary`)

### Browser Support
- Modern browsers (Chrome, Firefox, Safari, Edge)
- CSS Variables are supported in all modern browsers
- Fallbacks provided for older browsers where necessary

## Maintenance

### Regular Updates
- Review and test theme changes on all major pages
- Ensure consistency across different form types
- Test responsive behavior on various devices
- Validate color contrast for accessibility

### Adding New Components
When adding new UI components:
1. Use existing CSS variables for colors and spacing
2. Follow the established naming conventions
3. Add responsive styles for mobile devices
4. Test across different pages

This centralized theme system ensures consistency, maintainability, and easy customization across the entire SSIPMT Faculty Activity website.
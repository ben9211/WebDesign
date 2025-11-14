# Silvermaris Logistics WordPress Theme

A professional, modern WordPress theme designed specifically for logistics and transportation companies.

## Version
1.0.0

## Author
Benedict Umeh - BhenMedia

## Description
Silver Maris Logistics theme is a comprehensive WordPress solution built for logistics companies. It features custom post types for services, testimonials, team members, case studies, and FAQs. The theme is fully responsive, SEO-optimized, and includes support for Elementor and WooCommerce.

## Features

### Design & Layout
- Mobile-first responsive design
- Clean, professional business aesthetic
- Custom color palette (Primary: #1F4788, Secondary: #2E5C99, Accent: #3D7BB8)
- Arial font family throughout
- Sticky header with scroll behavior
- Three-column footer widget areas

### Core WordPress Support
- Custom logo support
- Custom header support
- Custom background support
- Post thumbnails (featured images)
- Multiple navigation menus (primary, footer, mobile)
- HTML5 markup
- Automatic feed links
- Editor styles
- Gutenberg/Block Editor support with wide alignment

### Plugin Compatibility
- **Elementor** - Full page builder support
- **WooCommerce** - Complete e-commerce integration
  - Product gallery zoom
  - Product gallery lightbox
  - Product gallery slider

### Custom Post Types
1. **Services** (`logistics_service`)
   - Service offerings and descriptions
   - Featured images
   - Custom fields support

2. **Testimonials** (`testimonial`)
   - Client testimonials and reviews
   - Client photos

3. **Team Members** (`team_member`)
   - Staff profiles
   - Team member photos and bios

4. **Case Studies** (`case_study`)
   - Success stories
   - Project showcases

5. **FAQs** (`faq`)
   - Frequently asked questions
   - Help documentation

### Custom Taxonomies
- **Service Categories** - Hierarchical organization of services
- **Service Tags** - Non-hierarchical service tags
- **Industries Served** - Industries/sectors taxonomy

### Custom Page Templates
1. **Homepage Template** (`template-home.php`)
   - Hero section with background image
   - Featured services grid
   - Testimonials carousel
   - Call-to-action section

2. **Services Listing** (`template-services.php`)
   - Filterable services grid
   - Category filter buttons
   - Pagination support

3. **Contact Page** (`template-contact.php`)
   - Contact form with validation
   - Contact information display
   - Service selection dropdown

4. **Booking Page** (`template-booking.php`)
   - Comprehensive booking form
   - Customer information
   - Pickup/delivery details
   - Package information

5. **Customer Portal** (`template-portal.php`)
   - Full-width layout (no sidebar)
   - Shipment tracking
   - Customer dashboard
   - Login/registration
   - Quick quote calculator

### Custom Widgets
1. **Service Selector Widget**
   - Dropdown navigation to services
   - JavaScript-enhanced UX

2. **Quick Quote Widget**
   - Fast quote request form
   - Service selection
   - Contact information capture

3. **Contact Information Widget**
   - Address display
   - Phone number
   - Email address
   - Business hours

4. **Social Media Links Widget**
   - Facebook, Twitter, LinkedIn
   - Instagram, YouTube
   - Icon-based display

### SEO & Social Media
- Schema.org markup (Organization, LocalBusiness)
- Open Graph meta tags
- Twitter Card tags
- Breadcrumbs support
- Proper heading hierarchy
- Semantic HTML5 markup

### Accessibility (WCAG 2.1 AA)
- Semantic HTML5 structure
- ARIA labels and landmarks
- Keyboard navigation support
- Screen reader friendly
- Skip to content link
- Focus management
- Proper contrast ratios

### Performance Optimization
- Minified CSS and JavaScript enqueuing
- Lazy loading support for images
- Async script loading
- Clean, optimized code
- No unnecessary dependencies

### Security Features
- All output properly escaped
- All input sanitized
- Nonce verification on forms
- No hardcoded scripts
- WordPress coding standards compliance

## Installation

1. Download the theme files
2. Upload to `wp-content/themes/silvermaris-logistics/`
3. Activate the theme in WordPress Admin → Appearance → Themes
4. Configure theme settings in Customizer

## Setup Instructions

### Initial Configuration
1. **Set up menus**: Go to Appearance → Menus
   - Create Primary Menu
   - Create Footer Menu
   - Create Mobile Menu (optional)

2. **Configure widgets**: Go to Appearance → Widgets
   - Add widgets to Sidebar
   - Add widgets to Footer areas 1, 2, and 3

3. **Upload logo**: Go to Appearance → Customize → Site Identity

4. **Set homepage**:
   - Create a new page
   - Assign "Homepage" template
   - Go to Settings → Reading → Set as homepage

### Recommended Plugins
- **Elementor** - For advanced page building
- **WooCommerce** - For e-commerce functionality
- **Contact Form 7** - For additional form options
- **Yoast SEO** - For enhanced SEO features

### Creating Content

#### Adding Services
1. Go to Services → Add New
2. Enter service title and description
3. Set featured image
4. Assign service categories and tags
5. Publish

#### Adding Testimonials
1. Go to Testimonials → Add New
2. Enter client name as title
3. Add testimonial text in content area
4. Add client photo as featured image
5. Publish

#### Creating Pages
Use the custom templates by selecting them in the Page Attributes meta box:
- Homepage Template - For main landing page
- Services Listing - For services overview
- Contact Page - For contact information
- Booking Page - For shipment bookings
- Customer Portal - For customer login/tracking

## Customization

### Colors
Edit the CSS variables in `style.css`:
```css
:root {
    --color-primary: #1F4788;
    --color-secondary: #2E5C99;
    --color-accent: #3D7BB8;
}
```

### Typography
The theme uses Arial by default. To change:
```css
:root {
    --font-family-base: Arial, Helvetica, sans-serif;
}
```

## File Structure

```
silvermaris-logistics/
├── css/
│   └── (additional CSS files)
├── images/
│   └── (theme images)
├── inc/
│   └── widgets/
│       ├── contact-info-widget.php
│       ├── quick-quote-widget.php
│       ├── service-selector-widget.php
│       └── social-media-widget.php
├── js/
│   └── navigation.js
├── template-parts/
│   └── (template part files)
├── 404.php
├── archive.php
├── comments.php
├── footer.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── README.md
├── search.php
├── searchform.php
├── sidebar.php
├── single.php
├── style.css
├── template-booking.php
├── template-contact.php
├── template-home.php
├── template-portal.php
└── template-services.php
```

## Browser Support
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- IE11 (basic support)

## Credits
- Theme developed by Benedict Umeh - BhenMedia
- Icons: Unicode symbols
- Fonts: System fonts (Arial)

## License
This theme is licensed under the GNU General Public License v2 or later.
http://www.gnu.org/licenses/gpl-2.0.html

## Support
For support and customization inquiries, please visit https://bhenmedia.com/

## Changelog

### Version 1.0.0
- Initial release
- Complete theme framework
- 5 custom post types
- 3 custom taxonomies
- 5 custom page templates
- 4 custom widgets
- Full responsive design
- Accessibility ready
- SEO optimized
- WooCommerce compatible
- Elementor compatible

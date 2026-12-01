=== Core A11Y - Accessibility for Elementor ===
Contributors: BNPEngage
Tags: accessibility, a11y, accessible, elementor, elementor addons
Requires at least: 5.4
Tested up to: 6.9.4
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An extension for Elementor/Elementor Pro which adds additional functionality for accessibility.

== Description ==

Core A11Y - Accessibility for Elementor is an add-on for sites using the Elementor page builder that adds additional options inside of Elementor's site settings and widget controls to help fix accessibility issues. This plugin is meant to empower Elementor users to be more proactive in editing basic accessibility problems such as missing focus states. 


**Site Settings**

Inside the global site settings, you can set global styles for `:focus-visible` states in the following sections:

*   Buttons
*   Form Fields
*   Typography

**Widgets**

And inside individual widgets, you can override the global `:focus-visible` settings when needed, as well as adjust for other widgets not in the global settings.

* Button
* Call to Action
* Form
* Image
* Testimonial Carousel

**Additional Information**

This plugin will not fix every and all accesibility issues your Elementor site may have - it will only help you adjust the features mentioned above. 

Have a request for a missing feature? Feel free to leave a suggestion in the support forums or email us directly at [support@bnpengage.com](support@bnpengage.com) and we will consider your request.

== Frequently Asked Questions ==

= Does this plugin require Elementor Pro? =

This plugin only requires you use the free version of Elementor. You can still use this plugin if you have Elementor Pro too.

= Will this plugin make my site 100% WCAG compliant? =

This is only a tool to help you resolve basic compliance issues coming from Elementor. You will still need to perform proper testing and scanning of your site to check for other issues and resolve them. If you find any issues from Elementor our plugin does not resolve, feel free to post in the support forums here and we can consider adding in new features from your request.

= I need further assistance making my Elementor site accessible. Can you help? =

If you need further assistance, we may able to help. You can [request a free website accessibility scan](https://go.bnpengage.com/en-us/web-accessibility-compliance-scan) from us that will help identify areas not meeting ADA compliance standards.

== Installation ==

1. Download the `core-a11y-for-elementor.zip` file. 
2. Navigate to Plugins > Add New and select the zip file to upload.
3. Activate the plugin after it finishes installing. 
4. You will now begin to see the new settings in the Elementor site settings and widgets.

== Changelog ==

= 1.3.0 - 2026-12-01 =
* New: "Label Images for Screen Readers" option for the Elementor Pro Gallery widget. It names the gallery and gives every image a label: its alt text, or "Page title, photo 1 of 3" when there is none (off by default)

= 1.2.0 - 2026-11-16 =
* New: Play/pause button for sections and containers with a Vimeo, YouTube or hosted background video (on by default; hidden when the video is hidden for reduced motion)
* New: Regions without a name (sections, asides, articles) are labelled automatically from their heading
* New: Loop Carousel regions are named from the heading before them, and lose the region role when there is none
* New: "Text with Custom aria-label" dynamic tag, with screen-reader-only text before and after
* New: Control to hide decorative SVG icons from screen readers in the Button, Icon and Icon Box widgets (also removes the SVG tooltip title)
* New: Controls to mark Image and Flip Box graphics as decorative, and an optional aria-label for linked images
* New: Focus state controls for the Carousel, Image Carousel and Tabs widgets
* New: Atomic Elements animations respect the reduced motion preference
* New: Static image fallback for the Lottie widget
* Fix: Focus outlines on Call to Action buttons are no longer cut off
* Fix: Flip Box widget roles for screen readers

= 1.1.0 - 2026-04-15 =
* New: Controls to respect user's preference on reduce motion for Counter widget
* New: Controls to respect user's preference on reduce motion for Sections
* Fix: Popups with forms should focus on the first input upon opening
* Bump tested versions of WordPress & Elementor

= 1.0.5 - 2025-09-10 =
* New: Add support for tabbing through gravity forms in popups

= 1.0.4 - 2025-08-08 =
* New: Add 'role="listitem" to loop grid items
* New: Change 'role' of popups to 'dialog' rather than 'document'. Set 'aria-labelledby' to first heading
* Bump tested versions of WordPress & Elementor

= 1.0.3 - 2025-07-02 =
* New: Added option in the Call to Action widget to keep link on button only, but have entire box 'hoverable'
* Bump tested versions of WordPress & Elementor

= 1.0.2 - 2025-01-20 =
* Updated for Elementor 3.26 compatibility

= 1.0.1 - 2024-07-24 =
* Modify name & tags in readme
* Bump tested versions of WordPress & Elementor

= 1.0.0 - 2024-06-28 =
* Official release

= 0.1.0 =
* Plugin creation
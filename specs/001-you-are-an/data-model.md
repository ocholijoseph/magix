# Data Model: Magix Theme

## 1. Theme Options
- **Description**: A centralized object storing all theme customizations from the WordPress Customizer. It is managed via the WordPress Settings API.
- **Fields**:
  - `typography`: (object) Font families, sizes, weights for various elements.
  - `color_schemes`: (object) Primary, secondary, accent colors.
  - `header_settings`: (object) Layout choice, logo, sticky behavior.
  - `footer_settings`: (object) Column layout, content.
  - `performance_settings`: (boolean) Toggles for smooth scroll, preloaders, etc.
- **Validation**: All settings must have sanitized inputs and default fallbacks.

## 2. Layout Template
- **Description**: Pre-built page and section templates available in the WPBakery Page Builder.
- **Fields**:
  - `name`: (string) The user-facing name of the template (e.g., "Homepage - Classic Blog").
  - `content`: (string) The WPBakery shortcode structure representing the layout.
- **Relationships**: N/A. These are static definitions.

## 3. Shortcode
- **Description**: A self-contained, reusable component for displaying dynamic content.
- **Fields**:
  - `tag`: (string) The WordPress shortcode tag (e.g., `[magix_post_block]`)
  - `attributes`: (object) A key-value map of accepted parameters (e.g., `count`, `category`, `style`).
  - `handler`: (function) The PHP function that renders the shortcode output.
- **Validation**: All attributes must have default values and be properly escaped on output.

## 4. Custom Post Type (CPT)
- **Description**: A custom content type to handle specialized content beyond standard posts and pages. Managed by the companion plugin.
- **Example Entity**: `magix_event`
  - `post_title`: (string) The event name.
  - `post_content`: (string) The event description.
  - `meta_fields`: (object)
    - `_event_date`: (date)
    - `_event_location`: (string)
- **Relationships**: Can have custom taxonomies (e.g., `event_category`).

## 5. User Profile
- **Description**: Extends the standard WordPress user object with additional metadata for front-end features.
- **Fields (meta)**:
  - `social_login_provider`: (string) e.g., "google", "facebook".
  - `social_login_id`: (string) The user's ID from the social provider.
- **Relationships**: Belongs to a standard WordPress `WP_User` object.

# Tasks: Magix WordPress Theme

**Input**: Design documents from `/specs/001-you-are-an/`

## Phase 3.1: Setup
- [X] T001 [P] Create the directory structure for the `magix` theme and `select-core-plugin` as defined in `plan.md`.
- [X] T002 [P] Set up the `magix` theme as a Genesis child theme in `magix/style.css` and `magix/functions.php`.
- [X] T003 [P] Create the basic plugin file `select-core.php` with a header.
- [X] T004 [P] Set up the testing environment in the `tests/` directory with PHPUnit configuration (`phpunit.xml`) and a bootstrap file (`tests/bootstrap.php`) that loads the WordPress environment.
- [X] T005 Configure TGMPA to recommend WPBakery and Slider Revolution plugins. (Note: Depends on T002 completion)

## Phase 3.2: Tests First (TDD)
- [X] T006 [P] Write a failing unit test in `tests/unit/test-shortcodes.php` for the `magix_post_block` shortcode handler function, asserting it returns a non-empty string.
- [X] T007 [P] Write a failing unit test in `tests/unit/test-theme-options.php` for the color scheme sanitization function, asserting that an invalid hex code is corrected.
- [X] T008 [P] Write a failing integration test in `tests/integration/test-cpt.php` that checks if the `magix_event` custom post type is registered after plugins are loaded.

## Phase 3.3: Core Implementation
- [X] T009 Implement the `magix_event` Custom Post Type registration in `select-core-plugin/includes/custom-post-types.php`. Make T008 pass.
- [X] T010 [P] Implement the Theme Options for Typography in `magix/includes/theme-options/typography.php` using the Kirki Customizer Framework.
- [X] T011 [P] Implement the Theme Options for Color Schemes in `magix/includes/theme-options/colors.php`. Make T007 pass.
- [X] T012 [P] Implement the `magix_post_block` shortcode handler in `magix/includes/shortcodes/post-block.php`. Make T006 pass.
- [X] T013 [P] Implement the `magix_video_block` shortcode in `magix/includes/shortcodes/video-block.php`.
- [X] T014 [P] Implement the `magix_news_reactions` shortcode in `magix/includes/shortcodes/news-reactions.php`.
- [X] T015 Implement the Header & Footer builder in the Customizer, allowing users to select layouts and options defined in the data model.
- [X] T016 Implement the front-end user dashboard page at `/dashboard/` with placeholders for user profile information.

## Phase 3.4: Integration
- [X] T017 Implement the TGM Plugin Activation class in `functions.php` to handle the installation of bundled plugins (WPBakery, Slider Revolution) and the companion plugin.
- [X] T018 Implement the One-Click Demo Import functionality, including the main import function and the XML data file for the main demo.
- [X] T019 Implement the WordPress Social Login plugin integration, ensuring the login buttons appear on the designated login/register pages.
- [ ] T020 [P] Create basic template overrides for WooCommerce in `magix/woocommerce/` to ensure visual consistency with the theme.
- [ ] T021 [P] Create basic template overrides for WPML, such as a language switcher in the header.
- [ ] T022 [P] Add basic theme styling for Contact Form 7 forms in `magix/assets/css/integrations/cf7.css`.

## Phase 3.5: Polish
- [ ] T023 [P] Build the 9 distinct homepage layouts as WPBakery Page Builder templates.
- [ ] T024 [P] Build the standard inner pages (About, Contact, Authors) as WPBakery Page Builder templates.
- [ ] T025 [P] Implement all 17 preloader types as selectable options in Theme Options.
- [ ] T026 [P] Implement the Smooth Page Transitions as an optional feature in Theme Options.
- [ ] T027 [P] Create the final `style.css` with all required theme header information.
- [ ] T028 [P] Generate the `magix.pot` translation file in `magix/languages/` by scanning the theme files.
- [ ] T029 [P] Create the blank `child-theme/` folder and include a basic `style.css` and `functions.php`.
- [ ] T030.1 Write documentation for all Theme Options panels.
- [ ] T030.2 Write documentation for every shortcode, including its parameters and examples.
- [ ] T030.3 Write documentation for the Header & Footer builder.
- [ ] T030.4 Document the One-Click Demo Import process and available demos.
- [ ] T030.5 Add a section covering plugin integrations (WooCommerce, WPML, etc.).
- [ ] T031 Test all shortcodes and layouts in the Gutenberg editor for visual and functional compatibility.
- [ ] T032 Perform final performance testing to meet the goals of <2s LCP and >90 PageSpeed Score, using Google PageSpeed Insights and documenting the results.

## Dependencies
- T001-T005 must be completed before all other phases.
- TDD tests (T006-T008) must be written before their corresponding implementation tasks.
- T009 must be completed before shortcodes that might use the CPT (T012-T014).
- T017 (TGM) must be completed before T018 (Demo Import) as it may depend on plugins being active.

## Parallel Example
```
# The following setup and test creation tasks can run in parallel:
Task: "T001 [P] Create the directory structure..."
Task: "T002 [P] Set up the magix theme as a Genesis child theme..."
Task: "T006 [P] Write a failing unit test in tests/unit/test-shortcodes.php..."
Task: "T007 [P] Write a failing unit test in tests/unit/test-theme-options.php..."

# The following independent shortcode implementations can also run in parallel:
Task: "T012 [P] Implement the magix_post_block shortcode..."
Task: "T013 [P] Implement the magix_video_block shortcode..."
Task: "T014 [P] Implement the magix_news_reactions shortcode..."
```

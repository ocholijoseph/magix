# Shortcode Contracts: Magix Theme

This document defines the public-facing API for key shortcodes.

## 1. Post Block
- **Tag**: `[magix_post_block]`
- **Description**: Displays a block of posts in a specified layout.
- **Attributes**:
  - `count` (integer, default: 5): Number of posts to display. Must be between 1 and 50.
  - `category` (string, default: 'all'): Post category slug. The keyword 'all' retrieves posts from all categories. If a non-existent category slug is provided, the shortcode will return an empty result.
  - `layout` (string, default: 'grid'): Defines the post layout. Allowed values: 'grid', 'list', 'classic'.
  - `columns` (integer, default: 3): Number of columns for the grid layout. Must be between 1 and 6. This attribute is only applicable when `layout` is 'grid'.
  - `order` (string, default: 'DESC'): Defines the sort order for posts. Allowed values: 'DESC' (newest first) or 'ASC' (oldest first).

## 2. Video Block
- **Tag**: `[magix_video_block]`
- **Description**: Embeds a responsive video player.
- **Attributes**:
  - `url` (string, required): URL of the video (YouTube, Vimeo).
  - `autoplay` (boolean, default: false): Whether to autoplay the video.

## 3. News Reactions
- **Tag**: `[magix_news_reactions]`
- **Description**: Displays emoji-based reaction buttons for a post. This shortcode is designed to provide engaging feedback on individual articles.
- **Attributes**: None. The shortcode automatically associates with the current post.
- **Context Rules**:
  - The shortcode will only render its content when used within a single post view (`is_single()` context).
  - In any other context (e.g., archives, pages, widgets, excerpts), it will return an empty string to avoid misplaced UI elements.
- **Available Reactions**:
  - 👍 Like
  - ❤️ Love
  - 😂 Haha
  - 😯 Wow
  - 😢 Sad
  - 😡 Angry
- **Storage and Display**:
  - Reaction counts are stored in post meta.
  - The shortcode displays each emoji with its corresponding real-time count.
- **Authentication and Authorization**:
  - Both anonymous and authenticated users can submit a reaction.
  - User identity for anonymous users is tracked via a cookie or IP address to prevent basic abuse.
- **Behavior Rules**:
  - **Rate Limiting**: A user (identified by IP or user ID) can only have one reaction per post.
  - **Changing Reactions**: If a user clicks a different reaction, their previous reaction is removed, and the new one is recorded. Counts for both reactions are updated accordingly.
  - **Spam Prevention**: A basic throttling mechanism is in place, limiting the number of reaction changes a single user can make within a short time frame to prevent database strain.

## Assignment 4: Custom WordPress Plugin

### Plugins vs. Theme Functions

Since plugin features are designed to function independently of the theme, they belong in a plugin instead of in `functions.php`. Whenever a theme included features like reading time or shortcodes, they would disappear If the theme was modified or updated. The features in this assignment were developed as a plugin because they have to function regardless of the active theme. This maintains the functionality separate from the design and reusability aspect.

### Actions vs. Filters

The WordPress hook system includes both actions and filters, but they are employed differently. Filters are used to change the existing content and then return the new version, and actions are used to add something to a specific location on the site. To display a custom message at the bottom of the website, I used an action hook with the `wp_footer` in my plugin. Also, I added a reading time and word count meter above each blog post using a filter hook with the `the_content` in my code.

### Shortcodes

Using a simple tag, editors can quickly add flexible content to posts by using shortcodes in their own code. I made a `[cc_note]` shortcode in my plugin showing a customize "Editor's Note" label. The editor, me in this case, can alter the label if necessary by using the shortcode's acceptance of a `text` attribute, which is given a default value of the  "Editor's Note." by adding something like `[cc_note text="Editor's Note"]` right into the post editor, an editor can access it.

### Real-World Reflection

Each part in this plugin improves the Metro Report website in a practical way. Usability is enhanced by the reading time and word count, providing readers a fast estimate of how long an article will take to read. Without having to manually design content every time, the shortcode makes it simple for editors to draw attention to important notes. The footer message shows how a plugin can add elements that are consistent across the entire website without changing the theme.

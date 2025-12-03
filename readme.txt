=== Auto Post Excerpt Generator ===
Contributors: kashifwatto
Donate link: https://kashifwatto.com/
Tags: excerpt, auto excerpt, post excerpt, content tools, automatic excerpt, seo
Requires at least: 5.0
Tested up to: 6.7
Requires PHP: 7.2
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Automatically generates excerpts for WordPress posts when the user leaves the excerpt field empty.

== Description ==

**Auto Post Excerpt Generator** automatically creates excerpts for posts using the first words of the post content when no manual excerpt is provided.

This saves time for authors and ensures your site always has consistent and SEO-friendly excerpts. Works seamlessly with Gutenberg, Classic Editor, and Quick Edit.

### ✨ Features

- Automatically generates excerpt when user does not write one  
- Uses first 25 words of the post (WordPress default style)  
- Strips HTML, shortcodes, and cleans formatting  
- Works on Publish, Update, and Quick Edit  
- Lightweight — no settings required  
- No impact on existing excerpts  
- No database changes  

### 🧠 How It Works

1. When a post is saved and the excerpt field is empty:  
2. The plugin extracts the first 25 meaningful words from the post content  
3. Adds an ellipsis (`...`) if content is longer  
4. Saves it into the post excerpt field automatically

Perfect for blogs, news websites, magazines, and automated content workflows.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`
2. Activate the plugin from the **Plugins** page
3. Done — excerpts will now auto-generate for any post with an empty excerpt field

== Frequently Asked Questions ==

= Does this overwrite existing excerpts? =  
No. The plugin **never** overwrites an excerpt if the user already provided one.

= Does this work on pages or custom post types? =  
By default, it works only for **posts**.  
If you want support for pages or CPTs, let me know and I’ll add that option.

= Can I change the number of words? =  
Not in the base version, but settings can be added easily on request.

= Will this modify my database? =  
No background tasks. It only adds the excerpt **at the moment a post is saved**.

== Screenshots ==

1. Example of generated excerpt in post editor

== Changelog ==

= 1.0.0 =
* Initial plugin release
* Automatically generates excerpt from post content

== Upgrade Notice ==

= 1.0.0 =
First stable version.


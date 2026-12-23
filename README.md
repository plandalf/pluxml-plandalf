# Plandalf for PluXml

Place a Buy button, inline Checkout or Deadline timer in an article or static page. Sellers need a Plandalf account. Free for your first $2k in sales.

Setup guide with screenshots: https://plandalf.com/docs/websites/pluxml

## Install

Tested on PluXml 5.8.23 with PHP 8.4.19. Extract [plxPlandalf-1.0.1.zip](https://github.com/plandalf/pluxml-plandalf/releases/download/v1.0.1/plxPlandalf-1.0.1.zip) into plugins/. In the administrator plugin list select plxPlandalf in the inactive list and activate it.

Open its configuration to change admin.plandalf.dev to your shop host ending in .plandalf.dev. Deadline timers need your shop's own host. Live is the default. Add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account. Without both the checkout is live even when you choose Test.

## Use

In the built-in editor, place the cursor on a separate line in the main content. Expand Plandalf, choose an element and paste a Checkout link or slug, or enter a Timer slug. Links use the last path segment. Choose your options, click Insert and save. Keep the inserted HTML comment intact. To change it, select the whole comment and insert again. Invalid links or slugs hide the element. Verify the destination yourself. The plugin makes no server requests and cannot check whether the slug exists.

Visitors load https://HOST/js/plandalf-sdk.js asynchronously once on pages with an element. Load on every page is off by default. For sites with a content security policy see https://plandalf.com/docs/help/troubleshooting#csp.

Deactivate and delete from the plugin list to remove. The inserted comments stay in the source. GPL-3.0. Run ./test.sh with PHP 8.4 (php84) and Node 24 from the repository.

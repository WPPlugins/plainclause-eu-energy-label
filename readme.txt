=== Plainclause EU Energy Label & EPREL Product Sheet for WooCommerce ===
Contributors: plainclause
Tags: energy label, eprel, energy efficiency class, woocommerce, product information sheet
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

EU energy label for WooCommerce: a coloured energy class arrow next to the price, the label in a popup, and a link to the product information sheet.

== Description ==

Energy-labelled products sold in the EU (appliances, lamps, TVs and displays, and more) come with an EU energy label. The rules for selling online (Regulation (EU) 2017/1369 and the delegated regulations for each product group) ask the shop to show the energy efficiency class near the price, as an arrow that gives access to the label, plus a link to the product information sheet. German shops call this Energielabel or Energieeffizienzklasse, French shops the étiquette énergie, Dutch shops the energielabel.

This plugin adds an "Energy label" tab to every product. Enter the energy class, upload the label image and the product information sheet, and add the EPREL registration number. The shop then shows a coloured arrow with the class next to the price. A click on the arrow opens the full label in a popup that works with the keyboard.

The arrow is built with CSS (no images), uses the class colour, the class letter in white and the range of classes in black, in the left or right pointing format described in the online display rules. See the official text: [Regulation (EU) 2017/1369](https://eur-lex.europa.eu/eli/reg/2017/1369/oj) and, for example, Annex VIII of [Delegated Regulation (EU) 2019/2013](https://eur-lex.europa.eu/eli/reg_del/2019/2013/oj) (electronic displays). Each product group has its own delegated regulation; check the one for your products. This plugin is a tool, not legal advice, and it does not make a shop compliant by itself.

= Why this one =

* **Follows the online display format.** An arrow in the class colour with the class letter and the class range, next to the price, linking to the label.
* **Accessible popup.** Native dialog: Escape closes it, focus stays inside and returns to the arrow. Without JavaScript the arrow simply opens the label image.
* **Both scales.** The current A to G scale and the older scales (A+++ to D, A++ to E, A+ to F).
* **Lightweight and private.** No external services. The EPREL link is only a link: the plugin never contacts EPREL.
* **Classic and block themes.** Works with the classic product page hooks and with block themes.

= Features =

* Energy label tab on the product edit screen: energy class, scale, label image (media library), product information sheet (PDF from the media library, or a URL), EPREL registration number.
* Coloured arrow next to the price on the product page and in shop and category lists (lists can be switched off).
* The label image opens in an accessible popup.
* "Product information sheet" link (the text can be changed, for example to "Produktdatenblatt").
* Link to the public EPREL page for the registration number you enter.
* Settings: arrow size, direction, lists on or off, link text.
* Works with HPOS and the cart and checkout blocks.

= Pro add-on (optional) =

Everything above is free and stays free. A separate paid add-on adds:

* CSV import and export of label data by SKU.
* Bulk edit of energy class and scale in the Products list.
* A shortcode and a block to place the label anywhere.
* Google Shopping feed fields: the energy efficiency class attributes as custom fields you can map in feed plugins, plus a filter.
* Energy label data in the Product JSON-LD.

[Plainclause EU Energy Label Pro](https://checkout.freemius.com/plugin/49658/plan/87771/) costs from $19/year for one site ($39 for 5, $79 for 25); 30-day money-back guarantee, sold by Freemius, our reseller and merchant of record.

= More from Plainclause =

* [Plainclause EU Withdrawal Button (Widerrufsbutton) & Legal Guarantee Notice](https://wordpress.org/plugins/plainclause-withdrawal-guarantee-notice/): the withdrawal function and legal guarantee notice EU shops need.
* [Plainclause Sequential Order Numbers for WooCommerce](https://wordpress.org/plugins/plainclause-order-numbers/): clean, gap-free order numbers with your own prefix.
* [Plainclause Store Vacation Mode & Holiday Mode for WooCommerce](https://wordpress.org/plugins/plainclause-store-hours-vacation/): pause orders while you are away and reopen on schedule.
* [Plainclause Custom Order Status for WooCommerce](https://wordpress.org/plugins/plainclause-custom-order-status/): your own order statuses with colours, emails and bulk actions.

= For developers =

* Filter `pcel_label_data` changes a product's label data before it is shown.
* Action `pcel_label_saved` fires after a product's label data was saved.
* Function `PCEL_Data::get( $product_id )` returns the label data, `PCEL_Display::html( $product_id )` the markup.

== Installation ==

1. Install and activate the plugin (WooCommerce must be active).
2. Edit a product, open Product data > Energy label and enter the energy class, label image, information sheet and EPREL number.
3. Optional: WooCommerce > EU Energy Label for arrow size, lists and link text.

== Frequently Asked Questions ==

= Where does the arrow appear? =

Next to the price on the product page and, if enabled, in shop and category lists. Block themes and classic themes are both supported.

= Where do I get the label image and the information sheet? =

From the supplier of the product, or from the public EPREL database (search for the product or its registration number). Upload them to the media library and pick them in the product.

= Does the plugin fetch data from EPREL? =

No. It only builds a link to the public EPREL page from the registration number you enter. Nothing is sent to or loaded from EPREL.

= Does it make my shop compliant? =

No. The plugin is a tool for displaying the label as the rules describe. Which rules apply depends on your product group, and the responsibility stays with the seller. Read the official regulations linked above.

= Which scales are supported? =

A to G, and the older A+++ to D, A++ to E and A+ to F scales.

= Does it work with variable products? =

Variations show the label of the parent product.

= What happens if I deactivate the plugin? =

The arrows disappear. The label data stays in your products.

== Screenshots ==

1. The coloured energy class arrow next to the price on a product page.
2. The label opens in an accessible popup.
3. The Energy label tab on the product edit screen.
4. The arrow in the shop list.
5. Settings: arrow size, direction, lists and link text.

== Changelog ==

= 1.0.0 =
* First release.

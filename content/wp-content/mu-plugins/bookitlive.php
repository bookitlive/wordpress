<?php
/*
Plugin Name: bookitlive
Plugin URI: http://www.alliancesoftware.com.au
Description: bookitlive specific
Version: 0.1
Author: terry
*/



/**
 * Retrieve data from bookitlive
 * @param string $url  endpoint to hit on bookitlive site
 * @param array $data  (optional) post data to send through
 */
function bookitlive_api($endpoint, $data = [])
{
	if (!defined('WP_PROXYURL')) return null;

	$ch = curl_init(WP_PROXYURL . '/api' . $endpoint);
	curl_setopt_array($ch, [
		CURLOPT_POST => !empty($data),
		// TOOD: support raw submission?
		CURLOPT_POSTFIELDS => http_build_query($data),
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_HTTPHEADER => [
			'Accept: application/json',
			'X-Requested-With: XMLHttpRequest',
		],
	]);
	$result = curl_exec($ch);
	return json_decode($result);
}



// --- Gravity Forms Hooks ====== ======

// enable use of password field in gravity forms
// allows for provider signup field (password + confirm)
add_filter( 'gform_enable_password_field', '__return_true' );



// enable use of credit card field in gravity forms
// useful for provider signup fields (cc entry)
add_filter( 'gform_enable_credit_card_field', '__return_true' );



// change target of form submission to bookitlive endpoint
add_filter( 'gform_form_tag', 'bookitlive_swap_endpoint', 10, 2 );
function bookitlive_swap_endpoint($form_tag, $form)
{
	if (!defined('WP_PROXYURL')) return $form_tag;

	// swap out /wordpress-folder/page with just /page
	$path = parse_url(site_url(),PHP_URL_PATH);
	$regex = sprintf('# action=(\'|")%s([^"]*)\1#i', preg_quote($path));

	// if form class set to target bookitlive, adjust action url
	if (preg_match('#target-app#i', $form['cssClass'])
		&& preg_match($regex, $form_tag))
	{
		$replace = ' bil-tweak action=$1$2$1';
		$form_tag = preg_replace($regex, $replace, $form_tag);
	}
	// HACK: also use this for displaying a "flash" message
	// only relate to password reset at this point
	if (isset($_GET['reset'])
		&& $_GET['reset'] == 'success')
	{
		$form_tag = sprintf('<div class="success flash-msg">%s</div>%s',
			implode(' ', [
				'A password reset email has been sent to the address entered.',
				'You may need to check your Junk mail (Outlook),',
				'Bulk mail (Yahoo) or Spam (Gmail) folders.',
			]),
			$form_tag
		);
	}
	return $form_tag;
}



// swap various gravity form element names with their parameter name
add_filter( 'gform_field_content', 'bookitlive_swap_field_name', 10, 5 );
function bookitlive_swap_field_name($content, $field, $value, $lead_id, $form_id)
{
	if (!defined('WP_PROXYURL')) return $content;

	// get form. do name replacement if targetting codeigniter
	static $form_target_app_cache = [];
	if (!array_key_exists($form_id, $form_target_app_cache)) {
		$form = GFAPI::get_form($form_id);
		$form_target_app_cache[$form_id] = preg_match('#target-app#i', $form['cssClass']);
	}
	if (!$form_target_app_cache[$form_id]) return $content;

	// if field has a "Parameter Name" value set, swap field name
	$hasInputName = (!empty($field->inputName)
		|| $field instanceof GF_Field_CreditCard
	);
	foreach ($field->inputs ?: [] as $input) {
		$hasInputName |= !empty($input['name']);
	}
	if (!$hasInputName) return $content;

	$regex = '# name=(\'|")input_\d+%s\1#i';
	$replace = ' bil-tweak name=$1%s$1';

	// multiple checkboxes with same name (name suffixed with.#)
	// blanket swap to [] notation
	if ($field instanceof GF_Field_Checkbox) {
		$regex = sprintf($regex, '(\.\d+)?');

		// TODO: how to handle more than 1 checkbox option?
		// bookitlive may have it indexed by [id] or just leave it as []
		// also can't tell if only 1 checkbox whether it's name or name[]
		// for now, going with the simple case
		$suffix = (count($field->choices) > 1) ? '[]' : '';
		$replace = sprintf($replace, esc_attr($field->inputName) . $suffix);

	// password has confirmation field (name suffixed with _2)
	// swap to prefix confirm_
	} elseif ($field instanceof GF_Field_Password) {
		$regex = [
			sprintf($regex, ''),
			sprintf($regex, '_\d+'),
		];
		$replace = [
			sprintf($replace, esc_attr($field->inputName)),
			sprintf($replace, 'confirm_' . esc_attr($field->inputName)),
		];
	// multi-input. loop through input for replacements (name suffixed with .#)
	// swap to sub-input name if set
	} elseif ($field instanceof GF_Field_Name
		|| $field instanceof GF_Field_Address)
	{
		$regexes = $replaces = [];
		foreach ($field->inputs as $input) {
			if (!$input['name']) continue;
			$regexes[] = sprintf($regex, preg_quote(substr($input['id'], strpos($input['id'], '.'))));
			$replaces[] = sprintf($replace, esc_attr($input['name']));
		}
		list($regex, $replace) = [$regexes, $replaces];

	// credit card fields. can't override name
	// HACK: can't override name as prefilled not allowed. hardcode instead
	} elseif ($field instanceof GF_Field_CreditCard) {
		$regexes = $replaces = [];
		foreach ($field->inputs as $input) {
			$name = null;
			switch ($input['label']) {
				case 'Card Number': $name = 'creditcard'; break;
				case 'Security Code': $name = 'cvv'; break;
				// note: also covers expiry year
				case 'Expiration Month': $name = 'expiry[]'; break;
				default: break;
			}
			if (!$name) continue;
			// expiry month/year has extra suffix in id
			$input_id = preg_replace('#^.*(\.\d+).*$#', '$1', $input['id']);
			// expiry month/year has extra [] suffix in name
			$regexes[] = sprintf($regex, preg_quote($input_id).'\[?\]?');
			$replaces[] = sprintf($replace, esc_attr($name));
		}
		list($regex, $replace) = [$regexes, $replaces];

	// everything else is a straight swap
	} else {
		$regex = sprintf($regex, '');
		$replace = sprintf($replace, esc_attr($field->inputName) );
	}

	return preg_replace($regex, $replace, $content);
}


// country selector on pricing page to change locale and update on-page price options
add_action( 'gform_register_init_scripts', 'bookitlive_pricing_update' );
function bookitlive_pricing_update( $form )
{
	if (!defined('WP_PROXYURL')) return;
	if (!preg_match('#pricing-app#i', $form['cssClass'])) return;

	// add on change event against country selector
	foreach ($form['fields'] as $field) {
		if (!($field instanceof GF_Field_Select)) continue;
		if ($field->inputName != 'country') continue;

		$field_id = sprintf('input_%d_%d', $form['id'], $field->id);

		$script = '
(function($){
  $.getJSON("' . WP_PROXYURL . '/api/pricing").done(function(json){
    if (!json.country || !json.price) return;

	var $sel = $("#' . $field_id . '");
    $sel.on("change keyup", function(){
      var val = $(this).val();
      var meta = json.country[val];
      if (!val || !meta || !json.price[meta.currency]) return;
      
      $.ajax("' . WP_PROXYURL . '/switchlocale", {
        type: "POST",
        data: { current_locale: val }
      });

      $(".bk-currency").html(meta.currency + meta.symbol);

      $.each(["lite", "regular", "premium"], function(i, type) {
        var cost = json.price[meta.currency][type].split(meta.separator);
        var $planCol = $(".bk-pricing-list > li:nth-child(" + ++i + ")");
        $(".bk-value", $planCol).html(cost.shift());
        //$("sup", $planCol).html(cost.pop());
      });
    })
    $sel.val($sel.val() || json.locale);
    $sel.change();
  });
})(jQuery);
';
		GFFormDisplay::add_init_script( $form['id'], 'update_pricing', GFFormDisplay::ON_PAGE_RENDER, $script );
		break;	// only add it once
	}
}


// search page ajax callback search
add_action( 'gform_register_init_scripts', 'bookitlive_provider_search' );
function bookitlive_provider_search( $form )
{
	if (!defined('WP_PROXYURL')) return;
	if (!preg_match('#search-app#i', $form['cssClass'])) return;

	// add on change event against country selector
	foreach ($form['fields'] as $field) {
		if (!($field instanceof GF_Field_Text)) continue;
		if ($field->inputName != 'q') continue;
		$field_id = sprintf('input_%d_%d', $form['id'], $field->id);

		$script = '
(function($){
  var $result = $("#results");
  function search(name, page)
  {
    if ($("table", $result).length == 0) {
      $result.html("<div><table><thead></thead><tbody></tbody><tfoot></tfoot></table></div>");
    }
    $result.children("div").prepend("<span class=\"load\"></span>");
    $.getJSON("' . WP_PROXYURL .'/api/business", { name: name, page: page || 1 })
      .done(function(json){
        window["gf_submitting_' . $form['id']. '"] = false;
        $("thead, tbody, tfoot", $result).html("");

        if (json.total == 1 && json.exact) window.location = "' . WP_PROXYURL .'/" + json.exact;
        $("thead", $result).html("<tr><td colspan=\"4\">We found " + (json.total || 0) + " search results for <strong>&quot;" + json.name + "&quot;</strong>.</td></tr>");
        if (!json.name || !json.results || !json.results.length) return;

        var rows = [];
        $.each(json.results, function(i, data){
          var address = [data.address, data.address2, data.suburb + " " + data.postcode].filter(function(curr){ return curr || false; });
          rows.push($("<tr></tr>")
            .append($("<td></td>").append($("<a></a>").html(data.name).attr("href", "' . WP_PROXYURL . '/" + data.url_stem)))
            .append($("<td></td>").append($("<address></address>").html(address.join("<br />")).attr("href", "' . WP_PROXYURL . '")))
            .append($("<td></td>").append(data.service_count ? $("<a class=\"btn small solid red\"></a>").html("book").attr("href", "' . WP_PROXYURL .'/book/" + data.url_stem) : ""))
            .append($("<td></td>").append(data.product_count ? $("<a class=\"btn small solid red\"></a>").html("buy").attr("href", "' . WP_PROXYURL .'/purchase/l/" + data.url_stem) : ""))
          );
        });
        $("tbody", $result).append(rows);
        
        var pagination = [];
        for (i = 1; (i - 1) * json.limit < json.total; ++i) {
          pagination.push($("<a></a>").html(i).attr("href", "#results").data("name", json.name).data("page", i).click(function(){ search($(this).data("name"), $(this).data("page")); }));
        }
        $("tfoot", $result).append($("<tr></tr>").append($("<td></td>").append(pagination)));
      }).always(function () { $(".load").hide(); });
    return false;
  };

  var $fld = $("#'. $field_id .'");
  $fld.parents("form").submit(function(){
    return search($fld.val());
  });
  // only trigger auto-search if value also in address bar
  var auto = $fld.val();
  var rgx = new RegExp("q=" + auto + "(&.*)?$");
  if (auto && rgx.test(window.location.search)) search($fld.val());
})(jQuery);
';
		GFFormDisplay::add_init_script( $form['id'], 'provider_search', GFFormDisplay::ON_PAGE_RENDER, $script );
		break;
	}
}


// inject validation errors submitted via codeigniter
add_filter( 'gform_field_validation', 'bookitlive_codeigniter_validation', 10, 4 );
function bookitlive_codeigniter_validation( $result, $value, $form, $field )
{
	if (!defined('WP_PROXYURL')) return $result;
	if (!preg_match('#target-app#i', $form['cssClass'])) return $result;

	// if no errors submitted for field, clear validation. errors _only_ from bookitlive
	$message = [];

	// compound fields. loop through sub-fields and set values
	if ($field instanceof GF_Field_Name
		|| $field instanceof GF_Field_Address
		|| $field instanceof GF_Field_CreditCard)
	{
		foreach ($field->inputs as $input) {
			$inputName = strcmp($input['label'], 'Card Number')
				? $input['name']
				: 'creditcard';

			if (isset($_POST['bil_errors'], $_POST['bil_errors'][$inputName])) {
				$message[] = $_POST['bil_errors'][$inputName];
			}
		}
	// other field, check & set error against field name
	} elseif (isset($_POST['bil_errors'], $_POST['bil_errors'][$field->inputName])) {
		$message[] = $_POST['bil_errors'][$field->inputName];
	}

	return array_merge($result, [
		'is_valid' => empty($message),
		'message' => implode("<br />\n", $message),
	]);
}


// swap submitted values as defaults
add_filter( 'gform_pre_render', 'bookitlive_prefill_submitted', 20, 4 );
function bookitlive_prefill_submitted( $form )
{
	if (!defined('WP_PROXYURL')) return $form;
	if (!preg_match('#target-app#i', $form['cssClass'])) return $form;

	// don't override anything if form hasn't been submitted
	if (!array_key_exists('gform_unique_id', $_POST)) return $form;

	// swap in default select / entered values
	foreach ($form['fields'] as $field) {

		// skip if we haven't overridden field name
		$hasInputName = !empty($field->inputName);
		foreach ($field->inputs ?: [] as $input) {
			$hasInputName |= !empty($input['name']);
		}
		if (!$hasInputName
			|| $field->enablePasswordInput)
		{
			continue;
		}

		// pre-select option
		if ($field instanceof GF_Field_Checkbox) {
			$value = $_POST[$field->inputName];
			foreach ($field->choices as &$choice) {
				$choice['isSelected'] = is_array($value)
					? in_array($choice['value'], $value)
					: ($value == $choice['value']);
				if ($choice['isSelected']) $field['defaultValue'] = $choice['value'];
			}
		// compound fields. loop through sub-fields and set values
		} elseif ($field instanceof GF_Field_Name
			|| $field instanceof GF_Field_Address)
		{
			foreach ($field->inputs as $i => $input) {
				$value = $_POST[$input['name']];

				if (isset($input['choices'])) {
					foreach ($input['choices'] as $c => $choice) {
						$field->inputs[$i]['choices'][$c]['isSelected'] = is_array($value)
							? in_array($choice['value'], $value)
							: ($value == $choice['value']);
					}
				} else {
					$field->inputs[$i]['defaultValue'] = $value;
				}
			}
		// if value submitted for field, then override "default value"
		} else {
			$field->defaultValue = $_POST[$field->inputName];
		}
	}
	//print_r($form);
	return $form;
}


// text below forgot password page submit button
add_filter( 'gform_submit_button', 'bookitlive_forgotpassword_submit_extra_text', 10, 2 );
function bookitlive_forgotpassword_submit_extra_text( $button, $form )
{
	if (!preg_match('#target-app#i', $form['cssClass'])) return $button;
	if (!preg_match('#value=.+reset#i', $button)) return $button;

	return $button . '<p class="bil-text"><br />If you do not receive your email within a few minutes check your Junk mail (outlook), bulk mail(yahoo) or spam (gmail) folders.</p>';
}


// swap out address country list for bookitlive list
add_filter( 'gform_countries', 'bookitlive_country_options', 10, 4 );
function bookitlive_country_options( $countries )
{
	if (!defined('WP_PROXYURL')) return $countries;

	// grab list of countries from bookitlive pricing endpoint
	$data = bookitlive_api('/pricing');

	// if something goes wrong with the data, fallback to gravity forms set
	if (!isset($data->country)) return $countries;

	// setup country list from bookitlive. track "priority" countries
	$countries = $priority = [];
	foreach ($data->country as $country => $meta) {
		if ($meta->ordering) $priority[] = [$country, $meta->ordering];
		$countries[] = $country;
	}
	// sort priority countries in order
	usort($priority, function($a, $b) {
		return ($b[1] - $a[1]) ?: strcmp($a[0], $b[0]);
	});
	foreach ($priority as &$item) {
		$item = current($item);
	}

	return $priority + $countries;
}


// swap submitted values as defaults
add_filter( 'gform_pre_render', 'bookitlive_dropdown_options', 10, 4 );
function bookitlive_dropdown_options( $form )
{
	if (!defined('WP_PROXYURL')) return $form;
	if (!preg_match('#target-app#i', $form['cssClass'])) return $form;

	// swap in options for country, industry, and timezones
	foreach ($form['fields'] as $field) {
		if ($field->type != 'select') continue;

		if ($field->inputName == 'industryid') {
			// grab list of industries from bookitlive endpoint
			$data = bookitlive_api('/industry');

			$options = [[
				'text' => 'Please select Industry...',
				'value' => null,
			]];
			foreach ($data as $industry) {
				if (!$industry->name) continue;

				$options[] = [
					'text' => $industry->name,
					'value' => $industry->id,
				];
			}

			$temp = array_pop($field->choices);
			$field->choices += $options;
			$field->choices[] = $temp;
		}
	}
	return $form;
}


// prevent auto-fill on inputs
add_action( 'gform_register_init_scripts', function( $form ) {
  $script = '
setTimeout(function(){
  document.querySelectorAll(\'#gform_' . $form['id'] . ' input[type=hidden][data-type-restore]\')
    .forEach(function(i){ i.setAttribute(\'type\', i.getAttribute(\'data-type-restore\')); });
},600);
';
  GFFormDisplay::add_init_script( $form['id'], 'restore_type', GFFormDisplay::ON_PAGE_RENDER, $script );
} );
add_filter( 'gform_field_content', function( $field_tag, $field ) {
  return $field_tag;
  if ( preg_match( '#<input #i', $field_tag ) ) {
    if ( !in_array($field->type, ['password', 'hidden']) ) {
      $field_tag = preg_replace(
        '#\s+type=(\'|")([a-z]+)\1#i',
        ' type=$1hidden$1 data-type-restore=$1$2$1',
        $field_tag
      );
    }
  }
  return $field_tag;
}, 11, 2 );


// listen for auto-complete plugin place selection
add_action( 'gform_register_init_scripts', function( $form ) {
  $api_key = get_option('gfac_api_key');
  if (!$api_key) return;
  if (!defined('WP_PROXYURL')) return;
  $nonce = wp_create_nonce('bil_timezonesearch');

  $script = '
jQuery(document).ready(function($){

  function displayTimezoneIana()
  {
    var $addr = $(this);
    var $form = $addr.parents(\'form[id^=gform_]\');
    var timezone = $(\'input[type=hidden][name=timezone_iana]\', $form).val();

    if ($form.find(\'.bil-tz-display input\', this).length == 0) {
      $(\'.address_country\', $addr).after(
        $(\'<span></span>\')
          .attr({ class: \'bil-tz-display\' })
          .append($(\'<input />\').attr({
            type: \'text\',
            disabled: \'disabled\',
            placeholder: \'Timezone: \'
          }))
      );
    } else {
      $(\'.bil-tz-display\', $form).toggleClass(\'gfield_visibility_hidden\', false);
    }
    $(\'.bil-tz-display input\', $form)
      .attr(\'disabled\', \'disabled\')
      .val(timezone);
  }

  function displayCountry()
  {
    var $form = $(this);
    var $addr = $(\'.address_country\', $form);
    var $fld = $(\'.bil-country-display\', $form);

    if ($fld.length == 0) return;
    $(\'input\', $fld)
        .attr(\'disabled\', \'disabled\')
        .val($(\'select\', $addr).val());
    $fld.toggleClass(\'gfield_visibility_hidden\', false)
    $addr.hide().parents(\'.gfac_autocomplete_addr\').css({ marginBottom: 0 });
  }

  $(\'.gfac_autocomplete_addr\')
    .on(\'bil.gfac.filled\', function(evt, place){

      var point = [place.geometry.location.lat(), place.geometry.location.lng()].join(\',\');
      var $form = $(this).parents(\'form[id^=gform_]\');
      var me = this;
      var $country = $(\'.address_country select\', this);

      if ($country.length && !$country.val()) {
        $.each(place.address_components || [], function(i, component) {
          if ($.inArray(\'country\', component.types) === -1) return;
          var $option = $country.find(\'option\').filter(function() {
            return this.value === component.short_name;
          }).first();
          if ($option.length) {
            var name = $.trim($option.text());
            $option.val(name);
            $country.val(name);
          }
          return false;
        });
        if (!$country.val()) console.warn(\'Unable to match the selected address country.\');
      }

      displayCountry.call($form[0]);

      $.ajax(\'' . WP_PROXYURL . '/api/tzlookup\', {
        dataType: \'json\',
        data: {
          city: $(\'.address_city input\', this).val(),
          state: $(\'.address_state input\', this).val(),
          zip: $(\'.address_zip input\', this).val(),
          country: $(\'.address_country select\', this).val(),
          location: point
        }
      }).done(function(json){
        $(\'input[type=hidden][name=timezone]\', $form).val(json.data.timezone);
        $(\'input[type=hidden][name=timezone_iana]\', $form).val(json.data.timezone_iana);
        displayTimezoneIana.call(me);
      });
    })
    .each(displayTimezoneIana)
    .parents(\'form[id^=gform]\')
      .each(displayCountry);
});
';
  GFFormDisplay::add_init_script( $form['id'], 'google_autocomplete_timezone', GFFormDisplay::ON_PAGE_RENDER, $script );
} );
add_filter( 'gform_field_content', function( $field_tag, $field ) {
  if (!($field instanceof GF_Field_Address)) return $field_tag;
  $field_tag = preg_replace('#\sname=("|\')([a-zA-Z0-9\-_]+)\1#', ' name=$1$2$1 readonly="readonly"', $field_tag);
  return preg_replace('#\sname=(.)address\1 readonly="readonly"#', ' name=$1address$1', $field_tag);
}, 11, 2 );


// listen for country change to swap pre-auth currency
add_action( 'gform_register_init_scripts', function( $form ) {
  if (!defined('WP_PROXYURL')) return;
  $script = '
jQuery(document).ready(function($){
  var pricing;

  function onCountryChange()
  {
    setPreAuthCurrency(pricing[$(this).val()]);
  }
  function setPreAuthCurrency(locale)
  {
    if (typeof(locale) != \'undefined\') {
      var $ele = $(\'.preauth-currency\');
      $ele.html(locale.currency + locale.symbol);
    }
  }

  $(\'.gfac_autocomplete_addr\')
    .on(\'change\', \'.address_country select\', onCountryChange)
    .on(\'bil.gfac.filled\', function(evt, place){
      var $ele = $(\'.address_country select\', this);
      if ($ele.length) onCountryChange.call($ele[0]);
    });

  $.ajax(\'' . WP_PROXYURL . '/api/pricing\', { dataType: \'json\' })
    .done(function(json){
      pricing = json.country;
      setPreAuthCurrency(pricing[json.locale]);
    });
});
';
  GFFormDisplay::add_init_script( $form['id'], 'bookitlive_preauth_currency', GFFormDisplay::ON_PAGE_RENDER, $script );
}, 11, 2 );


// prevent "enter" keypress auto-submitting form
add_action( 'gform_register_init_scripts', function( $form ) {
  if ( !preg_match('#target-app#i', $form['cssClass']) ) return;
  $script = '
jQuery(document).ready(function($){
  $(\'#gform_' . $form['id'] . '\')
    .on(\'keypress\', \'input,select\', function(evt){ return (13 != (evt.which || evt.keyCode)); });
});
';
  GFFormDisplay::add_init_script( $form['id'], 'bookitlive_block_enter_submit', GFFormDisplay::ON_PAGE_RENDER, $script );
}, 11, 2 );



// --- Yoast SEO Hooks ====== ======

// add generated provider sitemap links
add_filter( 'wpseo_sitemap_index', 'bookitlive_provider_sitemap_xml_ref' );

function bookitlive_provider_sitemap_xml_ref()
{
	if (!defined('WP_PROXYURL')) return '';

	return '
		<sitemap>
			<loc>' . WP_PROXYURL . '/provider-sitemap.xml</loc>
			<lastmod>' . date('c') . '</lastmod>
		</sitemap>
	';
}

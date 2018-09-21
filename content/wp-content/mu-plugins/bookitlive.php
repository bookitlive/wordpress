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
				'Your password has been reset and sent to your email.',
				'If you do not receive your email within a few minutes,',
				'please check your Junk mail (Outlook),',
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


// inject validation errors submitted via codeigniter
add_filter( 'gform_field_validation', 'bookitlive_codeigniter_validation', 10, 4 );
function bookitlive_codeigniter_validation( $result, $value, $form, $field )
{
	if (!defined('WP_PROXYURL')) return $result;

	// if no errors submitted for field, clear validation. errors _only_ from bookitlive
	$message = [];

	// compound fields. loop through sub-fields and set values
	if ($field instanceof GF_Field_Name
		|| $field instanceof GF_Field_Address)
	{
		foreach ($field->inputs as $input) {
			$inputName = $input['name'];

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
		if ($field instanceof GF_Field_Checkbox
			|| $field instanceof GF_Field_Select)
		{
			$value = $_POST[$input['inputName']];
			foreach ($field->choices as &$choice) {
				$choice['isSelected'] = is_array($value)
					? in_array($choice['value'], $value)
					: ($value == $choice['value']);
			}

		// compound fields. loop through sub-fields and set values
		} elseif ($field instanceof GF_Field_Name
			|| $field instanceof GF_Field_Address)
		{
			foreach ($field->inputs as &$input) {
				$value = $_POST[$input['name']];

				if (isset($input['choices'])) {
					foreach ($input['choices'] as &$choice) {
						$choice['isSelected'] = is_array($value)
							? in_array($choice['value'], $value)
							: ($value == $choice['value']);
					}
				} else {
					$input['defaultValue'] = $value;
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

	// swap in options for country, industry, and timezones
	foreach ($form['fields'] as $field) {
		if ($field->type != 'select'
			|| !in_array($field->inputName, ['industryid', 'timezone']))
		{
			continue;
		}

		if ($field->inputName == 'industryid') {
			// grab list of industries from bookitlive endpoint
			$data = bookitlive_api('/industry');

			$options = [];
			foreach ($data as $industry) {
				$options[] = [
					'text' => $industry->name,
					'value' => $industry->id,
				];
			}

			$temp = array_pop($field->choices);
			$field->choices += $options;
			$field->choices[] = $temp;

		} elseif ($field->inputName == 'timezone') {
			// grab list of timezones from bookitlive endpoint
			$data = bookitlive_api('/timezone');

			$options = [];
			foreach ($data as $timzone) {
				$options[] = [
					'text' => $timzone->name,
					'value' => $timzone->code,
				];
			}

			$field->choices += $options;
		}
	}
	return $form;
}



// --- Yoast SEO Hooks ====== ======

//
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

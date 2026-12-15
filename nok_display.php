<?php
/**
 * Shared display helpers for claim detail pages.
 *
 * The Next of Kin helpers below deal with the legacy relationship/id fallback.
 * hwc_collected_mpesa_number() returns the M-Pesa number accepted with the
 * collected-data payload, or an empty string when none was supplied.
 */

if (!function_exists('hwc_nok_phone_key')) {
	function hwc_nok_phone_key($value) {
		$digits = preg_replace('/\D/', '', (string) $value);
		if (strlen($digits) > 9) {
			$digits = substr($digits, -9);
		}
		return $digits;
	}
}

if (!function_exists('hwc_nok_kws_lookup')) {
	function hwc_nok_kws_lookup($dbc, $claimId) {
		static $cache = array();

		$cacheKey = (string) $claimId;
		if (array_key_exists($cacheKey, $cache)) {
			return $cache[$cacheKey];
		}

		$cache[$cacheKey] = array('by_phone' => array(), 'by_name' => array());
		$cid = mysqli_real_escape_string($dbc, $cacheKey);

		$tables = array('kws_form_report', 'kws_form_report_return');
		foreach ($tables as $table) {
			$q = @mysqli_query($dbc, "SELECT next_of_kin_data, tel_phone, id_no, relationship_to
				FROM $table WHERE claim_id='$cid' AND id_no<>'' ORDER BY idkws_form_report DESC LIMIT 20");
			if (!$q) {
				continue;
			}
			while ($r = mysqli_fetch_assoc($q)) {
				$id = trim((string) $r['id_no']);
				$rel = trim((string) $r['relationship_to']);
				if ($id === '') {
					continue;
				}
				$phoneKey = hwc_nok_phone_key($r['tel_phone']);
				if ($phoneKey !== '' && !isset($cache[$cacheKey]['by_phone'][$phoneKey])) {
					$cache[$cacheKey]['by_phone'][$phoneKey] = array('id_no' => $id, 'relationship' => $rel);
				}
				$nameKey = strtolower(trim((string) $r['next_of_kin_data']));
				if ($nameKey !== '' && !isset($cache[$cacheKey]['by_name'][$nameKey])) {
					$cache[$cacheKey]['by_name'][$nameKey] = array('id_no' => $id, 'relationship' => $rel);
				}
			}
		}
		return $cache[$cacheKey];
	}
}

if (!function_exists('hwc_nok_display_fields')) {
	function hwc_nok_display_fields($dbc, $claimId, $row) {
		$relationship = trim(
			(string) @$row['relationship'] . ' ' . (string) @$row['relationship_with_claimant']
		);
		$idNo = trim((string) @$row['id_no']);

		if ($relationship === '' || $idNo === '') {
			$kws = hwc_nok_kws_lookup($dbc, $claimId);

			if ($relationship === '') {
				$phoneKey = hwc_nok_phone_key(@$row['Phone_number']);
				$nameKey = strtolower(trim((string) @$row['name']));
				if ($phoneKey !== '' && isset($kws['by_phone'][$phoneKey])) {
					$relationship = $kws['by_phone'][$phoneKey]['relationship'];
				} elseif ($nameKey !== '' && isset($kws['by_name'][$nameKey])) {
					$relationship = $kws['by_name'][$nameKey]['relationship'];
				}
			}

			if ($idNo === '') {
				$phoneKey = hwc_nok_phone_key(@$row['Phone_number']);
				$nameKey = strtolower(trim((string) @$row['name']));
				if ($phoneKey !== '' && isset($kws['by_phone'][$phoneKey])) {
					$idNo = $kws['by_phone'][$phoneKey]['id_no'];
				} elseif ($nameKey !== '' && isset($kws['by_name'][$nameKey])) {
					$idNo = $kws['by_name'][$nameKey]['id_no'];
				}
			}
		}

		return array('relationship' => $relationship, 'id_no' => $idNo);
	}
}

if (!function_exists('hwc_collected_mpesa_number')) {
	function hwc_collected_mpesa_number($dbc, $claimId) {
		static $cache = array();

		$cacheKey = (string) $claimId;
		if (array_key_exists($cacheKey, $cache)) {
			return $cache[$cacheKey];
		}
		$cid = mysqli_real_escape_string($dbc, $cacheKey);
		$q = @mysqli_query($dbc, "SELECT mpesa_number FROM hwc_claim_state WHERE claim_id='$cid' LIMIT 1");
		$row = $q ? mysqli_fetch_assoc($q) : null;
		$cache[$cacheKey] = $row ? trim((string) @$row['mpesa_number']) : '';
		return $cache[$cacheKey];
	}
}

/* ------------------------------------------------------------------------- */
/* Collected-data (Pula / Mavuno VO submission) display helpers                */
/*                                                                             */
/* The full JSON of every accepted field-data submission is retained in        */
/* hwc_inbound_log.payload. These helpers let a detail page render that raw     */
/* payload in an organised way, including fields that are not copied into the   */
/* legacy relational tables (e.g. the human-injury block and its attachments).  */
/* ------------------------------------------------------------------------- */

if (!function_exists('hwc_collected_payload')) {
	function hwc_collected_payload($dbc, $claimId) {
		static $cache = array();

		$cacheKey = (string) $claimId;
		if (array_key_exists($cacheKey, $cache)) {
			return $cache[$cacheKey];
		}
		$cache[$cacheKey] = null;

		$cid = mysqli_real_escape_string($dbc, $cacheKey);

		// Collect every identifier the claim is known by so the inbound log can
		// be matched whether Pula sent the numeric id, the TAS identity or the
		// VO unique_identifier.
		$identities = array($cid, 'TAS' . $cid);
		$qClaim = @mysqli_query($dbc, "SELECT claim_identity, task_id, unique_identifier
			FROM claims WHERE idclaims='$cid' LIMIT 1");
		if ($qClaim && ($claim = mysqli_fetch_assoc($qClaim))) {
			foreach (array('claim_identity', 'task_id', 'unique_identifier') as $col) {
				$value = trim((string) @$claim[$col]);
				if ($value !== '') {
					$identities[] = $value;
				}
			}
		}
		$identities = array_values(array_unique(array_filter($identities, function ($v) {
			return $v !== '';
		})));

		$parts = array();
		foreach ($identities as $identity) {
			$esc = mysqli_real_escape_string($dbc, $identity);
			$parts[] = "claim_identity='$esc'";
			$parts[] = "unique_identifier='$esc'";
		}
		if (empty($parts)) {
			return null;
		}
		$where = implode(' OR ', $parts);

		// Prefer the newest accepted submission; a duplicate carries the same
		// payload, so ORDER BY id DESC is sufficient.
		$q = @mysqli_query($dbc, "SELECT payload FROM hwc_inbound_log
			WHERE endpoint='POST_Field_data' AND ($where)
			ORDER BY (result='accepted') DESC, id DESC LIMIT 1");
		$row = $q ? mysqli_fetch_assoc($q) : null;
		if (!$row || empty($row['payload'])) {
			return null;
		}
		$payload = json_decode($row['payload'], true);
		$cache[$cacheKey] = is_array($payload) ? $payload : null;
		return $cache[$cacheKey];
	}
}

if (!function_exists('hwc_cd_get')) {
	/** Safe dot-notation lookup into a decoded payload. */
	function hwc_cd_get($payload, $path, $default = null) {
		$value = $payload;
		foreach (explode('.', $path) as $segment) {
			if (!is_array($value) || !array_key_exists($segment, $value)) {
				return $default;
			}
			$value = $value[$segment];
		}
		return $value;
	}
}

if (!function_exists('hwc_cd_text')) {
	/**
	 * Turn any payload value into display text: scalars as-is, lists joined with
	 * commas (objects inside a list use their file_name/name when present), null
	 * / empty values fall back to $default (default "N/A").
	 */
	function hwc_cd_text($value, $default = 'N/A') {
		if ($value === null || $value === '') {
			return $default;
		}
		if (is_bool($value)) {
			return $value ? 'Yes' : 'No';
		}
		if (is_array($value)) {
			// A single file descriptor object.
			if (array_key_exists('file_name', $value) || array_key_exists('file_url', $value)) {
				$name = trim((string) @$value['file_name']);
				return $name !== '' ? htmlspecialchars($name, ENT_QUOTES, 'UTF-8') : $default;
			}
			$items = array();
			foreach ($value as $item) {
				if (is_array($item)) {
					$name = trim((string) @$item['file_name']);
					if ($name === '') {
						$name = trim((string) @$item['name']);
					}
					if ($name !== '') {
						$items[] = $name;
					}
				} elseif ($item !== null && $item !== '') {
					$items[] = (string) $item;
				}
			}
			return empty($items) ? $default : htmlspecialchars(implode(', ', $items), ENT_QUOTES, 'UTF-8');
		}
		return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
	}
}

if (!function_exists('hwc_cd_files')) {
	/**
	 * Normalise a payload attachment field into a list of file descriptors.
	 * Accepts a single object, a list of objects, or null.
	 */
	function hwc_cd_files($value) {
		if (!is_array($value) || empty($value)) {
			return array();
		}
		// Single descriptor.
		if (array_key_exists('file_url', $value) || array_key_exists('file_name', $value)) {
			$value = array($value);
		}
		$files = array();
		foreach ($value as $item) {
			if (!is_array($item)) {
				continue;
			}
			$url = trim((string) @$item['file_url']);
			if ($url === '') {
				continue;
			}
			$files[] = array(
				'url'  => $url,
				'name' => trim((string) @$item['file_name']),
				'type' => trim((string) @$item['file_type']),
			);
		}
		return $files;
	}
}

if (!function_exists('hwc_cd_esc')) {
	function hwc_cd_esc($value) {
		return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
	}
}

if (!function_exists('hwc_cd_file_card')) {
	/** Render one attachment as a clickable gallery card with a type thumbnail. */
	function hwc_cd_file_card($file, $label) {
		$url  = @$file['url'];
		$name = @$file['name'];
		$type = strtolower((string) @$file['type']);
		$ext  = strtolower(pathinfo((string) $name, PATHINFO_EXTENSION));

		if ($ext === 'jpg' || $ext === 'jpeg' || $ext === 'png' || $ext === 'gif' || $ext === 'webp' || strpos($type, 'image') !== false) {
			$thumb = '<img src="' . hwc_cd_esc($url) . '" alt="' . hwc_cd_esc($name) . '" onerror="this.src=\'images/unknown.png\'">';
		} elseif ($ext === 'mp4' || $ext === 'mov' || $ext === 'webm' || strpos($type, 'video') !== false) {
			$thumb = '<img src="images/video.png" alt="Video">';
		} elseif ($ext === 'pdf' || strpos($type, 'pdf') !== false) {
			$thumb = '<img src="images/pdf.png" alt="PDF" style="height:100px;width:auto;">';
		} elseif ($ext === 'doc' || $ext === 'docx') {
			$thumb = '<img src="images/word.png" alt="Document" style="height:100px;width:auto;">';
		} else {
			$thumb = '<img src="images/unknown.png" alt="File">';
		}

		echo '<a target="_blank" rel="noopener" href="' . hwc_cd_esc($url) . '" title="' . hwc_cd_esc($name) . '">'
			. '<div class="gallery">' . $thumb
			. '<div class="desc">' . hwc_cd_esc($label !== '' ? $label : $name) . '</div>'
			. '</div></a>';
	}
}

if (!function_exists('hwc_render_collected_data')) {
	/**
	 * Render the full collected-data (Pula VO) payload as an organised set of
	 * sections. Only sections that carry data are shown. Every value is escaped
	 * and null-safe.
	 */
	function hwc_render_collected_data($payload) {
		if (!is_array($payload) || empty($payload)) {
			return;
		}

		// Each section: heading => array of array(label, value).
		$sections = array();

		$sections['Claim & Claimant'] = array(
			array('Claim Reference No.', hwc_cd_text(hwc_cd_get($payload, 'claim_reference_number'))),
			array('Claim Identity', hwc_cd_text(hwc_cd_get($payload, 'claim_identity'))),
			array('Type of Claim', hwc_cd_text(hwc_cd_get($payload, 'type_of_claim'))),
			array('Source of Data', hwc_cd_text(hwc_cd_get($payload, 'source_of_data'))),
			array('Amount', hwc_cd_text(hwc_cd_get($payload, 'amount')) !== 'N/A'
				? hwc_cd_text(hwc_cd_get($payload, 'amount_currency', '')) . ' ' . number_format((float) hwc_cd_get($payload, 'amount', 0), 2)
				: 'N/A'),
			array('Claimant Name', hwc_cd_text(hwc_cd_get($payload, 'claimant_name'))),
			array('Claimant ID No.', hwc_cd_text(hwc_cd_get($payload, 'claimant_id'))),
			array('Gender', hwc_cd_text(hwc_cd_get($payload, 'claimant_gender'))),
			array('Occupation', hwc_cd_text(hwc_cd_get($payload, 'claimant_occupation'))),
			array('Telephone', hwc_cd_text(hwc_cd_get($payload, 'claimant_telephone'))),
			array('Constituency', hwc_cd_text(hwc_cd_get($payload, 'constituency'))),
			array('Location', hwc_cd_text(hwc_cd_get($payload, 'claimant_location'))),
			array('Landmark', hwc_cd_text(hwc_cd_get($payload, 'claimant_location_landmark'))),
			array('GPS Location', hwc_cd_text(hwc_cd_get($payload, 'claimant_gps_location'))),
			array('Date & Time of Incident', hwc_cd_text(hwc_cd_get($payload, 'date_and_time_of_incident_occurrence'))),
			array('Verification Status', hwc_cd_text(hwc_cd_get($payload, 'verification_status'))),
			array('Verification Comment', hwc_cd_text(hwc_cd_get($payload, 'verification_comment'))),
		);

		$sections['CVO Details'] = array(
			array('CVO Name', hwc_cd_text(hwc_cd_get($payload, 'cvo_name'))),
			array('CVO ID No.', hwc_cd_text(hwc_cd_get($payload, 'cvo_id_no'))),
			array('CVO Phone Number', hwc_cd_text(hwc_cd_get($payload, 'cvo_phone_number'))),
		);

		$sections['KWS Officer Details'] = array(
			array('Name', hwc_cd_text(hwc_cd_get($payload, 'kws_officer_details.name'))),
			array('Designation', hwc_cd_text(hwc_cd_get($payload, 'kws_officer_details.designation'))),
			array('Station', hwc_cd_text(hwc_cd_get($payload, 'kws_officer_details.station'))),
			array('OB Number', hwc_cd_text(hwc_cd_get($payload, 'kws_officer_details.ob_number'))),
			array('Force Number', hwc_cd_text(hwc_cd_get($payload, 'kws_officer_details.force_number'))),
			array('Phone Number', hwc_cd_text(hwc_cd_get($payload, 'kws_officer_details.phone_number'))),
			array('Report', hwc_cd_text(hwc_cd_get($payload, 'kws_officer_details.report'))),
		);

		$nextOfKin = hwc_cd_get($payload, 'next_of_kin_details');
		$nokRows = array(
			array('Name', hwc_cd_text(hwc_cd_get($nextOfKin, 'name'))),
			array('ID Number', hwc_cd_text(hwc_cd_get($nextOfKin, 'id_number'))),
			array('Relationship', hwc_cd_text(hwc_cd_get($nextOfKin, 'relationship_with_claimant'))),
			array('Gender', hwc_cd_text(hwc_cd_get($nextOfKin, 'gender'))),
			array('Address', hwc_cd_text(hwc_cd_get($nextOfKin, 'address'))),
			array('Occupation', hwc_cd_text(hwc_cd_get($nextOfKin, 'occupation'))),
			array('Phone Number', hwc_cd_text(hwc_cd_get($nextOfKin, 'phone_number'))),
		);
		$sections['Next of Kin (as collected)'] = $nokRows;

		$injury = hwc_cd_get($payload, 'human_injury_details');
		if (is_array($injury) && !empty($injury)) {
			$sections['Human Injury Details'] = array(
				array('Station', hwc_cd_text(hwc_cd_get($injury, 'station'))),
				array('County', hwc_cd_text(hwc_cd_get($injury, 'claimant_county'))),
				array('Sub-location', hwc_cd_text(hwc_cd_get($injury, 'claimant_sublocation'))),
				array('Ward', hwc_cd_text(hwc_cd_get($injury, 'claimant_ward'))),
				array('Chief', hwc_cd_text(hwc_cd_get($injury, 'claimant_chief'))),
				array('Assistant Chief', hwc_cd_text(hwc_cd_get($injury, 'claimant_assistant_chief'))),
				array('Nature of Injury', hwc_cd_text(hwc_cd_get($injury, 'nature_of_injury'))),
				array('Animal Responsible', hwc_cd_text(hwc_cd_get($injury, 'animal_responsible'))),
				array('Injured is Minor', hwc_cd_text(hwc_cd_get($injury, 'injured_is_minor'))),
				array('Minor Age', hwc_cd_text(hwc_cd_get($injury, 'injured_age_minor'))),
				array('Relationship (minor)', hwc_cd_text(hwc_cd_get($injury, 'next_of_kin_relationship_minor'))),
				array('Medical Report Present', hwc_cd_text(hwc_cd_get($injury, 'medical_report_present'))),
				array('Circumstances of Incident', nl2br(hwc_cd_text(hwc_cd_get($injury, 'circumstances_of_incident', '')))),
			);
		}

		$payments = hwc_cd_get($payload, 'payments_details');
		if (is_array($payments) && !empty($payments)) {
			if (array_key_exists('bank_name', $payments)) {
				$payments = array($payments);
			}
			$bankRows = array();
			$i = 0;
			foreach ($payments as $bank) {
				if (!is_array($bank)) {
					continue;
				}
				$i++;
				$prefix = count($payments) > 1 ? '#' . $i . ' ' : '';
				$bankRows[] = array($prefix . 'Bank Name', hwc_cd_text(hwc_cd_get($bank, 'bank_name')));
				$bankRows[] = array($prefix . 'Branch', hwc_cd_text(hwc_cd_get($bank, 'branch_name')));
				$bankRows[] = array($prefix . 'Account Name', hwc_cd_text(hwc_cd_get($bank, 'account_name')));
				$bankRows[] = array($prefix . 'Account Number', hwc_cd_text(hwc_cd_get($bank, 'account_number')));
				$bankRows[] = array($prefix . 'Swift Code', hwc_cd_text(hwc_cd_get($bank, 'swift_code')));
			}
			$bankRows[] = array('Mpesa Number', hwc_cd_text(hwc_cd_get($payload, 'mpesa_number')));
			$sections['Payment Details (as collected)'] = $bankRows;
		}

		// Drop sections where every value is N/A so the panel stays tidy.
		$active = array();
		foreach ($sections as $heading => $rows) {
			$hasData = false;
			foreach ($rows as $row) {
				if ($row[1] !== 'N/A' && $row[1] !== '') {
					$hasData = true;
					break;
				}
			}
			if ($hasData) {
				$active[$heading] = $rows;
			}
		}
		if (empty($active)) {
			return;
		}

		// Attachment groups, labelled for display.
		$attachments = array();
		if (is_array($injury)) {
			$attachments['Injured Photo']          = hwc_cd_files(hwc_cd_get($injury, 'injured_photo'));
			$attachments['Injury Photo 1']         = hwc_cd_files(hwc_cd_get($injury, 'injury_photo_1'));
			$attachments['Injury Photo 2']         = hwc_cd_files(hwc_cd_get($injury, 'injury_photo_2'));
			$attachments['Minor ID Photo']         = hwc_cd_files(hwc_cd_get($injury, 'minor_id_photo'));
			$attachments['Medical Report']         = hwc_cd_files(hwc_cd_get($injury, 'medical_report_photo'));
			$attachments['Claimant Testimony']     = hwc_cd_files(hwc_cd_get($injury, 'claimant_testimony_video'));
		}
		$attachments['NOK ID (front)']     = hwc_cd_files(hwc_cd_get($nextOfKin, 'copy_of_id_card_front_side'));
		$attachments['NOK ID (back)']      = hwc_cd_files(hwc_cd_get($nextOfKin, 'copy_of_id_card_back_side'));
		$attachments['Claimant ID (front)'] = hwc_cd_files(hwc_cd_get($payload, 'claimant_copy_of_id_card_front_side'));
		$attachments['Claimant ID (back)']  = hwc_cd_files(hwc_cd_get($payload, 'claimant_copy_of_id_card_back_side'));
		$attachments['Verification Report'] = hwc_cd_files(hwc_cd_get($payload, 'verification_reports'));

		$hasAttachments = false;
		foreach ($attachments as $files) {
			if (!empty($files)) {
				$hasAttachments = true;
				break;
			}
		}
		?>
<div class="hpanel forum-box">
    <div class="panel-heading">
        <span class="f"><i class="fa fa-database"></i> Collected Data (Pula VO Submission)</span>
    </div>
    <div class="panel-body">
        <?php foreach ($active as $heading => $rows): ?>
        <div class="row">
            <div class="col-sm-12"><h5><u><?php echo hwc_cd_esc($heading); ?></u></h5></div>
            <?php foreach ($rows as $row): ?>
            <div class="col-sm-3">
                <div class="project-label"><?php echo hwc_cd_esc($row[0]); ?></div>
                <small><?php echo $row[1]; ?></small>
            </div>
            <?php endforeach; ?>
        </div>
        <br>
        <?php endforeach; ?>

        <?php if ($hasAttachments): ?>
        <div class="row">
            <div class="col-sm-12"><h5><u>Supporting Attachments</u></h5></div>
            <?php foreach ($attachments as $label => $files): ?>
                <?php foreach ($files as $file): ?>
                    <?php hwc_cd_file_card($file, $label); ?>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>
        <div style="clear:both;"></div>
        <?php endif; ?>
    </div>
</div>
<?php
	}
}

if (!function_exists('hwc_cd_first')) {
	/** Return the first non-empty value among several dot paths (escaped). */
	function hwc_cd_first($payload, $paths, $default = 'N/A') {
		foreach ((array) $paths as $path) {
			$value = hwc_cd_get($payload, $path);
			if (is_array($value)) {
				if (empty($value)) { continue; }
			} elseif ($value === null || $value === '') {
				continue;
			}
			return hwc_cd_text($value, $default);
		}
		return $default;
	}
}

if (!function_exists('hwc_cd_legacy_or')) {
	/**
	 * Display value for a field that already exists on the page: the legacy DB
	 * value wins; only when it is empty/N-A do we fall back to the collected
	 * payload. This prevents the same detail being shown twice.
	 */
	function hwc_cd_legacy_or($legacy, $payload, $paths, $default = 'N/A') {
		$legacy = trim((string) $legacy);
		if ($legacy !== '' && strcasecmp($legacy, 'N/A') !== 0) {
			return htmlspecialchars($legacy, ENT_QUOTES, 'UTF-8');
		}
		return hwc_cd_first($payload, $paths, $default);
	}
}

if (!function_exists('hwc_cd_files_group_html')) {
	/**
	 * Render several attachment paths as cards in ONE flex row.
	 * $items: array of array(path, label).
	 */
	function hwc_cd_files_group_html($payload, $items) {
		$cards = '';
		foreach ($items as $item) {
			$files = hwc_cd_files(hwc_cd_get($payload, $item[0]));
			foreach ($files as $file) {
				ob_start();
				hwc_cd_file_card($file, $item[1]);
				$cards .= ob_get_clean();
			}
		}
		if ($cards === '') {
			return;
		}
		echo '<div class="cd-gallery-row">' . $cards . '</div>';
	}
}

if (!function_exists('hwc_cd_files_html')) {
	/** Render all attachments at a payload path as gallery cards in a flex row. */
	function hwc_cd_files_html($payload, $path, $label) {
		hwc_cd_files_group_html($payload, array(array($path, $label)));
	}
}

if (!function_exists('hwc_render_injury_details')) {
	/**
	 * Render the collected Human Injury Details as its own panel. Used when the
	 * legacy "PARTICULARS OF INJURY" table has no row to merge into.
	 */
	function hwc_render_injury_details($injury) {
		if (!is_array($injury) || empty($injury)) {
			return;
		}
		$rows = array(
			array('Station', hwc_cd_get($injury, 'station')),
			array('County', hwc_cd_get($injury, 'claimant_county')),
			array('Sub-location', hwc_cd_get($injury, 'claimant_sublocation')),
			array('Ward', hwc_cd_get($injury, 'claimant_ward')),
			array('Chief', hwc_cd_get($injury, 'claimant_chief')),
			array('Assistant Chief', hwc_cd_get($injury, 'claimant_assistant_chief')),
			array('Nature of Injury', hwc_cd_get($injury, 'nature_of_injury')),
			array('Animal Responsible', hwc_cd_get($injury, 'animal_responsible')),
			array('Injured is Minor', hwc_cd_get($injury, 'injured_is_minor')),
			array('Minor Age', hwc_cd_get($injury, 'injured_age_minor')),
			array('Relationship (minor)', hwc_cd_get($injury, 'next_of_kin_relationship_minor')),
			array('Medical Report Present', hwc_cd_get($injury, 'medical_report_present')),
		);
		$circumstances = hwc_cd_text(hwc_cd_get($injury, 'circumstances_of_incident', ''));

		$gallery = array(
			'Injured Photo'      => hwc_cd_files(hwc_cd_get($injury, 'injured_photo')),
			'Injury Photo 1'     => hwc_cd_files(hwc_cd_get($injury, 'injury_photo_1')),
			'Injury Photo 2'     => hwc_cd_files(hwc_cd_get($injury, 'injury_photo_2')),
			'Minor ID Photo'     => hwc_cd_files(hwc_cd_get($injury, 'minor_id_photo')),
			'Medical Report'     => hwc_cd_files(hwc_cd_get($injury, 'medical_report_photo')),
			'Claimant Testimony' => hwc_cd_files(hwc_cd_get($injury, 'claimant_testimony_video')),
		);
		$hasGallery = false;
		foreach ($gallery as $files) {
			if (!empty($files)) { $hasGallery = true; break; }
		}
		?>
<div class="hpanel forum-box">
    <div class="panel-heading">
        <span class="f"><i class="fa fa-heartbeat"></i> Human Injury Details</span>
    </div>
    <div class="panel-body">
        <div class="row">
            <?php foreach ($rows as $row): ?>
            <div class="col-sm-3">
                <div class="project-label"><?php echo hwc_cd_esc($row[0]); ?></div>
                <small><?php echo hwc_cd_text($row[1]); ?></small>
            </div>
            <?php endforeach; ?>
            <?php if ($circumstances !== '' && $circumstances !== 'N/A'): ?>
            <div class="col-sm-12">
                <div class="project-label">Circumstances of Incident</div>
                <small><?php echo nl2br($circumstances); ?></small>
            </div>
            <?php endif; ?>
        </div>
        <?php if ($hasGallery): ?>
        <div class="row">
            <div class="col-sm-12"><h5><u>Supporting Attachments</u></h5></div>
            <div class="col-sm-12">
                <div class="cd-gallery-row">
                    <?php foreach ($gallery as $label => $files): ?>
                        <?php foreach ($files as $file): ?>
                            <?php hwc_cd_file_card($file, $label); ?>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php
	}
}

if (!function_exists('hwc_render_death_details')) {
	/**
	 * Render the collected Human Death Details as its own panel. Used when the
	 * legacy death particulars have no matching row to merge into.
	 */
	function hwc_render_death_details($death) {
		if (!is_array($death) || empty($death)) {
			return;
		}
		$rows = array(
			array('Station', hwc_cd_get($death, 'station')),
			array('County', hwc_cd_get($death, 'claimant_county')),
			array('Sub-location', hwc_cd_get($death, 'claimant_sublocation')),
			array('Ward', hwc_cd_get($death, 'claimant_ward')),
			array('Chief', hwc_cd_get($death, 'claimant_chief')),
			array('Assistant Chief', hwc_cd_get($death, 'claimant_assistant_chief')),
			array('Deceased Age', hwc_cd_get($death, 'deceased_age')),
			array('Deceased is Minor', hwc_cd_get($death, 'deceased_is_minor')),
			array('Animal Responsible', hwc_cd_get($death, 'animal_responsible')),
		);
		$circumstances = hwc_cd_text(hwc_cd_get($death, 'circumstances_of_incident', ''));

		$gallery = array(
			'Scene Photo 1'         => hwc_cd_files(hwc_cd_get($death, 'scene_photo_1')),
			'Scene Photo 2'         => hwc_cd_files(hwc_cd_get($death, 'scene_photo_2')),
			'Next of Kin Testimony' => hwc_cd_files(hwc_cd_get($death, 'next_of_kin_testimony_video')),
		);
		$hasGallery = false;
		foreach ($gallery as $files) {
			if (!empty($files)) { $hasGallery = true; break; }
		}
		?>
<div class="hpanel forum-box">
    <div class="panel-heading">
        <span class="f"><i class="fa fa-heartbeat"></i> Human Death Details</span>
    </div>
    <div class="panel-body">
        <div class="row">
            <?php foreach ($rows as $row): ?>
            <div class="col-sm-3">
                <div class="project-label"><?php echo hwc_cd_esc($row[0]); ?></div>
                <small><?php echo hwc_cd_text($row[1]); ?></small>
            </div>
            <?php endforeach; ?>
            <?php if ($circumstances !== '' && $circumstances !== 'N/A'): ?>
            <div class="col-sm-12">
                <div class="project-label">Circumstances of Incident</div>
                <small><?php echo nl2br($circumstances); ?></small>
            </div>
            <?php endif; ?>
        </div>
        <?php if ($hasGallery): ?>
        <div class="row">
            <div class="col-sm-12"><h5><u>Supporting Attachments</u></h5></div>
            <div class="col-sm-12">
                <div class="cd-gallery-row">
                    <?php foreach ($gallery as $label => $files): ?>
                        <?php foreach ($files as $file): ?>
                            <?php hwc_cd_file_card($file, $label); ?>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php
	}
}

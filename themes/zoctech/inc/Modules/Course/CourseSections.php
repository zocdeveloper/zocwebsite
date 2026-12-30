<?php
/**
 * Course page sections from course data.
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

namespace Zoctech\Theme\Modules\Course;

/**
 * Class CourseSections
 *
 * Turns course data (sections → fields, the shape of zoctech-core's Course\Schema) into the ZOC course page markup,
 * styled by `src/css/shared/_zoc-page.scss`. Used by the "PMP Course Page" pattern (with CourseSample data, each section
 * wrapped in a Group block) and by the `zoctech/course-page` block on single courses (data from the course's fields).
 *
 * A section with no content is left out, and the tab bar lists only the sections that are there.
 *
 * @since 1.1.124
 */
final class CourseSections {

	/**
	 * Tab bar labels, by section anchor (the defaults; the editor's "Tab bar" section can change each one).
	 */
	private const TABS = [
		'overview'        => 'Program Overview',
		'eligibility'     => 'Eligibility Criteria',
		'curriculum'      => 'Curriculum',
		'benefits'        => 'Course Benefits',
		'market-insights' => 'Market Insights',
		'course-insights' => 'Course Insights',
		'testimonials'    => 'Testimonials',
		'faq'             => 'FAQ',
	];

	/**
	 * Framework ring icons: 24px stroke icons drawn in currentColor (key => SVG body).
	 */
	private const ICONS = [
		'cap'       => '<path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>',
		'layers'    => '<path d="M12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83z"/><path d="M2 12a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 12"/><path d="M2 17a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 17"/>',
		'people'    => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><path d="M16 3.128a4 4 0 0 1 0 7.744"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/>',
		'settings'  => '<path d="M9.671 4.136a2.34 2.34 0 0 1 4.659 0 2.34 2.34 0 0 0 3.319 1.915 2.34 2.34 0 0 1 2.33 4.033 2.34 2.34 0 0 0 0 3.831 2.34 2.34 0 0 1-2.33 4.033 2.34 2.34 0 0 0-3.319 1.915 2.34 2.34 0 0 1-4.659 0 2.34 2.34 0 0 0-3.32-1.915 2.34 2.34 0 0 1-2.33-4.033 2.34 2.34 0 0 0 0-3.831A2.34 2.34 0 0 1 6.35 6.051a2.34 2.34 0 0 0 3.319-1.915"/><circle cx="12" cy="12" r="3"/>',
		'earth'     => '<path d="M21.54 15H17a2 2 0 0 0-2 2v4.54"/><path d="M7 3.34V5a3 3 0 0 0 3 3a2 2 0 0 1 2 2c0 1.1.9 2 2 2a2 2 0 0 0 2-2c0-1.1.9-2 2-2h3.17"/><path d="M11 21.95V18a2 2 0 0 0-2-2a2 2 0 0 1-2-2v-1a2 2 0 0 0-2-2H2.05"/><circle cx="12" cy="12" r="10"/>',
		'rocket'    => '<path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09"/><path d="M9 12a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.4 22.4 0 0 1-4 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 .05 5 .05"/>',
		'chart'     => '<path d="M3 3v18h18"/><path d="M7 17v-4M11 17v-7"/><circle cx="16.5" cy="8.5" r="3.5"/><path d="m21 13-2-2"/>',
		'mic'       => '<rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 10a7 7 0 0 0 14 0M12 17v5M8 22h8"/>',
		'check'     => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
		'coin'      => '<circle cx="14" cy="12" r="8"/><path d="M16.5 9.2c-.6-.7-1.5-1-2.5-1-1.4 0-2.5.7-2.5 1.8 0 2.4 5 1.2 5 3.6 0 1.1-1.1 1.8-2.5 1.8-1 0-2-.4-2.6-1.1M14 6.5v1.7M14 15.8v1.7M1 9h3M1 12h2M1 15h3"/>',
		'megaphone' => '<path d="m3 11 15-6v14L3 13v-2Z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
		'target'    => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
		'wrench'    => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.106-3.105c.32-.322.863-.22.983.218a6 6 0 0 1-8.259 7.057l-7.91 7.91a1 1 0 0 1-2.999-3l7.91-7.91a6 6 0 0 1 7.057-8.259c.438.12.54.662.219.984z"/>',
		'handshake' => '<path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/>',
		'dollar'    => '<path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/>',
		'repeat'    => '<path d="m2 9 3-3 3 3"/><path d="M13 18H7a2 2 0 0 1-2-2V6"/><path d="m22 15-3 3-3-3"/><path d="M11 6h6a2 2 0 0 1 2 2v10"/>',
		'clipboard' => '<rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
	];

	/**
	 * Tags a rich text field may print (the plugin's Fields::RICH_TAGS): bold, italic, links and line breaks.
	 */
	private const RICH_TAGS = [
		'strong' => [],
		'b'      => [],
		'em'     => [],
		'i'      => [],
		'br'     => [],
		'a'      => [
			'href'   => true,
			'target' => true,
			'rel'    => true,
		],
	];

	/**
	 * Course data.
	 *
	 * @var array<string, array<string, mixed>>
	 */
	private array $d;

	/**
	 * Constructor.
	 *
	 * @param array<string, array<string, mixed>> $data    Course data.
	 * @param array<string, mixed>                $context `title` (fallback hero heading), `courses` (enquiry form
	 *                                                     options) and `current` (the option to preselect).
	 */
	public function __construct( array $data, private array $context = [] ) {
		$this->d = $data;
	}

	/**
	 * The page's sections in order: tag, anchor, class (after `zoc-page`) and inner HTML.
	 *
	 * @since 1.1.124
	 *
	 * @return array<int, array{tag: string, anchor: string, class: string, html: string}>
	 */
	public function sections(): array {
		$parts = [
			[ 'section', 'top', 'zoc-hero', $this->hero() ],
			[ 'nav', '', 'zoc-tabs', '' ],
			[ 'section', 'overview', 'zoc-overview', $this->overview() ],
			[ 'section', '', 'zoc-fee', $this->fee() ],
			[ 'section', 'eligibility', 'zoc-elig', $this->eligibility() ],
			[ 'section', 'curriculum', 'zoc-curr', $this->curriculum() ],
			[ 'section', 'benefits', 'zoc-benefits', $this->benefits() ],
			[ 'section', 'programs', 'zoc-related', $this->related() ],
			[ 'section', 'market-insights', 'zoc-snap', $this->snapshot() ],
			[ 'section', 'course-insights', 'zoc-learn', $this->learn() ],
			[ 'section', 'testimonials', 'zoc-testi', $this->testimonials() ],
			[ 'section', 'about', 'zoc-about', $this->about() ],
			[ 'section', 'framework', 'zoc-fw', $this->framework() ],
			[ 'section', '', 'zoc-blogs', $this->blogs() ],
			[ 'section', 'faq', 'zoc-faq', $this->faq() ],
			[ 'div', '', 'zoc-popwrap', $this->popup() ],
		];

		$parts   = array_values( array_filter( $parts, static fn ( array $p ): bool => 'zoc-tabs' === $p[2] || '' !== $p[3] ) );
		$anchors = array_column( $parts, 1 );

		$sections = [];

		foreach ( $parts as [ $tag, $anchor, $class, $html ] ) {
			if ( 'zoc-tabs' === $class ) {
				$html = $this->tabs( $anchors );

				if ( '' === $html ) {
					continue;
				}
			}

			$sections[] = [
				'tag'    => $tag,
				'anchor' => $anchor,
				'class'  => $class,
				'html'   => $html,
			];
		}

		return $sections;
	}

	/**
	 * The whole page as plain HTML (for the course block).
	 *
	 * @since 1.1.124
	 */
	public function render(): string {
		$out = '';

		foreach ( $this->sections() as $s ) {
			$out .= sprintf(
				"<%1\$s%2\$s class=\"wp-block-group alignfull zoc-page %3\$s\">\n%4\$s</%1\$s>\n",
				$s['tag'],
				'' !== $s['anchor'] ? ' id="' . esc_attr( $s['anchor'] ) . '"' : '',
				esc_attr( $s['class'] ),
				$s['html']
			);
		}

		return $out;
	}

	/**
	 * The whole page as block markup (for the pattern): each section a full-width Group holding a Custom HTML block.
	 *
	 * @since 1.1.124
	 */
	public function blocks(): string {
		$out = '';

		foreach ( $this->sections() as $s ) {
			$attrs = [
				'tagName'   => $s['tag'],
				'align'     => 'full',
				'anchor'    => $s['anchor'],
				'className' => 'zoc-page ' . $s['class'],
				'layout'    => [ 'type' => 'default' ],
			];

			if ( '' === $s['anchor'] ) {
				unset( $attrs['anchor'] );
			}

			$out .= sprintf(
				"<!-- wp:group %1\$s -->\n<%2\$s%3\$s class=\"wp-block-group alignfull zoc-page %4\$s\"><!-- wp:html -->\n%5\$s<!-- /wp:html --></%2\$s>\n<!-- /wp:group -->\n\n",
				wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ),
				$s['tag'],
				'' !== $s['anchor'] ? ' id="' . esc_attr( $s['anchor'] ) . '"' : '',
				esc_attr( $s['class'] ),
				$s['html']
			);
		}

		return $out;
	}

	// ---- Sections ---------------------------------------------------------------------------------------------------

	/**
	 * Hero.
	 */
	private function hero(): string {
		$h     = $this->d['hero'] ?? [];
		$title = $this->s( $h, 'title' );
		$title = '' !== $title ? $title : (string) ( $this->context['title'] ?? '' );

		$html = '';

		if ( $this->s( $h, 'bg' ) ) {
			$html .= $this->img( $h['bg'], '', 1440, 625, 'zoc-hero__bg', 'fetchpriority="high"', false );
		}

		$html .= '<div class="zoc-hero__inner">' . "\n";

		if ( $this->s( $h, 'enrolled' ) || $this->s( $h, 'rating' ) ) {
			$html .= '<div class="zoc-hero__proof">';
			if ( $this->s( $h, 'enrolled' ) ) {
				$faces = '';
				foreach ( [ 'face-1.webp', 'face-2.webp', 'face-3.webp' ] as $face ) {
					$faces .= $this->img( $this->theme_img( $face ), '', 30, 30, '', '', false );
				}
				$html .= '<p class="zoc-hero__enrolled"><span class="zoc-hero__faces" aria-hidden="true">' . $faces . '</span>' . esc_html( $h['enrolled'] ) . '</p>';
			}
			if ( $this->s( $h, 'rating' ) ) {
				$html .= '<p class="zoc-hero__rating">' . $this->img( $this->theme_img( 'google-g.webp' ), 'Google', 32, 32, 'zoc-hero__google', '', false ) . esc_html( $h['rating'] ) . '</p>';
			}
			$html .= "</div>\n";
		}

		$html .= '<h1 class="zoc-hero__title">' . esc_html( $title ) . "</h1>\n";
		$html .= $this->p( 'zoc-hero__lead', $this->s( $h, 'lead' ) );
		$html .= $this->ul( 'zoc-hero__checks', $this->list( $h, 'checks' ) );

		$ctas = '';
		if ( $this->s( $h, 'advisor_label' ) ) {
			$ctas .= '<a class="zoc-btn zoc-btn--advisor" href="#enquire">' . esc_html( $h['advisor_label'] ) . '</a>';
		}
		if ( $this->s( $h, 'brochure_label' ) && $this->s( $h, 'brochure_url' ) ) {
			$ctas .= '<a class="zoc-btn zoc-btn--brochure" href="' . esc_url( $h['brochure_url'] ) . '">' . esc_html( $h['brochure_label'] ) . '</a>';
		}
		if ( $this->s( $h, 'team_label' ) ) {
			$team  = $this->s( $h, 'team_url' ) ? $h['team_url'] : '#enquire';
			$ctas .= '<p class="zoc-hero__team">' . ( $this->s( $h, 'team_text' ) ? esc_html( $h['team_text'] ) . ' ' : '' )
				. '<a href="' . esc_url( $team ) . '">' . esc_html( $h['team_label'] ) . '</a></p>';
		}
		if ( '' !== $ctas ) {
			$html .= '<div class="zoc-hero__ctas">' . $ctas . "</div>\n";
		}

		if ( $this->s( $h, 'leaders' ) ) {
			$html .= '<p class="zoc-hero__leaders">' . $this->img( $this->theme_img( 'hero-leaders.webp' ), '', 226, 62 ) . '<strong>' . esc_html( $h['leaders'] ) . '</strong> ' . esc_html( $this->s( $h, 'leaders_label' ) ) . "</p>\n";
		}

		$html .= "</div>\n";

		if ( $this->s( $h, 'bodies' ) || $this->s( $h, 'bodies_image' ) ) {
			$html .= '<div class="zoc-hero__bodies">' . "\n";
			$html .= $this->p( '', $this->s( $h, 'bodies' ) );
			if ( $this->s( $h, 'bodies_image' ) ) {
				$html .= $this->img( $h['bodies_image'], $this->s( $h, 'bodies_alt' ), 468, 36, '', '', false ) . "\n";
			}
			$html .= "</div>\n";
		}

		return $html;
	}

	/**
	 * Tab bar: links to the sections on the page.
	 *
	 * @param array<int, string> $anchors Anchors of the sections on the page.
	 */
	private function tabs( array $anchors ): string {
		$items = '';

		foreach ( self::TABS as $anchor => $label ) {
			if ( ! in_array( $anchor, $anchors, true ) ) {
				continue;
			}

			// The editor's label for this tab, else the default.
			$label = '' !== $this->s( $this->d['tabs'] ?? [], $anchor ) ? $this->d['tabs'][ $anchor ] : $label;

			$items .= "\t<li><a href=\"#" . esc_attr( $anchor ) . '">' . esc_html( $label ) . "</a></li>\n";
		}

		return '' === $items ? '' : '<ul class="zoc-tabs__list" aria-label="On this page">' . "\n" . $items . "</ul>\n";
	}

	/**
	 * Key features and the enquiry form (always shown: the hero's advisor button jumps to the form).
	 */
	private function overview(): string {
		$o = $this->d['overview'] ?? [];

		$main = '';

		if ( $this->s( $o, 'title_highlight' ) || $this->s( $o, 'title_rest' ) || $this->rows( $o, 'features' ) ) {
			$main .= $this->eyebrow( $this->s( $o, 'eyebrow' ) );
			$title = trim( ( $this->s( $o, 'title_highlight' ) ? '<span class="zoc-blue">' . esc_html( $o['title_highlight'] ) . '</span> ' : '' ) . esc_html( $this->s( $o, 'title_rest' ) ) );
			$main .= '' !== $title ? '<h2 class="zoc-overview__title">' . $title . "</h2>\n" : '';

			$items = '';
			foreach ( $this->rows( $o, 'features' ) as $f ) {
				$label  = $this->s( $f, 'label' ) ? '<strong>' . esc_html( $f['label'] ) . '</strong> ' : '';
				$items .= "\t<li>" . ( $this->s( $f, 'icon' ) ? $this->img( $f['icon'], '', 28, 28, '', '', false ) : '' ) . '<p>' . $label . $this->rich( $this->s( $f, 'text' ) ) . "</p></li>\n";
			}
			$main .= '' !== $items ? '<ul class="zoc-features">' . "\n" . $items . "</ul>\n" : '';
		}

		return '<div class="zoc-overview__inner">' . "\n"
			. '<div class="zoc-overview__main">' . "\n" . $main . "</div>\n"
			. $this->form( $this->s( $o, 'form_title' ) ?: 'Enquire Now' )
			. "</div>\n";
	}

	/**
	 * Enquiry form.
	 *
	 * @param string $title Form heading.
	 */
	private function form( string $title ): string {
		$courses = (array) ( $this->context['courses'] ?? CourseSample::course_names() );
		$current = (string) ( $this->context['current'] ?? '' );
		$hero    = $this->d['hero'] ?? [];
		$button  = $this->s( $hero, 'advisor_label' ) ?: 'Speak to Advisor';

		// Contact Form 7 (the course's chosen form, else "Course Enquiry"); the static form below while it is off.
		$cf7 = EnquiryForm::render( $this->s( $this->d['overview'] ?? [], 'form' ), $current );
		if ( '' !== $cf7 ) {
			return '<div class="zoc-enquire zoc-enquire--cf7" id="enquire">' . "\n"
				. '<h2 class="zoc-enquire__title">' . esc_html( $title ) . "</h2>\n" . $cf7 . "</div>\n";
		}

		$options = '<option value=""' . ( '' === $current ? ' selected' : '' ) . ' disabled>Interested Course</option>';
		foreach ( $courses as $course ) {
			$options .= '<option' . selected( $current, (string) $course, false ) . '>' . esc_html( (string) $course ) . '</option>';
		}

		return '<form class="zoc-enquire" id="enquire" action="#" method="post" onsubmit="return false">' . "\n"
			. '<h2 class="zoc-enquire__title">' . esc_html( $title ) . "</h2>\n"
			. '<label class="screen-reader-text" for="ze-name">Full name</label><input id="ze-name" type="text" name="name" placeholder="Enter your Full Name*" autocomplete="name" required>' . "\n"
			. '<label class="screen-reader-text" for="ze-email">Email</label><input id="ze-email" type="email" name="email" placeholder="Enter your Email ID*" autocomplete="email" required>' . "\n"
			. '<div class="zoc-enquire__phone">' . Countries::select( 'ze-code', 'phone_code' ) . '<label class="screen-reader-text" for="ze-phone">Phone number</label><input id="ze-phone" type="tel" name="phone" placeholder="Phone No.*" autocomplete="tel-national" pattern="[\s().+\-]*(?:\d[\s().+\-]*){6,15}" title="A phone number of 6 to 15 digits" required></div>' . "\n"
			. '<label class="screen-reader-text" for="ze-course">Interested course</label><select id="ze-course" name="course" required>' . $options . "</select>\n"
			. '<label class="zoc-enquire__consent"><input type="checkbox" name="consent" required> <span>I agree to Zoc Learning’s <strong>Terms &amp; Conditions</strong> and <strong>Privacy Policy</strong></span></label>' . "\n"
			. '<button class="zoc-btn zoc-btn--advisor zoc-btn--block" type="submit">' . esc_html( $button ) . "</button>\n"
			. "</form>\n";
	}

	/**
	 * Training fee and grant, after the reference: one card in three parts. The fee on ZOC blue (label, a small
	 * currency before the large amount, a note pill); a white ribbon with the grant percentage, notched at the
	 * bottom; the grant panel on navy (heading, text, an orange button, ticked lines).
	 *
	 * @since 1.1.132 Rebuilt after the reference design (was a background image).
	 */
	private function fee(): string {
		$f = $this->d['fee'] ?? [];

		if ( ! $this->s( $f, 'amount' ) ) {
			return '';
		}

		// "USD $ 350" saved in the amount alone: the letters become the currency, the rest the amount ("$350").
		$currency = $this->s( $f, 'currency' );
		$amount   = $f['amount'];
		if ( '' === $currency && preg_match( '/^([A-Z]{3})\s*(.+)$/u', $amount, $m ) ) {
			$currency = $m[1];
			$amount   = $m[2];
		}
		$amount = (string) preg_replace( '/^([^\d\s]+)\s+(?=\d)/u', '$1', $amount );

		$html = '<div class="zoc-fee__card">' . "\n"
			. '<div class="zoc-fee__price">' . $this->h( 2, 'zoc-fee__title', $this->s( $f, 'title' ) )
			. '<p class="zoc-fee__amount">' . ( '' !== $currency ? '<span class="zoc-fee__cur">' . esc_html( $currency ) . '</span> ' : '' ) . '<span class="zoc-fee__num">' . esc_html( $amount ) . '</span></p>'
			. $this->p( 'zoc-fee__note', trim( $this->s( $f, 'note' ), '() ' ) ) . "</div>\n";

		if ( $this->s( $f, 'grant_pct' ) ) {
			$html .= '<div class="zoc-fee__ribbon">' . $this->p( 'zoc-fee__upto', $this->s( $f, 'grant_upto' ) ) . $this->p( 'zoc-fee__pct', $f['grant_pct'] )
				. '<span class="zoc-fee__rule" aria-hidden="true"></span>' . $this->p( 'zoc-fee__grant', $this->s( $f, 'grant_label' ) ) . "</div>\n";
		}

		if ( $this->s( $f, 'head' ) || $this->s( $f, 'text' ) ) {
			$url   = '' !== $this->s( $f, 'button_url' ) ? $f['button_url'] : '#enquire';
			$html .= '<div class="zoc-fee__info">' . $this->h( 3, 'zoc-fee__head', $this->s( $f, 'head' ) ) . $this->p( 'zoc-fee__text', $this->s( $f, 'text' ) )
				. ( $this->s( $f, 'button' ) ? '<p class="zoc-fee__cta"><a class="zoc-fee__btn" href="' . esc_url( $url ) . '">' . esc_html( $f['button'] ) . '</a></p>' : '' )
				. $this->ul( 'zoc-fee__ticks', array_slice( $this->list( $f, 'ticks' ), 0, 3 ) )
				. "</div>\n";
		}

		return $html . "</div>\n";
	}

	/**
	 * Eligibility accordions and photo.
	 */
	private function eligibility(): string {
		$e     = $this->d['eligibility'] ?? [];
		$items = $this->rows( $e, 'items' );

		if ( [] === $items ) {
			return '';
		}

		$acc = '';
		foreach ( $items as $i => $item ) {
			$acc .= '<details class="zoc-acc" name="zoc-elig"' . ( 0 === $i ? ' open' : '' ) . '><summary>' . ( $this->s( $item, 'icon' ) ? $this->img( $item['icon'], '', 30, 30 ) : '' ) . esc_html( $this->s( $item, 'title' ) ) . '</summary>' . $this->p( '', $this->s( $item, 'text' ) ) . "</details>\n";
		}

		return '<div class="zoc-elig__inner">' . "\n"
			. '<div class="zoc-elig__main">' . "\n" . $this->eyebrow( $this->s( $e, 'eyebrow' ) ) . $this->h( 2, 'zoc-elig__title', $this->s( $e, 'title' ) ) . $this->p( 'zoc-elig__sub', $this->s( $e, 'subtitle' ) ) . $acc . "</div>\n"
			. ( $this->s( $e, 'photo' ) ? $this->img( $e['photo'], $this->s( $e, 'photo_alt' ), 494, 452, 'zoc-elig__photo' ) . "\n" : '' )
			. "</div>\n";
	}

	/**
	 * Curriculum intro and term accordions.
	 */
	private function curriculum(): string {
		$c     = $this->d['curriculum'] ?? [];
		$terms = $this->rows( $c, 'terms' );

		if ( [] === $terms ) {
			return '';
		}

		$intro = $this->eyebrow( $this->s( $c, 'eyebrow' ) ) . $this->h( 2, 'zoc-curr__title', $this->s( $c, 'title' ) ) . $this->p( 'zoc-curr__text', $this->s( $c, 'text' ) );
		if ( $this->s( $c, 'button_label' ) && $this->s( $c, 'brochure_url' ) ) {
			$intro .= '<a class="zoc-btn zoc-btn--download" href="' . esc_url( $c['brochure_url'] ) . '">' . esc_html( $c['button_label'] ) . "</a>\n";
		}

		$list = '';
		foreach ( $terms as $t ) {
			$label = $this->s( $t, 'label' ) ? '<strong>' . esc_html( $t['label'] ) . '</strong> ' : '';
			$list .= '<details class="zoc-term" name="zoc-term"><summary><span>' . $label . esc_html( $this->s( $t, 'title' ) ) . '</span></summary>' . $this->p( '', $this->s( $t, 'text' ) ) . "</details>\n";
		}

		return '<div class="zoc-curr__inner">' . "\n"
			. '<div class="zoc-curr__intro">' . "\n" . $intro . "</div>\n"
			. '<div class="zoc-curr__terms">' . "\n" . $list . "</div>\n"
			. "</div>\n";
	}

	/**
	 * Course benefits, after the reference: a ZOC-blue panel (eyebrow, heading, text, three figures, button) beside a
	 * grid of numbered benefits, each with a line icon, two per row.
	 *
	 * @since 1.1.132 Rebuilt after the reference design (was two scrolling rows of cards).
	 */
	private function benefits(): string {
		$b     = $this->d['benefits'] ?? [];
		$items = $this->rows( $b, 'items' );

		if ( [] === $items && ! $this->s( $b, 'title' ) ) {
			return '';
		}

		// The panel's figures: its own, else the career snapshot's stat tiles.
		$stats = $this->rows( $b, 'stats' );
		$stats = [] !== $stats ? $stats : $this->rows( $this->d['snapshot'] ?? [], 'stats' );
		$chips = '';
		foreach ( array_slice( $stats, 0, 3 ) as $st ) {
			$chips .= "\t<li><strong>" . esc_html( $this->s( $st, 'value' ) ) . '</strong><span>' . esc_html( $this->s( $st, 'label' ) ) . "</span></li>\n";
		}

		$button = '';
		if ( $this->s( $b, 'button_label' ) ) {
			$url    = '' !== $this->s( $b, 'button_url' ) ? $b['button_url'] : '#enquire';
			$button = '<p class="zoc-ben__cta"><a class="zoc-ben__btn" href="' . esc_url( $url ) . '">' . esc_html( $b['button_label'] ) . "</a></p>\n";
		}

		// A card without a valid icon (e.g. an image saved before icons were built in) gets the reference's icon for
		// its place.
		$fallback = [ 'target', 'wrench', 'earth', 'handshake', 'dollar', 'rocket', 'repeat', 'clipboard' ];
		$list     = '';
		foreach ( $items as $i => $item ) {
			$key   = array_key_exists( $this->s( $item, 'icon' ), self::ICONS ) ? $item['icon'] : $fallback[ $i % count( $fallback ) ];
			$list .= "\t<li class=\"zoc-ben__item\"><span class=\"zoc-ben__icon\">" . $this->icon( $key ) . '</span><div>'
				. '<h3 class="zoc-ben__head"><span class="zoc-ben__num">' . esc_html( sprintf( '%02d', $i + 1 ) ) . '</span> ' . esc_html( $this->s( $item, 'title' ) ) . '</h3>'
				. $this->p( 'zoc-ben__text', $this->s( $item, 'text' ) ) . "</div></li>\n";
		}

		return '<div class="zoc-ben__wrap">' . "\n"
			. '<div class="zoc-ben__panel">' . "\n"
			. $this->eyebrow( $this->s( $b, 'eyebrow' ) )
			. $this->h( 2, 'zoc-ben__title', $this->s( $b, 'title' ) )
			. $this->p( 'zoc-ben__sub', $this->s( $b, 'subtitle' ) )
			. ( '' !== $chips ? '<ul class="zoc-ben__stats">' . "\n" . $chips . "</ul>\n" : '' )
			. $button
			. "</div>\n"
			. ( '' !== $list ? '<ul class="zoc-ben__grid">' . "\n" . $list . "</ul>\n" : '' )
			. "</div>\n";
	}

	/**
	 * Related courses, after the reference: the heading with a small label on the right, then a row of white cards
	 * (course name, one line, "View course").
	 *
	 * @since 1.1.132 Rebuilt after the reference design (was scrolling photo cards).
	 */
	private function related(): string {
		$r     = $this->d['related'] ?? [];
		$links = $this->rows( $r, 'links' );

		if ( [] === $links ) {
			return '';
		}

		$more  = '' !== $this->s( $r, 'more_label' ) ? $r['more_label'] : 'View course';
		$cards = '';
		foreach ( $links as $l ) {
			$url    = '' !== $this->s( $l, 'url' ) ? $l['url'] : '#enquire';
			$cards .= "\t<li><a class=\"zoc-rel__card\" href=\"" . esc_url( $url ) . '">'
				. '<span class="zoc-rel__name">' . esc_html( $this->s( $l, 'label' ) ) . '</span>'
				. ( '' !== $this->s( $l, 'text' ) ? '<span class="zoc-rel__text">' . esc_html( $l['text'] ) . '</span>' : '' )
				. '<span class="zoc-rel__more">' . esc_html( $more ) . "</span></a></li>\n";
		}

		return '<div class="zoc-rel__head">' . $this->h( 2, 'zoc-rel__title', $this->s( $r, 'title' ) ) . $this->eyebrow( $this->s( $r, 'eyebrow' ) ) . "</div>\n"
			. '<ul class="zoc-rel__list">' . "\n" . $cards . "</ul>\n";
	}

	/**
	 * Career impact snapshot ("Market Insights"), after the reference: one white card holding the heading, the
	 * industry donut with its legend beside the average-salary bars, three stat tiles, and the career-progression line
	 * beside the top job roles. Everything is drawn in code from the fields; a chart without numbers is left out.
	 *
	 * @since 1.1.132 Rebuilt after the reference design.
	 */
	private function snapshot(): string {
		$s = $this->d['snapshot'] ?? [];

		if ( ! $this->s( $s, 'title' ) && [] === $this->rows( $s, 'stats' ) ) {
			return '';
		}

		$top = $this->snap_demand( $s ) . $this->snap_salary( $s );
		$low = $this->snap_trend( $s ) . $this->snap_roles( $s );

		return '<div class="zoc-snap__card">' . "\n"
			. $this->eyebrow( $this->s( $s, 'eyebrow' ), true )
			. $this->h( 2, 'zoc-h2 zoc-center', $this->s( $s, 'title' ) )
			. $this->p( 'zoc-sub zoc-center', $this->s( $s, 'subtitle' ) )
			. ( '' !== $top ? '<div class="zoc-snap__row zoc-snap__row--top">' . "\n" . $top . "</div>\n" : '' )
			. $this->snap_stats( $s )
			. ( '' !== $low ? '<div class="zoc-snap__row">' . "\n" . $low . "</div>\n" : '' )
			. "</div>\n";
	}

	/**
	 * Industry & job demand: a donut (a conic gradient) with the first share in its middle, and the legend with
	 * each share on the right.
	 *
	 * @since 1.1.132
	 *
	 * @param array<string, mixed> $s The snapshot's values.
	 */
	private function snap_demand( array $s ): string {
		$legend = [];
		$shares = [];
		foreach ( array_slice( $this->rows( $s, 'industries' ), 0, 5 ) as $row ) {
			$number = (float) str_replace( [ '%', ',' ], [ '', '.' ], $this->s( $row, 'share' ) );
			if ( $number > 0 ) {
				$legend[] = $this->s( $row, 'name' );
				$shares[] = $number;
			}
		}

		$total = array_sum( $shares );
		if ( $total <= 0 ) {
			return '';
		}

		$fmt   = static fn ( float $n ): string => rtrim( rtrim( number_format( $n, 1, '.', '' ), '0' ), '.' ) . '%';
		$stops = [];
		$items = '';
		$parts = [];
		$from  = 0.0;
		foreach ( $shares as $i => $share ) {
			$to      = $from + $share / $total * 100;
			$stops[] = sprintf( 'var(--zoc-snap-c%1$d) %2$.2f%% %3$.2f%%', $i + 1, $from, $to );
			$name    = $legend[ $i ] ?? '';
			$items  .= "\t<li><span>" . esc_html( $name ) . '</span><strong>' . esc_html( $fmt( $share ) ) . "</strong></li>\n";
			$parts[] = trim( $name . ' ' . $fmt( $share ) );
			$from    = $to;
		}

		// The middle: the first share and its short name ("in IT" from "Information Technology (IT)").
		$first = $legend[0] ?? '';
		$short = preg_match( '/\(([^)]+)\)/', $first, $m ) ? 'in ' . $m[1] : ( '' !== $first ? 'in ' . strtok( $first, ' ' ) : '' );
		$short = '' !== $this->s( $s, 'donut_label' ) ? $s['donut_label'] : $short;
		$label = $this->s( $s, 'donut_alt' ) ? $s['donut_alt'] : 'Share of jobs by industry: ' . implode( ', ', $parts );

		return '<div class="zoc-snap__panel zoc-snap__demand">'
			. '<div class="zoc-snap__donut" role="img" aria-label="' . esc_attr( $label ) . '" style="background:conic-gradient(' . esc_attr( implode( ', ', $stops ) ) . ')">'
			. '<span class="zoc-snap__donut-in" aria-hidden="true"><strong>' . esc_html( $fmt( $shares[0] ) ) . '</strong>' . ( '' !== $short ? '<small>' . esc_html( $short ) . '</small>' : '' ) . '</span></div>'
			. '<div class="zoc-snap__demand-body">' . $this->h( 3, 'zoc-snap__head', $this->s( $s, 'demand_title' ) )
			. '<ul class="zoc-snap__legend">' . "\n" . $items . '</ul></div>'
			. "</div>\n";
	}

	/**
	 * Average salary: two to four bars, the last one highlighted.
	 *
	 * @since 1.1.132
	 *
	 * @param array<string, mixed> $s The snapshot's values.
	 */
	private function snap_salary( array $s ): string {
		$bars = [];
		foreach ( array_slice( $this->rows( $s, 'salary_bars' ), 0, 4 ) as $bar ) {
			$number = (float) preg_replace( '/[^0-9.]/', '', $this->s( $bar, 'value' ) );
			if ( $number > 0 ) {
				$bars[] = [ $this->s( $bar, 'label' ), $this->s( $bar, 'value' ), $number ];
			}
		}

		$title = '' !== $this->s( $s, 'salary_title' ) ? $s['salary_title'] : 'Average Salary';

		if ( [] === $bars ) {
			return '';
		}

		// Heights from 60% of the smallest amount, so the difference reads clearly ($100K vs $120K: 67% and 100%).
		$numbers = array_column( $bars, 2 );
		$floor   = min( $numbers ) * 0.6;
		$range   = max( max( $numbers ) - $floor, 1 );
		$last    = count( $bars ) - 1;
		$items   = '';
		$parts   = [];
		foreach ( $bars as $i => [ $label, $value, $number ] ) {
			$height  = $i === $last ? 100 : min( 100, max( 20, (int) round( 100 * ( $number - $floor ) / $range ) ) );
			$items  .= "\t<li" . ( $i === $last ? ' class="is-top"' : '' ) . ' style="--zoc-bar:' . $height . '">'
				. '<strong>' . esc_html( $value ) . '</strong><span class="zoc-snap__bar"></span>'
				. '<span class="zoc-snap__bar-label">' . esc_html( $label ) . "</span></li>\n";
			$parts[] = trim( $label . ' ' . $value );
		}

		$alt = $this->s( $s, 'salary_alt' ) ? $s['salary_alt'] : $title . ': ' . implode( ', ', $parts );

		return '<div class="zoc-snap__panel zoc-snap__salary">' . $this->h( 3, 'zoc-snap__head', $title )
			. '<ul class="zoc-snap__bars" role="img" aria-label="' . esc_attr( $alt ) . '">' . "\n" . $items . "</ul></div>\n";
	}

	/**
	 * Three stat tiles: an icon (briefcase, dollar badge, rising line), the figure and its label.
	 *
	 * @since 1.1.132
	 *
	 * @param array<string, mixed> $s The snapshot's values.
	 */
	private function snap_stats( array $s ): string {
		$icons = [
			'<path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/><rect width="20" height="14" x="2" y="6" rx="2"/>',
			'<path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/>',
			'<path d="M16 7h6v6"/><path d="m22 7-8.5 8.5-5-5L2 17"/>',
		];

		$items = '';
		foreach ( array_slice( $this->rows( $s, 'stats' ), 0, 3 ) as $i => $st ) {
			$items .= "\t<li><span class=\"zoc-snap__stat-icon\" aria-hidden=\"true\">" . $this->svg_icon( $icons[ $i ] ) . '</span>'
				. '<span><strong>' . esc_html( $this->s( $st, 'value' ) ) . '</strong> <span class="zoc-snap__stat-label">' . esc_html( $this->s( $st, 'label' ) ) . "</span></span></li>\n";
		}

		return '' !== $items ? '<ul class="zoc-snap__stats">' . "\n" . $items . "</ul>\n" : '';
	}

	/**
	 * Industry & job demand trends: the career steps on a rising line, beside the figure and its tags.
	 *
	 * @since 1.1.132
	 *
	 * @param array<string, mixed> $s The snapshot's values.
	 */
	private function snap_trend( array $s ): string {
		$steps = array_slice( $this->list( $s, 'trend_steps' ), 0, 4 );
		$head  = $this->h( 3, 'zoc-snap__head', $this->s( $s, 'trend_title' ) ) . $this->p( 'zoc-snap__trend-sub', $this->s( $s, 'trend_sub' ) );

		if ( count( $steps ) < 2 ) {
			return '';
		}

		// The reference's points for four steps; fewer steps are spread along the same line.
		$points = 4 === count( $steps )
			? [ [ 24, 158 ], [ 150, 108 ], [ 262, 62 ], [ 380, 26 ] ]
			: array_map(
				static fn ( int $i ) => [ (int) round( 24 + 356 * $i / ( count( $steps ) - 1 ) ), (int) round( 158 - 132 * $i / ( count( $steps ) - 1 ) ) ],
				array_keys( $steps )
			);

		$line = implode( ' L', array_map( static fn ( array $p ) => $p[0] . ',' . $p[1], $points ) );
		$end  = end( $points );
		$dots = '';
		$last = count( $steps ) - 1;
		foreach ( $steps as $i => $step ) {
			[ $x, $y ] = $points[ $i ];
			$dots     .= sprintf(
				'<g><circle cx="%1$d" cy="%2$d" r="7"/><text x="%3$d" y="%4$d" text-anchor="%5$s">%6$s</text></g>',
				$x,
				$y,
				$i === $last ? $x - 10 : $x + 12,
				$i === $last ? $y - 14 : $y + 22,
				$i === $last ? 'end' : 'start',
				esc_html( $step )
			);
		}

		$alt = $this->s( $s, 'trend_alt' ) ? $s['trend_alt'] : 'Career progression: ' . implode( ', ', $steps );
		$svg = '<svg class="zoc-snap__line" viewBox="0 0 400 190" role="img" aria-label="' . esc_attr( $alt ) . '">'
			. '<defs><linearGradient id="zoc-snap-fill" x1="0" y1="0" x2="0" y2="1"><stop offset="0" class="zoc-snap__fill-top"/><stop offset="1" class="zoc-snap__fill-end"/></linearGradient>'
			. '<linearGradient id="zoc-snap-stroke" x1="0" y1="0" x2="1" y2="0"><stop offset="0" class="zoc-snap__stroke-from"/><stop offset="1" class="zoc-snap__stroke-to"/></linearGradient></defs>'
			. '<path class="zoc-snap__area" d="M' . $line . ' L' . $end[0] . ',180 L' . $points[0][0] . ',180 Z"/>'
			. '<path class="zoc-snap__path" d="M' . $line . '" pathLength="1"/>'
			. $dots . '</svg>';

		$tags = $this->ul( 'zoc-snap__tags', $this->list( $s, 'trend_tags' ) );
		$fig  = $this->s( $s, 'trend_value' )
			? '<div class="zoc-snap__fig"><p class="zoc-snap__fig-n">' . $this->svg_icon( '<path d="M16 7h6v6"/><path d="m22 7-8.5 8.5-5-5L2 17"/>' ) . esc_html( $s['trend_value'] ) . '</p>' . $this->p( 'zoc-snap__fig-text', $this->s( $s, 'trend_text' ) ) . '</div>'
			: '';

		return '<div class="zoc-snap__panel zoc-snap__trend">' . $head
			. '<div class="zoc-snap__trend-body">' . $svg . ( '' !== $fig . $tags ? '<div class="zoc-snap__trend-side">' . $fig . $tags . '</div>' : '' ) . '</div>'
			. "</div>\n";
	}

	/**
	 * Top job roles: a ticked list, each row a little shorter than the one above, fading to yellow.
	 *
	 * @since 1.1.132
	 *
	 * @param array<string, mixed> $s The snapshot's values.
	 */
	private function snap_roles( array $s ): string {
		$items = '';
		foreach ( array_slice( $this->list( $s, 'roles' ), 0, 7 ) as $i => $role ) {
			$items .= "\t<li style=\"--zoc-i:" . $i . '">' . $this->svg_icon( '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>' ) . '<span>' . esc_html( $role ) . "</span></li>\n";
		}

		return '' !== $items ? '<div class="zoc-snap__panel zoc-snap__roles">' . $this->h( 3, 'zoc-snap__head', $this->s( $s, 'roles_title' ) ) . '<ul class="zoc-snap__role-list">' . "\n" . $items . "</ul></div>\n" : '';
	}

	/**
	 * A 24px outline icon (stroke in the text colour) from its SVG shapes.
	 *
	 * @since 1.1.132
	 *
	 * @param string $shapes The icon's paths (fixed markup from this class, not user input).
	 */
	private function svg_icon( string $shapes ): string {
		return '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $shapes . '</svg>';
	}

	/**
	 * Learn-more tabs (radio buttons, styled as tabs). An empty tab is left out.
	 */
	private function learn(): string {
		$l = $this->d['learn'] ?? [];

		// Every tab is the same card: a two-column checklist (a bold lead-in, then the detail) and, when a line starts
		// with "Outcome:", that line as the card's footer.
		$panels = [];

		$skills        = '';
		$skill_outcome = '';
		foreach ( $this->rows( $l, 'skills' ) as $sk ) {
			if ( preg_match( '/^\s*outcome\s*:\s*(.+)$/iu', $this->s( $sk, 'text' ), $m ) ) {
				$skill_outcome = $m[1];
			} elseif ( $this->s( $sk, 'text' ) ) {
				$skills .= "\t<li" . ( $this->s( $sk, 'icon' ) ? ' class="has-icon">' . $this->img( $sk['icon'], '', 22, 22 ) : '>' ) . $this->titled( $sk['text'] ) . "</li>\n";
			}
		}
		if ( '' !== $skills ) {
			$panels[1] = [ $this->s( $l, 'skills_tab' ), $this->s( $l, 'skills_head' ), $skills, $skill_outcome ];
		}

		foreach ( [
			2 => 'who',
			3 => 'exam',
			4 => 'takeaway',
		] as $n => $key ) {
			$list    = '';
			$outcome = '';
			foreach ( $this->list( $l, $key ) as $item ) {
				if ( preg_match( '/^\s*outcome\s*:\s*(.+)$/iu', $item, $m ) ) {
					$outcome = $m[1];
					continue;
				}
				$list .= "\t<li>" . $this->titled( $item ) . "</li>\n";
			}
			if ( '' !== $list ) {
				$panels[ $n ] = [ $this->s( $l, $key . '_tab' ), $this->s( $l, $key . '_head' ), $list, $outcome ];
			}
		}

		if ( [] === $panels ) {
			return '';
		}

		$inputs = '';
		$labels = '';
		$body   = '';
		$first  = true;

		foreach ( $panels as $n => [ $tab, $head, $items, $outcome ] ) {
			$inputs .= '<input type="radio" name="zoc-learn" id="zl-' . $n . '"' . ( $first ? ' checked' : '' ) . ">\n";
			$labels .= '<label for="zl-' . $n . '">' . esc_html( $tab ) . "</label>\n";
			$body   .= '<div class="zoc-learn__panel zoc-learn__panel--' . $n . '">' . "\n"
				. ( '' !== $head ? '<h3 class="zoc-learn__head">' . $this->rich( $head ) . "</h3>\n" : '' )
				. '<ul class="zoc-learn__list">' . "\n" . $items . "</ul>\n"
				. ( '' !== $outcome ? '<p class="zoc-learn__outcome"><strong>Outcome:</strong> ' . esc_html( $outcome ) . "</p>\n" : '' )
				. "</div>\n";
			$first   = false;
		}

		return $this->eyebrow( $this->s( $l, 'eyebrow' ), true )
			. $this->h( 2, 'zoc-h2 zoc-h2--xl zoc-center', $this->s( $l, 'title' ) )
			. $this->p( 'zoc-sub zoc-sub--wide zoc-center', $this->s( $l, 'subtitle' ) )
			. '<div class="zoc-learn__tabs">' . "\n" . $inputs . '<div class="zoc-learn__bar">' . "\n" . $labels . "</div>\n" . $body . "</div>\n";
	}

	/**
	 * Testimonials.
	 */
	private function testimonials(): string {
		$t     = $this->d['testimonials'] ?? [];
		$items = $this->rows( $t, 'items' );

		if ( [] === $items ) {
			return '';
		}

		// At least four cards, so the track is wider than the screen before it loops.
		$items = array_merge( ...array_fill( 0, (int) ceil( 4 / count( $items ) ), $items ) );

		$grid = '';
		foreach ( $items as $q ) {
			$linkedin = $this->s( $q, 'linkedin' ) ? '<a href="' . esc_url( $q['linkedin'] ) . '" rel="noopener">' . $this->img( $this->theme_img( 'li-word.webp' ), 'LinkedIn profile', 74, 24 ) . '</a>' : '';
			$grid    .= '<figure class="zoc-quote">' . "\n"
				. '<blockquote>' . $this->p( '', $this->s( $q, 'quote' ) ) . "</blockquote>\n"
				. '<figcaption><span><strong>' . esc_html( $this->s( $q, 'name' ) ) . '</strong> ' . esc_html( $this->s( $q, 'role' ) ) . '</span>' . $linkedin . "</figcaption>\n"
				. "</figure>\n";
		}

		return $this->eyebrow( $this->s( $t, 'eyebrow' ), true )
			. $this->h( 2, 'zoc-h2 zoc-h2--xl zoc-center zoc-testi__title', $this->s( $t, 'title' ) )
			. $this->p( 'zoc-sub zoc-center', $this->s( $t, 'subtitle' ) )
			. '<div class="zoc-testi__marquee"><div class="zoc-testi__grid">' . "\n" . $grid
			. str_replace( [ '<figure class="zoc-quote">', '<a href=' ], [ '<figure aria-hidden="true" class="zoc-quote">', '<a tabindex="-1" href=' ], $grid )
			. "</div></div>\n"
			. ( $this->s( $t, 'more_url' ) ? '<p class="zoc-testi__more"><a href="' . esc_url( $t['more_url'] ) . '">' . esc_html( '' !== $this->s( $t, 'more_label' ) ? $t['more_label'] : 'View More' ) . '</a></p>' . "\n" : '' );
	}

	/**
	 * Blogs: the listed posts, or the three latest posts.
	 */
	private function blogs(): string {
		$b     = $this->d['blogs'] ?? [];
		$posts = $this->rows( $b, 'posts' );

		if ( ! $this->s( $b, 'title' ) && [] === $posts ) {
			return '';
		}

		// Auto (the default): the site's own posts about the course, with their featured image and excerpt. When the
		// site has none yet, the posts typed in the box are shown instead, so the section never disappears.
		if ( 'manual' !== $this->s( $b, 'source' ) || [] === $posts ) {
			$auto = [];
			foreach ( $this->related_posts( $this->s( $b, 'topic' ) ) as $post ) {
				$auto[] = [
					'title'   => get_the_title( $post ),
					'url'     => (string) get_permalink( $post ),
					'image'   => $this->post_thumb( $post ),
					'excerpt' => wp_trim_words( wp_strip_all_tags( get_the_excerpt( $post ) ), 24, '…' ),
				];
			}
			$posts = [] !== $auto ? $auto : $posts;
		}

		if ( [] === $posts ) {
			return '';
		}

		// Cards: the photo (or a blue panel with the course's tag), the title, a short excerpt and "Read More".
		$tag   = $this->course_tag();
		$read  = '' !== $this->s( $b, 'read_label' ) ? $b['read_label'] : 'Read More';
		$items = '';
		foreach ( $posts as $p ) {
			$title = $this->s( $p, 'title' );
			$url   = '' !== $this->s( $p, 'url' ) ? $p['url'] : '#';
			$media = '' !== $this->s( $p, 'image' )
				? '<img src="' . esc_url( $p['image'] ) . '" alt="" width="768" height="432" loading="lazy" decoding="async">'
				: '<span class="zoc-blog__ph">' . esc_html( '' !== $tag ? $tag : 'ZOC' ) . '</span>';

			$items .= '<li class="zoc-blog">'
				. '<a class="zoc-blog__media" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . $media . '</a>'
				. '<h3 class="zoc-blog__title"><a href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a></h3>'
				. $this->p( 'zoc-blog__excerpt', $this->s( $p, 'excerpt' ) )
				. '<a class="zoc-blog__more" href="' . esc_url( $url ) . '" aria-label="' . esc_attr( 'Read more: ' . $title ) . '">' . esc_html( $read ) . ' <span aria-hidden="true">»</span></a>'
				. "</li>\n";
		}

		// The heading's last word in blue ("Our Latest Blogs").
		$heading = $this->s( $b, 'title' );
		$cut     = strrpos( $heading, ' ' );
		$heading = false === $cut ? esc_html( $heading ) : esc_html( substr( $heading, 0, $cut + 1 ) ) . '<span class="zoc-blogs__accent">' . esc_html( substr( $heading, $cut + 1 ) ) . '</span>';

		return $this->eyebrow( $this->s( $b, 'eyebrow' ), true )
			. ( '' !== $heading ? '<h2 class="zoc-h2 zoc-h2--xl zoc-center">' . $heading . "</h2>\n" : '' )
			. $this->p( 'zoc-sub zoc-center', $this->s( $b, 'subtitle' ) )
			. '<ul class="zoc-blogs__list">' . "\n" . $items . "</ul>\n"
			. $this->blogs_more( $b );
	}

	/**
	 * The "Read More Blogs" button under the cards: the field's link, else the site's posts page, else /blog/.
	 *
	 * @since 1.1.132
	 *
	 * @param array<string, mixed> $b The blogs section's values.
	 */
	private function blogs_more( array $b ): string {
		$label = '' !== $this->s( $b, 'more_label' ) ? $b['more_label'] : 'Read More Blogs';
		$url   = $this->s( $b, 'more_url' );

		if ( '' === $url ) {
			$page = (int) get_option( 'page_for_posts' );
			$url  = $page ? (string) get_permalink( $page ) : home_url( '/blog/' );
		}

		return '<p class="zoc-blogs__more"><a class="zoc-blogs__btn" href="' . esc_url( $url ) . '">' . esc_html( $label ) . "</a></p>\n";
	}

	/**
	 * A post's thumbnail for its card: the featured image (768px wide), else the first image in the post, else none
	 * (the card then shows a blue panel with the course name).
	 *
	 * @since 1.1.132
	 *
	 * @param \WP_Post $post The post.
	 */
	private function post_thumb( \WP_Post $post ): string {
		$url = (string) get_the_post_thumbnail_url( $post, 'medium_large' );

		if ( '' === $url && preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', (string) $post->post_content, $m ) ) {
			$url = $m[1];
		}

		return $url;
	}

	/**
	 * Three blog posts about the course: the newest tagged or filed under the topic, then the newest that mention it,
	 * then the latest posts. The topic is the field's value, or the first word of the course name ("PMP").
	 *
	 * @param string $topic Tag, category or word.
	 *
	 * @return array<int, \WP_Post>
	 */
	private function related_posts( string $topic ): array {
		$want  = 3;
		$found = [];

		// A tag or category picked in the editor ("post_tag:pmp"): only its posts, newest first. With none yet, its name
		// is used as the word below, so the cards still show something about the course.
		if ( preg_match( '/^(post_tag|category):(.+)$/', $topic, $m ) ) {
			$term = get_term_by( 'slug', $m[2], $m[1] );
			if ( $term instanceof \WP_Term ) {
				$tagged = get_posts(
					[
						'numberposts'      => $want,
						'no_found_rows'    => true,
						'suppress_filters' => false,
						'tax_query'        => [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- three posts, once per page view.
							[
								'taxonomy' => $m[1],
								'field'    => 'term_id',
								'terms'    => $term->term_id,
							],
						],
					]
				);
				if ( [] !== $tagged ) {
					return $tagged;
				}
			}
			$topic = $term instanceof \WP_Term ? $term->name : $m[2];
		}

		if ( '' === $topic ) {
			$topic = (string) strtok( trim( wp_strip_all_tags( (string) ( $this->context['title'] ?? '' ) ) ), ' ' );
		}

		$add = static function ( array $args ) use ( &$found, $want ): void {
			if ( count( $found ) >= $want ) {
				return;
			}

			// Enough to fill the gap even when the posts already found come back again.
			$posts = get_posts(
				$args + [
					'numberposts'      => $want,
					'no_found_rows'    => true,
					'suppress_filters' => false,
				]
			);

			foreach ( $posts as $post ) {
				if ( count( $found ) < $want ) {
					$found[ $post->ID ] = $post;
				}
			}
		};

		if ( '' !== $topic ) {
			$slug = sanitize_title( $topic );

			$add(
				[
					'tax_query' => [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- three posts, once per page view.
						'relation' => 'OR',
						[
							'taxonomy' => 'post_tag',
							'field'    => 'slug',
							'terms'    => $slug,
						],
						[
							'taxonomy' => 'category',
							'field'    => 'slug',
							'terms'    => $slug,
						],
					],
				]
			);
			$add( [ 's' => $topic ] );
		}

		$add( [] );

		return array_values( $found );
	}

	/**
	 * About us: heading and text, then a blue box with a ticked list beside the highlights and a button.
	 */
	private function about(): string {
		$a          = $this->d['about'] ?? [];
		$ticks      = $this->list( $a, 'ticks' );
		$highlights = $this->list( $a, 'highlights' );

		if ( ! $this->s( $a, 'title' ) && [] === $ticks && [] === $highlights ) {
			return '';
		}

		// One dark card: the heading, text and button on the left, the two lists as glass cards on the right.
		$intro = $this->eyebrow( $this->s( $a, 'eyebrow' ) )
			. $this->h( 2, 'zoc-h2', $this->s( $a, 'title' ) )
			. $this->p( 'zoc-about__text', $this->s( $a, 'text' ) )
			. ( $this->s( $a, 'button_label' ) && $this->s( $a, 'button_url' ) ? '<a class="zoc-btn zoc-btn--advisor zoc-about__btn" href="' . esc_url( $a['button_url'] ) . '">' . esc_html( $a['button_label'] ) . "</a>\n" : '' );

		$lists = ( [] !== $ticks ? '<div class="zoc-about__glass">' . "\n" . $this->ul( 'zoc-about__ticks', $ticks ) . "</div>\n" : '' )
			. ( [] !== $highlights
				? '<div class="zoc-about__glass">' . "\n"
					. ( $this->s( $a, 'highlights_title' ) ? '<p class="zoc-about__key-title">' . esc_html( $a['highlights_title'] ) . "</p>\n" : '' )
					. $this->ul( 'zoc-about__ticks', $highlights ) . "</div>\n"
				: '' );

		return '<div class="zoc-about__box">' . "\n"
			. '<div class="zoc-about__intro">' . "\n" . $intro . "</div>\n"
			. ( '' !== $lists ? '<div class="zoc-about__lists">' . "\n" . $lists . "</div>\n" : '' )
			. "</div>\n";
	}

	/**
	 * Course framework: a card beside a ring of icons around the logo. Each card has an icon on the ring; pointing at
	 * an icon or tapping it shows that card (assets/js/frontend/course-framework.js), and the cards step on their own.
	 */
	private function framework(): string {
		$f     = $this->d['framework'] ?? [];
		$cards = array_values( array_filter( $this->rows( $f, 'cards' ), fn ( array $c ): bool => '' !== $this->s( $c, 'title' ) || '' !== $this->s( $c, 'text' ) ) );

		if ( [] === $cards ) {
			return '';
		}

		$count = count( $cards );
		$uid   = 'zoc-fw-' . substr( md5( (string) wp_json_encode( $cards ) ), 0, 6 );
		$panes = '';
		$nodes = '';
		$pills = '';

		foreach ( $cards as $i => $c ) {
			$icon   = array_key_exists( $this->s( $c, 'icon' ), self::ICONS ) ? $c['icon'] : 'cap';
			$title  = $this->s( $c, 'title' );
			$label  = '' !== $this->s( $c, 'node' ) ? $c['node'] : $title;
			$points = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $this->s( $c, 'points' ) ) ?: [] ), 'strlen' );
			$cta    = $this->s( $c, 'cta_label' );
			$on     = 0 === $i;

			$items = '';
			foreach ( $points as $pt ) {
				$items .= '<li>' . esc_html( $pt ) . "</li>\n";
			}

			$panes .= '<div class="zoc-fw__card' . ( $on ? ' is-active' : '' ) . '" id="' . $uid . '-' . $i . '" role="tabpanel" aria-labelledby="' . $uid . '-tab-' . $i . '"' . ( $on ? '' : ' hidden' ) . ">\n"
				. '<div class="zoc-fw__head"><span class="zoc-fw__badge">' . $this->icon( $icon ) . '</span><h3 class="zoc-fw__title">' . esc_html( $title ) . '</h3>'
				. ( '' !== $this->s( $c, 'badge' ) ? '<span class="zoc-fw__tag">' . esc_html( $c['badge'] ) . '</span>' : '' ) . "</div>\n"
				. $this->p( 'zoc-fw__text', $this->s( $c, 'text' ) )
				. ( '' !== $items ? '<ul class="zoc-fw__points">' . "\n" . $items . "</ul>\n" : '' )
				. ( '' !== $cta ? '<a class="zoc-fw__cta" href="' . esc_url( '' !== $this->s( $c, 'cta_url' ) ? $c['cta_url'] : '#enquire' ) . '">' . esc_html( $cta ) . "</a>\n" : '' )
				. "</div>\n";

			// On the ring: evenly spaced from the top, clockwise, on a circle 41% of the box from its centre.
			$deg    = deg2rad( -90 + ( 360 / $count ) * $i );
			$nodes .= '<button type="button" class="zoc-fw__node' . ( $on ? ' is-active' : '' ) . '" id="' . $uid . '-tab-' . $i . '" role="tab" aria-controls="' . $uid . '-' . $i . '" aria-selected="' . ( $on ? 'true' : 'false' ) . '"' . ( $on ? '' : ' tabindex="-1"' )
				. ' style="left:' . number_format( 50 + 41 * cos( $deg ), 2, '.', '' ) . '%;top:' . number_format( 50 + 41 * sin( $deg ), 2, '.', '' ) . '%">'
				. '<span class="zoc-fw__dot">' . $this->icon( $icon ) . '</span><span class="zoc-fw__label">' . esc_html( $label ) . "</span></button>\n";

			// Phones: the same choices as a row of pills (the ring is hidden there).
			$pills .= '<li><button type="button" class="zoc-fw__pill' . ( $on ? ' is-active' : '' ) . '" aria-pressed="' . ( $on ? 'true' : 'false' ) . '" aria-controls="' . $uid . '-' . $i . '">' . esc_html( $label ) . "</button></li>\n";
		}

		// The centre: the figure, its label and the course's tag: the field, or the first word of the course name
		// ("PMP" on the PMP page, "CISA" on the CISA page), without trailing marks such as ® or a colon.
		$tag  = '' !== $this->s( $f, 'tag' ) ? $f['tag'] : $this->course_tag();
		$core = '<div class="zoc-fw__core"><div>'
			. ( $this->s( $f, 'stat_value' ) ? '<strong>' . esc_html( $f['stat_value'] ) . '</strong>' : '' )
			. ( $this->s( $f, 'stat_label' ) ? '<span>' . esc_html( $f['stat_label'] ) . '</span>' : '' )
			. ( '' !== $tag ? '<em class="zoc-fw__course">' . esc_html( $tag ) . '</em>' : '' )
			. "</div></div>\n";

		return $this->eyebrow( $this->s( $f, 'eyebrow' ), true )
			. $this->h( 2, 'zoc-h2 zoc-center', $this->s( $f, 'title' ) )
			. $this->p( 'zoc-sub zoc-sub--wide zoc-center', $this->s( $f, 'subtitle' ) )
			. '<div class="zoc-fw__wrap" data-zoc-fw>' . "\n"
			. '<ul class="zoc-fw__pills">' . "\n" . $pills . "</ul>\n"
			. '<div class="zoc-fw__cards">' . "\n" . $panes . "</div>\n"
			. '<div class="zoc-fw__orbit"><span class="zoc-fw__circle" aria-hidden="true"></span><span class="zoc-fw__dash" aria-hidden="true"></span>' . "\n" . $core
			. '<div class="zoc-fw__ring" role="tablist" aria-label="' . esc_attr( $this->s( $f, 'title' ) ) . '">' . "\n" . $nodes . "</div>\n</div>\n"
			. "</div>\n";
	}

	/**
	 * The course's short name: the first word of its title without trailing marks ("PMP", "CISA").
	 *
	 * @since 1.1.132
	 */
	private function course_tag(): string {
		return (string) preg_replace( '/[^\p{L}\p{N}]+$/u', '', (string) strtok( trim( wp_strip_all_tags( (string) ( $this->context['title'] ?? '' ) ) ), ' ' ) );
	}

	/**
	 * The advisor popup: a modal that opens once per visit after a few seconds (course-popup.js). A blue panel (badge,
	 * headline, ticks, a tilted "On your advisor call" card with a grant sticker, three figures) beside a short
	 * enquiry form; phones show the form alone. Empty fields fall back to wording built from the course's short name.
	 *
	 * @since 1.1.132
	 */
	private function popup(): string {
		$p     = $this->d['popup'] ?? [];
		$delay = $this->s( $p, 'delay' );

		if ( '0' === trim( $delay ) ) {
			return '';
		}

		$tag     = $this->course_tag();
		$t       = '' !== $tag ? $tag . ' ' : '';
		$or      = fn ( string $key, string $fallback ): string => '' !== $this->s( $p, $key ) ? $p[ $key ] : $fallback;
		$list    = fn ( string $key, array $fallback ): array => [] !== $this->list( $p, $key ) ? $this->list( $p, $key ) : $fallback;
		$fee     = $this->d['fee'] ?? [];
		$grant   = $or( 'grant', $this->s( $fee, 'grant_pct' ) );
		$phone   = $or( 'phone', '1 (289) 768-6373' );
		$button  = $or( 'button', $this->s( $this->d['hero'] ?? [], 'advisor_label' ) ?: 'Speak to Advisor' );
		$badge   = $or( 'badge', 'New ' . $t . 'batch enrolling' );
		$stats   = array_filter( $this->rows( $p, 'stats' ), fn ( array $r ): bool => '' !== $this->s( $r, 'value' ) );
		$stats   = [] !== $stats ? $stats : [
			[
				'value' => '18+',
				'label' => 'Years',
			],
			[
				'value' => '15+',
				'label' => 'Countries',
			],
			[
				'value' => '500+',
				'label' => 'Global Alumni',
			],
		];
		$courses = (array) ( $this->context['courses'] ?? CourseSample::course_names() );
		$current = (string) ( $this->context['current'] ?? '' );

		$ticks = '';
		foreach ( $list( 'ticks', [ 'Live instructor-led classes', 'Mock exams included', 'Weekend batches', 'Exam application support' ] ) as $item ) {
			$ticks .= '<li>' . esc_html( $item ) . '</li>';
		}
		$plan = '';
		foreach ( $list( 'card_list', [ 'Eligibility check for your profile', 'Batch dates and fee breakdown', 'Exam application walkthrough' ] ) as $item ) {
			$plan .= '<li>' . esc_html( $item ) . '</li>';
		}
		$figures = '';
		foreach ( $stats as $r ) {
			$figures .= '<div><dd>' . esc_html( $this->s( $r, 'value' ) ) . '</dd><dt>' . esc_html( $this->s( $r, 'label' ) ) . '</dt></div>';
		}
		$options = '<option value=""' . ( '' === $current ? ' selected' : '' ) . ' disabled>Interested course</option>';
		foreach ( $courses as $course ) {
			$options .= '<option' . selected( $current, (string) $course, false ) . '>' . esc_html( (string) $course ) . '</option>';
		}
		// The same Contact Form 7 form as "Enquire Now"; the static form below while it is off.
		$form = EnquiryForm::render_popup( $this->s( $this->d['overview'] ?? [], 'form' ), $current, $button );
		if ( '' === $form ) {
			$form = '<form class="zoc-pop__form" action="#" method="post" onsubmit="return false">' . "\n"
				. '<div class="zoc-pop__field zoc-pop__field--name"><label class="screen-reader-text" for="zp-name">Full name</label><input id="zp-name" type="text" name="name" placeholder="Full name*" autocomplete="name" required></div>' . "\n"
				. '<div class="zoc-pop__field zoc-pop__field--mail"><label class="screen-reader-text" for="zp-email">Email</label><input id="zp-email" type="email" name="email" placeholder="Work email*" autocomplete="email" required></div>' . "\n"
				. '<div class="zoc-pop__tel">' . Countries::select( 'zp-code', 'phone_code', 'CA', 'zoc-pop__select zoc-pop__code' )
				. '<div class="zoc-pop__field zoc-pop__field--phone"><label class="screen-reader-text" for="zp-phone">Phone number</label><input id="zp-phone" type="tel" name="phone" placeholder="Phone number*" autocomplete="tel-national" required></div></div>' . "\n"
				. '<label class="screen-reader-text" for="zp-course">Interested course</label><select class="zoc-pop__select" id="zp-course" name="course" required>' . $options . "</select>\n"
				. '<label class="zoc-pop__consent"><input type="checkbox" name="consent" required> <span>I agree to ZOC Learnings’ <strong>Terms &amp; Conditions</strong> and <strong>Privacy Policy</strong></span></label>' . "\n"
				. '<button class="zoc-pop__submit" type="submit">' . esc_html( $button ) . "</button>\n"
				. "</form>\n";
		}

		$tel = preg_replace( '/[^\d+]/', '', $phone );
		$tel = str_starts_with( (string) $tel, '+' ) ? $tel : '+' . $tel;

		return '<dialog class="zoc-pop" tabindex="-1" aria-labelledby="zoc-pop-title" aria-describedby="zoc-pop-text" data-zoc-pop data-delay="' . esc_attr( (string) max( 1, (int) ( '' !== $delay ? $delay : 9 ) ) ) . '">' . "\n"
			. '<button class="zoc-pop__close" type="button" data-zoc-pop-close aria-label="Close"></button>' . "\n"
			. '<div class="zoc-pop__promo">' . "\n"
			. '<p class="zoc-pop__badge">' . esc_html( $badge ) . "</p>\n"
			. '<p class="zoc-pop__head">' . esc_html( $or( 'title', 'Get ' . $t . 'ready with a plan built around your schedule' ) ) . "</p>\n"
			. $this->p( 'zoc-pop__lead', $or( 'text', 'Instructor-led training, realistic mock exams and hands-on help with your exam application.' ) )
			. '<ul class="zoc-pop__ticks">' . $ticks . "</ul>\n"
			. '<div class="zoc-pop__card"><p class="zoc-pop__tag">' . esc_html( $or( 'card_tag', 'On your advisor call' ) ) . '</p>'
			. '<p class="zoc-pop__card-title">' . esc_html( $or( 'card_title', 'A clear plan from eligibility to exam day' ) ) . '</p>'
			. '<ul class="zoc-pop__plan">' . $plan . '</ul>'
			. ( '' !== $grant ? '<span class="zoc-pop__grant"><span>Up to</span><strong>' . esc_html( $grant ) . '</strong><span>grant</span></span>' : '' )
			. "</div>\n"
			. '<dl class="zoc-pop__stats">' . $figures . "</dl>\n"
			. "</div>\n"
			. '<div class="zoc-pop__body">' . "\n"
			. '<p class="zoc-pop__eyebrow">' . esc_html( $badge ) . "</p>\n"
			. '<h2 class="zoc-pop__title" id="zoc-pop-title">' . esc_html( $or( 'form_title', 'Talk to a ' . $t . 'Advisor' ) ) . "</h2>\n"
			. '<p class="zoc-pop__text" id="zoc-pop-text">' . esc_html( $or( 'form_text', 'Share your details and we will walk you through batches, fees and the training grant.' ) ) . "</p>\n"
			. $form
			. '<p class="zoc-pop__call">' . esc_html( '' !== $this->s( $p, 'call_label' ) ? $p['call_label'] : 'Prefer to talk?' ) . ' <a href="tel:' . esc_attr( (string) $tel ) . '">Call ' . esc_html( $phone ) . "</a></p>\n"
			. "</div>\n"
			. "</dialog>\n";
	}

	/**
	 * An inline ring icon.
	 *
	 * @param string $key Icon key (self::ICONS).
	 */
	private function icon( string $key ): string {
		return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ( self::ICONS[ $key ] ?? self::ICONS['cap'] ) . '</svg>';
	}

	/**
	 * FAQs.
	 */
	private function faq(): string {
		$f     = $this->d['faq'] ?? [];
		$items = $this->rows( $f, 'items' );

		if ( [] === $items ) {
			return '';
		}

		$pills = '';
		foreach ( $this->rows( $f, 'pills' ) as $p ) {
			if ( $this->s( $p, 'label' ) && $this->s( $p, 'url' ) ) {
				$pills .= '<a class="zoc-faq__pill" href="' . esc_url( $p['url'] ) . '">' . esc_html( $p['label'] ) . "</a>\n";
			}
		}

		// Two columns of cards (one below 1024px, in reading order). The first answer starts open; opening another
		// closes it (one `name` for the whole group).
		$cols = [ '', '' ];
		$half = (int) ceil( count( $items ) / 2 );
		foreach ( array_values( $items ) as $i => $q ) {
			$cols[ $i < $half ? 0 : 1 ] .= '<details class="zoc-faq__item" name="zoc-faq"' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( $this->s( $q, 'question' ) ) . '</summary>' . $this->p( '', $this->s( $q, 'answer' ) ) . "</details>\n";
		}
		$list = '<div class="zoc-faq__col">' . "\n" . $cols[0] . "</div>\n" . ( '' !== $cols[1] ? '<div class="zoc-faq__col">' . "\n" . $cols[1] . "</div>\n" : '' );

		return $this->eyebrow( $this->s( $f, 'eyebrow' ), true )
			. $this->h( 2, 'zoc-h2 zoc-h2--xl zoc-center', $this->s( $f, 'title' ) )
			. ( '' !== $pills ? '<div class="zoc-faq__filters">' . "\n" . '<p class="zoc-faq__other">' . esc_html( '' !== $this->s( $f, 'pills_title' ) ? $f['pills_title'] : 'Other FAQs' ) . '</p>' . "\n" . $pills . "</div>\n" : '' )
			. '<div class="zoc-faq__list">' . "\n" . $list . "</div>\n";
	}

	// ---- Helpers ----------------------------------------------------------------------------------------------------

	/**
	 * A string field.
	 *
	 * @param array<string, mixed> $group Section or row values.
	 * @param string               $key   Field.
	 */
	private function s( array $group, string $key ): string {
		return is_scalar( $group[ $key ] ?? null ) ? trim( (string) $group[ $key ] ) : '';
	}

	/**
	 * A list field (non-empty strings).
	 *
	 * @param array<string, mixed> $group Section values.
	 * @param string               $key   Field.
	 *
	 * @return array<int, string>
	 */
	private function list( array $group, string $key ): array {
		$items = is_array( $group[ $key ] ?? null ) ? $group[ $key ] : [];

		return array_values( array_filter( array_map( static fn ( $v ): string => is_scalar( $v ) ? trim( (string) $v ) : '', $items ), static fn ( string $v ): bool => '' !== $v ) );
	}

	/**
	 * A repeater field's rows.
	 *
	 * @param array<string, mixed> $group Section values.
	 * @param string               $key   Field.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function rows( array $group, string $key ): array {
		$rows = is_array( $group[ $key ] ?? null ) ? $group[ $key ] : [];

		return array_values( array_filter( $rows, 'is_array' ) );
	}

	/**
	 * An image from the theme's ZOC folder.
	 *
	 * @param string $file File in assets/images/zoc/v2/.
	 */
	private function theme_img( string $file ): string {
		return get_theme_file_uri( 'assets/images/zoc/v2/' . $file );
	}

	/**
	 * An <img>.
	 *
	 * @param string $src    Address.
	 * @param string $alt    Alt text.
	 * @param int    $width  Width.
	 * @param int    $height Height.
	 * @param string $class_name Class.
	 * @param string $extra      More attributes (trusted).
	 * @param bool   $lazy       Lazy-load.
	 */
	private function img( string $src, string $alt, int $width, int $height, string $class_name = '', string $extra = '', bool $lazy = true ): string {
		return '<img' . ( '' !== $class_name ? ' class="' . esc_attr( $class_name ) . '"' : '' ) . ' src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '" width="' . $width . '" height="' . $height . '"' . ( $lazy ? ' loading="lazy"' : '' ) . ( '' !== $extra ? ' ' . $extra : '' ) . '>';
	}

	/**
	 * A paragraph, or nothing when empty.
	 *
	 * @param string $class_name Class.
	 * @param string $text       Text.
	 */
	private function p( string $class_name, string $text ): string {
		return '' === $text ? '' : '<p' . ( '' !== $class_name ? ' class="' . esc_attr( $class_name ) . '"' : '' ) . '>' . $this->rich( $text ) . "</p>\n";
	}

	/**
	 * A list line with a bold title: "Title – text" (en or em dash, or a hyphen with spaces) or "Title: text" prints
	 * the title in bold; a line without one prints as it is.
	 *
	 * @param string $text List line.
	 */
	private function titled( string $text ): string {
		$parts = preg_split( '/(\s[–—-]\s|:\s)/u', $text, 2, PREG_SPLIT_DELIM_CAPTURE );

		if ( ! is_array( $parts ) || count( $parts ) < 3 || '' === trim( $parts[0] ) || '' === trim( $parts[2] ) ) {
			return esc_html( $text );
		}

		return '<strong>' . esc_html( trim( $parts[0] ) ) . '</strong>' . esc_html( rtrim( $parts[1] ) . ' ' . ltrim( $parts[2] ) );
	}

	/**
	 * Rich text for printing: only bold, italic, links and line breaks survive; plain line breaks become <br>
	 * (values saved before the rich editor, and the sample).
	 *
	 * @param string $text Field value.
	 */
	private function rich( string $text ): string {
		return wp_kses( nl2br( $text, false ), self::RICH_TAGS );
	}

	/**
	 * A heading, or nothing when empty.
	 *
	 * @param int    $level      Level.
	 * @param string $class_name Class.
	 * @param string $text       Text.
	 */
	private function h( int $level, string $class_name, string $text ): string {
		return '' === $text ? '' : '<h' . $level . ' class="' . esc_attr( $class_name ) . '">' . esc_html( $text ) . '</h' . $level . ">\n";
	}

	/**
	 * The small label above a heading.
	 *
	 * @param string $text   Text.
	 * @param bool   $center Centred.
	 */
	private function eyebrow( string $text, bool $center = false ): string {
		return $this->p( 'zoc-eyebrow' . ( $center ? ' zoc-center' : '' ), $text );
	}

	/**
	 * A list, or nothing when empty.
	 *
	 * @param string             $class_name Class.
	 * @param array<int, string> $items      Items.
	 */
	private function ul( string $class_name, array $items ): string {
		if ( [] === $items ) {
			return '';
		}

		return '<ul class="' . esc_attr( $class_name ) . '">' . implode( '', array_map( static fn ( string $i ): string => '<li>' . esc_html( $i ) . '</li>', $items ) ) . "</ul>\n";
	}

	/**
	 * A link, or the plain text when there is no address.
	 *
	 * @param string $url  Address.
	 * @param string $text Text.
	 */
	private function link( string $url, string $text ): string {
		return '' === $url ? esc_html( $text ) : '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
	}
}

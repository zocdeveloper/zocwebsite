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
	 * Tab bar labels, by section anchor.
	 */
	private const TABS = [
		'overview'     => 'Program Overview',
		'eligibility'  => 'Eligibility Criteria',
		'curriculum'   => 'Curriculum',
		'benefits'     => 'Course Benefits',
		'programs'     => 'Programs',
		'testimonials' => 'Testimonials',
		'faq'          => 'FAQ',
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
			[ 'section', '', 'zoc-snap', $this->snapshot() ],
			[ 'section', '', 'zoc-learn', $this->learn() ],
			[ 'section', 'testimonials', 'zoc-testi', $this->testimonials() ],
			[ 'section', 'about', 'zoc-about', $this->about() ],
			[ 'section', 'framework', 'zoc-fw', $this->framework() ],
			[ 'section', '', 'zoc-blogs', $this->blogs() ],
			[ 'section', 'faq', 'zoc-faq', $this->faq() ],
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
		$first = true;

		foreach ( self::TABS as $anchor => $label ) {
			if ( ! in_array( $anchor, $anchors, true ) ) {
				continue;
			}

			$items .= "\t<li><a" . ( $first ? ' class="is-active"' : '' ) . ' href="#' . esc_attr( $anchor ) . '">' . esc_html( $label ) . "</a></li>\n";
			$first  = false;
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

		$options = '<option value=""' . ( '' === $current ? ' selected' : '' ) . ' disabled>Interested Course</option>';
		foreach ( $courses as $course ) {
			$options .= '<option' . selected( $current, (string) $course, false ) . '>' . esc_html( (string) $course ) . '</option>';
		}

		return '<form class="zoc-enquire" id="enquire" action="#" method="post" onsubmit="return false">' . "\n"
			. '<h2 class="zoc-enquire__title">' . esc_html( $title ) . "</h2>\n"
			. '<label class="screen-reader-text" for="ze-name">Full name</label><input id="ze-name" type="text" name="name" placeholder="Enter your Full Name*" autocomplete="name" required>' . "\n"
			. '<label class="screen-reader-text" for="ze-email">Email</label><input id="ze-email" type="email" name="email" placeholder="Enter your Email ID*" autocomplete="email" required>' . "\n"
			. '<div class="zoc-enquire__phone"><span class="zoc-enquire__flag">' . $this->img( $this->theme_img( 'flag-ca.webp' ), 'Canada (+1)', 30, 20, '', '', false ) . '</span><label class="screen-reader-text" for="ze-phone">Phone number</label><input id="ze-phone" type="tel" name="phone" placeholder="Phone No.*" autocomplete="tel" required></div>' . "\n"
			. '<label class="screen-reader-text" for="ze-course">Interested course</label><select id="ze-course" name="course" required>' . $options . "</select>\n"
			. '<label class="zoc-enquire__consent"><input type="checkbox" name="consent" required> <span>I agree to Zoc Learning’s <strong>Terms &amp; Conditions</strong> and <strong>Privacy Policy</strong></span></label>' . "\n"
			. '<button class="zoc-btn zoc-btn--advisor zoc-btn--block" type="submit">' . esc_html( $button ) . "</button>\n"
			. "</form>\n";
	}

	/**
	 * Training fee card.
	 */
	private function fee(): string {
		$f = $this->d['fee'] ?? [];

		if ( ! $this->s( $f, 'amount' ) ) {
			return '';
		}

		$html  = '<div class="zoc-fee__card">' . "\n";
		$html .= $this->s( $f, 'bg' ) ? $this->img( $f['bg'], '', 1179, 244, 'zoc-fee__bg' ) . "\n" : '';
		$html .= '<div class="zoc-fee__price">' . $this->h( 2, 'zoc-fee__title', $this->s( $f, 'title' ) ) . $this->p( 'zoc-fee__amount', $f['amount'] ) . $this->p( 'zoc-fee__note', $this->s( $f, 'note' ) ) . "</div>\n";

		if ( $this->s( $f, 'grant_pct' ) ) {
			$html .= '<div class="zoc-fee__ribbon">' . $this->p( 'zoc-fee__upto', $this->s( $f, 'grant_upto' ) ) . $this->p( 'zoc-fee__pct', $f['grant_pct'] ) . $this->p( 'zoc-fee__grant', $this->s( $f, 'grant_label' ) ) . "</div>\n";
		}

		if ( $this->s( $f, 'head' ) || $this->s( $f, 'text' ) ) {
			$html .= '<div class="zoc-fee__info">' . $this->h( 3, 'zoc-fee__head', $this->s( $f, 'head' ) ) . $this->p( 'zoc-fee__text', $this->s( $f, 'text' ) )
				. ( $this->s( $f, 'button' ) ? '<a class="zoc-fee__btn" href="#enquire">' . esc_html( $f['button'] ) . '</a>' : '' ) . "</div>\n";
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
	 * Benefits: two scrolling rows of cards (the second in reverse order), each row's cards repeated for a seamless loop.
	 */
	private function benefits(): string {
		$b     = $this->d['benefits'] ?? [];
		$items = $this->rows( $b, 'items' );

		if ( [] === $items ) {
			return '';
		}

		// At least six cards per row, so a row is wider than the screen before it loops.
		$cards = array_merge( ...array_fill( 0, (int) ceil( 6 / count( $items ) ), $items ) );

		$row = function ( array $cards, int $tint_offset ): string {
			$html = '';
			foreach ( $cards as $i => $card ) {
				$mod   = ( $i + $tint_offset ) % 2 ? ' zoc-benefit--tint' : '';
				$html .= '<div class="zoc-benefit' . $mod . '">' . ( $this->s( $card, 'icon' ) ? $this->img( $card['icon'], '', 60, 60, 'zoc-benefit__icon', '', false ) : '' )
					. '<div>' . $this->h( 3, 'zoc-benefit__title', $this->s( $card, 'title' ) ) . $this->p( 'zoc-benefit__text', $this->s( $card, 'text' ) ) . '</div></div>';
			}

			return $html . str_replace( '<div class="zoc-benefit', '<div aria-hidden="true" class="zoc-benefit', $html );
		};

		$html  = $this->eyebrow( $this->s( $b, 'eyebrow' ), true );
		$html .= $this->h( 2, 'zoc-h2 zoc-center', $this->s( $b, 'title' ) );
		$html .= $this->p( 'zoc-sub zoc-center', $this->s( $b, 'subtitle' ) );
		$html .= '<div class="zoc-benefits__rows">' . "\n"
			. '<div class="zoc-benefits__row"><div class="zoc-benefits__track">' . $row( $cards, 0 ) . "</div></div>\n"
			. '<div class="zoc-benefits__row zoc-benefits__row--back"><div class="zoc-benefits__track">' . $row( array_reverse( $cards ), 1 ) . "</div></div>\n"
			. "</div>\n";

		if ( $this->s( $b, 'button_label' ) ) {
			$html .= '<p class="zoc-center"><a class="zoc-btn zoc-btn--advisor" href="#enquire">' . esc_html( $b['button_label'] ) . "</a></p>\n";
		}

		return $html;
	}

	/**
	 * The salary bar chart, drawn from the bars (HTML and CSS, no image). Empty without bars.
	 *
	 * @param array<string, mixed> $s Snapshot fields.
	 */
	private function salary( array $s ): string {
		$bars = [];
		foreach ( array_slice( $this->rows( $s, 'salary_bars' ), 0, 4 ) as $bar ) {
			$number = (float) preg_replace( '/[^0-9.]/', '', $this->s( $bar, 'value' ) );
			if ( $number > 0 ) {
				$bars[] = [ $this->s( $bar, 'label' ), $this->s( $bar, 'value' ), $number ];
			}
		}

		if ( [] === $bars ) {
			return '';
		}

		// Bars start from 60% of the smallest amount, so a difference between amounts is easy to see.
		$numbers = array_column( $bars, 2 );
		$floor   = min( $numbers ) * 0.6;
		$range   = max( max( $numbers ) - $floor, 1 );
		$last    = count( $bars ) - 1;
		$items   = '';
		$parts   = [];
		foreach ( $bars as $i => [ $label, $value, $number ] ) {
			$height  = (int) round( 25 + 75 * ( $number - $floor ) / $range );
			$tone    = $i === $last ? 'top' : ( $i === $last - 1 ? 'mid' : 'low' );
			$items  .= '<li class="zoc-sal__item zoc-sal__item--' . $tone . '" style="--zoc-sal-h:' . $height . '">'
				. '<strong class="zoc-sal__value">' . esc_html( $value ) . '</strong><span class="zoc-sal__bar"></span>'
				. '<span class="zoc-sal__label">' . esc_html( $label ) . "</span></li>\n";
			$parts[] = trim( $label . ' ' . $value );
		}

		$alt = $this->s( $s, 'salary_alt' ) ? $s['salary_alt'] : 'Average salary: ' . implode( ', ', $parts );

		return '<figure class="zoc-sal" role="img" aria-label="' . esc_attr( $alt ) . '">'
			. '<svg class="zoc-sal__arrow" viewBox="0 0 200 110" aria-hidden="true"><path d="M6 100C70 92 124 68 166 30"/><path class="zoc-sal__tip" d="M150 14 194 4 180 48z"/></svg>'
			. '<ul class="zoc-sal__bars" aria-hidden="true">' . "\n" . $items . '</ul></figure>';
	}

	/**
	 * The industry donut chart, drawn from the shares (an SVG, no image). Empty without shares.
	 *
	 * @param array<string, mixed> $s Snapshot fields.
	 */
	private function donut( array $s ): string {
		$legend = array_slice( $this->list( $s, 'legend' ), 0, 5 );
		$shares = [];
		foreach ( array_slice( $this->list( $s, 'shares' ), 0, 5 ) as $value ) {
			$number = (float) str_replace( [ '%', ',' ], [ '', '.' ], $value );
			if ( $number > 0 ) {
				$shares[] = $number;
			}
		}

		$total = array_sum( $shares );
		if ( $total <= 0 ) {
			return '';
		}

		$cx     = 130;
		$cy     = 125;
		$radius = 68;
		$start  = 0.0;
		$rings  = '';
		$labels = '';
		$parts  = [];
		foreach ( $shares as $i => $share ) {
			$length = $share / $total * 100;
			$rings .= sprintf(
				'<circle class="zoc-donut__slice zoc-donut__slice--%1$d" cx="%2$d" cy="%3$d" r="%4$d" pathLength="100" stroke-dasharray="%5$.2f %6$.2f" stroke-dashoffset="%7$.2f"/>',
				$i + 1,
				$cx,
				$cy,
				$radius,
				max( $length - 0.4, 0.1 ),
				100 - max( $length - 0.4, 0.1 ),
				-$start
			);

			$angle   = deg2rad( ( $start + $length / 2 ) * 3.6 - 90 );
			$x       = $cx + cos( $angle ) * 112;
			$y       = $cy + sin( $angle ) * 108;
			$anchor  = abs( cos( $angle ) ) < 0.3 ? 'middle' : ( cos( $angle ) > 0 ? 'start' : 'end' );
			$text    = rtrim( rtrim( number_format( $share, 1, '.', '' ), '0' ), '.' ) . '%';
			$labels .= sprintf( '<text x="%.1f" y="%.1f" text-anchor="%s" dominant-baseline="middle">%s</text>', $x, $y, $anchor, esc_html( $text ) );
			$parts[] = ( $legend[ $i ] ?? '' ) . ' ' . $text;
			$start  += $length;
		}

		$label = $this->s( $s, 'donut_alt' ) ? $s['donut_alt'] : 'Share of jobs by industry: ' . implode( ', ', array_map( 'trim', $parts ) );

		return '<svg class="zoc-donut" viewBox="0 0 260 250" width="232" height="225" role="img" aria-label="' . esc_attr( $label ) . '">'
			. '<g transform="rotate(-90 ' . $cx . ' ' . $cy . ')">' . $rings . '</g>' . $labels . '</svg>';
	}

	/**
	 * Related programs.
	 */
	private function related(): string {
		$r     = $this->d['related'] ?? [];
		$links = $this->rows( $r, 'links' );

		if ( [] === $links ) {
			return '';
		}

		// At least five cards, so the track is wider than the screen before it loops.
		$links = array_merge( ...array_fill( 0, (int) ceil( 5 / count( $links ) ), $links ) );

		// A card without its own photo gets one of the theme's program photos.
		$photos = [ 'digital-transformation', 'cybersecurity', 'project-management', 'artificial-intelligence', 'business-analytics' ];

		$cards = '';
		foreach ( $links as $i => $l ) {
			$apply  = $this->s( $l, 'apply_url' ) ? $l['apply_url'] : '#enquire';
			$photo  = $this->s( $l, 'image' ) ? $l['image'] : get_theme_file_uri( 'assets/images/zoc/programs/' . $photos[ $i % count( $photos ) ] . '.webp' );
			$cards .= '<li class="zoc-prog"><div class="zoc-prog__media">'
				. $this->img( $photo, '', 294, 294, 'zoc-prog__img' )
				. ( $this->s( $l, 'badge' ) ? '<span class="zoc-prog__badge">' . esc_html( $l['badge'] ) . '</span>' : '' )
				. $this->h( 3, 'zoc-prog__title', $this->s( $l, 'label' ) ) . '</div>'
				. '<p class="zoc-prog__ctas"><a class="zoc-prog__btn zoc-prog__btn--apply" href="' . esc_url( $apply ) . '">Apply Now</a>'
				. ( $this->s( $l, 'url' ) ? '<a class="zoc-prog__btn zoc-prog__btn--more" href="' . esc_url( $l['url'] ) . '">Know More</a>' : '' )
				. "</p></li>\n";
		}

		return $this->eyebrow( $this->s( $r, 'eyebrow' ), true )
			. $this->h( 2, 'zoc-h2 zoc-h2--xl zoc-center', $this->s( $r, 'title' ) )
			. $this->p( 'zoc-sub zoc-center', $this->s( $r, 'subtitle' ) )
			. '<div class="zoc-related__marquee"><ul class="zoc-related__track">' . "\n" . $cards
			. str_replace( [ '<li class="zoc-prog">', '<a class=' ], [ '<li aria-hidden="true" class="zoc-prog">', '<a tabindex="-1" class=' ], $cards )
			. "</ul></div>\n";
	}

	/**
	 * Career impact snapshot: charts, stats, trend and top roles.
	 */
	private function snapshot(): string {
		$s = $this->d['snapshot'] ?? [];

		if ( ! $this->s( $s, 'title' ) && [] === $this->rows( $s, 'stats' ) ) {
			return '';
		}

		$demand = '';
		if ( $this->s( $s, 'donut' ) || $this->list( $s, 'legend' ) ) {
			$demand = '<div class="zoc-snap__panel zoc-snap__panel--demand">'
				. ( $this->donut( $s ) ?: ( $this->s( $s, 'donut' ) ? $this->img( $s['donut'], $this->s( $s, 'donut_alt' ), 232, 225 ) : '' ) )
				. '<div>' . $this->h( 3, 'zoc-snap__head', $this->s( $s, 'demand_title' ) ) . $this->ul( 'zoc-legend', array_slice( $this->list( $s, 'legend' ), 0, 5 ) ) . "</div></div>\n";
		}

		$bars   = $this->salary( $s );
		$salary = '' !== $bars || $this->s( $s, 'salary' ) ? '<div class="zoc-snap__panel zoc-snap__panel--salary">' . ( $bars ?: $this->img( $s['salary'], $this->s( $s, 'salary_alt' ), 372, 248 ) ) . "</div>\n" : '';

		$html = '<div class="zoc-snap__card">' . "\n"
			. $this->eyebrow( $this->s( $s, 'eyebrow' ), true )
			. $this->h( 2, 'zoc-snap__title zoc-center', $this->s( $s, 'title' ) )
			. $this->p( 'zoc-snap__sub zoc-center', $this->s( $s, 'subtitle' ) )
			. ( '' !== $demand . $salary ? '<div class="zoc-snap__charts">' . "\n" . $demand . $salary . "</div>\n" : '' )
			. "</div>\n";

		$stats = '';
		foreach ( $this->rows( $s, 'stats' ) as $st ) {
			$colour = in_array( $this->s( $st, 'colour' ), [ 'green', 'gold', 'purple' ], true ) ? $st['colour'] : 'green';
			$stats .= "\t<li>" . ( $this->s( $st, 'icon' ) ? $this->img( $st['icon'], '', 73, 73 ) : '' ) . '<p><strong class="zoc-stats__n zoc-stats__n--' . $colour . '">' . esc_html( $this->s( $st, 'value' ) ) . '</strong> ' . esc_html( $this->s( $st, 'label' ) ) . "</p></li>\n";
		}
		$html .= '' !== $stats ? '<ul class="zoc-stats">' . "\n" . $stats . "</ul>\n" : '';

		$roles = array_slice( $this->list( $s, 'roles' ), 0, 7 );
		if ( $this->s( $s, 'trend' ) || [] !== $roles ) {
			$html .= '<div class="zoc-trends">' . "\n";

			if ( $this->s( $s, 'trend' ) ) {
				$html .= '<div class="zoc-trends__chart">' . $this->h( 3, 'zoc-trends__title', $this->s( $s, 'trend_title' ) ) . $this->img( $s['trend'], $this->s( $s, 'trend_alt' ), 545, 200 ) . "</div>\n";
			}

			if ( [] !== $roles ) {
				$items = '';
				foreach ( $roles as $i => $role ) {
					$items .= "\t<li class=\"zoc-roles__" . ( $i + 1 ) . '">' . esc_html( $role ) . "</li>\n";
				}
				$html .= '<div class="zoc-trends__roles">' . $this->h( 3, 'zoc-trends__title zoc-center', $this->s( $s, 'roles_title' ) ) . '<ul class="zoc-roles">' . "\n" . $items . "</ul></div>\n";
			}

			$html .= "</div>\n";
		}

		return $html;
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
			. ( $this->s( $t, 'more_url' ) ? '<p class="zoc-testi__more"><a href="' . esc_url( $t['more_url'] ) . '">View More</a></p>' . "\n" : '' );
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

		$colours = [ 'green', 'purple', 'orange' ];

		// Auto (the default): the site's own posts about the course. When the site has none yet, the posts typed in
		// the box are shown instead, so the section never disappears on a site without a blog.
		if ( 'manual' !== $this->s( $b, 'source' ) || [] === $posts ) {
			$auto = [];
			foreach ( $this->related_posts( $this->s( $b, 'topic' ) ) as $i => $post ) {
				$auto[] = [
					'title'  => get_the_title( $post ),
					'url'    => (string) get_permalink( $post ),
					'colour' => $colours[ $i % 3 ],
				];
			}
			$posts = [] !== $auto ? $auto : $posts;
		}

		if ( [] === $posts ) {
			return '';
		}

		$items = '';
		foreach ( $posts as $i => $p ) {
			$colour = in_array( $this->s( $p, 'colour' ), $colours, true ) ? $p['colour'] : $colours[ $i % 3 ];
			$items .= "\t<li class=\"zoc-blog zoc-blog--" . $colour . '">' . $this->link( $this->s( $p, 'url' ), $this->s( $p, 'title' ) ) . "</li>\n";
		}

		return $this->eyebrow( $this->s( $b, 'eyebrow' ), true )
			. $this->h( 2, 'zoc-h2 zoc-h2--xl zoc-center', $this->s( $b, 'title' ) )
			. $this->p( 'zoc-sub zoc-center', $this->s( $b, 'subtitle' ) )
			. '<ul class="zoc-blogs__list">' . "\n" . $items . "</ul>\n";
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
		$tag  = '' !== $this->s( $f, 'tag' ) ? $f['tag'] : (string) preg_replace( '/[^\p{L}\p{N}]+$/u', '', (string) strtok( trim( wp_strip_all_tags( (string) ( $this->context['title'] ?? '' ) ) ), ' ' ) );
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
			. ( '' !== $pills ? '<div class="zoc-faq__filters">' . "\n" . '<p class="zoc-faq__other">Other FAQs</p>' . "\n" . $pills . "</div>\n" : '' )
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

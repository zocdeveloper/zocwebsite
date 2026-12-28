<?php
/**
 * Theme bootstrap file.
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

namespace Zoctech\Theme;

use rtCamp\WPPrimitives\Contracts\Traits\{Singleton, Loader};
use Zoctech\Theme\Core\{Assets, Components, FeatureRegistry, Logger, Menu, Templates, ThemeSetup};

use Zoctech\Theme\Modules\Blocks\{Blocks, PageStyles};

use Zoctech\Theme\Modules\Media\{Images, Video};

/**
 * Class Main
 *
 * @since 1.0.0
 */
class Main {

	use Singleton;
	use Loader;

	/**
	 * List of classes to load.
	 */
	public const CLASSES = [
		Assets::class,
		Menu::class,
		ThemeSetup::class,
		Components::class,
		Templates::class,
		FeatureRegistry::class,
		Logger::class,
		Blocks::class,
		PageStyles::class,
		Images::class,
		Video::class,
		Modules\Shortcodes\CurrentYear::class,
		Modules\Shortcodes\ShortcodeBlock::class,
		Modules\Patterns\SyncedSections::class,
		Modules\Patterns\SplitTestimonials::class,
		Modules\Patterns\LinkPhotoSections::class,
		Modules\Typography\LineBreaks::class,
		Modules\Menus\MenuSeeder::class,
		Modules\Menus\MenuRenderer::class,
		Modules\Blog\SinglePost::class,
		Modules\Blog\AuthorProfile::class,
		Modules\Blog\SuccessStories::class,
		Modules\Admin\PluginNotices::class,
		Modules\Blocks\ButtonIcons::class,
		Modules\Blocks\FaqLinks::class,
		Modules\Course\CoursePage::class,
		Modules\Course\EnquiryForm::class,
	];

	/**
	 * Constructor.
	 */
	protected function __construct() {
		static::$instance = $this;
		$this->load( self::CLASSES );
	}
}

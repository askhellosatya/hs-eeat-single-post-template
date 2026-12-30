<?php
/**
 * Tests for the colour helper in src/Frontend/Frontend.php.
 *
 * @package HelloSatya\EEATPostTemplate
 */

namespace HelloSatya\EEATPostTemplate\Tests\Unit;

use HelloSatya\EEATPostTemplate\Frontend\Frontend;
use HelloSatya\EEATPostTemplate\Tests\TestCase;

/**
 * Frontend tests.
 */
class FrontendTest extends TestCase {

	public function test_contrast_follows_wcag() {
		$this->assertEqualsWithDelta( 21.0, Frontend::contrast( '#000', '#ffffff' ), 0.01 );
		$this->assertEqualsWithDelta( 1.0, Frontend::contrast( '#abcdef', '#abcdef' ), 0.01 );
		$this->assertGreaterThan( 4.5, Frontend::contrast( '#1d4ed8', '#ffffff' ), 'The default blue is readable.' );
		$this->assertLessThan( 4.5, Frontend::contrast( '#ffee58', '#ffffff' ), 'A pale yellow is not.' );
	}
}

<?php

namespace MediaWiki\Extension\WikiRAG\Tests\Unit\DataProvider;

use MediaWiki\Extension\WikiRAG\DataProvider\Deleted;
use MediaWiki\Page\PageIdentity;
use PHPUnit\Framework\TestCase;

/**
 * @covers \MediaWiki\Extension\WikiRAG\DataProvider\Deleted
 */
class DeletedTest extends TestCase {

	/**
	 * @param bool $exists
	 * @param bool $canProvide
	 * @return void
	 * @dataProvider provideData
	 * @covers       \MediaWiki\Extension\WikiRAG\DataProvider\Deleted::provideForRevision
	 * @covers       \MediaWiki\Extension\WikiRAG\DataProvider\Deleted::canProvideForPage
	 */
	public function testCanProvide( bool $exists, bool $canProvide ) {
		$page = $this->makePage( $exists );
		$provider = new Deleted();
		$this->assertEquals( $canProvide, $provider->canProvideForPage( $page ) );
	}

	/**
	 * @return array[]
	 */
	public static function provideData() {
		return [
			'existing' => [
				true,
				false,
			],
			'non-existing-page' => [
				false,
				true,
			],
		];
	}

	/**
	 * @param bool $exists
	 * @return PageIdentity
	 */
	private function makePage( bool $exists ): PageIdentity {
		$page = $this->createMock( PageIdentity::class );
		$page->method( 'exists' )->willReturn( $exists );
		return $page;
	}
}

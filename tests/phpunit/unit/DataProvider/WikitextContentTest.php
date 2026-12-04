<?php

namespace MediaWiki\Extension\WikiRAG\Tests\DataProvider;

use MediaWiki\Content\JsonContent;
use MediaWiki\Content\WikitextContent;
use MediaWiki\Page\PageIdentity;
use MediaWiki\Revision\RevisionLookup;
use MediaWiki\Revision\RevisionRecord;
use PHPUnit\Framework\TestCase;

/**
 * @covers \MediaWiki\Extension\WikiRAG\DataProvider\WikiTextContent
 */
class WikitextContentTest extends TestCase {

	/**
	 * @param bool $exists
	 * @param array $revisionLookup
	 * @param bool $canProvide
	 * @param string|null $text
	 * @return void
	 * @dataProvider provideData
	 * @covers \MediaWiki\Extension\WikiRAG\DataProvider\WikiTextContent::provideForRevision
	 * @covers \MediaWiki\Extension\WikiRAG\DataProvider\WikiTextContent::canProvideForPage
	 */
	public function testCanProvide(
		bool $exists, array $revisionLookup, bool $canProvide, ?string $text = null
	) {
		$page = $this->makePage( $exists );
		$revisionLookup = $this->getRevisionLookupMock( $page, ...$revisionLookup );
		$provider = new \MediaWiki\Extension\WikiRAG\DataProvider\WikiTextContent( $revisionLookup );
		$this->assertEquals( $canProvide, $provider->canProvideForPage( $page ) );
		if ( $canProvide ) {
			$this->assertEquals( $text, $provider->provideForRevision( $revisionLookup->getRevisionByTitle( $page ) ) );
		}
	}

	/**
	 * @return array[]
	 */
	public static function provideData() {
		return [
			'existing-page-wikitext' => [
				'exists' => true,
				'revisionLookup' => [ WikitextContent::class, 'MyContent' ],
				'canProcess' => true,
				'result' => 'MyContent',
			],
			'existing-page-non-wikitext' => [
				'exists' => true,
				'revisionLookup' => [ JsonContent::class, '{"key":"value"}' ],
				'canProcess' => false,
				'result' => null,
			],
			'non-existing-page' => [
				'exists' => false,
				'revisionLookup' => [ WikitextContent::class, 'MyContent' ],
				'canProcess' => false,
				'result' => null,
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

	/**
	 * @param PageIdentity $page
	 * @param string $contentClass
	 * @param string $text
	 * @return RevisionLookup
	 */
	private function getRevisionLookupMock( PageIdentity $page, string $contentClass, string $text ) {
		$revision = $this->createMock( RevisionRecord::class );
		$content = $this->createMock( $contentClass );
		$content->method( 'getText' )->willReturn( $text );
		$revision->method( 'getContent' )->willReturn( $content );

		$revisionLookup = $this->createMock( RevisionLookup::class );
		$revisionLookup->method( 'getRevisionByTitle' )
			->with( $page )
			->willReturn( $page->exists() ? $revision : null );

		return $revisionLookup;
	}
}

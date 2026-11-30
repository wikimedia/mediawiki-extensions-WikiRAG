<?php

namespace MediaWiki\Extension\WikiRAG\Tests\Unit;

use MediaWiki\Extension\WikiRAG\ResourceIdGenerator;
use MediaWiki\Page\PageIdentity;
use MediaWiki\Title\TitleFactory;
use MediaWiki\WikiMap\WikiMap;
use PHPUnit\Framework\TestCase;

/**
 * @covers \MediaWiki\Extension\WikiRAG\ResourceIdGenerator
 */
class ResourceIdGeneratorTest extends TestCase {

	/**
	 * @return void
	 */
	public function testGenerate() {
		$pageMock = $this->createMock( PageIdentity::class );
		$pageMock->method( 'getNamespace' )->willReturn( NS_HELP );
		$pageMock->method( 'getDBkey' )->willReturn( 'TestPage' );

		$base = ( new ResourceIdGenerator() )->getIdBase( $pageMock );
		$hash1 = ( new ResourceIdGenerator() )->generateResourceId( $pageMock );
		$hash2 = ( new ResourceIdGenerator() )->generateResourceId( $pageMock );

		// We are testing that hash is consistent for the same input and differs from the base
		$this->assertNotEquals( $base, $hash1 );
		$this->assertEquals( $hash1, $hash2 );

		// Assert hash is a valid for a filename
		$invalidRegex = '/[\\\\\/:*?"<>|\x00]/';
		$this->assertDoesNotMatchRegularExpression( $invalidRegex, $hash1 );
	}

	/**
	 * @return void
	 */
	public function testPageFromIdBaseRequiresMatchingWikiId(): void {
		$titleFactory = $this->createMock( TitleFactory::class );
		$titleFactory->expects( $this->never() )->method( 'makeTitleSafe' );

		$currentWiki = WikiMap::getCurrentWikiId();
		$otherWiki = $currentWiki === 'testwiki' ? 'otherwiki' : 'testwiki';
		$idBase = $otherWiki . '|0|Main_Page';

		$page = ( new ResourceIdGenerator() )->pageFromIdBase( $idBase, $titleFactory );

		$this->assertNull( $page );
	}

	/**
	 * @return void
	 */
	public function testPageFromIdBaseCanIgnoreWikiId(): void {
		$pageIdentity = $this->createMock( PageIdentity::class );
		$titleFactory = $this->createMock( TitleFactory::class );
		$titleFactory->expects( $this->once() )->method( 'makeTitleSafe' )
			->with( 0, 'Main_Page' )->willReturn( $pageIdentity );

		$currentWiki = WikiMap::getCurrentWikiId();
		$otherWiki = $currentWiki === 'testwiki' ? 'otherwiki' : 'testwiki';
		$idBase = $otherWiki . '|0|Main_Page';

		$page = ( new ResourceIdGenerator() )->pageFromIdBase( $idBase, $titleFactory, false );

		$this->assertSame( $pageIdentity, $page );
	}
}

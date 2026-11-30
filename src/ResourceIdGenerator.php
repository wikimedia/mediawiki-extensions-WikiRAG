<?php

namespace MediaWiki\Extension\WikiRAG;

use MediaWiki\Page\PageIdentity;
use MediaWiki\Title\TitleFactory;
use MediaWiki\WikiMap\WikiMap;

class ResourceIdGenerator {

	/**
	 * @param PageIdentity $page
	 * @return string
	 */
	public function getIdBase( PageIdentity $page ) {
		return $this->getIdBaseFromRaw( WikiMap::getCurrentWikiId(), $page->getNamespace(), $page->getDBkey() );
	}

	/**
	 * @param string $wikiId
	 * @param int $ns
	 * @param string $dbKey
	 * @return string
	 */
	public function getIdBaseFromRaw( string $wikiId, int $ns, string $dbKey ): string {
		return implode( '|', [
			$wikiId,
			$ns,
			$dbKey
		] );
	}

	/**
	 * @param string $idBase
	 * @param TitleFactory $titleFactory
	 * @param bool $checkWikiId
	 * @return PageIdentity|null
	 */
	public function pageFromIdBase(
		string $idBase,
		TitleFactory $titleFactory,
		bool $checkWikiId = true
	): ?PageIdentity {
		$bits = explode( '|', $idBase );
		if ( count( $bits ) !== 3 ) {
			return null;
		}
		[ $wikiId, $ns, $dbKey ] = $bits;
		if ( $checkWikiId && $wikiId !== WikiMap::getCurrentWikiId() ) {
			return null;
		}
		return $titleFactory->makeTitleSafe( (int)$ns, $dbKey );
	}

	/**
	 * Generate a unique resource ID based on provided page
	 *
	 * @param PageIdentity $page
	 * @return string
	 */
	public function generateResourceId( PageIdentity $page ): string {
		return sha1( $this->getIdBase( $page ) );
	}

}

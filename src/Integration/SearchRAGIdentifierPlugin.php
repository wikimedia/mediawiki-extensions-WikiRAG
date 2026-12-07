<?php

namespace MediaWiki\Extension\WikiRAG\Integration;

use BS\ExtendedSearch\ISearchSource;
use BS\ExtendedSearch\Lookup;
use BS\ExtendedSearch\Plugin\IFormattingModifier;
use BS\ExtendedSearch\Plugin\ISearchPlugin;
use BS\ExtendedSearch\SearchResult;
use BS\ExtendedSearch\Source\WikiPages;
use MediaWiki\Extension\WikiRAG\ResourceIdGenerator;
use MediaWiki\Title\TitleFactory;
use MediaWiki\WikiMap\WikiMap;

class SearchRAGIdentifierPlugin implements ISearchPlugin, IFormattingModifier {
	/** @var ResourceIdGenerator */
	private readonly ResourceIdGenerator $idGenerator;

	/** @var string */
	private readonly string $wikiId;

	public function __construct(
		private readonly TitleFactory $titleFactory
	) {
		$this->idGenerator = new ResourceIdGenerator();
		$this->wikiId = WikiMap::getCurrentWikiId();
	}

	/**
	 * @inheritDoc
	 */
	public function formatFulltextResult(
		array &$result,
		SearchResult $resultObject,
		ISearchSource $source,
		Lookup $lookup
	): void {
		if ( !( $source instanceof WikiPages ) ) {
			return;
		}
		if ( $result['namespace'] < NS_MAIN ) {
			return;
		}

		// This is necessary as DB key is not reliably available in the result object -.-
		$localTitle = $this->titleFactory->newFromText(
			$result[ 'prefixed_title' ],
			defaultNamespace: $result['namespace']
		);
		if ( !$localTitle ) {
			return;
		}
		// Optional: add indexability check, although in most cases it won't matter and will cause performance decrease
		$dbKey = $localTitle->getDBkey();
		$namespace = $localTitle->getNamespace();
		$wikiId = $result['wiki_id'];

		$result['rag_id'] = $this->idGenerator->getIdBaseFromRaw( $wikiId, $namespace, $dbKey );
	}

	/**
	 * @inheritDoc
	 */
	public function formatAutocompleteResults( array &$results, array $searchData ): void {
		// NOOP
	}

	/**
	 * @inheritDoc
	 */
	public function modifyResultStructure( array &$resultStructure, ISearchSource $source ): void {
		// NOOP
	}
}

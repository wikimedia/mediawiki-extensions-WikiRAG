<?php

namespace MediaWiki\Extension\WikiRAG\Hook;

use MediaWiki\Extension\WikiRAG\ResourceIdGenerator;
use MediaWiki\WikiMap\WikiMap;
use MWStake\MediaWiki\Component\CommonWebAPIs\Data\TitleQueryStore\TitleRecord;
use MWStake\MediaWiki\Component\CommonWebAPIs\Hook\MWStakeCommonWebAPIsQueryStoreResultHook;
use MWStake\MediaWiki\Component\CommonWebAPIs\Rest\TitleQueryStore;

class AddRAGIdToTitleStore implements MWStakeCommonWebAPIsQueryStoreResultHook {
	/**
	 * @inheritDoc
	 */
	public function onMWStakeCommonWebAPIsQueryStoreResult( $store, &$result ) {
		if ( !( $store instanceof TitleQueryStore ) ) {
			return;
		}
		$data = $result->getRecords();
		foreach ( $data as &$record ) {

			$resourceId = ( new ResourceIdGenerator() )->getIdBaseFromRaw(
				$record->get( TitleRecord::WIKI_ID ) ?? WikiMap::getCurrentWikiId(),
				$record->get( TitleRecord::PAGE_NAMESPACE ),
				$record->get( TitleRecord::PAGE_DBKEY )
			);
			$record->set( 'rag_id', $resourceId );
		}
	}
}

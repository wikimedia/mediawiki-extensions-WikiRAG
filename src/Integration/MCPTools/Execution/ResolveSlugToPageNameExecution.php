<?php

namespace MediaWiki\Extension\WikiRAG\Integration\MCPTools\Execution;

use InvalidArgumentException;
use MediaWiki\Extension\WikiMCPTools\IMcpTool;
use MediaWiki\Extension\WikiMCPTools\IMcpToolExecutor;
use MediaWiki\Extension\WikiRAG\ResourceIdGenerator;
use MediaWiki\Title\TitleFactory;

class ResolveSlugToPageNameExecution implements IMcpToolExecutor {

	/**
	 * @param TitleFactory $titleFactory
	 */
	public function __construct(
		private readonly TitleFactory $titleFactory
	) {
	}

	/**
	 * @param IMcpTool $tool
	 * @param array $input
	 * @return array
	 */
	public function execute( IMcpTool $tool, array $input ): array {
		$resourceIdGenerator = new ResourceIdGenerator();
		$page = $resourceIdGenerator->pageFromIdBase(
			$input['slug'] ?? '',
			$this->titleFactory,
			checkWikiId: false
		);
		if ( !$page ) {
			throw new InvalidArgumentException( 'Invalid slug or no page can be resolved from slug.' );
		}

		$title = $this->titleFactory->makeTitleSafe( $page->getNamespace(), $page->getDBkey() );
		if ( !$title ) {
			throw new InvalidArgumentException( 'Slug resolves to an invalid page title.' );
		}

		return [
			'title' => $title->getPrefixedText(),
		];
	}
}

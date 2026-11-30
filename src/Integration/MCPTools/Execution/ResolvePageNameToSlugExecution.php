<?php

namespace MediaWiki\Extension\WikiRAG\Integration\MCPTools\Execution;

use MediaWiki\Extension\WikiMCPTools\IMcpTool;
use MediaWiki\Extension\WikiMCPTools\IMcpToolExecutor;
use MediaWiki\Extension\WikiMCPTools\PageResolver;
use MediaWiki\Extension\WikiRAG\ResourceIdGenerator;

class ResolvePageNameToSlugExecution implements IMcpToolExecutor {

	/**
	 * @param PageResolver $pageResolver
	 */
	public function __construct(
		private readonly PageResolver $pageResolver
	) {
	}

	/**
	 * @param IMcpTool $tool
	 * @param array $input
	 * @return array
	 */
	public function execute( IMcpTool $tool, array $input ): array {
		$page = $this->pageResolver->resolve( $input );

		$resourceIdGenerator = new ResourceIdGenerator();
		return [
			'slug' => $resourceIdGenerator->getIdBase( $page ),
		];
	}
}

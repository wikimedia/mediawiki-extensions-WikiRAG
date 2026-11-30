<?php

namespace MediaWiki\Extension\WikiRAG\Hook;

use MediaWiki\Extension\WikiMCPTools\ToolRegistry;
use MediaWiki\Extension\WikiRAG\Integration\MCPTools\ResolvePageNameToSlug;
use MediaWiki\Extension\WikiRAG\Integration\MCPTools\ResolveSlugToPageName;
use MediaWiki\Hook\MediaWikiServicesHook;

class RegisterMCPTools implements MediaWikiServicesHook {

	/**
	 * @inheritDoc
	 */
	public function onMediaWikiServices( $services ): void {
		if ( !$services->hasService( 'MCP.ToolRegistry' ) ) {
			return;
		}
		/** @var ToolRegistry $toolRegistry */
		$toolRegistry = $services->getService( 'MCP.ToolRegistry' );
		$toolRegistry->registerTool( new ResolvePageNameToSlug() );
		$toolRegistry->registerTool( new ResolveSlugToPageName() );
	}
}

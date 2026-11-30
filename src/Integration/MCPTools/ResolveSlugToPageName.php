<?php

namespace MediaWiki\Extension\WikiRAG\Integration\MCPTools;

use MediaWiki\Extension\WikiMCPTools\ExecutionHandler\DirectExecution;
use MediaWiki\Extension\WikiMCPTools\FieldSchema;
use MediaWiki\Extension\WikiMCPTools\IMcpTool;
use MediaWiki\Extension\WikiMCPTools\IMcpToolExecutionHandler;
use MediaWiki\Extension\WikiMCPTools\ToolDefinition;
use MediaWiki\Extension\WikiRAG\Integration\MCPTools\Execution\ResolveSlugToPageNameExecution;

class ResolveSlugToPageName implements IMcpTool {

	/**
	 * @return string
	 */
	public function getKey(): string {
		return 'resolveSlugToPagename';
	}

	/**
	 * @return ToolDefinition
	 */
	public function getDefinition(): ToolDefinition {
		$inputSchema = ( new FieldSchema() )
			->addString( 'slug', 'Slug to resolve. Expected format is "wiki_id|namespace_id|db_key"' );

		$outputSchema = ( new FieldSchema() )
			->addString( 'title', 'Resolved page title' );

		return new ToolDefinition(
			'Resolve page slug identifier to a page title',
			'Parses "wiki_id|namespace_id|db_key" and returns the page title',
			$inputSchema,
			$outputSchema
		);
	}

	/**
	 * @return IMcpToolExecutionHandler
	 */
	public function getExecutionMethod(): IMcpToolExecutionHandler {
		return new DirectExecution( [
			'class' => ResolveSlugToPageNameExecution::class,
			'services' => [ 'TitleFactory' ]
		] );
	}
}

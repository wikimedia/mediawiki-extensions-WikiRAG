<?php

namespace MediaWiki\Extension\WikiRAG\Integration\MCPTools;

use MediaWiki\Extension\WikiMCPTools\ExecutionHandler\DirectExecution;
use MediaWiki\Extension\WikiMCPTools\FieldSchema;
use MediaWiki\Extension\WikiMCPTools\IMcpTool;
use MediaWiki\Extension\WikiMCPTools\IMcpToolExecutionHandler;
use MediaWiki\Extension\WikiMCPTools\ToolDefinition;
use MediaWiki\Extension\WikiRAG\Integration\MCPTools\Execution\ResolvePageNameToSlugExecution;

class ResolvePageNameToSlug implements IMcpTool {

	/**
	 * @return string
	 */
	public function getKey(): string {
		return 'resolvePageNameToSlug';
	}

	/**
	 * @return ToolDefinition
	 */
	public function getDefinition(): ToolDefinition {
		$inputSchema = ( new FieldSchema() )
			->addString( 'title', 'Title of the page to resolve' );

		$outputSchema = ( new FieldSchema() )
			->addString( 'slug', 'Slug of the resolved page' );

		return new ToolDefinition(
			'Resolve page title to a page slug identifier',
			'Slug is a unique page identifier used in some tools. It\'s format is "wiki_id|namespace_id|db_key"',
			$inputSchema,
			$outputSchema
		);
	}

	/**
	 * @return IMcpToolExecutionHandler
	 */
	public function getExecutionMethod(): IMcpToolExecutionHandler {
		return new DirectExecution( [
			'class' => ResolvePageNameToSlugExecution::class,
			'services' => [ 'MCP.PageResolver' ]
		] );
	}
}

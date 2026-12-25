<?php
// This file is generated. Do not modify it manually.
return array(
	'json-ld-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'json-ld-block/json-ld-block',
		'version' => '0.1.0',
		'title' => 'JSON-LD',
		'category' => 'widgets',
		'icon' => 'paperclip',
		'description' => 'Allow arbitrary JSON-LD to be embedded into posts',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'attributes' => array(
			'json' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'textdomain' => 'json-ld-block',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'render' => 'file:./render.php'
	)
);

<?php

 use Contao\ArrayUtil;
 use Contao\System;
 use Symfony\Component\HttpFoundation\Request;

 use Jonnysp\Vegas\Model\VegasModel;
 use Jonnysp\Vegas\Model\VegasSlidesModel;

$GLOBALS['TL_MODELS']['tl_vegas'] = VegasModel::class;
$GLOBALS['TL_MODELS']['tl_vegas_slides'] = VegasSlidesModel::class;

$GLOBALS['BE_MOD']['vegas']['vegas' ] = array
(
	'tables' => array('tl_vegas', 'tl_vegas_slides')
);

/**
 * Style sheet
 */
if (System::getContainer()->get('contao.routing.scope_matcher')
	->isBackendRequest(System::getContainer()->get('request_stack')->getCurrentRequest() ?? Request::create(''))
)  
{
	$GLOBALS['TL_CSS'][] = 'bundles/jonnyspvegas/vegas/vegasbe.css|static';
};


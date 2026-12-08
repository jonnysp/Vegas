<?php

 use Contao\ArrayUtil;

  use Jonnysp\Vegas\Model\VegasModel;
 use Jonnysp\Vegas\Model\VegasSlidesModel;

$GLOBALS['TL_MODELS']['tl_vegas'] = VegasModel::class;
$GLOBALS['TL_MODELS']['tl_vegas_slides'] = VegasSlidesModel::class;

$GLOBALS['BE_MOD']['vegas']['vegas' ] = array
(
	'tables' => array('tl_vegas', 'tl_vegas_slides')
);


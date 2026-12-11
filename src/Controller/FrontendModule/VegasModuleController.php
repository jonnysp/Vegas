<?php
namespace Jonnysp\Vegas\Controller\FrontendModule;

use Contao\ModuleModel;
use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\FilesModel;
use Contao\System;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Jonnysp\Vegas\Model\VegasModel;
use Jonnysp\Vegas\Model\VegasSlidesModel;

#[AsFrontendModule(
    category: 'vegas',
    template: 'mod_vegas',
    backendTemplate: 'be_wildcard'
)]
class VegasModuleController extends AbstractFrontendModuleController
{
    protected function getResponse(
        FragmentTemplate $template,
        ModuleModel $model,
        Request $request
    ): Response
    {

        $GLOBALS['TL_CSS'][] = 'bundles/jonnyspvegas/vegas/vegas.css|static';
        $GLOBALS['TL_JAVASCRIPT'][] = 'bundles/jonnyspvegas/vegas/vegas.iife.min.js|static';

        // 1. Backend-Wildcard-Titel setzen (falls im Backend aufgerufen)   
        if ($request && System::getContainer()->get('contao.routing.scope_matcher')->isBackendRequest($request)) {
            $objVegas = VegasModel::findByPK($model->vegas);
            $wildcard = '### Vegas ###';

            if (null !== $objVegas) {
                $wildcard = '### Vegas: ' . $objVegas->title . ' ###';
            }

            $template->set('wildcard', $wildcard);

            return $template->getResponse();
        }
    
        $config = '';

        if (null === ($vegas = VegasModel::findByPK($model->vegas))) {
            $template->set('vegasconfig', $config);
            return $template->getResponse();
        }

        $config .= 'vegas("' . html_entity_decode((string) $vegas->target) . '",';
        
        $slides = [];
        $slides['preload'] = (bool) $vegas->preload;
        $slides['timer'] = (bool) $vegas->timer;
        $slides['autoplay'] = (bool) $vegas->autoplay;
        $slides['delay'] = (int) $vegas->delay;
        $slides['loop'] = (bool) $vegas->looop;
        $slides['shuffle'] = (bool) $vegas->shuffle;
        $slides['transition'] = $vegas->transition;
        $slides['animation'] = $vegas->animation;
        $slides['align'] = $vegas->align;
        $slides['valign'] = $vegas->valign;
        $slides['cover'] = ($vegas->cover === 'true' || $vegas->cover === 'false') ? (bool) $vegas->cover : $vegas->cover;
        $slides['transitionDuration'] = is_numeric($vegas->transitionDuration) ? (int) $vegas->transitionDuration : $vegas->transitionDuration;
        $slides['animationDuration'] = is_numeric($vegas->animationDuration) ? (int) $vegas->animationDuration : $vegas->animationDuration;

        if ($vegas->firstTransition !== '') {
            $slides['firstTransition'] = is_numeric($vegas->firstTransition) ? (int) $vegas->firstTransition : $vegas->firstTransition;
        }

        if ($vegas->firstTransitionDuration !== '') {
            $slides['firstTransitionDuration'] = is_numeric($vegas->firstTransitionDuration) ? (int) $vegas->firstTransitionDuration : $vegas->firstTransitionDuration;
        }

        if ($vegas->color !== '') {
            $slides['color'] = '#' . $vegas->color;
        }

        if ($vegas->overlay !== '') {
            $slides['overlay'] = $request->getBasePath() . '/bundles/jonnyspvegas/vegas/overlays/' . $vegas->overlay . '.png';
        }

        $images = VegasSlidesModel::findBy(['pid=?', 'published=?'], [$vegas->id, '1'], ['order' => 'sorting ASC']);

        if (null !== $images) {
            foreach ($images as $value) {
                $fileModel = FilesModel::findByPk($value->src);
                $slide = [];
                $slide['src'] = $fileModel ? $request->getBasePath() . '/' . $fileModel->path : '';

                $fileVideo = FilesModel::findByPk($value->video);
                if ($fileVideo) {
                    $videoPath = $request->getBasePath() . '/' . $fileVideo->path;
                    
                    $slide['video'] = [
                        'src' => [
                            $videoPath
                        ],
                        'loop' => (bool) $value->videoloop,
                        'mute' => true, // Standardmäßig stummgeschaltet, da Autoplay sonst nicht funktioniert
                    ];
                }


                $slide['align'] = $value->align;
                $slide['valign'] = $value->valign;

                if ($value->transition !== '') {
                    $slide['transition'] = $value->transition;
                }
                if ($value->animation !== '') {
                    $slide['animation'] = $value->animation;
                }
                if ($value->transitionDuration !== '') {
                    $slide['transitionDuration'] = is_numeric($value->transitionDuration) ? (int) $value->transitionDuration : $value->transitionDuration;
                }
                if ($value->animationDuration !== '') {
                    $slide['animationDuration'] = is_numeric($value->animationDuration) ? (int) $value->animationDuration : $value->animationDuration;
                }

                $slides['slides'][] = $slide;
            }
        }

        $config .= json_encode($slides);
        $config .= ');';

        // Variable ans Template übergeben
        $template->set('vegasconfig', $config);

        return $template->getResponse();
    }
}
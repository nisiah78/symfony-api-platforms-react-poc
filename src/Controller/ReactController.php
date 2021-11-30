<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * this controller is used to display the react route on the symfony side
 *
 * Class ReactController
 * @package App\Controller
 */
class ReactController extends AbstractController
{
    /**
     * @Route("/{reactRoute}", methods={"GET"}, name="react",requirements={"reactRoute"="partner|store|offer"} ,defaults={"reactRoute": null})
     */
    public function index(): Response
    {
        return $this->render('react/index.html.twig', []);
    }
    /**
     * handle react route param but display the same template
     *
     * @Route("/{reactRoute}/{reactRouteParam}",methods={"GET"}, name="react_sub_route" ,requirements={"reactRoute"="partner|store|offer"} , defaults={"reactRouteParam" : null})
     * @Route("/{reactRoute}/{reactRouteParam}/{reactRouteParam2}",methods={"GET"}, name="react_sub_route_2" ,requirements={"reactRoute"="partner|store|offer"} , defaults={"reactRouteParam2" : null})
     */
    public function reactSubRoute(): Response
    {
        return $this->render('react/index.html.twig', []);
    }
}

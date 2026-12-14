<?php

namespace App\Controller;

use App\Bus\QueryBusInterface;
use App\Exception\GroupAccessDeniedException;
use App\Exception\GroupNotFoundException;
use App\Model\Group;
use App\Query\GetGroupDetailsQuery;
use App\Query\GetGroupsOverviewQuery;
use App\ReadModel\GroupDetails;
use App\ReadModel\GroupsOverview;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\Routing\Attribute\Route;

final class SocialController extends AbstractController
{
    public function __construct(private readonly QueryBusInterface $queryBus)
    {
    }

    #[Route('/social', name: 'social', methods: ['GET'])]
    public function index(): Response
    {
        /** @var GroupsOverview $overview */
        $overview = $this->queryBus->ask(new GetGroupsOverviewQuery());

        // POC : annuaire des groupes rejoignables, envoyé au navigateur pour simuler "Rejoindre"
        $joinable = array_map(fn (Group $g) => [
            'code' => $g->code,
            'name' => $g->name,
            'visibility' => $g->visibility,
            'memberCount' => $g->memberCount(),
            'url' => $this->generateUrl('social_group', ['id' => $g->id]),
        ], $overview->joinable);

        return $this->render('social/index.html.twig', [
            'groups' => $overview->myGroups,
            'joinable' => $joinable,
            'codes' => $overview->codes,
            'code_pattern' => Group::CODE_PATTERN,
        ]);
    }

    #[Route('/social/groupes/{id}', name: 'social_group', requirements: ['id' => '[a-z0-9-]+'], methods: ['GET'])]
    public function group(string $id): Response
    {
        try {
            /** @var GroupDetails $details */
            $details = $this->queryBus->ask(new GetGroupDetailsQuery($id));
        } catch (GroupNotFoundException $e) {
            throw $this->createNotFoundException($e->getMessage(), $e);
        } catch (GroupAccessDeniedException $e) {
            // POC sans authentification : simple 403 (avec SecurityBundle branché, ce sera un Voter)
            throw new AccessDeniedHttpException($e->getMessage(), $e);
        }

        return $this->render('social/group.html.twig', [
            'group' => $details->group,
            'messages' => $details->messages,
            'replies' => $details->replies,
            'week' => $details->week,
        ]);
    }
}

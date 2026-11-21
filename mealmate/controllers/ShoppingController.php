<?php

namespace Controllers;

use Repositories\PlanRepository;
use Repositories\ShoppingRepository;
use Services\PlanService;
use Services\ShoppingService;

class ShoppingController extends BaseController
{
    private ShoppingService $shoppingService;
    private PlanService $planService;

    public function __construct()
    {
        $plans = new PlanRepository();
        $this->shoppingService = new ShoppingService(new ShoppingRepository(), $plans);
        $this->planService = new PlanService($plans, new \Repositories\RecipeRepository());
    }

    public function index(): void
    {
        require_login();
        $user = current_user();
        $uid = (int)$user['id'];

        $week = $this->planService->weekFor($uid,
            $_GET['week'] ?? $_POST['week'] ?? '');
        $weekIso = $week['week_iso'];

        if ($this->isPost()) {
            csrf_check();
            switch ($_POST['action'] ?? '') {
                case 'add_item':
                    if ($this->shoppingService->addCustomItem($uid, $weekIso,
                            (string)($_POST['name'] ?? ''))) {
                        flash_set('ok', 'Item added.');
                    }
                    break;
                case 'del_item':
                    $this->shoppingService->deleteCustomItem((int)($_POST['item_id'] ?? 0), $uid);
                    flash_set('ok', 'Item removed.');
                    break;
            }
            redirect(url('shopping?week=' . $weekIso));
        }

        $list = $this->shoppingService->listForWeek($uid, $weekIso);

        $this->renderView('shopping', [
            'page_title'   => 'Shopping list',
            'week'         => $week,
            'items'        => $list['items'],
            'checked'      => $list['checked'],
            'custom_items' => $list['custom_items'],
            'meal_count'   => $list['meal_count'],
        ]);
    }

    public function check(): void
    {
        header('Content-Type: application/json');
        if (!$this->isPost()) {
            $this->json(['ok' => false], 405);
        }
        csrf_check();
        $user = current_user();
        if (!$user) {
            $this->json(['ok' => false], 401);
        }

        $week = $_POST['week'] ?? '';
        $key = trim((string)($_POST['key'] ?? ''));
        $on = ($_POST['checked'] ?? '') === '1';

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $week) || $key === '' || mb_strlen($key) > 200) {
            $this->json(['ok' => false], 422);
        }

        $ok = $this->shoppingService->setChecked((int)$user['id'], $week, $key, $on);
        $this->json(['ok' => $ok], $ok ? 200 : 404);
    }
}

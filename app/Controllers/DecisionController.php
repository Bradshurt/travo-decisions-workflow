<?php

class DecisionController extends Controller
{
    private Decision $decisionModel;
    private Project $projectModel;

    public function __construct()
    {
        $this->decisionModel = new Decision();
        $this->projectModel = new Project();
    }

    private function checkOwnership(int $projectId): array
    {
        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $project = $this->projectModel->getById($projectId);
        if (!$project) {
            header('Location: ' . BASE_URL . '/projects');
            exit;
        }

        if ($project['user_id'] !== Auth::id()) {
            header('Location: ' . BASE_URL . '/projects');
            exit;
        }

        return $project;
    }

    public function index(int $projectId): void
    {
        $project = $this->checkOwnership($projectId);
        $decisions = $this->decisionModel->findByProject($projectId);

        $this->view('decisions/index', [
            'project'   => $project,
            'decisions' => $decisions,
        ]);
    }

    public function create(int $projectId): void
    {
        $project = $this->checkOwnership($projectId);
        $this->view('decisions/create', ['project' => $project]);
    }

    public function store(int $projectId): void
    {
        $project = $this->checkOwnership($projectId);

        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($title)) {
            Notification::setFlash('Le titre est obligatoire.', 'error');
            header('Location: ' . BASE_URL . '/projects/' . $projectId . '/decisions/create');
            exit;
        }

        $id = $this->decisionModel->create($projectId, Auth::id(), $title, $description);

        Notification::setFlash('Décision créée.', 'success');
        header('Location: ' . BASE_URL . '/projects/' . $projectId . '/decisions/' . $id);
        exit;
    }

    public function show(int $projectId, int $decisionId): void
    {
        $project  = $this->checkOwnership($projectId);
        $decision = $this->decisionModel->findById($decisionId);

        if (!$decision || $decision['project_id'] !== $projectId) {
            header('Location: ' . BASE_URL . '/projects/' . $projectId . '/decisions');
            exit;
        }

        $logModel = new DecisionLog();
        $logs     = $logModel->findByDecision($decisionId);

        $this->view('decisions/show', [
            'project'     => $project,
            'decision'    => $decision,
            'logs'        => $logs,
            'transitions' => Decision::TRANSITIONS,
        ]);
    }

    public function transition(int $projectId, int $decisionId): void
    {
        $this->checkOwnership($projectId);

        $newStatus = trim($_POST['status'] ?? '');
        $comment   = trim($_POST['comment'] ?? '');

        try {
            $this->decisionModel->transition($decisionId, Auth::id(), $newStatus, $comment);
            Notification::setFlash('Statut mis à jour.', 'success');
        } catch (Exception $e) {
            Notification::setFlash($e->getMessage(), 'error');
        }

        header('Location: ' . BASE_URL . '/projects/' . $projectId . '/decisions/' . $decisionId);
        exit;
    }

    public function destroy(int $projectId, int $decisionId): void
    {
        $this->checkOwnership($projectId);

        try {
            $this->decisionModel->delete($decisionId);
            Notification::setFlash('Décision supprimée.', 'success');
        } catch (Exception $e) {
            Notification::setFlash($e->getMessage(), 'error');
        }

        header('Location: ' . BASE_URL . '/projects/' . $projectId . '/decisions');
        exit;
    }
}
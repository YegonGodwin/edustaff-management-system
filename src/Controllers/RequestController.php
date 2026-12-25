<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Session;
use App\Models\StaffRequest;
use App\Models\Deployment;
use App\Models\Promotion;

/**
 * Request Controller
 * Admin console for reviewing teacher leave applications,
 * transfer requests, and pending deployment orders.
 */
class RequestController
{
    private StaffRequest $requestModel;
    private Deployment $deploymentModel;

    public function __construct()
    {
        $this->requestModel = new StaffRequest();
        $this->deploymentModel = new Deployment();
    }

    /**
     * Approval inbox: leave applications and transfer requests
     */
    public function index(): void
    {
        self::requireStaff();

        $status = trim($_GET['status'] ?? 'pending');
        $validStatuses = ['', 'pending', 'approved', 'rejected'];
        if (!in_array($status, $validStatuses, true)) {
            $status = 'pending';
        }
        $search = trim($_GET['search'] ?? '');

        $leaves = $this->requestModel->leaveQueue($status, $search);
        $transfers = $this->requestModel->transferQueue($status, $search);

        $leaveBreakdown = $this->requestModel->leaveStatusBreakdown();
        $transferBreakdown = $this->requestModel->transferStatusBreakdown();

        $pendingLeaves = (int)($leaveBreakdown['pending'] ?? 0);
        $pendingTransfers = (int)($transferBreakdown['pending'] ?? 0);
        $pendingDeployments = $this->deploymentModel->countByStatus('pending');

        View::renderWithLayout('requests/index', [
            'title' => 'Requests - Teacher Management System',
            'pageTitle' => 'Requests',
            'leaves' => $leaves,
            'transfers' => $transfers,
            'leaveBreakdown' => $leaveBreakdown,
            'transferBreakdown' => $transferBreakdown,
            'statusFilter' => $status,
            'searchFilter' => $search,
            'stats' => [
                'pending_deployments' => $pendingDeployments,
                'pending_transfers' => $pendingTransfers,
                'pending_leaves' => $pendingLeaves,
                'pending_promotions' => (new Promotion())->countPending(),
            ],
        ]);
    }

    /**
     * Approve or reject a leave application
     */
    public function decideLeave(string $id): void
    {
        self::requireStaff();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/requests');
            exit;
        }

        $decision = $_POST['decision'] ?? '';
        $leaveId = (int)$id;

        if (!in_array($decision, ['approved', 'rejected'], true)) {
            Session::flash('error', 'Invalid leave decision');
            header('Location: /teacher-management-system/public/requests');
            exit;
        }

        $ok = $this->requestModel->decideLeave($leaveId, $decision, (int)Session::get('user_id'));

        if ($ok) {
            Session::flash('success', 'Leave application ' . ($decision === 'approved' ? 'approved' : 'rejected') . ' successfully');
        } else {
            Session::flash('error', 'Leave application not found or already reviewed');
        }

        $this->redirectBack();
    }

    /**
     * Approve or reject a transfer request; approval also moves the posting
     */
    public function decideTransfer(string $id): void
    {
        self::requireStaff();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/requests');
            exit;
        }

        $decision = $_POST['decision'] ?? '';
        $comments = trim($_POST['review_comments'] ?? '');
        $transferId = (int)$id;

        if (!in_array($decision, ['approved', 'rejected'], true)) {
            Session::flash('error', 'Invalid transfer decision');
            header('Location: /teacher-management-system/public/requests');
            exit;
        }

        $transfer = $this->requestModel->findTransfer($transferId);

        if (!$transfer) {
            Session::flash('error', 'Transfer request not found');
            $this->redirectBack();
        }

        $reviewerId = (int)Session::get('user_id');
        $ok = $this->requestModel->decideTransfer($transferId, $decision, $reviewerId, $comments);

        if (!$ok) {
            Session::flash('error', 'Transfer request not found or already reviewed');
            $this->redirectBack();
        }

        if ($decision === 'approved') {
            $deploymentId = $this->requestModel->applyTransfer(
                (int)$transfer['teacher_id'],
                (int)$transfer['current_school_id'],
                (int)$transfer['requested_school_id'],
                $reviewerId
            );

            if ($deploymentId) {
                Session::flash('success', 'Transfer approved; new posting created at ' . $transfer['requested_school_name']);
            } else {
                Session::flash('warning', 'Transfer approved, but the posting change could not be applied automatically. Update the deployment manually.');
            }
        } else {
            Session::flash('success', 'Transfer request rejected');
        }

        $this->redirectBack();
    }

    /**
     * Send staff users back to the admin console entry point
     */
    private function redirectBack(): void
    {
        $status = trim($_POST['return_status'] ?? $_GET['status'] ?? 'pending');
        if (!in_array($status, ['', 'pending', 'approved', 'rejected'], true)) {
            $status = 'pending';
        }
        header('Location: /teacher-management-system/public/requests' . ($status !== '' ? '?status=' . urlencode($status) : ''));
        exit;
    }

    /**
     * Require a non-teacher (admin/manager) session
     */
    private static function requireStaff(): void
    {
        AuthController::requireAuth();

        if (Session::get('role') === 'teacher') {
            Session::flash('error', 'Request approvals are handled by administrative staff');
            header('Location: /teacher-management-system/public/teacher/dashboard');
            exit;
        }
    }
}

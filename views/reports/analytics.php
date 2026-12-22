<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>System Analytics</h2>
    <a href="/reports" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Reports
    </a>
</div>

<!-- Overview Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-primary"><?= $stats['total_teachers'] ?? 0 ?></h3>
                <p class="text-muted mb-0">Total Teachers</p>
                <small class="text-success"><?= $stats['active_teachers'] ?? 0 ?> active</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-info"><?= $stats['total_schools'] ?? 0 ?></h3>
                <p class="text-muted mb-0">Total Schools</p>
                <small class="text-muted"><?= $stats['total_capacity'] ?? 0 ?> capacity</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-success"><?= $stats['active_deployments'] ?? 0 ?></h3>
                <p class="text-muted mb-0">Active Deployments</p>
                <small class="text-warning"><?= $stats['pending_deployments'] ?? 0 ?> pending</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-warning"><?= number_format($stats['vacancy_rate'] ?? 0, 1) ?>%</h3>
                <p class="text-muted mb-0">Vacancy Rate</p>
                <small class="text-muted"><?= $stats['vacant_positions'] ?? 0 ?> positions</small>
            </div>
        </div>
    </div>
</div>

<!-- Teacher Distribution -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Teachers by Level</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Level</th>
                            <th class="text-end">Count</th>
                            <th class="text-end">Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($by_level as $item): ?>
                            <?php
                                $percentage = $stats['total_teachers'] > 0 
                                    ? ($item['count'] / $stats['total_teachers'] * 100) 
                                    : 0;
                            ?>
                            <tr>
                                <td><?= ucfirst($item['level']) ?></td>
                                <td class="text-end"><?= $item['count'] ?></td>
                                <td class="text-end">
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-info" role="progressbar" 
                                             style="width: <?= $percentage ?>%"
                                             aria-valuenow="<?= $percentage ?>" aria-valuemin="0" aria-valuemax="100">
                                            <?= number_format($percentage, 1) ?>%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Schools by Type</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th class="text-end">Count</th>
                            <th class="text-end">Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($by_school_type as $item): ?>
                            <?php
                                $percentage = $stats['total_schools'] > 0 
                                    ? ($item['count'] / $stats['total_schools'] * 100) 
                                    : 0;
                            ?>
                            <tr>
                                <td><?= ucfirst($item['type']) ?></td>
                                <td class="text-end"><?= $item['count'] ?></td>
                                <td class="text-end">
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: <?= $percentage ?>%"
                                             aria-valuenow="<?= $percentage ?>" aria-valuemin="0" aria-valuemax="100">
                                            <?= number_format($percentage, 1) ?>%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Performance Ratings (Last 30 Days)</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_performance)): ?>
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Teacher</th>
                                <th>Date</th>
                                <th class="text-end">Rating</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($recent_performance, 0, 5) as $perf): ?>
                                <?php
                                    $rating = (float)$perf['overall_rating'];
                                    $badge_class = $rating >= 4 ? 'bg-success' : ($rating >= 3 ? 'bg-info' : 'bg-warning');
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($perf['teacher_name']) ?></td>
                                    <td><?= date('M d', strtotime($perf['evaluation_date'])) ?></td>
                                    <td class="text-end">
                                        <span class="badge <?= $badge_class ?>"><?= number_format($rating, 1) ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php if (count($recent_performance) > 5): ?>
                        <div class="text-center mt-2">
                            <small class="text-muted">Showing 5 of <?= count($recent_performance) ?> evaluations</small>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-muted text-center py-3">No recent evaluations</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Attendance Overview (Last 30 Days)</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th class="text-end">Count</th>
                            <th class="text-end">Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $total_records = array_sum(array_column($attendance_summary, 'count'));
                            $status_labels = [
                                'present' => 'Present',
                                'absent' => 'Absent',
                                'late' => 'Late',
                                'sick_leave' => 'Sick Leave',
                                'annual_leave' => 'Annual Leave',
                                'official_duty' => 'Official Duty',
                                'unpaid_leave' => 'Unpaid Leave'
                            ];
                            $status_colors = [
                                'present' => 'success',
                                'absent' => 'danger',
                                'late' => 'warning',
                                'sick_leave' => 'info',
                                'annual_leave' => 'info',
                                'official_duty' => 'primary',
                                'unpaid_leave' => 'secondary'
                            ];
                        ?>
                        <?php foreach ($attendance_summary as $item): ?>
                            <?php
                                $rate = $total_records > 0 ? ($item['count'] / $total_records * 100) : 0;
                                $color = $status_colors[$item['status']] ?? 'secondary';
                            ?>
                            <tr>
                                <td><?= $status_labels[$item['status']] ?? ucfirst($item['status']) ?></td>
                                <td class="text-end"><?= $item['count'] ?></td>
                                <td class="text-end">
                                    <span class="badge bg-<?= $color ?>"><?= number_format($rate, 1) ?>%</span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($attendance_summary)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">No attendance data</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Schools Needing Attention -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Schools Needing Attention (High Vacancy Rate)</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>School</th>
                        <th>Type</th>
                        <th>Region</th>
                        <th>Capacity</th>
                        <th>Current Staff</th>
                        <th>Vacancy Rate</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($high_vacancy_schools)): ?>
                        <?php foreach ($high_vacancy_schools as $school): ?>
                            <?php
                                $capacity = (int)$school['teacher_capacity'];
                                $current = (int)$school['current_staff'];
                                $vacancy_rate = $capacity > 0 ? (($capacity - $current) / $capacity * 100) : 0;
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($school['name']) ?></td>
                                <td><span class="badge bg-info"><?= ucfirst($school['type']) ?></span></td>
                                <td><?= htmlspecialchars($school['region']) ?></td>
                                <td><?= $capacity ?></td>
                                <td><?= $current ?></td>
                                <td><span class="badge bg-danger"><?= number_format($vacancy_rate, 1) ?>%</span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">
                                <i class="bi bi-check-circle text-success"></i> All schools adequately staffed
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

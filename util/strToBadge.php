<?php
function str_to_badge($status) {
    switch (strtolower($status)) {
        case "pending":
            return "<span class='badge bg-warning'>Pending</span>";
        case "in_progress":
            return "<span class='badge text-bg-primary'>In Progress</span>";
        case "completed":
            return "<span class='badge bg-success'>Completed</span>";
        default:
            return "<span class='badge bg-secondary'>Unknown</span>";
    }
}
?>

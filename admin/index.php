<?php
include "../includes/admin-header.php";
require_once "../config/db.php"; // Database connection
?>

<!-- Dashboard Cards -->
<div class="dashboard-cards">
    <div class="card">
        Total Slides
        <span>12</span>
    </div>
    <div class="card">
        Upcoming Events
        <span>5</span>
    </div>
    <div class="card">
        Gallery Images
        <span>48</span>
    </div>
    <div class="card">
        Members
        <span>120</span>
    </div>
</div>

<!-- Example Table -->
<table class="admin-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>Inauguration Event</td>
            <td>2025-08-15</td>
            <td class="table-actions">
                <button>Edit</button>
                <button>Delete</button>
            </td>
        </tr>
        <tr>
            <td>2</td>
            <td>Workshop</td>
            <td>2025-09-05</td>
            <td class="table-actions">
                <button>Edit</button>
                <button>Delete</button>
            </td>
        </tr>
    </tbody>
</table>

<?php include "../includes/admin-footer.php"; ?>
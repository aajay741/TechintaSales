<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lead_name = trim($_POST['lead_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $education = trim($_POST['education']);
    $source = $_POST['source'];
    $interested_course_id = !empty($_POST['interested_course_id']) ? $_POST['interested_course_id'] : null;
    $expected_join_date = !empty($_POST['expected_join_date']) ? $_POST['expected_join_date'] : null;
    $follow_up_date = !empty($_POST['follow_up_date']) ? $_POST['follow_up_date'] : null;
    $notes = trim($_POST['notes']);

    try {
        // Validate required fields
        if (empty($lead_name) || empty($phone)) {
            $_SESSION['error_message'] = "Lead Name and Phone are required fields!";
        } else {
            // Insert into leads table
            $stmt = $pdo->prepare("INSERT INTO leads (lead_name, email, phone, education, source, interested_course_id, expected_join_date, follow_up_date, assigned_to, notes, status, priority) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'new', 'medium')");
            
            $result = $stmt->execute([
                $lead_name, 
                $email, 
                $phone, 
                $education, 
                $source, 
                $interested_course_id, 
                $expected_join_date, 
                $follow_up_date, 
                $_SESSION['user_id'], 
                $notes
            ]);
            
            if ($result) {
                $last_id = $pdo->lastInsertId();
                $_SESSION['success_message'] = "Lead added successfully!";
                
                // AUTO-CREATE FOLLOW-UP ENTRY IF FOLLOW-UP DATE IS PROVIDED
                if (!empty($follow_up_date)) {
                    try {
                        $followup_notes = "Auto-created follow-up for new lead: " . $lead_name;
                        if (!empty($notes)) {
                            $followup_notes .= "\nLead Notes: " . $notes;
                        }
                        
                        $followup_stmt = $pdo->prepare("INSERT INTO followups (lead_id, followup_date, followup_time, type, notes, status, completed, created_by) VALUES (?, ?, '10:00:00', 'call', ?, 'scheduled', 0, ?)");
                        
                        $followup_result = $followup_stmt->execute([
                            $last_id,
                            $follow_up_date,
                            $followup_notes,
                            $_SESSION['user_id']
                        ]);
                        
                        if ($followup_result) {
                            error_log("Follow-up auto-created for lead ID: " . $last_id);
                        } else {
                            error_log("Failed to auto-create follow-up for lead ID: " . $last_id);
                        }
                        
                    } catch (PDOException $e) {
                        error_log("Error creating auto-followup: " . $e->getMessage());
                        // Don't show this error to user as lead was created successfully
                    }
                }
                
                // Check which button was clicked
                if (isset($_POST['add_lead'])) {
                    header("Location: view_leads.php?success=1");
                    exit();
                } elseif (isset($_POST['add_next'])) {
                    header("Location: leads.php?success=1&continue=1");
                    exit();
                }
            } else {
                $_SESSION['error_message'] = "Failed to add lead! Please try again.";
            }
        }
        
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        $_SESSION['error_message'] = "Database Error: " . $e->getMessage();
    }
}

// Get courses for dropdown
$courses = $pdo->query("SELECT * FROM courses WHERE is_active = 1")->fetchAll();
require_once 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Lead - CRM System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }


        /* Page Header */
        .page-header {
            background: #fff;
            padding: 16px 20px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }
        
        .page-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .header-actions {
            display: flex;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-weight: 500;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            background: #fff;
            color: #333;
        }

        .btn:hover {
            background: #f8f9fa;
            border-color: #adb5bd;
        }

        .btn-primary {
            background: #007bff;
            color: #fff;
            border-color: #007bff;
        }

        .btn-primary:hover {
            background: #0056b3;
            border-color: #0056b3;
        }

        .btn-success {
            background: #28a745;
            color: #fff;
            border-color: #28a745;
        }

        .btn-success:hover {
            background: #1e7e34;
            border-color: #1e7e34;
        }

        .content-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .card {
            background: #fff;
            margin: 0;
            border-radius: 0;
            border: none;
            height: 100%;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .card-header {
            padding: 15px 20px;
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .card-body {
            padding: 20px;
            flex: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .alert {
            padding: 10px 15px;
            border-radius: 0;
            margin: 0 0 15px 0;
            border-left: 4px solid;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left-color: #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left-color: #dc3545;
        }

        .form-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
            flex: 1;
            overflow-y: auto;
            padding: 5px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .form-group label {
            font-weight: 600;
            color: #495057;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .form-group label i {
            color: #6c757d;
            width: 12px;
            font-size: 0.8rem;
        }

        .required::after {
            content: " *";
            color: #dc3545;
        }

        .form-control {
            padding: 8px 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 0.85rem;
            transition: border-color 0.15s ease-in-out;
            background: #fff;
            width: 100%;
        }

        .form-control:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.1);
        }

        .form-control.error {
            border-color: #dc3545;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 80px;
            font-family: inherit;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 15px 0 0 0;
            margin-top: 15px;
            border-top: 1px solid #dee2e6;
            flex-shrink: 0;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            
            .page-header {
                padding: 12px 15px;
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .header-actions {
                width: 100%;
                justify-content: space-between;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .card-body {
                padding: 15px;
            }
            
            .page-title {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 480px) {
            .page-header {
                padding: 10px 12px;
            }
            
            .card-body {
                padding: 12px;
            }
            
            .page-title {
                font-size: 1.1rem;
            }
            
            .form-grid {
                gap: 10px;
            }
            
            .form-control {
                padding: 7px 9px;
                font-size: 0.8rem;
            }
        }

        /* Scrollbar styling */
        .form-grid::-webkit-scrollbar {
            width: 6px;
        }

        .form-grid::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .form-grid::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .form-grid::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>
</head>

        <div class="page-header">
            <div class="page-title">
                <i class="fas fa-user-plus"></i>
                <span>Add New Lead</span>
            </div>
            <div class="header-actions">
                <a href="view_leads.php" class="btn">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Leads</span>
                </a>
            </div>
        </div>

        <div class="content-area">
            <!-- Success Message -->
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Success!</strong> Lead added successfully!
                        <?php if (isset($_GET['continue'])): ?>
                            <div>You can add another lead below.</div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Error Message -->
            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <strong>Error!</strong> 
                        <?php 
                        echo $_SESSION['error_message']; 
                        unset($_SESSION['error_message']);
                        ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="card">
              
                <div class="card-body">
                    <div class="form-container">
                        <form method="POST" id="leadForm">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label class="required">
                                        <i class="fas fa-user"></i>
                                        <span>Lead Name</span>
                                    </label>
                                    <input type="text" name="lead_name" class="form-control" required 
                                           placeholder="Enter full name"
                                           value="<?php echo isset($_GET['continue']) ? '' : (isset($_POST['lead_name']) ? htmlspecialchars($_POST['lead_name']) : ''); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label class="required">
                                        <i class="fas fa-phone"></i>
                                        <span>Phone</span>
                                    </label>
                                    <input type="text" name="phone" class="form-control" required 
                                           placeholder="Mobile number"
                                           value="<?php echo isset($_GET['continue']) ? '' : (isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-envelope"></i>
                                        <span>Email</span>
                                    </label>
                                    <input type="email" name="email" class="form-control" 
                                           placeholder="example@email.com"
                                           value="<?php echo isset($_GET['continue']) ? '' : (isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-graduation-cap"></i>
                                        <span>Education</span>
                                    </label>
                                    <input type="text" name="education" class="form-control" 
                                           placeholder="Highest qualification"
                                           value="<?php echo isset($_GET['continue']) ? '' : (isset($_POST['education']) ? htmlspecialchars($_POST['education']) : ''); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-share-alt"></i>
                                        <span>Source</span>
                                    </label>
                                    <select name="source" class="form-control">
                                        <option value="website" <?php echo (isset($_POST['source']) && $_POST['source'] == 'website') ? 'selected' : ''; ?>>Website</option>
                                        <option value="referral" <?php echo (isset($_POST['source']) && $_POST['source'] == 'referral') ? 'selected' : ''; ?>>Referral</option>
                                        <option value="walkin" <?php echo (isset($_POST['source']) && $_POST['source'] == 'walkin') ? 'selected' : ''; ?>>Walk-in</option>
                                        <option value="social_media" <?php echo (isset($_POST['source']) && $_POST['source'] == 'social_media') ? 'selected' : ''; ?>>Social Media</option>
                                        <option value="other" <?php echo (isset($_POST['source']) && $_POST['source'] == 'other') ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-book"></i>
                                        <span>Interested Course</span>
                                    </label>
                                    <select name="interested_course_id" class="form-control">
                                        <option value="">Select Course</option>
                                        <?php foreach($courses as $course): ?>
                                            <option value="<?php echo $course['id']; ?>" 
                                                <?php echo (isset($_POST['interested_course_id']) && $_POST['interested_course_id'] == $course['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($course['course_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-calendar-check"></i>
                                        <span>Expected Join Date</span>
                                    </label>
                                    <input type="date" name="expected_join_date" class="form-control"
                                           value="<?php echo isset($_GET['continue']) ? '' : (isset($_POST['expected_join_date']) ? htmlspecialchars($_POST['expected_join_date']) : ''); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-calendar-alt"></i>
                                        <span>Follow Up Date</span>
                                    </label>
                                    <input type="date" name="follow_up_date" class="form-control"
                                           value="<?php echo isset($_GET['continue']) ? '' : (isset($_POST['follow_up_date']) ? htmlspecialchars($_POST['follow_up_date']) : ''); ?>">
                                </div>
                                
                                <div class="form-group full-width">
                                    <label>
                                        <i class="fas fa-sticky-note"></i>
                                        <span>Notes</span>
                                    </label>
                                    <textarea name="notes" class="form-control" placeholder="Additional information or comments about the lead..."><?php echo isset($_GET['continue']) ? '' : (isset($_POST['notes']) ? htmlspecialchars($_POST['notes']) : ''); ?></textarea>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <a href="view_leads.php" class="btn">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                                <button type="submit" name="add_lead" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Lead
                                </button>
                                <button type="submit" name="add_next" class="btn btn-success">
                                    <i class="fas fa-plus-circle"></i> Save & Add Next
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('continue')) {
                const firstInput = document.querySelector('input[name="lead_name"]');
                if (firstInput) {
                    firstInput.focus();
                }
            }
            
            // Form validation
            const form = document.getElementById('leadForm');
            form.addEventListener('submit', function(e) {
                const requiredFields = form.querySelectorAll('input[required]');
                let isValid = true;
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('error');
                    } else {
                        field.classList.remove('error');
                    }
                });
                
                // Phone number validation
                const phoneField = form.querySelector('input[name="phone"]');
                if (phoneField.value.trim()) {
                    const phoneRegex = /^[0-9+\-\s()]{10,}$/;
                    if (!phoneRegex.test(phoneField.value.trim())) {
                        alert('Please enter a valid phone number.');
                        phoneField.classList.add('error');
                        isValid = false;
                    } else {
                        phoneField.classList.remove('error');
                    }
                }
                
                // Date validation
                const followUpDate = form.querySelector('input[name="follow_up_date"]');
                if (followUpDate.value) {
                    const today = new Date().toISOString().split('T')[0];
                    if (followUpDate.value < today) {
                        alert('Follow up date cannot be in the past.');
                        followUpDate.classList.add('error');
                        isValid = false;
                    } else {
                        followUpDate.classList.remove('error');
                    }
                }

                const expectedJoinDate = form.querySelector('input[name="expected_join_date"]');
                if (expectedJoinDate.value) {
                    const today = new Date().toISOString().split('T')[0];
                    if (expectedJoinDate.value < today) {
                        alert('Expected join date cannot be in the past.');
                        expectedJoinDate.classList.add('error');
                        isValid = false;
                    } else {
                        expectedJoinDate.classList.remove('error');
                    }
                }
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Please fill in all required fields correctly.');
                }
            });

            // Set minimum date for date fields to today
            const today = new Date().toISOString().split('T')[0];
            const dateFields = document.querySelectorAll('input[type="date"]');
            dateFields.forEach(field => {
                field.min = today;
            });

            // Real-time validation for required fields
            const requiredFields = form.querySelectorAll('input[required]');
            requiredFields.forEach(field => {
                field.addEventListener('input', function() {
                    if (this.value.trim()) {
                        this.classList.remove('error');
                    } else {
                        this.classList.add('error');
                    }
                });
                
                field.addEventListener('blur', function() {
                    if (this.value.trim()) {
                        this.classList.remove('error');
                    }
                });
            });
        });
    </script>
</html>
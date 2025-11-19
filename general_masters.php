<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Fetch courses from database
$courses = $pdo->query("SELECT * FROM courses WHERE is_active = 1 ORDER BY created_at DESC")->fetchAll();

require_once 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Degree Courses - CRM System</title>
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
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 14px 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
      

        /* Courses Grid */
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .course-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
        }

        .course-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .course-header {
            padding: 25px 25px 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            position: relative;
        }

        .course-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .course-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 8px;
            line-height: 1.3;
        }

        .course-code {
            font-size: 0.9rem;
            opacity: 0.9;
            font-weight: 500;
        }

        .course-body {
            padding: 25px;
        }

        .course-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .course-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .detail-label {
            font-size: 0.8rem;
            color: #888;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-value {
            font-size: 0.95rem;
            color: #333;
            font-weight: 600;
        }

        .course-footer {
            padding: 20px 25px;
            background: #f8f9fa;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .course-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2c3e50;
        }

        .course-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #667eea;
            color: #667eea;
        }

        .btn-outline:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        .status-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-active {
            background: rgba(46, 204, 113, 0.2);
            color: #27ae60;
            border: 1px solid rgba(46, 204, 113, 0.3);
        }

        .status-inactive {
            background: rgba(231, 76, 60, 0.2);
            color: #c0392b;
            border: 1px solid rgba(231, 76, 60, 0.3);
        }

        /* Add New Course Card */
        .add-course-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 2px dashed #bdc3c7;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 300px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .add-course-card:hover {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.05);
            transform: translateY(-5px);
        }

        .add-course-content {
            text-align: center;
            color: #7f8c8d;
        }

        .add-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #667eea;
        }

        .add-text {
            font-size: 1.2rem;
            font-weight: 600;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .courses-grid {
                grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .page-header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
                padding: 20px;
            }
            
            .header-stats {
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .courses-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .course-details {
                grid-template-columns: 1fr;
            }
            
            .course-footer {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .course-actions {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 1.6rem;
            }
            
            .stat-card {
                min-width: 100px;
                padding: 12px 15px;
            }
            
            .stat-number {
                font-size: 1.4rem;
            }
        }
    </style>
</head>

        <div class="page-header">
            <div class="page-title">
                <span>Degree Courses</span>
            </div>
           
        </div>

        <div class="courses-grid">
            <!-- Add New Course Card -->
            <div class="course-card add-course-card" onclick="window.location.href='add_course.php'">
                <div class="add-course-content">
                    <i class="fas fa-plus-circle add-icon"></i>
                    <div class="add-text">Add New Course</div>
                    <p style="margin-top: 10px; font-size: 0.9rem;">Click to create a new degree course</p>
                </div>
            </div>

            <!-- Course Cards -->
            <?php foreach($courses as $course): ?>
                <div class="course-card">
                    <div class="course-header">
                        <div class="course-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h3 class="course-title"><?php echo htmlspecialchars($course['course_name']); ?></h3>
                        <div class="course-code"><?php echo htmlspecialchars($course['course_code'] ?? 'CODE-001'); ?></div>
                        <div class="status-badge <?php echo $course['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                            <?php echo $course['is_active'] ? 'Active' : 'Inactive'; ?>
                        </div>
                    </div>
                    
                    <div class="course-body">
                        <p class="course-description">
                            <?php echo htmlspecialchars($course['description'] ?? 'Comprehensive degree program designed to provide in-depth knowledge and practical skills.'); ?>
                        </p>
                        
                        <div class="course-details">
                            <div class="detail-item">
                                <span class="detail-label">Duration</span>
                                <span class="detail-value"><?php echo htmlspecialchars($course['duration'] ?? '4 Years'); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Credits</span>
                                <span class="detail-value"><?php echo htmlspecialchars($course['credits'] ?? '120'); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Level</span>
                                <span class="detail-value"><?php echo htmlspecialchars($course['level'] ?? 'Undergraduate'); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Seats</span>
                                <span class="detail-value"><?php echo htmlspecialchars($course['available_seats'] ?? '50'); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="course-footer">
                        <div class="course-price">
                            $<?php echo number_format($course['fees'] ?? 0, 2); ?>
                        </div>
                        <div class="course-actions">
                            <a href="edit_course.php?id=<?php echo $course['id']; ?>" class="btn btn-outline">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="view_course.php?id=<?php echo $course['id']; ?>" class="btn btn-primary">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <script>
        // Add hover effects and animations
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.course-card');
            
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</html>


<?php $__env->startSection('title', 'Student Results'); ?>

<?php $__env->startSection('content'); ?>
<main class="results-main">
    <div class="watermark"><?php echo e($student->name); ?></div>
    <div class="results-container">
        <header class="results-header">
            <h1>📊 Academic Performance for <span><?php echo e($student->name); ?></span></h1>
        </header>

        <?php if($results->isNotEmpty()): ?>
            <div class="results-list">
                <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="result-item" style="animation-delay: <?php echo e($loop->index * 0.1); ?>s;">
                        <div class="item-header">
                            <h2><?php echo e($result->subject->name); ?> <i class="fas fa-book"></i></h2>
                        </div>
                        <div class="item-content">
                            <div class="info-row">
                                <span class="info-label">Class</span>
                                <span class="info-value"><?php echo e($result->classroom->name); ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Score</span>
                                <span class="info-value"><?php echo e($result->total_score); ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Grade</span>
                                <span class="grade-badge 
                                    <?php if($result->grade === 'A'): ?>
                                        grade-a
                                    <?php elseif($result->grade === 'B'): ?>
                                        grade-b
                                    <?php elseif($result->grade === 'C'): ?>
                                        grade-c
                                    <?php else: ?>
                                        grade-f
                                    <?php endif; ?>">
                                    <?php echo e($result->grade); ?>

                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <div class="no-results">
                <i class="fas fa-exclamation-circle"></i>
                No results available for <?php echo e($student->name); ?>.
            </div>
        <?php endif; ?>
    </div>
</main>

<style>
    :root {
        --primary-teal: #0D9488;
        --white: #FFFFFF;
        --grey: #F3F4F6;
        --dark-grey: #111827;
        --accent-teal: #2DD4BF;
        --shadow: rgba(0, 0, 0, 0.15);
        --font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        --transition: all 0.4s ease-in-out;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: var(--font-family);
        line-height: 1.6;
        background: linear-gradient(160deg, var(--grey) 0%, #D1D5DB 100%);
        min-height: 100vh;
        position: relative;
        overflow-x: hidden;
    }

    .watermark {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-45deg);
        font-size: 6rem;
        color: rgba(13, 148, 136, 0.08);
        pointer-events: none;
        z-index: 0;
        font-weight: 900;
        text-transform: uppercase;
        user-select: none;
        text-align: center;
        max-width: 80%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .results-main {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        position: relative;
        z-index: 1;
    }

    .results-container {
        width: 100%;
        max-width: 1200px;
        background: var(--white);
        border-radius: 24px;
        box-shadow: 0 12px 32px var(--shadow);
        border-right: 6px solid var(--primary-teal);
        animation: fadeInUp 0.7s ease-out;
        position: relative;
        overflow: hidden;
    }

    .results-header {
        background: linear-gradient(90deg, var(--primary-teal) 0%, var(--accent-teal) 100%);
        color: var(--white);
        padding: 2rem;
        border-radius: 24px 24px 0 0;
        text-align: center;
        position: relative;
    }

    .results-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.2), transparent 70%);
        pointer-events: none;
    }

    .results-header h1 {
        font-size: 2.25rem;
        font-weight: 800;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.25);
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .results-header span {
        font-weight: 600;
        color: #E6FFFA;
    }

    .results-list {
        padding: 2.5rem;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .result-item {
        background: var(--white);
        border-radius: 16px;
        box-shadow: 0 6px 16px var(--shadow);
        transition: var(--transition);
        position: relative;
        overflow: hidden;
        animation: slideIn 0.5s ease-out;
    }

    .result-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--accent-teal);
    }

    .result-item:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.2);
    }

    .item-header {
        background: var(--primary-teal);
        color: var(--white);
        padding: 1.25rem;
        border-radius: 16px 16px 0 0;
        text-align: left;
    }

    .item-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .item-content {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid var(--grey);
    }

    .info-label {
        font-size: 1rem;
        font-weight: 600;
        color: var(--dark-grey);
    }

    .info-value {
        font-size: 1rem;
        color: var(--dark-grey);
        font-weight: 500;
    }

    .grade-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.9rem;
        font-weight: 600;
        transition: var(--transition);
        box-shadow: 0 2px 6px var(--shadow);
    }

    .grade-badge:hover {
        transform: scale(1.08);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .grade-a {
        background: #D1FAE5;
        color: #065F46;
    }

    .grade-b {
        background: #DBEAFE;
        color: #1E40AF;
    }

    .grade-c {
        background: #FEF3C7;
        color: #92400E;
    }

    .grade-f {
        background: #FEE2E2;
        color: #991B1B;
    }

    .no-results {
        text-align: center;
        padding: 3rem;
        color: var(--dark-grey);
        font-size: 1.25rem;
        background: var(--white);
        border-radius: 16px;
        box-shadow: 0 6px 16px var(--shadow);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        animation: shake 0.5s ease-in-out;
    }

    .no-results i {
        font-size: 2rem;
        color: var(--primary-teal);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(25px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-6px); }
        20%, 40%, 60%, 80% { transform: translateX(6px); }
    }

    @media (min-width: 640px) {
        .results-main {
            padding: 3rem;
        }

        .results-header h1 {
            font-size: 2.5rem;
        }
    }

    @media (min-width: 1024px) {
        .results-container {
            max-width: 90%;
        }

        .results-header h1 {
            font-size: 2.75rem;
        }
    }

    @media (min-width: 1280px) {
        .results-container {
            max-width: 80%;
        }
    }

    @media (max-width: 768px) {
        .results-header h1 {
            font-size: 1.75rem;
        }

        .watermark {
            font-size: 3.5rem;
        }

        .result-item {
            margin: 0 1rem;
        }
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/teacher/show.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Result Sheet - <?php echo e($student->name); ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 18px; margin: 0; }
        .header p { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { margin-top: 20px; text-align: center; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Hidden Treasures High School</h1>
        <p>Student Result Sheet</p>
        <p>Student: <?php echo e($student->name); ?> (<?php echo e($student->registration_number); ?>)</p>
        <p>Term: <?php echo e($term->name); ?></p>
        <p>Class: <?php echo e($results->first()->class->name ?? 'N/A'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Subject</th>
                <th>1st CA</th>
                <th>2nd CA</th>
                <th>Exam</th>
                <th>Total</th>
                <th>Class Avg</th>
                <th>Grade</th>
                <th>Remark</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($result->subject->name); ?></td>
                    <td><?php echo e($result->first_ca ?? '-'); ?></td>
                    <td><?php echo e($result->second_ca ?? '-'); ?></td>
                    <td><?php echo e($result->exam ?? '-'); ?></td>
                    <td><?php echo e($result->total ?? '-'); ?></td>
                    <td><?php echo e($result->class_avg ?? '-'); ?></td>
                    <td><?php echo e($result->grade ?? '-'); ?></td>
                    <td><?php echo e($result->remark ?? '-'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Generated on <?php echo e(now()->format('d M Y')); ?></p>
    </div>
</body>
</html><?php /**PATH /home/apexgnoa/plus.apexjets.org/resources/views/student/result_pdf.blade.php ENDPATH**/ ?>
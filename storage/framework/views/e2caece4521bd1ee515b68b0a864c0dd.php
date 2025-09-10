<!DOCTYPE html>
<html>
<head>
    <title>Import Students & Results</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
        }

        form {
            margin-bottom: 40px;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 8px;
            max-width: 500px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input[type="file"],
        select {
            display: block;
            margin-bottom: 15px;
            padding: 6px;
            width: 100%;
        }

        button {
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
        }

        p.success {
            color: green;
            font-weight: bold;
        }

        p.error {
            color: red;
        }

        h2 {
            color: #333;
        }
    </style>
</head>
<body>

    <?php if(session('success')): ?>
        <p class="success"><?php echo e(session('success')); ?></p>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="error">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="error"><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <h2>Import Students</h2>
    <form action="<?php echo e(route('import.students')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <label for="students_excel">Upload Excel File:</label>
        <input type="file" name="students_excel" id="students_excel" required>

        <button type="submit">Upload Students</button>
    </form>

    <h2>Import Results</h2>
    <form action="<?php echo e(route('import.results')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        <label for="subject_id">Select Subject:</label>
        <select name="subject_id" id="subject_id" required>
            <option value="">-- Select Subject --</option>
            <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($subject->id); ?>"><?php echo e($subject->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <label for="classroom_id">Select Class:</label>
        <select name="classroom_id" id="classroom_id" required>
            <option value="">-- Select Class --</option>
            <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($class->id); ?>"><?php echo e($class->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <label for="results_excel">Upload Excel File:</label>
        <input type="file" name="results_excel" id="results_excel" required>

        <button type="submit">Upload Results</button>
    </form>

</body>
</html>
<?php /**PATH /home/apexgnoa/plus.apexjets.org/resources/views/student.blade.php ENDPATH**/ ?>
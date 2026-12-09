<?php if(isset($_SESSION['success'])): ?>
    <script>
        window.alert("<?= htmlspecialchars($_SESSION['success']); ?>")
    </script>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>
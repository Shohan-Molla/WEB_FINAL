<!-- Red box for errors, green box for success. JavaScript also writes into #formMessage -->
<?php if (!empty($errors)) { ?>
    <p id="formMessage" class="form-message" style="display:block; padding:10px; border-radius:8px; background:#FEE2E2; color:#B91C1C;">
        <?php foreach ($errors as $error) { echo htmlspecialchars($error) . "<br>"; } ?>
    </p>
<?php } elseif (!empty($message)) { ?>
    <p id="formMessage" class="form-message" style="display:block; padding:10px; border-radius:8px; background:#DCFCE7; color:#15803D;">
        <?php echo htmlspecialchars($message); ?>
    </p>
<?php } else { ?>
    <p id="formMessage" class="form-message"></p>
<?php } ?>

<form method="post" action="borrow_save.php">
    <div class="border-borrow">
        <div class="control-group">
            <label class="control-label" for="member_id">Borrower Name</label>
            <div class="controls">
                <select name="member_id" id="member_id" class="chzn-select" required>
                    <option value="">Select Borrower</option>
                    <?php
                    // Fetch all members using MySQLi
                    $result = mysqli_query($conn, "SELECT * FROM member") or die(mysqli_error($conn));
                    while ($row = mysqli_fetch_assoc($result)) {
                        $member_id = $row['member_id'];
                        $member_name = htmlspecialchars($row['firstname'] . ' ' . $row['lastname']);
                        echo "<option value=\"$member_id\">$member_name</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <div class="control-group"> 
            <label class="control-label" for="due_date">Due Date</label>
            <div class="controls">
                <input type="text" class="w8em format-d-m-y highlight-days-67 range-low-today" 
                       name="due_date" id="due_date" maxlength="10" 
                       style="border: 3px double #CCCCCC;" required/>
            </div>
        </div>

        <div class="control-group"> 
            <div class="controls">
                <button class="btn btn-success" name="borrow"><i class="icon-plus"></i> Borrow</button>
                <button name="delete_student" class="btn btn-danger"><i class="icon-check icon-large"></i> Yes</button>
            </div>
        </div>
    </div>
</form>

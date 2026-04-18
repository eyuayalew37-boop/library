<link href="vendors/chosen.min.css" rel="stylesheet" media="screen">
<link href="vendors/uniform.default.css" rel="stylesheet" media="screen">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Ensure jQuery is loaded -->
<script src="vendors/chosen.jquery.min.js"></script>
<script src="vendors/bootstrap-datepicker.js"></script>

<script>
$(function() {
    // Initialize chosen select
    $(".chzn-select").chosen();

    // Uncomment if you want to use datepicker
    // $(".datepicker").datepicker();

    // Uncomment if you want uniform styling
    // $(".uniform_on").uniform();

    // Uncomment if you have wysihtml5 textareas
    // $('.textarea').wysihtml5();
});
</script>

</body>
</html>

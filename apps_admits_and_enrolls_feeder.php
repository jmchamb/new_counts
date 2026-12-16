
<?php include('inc/header.php'); ?>


<h1 class="page-title">Applicants, Admissions, and Enrollments</h1>
<center>

<!-- Bread Crumbs -->
<div align="left" id="main">
	&nbsp;&nbsp;<a href="./" style="color:black;font-size:18pt">CSUN Counts</a><font size="5">&nbsp;>&nbsp;</font><a href="enrollment.php" style="color:black;font-size:18pt">Enrollment</a><font size="5">&nbsp;>&nbsp;Applicants, Admissions, and Enrollments</font><br><br>
</div>

<div class='tableauPlaceholder' style='width: 1400px; height: 862px;'>
	<script type='module' src='https://counts.csun.edu/javascripts/api/tableau.embedding.3.latest.min.js'></script>
	<tableau-viz id='tableau-viz' src='https://counts.csun.edu/t/IR/views/BuildYourOwnApplicantsAdmitsandEnrollsReports/ApplicantsbyLastSchoolAttended' width='1400' height='862' toolbar='bottom' ></tableau-viz>
</div>


<?php include('inc/footer.php'); ?>

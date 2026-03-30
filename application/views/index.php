<!DOCTYPE html>
<html lang="en">
<head>
	<title><?php echo $this->webspice->settings()->domain_name; ?>: Welcome</title>
	<meta name="keywords" content="" />
	<meta name="description" content="" />
	
	<?php include("global.php"); ?>
</head>

<body>
	<div id="wrapper">
		<div id="header_container"><?php include("header.php"); ?></div>
		
		<div id="page_index" class="main_container page_identifier">
			<div class="page_caption">Welcome</div>
			<div class="page_body">
				<h4 class="text-success">Welcome to <?php echo $this->webspice->settings()->site_title; ?></h4>

				


				<?php //echo date("Y-m-d", strtotime("-1 days")); ?>

				<!-- chart for domestic lounge total guest report -->
                <div class="row">
					<div class="col-md-12">
						<div class="panel panel-default">
							<!-- Default panel contents -->
							<div class="panel-heading text-center " style="background:#4B6D93;color:#fff">Last 5 days daily doemstic lounge report</div>
							<div class="panel-body">
								<div id="chartContainer" style="height: 300px; width: 100%;"></div>
							</div> 
						</div>
					</div>
				</div>



				<!-- chart for international lounge total guest report -->
				<div class="row">
					<div class="col-md-12">
						<div class="panel panel-default">
							<!-- Default panel contents -->
							<div class="panel-heading text-center " style="background:#4B6D93;color:#fff">Last 5 days daily international lounge report</div>
							<div class="panel-body">
								<div id="chartContainer2" style="height: 300px; width: 100%;"></div>
							</div> 
						</div>
					</div>
				</div>



				<!-- domestic lounge chart for card details report -->
				<div class="row">
					<div class="col-md-12">
						<div class="panel panel-default">
							<!-- Default panel contents -->
							<div class="panel-heading text-center " style="background:#4B6D93;color:#fff">Domestic Lounge Card User Report</div>
							<div class="panel-body">
								<div id="chartContainer3" style="height: 300px; width: 100%;"></div>
							</div> 
						</div>
					</div>
				</div>



				<!-- international lounge chart for card details report -->
				<div class="row">
					<div class="col-md-12">
						<div class="panel panel-default">
							<!-- Default panel contents -->
							<div class="panel-heading text-center " style="background:#4B6D93;color:#fff">International Lounge Card User report</div>
							<div class="panel-body">
								<div id="chartContainer4" style="height: 300px; width: 100%;"></div>
							</div> 
						</div>
					</div>
				</div>




			</div><!--end .page_body-->

		</div>
		
		<div id="footer_container"><?php include("footer.php"); ?></div>
	</div>

<?php

	$cost_center_id = $this->db->query("SELECT * FROM COST_CENTER WHERE COST_CENTER_NAME LIKE '%Airport Lounge%'")->row()->COST_CENTER_ID;
	$head_type = $this->db->query("SELECT * FROM TBL_HEAD WHERE COST_CENTER_ID=".$cost_center_id)->result();
	$head_name = array();
	foreach( $head_type as $key => $val ) {
		if( $val->HEAD_TITLE == 'Domestic Lounge' ) {
			$head_name['domestic'] = $val->HEAD_ID;
		}
		else if( $val->HEAD_TITLE == 'International Lounge' ) {
			$head_name['international'] = $val->HEAD_ID;
		}
	}
	extract($head_name);



	/* domestic lounge total number of guest */

	// 1st of the week
	$day_one_to		= date("Y-m-d", strtotime("today"));
	$day_one_from	= date("Y-m-d", strtotime("tomorrow"));
	$day_one 		= $this->db->query("SELECT SUM(A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE + 1) AS
		TOTAL_GUEST FROM TBL_AIRPORT_LOUNGE A WHERE
		A.HEAD_ID = '".$domestic."' AND
		CREATED_DATE BETWEEN TO_DATE('".$day_one_to."','YYYY-MM-DD') AND TO_DATE('".$day_one_from."', 'YYYY-MM-DD')")->row();
	
	// 2nd of the week
	$day_two_to		= date("Y-m-d", strtotime("-1 days"));
	$day_two_from 	= date("Y-m-d", strtotime("today"));
	$day_two 		= $this->db->query("SELECT SUM(A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE + 1) AS
		TOTAL_GUEST FROM TBL_AIRPORT_LOUNGE A WHERE
		A.HEAD_ID = '".$domestic."' AND
		CREATED_DATE BETWEEN TO_DATE('".$day_two_to."','YYYY-MM-DD') AND TO_DATE('".$day_two_from."', 'YYYY-MM-DD')")->row();

	// 3rd of the week
	$day_three_to		= date("Y-m-d", strtotime("-2 days"));
	$day_three_from 	= date("Y-m-d", strtotime("yesterday"));
	$day_three 			= $this->db->query("SELECT SUM(A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE + 1) AS
		TOTAL_GUEST FROM TBL_AIRPORT_LOUNGE A WHERE
		A.HEAD_ID = '".$domestic."' AND
		CREATED_DATE BETWEEN TO_DATE('".$day_three_to."','YYYY-MM-DD') AND TO_DATE('".$day_three_from."', 'YYYY-MM-DD')")->row();

	// 4th of the week
	$day_four_to		= date("Y-m-d", strtotime("-3 days"));
	$day_four_from 	= date("Y-m-d", strtotime("-2 days"));
	$day_four 			= $this->db->query("SELECT SUM(A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE + 1) AS
		TOTAL_GUEST FROM TBL_AIRPORT_LOUNGE A WHERE
		A.HEAD_ID = '".$domestic."' AND
		CREATED_DATE BETWEEN TO_DATE('".$day_four_to."','YYYY-MM-DD') AND TO_DATE('".$day_four_from."', 'YYYY-MM-DD')")->row();

	// 5th of yhe week
	$day_five_to		= date("Y-m-d", strtotime("-4 days"));
	$day_five_from 	= date("Y-m-d", strtotime("-3 days"));
	$day_five 			= $this->db->query("SELECT SUM(A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE + 1) AS
		TOTAL_GUEST FROM TBL_AIRPORT_LOUNGE A WHERE
		A.HEAD_ID = '".$domestic."' AND
		CREATED_DATE BETWEEN TO_DATE('".$day_five_to."','YYYY-MM-DD') AND TO_DATE('".$day_five_from."', 'YYYY-MM-DD')")->row();

	// 6th of the week
	$day_six_to		= date("Y-m-d", strtotime("-5 days"));
	$day_six_from 	= date("Y-m-d", strtotime("-4 days"));
	$day_six 			= $this->db->query("SELECT SUM(A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE + 1) AS
		TOTAL_GUEST FROM TBL_AIRPORT_LOUNGE A WHERE
		A.HEAD_ID = '".$domestic."' AND
		CREATED_DATE BETWEEN TO_DATE('".$day_six_to."','YYYY-MM-DD') AND TO_DATE('".$day_six_from."', 'YYYY-MM-DD')")->row();

	// 7th of the week
	$day_seven_to		= date("Y-m-d", strtotime("-6 days"));
	$day_seven_from 	= date("Y-m-d", strtotime("-5 days"));
	$day_seven			= $this->db->query("SELECT SUM(A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE + 1) AS
		TOTAL_GUEST FROM TBL_AIRPORT_LOUNGE A WHERE
		A.HEAD_ID = '".$domestic."' AND
		CREATED_DATE BETWEEN TO_DATE('".$day_seven_to."','YYYY-MM-DD') AND TO_DATE('".$day_seven_from."', 'YYYY-MM-DD')")->row();

	/* end total doemstic lounge guest */






	/* international lounge total number of guest */

	// 1st of the week
	$i_day_one_to		= date("Y-m-d", strtotime("today"));
	$i_day_one_from	= date("Y-m-d", strtotime("tomorrow"));
	$i_day_one 		= $this->db->query("SELECT SUM(A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE + 1) AS
		TOTAL_GUEST FROM TBL_AIRPORT_LOUNGE A WHERE
		A.HEAD_ID = '".$international."' AND
		CREATED_DATE BETWEEN TO_DATE('".$i_day_one_to."','YYYY-MM-DD') AND TO_DATE('".$i_day_one_from."', 'YYYY-MM-DD')")->row();
	
	// 2nd of the week
	$i_day_two_to		= date("Y-m-d", strtotime("-1 days"));
	$i_day_two_from 	= date("Y-m-d", strtotime("today"));
	$i_day_two 		= $this->db->query("SELECT SUM(A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE + 1) AS
		TOTAL_GUEST FROM TBL_AIRPORT_LOUNGE A WHERE
		A.HEAD_ID = '".$international."' AND
		CREATED_DATE BETWEEN TO_DATE('".$i_day_two_to."','YYYY-MM-DD') AND TO_DATE('".$i_day_two_from."', 'YYYY-MM-DD')")->row();

	// 3rd of the week
	$i_day_three_to		= date("Y-m-d", strtotime("-2 days"));
	$i_day_three_from 	= date("Y-m-d", strtotime("yesterday"));
	$i_day_three 			= $this->db->query("SELECT SUM(A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE + 1) AS
		TOTAL_GUEST FROM TBL_AIRPORT_LOUNGE A WHERE
		A.HEAD_ID = '".$international."' AND
		CREATED_DATE BETWEEN TO_DATE('".$i_day_three_to."','YYYY-MM-DD') AND TO_DATE('".$i_day_three_from."', 'YYYY-MM-DD')")->row();

	// 4th of the week
	$i_day_four_to		= date("Y-m-d", strtotime("-3 days"));
	$i_day_four_from 	= date("Y-m-d", strtotime("-2 days"));
	$i_day_four 			= $this->db->query("SELECT SUM(A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE + 1) AS
		TOTAL_GUEST FROM TBL_AIRPORT_LOUNGE A WHERE
		A.HEAD_ID = '".$international."' AND
		CREATED_DATE BETWEEN TO_DATE('".$i_day_four_to."','YYYY-MM-DD') AND TO_DATE('".$i_day_four_from."', 'YYYY-MM-DD')")->row();

	// 5th of yhe week
	$i_day_five_to		= date("Y-m-d", strtotime("-4 days"));
	$i_day_five_from 	= date("Y-m-d", strtotime("-3 days"));
	$i_day_five 			= $this->db->query("SELECT SUM(A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE + 1) AS
		TOTAL_GUEST FROM TBL_AIRPORT_LOUNGE A WHERE
		A.HEAD_ID = '".$international."' AND
		CREATED_DATE BETWEEN TO_DATE('".$i_day_five_to."','YYYY-MM-DD') AND TO_DATE('".$i_day_five_from."', 'YYYY-MM-DD')")->row();

	// 6th of the week
	$i_day_six_to		= date("Y-m-d", strtotime("-5 days"));
	$i_day_six_from 	= date("Y-m-d", strtotime("-4 days"));
	$i_day_six 			= $this->db->query("SELECT SUM(A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE + 1) AS
		TOTAL_GUEST FROM TBL_AIRPORT_LOUNGE A WHERE
		A.HEAD_ID = '".$international."' AND
		CREATED_DATE BETWEEN TO_DATE('".$i_day_six_to."','YYYY-MM-DD') AND TO_DATE('".$i_day_six_from."', 'YYYY-MM-DD')")->row();

	// 7th of the week
	$i_day_seven_to		= date("Y-m-d", strtotime("-6 days"));
	$i_day_seven_from 	= date("Y-m-d", strtotime("-5 days"));
	$i_day_seven			= $this->db->query("SELECT SUM(A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE + 1) AS
		TOTAL_GUEST FROM TBL_AIRPORT_LOUNGE A WHERE
		A.HEAD_ID = '".$international."' AND
		CREATED_DATE BETWEEN TO_DATE('".$i_day_seven_to."','YYYY-MM-DD') AND TO_DATE('".$i_day_seven_from."', 'YYYY-MM-DD')")->row();

	/* end total international lounge guest */







	/***
	***************************************

	card category chart for domestic lounge

	***************************************
	***/

	// day one
	$c_d_day_one 		= date("Y-m-d", strtotime("today"));
	$c_d_day_one_sql 	= $this->db->query(" SELECT CARD_CATEGORY, COUNT(*) as NO_OF_TRANSACTION FROM TBL_AIRPORT_LOUNGE
		WHERE HEAD_ID = '".$domestic."' AND TO_CHAR(CREATED_DATE,'yyyy-mm-dd') BETWEEN '".$c_d_day_one."' AND '".$c_d_day_one."'
		GROUP BY CARD_CATEGORY")->result();
	// dd($c_d_day_one_sql);
	$day_one_data = array();
	foreach($c_d_day_one_sql as $v) {
		$day_one_data[strtolower(str_replace(" ", "_", $v->CARD_CATEGORY))] = $v->NO_OF_TRANSACTION;
	}
	$dom_day_one = array_merge($day_one_data, array("date"=>$c_d_day_one));
	// dd($dom_day_one);


	// day two
	$c_d_day_two 		= date("Y-m-d", strtotime("yesterday"));
	$c_d_day_two_sql 	= $this->db->query(" SELECT CARD_CATEGORY, COUNT(*) as NO_OF_TRANSACTION FROM TBL_AIRPORT_LOUNGE
		WHERE HEAD_ID = '".$domestic."' AND TO_CHAR(CREATED_DATE,'yyyy-mm-dd') BETWEEN '".$c_d_day_two."' AND '".$c_d_day_two."'
		GROUP BY CARD_CATEGORY")->result();
	// dd($c_d_day_one_sql);
	$day_two_data = array();
	foreach($c_d_day_two_sql as $v) {
		$day_two_data[strtolower(str_replace(" ", "_", $v->CARD_CATEGORY))] = $v->NO_OF_TRANSACTION;
	}
	$dom_day_two = array_merge($day_two_data, array("date"=>$c_d_day_two));
	// dd($dom_day_two);


	// day three
	$c_d_day_three 		= date("Y-m-d", strtotime("-2 days"));
	$c_d_day_three_sql 	= $this->db->query(" SELECT CARD_CATEGORY, COUNT(*) as NO_OF_TRANSACTION FROM TBL_AIRPORT_LOUNGE
		WHERE HEAD_ID = '".$domestic."' AND TO_CHAR(CREATED_DATE,'yyyy-mm-dd') BETWEEN '".$c_d_day_three."' AND '".$c_d_day_three."'
		GROUP BY CARD_CATEGORY")->result();
	// dd($c_d_day_one_sql);
	$day_three_data = array();
	foreach($c_d_day_three_sql as $v) {
		$day_three_data[strtolower(str_replace(" ", "_", $v->CARD_CATEGORY))] = $v->NO_OF_TRANSACTION;
	}
	$dom_day_three = array_merge($day_three_data, array("date"=>$c_d_day_three));
	// dd($dom_day_three);

	$domestic_data_set[] = $dom_day_one;
	$domestic_data_set[] = $dom_day_two;
	$domestic_data_set[] = $dom_day_three;

	/**********************************************************************************************/




	/***
	**********************************************

	card category chart for international lounge

	*********************************************
	***/


	$c_d_day_one_i 		= date("Y-m-d", strtotime("today"));
	$c_d_day_one_sql_i 	= $this->db->query(" SELECT CARD_CATEGORY, COUNT(*) as NO_OF_TRANSACTION FROM TBL_AIRPORT_LOUNGE
		WHERE HEAD_ID = '".$international."' AND TO_CHAR(CREATED_DATE,'yyyy-mm-dd') BETWEEN '".$c_d_day_one_i."' AND '".$c_d_day_one_i."'
		GROUP BY CARD_CATEGORY")->result();
	$day_one_data_i = array();
	foreach($c_d_day_one_sql_i as $v) {
		$day_one_data_i[strtolower(str_replace(" ", "_", $v->CARD_CATEGORY))] = $v->NO_OF_TRANSACTION;
	}
	$dom_day_one_i = array_merge($day_one_data_i, array("date"=>$c_d_day_one_i));


	// day two
	$c_d_day_two_i 		= date("Y-m-d", strtotime("yesterday"));
	$c_d_day_two_sql_i 	= $this->db->query(" SELECT CARD_CATEGORY, COUNT(*) as NO_OF_TRANSACTION FROM TBL_AIRPORT_LOUNGE
		WHERE HEAD_ID = '".$international."' AND TO_CHAR(CREATED_DATE,'yyyy-mm-dd') BETWEEN '".$c_d_day_two_i."' AND '".$c_d_day_two_i."'
		GROUP BY CARD_CATEGORY")->result();
	// dd($c_d_day_two_sql_i);
	
	if(count($c_d_day_two_sql_i)) {
		$day_two_data = array();
		foreach($c_d_day_two_sql_i as $v) {
			$day_two_data_i[strtolower(str_replace(" ", "_", $v->CARD_CATEGORY))] = $v->NO_OF_TRANSACTION;
		}
		$dom_day_two_i = array_merge($day_two_data_i, array("date"=>$c_d_day_two_i));
	}
	else {
		$dom_day_two_i = array("date"=>$c_d_day_two_i);
	}

	


	// day three
	$c_d_day_three_i 		= date("Y-m-d", strtotime("-2 days"));
	$c_d_day_three_sql_i 	= $this->db->query(" SELECT CARD_CATEGORY, COUNT(*) as NO_OF_TRANSACTION FROM TBL_AIRPORT_LOUNGE
		WHERE HEAD_ID = '".$international."' AND TO_CHAR(CREATED_DATE,'yyyy-mm-dd') BETWEEN '".$c_d_day_three_i."' AND '".$c_d_day_three_i."'
		GROUP BY CARD_CATEGORY")->result();
	
	$day_three_data_i = array();
	foreach($c_d_day_three_sql_i as $v) {
		$day_three_data_i[strtolower(str_replace(" ", "_", $v->CARD_CATEGORY))] = $v->NO_OF_TRANSACTION;
	}
	$dom_day_three_i = array_merge($day_three_data_i, array("date"=>$c_d_day_three_i));

	$domestic_data_set_i[] = $dom_day_one_i;
	$domestic_data_set_i[] = $dom_day_two_i;
	$domestic_data_set_i[] = $dom_day_three_i;



	/**********************************************************************************************/
	


?>
	
<script type="text/javascript">
window.onload = function () {
	var chart = new CanvasJS.Chart("chartContainer", {
		theme: "theme3",//theme1
		title:{
			text: "Total Number of Guest ( including the CM )"              
		},
		animationEnabled: false,   // change to true
		data: [              
		{
			// Change type to "bar", "area", "spline", "pie",etc.
			type: "column",
			dataPoints: [
				{ label: "<?php echo $day_one_to; ?>",  y: <?php echo ($day_one->TOTAL_GUEST) ? $day_one->TOTAL_GUEST : '0'; ?> },
				{ label: "<?php echo $day_two_to; ?>",  y: <?php echo ($day_two->TOTAL_GUEST) ? $day_two->TOTAL_GUEST : '0'; ?> },
				{ label: "<?php echo $day_three_to; ?>",  y: <?php echo ($day_three->TOTAL_GUEST) ? $day_three->TOTAL_GUEST : '0'; ?>  },
				{ label: "<?php echo $day_four_to; ?>",  y: <?php echo ($day_four->TOTAL_GUEST) ? $day_four->TOTAL_GUEST : '0'; ?>  },
				{ label: "<?php echo $day_five_to; ?>",  y: <?php echo ($day_five->TOTAL_GUEST) ? $day_five->TOTAL_GUEST : '0'; ?>  },
				{ label: "<?php echo $day_six_to; ?>",  y: <?php echo ($day_six->TOTAL_GUEST) ? $day_six->TOTAL_GUEST : '0'; ?>  },
				{ label: "<?php echo $day_seven_to; ?>",  y: <?php echo ($day_seven->TOTAL_GUEST) ? $day_seven->TOTAL_GUEST : '0'; ?>  }
			]
		}
		]
	});
	chart.render();



	var chart2 = new CanvasJS.Chart("chartContainer2", {
		theme: "theme3",//theme1
		title:{
			text: "Total Number of Guest ( including the CM )"              
		},
		animationEnabled: false,   // change to true
		data: [              
		{
			// Change type to "bar", "area", "spline", "pie",etc.
			type: "column",
			dataPoints: [
				{ label: "<?php echo $i_day_one_to; ?>",  y: <?php echo ($i_day_one->TOTAL_GUEST) ? $i_day_one->TOTAL_GUEST : '0'; ?> },
				{ label: "<?php echo $i_day_two_to; ?>",  y: <?php echo ($i_day_two->TOTAL_GUEST) ? $i_day_two->TOTAL_GUEST : '0'; ?> },
				{ label: "<?php echo $i_day_three_to; ?>",  y: <?php echo ($i_day_three->TOTAL_GUEST) ? $i_day_three->TOTAL_GUEST : '0'; ?>  },
				{ label: "<?php echo $i_day_four_to; ?>",  y: <?php echo ($i_day_four->TOTAL_GUEST) ? $i_day_four->TOTAL_GUEST : '0'; ?>  },
				{ label: "<?php echo $i_day_five_to; ?>",  y: <?php echo ($i_day_five->TOTAL_GUEST) ? $i_day_five->TOTAL_GUEST : '0'; ?>  },
				{ label: "<?php echo $i_day_six_to; ?>",  y: <?php echo ($i_day_six->TOTAL_GUEST) ? $i_day_six->TOTAL_GUEST : '0'; ?>  },
				{ label: "<?php echo $i_day_seven_to; ?>",  y: <?php echo ($i_day_seven->TOTAL_GUEST) ? $i_day_seven->TOTAL_GUEST : '0'; ?>  }
			]
		}
		]
	});
	chart2.render();


	var chart3 = new CanvasJS.Chart("chartContainer3",
	{
		theme: "theme3",
		animationEnabled: true,
		title:{
			text: "Domestic Lounge Card Holders Report",
			fontSize: 30
		},
		toolTip: {
			shared: true
		},			
		axisY: {
			title: "Number of Card Holders"
		},
		axisY2: {
			title: "World"
		},			
		data: [ 
			{
				type: "column",
				name: "City Gold",
				legendText: "City Gold",
				showInLegend: true, 
				dataPoints:[
				<?php foreach($domestic_data_set as $val): ?>
				{label: "<?php echo $val['date'] ?>", y: <?php echo (isset($val['gold'])) ? $val['gold'] : 0; ?>},
				<?php endforeach; ?>
				]
			},
			{
				
				type: "column",	
				name: "Platinum",
				legendText: "Platinum",
				showInLegend: true, 
				dataPoints:[
				<?php foreach($domestic_data_set as $val): ?>
				{label: "<?php echo $val['date'] ?>", y: <?php echo (isset($val['platinum'])) ? $val['platinum'] : 0; ?>},
				<?php endforeach; ?>
				]
			},
			{
				
				type: "column",	
				name: "MC Platinum",
				legendText: "MC Platinum",
				showInLegend: true, 
				dataPoints:[
				<?php foreach($domestic_data_set as $val): ?>
				{label: "<?php echo $val['date'] ?>", y: <?php echo (isset($val['mc_platinum'])) ? $val['mc_platinum'] : 0; ?>},
				<?php endforeach; ?>
				]
			},
			{
				
				type: "column",	
				name: "Amex",
				legendText: "Amex",
				showInLegend: true, 
				dataPoints:[
				<?php foreach($domestic_data_set as $val): ?>
				{label: "<?php echo $val['date'] ?>", y: <?php echo (isset($val['amex'])) ? $val['amex'] : 0; ?>},
				<?php endforeach; ?>
				]
			},
			{
				
				type: "column",	
				name: "Corporate",
				legendText: "Corporate",
				showInLegend: true, 
				dataPoints:[
				<?php foreach($domestic_data_set as $val): ?>
				{label: "<?php echo $val['date'] ?>", y: <?php echo (isset($val['corporate'])) ? $val['corporate'] : 0; ?>},
				<?php endforeach; ?>
				]
			},
			{
				
				type: "column",	
				name: "City Gems",
				legendText: "City Gems",
				showInLegend: true, 
				dataPoints:[
				<?php foreach($domestic_data_set as $val): ?>
				{label: "<?php echo $val['date'] ?>", y: <?php echo (isset($val['city_gems'])) ? $val['city_gems'] : 0; ?>},
				<?php endforeach; ?>
				]
			}

		],


      legend:{
        cursor:"pointer",
        itemclick: function(e){
          if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
          	e.dataSeries.visible = false;
          }
          else {
            e.dataSeries.visible = true;
          }
        	chart3.render();
        }
      },
    });

	chart3.render();


	var chart4 = new CanvasJS.Chart("chartContainer4",
	{
		theme: "theme3",
		animationEnabled: true,
		title:{
			text: "International Lounge Card Holders Report",
			fontSize: 30
		},
		toolTip: {
			shared: true
		},			
		axisY: {
			title: "Number of Card Holders"
		},
		axisY2: {
			title: "World"
		},			
		data: [ 
			{
				type: "column",
				name: "City Gold",
				legendText: "City Gold",
				showInLegend: true, 
				dataPoints:[
				<?php foreach($domestic_data_set_i as $val): ?>
				{label: "<?php echo $val['date'] ?>", y: <?php echo (isset($val['gold'])) ? $val['gold'] : 0; ?>},
				<?php endforeach; ?>
				]
			},
			{
				
				type: "column",	
				name: "Platinum",
				legendText: "Platinum",
				showInLegend: true, 
				dataPoints:[
				<?php foreach($domestic_data_set_i as $val): ?>
				{label: "<?php echo $val['date'] ?>", y: <?php echo (isset($val['platinum'])) ? $val['platinum'] : 0; ?>},
				<?php endforeach; ?>
				]
			},
			{
				
				type: "column",	
				name: "MC Platinum",
				legendText: "MC Platinum",
				showInLegend: true, 
				dataPoints:[
				<?php foreach($domestic_data_set_i as $val): ?>
				{label: "<?php echo $val['date'] ?>", y: <?php echo (isset($val['mc_platinum'])) ? $val['mc_platinum'] : 0; ?>},
				<?php endforeach; ?>
				]
			},
			{
				
				type: "column",	
				name: "Amex",
				legendText: "Amex",
				showInLegend: true, 
				dataPoints:[
				<?php foreach($domestic_data_set_i as $val): ?>
				{label: "<?php echo $val['date'] ?>", y: <?php echo (isset($val['amex'])) ? $val['amex'] : 0; ?>},
				<?php endforeach; ?>
				]
			},
			{
				
				type: "column",	
				name: "Corporate",
				legendText: "Corporate",
				showInLegend: true, 
				dataPoints:[
				<?php foreach($domestic_data_set_i as $val): ?>
				{label: "<?php echo $val['date'] ?>", y: <?php echo (isset($val['corporate'])) ? $val['corporate'] : 0; ?>},
				<?php endforeach; ?>
				]
			},
			{
				
				type: "column",	
				name: "City Gems",
				legendText: "City Gems",
				showInLegend: true, 
				dataPoints:[
				<?php foreach($domestic_data_set_i as $val): ?>
				{label: "<?php echo $val['date'] ?>", y: <?php echo (isset($val['city_gems'])) ? $val['city_gems'] : 0; ?>},
				<?php endforeach; ?>
				]
			}

		],


      legend:{
        cursor:"pointer",
        itemclick: function(e){
          if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
          	e.dataSeries.visible = false;
          }
          else {
            e.dataSeries.visible = true;
          }
        	chart4.render();
        }
      },
    });

	chart4.render();

}
</script>


</body>
</html>
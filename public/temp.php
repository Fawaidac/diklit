<?php
include('../includes/auth.php');
$tahun= date('Y');
$kueriz="select * from ms_profil";
 	$queryz=mysqli_query($consql,$kueriz)or die(mysqli_error());
	$rowz = mysqli_fetch_array($queryz)
?>
 
<!DOCTYPE html>
<html>
 <script src="../js/jquery.min.js"></script>
	<script src="../js/Chart.min.js"></script>
	<script src="../js/utils.js"></script>
	<script src="../js/chartjs-plugin-datalabels.js">
<style>
.modal-dialog {}
	.a{
         
		  max-width: 500px;
        }
	.b{
          width: 100%;
		
        }
</style>		
  <style>
.clickable {
    cursor: pointer;
}

.right-col {
    text-align: center;
}

.modal-dialog{
      overflow-y: initial !important
}
.modal-body{
  overflow-y: auto;
}
</style>
<style>
  #result {
   position: absolute;
   width: 100%;
   max-width:870px;
   cursor: pointer;
   overflow-y: auto;
   max-height: 300px;
   box-sizing: border-box;
   z-index: 1001;
  }
  .link-class:hover{
   background-color:#f1f1f1;
  }
  </style>
  <style>
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 100%;
   
}

.switch input { 
  opacity: 0;
  width: 0;
  height: 0;
    
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
 
}

.slider:before {
  position: absolute;
  content: "";
  height: 100%;
  width: 50%;
  left: 0px;
  bottom: 0px;
  background-color: grey;
  -webkit-transition: .4s;
  transition: .4s;
   
}

input:checked + .slider {
 background-color: #54E035;
 
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
  
   
}
 

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
</style>
   <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
  <body class="hold-transition skin-<?php echo $_SESSION['skin'];?> layout-top-nav">
 <link href="../plugins/select2/select2.min.css" rel="stylesheet" />
<script src="../plugins/jQuery/jquery.min.js"></script>
<script src="../plugins/select2/select2.min.js"></script>

    <div class="wrapper">
     
      <!-- Full Width Column -->
      <div class="content-wrapper">
        <div class="container">
          <!-- Content Header (Page header) -->
          <section class="content-header">
           
          </section>

          <!-- Main content -->
          <section class="content">
		  
            <div class="row">
			
			 <div class="col-md-12">
              <div class="box box-danger">
    
                <div class="box-header">
                  <h3 class="box-title">Cari Mahasiswa</h3>
                </div><!-- /.box-header -->
				<div class="thumbnail" style="border-radius: 15px; position: relative; width: 60%;height:36px;  padding: 10px;margin:auto" >
								  <div class="form-institusi form-float">
                                    <div class="form-line" style=" margin: 0;width: 95%;
  position: absolute;
  top: 0%;
  ">
                                        <input type="text" class="form-control txtcari" name="txtcari" id="txtcari" style=" border:0" placeholder="Cari Nama/NIK/Alamat Mahasiswa"   >
                                      
                                    </div>
									 
                                </div>
								
									 <i class="glyphicon glyphicon-search" style=" float: right;margin:-17px -42px 0px 0px;"></i> </div> <br>
                
                 
                     
                
 
            </div><!-- /.col -->
 
			
          </div><!-- /.row -->
		   
		     <div  id="list_table" >
		  
      <!-- /.row -->
			</div>
             
	        <div class="col-md-6">
              <div class="box <?php echo $_SESSION['skin2'] ?>">
    
                <div class="box-header">
                  <h3 class="box-title">Mahasiswa Aktif</h3>  &nbsp;&nbsp;&nbsp; 
				 
                </div><!-- /.box-header -->
				<div class="panel-body">
	    <a href="#" class="back" data-id="1">Kembali</a>
		<canvas id="chart-0"></canvas>	
				
	  </div>
            </div>
			</div>
			  <div class="col-md-6">
              <div class="box box-primary">
    
                <div class="box-header">
                  <h3 class="box-title">KSM/STASE/LAB </h3>  &nbsp;&nbsp;&nbsp;  
				 
                </div><!-- /.box-header -->
				<div class="panel-body">
	    <a href="#" class="backksm" data-id="1">Kembali</a>
		<canvas id="chart-1"></canvas>	
				
	  </div>
            </div>
			</div>
			 
			<div class="col-md-6">
              <div class="box box-warning">
    
                <div class="box-header">
                  <h3 class="box-title">Informasi</h3>  &nbsp;&nbsp;&nbsp; 
				 
                </div><!-- /.box-header -->
				<div class="panel-body">
	   <?php echo $rowz['infopetugas'] ?>
	  </div>
            </div>
			</div>
		</div>	  
 <?php
  
  
  $institusi='';
																		  if ($_SESSION['institusi'] != '0')
																		  {
																		  $institusi="and institusi.id='$_SESSION[institusi]'";
																		  }
$kueri="select institusi.singkatan as institusi,fakultas.nama as fakultas,count(*) as jum from biodata,institusi,fakultas,det_pendataan,pendataan 
where biodata.fakultas_id=fakultas.id and fakultas.institusi_id=institusi.id and pendataan.id=det_pendataan.pendataan_id and det_pendataan.nim=biodata.nim  and status='disetujui' and kuisioner = '' and biodata.nim not in (select nim from preyudisium where ket='L') and pradik='N'  $institusi
group by fakultas.nama,institusi.nama order by institusi.nama,fakultas.nama";
 	$query=mysqli_query($consql,$kueri)or die(mysqli_error());
$i=0;
		$l=0;
		$p=0;
	$j=0;
	$jum=array();
		$groups = array();
		$detail = array();
		while ($rowx = mysqli_fetch_array($query)) {
		$l=$l+$rowx['jum'];
		
        $key = 'Ins. '. $rowx['institusi'];
        if (!isset($groups[$key])) {
            $groups[$key] = array(
                'id' => $key,
                'value' => $rowx['jum'] 
            );
        } else {
            $groups[$key]['value'] = $groups[$key]['value'] + $rowx['jum'];
			 
        }
	
            $detail[$i] = array(
                'ins' => 'Ins. '. $rowx['institusi'],
				'fak' => 'Fak. '.$rowx['fakultas'].'#'. $rowx['institusi'],
                'jum' => $rowx['jum'] 
                 );
      
			$i=$i+1;
	
		}
 
 
 
  
  
   $institusi='';
																		  if ($_SESSION['institusi'] != '0')
																		  {
																		  $institusi="and pendataan.institusi='$_SESSION[institusi]'";
																		  }
$kueriksm="select ksm,count(nim) as jum from (select nim,ksm from det_pendataan,pendataan
where pendataan.id=det_pendataan.pendataan_id  and status='disetujui' and kuisioner = '' $institusi
 group by  nim,ksm) as jadwal group by ksm order by ksm";
 	$queryksm=mysqli_query($consql,$kueriksm)or die(mysqli_error());
$ix=0;
 $lx=0;
	 
		$groupsksm = array();
		 
		while ($rowksm = mysqli_fetch_array($queryksm)) {
		$lx=$lx+$rowksm['jum'];
		
        $key = 'KSM. '. $rowksm['ksm'];
        if (!isset($groupsksm[$key])) {
            $groupsksm[$key] = array(
                'id' => $key,
                'value' => $rowksm['jum'] 
            );
        } else {
            $groupsksm[$key]['value'] = $groupsksm[$key]['value'] + $rowksm['jum'];
			 
        }
	 
      
			$ix=$ix+1;
	
		}
?>		
    
  
 <script>
 
 function formatNumber (num) {
    return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,")
}
  
</script>
   <script>

	
	var jumlah =new Array();
	 
	 
	var nama =new Array();	
	
	var i=0;
	
	<?php
	foreach ($groups as $dat ) {
	echo '
	nama[i]='. json_encode($dat['id']) . ';
	jumlah[i]='. json_encode($dat['value']) . ';
	 
	 
	i=i+1;
	';
	}
	
	?>


		function alternatePointStyles(ctx) {
			var index = ctx.dataIndex;
			return index % 2 === 0 ? 'circle' : 'rect';
		}

		function makeHalfAsOpaque(ctx) {
			var c = ctx.dataset.backgroundColor;
			return utils.transparentize(c);
		}

		function adjustRadiusBasedOnData(ctx) {
			var v = ctx.dataset.data[ctx.dataIndex];
			return v < 10 ? 5
				: v < 25 ? 7
				: v < 50 ? 9
				: v < 75 ? 11
				: 15;
		}


		var data = {
			labels: nama,
			datasets: [{
				label: 'Institusi',
				data: jumlah,
				backgroundColor: 'rgba(54, 162, 235,0.5)'
			} ]
		};

		var options = {
			legend: {
						position: 'top',
					},
			tooltips: {
					mode: 'index',
					callbacks: {
						// Use the footer callback to display the sum of the items showing in the tooltip
						footer: function(tooltipItems, data) {
							var sum = 0;

							tooltipItems.forEach(function(tooltipItem) {
								sum += parseInt(data.datasets[tooltipItem.datasetIndex].data[tooltipItem.index]);
							});
							return 'Total: ' + formatNumber(sum);
						},
					},
					footerFontStyle: 'normal'
				},
				hover: {
					mode: 'index',
					intersect: true
				},
			elements: {
				line: {
					fill: false,
				},
				point: {
					hoverBackgroundColor: makeHalfAsOpaque,
					radius: adjustRadiusBasedOnData,
					pointStyle: alternatePointStyles,
					hoverRadius: 15,
				}
			},plugins: {
					datalabels: {
						
						rotation: function(context) {
							var value = context.dataset.data[context.dataIndex];
							return value > 0 ? 270 : 180 - 270;
						},
						display: true,
						color: 'grey',
						//align: 'center',
						//anchor: 'end',
						borderRadius: 5,
						borderWidth: 10,
						clamp :true,
						font: {
							weight: 'bold'
						},
						
						padding: 0,
						formatter: function(value, context) {
							return  formatNumber(value) ;
						},
						listeners: {
							enter: function(context) {
								log('enter', context);
							},
							leave: function(context) {
								log('leave', context);
							},
							click: function(context) {
							
								log('click', context);
							}
						}
					}
				},
				scales: {
					yAxes: [{
						ticks: {
							min: 0
							
						}
					}]
				}
		};

		var chart = new Chart('chart-0', {
			type: 'bar',
			data: data,
			options: options
		});

	function log(type, context) {
			var line = document.createElement('div');
			var logs = document.getElementById('logs');
			var i = context.datasetIndex;
			var j = context.dataIndex;
			var v = context.dataset.data[j];
			var label = context.chart.data.labels[context.dataIndex];
			 var str = label;
if (type=='click') 
{
   
	if (str.substring(0, 3)=='Ins'){addDataset(label);}
		if (str.substring(0, 3)=='Fak'){addfak(label);}
		if (str.substring(0, 3)=='KSM'){addksm(label);}
}
		};
		
		function addDataset(ins) {
		var jumlah2 =new Array();
 
	var fakultas =new Array();	
		var j=0;
		<?php
		for($a=0; $a < count($detail); $a++){
			echo ' 
			if (ins ==' . json_encode($detail[$a]['ins']) . ')
			{
			fakultas[j]='. json_encode($detail[$a]['fak']) . ';
			jumlah2[j]='. json_encode($detail[$a]['jum']) . ';
			 
			j=j+1;
			}
			';
			}

	?>
		chart.data.datasets=[];
		chart.data.labels=[];
		chart.data.labels=fakultas;
			chart.data.datasets.push({
				label: 'Fakultas '+ins,
				data: jumlah2,
				backgroundColor: 'rgba(54, 6, 235,0.2)'
			} );
			chart.update();
		}

		function addfak(ins) {
 
	 $.ajax({
	 type:'POST',
    url: '../pages/json_ksm.php',
	data:{ins:ins},
    success: function(data) {
	 
	var jumlah =new Array();
	var nama =new Array();	

	
	for (var i=0;i<data.length;i++)
{
nama[i]=data[i].nama;
	jumlah[i]=data[i].value;
	
}
chart.data.datasets=[];
		chart.data.labels=[];
		chart.data.labels=nama;
			chart.data.datasets.push({
				data: jumlah,
				label: 'JUMLAH MHS '+ ins,
				backgroundColor: 'rgba(12, 99, 22,0.5)'
				
			});
			
			chart.update();
	}
  });
		} 
			function addksm(ksm) {
 
	 $.ajax({
	 type:'POST',
    url: '../pages/json_ksm_sub.php',
	data:{ksm:ksm},
    success: function(data) {
	 
	var jumlah =new Array();
	var nama =new Array();	

	
	for (var i=0;i<data.length;i++)
{
nama[i]=data[i].nama;
	jumlah[i]=data[i].value;
	
}
chart.data.datasets=[];
		chart.data.labels=[];
		chart.data.labels=nama;
			chart.data.datasets.push({
				data: jumlah,
				label: 'JUMLAH MHS '+ ksm,
				backgroundColor: 'rgba(12, 99, 22,0.5)'
				
			});
			
			chart.update();
	}
  });
		} 
$(function(){
            $(document).on('click','.back',function(e){

		chart.data.datasets=[];
		chart.data.labels=[];
		chart.data.labels=nama;
			chart.data.datasets.push({
				label: 'Institusi',
				data: jumlah,
				backgroundColor: 'rgba(54, 162, 235,0.5)'
			} );
			chart.update();
            });
	   });
	</script>
  
  
  <script>
 
	var jumlahksm =new Array();
	 
	 
	var namaksm =new Array();	
	
	var i=0;
	
	<?php
	foreach ($groupsksm as $dat ) {
	echo '
	namaksm[i]='. json_encode($dat['id']) . ';
	jumlahksm[i]='. json_encode($dat['value']) . ';
	 
	 
	i=i+1;
	';
	}
	
	?>


		function alternatePointStyles(ctx) {
			var index = ctx.dataIndex;
			return index % 2 === 0 ? 'circle' : 'rect';
		}

		function makeHalfAsOpaque(ctx) {
			var c = ctx.dataset.backgroundColor;
			return utils.transparentize(c);
		}

		function adjustRadiusBasedOnData(ctx) {
			var v = ctx.dataset.data[ctx.dataIndex];
			return v < 10 ? 5
				: v < 25 ? 7
				: v < 50 ? 9
				: v < 75 ? 11
				: 15;
		}


		var dataksm = {
			labels: namaksm,
			datasets: [{
				label: 'KSM/STASE/LAB',
				data: jumlahksm,
				backgroundColor: 'rgba(54, 1, 235,0.3)'
			} ]
		};

		var options2 = {
			legend: {
						position: 'top',
					},
			tooltips: {
					mode: 'index',
					callbacks: {
						// Use the footer callback to display the sum of the items showing in the tooltip
						footer: function(tooltipItems, data) {
							var sum = 0;

							tooltipItems.forEach(function(tooltipItem) {
								sum += parseInt(data.datasets[tooltipItem.datasetIndex].data[tooltipItem.index]);
							});
							return 'Total: ' + formatNumber(sum);
						},
					},
					footerFontStyle: 'normal'
				},
				hover: {
					mode: 'index',
					intersect: true
				},
			elements: {
				line: {
					fill: false,
				},
				point: {
					hoverBackgroundColor: makeHalfAsOpaque,
					radius: adjustRadiusBasedOnData,
					pointStyle: alternatePointStyles,
					hoverRadius: 15,
				}
			},plugins: {
					datalabels: {
						
						rotation: function(context) {
							var value = context.dataset.data[context.dataIndex];
							return value > 0 ? 270 : 180 - 270;
						},
						display: true,
						color: 'grey',
						//align: 'center',
						//anchor: 'end',
						borderRadius: 5,
						borderWidth: 10,
						clamp :true,
						font: {
							weight: 'bold'
						},
						
						padding: 0,
						formatter: function(value, context) {
							return  formatNumber(value) ;
						},
						listeners: {
							enter: function(context) {
								log2('enter', context);
							},
							leave: function(context) {
								log2('leave', context);
							},
							click: function(context) {
							
								log2('click', context);
							}
						}
					}
				},
				scales: {
					yAxes: [{
						ticks: {
							min: 0
							
						}
					}]
				}
		};

		var chart2 = new Chart('chart-1', {
			type: 'bar',
			data: dataksm,
			options: options2
		});

	function log2(type, context) {
 
			var line = document.createElement('div');
			var logs = document.getElementById('logs');
			var i = context.datasetIndex;
			var j = context.dataIndex;
			var v = context.dataset.data[j];
			var label2 = context.chart.data.labels[context.dataIndex];
			 var str = label2;
if (type=='click') 
	{
	  
		if (str.substring(0, 3)=='KSM'){addksminst(label2);}
		if (str.substring(0, 4)=='INST'){addksmjur(label2);}
	}
};
		
function addksminst(ksm) {
 
	 $.ajax({
	 type:'POST',
    url: '../pages/json_ksm_inst.php',
	data:{ksm:ksm},
    success: function(data) {
	 
	var jumlah =new Array();
	var nama =new Array();	

	
	for (var i=0;i<data.length;i++)
{
nama[i]=data[i].nama;
	jumlah[i]=data[i].value;
	
}
chart2.data.datasets=[];
		chart2.data.labels=[];
		chart2.data.labels=nama;
			chart2.data.datasets.push({
				data: jumlah,
				label: 'JUMLAH MHS '+ ksm,
				backgroundColor: 'rgba(12, 99, 22,0.5)'
				
			});
			
			chart2.update();
	}
  });
		} 
function addksmjur(jur) {
 
	 $.ajax({
	 type:'POST',
    url: '../pages/json_ksm_jur.php',
	data:{jur:jur},
    success: function(data) {
 
	var jumlah =new Array();
	var nama =new Array();	

	
	for (var i=0;i<data.length;i++)
{
nama[i]=data[i].nama;
	jumlah[i]=data[i].value;
	
}
chart2.data.datasets=[];
		chart2.data.labels=[];
		chart2.data.labels=nama;
			chart2.data.datasets.push({
				data: jumlah,
				label: 'JUMLAH MHS '+ jur,
				backgroundColor: 'rgba(0, 99, 132,0.5)'
				
			});
			
			chart2.update();
	}
  });
		} 
		
$(function(){
            $(document).on('click','.backksm',function(e){

		chart2.data.datasets=[];
		chart2.data.labels=[];
		chart2.data.labels=namaksm;
			chart2.data.datasets.push({
				label: 'KSM/STASE/LAB',
				data: jumlahksm,
				backgroundColor: 'rgba(54, 1, 235,0.3)'
			} );
			chart2.update();
            });
	   });
	</script>
<script>
 $('#txtcari').change(function() { 
  var txtcari=$('#txtcari').val();
  
	load_data(txtcari);
    });
 function load_data(txtcari)
 {

  $.ajax({
   url:"../pages/cari_mahasiswa.php",
   method:"POST",
  data:{cari:txtcari} ,
    success:function(data)
   {
    $('#list_table').html(data);
 
   }
  });
 } 
   	 $(document).on('click','.detail',function(e){
  var nim= $(this).data("nim");
	 
	  	  $.ajax({
							url:"../pages/mahasiswa_detail.php",
							method:"POST",
							data:{nim:nim},
							success:function(data)
							{
							  $('#detailmhs').html(data);
							  

 load_data_jadwal(nim,<?php echo date('m') ?>,<?php echo date('Y') ?>);
   load_image_data(nim,'Daftar');
							}
						   });
  });
  
  function load_image_data(reg,cek)
 {
 
  $.ajax({
   url:"../pages/fetch.php?reg="+reg+"&hal=125&cek="+cek,
   method:"POST",
   success:function(data)
   {

    $('#image_table_lampiran').html(data);
	 
   }
  });
 } 
 
 
 
function caridata(nim)
 {
  var id=nim;

 var bulan=$('.bulan').val();
 var tahun=$('.tahun').val();
	load_data_jadwal(id,bulan,tahun);
 
  
 }
 


 function load_data_jadwal(id,bulan,tahun)
 {
 
  $.ajax({
   url:"../pages/mahasiswa_detail_jadwal.php",
   method:"POST",
  data:{id:id,bulan:bulan,tahun:tahun} ,
    success:function(data)
   {
 
    $('#list_table_jadwal').html(data);
 
   }
  });
 } 
 $(document).on('change','.txtcarijadwal',function(e){
 
    var nim = $(this).data("nim");
	caridata(nim);
	
	 
    }); 

 
 </script>
 <div class="modal fade" id="myModal" role="dialog" tabindex="-1" >
    <div class="modal-dialog " style=";width:800px">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title" align="center"  >INFORMASI DATA MAHASISWA</h4> 
 <font style="font-family:Paytone One;font-size:20px;text-align:center;align:center"><h3 class="modal-title judul" id="judul"  align="center"  > </h3> </FONT>
		 
        </div>
        <div class="modal-body"  id="detailmhs" style="height:500px">
		    
        </div>
		<br><br> 
      </div>
      
    </div>
  </div>
  </body>
</html>
 

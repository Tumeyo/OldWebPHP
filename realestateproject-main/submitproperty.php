<?php 
ini_set('session.cache_limiter','public');
session_cache_limiter(false);
session_start();
include("config.php");
if(!isset($_SESSION['uemail']))
{
	header("location:login.php");
}


$error="";
$msg="";

if(isset($_POST['add']))
{
	
	$title=$_POST['title'];
	$content=$_POST['content'];
	$ptype=$_POST['ptype'];
	$bhk=$_POST['bhk'];
	$bed=$_POST['bed'];
	$balc=$_POST['balc'];
	$hall=$_POST['hall'];
	$stype=$_POST['stype'];
	$bath=$_POST['bath'];
	$kitc=$_POST['kitc'];
	$floor=$_POST['floor'];
	$price=$_POST['price'];
	$city=$_POST['city'];
	$state=$_POST['state'];
	$asize=$_POST['asize'];
	$loc=$_POST['loc'];
	$status=$_POST['status'];
	$uid=$_SESSION['uid'];

	
	$totalfloor=$_POST['totalfl'];
	
	$aimage=$_FILES['aimage']['name'];
	$aimage1=$_FILES['aimage1']['name'];
	$aimage2=$_FILES['aimage2']['name'];
	$aimage3=$_FILES['aimage3']['name'];
	$aimage4=$_FILES['aimage4']['name'];
	
	$mapimage=$_FILES['fimage']['name'];
	$topmapimage=$_FILES['fimage1']['name'];
	$groundmapimage=$_FILES['fimage2']['name'];
	
	$temp_name  =$_FILES['aimage']['tmp_name'];
	$temp_name1 =$_FILES['aimage1']['tmp_name'];
	$temp_name2 =$_FILES['aimage2']['tmp_name'];
	$temp_name3 =$_FILES['aimage3']['tmp_name'];
	$temp_name4 =$_FILES['aimage4']['tmp_name'];
	
	$temp_name5 =$_FILES['fimage']['tmp_name'];
	$temp_name6 =$_FILES['fimage1']['tmp_name'];
	$temp_name7 =$_FILES['fimage2']['tmp_name'];
	
	move_uploaded_file($temp_name,"admin/property/$aimage");
	move_uploaded_file($temp_name1,"admin/property/$aimage1");
	move_uploaded_file($temp_name2,"admin/property/$aimage2");
	move_uploaded_file($temp_name3,"admin/property/$aimage3");
	move_uploaded_file($temp_name4,"admin/property/$aimage4");
	
	move_uploaded_file($temp_name5,"admin/property/$fimage");
	move_uploaded_file($temp_name6,"admin/property/$fimage1");
	move_uploaded_file($temp_name7,"admin/property/$fimage2");
	
	$sql="insert into property (title,pcontent,type,bhk,stype,bedroom,bathroom,balcony,kitchen,hall,floor,size,price,location,city,state,pimage,pimage1,pimage2,pimage3,pimage4,uid,status,mapimage,topmapimage,groundmapimage,totalfloor)
	values('$title','$content','$ptype','$bhk','$stype','$bed','$bath','$balc','$kitc','$hall','$floor','$asize','$price',
	'$loc','$city','$state','$aimage','$aimage1','$aimage2','$aimage3','$aimage4','$uid','$status','$fimage','$fimage1','$fimage2','$totalfloor')";
	$result=mysqli_query($con,$sql);
	if($result)
		{
			$msg="<p class='alert alert-success'>Амжилттай</p>";
					
		}
		else
		{
			$error="<p class='alert alert-warning'>Амжилтгүй</p>";
		}
}							
?>
<!DOCTYPE html>
<html lang="en">

<head>
<!-- Required meta tags -->
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<!-- Meta Tags -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<link rel="shortcut icon" href="images/favicon.ico">

<!--	Fonts
	========================================================-->
<link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Comfortaa:400,700" rel="stylesheet">

<!--	Css Link
	========================================================-->
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-slider.css">
<link rel="stylesheet" type="text/css" href="css/jquery-ui.css">
<link rel="stylesheet" type="text/css" href="css/layerslider.css">
<link rel="stylesheet" type="text/css" href="css/color.css">
<link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
<link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
<link rel="stylesheet" type="text/css" href="fonts/flaticon/flaticon.css">
<link rel="stylesheet" type="text/css" href="css/style.css">
<link rel="stylesheet" type="text/css" href="css/login.css">

<!--	Title
	=========================================================-->
<title>Зар хүсэлт</title>
</head>
<body>



<div id="page-wrapper">
    <div class="row"> 
    
		<?php include("include/header.php");?>
    
        <div class="banner-full-row page-banner" style="background-image:url('images/breadcromb.jpg');">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="page-name float-left text-white text-uppercase mt-1 mb-0"><b>Зарын хүсэлт</b></h2>
                    </div>
                    <div class="col-md-6">
                        <nav aria-label="breadcrumb" class="float-left float-md-right">
                            <ol class="breadcrumb bg-transparent m-0 p-0">
                                <li class="breadcrumb-item text-white"><a href="#">Нүүр</a></li>
                                <li class="breadcrumb-item active">Зарын хүсэлт</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
       
        <div class="full-row">
            <div class="container">
                    <div class="row">
						<div class="col-lg-12">
							<h2 class="text-secondary double-down-line text-center">Зарын хүсэлт</h2>
                        </div>
					</div>
                    <div class="row p-5 bg-white">
                        <form method="post" enctype="multipart/form-data">
								<div class="description">
									<h5 class="text-secondary">Мэдээллүүд</h5><hr>
									<?php echo $error; ?>
									<?php echo $msg; ?>
									
										<div class="row">
											<div class="col-xl-12">
												<div class="form-group row">
													<label class="col-lg-2 col-form-label">Нэр</label>
													<div class="col-lg-9">
														<input type="text" class="form-control" name="title" required placeholder="Нэр оруулна уу">
													</div>
												</div>
												<div class="form-group row">
													<label class="col-lg-2 col-form-label">Тайлбар</label>
													<div class="col-lg-9">
														<textarea class="tinymce form-control" name="content" rows="10" cols="30"></textarea>
													</div>
												</div>
												
											</div>
											<div class="col-xl-6">
										<div class="form-group row">
											<label class="col-lg-3 col-form-label">Үл хөдлөхийн төрөл</label>
											<div class="col-lg-9">
												<select class="form-control" required name="ptype">
													<option value="">Төрөл сонгох</option>
													<option value="Орон сууц">Орон сууц</option>
													<option value="Обьект">Обьект</option>
													<option value="Газар">Газар</option>
													<option value="Хаус">Хаус</option>
													<option value="Вилла">Вилла</option>
													<option value="Оффис">Оффис</option>
												</select>
											</div>
										</div>
												<div class="form-group row">
											<label class="col-lg-3 col-form-label">Зарын төрөл</label>
											<div class="col-lg-9">
												<select class="form-control" required name="stype">
													<option value="">Төрөл сонгох</option>
													<option value="Түрээс">Түрээс</option>
													<option value="Худалдах">Худалдах</option>
												</select>
											</div>
										</div>
												<div class="form-group row">
											<label class="col-lg-3 col-form-label">Угаалгын өрөө</label>
											<div class="col-lg-9">
												<input type="text" class="form-control" name="bath" required placeholder="Угаалгын өрөө (1-10 -ын хооронд)">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-lg-3 col-form-label">Гал тогоо</label>
											<div class="col-lg-9">
												<input type="text" class="form-control" name="kitc" required placeholder="Гал тогоо (1-10 -ын хооронд)">
											</div>
										</div>
											</div>   
											<div class="col-xl-6">
										<div class="form-group row mb-3">
											<label class="col-lg-3 col-form-label">Нийт өрөө</label>
											<div class="col-lg-9">
												<select class="form-control" required name="bhk">
													<option value="">Өрөөний тоо сонгох</option>
													<option value="1 Өрөө">1 өрөө</option>
													<option value="2 Өрөө">2 өрөө</option>
													<option value="3 Өрөө">3 өрөө</option>
													<option value="4 Өрөө">4 өрөө</option>
													<option value="5 Өрөө">5 өрөө</option>
													<option value="1,2 Өрөө">1,2 өрөө</option>
													<option value="2,3 Өрөө">2,3 өрөө</option>
													<option value="2,3,4 Өрөө">2,3,4 өрөө</option>
												</select>
											</div>
										</div>
												<div class="form-group row">
											<label class="col-lg-3 col-form-label">Унтлагын өрөө</label>
											<div class="col-lg-9">
												<input type="text" class="form-control" name="bed" required placeholder="Унтлагын өрөө  (1-10 -ын хооронд)">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-lg-3 col-form-label">Тагт</label>
											<div class="col-lg-9">
												<input type="text" class="form-control" name="balc" required placeholder="Тагт  (1-10 -ын хооронд)">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-lg-3 col-form-label">Зочны өрөө</label>
											<div class="col-lg-9">
												<input type="text" class="form-control" name="hall" required placeholder="Зочны өрөө  (1-10 -ын хооронд)">
											</div>
										</div>
												
											</div>
										</div>
										<h5 class="text-secondary">Үнэ & Байршил</h5><hr>
										<div class="row">
											<div class="col-xl-6">
												<div class="form-group row">
													<label class="col-lg-3 col-form-label">Давхар</label>
													<div class="col-lg-9">
														<select class="form-control" required name="floor">
															<option value="">Сонгох</option>
															<option value="1р давхар">1р давхар</option>
															<option value="2р давхар">2р давхар</option>
															<option value="3р давхар">3р давхар</option>
															<option value="4р давхар">4р давхар</option>
															<option value="5р давхар">5р давхар</option>
														</select>
													</div>
												</div>
												<div class="form-group row">
													<label class="col-lg-3 col-form-label">Үнэ</label>
													<div class="col-lg-9">
														<input type="text" class="form-control" name="price" required placeholder="Үнэ оруулна уу">
													</div>
												</div>
												<div class="form-group row">
													<label class="col-lg-3 col-form-label">Хот</label>
													<div class="col-lg-9">
														<input type="text" class="form-control" name="city" required placeholder="Хот оруулна уу">
													</div>
												</div>
												<div class="form-group row">
													<label class="col-lg-3 col-form-label">Дүүрэг</label>
													<div class="col-lg-9">
														<input type="text" class="form-control" name="state" required placeholder="Дүүрэг оруулна уу">
													</div>
												</div>
											</div>
											<div class="col-xl-6">
											<div class="form-group row">
											<label class="col-lg-3 col-form-label">Барилгын давхар</label>
											<div class="col-lg-9">
												<select class="form-control" required name="totalfl">
													<option value="">Давхар сонгох</option>
													<option value="1 давхар">1 давхар</option>
													<option value="2 давхар">2 давхар</option>
													<option value="3 давхар">3 давхар</option>
													<option value="4 давхар">4 давхар</option>
													<option value="5 давхар">5 давхар</option>
													<option value="6 давхар">6 давхар</option>
													<option value="7 давхар">7 давхар</option>
													<option value="8 давхар">8 давхар</option>
													<option value="9 давхар">9 давхар</option>
													<option value="10 давхар">10 давхар</option>
													<option value="11 давхар">11 давхар</option>
													<option value="12 давхар">12 давхар</option>
													<option value="13 давхар">13 давхар</option>
													<option value="14 давхар">14 давхар</option>
													<option value="15 давхар">15 давхар</option>
												</select>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-lg-3 col-form-label">Талбай</label>
											<div class="col-lg-9">
												<input type="text" class="form-control" name="asize" required placeholder="Талбайн хэмжээг оруулна уу (м2)">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-lg-3 col-form-label">Хаяг</label>
											<div class="col-lg-9">
												<input type="text" class="form-control" name="loc" required placeholder="Хаяг оруулна уу">
											</div>
										</div>
												
											</div>
										</div>
										
										
												
										<h5 class="text-secondary">Зураг & Төлөв</h5><hr>
										<div class="row">
											<div class="col-xl-6">
												
												<div class="form-group row">
													<label class="col-lg-3 col-form-label">Зураг 1</label>
													<div class="col-lg-9">
														<input class="form-control" name="aimage" type="file" required="">
													</div>
												</div>
												<div class="form-group row">
													<label class="col-lg-3 col-form-label">Зураг 2</label>
													<div class="col-lg-9">
														<input class="form-control" name="aimage2" type="file" required="">
													</div>
												</div>
												<div class="form-group row">
													<label class="col-lg-3 col-form-label">Зураг 3</label>
													<div class="col-lg-9">
														<input class="form-control" name="aimage4" type="file" required="">
													</div>
												</div>
												<div class="form-group row">
													<label class="col-lg-3 col-form-label">Төлөв</label>
													<div class="col-lg-9">
														<select class="form-control"  required name="status">
															<option value="">Зарагдсан эсэх</option>
															<option value="Зарагдаагүй">Зарагдаагүй</option>
															<option value="Зарагдсан">Зарагдсан</option>
														</select>
													</div>
												</div>
												<div class="form-group row">
													<label class="col-lg-3 col-form-label">В1 зураг</label>
													<div class="col-lg-9">
														<input class="form-control" name="fimage1" type="file">
													</div>
												</div>
											</div>
											<div class="col-xl-6">
												
												<div class="form-group row">
													<label class="col-lg-3 col-form-label">Зураг 4</label>
													<div class="col-lg-9">
														<input class="form-control" name="aimage1" type="file" required="">
													</div>
												</div>
												<div class="form-group row">
													<label class="col-lg-3 col-form-label">Зураг 5</label>
													<div class="col-lg-9">
														<input class="form-control" name="aimage3" type="file" required="">
													</div>
												</div>
												<div class="form-group row">
												<label class="col-lg-3 col-form-label">Uid</label>
												<div class="col-lg-9">
													<input type="text" class="form-control" name="uid" value="<?php echo htmlspecialchars($uid); ?>" readonly placeholder="Таны код (Энийг алгасна)">
												</div>
													</div>

												
												<div class="form-group row">
													<label class="col-lg-3 col-form-label">Дотор заслын зураг</label>
													<div class="col-lg-9">
														<input class="form-control" name="fimage" type="file">
													</div>
												</div>
												<div class="form-group row">
													<label class="col-lg-3 col-form-label">Эхний давхрын зураг</label>
													<div class="col-lg-9">
														<input class="form-control" name="fimage2" type="file">
													</div>
												</div>
											</div>
										</div>

										
											<input type="submit" value="Submit" class="btn btn-primary"name="add" style="margin-left:200px;">
										
								</div>
								</form>
                    </div>            
            </div>
        </div>
	
		<?php include("include/footer.php");?>
		
        <a href="#" class="bg-secondary text-white hover-text-secondary" id="scroll"><i class="fas fa-angle-up"></i></a> 
        
    </div>
</div>

<script src="js/jquery.min.js"></script> 
<script src="js/tinymce/tinymce.min.js"></script>
<script src="js/tinymce/init-tinymce.min.js"></script>

<script src="js/greensock.js"></script> 
<script src="js/layerslider.transitions.js"></script> 
<script src="js/layerslider.kreaturamedia.jquery.js"></script> 

<script src="js/popper.min.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/owl.carousel.min.js"></script> 
<script src="js/tmpl.js"></script> 
<script src="js/jquery.dependClass-0.1.js"></script> 
<script src="js/draggable-0.1.js"></script> 
<script src="js/jquery.slider.js"></script> 
<script src="js/wow.js"></script> 
<script src="js/custom.js"></script>
</body>
</html>
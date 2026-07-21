<?php
include('header.php');

$qry2=mysqli_query($con,"SELECT * FROM tbl_movie WHERE movie_id='".$_GET['id']."'");
$movie=mysqli_fetch_array($qry2);
?>

<style>

body{
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    font-family:'Poppins',sans-serif;
}

/* Main Card */

.movie-box{

background:rgba(255,255,255,.08);

backdrop-filter:blur(12px);

border-radius:25px;

padding:45px;

box-shadow:0 20px 45px rgba(0,0,0,.5);

transition:.5s;

}

.movie-box:hover{
    transform:translateY(-8px);
    box-shadow:0 30px 60px rgba(0,0,0,.6);
}

/* Image */

.movie-img{

width:100%;

height:520px;

object-fit:cover;

border-radius:20px;

box-shadow:0 20px 40px rgba(0,0,0,.5);

transition:.5s;


}

.movie-img:hover{
    transform:rotateY(10deg) scale(1.05);
}

/* Movie Title */

.movie-title{

color:#00E5FF;

font-size:44px;

font-weight:700;

margin-bottom:25px;

}

/* Text */

.movie-info{

color:#fff;

font-size:18px;

line-height:64px;

}
.movie-description{

margin-top:20px;

font-size:18px;

line-height:34px;

text-align:justify;

letter-spacing:.5px;

word-spacing:2px;

color:#ececec;

}

.movie-description p{

margin-bottom:18px;

}

.movie-info b{
    color:#FFD54F;
}

/* Trailer Button */

.trailer-btn{

background:linear-gradient(45deg,#00E5FF,#2979FF);

padding:12px 35px;

border:none;

border-radius:30px;

color:#fff;

font-size:18px;

font-weight:bold;

text-decoration:none;

display:inline-block;

margin-top:15px;

transition:.4s;

box-shadow:0 10px 25px rgba(0,0,0,.4);

}

.trailer-btn:hover{

transform:translateY(-5px) scale(1.05);

color:white;

text-decoration:none;

}

/* Table */

.table{

background:rgba(255,255,255,.08);

backdrop-filter:blur(12px);

border-radius:20px;

overflow:hidden;

color:white;

box-shadow:0 20px 40px rgba(0,0,0,.4);

}

.table thead{

background:#00BCD4;

color:white;

}

.table td,

.table th{

text-align:center;

vertical-align:middle;

}

/* Show Button */

.show-btn{

background:linear-gradient(45deg,#8E24AA,#5E35B1);

border:none;

color:white;

padding:10px 18px;

border-radius:30px;

transition:.4s;

margin:4px;

}

.show-btn:hover{

background:linear-gradient(45deg,#00BCD4,#03A9F4);

transform:scale(1.08);

}

/* Headings */

.heading{

color:#00E5FF;

font-weight:bold;

margin:30px 0;

}

/* Sidebar */

.sidebar{

background:rgba(255,255,255,.08);

backdrop-filter:blur(10px);

padding:20px;

border-radius:20px;

box-shadow:0 15px 35px rgba(0,0,0,.5);

}

</style>

<div class="container py-25">

<div class="column">

<div class="col-lg-50">

<div class="movie-box">

<div class="column">

<div class="col-md-100">

<img src="<?php echo $movie['image']; ?>" class="movie-img">

</div>

<div class="col-md-8">

<h2 class="movie-title">

<?php echo $movie['movie_name']; ?>

</h2>

<div class="movie-info">

<p><b>Cast :</b> <?php echo $movie['cast']; ?></p>

<p><b>Release Date :</b>

<?php echo date('d-M-Y',strtotime($movie['release_date'])); ?>

</p>

<div class="movie-description">

<?php

$desc = trim($movie['desc']);
$sentences = preg_split('/(?<=[.?!])\s+/', $desc);

foreach($sentences as $sentence)
{
    if(!empty($sentence))
    {
        echo "<p>".$sentence."</p>";
    }
}

?>

</div>

<a href="<?php echo $movie['video_url']; ?>" target="_blank" class="trailer-btn">

▶ Watch Trailer

</a>

</div>

</div>

</div>

</div>

<?php

$s=mysqli_query($con,"SELECT DISTINCT theatre_id FROM tbl_shows WHERE movie_id='".$movie['movie_id']."'");

if(mysqli_num_rows($s))

{

?>

<h3 class="heading text-center">

Available Shows

</h3>

<table class="table table-bordered">

<thead>

<tr>

<th>Theatre</th>

<th>Show Timings</th>

</tr>

</thead>

<tbody>

<?php

while($shw=mysqli_fetch_array($s))

{

$t=mysqli_query($con,"SELECT * FROM tbl_theatre WHERE id='".$shw['theatre_id']."'");

$theatre=mysqli_fetch_array($t);

?>

<tr>

<td>

<?php echo $theatre['name'].", ".$theatre['place'];?>

</td>

<td>

<?php

$tr=mysqli_query($con,"SELECT * FROM tbl_shows WHERE movie_id='".$movie['movie_id']."' AND theatre_id='".$shw['theatre_id']."'");

while($shh=mysqli_fetch_array($tr))

{

$ttm=mysqli_query($con,"SELECT * FROM tbl_show_time WHERE st_id='".$shh['st_id']."'");

$ttme=mysqli_fetch_array($ttm);

?>

<a href="check_login.php?show=<?php echo $shh['s_id'];?>&movie=<?php echo $shh['movie_id'];?>&theatre=<?php echo $shw['theatre_id'];?>">

<button class="show-btn">

<?php echo date('h:i A',strtotime($ttme['start_time']));?>

</button>

</a>

<?php

}

?>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

<?php

}

else

{

?>

<div class="movie-box text-center mt-4">

<h3 style="color:#FFD54F">

Currently No Shows Available

</h3>

<p style="color:white">

Please check back later.

</p>

</div>

<?php

}

?>

</div>

<div class="col-lg-4">

<div class="sidebar">

<?php include('movie_sidebar.php'); ?>

</div>

</div>

</div>

</div>

<?php include('footer.php'); ?>
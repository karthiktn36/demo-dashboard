<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap-grid.css" integrity="sha512-nIykAn2cWE7iACgVi+thu4am6DGj+0WNXEa8o40WXBOnovP6WuBrIvrjwfxsqMjddjRbgyQqaRt92uQLV60VYw==" crossorigin="anonymous" referrerpolicy="no-referrer">

<style>
    /* ===== COMMON FORM WRAPPER ===== */
.form-wrap form {
    padding: 25px;
    border: 1px solid #e5e5e5;
    background: #ffffff;
}

/* ===== FORM TITLES (OPTIONAL) ===== */
.form-wrap h2,
.form-wrap h3 {
    margin-bottom: 20px;
    font-size: 22px;
    font-weight: 600;
}



/* ===== INPUTS ===== */
.form-wrap input[type="text"],
.form-wrap input[type="email"],
.form-wrap input[type="tel"],
.form-wrap select,
.form-wrap textarea {
    width: 100%;
    height: 45px;
    padding: 8px 12px;
    border: 1px solid #ccc;
    outline: none;
    font-size: 14px;
}

.form-wrap textarea {
    height: 110px;
    resize: none;
}

/* ===== BUTTONS ===== */
.form-wrap button {
    background: #0b5ed7;
    color: #fff;
    border: none;
    padding: 12px 28px;
    font-size: 15px;
    cursor: pointer;
}

.form-wrap button:hover {
    background: #084298;
}

/* ===== CENTER BUTTON ===== */
.form-wrap .text-center {
    text-align: center;
}

/* ===== HIDE ROBOT FIELD ===== */
.hide-robot {
    display: none !important;
}

/* ===== MOBILE RESPONSIVE ===== */
@media (max-width: 768px) {
    .form-wrap {
        padding: 15px;
    }

    .form-wrap button {
        width: 100%;
    }
}

.formsecmain{
  padding:5rem 0;
  position: relative;
}
.formsrown{
  gap:20px 0;
}
</style>


</head>
<body>

<section class="formsecmain">
<div class="container">
<div class="row formsrown">
<div class="form-wrap col-md-6" id="form-home">
<form id="contact-form" action="mail-function-ladder.php" method="post" autocomplete="off" novalidate>

<input name="firstname" type="text" id="firstname" class="hide-robot">
<input type="hidden" name="form_time" value="1766422563">

<div class="row">
  <div class="col-md-6">
    <input name="namea" type="text" class="form-control" placeholder="Name" required>
  </div>

  <div class="col-md-6">
    <input name="hmail" type="email" class="form-control" placeholder="Email Address" required>
  </div>

  <div class="col-md-6">
    <input name="mytbile" type="text" class="form-control" placeholder="Mobile Number" required>
  </div>

  <div class="col-md-6">
    <input name="locao" type="text" class="form-control" placeholder="Location" required>
  </div>

  <div class="col-md-6">
    <select class="form-control" name="prdutsoa" required>
      <option value="">Choose a Product</option>
      <option value="Wall Support Ladder">Wall Support Ladder</option>
      <option value="A type Ladders">A type Ladders</option>
    </select>
  </div>

  <div class="col-md-6">
    <select class="form-control" name="firstpro" required>
      <option value="">Select a Product First</option>
    </select>
  </div>

  <div class="col-md-6">
    <select class="form-control" name="meterial" required>
      <option value="">Preferred Material</option>
      <option value="aluminum">Aluminum</option>
      <option value="frp">FRP</option>
    </select>
  </div>

  <div class="col-md-6">
    <input type="text" name="ladere" class="form-control" placeholder="Ladder Usage Type" required>
  </div>

  <div class="col-md-12">
    <textarea name="messagevw" class="form-control" placeholder="Message" required></textarea>
  </div>

  <div class="text-center">
    <button class="form-btns" name="home-btn">Submit Now</button>
  </div>
</div>
</form>
</div>
<div class="form-wrap col-md-6" id="form-product">
<form id="contact-form" action="mail-function-ladder.php" method="post" autocomplete="off" novalidate>

<input name="firstname" type="text" id="firstname" class="hide-robot">
<input type="hidden" name="form_time" value="1766423154">

<div class="row">
  <div class="col-md-6">
    <input type="text" name="name" class="form-control" placeholder="Name" required>
  </div>

  <div class="col-md-6">
    <input type="email" name="hmail" class="form-control" placeholder="Email" required>
  </div>

  <div class="col-md-6">
    <input type="text" name="mytbile" class="form-control" placeholder="Mobile" required>
  </div>

  <div class="col-md-6">
    <input type="text" name="locao" class="form-control" placeholder="Location" required>
  </div>

  <div class="col-md-6">
    <select class="form-control" name="prdutsoa" required>
      <option value="">Choose a Product</option>
    </select>
  </div>

  <div class="col-md-6">
    <select class="form-control" name="firstpro" disabled>
      <option value="">Select Product Categories</option>
    </select>
  </div>

  <div class="col-md-6">
    <select class="form-control" name="meterial" required>
      <option value="">Preferred Material</option>
      <option value="aluminum">Aluminum</option>
      <option value="frp">FRP</option>
    </select>
  </div>

  <div class="col-md-6">
    <input type="text" name="ladere" class="form-control" placeholder="Ladder Usage Type" required>
  </div>

  <div class="col-md-12">
    <textarea name="messagevw" class="form-control" placeholder="Message" required></textarea>
  </div>

  <div class="text-center">
    <button class="form-btns" name="product-btn">Submit Now</button>
  </div>
</div>
</form>
</div>
<div class="form-wrap col-md-6" id="form-contact">
<form action="mail-function-ladder.php" method="post" id="contact-form" autocomplete="off" novalidate>

<input name="firstname" type="text" id="firstname" class="hide-robot">
<input type="hidden" name="form_time" value="1766423202">

<div class="row">
  <div class="col-md-6">
    <input type="text" name="name" class="info-getin" placeholder="Name" required>
  </div>

  <div class="col-md-6">
    <input type="text" name="mytbile" class="info-getin" placeholder="Mobile Number" required>
  </div>

  <div class="col-md-6">
    <input type="email" name="hmail" class="info-getin" placeholder="Email Address" required>
  </div>

  <div class="col-md-6">
    <input type="text" name="locao" class="info-getin" placeholder="Location" required>
  </div>

  <div class="col-md-12">
    <textarea name="messagevw" class="info-getin" placeholder="Message" required></textarea>
  </div>

  <div class="text-center"><button class="contac-btnin" name="contact-submit">Send Message</button>
</div>
  
</div>
</form>
</div>
<div class="form-wrap col-md-6" id="form-get">
<form action="mail-function-ladder.php" method="post" id="contact-form" autocomplete="off" novalidate>

<input name="firstname" type="text" id="firstname" class="hide-robot">
<input type="hidden" name="form_time" value="1766423247">

<div class="row">
  <div class="col-md-6">
    <input type="text" name="name" class="info-getin" placeholder="Name" required>
  </div>

  <div class="col-md-6">
    <input type="email" name="hmail" class="info-getin" placeholder="Email Address" required>
  </div>

  <div class="col-md-6">
    <input type="text" name="mytbile" class="info-getin" placeholder="Mobile Number" required>
  </div>

  <div class="col-md-6">
    <input type="text" name="locao" class="info-getin" placeholder="Location" required>
  </div>

  <div class="col-md-12">
    <textarea name="messagevw" class="info-getin" placeholder="Message" required></textarea>
  </div>

  <div class="text-center"><button class="contac-btnin" name="get-btn">Send Message</button></div>
</div>
</form>
</div>
<div class="form-wrap col-md-6" id="form-popup">
<form id="contact-form-2" action="mail-function-ladder.php" method="post" autocomplete="off" novalidate>

<input name="firstname" type="text" id="firstname" class="hide-robot">
<input type="hidden" name="form_time" value="1766423294">

<input type="text" name="name" class="form-control" placeholder="Name" required>
<input type="tel" name="number" class="form-control" placeholder="Phone Number" required>
<input type="email" name="hmail" class="form-control" placeholder="Email ID" required>
<input type="text" name="loc" class="form-control" placeholder="Location" required>
<input type="text" name="categories" class="form-control" placeholder="Categories" required>
<input type="hidden" name="overltamil" value="erode">
<textarea name="messagevw" class="form-control" placeholder="Remarks" required></textarea>

<div class="text-center"><button type="submit" name="popup-btn">Submit</button></div>
</form>
</div>
<div class="form-wrap col-md-6" id="form-location">
<form id="contact-form" action="mail-function-ladder.php" method="post" autocomplete="off" novalidate>

<input name="firstname" type="text" id="firstname" class="hide-robot">
<input type="hidden" name="form_time" value="1766423294">

<div class="row">
  <div class="col-md-6">
    <input type="text" name="name" class="form-control" placeholder="Name" required>
  </div>

  <div class="col-md-6">
    <input type="email" name="hmail" class="form-control" placeholder="Email" required>
  </div>

  <div class="col-md-6">
    <input type="text" name="mytbile" class="form-control" placeholder="Mobile" required>
  </div>

  <div class="col-md-6">
    <input type="text" name="locao" class="form-control" placeholder="Location" required>
      <input type="hidden" name="overltamil" value="Coimbatore">
      <input type="hidden" name="overltamil" value="Tirupur">
      <input type="hidden" name="overltamil" value="Erode">
      <input type="hidden" name="overltamil" value="Salem">
      <input type="hidden" name="overltamil" value="Vellore">
      <input type="hidden" name="overltamil" value="Madurai">
      <input type="hidden" name="overltamil" value="Hosur">
      <input type="hidden" name="overltamil" value="Thoothukudi">
      <input type="hidden" name="overltamil" value="Bangalore">
      <input type="hidden" name="overltamil" value="Mangalore">
      <input type="hidden" name="overltamil" value="Hyderabad">
      <input type="hidden" name="overltamil" value="Vishakapatnam">
      <input type="hidden" name="overltamil" value="Trichy">
      <input type="hidden" name="overltamil" value="Kochi">
      <input type="hidden" name="overltamil" value="Vijayawada">

  </div>

  <div class="col-md-12">
    <textarea name="messagevw" class="form-control" placeholder="Message" required></textarea>
  </div>

  <div class="text-center">
    <button class="form-btns" name="location-btn">Submit Now</button>
  </div>
</div>
</form>
</div>
</div>
</div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.min.js" integrity="sha512-nKXmKvJyiGQy343jatQlzDprflyB5c+tKCzGP3Uq67v+lmzfnZUi/ZT+fc6ITZfSC5HhaBKUIvr/nTLCV+7F+Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</body>
</html>